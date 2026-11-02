<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->with('items.product', 'payment', 'shipment')
            ->latest()
            ->paginate(10);

        return Inertia::render('Customer/Orders', [
            'orders' => $orders,
        ]);
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);

        $order->load('items.product', 'payment', 'shipment', 'user');

        return Inertia::render('Customer/OrderDetail', [
            'order' => $order,
        ]);
    }

    public function track(Order $order)
    {
        $this->authorize('view', $order);

        $order->load('shipment');

        return Inertia::render('Customer/OrderTracking', [
            'order' => $order,
        ]);
    }

    public function lookup(Request $request, string $orderNumber)
    {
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
