<?php

namespace App\Http\Controllers\Api\Spa;

use App\Http\Controllers\Controller;
use App\Models\BusinessSetting;
use App\Models\Currency;
use App\Models\Language;
use Illuminate\Http\Request;

class BootstrapController extends Controller
{
    public function __invoke(Request $request)
    {
        $settings = BusinessSetting::query()
            ->whereIn('type', [
                'website_name',
                'site_icon',
                'header_logo',
                'footer_logo',
                'homepage_select',
                'authentication_layout_select',
                'system_default_currency',
                'header_selected_categories',
                'facebook_link',
                'twitter',
                'instagram',
                'youtube',
                'linkedin',
                'about_us_text',
                'contact_address',
                'contact_phone',
                'contact_email',
                'header_stikcy',
                'show_language_switcher',
                'show_currency_switcher',
            ])
            ->pluck('value', 'type');

        $languages = Language::where('status', 1)->orderBy('name')->get(['id', 'name', 'code', 'rtl', 'status', 'app_lang_code']);
        $currencies = Currency::where('status', 1)->orderBy('name')->get(['id', 'name', 'code', 'symbol', 'exchange_rate']);
        $locale = $request->session()->get('locale', env('DEFAULT_LANGUAGE', app()->getLocale()));
        $currentLang = $languages->firstWhere('code', $locale) ?: $languages->first();

        return response()->json([
            'result' => true,
            'data' => [
                'app_name' => $settings['website_name'] ?? config('app.name'),
                'homepage' => $settings['homepage_select'] ?? 'metro',
                'auth_layout' => $settings['authentication_layout_select'] ?? 'boxed',
                'logo' => uploaded_asset($settings['header_logo'] ?? null),
                'footer_logo' => uploaded_asset($settings['footer_logo'] ?? null),
                'favicon' => uploaded_asset($settings['site_icon'] ?? null),
                'settings' => $settings,
                'languages' => $languages,
                'currencies' => $currencies,
                'locale' => $locale,
                'default_language' => env('DEFAULT_LANGUAGE'),
                'rtl' => $currentLang ? (int) $currentLang->rtl === 1 : false,
                'spa' => [
                    'enabled' => (bool) config('spa.enabled'),
                    'modules' => config('spa.modules'),
                ],
            ],
        ]);
    }
}
