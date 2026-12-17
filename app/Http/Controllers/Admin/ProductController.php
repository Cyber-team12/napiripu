<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Support\SafeCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
                  ->orWhere('sku', 'like', "%{$s}%")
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
        $data = $this->validateProductData($request, false);
        $data['slug'] = Str::slug($data['name']) . '-' . time();
        $data['sku'] = 'NP-' . strtoupper(Str::random(6));

        $this->handleUploadedImage($request, $data);

        Product::create($data);
        SafeCache::forgetStorefrontAndAnalytics();

        return back()->with('success', 'Produk berhasil ditambahkan!');
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validateProductData($request, true);
        $data['slug'] = Str::slug($data['name']) . '-' . $product->id;

        $this->handleUploadedImage($request, $data, $product);

        $product->update($data);
        SafeCache::forgetStorefrontAndAnalytics();

        return back()->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        SafeCache::forgetStorefrontAndAnalytics();
        return back()->with('success', 'Produk berhasil dihapus!');
    }

    /**
     * Validate request input and normalize fields to match products table columns.
     */
    private function validateProductData(Request $request, bool $isUpdate = false): array
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string|max:5000',
            'price' => 'required|integer|min:0',
            'sale_price' => 'nullable|integer|min:0',
            'stock' => 'required|integer|min:0',
            'weight' => 'nullable|string|max:50',
            'status' => 'required|in:active,inactive,draft',
            'is_featured' => 'nullable|boolean',
            'is_flash_sale' => 'nullable|boolean',
            'variant' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp,gif|max:5120',
        ]);

        $data = [
            'name' => $validated['name'],
            'category_id' => (int) $validated['category_id'],
            'price' => (int) $validated['price'],
            'stock' => (int) $validated['stock'],
            'status' => $validated['status'],
        ];

        if (!$isUpdate || $request->exists('description')) {
            $data['description'] = $validated['description'] ?? null;
        }
        if (!$isUpdate || $request->exists('sale_price')) {
            $data['sale_price'] = (!empty($validated['sale_price']) && (int) $validated['sale_price'] > 0)
                ? (int) $validated['sale_price']
                : null;
        }
        if (!$isUpdate || $request->exists('weight')) {
            $numericWeight = isset($validated['weight'])
                ? (int) filter_var($validated['weight'], FILTER_SANITIZE_NUMBER_INT)
                : 0;
            $data['weight'] = $numericWeight > 0 ? $numericWeight : 100;
        }
        if ($request->has('is_featured')) {
            $data['is_featured'] = $request->boolean('is_featured');
        }
        if ($request->has('is_flash_sale')) {
            $data['is_flash_sale'] = $request->boolean('is_flash_sale');
        }
        if ($request->has('variant')) {
            $data['variants'] = filled($validated['variant'] ?? null)
                ? [trim($validated['variant'])]
                : null;
        }

        return $data;
    }

    /**
     * Store uploaded product image to public disk and remove replaced uploaded image if applicable.
     */
    private function handleUploadedImage(Request $request, array &$data, ?Product $existingProduct = null): void
    {
        if (!$request->hasFile('image')) {
            return;
        }

        if ($existingProduct) {
            $oldImages = is_array($existingProduct->images) ? $existingProduct->images : [];
            foreach ($oldImages as $oldPath) {
                if (is_string($oldPath) && str_starts_with($oldPath, 'storage/products/')) {
                    Storage::disk('public')->delete(substr($oldPath, strlen('storage/')));
                }
            }
        }

        $storedRelative = $request->file('image')->store('products', 'public');
        $data['images'] = ['storage/' . $storedRelative];
        $data['thumbnail'] = $storedRelative;
    }
}
