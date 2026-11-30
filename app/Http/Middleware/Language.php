<?php

namespace App\Http\Middleware;

use App;
use Config;
use Closure;
use Session;
use Carbon\Carbon;

class Language
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (Session::has('locale')) {
            $locale = Session::get('locale');
        } else {
            $locale = env('DEFAULT_LANGUAGE', 'en');
        }

        // Corrupt sessions may store nested arrays from bad SPA payloads.
        if (is_array($locale)) {
            $locale = $locale['code'] ?? reset($locale) ?: env('DEFAULT_LANGUAGE', 'en');
        }
        if (!is_string($locale) || $locale === '') {
            $locale = env('DEFAULT_LANGUAGE', 'en');
        }

        App::setLocale($locale);
        $request->session()->put('locale', $locale);

        $langcode = Session::has('langcode') ? Session::get('langcode') : 'en';
        if (is_array($langcode)) {
            $langcode = $langcode['code'] ?? reset($langcode) ?: 'en';
        }
        if (!is_string($langcode) || $langcode === '') {
            $langcode = 'en';
        }
        Carbon::setLocale($langcode);

        return $next($request);
    }
}
