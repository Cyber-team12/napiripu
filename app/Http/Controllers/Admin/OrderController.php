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
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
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
                $q->where('order_number', 'like', '%'.$request->search.'%')
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', '%'.$request->search.'%'));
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
            'allowedStatuses' => $order->allowedAdminStatuses(),
            'canManageShipment' => $order->hasConfirmedPayment(),
            'courierOptions' => $orderShipmentService->courierOptions(),
            'defaultWeight' => $orderShipmentService->calculateOrderWeight($order),
            'biteshipConfigured' => $biteship->isConfigured(),
            'biteshipTestMode' => $biteship->isTestMode(),
        ]);
    }

    public function updateStatus(Request $request, Order $order, OrderPaymentService $orderPaymentService)
    {
        $statuses = ['pending', ...Order::PAID_STATUSES, 'cancelled', 'refunded'];
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in($statuses)],
            'expected_status' => ['sometimes', 'string', Rule::in($statuses)],
        ]);
        $status = $validated['status'];
        $expected = $validated['expected_status'] ?? $order->status;

        if ($status === 'cancelled' && $expected === 'pending') {
            if (! $orderPaymentService->cancelAndRestoreStock($order, 'failed')) {
                return back()->with('error', 'Status pesanan atau pembayaran sudah berubah. Periksa kembali sebelum membatalkan.');
            }

            return back()->with('success', 'Pesanan dibatalkan dan stok dikembalikan.');
        }

        $updated = DB::transaction(function () use ($order, $status, $expected) {
            $current = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            if ($current->status !== $expected || ! in_array($status, $current->allowedAdminStatuses(), true)) {
                return false;
            }

            return $current->update(['status' => $status]);
        });

        if (! $updated) {
            return back()->with('error', 'Status pesanan tidak dapat diubah. Periksa kembali status pesanan dan pembayaran.');
        }

        SafeCache::forgetAdminSummaries();

        return back()->with('success', 'Status pesanan diperbarui.');
    }
}
