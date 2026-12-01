<?php

namespace App\Support;

class HeaderBuilder
{
    public static function designDefaults(): array
    {
        return [
            'preset' => 'classic',
            'design_version' => 1,
            'general' => [
                'enabled' => true,
                'width' => 'full',
                'max_width' => 1360,
                'height' => 72,
                'position' => 'static',
                'sticky' => true,
                'transparent' => false,
                'z_index' => 1040,
                'shadow' => false,
                'border' => true,
                'accent_line' => true,
                'accent_line_color' => '#C9A227',
                'bg' => '#ffffff',
                'text' => '#111111',
            ],
            'announcement' => [
                'enabled' => false,
                'bg' => '#111111',
                'text' => '#ffffff',
                'font_size' => 12,
                'font_weight' => 500,
                'align' => 'center',
                'autoplay' => true,
                'interval' => 4500,
                'dismissible' => true,
                'show_desktop' => true,
                'show_mobile' => true,
                'messages' => [
                    [
                        'id' => 'a1',
                        'text' => 'Free shipping on orders over ৳2000',
                        'url' => '/search',
                        'enabled' => true,
                    ],
                ],
            ],
            'brand' => [
                'logo' => null,
                'logo_mobile' => null,
                'logo_transparent' => null,
                'logo_sticky' => null,
                'width' => 140,
                'height' => 0,
                'align' => 'left',
                'link' => '/',
                'text_mode' => false,
                'text' => '',
            ],
            'nav' => [
                'enabled' => true,
                'font_size' => 12,
                'font_weight' => 600,
                'letter_spacing' => '0.08em',
                'text_transform' => 'uppercase',
                'color' => '#111111',
                'hover' => '#8B7355',
                'active' => '#8B7355',
                'align' => 'left',
                'open_mode' => 'hover',
                'items' => self::defaultNavItems(),
            ],
            'utilities' => [
                'search' => true,
                'account' => true,
                'wishlist' => true,
                'cart' => true,
                'language' => false,
                'currency' => false,
                'compare' => false,
                'icon_size' => 20,
                // mono = inherit header color · colorful = brand accent per icon
                'color_mode' => 'mono',
                'icon_style' => 'outline', // outline | filled
                'icon_color' => '#111111',
                'icon_hover' => '#8B7355',
                // Colorful defaults stay bright so they remain visible on dark heroes
                'search_color' => '#ffffff',
                'account_color' => '#93c5fd',
                'wishlist_color' => '#fb7185',
                'cart_color' => '#6ee7b7',
                'logout_color' => '#93c5fd',
                // text | icon | both — Sign in / Logout / Account presentation
                'auth_display' => 'text',
                'spacing' => 8,
                'badge_bg' => '#111111',
                'badge_text' => '#ffffff',
                'style' => 'soft', // minimal | soft | solid | text
            ],
            'search' => [
                'enabled' => true,
                'mode' => 'field', // field | icon
                'placeholder' => 'Search products…',
                'width' => 420,
                'bg' => '#f8fafc',
                'border' => 'rgba(15,23,42,0.12)',
            ],
            'hero' => [
                'enabled' => true,
                'height' => 720,
                'height_mobile' => 560,
                'autoplay' => true,
                'interval' => 5500,
                'transition' => 'fade', // fade | slide
                'duration' => 700,
                'loop' => true,
                'pause_on_hover' => true,
                'show_arrows' => true,
                'show_dots' => true,
                'arrow_style' => 'line',
                'dot_style' => 'pill',
                'overlay_color' => '#000000',
                'overlay_opacity' => 35,
                'split_side' => 'image_right', // image_right | image_left
                'slides' => self::defaultSlides(),
            ],
            'mega' => [
                'enabled' => true,
                'columns' => 4,
                'source' => 'categories', // categories | custom
                'open_mode' => 'hover',
                'style' => 'editorial',
                'show_images' => true,
                'show_icons' => true,
                'show_subs' => true,
                'trigger_position' => 'left', // left | right (editorial desktop)
                'show_nav_links' => true,
                'promo' => [
                    'enabled' => true,
                    'image' => null,
                    'title' => 'New Season',
                    'text' => 'Explore the latest arrivals',
                    'url' => '/search?sort_by=newest',
                    'cta' => 'Shop now',
                ],
            ],
            'desktop' => [
                'show_categories' => true,
                'show_nav' => true,
                'show_logo' => true,
                'show_utilities' => true,
                'logo_position' => 'center', // left | center | right
                'categories_position' => 'left', // left | right
            ],
            'colors' => [
                'accent' => '#8B7355',
                'nav_bg' => '#ffffff',
                'nav_text' => '#111111',
                'cta_bg' => '#111111',
                'cta_text' => '#ffffff',
                'cta2_bg' => 'transparent',
                'cta2_text' => '#ffffff',
                'cta2_border' => '#ffffff',
            ],
            'typography' => [
                'heading_font' => '"Cormorant Garamond", Georgia, serif',
                'body_font' => '"Public Sans", system-ui, sans-serif',
                'nav_font' => '"Public Sans", system-ui, sans-serif',
                'cta_font' => '"Public Sans", system-ui, sans-serif',
                'hero_heading_size' => 64,
                'hero_heading_size_mobile' => 36,
                'hero_sub_size' => 16,
                'cta_font_size' => 11,
                'cta_font_weight' => 700,
                'cta_letter_spacing' => '0.11em',
                'cta_text_transform' => 'uppercase',
            ],
            'responsive' => [
                'mobile_drawer' => true,
                'hide_search_field_mobile' => true,
                'compact_utilities' => true,
                // Per-device utility visibility (also gated by utilities.* master toggles)
                'desktop' => [
                    'search' => true,
                    'account' => true,
                    'wishlist' => true,
                    'cart' => true,
                    'language' => true,
                    'currency' => true,
                    'auth_text' => true,
                ],
                'tablet' => [
                    'search' => true,
                    'account' => true,
                    'wishlist' => true,
                    'cart' => true,
                    'language' => true,
                    'currency' => true,
                    'auth_text' => false,
                ],
                'mobile' => [
                    'search' => true,
                    'account' => false,
                    'wishlist' => false,
                    'cart' => true,
                    'language' => false,
                    'currency' => false,
                    'auth_text' => false,
                ],
            ],
            'sections' => [
                'announcement' => true,
                'nav' => true,
                'utilities' => true,
                'search' => true,
                'hero' => false,
            ],
        ];
    }

