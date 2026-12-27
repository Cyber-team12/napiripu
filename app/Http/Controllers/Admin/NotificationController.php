<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commission;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = collect();

        // Recent orders
        Order::with('user')->latest()->limit(5)->get()->each(function ($order) use (&$notifications) {
            $notifications->push([
                'id' => 'ord-'.$order->id,
                'type' => 'order',
                'message' => "Pesanan baru {$order->order_number} dari {$order->user?->name}",
                'time' => $order->created_at,
                'read' => $order->created_at->lt(now()->subDays(2)),
            ]);
        });

        // Pending payments
        Payment::where('status', 'pending')->with('order.user')->latest()->limit(5)->get()->each(function ($payment) use (&$notifications) {
            $notifications->push([
                'id' => 'pay-'.$payment->id,
                'type' => 'payment',
                'message' => "Pembayaran {$payment->order?->order_number} menunggu verifikasi",
                'time' => $payment->created_at,
                'read' => false,
            ]);
        });

        // Low stock alerts
        Product::lowStock()->get()->each(function ($product) use (&$notifications) {
            $notifications->push([
                'id' => 'stk-'.$product->id,
                'type' => 'stock',
                'message' => "Stok {$product->name} menipis ({$product->stock} tersisa)",
                'time' => $product->updated_at,
                'read' => false,
            ]);
        });

        // Out of stock alerts
        Product::where('stock', 0)->get()->each(function ($product) use (&$notifications) {
            $notifications->push([
                'id' => 'out-'.$product->id,
                'type' => 'alert',
                'message' => "Stok {$product->name} habis!",
                'time' => $product->updated_at,
                'read' => true,
            ]);
        });

        // Pending commissions
        Commission::where('status', 'pending')->with('user')->latest()->limit(5)->get()->each(function ($commission) use (&$notifications) {
            $notifications->push([
                'id' => 'com-'.$commission->id,
                'type' => 'commission',
                'message' => "Pengajuan commission baru {$commission->commission_number} dari {$commission->user?->name}",
                'time' => $commission->created_at,
                'read' => false,
            ]);
        });

        $readAt = $request->user()->notifications_read_at;
        if ($readAt) {
            $notifications->transform(function (array $notification) use ($readAt) {
                if ($notification['time']?->lte($readAt)) {
                    $notification['read'] = true;
                }

                return $notification;
            });
        }

        $notifications = $notifications->sortByDesc('time')->values();
        $unreadCount = $notifications->where('read', false)->count();

        return Inertia::render('Admin/Notifications', [
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
        ]);
    }

    public function markAllRead(Request $request)
    {
        $admin = $request->user();
        $admin->notifications_read_at = now();
        $admin->save();

        return to_route('admin.notifications.index');
    }
}
