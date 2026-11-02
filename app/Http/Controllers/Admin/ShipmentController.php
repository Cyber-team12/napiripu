<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\Order;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ShipmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Shipment::with('order.user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $shipments = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'ready' => Order::where('status', 'processing')->count(),
            'shipped' => Shipment::whereIn('status', ['in_transit', 'picked_up'])->count(),
            'delivered' => Shipment::where('status', 'delivered')->count(),
            'unpaid' => Order::where('status', 'pending')->count(),
        ];

        return Inertia::render('Admin/Shipping', [
            'shipments' => $shipments,
            'stats' => $stats,
            'filters' => $request->only(['status']),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'courier_code' => 'required|string',
            'courier_service' => 'nullable|string',
            'tracking_number' => 'nullable|string',
            'shipping_cost' => 'required|integer|min:0',
            'estimated_days' => 'nullable|integer|min:1',
        ]);

        $shipment = Shipment::create([
            ...$request->only(['order_id', 'courier_code', 'courier_service', 'tracking_number', 'shipping_cost', 'estimated_days']),
            'status' => 'pending',
        ]);

        Order::find($request->order_id)->update(['status' => 'processing']);

        return back()->with('success', 'Data pengiriman berhasil dibuat!');
    }

    public function update(Request $request, Shipment $shipment)
    {
        $request->validate([
            'status' => 'required|in:pending,picked_up,in_transit,delivered,returned',
            'tracking_number' => 'nullable|string',
        ]);

        $updates = [
            'status' => $request->status,
            'tracking_number' => $request->tracking_number ?? $shipment->tracking_number,
        ];

        if ($request->status === 'picked_up' || $request->status === 'in_transit') {
            $updates['shipped_at'] = $shipment->shipped_at ?? now();
            $shipment->order->update(['status' => 'shipped']);
        }
        if ($request->status === 'delivered') {
            $updates['delivered_at'] = now();
            $shipment->order->update(['status' => 'delivered']);
        }

        $shipment->update($updates);

        return back()->with('success', 'Status pengiriman diperbarui!');
    }
}
