import React, { useCallback, useEffect, useMemo, useState } from 'react';
import { adminApi } from '../../../api/client';
import CinematicHome from '../../../components/storefront/home/CinematicHome';
import MediaField from '../../../components/MediaField';
import { notify } from '../../../ui/notify';

const DEVICES = [
    { id: 'desktop', label: 'Desktop' },
    { id: 'tablet', label: 'Tablet' },
    { id: 'mobile', label: 'Mobile' },
];

const ANIMATIONS = [
    'none',
    'fade_in',
    'fade_up',
    'fade_down',
    'slide_left',
    'slide_right',
    'zoom_in',
    'zoom_out',
    'parallax',
    'clip_reveal',
    'text_reveal',
    'stagger_reveal',
    'tilt_3d',
    'cinematic_reveal',
    'horizontal_scroll',
];

const CONTENT_KEYS = [
    'title',
    'subtitle',
    'kicker',
    'body',
    'cta_text',
    'cta_url',
    'cta1_text',
    'cta1_url',
    'cta2_text',
    'cta2_url',
];

function Field({ label, hint, children }) {
    return (
        <label className="wb-field">
            <span className="wb-field-label">{label}</span>
            {children}
            {hint ? <span className="wb-field-hint">{hint}</span> : null}
        </label>
    );
}

function Group({ title, children }) {
    return (
        <div className="wb-group">
            <div className="wb-group-title">{title}</div>
            {children}
        </div>
    );
}

function Toggle({ checked, onChange }) {
    return (
        <button type="button" className={`wb-toggle${checked ? ' is-on' : ''}`} onClick={() => onChange(!checked)} aria-pressed={checked}>
            <span />
        </button>
    );
}

function newId(prefix = 'hs') {
    return `${prefix}_${Math.random().toString(36).slice(2, 9)}`;
}

