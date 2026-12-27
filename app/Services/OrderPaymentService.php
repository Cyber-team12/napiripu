<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Promotion;
use App\Support\SafeCache;
use Illuminate\Support\Facades\DB;

class OrderPaymentService
{
    public const MIDTRANS_METHODS = ['qris', 'bca_va'];

    private OrderShipmentService $orderShipmentService;

    public function __construct(?OrderShipmentService $orderShipmentService = null)
    {
        $this->orderShipmentService = $orderShipmentService ?? new OrderShipmentService;
    }

    /**
     * Cancel an unpaid pending order and atomically restore deducted product stock.
     */
    public function cancelAndRestoreStock(Order $order, string $paymentStatus = 'expired', ?array $midtransPayload = null): bool
    {
        $cancelled = DB::transaction(function () use ($order, $paymentStatus, $midtransPayload) {
            $lockedOrder = Order::whereKey($order->id)
                ->with(['items', 'payment'])
                ->lockForUpdate()
                ->first();

            if (! $lockedOrder || $lockedOrder->status !== 'pending') {
                return false;
            }

            if ($lockedOrder->payment && $lockedOrder->payment->status !== 'pending') {
                return false;
            }

            // Match checkout's lock order when stock and the last promo slot are reused concurrently.
            if ($lockedOrder->promotion_id !== null) {
                Promotion::whereKey($lockedOrder->promotion_id)
                    ->where('usage_count', '>', 0)
                    ->decrement('usage_count');
            }

            foreach ($lockedOrder->items->sortBy('product_id') as $item) {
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

        if ($cancelled) {
            SafeCache::forgetStorefrontAndAnalytics();
        }

        return $cancelled;
    }

    public function confirmManually(Payment $payment, ?string $notes = null): bool
    {
        $confirmed = DB::transaction(function () use ($payment, $notes) {
            // Serialize the decision with expiry, cancellation and Midtrans notifications.
            $order = Order::whereKey($payment->order_id)->lockForUpdate()->first();
            if (! $order || in_array($order->status, ['cancelled', 'refunded'], true)) {
                return false;
            }

            $pending = $order->payment()->whereKey($payment->id)->pending()->lockForUpdate()->first();
            if (! $pending) {
                return false;
            }

            $pending->update(['status' => 'paid', 'paid_at' => now(), 'notes' => $notes]);
            $this->preparePaidOrder($order, 'Pembayaran diverifikasi admin, pesanan siap diproses untuk pengiriman.');

            return true;
        });

        if ($confirmed) {
            SafeCache::forgetAdminSummaries();
        }

        return $confirmed;
    }

    private function preparePaidOrder(Order $order, string $historyNote): void
    {
        // A late settlement still records money received, but stock was already released.
        if ($order->status === 'cancelled') {
            return;
        }

        if ($order->status === 'pending') {
            $order->update(['status' => 'confirmed']);
        }

        $this->orderShipmentService->ensureShipmentForOrder($order, ['history_note' => $historyNote]);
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

        if (in_array($txStatus, ['cancel', 'deny', 'failure'], true)) {
            $this->cancelAndRestoreStock($order, 'failed', $payload);

            return;
        }

        $paidUpdated = false;

        DB::transaction(function () use ($order, $payload, $txStatus, $fraudStatus, &$paidUpdated) {
            $lockedOrder = Order::whereKey($order->id)
                ->with('payment')
                ->lockForUpdate()
                ->first();

            if (! $lockedOrder || ! $lockedOrder->payment) {
                return;
            }

            $payment = $lockedOrder->payment;
            if ($lockedOrder->status === 'refunded' || $payment->status === 'refunded') {
                return;
            }

            $mergedResponse = array_merge($payment->midtrans_response ?? [], $payload);
            $txId = $payload['transaction_id'] ?? $payment->transaction_id;

            $isPaid = in_array($txStatus, ['settlement', 'capture'], true)
                && ! in_array($fraudStatus, ['deny', 'challenge'], true);

            if ($isPaid) {
                if ($payment->status !== 'paid') {
                    $payment->update([
                        'status' => 'paid',
                        'paid_at' => now(),
                        'transaction_id' => $txId,
                        'midtrans_response' => $mergedResponse,
                    ]);
                }

                $paymentLabel = $payment->payment_method === 'bca_va'
                    ? 'Pembayaran BCA Virtual Account'
                    : 'Pembayaran QRIS';

                $this->preparePaidOrder($lockedOrder, "{$paymentLabel} terkonfirmasi, pesanan siap diproses untuk pengiriman.");
                $paidUpdated = true;

                return;
            }

            if ($txStatus === 'pending') {
                $payment->update([
                    'transaction_id' => $txId,
                    'midtrans_response' => $mergedResponse,
                ]);
            }
        });

        if ($paidUpdated) {
            SafeCache::forgetStorefrontAndAnalytics();
        }
    }

    /**
     * Release expired Midtrans reservations, optionally for a single customer.
     */
    public function cancelExpiredOrders(?int $userId = null): int
    {
        $expiredPayments = Payment::where('status', 'pending')
            ->whereIn('payment_method', self::MIDTRANS_METHODS)
            ->whereNotNull('expired_at')
            ->where('expired_at', '<=', now())
            ->whereHas('order', fn ($q) => $q->pending()
                ->when($userId !== null, fn ($q) => $q->where('user_id', $userId)))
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
     * Immediately cancel a single pending Midtrans order if its payment deadline has passed.
     */
    public function cancelOrderIfExpired(Order $order): Order
    {
        $order->loadMissing('payment');

        if (
            $order->status === 'pending'
            && $order->payment
            && in_array($order->payment->payment_method, self::MIDTRANS_METHODS, true)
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
     * Enforce local expiry and, if still pending Midtrans payment, synchronize status with Midtrans API.
     */
    public function syncOrderWithMidtrans(Order $order, MidtransService $midtrans, bool $throwOnError = false): Order
    {
        $order = $this->cancelOrderIfExpired($order);
        $order->load('payment');

        if (
            $order->status === 'pending'
            && $order->payment
            && $order->payment->status === 'pending'
            && in_array($order->payment->payment_method, self::MIDTRANS_METHODS, true)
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
     * Sync pending Midtrans orders (optionally scoped to a user) after cancelling expired ones.
     */
    public function syncPendingQrisOrders(MidtransService $midtrans, ?int $userId = null, int $limit = 10): void
    {
        $this->cancelExpiredOrders();

        if (! $midtrans->isConfigured()) {
            return;
        }

        $query = Order::where('status', 'pending')
            ->whereHas('payment', fn ($q) => $q->whereIn('payment_method', self::MIDTRANS_METHODS)->where('status', 'pending'))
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
