<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\BiteshipService;
use App\Services\MidtransService;
use App\Services\OrderPaymentService;
use App\Services\OrderShipmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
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

        return Inertia::render('Customer/Orders', [
            'orders' => $orders,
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
        if (!$order->shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Data pengiriman untuk pesanan ini belum tersedia.',
            ], 422);
        }

        if (!$biteship->isConfigured()) {
            return response()->json([
                'success' => false,
                'message' => 'Integrasi API Biteship belum aktif.',
            ], 422);
        }

        try {
            $updated = $orderShipmentService->syncTrackingFromBiteship($order->shipment);

            return response()->json([
                'success' => true,
                'shipment' => $updated,
                'order_status' => $updated->order?->status ?? $order->status,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Check live Midtrans QRIS status (useful on localhost or when webhook is delayed)
     * and enforce 15-minute expiry cancellation with stock restoration.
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
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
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

    public function lookup(Request $request, string $orderNumber, OrderPaymentService $orderPaymentService)
    {
        $orderPaymentService->cancelExpiredOrders();

        $order = Order::where('order_number', $orderNumber)
            ->orWhere('id', $orderNumber)
            ->with(['shipment', 'items.product', 'payment'])
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => "Pesanan {$orderNumber} tidak ditemukan.",
            ], 404);
        }

        return response()->json([
            'success' => true,
            'order' => $order,
        ]);
    }
}