export default function WebsiteElementsPage() {
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [dirty, setDirty] = useState(false);
    const [design, setDesign] = useState(null);
    const [sectionTypes, setSectionTypes] = useState({});
    const [catalog, setCatalog] = useState(null);
    const [selectedId, setSelectedId] = useState(null);
    const [device, setDevice] = useState('desktop');
    const [tab, setTab] = useState('content');

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: el } = await adminApi.websiteElements();
            if (!el?.result) throw new Error(el?.message || 'Failed to load');
            setDesign(el.data.design);
            setSectionTypes(el.data.section_types || {});
            setSelectedId(el.data.design?.sections?.[0]?.id || null);
            try {
                const base = document.querySelector('meta[name="app-basename"]')?.content || '';
                const spaHome = await fetch(`${base}/api/spa/home`, {
                    credentials: 'include',
                    headers: { Accept: 'application/json' },
                }).then((r) => r.json());
                if (spaHome?.result) setCatalog(spaHome.data);
            } catch {
                setCatalog(null);
            }
            setDirty(false);
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        load();
    }, [load]);

    const selected = useMemo(() => (design?.sections || []).find((s) => s.id === selectedId) || null, [design, selectedId]);
    const enabledCount = useMemo(() => (design?.sections || []).filter((s) => s.enabled !== false).length, [design]);

    const patchDesign = (updater) => {
        setDesign((prev) => (typeof updater === 'function' ? updater(prev) : updater));
        setDirty(true);
    };

    const patchSection = (id, patch) => {
        patchDesign((d) => ({
            ...d,
            sections: (d.sections || []).map((s) => {
                if (s.id !== id) return s;
                if (typeof patch === 'function') return patch(s);
                return {
                    ...s,
                    ...patch,
                    content: { ...s.content, ...(patch.content || {}) },
                    layout: { ...s.layout, ...(patch.layout || {}) },
                    animation: { ...s.animation, ...(patch.animation || {}) },
                    visibility: { ...s.visibility, ...(patch.visibility || {}) },
                    three: { ...s.three, ...(patch.three || {}) },
                };
            }),
        }));
    };

    const moveSection = (id, dir) => {
        patchDesign((d) => {
            const list = [...(d.sections || [])];
            const idx = list.findIndex((s) => s.id === id);
            const next = idx + dir;
            if (idx < 0 || next < 0 || next >= list.length) return d;
            const tmp = list[idx];
            list[idx] = list[next];
            list[next] = tmp;
            return { ...d, sections: list.map((s, i) => ({ ...s, sort: i })) };
        });
    };

    const addSection = (type) => {
        const meta = sectionTypes[type] || { label: type };
        const section = {
            id: newId(),
            type,
            enabled: true,
            label: meta.label || type,
            sort: (design?.sections || []).length,
            layout: {
                width: 'full',
                height: 'auto',
                min_height: 0,
                bg: '',
                overlay_color: '#000000',
                overlay_opacity: 0,
                padding_y: 96,
                padding_y_mobile: 56,
                align: 'left',
                text_color: '',
                radius: 0,
                parallax: 0.2,
                bg_image_url: '',
                bg_video_external: '',
            },
            animation: {
                preset: type === 'hero' ? 'cinematic_reveal' : 'fade_up',
                duration: 1.1,
                delay: 0,
                stagger: 0.08,
                ease: 'power3.out',
                trigger: 'top 82%',
                intensity: 0.35,
                once: true,
            },
            visibility: { desktop: true, tablet: true, mobile: true },
            three: { enabled: false, rotation_speed: 0.35, mouse_interact: true, scale: 1, light: 1, quality: 'medium', mobile_fallback: 'image' },
            content: {},
        };
        if (type === 'hero') {
            section.content = {
                hero_style: 'cinematic',
                kicker: 'VIBES',
                title: 'New section hero',
                subtitle: 'Edit this copy in the inspector',
                cta1_text: 'Shop now',
                cta1_url: '/search',
                media_type: 'image',
                image_url: 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=2000&q=85',
            };
            section.layout.min_height = 640;
            section.layout.padding_y = 0;
            section.layout.overlay_opacity = 40;
        } else if (type === 'products' || type === 'new_arrivals') {
            section.content = {
                title: meta.label,
                source: type === 'new_arrivals' ? 'newest' : 'featured',
                limit: 8,
                view_all_url: '/search',
            };
        } else {
            section.content = { title: meta.label, subtitle: '', body: '' };
        }
        patchDesign((d) => ({ ...d, sections: [...(d.sections || []), section] }));
        setSelectedId(section.id);
        setTab('content');
    };

    const duplicateSection = (id) => {
        const src = (design?.sections || []).find((s) => s.id === id);
        if (!src) return;
        const copy = { ...JSON.parse(JSON.stringify(src)), id: newId(), label: `${src.label} copy` };
        patchDesign((d) => {
            const list = [...(d.sections || [])];
            const idx = list.findIndex((s) => s.id === id);
            list.splice(idx + 1, 0, copy);
            return { ...d, sections: list.map((s, i) => ({ ...s, sort: i })) };
        });
        setSelectedId(copy.id);
    };

    const removeSection = (id) => {
        patchDesign((d) => ({ ...d, sections: (d.sections || []).filter((s) => s.id !== id) }));
        if (selectedId === id) setSelectedId(null);
    };

    const save = async (publish = true) => {
        setSaving(true);
        try {
            const { data } = await adminApi.websiteElementsUpdate({ design, publish });
            if (!data?.result) throw new Error(data?.message || 'Save failed');
            setDesign(data.data.design);
            setDirty(false);
            notify.success(publish ? 'Homepage published' : 'Draft saved');
        } catch (e) {
            notify.error(e);
        } finally {
            setSaving(false);
        }
    };

    const resetDefaults = async () => {
        setSaving(true);
        try {
            const { data } = await adminApi.websiteElementsUpdate({ reset_defaults: true });
            if (!data?.result) throw new Error(data?.message || 'Reset failed');
            setDesign(data.data.design);
            setSelectedId(data.data.design?.sections?.[0]?.id || null);
            setDirty(false);
            notify.success('Reset to cinematic defaults');
        } catch (e) {
            notify.error(e);
        } finally {
            setSaving(false);
        }
    };

    if (loading || !design) {
        return (
            <div className="wb-page">
                <div className="wb-topbar">
                    <div className="wb-topbar-copy">
                        <h1>Website Elements</h1>
                        <p>Loading builder…</p>
                    </div>
                </div>
                <div className="wb-loading">Preparing your homepage canvas</div>
            </div>
        );
    }

    return (
        <div className="wb-page">
            <div className="wb-topbar">
                <div className="wb-topbar-copy">
                    <h1>Website Elements</h1>
                    <p>
                        {enabledCount} active section{enabledCount === 1 ? '' : 's'} · live preview
                    </p>
                </div>
                <div className="wb-toolbar-actions">
                    {dirty ? <span className="wb-dirty">Unsaved</span> : null}
                    <button type="button" className="btn btn-soft-secondary btn-sm" disabled={saving} onClick={resetDefaults}>
                        Reset
                    </button>
                    <button type="button" className="btn btn-soft-secondary btn-sm" disabled={saving || !dirty} onClick={() => load()}>
                        Discard
                    </button>
                    <button type="button" className="btn btn-dark btn-sm" disabled={saving || !dirty} onClick={() => save(true)}>
                        {saving ? 'Publishing…' : 'Publish'}
                    </button>
                </div>
            </div>

            <div className="wb-layout">
                <aside className="wb-rail is-left">
                    <div className="wb-rail-head">
                        <div className="wb-rail-title">Sections</div>
                        <div className="wb-add">
                            <select
                                className="form-control form-control-sm"
                                defaultValue=""
                                onChange={(e) => {
                                    if (e.target.value) {
                                        addSection(e.target.value);
                                        e.target.value = '';
                                    }
                                }}
                            >
                                <option value="" disabled>
                                    Add section…
                                </option>
                                {Object.entries(sectionTypes).map(([key, meta]) => (
                                    <option key={key} value={key}>
                                        {meta.label}
                                    </option>
                                ))}
                            </select>
                        </div>
                    </div>
                    <div className="wb-section-list">
                        {(design.sections || []).map((s, idx) => (
                            <div
                                key={s.id}
                                className={`wb-section-item${selectedId === s.id ? ' is-active' : ''}${s.enabled === false ? ' is-off' : ''}`}
                                onClick={() => setSelectedId(s.id)}
                            >
                                <div className="wb-section-item-main">
                                    <div>
                                        <div className="wb-section-item-label">{s.label || s.type}</div>
                                        <div className="wb-section-item-type">{s.type}</div>
                                    </div>
                                    <Toggle checked={s.enabled !== false} onChange={(v) => patchSection(s.id, { enabled: v })} />
                                </div>
                                <div className="wb-section-item-actions" onClick={(e) => e.stopPropagation()}>
                                    <button type="button" className="wb-icon-btn" onClick={() => moveSection(s.id, -1)} disabled={idx === 0} title="Move up">
                                        ↑
                                    </button>
                                    <button
                                        type="button"
                                        className="wb-icon-btn"
                                        onClick={() => moveSection(s.id, 1)}
                                        disabled={idx === (design.sections || []).length - 1}
                                        title="Move down"
                                    >
                                        ↓
                                    </button>
                                    <button type="button" className="wb-icon-btn" onClick={() => duplicateSection(s.id)} title="Duplicate">
                                        ⎘
                                    </button>
                                    <button type="button" className="wb-icon-btn is-danger" onClick={() => removeSection(s.id)} title="Remove">
                                        ×
                                    </button>
                                </div>
                            </div>
                        ))}
                    </div>
                </aside>

                <main className={`wb-preview is-${device}`}>
                    <div className="wb-preview-bar">
                        <div className="wb-device">
                            {DEVICES.map((d) => (
                                <button
                                    key={d.id}
                                    type="button"
                                    className={`wb-device-btn${device === d.id ? ' is-active' : ''}`}
                                    onClick={() => setDevice(d.id)}
                                >
                                    {d.label}
                                </button>
                            ))}
                        </div>
                        <div className="wb-preview-note">Click a section to edit</div>
                    </div>
                    <div className="wb-preview-frame">
                        <CinematicHome
                            design={design}
                            catalog={catalog}
                            preview
                            previewDevice={device}
                            selectedId={selectedId}
                            onSelectSection={setSelectedId}
                            motionEnabled={false}
                        />
                    </div>
                </main>

                <aside className="wb-rail is-right">
                    {!selected ? (
                        <div className="wb-empty-inspector">
                            <h3>Theme settings</h3>
                            <p className="wb-hint">Select a section in the list or preview to edit its content.</p>
                            <Group title="Palette">
                                <Field label="Background">
                                    <input
                                        type="color"
                                        value={design.theme?.bg || '#070708'}
                                        onChange={(e) => patchDesign((d) => ({ ...d, theme: { ...d.theme, bg: e.target.value } }))}
                                    />
                                </Field>
                                <Field label="Accent">
                                    <input
                                        type="color"
                                        value={design.theme?.accent || '#c9a227'}
                                        onChange={(e) => patchDesign((d) => ({ ...d, theme: { ...d.theme, accent: e.target.value } }))}
                                    />
                                </Field>
                            </Group>
                            <Group title="Motion">
                                <Field label="Motion enabled">
                                    <Toggle
                                        checked={design.motion?.enabled !== false}
                                        onChange={(v) => patchDesign((d) => ({ ...d, motion: { ...d.motion, enabled: v } }))}
                                    />
                                </Field>
                            </Group>
                        </div>
                    ) : (
                        <>
                            <div className="wb-inspector-tabs">
                                {['content', 'layout', 'animation', 'responsive'].map((t) => (
                                    <button key={t} type="button" className={tab === t ? 'is-active' : ''} onClick={() => setTab(t)}>
                                        {t}
                                    </button>
                                ))}
                                {sectionTypes[selected.type]?.supports_3d ? (
                                    <button type="button" className={tab === '3d' ? 'is-active' : ''} onClick={() => setTab('3d')}>
                                        3d
                                    </button>
                                ) : null}
                            </div>

                            {tab === 'content' ? (
                                <div className="wb-inspector">
                                    <Group title="Identity">
                                        <Field label="Section label">
                                            <input
                                                className="form-control"
                                                value={selected.label || ''}
                                                onChange={(e) => patchSection(selected.id, { label: e.target.value })}
                                            />
                                        </Field>
                                    </Group>

                                    {selected.type === 'hero' ? (
                                        <Group title="Hero media">
                                            <Field label="Hero style">
                                                <select
                                                    className="form-control"
                                                    value={selected.content?.hero_style || 'cinematic'}
                                                    onChange={(e) => patchSection(selected.id, { content: { hero_style: e.target.value } })}
                                                >
                                                    <option value="cinematic">Cinematic full-screen</option>
                                                    <option value="split">Split editorial</option>
                                                    <option value="parallax">Parallax layered</option>
                                                    <option value="slider">Immersive slider</option>
                                                    <option value="product_3d">3D product showcase</option>
                                                </select>
                                            </Field>
                                            <Field label="Media type">
                                                <select
                                                    className="form-control"
                                                    value={selected.content?.media_type || 'image'}
                                                    onChange={(e) => patchSection(selected.id, { content: { media_type: e.target.value } })}
                                                >
                                                    <option value="image">Image</option>
                                                    <option value="video">Video</option>
                                                </select>
                                            </Field>
                                            {(selected.content?.media_type || 'image') === 'video' ? (
                                                <Field label="Video URL / path">
                                                    <input
                                                        className="form-control"
                                                        value={selected.content?.video_external || ''}
                                                        onChange={(e) =>
                                                            patchSection(selected.id, {
                                                                content: { video_external: e.target.value, video_url: e.target.value },
                                                            })
                                                        }
                                                    />
                                                </Field>
                                            ) : (
                                                <Field label="Desktop image">
                                                    <MediaField
                                                        value=""
                                                        url={selected.content?.image_url || ''}
                                                        onChange={(_id, url) => patchSection(selected.id, { content: { image_url: url || '' } })}
                                                    />
                                                </Field>
                                            )}
                                        </Group>
                                    ) : null}

                                    <Group title="Copy">
                                        {CONTENT_KEYS.map((key) => (
                                            <Field key={key} label={key.replace(/_/g, ' ')}>
                                                {key === 'body' || key === 'subtitle' ? (
                                                    <textarea
                                                        className="form-control"
                                                        rows={3}
                                                        value={selected.content?.[key] || ''}
                                                        onChange={(e) => patchSection(selected.id, { content: { [key]: e.target.value } })}
                                                    />
                                                ) : (
                                                    <input
                                                        className="form-control"
                                                        value={selected.content?.[key] || ''}
                                                        onChange={(e) => patchSection(selected.id, { content: { [key]: e.target.value } })}
                                                    />
                                                )}
                                            </Field>
                                        ))}
                                    </Group>

                                    {selected.type === 'products' || selected.type === 'new_arrivals' || selected.type === 'promo' ? (
                                        <Group title="Catalog">
                                            <Field label="Product source">
                                                <select
                                                    className="form-control"
                                                    value={selected.content?.source || selected.content?.product_source || 'featured'}
                                                    onChange={(e) =>
                                                        patchSection(selected.id, {
                                                            content: {
                                                                source: e.target.value,
                                                                product_source: e.target.value,
                                                            },
                                                        })
                                                    }
                                                >
                                                    <option value="featured">Featured</option>
                                                    <option value="newest">Newest</option>
                                                    <option value="best_selling">Best selling</option>
                                                    <option value="todays_deal">Today’s deal</option>
                                                </select>
                                            </Field>
                                            <Field label="Limit">
                                                <input
                                                    type="number"
                                                    className="form-control"
                                                    min={2}
                                                    max={24}
                                                    value={selected.content?.limit || 8}
                                                    onChange={(e) => patchSection(selected.id, { content: { limit: Number(e.target.value) || 8 } })}
                                                />
                                            </Field>
                                        </Group>
                                    ) : null}
                                </div>
                            ) : null}

                            {tab === 'layout' ? (
                                <div className="wb-inspector">
                                    <Group title="Structure">
                                        <Field label="Width">
                                            <select
                                                className="form-control"
                                                value={selected.layout?.width || 'full'}
                                                onChange={(e) => patchSection(selected.id, { layout: { width: e.target.value } })}
                                            >
                                                <option value="full">Full width</option>
                                                <option value="contained">Contained</option>
                                            </select>
                                        </Field>
                                        <Field label="Align">
                                            <select
                                                className="form-control"
                                                value={selected.layout?.align || 'left'}
                                                onChange={(e) => patchSection(selected.id, { layout: { align: e.target.value } })}
                                            >
                                                <option value="left">Left</option>
                                                <option value="center">Center</option>
                                                <option value="right">Right</option>
                                            </select>
                                        </Field>
                                        <Field label="Padding Y">
                                            <input
                                                type="number"
                                                className="form-control"
                                                value={selected.layout?.padding_y ?? 96}
                                                onChange={(e) => patchSection(selected.id, { layout: { padding_y: Number(e.target.value) || 0 } })}
                                            />
                                        </Field>
                                    </Group>
                                    <Group title="Atmosphere">
                                        <Field label="Background">
                                            <input
                                                type="color"
                                                value={selected.layout?.bg || '#070708'}
                                                onChange={(e) => patchSection(selected.id, { layout: { bg: e.target.value } })}
                                            />
                                        </Field>
                                        <Field label="Overlay opacity">
                                            <input
                                                type="number"
                                                className="form-control"
                                                min={0}
                                                max={100}
                                                value={selected.layout?.overlay_opacity ?? 0}
                                                onChange={(e) =>
                                                    patchSection(selected.id, { layout: { overlay_opacity: Number(e.target.value) || 0 } })
                                                }
                                            />
                                        </Field>
                                        <Field label="Parallax intensity">
                                            <input
                                                type="number"
                                                step="0.05"
                                                className="form-control"
                                                value={selected.layout?.parallax ?? 0.2}
                                                onChange={(e) => patchSection(selected.id, { layout: { parallax: Number(e.target.value) || 0 } })}
                                            />
                                        </Field>
                                    </Group>
                                </div>
                            ) : null}

                            {tab === 'animation' ? (
                                <div className="wb-inspector">
                                    <Group title="Motion preset">
                                        <Field label="Preset">
                                            <select
                                                className="form-control"
                                                value={selected.animation?.preset || 'fade_up'}
                                                onChange={(e) => patchSection(selected.id, { animation: { preset: e.target.value } })}
                                            >
                                                {ANIMATIONS.map((a) => (
                                                    <option key={a} value={a}>
                                                        {a.replace(/_/g, ' ')}
                                                    </option>
                                                ))}
                                            </select>
                                        </Field>
                                        <Field label="Duration">
                                            <input
                                                type="number"
                                                step="0.05"
                                                className="form-control"
                                                value={selected.animation?.duration ?? 1.1}
                                                onChange={(e) => patchSection(selected.id, { animation: { duration: Number(e.target.value) || 1 } })}
                                            />
                                        </Field>
                                        <Field label="Delay">
                                            <input
                                                type="number"
                                                step="0.05"
                                                className="form-control"
                                                value={selected.animation?.delay ?? 0}
                                                onChange={(e) => patchSection(selected.id, { animation: { delay: Number(e.target.value) || 0 } })}
                                            />
                                        </Field>
                                        <Field label="Stagger">
                                            <input
                                                type="number"
                                                step="0.02"
                                                className="form-control"
                                                value={selected.animation?.stagger ?? 0.08}
                                                onChange={(e) => patchSection(selected.id, { animation: { stagger: Number(e.target.value) || 0 } })}
                                            />
                                        </Field>
                                        <Field label="Play once">
                                            <Toggle
                                                checked={selected.animation?.once !== false}
                                                onChange={(v) => patchSection(selected.id, { animation: { once: v } })}
                                            />
                                        </Field>
                                    </Group>
                                </div>
                            ) : null}

                            {tab === 'responsive' ? (
                                <div className="wb-inspector">
                                    <Group title="Visibility">
                                        {['desktop', 'tablet', 'mobile'].map((key) => (
                                            <Field key={key} label={`Show on ${key}`}>
                                                <Toggle
                                                    checked={selected.visibility?.[key] !== false}
                                                    onChange={(v) => patchSection(selected.id, { visibility: { [key]: v } })}
                                                />
                                            </Field>
                                        ))}
                                    </Group>
                                    <Group title="Mobile spacing">
                                        <Field label="Mobile padding Y">
                                            <input
                                                type="number"
                                                className="form-control"
                                                value={selected.layout?.padding_y_mobile ?? 56}
                                                onChange={(e) =>
                                                    patchSection(selected.id, { layout: { padding_y_mobile: Number(e.target.value) || 0 } })
                                                }
                                            />
                                        </Field>
                                    </Group>
                                </div>
                            ) : null}

                            {tab === '3d' ? (
                                <div className="wb-inspector">
                                    <Group title="3D showcase">
                                        <Field label="Enable 3D">
                                            <Toggle
                                                checked={!!selected.three?.enabled}
                                                onChange={(v) => patchSection(selected.id, { three: { enabled: v } })}
                                            />
                                        </Field>
                                        <Field label="Rotation speed">
                                            <input
                                                type="number"
                                                step="0.05"
                                                className="form-control"
                                                value={selected.three?.rotation_speed ?? 0.35}
                                                onChange={(e) =>
                                                    patchSection(selected.id, { three: { rotation_speed: Number(e.target.value) || 0 } })
                                                }
                                            />
                                        </Field>
                                        <Field label="Mouse interaction">
                                            <Toggle
                                                checked={selected.three?.mouse_interact !== false}
                                                onChange={(v) => patchSection(selected.id, { three: { mouse_interact: v } })}
                                            />
                                        </Field>
                                        <Field label="Mobile fallback">
                                            <select
                                                className="form-control"
                                                value={selected.three?.mobile_fallback || 'image'}
                                                onChange={(e) => patchSection(selected.id, { three: { mobile_fallback: e.target.value } })}
                                            >
                                                <option value="image">Image</option>
                                                <option value="video">Video</option>
                                                <option value="hide">Hide 3D</option>
                                            </select>
                                        </Field>
                                        <p className="wb-hint">Keep mobile on image fallback for performance.</p>
                                    </Group>
                                </div>
                            ) : null}
                        </>
                    )}
                </aside>
            </div>
        </div>
    );
}
