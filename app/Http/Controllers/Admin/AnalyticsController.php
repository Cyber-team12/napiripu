<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class AnalyticsController extends Controller
{
    public function index()
    {
        $totalSold = (int) Product::sum('sold_count');
        $totalStock = (int) Product::sum('stock');
        $totalSku = (int) Product::count();

        // Top 10 best-selling products with stock details
        $topProducts = Product::with('category')
            ->orderByDesc('sold_count')
            ->limit(10)
            ->get(['id', 'category_id', 'name', 'stock', 'low_stock_threshold', 'sold_count', 'price']);

        $topProduct = $topProducts->first();

        // Best-selling categories ranked by units sold, along with remaining stock
        $byCategory = Product::join('categories', 'products.category_id', '=', 'categories.id')
            ->select(
                'categories.name',
                DB::raw('SUM(products.sold_count) as sold'),
                DB::raw('SUM(products.stock) as stock')
            )
            ->groupBy('categories.name')
            ->orderByDesc('sold')
            ->get()
            ->map(fn ($c) => [
                'name' => $c->name,
                'sold' => (int) $c->sold,
                'stock' => (int) $c->stock,
            ]);

        $topCategory = $byCategory->first();

        $stats = [
            'top_product_name' => $topProduct?->name ?? '-',
            'top_product_sold' => (int) ($topProduct?->sold_count ?? 0),
            'top_product_stock' => (int) ($topProduct?->stock ?? 0),
            'top_category_name' => $topCategory['name'] ?? '-',
            'top_category_sold' => (int) ($topCategory['sold'] ?? 0),
            'top_category_stock' => (int) ($topCategory['stock'] ?? 0),
            'total_sold' => $totalSold,
            'total_stock' => $totalStock,
            'total_sku' => $totalSku,
        ];

        return Inertia::render('Admin/Analytics', [
            'stats' => $stats,
            'byCategory' => $byCategory,
            'topProducts' => $topProducts,
        ]);
    }
}
