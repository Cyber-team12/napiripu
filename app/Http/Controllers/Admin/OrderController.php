<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\BiteshipService;
use App\Services\MidtransService;
use App\Services\OrderPaymentService;
use App\Services\OrderShipmentService;
use App\Support\SafeCache;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OrderController extends Controller
{
    public function index(Request $request, MidtransService $midtrans, OrderPaymentService $orderPaymentService)
    {
        $orderPaymentService->syncPendingQrisOrders($midtrans);

        $query = Order::with('user', 'payment', 'items');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('order_number', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', '%' . $request->search . '%'));
            });
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        return Inertia::render('Admin/Orders', [
            'orders' => $orders,
            'filters' => $request->only(['status', 'search']),
        ]);
    }

    public function show(
        Order $order,
        MidtransService $midtrans,
        OrderPaymentService $orderPaymentService,
        OrderShipmentService $orderShipmentService,
        BiteshipService $biteship
    ) {
        $order = $orderPaymentService->syncOrderWithMidtrans($order, $midtrans);
        $order->load('user', 'items.product', 'payment', 'shipment');

        return Inertia::render('Admin/OrderDetail', [
            'order' => $order,
            'courierOptions' => $orderShipmentService->courierOptions(),
            'defaultWeight' => $orderShipmentService->calculateOrderWeight($order),
            'biteshipConfigured' => $biteship->isConfigured(),
            'biteshipTestMode' => $biteship->isTestMode(),
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,processing,shipped,delivered,completed,cancelled,refunded',
        ]);

        $order->update(['status' => $request->status]);
        SafeCache::forgetAdminSummaries();

        return back()->with('success', 'Status pesanan diperbarui!');
    }
}