    public static function defaultNavItems(): array
    {
        return [
            ['id' => 'home', 'label' => 'Home', 'url' => '/', 'enabled' => true, 'type' => 'link', 'children' => []],
            ['id' => 'shop', 'label' => 'Shop', 'url' => '/search', 'enabled' => true, 'type' => 'link', 'children' => []],
            ['id' => 'new', 'label' => 'New Arrivals', 'url' => '/search?sort_by=newest', 'enabled' => true, 'type' => 'link', 'children' => []],
            ['id' => 'best', 'label' => 'Best Sellers', 'url' => '/search?sort_by=popularity', 'enabled' => true, 'type' => 'link', 'children' => []],
            ['id' => 'about', 'label' => 'About', 'url' => '/about-us', 'enabled' => true, 'type' => 'link', 'children' => []],
            ['id' => 'contact', 'label' => 'Contact', 'url' => '/contact', 'enabled' => true, 'type' => 'link', 'children' => []],
        ];
    }

    public static function defaultSlides(): array
    {
        return [
            [
                'id' => 's1',
                'enabled' => true,
                'title' => 'Oversized comfort, sharp everyday style',
                'subtitle' => 'VIBES · New drop',
                'description' => 'Premium hoodies and solid fits made for the way you move — soft, structured, and ready to wear on repeat.',
                'image' => null,
                'image_mobile' => null,
                'image_external' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=2000&q=85',
                'media_type' => 'video',
                'video' => null,
                'video_external' => 'https://videos.pexels.com/video-files/4057413/4057413-uhd_2560_1440_25fps.mp4',
                'focal' => 'center 28%',
                'position' => 'center',
                'bg' => '#0b0b0b',
                'overlay_type' => 'solid',
                'overlay_color' => '#0a0a0a',
                'overlay_opacity' => 46,
                'heading_color' => '#ffffff',
                'description_color' => 'rgba(255,255,255,0.86)',
                'align' => 'left',
                'cta1_text' => "Winter'26—27",
                'cta1_url' => '/search?sort_by=newest',
                'cta1_style' => 'display',
                'cta1_shape' => 'none',
                'cta1_bg' => 'transparent',
                'cta1_color' => '#ffffff',
                'cta1_border' => 'transparent',
                'cta1_font_size' => 42,
                'cta1_font_weight' => 500,
                'cta1_letter_spacing' => '0.02em',
                'cta2_text' => 'New Arrivals',
                'cta2_url' => '/search?sort_by=newest',
                'cta2_style' => 'display',
                'cta2_shape' => 'none',
                'cta2_bg' => 'transparent',
                'cta2_color' => '#ffffff',
                'cta2_border' => 'transparent',
                'cta2_font_size' => 36,
                'cta2_font_weight' => 500,
                'cta2_letter_spacing' => '0.02em',
                'clickable' => false,
                'click_url' => '',
                'sort' => 0,
            ],
            [
                'id' => 's2',
                'enabled' => true,
                'title' => 'Solid colors. Clean silhouettes.',
                'subtitle' => 'Essentials edit',
                'description' => 'Regular-fit tees in rich tones — bottle green, navy, charcoal, and more. Build a wardrobe that always looks intentional.',
                'image' => null,
                'image_mobile' => null,
                'image_external' => 'https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&w=2000&q=85',
                'focal' => 'center center',
                'position' => 'center',
                'bg' => '#111111',
                'overlay_type' => 'solid',
                'overlay_color' => '#000000',
                'overlay_opacity' => 42,
                'heading_color' => '#ffffff',
                'description_color' => 'rgba(255,255,255,0.84)',
                'align' => 'left',
                'cta1_text' => "Winter'26—27",
                'cta1_url' => '/search?sort_by=newest',
                'cta1_style' => 'display',
                'cta1_shape' => 'none',
                'cta1_bg' => 'transparent',
                'cta1_color' => '#ffffff',
                'cta1_border' => 'transparent',
                'cta1_font_size' => 42,
                'cta1_font_weight' => 500,
                'cta1_letter_spacing' => '0.02em',
                'cta2_text' => 'New Arrivals',
                'cta2_url' => '/search?sort_by=newest',
                'cta2_style' => 'display',
                'cta2_shape' => 'none',
                'cta2_bg' => 'transparent',
                'cta2_color' => '#ffffff',
                'cta2_border' => 'transparent',
                'cta2_font_size' => 36,
                'cta2_font_weight' => 500,
                'cta2_letter_spacing' => '0.02em',
                'clickable' => false,
                'click_url' => '',
                'sort' => 1,
            ],
            [
                'id' => 's3',
                'enabled' => true,
                'title' => 'Layers made for real life',
                'subtitle' => 'Hoodies & trousers',
                'description' => 'From jet-black oversized hoodies to easy baggy trousers — pieces that feel as good as they look.',
                'image' => null,
                'image_mobile' => null,
                'image_external' => 'https://images.unsplash.com/photo-1552374196-1ab2a1c593e8?auto=format&fit=crop&w=2000&q=85',
                'focal' => 'center 20%',
                'position' => 'center',
                'bg' => '#101010',
                'overlay_type' => 'solid',
                'overlay_color' => '#000000',
                'overlay_opacity' => 44,
                'heading_color' => '#ffffff',
                'description_color' => 'rgba(255,255,255,0.84)',
                'align' => 'left',
                'cta1_text' => "Winter'26—27",
                'cta1_url' => '/search?sort_by=newest',
                'cta1_style' => 'display',
                'cta1_shape' => 'none',
                'cta1_bg' => 'transparent',
                'cta1_color' => '#ffffff',
                'cta1_border' => 'transparent',
                'cta1_font_size' => 42,
                'cta1_font_weight' => 500,
                'cta1_letter_spacing' => '0.02em',
                'cta2_text' => 'New Arrivals',
                'cta2_url' => '/search?sort_by=newest',
                'cta2_style' => 'display',
                'cta2_shape' => 'none',
                'cta2_bg' => 'transparent',
                'cta2_color' => '#ffffff',
                'cta2_border' => 'transparent',
                'cta2_font_size' => 36,
                'cta2_font_weight' => 500,
                'cta2_letter_spacing' => '0.02em',
                'clickable' => false,
                'click_url' => '',
                'sort' => 2,
            ],
        ];
    }

