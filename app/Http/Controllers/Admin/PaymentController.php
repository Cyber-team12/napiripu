<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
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

    public function verify(Request $request, Payment $payment)
    {
        $request->validate([
            'status' => 'required|in:paid,failed',
            'notes' => 'nullable|string',
        ]);

        $payment->update([
            'status' => $request->status,
            'paid_at' => $request->status === 'paid' ? now() : null,
            'notes' => $request->notes,
        ]);

        if ($request->status === 'paid') {
            $payment->order->update(['status' => 'confirmed']);
        }

        return back()->with('success', 'Status pembayaran diperbarui!');
    }
}
