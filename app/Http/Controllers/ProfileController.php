<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Promotion;
use App\Services\OrderPaymentService;
use App\Support\CommissionCatalog;
use App\Support\SafeCache;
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
    public function index(Request $request, OrderPaymentService $orderPaymentService)
    {
        $user = $request->user();
        $orderPaymentService->cancelExpiredOrders($user->id);

        $orders = $user->orders()
            ->with(['items.product', 'shipment', 'payment'])
            ->latest()
            ->orderByDesc('id')
            ->take(10)
            ->get();

        $suggestedProducts = Product::where('status', 'active')
            ->take(6)
            ->get();

        $activePromotions = Promotion::available($user->id)
            ->orderByDesc('id')
            ->get(['id', 'name', 'code', 'type', 'value']);

        return Inertia::render('Customer/Profile', [
            'user' => $user,
            'orders' => $orders,
            'orderStats' => [
                'total' => $user->orders()->count(),
                'in_transit' => $user->orders()->whereIn('status', ['processing', 'shipped'])->count(),
            ],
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
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'phone' => 'nullable|string|max:20',
            'avatar' => ['nullable', Rule::in(CommissionCatalog::avatarPresets())],
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'province' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
        ]);

        $user->update($validated);
        SafeCache::forgetAdminSummaries();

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

        $destination = $request->user()->isAdmin() ? 'admin.settings.index' : 'profile.index';

        return redirect()->route($destination)
            ->with('success', 'Password berhasil diperbarui!');
    }
}
