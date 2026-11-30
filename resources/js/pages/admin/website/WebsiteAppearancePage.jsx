import React, { useCallback, useEffect, useMemo, useState } from 'react';
import { adminApi } from '../../../api/client';
import MediaField from '../../../components/MediaField';
import PageHeader from '../../../components/PageHeader';
import { PageLoader } from '../../../components/ui';
import { useApp } from '../../../context/AppContext';
import { notify } from '../../../ui/notify';
import { Panel, Toggle, SearchableSelect } from '../setup/SetupShared';

function ColorField({ label, hint, value, onChange }) {
    return (
        <div className="cfg-field">
            <label className="cfg-label">
                {label}
                {hint ? <span className="cfg-hint">{hint}</span> : null}
            </label>
            <div className="cfg-control">
                <div className="appear-color-row">
                    <input
                        type="color"
                        className="appear-color-swatch"
                        value={normalizeHex(value) || '#000000'}
                        onChange={(e) => onChange(e.target.value)}
                        aria-label={label}
                    />
                    <input
                        className="form-control cfg-input is-mono"
                        value={value ?? ''}
                        placeholder="#000000"
                        onChange={(e) => onChange(e.target.value)}
                    />
                </div>
            </div>
        </div>
    );
}

function normalizeHex(v) {
    const s = String(v || '').trim();
    if (/^#[0-9a-fA-F]{6}$/.test(s)) return s;
    if (/^[0-9a-fA-F]{6}$/.test(s)) return `#${s}`;
    return '';
}

function FieldRow({ label, hint, children }) {
    return (
        <div className="appear-row">
            <div className="appear-label">
                <div className="appear-label-title">{label}</div>
                {hint ? <div className="appear-label-hint">{hint}</div> : null}
            </div>
            <div className="appear-control">{children}</div>
        </div>
    );
}

function SectionForm({ title, hint, children, saving, onSave, saveLabel = 'Update' }) {
    return (
        <Panel title={title} hint={hint} className="staff-panel appear-section mb-3">
            <form
                onSubmit={(e) => {
                    e.preventDefault();
                    onSave();
                }}
            >
                <div className="appear-body">{children}</div>
                <div className="appear-save">
                    <button type="submit" className="btn btn-primary rounded-2 px-4" disabled={saving}>
                        {saving ? 'Saving…' : saveLabel}
                    </button>
                </div>
            </form>
        </Panel>
    );
}

const EMPTY = {
    site_name: '',
    website_name: '',
    site_motto: '',
    site_icon: '',
    site_icon_url: '',
    system_logo_white: '',
    system_logo_white_url: '',
    system_logo_black: '',
    system_logo_black_url: '',
    timezone: 'Asia/Dhaka',
    uploaded_image_format: 'default',
    base_color: '',
    base_hov_color: '',
    secondary_base_color: '',
    secondary_base_hov_color: '',
    flash_deal_banner: '',
    flash_deal_banner_url: '',
    flash_deal_banner_small: '',
    flash_deal_banner_small_url: '',
    use_image_watermark: false,
    image_watermark_type: 'image',
    watermark_image: '',
    watermark_image_url: '',
    watermark_text: '',
    watermark_text_size: '',
    watermark_text_color: '#e1e1e1',
    watermark_position: 'top-left',
    meta_title: '',
    meta_description: '',
    meta_keywords: '',
    meta_image: '',
    meta_image_url: '',
    header_script: '',
    footer_script: '',
    admin_page_header_bg_mode: 'gradient',
    admin_page_header_bg: '#090909',
    admin_page_header_bg_from: '#090909',
    admin_page_header_bg_to: '#102033',
    admin_page_header_text: '#ffffff',
    admin_page_header_muted: '#a3a3a3',
};

function mapPayload(d = {}) {
    return {
        ...EMPTY,
        ...d,
        use_image_watermark: d.use_image_watermark === 'on' || d.use_image_watermark === 1 || d.use_image_watermark === true,
        site_icon: d.site_icon != null ? String(d.site_icon) : '',
        system_logo_white: d.system_logo_white != null ? String(d.system_logo_white) : '',
        system_logo_black: d.system_logo_black != null ? String(d.system_logo_black) : '',
        flash_deal_banner: d.flash_deal_banner != null ? String(d.flash_deal_banner) : '',
        flash_deal_banner_small: d.flash_deal_banner_small != null ? String(d.flash_deal_banner_small) : '',
        watermark_image: d.watermark_image != null ? String(d.watermark_image) : '',
        meta_image: d.meta_image != null ? String(d.meta_image) : '',
    };
}

export function WebsiteAppearancePage() {
    const { refreshBootstrap, applyPageHeaderTheme } = useApp();
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState('');
    const [form, setForm] = useState(EMPTY);
    const [timezones, setTimezones] = useState({});

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.websiteAppearance();
            const d = res?.data || {};
            setForm(mapPayload(d));
            setTimezones(d.timezones || {});
            applyPageHeaderTheme?.(d);
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, [applyPageHeaderTheme]);

    useEffect(() => {
        load();
    }, [load]);

    const set = (key, val) => setForm((f) => ({ ...f, [key]: val }));
    const setMedia = (key, id, url) =>
        setForm((f) => ({
            ...f,
            [key]: id,
            [`${key}_url`]: url,
        }));

    const saveSection = async (section, keys) => {
        setSaving(section);
        try {
            const payload = { types: keys };
            keys.forEach((k) => {
                if (k === 'use_image_watermark') {
                    payload[k] = form.use_image_watermark ? 'on' : '0';
                } else {
                    payload[k] = form[k] ?? '';
                }
            });
            const { data: res } = await adminApi.websiteAppearanceUpdate(payload);
            const d = res?.data || {};
            setForm(mapPayload({ ...form, ...d }));
            if (keys.some((k) => String(k).startsWith('admin_page_header'))) {
                applyPageHeaderTheme?.(d);
            }
            await refreshBootstrap?.();
            notify.success(res?.message || 'Settings updated.');
        } catch (e) {
            notify.error(e);
        } finally {
            setSaving('');
        }
    };

    const tzOptions = useMemo(
        () =>
            Object.entries(timezones || {}).map(([label, value]) => ({
                value: String(value),
                label: String(label),
            })),
        [timezones]
    );

    const heroPreviewStyle = useMemo(() => {
        const mode = form.admin_page_header_bg_mode || 'gradient';
        const bg =
            mode === 'solid'
                ? form.admin_page_header_bg || '#090909'
                : `linear-gradient(135deg, ${form.admin_page_header_bg_from || '#090909'} 0%, ${form.admin_page_header_bg_to || '#102033'} 100%)`;
        return {
            background: bg,
            color: form.admin_page_header_text || '#fff',
            ['--preview-muted']: form.admin_page_header_muted || '#a3a3a3',
        };
    }, [form]);

    if (loading) return <PageLoader label="Loading appearance…" />;

    return (
        <div className="staff-page appear-page">
            <PageHeader
                kicker="Website"
                title="Appearance"
                description="Brand identity, storefront colors, SEO, scripts, and admin page header theme."
                crumbs={[
                    { label: 'Dashboard', to: '/admin' },
                    { label: 'Website' },
                    { label: 'Appearance' },
                ]}
            />

            <div className="row justify-content-center">
                <div className="col-xl-9">
                    <SectionForm
                        title="System settings"
                        hint="Site name, logos, timezone, and upload format."
                        saving={saving === 'system'}
                        onSave={() =>
                            saveSection('system', [
                                'site_name',
                                'website_name',
                                'site_motto',
                                'site_icon',
                                'system_logo_white',
                                'system_logo_black',
                                'timezone',
                                'uploaded_image_format',
                            ])
                        }
                    >
                        <FieldRow label="System name">
                            <input className="form-control" value={form.site_name} onChange={(e) => set('site_name', e.target.value)} />
                        </FieldRow>
                        <FieldRow label="Frontend website name">
                            <input className="form-control" value={form.website_name} onChange={(e) => set('website_name', e.target.value)} />
                        </FieldRow>
                        <FieldRow label="Site motto">
                            <input className="form-control" value={form.site_motto} onChange={(e) => set('site_motto', e.target.value)} />
                        </FieldRow>
                        <FieldRow label="Site icon" hint="Min 32×32">
                            <MediaField
                                value={form.site_icon}
                                url={form.site_icon_url}
                                onChange={(id, url) => setMedia('site_icon', id, url)}
                            />
                        </FieldRow>
                        <FieldRow label="System logo — white" hint="Admin side menu · ~189×31">
                            <MediaField
                                value={form.system_logo_white}
                                url={form.system_logo_white_url}
                                onChange={(id, url) => setMedia('system_logo_white', id, url)}
                            />
                        </FieldRow>
                        <FieldRow label="System logo — black" hint="Login pages · ~189×31">
                            <MediaField
                                value={form.system_logo_black}
                                url={form.system_logo_black_url}
                                onChange={(id, url) => setMedia('system_logo_black', id, url)}
                            />
                        </FieldRow>
                        <FieldRow label="System timezone">
                            <SearchableSelect
                                value={form.timezone}
                                onChange={(val) => set('timezone', val || 'Asia/Dhaka')}
                                options={tzOptions}
                                placeholder="Select timezone…"
                                searchPlaceholder="Search timezone…"
                                searchable
                            />
                        </FieldRow>
                        <FieldRow label="Uploaded image format" hint="SVG is never converted">
                            <SearchableSelect
                                value={form.uploaded_image_format || 'default'}
                                onChange={(val) => set('uploaded_image_format', val || 'default')}
                                options={[
                                    { value: 'default', label: 'Default' },
                                    { value: 'png', label: 'PNG' },
                                    { value: 'jpg', label: 'JPEG' },
                                    { value: 'webp', label: 'WebP' },
                                ]}
                                searchable={false}
                            />
                        </FieldRow>
                    </SectionForm>

                    <SectionForm
                        title="Admin page header"
                        hint="Controls the black page headers used across Setup / Shipping / Staff pages. Solid or gradient + font colors."
                        saving={saving === 'header'}
                        onSave={() =>
                            saveSection('header', [
                                'admin_page_header_bg_mode',
                                'admin_page_header_bg',
                                'admin_page_header_bg_from',
                                'admin_page_header_bg_to',
                                'admin_page_header_text',
                                'admin_page_header_muted',
                            ])
                        }
                    >
                        <FieldRow label="Background mode">
                            <SearchableSelect
                                value={form.admin_page_header_bg_mode || 'gradient'}
                                onChange={(val) => set('admin_page_header_bg_mode', val || 'gradient')}
                                options={[
                                    { value: 'solid', label: 'Solid color' },
                                    { value: 'gradient', label: 'Gradient' },
                                ]}
                                searchable={false}
                            />
                        </FieldRow>
                        {form.admin_page_header_bg_mode === 'solid' ? (
                            <ColorField label="Background color" value={form.admin_page_header_bg} onChange={(v) => set('admin_page_header_bg', v)} />
                        ) : (
                            <>
                                <ColorField
                                    label="Gradient from"
                                    value={form.admin_page_header_bg_from}
                                    onChange={(v) => set('admin_page_header_bg_from', v)}
                                />
                                <ColorField
                                    label="Gradient to"
                                    value={form.admin_page_header_bg_to}
                                    onChange={(v) => set('admin_page_header_bg_to', v)}
                                />
                            </>
                        )}
                        <ColorField label="Title / current crumb color" value={form.admin_page_header_text} onChange={(v) => set('admin_page_header_text', v)} />
                        <ColorField
                            label="Muted text color"
                            hint="Kicker, description, breadcrumb links"
                            value={form.admin_page_header_muted}
                            onChange={(v) => set('admin_page_header_muted', v)}
                        />
                        <div className="appear-hero-preview" style={heroPreviewStyle}>
                            <div className="appear-hero-preview-kicker" style={{ color: 'var(--preview-muted)' }}>
                                Preview
                            </div>
                            <div className="appear-hero-preview-title">Page header</div>
                            <div className="appear-hero-preview-desc" style={{ color: 'var(--preview-muted)' }}>
                                This is how admin page headers will look after save.
                            </div>
                        </div>
                    </SectionForm>

                    <SectionForm
                        title="General settings"
                        hint="Storefront brand colors and flash deal banners."
                        saving={saving === 'general'}
                        onSave={() =>
                            saveSection('general', [
                                'base_color',
                                'base_hov_color',
                                'secondary_base_color',
                                'secondary_base_hov_color',
                                'flash_deal_banner',
                                'flash_deal_banner_small',
                            ])
                        }
                    >
                        <ColorField label="Website base color" hint="Hex" value={form.base_color} onChange={(v) => set('base_color', v)} />
                        <ColorField label="Website base hover color" hint="Hex" value={form.base_hov_color} onChange={(v) => set('base_hov_color', v)} />
                        <ColorField
                            label="Website secondary base color"
                            hint="Hex"
                            value={form.secondary_base_color}
                            onChange={(v) => set('secondary_base_color', v)}
                        />
                        <ColorField
                            label="Website secondary hover color"
                            hint="Hex"
                            value={form.secondary_base_hov_color}
                            onChange={(v) => set('secondary_base_hov_color', v)}
                        />
                        <FieldRow label="Flash deal banner — large" hint="~1370×242">
                            <MediaField
                                value={form.flash_deal_banner}
                                url={form.flash_deal_banner_url}
                                onChange={(id, url) => setMedia('flash_deal_banner', id, url)}
                            />
                        </FieldRow>
                        <FieldRow label="Flash deal banner — small" hint="~400×184">
                            <MediaField
                                value={form.flash_deal_banner_small}
                                url={form.flash_deal_banner_small_url}
                                onChange={(id, url) => setMedia('flash_deal_banner_small', id, url)}
                            />
                        </FieldRow>
                    </SectionForm>

                    <SectionForm
                        title="Image watermark"
                        hint="Applied during image upload."
                        saving={saving === 'watermark'}
                        onSave={() =>
                            saveSection('watermark', [
                                'use_image_watermark',
                                'image_watermark_type',
                                'watermark_image',
                                'watermark_text',
                                'watermark_text_size',
                                'watermark_text_color',
                                'watermark_position',
                            ])
                        }
                    >
                        <FieldRow label="Use image watermark">
                            <Toggle
                                label=""
                                checked={!!form.use_image_watermark}
                                onChange={(v) => set('use_image_watermark', v)}
                            />
                        </FieldRow>
                        <FieldRow label="Watermark type">
                            <SearchableSelect
                                value={form.image_watermark_type || 'image'}
                                onChange={(val) => set('image_watermark_type', val || 'image')}
                                options={[
                                    { value: 'image', label: 'Image' },
                                    { value: 'text', label: 'Text' },
                                ]}
                                searchable={false}
                            />
                        </FieldRow>
                        {form.image_watermark_type === 'text' ? (
                            <>
                                <FieldRow label="Watermark text">
                                    <input
                                        className="form-control"
                                        value={form.watermark_text}
                                        onChange={(e) => set('watermark_text', e.target.value)}
                                    />
                                </FieldRow>
                                <FieldRow label="Watermark text size">
                                    <input
                                        type="number"
                                        className="form-control"
                                        value={form.watermark_text_size}
                                        onChange={(e) => set('watermark_text_size', e.target.value)}
                                        placeholder="20"
                                    />
                                </FieldRow>
                                <ColorField
                                    label="Watermark text color"
                                    value={form.watermark_text_color}
                                    onChange={(v) => set('watermark_text_color', v)}
                                />
                            </>
                        ) : (
                            <FieldRow label="Watermark image" hint="Do not use SVG">
                                <MediaField
                                    value={form.watermark_image}
                                    url={form.watermark_image_url}
                                    onChange={(id, url) => setMedia('watermark_image', id, url)}
                                />
                            </FieldRow>
                        )}
                        <FieldRow label="Watermark position">
                            <SearchableSelect
                                value={form.watermark_position || 'top-left'}
                                onChange={(val) => set('watermark_position', val || 'top-left')}
                                options={[
                                    { value: 'top-left', label: 'Top left' },
                                    { value: 'top-right', label: 'Top right' },
                                    { value: 'bottom-left', label: 'Bottom left' },
                                    { value: 'bottom-right', label: 'Bottom right' },
                                    { value: 'center', label: 'Center' },
                                ]}
                                searchable={false}
                            />
                        </FieldRow>
                    </SectionForm>

                    <SectionForm
                        title="Global SEO"
                        hint="Default meta tags for storefront pages."
                        saving={saving === 'seo'}
                        onSave={() => saveSection('seo', ['meta_title', 'meta_description', 'meta_keywords', 'meta_image'])}
                    >
                        <FieldRow label="Meta title">
                            <input className="form-control" value={form.meta_title} onChange={(e) => set('meta_title', e.target.value)} />
                        </FieldRow>
                        <FieldRow label="Meta description">
                            <textarea
                                className="form-control"
                                rows={4}
                                value={form.meta_description}
                                onChange={(e) => set('meta_description', e.target.value)}
                            />
                        </FieldRow>
                        <FieldRow label="Keywords" hint="Comma separated">
                            <textarea
                                className="form-control"
                                rows={3}
                                value={form.meta_keywords}
                                onChange={(e) => set('meta_keywords', e.target.value)}
                            />
                        </FieldRow>
                        <FieldRow label="Meta image">
                            <MediaField
                                value={form.meta_image}
                                url={form.meta_image_url}
                                onChange={(id, url) => setMedia('meta_image', id, url)}
                            />
                        </FieldRow>
                    </SectionForm>

                    <SectionForm
                        title="Custom script"
                        hint="Paste full tags, e.g. &lt;script&gt;…&lt;/script&gt;"
                        saving={saving === 'script'}
                        onSave={() => saveSection('script', ['header_script', 'footer_script'])}
                    >
                        <FieldRow label="Header custom script" hint="Before </head>">
                            <textarea
                                className="form-control is-mono"
                                rows={5}
                                value={form.header_script}
                                onChange={(e) => set('header_script', e.target.value)}
                                placeholder={'<script>\n...\n</script>'}
                            />
                        </FieldRow>
                        <FieldRow label="Footer custom script" hint="Before </body>">
                            <textarea
                                className="form-control is-mono"
                                rows={5}
                                value={form.footer_script}
                                onChange={(e) => set('footer_script', e.target.value)}
                                placeholder={'<script>\n...\n</script>'}
                            />
                        </FieldRow>
                    </SectionForm>
                </div>
            </div>
        </div>
    );
}

export default WebsiteAppearancePage;
