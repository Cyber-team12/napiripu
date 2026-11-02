<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('group_name', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $products = $query->latest('id')->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return Inertia::render('Admin/Products', [
            'products' => $products,
            'categories' => $categories,
            'filters' => $request->only(['search', 'category', 'status']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'group_name' => 'nullable|string|max:100',
            'price' => 'required|integer|min:0',
            'sale_price' => 'nullable|integer|min:0',
            'stock' => 'required|integer|min:0',
            'weight' => 'nullable|string|max:50',
            'dimensions' => 'nullable|string|max:50',
            'variant' => 'nullable|string|max:100',
            'status' => 'required|in:active,inactive,draft',
            'badge' => 'nullable|string|max:50',
            'is_preorder' => 'nullable|boolean',
            'image_path' => 'nullable|string|max:500',
        ]);

        $validated['slug'] = Str::slug($validated['name']) . '-' . time();
        $validated['sku'] = 'NP-' . strtoupper(Str::random(6));

        if (!empty($validated['image_path'])) {
            $validated['images'] = [$validated['image_path']];
            $validated['thumbnail'] = $validated['image_path'];
        }

        // numeric weight handling if string like '100g'
        if (isset($validated['weight']) && is_string($validated['weight'])) {
            $numericWeight = (int) filter_var($validated['weight'], FILTER_SANITIZE_NUMBER_INT);
            $validated['weight'] = $numericWeight ?: 100;
        }

        Product::create($validated);

        return back()->with('success', 'Produk berhasil ditambahkan!');
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'group_name' => 'nullable|string|max:100',
            'price' => 'required|integer|min:0',
            'sale_price' => 'nullable|integer|min:0',
            'stock' => 'required|integer|min:0',
            'weight' => 'nullable|string|max:50',
            'dimensions' => 'nullable|string|max:50',
            'variant' => 'nullable|string|max:100',
            'status' => 'required|in:active,inactive,draft',
            'badge' => 'nullable|string|max:50',
            'is_preorder' => 'nullable|boolean',
            'image_path' => 'nullable|string|max:500',
        ]);

        $validated['slug'] = Str::slug($validated['name']) . '-' . $product->id;

        if (!empty($validated['image_path'])) {
            $validated['images'] = [$validated['image_path']];
            $validated['thumbnail'] = $validated['image_path'];
        }

        if (isset($validated['weight']) && is_string($validated['weight'])) {
            $numericWeight = (int) filter_var($validated['weight'], FILTER_SANITIZE_NUMBER_INT);
            $validated['weight'] = $numericWeight ?: 100;
        }

        $product->update($validated);

        return back()->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Produk berhasil dihapus!');
    }
}
