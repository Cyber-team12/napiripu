<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Shipment;
use App\Support\SafeCache;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class BiteshipService
{
    public const STATUS_MAP = [
        'placed' => 'pending',
        'scheduled' => 'pending',
        'confirmed' => 'pending',
        'allocated' => 'pending',
        'picking_up' => 'picked_up',
        'pickingup' => 'picked_up',
        'picked' => 'picked_up',
        'dropping_off' => 'in_transit',
        'droppingoff' => 'in_transit',
        'in_transit' => 'in_transit',
        'intransit' => 'in_transit',
        'on_hold' => 'in_transit',
        'onhold' => 'in_transit',
        'delivered' => 'delivered',
        'returned' => 'returned',
        'return_in_transit' => 'returned',
        'returnintransit' => 'returned',
        'rejected' => 'returned',
        'cancelled' => 'returned',
        'disposed' => 'returned',
    ];

    public function isConfigured(): bool
    {
        return trim((string) config('services.biteship.api_key')) !== '';
    }

    public function isTestMode(): bool
    {
        return str_starts_with(trim((string) config('services.biteship.api_key')), 'biteship_test');
    }

    public function baseUrl(): string
    {
        return rtrim((string) config('services.biteship.base_url', 'https://api.biteship.com/v1'), '/');
    }

    /**
     * Map any Biteship order/tracking status string into the local 5-state shipment lifecycle.
     */
    public function mapStatus(?string $biteshipStatus): string
    {
        $normalized = strtolower(str_replace(['-', ' '], '_', trim((string) $biteshipStatus)));

        return self::STATUS_MAP[$normalized] ?? 'pending';
    }

    /**
     * Search Indonesian administrative areas & postal codes via Biteship Maps API.
     *
     * @return array<int, array<string, mixed>>
     */
    public function searchAreas(string $query): array
    {
        $cleanQuery = trim($query);
        if (mb_strlen($cleanQuery) < 2) {
            return [];
        }

        $cacheKey = 'biteship:areas:' . md5(strtolower($cleanQuery));

        return SafeCache::remember($cacheKey, 86400, function () use ($cleanQuery) {
            $data = $this->request('get', '/maps/areas', [
                'countries' => 'ID',
                'input' => $cleanQuery,
                'type' => 'single',
            ]);

            return collect($data['areas'] ?? [])
                ->map(fn (array $area) => [
                    'id' => (string) ($area['id'] ?? ''),
                    'name' => (string) ($area['name'] ?? ''),
                    'postal_code' => (string) ($area['postal_code'] ?? ''),
                    'province' => (string) ($area['administrative_division_level_1_name'] ?? ''),
                    'city' => (string) ($area['administrative_division_level_2_name'] ?? ''),
                    'district' => (string) ($area['administrative_division_level_3_name'] ?? ''),
                ])
                ->filter(fn (array $area) => $area['id'] !== '' || $area['name'] !== '')
                ->values()
                ->all();
        });
    }

    /**
     * Fetch live shipping rates across supported couriers via Biteship Rates API.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getRates(array $params): array
    {
        $originAreaId = trim((string) ($params['origin_area_id'] ?? config('services.biteship.origin_area_id')));
        $originPostal = (int) ($params['origin_postal_code'] ?? config('services.biteship.origin_postal_code', 10220));
        $destAreaId = trim((string) ($params['destination_area_id'] ?? ''));
        $destPostal = (int) ($params['destination_postal_code'] ?? 0);

        if ($destAreaId === '' && $destPostal <= 0) {
            throw new RuntimeException('Kode pos atau area tujuan wajib diisi untuk menghitung ongkir Biteship.');
        }

        $payload = [
            'couriers' => $params['couriers'] ?? config('services.biteship.default_couriers', 'jne,jnt,sicepat,anteraja,pos'),
            'items' => $this->normalizeRateItems($params),
        ];

        if ($originAreaId !== '') {
            $payload['origin_area_id'] = $originAreaId;
        }
        if ($originPostal > 0) {
            $payload['origin_postal_code'] = $originPostal;
        }
        if ($destAreaId !== '') {
            $payload['destination_area_id'] = $destAreaId;
        }
        if ($destPostal > 0) {
            $payload['destination_postal_code'] = $destPostal;
        }

        $rateSignature = md5(json_encode([
            'origin_area' => $originAreaId,
            'origin_postal' => $originPostal,
            'dest_area' => $destAreaId,
            'dest_postal' => $destPostal,
            'couriers' => (string) $payload['couriers'],
            'items' => array_map(fn (array $i) => [$i['weight'], $i['quantity'], $i['value']], $payload['items']),
        ]));

        return SafeCache::remember('biteship:rates:' . $rateSignature, 600, function () use ($payload) {
            $data = $this->request('post', '/rates/couriers', $payload);

            return collect($data['pricing'] ?? [])
                ->map(function (array $rate) {
                    $code = strtolower((string) ($rate['courier_code'] ?? $rate['company'] ?? ''));
                    $serviceCode = strtolower((string) ($rate['courier_service_code'] ?? $rate['type'] ?? 'reg'));
                    $duration = (string) ($rate['duration'] ?? '');
                    $range = $rate['shipment_duration_range'] ?? $duration;

                    return [
                        'courier_code' => $code,
                        'courier_name' => (string) ($rate['courier_name'] ?? strtoupper($code)),
                        'courier_service_code' => $serviceCode,
                        'courier_service_name' => (string) ($rate['courier_service_name'] ?? strtoupper($serviceCode)),
                        'description' => (string) ($rate['description'] ?? ''),
                        'service_type' => (string) ($rate['service_type'] ?? 'standard'),
                        'duration' => $duration,
                        'estimated_days' => $this->parseEstimatedDays($range),
                        'price' => (int) ($rate['price'] ?? 0),
                    ];
                })
                ->filter(fn (array $rate) => $rate['courier_code'] !== '' && $rate['price'] >= 0)
                ->sortBy('price')
                ->values()
                ->all();
        });
    }

    /**
     * Create a shipping order & request courier booking/waybill via Biteship Orders API.
     */
    public function createOrder(Order $order, array $options = []): array
    {
        $order->loadMissing('items.product', 'user', 'shipment');

        $courierCompany = strtolower(trim((string) ($options['courier_code'] ?? $order->shipment?->courier_code ?? $order->shipping_courier ?: 'jne')));
        $courierType = strtolower(trim((string) ($options['courier_service'] ?? $order->shipment?->courier_service ?? $order->shipping_service ?: 'reg')));

        $originPostal = (int) ($options['origin_postal_code'] ?? $order->shipment?->origin_postal_code ?? config('services.biteship.origin_postal_code', 10220));
        $originAreaId = trim((string) ($options['origin_area_id'] ?? config('services.biteship.origin_area_id')));

        $destPostal = (int) preg_replace('/\D/', '', (string) $order->shipping_postal_code);
        $destAreaId = trim((string) ($options['destination_area_id'] ?? $order->shipment?->destination_area_id ?? ''));

        if ($destAreaId === '' && $destPostal <= 0) {
            throw new RuntimeException('Kode pos tujuan pesanan tidak valid untuk dikirim ke Biteship.');
        }

        $totalWeight = isset($options['weight'])
            ? max(1, (int) $options['weight'])
            : max(OrderShipmentService::DEFAULT_ITEM_WEIGHT_GRAMS, (int) ($order->shipment?->weight ?? 0));

        $payload = [
            'shipper_contact_name' => (string) config('services.biteship.shipper_name', 'NAPIRIPU Store'),
            'shipper_contact_phone' => (string) config('services.biteship.shipper_phone', '081234567890'),
            'shipper_contact_email' => (string) config('services.biteship.shipper_email', 'napiripu.store@gmail.com'),
            'shipper_organization' => (string) config('app.name', 'NAPIRIPU Store'),
            'origin_contact_name' => (string) config('services.biteship.shipper_name', 'NAPIRIPU Store'),
            'origin_contact_phone' => (string) config('services.biteship.shipper_phone', '081234567890'),
            'origin_address' => (string) config('services.biteship.origin_address', 'Jakarta Pusat, DKI Jakarta'),
            'destination_contact_name' => (string) ($order->shipping_name ?: $order->user?->name ?: 'Customer'),
            'destination_contact_phone' => (string) ($order->shipping_phone ?: $order->user?->phone ?: '081234567890'),
            'destination_contact_email' => (string) ($order->user?->email ?: 'customer@napiripu.com'),
            'destination_address' => trim("{$order->shipping_address}, {$order->shipping_city}, {$order->shipping_province}"),
            'courier_company' => $courierCompany,
            'courier_type' => $courierType,
            'delivery_type' => 'now',
            'order_note' => Str::limit((string) ($options['notes'] ?? $order->notes ?? "Order {$order->order_number}"), 250, ''),
            'reference_id' => (string) $order->order_number,
            'items' => $this->buildOrderItems($order, $totalWeight),
        ];

        if ($originAreaId !== '') {
            $payload['origin_area_id'] = $originAreaId;
        }
        if ($originPostal > 0) {
            $payload['origin_postal_code'] = $originPostal;
        }
        if ($destAreaId !== '') {
            $payload['destination_area_id'] = $destAreaId;
        }
        if ($destPostal > 0) {
            $payload['destination_postal_code'] = $destPostal;
        }

        return $this->request('post', '/orders', $payload);
    }

    /**
     * Fetch live tracking or order snapshot from Biteship API for an existing shipment.
     */
    public function fetchShipmentTracking(Shipment $shipment): array
    {
        if (!empty($shipment->biteship_tracking_id)) {
            $data = $this->request('get', '/trackings/' . urlencode((string) $shipment->biteship_tracking_id));

            return $this->normalizeTrackingPayload($data);
        }

        if (!empty($shipment->biteship_order_id)) {
            $data = $this->request('get', '/orders/' . urlencode((string) $shipment->biteship_order_id));

            return $this->normalizeOrderAsTracking($data);
        }

        if (!empty($shipment->tracking_number) && !empty($shipment->courier_code)) {
            $waybill = urlencode((string) $shipment->tracking_number);
            $courier = urlencode(strtolower((string) $shipment->courier_code));
            $data = $this->request('get', "/trackings/{$waybill}/couriers/{$courier}");

            return $this->normalizeTrackingPayload($data);
        }

        throw new RuntimeException('Pengiriman ini belum memiliki ID Biteship maupun nomor resi untuk dilacak.');
    }

    /**
     * Check whether a webhook secret is configured for Biteship callbacks.
     */
    public function hasWebhookSecretConfigured(): bool
    {
        return trim((string) config('services.biteship.webhook_secret')) !== '';
    }

    /**
     * Validate Biteship webhook signature header (fail-closed when secret is missing).
     */
    public function verifyWebhookRequest(Request $request): bool
    {
        $secret = trim((string) config('services.biteship.webhook_secret'));
        if ($secret === '') {
            return false;
        }

        $headerName = (string) config('services.biteship.webhook_header', 'X-Biteship-Signature');
        $incoming = trim((string) $request->header($headerName, ''));
        if ($incoming === '') {
            return false;
        }

        $normalized = preg_replace('/^sha256=/i', '', $incoming) ?? $incoming;
        if (hash_equals($secret, $incoming) || hash_equals($secret, $normalized)) {
            return true;
        }

        $rawBody = (string) $request->getContent();
        $hmacHex = hash_hmac('sha256', $rawBody, $secret);
        $hmacBase64 = base64_encode(hash_hmac('sha256', $rawBody, $secret, true));

        return hash_equals($hmacHex, $normalized) || hash_equals($hmacBase64, $incoming);
    }

    private function request(string $method, string $path, array $payload = []): array
    {
        $client = $this->client();
        $url = $this->baseUrl() . $path;

        $response = match (strtolower($method)) {
            'get' => $client->get($url, $payload),
            'post' => $client->post($url, $payload),
            default => throw new RuntimeException("HTTP method {$method} tidak didukung."),
        };

        $data = $response->json() ?? [];

        if ($response->failed() || (isset($data['success']) && $data['success'] === false)) {
            $message = $data['error'] ?? $data['message'] ?? "Biteship API error ({$response->status()}).";
            throw new RuntimeException("Biteship: {$message}");
        }

        return $data;
    }

    private function client(): PendingRequest
    {
        $apiKey = trim((string) config('services.biteship.api_key'));
        if ($apiKey === '') {
            throw new RuntimeException('API Key Biteship (BITESHIP_API_KEY) belum dikonfigurasi di file .env.');
        }

        return Http::withToken($apiKey)
            ->acceptJson()
            ->asJson()
            ->timeout(15);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function normalizeRateItems(array $params): array
    {
        if (!empty($params['items']) && is_array($params['items'])) {
            return collect($params['items'])
                ->map(fn (array $item) => [
                    'name' => Str::limit((string) ($item['name'] ?? 'K-Pop Merchandise'), 100, ''),
                    'description' => Str::limit((string) ($item['description'] ?? 'Merchandise'), 100, ''),
                    'value' => max(1, (int) ($item['value'] ?? 50000)),
                    'length' => max(1, (int) ($item['length'] ?? 20)),
                    'width' => max(1, (int) ($item['width'] ?? 15)),
                    'height' => max(1, (int) ($item['height'] ?? 5)),
                    'weight' => max(1, (int) ($item['weight'] ?? OrderShipmentService::DEFAULT_ITEM_WEIGHT_GRAMS)),
                    'quantity' => max(1, (int) ($item['quantity'] ?? 1)),
                ])
                ->values()
                ->all();
        }

        return [[
            'name' => 'NAPIRIPU K-Pop Merchandise',
            'description' => 'Paket Merchandise',
            'value' => max(1, (int) ($params['value'] ?? 100000)),
            'length' => 20,
            'width' => 15,
            'height' => 5,
            'weight' => max(1, (int) ($params['weight'] ?? OrderShipmentService::DEFAULT_ITEM_WEIGHT_GRAMS)),
            'quantity' => 1,
        ]];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildOrderItems(Order $order, int $fallbackTotalWeight): array
    {
        if ($order->items->isEmpty()) {
            return [[
                'name' => 'Order ' . $order->order_number,
                'description' => 'NAPIRIPU Merchandise',
                'value' => max(1, (int) $order->subtotal ?: 50000),
                'length' => 20,
                'width' => 15,
                'height' => 5,
                'weight' => max(1, $fallbackTotalWeight),
                'quantity' => 1,
            ]];
        }

        $items = [];
        foreach ($order->items as $item) {
            $unitWeight = max(1, (int) ($item->product?->weight ?: OrderShipmentService::DEFAULT_ITEM_WEIGHT_GRAMS));
            $items[] = [
                'name' => Str::limit((string) ($item->product_name ?: 'K-Pop Merchandise'), 100, ''),
                'description' => 'Merchandise',
                'value' => max(1, (int) $item->price),
                'length' => 20,
                'width' => 15,
                'height' => 5,
                'weight' => $unitWeight,
                'quantity' => max(1, (int) $item->quantity),
            ];
        }

        return $items;
    }

    private function parseEstimatedDays(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            return max(1, (int) $value);
        }

        $text = strtolower((string) $value);
        if (str_contains($text, 'hour') || str_contains($text, 'jam')) {
            return 1;
        }

        if (preg_match_all('/\d+/', $text, $matches) && !empty($matches[0])) {
            return max(1, (int) max(array_map('intval', $matches[0])));
        }

        return null;
    }

    private function normalizeTrackingPayload(array $data): array
    {
        return [
            'biteship_order_id' => $data['order_id'] ?? null,
            'biteship_tracking_id' => $data['id'] ?? null,
            'tracking_number' => $data['waybill_id'] ?? ($data['courier']['waybill_id'] ?? null),
            'tracking_url' => Shipment::sanitizeTrackingUrl($data['link'] ?? ($data['courier']['link'] ?? null)),
            'status' => $this->mapStatus($data['status'] ?? null),
            'raw_status' => $data['status'] ?? null,
            'history' => is_array($data['history'] ?? null) ? $data['history'] : [],
            'raw' => $data,
        ];
    }

    private function normalizeOrderAsTracking(array $data): array
    {
        $courier = is_array($data['courier'] ?? null) ? $data['courier'] : [];

        return [
            'biteship_order_id' => $data['id'] ?? null,
            'biteship_tracking_id' => $courier['tracking_id'] ?? null,
            'tracking_number' => $courier['waybill_id'] ?? null,
            'tracking_url' => Shipment::sanitizeTrackingUrl($courier['link'] ?? null),
            'status' => $this->mapStatus($data['status'] ?? null),
            'raw_status' => $data['status'] ?? null,
            'history' => is_array($courier['history'] ?? null) ? $courier['history'] : [],
            'raw' => $data,
        ];
    }
}
