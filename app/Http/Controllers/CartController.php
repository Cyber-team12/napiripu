<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $this->getOrCreateCart($request);
        $cart->load('items.product');

        return Inertia::render('Customer/Cart', [
            'cart' => $cart,
        ]);
    }

    public function addItem(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'variant_options' => 'nullable|array',
        ]);

        $product = Product::findOrFail($request->product_id);
        $cart = $this->getOrCreateCart($request);
        $qty = (int) $request->quantity;

        $existingItem = $cart->items()
            ->where('product_id', $product->id)
            ->first();

        if ($existingItem) {
            $existingItem->update([
                'quantity' => $existingItem->quantity + $qty,
            ]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $qty,
                'variant_options' => $request->variant_options,
                'price' => $product->sale_price ?? $product->price,
            ]);
        }

        return back()->with('success', "\"{$product->name}\" ({$qty}x) berhasil ditambahkan ke keranjang!");
    }

    public function updateItem(Request $request, CartItem $cartItem)
    {
        $this->ensureCartItemOwner($request, $cartItem);

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem->update(['quantity' => (int) $validated['quantity']]);

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function removeItem(Request $request, CartItem $cartItem)
    {
        $this->ensureCartItemOwner($request, $cartItem);

        $cartItem->delete();
        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    private function ensureCartItemOwner(Request $request, CartItem $cartItem): void
    {
        $cartItem->loadMissing('cart');

        if (!$cartItem->cart || (int) $cartItem->cart->user_id !== (int) $request->user()?->id) {
            abort(404);
        }
    }

    private function getOrCreateCart(Request $request): Cart
    {
        if ($request->user()) {
            return Cart::firstOrCreate(['user_id' => $request->user()->id]);
        }

        $sessionId = $request->session()->getId();
        return Cart::firstOrCreate(['session_id' => $sessionId]);
    }
}