    public static function contentDefaults(): array
    {
        return [
            'search_placeholder' => 'Search products…',
            'announcement_messages' => [],
            'nav_labels' => [],
            'slides' => [],
        ];
    }

    public static function presets(): array
    {
        $base = self::designDefaults();

        return [
            'editorial_hero' => self::deepMerge($base, [
                'preset' => 'editorial_hero',
                'general' => [
                    'transparent' => true,
                    'sticky' => true,
                    'border' => false,
                    'accent_line' => true,
                    'accent_line_color' => '#C9A227',
                    'shadow' => false,
                    'bg' => 'transparent',
                    'text' => '#ffffff',
                ],
                'nav' => [
                    'enabled' => true,
                    'color' => '#ffffff',
                    'hover' => '#D4B595',
                    'active' => '#D4B595',
                    'align' => 'left',
                ],
                'mega' => [
                    'enabled' => true,
                    'style' => 'editorial',
                    'show_images' => true,
                    'show_icons' => true,
                    'show_subs' => true,
                    'show_nav_links' => true,
                    'trigger_position' => 'left',
                    'columns' => 4,
                    'promo' => [
                        'enabled' => false,
                    ],
                ],
                'desktop' => [
                    'show_categories' => true,
                    'show_nav' => true,
                    'show_logo' => true,
                    'show_utilities' => true,
                    'logo_position' => 'center',
                    'categories_position' => 'left',
                ],
                'utilities' => [
                    'color_mode' => 'mono',
                    'icon_color' => '#ffffff',
                    'icon_hover' => '#D4B595',
                    'badge_bg' => '#ffffff',
                    'badge_text' => '#111111',
                    'style' => 'text',
                    'layout' => 'text',
                    'wishlist' => false,
                ],
                'search' => [
                    'mode' => 'icon',
                ],
                'brand' => [
                    'align' => 'center',
                ],
                'sections' => [
                    'announcement' => true,
                    'hero' => true,
                    'search' => true,
                    'nav' => true,
                ],
                'hero' => [
                    'enabled' => true,
                    'height' => 820,
                    'height_mobile' => 620,
                    'overlay_opacity' => 46,
                    'interval' => 6000,
                ],
                'typography' => [
                    'hero_heading_size' => 68,
                    'hero_heading_size_mobile' => 38,
                ],
            ]),
            'classic' => self::deepMerge($base, [
                'preset' => 'classic',
                'announcement' => ['enabled' => true],
                'sections' => [
                    'announcement' => true,
                    'hero' => false,
                    'search' => true,
                ],
                'search' => ['mode' => 'field'],
            ]),
            'luxury_centered' => self::deepMerge($base, [
                'preset' => 'luxury_centered',
                'general' => [
                    'height' => 96,
                    'border' => true,
                    'shadow' => false,
                ],
                'brand' => ['align' => 'center'],
                'nav' => [
                    'align' => 'center',
                    'letter_spacing' => '0.14em',
                    'font_size' => 11,
                ],
                'search' => ['mode' => 'icon'],
                'announcement' => ['enabled' => false],
                'sections' => [
                    'announcement' => false,
                    'hero' => false,
                ],
                'typography' => [
                    'nav_font' => '"Cormorant Garamond", Georgia, serif',
                ],
            ]),
            'split_hero' => self::deepMerge($base, [
                'preset' => 'split_hero',
                'general' => [
                    'transparent' => false,
                    'border' => true,
                ],
                'search' => ['mode' => 'icon'],
                'sections' => [
                    'announcement' => false,
                    'hero' => true,
                ],
                'hero' => [
                    'enabled' => true,
                    'height' => 640,
                    'split_side' => 'image_right',
                    'show_arrows' => true,
                    'show_dots' => true,
                ],
            ]),
            'mega_promo' => self::deepMerge($base, [
                'preset' => 'mega_promo',
                'announcement' => ['enabled' => true],
                'search' => ['mode' => 'field'],
                'mega' => ['enabled' => true],
                'nav' => [
                    'open_mode' => 'hover',
                ],
                'sections' => [
                    'announcement' => true,
                    'hero' => false,
                ],
            ]),
        ];
    }

