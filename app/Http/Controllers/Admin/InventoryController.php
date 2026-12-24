<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\SafeCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class InventoryController extends Controller
{
    public function index()
    {
        $products = Product::select('id', 'name', 'slug', 'stock', 'low_stock_threshold', 'sold_count', 'status', 'images')
            ->orderBy('stock')
            ->paginate(10, ['*'], 'products_page')
            ->onEachSide(1)
            ->withQueryString();

        $stats = [
            'total_stock' => Product::sum('stock'),
            'low_stock' => Product::whereColumn('stock', '<=', 'low_stock_threshold')->where('stock', '>', 0)->count(),
            'out_of_stock' => Product::where('stock', 0)->count(),
            'total_sku' => Product::count(),
        ];

        // Inventory log — recent stock changes (we'll simulate from order items)
        $inventoryLog = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->select(
                'orders.created_at as date',
                'products.name as product_name',
                DB::raw("'out' as type"),
                'order_items.quantity as qty',
                DB::raw("'Penjualan' as note")
            )
            ->orderByDesc('orders.created_at')
            ->paginate(10, ['*'], 'log_page')
            ->onEachSide(1)
            ->withQueryString();

        return Inertia::render('Admin/Inventory', [
            'products' => $products,
            'stats' => $stats,
            'inventoryLog' => $inventoryLog,
        ]);
    }

    public function adjustStock(Request $request, Product $product)
    {
        $validated = $request->validate([
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string|max:255',
        ]);

        $qty = (int) $validated['quantity'];

        if ($request->type === 'out' && $qty > $product->stock) {
            return back()->with('error', 'Stok tidak cukup!');
        }

        $product->stock = $request->type === 'in'
            ? $product->stock + $qty
            : $product->stock - $qty;
        $product->save();
        SafeCache::forgetStorefrontAndAnalytics();

        return back()->with('success', "Stok {$product->name} diperbarui: {$product->stock}");
    }
}
