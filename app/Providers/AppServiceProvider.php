<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $trustedProxies = config('app.trusted_proxies');
        if ((is_string($trustedProxies) && $trustedProxies !== '') || (is_array($trustedProxies) && $trustedProxies !== [])) {
            TrustProxies::at($trustedProxies);
        }

        RateLimiter::for('web', fn (Request $request) => Limit::perMinute(120)->by('web-ip:'.$request->ip()));

        RateLimiter::for('auth', function (Request $request) {
            $rawEmail = $request->input('email');
            $email = is_string($rawEmail) ? strtolower(trim($rawEmail)) : '';

            return [
                Limit::perMinute(15)->by('auth-ip:'.$request->ip()),
                Limit::perMinute(5)->by('auth-email:'.hash('sha256', $email.'|'.$request->ip())),
            ];
        });

        RateLimiter::for('register', fn (Request $request) => [
            Limit::perMinute(3)->by('register-ip:'.$request->ip()),
            Limit::perHour(10)->by('register-ip-hour:'.$request->ip()),
        ]);

        RateLimiter::for('order-lookup', fn (Request $request) => [
            Limit::perMinute(20)->by('lookup-user:'.($request->user()?->id ?? 'guest-'.$request->ip())),
            Limit::perMinute(30)->by('lookup-ip:'.$request->ip()),
        ]);

        RateLimiter::for('cart', fn (Request $request) => [
            Limit::perMinute(30)->by('cart-user:'.($request->user()?->id ?? 'guest-'.$request->ip())),
            Limit::perMinute(60)->by('cart-ip:'.$request->ip()),
        ]);

        RateLimiter::for('checkout', fn (Request $request) => [
            Limit::perMinute(10)->by('checkout-user:'.($request->user()?->id ?? 'guest-'.$request->ip())),
            Limit::perMinute(20)->by('checkout-ip:'.$request->ip()),
        ]);

        RateLimiter::for('external-api', fn (Request $request) => [
            Limit::perMinute(10)->by('external-user:'.($request->user()?->id ?? 'guest-'.$request->ip())),
            Limit::perMinute(30)->by('external-ip:'.$request->ip()),
        ]);

        RateLimiter::for('uploads', fn (Request $request) => [
            Limit::perMinute(10)->by('upload-user:'.($request->user()?->id ?? 'guest-'.$request->ip())),
            Limit::perMinute(20)->by('upload-ip:'.$request->ip()),
        ]);

        RateLimiter::for('mutations', fn (Request $request) => [
            Limit::perMinute(20)->by('mutation-user:'.($request->user()?->id ?? 'guest-'.$request->ip())),
            Limit::perMinute(40)->by('mutation-ip:'.$request->ip()),
        ]);

        RateLimiter::for('sensitive', fn (Request $request) => [
            Limit::perMinute(5)->by('sensitive-user:'.($request->user()?->id ?? 'guest-'.$request->ip())),
            Limit::perMinute(10)->by('sensitive-ip:'.$request->ip()),
        ]);

        RateLimiter::for('pdf-export', fn (Request $request) => [
            Limit::perMinute(5)->by('pdf-user:'.($request->user()?->id ?? 'guest-'.$request->ip())),
            Limit::perMinute(10)->by('pdf-ip:'.$request->ip()),
        ]);

        RateLimiter::for('webhooks', fn (Request $request) => Limit::perMinute(60)->by('webhook-ip:'.$request->ip()));
    }
}
