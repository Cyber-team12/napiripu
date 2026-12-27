<?php

namespace App\Support;

use Illuminate\Http\Request;
use Tighten\Ziggy\Ziggy;

class SafeZiggy
{
    private const PUBLIC_ROUTES = [
        'home',
        'products.index',
        'products.show',
        'commission.index',
        'login',
        'register',
    ];

    private const AUTHENTICATED_PREFIXES = [
        'cart.',
        'checkout.',
        'orders.',
        'commission.',
        'profile.',
        'commissions.assets.',
    ];

    private const ALWAYS_HIDDEN_ROUTES = [
        'midtrans.webhook',
        'biteship.webhook',
        'orders.lookup',
        'storage.local',
        'storage.local.upload',
    ];

    /**
     * Build a role-aware Ziggy config that only exposes routes the current page can call.
     */
    public static function forRequest(?Request $request = null): array
    {
        $request ??= request();
        $config = (new Ziggy)->toArray();
        $routes = is_array($config['routes'] ?? null) ? $config['routes'] : [];
        $user = $request->user();
        $isAuthenticated = $user !== null;
        $isAdmin = $isAuthenticated && $user->isAdmin();

        $config['routes'] = array_filter(
            $routes,
            static function ($route, $name) use ($isAuthenticated, $isAdmin): bool {
                $name = (string) $name;

                if (in_array($name, self::ALWAYS_HIDDEN_ROUTES, true)) {
                    return false;
                }

                if (in_array($name, self::PUBLIC_ROUTES, true)) {
                    return true;
                }

                if (! $isAuthenticated) {
                    return false;
                }

                if ($name === 'logout') {
                    return true;
                }

                if (str_starts_with($name, 'admin.')) {
                    return $isAdmin;
                }

                foreach (self::AUTHENTICATED_PREFIXES as $prefix) {
                    if (str_starts_with($name, $prefix)) {
                        return true;
                    }
                }

                return false;
            },
            ARRAY_FILTER_USE_BOTH
        );

        $config['location'] = $request->url();

        return $config;
    }
}
