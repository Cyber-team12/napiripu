<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $cart = Cart::where('user_id', $request->user()->id)
            ->with('items.product')
            ->firstOrFail();

        return Inertia::render('Customer/Checkout', [
            'cart' => $cart,
            'user' => $request->user(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'shipping_city' => 'required|string|max:100',
            'shipping_province' => 'required|string|max:100',
            'shipping_postal_code' => 'required|string|max:10',
            'shipping_courier' => 'required|string',
            'shipping_service' => 'required|string',
            'payment_method' => 'required|string',
            'notes' => 'nullable|string',
            'promo_code' => 'nullable|string',
        ]);

        $cart = Cart::where('user_id', $request->user()->id)
            ->with('items.product')
            ->firstOrFail();

        if ($cart->items->isEmpty()) {
            return back()->with('error', 'Keranjang kosong.');
        }

        $subtotal = $cart->items->sum(fn($item) => $item->price * $item->quantity);
        $discountAmount = 0;
        $promotionId = null;

        // Apply promo code
        if ($request->filled('promo_code')) {
            $promo = Promotion::where('code', $request->promo_code)
                ->where('is_active', true)
                ->first();

            if ($promo && $subtotal >= $promo->min_purchase) {
                $promotionId = $promo->id;
                $discountAmount = match ($promo->type) {
                    'percentage' => min(
                        $subtotal * $promo->value / 100,
                        $promo->max_discount ?? PHP_INT_MAX
                    ),
                    'fixed' => $promo->value,
                    default => 0,
                };
                $promo->increment('usage_count');
            }
        }

        $shippingCost = $this->calculateShipping($request);
        $total = $subtotal - $discountAmount + $shippingCost;

        $order = Order::create([
            'order_number' => 'NP-' . strtoupper(Str::random(8)),
            'user_id' => $request->user()->id,
            'promotion_id' => $promotionId,
            'status' => 'pending',
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'shipping_cost' => $shippingCost,
            'total' => $total,
            'shipping_name' => $request->shipping_name,
            'shipping_phone' => $request->shipping_phone,
            'shipping_address' => $request->shipping_address,
            'shipping_city' => $request->shipping_city,
            'shipping_province' => $request->shipping_province,
            'shipping_postal_code' => $request->shipping_postal_code,
            'shipping_courier' => $request->shipping_courier,
            'shipping_service' => $request->shipping_service,
            'notes' => $request->notes,
        ]);

        foreach ($cart->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'price' => $item->price,
                'quantity' => $item->quantity,
                'variant_options' => $item->variant_options,
                'subtotal' => $item->price * $item->quantity,
            ]);

            $item->product->decrement('stock', $item->quantity);
            $item->product->increment('sold_count', $item->quantity);
        }

        Payment::create([
            'order_id' => $order->id,
            'payment_method' => $request->payment_method,
            'status' => 'pending',
            'amount' => $total,
            'expired_at' => now()->addHours(24),
        ]);

        // Clear cart
        $cart->items()->delete();

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pesanan berhasil dibuat!');
    }

    private function calculateShipping(Request $request): int
    {
        // Simplified shipping calculation
        // In production, integrate with Biteship API
        $baseCost = match ($request->shipping_courier) {
            'jne' => 15000,
            'jnt' => 12000,
            'sicepat' => 13000,
            'anteraja' => 11000,
            'pos' => 10000,
            default => 15000,
        };

        return $baseCost;
    }
}
