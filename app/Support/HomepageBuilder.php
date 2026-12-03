<?php

namespace App\Support;

class HomepageBuilder
{
    public static function animationPresets(): array
    {
        return [
            'none', 'fade_in', 'fade_up', 'fade_down', 'slide_left', 'slide_right',
            'zoom_in', 'zoom_out', 'parallax', 'clip_reveal', 'text_reveal',
            'stagger_reveal', 'tilt_3d', 'cinematic_reveal', 'horizontal_scroll',
        ];
    }

    public static function sectionTypes(): array
    {
        return [
            'hero' => ['label' => 'Cinematic Hero', 'supports_3d' => true],
            'brand_story' => ['label' => 'Brand Storytelling', 'supports_3d' => true],
            'categories' => ['label' => 'Featured Categories', 'supports_3d' => false],
            'products' => ['label' => 'Product Showcase', 'supports_3d' => true],
            'promo' => ['label' => 'Cinematic Promo', 'supports_3d' => true],
            'new_arrivals' => ['label' => 'New Arrivals Rail', 'supports_3d' => false],
            'editorial' => ['label' => 'Immersive Editorial', 'supports_3d' => false],
            'collections' => ['label' => 'Featured Collections', 'supports_3d' => false],
            'trust' => ['label' => 'Trust & Benefits', 'supports_3d' => false],
            'newsletter' => ['label' => 'Newsletter', 'supports_3d' => false],
            'social' => ['label' => 'Social Showcase', 'supports_3d' => false],
            'custom' => ['label' => 'Custom Section', 'supports_3d' => false],
        ];
    }

