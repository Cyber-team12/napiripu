<?php

namespace App\Http\Middleware;

use App\Models\CartItem;
use App\Models\Commission;
use App\Support\SafeZiggy;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user(),
            ],
            'cartCount' => fn () => $request->user()
                ? (int) CartItem::whereHas('cart', fn ($q) => $q->where('user_id', $request->user()->id))->sum('quantity')
                : 0,
            'pendingCommissionsCount' => fn () => $request->user()?->isAdmin()
                ? (int) Commission::where('status', 'pending')->count()
                : 0,
            'ziggy' => fn () => SafeZiggy::forRequest($request),
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
            'locale' => app()->getLocale(),
        ];
    }
}
