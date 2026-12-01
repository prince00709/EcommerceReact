import React, { useCallback, useEffect, useMemo, useState } from 'react';
import { adminApi } from '../../../api/client';
import MediaField from '../../../components/MediaField';
import PageHeader from '../../../components/PageHeader';
import StorefrontHeader from '../../../components/storefront/header/StorefrontHeader';
import { PageLoader } from '../../../components/ui';
import { notify } from '../../../ui/notify';
import { Panel, SearchableSelect, Toggle } from '../setup/SetupShared';

const NAV = [
    { id: 'presets', label: 'Design presets', hint: '5 header looks' },
    { id: 'general', label: 'General', hint: 'Width, sticky, colors' },
    { id: 'announcement', label: 'Announcement', hint: 'Top promo bar' },
    { id: 'logo', label: 'Logo & branding', hint: 'Images & size' },
    { id: 'navigation', label: 'Navigation', hint: 'Menu links' },
    { id: 'mega', label: 'Mega menu', hint: 'Categories & promo' },
    { id: 'utilities', label: 'Search & utilities', hint: 'Icons & search' },
    { id: 'hero', label: 'Hero slider', hint: 'Slides & CTAs' },
    { id: 'slider', label: 'Slider controls', hint: 'Autoplay & UI' },
    { id: 'type', label: 'Typography', hint: 'Fonts & sizes' },
    { id: 'responsive', label: 'Responsive', hint: 'Mobile behavior' },
];

const PRESET_ORDER = ['editorial_hero', 'classic', 'luxury_centered', 'split_hero', 'mega_promo'];

function Field({ label, hint, children, stacked = false, toggle = false }) {
    return (
        <div className={`hb-field${stacked ? ' is-stacked' : ''}${toggle ? ' is-toggle' : ''}`}>
            <div className="hb-field-label">
                <span className="hb-field-title">{label}</span>
                {hint && !toggle ? <span className="hb-field-hint">{hint}</span> : null}
            </div>
            <div className="hb-field-control">{children}</div>
        </div>
    );
}

function Section({ title, hint, children }) {
    return (
        <section className="hb-section">
            <header className="hb-section-head">
                <h4 className="hb-section-title">{title}</h4>
                {hint ? <p className="hb-section-hint">{hint}</p> : null}
            </header>
            <div className="hb-section-body">{children}</div>
        </section>
    );
}

function FormStack({ children }) {
    return <div className="hb-form-stack">{children}</div>;
}

function EnableToggle({ checked, onChange }) {
    return <Toggle checked={checked} onChange={onChange} compact />;
}

function Select({ value, onChange, options, placeholder = 'Select…' }) {
    return (
        <SearchableSelect
            value={value ?? ''}
            onChange={(v) => onChange(v)}
            options={options}
            placeholder={placeholder}
            searchPlaceholder="Search…"
            searchable
        />
    );
}

function Num({ value, onChange, min = 0, max = 2000, step = 1 }) {
    return (
        <input
            type="number"
            className="form-control"
            min={min}
            max={max}
            step={step}
            value={value === 0 || value ? value : ''}
            onChange={(e) => {
                const raw = e.target.value;
                if (raw === '') {
                    onChange('');
                    return;
                }
                const n = Number(raw);
                onChange(Number.isFinite(n) ? n : raw);
            }}
        />
    );
}

function ColorInput({ value, onChange }) {
    const hex = /^#[0-9a-fA-F]{6}$/.test(String(value || '')) ? String(value) : null;
    return (
        <div className="appear-color-row">
            <input
                type="color"
                className="appear-color-swatch"
                value={hex || '#000000'}
                title={hex ? 'Pick color' : 'Color picker works best with #RRGGBB values'}
                onChange={(e) => onChange(e.target.value)}
            />
            <input
                className="form-control cfg-input is-mono"
                value={value ?? ''}
                placeholder="#000000 or rgba(...)"
                onChange={(e) => onChange(e.target.value)}
            />
        </div>
    );
}

function setPath(obj, path, value) {
    const parts = path.split('.');
    const next = { ...obj };
    let cur = next;
    for (let i = 0; i < parts.length - 1; i += 1) {
        const k = parts[i];
        cur[k] = Array.isArray(cur[k]) ? [...cur[k]] : { ...(cur[k] || {}) };
        cur = cur[k];
    }
    cur[parts[parts.length - 1]] = value;
    return next;
}

function newId(prefix) {
    return `${prefix}_${Math.random().toString(36).slice(2, 9)}`;
}

