import React, { useCallback, useEffect, useMemo, useState } from 'react';
import { adminApi } from '../../../api/client';
import MediaField from '../../../components/MediaField';
import PageHeader from '../../../components/PageHeader';
import LuxuryFooter from '../../../components/storefront/LuxuryFooter';
import { PageLoader } from '../../../components/ui';
import { notify } from '../../../ui/notify';
import { Panel, SearchableSelect, Toggle } from '../setup/SetupShared';

const NAV = [
    { id: 'images', label: 'Images', hint: 'Logo, blend photo, payment' },
    { id: 'brand', label: 'Brand & content', hint: 'Title, tagline, description' },
    { id: 'nav', label: 'Navigation', hint: 'Link columns' },
    { id: 'newsletter', label: 'Newsletter', hint: 'Subscribe form copy' },
    { id: 'contact', label: 'Contact & social', hint: 'Links & contacts' },
    { id: 'background', label: 'Background', hint: 'Color, blend, overlay' },
    { id: 'type', label: 'Typography & colors', hint: 'Fonts & palette' },
    { id: 'seo', label: 'SEO meta', hint: 'Title, description, OG image' },
    { id: 'bottom', label: 'Footer bottom', hint: 'Copyright & payment' },
    { id: 'design', label: 'Layout', hint: 'Width, sections, preset' },
];

const PRESETS = [
    { value: 'luxury_editorial', label: 'Luxury Editorial' },
    { value: 'premium_minimal', label: 'Premium Minimal' },
    { value: 'modern_light', label: 'Modern Light' },
    { value: 'modern_gradient', label: 'Modern Gradient' },
];

const SOCIAL_FIELDS = [
    ['facebook_link', 'Facebook'],
    ['instagram_link', 'Instagram'],
    ['tiktok_link', 'TikTok'],
    ['twitter_link', 'Twitter / X'],
    ['youtube_link', 'YouTube'],
    ['linkedin_link', 'LinkedIn'],
    ['pinterest_link', 'Pinterest'],
    ['whatsapp_link', 'WhatsApp'],
];

function Field({ label, hint, children, stacked = false }) {
    return (
        <div className={`appear-row${stacked ? ' is-stacked' : ''}`}>
            <div className="appear-label">
                <div className="appear-label-title">{label}</div>
                {hint ? <div className="appear-label-hint">{hint}</div> : null}
            </div>
            <div className="appear-control">{children}</div>
        </div>
    );
}

function ImageCard({ title, hint, value, url, onChange, recommended, wide = false }) {
    return (
        <div className={`fb-image-card${wide ? ' is-wide' : ''}`}>
            <div className="fb-image-card-head">
                <div>
                    <div className="fb-image-card-title">{title}</div>
                    {hint ? <div className="fb-image-card-hint">{hint}</div> : null}
                </div>
                {recommended ? <span className="fb-image-card-badge">{recommended}</span> : null}
            </div>
            <MediaField value={value} url={url} onChange={onChange} />
        </div>
    );
}

