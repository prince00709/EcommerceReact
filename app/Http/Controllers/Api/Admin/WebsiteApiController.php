<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Admin\Concerns\SetupApiHelpers;
use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\Page;
use App\Models\PageTranslation;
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
}