    public static function deepMerge(array $base, array $over): array
    {
        foreach ($over as $key => $value) {
            if (is_array($value) && isset($base[$key]) && is_array($base[$key]) && self::isAssoc($value)) {
                $base[$key] = self::deepMerge($base[$key], $value);
            } else {
                $base[$key] = $value;
            }
        }

        return $base;
    }

    protected static function isAssoc(array $arr): bool
    {
        if ($arr === []) {
            return false;
        }

        return array_keys($arr) !== range(0, count($arr) - 1);
    }

    public static function loadDesign(): array
    {
        $raw = get_setting('header_design');
        $saved = is_string($raw) ? (json_decode($raw, true) ?: []) : (is_array($raw) ? $raw : []);
        $saved = is_array($saved) ? $saved : [];

        $merged = self::deepMerge(self::designDefaults(), $saved);

        // Backfill legacy settings into design when empty
        $logo = get_setting('header_logo');
        if (empty($merged['brand']['logo']) && $logo) {
            $merged['brand']['logo'] = $logo;
        }
        $merged['general']['sticky'] = get_setting('header_stikcy') === 'on' || ($merged['general']['sticky'] ?? true);
        $merged['utilities']['language'] = get_setting('show_language_switcher') === 'on' || !empty($merged['utilities']['language']);
        $merged['utilities']['currency'] = get_setting('show_currency_switcher') === 'on' || !empty($merged['utilities']['currency']);

        if (empty($merged['nav']['items']) || !is_array($merged['nav']['items'])) {
            $merged['nav']['items'] = self::defaultNavItems();
        }
        if (empty($merged['hero']['slides']) || !is_array($merged['hero']['slides'])) {
            $merged['hero']['slides'] = self::defaultSlides();
        }

        return $merged;
    }

