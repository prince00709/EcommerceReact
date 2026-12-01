<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Admin\Concerns\SetupApiHelpers;
use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\Page;
use App\Models\PageTranslation;
use App\Support\FooterBuilder;
use App\Support\HeaderBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WebsiteApiController extends Controller
{
    use SetupApiHelpers;

    /** @var array<int, string> */
    protected array $appearanceKeys = [
        // System
        'site_name',
        'website_name',
        'site_motto',
        'site_icon',
        'system_logo_white',
        'system_logo_black',
        'uploaded_image_format',
        // General
        'base_color',
        'base_hov_color',
        'secondary_base_color',
        'secondary_base_hov_color',
        'flash_deal_banner',
        'flash_deal_banner_small',
        // Watermark
        'use_image_watermark',
        'image_watermark_type',
        'watermark_image',
        'watermark_text',
        'watermark_text_size',
        'watermark_text_color',
        'watermark_position',
        // SEO
        'meta_title',
        'meta_description',
        'meta_keywords',
        'meta_image',
        // Scripts
        'header_script',
        'footer_script',
        // Admin page hero theme
        'admin_page_header_bg_mode',
        'admin_page_header_bg',
        'admin_page_header_bg_from',
        'admin_page_header_bg_to',
        'admin_page_header_text',
        'admin_page_header_muted',
    ];

    /** @var array<int, string> */
    protected array $assetKeys = [
        'site_icon',
        'system_logo_white',
        'system_logo_black',
        'flash_deal_banner',
        'flash_deal_banner_small',
        'watermark_image',
        'meta_image',
    ];

    public function appearanceShow(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $this->getBs($this->appearanceKeys);
        $data['timezone'] = function_exists('app_timezone') ? app_timezone() : config('app.timezone');
        $data['timezones'] = function_exists('timezones') ? timezones() : [];

        foreach ($this->assetKeys as $key) {
            $data[$key.'_url'] = !empty($data[$key]) ? uploaded_asset($data[$key]) : null;
        }

        // Defaults for page hero (match current black SPA headers)
        $data['admin_page_header_bg_mode'] = $data['admin_page_header_bg_mode'] ?: 'gradient';
        $data['admin_page_header_bg'] = $data['admin_page_header_bg'] ?: '#090909';
        $data['admin_page_header_bg_from'] = $data['admin_page_header_bg_from'] ?: '#090909';
        $data['admin_page_header_bg_to'] = $data['admin_page_header_bg_to'] ?: '#102033';
        $data['admin_page_header_text'] = $data['admin_page_header_text'] ?: '#ffffff';
        $data['admin_page_header_muted'] = $data['admin_page_header_muted'] ?: '#a3a3a3';

        return $this->ok($data);
    }

    public function appearanceUpdate(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $types = $request->input('types');
        if (!is_array($types) || !count($types)) {
            // Allow posting flat keys without types[]
            $types = array_values(array_filter(
                array_merge($this->appearanceKeys, ['timezone']),
                fn ($key) => $request->has($key)
            ));
        }

        $allowed = array_flip(array_merge($this->appearanceKeys, ['timezone']));

        foreach ($types as $type) {
            if (!isset($allowed[$type])) {
                continue;
            }

            $value = $request->input($type);

            if ($type === 'site_name') {
                $this->overWriteEnvFile('APP_NAME', (string) $value);
                $this->setBs('site_name', $value);
                continue;
            }

            if ($type === 'timezone') {
                $this->overWriteEnvFile('APP_TIMEZONE', (string) $value);
                continue;
            }

            if ($type === 'use_image_watermark') {
                $on = !empty($value) && $value !== '0' && $value !== 'off' && $value !== false;
                $this->setBs($type, $on ? 'on' : '0');
                continue;
            }

            $this->setBs($type, $value);
        }

        $this->clearCache();

        return $this->appearanceShow($request);
    }

    public function pagesIndex(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $pages = Page::query()
            ->where('type', '!=', 'home_page')
            ->with('page_translations')
            ->orderBy('id')
            ->get()
            ->map(fn (Page $page) => $this->serializePage($page, false));

        $languages = Language::query()
            ->where('status', 1)
            ->orderBy('name')
            ->get(['id', 'name', 'code']);

        return $this->ok([
            'pages' => $pages,
            'languages' => $languages,
            'default_language' => env('DEFAULT_LANGUAGE', 'en'),
            'home_url' => url('/'),
        ]);
    }

    public function pageShow(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $page = Page::with('page_translations')->findOrFail($id);
        $languages = Language::query()
            ->where('status', 1)
            ->orderBy('name')
            ->get(['id', 'name', 'code']);

        return $this->ok([
            'page' => $this->serializePage($page, true),
            'languages' => $languages,
            'default_language' => env('DEFAULT_LANGUAGE', 'en'),
            'home_url' => url('/'),
        ]);
    }

    public function pageStore(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate([
            'slug' => 'required|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'keywords' => 'nullable|string',
            'meta_image' => 'nullable|string|max:255',
            'translations' => 'required|array',
            'translations.*.title' => 'nullable|string|max:255',
            'translations.*.content' => 'nullable|string',
            'translations.*.contact' => 'nullable|array',
        ]);

        $slug = $this->normalizeSlug($data['slug']);
        if ($slug === '' || Page::where('slug', $slug)->exists()) {
            return $this->fail('Slug has already been used or is invalid.');
        }

        $defaultLang = env('DEFAULT_LANGUAGE', 'en');
        $translations = $data['translations'] ?? [];
        $defaultTitle = trim((string) ($translations[$defaultLang]['title'] ?? ''));
        if ($defaultTitle === '') {
            // fallback: first non-empty title
            foreach ($translations as $tr) {
                if (!empty($tr['title'])) {
                    $defaultTitle = trim((string) $tr['title']);
                    break;
                }
            }
        }
        if ($defaultTitle === '') {
            return $this->fail('Title is required for at least one language.');
        }

        $page = DB::transaction(function () use ($data, $slug, $defaultLang, $translations, $defaultTitle) {
            $page = new Page();
            $page->type = 'custom_page';
            $page->slug = $slug;
            $page->title = $defaultTitle;
            $page->content = $this->contentForStore($translations[$defaultLang] ?? [], false);
            $page->meta_title = $data['meta_title'] ?? null;
            $page->meta_description = $data['meta_description'] ?? null;
            $page->keywords = $data['keywords'] ?? null;
            $page->meta_image = $data['meta_image'] ?? null;
            $page->save();

            $this->syncPageTranslations($page, $translations, $defaultLang, false);

            return $page->fresh('page_translations');
        });

        return $this->ok($this->serializePage($page, true), 'Page created', 201);
    }

    public function pageUpdate(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $page = Page::with('page_translations')->findOrFail($id);
        $data = $request->validate([
            'slug' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'keywords' => 'nullable|string',
            'meta_image' => 'nullable|string|max:255',
            'translations' => 'required|array',
            'translations.*.title' => 'nullable|string|max:255',
            'translations.*.content' => 'nullable|string',
            'translations.*.contact' => 'nullable|array',
        ]);

        $isContact = $page->type === 'contact_us_page';
        $defaultLang = env('DEFAULT_LANGUAGE', 'en');
        $translations = $data['translations'] ?? [];

        if ($page->type === 'custom_page' && array_key_exists('slug', $data) && $data['slug'] !== null) {
            $slug = $this->normalizeSlug($data['slug']);
            if ($slug === '' || Page::where('slug', $slug)->where('id', '!=', $page->id)->exists()) {
                return $this->fail('Slug has already been used or is invalid.');
            }
            $page->slug = $slug;
        }

        $defaultTitle = trim((string) ($translations[$defaultLang]['title'] ?? $page->title));
        if ($defaultTitle === '') {
            return $this->fail('Title is required for the default language ('.$defaultLang.').');
        }

        DB::transaction(function () use ($page, $data, $translations, $defaultLang, $isContact, $defaultTitle) {
            $page->title = $defaultTitle;
            $page->content = $this->contentForStore($translations[$defaultLang] ?? [], $isContact);
            $page->meta_title = $data['meta_title'] ?? null;
            $page->meta_description = $data['meta_description'] ?? null;
            $page->keywords = $data['keywords'] ?? null;
            if (array_key_exists('meta_image', $data)) {
                $page->meta_image = $data['meta_image'];
            }
            $page->save();

            $this->syncPageTranslations($page, $translations, $defaultLang, $isContact);
        });

        return $this->ok($this->serializePage($page->fresh('page_translations'), true), 'Page updated');
    }

    public function pageDestroy(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $page = Page::findOrFail($id);
        if ($page->type !== 'custom_page') {
            return $this->fail('Only custom pages can be deleted.');
        }

        $page->page_translations()->delete();
        $page->delete();

        return $this->ok(null, 'Page deleted');
    }

    protected function normalizeSlug(string $slug): string
    {
        $slug = str_replace(' ', '-', $slug);

        return preg_replace('/[^A-Za-z0-9\-]/', '', $slug) ?: '';
    }

    protected function contentForStore(array $translation, bool $isContact): string
    {
        if ($isContact) {
            $contact = $translation['contact'] ?? [];

            return json_encode([
                'description' => (string) ($contact['description'] ?? $translation['content'] ?? ''),
                'address' => (string) ($contact['address'] ?? ''),
                'phone' => (string) ($contact['phone'] ?? ''),
                'email' => (string) ($contact['email'] ?? ''),
            ]);
        }

        return (string) ($translation['content'] ?? '');
    }

    protected function syncPageTranslations(Page $page, array $translations, string $defaultLang, bool $isContact): void
    {
        $activeCodes = Language::where('status', 1)->pluck('code')->map(fn ($c) => (string) $c)->all();
        if (!in_array($defaultLang, $activeCodes, true)) {
            $activeCodes[] = $defaultLang;
        }

        foreach ($activeCodes as $code) {
            if (!array_key_exists($code, $translations)) {
                continue;
            }
            $tr = $translations[$code] ?? [];
            $title = trim((string) ($tr['title'] ?? ''));
            $content = $this->contentForStore($tr, $isContact);
            // Skip completely empty translation rows (except default which always saves)
            if ($code !== $defaultLang && $title === '' && trim(strip_tags($content)) === '' && !$isContact) {
                continue;
            }
            if ($code !== $defaultLang && $isContact) {
                $contact = $tr['contact'] ?? [];
                $emptyContact = trim((string) ($contact['description'] ?? '')) === ''
                    && trim((string) ($contact['address'] ?? '')) === ''
                    && trim((string) ($contact['phone'] ?? '')) === ''
                    && trim((string) ($contact['email'] ?? '')) === '';
                if ($title === '' && $emptyContact) {
                    continue;
                }
            }

            $row = PageTranslation::firstOrNew(['lang' => $code, 'page_id' => $page->id]);
            $row->title = $title !== '' ? $title : $page->title;
            $row->content = $content;
            $row->save();
        }
    }

    protected function serializePage(Page $page, bool $full): array
    {
        $defaultLang = env('DEFAULT_LANGUAGE', 'en');
        $title = $page->getTranslation('title', $defaultLang) ?: $page->title;

        $contentPreview = (string) ($page->getTranslation('content', $defaultLang) ?: $page->content);
        if ($page->type === 'contact_us_page') {
            $decoded = json_decode($contentPreview, true);
            $hasContent = is_array($decoded)
                ? (trim((string) ($decoded['description'] ?? '')) !== ''
                    || trim((string) ($decoded['address'] ?? '')) !== ''
                    || trim((string) ($decoded['phone'] ?? '')) !== ''
                    || trim((string) ($decoded['email'] ?? '')) !== '')
                : trim(strip_tags($contentPreview)) !== '';
        } else {
            $hasContent = trim(strip_tags($contentPreview)) !== '';
        }

        $payload = [
            'id' => $page->id,
            'title' => $title,
            'slug' => $page->slug,
            'type' => $page->type,
            'url' => url('/'.$page->slug),
            'is_custom' => $page->type === 'custom_page',
            'is_contact' => $page->type === 'contact_us_page',
            'can_delete' => $page->type === 'custom_page',
            'has_content' => $hasContent,
            'meta_title' => $page->meta_title,
            'meta_description' => $page->meta_description,
            'keywords' => $page->keywords,
            'meta_image' => $page->meta_image,
            'meta_image_url' => !empty($page->meta_image) ? uploaded_asset($page->meta_image) : null,
        ];

        if (!$full) {
            return $payload;
        }

        $translations = [];
        $active = Language::where('status', 1)->pluck('code');
        foreach ($active as $code) {
            $code = (string) $code;
            $tr = $page->page_translations->firstWhere('lang', $code);
            $rawContent = $tr?->content ?? ($code === $defaultLang ? $page->content : '');
            $rawTitle = $tr?->title ?? ($code === $defaultLang ? $page->title : '');

            if ($page->type === 'contact_us_page') {
                $decoded = json_decode((string) $rawContent, true);
                if (!is_array($decoded)) {
                    $decoded = ['description' => '', 'address' => '', 'phone' => '', 'email' => ''];
                }
                $translations[$code] = [
                    'title' => (string) $rawTitle,
                    'content' => '',
                    'contact' => [
                        'description' => (string) ($decoded['description'] ?? ''),
                        'address' => (string) ($decoded['address'] ?? ''),
                        'phone' => (string) ($decoded['phone'] ?? ''),
                        'email' => (string) ($decoded['email'] ?? ''),
                    ],
                ];
            } else {
                $translations[$code] = [
                    'title' => (string) $rawTitle,
                    'content' => (string) $rawContent,
                    'contact' => null,
                ];
            }
        }

        $payload['translations'] = $translations;

        return $payload;
    }

    /* ── Homepage / Auth / Header / Footer ── */

    public function homepageShow(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $options = [
            ['value' => 'classic', 'label' => 'Homepage 1 — Classic', 'image' => 'assets/img/pages/home-classic.webp'],
            ['value' => 'metro', 'label' => 'Homepage 2 — Metro', 'image' => 'assets/img/pages/home-metro.webp'],
            ['value' => 'minima', 'label' => 'Homepage 3 — Minima', 'image' => 'assets/img/pages/home-minima.webp'],
            ['value' => 'megamart', 'label' => 'Homepage 4 — Megamart', 'image' => 'assets/img/pages/home-megamart.webp'],
            ['value' => 'reclassic', 'label' => 'Homepage 5 — Re-Classic', 'image' => 'assets/img/pages/home-reclassic.webp'],
        ];

        return $this->ok([
            'homepage_select' => get_setting('homepage_select') ?: 'classic',
            'options' => collect($options)->map(function ($o) {
                $o['image_url'] = function_exists('static_asset') ? static_asset($o['image']) : url('public/'.$o['image']);

                return $o;
            })->values(),
        ]);
    }

    public function homepageUpdate(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate([
            'homepage_select' => 'required|string|in:classic,metro,minima,megamart,reclassic',
        ]);
        $this->setBs('homepage_select', $data['homepage_select']);
        $this->clearCache();

        return $this->homepageShow($request);
    }

    public function authLayoutShow(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $imageKeys = [
            'admin_login_page_image',
            'customer_login_page_image',
            'customer_register_page_image',
            'seller_login_page_image',
            'seller_register_page_image',
            'forgot_password_page_image',
        ];

        $data = [
            'authentication_layout_select' => get_setting('authentication_layout_select') ?: 'boxed',
            'options' => [
                ['value' => 'boxed', 'label' => 'Layout 1 — Boxed', 'image_url' => static_asset('assets/img/authentication_pages/boxed.png')],
                ['value' => 'free', 'label' => 'Layout 2 — Free', 'image_url' => static_asset('assets/img/authentication_pages/free.png')],
                ['value' => 'focused', 'label' => 'Layout 3 — Focused', 'image_url' => static_asset('assets/img/authentication_pages/focused.png')],
            ],
        ];

        foreach ($imageKeys as $key) {
            $id = get_setting($key);
            $data[$key] = $id;
            $data[$key.'_url'] = $id ? uploaded_asset($id) : null;
        }

        return $this->ok($data);
    }

    public function authLayoutUpdate(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $allowed = [
            'authentication_layout_select',
            'admin_login_page_image',
            'customer_login_page_image',
            'customer_register_page_image',
            'seller_login_page_image',
            'seller_register_page_image',
            'forgot_password_page_image',
        ];

        foreach ($allowed as $key) {
            if (!$request->has($key)) {
                continue;
            }
            if ($key === 'authentication_layout_select') {
                $val = $request->input($key);
                if (!in_array($val, ['boxed', 'free', 'focused'], true)) {
                    continue;
                }
            }
            $this->setBs($key, $request->input($key));
        }

        $this->clearCache();

        return $this->authLayoutShow($request);
    }

    public function headerShow(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $lang = $request->query('lang') ?: env('DEFAULT_LANGUAGE', 'en');
        $languages = Language::where('status', 1)->orderBy('name')->get(['id', 'name', 'code']);
        $payload = HeaderBuilder::buildPayload($lang);
        $payload['languages'] = $languages;
        $payload['default_language'] = env('DEFAULT_LANGUAGE', 'en');

        $selected = json_decode(get_setting('header_selected_categories', '[]'), true) ?? [];
        $categories = \App\Models\Category::where('level', 0)
            ->orderBy('order_level', 'desc')
            ->with(['childrenCategories' => function ($q) {
                $q->with('childrenCategories');
            }])
            ->get();

        $mapCat = function ($c) use (&$mapCat) {
            return [
                'id' => $c->id,
                'name' => method_exists($c, 'getTranslation') ? $c->getTranslation('name') : $c->name,
                'slug' => $c->slug,
                'banner' => uploaded_asset($c->banner),
                'icon' => uploaded_asset($c->icon),
                'children' => ($c->childrenCategories ?? collect())->map(fn ($child) => $mapCat($child))->values(),
            ];
        };

        $navCategories = empty($selected)
            ? $categories->take(8)
            : \App\Models\Category::whereIn('id', $selected)->with('childrenCategories.childrenCategories')->get();

        $payload['categories'] = $navCategories->map($mapCat)->values();
        $payload['all_categories'] = $categories->map($mapCat)->values();
        $payload['header_selected_categories'] = array_values(array_map('intval', is_array($selected) ? $selected : []));

        return $this->ok($payload);
    }

    public function headerUpdate(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $lang = $request->input('lang') ?: env('DEFAULT_LANGUAGE', 'en');

        if ($request->has('design') && is_array($request->input('design'))) {
            $incoming = $request->input('design');
            $applyKey = !empty($incoming['apply_preset']) && is_string($incoming['apply_preset'])
                ? $incoming['apply_preset']
                : null;
            unset($incoming['apply_preset']);

            // Preset is applied client-side for live preview. If a leftover apply_preset
            // flag is present, merge preset UNDER the incoming form payload so edits win.
            if ($applyKey) {
                $presets = HeaderBuilder::presets();
                if (isset($presets[$applyKey])) {
                    $current = HeaderBuilder::loadDesign();
                    $preset = $presets[$applyKey];
                    $preset['brand']['logo'] = $incoming['brand']['logo'] ?? $current['brand']['logo'] ?? null;
                    $preset['brand']['logo_mobile'] = $incoming['brand']['logo_mobile'] ?? $current['brand']['logo_mobile'] ?? null;
                    $preset['brand']['logo_transparent'] = $incoming['brand']['logo_transparent'] ?? $current['brand']['logo_transparent'] ?? null;
                    $preset['brand']['logo_sticky'] = $incoming['brand']['logo_sticky'] ?? $current['brand']['logo_sticky'] ?? null;
                    if (empty($incoming['hero']['slides'])) {
                        $preset['hero']['slides'] = $current['hero']['slides'] ?? $preset['hero']['slides'];
                    }
                    if (empty($incoming['nav']['items'])) {
                        $preset['nav']['items'] = $current['nav']['items'] ?? $preset['nav']['items'];
                    }
                    if (empty($incoming['mega']['promo']['image'])) {
                        $preset['mega']['promo']['image'] = $current['mega']['promo']['image'] ?? null;
                    }
                    if (empty($incoming['announcement']['messages'])) {
                        $preset['announcement']['messages'] = $current['announcement']['messages'] ?? $preset['announcement']['messages'];
                    }
                    $incoming = HeaderBuilder::deepMerge($preset, $incoming);
                    $incoming['preset'] = $applyKey;
                }
            }

            if (isset($incoming['nav']['items'])) {
                $incoming['nav']['items'] = HeaderBuilder::sanitizeNavItems($incoming['nav']['items']);
            }
            if (isset($incoming['hero']['slides'])) {
                $incoming['hero']['slides'] = HeaderBuilder::sanitizeSlides($incoming['hero']['slides']);
            }
            if (isset($incoming['announcement']['messages']) && is_array($incoming['announcement']['messages'])) {
                $incoming['announcement']['messages'] = array_values(array_map(function ($m) {
                    if (!is_array($m)) {
                        return null;
                    }
                    return [
                        'id' => (string) ($m['id'] ?? uniqid('a_', false)),
                        'text' => (string) ($m['text'] ?? ''),
                        'url' => (string) ($m['url'] ?? ''),
                        'enabled' => array_key_exists('enabled', $m) ? (bool) $m['enabled'] : true,
                    ];
                }, $incoming['announcement']['messages']));
                $incoming['announcement']['messages'] = array_values(array_filter($incoming['announcement']['messages']));
            }

            $merged = HeaderBuilder::deepMerge(HeaderBuilder::designDefaults(), $incoming);
            $this->setBs('header_design', json_encode($merged));

            // Mirror brand logo + utility toggles into legacy keys
            if (!empty($merged['brand']['logo'])) {
                $this->setBs('header_logo', $merged['brand']['logo']);
            }
            $this->setBs('header_stikcy', !empty($merged['general']['sticky']) ? 'on' : null);
            $this->setBs('show_language_switcher', !empty($merged['utilities']['language']) ? 'on' : null);
            $this->setBs('show_currency_switcher', !empty($merged['utilities']['currency']) ? 'on' : null);
        }

        if ($request->has('content') && is_array($request->input('content'))) {
            $content = HeaderBuilder::deepMerge(HeaderBuilder::contentDefaults(), $request->input('content'));
            $this->setBs('header_content', json_encode($content), $lang);
        }

        if ($request->has('header_logo')) {
            $this->setBs('header_logo', $request->input('header_logo'));
        }
        if ($request->has('helpline_number')) {
            $this->setBs('helpline_number', $request->input('helpline_number'));
        }
        foreach (['show_language_switcher', 'show_currency_switcher', 'header_stikcy'] as $toggle) {
            if ($request->has($toggle)) {
                $on = filter_var($request->input($toggle), FILTER_VALIDATE_BOOLEAN);
                $this->setBs($toggle, $on ? 'on' : null);
            }
        }
        if ($request->has('header_selected_categories')) {
            $cats = $request->input('header_selected_categories');
            if (is_string($cats)) {
                $decoded = json_decode($cats, true);
                $cats = is_array($decoded) ? $decoded : [];
            }
            if (!is_array($cats)) {
                $cats = [];
            }
            $this->setBs('header_selected_categories', json_encode(array_values(array_map('intval', $cats))));
        }

        $this->clearCache();
        $request->query->set('lang', $lang);

        return $this->headerShow($request);
    }

    public function footerShow(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $lang = $request->query('lang') ?: env('DEFAULT_LANGUAGE', 'en');
        $languages = Language::where('status', 1)->orderBy('name')->get(['id', 'name', 'code']);
        $payload = FooterBuilder::buildPayload($lang);
        $payload['languages'] = $languages;
        $payload['default_language'] = env('DEFAULT_LANGUAGE', 'en');

        // Legacy widget_links for compatibility
        $labels = json_decode((string) get_setting('widget_one_labels', null, $lang), true) ?: [];
        $links = json_decode((string) get_setting('widget_one_links'), true) ?: [];
        $widgetLinks = [];
        foreach ($labels as $i => $label) {
            $widgetLinks[] = [
                'label' => (string) $label,
                'link' => (string) ($links[$i] ?? ''),
            ];
        }
        $payload['widget_links'] = $widgetLinks;

        return $this->ok($payload);
    }

    public function footerUpdate(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $lang = $request->input('lang') ?: env('DEFAULT_LANGUAGE', 'en');

        if ($request->has('design') && is_array($request->input('design'))) {
            $incoming = $request->input('design');
            // Apply preset tokens without wiping content: merge preset design over current, keep media ids
            if (!empty($incoming['apply_preset']) && is_string($incoming['apply_preset'])) {
                $presets = FooterBuilder::presets();
                $key = $incoming['apply_preset'];
                if (isset($presets[$key])) {
                    $current = FooterBuilder::loadDesign();
                    $preset = $presets[$key];
                    $preset['background']['image'] = $current['background']['image'] ?? null;
                    $preset['background']['image_mobile'] = $current['background']['image_mobile'] ?? null;
                    $incoming = FooterBuilder::deepMerge($preset, [
                        'preset' => $key,
                        'brand' => $current['brand'] ?? [],
                        'newsletter' => $current['newsletter'] ?? [],
                        'contact' => $current['contact'] ?? [],
                        'social' => array_merge($preset['social'] ?? [], [
                            'enabled' => $current['social']['enabled'] ?? true,
                        ]),
                        'payment' => $current['payment'] ?? [],
                        'sections' => $current['sections'] ?? [],
                    ]);
                    unset($incoming['apply_preset']);
                }
            }
            unset($incoming['apply_preset']);
            $merged = FooterBuilder::deepMerge(FooterBuilder::designDefaults(), $incoming);
            $this->setBs('footer_design', json_encode($merged));
        }

        if ($request->has('content') && is_array($request->input('content'))) {
            $content = FooterBuilder::deepMerge(FooterBuilder::contentDefaults(), $request->input('content'));
            // sanitize nav columns
            $cols = [];
            foreach ($content['nav_columns'] ?? [] as $col) {
                if (!is_array($col)) {
                    continue;
                }
                $links = [];
                foreach ($col['links'] ?? [] as $link) {
                    if (!is_array($link)) {
                        continue;
                    }
                    $links[] = [
                        'label' => (string) ($link['label'] ?? ''),
                        'url' => (string) ($link['url'] ?? $link['link'] ?? ''),
                        'new_tab' => !empty($link['new_tab']),
                    ];
                }
                $cols[] = [
                    'id' => (string) ($col['id'] ?? uniqid('col_', false)),
                    'enabled' => array_key_exists('enabled', $col) ? (bool) $col['enabled'] : true,
                    'title' => (string) ($col['title'] ?? ''),
                    'links' => $links,
                ];
            }
            $content['nav_columns'] = $cols;
            $this->setBs('footer_content', json_encode($content), $lang);

            // Keep legacy mirror for first column / about
            if (!empty($cols[0])) {
                $this->setBs('widget_one', $cols[0]['title'] ?? '', $lang);
                $this->setBs('widget_one_labels', json_encode(array_column($cols[0]['links'] ?? [], 'label')), $lang);
                $this->setBs('widget_one_links', json_encode(array_column($cols[0]['links'] ?? [], 'url')));
            }
            if (isset($content['tagline'])) {
                $this->setBs('footer_description', $content['tagline'], $lang);
            }
            if (isset($content['brand_description'])) {
                $this->setBs('about_us_description', $content['brand_description'], $lang);
            }
        }

        $langKeys = [
            'footer_title',
            'footer_description',
            'about_us_description',
            'contact_address',
            'widget_one',
            'frontend_copyright_text',
        ];
        foreach ($langKeys as $key) {
            if ($request->has($key)) {
                $this->setBs($key, $request->input($key), $lang);
            }
        }

        $globalKeys = [
            'footer_logo',
            'play_store_link',
            'app_store_link',
            'contact_phone',
            'contact_email',
            'facebook_link',
            'twitter_link',
            'instagram_link',
            'youtube_link',
            'linkedin_link',
            'tiktok_link',
            'pinterest_link',
            'whatsapp_link',
            'payment_method_images',
            'meta_title',
            'meta_description',
            'meta_keywords',
            'meta_image',
        ];
        foreach ($globalKeys as $key) {
            if ($request->has($key)) {
                $this->setBs($key, $request->input($key));
            }
        }

        if ($request->has('show_social_links')) {
            $on = filter_var($request->input('show_social_links'), FILTER_VALIDATE_BOOLEAN);
            $this->setBs('show_social_links', $on ? 'on' : null);
        }

        if ($request->has('widget_links') && is_array($request->input('widget_links'))) {
            $labels = [];
            $links = [];
            foreach ($request->input('widget_links') as $row) {
                $labels[] = (string) ($row['label'] ?? '');
                $links[] = (string) ($row['link'] ?? $row['url'] ?? '');
            }
            $this->setBs('widget_one_labels', json_encode($labels), $lang);
            $this->setBs('widget_one_links', json_encode($links));
        }

        $this->clearCache();
        $request->query->set('lang', $lang);

        return $this->footerShow($request);
    }
}
