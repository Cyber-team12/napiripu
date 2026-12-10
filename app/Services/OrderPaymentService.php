<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class OrderPaymentService
{
    private OrderShipmentService $orderShipmentService;

    public function __construct(?OrderShipmentService $orderShipmentService = null)
    {
        $this->orderShipmentService = $orderShipmentService ?? new OrderShipmentService();
    }
    /**
     * Cancel an unpaid pending order and atomically restore deducted product stock.
     */
    public function cancelAndRestoreStock(Order $order, string $paymentStatus = 'expired', ?array $midtransPayload = null): bool
    {
        return DB::transaction(function () use ($order, $paymentStatus, $midtransPayload) {
            $lockedOrder = Order::whereKey($order->id)
                ->with(['items', 'payment'])
                ->lockForUpdate()
                ->first();

            if (!$lockedOrder || $lockedOrder->status !== 'pending') {
                return false;
            }

            if ($lockedOrder->payment && $lockedOrder->payment->status !== 'pending') {
                return false;
            }

            foreach ($lockedOrder->items as $item) {
                $qty = (int) $item->quantity;
                Product::whereKey($item->product_id)->increment('stock', $qty);
                Product::whereKey($item->product_id)
                    ->where('sold_count', '>=', $qty)
                    ->decrement('sold_count', $qty);
            }

            $lockedOrder->update(['status' => 'cancelled']);

            if ($lockedOrder->payment) {
                $paymentData = ['status' => $paymentStatus];
                if ($midtransPayload) {
                    $paymentData['midtrans_response'] = array_merge(
                        $lockedOrder->payment->midtrans_response ?? [],
                        $midtransPayload
                    );
                }
                $lockedOrder->payment->update($paymentData);
            }

            return true;
        });
    }

    /**
     * Apply Midtrans transaction status updates idempotently inside a database transaction.
     */
    public function handleMidtransNotification(Order $order, array $payload): void
    {
        $txStatus = $payload['transaction_status'] ?? null;
        $fraudStatus = $payload['fraud_status'] ?? null;

        if ($txStatus === 'expire') {
            $this->cancelAndRestoreStock($order, 'expired', $payload);
            return;
        }

        if (in_array($txStatus, ['cancel', 'deny'], true)) {
            $this->cancelAndRestoreStock($order, 'failed', $payload);
            return;
        }

        DB::transaction(function () use ($order, $payload, $txStatus, $fraudStatus) {
            $lockedOrder = Order::whereKey($order->id)
                ->with('payment')
                ->lockForUpdate()
                ->first();

            if (!$lockedOrder || !$lockedOrder->payment) {
                return;
            }

            $payment = $lockedOrder->payment;
            $mergedResponse = array_merge($payment->midtrans_response ?? [], $payload);
            $txId = $payload['transaction_id'] ?? $payment->transaction_id;

            $isPaid = in_array($txStatus, ['settlement', 'capture'], true)
                && !in_array($fraudStatus, ['deny', 'challenge'], true);

            if ($isPaid) {
                if ($payment->status !== 'paid') {
                    $payment->update([
                        'status' => 'paid',
                        'paid_at' => now(),
                        'transaction_id' => $txId,
                        'midtrans_response' => $mergedResponse,
                    ]);
                }

                if ($lockedOrder->status === 'pending') {
                    $lockedOrder->update(['status' => 'confirmed']);
                }

                $this->orderShipmentService->ensureShipmentForOrder($lockedOrder, [
                    'history_note' => 'Pembayaran QRIS terkonfirmasi, pesanan siap diproses untuk pengiriman.',
                ]);
                return;
            }

            if ($txStatus === 'pending') {
                $payment->update([
                    'transaction_id' => $txId,
                    'midtrans_response' => $mergedResponse,
                ]);
            }
        });
    }

    /**
     * Cancel all pending QRIS orders whose payment expiry timestamp has passed.
     */
    public function cancelExpiredOrders(): int
    {
        $expiredPayments = Payment::where('status', 'pending')
            ->where('payment_method', 'qris')
            ->whereNotNull('expired_at')
            ->where('expired_at', '<=', now())
            ->whereHas('order', fn ($q) => $q->where('status', 'pending'))
            ->with('order')
            ->get();

        $cancelled = 0;
        foreach ($expiredPayments as $payment) {
            if ($payment->order && $this->cancelAndRestoreStock($payment->order, 'expired')) {
                $cancelled++;
            }
        }

        return $cancelled;
    }

    /**
     * Immediately cancel a single QRIS order if its pending payment deadline has passed.
     */
    public function cancelOrderIfExpired(Order $order): Order
    {
        $order->loadMissing('payment');

        if (
            $order->status === 'pending'
            && $order->payment
            && $order->payment->payment_method === 'qris'
            && $order->payment->status === 'pending'
            && $order->payment->expired_at
            && $order->payment->expired_at->isPast()
        ) {
            $this->cancelAndRestoreStock($order, 'expired');
            $order->refresh();
        }

        return $order;
    }

    /**
     * Enforce local expiry and, if still pending QRIS, synchronize status with Midtrans API.
     */
    public function syncOrderWithMidtrans(Order $order, MidtransService $midtrans, bool $throwOnError = false): Order
    {
        $order = $this->cancelOrderIfExpired($order);
        $order->load('payment');

        if (
            $order->status === 'pending'
            && $order->payment
            && $order->payment->status === 'pending'
            && $order->payment->payment_method === 'qris'
            && $midtrans->isConfigured()
        ) {
            try {
                $statusPayload = $midtrans->getTransactionStatus($order->order_number);
                $this->handleMidtransNotification($order, $statusPayload);
                $order->refresh()->load('payment');
            } catch (\Throwable $e) {
                if ($throwOnError) {
                    throw $e;
                }
            }
        }

        return $order;
    }

    /**
     * Sync pending QRIS orders (optionally scoped to a user) after cancelling expired ones.
     */
    public function syncPendingQrisOrders(MidtransService $midtrans, ?int $userId = null, int $limit = 10): void
    {
        $this->cancelExpiredOrders();

        if (!$midtrans->isConfigured()) {
            return;
        }

        $query = Order::where('status', 'pending')
            ->whereHas('payment', fn ($q) => $q->where('payment_method', 'qris')->where('status', 'pending'))
            ->with('payment')
            ->latest('id')
            ->limit($limit);

        if ($userId !== null) {
            $query->where('user_id', $userId);
        }

        foreach ($query->get() as $pendingOrder) {
            $this->syncOrderWithMidtrans($pendingOrder, $midtrans);
        }
    }
}
