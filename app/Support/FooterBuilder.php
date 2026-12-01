<?php

namespace App\Support;

class FooterBuilder
{
    public static function designDefaults(): array
    {
        return [
            'preset' => 'luxury_editorial',
            'design_version' => 3,
            'background' => [
                'type' => 'solid',
                'composition' => 'blend', // blend = soft left fade into black
                'color' => '#000000',
                'image' => null,
                'image_mobile' => null,
                'position_x' => 'left',
                'position_y' => 'center',
                'position_x_custom' => '50%',
                'position_y_custom' => '50%',
                'size' => 'cover',
                'repeat' => 'no-repeat',
                'attachment' => 'scroll',
                'overlay_enabled' => true,
                'overlay_type' => 'linear',
                'overlay_color' => '#000000',
                'overlay_from' => 'rgba(0,0,0,0.15)',
                'overlay_to' => 'rgba(0,0,0,1)',
                'overlay_direction' => 'to right',
                'overlay_opacity' => 70,
                'overlay_opacity_mobile' => 80,
            ],
            'colors' => [
                'heading' => '#D4B595',
                'body' => '#FFFFFF',
                'muted' => '#B8ADA0',
                'link' => '#FFFFFF',
                'link_hover' => '#D4B595',
                'accent' => '#D4B595',
                'divider' => 'rgba(255,255,255,0.14)',
                'copyright' => '#8a837a',
                'social' => '#FFFFFF',
                'social_hover' => '#D4B595',
                'newsletter_input_bg' => 'rgba(0,0,0,0.35)',
                'newsletter_input_border' => 'rgba(255,255,255,0.28)',
                'newsletter_btn_bg' => '#D4B595',
                'newsletter_btn_text' => '#111111',
            ],
            'typography' => [
                'heading_font' => '"Cormorant Garamond", Georgia, serif',
                'body_font' => '"Public Sans", system-ui, sans-serif',
                'brand_font' => '"Cormorant Garamond", Georgia, serif',
                'heading_size' => 18,
                'column_heading_size' => 18,
                'body_size' => 15,
                'brand_title_size' => 42,
                'tagline_size' => 16,
                'copyright_size' => 13,
                'font_weight' => 400,
                'heading_weight' => 500,
                'line_height' => 1.7,
                'letter_spacing' => '0.01em',
                'text_transform' => 'none',
                'heading_transform' => 'none',
            ],
            'layout' => [
                'max_width' => 1360,
                'padding_top' => 0,
                'padding_bottom' => 0,
                'column_gap' => 36,
                'brand_width' => 1.65,
                'newsletter_width' => 1.35,
                'show_dividers' => false,
                'divider_thickness' => 1,
                'divider_opacity' => 0.45,
                'min_height' => 320,
                'align_y' => 'stretch',
                'align_x' => 'stretch',
            ],
            'brand' => [
                'enabled' => true,
                'mode' => 'auto',
                'logo_width' => 160,
                'logo_height' => 0,
                'show_divider' => true,
                'show_social' => false,
            ],
            'newsletter' => [
                'enabled' => true,
            ],
            'contact' => [
                'enabled' => false,
                'show_icons' => false,
            ],
            'social' => [
                'enabled' => true,
                'style' => 'circular',
                // mono = white B/W marks · brand = official colored logos (FB blue, etc.)
                'color_mode' => 'mono',
                'size' => 18,
                'spacing' => 12,
            ],
            'payment' => [
                'enabled' => true,
                'width' => 220,
                'height' => 0,
                'align' => 'right',
            ],
            'copyright' => [
                'align' => 'left',
            ],
            'sections' => [
                'brand' => true,
                'widgets' => true,
                'newsletter' => true,
                'contact' => false,
                'social' => true,
                'bottom' => true,
            ],
        ];
    }

    public static function presets(): array
    {
        $base = self::designDefaults();

        return [
            'luxury_editorial' => $base,
            'premium_minimal' => self::deepMerge($base, [
                'preset' => 'premium_minimal',
                'background' => [
                    'type' => 'solid',
                    'color' => '#111111',
                    'overlay_enabled' => false,
                ],
                'colors' => [
                    'accent' => '#d4af37',
                    'link_hover' => '#d4af37',
                    'newsletter_btn_bg' => '#ffffff',
                    'newsletter_btn_text' => '#111111',
                ],
                'layout' => [
                    'show_dividers' => false,
                    'padding_top' => 64,
                ],
            ]),
            'modern_light' => self::deepMerge($base, [
                'preset' => 'modern_light',
                'background' => [
                    'type' => 'solid',
                    'color' => '#f7f4ef',
                    'overlay_enabled' => false,
                ],
                'colors' => [
                    'heading' => '#1c1917',
                    'body' => '#44403c',
                    'muted' => '#78716c',
                    'link' => '#44403c',
                    'link_hover' => '#a16207',
                    'accent' => '#a16207',
                    'divider' => 'rgba(28,25,23,0.12)',
                    'copyright' => '#78716c',
                    'social' => '#44403c',
                    'social_hover' => '#a16207',
                    'newsletter_input_bg' => '#ffffff',
                    'newsletter_input_border' => 'rgba(28,25,23,0.16)',
                    'newsletter_btn_bg' => '#1c1917',
                    'newsletter_btn_text' => '#fafaf9',
                ],
            ]),
            'modern_gradient' => self::deepMerge($base, [
                'preset' => 'modern_gradient',
                'background' => [
                    'type' => 'image_gradient',
                    'overlay_type' => 'linear',
                    'overlay_from' => 'rgba(15,23,42,0.95)',
                    'overlay_to' => 'rgba(88,28,135,0.55)',
                    'overlay_direction' => '135deg',
                    'overlay_opacity' => 78,
                ],
                'colors' => [
                    'accent' => '#e9d5ff',
                    'link_hover' => '#f5d0fe',
                    'newsletter_btn_bg' => '#f5d0fe',
                    'newsletter_btn_text' => '#3b0764',
                ],
            ]),
        ];
    }