    public static function loadContent(string $lang): array
    {
        $defaults = self::contentDefaults();
        $raw = get_setting('header_content', null, $lang);
        $saved = is_string($raw) ? (json_decode($raw, true) ?: []) : (is_array($raw) ? $raw : []);
        if (!is_array($saved) || empty($saved)) {
            return $defaults;
        }

        return self::deepMerge($defaults, $saved);
    }

    public static function assetUrl($id): ?string
    {
        if ($id === null || $id === '' || $id === '0') {
            return null;
        }

        return uploaded_asset($id) ?: null;
    }

    /**
     * Resolve uploaded relative paths (uploads/…) or absolute http(s) URLs.
     */
    public static function resolveMediaUrl(?string $url): ?string
    {
        $url = is_string($url) ? trim($url) : '';
        if ($url === '') {
            return null;
        }
        if (preg_match('#^(https?:)?//#i', $url) === 1) {
            return $url;
        }
        $path = ltrim($url, '/');
        if (str_starts_with($path, 'public/')) {
            $path = substr($path, 7);
        }
        if (function_exists('my_asset')) {
            return my_asset($path);
        }

        return asset('public/'.$path);
    }

    public static function hydrateSlides(array $slides): array
    {
        $out = [];
        foreach ($slides as $i => $slide) {
            if (!is_array($slide)) {
                continue;
            }
            $img = $slide['image'] ?? null;
            $imgMobile = $slide['image_mobile'] ?? null;
            $uploaded = self::assetUrl($img);
            $uploadedMobile = self::assetUrl($imgMobile);
            $external = is_string($slide['image_external'] ?? null) ? trim((string) $slide['image_external']) : '';
            $externalMobile = is_string($slide['image_external_mobile'] ?? null) ? trim((string) $slide['image_external_mobile']) : '';
            $slide['image_url'] = $uploaded ?: ($external !== '' ? $external : null);
            $slide['image_mobile_url'] = $uploadedMobile ?: ($externalMobile !== '' ? $externalMobile : null);
            $video = $slide['video'] ?? null;
            $uploadedVideo = self::assetUrl($video);
            $videoExternal = is_string($slide['video_external'] ?? null) ? trim((string) $slide['video_external']) : '';
            $slide['video_url'] = $uploadedVideo ?: self::resolveMediaUrl($videoExternal);
            if (empty($slide['media_type'])) {
                $slide['media_type'] = !empty($slide['video_url']) ? 'video' : 'image';
            }
            $slide['sort'] = $slide['sort'] ?? $i;
            $out[] = $slide;
        }
        usort($out, fn ($a, $b) => ($a['sort'] ?? 0) <=> ($b['sort'] ?? 0));

        return $out;
    }

