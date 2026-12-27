<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\MidtransService;
use App\Services\OrderPaymentService;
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
        OrderPaymentService $orderPaymentService
    ) {
        $validated = $request->validate([
            'status' => 'required|in:paid,failed',
            'notes' => 'nullable|string',
        ]);

        $staleMessage = 'Status pesanan atau pembayaran sudah berubah. Periksa kembali daftar pembayaran.';
        if ($validated['status'] === 'failed') {
            if (! $orderPaymentService->cancelAndRestoreStock($payment->order, 'failed')) {
                return back()->with('error', $staleMessage);
            }

            $payment->update(['notes' => $validated['notes'] ?? null]);

            return back()->with('success', 'Pembayaran ditolak dan stok pesanan dikembalikan.');
        }

        if (! $orderPaymentService->confirmManually($payment, $validated['notes'] ?? null)) {
            return back()->with('error', $staleMessage);
        }

        return back()->with('success', 'Status pembayaran diperbarui!');
    }
}
