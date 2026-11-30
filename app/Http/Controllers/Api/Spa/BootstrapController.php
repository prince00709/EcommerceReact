<?php

namespace App\Http\Controllers\Api\Spa;

use App\Http\Controllers\Api\Spa\Concerns\LoadsTranslations;
use App\Http\Controllers\Controller;
use App\Models\BusinessSetting;
use App\Models\Currency;
use App\Models\Language;
use Illuminate\Http\Request;

class BootstrapController extends Controller
{
    use LoadsTranslations;

    public function __invoke(Request $request)
    {
        $settings = BusinessSetting::query()
            ->whereIn('type', [
                'website_name',
                'site_icon',
                'header_logo',
                'footer_logo',
                'system_logo_black',
                'system_logo_white',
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
                'admin_page_header_bg_mode',
                'admin_page_header_bg',
                'admin_page_header_bg_from',
                'admin_page_header_bg_to',
                'admin_page_header_text',
                'admin_page_header_muted',
            ])
            ->pluck('value', 'type');

        $languages = Language::where('status', 1)->orderBy('name')->get(['id', 'name', 'code', 'rtl', 'status', 'app_lang_code']);
        $currencies = Currency::where('status', 1)->orderBy('name')->get(['id', 'name', 'code', 'symbol', 'exchange_rate']);
        $locale = $request->session()->get('locale', env('DEFAULT_LANGUAGE', app()->getLocale()));
        if (is_array($locale)) {
            $locale = $locale['code'] ?? reset($locale) ?: env('DEFAULT_LANGUAGE', 'en');
            $request->session()->put('locale', $locale);
        }
        if (!is_string($locale) || $locale === '') {
            $locale = env('DEFAULT_LANGUAGE', 'en');
        }
        $currentLang = $languages->firstWhere('code', $locale) ?: $languages->first();
        $translationPayload = $this->translationsPayload($locale);

        return response()->json([
            'result' => true,
            'data' => [
                'app_name' => $settings['website_name'] ?? config('app.name'),
                'homepage' => $settings['homepage_select'] ?? 'metro',
                'auth_layout' => $settings['authentication_layout_select'] ?? 'boxed',
                'logo' => uploaded_asset($settings['header_logo'] ?? null),
                'footer_logo' => uploaded_asset($settings['footer_logo'] ?? null),
                // Light admin shell: black logo on transparent (no plate / outline)
                'admin_logo' => static_asset('assets/img/admin-logo-black.png'),
                'admin_logo_mark' => static_asset('assets/img/admin-logo-mark-black.png'),
                'logo_black' => uploaded_asset($settings['system_logo_black'] ?? null)
                    ?: static_asset('assets/img/admin-logo-black.png'),
                'logo_white' => uploaded_asset($settings['system_logo_white'] ?? null),
                'favicon' => uploaded_asset($settings['site_icon'] ?? null),
                'settings' => $settings,
                'page_header' => [
                    'admin_page_header_bg_mode' => $settings['admin_page_header_bg_mode'] ?? 'gradient',
                    'admin_page_header_bg' => $settings['admin_page_header_bg'] ?? '#090909',
                    'admin_page_header_bg_from' => $settings['admin_page_header_bg_from'] ?? '#090909',
                    'admin_page_header_bg_to' => $settings['admin_page_header_bg_to'] ?? '#102033',
                    'admin_page_header_text' => $settings['admin_page_header_text'] ?? '#ffffff',
                    'admin_page_header_muted' => $settings['admin_page_header_muted'] ?? '#a3a3a3',
                ],
                'languages' => $languages,
                'currencies' => $currencies,
                'locale' => $locale,
                'default_language' => env('DEFAULT_LANGUAGE'),
                'rtl' => $currentLang ? (int) $currentLang->rtl === 1 : false,
                'translations' => $translationPayload['translations'],
                'translations_fallback' => $translationPayload['translations_fallback'],
                'spa' => [
                    'enabled' => (bool) config('spa.enabled'),
                    'modules' => config('spa.modules'),
                ],
            ],
        ]);
    }
}
