<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\MidtransService;
use App\Services\OrderPaymentService;
use App\Services\OrderShipmentService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PaymentController extends Controller
{
    public function index(Request $request, MidtransService $midtrans, OrderPaymentService $orderPaymentService)
    {
        $orderPaymentService->syncPendingQrisOrders($midtrans);

        $query = Payment::with('order.user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $payments = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'pending' => Payment::where('status', 'pending')->count(),
            'verified' => Payment::where('status', 'paid')->count(),
            'total_amount' => Payment::where('status', 'paid')->sum('amount'),
        ];

        return Inertia::render('Admin/Payments', [
            'payments' => $payments,
            'stats' => $stats,
            'filters' => $request->only(['status']),
        ]);
    }

    public function verify(
        Request $request,
        Payment $payment,
        OrderPaymentService $orderPaymentService,
        OrderShipmentService $orderShipmentService
    ) {
        $request->validate([
            'status' => 'required|in:paid,failed',
            'notes' => 'nullable|string',
        ]);

        if ($request->status === 'failed') {
            $orderPaymentService->cancelAndRestoreStock($payment->order, 'failed');
            $payment->update(['notes' => $request->notes]);
            return back()->with('success', 'Pembayaran ditolak dan stok pesanan dikembalikan.');
        }

        $payment->update([
            'status' => $request->status,
            'paid_at' => now(),
            'notes' => $request->notes,
        ]);

        $payment->order->update(['status' => 'confirmed']);
        $orderShipmentService->ensureShipmentForOrder($payment->order, [
            'history_note' => 'Pembayaran diverifikasi admin, pesanan siap diproses untuk pengiriman.',
        ]);
        \App\Support\SafeCache::forgetAdminSummaries();

        return back()->with('success', 'Status pembayaran diperbarui!');
    }
}