    public static function buildPayload(string $lang): array
    {
        $design = self::loadDesign();
        $content = self::loadContent($lang);
        $logo = $design['brand']['logo'] ?: get_setting('header_logo');
        $logoMobile = $design['brand']['logo_mobile'] ?? null;
        $logoTransparent = $design['brand']['logo_transparent'] ?? null;
        $logoSticky = $design['brand']['logo_sticky'] ?? null;
        $promoImage = $design['mega']['promo']['image'] ?? null;

        $design['hero']['slides'] = self::hydrateSlides($design['hero']['slides'] ?? []);

        return [
            'lang' => $lang,
            'design' => $design,
            'content' => $content,
            'header_logo' => $logo,
            'header_logo_url' => self::assetUrl($logo),
            'header_logo_mobile' => $logoMobile,
            'header_logo_mobile_url' => self::assetUrl($logoMobile),
            'header_logo_transparent' => $logoTransparent,
            'header_logo_transparent_url' => self::assetUrl($logoTransparent),
            'header_logo_sticky' => $logoSticky,
            'header_logo_sticky_url' => self::assetUrl($logoSticky),
            'mega_promo_image' => $promoImage,
            'mega_promo_image_url' => self::assetUrl($promoImage),
            'show_language_switcher' => get_setting('show_language_switcher') === 'on' || !empty($design['utilities']['language']),
            'show_currency_switcher' => get_setting('show_currency_switcher') === 'on' || !empty($design['utilities']['currency']),
            'header_stikcy' => get_setting('header_stikcy') === 'on' || !empty($design['general']['sticky']),
            'helpline_number' => get_setting('helpline_number') ?: '',
            'header_selected_categories' => json_decode(get_setting('header_selected_categories', '[]'), true) ?: [],
            'website_name' => get_setting('website_name') ?: get_setting('site_name') ?: 'Store',
            'presets' => array_keys(self::presets()),
            'preset_meta' => [
                'editorial_hero' => [
                    'name' => 'Editorial Full-Image Hero',
                    'description' => 'Transparent nav over a full-bleed hero slider.',
                ],
                'classic' => [
                    'name' => 'Classic Premium',
                    'description' => 'Announcement, search, logo utilities and category nav.',
                ],
                'luxury_centered' => [
                    'name' => 'Luxury Centered',
                    'description' => 'Minimal centered logo and elegant nav.',
                ],
                'split_hero' => [
                    'name' => 'Split Hero Slider',
                    'description' => 'Text and lifestyle image side by side.',
                ],
                'mega_promo' => [
                    'name' => 'Mega Menu + Promo',
                    'description' => 'Category mega menu with promotional card.',
                ],
            ],
        ];
    }

