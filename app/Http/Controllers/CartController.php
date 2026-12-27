<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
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
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1|max:1000',
            'variant_options' => 'nullable|array',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        if ($product->status !== 'active') {
            throw ValidationException::withMessages([
                'product_id' => 'Produk ini sedang tidak tersedia.',
            ]);
        }

        $cart = $this->getOrCreateCart($request);
        $qty = (int) $validated['quantity'];
        $existingItem = $cart->items()->where('product_id', $product->id)->first();
        $newQuantity = (int) ($existingItem?->quantity ?? 0) + $qty;
        $available = max(0, (int) $product->stock);

        if ($newQuantity > $available) {
            throw ValidationException::withMessages([
                'quantity' => "Stok produk \"{$product->name}\" tidak mencukupi (tersisa {$available}).",
            ]);
        }

        if ($existingItem) {
            $existingItem->update(['quantity' => $newQuantity]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $qty,
                'variant_options' => $validated['variant_options'] ?? null,
                'price' => $product->sale_price ?? $product->price,
            ]);
        }

        return back()->with('success', "\"{$product->name}\" ({$qty}x) berhasil ditambahkan ke keranjang!");
    }

    public function updateItem(Request $request, CartItem $cartItem)
    {
        $this->ensureCartItemOwner($request, $cartItem);
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:1000',
        ]);

        $cartItem->loadMissing('product');
        if ($cartItem->product?->status !== 'active') {
            throw ValidationException::withMessages([
                'quantity' => 'Produk ini sudah tidak tersedia. Hapus dari keranjang untuk melanjutkan.',
            ]);
        }

        $available = max(0, (int) $cartItem->product->stock);
        $quantity = (int) $validated['quantity'];

        if ($quantity > $available) {
            throw ValidationException::withMessages([
                'quantity' => "Stok produk \"{$cartItem->product?->name}\" tidak mencukupi (tersisa {$available}).",
            ]);
        }

        $cartItem->update(['quantity' => $quantity]);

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
        if (! $cartItem->cart || (int) $cartItem->cart->user_id !== (int) $request->user()?->id) {
            abort(404);
        }
    }

    private function getOrCreateCart(Request $request): Cart
    {
        if ($request->user()) {
            return Cart::firstOrCreate(['user_id' => $request->user()->id]);
        }

        return Cart::firstOrCreate(['session_id' => $request->session()->getId()]);
    }
}
