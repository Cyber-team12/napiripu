<?php

namespace App\Http\Controllers;

use App\Models\Commission;
use App\Models\Order;
use App\Services\BiteshipService;
use App\Services\MidtransService;
use App\Services\OrderPaymentService;
use App\Services\OrderShipmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class OrderController extends Controller
{
    public function index(
        Request $request,
        MidtransService $midtrans,
        OrderPaymentService $orderPaymentService
    ) {
        $orderPaymentService->syncPendingQrisOrders($midtrans, $request->user()->id);

        $orders = Order::where('user_id', $request->user()->id)
            ->with('items.product', 'payment', 'shipment')
            ->latest()
            ->paginate(10);

        $commissions = Commission::where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return Inertia::render('Customer/Orders', [
            'orders' => $orders,
            'commissions' => $commissions,
        ]);
    }

    public function show(Order $order, MidtransService $midtrans, OrderPaymentService $orderPaymentService)
    {
        $this->authorize('view', $order);

        $order = $orderPaymentService->syncOrderWithMidtrans($order, $midtrans);
        $order->load('items.product', 'payment', 'shipment', 'user');

        $midtransResponse = $order->payment?->midtrans_response;

        return Inertia::render('Customer/OrderDetail', [
            'order' => $order,
            'qrCodeUrl' => $midtrans->extractQrCodeUrl($midtransResponse),
            'qrString' => is_array($midtransResponse) ? ($midtransResponse['qr_string'] ?? null) : null,
            'bcaVaNumber' => $midtrans->extractBcaVaNumber($midtransResponse),
            'midtransConfigured' => $midtrans->isConfigured(),
        ]);
    }

    public function track(Order $order, OrderPaymentService $orderPaymentService, BiteshipService $biteship)
    {
        $this->authorize('view', $order);

        $order = $orderPaymentService->cancelOrderIfExpired($order);
        $order->load('shipment', 'payment');

        return Inertia::render('Customer/OrderTracking', [
            'order' => $order,
            'biteshipConfigured' => $biteship->isConfigured(),
        ]);
    }

    /**
     * Refresh live shipment tracking checkpoints from Biteship API.
     */
    public function refreshTracking(
        Order $order,
        BiteshipService $biteship,
        OrderShipmentService $orderShipmentService
    ): JsonResponse {
        $this->authorize('view', $order);

        $order->loadMissing('shipment');
        if (! $order->shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Data pengiriman untuk pesanan ini belum tersedia.',
            ], 422);
        }

        if (! $biteship->isConfigured()) {
            return response()->json([
                'success' => false,
                'message' => 'Integrasi API Biteship belum aktif.',
            ], 422);
        }

        try {
            $updated = $orderShipmentService->syncTrackingFromBiteship($order->shipment);

            return response()->json([
                'success' => true,
                'shipment' => [
                    'status' => $updated->status,
                    'courier_code' => $updated->courier_code,
                    'courier_name' => $updated->courier_name,
                    'courier_service' => $updated->courier_service,
                    'tracking_number' => $updated->tracking_number,
                    'tracking_history' => $updated->tracking_history ?? [],
                ],
                'order_status' => $updated->order?->status ?? $order->status,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Refresh tracking Biteship gagal', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status pelacakan pengiriman saat ini.',
            ], 422);
        }
    }

    /**
     * Check live Midtrans payment status and enforce 20-minute expiry cancellation with stock restoration.
     */
    public function checkPayment(
        Order $order,
        MidtransService $midtrans,
        OrderPaymentService $orderPaymentService
    ): JsonResponse {
        $this->authorize('view', $order);

        try {
            $order = $orderPaymentService->syncOrderWithMidtrans($order, $midtrans, true);
        } catch (\Throwable $e) {
            Log::warning('Cek status pembayaran Midtrans gagal', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memeriksa status pembayaran saat ini. Silakan coba beberapa saat lagi.',
                'order_status' => $order->status,
                'payment_status' => $order->payment?->status,
            ], 422);
        }

        return response()->json([
            'success' => true,
            'order_status' => $order->status,
            'payment_status' => $order->payment?->status,
            'paid_at' => $order->payment?->paid_at?->toIso8601String(),
            'expired_at' => $order->payment?->expired_at?->toIso8601String(),
        ]);
    }

    public function lookup(Request $request, string $orderNumber, OrderPaymentService $orderPaymentService): JsonResponse
    {
        $normalized = strtoupper(trim($orderNumber));

        if (! preg_match('/^NPR?-[A-Z0-9]{6,16}$/', $normalized)) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor pesanan tidak ditemukan.',
            ], 404);
        }

        $orderPaymentService->cancelExpiredOrders();

        $query = Order::where('order_number', $normalized)
            ->with(['shipment', 'payment']);

        if (! $request->user()->isAdmin()) {
            $query->where('user_id', $request->user()->id);
        }

        $order = $query->first();

        if (! $order) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor pesanan tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'order' => [
                'order_number' => $order->order_number,
                'status' => $order->status,
                'shipping_courier' => $order->shipping_courier,
                'payment' => $order->payment ? [
                    'status' => $order->payment->status,
                ] : null,
                'shipment' => $order->shipment ? [
                    'status' => $order->shipment->status,
                    'courier_name' => $order->shipment->courier_name,
                    'tracking_number' => $order->shipment->tracking_number,
                ] : null,
            ],
        ]);
    }
}
