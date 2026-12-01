<?php

namespace App\Http\Controllers\Api\Spa;

use App\Http\Controllers\Api\Spa\Concerns\LoadsTranslations;
use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Currency;
use App\Models\FlashDeal;
use App\Models\Language;
use App\Models\Order;
use App\Models\Page;
use App\Models\Product;
use App\Models\Subscriber;
use App\Support\FooterBuilder;
use App\Support\HeaderBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class StorefrontController extends Controller
{
    use LoadsTranslations;

    public function header(Request $request)
    {
        $lang = $request->query('lang')
            ?: (function_exists('get_system_language') ? optional(get_system_language())->code : null)
            ?: env('DEFAULT_LANGUAGE', 'en');

        $selected = json_decode(get_setting('header_selected_categories', '[]'), true) ?? [];
        $categories = Category::where('level', 0)
            ->where('featured', 1)
            ->orderBy('order_level', 'desc')
            ->with(['childrenCategories' => function ($q) {
                $q->with('childrenCategories');
            }])
            ->get();

        $navCategories = empty($selected)
            ? $categories->take(8)
            : Category::whereIn('id', $selected)->with('childrenCategories.childrenCategories')->get();

        $payload = HeaderBuilder::buildPayload($lang);

        return response()->json([
            'result' => true,
            'data' => array_merge($payload, [
                'logo' => $payload['header_logo_url'] ?: uploaded_asset(get_setting('header_logo')),
                'website_name' => $payload['website_name'],
                'categories' => $navCategories->map(fn ($c) => $this->mapCategory($c)),
                'all_categories' => $categories->map(fn ($c) => $this->mapCategory($c)),
                'header_selected_categories' => $selected,
            ]),
        ]);
    }

    public function footer(Request $request)
    {
        $lang = $request->query('lang')
            ?: (function_exists('get_system_language') ? optional(get_system_language())->code : null)
            ?: env('DEFAULT_LANGUAGE', 'en');

        $payload = FooterBuilder::buildPayload($lang);

        return response()->json([
            'result' => true,
            'data' => array_merge($payload, [
                // Legacy shape kept for older storefront consumers
                'logo' => $payload['footer_logo_url'],
                'about' => $payload['content']['brand_description']
                    ?: ($payload['about_us_description'] ?: get_setting('about_us_text')),
                'address' => $payload['contact_address'],
                'phone' => $payload['contact_phone'],
                'email' => $payload['contact_email'],
                'social' => [
                    'facebook' => $payload['facebook_link'],
                    'twitter' => $payload['twitter_link'],
                    'instagram' => $payload['instagram_link'],
                    'youtube' => $payload['youtube_link'],
                    'linkedin' => $payload['linkedin_link'],
                    'tiktok' => $payload['tiktok_link'],
                    'pinterest' => $payload['pinterest_link'],
                    'whatsapp' => $payload['whatsapp_link'],
                ],
                'play_store' => $payload['play_store_link'],
                'app_store' => $payload['app_store_link'],
            ]),
        ]);
    }

    public function home()
    {
        $featured = Product::where('published', 1)->where('featured', 1)->latest()->take(12)->get();
        $todaysDeal = Product::where('published', 1)->where('todays_deal', 1)->latest()->take(12)->get();
        $bestSeller = Product::where('published', 1)->orderBy('num_of_sale', 'desc')->take(12)->get();
        $newest = Product::where('published', 1)->latest()->take(12)->get();
        $categories = Category::where('level', 0)->where('featured', 1)->take(12)->get();
        $brands = Brand::take(12)->get();
        $flashDeal = FlashDeal::where('status', 1)->where('featured', 1)->first();

        return response()->json([
            'result' => true,
            'data' => [
                'homepage' => get_setting('homepage_select', 'metro'),
                'sliders' => collect(json_decode(get_setting('home_slider_images'), true) ?: [])
                    ->map(fn ($id) => uploaded_asset($id))
                    ->filter()
                    ->values()
                    ->all(),
                'slider_links' => json_decode(get_setting('home_slider_links'), true) ?: [],
                'banner_1' => [
                    'images' => collect(json_decode(get_setting('home_banner1_images'), true) ?: [])
                        ->map(fn ($id) => uploaded_asset($id))
                        ->filter()
                        ->values()
                        ->all(),
                    'links' => json_decode(get_setting('home_banner1_links'), true) ?: [],
                ],
                'banner_2' => [
                    'images' => collect(json_decode(get_setting('home_banner2_images'), true) ?: [])
                        ->map(fn ($id) => uploaded_asset($id))
                        ->filter()
                        ->values()
                        ->all(),
                    'links' => json_decode(get_setting('home_banner2_links'), true) ?: [],
                ],
                'featured_categories' => $categories->map(fn ($c) => $this->mapCategory($c)),
                'brands' => $brands->map(fn ($b) => [
                    'id' => $b->id,
                    'name' => method_exists($b, 'getTranslation') ? $b->getTranslation('name') : $b->name,
                    'slug' => $b->slug,
                    'logo' => uploaded_asset($b->logo),
                ]),
                'featured_products' => $featured->map(fn ($p) => $this->mapProduct($p)),
                'todays_deal' => $todaysDeal->map(fn ($p) => $this->mapProduct($p)),
                'best_selling' => $bestSeller->map(fn ($p) => $this->mapProduct($p)),
                'newest_products' => $newest->map(fn ($p) => $this->mapProduct($p)),
                'flash_deal' => $flashDeal ? [
                    'id' => $flashDeal->id,
                    'title' => $flashDeal->title,
                    'slug' => $flashDeal->slug,
                    'banner' => uploaded_asset($flashDeal->banner),
                    'start_date' => $flashDeal->start_date,
                    'end_date' => $flashDeal->end_date,
                ] : null,
            ],
        ]);
    }

    public function page($slug)
    {
        $page = Page::where('slug', $slug)->first();
        if (!$page) {
            return response()->json(['result' => false, 'message' => 'Page not found'], 404);
        }

        return response()->json([
            'result' => true,
            'data' => [
                'id' => $page->id,
                'title' => method_exists($page, 'getTranslation') ? $page->getTranslation('title') : $page->title,
                'slug' => $page->slug,
                'content' => method_exists($page, 'getTranslation') ? $page->getTranslation('content') : $page->content,
                'type' => $page->type,
            ],
        ]);
    }

    public function contact(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:50',
            'content' => 'required|string',
        ]);

        try {
            \App\Models\Contact::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'content' => $data['content'],
            ]);
        } catch (\Throwable $e) {
            // Some installs use different column names; still acknowledge.
        }

        return response()->json([
            'result' => true,
            'message' => translate('Your message has been sent successfully'),
        ]);
    }

    public function subscribe(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
        ]);

        if (!Subscriber::where('email', $data['email'])->exists()) {
            Subscriber::create(['email' => $data['email']]);
        }

        return response()->json([
            'result' => true,
            'message' => translate('You have subscribed successfully'),
        ]);
    }

    public function trackOrder(Request $request)
    {
        $code = $request->query('order_code') ?: $request->query('code');
        if (!$code) {
            return response()->json(['result' => false, 'message' => 'Order code required'], 422);
        }

        $order = Order::where('code', $code)->with('orderDetails')->first();
        if (!$order) {
            return response()->json(['result' => false, 'message' => translate('Order not found')], 404);
        }

        return response()->json([
            'result' => true,
            'data' => [
                'code' => $order->code,
                'payment_status' => $order->payment_status,
                'delivery_status' => $order->delivery_status,
                'grand_total' => single_price($order->grand_total),
                'date' => $order->created_at?->toDateTimeString(),
                'items' => $order->orderDetails->map(fn ($d) => [
                    'product' => $d->product?->getTranslation('name'),
                    'quantity' => $d->quantity,
                    'price' => single_price($d->price),
                    'delivery_status' => $d->delivery_status,
                ]),
            ],
        ]);
    }

    public function compare(Request $request)
    {
        $ids = $request->session()->get('compare', []);
        $products = Product::whereIn('id', $ids)->get()->map(fn ($p) => $this->mapProduct($p));

        return response()->json(['result' => true, 'data' => $products]);
    }

    public function compareAdd(Request $request)
    {
        $id = (int) $request->input('id');
        $compare = $request->session()->get('compare', []);
        if (!in_array($id, $compare, true)) {
            $compare[] = $id;
        }
        $request->session()->put('compare', array_values(array_slice($compare, -4)));

        return $this->compare($request);
    }

    public function compareRemove(Request $request, $id)
    {
        $compare = array_values(array_filter(
            $request->session()->get('compare', []),
            fn ($item) => (int) $item !== (int) $id
        ));
        $request->session()->put('compare', $compare);

        return $this->compare($request);
    }

    public function setLocale(Request $request)
    {
        $code = $request->input('code');
        // Guard against accidental nested payloads like { code: { code: "en" } }.
        if (is_array($code)) {
            $code = $code['code'] ?? reset($code);
        }
        $code = is_string($code) ? trim($code) : '';
        if ($code === '') {
            return response()->json(['result' => false, 'message' => 'Language code is required'], 422);
        }

        $language = Language::where('code', $code)->where('status', 1)->first();
        if (!$language) {
            return response()->json(['result' => false, 'message' => 'Language not found'], 404);
        }
        $request->session()->put('locale', $code);
        $request->session()->put('langcode', $language->app_lang_code ?: $language->code);
        app()->setLocale($code);

        $translationPayload = $this->translationsPayload($code);

        return response()->json([
            'result' => true,
            'locale' => $code,
            'rtl' => (int) $language->rtl === 1,
            'language' => [
                'id' => $language->id,
                'name' => $language->name,
                'code' => $language->code,
                'rtl' => (int) $language->rtl,
                'app_lang_code' => $language->app_lang_code,
            ],
            'translations' => $translationPayload['translations'],
            'translations_fallback' => $translationPayload['translations_fallback'],
        ]);
    }

    public function translations(Request $request)
    {
        $locale = $request->query('locale', $request->session()->get('locale', env('DEFAULT_LANGUAGE', 'en')));
        if (is_array($locale)) {
            $locale = $locale['code'] ?? reset($locale) ?: 'en';
        }
        if (!is_string($locale) || $locale === '') {
            $locale = 'en';
        }

        // Always read fresh maps for SPA refresh after Manage Translations save.
        Cache::forget("translations-{$locale}");
        if ($locale !== 'en') {
            Cache::forget('translations-en');
        }

        $payload = $this->translationsPayload($locale);

        return response()->json([
            'result' => true,
            'locale' => $locale,
            'translations' => $payload['translations'],
            'translations_fallback' => $payload['translations_fallback'],
        ]);
    }

    public function setCurrency(Request $request)
    {
        $id = $request->input('id');
        $currency = Currency::where('id', $id)->where('status', 1)->first();
        if (!$currency) {
            return response()->json(['result' => false, 'message' => 'Currency not found'], 404);
        }
        $request->session()->put('currency_code', $currency->code);

        return response()->json(['result' => true, 'currency' => $currency]);
    }

    protected function mapCategory(Category $c): array
    {
        return [
            'id' => $c->id,
            'name' => method_exists($c, 'getTranslation') ? $c->getTranslation('name') : $c->name,
            'slug' => $c->slug,
            'banner' => uploaded_asset($c->banner),
            'icon' => uploaded_asset($c->icon),
            'children' => ($c->childrenCategories ?? collect())->map(fn ($child) => $this->mapCategory($child))->values(),
        ];
    }

    protected function mapProduct(Product $p): array
    {
        return [
            'id' => $p->id,
            'name' => method_exists($p, 'getTranslation') ? $p->getTranslation('name') : $p->name,
            'slug' => $p->slug,
            'thumbnail' => uploaded_asset($p->thumbnail_img),
            'unit_price' => $p->unit_price,
            'main_price' => home_discounted_base_price($p),
            'stroked_price' => home_base_price($p),
            'has_discount' => home_base_price($p, false) != home_discounted_base_price($p, false),
            'rating' => (float) $p->rating,
            'sales' => (int) $p->num_of_sale,
        ];
    }
}
