<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureSystemKey
{
    /**
     * Handle an incoming request.
     *
     * Same-origin SPA requests (React served by Laravel) are allowed without
     * embedding SYSTEM_KEY in the browser bundle. Mobile/Flutter clients must
     * still send a matching System-Key header.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if ($this->isSameOriginSpaRequest($request)) {
            return $next($request);
        }

        if (
            !$request->header('System-Key') ||
            $request->header('System-Key') !== config('app.system_key')
        ) {
            return response()->json([
                'result' => false,
                'message' => 'Request not found!'
            ]);
        }

        return $next($request);
    }

    protected function isSameOriginSpaRequest(Request $request): bool
    {
        $appHost = parse_url(config('app.url'), PHP_URL_HOST);
        $origins = array_filter([
            $request->headers->get('Origin'),
            $request->headers->get('Referer'),
        ]);

        foreach ($origins as $origin) {
            $host = parse_url($origin, PHP_URL_HOST);
            if ($host && $appHost && strcasecmp($host, $appHost) === 0) {
                return true;
            }

            // Local XAMPP / Vite HMR hosts commonly used during development
            if ($host && in_array(strtolower($host), ['localhost', '127.0.0.1'], true)) {
                return true;
            }
        }

        // Same-host XHR without Origin (some browsers on GET)
        if ($request->getHost() && $appHost && strcasecmp($request->getHost(), $appHost) === 0) {
            if ($request->headers->get('X-Requested-With') === 'XMLHttpRequest') {
                return true;
            }
            if (str_contains((string) $request->header('Accept'), 'application/json')) {
                return true;
            }
        }

        return false;
    }
}
