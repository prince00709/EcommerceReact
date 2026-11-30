<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ServeReactSpa
{
    /**
     * Paths / patterns that must remain Laravel-rendered (callbacks, files, install).
     */
    protected array $laravelOnly = [
        'api/*',
        'sanctum/*',
        'refresh-csrf',
        'aiz-uploader*',
        'invoice/*',
        'invoice-print/*',
        'sitemap.xml',
        'feeds/*',
        'social-login/*',
        'apple-callback',
        'stripe/*',
        'paypal/*',
        'sslcommerz*',
        'paytm*',
        'payhere*',
        'razorpay*',
        'rozer*',
        'paystack*',
        'iyzico*',
        'bkash*',
        'nagad*',
        'aamarpay*',
        'ngenius*',
        'instamojo*',
        'mercadopago*',
        'voguepay*',
        'payku*',
        'paymob*',
        'tap*',
        'authorizenet*',
        'dopay/*',
        'phonepe*',
        'flutterwave*',
        'cyber-source*',
        'cybersource*',
        'install*',
        'update*',
        'demo/*',
        'cron*',
        'storage/*',
        'assets/*',
        'build/*',
        '@vite*',
        'livewire/*',
        'log-viewer*',
    ];

    public function handle(Request $request, Closure $next)
    {
        if (!config('spa.enabled')) {
            return $next($request);
        }

        // Only intercept document navigations; let XHR/JSON and non-GET through to Blade/API.
        if (!$request->isMethod('GET') && !$request->isMethod('HEAD')) {
            return $next($request);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return $next($request);
        }

        $path = ltrim($request->path(), '/');

        // Subdirectory installs sometimes leave the folder segment on path().
        $base = trim((string) (parse_url((string) config('app.url'), PHP_URL_PATH) ?: ''), '/');
        if ($base !== '' && ($path === $base || str_starts_with($path, $base . '/'))) {
            $path = ltrim(substr($path, strlen($base)), '/');
        }

        foreach ($this->laravelOnly as $pattern) {
            if ($request->is($pattern) || ($base !== '' && $request->is($base . '/' . $pattern))) {
                return $next($request);
            }
            // Also match against normalized path for api/* etc.
            if (\Illuminate\Support\Str::is($pattern, $path)) {
                return $next($request);
            }
        }

        if (!$this->matchesEnabledModule($path)) {
            return $next($request);
        }

        return response()->view('spa');
    }

    protected function matchesEnabledModule(string $path): bool
    {
        $modules = config('spa.modules', []);

        // Smoke / explicit SPA entry
        if ($path === 'app-smoke' || str_starts_with($path, 'app-smoke/')) {
            return true;
        }

        if (!empty($modules['admin']) && (str_starts_with($path, 'admin') || $path === 'admin')) {
            return true;
        }

        if (!empty($modules['seller']) && (str_starts_with($path, 'seller') || $path === 'seller')) {
            return true;
        }

        if (!empty($modules['auth'])) {
            $authPrefixes = [
                'users/login', 'users/registration', 'users/logout',
                'seller/login', 'seller/registration',
                'admin/login',
                'password', 'email', 'verify',
                'customer-reg', 'shop-reg', 'registration',
            ];
            foreach ($authPrefixes as $prefix) {
                if ($path === $prefix || str_starts_with($path, $prefix . '/') || str_starts_with($path, $prefix)) {
                    // admin/login handled above when admin module on; still allow auth module
                    if (str_starts_with($path, 'admin/') && empty($modules['admin']) && $path !== 'admin/login') {
                        continue;
                    }
                    return true;
                }
            }
        }

        if (!empty($modules['customer'])) {
            $customerPrefixes = [
                'dashboard', 'profile', 'purchase_history', 'wishlists', 'wallet',
                'support_ticket', 'customer_products', 'addresses', 'conversations',
                'product-queries', 'customer/all-notifications', 'all-notifications',
            ];
            foreach ($customerPrefixes as $prefix) {
                if ($path === $prefix || str_starts_with($path, $prefix . '/')) {
                    return true;
                }
            }
        }

        if (!empty($modules['addons'])) {
            $addonPrefixes = ['preorder', 'affiliate', 'wholesale', 'pos', 'clubpoint', 'club-points', 'refund-request'];
            foreach ($addonPrefixes as $prefix) {
                if ($path === $prefix || str_starts_with($path, $prefix . '/')) {
                    return true;
                }
            }
        }

        if (!empty($modules['storefront'])) {
            // Catch-all storefront (home, product, cart, checkout, blog, cms slug, etc.)
            // Admin/seller already handled above.
            if (str_starts_with($path, 'admin') || str_starts_with($path, 'seller')) {
                return false;
            }
            return true;
        }

        return false;
    }
}
