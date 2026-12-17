<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Commission;
use App\Models\Payment;
use App\Support\SafeCache;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $summary = SafeCache::remember(SafeCache::KEY_DASHBOARD, 120, function () {
            $totalSales = (int) Order::whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered', 'completed'])->sum('total');

            $stats = [
                'total_revenue' => $totalSales,
                'total_orders' => Order::count(),
                'pending_orders' => Order::where('status', 'pending')->count(),
                'total_products' => Product::count(),
                'total_customers' => User::where('role', 'customer')->count(),
                'low_stock' => Product::where('stock', '<=', 15)->count(),
                'pending_payments' => Payment::where('status', 'pending')->count(),
                'pending_commissions' => Commission::where('status', 'pending')->count(),
            ];

            $recentOrders = Order::with('user', 'payment', 'items.product')
                ->latest()
                ->limit(5)
                ->get()
                ->toArray();

            // 7 days chart data
            $weeklySales = [];
            $dayLabels = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $dayName = $dayLabels[$date->dayOfWeek];
                $dayRev = Order::whereDate('created_at', $date->toDateString())
                    ->whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered', 'completed'])
                    ->sum('total');
                $weeklySales[] = [
                    'day' => $dayName,
                    'amount' => (int) $dayRev,
                ];
            }

            // Low stock products
            $lowStockList = Product::where('stock', '<=', 15)
                ->select('id', 'name', 'stock', 'status')
                ->orderBy('stock')
                ->limit(6)
                ->get()
                ->toArray();

            // Top 5 products
            $topProducts = Product::with('category')
                ->orderByDesc('sold_count')
                ->limit(5)
                ->get()
                ->toArray();

            return [
                'stats' => $stats,
                'recentOrders' => $recentOrders,
                'weeklySales' => $weeklySales,
                'lowStockList' => $lowStockList,
                'topProducts' => $topProducts,
            ];
        });

        return Inertia::render('Admin/Dashboard', $summary);
    }
}