export function WebsiteHeaderPage() {
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [tab, setTab] = useState('presets');
    const [device, setDevice] = useState('desktop');
    const [previewExpanded, setPreviewExpanded] = useState(false);
    const [lang, setLang] = useState('en');
    const [defaultLang, setDefaultLang] = useState('en');
    const [languages, setLanguages] = useState([]);
    const [data, setData] = useState(null);
    const [savedSnap, setSavedSnap] = useState(null);

    const load = useCallback(async (code) => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.websiteHeader({ lang: code });
            const d = res?.data || {};
            // Editorial All Categories mega was previously forced off by preset apply — restore default on.
            if (d.design?.preset === 'editorial_hero' && d.design?.mega?.enabled === false) {
                d.design = {
                    ...d.design,
                    mega: { ...(d.design.mega || {}), enabled: true },
                };
            }
            if (d.design?.preset === 'editorial_hero' && d.design?.nav?.enabled === false) {
                d.design = {
                    ...d.design,
                    nav: { ...(d.design.nav || {}), enabled: true, color: d.design.nav?.color || '#ffffff' },
                };
            }
            // Dark slate search color is invisible on hero — lift to white when still on old default.
            if (d.design?.utilities?.search_color === '#0f172a') {
                d.design = {
                    ...d.design,
                    utilities: { ...(d.design.utilities || {}), search_color: '#ffffff' },
                };
            }
            // Upgrade legacy pill CTAs → Winter-style fashion display (Shop Kids / New Arrivals).
            const slides = d.design?.hero?.slides;
            if (Array.isArray(slides) && slides.length) {
                const fashion = ['display', 'script', 'serif'];
                const nextSlides = slides.map((slide) => {
                    const s = { ...slide };
                    const cta1Legacy = !fashion.includes(s.cta1_style);
                    const cta2Legacy = !fashion.includes(s.cta2_style);
                    const cta1NeedsWinter =
                        cta1Legacy ||
                        ['Shop Kids', 'Shop now', 'Shop the drop', 'Shop tees', 'Shop hoodies'].includes(String(s.cta1_text || ''));
                    if (cta1NeedsWinter) {
                        s.cta1_text = "Winter'26—27";
                        s.cta1_url = s.cta1_url || '/search?sort_by=newest';
                        s.cta1_style = 'display';
                        s.cta1_shape = 'none';
                        s.cta1_bg = 'transparent';
                        s.cta1_color = '#ffffff';
                        s.cta1_border = 'transparent';
                        s.cta1_font_size = Number(s.cta1_font_size) >= 40 ? s.cta1_font_size : 42;
                        s.cta1_font_weight = 500;
                        s.cta1_letter_spacing = '0.02em';
                    } else if (fashion.includes(s.cta1_style) && !s.cta1_shape) {
                        s.cta1_shape = 'none';
                    }
                    if (cta2Legacy) {
                        s.cta2_text = 'New Arrivals';
                        s.cta2_url = s.cta2_url || '/search?sort_by=newest';
                        s.cta2_style = 'display';
                        s.cta2_shape = 'none';
                        s.cta2_bg = 'transparent';
                        s.cta2_color = '#ffffff';
                        s.cta2_border = 'transparent';
                        s.cta2_font_size = Number(s.cta2_font_size) > 20 ? s.cta2_font_size : 36;
                        s.cta2_font_weight = 500;
                        s.cta2_letter_spacing = '0.02em';
                    } else if (fashion.includes(s.cta2_style) && !s.cta2_shape) {
                        s.cta2_shape = 'none';
                    }
                    return s;
                });
                d.design = {
                    ...d.design,
                    hero: { ...(d.design.hero || {}), slides: nextSlides },
                };
            }
            setLang(d.lang || code || 'en');
            setDefaultLang(d.default_language || 'en');
            setLanguages(d.languages || []);
            setData(d);
            setSavedSnap(JSON.parse(JSON.stringify(d)));
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        load();
    }, [load]);

    useEffect(() => {
        if (!previewExpanded) return undefined;
        const onKey = (e) => {
            if (e.key === 'Escape') setPreviewExpanded(false);
        };
        window.addEventListener('keydown', onKey);
        const prev = document.body.style.overflow;
        document.body.style.overflow = 'hidden';
        return () => {
            window.removeEventListener('keydown', onKey);
            document.body.style.overflow = prev;
        };
    }, [previewExpanded]);

    const design = data?.design || {};
    const patchDesign = (path, value) => setData((d) => ({ ...d, design: setPath(d.design || {}, path, value) }));
    const patchRoot = (key, value) => setData((d) => ({ ...d, [key]: value }));
    const patchMany = (fn) => setData((d) => fn(d));

    const previewData = useMemo(() => {
        if (!data) return null;
        const selected = Array.isArray(data.header_selected_categories) ? data.header_selected_categories.map(Number) : [];
        const all = data.all_categories || data.categories || [];
        const cats = selected.length
            ? all.filter((c) => selected.includes(Number(c.id)))
            : data.categories || all.slice(0, 8);
        return {
            ...data,
            logo: data.header_logo_url || data.logo,
            categories: cats,
        };
    }, [data]);

    const applyPreset = (key) => {
        const sectionMap = {
            editorial_hero: { announcement: true, hero: true, search: true, nav: true, utilities: true },
            classic: { announcement: true, hero: false, search: true, nav: true, utilities: true },
            luxury_centered: { announcement: false, hero: false, search: true, nav: true, utilities: true },
            split_hero: { announcement: false, hero: true, search: true, nav: true, utilities: true },
            mega_promo: { announcement: true, hero: false, search: true, nav: true, utilities: true },
        };
        const transparent = key === 'editorial_hero';
        const utilDefaults = {
            editorial_hero: {
                style: 'soft',
                layout: 'text',
                color_mode: 'mono',
                icon_style: 'outline',
                icon_color: '#ffffff',
                icon_hover: 'rgba(255,255,255,0.78)',
                search_color: '#ffffff',
                account_color: '#93c5fd',
                wishlist_color: '#fb7185',
                cart_color: '#6ee7b7',
                logout_color: '#93c5fd',
                badge_bg: '#ffffff',
                badge_text: '#111111',
                wishlist: true,
                language: true,
                currency: true,
            },
            classic: {
                style: 'soft',
                icon_style: 'outline',
                icon_color: '#111111',
                icon_hover: '#8B7355',
                badge_bg: '#111111',
                badge_text: '#ffffff',
            },
            luxury_centered: {
                style: 'minimal',
                icon_style: 'outline',
                icon_color: '#111111',
                icon_hover: '#8B7355',
                badge_bg: '#111111',
                badge_text: '#ffffff',
            },
            split_hero: {
                style: 'soft',
                icon_style: 'outline',
                icon_color: '#111111',
                icon_hover: '#8B7355',
                badge_bg: '#111111',
                badge_text: '#ffffff',
            },
            mega_promo: {
                style: 'soft',
                icon_style: 'outline',
                icon_color: '#111111',
                icon_hover: '#8B7355',
                badge_bg: '#111111',
                badge_text: '#ffffff',
            },
        };
        setData((d) => {
            const prev = d.design || {};
            const designNext = {
                ...prev,
                preset: key,
                general: {
                    ...(prev.general || {}),
                    transparent,
                    border: key !== 'editorial_hero',
                    accent_line: key === 'editorial_hero',
                    accent_line_color: prev.general?.accent_line_color || '#C9A227',
                    shadow: key === 'classic' || key === 'mega_promo',
                    height: key === 'luxury_centered' ? 96 : key === 'editorial_hero' ? 64 : 72,
                    text: transparent ? '#ffffff' : '#111111',
                    bg: transparent ? 'transparent' : '#ffffff',
                },
                sections: {
                    ...(prev.sections || {}),
                    ...(sectionMap[key] || {}),
                },
                hero: {
                    ...(prev.hero || {}),
                    enabled: !!sectionMap[key]?.hero,
                    layout: key === 'editorial_hero' ? 'studio' : prev.hero?.layout || 'standard',
                    height: key === 'editorial_hero' ? 780 : key === 'split_hero' ? 640 : prev.hero?.height || 720,
                },
                announcement: {
                    ...(prev.announcement || {}),
                    enabled: !!sectionMap[key]?.announcement,
                    style: key === 'editorial_hero' ? 'marquee' : prev.announcement?.style || 'static',
                },
                search: {
                    ...(prev.search || {}),
                    mode: key === 'classic' || key === 'mega_promo' ? 'field' : 'icon',
                },
                brand: {
                    ...(prev.brand || {}),
                    align: key === 'luxury_centered' || key === 'editorial_hero' ? 'center' : 'left',
                },
                nav: {
                    ...(prev.nav || {}),
                    color: transparent ? '#ffffff' : '#111111',
                    hover: transparent ? '#D4B595' : '#8B7355',
                    align: key === 'luxury_centered' || key === 'editorial_hero' ? 'center' : 'left',
                    letter_spacing: key === 'luxury_centered' ? '0.14em' : '0.08em',
                    font_size: key === 'luxury_centered' ? 11 : 12,
                },
                utilities: {
                    ...(prev.utilities || {}),
                    ...(utilDefaults[key] || {}),
                    color_mode: prev.utilities?.color_mode || 'mono',
                    cart_color: prev.utilities?.cart_color || '#059669',
                    wishlist_color: prev.utilities?.wishlist_color || '#e11d48',
                    account_color: prev.utilities?.account_color || '#2563eb',
                    search_color: prev.utilities?.search_color || '#0f172a',
                },
                mega: {
                    ...(prev.mega || {}),
                    enabled: key === 'mega_promo' || key === 'editorial_hero',
                    style: 'editorial',
                    show_images: true,
                    show_icons: true,
                    show_subs: true,
                    show_nav_links: key === 'editorial_hero',
                    trigger_position: 'left',
                },
                desktop: {
                    ...(prev.desktop || {}),
                    show_categories: true,
                    show_nav: true,
                    show_logo: true,
                    show_utilities: true,
                    logo_position: key === 'luxury_centered' || key === 'editorial_hero' ? 'center' : 'left',
                    categories_position: 'left',
                },
            };
            delete designNext.apply_preset;
            return { ...d, design: designNext };
        });
        notify.success(`Previewing ${key.replace(/_/g, ' ')}. Save to persist.`);
    };

    const save = async () => {
        if (!data) return;
        setSaving(true);
        try {
            const designPayload = { ...(data.design || {}) };
            delete designPayload.apply_preset;
            const payload = {
                lang,
                design: designPayload,
                content: data.content || {},
                header_logo: data.design?.brand?.logo || data.header_logo,
                helpline_number: data.helpline_number,
                show_language_switcher: !!data.design?.utilities?.language,
                show_currency_switcher: !!data.design?.utilities?.currency,
                header_stikcy: !!data.design?.general?.sticky,
                header_selected_categories: Array.isArray(data.header_selected_categories)
                    ? data.header_selected_categories
                    : [],
            };
            const { data: res } = await adminApi.websiteHeaderUpdate(payload);
            const d = res?.data || data;
            setData(d);
            setSavedSnap(JSON.parse(JSON.stringify(d)));
            notify.success(res?.message || 'Header saved.');
        } catch (e) {
            notify.error(e);
        } finally {
            setSaving(false);
        }
    };

    const resetPreview = () => {
        if (!savedSnap) return;
        setData(JSON.parse(JSON.stringify(savedSnap)));
        notify.success('Preview reset to last saved.');
    };

    const updateSlide = (idx, keyOrPatch, maybeValue) => {
        const patch = typeof keyOrPatch === 'object' && keyOrPatch !== null ? keyOrPatch : { [keyOrPatch]: maybeValue };
        patchMany((d) => {
            const prevDesign = d.design || {};
            const slides = [...(prevDesign.hero?.slides || [])];
            const current = { ...(slides[idx] || {}) };
            const next = { ...current, ...patch };
            if (Object.prototype.hasOwnProperty.call(patch, 'image') && patch.image) {
                next.image_external = '';
            }
            if (Object.prototype.hasOwnProperty.call(patch, 'image_mobile') && patch.image_mobile) {
                next.image_external_mobile = '';
            }
            slides[idx] = next;
            return {
                ...d,
                design: {
                    ...prevDesign,
                    hero: {
                        ...(prevDesign.hero || {}),
                        slides,
                    },
                },
            };
        });
    };

    const addSlide = () => {
        patchMany((d) => {
            const prevDesign = d.design || {};
            const slides = [...(prevDesign.hero?.slides || [])];
            slides.push({
                id: newId('s'),
                enabled: true,
                title: 'New slide',
                subtitle: '',
                description: '',
                footer_line: '',
                title_style: 'serif',
                image: null,
                image_mobile: null,
                image_url: '',
                image_mobile_url: '',
                image_external: '',
                media_type: 'image',
                video: null,
                video_url: '',
                video_external: '',
                image_fit: 'cover',
                focal: 'center center',
                align: 'center',
                bg: '#111111',
                overlay_opacity: 40,
                heading_color: '#ffffff',
                description_color: 'rgba(255,255,255,0.82)',
                cta1_text: "Winter'26—27",
                cta1_url: '/search?sort_by=newest',
                cta1_style: 'display',
                cta1_shape: 'none',
                cta1_bg: 'transparent',
                cta1_color: '#ffffff',
                cta1_border: 'transparent',
                cta1_font: '',
                cta1_font_size: 42,
                cta1_font_weight: 500,
                cta1_letter_spacing: '0.02em',
                cta2_text: 'New Arrivals',
                cta2_url: '/search?sort_by=newest',
                cta2_style: 'display',
                cta2_shape: 'none',
                cta2_bg: 'transparent',
                cta2_color: '#ffffff',
                cta2_border: 'transparent',
                cta2_font: '',
                cta2_font_size: 36,
                cta2_font_weight: 500,
                cta2_letter_spacing: '0.02em',
                clickable: false,
                click_url: '',
                sort: slides.length,
            });
            return {
                ...d,
                design: {
                    ...prevDesign,
                    hero: { ...(prevDesign.hero || {}), slides },
                },
            };
        });
    };

    const removeSlide = (idx) => {
        patchMany((d) => {
            const prevDesign = d.design || {};
            const slides = [...(prevDesign.hero?.slides || [])];
            slides.splice(idx, 1);
            return {
                ...d,
                design: {
                    ...prevDesign,
                    hero: { ...(prevDesign.hero || {}), slides },
                },
            };
        });
    };

    const updateNav = (idx, key, value) => {
        patchMany((d) => {
            const prevDesign = d.design || {};
            const items = [...(prevDesign.nav?.items || [])];
            items[idx] = { ...items[idx], [key]: value };
            return {
                ...d,
                design: {
                    ...prevDesign,
                    nav: { ...(prevDesign.nav || {}), items },
                },
            };
        });
    };

    const addNav = () => {
        patchMany((d) => {
            const prevDesign = d.design || {};
            const items = [...(prevDesign.nav?.items || [])];
            items.push({ id: newId('n'), label: 'New link', url: '/', enabled: true, type: 'link', children: [] });
            return {
                ...d,
                design: {
                    ...prevDesign,
                    nav: { ...(prevDesign.nav || {}), items },
                },
            };
        });
    };

    const removeNav = (idx) => {
        patchMany((d) => {
            const prevDesign = d.design || {};
            const items = [...(prevDesign.nav?.items || [])];
            items.splice(idx, 1);
            return {
                ...d,
                design: {
                    ...prevDesign,
                    nav: { ...(prevDesign.nav || {}), items },
                },
            };
        });
    };

    const toggleSelectedCategory = (id) => {
        const catId = Number(id);
        patchMany((d) => {
            const current = Array.isArray(d.header_selected_categories)
                ? d.header_selected_categories.map(Number)
                : [];
            const exists = current.includes(catId);
            const next = exists ? current.filter((x) => x !== catId) : [...current, catId];
            return { ...d, header_selected_categories: next };
        });
    };

    const updateAnnouncementMessage = (idx, patch) => {
        patchMany((d) => {
            const prevDesign = d.design || {};
            const messages = [...(prevDesign.announcement?.messages || [])];
            messages[idx] = { ...messages[idx], ...patch };
            return {
                ...d,
                design: {
                    ...prevDesign,
                    announcement: { ...(prevDesign.announcement || {}), messages },
                },
            };
        });
    };

    if (loading || !data) return <PageLoader label="Loading header builder…" />;

    const activeNav = NAV.find((n) => n.id === tab) || NAV[0];
    const meta = data.preset_meta || {};

    return (
        <div className="staff-page appear-page fb-page hb-page">
            <PageHeader
                kicker="Website"
                title="Header Builder"
                description="Customize store navigation, promotional header and editorial hero experience."
                crumbs={[
                    { label: 'Dashboard', to: '/admin' },
                    { label: 'Website' },
                    { label: 'Header' },
                ]}
            />

            <div className="hb-workspace">
                <div className="fb-toolbar">
                    <div className="fb-toolbar-left">
                        <span className="fb-toolbar-kicker">Language</span>
                        <div className="wp-lang-tabs">
                            {(languages || []).map((l) => (
                                <button
                                    key={l.code}
                                    type="button"
                                    className={`wp-lang-tab${lang === l.code ? ' is-active' : ''}`}
                                    onClick={() => lang !== l.code && load(l.code)}
                                >
                                    {l.name}
                                    {l.code === defaultLang ? <em className="wp-lang-default">Default</em> : null}
                                </button>
                            ))}
                        </div>
                    </div>
                    <div className="fb-toolbar-actions">
                        <button type="button" className="btn btn-soft-secondary rounded-2" onClick={resetPreview}>
                            Reset preview
                        </button>
                        <button type="button" className="btn btn-primary rounded-2 px-4" disabled={saving} onClick={save}>
                            {saving ? 'Saving…' : 'Save changes'}
                        </button>
                    </div>
                </div>

                <div className="hb-layout">
                    <nav className="fb-nav" aria-label="Header sections">
                        <div className="fb-nav-title">Sections</div>
                        {NAV.map((item) => (
                            <button
                                key={item.id}
                                type="button"
                                className={`fb-nav-item${tab === item.id ? ' is-active' : ''}`}
                                onClick={() => setTab(item.id)}
                            >
                                <span className="fb-nav-label">{item.label}</span>
                                <span className="fb-nav-hint">{item.hint}</span>
                            </button>
                        ))}
                    </nav>

                    <div className="fb-editor">
                        <Panel className="staff-panel appear-section mb-0" title={activeNav.label} hint={activeNav.hint}>
                            <div className="appear-body fb-panel-body hb-fields">
                                {tab === 'presets' && (
                                    <div className="hb-preset-grid">
                                        {PRESET_ORDER.map((key) => (
                                            <button
                                                key={key}
                                                type="button"
                                                className={`hb-preset-card${design.preset === key ? ' is-active' : ''}`}
                                                onClick={() => applyPreset(key)}
                                            >
                                                <div
                                                    className={`hb-preset-thumb is-${
                                                        key === 'editorial_hero'
                                                            ? 'editorial'
                                                            : key === 'luxury_centered'
                                                              ? 'luxury'
                                                              : key === 'split_hero'
                                                                ? 'split'
                                                                : key === 'mega_promo'
                                                                  ? 'mega'
                                                                  : 'classic'
                                                    }`}
                                                />
                                                <div className="hb-preset-name">{meta[key]?.name || key}</div>
                                                <div className="hb-preset-desc">{meta[key]?.description || ''}</div>
                                            </button>
                                        ))}
                                    </div>
                                )}

                                {tab === 'general' && (
                                    <>
                                        <Section title="Visibility" hint="Enable or disable header surface options">
                                            <div className="hb-toggle-grid">
                                                <Field label="Enable header" toggle>
                                                    <EnableToggle
                                                        checked={design.general?.enabled !== false}
                                                        onChange={(v) => patchDesign('general.enabled', v)}
                                                    />
                                                </Field>
                                                <Field label="Sticky header" toggle>
                                                    <EnableToggle
                                                        checked={!!design.general?.sticky}
                                                        onChange={(v) => patchDesign('general.sticky', v)}
                                                    />
                                                </Field>
                                                <Field label="Transparent" toggle>
                                                    <EnableToggle
                                                        checked={!!design.general?.transparent}
                                                        onChange={(v) => patchDesign('general.transparent', v)}
                                                    />
                                                </Field>
                                                <Field label="Border" toggle>
                                                    <EnableToggle
                                                        checked={!!design.general?.border}
                                                        onChange={(v) => patchDesign('general.border', v)}
                                                    />
                                                </Field>
                                                <Field label="Gold accent line" toggle>
                                                    <EnableToggle
                                                        checked={
                                                            design.general?.accent_line != null
                                                                ? !!design.general.accent_line
                                                                : !!design.general?.border
                                                        }
                                                        onChange={(v) => patchDesign('general.accent_line', v)}
                                                    />
                                                </Field>
                                                <Field label="Shadow" toggle>
                                                    <EnableToggle
                                                        checked={!!design.general?.shadow}
                                                        onChange={(v) => patchDesign('general.shadow', v)}
                                                    />
                                                </Field>
                                            </div>
                                        </Section>
                                        <Section title="Size & colors" hint="Layout width, height and palette">
                                            <FormStack>
                                                <Field label="Active preset">
                                                    <Select
                                                        value={design.preset || 'classic'}
                                                        onChange={(v) => applyPreset(v)}
                                                        options={PRESET_ORDER.map((k) => ({
                                                            value: k,
                                                            label: meta[k]?.name || k,
                                                        }))}
                                                    />
                                                </Field>
                                                <Field label="Width">
                                                    <Select
                                                        value={design.general?.width || 'full'}
                                                        onChange={(v) => patchDesign('general.width', v)}
                                                        options={[
                                                            { value: 'full', label: 'Full' },
                                                            { value: 'boxed', label: 'Boxed' },
                                                        ]}
                                                    />
                                                </Field>
                                                <Field label="Max content width">
                                                    <Num
                                                        value={design.general?.max_width}
                                                        onChange={(v) => patchDesign('general.max_width', v)}
                                                    />
                                                </Field>
                                                <Field label="Header height">
                                                    <Num
                                                        value={design.general?.height}
                                                        onChange={(v) => patchDesign('general.height', v)}
                                                    />
                                                </Field>
                                                <Field label="Accent line color">
                                                    <ColorInput
                                                        value={
                                                            design.general?.accent_line_color ||
                                                            design.colors?.accent ||
                                                            '#C9A227'
                                                        }
                                                        onChange={(v) => patchDesign('general.accent_line_color', v)}
                                                    />
                                                </Field>
                                                <Field label="Background">
                                                    <ColorInput
                                                        value={design.general?.bg}
                                                        onChange={(v) => patchDesign('general.bg', v)}
                                                    />
                                                </Field>
                                                <Field label="Text color">
                                                    <ColorInput
                                                        value={design.general?.text}
                                                        onChange={(v) => patchDesign('general.text', v)}
                                                    />
                                                </Field>
                                                <Field label="Helpline">
                                                    <input
                                                        className="form-control"
                                                        value={data.helpline_number || ''}
                                                        onChange={(e) => patchRoot('helpline_number', e.target.value)}
                                                    />
                                                </Field>
                                            </FormStack>
                                        </Section>
                                        <Section title="Desktop layout" hint="Zone visibility and positions">
                                            <div className="hb-toggle-grid">
                                                <Field label="Categories" toggle>
                                                    <EnableToggle
                                                        checked={design.desktop?.show_categories !== false}
                                                        onChange={(v) => patchDesign('desktop.show_categories', v)}
                                                    />
                                                </Field>
                                                <Field label="Nav links" toggle>
                                                    <EnableToggle
                                                        checked={design.desktop?.show_nav !== false}
                                                        onChange={(v) => patchDesign('desktop.show_nav', v)}
                                                    />
                                                </Field>
                                                <Field label="Logo" toggle>
                                                    <EnableToggle
                                                        checked={design.desktop?.show_logo !== false}
                                                        onChange={(v) => patchDesign('desktop.show_logo', v)}
                                                    />
                                                </Field>
                                                <Field label="Utilities" toggle>
                                                    <EnableToggle
                                                        checked={design.desktop?.show_utilities !== false}
                                                        onChange={(v) => patchDesign('desktop.show_utilities', v)}
                                                    />
                                                </Field>
                                            </div>
                                            <FormStack>
                                                <Field label="Logo position">
                                                    <Select
                                                        value={
                                                            design.desktop?.logo_position ||
                                                            design.brand?.align ||
                                                            'center'
                                                        }
                                                        onChange={(v) => {
                                                            patchMany((d) => {
                                                                let next = setPath(d.design || {}, 'desktop.logo_position', v);
                                                                next = setPath(next, 'brand.align', v);
                                                                return { ...d, design: next };
                                                            });
                                                        }}
                                                        options={[
                                                            { value: 'left', label: 'Left' },
                                                            { value: 'center', label: 'Center' },
                                                            { value: 'right', label: 'Right' },
                                                        ]}
                                                    />
                                                </Field>
                                                <Field label="Categories position">
                                                    <Select
                                                        value={
                                                            design.desktop?.categories_position ||
                                                            design.mega?.trigger_position ||
                                                            'left'
                                                        }
                                                        onChange={(v) => {
                                                            patchMany((d) => {
                                                                let next = setPath(
                                                                    d.design || {},
                                                                    'desktop.categories_position',
                                                                    v
                                                                );
                                                                next = setPath(next, 'mega.trigger_position', v);
                                                                return { ...d, design: next };
                                                            });
                                                        }}
                                                        options={[
                                                            { value: 'left', label: 'Left' },
                                                            { value: 'right', label: 'Right' },
                                                        ]}
                                                    />
                                                </Field>
                                            </FormStack>
                                        </Section>
                                    </>
                                )}

                                {tab === 'announcement' && (
                                    <>
                                        <div className="hb-toggle-grid">
                                            <Field label="Enable announcement" toggle>
                                                <EnableToggle
                                                    checked={!!design.announcement?.enabled}
                                                    onChange={(v) => {
                                                        patchMany((d) => {
                                                            let next = setPath(d.design || {}, 'announcement.enabled', v);
                                                            next = setPath(next, 'sections.announcement', v);
                                                            return { ...d, design: next };
                                                        });
                                                    }}
                                                />
                                            </Field>
                                            <Field label="Autoplay" toggle>
                                                <EnableToggle
                                                    checked={!!design.announcement?.autoplay}
                                                    onChange={(v) => patchDesign('announcement.autoplay', v)}
                                                />
                                            </Field>
                                            <Field label="Dismissible" toggle>
                                                <EnableToggle
                                                    checked={design.announcement?.dismissible !== false}
                                                    onChange={(v) => patchDesign('announcement.dismissible', v)}
                                                />
                                            </Field>
                                        </div>
                                        <Field label="Announcement style" hint="Marquee = scrolling ticker like VIBES homepage">
                                            <Select
                                                value={design.announcement?.style || 'static'}
                                                onChange={(v) => patchDesign('announcement.style', v)}
                                                options={[
                                                    { value: 'static', label: 'Static / rotate' },
                                                    { value: 'marquee', label: 'Scrolling marquee' },
                                                ]}
                                            />
                                        </Field>
                                        <Field label="Background">
                                            <ColorInput value={design.announcement?.bg} onChange={(v) => patchDesign('announcement.bg', v)} />
                                        </Field>
                                        <Field label="Text color">
                                            <ColorInput value={design.announcement?.text} onChange={(v) => patchDesign('announcement.text', v)} />
                                        </Field>
                                        <Field label="Interval (ms)">
                                            <Num value={design.announcement?.interval} onChange={(v) => patchDesign('announcement.interval', v)} />
                                        </Field>
                                        {(design.announcement?.messages || []).map((m, idx) => (
                                            <div key={m.id || idx} className="hb-slide-card">
                                                <div className="hb-slide-head">
                                                    <strong>Message {idx + 1}</strong>
                                                    <button
                                                        type="button"
                                                        className="btn btn-soft-danger btn-sm"
                                                        onClick={() => {
                                                            const messages = [...(design.announcement?.messages || [])];
                                                            messages.splice(idx, 1);
                                                            patchDesign('announcement.messages', messages);
                                                        }}
                                                    >
                                                        Remove
                                                    </button>
                                                </div>
                                                <Field label="Text">
                                                    <input
                                                        className="form-control"
                                                        value={m.text || ''}
                                                        onChange={(e) => updateAnnouncementMessage(idx, { text: e.target.value })}
                                                    />
                                                </Field>
                                                <Field label="URL">
                                                    <input
                                                        className="form-control"
                                                        value={m.url || ''}
                                                        onChange={(e) => updateAnnouncementMessage(idx, { url: e.target.value })}
                                                    />
                                                </Field>
                                                <Field label="Enabled">
                                                    <Toggle
                                                        checked={m.enabled !== false}
                                                        onChange={(v) => updateAnnouncementMessage(idx, { enabled: v })}
                                                    />
                                                </Field>
                                            </div>
                                        ))}
                                        <button
                                            type="button"
                                            className="btn btn-soft-secondary btn-sm"
                                            onClick={() =>
                                                patchDesign('announcement.messages', [
                                                    ...(design.announcement?.messages || []),
                                                    { id: newId('a'), text: 'New announcement', url: '', enabled: true },
                                                ])
                                            }
                                        >
                                            Add message
                                        </button>
                                    </>
                                )}

                                {tab === 'logo' && (
                                    <>
                                        <Field label="Desktop logo" stacked>
                                            <MediaField
                                                value={design.brand?.logo != null ? String(design.brand.logo) : ''}
                                                url={data.header_logo_url || ''}
                                                onChange={(id, url) => {
                                                    patchMany((d) => ({
                                                        ...d,
                                                        header_logo: id || null,
                                                        header_logo_url: url || '',
                                                        design: setPath(d.design || {}, 'brand.logo', id || null),
                                                    }));
                                                }}
                                            />
                                        </Field>
                                        <Field label="Mobile logo" stacked>
                                            <MediaField
                                                value={design.brand?.logo_mobile != null ? String(design.brand.logo_mobile) : ''}
                                                url={data.header_logo_mobile_url || ''}
                                                onChange={(id, url) => {
                                                    patchMany((d) => ({
                                                        ...d,
                                                        header_logo_mobile_url: url || '',
                                                        design: setPath(d.design || {}, 'brand.logo_mobile', id || null),
                                                    }));
                                                }}
                                            />
                                        </Field>
                                        <Field label="Transparent-header logo" stacked>
                                            <MediaField
                                                value={
                                                    design.brand?.logo_transparent != null
                                                        ? String(design.brand.logo_transparent)
                                                        : ''
                                                }
                                                url={data.header_logo_transparent_url || ''}
                                                onChange={(id, url) => {
                                                    patchMany((d) => ({
                                                        ...d,
                                                        header_logo_transparent_url: url || '',
                                                        design: setPath(d.design || {}, 'brand.logo_transparent', id || null),
                                                    }));
                                                }}
                                            />
                                        </Field>
                                        <Field label="Logo width">
                                            <Num value={design.brand?.width} onChange={(v) => patchDesign('brand.width', v)} />
                                        </Field>
                                        <Field label="Logo align">
                                            <Select
                                                value={design.desktop?.logo_position || design.brand?.align || 'left'}
                                                onChange={(v) => {
                                                    patchMany((d) => {
                                                        let next = setPath(d.design || {}, 'brand.align', v);
                                                        next = setPath(next, 'desktop.logo_position', v);
                                                        return { ...d, design: next };
                                                    });
                                                }}
                                                options={[
                                                    { value: 'left', label: 'Left' },
                                                    { value: 'center', label: 'Center' },
                                                    { value: 'right', label: 'Right' },
                                                ]}
                                            />
                                        </Field>
                                        <Field label="Logo link">
                                            <input
                                                className="form-control"
                                                value={design.brand?.link || ''}
                                                onChange={(e) => patchDesign('brand.link', e.target.value)}
                                            />
                                        </Field>
                                    </>
                                )}

                                {tab === 'navigation' && (
                                    <>
                                        <Field label="Enable navigation" toggle>
                                            <EnableToggle
                                                checked={design.nav?.enabled !== false}
                                                onChange={(v) => patchDesign('nav.enabled', v)}
                                            />
                                        </Field>
                                        <Field label="Open mode">
                                            <Select
                                                value={design.nav?.open_mode || 'hover'}
                                                onChange={(v) => patchDesign('nav.open_mode', v)}
                                                options={[
                                                    { value: 'hover', label: 'Hover' },
                                                    { value: 'click', label: 'Click' },
                                                ]}
                                            />
                                        </Field>
                                        <Field label="Link color">
                                            <ColorInput value={design.nav?.color} onChange={(v) => patchDesign('nav.color', v)} />
                                        </Field>
                                        <Field label="Hover color">
                                            <ColorInput value={design.nav?.hover} onChange={(v) => patchDesign('nav.hover', v)} />
                                        </Field>
                                        {(design.nav?.items || []).map((item, idx) => (
                                            <div key={item.id || idx} className="hb-slide-card">
                                                <div className="hb-slide-head">
                                                    <strong>Item {idx + 1}</strong>
                                                    <button type="button" className="btn btn-soft-danger btn-sm" onClick={() => removeNav(idx)}>
                                                        Remove
                                                    </button>
                                                </div>
                                                <Field label="Label">
                                                    <input className="form-control" value={item.label || ''} onChange={(e) => updateNav(idx, 'label', e.target.value)} />
                                                </Field>
                                                <Field label="URL">
                                                    <input className="form-control" value={item.url || ''} onChange={(e) => updateNav(idx, 'url', e.target.value)} />
                                                </Field>
                                                <Field label="Enabled">
                                                    <Toggle checked={item.enabled !== false} onChange={(v) => updateNav(idx, 'enabled', v)} />
                                                </Field>
                                            </div>
                                        ))}
                                        <button type="button" className="btn btn-soft-secondary btn-sm" onClick={addNav}>
                                            Add nav item
                                        </button>
                                    </>
                                )}

                                {tab === 'mega' && (
                                    <>
                                        <Section title="Panel options" hint="What appears in the All Categories dropdown">
                                            <div className="hb-toggle-grid">
                                                <Field label="Enable mega" toggle>
                                                    <EnableToggle
                                                        checked={design.mega?.enabled !== false}
                                                        onChange={(v) => patchDesign('mega.enabled', v)}
                                                    />
                                                </Field>
                                                <Field label="Show images" toggle>
                                                    <EnableToggle
                                                        checked={design.mega?.show_images !== false}
                                                        onChange={(v) => patchDesign('mega.show_images', v)}
                                                    />
                                                </Field>
                                                <Field label="Show icons" toggle>
                                                    <EnableToggle
                                                        checked={design.mega?.show_icons !== false}
                                                        onChange={(v) => patchDesign('mega.show_icons', v)}
                                                    />
                                                </Field>
                                                <Field label="Show subcategories" toggle>
                                                    <EnableToggle
                                                        checked={design.mega?.show_subs !== false}
                                                        onChange={(v) => patchDesign('mega.show_subs', v)}
                                                    />
                                                </Field>
                                                <Field label="Show nav links" toggle>
                                                    <EnableToggle
                                                        checked={design.mega?.show_nav_links !== false}
                                                        onChange={(v) => patchDesign('mega.show_nav_links', v)}
                                                    />
                                                </Field>
                                                <Field label="Promo card" toggle>
                                                    <EnableToggle
                                                        checked={!!design.mega?.promo?.enabled}
                                                        onChange={(v) => patchDesign('mega.promo.enabled', v)}
                                                    />
                                                </Field>
                                            </div>
                                        </Section>
                                        <Section title="Behavior & categories" hint="Open mode, columns and category selection">
                                            <FormStack>
                                                <Field label="Open mode">
                                                    <Select
                                                        value={design.nav?.open_mode || 'hover'}
                                                        onChange={(v) => patchDesign('nav.open_mode', v)}
                                                        options={[
                                                            { value: 'hover', label: 'Open on hover' },
                                                            { value: 'click', label: 'Open on click' },
                                                        ]}
                                                    />
                                                </Field>
                                                <Field label="Columns">
                                                    <Num
                                                        value={design.mega?.columns ?? 4}
                                                        min={2}
                                                        max={6}
                                                        onChange={(v) => patchDesign('mega.columns', v || 4)}
                                                    />
                                                </Field>
                                                <Field
                                                    label="Categories"
                                                    stacked
                                                    hint="Leave empty to use featured categories"
                                                >
                                                    <div className="hb-cat-grid">
                                                        {(data.all_categories || data.categories || []).map((cat) => {
                                                            const selected = (data.header_selected_categories || [])
                                                                .map(Number)
                                                                .includes(Number(cat.id));
                                                            return (
                                                                <label
                                                                    key={cat.id}
                                                                    className={`hb-cat-chip${selected ? ' is-on' : ''}`}
                                                                >
                                                                    <input
                                                                        type="checkbox"
                                                                        checked={selected}
                                                                        onChange={() => toggleSelectedCategory(cat.id)}
                                                                    />
                                                                    <span>{cat.name}</span>
                                                                </label>
                                                            );
                                                        })}
                                                        {!(data.all_categories || data.categories || []).length ? (
                                                            <div className="staff-hint mb-0">No categories found.</div>
                                                        ) : null}
                                                    </div>
                                                </Field>
                                            </FormStack>
                                        </Section>
                                        <Section title="Promo card" hint="Optional side promo in the mega panel">
                                            <FormStack>
                                                <Field label="Promo image" stacked>
                                                    <MediaField
                                                        value={
                                                            design.mega?.promo?.image != null
                                                                ? String(design.mega.promo.image)
                                                                : ''
                                                        }
                                                        url={data.mega_promo_image_url || ''}
                                                        onChange={(id, url) => {
                                                            patchMany((d) => ({
                                                                ...d,
                                                                mega_promo_image_url: url || '',
                                                                design: setPath(
                                                                    d.design || {},
                                                                    'mega.promo.image',
                                                                    id || null
                                                                ),
                                                            }));
                                                        }}
                                                    />
                                                </Field>
                                                <Field label="Promo title">
                                                    <input
                                                        className="form-control"
                                                        value={design.mega?.promo?.title || ''}
                                                        onChange={(e) => patchDesign('mega.promo.title', e.target.value)}
                                                    />
                                                </Field>
                                                <Field label="Promo text">
                                                    <input
                                                        className="form-control"
                                                        value={design.mega?.promo?.text || ''}
                                                        onChange={(e) => patchDesign('mega.promo.text', e.target.value)}
                                                    />
                                                </Field>
                                                <Field label="Promo URL">
                                                    <input
                                                        className="form-control"
                                                        value={design.mega?.promo?.url || ''}
                                                        onChange={(e) => patchDesign('mega.promo.url', e.target.value)}
                                                    />
                                                </Field>
                                                <Field label="CTA label">
                                                    <input
                                                        className="form-control"
                                                        value={design.mega?.promo?.cta || ''}
                                                        onChange={(e) => patchDesign('mega.promo.cta', e.target.value)}
                                                    />
                                                </Field>
                                            </FormStack>
                                        </Section>
                                    </>
                                )}

                                {tab === 'utilities' && (
                                    <>
                                        <div className="hb-toggle-grid">
                                            {['search', 'account', 'wishlist', 'cart', 'language', 'currency'].map((key) => (
                                                <Field key={key} label={key.charAt(0).toUpperCase() + key.slice(1)} toggle>
                                                    <EnableToggle
                                                        checked={!!design.utilities?.[key]}
                                                        onChange={(v) => patchDesign(`utilities.${key}`, v)}
                                                    />
                                                </Field>
                                            ))}
                                        </div>
                                        <Field label="Search mode">
                                            <Select
                                                value={design.search?.mode || 'field'}
                                                onChange={(v) => patchDesign('search.mode', v)}
                                                options={[
                                                    { value: 'field', label: 'Search field' },
                                                    { value: 'icon', label: 'Icon only' },
                                                ]}
                                            />
                                        </Field>
                                        <Field label="Search placeholder">
                                            <input
                                                className="form-control"
                                                value={design.search?.placeholder || ''}
                                                onChange={(e) => patchDesign('search.placeholder', e.target.value)}
                                            />
                                        </Field>
                                        <Field label="Icon colors" hint="Mono = one header color · Colorful = per-icon colors">
                                            <Select
                                                value={design.utilities?.color_mode || 'mono'}
                                                onChange={(v) => patchDesign('utilities.color_mode', v)}
                                                options={[
                                                    { value: 'mono', label: 'Monochrome (match header)' },
                                                    { value: 'colorful', label: 'Colorful (per icon)' },
                                                ]}
                                            />
                                        </Field>
                                        <Field
                                            label="Icon style"
                                            hint="Unfilled = border only · Filled = border + color inside"
                                        >
                                            <Select
                                                value={design.utilities?.icon_style || 'outline'}
                                                onChange={(v) => patchDesign('utilities.icon_style', v)}
                                                options={[
                                                    { value: 'outline', label: 'Unfilled (border only)' },
                                                    { value: 'filled', label: 'Filled (border + inside color)' },
                                                ]}
                                            />
                                        </Field>
                                        <Field label="Button style">
                                            <Select
                                                value={design.utilities?.style || 'soft'}
                                                onChange={(v) => patchDesign('utilities.style', v)}
                                                options={[
                                                    { value: 'minimal', label: 'Minimal' },
                                                    { value: 'soft', label: 'Soft circle' },
                                                    { value: 'solid', label: 'Solid circle' },
                                                    { value: 'text', label: 'Text links (Sign in / Cart)' },
                                                ]}
                                            />
                                        </Field>
                                        <Field
                                            label="Sign in / Logout"
                                            hint="Choose text, icon, or both — scales with Icon size"
                                        >
                                            <Select
                                                value={design.utilities?.auth_display || 'text'}
                                                onChange={(v) => patchDesign('utilities.auth_display', v)}
                                                options={[
                                                    { value: 'text', label: 'Text only' },
                                                    { value: 'icon', label: 'Icon only' },
                                                    { value: 'both', label: 'Icon + text' },
                                                ]}
                                            />
                                        </Field>
                                        <Field
                                            label="Icon size"
                                            hint="Scales search / cart / All Categories / Sign in / Logout together"
                                        >
                                            <Num
                                                value={design.utilities?.icon_size ?? 20}
                                                min={14}
                                                max={40}
                                                onChange={(v) => patchDesign('utilities.icon_size', v)}
                                            />
                                        </Field>
                                        {(design.utilities?.color_mode || 'mono') === 'mono' ? (
                                            <>
                                                <Field label="Base icon color">
                                                    <ColorInput
                                                        value={design.utilities?.icon_color}
                                                        onChange={(v) => patchDesign('utilities.icon_color', v)}
                                                    />
                                                </Field>
                                                <Field label="Icon hover">
                                                    <ColorInput
                                                        value={design.utilities?.icon_hover}
                                                        onChange={(v) => patchDesign('utilities.icon_hover', v)}
                                                    />
                                                </Field>
                                            </>
                                        ) : (
                                            <>
                                                <Field label="Search color">
                                                    <ColorInput
                                                        value={design.utilities?.search_color || '#ffffff'}
                                                        onChange={(v) => patchDesign('utilities.search_color', v)}
                                                    />
                                                </Field>
                                                <Field label="Wishlist color">
                                                    <ColorInput
                                                        value={design.utilities?.wishlist_color || '#fb7185'}
                                                        onChange={(v) => patchDesign('utilities.wishlist_color', v)}
                                                    />
                                                </Field>
                                                <Field label="Cart color">
                                                    <ColorInput
                                                        value={design.utilities?.cart_color || '#6ee7b7'}
                                                        onChange={(v) => patchDesign('utilities.cart_color', v)}
                                                    />
                                                </Field>
                                                <Field label="Account color">
                                                    <ColorInput
                                                        value={design.utilities?.account_color || '#93c5fd'}
                                                        onChange={(v) => patchDesign('utilities.account_color', v)}
                                                    />
                                                </Field>
                                                <Field label="Logout color">
                                                    <ColorInput
                                                        value={design.utilities?.logout_color || design.utilities?.account_color || '#93c5fd'}
                                                        onChange={(v) => patchDesign('utilities.logout_color', v)}
                                                    />
                                                </Field>
                                            </>
                                        )}
                                        <Field label="Badge background" hint="Cart count pill (mono mode)">
                                            <ColorInput value={design.utilities?.badge_bg} onChange={(v) => patchDesign('utilities.badge_bg', v)} />
                                        </Field>
                                        <Field label="Badge text">
                                            <ColorInput value={design.utilities?.badge_text} onChange={(v) => patchDesign('utilities.badge_text', v)} />
                                        </Field>
                                    </>
                                )}

                                {tab === 'hero' && (
                                    <>
                                        <Field label="Enable hero">
                                            <Toggle
                                                checked={design.hero?.enabled !== false && design.sections?.hero !== false}
                                                onChange={(v) => {
                                                    patchMany((d) => {
                                                        let next = setPath(d.design || {}, 'hero.enabled', v);
                                                        next = setPath(next, 'sections.hero', v);
                                                        return { ...d, design: next };
                                                    });
                                                }}
                                            />
                                        </Field>
                                        <Field label="Hero layout">
                                            <Select
                                                value={design.hero?.layout || 'standard'}
                                                onChange={(v) => patchDesign('hero.layout', v)}
                                                options={[
                                                    { value: 'standard', label: 'Standard overlay' },
                                                    { value: 'studio', label: 'Studio (script title)' },
                                                ]}
                                            />
                                        </Field>
                                        <Field label="Desktop height">
                                            <Num value={design.hero?.height} onChange={(v) => patchDesign('hero.height', v)} />
                                        </Field>
                                        <Field label="Mobile height">
                                            <Num value={design.hero?.height_mobile} onChange={(v) => patchDesign('hero.height_mobile', v)} />
                                        </Field>
                                        <Field label="Split image side">
                                            <Select
                                                value={design.hero?.split_side || 'image_right'}
                                                onChange={(v) => patchDesign('hero.split_side', v)}
                                                options={[
                                                    { value: 'image_right', label: 'Image right / text left' },
                                                    { value: 'image_left', label: 'Image left / text right' },
                                                ]}
                                            />
                                        </Field>
                                        {(design.hero?.slides || []).map((slide, idx) => (
                                            <div key={slide.id || idx} className="hb-slide-card">
                                                <div className="hb-slide-head">
                                                    <strong>Slide {idx + 1}</strong>
                                                    <button type="button" className="btn btn-soft-danger btn-sm" onClick={() => removeSlide(idx)}>
                                                        Remove
                                                    </button>
                                                </div>
                                                <Field label="Enabled">
                                                    <Toggle checked={slide.enabled !== false} onChange={(v) => updateSlide(idx, 'enabled', v)} />
                                                </Field>
                                                <Field label="Title">
                                                    <input className="form-control" value={slide.title || ''} onChange={(e) => updateSlide(idx, 'title', e.target.value)} />
                                                </Field>
                                                <Field label="Title style">
                                                    <Select
                                                        value={slide.title_style || design.hero?.title_style || 'serif'}
                                                        onChange={(v) => updateSlide(idx, 'title_style', v)}
                                                        options={[
                                                            { value: 'serif', label: 'Editorial serif' },
                                                            { value: 'script', label: 'Script (Winter Collection)' },
                                                        ]}
                                                    />
                                                </Field>
                                                <Field label="Subtitle" hint="e.g. AVAILABLE ONLINE">
                                                    <input className="form-control" value={slide.subtitle || ''} onChange={(e) => updateSlide(idx, 'subtitle', e.target.value)} />
                                                </Field>
                                                <Field label="Description">
                                                    <textarea className="form-control" rows={3} value={slide.description || ''} onChange={(e) => updateSlide(idx, 'description', e.target.value)} />
                                                </Field>
                                                <Field label="Footer line" hint="e.g. Winter '26 – '27">
                                                    <input className="form-control" value={slide.footer_line || ''} onChange={(e) => updateSlide(idx, 'footer_line', e.target.value)} />
                                                </Field>
                                                <Field label="Media type">
                                                    <Select
                                                        value={slide.media_type || 'image'}
                                                        onChange={(v) => updateSlide(idx, 'media_type', v)}
                                                        options={[
                                                            { value: 'image', label: 'Image' },
                                                            { value: 'video', label: 'Video' },
                                                        ]}
                                                    />
                                                </Field>
                                                <Field label="Desktop image (~1920×900)" stacked>
                                                    <MediaField
                                                        value={slide.image != null && slide.image !== '' ? String(slide.image) : ''}
                                                        url={slide.image_url || ''}
                                                        onChange={(id, url) =>
                                                            updateSlide(idx, {
                                                                image: id || null,
                                                                image_url: url || '',
                                                                image_external: '',
                                                            })
                                                        }
                                                    />
                                                </Field>
                                                <Field label="Mobile image (~900×1200)" stacked>
                                                    <MediaField
                                                        value={
                                                            slide.image_mobile != null && slide.image_mobile !== ''
                                                                ? String(slide.image_mobile)
                                                                : ''
                                                        }
                                                        url={slide.image_mobile_url || ''}
                                                        onChange={(id, url) =>
                                                            updateSlide(idx, {
                                                                image_mobile: id || null,
                                                                image_mobile_url: url || '',
                                                                image_external_mobile: '',
                                                            })
                                                        }
                                                    />
                                                </Field>
                                                {(slide.media_type || 'image') === 'video' ? (
                                                    <>
                                                        <Field label="Hero video (mp4 / webm)" stacked hint="Used as the slide background. Image above becomes the poster fallback.">
                                                            <MediaField
                                                                accept="video/mp4,video/webm,video/*"
                                                                maxMb={50}
                                                                value={slide.video != null && slide.video !== '' ? String(slide.video) : ''}
                                                                url={slide.video_url || ''}
                                                                onChange={(id, url) =>
                                                                    updateSlide(idx, {
                                                                        video: id || null,
                                                                        video_url: url || '',
                                                                        video_external: '',
                                                                        media_type: 'video',
                                                                    })
                                                                }
                                                            />
                                                        </Field>
                                                        <Field label="Or video URL" hint="Direct .mp4 / .webm link">
                                                            <input
                                                                className="form-control"
                                                                value={slide.video_external || ''}
                                                                placeholder="https://…/clip.mp4"
                                                                onChange={(e) =>
                                                                    updateSlide(idx, {
                                                                        video_external: e.target.value,
                                                                        video: e.target.value ? null : slide.video,
                                                                        video_url: e.target.value || slide.video_url || '',
                                                                        media_type: 'video',
                                                                    })
                                                                }
                                                            />
                                                        </Field>
                                                    </>
                                                ) : null}
                                                <Field label="Image fit">
                                                    <Select
                                                        value={slide.image_fit || design.hero?.image_fit || 'cover'}
                                                        onChange={(v) => updateSlide(idx, 'image_fit', v)}
                                                        options={[
                                                            { value: 'cover', label: 'Cover (fill)' },
                                                            { value: 'contain', label: 'Contain (fit inside)' },
                                                        ]}
                                                    />
                                                </Field>
                                                <Field label="Text align">
                                                    <Select
                                                        value={slide.align || 'center'}
                                                        onChange={(v) => updateSlide(idx, 'align', v)}
                                                        options={[
                                                            { value: 'left', label: 'Left' },
                                                            { value: 'center', label: 'Center' },
                                                            { value: 'right', label: 'Right' },
                                                        ]}
                                                    />
                                                </Field>
                                                <Field label="Overlay opacity">
                                                    <Num value={slide.overlay_opacity} min={0} max={100} onChange={(v) => updateSlide(idx, 'overlay_opacity', v)} />
                                                </Field>
                                                <Field label="Background color">
                                                    <ColorInput value={slide.bg || '#111111'} onChange={(v) => updateSlide(idx, 'bg', v)} />
                                                </Field>
                                                <div className="hb-cta-block">
                                                    <div className="hb-cta-block-title">CTA 1 (primary)</div>
                                                    <FormStack>
                                                        <Field label="Label">
                                                            <input
                                                                className="form-control"
                                                                value={slide.cta1_text || ''}
                                                                onChange={(e) => updateSlide(idx, 'cta1_text', e.target.value)}
                                                            />
                                                        </Field>
                                                        <Field label="URL">
                                                            <input
                                                                className="form-control"
                                                                value={slide.cta1_url || ''}
                                                                onChange={(e) => updateSlide(idx, 'cta1_url', e.target.value)}
                                                            />
                                                        </Field>
                                                        <Field label="Look">
                                                            <Select
                                                                value={slide.cta1_style || 'solid'}
                                                                onChange={(v) => updateSlide(idx, 'cta1_style', v)}
                                                                options={[
                                                                    { value: 'solid', label: 'Solid fill' },
                                                                    { value: 'outline', label: 'Outline / ghost' },
                                                                    { value: 'soft', label: 'Soft glass' },
                                                                    { value: 'text', label: 'Text link' },
                                                                    { value: 'display', label: 'Fashion display (script + serif)' },
                                                                    { value: 'script', label: 'Script only (Great Vibes)' },
                                                                    { value: 'serif', label: 'Italic serif' },
                                                                ]}
                                                            />
                                                        </Field>
                                                        <Field label="Shape" hint="Off = text only · On = pill / rounded / square shell">
                                                            <Select
                                                                value={slide.cta1_shape || (['display', 'script', 'serif', 'text'].includes(slide.cta1_style) ? 'none' : 'pill')}
                                                                onChange={(v) => updateSlide(idx, 'cta1_shape', v)}
                                                                options={[
                                                                    { value: 'none', label: 'Off (no shape)' },
                                                                    { value: 'pill', label: 'Pill' },
                                                                    { value: 'rounded', label: 'Rounded' },
                                                                    { value: 'square', label: 'Square' },
                                                                ]}
                                                            />
                                                        </Field>
                                                        <Field label="Background">
                                                            <ColorInput
                                                                value={slide.cta1_bg || '#ffffff'}
                                                                onChange={(v) => updateSlide(idx, 'cta1_bg', v)}
                                                            />
                                                        </Field>
                                                        <Field label="Text color">
                                                            <ColorInput
                                                                value={slide.cta1_color || '#111111'}
                                                                onChange={(v) => updateSlide(idx, 'cta1_color', v)}
                                                            />
                                                        </Field>
                                                        <Field label="Border color">
                                                            <ColorInput
                                                                value={slide.cta1_border || '#ffffff'}
                                                                onChange={(v) => updateSlide(idx, 'cta1_border', v)}
                                                            />
                                                        </Field>
                                                        <Field label="Font" hint="Blank = Typography → CTA font">
                                                            <input
                                                                className="form-control"
                                                                value={slide.cta1_font || ''}
                                                                placeholder='e.g. "Public Sans", sans-serif'
                                                                onChange={(e) => updateSlide(idx, 'cta1_font', e.target.value)}
                                                            />
                                                        </Field>
                                                        <Field label="Font size">
                                                            <Num
                                                                value={slide.cta1_font_size || ''}
                                                                min={10}
                                                                max={72}
                                                                onChange={(v) => updateSlide(idx, 'cta1_font_size', v || 0)}
                                                            />
                                                        </Field>
                                                        <Field label="Font weight">
                                                            <Num
                                                                value={slide.cta1_font_weight || ''}
                                                                min={400}
                                                                max={800}
                                                                step={100}
                                                                onChange={(v) => updateSlide(idx, 'cta1_font_weight', v || 0)}
                                                            />
                                                        </Field>
                                                        <Field label="Letter spacing">
                                                            <input
                                                                className="form-control"
                                                                value={slide.cta1_letter_spacing || ''}
                                                                placeholder="0.11em"
                                                                onChange={(e) => updateSlide(idx, 'cta1_letter_spacing', e.target.value)}
                                                            />
                                                        </Field>
                                                    </FormStack>
                                                </div>
                                                <div className="hb-cta-block">
                                                    <div className="hb-cta-block-title">CTA 2 (secondary)</div>
                                                    <FormStack>
                                                        <Field label="Label">
                                                            <input
                                                                className="form-control"
                                                                value={slide.cta2_text || ''}
                                                                onChange={(e) => updateSlide(idx, 'cta2_text', e.target.value)}
                                                            />
                                                        </Field>
                                                        <Field label="URL">
                                                            <input
                                                                className="form-control"
                                                                value={slide.cta2_url || ''}
                                                                onChange={(e) => updateSlide(idx, 'cta2_url', e.target.value)}
                                                            />
                                                        </Field>
                                                        <Field label="Look">
                                                            <Select
                                                                value={slide.cta2_style || 'outline'}
                                                                onChange={(v) => updateSlide(idx, 'cta2_style', v)}
                                                                options={[
                                                                    { value: 'solid', label: 'Solid fill' },
                                                                    { value: 'outline', label: 'Outline / ghost' },
                                                                    { value: 'soft', label: 'Soft glass' },
                                                                    { value: 'text', label: 'Text link' },
                                                                    { value: 'display', label: 'Fashion display (script + serif)' },
                                                                    { value: 'script', label: 'Script only (Great Vibes)' },
                                                                    { value: 'serif', label: 'Italic serif' },
                                                                ]}
                                                            />
                                                        </Field>
                                                        <Field label="Shape" hint="Off = text only · On = pill / rounded / square shell">
                                                            <Select
                                                                value={slide.cta2_shape || (['display', 'script', 'serif', 'text'].includes(slide.cta2_style) ? 'none' : 'pill')}
                                                                onChange={(v) => updateSlide(idx, 'cta2_shape', v)}
                                                                options={[
                                                                    { value: 'none', label: 'Off (no shape)' },
                                                                    { value: 'pill', label: 'Pill' },
                                                                    { value: 'rounded', label: 'Rounded' },
                                                                    { value: 'square', label: 'Square' },
                                                                ]}
                                                            />
                                                        </Field>
                                                        <Field label="Background">
                                                            <ColorInput
                                                                value={slide.cta2_bg || 'transparent'}
                                                                onChange={(v) => updateSlide(idx, 'cta2_bg', v)}
                                                            />
                                                        </Field>
                                                        <Field label="Text color">
                                                            <ColorInput
                                                                value={slide.cta2_color || '#ffffff'}
                                                                onChange={(v) => updateSlide(idx, 'cta2_color', v)}
                                                            />
                                                        </Field>
                                                        <Field label="Border color">
                                                            <ColorInput
                                                                value={slide.cta2_border || '#ffffff'}
                                                                onChange={(v) => updateSlide(idx, 'cta2_border', v)}
                                                            />
                                                        </Field>
                                                        <Field label="Font" hint="Blank = Typography → CTA font">
                                                            <input
                                                                className="form-control"
                                                                value={slide.cta2_font || ''}
                                                                placeholder='e.g. "Public Sans", sans-serif'
                                                                onChange={(e) => updateSlide(idx, 'cta2_font', e.target.value)}
                                                            />
                                                        </Field>
                                                        <Field label="Font size">
                                                            <Num
                                                                value={slide.cta2_font_size || ''}
                                                                min={10}
                                                                max={72}
                                                                onChange={(v) => updateSlide(idx, 'cta2_font_size', v || 0)}
                                                            />
                                                        </Field>
                                                        <Field label="Font weight">
                                                            <Num
                                                                value={slide.cta2_font_weight || ''}
                                                                min={400}
                                                                max={800}
                                                                step={100}
                                                                onChange={(v) => updateSlide(idx, 'cta2_font_weight', v || 0)}
                                                            />
                                                        </Field>
                                                        <Field label="Letter spacing">
                                                            <input
                                                                className="form-control"
                                                                value={slide.cta2_letter_spacing || ''}
                                                                placeholder="0.11em"
                                                                onChange={(e) => updateSlide(idx, 'cta2_letter_spacing', e.target.value)}
                                                            />
                                                        </Field>
                                                    </FormStack>
                                                </div>
                                                <Field label="Entire slide clickable" toggle>
                                                    <EnableToggle checked={!!slide.clickable} onChange={(v) => updateSlide(idx, 'clickable', v)} />
                                                </Field>
                                                <Field label="Click URL">
                                                    <input className="form-control" value={slide.click_url || ''} onChange={(e) => updateSlide(idx, 'click_url', e.target.value)} />
                                                </Field>
                                            </div>
                                        ))}
                                        <button type="button" className="btn btn-soft-secondary btn-sm" onClick={addSlide}>
                                            Add slide
                                        </button>
                                    </>
                                )}

                                {tab === 'slider' && (
                                    <>
                                        <Field label="Autoplay">
                                            <Toggle checked={!!design.hero?.autoplay} onChange={(v) => patchDesign('hero.autoplay', v)} />
                                        </Field>
                                        <Field label="Interval (ms)">
                                            <Num value={design.hero?.interval} onChange={(v) => patchDesign('hero.interval', v)} />
                                        </Field>
                                        <Field label="Transition">
                                            <Select
                                                value={design.hero?.transition || 'fade'}
                                                onChange={(v) => patchDesign('hero.transition', v)}
                                                options={[
                                                    { value: 'fade', label: 'Fade' },
                                                    { value: 'slide', label: 'Slide' },
                                                ]}
                                            />
                                        </Field>
                                        <Field label="Pause on hover">
                                            <Toggle checked={design.hero?.pause_on_hover !== false} onChange={(v) => patchDesign('hero.pause_on_hover', v)} />
                                        </Field>
                                        <Field label="Show arrows">
                                            <Toggle checked={design.hero?.show_arrows !== false} onChange={(v) => patchDesign('hero.show_arrows', v)} />
                                        </Field>
                                        <Field label="Show dots">
                                            <Toggle checked={design.hero?.show_dots !== false} onChange={(v) => patchDesign('hero.show_dots', v)} />
                                        </Field>
                                        <Field label="Loop">
                                            <Toggle checked={design.hero?.loop !== false} onChange={(v) => patchDesign('hero.loop', v)} />
                                        </Field>
                                    </>
                                )}

                                {tab === 'type' && (
                                    <FormStack>
                                        <Field label="Heading font">
                                            <input
                                                className="form-control"
                                                value={design.typography?.heading_font || ''}
                                                onChange={(e) => patchDesign('typography.heading_font', e.target.value)}
                                            />
                                        </Field>
                                        <Field label="Body font">
                                            <input
                                                className="form-control"
                                                value={design.typography?.body_font || ''}
                                                onChange={(e) => patchDesign('typography.body_font', e.target.value)}
                                            />
                                        </Field>
                                        <Field label="Nav font">
                                            <input
                                                className="form-control"
                                                value={design.typography?.nav_font || ''}
                                                onChange={(e) => patchDesign('typography.nav_font', e.target.value)}
                                            />
                                        </Field>
                                        <Field label="CTA font" hint="Default for Shop / New Arrivals buttons">
                                            <input
                                                className="form-control"
                                                value={design.typography?.cta_font || ''}
                                                onChange={(e) => patchDesign('typography.cta_font', e.target.value)}
                                            />
                                        </Field>
                                        <Field label="CTA font size">
                                            <Num
                                                value={design.typography?.cta_font_size ?? 11}
                                                min={10}
                                                max={22}
                                                onChange={(v) => patchDesign('typography.cta_font_size', v)}
                                            />
                                        </Field>
                                        <Field label="CTA font weight">
                                            <Num
                                                value={design.typography?.cta_font_weight ?? 700}
                                                min={400}
                                                max={800}
                                                step={100}
                                                onChange={(v) => patchDesign('typography.cta_font_weight', v)}
                                            />
                                        </Field>
                                        <Field label="CTA letter spacing">
                                            <input
                                                className="form-control"
                                                value={design.typography?.cta_letter_spacing || '0.11em'}
                                                onChange={(e) => patchDesign('typography.cta_letter_spacing', e.target.value)}
                                            />
                                        </Field>
                                        <Field label="CTA text transform">
                                            <Select
                                                value={design.typography?.cta_text_transform || 'uppercase'}
                                                onChange={(v) => patchDesign('typography.cta_text_transform', v)}
                                                options={[
                                                    { value: 'uppercase', label: 'Uppercase' },
                                                    { value: 'none', label: 'None' },
                                                    { value: 'capitalize', label: 'Capitalize' },
                                                ]}
                                            />
                                        </Field>
                                        <Field label="Hero heading size">
                                            <Num
                                                value={design.typography?.hero_heading_size}
                                                onChange={(v) => patchDesign('typography.hero_heading_size', v)}
                                            />
                                        </Field>
                                        <Field label="Hero heading size (mobile)">
                                            <Num
                                                value={design.typography?.hero_heading_size_mobile}
                                                onChange={(v) => patchDesign('typography.hero_heading_size_mobile', v)}
                                            />
                                        </Field>
                                        <Field label="Accent color">
                                            <ColorInput
                                                value={design.colors?.accent}
                                                onChange={(v) => patchDesign('colors.accent', v)}
                                            />
                                        </Field>
                                    </FormStack>
                                )}

                                {tab === 'responsive' && (
                                    <>
                                        <Field label="Mobile drawer">
                                            <Toggle
                                                checked={design.responsive?.mobile_drawer !== false}
                                                onChange={(v) => patchDesign('responsive.mobile_drawer', v)}
                                            />
                                        </Field>
                                        <Field label="Hide search field on mobile">
                                            <Toggle
                                                checked={!!design.responsive?.hide_search_field_mobile}
                                                onChange={(v) => patchDesign('responsive.hide_search_field_mobile', v)}
                                            />
                                        </Field>
                                        <Field label="Compact utilities" hint="Icon-only denser bar on tablet/mobile">
                                            <Toggle
                                                checked={design.responsive?.compact_utilities !== false}
                                                onChange={(v) => patchDesign('responsive.compact_utilities', v)}
                                            />
                                        </Field>
                                        {['desktop', 'tablet', 'mobile'].map((view) => (
                                            <Section
                                                key={view}
                                                title={`${view.charAt(0).toUpperCase() + view.slice(1)} icons`}
                                                hint={
                                                    view === 'desktop'
                                                        ? 'Screenshot icons: search / EN / AUD / wishlist / cart / account'
                                                        : view === 'tablet'
                                                          ? 'Tablet preview / ≤991px'
                                                          : 'Mobile preview / ≤575px'
                                                }
                                            >
                                                <div className="hb-toggle-grid">
                                                    {['search', 'language', 'currency', 'wishlist', 'cart', 'account', 'auth_text'].map((key) => (
                                                        <Field
                                                            key={`${view}-${key}`}
                                                            label={
                                                                key === 'auth_text'
                                                                    ? 'Sign in text'
                                                                    : key === 'language'
                                                                      ? 'Language (EN)'
                                                                      : key === 'currency'
                                                                        ? 'Currency (AUD)'
                                                                        : key.charAt(0).toUpperCase() + key.slice(1)
                                                            }
                                                            toggle
                                                        >
                                                            <EnableToggle
                                                                checked={
                                                                    key === 'auth_text'
                                                                        ? view === 'desktop'
                                                                            ? design.responsive?.[view]?.auth_text !== false
                                                                            : !!design.responsive?.[view]?.auth_text
                                                                        : design.responsive?.[view]?.[key] !== false
                                                                }
                                                                onChange={(v) => patchDesign(`responsive.${view}.${key}`, v)}
                                                            />
                                                        </Field>
                                                    ))}
                                                </div>
                                            </Section>
                                        ))}
                                    </>
                                )}
                            </div>
                            <div className="appear-save">
                                <button type="button" className="btn btn-primary rounded-2 px-4" disabled={saving} onClick={save}>
                                    {saving ? 'Saving…' : 'Save changes'}
                                </button>
                            </div>
                        </Panel>
                    </div>

                    <aside className="fb-preview-rail" aria-label="Live header preview">
                        <div className="fb-preview-rail-head">
                            <div>
                                <div className="fb-preview-rail-title">Live preview</div>
                                <div className="fb-preview-rail-sub">{design.preset || 'classic'} · click to expand</div>
                            </div>
                            <div className="fb-device" role="group" aria-label="Preview device">
                                {['desktop', 'tablet', 'mobile'].map((d) => (
                                    <button
                                        key={d}
                                        type="button"
                                        className={`fb-device-btn${device === d ? ' is-active' : ''}`}
                                        onClick={() => setDevice(d)}
                                    >
                                        {d}
                                    </button>
                                ))}
                            </div>
                        </div>
                        <div className={`fb-preview-rail-body is-${device}`}>
                            <div className={`fb-device-stage is-${device}`}>
                                <div
                                    className={`fb-preview-frame is-${device} is-clickable`}
                                    role="button"
                                    tabIndex={0}
                                    onClick={() => setPreviewExpanded(true)}
                                    onKeyDown={(e) => {
                                        if (e.key === 'Enter' || e.key === ' ') {
                                            e.preventDefault();
                                            setPreviewExpanded(true);
                                        }
                                    }}
                                    aria-label="Expand preview"
                                >
                                    {device !== 'desktop' ? <div className="fb-device-notch" aria-hidden="true" /> : null}
                                    <div className="fb-preview-screen" style={{ background: '#fff' }}>
                                        {previewData ? (
                                            <StorefrontHeader data={previewData} preview previewDevice={device} />
                                        ) : null}
                                    </div>
                                    <span className="fb-preview-expand-hint">Click to expand</span>
                                </div>
                                <div className="fb-device-caption">Click preview to expand · real storefront header</div>
                            </div>
                        </div>
                    </aside>

                    {previewExpanded ? (
                        <div
                            className="fb-preview-expand"
                            role="dialog"
                            aria-modal="true"
                            aria-label="Expanded header preview"
                            onClick={() => setPreviewExpanded(false)}
                            onKeyDown={(e) => {
                                if (e.key === 'Escape') setPreviewExpanded(false);
                            }}
                        >
                            <div
                                className="fb-preview-expand-card"
                                onClick={(e) => e.stopPropagation()}
                            >
                                <div className="fb-preview-expand-head">
                                    <div>
                                        <div className="fb-preview-rail-title">Expanded preview</div>
                                        <div className="fb-preview-rail-sub">
                                            {design.preset || 'classic'} · {device}
                                        </div>
                                    </div>
                                    <div className="fb-preview-expand-actions">
                                        <div className="fb-device" role="group" aria-label="Preview device">
                                            {['desktop', 'tablet', 'mobile'].map((d) => (
                                                <button
                                                    key={d}
                                                    type="button"
                                                    className={`fb-device-btn${device === d ? ' is-active' : ''}`}
                                                    onClick={() => setDevice(d)}
                                                >
                                                    {d}
                                                </button>
                                            ))}
                                        </div>
                                        <button
                                            type="button"
                                            className="fb-preview-expand-close"
                                            onClick={() => setPreviewExpanded(false)}
                                        >
                                            Close
                                        </button>
                                    </div>
                                </div>
                                <div className={`fb-preview-expand-body is-${device}`}>
                                    <div className={`fb-preview-frame is-${device} is-expanded`}>
                                        {device !== 'desktop' ? <div className="fb-device-notch" aria-hidden="true" /> : null}
                                        <div className="fb-preview-screen" style={{ background: '#fff' }}>
                                            {previewData ? (
                                                <StorefrontHeader data={previewData} preview previewDevice={device} />
                                            ) : null}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    ) : null}
                </div>
            </div>
        </div>
    );
}

export default WebsiteHeaderPage;
