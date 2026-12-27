<?php

namespace App\Support;

use Closure;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Throwable;

class SafeCache
{
    public const KEY_STOREFRONT = 'home:storefront:v3';

    public const KEY_DASHBOARD = 'admin:dashboard:summary:v2';

    public const KEY_ANALYTICS = 'admin:analytics:summary';

    /**
     * Read from the configured cache store (Redis in local/prod),
     * falling back cleanly to direct execution if Redis is unavailable.
     */
    public static function remember(string $key, int $ttlSeconds, Closure $resolver): mixed
    {
        try {
            if (Cache::has($key)) {
                return Cache::get($key);
            }
        } catch (Throwable $e) {
            Log::warning("Cache read fallback for key [{$key}]: {$e->getMessage()}");

            return $resolver();
        }

        $value = $resolver();

        try {
            Cache::put($key, $value, $ttlSeconds);
        } catch (Throwable $e) {
            Log::warning("Cache write fallback for key [{$key}]: {$e->getMessage()}");
        }

        return $value;
    }

    /**
     * Remove one or more cache keys without failing if Redis is offline.
     */
    public static function forget(string ...$keys): void
    {
        foreach ($keys as $key) {
            try {
                Cache::forget($key);
            } catch (Throwable $e) {
                Log::warning("Failed to forget cache key [{$key}]: {$e->getMessage()}");
            }
        }
    }

    public static function forgetStorefrontAndAnalytics(): void
    {
        self::forget(self::KEY_STOREFRONT, self::KEY_DASHBOARD, self::KEY_ANALYTICS);
    }

    public static function forgetAdminSummaries(): void
    {
        self::forget(self::KEY_DASHBOARD, self::KEY_ANALYTICS);
    }
}