    public static function deepMerge(array $base, array $over): array
    {
        foreach ($over as $k => $v) {
            if (is_array($v) && isset($base[$k]) && is_array($base[$k]) && self::isAssoc($v)) {
                $base[$k] = self::deepMerge($base[$k], $v);
            } else {
                $base[$k] = $v;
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

    public static function defaultAnimation(): array
    {
        return [
            'preset' => 'fade_up',
            'duration' => 1.1,
            'delay' => 0,
            'stagger' => 0.08,
            'ease' => 'power3.out',
            'trigger' => 'top 82%',
            'intensity' => 0.35,
            'once' => true,
        ];
    }

    public static function defaultLayout(): array
    {
        return [
            'width' => 'full', // full | contained
            'height' => 'auto',
            'min_height' => 0,
            'bg' => '',
            'bg_image' => null,
            'bg_image_url' => '',
            'bg_video' => null,
            'bg_video_url' => '',
            'bg_video_external' => '',
            'overlay_color' => '#000000',
            'overlay_opacity' => 0,
            'padding_y' => 96,
            'padding_y_mobile' => 56,
            'align' => 'left',
            'text_color' => '',
            'radius' => 0,
            'parallax' => 0.2,
        ];
    }

    public static function defaultVisibility(): array
    {
        return [
            'desktop' => true,
            'tablet' => true,
            'mobile' => true,
        ];
    }

    public static function default3d(): array
    {
        return [
            'enabled' => false,
            'model' => null,
            'model_url' => '',
            'rotation_speed' => 0.35,
            'mouse_interact' => true,
            'scale' => 1,
            'light' => 1,
            'quality' => 'medium',
            'mobile_fallback' => 'image',
        ];
    }

    public static function makeSection(string $type, array $patch = []): array
    {
        $types = self::sectionTypes();
        if (!isset($types[$type])) {
            $type = 'custom';
        }

        $base = [
            'id' => uniqid('hs_', false),
            'type' => $type,
            'enabled' => true,
            'label' => $types[$type]['label'] ?? 'Section',
            'layout' => self::defaultLayout(),
            'animation' => self::defaultAnimation(),
            'visibility' => self::defaultVisibility(),
            'three' => self::default3d(),
            'content' => self::defaultContent($type),
        ];

        return self::deepMerge($base, $patch);
    }

    public static function defaultContent(string $type): array
    {
        switch ($type) {
            case 'hero':
                return [
                    'hero_style' => 'cinematic',
                    'kicker' => 'VIBES · Studio',
                    'title' => 'Modern fits, timeless style',
                    'subtitle' => 'Oversized comfort cut for everyday rituals.',
                    'cta1_text' => "Winter'26—27",
                    'cta1_url' => '/search?sort_by=newest',
                    'cta2_text' => 'Shop hoodies',
                    'cta2_url' => '/search?featured=1',
                    'media_type' => 'video',
                    'image' => null,
                    'image_url' => '',
                    'image_mobile' => null,
                    'image_mobile_url' => '',
                    'video' => null,
                    'video_url' => '',
                    'video_external' => 'uploads/all/hero-4k.mp4',
                    'focal' => 'center center',
                ];
            case 'brand_story':
                return [
                    'kicker' => 'Chapter 01 · Atelier',
                    'title' => 'Crafted for the way you move',
                    'eyebrow' => 'Since the first drop',
                    'body' => 'VIBES is built around soft structure and sharp everyday silhouettes. From heavyweight fleece to clean regular fits, every piece is pattern-tested in Dhaka and finished for daily wear — color that holds, seams that sit quiet, and proportions that feel intentional on and off camera.',
                    'points' => [
                        'Heavyweight cotton with a soft, lived-in hand-feel',
                        'Studio-tested oversized & regular fits',
                        'Seasonless colors for real wardrobes',
                        'Designed in Bangladesh for local climate & lifestyle',
                    ],
                    'stats' => [
                        ['value' => '40+', 'label' => 'Core colors'],
                        ['value' => '12', 'label' => 'Signature fits'],
                        ['value' => '1', 'label' => 'Studio standard'],
                    ],
                    'cta_text' => 'Discover the atelier',
                    'cta_url' => '/search',
                    'cta2_text' => 'Read our fit guide',
                    'cta2_url' => '/search?featured=1',
                    'image' => null,
                    'image_url' => 'https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&w=1600&q=85',
                    'image_secondary_url' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=1200&q=85',
                    'image_caption' => 'Oversized fleece · Winter ’26–27',
                ];
            case 'categories':
                return [
                    'kicker' => 'Shop by world',
                    'title' => 'Featured Categories',
                    'subtitle' => 'Move through tops, bottoms, and layering essentials — each edit is curated for silhouette, fabric weight, and everyday rotation.',
                    'footnote' => 'New colorways land every season. Start with your fit, then build the stack.',
                    'source' => 'featured',
                    'limit' => 8,
                    'card_style' => 'tilt',
                    'view_all_url' => '/categories',
                    'view_all_text' => 'Browse all categories',
                ];
            case 'products':
                return [
                    'kicker' => 'Editor’s desk',
                    'title' => 'Featured Products',
                    'subtitle' => 'Pieces our studio keeps on repeat — clean solids, oversized fleece, and reliable everyday staples with room to layer.',
                    'footnote' => 'Prices shown in BDT. Easy exchanges available on eligible items.',
                    'source' => 'featured',
                    'limit' => 8,
                    'view_all_url' => '/search?featured=1',
                    'view_all_text' => 'View featured edit',
                    'card_style' => 'tilt',
                ];
            case 'promo':
                return [
                    'kicker' => 'Offer · Limited window',
                    'title' => 'Bundle collection',
                    'subtitle' => 'Build a week of fits in one move — regular-fit multipacks and cotton essentials designed to mix without looking matched.',
                    'body' => 'Save more when you stack your wardrobe. Ideal for first orders, restocks, and gifting.',
                    'bullets' => [
                        'Buy 3 Get 1 Free on select regular fits',
                        'Buy 5 Get 2 Free multipacks',
                        'Boxer bundles for everyday rotation',
                    ],
                    'cta_text' => 'Shop bundles',
                    'cta_url' => '/search',
                    'cta2_text' => 'See conditions',
                    'cta2_url' => '/search?todays_deal=1',
                    'media_type' => 'image',
                    'image_url' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=2000&q=85',
                    'video_external' => '',
                    'badge' => 'Studio multipack',
                ];
            case 'new_arrivals':
                return [
                    'kicker' => 'Just landed',
                    'title' => 'New Arrivals',
                    'subtitle' => 'Fresh styles for every season — oversized hoodies, solid regular fits, and new denim washes ready to rotate.',
                    'footnote' => 'Scroll sideways to explore the full drop. Tap any piece for sizes & fabric details.',
                    'source' => 'newest',
                    'limit' => 12,
                    'view_all_url' => '/search?sort_by=newest',
                    'view_all_text' => 'Shop the full drop',
                ];
            case 'editorial':
                return [
                    'kicker' => 'Lookbook stills',
                    'title' => 'Quiet luxury, loud comfort',
                    'body' => 'Layered silhouettes and soft heavyweight fabrics — photographed like a film still. Think deep neutrals, precise hems, and room where your body needs it.',
                    'quote' => '“The best everyday piece disappears into your week — until someone asks where it’s from.”',
                    'cta_text' => 'Explore lookbook',
                    'cta_url' => '/search',
                    'cta2_text' => 'Shop neutrals',
                    'cta2_url' => '/search?featured=1',
                    'image_left_url' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=1200&q=85',
                    'image_right_url' => 'https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=1200&q=85',
                    'caption_left' => 'Frame 01 · Soft structure',
                    'caption_right' => 'Frame 02 · City light',
                ];
            case 'collections':
                return [
                    'kicker' => 'Wardrobe maps',
                    'title' => 'Signature collections',
                    'subtitle' => 'Find your perfect fit across tops, bottoms, and fleece — each collection is edited for fabric, proportion, and how you actually live.',
                    'items' => [
                        [
                            'title' => 'Tops',
                            'subtitle' => 'Regular & solid edits',
                            'text' => 'Clean crew necks and everyday solids in vivid studio colors.',
                            'url' => '/search',
                            'image_url' => 'https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&w=1200&q=85',
                        ],
                        [
                            'title' => 'Bottoms',
                            'subtitle' => 'Denim & easy trousers',
                            'text' => 'Baggy cargos, slim jeans, and straight fits that move with you.',
                            'url' => '/search',
                            'image_url' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?auto=format&fit=crop&w=1200&q=85',
                        ],
                        [
                            'title' => 'Hoodies',
                            'subtitle' => 'Oversized fleece',
                            'text' => 'Jet black to bottle green — heavyweight comfort with a sharp drape.',
                            'url' => '/search?featured=1',
                            'image_url' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=1200&q=85',
                        ],
                        [
                            'title' => 'Essentials',
                            'subtitle' => 'Underwear & basics',
                            'text' => 'Cotton boxers and quiet staples for the rest of the drawer.',
                            'url' => '/search',
                            'image_url' => 'https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?auto=format&fit=crop&w=1200&q=85',
                        ],
                    ],
                ];
            case 'trust':
                return [
                    'kicker' => 'Studio promise',
                    'title' => 'Why people stay with VIBES',
                    'subtitle' => 'Premium everyday clothing with a clear service standard — from fabric hand-feel to delivery across Bangladesh.',
                    'items' => [
                        ['title' => 'Easy returns', 'text' => 'Clear exchange window and a simple process on eligible orders — no awkward scripts.', 'stat' => '7d'],
                        ['title' => 'Premium cotton', 'text' => 'Soft hand-feel that holds color and shape after real washes, not just the first wear.', 'stat' => 'HW'],
                        ['title' => 'Nationwide delivery', 'text' => 'Fast shipping across Bangladesh with packing that protects fleece and denim alike.', 'stat' => 'BD'],
                        ['title' => 'Studio quality', 'text' => 'Fit-tested silhouettes, reinforced seams, and finishing checks before every drop.', 'stat' => 'QC'],
                        ['title' => 'Secure checkout', 'text' => 'Trusted payment options and order tracking so you always know where your piece is.', 'stat' => '24/7'],
                        ['title' => 'Real support', 'text' => 'WhatsApp & call support from the Mirpur studio team for size help and order care.', 'stat' => 'HQ'],
                    ],
                ];
            case 'newsletter':
                return [
                    'kicker' => 'Private list',
                    'title' => 'Editorial notes & early access',
                    'subtitle' => 'Drops, restocks, lookbook stills, and studio offers — sent sparingly, never loudly.',
                    'body' => 'Join members who get restock alerts first and seasonal notes from the atelier.',
                    'placeholder' => 'Email address',
                    'button_text' => 'Join the list',
                    'fineprint' => 'Unsubscribe anytime. We respect your inbox.',
                    'perks' => ['Early restock alerts', 'Lookbook releases', 'Member-only offers'],
                ];
            case 'social':
                return [
                    'kicker' => 'Community frames',
                    'title' => 'Worn in the wild',
                    'subtitle' => '@vibes.studiobd — real fits, studio lights, and city textures.',
                    'cta_text' => 'Follow on Instagram',
                    'cta_url' => 'https://instagram.com/',
                    'images' => [
                        'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=80',
                        'https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&w=800&q=80',
                        'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=800&q=80',
                        'https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=800&q=80',
                        'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=800&q=80',
                        'https://images.unsplash.com/photo-1542272604-787c3835535d?auto=format&fit=crop&w=800&q=80',
                        'https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?auto=format&fit=crop&w=800&q=80',
                        'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=800&q=80',
                    ],
                ];
            default:
                return [
                    'title' => 'Custom section',
                    'body' => 'Add your own editorial content.',
                    'cta_text' => '',
                    'cta_url' => '',
                    'image_url' => '',
                ];
        }
    }

    public static function designDefaults(): array
    {
        return [
            'version' => 1,
            'theme' => [
                'bg' => '#050505',
                'surface' => '#0d0d0d',
                'text' => '#f5f5f5',
                'muted' => 'rgba(255,255,255,0.68)',
                'accent' => '#c9a227',
                'font_display' => '"Bodoni Moda", "Times New Roman", serif',
                'font_body' => '"Segoe UI", system-ui, sans-serif',
            ],
            'motion' => [
                'enabled' => true,
                'reduced_motion_fallback' => true,
                'smooth_scroll' => false,
                'atmosphere' => true,
            ],
            'sections' => self::defaultSections(),
        ];
    }

    public static function defaultSections(): array
    {
        return [
            // Immersive 3D atelier stage under the Header Builder hero.
            self::makeSection('hero', [
                'id' => 'hs_hero',
                'enabled' => true,
                'label' => '3D Atelier Stage',
                'animation' => array_merge(self::defaultAnimation(), ['preset' => 'cinematic_reveal', 'duration' => 1.45]),
                'layout' => array_merge(self::defaultLayout(), [
                    'height' => 'auto',
                    'min_height' => 720,
                    'padding_y' => 0,
                    'padding_y_mobile' => 0,
                    'overlay_opacity' => 28,
                    'align' => 'left',
                    'bg' => '#050505',
                ]),
                'three' => array_merge(self::default3d(), [
                    'enabled' => true,
                    'rotation_speed' => 0.42,
                    'mouse_interact' => true,
                    'scale' => 1.05,
                    'mobile_fallback' => 'image',
                ]),
                'content' => array_merge(self::defaultContent('hero'), [
                    'hero_style' => 'product_3d',
                    'kicker' => 'VIBES · Cinematic',
                    'title' => 'Step into the atelier',
                    'subtitle' => 'A living 3D studio space — soft light, sculpted forms, and the Winter ’26–27 silhouette language.',
                    'cta1_text' => 'Shop the drop',
                    'cta1_url' => '/search?featured=1',
                    'cta2_text' => 'Explore fits',
                    'cta2_url' => '/categories',
                    'media_type' => 'image',
                    'video_external' => '',
                ]),
            ]),
            self::makeSection('brand_story', [
                'id' => 'hs_story',
                'three' => array_merge(self::default3d(), [
                    'enabled' => true,
                    'rotation_speed' => 0.28,
                    'mobile_fallback' => 'image',
                ]),
                'content' => array_merge(self::defaultContent('brand_story'), [
                    'kicker' => 'Chapter 01 · Atelier',
                    'title' => 'Crafted for the way you move',
                ]),
                'animation' => array_merge(self::defaultAnimation(), ['preset' => 'tilt_3d', 'duration' => 1.2]),
                'layout' => array_merge(self::defaultLayout(), ['padding_y' => 132, 'padding_y_mobile' => 72, 'bg' => '#070708']),
            ]),
            self::makeSection('categories', [
                'id' => 'hs_cats',
                'content' => array_merge(self::defaultContent('categories'), [
                    'limit' => 8,
                    'title' => 'Worlds to wear',
                    'subtitle' => 'Move through tops, bottoms, and layering essentials — curated by silhouette and fabric weight.',
                ]),
                'animation' => array_merge(self::defaultAnimation(), ['preset' => 'stagger_reveal']),
                'layout' => array_merge(self::defaultLayout(), ['padding_y' => 108]),
            ]),
            self::makeSection('products', [
                'id' => 'hs_featured',
                'label' => 'Featured Showcase',
                'three' => array_merge(self::default3d(), [
                    'enabled' => true,
                    'rotation_speed' => 0.38,
                    'scale' => 1.08,
                    'mobile_fallback' => 'image',
                ]),
                'content' => array_merge(self::defaultContent('products'), [
                    'kicker' => 'Featured · 3D',
                    'title' => 'Studio pieces in focus',
                    'subtitle' => 'A cinematic product stage with hand-picked featured edits around it.',
                    'source' => 'featured',
                    'limit' => 9,
                    'view_all_url' => '/search?featured=1',
                    'view_all_text' => 'View all featured',
                ]),
                'animation' => array_merge(self::defaultAnimation(), ['preset' => 'cinematic_reveal']),
                'layout' => array_merge(self::defaultLayout(), ['padding_y' => 112, 'bg' => '#060606']),
            ]),
            self::makeSection('new_arrivals', [
                'id' => 'hs_new',
                'content' => array_merge(self::defaultContent('new_arrivals'), [
                    'limit' => 12,
                    'source' => 'newest',
                    'title' => 'Just landed',
                    'subtitle' => 'Fresh stock in a numbered magazine rail — scroll the season.',
                ]),
                'animation' => array_merge(self::defaultAnimation(), ['preset' => 'fade_up']),
                'layout' => array_merge(self::defaultLayout(), ['padding_y' => 96, 'bg' => '#080808']),
            ]),
            self::makeSection('promo', [
                'id' => 'hs_promo',
                'three' => array_merge(self::default3d(), [
                    'enabled' => true,
                    'rotation_speed' => 0.3,
                    'mobile_fallback' => 'image',
                ]),
                'content' => array_merge(self::defaultContent('promo'), [
                    'product_source' => 'todays_deal',
                    'product_limit' => 3,
                    'badge' => 'Limited window',
                ]),
                'animation' => array_merge(self::defaultAnimation(), ['preset' => 'parallax', 'intensity' => 0.4]),
                'layout' => array_merge(self::defaultLayout(), [
                    'min_height' => 620,
                    'overlay_opacity' => 0,
                    'padding_y' => 0,
                    'padding_y_mobile' => 0,
                    'bg' => '#0a0a0b',
                ]),
            ]),
            self::makeSection('collections', [
                'id' => 'hs_collections',
                'content' => array_merge(self::defaultContent('collections'), [
                    'title' => 'Featured collections',
                    'subtitle' => 'Enter each world — fleece, solids, and everyday essentials.',
                ]),
                'animation' => array_merge(self::defaultAnimation(), ['preset' => 'clip_reveal']),
                'layout' => array_merge(self::defaultLayout(), ['padding_y' => 118]),
            ]),
            self::makeSection('editorial', [
                'id' => 'hs_editorial',
                'content' => array_merge(self::defaultContent('editorial'), [
                    'title' => 'Lookbook notes',
                    'body' => 'Proportion, fabric weight, and quiet detailing — the editorial rhythm behind every VIBES drop.',
                ]),
                'animation' => array_merge(self::defaultAnimation(), ['preset' => 'parallax']),
                'layout' => array_merge(self::defaultLayout(), ['padding_y' => 124, 'bg' => '#070707']),
            ]),
            self::makeSection('products', [
                'id' => 'hs_best',
                'label' => 'Best Selling',
                'content' => array_merge(self::defaultContent('products'), [
                    'kicker' => 'Most reordered',
                    'title' => 'Best selling fits',
                    'subtitle' => 'Ranked by sales — the silhouettes Bangladesh keeps coming back for.',
                    'source' => 'best_selling',
                    'view_all_url' => '/search?best_selling=1',
                    'view_all_text' => 'Shop bestsellers',
                    'limit' => 8,
                ]),
                'animation' => array_merge(self::defaultAnimation(), ['preset' => 'stagger_reveal']),
                'layout' => array_merge(self::defaultLayout(), ['padding_y' => 100]),
            ]),
            self::makeSection('trust', [
                'id' => 'hs_trust',
                'content' => self::defaultContent('trust'),
                'animation' => array_merge(self::defaultAnimation(), ['preset' => 'fade_up']),
                'layout' => array_merge(self::defaultLayout(), ['padding_y' => 104, 'bg' => '#0a0a0a']),
            ]),
            self::makeSection('newsletter', [
                'id' => 'hs_news',
                'content' => self::defaultContent('newsletter'),
                'animation' => array_merge(self::defaultAnimation(), ['preset' => 'zoom_in']),
                'layout' => array_merge(self::defaultLayout(), ['padding_y' => 112]),
            ]),
            self::makeSection('social', [
                'id' => 'hs_social',
                'content' => self::defaultContent('social'),
                'animation' => array_merge(self::defaultAnimation(), ['preset' => 'stagger_reveal']),
                'layout' => array_merge(self::defaultLayout(), ['padding_y' => 100]),
            ]),
        ];
    }

    public static function loadDesign(): array
    {
        $raw = get_setting('homepage_design');
        $saved = is_string($raw) ? (json_decode($raw, true) ?: []) : (is_array($raw) ? $raw : []);
        $saved = is_array($saved) ? $saved : [];
        $merged = self::deepMerge(self::designDefaults(), $saved);
        if (empty($merged['sections']) || !is_array($merged['sections'])) {
            $merged['sections'] = self::defaultSections();
        }
        $merged['sections'] = self::sanitizeSections($merged['sections']);

        return $merged;
    }

    public static function sanitizeSections($sections): array
    {
        if (!is_array($sections)) {
            return self::defaultSections();
        }
        $types = self::sectionTypes();
        $out = [];
        foreach ($sections as $i => $section) {
            if (!is_array($section)) {
                continue;
            }
            $type = (string) ($section['type'] ?? 'custom');
            if (!isset($types[$type])) {
                $type = 'custom';
            }
            $defaults = self::makeSection($type);
            $merged = self::deepMerge($defaults, $section);
            $merged['id'] = (string) ($section['id'] ?? uniqid('hs_', false));
            $merged['type'] = $type;
            $merged['enabled'] = array_key_exists('enabled', $section) ? (bool) $section['enabled'] : true;
            $merged['label'] = (string) ($merged['label'] ?: ($types[$type]['label'] ?? 'Section'));
            $merged['sort'] = (int) ($section['sort'] ?? $i);
            $preset = (string) ($merged['animation']['preset'] ?? 'fade_up');
            if (!in_array($preset, self::animationPresets(), true)) {
                $merged['animation']['preset'] = 'fade_up';
            }
            if (!$types[$type]['supports_3d']) {
                $merged['three']['enabled'] = false;
            }
            $out[] = $merged;
        }
        usort($out, fn ($a, $b) => ($a['sort'] ?? 0) <=> ($b['sort'] ?? 0));

        return array_values($out);
    }

    public static function hydrateDesign(array $design): array
    {
        foreach ($design['sections'] as &$section) {
            $layout = &$section['layout'];
            $content = &$section['content'];
            foreach (['bg_image' => 'bg_image_url', 'bg_video' => 'bg_video_url'] as $idKey => $urlKey) {
                $uploaded = HeaderBuilder::assetUrl($layout[$idKey] ?? null);
                if ($uploaded) {
                    $layout[$urlKey] = $uploaded;
                } elseif (!empty($layout['bg_video_external']) && $idKey === 'bg_video') {
                    $layout[$urlKey] = HeaderBuilder::resolveMediaUrl($layout['bg_video_external']);
                }
            }
            foreach (['image' => 'image_url', 'image_mobile' => 'image_mobile_url', 'video' => 'video_url'] as $idKey => $urlKey) {
                if (!array_key_exists($urlKey, $content) && !array_key_exists($idKey, $content)) {
                    continue;
                }
                $uploaded = HeaderBuilder::assetUrl($content[$idKey] ?? null);
                if ($uploaded) {
                    $content[$urlKey] = $uploaded;
                }
            }
            if (!empty($content['video_external'])) {
                $content['video_url'] = HeaderBuilder::resolveMediaUrl($content['video_external']) ?: ($content['video_url'] ?? null);
            }
            if (!empty($section['three']['model'])) {
                $section['three']['model_url'] = HeaderBuilder::assetUrl($section['three']['model']);
            }
        }
        unset($section, $layout, $content);

        return $design;
    }

    public static function buildPayload(): array
    {
        $design = self::hydrateDesign(self::loadDesign());

        return [
            'design' => $design,
            'section_types' => self::sectionTypes(),
            'animation_presets' => self::animationPresets(),
        ];
    }
}