    public static function defaultNavColumns(): array
    {
        return [
            [
                'id' => 'explore',
                'enabled' => true,
                'title' => 'Explore',
                'links' => [
                    ['label' => 'Home', 'url' => '/', 'new_tab' => false],
                    ['label' => 'Shop', 'url' => '/search', 'new_tab' => false],
                    ['label' => 'New Arrivals', 'url' => '/search?sort_by=newest', 'new_tab' => false],
                    ['label' => 'Gift Box', 'url' => '/search?keyword=gift', 'new_tab' => false],
                ],
            ],
            [
                'id' => 'help',
                'enabled' => true,
                'title' => 'Help',
                'links' => [
                    ['label' => 'Shipping Policy', 'url' => '/shipping-policy', 'new_tab' => false],
                    ['label' => 'Returns', 'url' => '/return-policy', 'new_tab' => false],
                    ['label' => 'FAQ', 'url' => '/faq', 'new_tab' => false],
                    ['label' => 'Contact Us', 'url' => '/contact', 'new_tab' => false],
                ],
            ],
            [
                'id' => 'about',
                'enabled' => true,
                'title' => 'About',
                'links' => [
                    ['label' => 'Our Story', 'url' => '/about-us', 'new_tab' => false],
                    ['label' => 'Our Mission', 'url' => '/about-us', 'new_tab' => false],
                    ['label' => 'Blog', 'url' => '/blog', 'new_tab' => false],
                    ['label' => 'Careers', 'url' => '/contact', 'new_tab' => false],
                ],
            ],
        ];
    }

