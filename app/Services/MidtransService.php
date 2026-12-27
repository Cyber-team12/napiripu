<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class MidtransService
{
    public const EXPIRY_MINUTES = 20;

    /**
     * Check whether Midtrans server credentials are configured.
     */
    public function isConfigured(): bool
    {
        return ! empty(config('services.midtrans.server_key'));
    }

    /**
     * Resolve Midtrans Core API base URL according to environment mode.
     */
    public function baseUrl(): string
    {
        return config('services.midtrans.is_production')
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';
    }

    /**
     * Charge a dynamic QRIS transaction with 20-minute expiry via Midtrans Core API.
     */
    public function createQrisCharge(Order $order): array
    {
        $payload = $this->buildBaseChargePayload($order, 'qris', self::EXPIRY_MINUTES, 'minute');
        $payload['qris'] = [
            'acquirer' => 'gopay',
        ];

        return $this->sendChargeRequest($payload, 'Gagal membuat transaksi QRIS Midtrans.');
    }

    /**
     * Charge a BCA Virtual Account transaction with 20-minute expiry via Midtrans Core API.
     */
    public function createBcaVaCharge(Order $order): array
    {
        $payload = $this->buildBaseChargePayload($order, 'bank_transfer', self::EXPIRY_MINUTES, 'minute');
        $payload['bank_transfer'] = [
            'bank' => 'bca',
        ];

        return $this->sendChargeRequest($payload, 'Gagal membuat transaksi BCA Virtual Account Midtrans.');
    }

    private function buildBaseChargePayload(
        Order $order,
        string $paymentType,
        int $expiryDuration,
        string $expiryUnit
    ): array {
        $order->loadMissing('items', 'user');

        return [
            'payment_type' => $paymentType,
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => (int) $order->total,
            ],
            'custom_expiry' => [
                'order_time' => $order->created_at->timezone('Asia/Jakarta')->format('Y-m-d H:i:s O'),
                'expiry_duration' => $expiryDuration,
                'unit' => $expiryUnit,
            ],
            'item_details' => $this->buildItemDetails($order),
            'customer_details' => [
                'first_name' => Str::limit((string) $order->shipping_name, 50, ''),
                'email' => $order->user?->email ?? 'customer@napiripu.com',
                'phone' => (string) $order->shipping_phone,
            ],
        ];
    }

    private function sendChargeRequest(array $payload, string $defaultError): array
    {
        $serverKey = (string) config('services.midtrans.server_key');
        if ($serverKey === '') {
            throw new RuntimeException('Midtrans Server Key (MIDTRANS_SERVER_KEY) belum dikonfigurasi di file .env.');
        }

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->asJson()
            ->timeout(15)
            ->post($this->baseUrl().'/v2/charge', $payload);

        $data = $response->json() ?? [];
        $statusCode = (int) ($data['status_code'] ?? $response->status());

        if (! $response->successful() || ! in_array($statusCode, [200, 201], true)
            || ! is_string($data['transaction_id'] ?? null) || trim($data['transaction_id']) === ''
            || in_array($data['transaction_status'] ?? null, ['cancel', 'deny', 'expire', 'failure'], true)) {
            $message = $data['status_message'] ?? $defaultError;
            throw new RuntimeException("Midtrans error ({$statusCode}): {$message}");
        }

        return $data;
    }

    /**
     * Fetch current transaction status directly from Midtrans Core API.
     */
    public function getTransactionStatus(string $orderNumber): array
    {
        $serverKey = (string) config('services.midtrans.server_key');
        if ($serverKey === '') {
            throw new RuntimeException('Midtrans Server Key (MIDTRANS_SERVER_KEY) belum dikonfigurasi di file .env.');
        }

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->timeout(10)
            ->get($this->baseUrl().'/v2/'.urlencode($orderNumber).'/status');

        $data = $response->json() ?? [];
        $statusCode = (int) ($data['status_code'] ?? $response->status());
        $transactionStatus = $data['transaction_status'] ?? null;
        // A successful status lookup can report a transaction that already expired.
        $expired = $statusCode === 407 && $transactionStatus === 'expire';
        if (! $response->successful() || (! $expired && ($statusCode < 200 || $statusCode >= 300))
            || ! is_string($transactionStatus) || trim($transactionStatus) === '') {
            $message = $data['status_message'] ?? 'Gagal memeriksa status transaksi Midtrans.';
            throw new RuntimeException($message);
        }

        return $data;
    }

    /**
     * Verify SHA-512 webhook signature key from Midtrans notification payload.
     */
    public function verifySignature(array $payload): bool
    {
        $serverKey = (string) config('services.midtrans.server_key');
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');

        if ($serverKey === '' || $orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);

        return hash_equals($expected, $signatureKey);
    }

    /**
     * Extract hosted QR code image URL from Midtrans Core API response actions.
     */
    public function extractQrCodeUrl(?array $midtransResponse): ?string
    {
        $actions = $midtransResponse['actions'] ?? [];
        if (! is_array($actions)) {
            return null;
        }

        foreach ($actions as $action) {
            if (in_array($action['name'] ?? null, ['generate-qr-code', 'generate-qr-code-v2'], true) && ! empty($action['url'])) {
                return $action['url'];
            }
        }

        return null;
    }

    /**
     * Extract BCA Virtual Account number from Midtrans bank_transfer response payload.
     */
    public function extractBcaVaNumber(?array $midtransResponse): ?string
    {
        $vaNumbers = $midtransResponse['va_numbers'] ?? [];
        if (! is_array($vaNumbers)) {
            return null;
        }

        foreach ($vaNumbers as $entry) {
            if (($entry['bank'] ?? null) === 'bca' && ! empty($entry['va_number'])) {
                return (string) $entry['va_number'];
            }
        }

        $firstVa = $vaNumbers[0]['va_number'] ?? null;

        return ! empty($firstVa) ? (string) $firstVa : null;
    }

    /**
     * Build Midtrans item_details matching exact transaction_details.gross_amount.
     */
    private function buildItemDetails(Order $order): array
    {
        $details = [];

        foreach ($order->items as $item) {
            $details[] = [
                'id' => 'PROD-'.$item->product_id,
                'price' => (int) $item->price,
                'quantity' => (int) $item->quantity,
                'name' => Str::limit((string) $item->product_name, 50, ''),
            ];
        }

        if ((int) $order->shipping_cost > 0) {
            $details[] = [
                'id' => 'SHIPPING',
                'price' => (int) $order->shipping_cost,
                'quantity' => 1,
                'name' => Str::limit('Ongkos Kirim ('.strtoupper((string) $order->shipping_courier).')', 50, ''),
            ];
        }

        if ((int) $order->discount_amount > 0) {
            $details[] = [
                'id' => 'DISCOUNT',
                'price' => -(int) $order->discount_amount,
                'quantity' => 1,
                'name' => 'Diskon Promo',
            ];
        }

        $sum = array_sum(array_map(fn (array $row) => $row['price'] * $row['quantity'], $details));
        if ($sum !== (int) $order->total) {
            return [[
                'id' => $order->order_number,
                'price' => (int) $order->total,
                'quantity' => 1,
                'name' => 'Pesanan '.$order->order_number,
            ]];
        }

        return $details;
    }
}
