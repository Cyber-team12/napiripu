<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $params = [];

        if ($request->filled('category')) {
            $category = Category::where('slug', $request->category)
                ->orWhere('name', $request->category)
                ->first();
            $params['category'] = $category ? $category->name : $request->category;
        }

        if ($request->filled('search')) {
            $params['search'] = $request->search;
        }

        return redirect()->to(route('home', $params) . '#catalog');
    }

    public function show(Product $product)
    {
        abort_unless($product->status === 'active', 404);

        $product->load([
            'category',
            'reviews.user:id,name,avatar',
        ]);
        $product->increment('view_count');

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'active')
            ->limit(4)
            ->get();

        return Inertia::render('Customer/ProductDetail', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }
}
