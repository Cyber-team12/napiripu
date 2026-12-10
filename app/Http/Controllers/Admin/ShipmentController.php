<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Shipment;
use App\Services\BiteshipService;
use App\Services\OrderShipmentService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ShipmentController extends Controller
{
    public function index(Request $request, OrderShipmentService $orderShipmentService, BiteshipService $biteship)
    {
        $query = Shipment::with('order.user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('tracking_number', 'like', "%{$search}%")
                    ->orWhere('courier_code', 'like', "%{$search}%")
                    ->orWhere('courier_name', 'like', "%{$search}%")
                    ->orWhereHas('order', function ($oq) use ($search) {
                        $oq->where('order_number', 'like', "%{$search}%")
                            ->orWhere('shipping_name', 'like', "%{$search}%")
                            ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
                    });
            });
        }

        $shipments = $query->latest()->paginate(15)->withQueryString();

        $ordersReadyToShip = Order::whereIn('status', ['confirmed', 'processing'])
            ->doesntHave('shipment')
            ->with('user', 'items.product')
            ->latest()
            ->get()
            ->map(function (Order $order) use ($orderShipmentService) {
                $order->setAttribute('default_weight', $orderShipmentService->calculateOrderWeight($order));
                return $order;
            });

        $stats = [
            'ready' => Shipment::where('status', 'pending')->count() + $ordersReadyToShip->count(),
            'shipped' => Shipment::whereIn('status', ['in_transit', 'picked_up'])->count(),
            'delivered' => Shipment::where('status', 'delivered')->count(),
            'unpaid' => Order::where('status', 'pending')->count(),
        ];

        return Inertia::render('Admin/Shipping', [
            'shipments' => $shipments,
            'stats' => $stats,
            'ordersReadyToShip' => $ordersReadyToShip,
            'courierOptions' => $orderShipmentService->courierOptions(),
            'biteshipConfigured' => $biteship->isConfigured(),
            'biteshipTestMode' => $biteship->isTestMode(),
            'filters' => $request->only(['status', 'search']),
        ]);
    }

    public function store(Request $request, OrderShipmentService $orderShipmentService, BiteshipService $biteship)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'courier_code' => 'required|string|max:50',
            'courier_service' => 'nullable|string|max:50',
            'tracking_number' => 'nullable|string|max:100',
            'shipping_cost' => 'nullable|integer|min:0',
            'weight' => 'nullable|integer|min:1|max:500000',
            'estimated_days' => 'nullable|integer|min:1|max:60',
            'status' => 'nullable|in:pending,picked_up,in_transit,delivered,returned',
            'notes' => 'nullable|string|max:500',
            'book_with_biteship' => 'nullable|boolean',
        ]);

        $order = Order::with('items.product', 'shipment')->findOrFail($validated['order_id']);

        if (in_array($order->status, ['cancelled', 'refunded'], true)) {
            return back()->with('error', 'Pesanan yang dibatalkan atau di-refund tidak dapat dibuatkan pengiriman.');
        }

        $options = collect($validated)->except('book_with_biteship')->all();

        $shipment = $orderShipmentService->ensureShipmentForOrder($order, [
            ...$options,
            'promote_order' => true,
            'update_if_exists' => true,
        ]);

        if ($request->boolean('book_with_biteship') && $biteship->isConfigured()) {
            try {
                $booked = $orderShipmentService->bookWithBiteship($order->fresh(), $options);
                return back()->with(
                    'success',
                    'Pengiriman dibuat & dibooking ke Biteship (' . ($booked->biteship_order_id ?? '-') . ')'
                    . ($booked->tracking_number ? " · Resi: {$booked->tracking_number}" : '')
                );
            } catch (\Throwable $e) {
                return back()->with('error', 'Data pengiriman tersimpan, namun booking Biteship gagal: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Data pengiriman berhasil dibuat!');
    }

    public function update(Request $request, Shipment $shipment, OrderShipmentService $orderShipmentService)
    {
        $validated = $request->validate([
            'courier_code' => 'sometimes|required|string|max:50',
            'courier_service' => 'nullable|string|max:50',
            'tracking_number' => 'nullable|string|max:100',
            'weight' => 'nullable|integer|min:1|max:500000',
            'estimated_days' => 'nullable|integer|min:1|max:60',
            'status' => 'required|in:pending,picked_up,in_transit,delivered,returned',
            'notes' => 'nullable|string|max:500',
            'history_note' => 'nullable|string|max:255',
            'history_location' => 'nullable|string|max:120',
        ]);

        $orderShipmentService->updateShipment($shipment, $validated);

        return back()->with('success', 'Status pengiriman diperbarui!');
    }

    public function bookWithBiteship(
        Request $request,
        Shipment $shipment,
        OrderShipmentService $orderShipmentService,
        BiteshipService $biteship
    ) {
        if (!$biteship->isConfigured()) {
            return back()->with('error', 'API Key Biteship belum dikonfigurasi di .env.');
        }

        $overrides = $request->validate([
            'courier_code' => 'sometimes|nullable|string|max:50',
            'courier_service' => 'sometimes|nullable|string|max:50',
            'weight' => 'sometimes|nullable|integer|min:1|max:500000',
            'notes' => 'sometimes|nullable|string|max:500',
        ]);

        $shipment->loadMissing('order.items.product', 'order.user');
        if (!$shipment->order || in_array($shipment->order->status, ['cancelled', 'refunded'], true)) {
            return back()->with('error', 'Pesanan ini tidak dapat dibooking ke Biteship.');
        }

        try {
            $updated = $orderShipmentService->bookWithBiteship($shipment->order, array_filter($overrides, fn ($v) => $v !== null && $v !== ''));
            return back()->with(
                'success',
                'Booking Biteship berhasil (' . ($updated->biteship_order_id ?? '-') . ')'
                . ($updated->tracking_number ? " · Resi: {$updated->tracking_number}" : '')
            );
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function syncTracking(
        Shipment $shipment,
        OrderShipmentService $orderShipmentService,
        BiteshipService $biteship
    ) {
        if (!$biteship->isConfigured()) {
            return back()->with('error', 'API Key Biteship belum dikonfigurasi di .env.');
        }

        try {
            $updated = $orderShipmentService->syncTrackingFromBiteship($shipment);
            return back()->with(
                'success',
                'Status disinkronkan dari Biteship: '
                . (OrderShipmentService::STATUS_LABELS[$updated->status] ?? $updated->status)
            );
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
