<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Promotion;
use App\Support\CommissionCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;

class ProfileController extends Controller
{
    /**
     * Display the customer profile page.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Load customer recent orders with items & shipment
        $orders = Order::where('user_id', $user->id)
            ->with(['items.product', 'shipment', 'payment'])
            ->latest()
            ->take(10)
            ->get();

        // Sample favorite products for wishlist (or recent products)
        $suggestedProducts = Product::where('status', 'active')
            ->take(6)
            ->get();

        // Active promotions from database
        $activePromotions = Promotion::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            })
            ->orderByDesc('id')
            ->get(['id', 'name', 'code', 'type', 'value']);

        return Inertia::render('Customer/Profile', [
            'user' => $user,
            'orders' => $orders,
            'suggestedProducts' => $suggestedProducts,
            'activePromotions' => $activePromotions,
        ]);
    }

    /**
     * Update customer profile info.
     */
    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'avatar' => ['nullable', Rule::in(CommissionCatalog::avatarPresets())],
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'province' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
        ]);

        $user->update($validated);

        return redirect()->route('profile.index')
            ->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Update customer password.
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        $request->session()->regenerate();

        return redirect()->route('profile.index')
            ->with('success', 'Password berhasil diperbarui!');
    }
}
