<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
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
            'low_stock' => Product::lowStock()->count(),
            'out_of_stock' => Product::where('stock', 0)->count(),
            'total_sku' => Product::count(),
        ];

        $orderMovements = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->leftJoinSub(Order::paid()->select('id'), 'paid', 'orders.id', '=', 'paid.id')
            ->whereNotIn('orders.status', ['cancelled', 'refunded'])
            ->select(
                'orders.created_at as date',
                'order_items.product_name',
                DB::raw("'out' as type"),
                'order_items.quantity as qty',
                DB::raw("CASE WHEN paid.id IS NULL THEN 'Reservasi' ELSE 'Penjualan' END as note"),
                'order_items.id',
                DB::raw('0 as manual')
            );

        $adjustments = DB::table('inventory_adjustments')
            ->select('created_at', 'product_name', 'type', 'quantity', 'note', 'id', DB::raw('1 as manual'));

        $inventoryLog = DB::query()->fromSub($orderMovements->unionAll($adjustments), 'movements')
            ->select('date', 'product_name', 'type', 'qty', 'note')
            ->orderByDesc('date')
            ->orderByDesc('manual')
            ->orderByDesc('id')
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

        $updated = DB::transaction(function () use ($product, $validated) {
            $current = Product::lockForUpdate()->findOrFail($product->id);
            $qty = (int) $validated['quantity'];
            $delta = $validated['type'] === 'in' ? $qty : -$qty;
            if ($current->stock + $delta < 0) {
                return null;
            }

            $current->stock += $delta;
            $current->save();
            DB::table('inventory_adjustments')->insert([
                'product_id' => $current->id,
                'product_name' => $current->name,
                'type' => $validated['type'],
                'quantity' => $qty,
                'note' => $validated['note'] ?? null,
                'created_at' => now(),
            ]);

            return $current;
        });

        if (! $updated) {
            return back()->withErrors(['quantity' => 'Stok tidak cukup.']);
        }

        SafeCache::forgetStorefrontAndAnalytics();

        return back()->with('success', "Stok {$updated->name} diperbarui: {$updated->stock}");
    }
}