    public static function contentDefaults(): array
    {
        return [
            'brand_title' => '',
            'tagline' => 'Little moments, big happiness.',
            'brand_description' => '',
            'newsletter_heading' => 'Stay Connected',
            'newsletter_description' => 'Subscribe to our newsletter for exclusive offers.',
            'newsletter_placeholder' => 'Your email address',
            'newsletter_button' => 'Subscribe',
            'newsletter_success' => 'You have subscribed successfully.',
            'newsletter_error' => 'Unable to subscribe. Please try again.',
            'nav_columns' => self::defaultNavColumns(),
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
        $raw = get_setting('footer_design');
        $saved = is_string($raw) ? (json_decode($raw, true) ?: []) : (is_array($raw) ? $raw : []);
        $saved = is_array($saved) ? $saved : [];

        // v3 blend rewrite — refresh visual tokens once while keeping uploaded media ids
        if (($saved['design_version'] ?? 1) < 3) {
            $defaults = self::designDefaults();
            $image = $saved['background']['image'] ?? null;
            $imageMobile = $saved['background']['image_mobile'] ?? null;
            $merged = self::deepMerge($defaults, [
                'background' => array_merge($defaults['background'], [
                    'image' => $image,
                    'image_mobile' => $imageMobile,
                ]),
                'brand' => array_merge($defaults['brand'], array_intersect_key($saved['brand'] ?? [], array_flip(['mode', 'logo_width', 'logo_height', 'enabled']))),
                'newsletter' => $saved['newsletter'] ?? $defaults['newsletter'],
                'social' => array_merge($defaults['social'], array_intersect_key($saved['social'] ?? [], array_flip(['enabled', 'style', 'color_mode', 'size', 'spacing']))),
                'payment' => $saved['payment'] ?? $defaults['payment'],
                'copyright' => $saved['copyright'] ?? $defaults['copyright'],
                'sections' => array_merge($defaults['sections'], $saved['sections'] ?? []),
            ]);
            $merged['design_version'] = 3;

            return $merged;
        }

        return self::deepMerge(self::designDefaults(), $saved);
    }

    public static function loadContent(string $lang): array
    {
        $defaults = self::contentDefaults();
        $raw = get_setting('footer_content', null, $lang);
        $saved = is_string($raw) ? (json_decode($raw, true) ?: []) : (is_array($raw) ? $raw : []);

        // Backward compat: migrate widget_one into first nav column if no saved content
        if (empty($saved)) {
            $widgetTitle = get_setting('widget_one', null, $lang);
            $labels = json_decode((string) get_setting('widget_one_labels', null, $lang), true) ?: [];
            $links = json_decode((string) get_setting('widget_one_links'), true) ?: [];
            if ($widgetTitle || $labels) {
                $compatLinks = [];
                foreach ($labels as $i => $label) {
                    $compatLinks[] = [
                        'label' => (string) $label,
                        'url' => (string) ($links[$i] ?? ''),
                        'new_tab' => false,
                    ];
                }
                $defaults['nav_columns'] = array_merge(
                    [[
                        'id' => 'widget_one',
                        'enabled' => true,
                        'title' => $widgetTitle ?: 'Links',
                        'links' => $compatLinks ?: $defaults['nav_columns'][0]['links'],
                    ]],
                    array_slice($defaults['nav_columns'], 1)
                );
            }

            $tagline = get_setting('footer_description', null, $lang) ?: get_setting('footer_title', null, $lang);
            if ($tagline) {
                $defaults['tagline'] = strip_tags((string) $tagline);
            }
            $about = get_setting('about_us_description', null, $lang);
            if ($about) {
                $defaults['brand_description'] = strip_tags((string) $about);
            }

            return $defaults;
        }

        $merged = self::deepMerge($defaults, $saved);
        if (empty($merged['nav_columns']) || !is_array($merged['nav_columns'])) {
            $merged['nav_columns'] = self::defaultNavColumns();
        }

        return $merged;
    }

    public static function assetUrl($id): ?string
    {
        if (!$id) {
            return null;
        }

        return uploaded_asset($id) ?: null;
    }

    public static function buildPayload(string $lang): array
    {
        $design = self::loadDesign();
        $content = self::loadContent($lang);
        $logo = get_setting('footer_logo') ?: get_setting('header_logo');
        $payment = get_setting('payment_method_images');
        $bg = $design['background']['image'] ?? null;
        $bgMobile = $design['background']['image_mobile'] ?? null;
        // Normalize empty strings
        if ($bg === '' || $bg === '0') {
            $bg = null;
            $design['background']['image'] = null;
        }
        if ($bgMobile === '' || $bgMobile === '0') {
            $bgMobile = null;
            $design['background']['image_mobile'] = null;
        }

        // Fix typo in muted default if present
        if (($design['colors']['muted'] ?? '') === '#b8ao98') {
            $design['colors']['muted'] = '#b8a898';
        }

        return [
            'lang' => $lang,
            'design' => $design,
            'content' => $content,
            'footer_logo' => $logo,
            'footer_logo_url' => self::assetUrl($logo),
            'background_image' => $bg,
            'background_image_url' => self::assetUrl($bg),
            'background_image_mobile' => $bgMobile,
            'background_image_mobile_url' => self::assetUrl($bgMobile),
            'contact_address' => get_setting('contact_address', null, $lang) ?: '',
            'contact_phone' => get_setting('contact_phone') ?: '',
            'contact_email' => get_setting('contact_email') ?: '',
            'show_social_links' => get_setting('show_social_links') === 'on' || ($design['social']['enabled'] ?? true),
            'facebook_link' => get_setting('facebook_link') ?: '',
            'twitter_link' => get_setting('twitter_link') ?: '',
            'instagram_link' => get_setting('instagram_link') ?: '',
            'youtube_link' => get_setting('youtube_link') ?: '',
            'linkedin_link' => get_setting('linkedin_link') ?: '',
            'tiktok_link' => get_setting('tiktok_link') ?: '',
            'pinterest_link' => get_setting('pinterest_link') ?: '',
            'whatsapp_link' => get_setting('whatsapp_link') ?: '',
            'frontend_copyright_text' => get_setting('frontend_copyright_text', null, $lang) ?: '',
            'payment_method_images' => $payment,
            'payment_method_images_url' => $payment ? self::assetUrl(explode(',', (string) $payment)[0] ?? null) : null,
            'payment_method_images_urls' => collect(explode(',', (string) $payment))
                ->filter()
                ->map(fn ($id) => self::assetUrl(trim($id)))
                ->filter()
                ->values()
                ->all(),
            'website_name' => get_setting('website_name') ?: get_setting('site_name') ?: 'Store',
            // Legacy fields for older UI compatibility
            'footer_title' => get_setting('footer_title', null, $lang) ?: '',
            'footer_description' => get_setting('footer_description', null, $lang) ?: '',
            'about_us_description' => get_setting('about_us_description', null, $lang) ?: '',
            'play_store_link' => get_setting('play_store_link') ?: '',
            'app_store_link' => get_setting('app_store_link') ?: '',
            'widget_one' => get_setting('widget_one', null, $lang) ?: '',
            'widget_links' => [],
            // Global SEO (shared with Appearance — kept editable here too)
            'meta_title' => get_setting('meta_title') ?: '',
            'meta_description' => get_setting('meta_description') ?: '',
            'meta_keywords' => get_setting('meta_keywords') ?: '',
            'meta_image' => get_setting('meta_image') ?: '',
            'meta_image_url' => self::assetUrl(get_setting('meta_image')),
            'presets' => array_keys(self::presets()),
        ];
    }
}
