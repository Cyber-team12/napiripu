<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Shipment;
use App\Support\SafeCache;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class OrderShipmentService
{
    public const DEFAULT_ITEM_WEIGHT_GRAMS = 250;

    private const FALLBACK_SERVICES = [
        'jne' => ['service' => 'reg', 'duration' => '2 - 3 hari', 'price' => 15000],
        'jnt' => ['service' => 'ez', 'duration' => '2 - 3 hari', 'price' => 12000],
        'sicepat' => ['service' => 'reg', 'duration' => '1 - 2 hari', 'price' => 13000],
        'anteraja' => ['service' => 'reg', 'duration' => '2 - 3 hari', 'price' => 11000],
    ];

    public const COURIERS = [
        'jne' => 'JNE Express',
        'jnt' => 'J&T Express',
        'sicepat' => 'SiCepat',
        'anteraja' => 'AnterAja',
        'pos' => 'POS Indonesia',
        'tiki' => 'TIKI',
        'ninja' => 'Ninja Xpress',
        'lion' => 'Lion Parcel',
        'idexpress' => 'ID Express',
        'paxel' => 'Paxel',
        'gosend' => 'GoSend',
        'grab' => 'GrabExpress',
    ];

    public const STATUS_LABELS = [
        'pending' => 'Menunggu Pickup / Resi',
        'picked_up' => 'Dijemput Kurir',
        'in_transit' => 'Dalam Pengiriman',
        'delivered' => 'Terkirim ke Penerima',
        'returned' => 'Dikembalikan (Retur)',
    ];

    public function __construct(private readonly ?BiteshipService $biteship = null) {}

    protected function biteshipClient(): BiteshipService
    {
        return $this->biteship ?? app(BiteshipService::class);
    }

    /**
     * Courier options for select inputs in checkout and admin forms.
     *
     * @return array<int, array{code: string, name: string}>
     */
    public function courierOptions(): array
    {
        return collect(self::COURIERS)
            ->map(fn (string $name, string $code) => ['code' => $code, 'name' => $name])
            ->values()
            ->all();
    }

    public static function fallbackCouriers(): array
    {
        $options = [];
        foreach (self::FALLBACK_SERVICES as $courier => $rate) {
            $options[] = [
                'key' => $courier.'-'.$rate['service'],
                'courier_code' => $courier,
                'courier_name' => self::COURIERS[$courier],
                'courier_service_code' => $rate['service'],
                'courier_service_name' => strtoupper($rate['service']),
                'duration' => $rate['duration'],
                'price' => $rate['price'],
            ];
        }

        return $options;
    }

    public static function fallbackPrice(string $courier): int
    {
        // POS can be selected from a live quote but is not a default checkout option.
        if ($courier === 'pos') {
            return 10000;
        }

        return self::FALLBACK_SERVICES[$courier]['price'] ?? self::FALLBACK_SERVICES['jne']['price'];
    }

    /**
     * Resolve human-readable courier name from courier code.
     */
    public function resolveCourierName(?string $code): string
    {
        $normalized = strtolower(trim((string) $code));

        return self::COURIERS[$normalized] ?? strtoupper($normalized ?: 'JNE');
    }

    /**
     * Calculate package total weight in grams for an order.
     */
    public function calculateOrderWeight(Order $order): int
    {
        $order->loadMissing('items.product');

        $totalWeight = 0;
        foreach ($order->items as $item) {
            $unitWeight = max(1, (int) ($item->product?->weight ?: self::DEFAULT_ITEM_WEIGHT_GRAMS));
            $totalWeight += $unitWeight * max(1, (int) $item->quantity);
        }

        return max(self::DEFAULT_ITEM_WEIGHT_GRAMS, $totalWeight);
    }

    /**
     * Calculate package total weight in grams for a shopping cart.
     */
    public function calculateCartWeight(?Cart $cart): int
    {
        if (! $cart) {
            return self::DEFAULT_ITEM_WEIGHT_GRAMS;
        }

        $cart->loadMissing('items.product');

        $totalWeight = 0;
        foreach ($cart->items as $item) {
            $unitWeight = max(1, (int) ($item->product?->weight ?: self::DEFAULT_ITEM_WEIGHT_GRAMS));
            $totalWeight += $unitWeight * max(1, (int) $item->quantity);
        }

        return max(self::DEFAULT_ITEM_WEIGHT_GRAMS, $totalWeight);
    }

    private function assertCanManageShipment(Order $order): void
    {
        if (! $order->hasConfirmedPayment()) {
            throw ValidationException::withMessages([
                'order_id' => 'Pengiriman hanya bisa diproses untuk pesanan yang masih berlaku dan sudah lunas.',
            ]);
        }
    }

    public function ensureShipmentForOrder(Order $order, array $overrides = []): Shipment
    {
        return DB::transaction(function () use ($order, $overrides) {
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            $this->assertCanManageShipment($order);

            $existing = Shipment::where('order_id', $order->id)
                ->lockForUpdate()
                ->first();

            if ($existing) {
                if (! empty($overrides['update_if_exists'])) {
                    return $this->updateShipment($existing, $overrides);
                }

                return $existing;
            }

            $courierCode = strtolower(trim((string) ($overrides['courier_code'] ?? $order->shipping_courier ?: 'jne')));
            $courierName = $overrides['courier_name'] ?? $this->resolveCourierName($courierCode);
            $courierService = $overrides['courier_service'] ?? ($order->shipping_service ?: 'REG');
            $trackingNumber = $this->normalizeNullableString($overrides['tracking_number'] ?? null);
            $status = $overrides['status'] ?? 'pending';
            $weight = max(1, (int) ($overrides['weight'] ?? $this->calculateOrderWeight($order)));
            $shippingCost = (int) ($overrides['shipping_cost'] ?? $order->shipping_cost);

            $shippedAt = in_array($status, ['picked_up', 'in_transit', 'delivered'], true) ? now() : null;
            $deliveredAt = $status === 'delivered' ? now() : null;

            $initialNote = $this->normalizeNullableString($overrides['history_note'] ?? null)
                ?? $this->normalizeNullableString($overrides['notes'] ?? null)
                ?? ($trackingNumber
                    ? "Data pengiriman dibuat dengan resi {$trackingNumber}."
                    : 'Data pengiriman dibuat dan menunggu penjemputan kurir.');

            $history = [[
                'status' => $status,
                'label' => self::STATUS_LABELS[$status] ?? ucfirst($status),
                'note' => $initialNote,
                'location' => $overrides['history_location'] ?? 'Gudang NAPIRIPU',
                'updated_at' => now()->toIso8601String(),
            ]];

            $shipment = Shipment::create([
                'order_id' => $order->id,
                'courier_code' => $courierCode,
                'courier_name' => $courierName,
                'courier_service' => $courierService,
                'tracking_number' => $trackingNumber,
                'origin_postal_code' => $this->normalizeNullableString($overrides['origin_postal_code'] ?? config('services.biteship.origin_postal_code')),
                'destination_area_id' => $this->normalizeNullableString($overrides['destination_area_id'] ?? $order->shipping_area_id),
                'shipping_cost' => $shippingCost,
                'weight' => $weight,
                'estimated_days' => isset($overrides['estimated_days']) ? (int) $overrides['estimated_days'] : null,
                'status' => $status,
                'shipped_at' => $shippedAt,
                'delivered_at' => $deliveredAt,
                'tracking_history' => $history,
                'notes' => $this->normalizeNullableString($overrides['notes'] ?? null),
            ]);

            $this->syncOrderWithShipment($order, $shipment, ! empty($overrides['promote_order']));

            return $shipment;
        });
    }

    /**
     * Create a real Biteship order for shipment pickup/waybill and persist its metadata.
     */
    public function bookWithBiteship(Order $order, array $overrides = []): Shipment
    {
        // Keep the 15-second HTTP request outside a database transaction. All workers share cache_locks.
        $lock = Cache::store('database')->lock('biteship:booking:'.$order->id, 60);
        $booking = $lock->get(fn () => $this->submitBooking($order, $overrides));
        if ($booking === false) {
            throw new RuntimeException('Booking Biteship untuk pesanan ini sedang diproses.');
        }

        return $booking;
    }

    private function submitBooking(Order $order, array $overrides): Shipment
    {
        $shipment = $this->ensureShipmentForOrder($order, [
            ...$overrides,
            'promote_order' => true,
            'update_if_exists' => ! empty($overrides),
        ]);

        if (! empty($shipment->biteship_order_id)) {
            return $this->syncTrackingFromBiteship($shipment);
        }

        $response = $this->biteshipClient()->createOrder($order->fresh(['items.product', 'user', 'shipment']), $overrides);
        $courier = is_array($response['courier'] ?? null) ? $response['courier'] : [];
        $biteshipOrderId = $this->normalizeNullableString($response['id'] ?? null);
        if ($biteshipOrderId === null) {
            throw new RuntimeException('ID booking belum diterima. Periksa pesanan di Biteship sebelum mencoba lagi.');
        }

        $waybill = $this->normalizeNullableString($courier['waybill_id'] ?? null);

        $defaultNote = $waybill
            ? "Booking Biteship berhasil ({$biteshipOrderId}) · Resi: {$waybill}."
            : "Booking Biteship berhasil ({$biteshipOrderId}). Menunggu nomor resi kurir.";

        return $this->applyBiteshipTrackingSnapshot($shipment, [
            'biteship_order_id' => $biteshipOrderId,
            'biteship_tracking_id' => $courier['tracking_id'] ?? null,
            'tracking_number' => $waybill,
            'tracking_url' => $courier['link'] ?? null,
            'origin_postal_code' => $response['origin']['postal_code'] ?? config('services.biteship.origin_postal_code'),
            'destination_area_id' => $response['destination']['area_id'] ?? ($overrides['destination_area_id'] ?? null),
            'shipping_cost' => isset($response['price']) && is_numeric($response['price']) ? (int) $response['price'] : null,
            'courier_code' => $courier['company'] ?? $shipment->courier_code,
            'courier_service' => $courier['type'] ?? $shipment->courier_service,
            'status' => $this->biteshipClient()->mapStatus($response['status'] ?? 'confirmed'),
            'history' => is_array($courier['history'] ?? null) ? $courier['history'] : [],
            'raw' => $response,
        ], $defaultNote, isBooking: true);
    }

    /**
     * Pull latest tracking checkpoints and status from Biteship API into local shipment.
     */
    public function syncTrackingFromBiteship(Shipment $shipment): Shipment
    {
        $snapshot = $this->biteshipClient()->fetchShipmentTracking($shipment);

        return $this->applyBiteshipTrackingSnapshot(
            $shipment,
            $snapshot,
            'Sinkronisasi status terbaru dari Biteship.'
        );
    }

    /**
     * Match incoming Biteship webhook payload to a shipment using exact Biteship/courier identifiers.
     */
    public function handleBiteshipWebhook(array $payload): ?Shipment
    {
        $biteshipOrderId = $this->normalizeNullableString($payload['order_id'] ?? null);
        $trackingId = $this->normalizeNullableString($payload['courier_tracking_id'] ?? $payload['tracking_id'] ?? null);
        $waybillId = $this->normalizeNullableString($payload['waybill_id'] ?? $payload['courier_waybill_id'] ?? null);

        if ($biteshipOrderId === null && $trackingId === null && $waybillId === null) {
            return null;
        }

        $shipment = Shipment::query()
            ->where(function ($query) use ($biteshipOrderId, $trackingId, $waybillId) {
                if ($biteshipOrderId !== null) {
                    $query->orWhere('biteship_order_id', $biteshipOrderId);
                }
                if ($trackingId !== null) {
                    $query->orWhere('biteship_tracking_id', $trackingId);
                }
                if ($waybillId !== null) {
                    $query->orWhere('tracking_number', $waybillId);
                }
            })
            ->limit(20)
            ->get()
            ->first(function (Shipment $candidate) use ($biteshipOrderId, $trackingId, $waybillId): bool {
                $pairs = [
                    ['biteship_order_id', $biteshipOrderId],
                    ['biteship_tracking_id', $trackingId],
                    ['tracking_number', $waybillId],
                ];

                foreach ($pairs as [$field, $incoming]) {
                    $existing = $this->normalizeNullableString($candidate->{$field});
                    if ($incoming !== null && $existing !== null && $existing !== $incoming) {
                        return false;
                    }
                }

                return true;
            });

        if (! $shipment) {
            return null;
        }

        $rawStatus = $this->normalizeNullableString($payload['status'] ?? null);
        $mappedStatus = $rawStatus !== null
            ? $this->biteshipClient()->mapStatus($rawStatus)
            : $shipment->status;

        $event = (string) ($payload['event'] ?? 'order.status');

        $fallbackNote = match ($event) {
            'order.waybill_id' => $waybillId
                ? "Nomor resi resmi diterbitkan oleh kurir: {$waybillId}."
                : 'Nomor resi pengiriman diperbarui via Biteship.',
            default => 'Update webhook Biteship: '.(self::STATUS_LABELS[$mappedStatus] ?? $mappedStatus).'.',
        };

        return $this->applyBiteshipTrackingSnapshot($shipment, [
            'biteship_order_id' => $biteshipOrderId,
            'biteship_tracking_id' => $trackingId,
            'tracking_number' => $waybillId,
            'tracking_url' => Shipment::sanitizeTrackingUrl($payload['link'] ?? null),
            'status' => $mappedStatus,
            'history' => is_array($payload['history'] ?? null) ? $payload['history'] : [],
            'raw' => $payload,
        ], $fallbackNote);
    }

    private function preventStatusRegression(string $currentStatus, string $incomingStatus): string
    {
        if ($currentStatus === 'delivered') {
            return 'delivered';
        }

        if ($currentStatus === 'returned') {
            return 'returned';
        }

        if ($currentStatus === 'in_transit' && in_array($incomingStatus, ['pending', 'picked_up'], true)) {
            return 'in_transit';
        }

        if ($currentStatus === 'picked_up' && $incomingStatus === 'pending') {
            return 'picked_up';
        }

        return $incomingStatus;
    }

    /**
     * Update shipment fields, append structured tracking history, and synchronize order status.
     */
    public function updateShipment(Shipment $shipment, array $data): Shipment
    {
        return DB::transaction(function () use ($shipment, $data) {
            /** @var Shipment $locked */
            $locked = $this->lockShipmentWithOrder($shipment);
            $this->assertCanManageShipment($locked->order);

            $oldStatus = $locked->status;
            $oldTracking = $locked->tracking_number;

            $newStatus = $data['status'] ?? $oldStatus;
            $courierCode = strtolower(trim((string) ($data['courier_code'] ?? $locked->courier_code ?: 'jne')));
            $courierName = $data['courier_name'] ?? $this->resolveCourierName($courierCode);
            $courierService = array_key_exists('courier_service', $data)
                ? ($this->normalizeNullableString($data['courier_service']) ?? 'REG')
                : ($locked->courier_service ?: 'REG');

            $trackingNumber = array_key_exists('tracking_number', $data)
                ? $this->normalizeNullableString($data['tracking_number'])
                : $locked->tracking_number;

            $weight = isset($data['weight']) ? max(1, (int) $data['weight']) : ($locked->weight ?: self::DEFAULT_ITEM_WEIGHT_GRAMS);
            $estimatedDays = array_key_exists('estimated_days', $data)
                ? ($data['estimated_days'] !== null && $data['estimated_days'] !== '' ? (int) $data['estimated_days'] : null)
                : $locked->estimated_days;
            $notes = array_key_exists('notes', $data)
                ? $this->normalizeNullableString($data['notes'])
                : $locked->notes;

            $shippedAt = $locked->shipped_at;
            $deliveredAt = $locked->delivered_at;

            if (in_array($newStatus, ['picked_up', 'in_transit'], true)) {
                $shippedAt = $shippedAt ?? now();
            }
            if ($newStatus === 'delivered') {
                $shippedAt = $shippedAt ?? now();
                $deliveredAt = $deliveredAt ?? now();
            }

            $history = is_array($locked->tracking_history) ? $locked->tracking_history : [];
            $customNote = $this->normalizeNullableString($data['history_note'] ?? null);
            $customLocation = $this->normalizeNullableString($data['history_location'] ?? null) ?? 'Update Pengiriman';

            if ($newStatus !== $oldStatus || ($trackingNumber !== $oldTracking && $trackingNumber !== null) || $customNote !== null) {
                $eventNote = $customNote ?? match (true) {
                    $trackingNumber !== $oldTracking && $trackingNumber !== null && $newStatus === $oldStatus => "Nomor resi {$trackingNumber} ditambahkan ({$courierName}).",
                    $newStatus === 'picked_up' => "Paket telah dijemput kurir {$courierName}.",
                    $newStatus === 'in_transit' => "Paket dalam perjalanan menuju alamat tujuan ({$courierName}).",
                    $newStatus === 'delivered' => 'Paket telah diterima di alamat tujuan.',
                    $newStatus === 'returned' => 'Paket dikembalikan ke pengirim.',
                    default => 'Status pengiriman diperbarui ke '.(self::STATUS_LABELS[$newStatus] ?? $newStatus).'.',
                };

                $history[] = [
                    'status' => $newStatus,
                    'label' => self::STATUS_LABELS[$newStatus] ?? ucfirst($newStatus),
                    'note' => $eventNote,
                    'location' => $customLocation,
                    'updated_at' => now()->toIso8601String(),
                ];
            }

            $locked->update([
                'courier_code' => $courierCode,
                'courier_name' => $courierName,
                'courier_service' => $courierService,
                'tracking_number' => $trackingNumber,
                'weight' => $weight,
                'estimated_days' => $estimatedDays,
                'status' => $newStatus,
                'shipped_at' => $shippedAt,
                'delivered_at' => $deliveredAt,
                'tracking_history' => $history,
                'notes' => $notes,
            ]);

            if ($locked->order) {
                $this->syncOrderWithShipment($locked->order, $locked, false);
            }

            return $locked->fresh('order');
        });
    }

    private function lockShipmentWithOrder(Shipment $shipment): Shipment
    {
        // Payment confirmation also locks the order before touching its shipment.
        $order = Order::whereKey($shipment->order_id)->lockForUpdate()->firstOrFail();

        return $order->shipment()->whereKey($shipment->id)->lockForUpdate()->firstOrFail()
            ->setRelation('order', $order);
    }

    private function applyBiteshipTrackingSnapshot(
        Shipment $shipment, array $snapshot, ?string $fallbackNote = null, bool $isBooking = false
    ): Shipment {
        return DB::transaction(function () use ($shipment, $snapshot, $fallbackNote, $isBooking) {
            /** @var Shipment $locked */
            $locked = $this->lockShipmentWithOrder($shipment);
            // A webhook may have advanced the shipment while the tracking request was in flight.
            $requestedStatus = $snapshot['status'] ?? $locked->status;
            $newStatus = $this->preventStatusRegression($locked->status, $requestedStatus);
            if ($newStatus !== $requestedStatus) {
                if (! $isBooking) {
                    return $locked;
                }

                // Save the new booking identifiers without appending the older status to the timeline.
                $snapshot['history'] = [];
                $fallbackNote = null;
            }

            $courierCode = strtolower(trim((string) ($snapshot['courier_code'] ?? $locked->courier_code ?: 'jne')));
            $courierName = $this->resolveCourierName($courierCode);
            $courierService = $this->normalizeNullableString($snapshot['courier_service'] ?? null)
                ? strtoupper((string) $snapshot['courier_service'])
                : ($locked->courier_service ?: 'REG');

            $waybill = $this->normalizeNullableString($snapshot['tracking_number'] ?? null) ?? $locked->tracking_number;
            $biteshipOrderId = $this->normalizeNullableString($snapshot['biteship_order_id'] ?? null) ?? $locked->biteship_order_id;
            $biteshipTrackingId = $this->normalizeNullableString($snapshot['biteship_tracking_id'] ?? null) ?? $locked->biteship_tracking_id;
            $trackingUrl = $this->normalizeNullableString($snapshot['tracking_url'] ?? null) ?? $locked->tracking_url;
            $originPostal = $this->normalizeNullableString($snapshot['origin_postal_code'] ?? null) ?? $locked->origin_postal_code;
            $destAreaId = $this->normalizeNullableString($snapshot['destination_area_id'] ?? null) ?? $locked->destination_area_id;

            $shippedAt = $locked->shipped_at;
            $deliveredAt = $locked->delivered_at;
            if (in_array($newStatus, ['picked_up', 'in_transit'], true)) {
                $shippedAt = $shippedAt ?? now();
            }
            if ($newStatus === 'delivered') {
                $shippedAt = $shippedAt ?? now();
                $deliveredAt = $deliveredAt ?? now();
            }

            $history = $this->mergeBiteshipHistory(
                is_array($locked->tracking_history) ? $locked->tracking_history : [],
                is_array($snapshot['history'] ?? null) ? $snapshot['history'] : [],
                $newStatus,
                $fallbackNote
            );

            $locked->update([
                'courier_code' => $courierCode,
                'courier_name' => $courierName,
                'courier_service' => $courierService,
                'tracking_number' => $waybill,
                'biteship_order_id' => $biteshipOrderId,
                'biteship_tracking_id' => $biteshipTrackingId,
                'tracking_url' => $trackingUrl,
                'origin_postal_code' => $originPostal,
                'destination_area_id' => $destAreaId,
                'status' => $newStatus,
                'shipped_at' => $shippedAt,
                'delivered_at' => $deliveredAt,
                'tracking_history' => $history,
                'biteship_response' => $snapshot['raw'] ?? $locked->biteship_response,
            ]);

            if ($locked->order) {
                $this->syncOrderWithShipment($locked->order, $locked, true);
            }

            return $locked->fresh('order');
        });
    }

    private function mergeBiteshipHistory(array $existing, array $remoteHistory, string $currentStatus, ?string $fallbackNote): array
    {
        $biteshipClient = $this->biteshipClient();
        $indexed = [];
        foreach ($existing as $entry) {
            $key = ($entry['status'] ?? '').'|'.($entry['note'] ?? '').'|'.($entry['updated_at'] ?? '');
            $indexed[$key] = true;
        }

        $addedRemote = false;
        foreach ($remoteHistory as $remote) {
            $mapped = $biteshipClient->mapStatus($remote['status'] ?? $currentStatus);
            $note = trim((string) ($remote['note'] ?? '')) ?: (self::STATUS_LABELS[$mapped] ?? $mapped);
            $updatedAt = (string) ($remote['updated_at'] ?? now()->toIso8601String());
            $key = "{$mapped}|{$note}|{$updatedAt}";

            if (! isset($indexed[$key])) {
                $existing[] = [
                    'status' => $mapped,
                    'label' => self::STATUS_LABELS[$mapped] ?? ucfirst($mapped),
                    'note' => $note,
                    'location' => 'Biteship',
                    'updated_at' => $updatedAt,
                ];
                $indexed[$key] = true;
                $addedRemote = true;
            }
        }

        if (! $addedRemote && $fallbackNote !== null) {
            $lastNote = end($existing)['note'] ?? null;
            if ($lastNote !== $fallbackNote) {
                $existing[] = [
                    'status' => $currentStatus,
                    'label' => self::STATUS_LABELS[$currentStatus] ?? ucfirst($currentStatus),
                    'note' => $fallbackNote,
                    'location' => 'Biteship',
                    'updated_at' => now()->toIso8601String(),
                ];
            }
        }

        return $existing;
    }

    private function syncOrderWithShipment(Order $order, Shipment $shipment, bool $promoteConfirmed): void
    {
        if (in_array($order->status, ['completed', 'delivered'], true) || ! $order->hasConfirmedPayment()) {
            return;
        }

        $orderUpdates = [
            'shipping_courier' => $shipment->courier_code,
            'shipping_service' => $shipment->courier_service,
        ];

        if (in_array($shipment->status, ['picked_up', 'in_transit'], true)) {
            $orderUpdates['status'] = 'shipped';
        } elseif ($shipment->status === 'delivered') {
            $orderUpdates['status'] = 'delivered';
        } elseif ($promoteConfirmed && $order->status === 'confirmed') {
            $orderUpdates['status'] = 'processing';
        }

        $order->update($orderUpdates);
        SafeCache::forgetAdminSummaries();
    }

    private function normalizeNullableString(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }
        $trimmed = trim((string) $value);

        return $trimmed === '' ? null : $trimmed;
    }
}