function ColorInput({ value, onChange }) {
    return (
        <div className="appear-color-row">
            <input
                type="color"
                className="appear-color-swatch"
                value={/^#[0-9a-fA-F]{6}$/.test(String(value || '')) ? value : '#000000'}
                onChange={(e) => onChange(e.target.value)}
            />
            <input className="form-control cfg-input is-mono" value={value ?? ''} onChange={(e) => onChange(e.target.value)} />
        </div>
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
            value={value ?? ''}
            onChange={(e) => onChange(e.target.value === '' ? '' : Number(e.target.value))}
        />
    );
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

export function WebsiteFooterPage() {
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [tab, setTab] = useState('images');
    const [device, setDevice] = useState('desktop');
    const [lang, setLang] = useState('en');
    const [defaultLang, setDefaultLang] = useState('en');
    const [languages, setLanguages] = useState([]);
    const [data, setData] = useState(null);

    const load = useCallback(async (code) => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.websiteFooter({ lang: code });
            const d = res?.data || {};
            setLang(d.lang || code || 'en');
            setDefaultLang(d.default_language || 'en');
            setLanguages(d.languages || []);
            setData(d);
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        load();
    }, [load]);

    const design = data?.design || {};
    const content = data?.content || {};

    const patchDesign = (path, value) => setData((d) => ({ ...d, design: setPath(d.design || {}, path, value) }));
    const patchContent = (path, value) => setData((d) => ({ ...d, content: setPath(d.content || {}, path, value) }));
    const patchRoot = (key, value) => setData((d) => ({ ...d, [key]: value }));

    const previewData = useMemo(() => (data ? { ...data } : null), [data]);

    const save = async () => {
        if (!data) return;
        setSaving(true);
        try {
            const payload = {
                lang,
                design: { ...data.design },
                content: data.content,
                footer_logo: data.footer_logo,
                footer_title: data.footer_title,
                footer_description: data.footer_description || content.tagline,
                about_us_description: data.about_us_description || content.brand_description,
                contact_address: data.contact_address,
                contact_phone: data.contact_phone,
                contact_email: data.contact_email,
                show_social_links: data.show_social_links,
                facebook_link: data.facebook_link,
                twitter_link: data.twitter_link,
                instagram_link: data.instagram_link,
                youtube_link: data.youtube_link,
                linkedin_link: data.linkedin_link,
                tiktok_link: data.tiktok_link,
                pinterest_link: data.pinterest_link,
                whatsapp_link: data.whatsapp_link,
                play_store_link: data.play_store_link,
                app_store_link: data.app_store_link,
                frontend_copyright_text: data.frontend_copyright_text,
                payment_method_images: data.payment_method_images,
                meta_title: data.meta_title,
                meta_description: data.meta_description,
                meta_keywords: data.meta_keywords,
                meta_image: data.meta_image,
            };
            if (payload.design?.background) {
                payload.design.background.image = data.background_image || payload.design.background.image || null;
                payload.design.background.image_mobile =
                    data.background_image_mobile || payload.design.background.image_mobile || null;
            }
            const { data: res } = await adminApi.websiteFooterUpdate(payload);
            setData(res?.data || data);
            notify.success(res?.message || 'Footer saved.');
        } catch (e) {
            notify.error(e);
        } finally {
            setSaving(false);
        }
    };

    const applyPreset = async (preset) => {
        if (!data) return;
        setSaving(true);
        try {
            const { data: res } = await adminApi.websiteFooterUpdate({
                lang,
                design: { apply_preset: preset },
                content: data.content,
            });
            setData(res?.data || data);
            notify.success('Preset applied. Content kept.');
        } catch (e) {
            notify.error(e);
        } finally {
            setSaving(false);
        }
    };

    const updateColumn = (idx, patch) => {
        const cols = [...(content.nav_columns || [])];
        cols[idx] = { ...cols[idx], ...patch };
        patchContent('nav_columns', cols);
    };

    const updateLink = (ci, li, patch) => {
        const cols = [...(content.nav_columns || [])];
        const links = [...(cols[ci].links || [])];
        links[li] = { ...links[li], ...patch };
        cols[ci] = { ...cols[ci], links };
        patchContent('nav_columns', cols);
    };

    const moveLink = (ci, li, dir) => {
        const cols = [...(content.nav_columns || [])];
        const links = [...(cols[ci].links || [])];
        const ni = li + dir;
        if (ni < 0 || ni >= links.length) return;
        [links[li], links[ni]] = [links[ni], links[li]];
        cols[ci] = { ...cols[ci], links };
        patchContent('nav_columns', cols);
    };

    const moveColumn = (idx, dir) => {
        const cols = [...(content.nav_columns || [])];
        const ni = idx + dir;
        if (ni < 0 || ni >= cols.length) return;
        [cols[idx], cols[ni]] = [cols[ni], cols[idx]];
        patchContent('nav_columns', cols);
    };

    if (loading || !data) return <PageLoader label="Loading footer builder…" />;

    const activeNav = NAV.find((n) => n.id === tab) || NAV[0];

    return (
        <div className="staff-page appear-page fb-page">
            <PageHeader
                kicker="Website"
                title="Footer settings"
                description="Edit sections on the left. Live preview stays pinned on the right."
                crumbs={[
                    { label: 'Dashboard', to: '/admin' },
                    { label: 'Website' },
                    { label: 'Footer' },
                ]}
            />

            <div className="fb-workspace">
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
                        <button type="button" className="btn btn-primary rounded-2 px-4" disabled={saving} onClick={save}>
                            {saving ? 'Saving…' : 'Save footer'}
                        </button>
                    </div>
                </div>

                <div className="fb-layout fb-layout-v3">
                    <nav className="fb-nav" aria-label="Footer settings sections">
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
                            <div className="appear-body fb-panel-body">
                            {tab === 'images' && (
                                <>
                                    <div className="fb-image-grid">
                                        <ImageCard
                                            title="Footer logo"
                                            hint="Shown in brand area when logo mode is on."
                                            recommended="~275×44"
                                            value={data.footer_logo != null ? String(data.footer_logo) : ''}
                                            url={data.footer_logo_url || ''}
                                            onChange={(id, url) =>
                                                setData((d) => ({ ...d, footer_logo: id, footer_logo_url: url }))
                                            }
                                        />
                                        <ImageCard
                                            title="Blend background image"
                                            hint="Left editorial photo that fades into black."
                                            recommended="1600×1200+"
                                            wide
                                            value={data.background_image != null ? String(data.background_image) : ''}
                                            url={data.background_image_url || ''}
                                            onChange={(id, url) =>
                                                setData((d) => ({
                                                    ...d,
                                                    background_image: id,
                                                    background_image_url: url,
                                                    design: setPath(d.design || {}, 'background.image', id || null),
                                                }))
                                            }
                                        />
                                        <ImageCard
                                            title="Mobile blend image"
                                            hint="Optional alternate crop for small screens."
                                            recommended="900×1200"
                                            value={
                                                data.background_image_mobile != null
                                                    ? String(data.background_image_mobile)
                                                    : ''
                                            }
                                            url={data.background_image_mobile_url || ''}
                                            onChange={(id, url) =>
                                                setData((d) => ({
                                                    ...d,
                                                    background_image_mobile: id,
                                                    background_image_mobile_url: url,
                                                    design: setPath(d.design || {}, 'background.image_mobile', id || null),
                                                }))
                                            }
                                        />
                                        <ImageCard
                                            title="Payment methods image"
                                            hint="Shown in the footer bottom bar."
                                            recommended="~400×40"
                                            value={
                                                data.payment_method_images != null
                                                    ? String(data.payment_method_images)
                                                    : ''
                                            }
                                            url={data.payment_method_images_url || ''}
                                            onChange={(id, url) =>
                                                setData((d) => ({
                                                    ...d,
                                                    payment_method_images: id,
                                                    payment_method_images_url: url,
                                                    payment_method_images_urls: url ? [url] : [],
                                                }))
                                            }
                                        />
                                    </div>
                                    <Field label="Logo width (px)">
                                        <Num value={design.brand?.logo_width} onChange={(v) => patchDesign('brand.logo_width', v)} />
                                    </Field>
                                </>
                            )}

                            {tab === 'brand' && (
                                <>
                                    <Field label="Enable brand block">
                                        <Toggle
                                            checked={design.brand?.enabled !== false}
                                            onChange={(v) => patchDesign('brand.enabled', v)}
                                        />
                                    </Field>
                                    <Field label="Brand mode">
                                        <Select
                                            value={design.brand?.mode || 'auto'}
                                            onChange={(v) => patchDesign('brand.mode', v)}
                                            options={[
                                                { value: 'auto', label: 'Auto (logo if available)' },
                                                { value: 'logo', label: 'Logo' },
                                                { value: 'text', label: 'Text brand' },
                                            ]}
                                        />
                                    </Field>
                                    <Field label="Brand title">
                                        <input
                                            className="form-control"
                                            value={content.brand_title || ''}
                                            onChange={(e) => patchContent('brand_title', e.target.value)}
                                            placeholder={data.website_name || 'Brand'}
                                        />
                                    </Field>
                                    <Field label="Footer title (legacy)" hint="Kept for compatibility">
                                        <input
                                            className="form-control"
                                            value={data.footer_title || ''}
                                            onChange={(e) => patchRoot('footer_title', e.target.value)}
                                        />
                                    </Field>
                                    <Field label="Tagline" hint="Multilingual">
                                        <input
                                            className="form-control"
                                            value={content.tagline || ''}
                                            onChange={(e) => patchContent('tagline', e.target.value)}
                                        />
                                    </Field>
                                    <Field label="Brand / about description" hint="Multilingual">
                                        <textarea
                                            className="form-control"
                                            rows={4}
                                            value={content.brand_description || ''}
                                            onChange={(e) => patchContent('brand_description', e.target.value)}
                                        />
                                    </Field>
                                    <Field label="Footer description (legacy)">
                                        <textarea
                                            className="form-control"
                                            rows={3}
                                            value={data.footer_description || ''}
                                            onChange={(e) => patchRoot('footer_description', e.target.value)}
                                        />
                                    </Field>
                                </>
                            )}

                            {tab === 'nav' && (
                                <>
                                    {(content.nav_columns || []).map((col, ci) => (
                                        <div key={col.id || ci} className="fb-widget-card">
                                            <div className="fb-widget-head">
                                                <Toggle
                                                    compact
                                                    checked={col.enabled !== false}
                                                    onChange={(v) => updateColumn(ci, { enabled: v })}
                                                />
                                                <input
                                                    className="form-control"
                                                    value={col.title || ''}
                                                    onChange={(e) => updateColumn(ci, { title: e.target.value })}
                                                    placeholder="Column title"
                                                />
                                                <button type="button" className="btn btn-sm btn-soft-secondary" onClick={() => moveColumn(ci, -1)}>
                                                    ↑
                                                </button>
                                                <button type="button" className="btn btn-sm btn-soft-secondary" onClick={() => moveColumn(ci, 1)}>
                                                    ↓
                                                </button>
                                                <button
                                                    type="button"
                                                    className="btn btn-sm btn-soft-danger"
                                                    onClick={() =>
                                                        patchContent(
                                                            'nav_columns',
                                                            (content.nav_columns || []).filter((_, i) => i !== ci)
                                                        )
                                                    }
                                                >
                                                    ×
                                                </button>
                                            </div>
                                            {(col.links || []).map((link, li) => (
                                                <div key={li} className="fb-link-row">
                                                    <input
                                                        className="form-control"
                                                        placeholder="Label"
                                                        value={link.label || ''}
                                                        onChange={(e) => updateLink(ci, li, { label: e.target.value })}
                                                    />
                                                    <input
                                                        className="form-control"
                                                        placeholder="/path or https://"
                                                        value={link.url || ''}
                                                        onChange={(e) => updateLink(ci, li, { url: e.target.value })}
                                                    />
                                                    <label className="fb-check">
                                                        <input
                                                            type="checkbox"
                                                            checked={!!link.new_tab}
                                                            onChange={(e) => updateLink(ci, li, { new_tab: e.target.checked })}
                                                        />
                                                        New
                                                    </label>
                                                    <button type="button" className="btn btn-sm btn-soft-secondary" onClick={() => moveLink(ci, li, -1)}>
                                                        ↑
                                                    </button>
                                                    <button type="button" className="btn btn-sm btn-soft-secondary" onClick={() => moveLink(ci, li, 1)}>
                                                        ↓
                                                    </button>
                                                    <button
                                                        type="button"
                                                        className="btn btn-sm btn-soft-danger"
                                                        onClick={() => {
                                                            const cols = [...(content.nav_columns || [])];
                                                            cols[ci] = {
                                                                ...cols[ci],
                                                                links: (cols[ci].links || []).filter((_, i) => i !== li),
                                                            };
                                                            patchContent('nav_columns', cols);
                                                        }}
                                                    >
                                                        ×
                                                    </button>
                                                </div>
                                            ))}
                                            <button
                                                type="button"
                                                className="btn btn-soft-secondary btn-sm"
                                                onClick={() =>
                                                    updateColumn(ci, {
                                                        links: [...(col.links || []), { label: '', url: '', new_tab: false }],
                                                    })
                                                }
                                            >
                                                Add link
                                            </button>
                                        </div>
                                    ))}
                                    <button
                                        type="button"
                                        className="btn btn-soft-primary btn-sm"
                                        onClick={() =>
                                            patchContent('nav_columns', [
                                                ...(content.nav_columns || []),
                                                {
                                                    id: `col_${Date.now()}`,
                                                    enabled: true,
                                                    title: 'New column',
                                                    links: [{ label: 'Link', url: '/', new_tab: false }],
                                                },
                                            ])
                                        }
                                    >
                                        Add navigation column
                                    </button>
                                </>
                            )}

                            {tab === 'newsletter' && (
                                <>
                                    <Field label="Enable newsletter">
                                        <Toggle
                                            checked={design.newsletter?.enabled !== false}
                                            onChange={(v) => patchDesign('newsletter.enabled', v)}
                                        />
                                    </Field>
                                    <Field label="Heading">
                                        <input
                                            className="form-control"
                                            value={content.newsletter_heading || ''}
                                            onChange={(e) => patchContent('newsletter_heading', e.target.value)}
                                        />
                                    </Field>
                                    <Field label="Description">
                                        <textarea
                                            className="form-control"
                                            rows={3}
                                            value={content.newsletter_description || ''}
                                            onChange={(e) => patchContent('newsletter_description', e.target.value)}
                                        />
                                    </Field>
                                    <Field label="Placeholder">
                                        <input
                                            className="form-control"
                                            value={content.newsletter_placeholder || ''}
                                            onChange={(e) => patchContent('newsletter_placeholder', e.target.value)}
                                        />
                                    </Field>
                                    <Field label="Button label">
                                        <input
                                            className="form-control"
                                            value={content.newsletter_button || ''}
                                            onChange={(e) => patchContent('newsletter_button', e.target.value)}
                                        />
                                    </Field>
                                    <Field label="Success message">
                                        <input
                                            className="form-control"
                                            value={content.newsletter_success || ''}
                                            onChange={(e) => patchContent('newsletter_success', e.target.value)}
                                        />
                                    </Field>
                                    <Field label="Error message">
                                        <input
                                            className="form-control"
                                            value={content.newsletter_error || ''}
                                            onChange={(e) => patchContent('newsletter_error', e.target.value)}
                                        />
                                    </Field>
                                </>
                            )}

                            {tab === 'contact' && (
                                <>
                                    <Field label="Enable social links">
                                        <Toggle
                                            checked={!!data.show_social_links}
                                            onChange={(v) => {
                                                patchRoot('show_social_links', v);
                                                patchDesign('social.enabled', v);
                                                patchDesign('sections.social', v);
                                            }}
                                        />
                                    </Field>
                                    <Field label="Show social section">
                                        <Toggle
                                            checked={design.sections?.social !== false}
                                            onChange={(v) => patchDesign('sections.social', v)}
                                        />
                                    </Field>
                                    <Field
                                        label="Icon colors"
                                        hint="Official = real Facebook blue, Instagram gradient, etc."
                                    >
                                        <Select
                                            value={design.social?.color_mode || 'mono'}
                                            onChange={(v) => {
                                                patchDesign('social.color_mode', v);
                                                if (v === 'brand' && !(design.social?.size > 22)) {
                                                    patchDesign('social.size', 28);
                                                }
                                            }}
                                            options={[
                                                { value: 'mono', label: 'Monochrome (white on dark)' },
                                                { value: 'brand', label: 'Official brand colors (real logos)' },
                                            ]}
                                        />
                                    </Field>
                                    <Field
                                        label="Icon frame"
                                        hint="Only used for monochrome mode"
                                    >
                                        <Select
                                            value={design.social?.style || 'circular'}
                                            onChange={(v) => patchDesign('social.style', v)}
                                            options={[
                                                { value: 'circular', label: 'Circular ring' },
                                                { value: 'outlined', label: 'Outlined ring' },
                                                { value: 'minimal', label: 'Minimal (no ring)' },
                                            ]}
                                        />
                                    </Field>
                                    <Field label="Icon size (px)">
                                        <Num
                                            value={design.social?.size ?? 18}
                                            min={14}
                                            max={36}
                                            onChange={(v) => patchDesign('social.size', v)}
                                        />
                                    </Field>
                                    <Field label="Icon spacing">
                                        <Num
                                            value={design.social?.spacing ?? 12}
                                            min={4}
                                            max={28}
                                            onChange={(v) => patchDesign('social.spacing', v)}
                                        />
                                    </Field>
                                    {SOCIAL_FIELDS.map(([key, label]) => (
                                        <Field key={key} label={label} hint="Leave empty to hide this icon">
                                            <input
                                                className="form-control"
                                                placeholder="https://"
                                                value={data[key] || ''}
                                                onChange={(e) => patchRoot(key, e.target.value)}
                                            />
                                        </Field>
                                    ))}
                                    <Field label="Contact address">
                                        <input
                                            className="form-control"
                                            value={data.contact_address || ''}
                                            onChange={(e) => patchRoot('contact_address', e.target.value)}
                                        />
                                    </Field>
                                    <Field label="Phone">
                                        <input
                                            className="form-control"
                                            value={data.contact_phone || ''}
                                            onChange={(e) => patchRoot('contact_phone', e.target.value)}
                                        />
                                    </Field>
                                    <Field label="Email">
                                        <input
                                            className="form-control"
                                            value={data.contact_email || ''}
                                            onChange={(e) => patchRoot('contact_email', e.target.value)}
                                        />
                                    </Field>
                                    <Field label="Play Store link">
                                        <input
                                            className="form-control"
                                            value={data.play_store_link || ''}
                                            onChange={(e) => patchRoot('play_store_link', e.target.value)}
                                        />
                                    </Field>
                                    <Field label="App Store link">
                                        <input
                                            className="form-control"
                                            value={data.app_store_link || ''}
                                            onChange={(e) => patchRoot('app_store_link', e.target.value)}
                                        />
                                    </Field>
                                </>
                            )}

                            {tab === 'background' && (
                                <>
                                    <Field label="Footer base color">
                                        <ColorInput
                                            value={design.background?.color || '#000000'}
                                            onChange={(v) => patchDesign('background.color', v)}
                                        />
                                    </Field>
                                    <Field label="Image composition">
                                        <Select
                                            value={design.background?.composition || 'blend'}
                                            onChange={(v) => patchDesign('background.composition', v)}
                                            options={[
                                                { value: 'blend', label: 'Blended left fade (recommended)' },
                                                { value: 'brand_panel', label: 'Left brand panel' },
                                                { value: 'full', label: 'Full footer background' },
                                                { value: 'both', label: 'Blend + full background' },
                                            ]}
                                        />
                                    </Field>
                                    <Field label="Outer background type">
                                        <Select
                                            value={design.background?.type || 'solid'}
                                            onChange={(v) => patchDesign('background.type', v)}
                                            options={[
                                                { value: 'solid', label: 'Solid color' },
                                                { value: 'image', label: 'Full-bleed image' },
                                                { value: 'image_gradient', label: 'Full-bleed + overlay' },
                                            ]}
                                        />
                                    </Field>
                                    <div className="fb-image-grid">
                                        <ImageCard
                                            title="Blend / editorial image"
                                            hint="Primary lifestyle photo."
                                            recommended="1600×1200+"
                                            value={data.background_image != null ? String(data.background_image) : ''}
                                            url={data.background_image_url || ''}
                                            onChange={(id, url) =>
                                                setData((d) => ({
                                                    ...d,
                                                    background_image: id,
                                                    background_image_url: url,
                                                    design: setPath(d.design || {}, 'background.image', id || null),
                                                }))
                                            }
                                        />
                                        <ImageCard
                                            title="Mobile image"
                                            hint="Optional."
                                            recommended="900×1200"
                                            value={
                                                data.background_image_mobile != null
                                                    ? String(data.background_image_mobile)
                                                    : ''
                                            }
                                            url={data.background_image_mobile_url || ''}
                                            onChange={(id, url) =>
                                                setData((d) => ({
                                                    ...d,
                                                    background_image_mobile: id,
                                                    background_image_mobile_url: url,
                                                    design: setPath(d.design || {}, 'background.image_mobile', id || null),
                                                }))
                                            }
                                        />
                                    </div>
                                    <Field label="Horizontal position">
                                        <Select
                                            value={design.background?.position_x || 'left'}
                                            onChange={(v) => patchDesign('background.position_x', v)}
                                            options={[
                                                { value: 'left', label: 'Left' },
                                                { value: 'center', label: 'Center' },
                                                { value: 'right', label: 'Right' },
                                                { value: 'custom', label: 'Custom' },
                                            ]}
                                        />
                                    </Field>
                                    <Field label="Vertical position">
                                        <Select
                                            value={design.background?.position_y || 'center'}
                                            onChange={(v) => patchDesign('background.position_y', v)}
                                            options={[
                                                { value: 'top', label: 'Top' },
                                                { value: 'center', label: 'Center' },
                                                { value: 'bottom', label: 'Bottom' },
                                                { value: 'custom', label: 'Custom' },
                                            ]}
                                        />
                                    </Field>
                                    <Field label={`Overlay opacity (${design.background?.overlay_opacity ?? 70}%)`}>
                                        <input
                                            type="range"
                                            min={0}
                                            max={100}
                                            className="w-100"
                                            value={design.background?.overlay_opacity ?? 70}
                                            onChange={(e) => patchDesign('background.overlay_opacity', Number(e.target.value))}
                                        />
                                    </Field>
                                </>
                            )}

                            {tab === 'type' && (
                                <>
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
                                    <Field label="Brand title size">
                                        <Num
                                            value={design.typography?.brand_title_size}
                                            onChange={(v) => patchDesign('typography.brand_title_size', v)}
                                        />
                                    </Field>
                                    <Field label="Column heading size">
                                        <Num
                                            value={design.typography?.column_heading_size}
                                            onChange={(v) => patchDesign('typography.column_heading_size', v)}
                                        />
                                    </Field>
                                    <Field label="Body size">
                                        <Num value={design.typography?.body_size} onChange={(v) => patchDesign('typography.body_size', v)} />
                                    </Field>
                                    {[
                                        ['heading', 'Heading'],
                                        ['body', 'Body'],
                                        ['muted', 'Muted'],
                                        ['link', 'Link'],
                                        ['link_hover', 'Link hover'],
                                        ['accent', 'Accent'],
                                        ['divider', 'Divider'],
                                        ['copyright', 'Copyright'],
                                        ['newsletter_btn_bg', 'Subscribe button'],
                                        ['newsletter_btn_text', 'Subscribe button text'],
                                    ].map(([key, label]) => (
                                        <Field key={key} label={label}>
                                            <ColorInput
                                                value={design.colors?.[key]}
                                                onChange={(v) => patchDesign(`colors.${key}`, v)}
                                            />
                                        </Field>
                                    ))}
                                </>
                            )}

                            {tab === 'seo' && (
                                <>
                                    <p className="fb-seo-note">
                                        Global storefront SEO meta — same fields as Appearance. Kept here so nothing is lost for SEO.
                                    </p>
                                    <Field label="Meta title">
                                        <input
                                            className="form-control"
                                            value={data.meta_title || ''}
                                            onChange={(e) => patchRoot('meta_title', e.target.value)}
                                        />
                                    </Field>
                                    <Field label="Meta description">
                                        <textarea
                                            className="form-control"
                                            rows={4}
                                            value={data.meta_description || ''}
                                            onChange={(e) => patchRoot('meta_description', e.target.value)}
                                        />
                                    </Field>
                                    <Field label="Meta keywords" hint="Comma separated">
                                        <textarea
                                            className="form-control"
                                            rows={3}
                                            value={data.meta_keywords || ''}
                                            onChange={(e) => patchRoot('meta_keywords', e.target.value)}
                                        />
                                    </Field>
                                    <ImageCard
                                        title="Meta / Open Graph image"
                                        hint="Used for social sharing previews."
                                        recommended="1200×630"
                                        value={data.meta_image != null ? String(data.meta_image) : ''}
                                        url={data.meta_image_url || ''}
                                        onChange={(id, url) =>
                                            setData((d) => ({ ...d, meta_image: id, meta_image_url: url }))
                                        }
                                    />
                                </>
                            )}

                            {tab === 'bottom' && (
                                <>
                                    <Field label="Copyright text" hint="HTML allowed · multilingual">
                                        <textarea
                                            className="form-control"
                                            rows={3}
                                            value={data.frontend_copyright_text || ''}
                                            onChange={(e) => patchRoot('frontend_copyright_text', e.target.value)}
                                        />
                                    </Field>
                                    <Field label="Copyright align">
                                        <Select
                                            value={design.copyright?.align || 'left'}
                                            onChange={(v) => patchDesign('copyright.align', v)}
                                            options={[
                                                { value: 'left', label: 'Left' },
                                                { value: 'center', label: 'Center' },
                                                { value: 'right', label: 'Right' },
                                            ]}
                                        />
                                    </Field>
                                    <Field label="Show payment image">
                                        <Toggle
                                            checked={design.payment?.enabled !== false}
                                            onChange={(v) => patchDesign('payment.enabled', v)}
                                        />
                                    </Field>
                                    <ImageCard
                                        title="Payment methods"
                                        hint="Visa / Mastercard strip, etc."
                                        recommended="~400×40"
                                        value={
                                            data.payment_method_images != null
                                                ? String(data.payment_method_images)
                                                : ''
                                        }
                                        url={data.payment_method_images_url || ''}
                                        onChange={(id, url) =>
                                            setData((d) => ({
                                                ...d,
                                                payment_method_images: id,
                                                payment_method_images_url: url,
                                                payment_method_images_urls: url ? [url] : [],
                                            }))
                                        }
                                    />
                                </>
                            )}

                            {tab === 'design' && (
                                <>
                                    <Field label="Design preset" hint="Visual tokens only — content is kept.">
                                        <Select
                                            value={design.preset || 'luxury_editorial'}
                                            onChange={(v) => applyPreset(v)}
                                            options={PRESETS}
                                        />
                                    </Field>
                                    <Field label="Max content width (px)">
                                        <Num value={design.layout?.max_width} onChange={(v) => patchDesign('layout.max_width', v)} />
                                    </Field>
                                    <Field label="Column gap">
                                        <Num value={design.layout?.column_gap} onChange={(v) => patchDesign('layout.column_gap', v)} />
                                    </Field>
                                    <Field label="Min height">
                                        <Num value={design.layout?.min_height} onChange={(v) => patchDesign('layout.min_height', v)} />
                                    </Field>
                                    <Field label="Brand section">
                                        <Toggle
                                            checked={design.sections?.brand !== false}
                                            onChange={(v) => patchDesign('sections.brand', v)}
                                        />
                                    </Field>
                                    <Field label="Navigation widgets">
                                        <Toggle
                                            checked={design.sections?.widgets !== false}
                                            onChange={(v) => patchDesign('sections.widgets', v)}
                                        />
                                    </Field>
                                    <Field label="Newsletter">
                                        <Toggle
                                            checked={design.sections?.newsletter !== false}
                                            onChange={(v) => patchDesign('sections.newsletter', v)}
                                        />
                                    </Field>
                                    <Field label="Social block">
                                        <Toggle
                                            checked={design.sections?.social !== false}
                                            onChange={(v) => patchDesign('sections.social', v)}
                                        />
                                    </Field>
                                    <Field label="Contact in brand">
                                        <Toggle
                                            checked={design.sections?.contact !== false}
                                            onChange={(v) => patchDesign('sections.contact', v)}
                                        />
                                    </Field>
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

                    <aside className="fb-preview-rail" aria-label="Live footer preview">
                        <div className="fb-preview-rail-head">
                            <div>
                                <div className="fb-preview-rail-title">Live preview</div>
                                <div className="fb-preview-rail-sub">Updates as you edit</div>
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
                                <div className={`fb-preview-frame is-${device}`}>
                                    {device !== 'desktop' ? (
                                        <div className="fb-device-notch" aria-hidden="true" />
                                    ) : null}
                                    <div className="fb-preview-screen">
                                        {previewData ? (
                                            <LuxuryFooter data={previewData} preview previewDevice={device} />
                                        ) : null}
                                    </div>
                                </div>
                                <div className="fb-device-caption">
                                    {device === 'desktop' && 'Desktop · scaled canvas'}
                                    {device === 'tablet' && 'Tablet · ~768px layout'}
                                    {device === 'mobile' && 'Mobile · ~390px layout'}
                                </div>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    );
}

export default WebsiteFooterPage;