    public static function sanitizeNavItems($items): array
    {
        $out = [];
        if (!is_array($items)) {
            return self::defaultNavItems();
        }
        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }
            $children = [];
            foreach ($item['children'] ?? [] as $child) {
                if (!is_array($child)) {
                    continue;
                }
                $children[] = [
                    'id' => (string) ($child['id'] ?? uniqid('n_', false)),
                    'label' => (string) ($child['label'] ?? ''),
                    'url' => (string) ($child['url'] ?? '#'),
                    'enabled' => array_key_exists('enabled', $child) ? (bool) $child['enabled'] : true,
                    'type' => (string) ($child['type'] ?? 'link'),
                    'children' => [],
                ];
            }
            $out[] = [
                'id' => (string) ($item['id'] ?? uniqid('n_', false)),
                'label' => (string) ($item['label'] ?? ''),
                'url' => (string) ($item['url'] ?? '#'),
                'enabled' => array_key_exists('enabled', $item) ? (bool) $item['enabled'] : true,
                'type' => (string) ($item['type'] ?? 'link'),
                'children' => $children,
            ];
        }

        return $out ?: self::defaultNavItems();
    }

    public static function sanitizeSlides($slides): array
    {
        $out = [];
        if (!is_array($slides)) {
            return self::defaultSlides();
        }
        foreach ($slides as $i => $slide) {
            if (!is_array($slide)) {
                continue;
            }
            $out[] = [
                'id' => (string) ($slide['id'] ?? uniqid('s_', false)),
                'enabled' => array_key_exists('enabled', $slide) ? (bool) $slide['enabled'] : true,
                'title' => (string) ($slide['title'] ?? ''),
                'subtitle' => (string) ($slide['subtitle'] ?? ''),
                'description' => (string) ($slide['description'] ?? ''),
                'footer_line' => (string) ($slide['footer_line'] ?? ''),
                'title_style' => in_array(($slide['title_style'] ?? ''), ['script', 'serif'], true) ? $slide['title_style'] : 'serif',
                'image' => $slide['image'] ?? null,
                'image_mobile' => $slide['image_mobile'] ?? null,
                'image_external' => (string) ($slide['image_external'] ?? ''),
                'image_external_mobile' => (string) ($slide['image_external_mobile'] ?? ''),
                'media_type' => in_array(($slide['media_type'] ?? ''), ['image', 'video'], true) ? $slide['media_type'] : 'image',
                'video' => $slide['video'] ?? null,
                'video_external' => (string) ($slide['video_external'] ?? ''),
                'image_fit' => in_array(($slide['image_fit'] ?? ''), ['contain', 'cover'], true) ? $slide['image_fit'] : 'cover',
                'focal' => (string) ($slide['focal'] ?? 'center center'),
                'position' => (string) ($slide['position'] ?? 'center'),
                'bg' => (string) ($slide['bg'] ?? '#111111'),
                'overlay_type' => (string) ($slide['overlay_type'] ?? 'solid'),
                'overlay_color' => (string) ($slide['overlay_color'] ?? '#000000'),
                'overlay_opacity' => (int) ($slide['overlay_opacity'] ?? 40),
                'heading_color' => (string) ($slide['heading_color'] ?? '#ffffff'),
                'description_color' => (string) ($slide['description_color'] ?? 'rgba(255,255,255,0.82)'),
                'kicker_color' => (string) ($slide['kicker_color'] ?? ''),
                'footer_color' => (string) ($slide['footer_color'] ?? ''),
                'align' => (string) ($slide['align'] ?? 'center'),
                'cta1_text' => (string) ($slide['cta1_text'] ?? ''),
                'cta1_url' => (string) ($slide['cta1_url'] ?? ''),
                'cta1_style' => self::sanitizeCtaStyle($slide['cta1_style'] ?? 'solid'),
                'cta1_shape' => self::sanitizeCtaShape($slide['cta1_shape'] ?? 'pill'),
                'cta1_bg' => (string) ($slide['cta1_bg'] ?? '#ffffff'),
                'cta1_color' => (string) ($slide['cta1_color'] ?? '#111111'),
                'cta1_border' => (string) ($slide['cta1_border'] ?? '#ffffff'),
                'cta1_font' => (string) ($slide['cta1_font'] ?? ''),
                'cta1_font_size' => (int) ($slide['cta1_font_size'] ?? 0),
                'cta1_font_weight' => (int) ($slide['cta1_font_weight'] ?? 0),
                'cta1_letter_spacing' => (string) ($slide['cta1_letter_spacing'] ?? ''),
                'cta2_text' => (string) ($slide['cta2_text'] ?? ''),
                'cta2_url' => (string) ($slide['cta2_url'] ?? ''),
                'cta2_style' => self::sanitizeCtaStyle($slide['cta2_style'] ?? 'outline'),
                'cta2_shape' => self::sanitizeCtaShape($slide['cta2_shape'] ?? 'pill'),
                'cta2_bg' => (string) ($slide['cta2_bg'] ?? 'transparent'),
                'cta2_color' => (string) ($slide['cta2_color'] ?? '#ffffff'),
                'cta2_border' => (string) ($slide['cta2_border'] ?? '#ffffff'),
                'cta2_font' => (string) ($slide['cta2_font'] ?? ''),
                'cta2_font_size' => (int) ($slide['cta2_font_size'] ?? 0),
                'cta2_font_weight' => (int) ($slide['cta2_font_weight'] ?? 0),
                'cta2_letter_spacing' => (string) ($slide['cta2_letter_spacing'] ?? ''),
                'clickable' => !empty($slide['clickable']),
                'click_url' => (string) ($slide['click_url'] ?? ''),
                'sort' => (int) ($slide['sort'] ?? $i),
            ];
        }

        return $out ?: self::defaultSlides();
    }

    protected static function sanitizeCtaStyle($value): string
    {
        $v = (string) $value;

        return in_array($v, ['solid', 'outline', 'soft', 'text', 'script', 'serif', 'display'], true) ? $v : 'solid';
    }

    protected static function sanitizeCtaShape($value): string
    {
        $v = (string) $value;
        if ($v === 'off') {
            $v = 'none';
        }

        return in_array($v, ['none', 'pill', 'rounded', 'square'], true) ? $v : 'pill';
    }
}
