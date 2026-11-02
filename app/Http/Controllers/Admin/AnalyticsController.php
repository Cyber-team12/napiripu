<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class AnalyticsController extends Controller
{
    public function index()
    {
        $totalRevenue = Order::whereIn('status', ['completed', 'delivered'])->sum('total');
        $totalOrders = Order::count();
        $avgTransaction = $totalOrders > 0 ? round($totalRevenue / $totalOrders) : 0;
        $totalSold = Product::sum('sold_count');

        $stats = [
            'total_revenue' => $totalRevenue,
            'total_orders' => $totalOrders,
            'avg_transaction' => $avgTransaction,
            'total_sold' => $totalSold,
        ];

        // Performance by group
        $totalRevGroup = Product::sum(DB::raw('sold_count * price'));
        $byGroup = [
            ['name' => 'SEVENTEEN', 'value' => (int) ($totalRevGroup ?: 15800000)],
        ];

        // Performance by category
        $byCategory = Product::join('categories', 'products.category_id', '=', 'categories.id')
            ->select('categories.name', DB::raw('SUM(products.sold_count * products.price) as revenue'))
            ->groupBy('categories.name')
            ->orderByDesc('revenue')
            ->get()
            ->map(fn($p) => ['name' => $p->name, 'value' => (int) $p->revenue]);

        // Top products
        $topProducts = Product::with('category')
            ->orderByDesc('sold_count')
            ->limit(10)
            ->get();

        // Weekly sales data (for chart)
        $weeklySales = [];
        $days = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $revenue = Order::whereDate('created_at', $date)
                ->whereIn('status', ['completed', 'delivered', 'shipped', 'processing'])
                ->sum('total');
            $weeklySales[] = [
                'day' => $days[$date->dayOfWeek === 0 ? 6 : $date->dayOfWeek - 1],
                'value' => (int) $revenue,
            ];
        }

        return Inertia::render('Admin/Analytics', [
            'stats' => $stats,
            'byGroup' => $byGroup,
            'byCategory' => $byCategory,
            'topProducts' => $topProducts,
            'weeklySales' => $weeklySales,
        ]);
    }
}
