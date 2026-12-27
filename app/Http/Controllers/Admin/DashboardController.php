<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commission;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use App\Services\SalesAnalyticsService;
use App\Support\SafeCache;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(SalesAnalyticsService $analytics)
    {
        $now = now('Asia/Jakarta');
        $ttl = min(120, $now->copy()->addDay()->startOfDay()->timestamp - $now->timestamp);
        $summary = SafeCache::remember(SafeCache::KEY_DASHBOARD, $ttl, function () use ($analytics, $now) {
            $totalSales = (int) Order::paid()->sum('total');

            $stats = [
                'total_revenue' => $totalSales,
                'total_orders' => Order::count(),
                'pending_orders' => Order::where('status', 'pending')->count(),
                'total_products' => Product::count(),
                'total_customers' => User::where('role', 'customer')->count(),
                'low_stock' => Product::lowStock()->count(),
                'out_of_stock' => Product::where('stock', 0)->count(),
                'pending_payments' => Payment::where('status', 'pending')->count(),
                'pending_commissions' => Commission::where('status', 'pending')->count(),
            ];

            $recentOrders = Order::with('user', 'payment', 'items.product')
                ->latest()
                ->limit(5)
                ->get()
                ->toArray();

            $weeklySales = [];
            $dayLabels = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

            for ($i = 6; $i >= 0; $i--) {
                $date = $now->copy()->subDays($i)->startOfDay();
                $dayName = $dayLabels[$date->dayOfWeek];
                $dayRev = Order::paid()->where('created_at', '>=', $date->copy()->utc())
                    ->where('created_at', '<', $date->copy()->addDay()->utc())
                    ->sum('total');
                $weeklySales[] = [
                    'day' => $dayName,
                    'amount' => (int) $dayRev,
                ];
            }

            $lowStockList = Product::lowStock()
                ->select('id', 'name', 'stock', 'status')
                ->orderBy('stock')
                ->limit(6)
                ->get()
                ->toArray();

            return [
                'stats' => $stats,
                'recentOrders' => $recentOrders,
                'weeklySales' => $weeklySales,
                'lowStockList' => $lowStockList,
                'topProducts' => $analytics->topSellingProducts(),
            ];
        });

        return Inertia::render('Admin/Dashboard', $summary);
    }
}
