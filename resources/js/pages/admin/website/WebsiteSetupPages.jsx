import React, { useCallback, useEffect, useState } from 'react';
import { adminApi } from '../../../api/client';
import MediaField from '../../../components/MediaField';
import PageHeader from '../../../components/PageHeader';
import { PageLoader } from '../../../components/ui';
import { notify } from '../../../ui/notify';
import { Panel, Toggle } from '../setup/SetupShared';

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

function LayoutPicker({ options, value, onChange, name }) {
    return (
        <div className="wsetup-pick-grid">
            {(options || []).map((opt) => {
                const selected = value === opt.value;
                return (
                    <label
                        key={opt.value}
                        className={`wsetup-pick${selected ? ' is-selected' : ''}`}
                    >
                        <input
                            type="radio"
                            name={name}
                            value={opt.value}
                            checked={selected}
                            onChange={() => onChange(opt.value)}
                            className="sr-only"
                        />
                        <div className="wsetup-pick-media">
                            {opt.image_url ? (
                                <img src={opt.image_url} alt={opt.label} />
                            ) : (
                                <div className="wsetup-pick-fallback">{opt.label}</div>
                            )}
                        </div>
                        <div className="wsetup-pick-meta">
                            <span className="wsetup-pick-label">{opt.label}</span>
                            {selected ? <span className="wsetup-pick-badge">Selected</span> : null}
                        </div>
                    </label>
                );
            })}
        </div>
    );
}

/* ── Homepage Settings ── */
export function WebsiteHomepagePage() {
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [selected, setSelected] = useState('classic');
    const [options, setOptions] = useState([]);

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.websiteHomepage();
            const d = res?.data || {};
            setSelected(d.homepage_select || 'classic');
            setOptions(d.options || []);
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        load();
    }, [load]);

    const save = async () => {
        setSaving(true);
        try {
            const { data: res } = await adminApi.websiteHomepageUpdate({ homepage_select: selected });
            const d = res?.data || {};
            setSelected(d.homepage_select || selected);
            setOptions(d.options || options);
            notify.success(res?.message || 'Homepage updated.');
        } catch (e) {
            notify.error(e);
        } finally {
            setSaving(false);
        }
    };

    if (loading) return <PageLoader label="Loading homepage…" />;

    return (
        <div className="staff-page appear-page">
            <PageHeader
                kicker="Website"
                title="Homepage Settings"
                description="Choose which storefront homepage layout is active."
                crumbs={[
                    { label: 'Dashboard', to: '/admin' },
                    { label: 'Website' },
                    { label: 'Homepage Settings' },
                ]}
            />
            <div className="row justify-content-center">
                <div className="col-xl-10">
                    <SectionForm
                        title="Select homepage"
                        hint="Preview layouts and pick one for the storefront."
                        saving={saving}
                        onSave={save}
                        saveLabel="Save"
                    >
                        <LayoutPicker
                            name="homepage_select"
                            options={options}
                            value={selected}
                            onChange={setSelected}
                        />
                    </SectionForm>
                </div>
            </div>
        </div>
    );
}

/* ── Auth Layout ── */
const AUTH_IMAGE_FIELDS = [
    { key: 'admin_login_page_image', label: 'Admin login page image', hint: 'Min 960×911' },
    { key: 'customer_login_page_image', label: 'Customer login page image', hint: 'Min 945×839' },
    { key: 'customer_register_page_image', label: 'Customer register page image', hint: 'Min 937×965' },
    { key: 'seller_login_page_image', label: 'Seller login page image', hint: 'Min 945×839' },
    { key: 'seller_register_page_image', label: 'Seller register page image', hint: 'Min 945×1036' },
    { key: 'forgot_password_page_image', label: 'Forgot password page image', hint: 'Min 945×839' },
];

export function WebsiteAuthLayoutPage() {
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState('');
    const [form, setForm] = useState({ authentication_layout_select: 'boxed' });
    const [options, setOptions] = useState([]);

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.websiteAuthLayout();
            const d = res?.data || {};
            setForm(d);
            setOptions(d.options || []);
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        load();
    }, [load]);

    const setMedia = (key, id, url) =>
        setForm((f) => ({ ...f, [key]: id, [`${key}_url`]: url }));

    const saveLayout = async () => {
        setSaving('layout');
        try {
            const { data: res } = await adminApi.websiteAuthLayoutUpdate({
                authentication_layout_select: form.authentication_layout_select,
            });
            setForm((f) => ({ ...f, ...(res?.data || {}) }));
            setOptions(res?.data?.options || options);
            notify.success(res?.message || 'Layout saved.');
        } catch (e) {
            notify.error(e);
        } finally {
            setSaving('');
        }
    };

    const saveImages = async () => {
        setSaving('images');
        try {
            const payload = {};
            AUTH_IMAGE_FIELDS.forEach(({ key }) => {
                payload[key] = form[key] ?? '';
            });
            const { data: res } = await adminApi.websiteAuthLayoutUpdate(payload);
            setForm((f) => ({ ...f, ...(res?.data || {}) }));
            notify.success(res?.message || 'Images updated.');
        } catch (e) {
            notify.error(e);
        } finally {
            setSaving('');
        }
    };

    if (loading) return <PageLoader label="Loading auth layout…" />;

    return (
        <div className="staff-page appear-page">
            <PageHeader
                kicker="Website"
                title="Authentication Layout & Settings"
                description="Pick a login/register layout and set side images for each auth page."
                crumbs={[
                    { label: 'Dashboard', to: '/admin' },
                    { label: 'Website' },
                    { label: 'Authentication Layout' },
                ]}
            />
            <div className="row justify-content-center">
                <div className="col-xl-10">
                    <SectionForm
                        title="Authentication page layout"
                        hint="Each option bundles a different auth page composition."
                        saving={saving === 'layout'}
                        onSave={saveLayout}
                        saveLabel="Save"
                    >
                        <LayoutPicker
                            name="authentication_layout_select"
                            options={options}
                            value={form.authentication_layout_select || 'boxed'}
                            onChange={(v) => setForm((f) => ({ ...f, authentication_layout_select: v }))}
                        />
                    </SectionForm>

                    <SectionForm
                        title="Authentication page images"
                        hint="Background / side images shown on login and register screens."
                        saving={saving === 'images'}
                        onSave={saveImages}
                    >
                        {AUTH_IMAGE_FIELDS.map(({ key, label, hint }) => (
                            <FieldRow key={key} label={label} hint={hint}>
                                <MediaField
                                    value={form[key] != null ? String(form[key]) : ''}
                                    url={form[`${key}_url`] || ''}
                                    onChange={(id, url) => setMedia(key, id, url)}
                                />
                            </FieldRow>
                        ))}
                    </SectionForm>
                </div>
            </div>
        </div>
    );
}

export { default as WebsiteHeaderPage } from './WebsiteHeaderPage';
export { WebsiteFooterPage } from './WebsiteFooterPage';

export default WebsiteHomepagePage;
