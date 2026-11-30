import React, { useCallback, useEffect, useMemo, useState } from 'react';
import { adminApi } from '../../../api/client';
import HtmlEditor from '../../../components/HtmlEditor';
import LangFlag from '../../../components/LangFlag';
import MediaField from '../../../components/MediaField';
import PageHeader from '../../../components/PageHeader';
import { PageLoader } from '../../../components/ui';
import { useConfirm } from '../../../ui/ConfirmContext';
import { notify } from '../../../ui/notify';
import { Panel } from '../setup/SetupShared';

function slugify(value) {
    return String(value || '')
        .trim()
        .toLowerCase()
        .replace(/\s+/g, '-')
        .replace(/[^a-z0-9-]/g, '');
}

function emptyContact() {
    return { description: '', address: '', phone: '', email: '' };
}

function blankTranslation() {
    return { title: '', content: '', contact: emptyContact() };
}

function FieldRow({ label, required, hint, children }) {
    return (
        <div className="appear-row wp-row">
            <div className="appear-label">
                <div className="appear-label-title">
                    {label}
                    {required ? <span className="text-danger"> *</span> : null}
                </div>
                {hint ? <div className="appear-label-hint">{hint}</div> : null}
            </div>
            <div className="appear-control">{children}</div>
        </div>
    );
}

function typeLabel(type) {
    return String(type || 'page')
        .replace(/_page$/i, '')
        .replace(/_/g, ' ')
        .replace(/\b\w/g, (c) => c.toUpperCase());
}

export function WebsitePagesPage() {
    const { confirm } = useConfirm();
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [rows, setRows] = useState([]);
    const [languages, setLanguages] = useState([]);
    const [defaultLang, setDefaultLang] = useState('en');
    const [homeUrl, setHomeUrl] = useState('');
    const [view, setView] = useState('list'); // list | form
    const [editing, setEditing] = useState(null);
    const [activeLang, setActiveLang] = useState('en');
    const [slug, setSlug] = useState('');
    const [slugLocked, setSlugLocked] = useState(false);
    const [meta, setMeta] = useState({
        meta_title: '',
        meta_description: '',
        keywords: '',
        meta_image: '',
        meta_image_url: '',
    });
    const [translations, setTranslations] = useState({});

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.websitePages();
            const d = res?.data || {};
            setRows(Array.isArray(d.pages) ? d.pages : []);
            setLanguages(Array.isArray(d.languages) ? d.languages : []);
            setDefaultLang(d.default_language || 'en');
            setHomeUrl((d.home_url || '').replace(/\/$/, ''));
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        load();
    }, [load]);

    const ensureTranslations = useCallback(
        (langs, existing = {}) => {
            const next = { ...existing };
            (langs || []).forEach((lang) => {
                const code = lang.code;
                if (!next[code]) next[code] = blankTranslation();
                else {
                    next[code] = {
                        title: next[code].title || '',
                        content: next[code].content || '',
                        contact: { ...emptyContact(), ...(next[code].contact || {}) },
                    };
                }
            });
            return next;
        },
        []
    );

    const openCreate = () => {
        const tr = ensureTranslations(languages, {});
        setEditing(null);
        setSlug('');
        setSlugLocked(false);
        setMeta({ meta_title: '', meta_description: '', keywords: '', meta_image: '', meta_image_url: '' });
        setTranslations(tr);
        setActiveLang(defaultLang || languages[0]?.code || 'en');
        setView('form');
    };

    const openEdit = async (row) => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.websitePage(row.id);
            const d = res?.data || {};
            const page = d.page || {};
            const langs = Array.isArray(d.languages) ? d.languages : languages;
            setLanguages(langs);
            setDefaultLang(d.default_language || defaultLang);
            setHomeUrl((d.home_url || homeUrl || '').replace(/\/$/, ''));
            setEditing(page);
            setSlug(page.slug || '');
            setSlugLocked(page.type !== 'custom_page');
            setMeta({
                meta_title: page.meta_title || '',
                meta_description: page.meta_description || '',
                keywords: page.keywords || '',
                meta_image: page.meta_image != null ? String(page.meta_image) : '',
                meta_image_url: page.meta_image_url || '',
            });
            setTranslations(ensureTranslations(langs, page.translations || {}));
            setActiveLang(d.default_language || langs[0]?.code || 'en');
            setView('form');
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    };

    const backToList = () => {
        if (saving) return;
        setView('list');
        setEditing(null);
    };

    const current = translations[activeLang] || blankTranslation();
    const isContact = !!(editing && editing.is_contact);
    const canEditSlug = !editing || editing.is_custom;

    const setTranslationField = (key, value) => {
        setTranslations((prev) => ({
            ...prev,
            [activeLang]: {
                ...(prev[activeLang] || blankTranslation()),
                [key]: value,
            },
        }));
    };

    const setContactField = (key, value) => {
        setTranslations((prev) => {
            const cur = prev[activeLang] || blankTranslation();
            return {
                ...prev,
                [activeLang]: {
                    ...cur,
                    contact: { ...emptyContact(), ...(cur.contact || {}), [key]: value },
                },
            };
        });
    };

    const onTitleChange = (value) => {
        setTranslationField('title', value);
        if (!editing && !slugLocked) {
            setSlug(slugify(value));
        }
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        const def = translations[defaultLang] || blankTranslation();
        if (!String(def.title || '').trim()) {
            notify.error(`Title is required for ${defaultLang.toUpperCase()} (default language).`);
            setActiveLang(defaultLang);
            return;
        }
        if (canEditSlug && !slugify(slug)) {
            notify.error('Link / slug is required.');
            return;
        }

        const payload = {
            slug: slugify(slug),
            meta_title: meta.meta_title,
            meta_description: meta.meta_description,
            keywords: meta.keywords,
            meta_image: meta.meta_image || null,
            translations,
        };

        setSaving(true);
        try {
            if (editing) {
                await adminApi.websitePageUpdate(editing.id, payload);
                notify.success('Page updated.');
            } else {
                await adminApi.websitePageCreate(payload);
                notify.success('Page created.');
            }
            setView('list');
            setEditing(null);
            await load();
        } catch (err) {
            notify.error(err);
        } finally {
            setSaving(false);
        }
    };

    const onDelete = async (row) => {
        if (!row.can_delete) return;
        const ok = await confirm({
            title: 'Delete page?',
            message: row.title || row.slug,
            confirmText: 'Delete',
            tone: 'danger',
        });
        if (!ok) return;
        try {
            await adminApi.websitePageDelete(row.id);
            notify.success('Page deleted.');
            await load();
        } catch (e) {
            notify.error(e);
        }
    };

    const langTabs = useMemo(() => languages || [], [languages]);

    if (loading && view === 'list' && rows.length === 0) {
        return <PageLoader label="Loading pages…" />;
    }

    if (view === 'form') {
        return (
            <div className="staff-page wp-page">
                <PageHeader
                    kicker="Website"
                    title={editing ? 'Edit page' : 'Add new page'}
                    description="Content is saved for every active language in one update."
                    crumbs={[
                        { label: 'Dashboard', to: '/admin' },
                        { label: 'Website' },
                        { label: 'Pages', to: '/admin/website/pages' },
                        { label: editing ? 'Edit' : 'Add' },
                    ]}
                    actions={
                        <button type="button" className="btn btn-primary rounded-2 px-4" onClick={backToList} disabled={saving}>
                            Back
                        </button>
                    }
                />

                <form onSubmit={onSubmit}>
                    <div className="wp-lang-tabs mb-3" role="tablist">
                        {langTabs.map((lang) => (
                            <button
                                key={lang.code}
                                type="button"
                                role="tab"
                                aria-selected={activeLang === lang.code}
                                className={`wp-lang-tab${activeLang === lang.code ? ' is-active' : ''}`}
                                onClick={() => setActiveLang(lang.code)}
                            >
                                <LangFlag code={lang.code} size={14} />
                                <span>{lang.name}</span>
                                {lang.code === defaultLang ? <em className="wp-lang-default">Default</em> : null}
                            </button>
                        ))}
                    </div>

                    <Panel title="Page content" hint={`Editing ${langTabs.find((l) => l.code === activeLang)?.name || activeLang}`}>
                        <FieldRow label="Title" required hint="Translatable">
                            <input
                                className="form-control"
                                value={current.title}
                                onChange={(e) => onTitleChange(e.target.value)}
                                placeholder="Title"
                                required={activeLang === defaultLang}
                            />
                        </FieldRow>
                        <FieldRow label="Link" required hint="Lowercase, numbers, hyphen only">
                            {canEditSlug ? (
                                <div className="input-group">
                                    <div className="input-group-prepend">
                                        <span className="input-group-text">{homeUrl}/</span>
                                    </div>
                                    <input
                                        className="form-control"
                                        value={slug}
                                        onChange={(e) => {
                                            setSlugLocked(true);
                                            setSlug(slugify(e.target.value));
                                        }}
                                        placeholder="page-slug"
                                        required
                                    />
                                </div>
                            ) : (
                                <input className="form-control" value={`${homeUrl}/${slug}`} disabled />
                            )}
                        </FieldRow>

                        {isContact ? (
                            <>
                                <FieldRow label="Short description" required>
                                    <textarea
                                        className="form-control"
                                        rows={3}
                                        value={current.contact?.description || ''}
                                        onChange={(e) => setContactField('description', e.target.value)}
                                        placeholder="Type here…"
                                    />
                                </FieldRow>
                                <FieldRow label="Address" required>
                                    <textarea
                                        className="form-control"
                                        rows={2}
                                        value={current.contact?.address || ''}
                                        onChange={(e) => setContactField('address', e.target.value)}
                                    />
                                </FieldRow>
                                <FieldRow label="Phone" required>
                                    <input
                                        className="form-control"
                                        value={current.contact?.phone || ''}
                                        onChange={(e) => setContactField('phone', e.target.value)}
                                    />
                                </FieldRow>
                                <FieldRow label="Email" required>
                                    <input
                                        className="form-control"
                                        type="email"
                                        value={current.contact?.email || ''}
                                        onChange={(e) => setContactField('email', e.target.value)}
                                    />
                                </FieldRow>
                            </>
                        ) : (
                            <FieldRow label="Add content" required>
                                <HtmlEditor
                                    key={`editor-${activeLang}-${editing?.id || 'new'}`}
                                    value={current.content || ''}
                                    onChange={(html) => setTranslationField('content', html)}
                                    placeholder="Content…"
                                />
                            </FieldRow>
                        )}
                    </Panel>

                    <Panel title="SEO fields" hint="Shared across languages">
                        <FieldRow label="Meta title">
                            <input
                                className="form-control"
                                value={meta.meta_title}
                                onChange={(e) => setMeta((m) => ({ ...m, meta_title: e.target.value }))}
                                placeholder="Title"
                            />
                        </FieldRow>
                        <FieldRow label="Meta description">
                            <textarea
                                className="form-control"
                                rows={3}
                                value={meta.meta_description}
                                onChange={(e) => setMeta((m) => ({ ...m, meta_description: e.target.value }))}
                                placeholder="Description"
                            />
                        </FieldRow>
                        <FieldRow label="Keywords" hint="Separated with comma">
                            <textarea
                                className="form-control"
                                rows={2}
                                value={meta.keywords}
                                onChange={(e) => setMeta((m) => ({ ...m, keywords: e.target.value }))}
                                placeholder="Keyword, Keyword"
                            />
                        </FieldRow>
                        <FieldRow label="Meta image">
                            <MediaField
                                value={meta.meta_image}
                                url={meta.meta_image_url}
                                onChange={(id, url) => setMeta((m) => ({ ...m, meta_image: id, meta_image_url: url }))}
                            />
                        </FieldRow>
                        <div className="appear-save">
                            <button type="submit" className="btn btn-primary rounded-2 px-4" disabled={saving}>
                                {saving ? 'Saving…' : editing ? 'Update page' : 'Create page'}
                            </button>
                        </div>
                    </Panel>
                </form>
            </div>
        );
    }

    return (
        <div className="staff-page wp-page">
            <PageHeader
                kicker="Website"
                title="Website pages"
                description="Manage policy, contact, and custom pages. Edit content per active language."
                crumbs={[
                    { label: 'Dashboard', to: '/admin' },
                    { label: 'Website' },
                    { label: 'Pages' },
                ]}
                actions={
                    <button type="button" className="btn btn-primary rounded-2 px-4" onClick={openCreate}>
                        Add new page
                    </button>
                }
            />

            <Panel title="All pages" flush hint={`${rows.length} page(s)`}>
                <div className="table-responsive">
                    <table className="table staff-table mb-0">
                        <thead>
                            <tr>
                                <th style={{ width: 48 }}>#</th>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Content</th>
                                <th>URL</th>
                                <th className="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.length === 0 ? (
                                <tr>
                                    <td colSpan={6} className="text-center text-muted py-5">
                                        No pages yet. Create your first page.
                                    </td>
                                </tr>
                            ) : (
                                rows.map((row, idx) => (
                                    <tr key={row.id}>
                                        <td className="text-muted">{idx + 1}</td>
                                        <td>
                                            <div className="ship-loc-name">{row.title || '—'}</div>
                                        </td>
                                        <td>
                                            <span className="staff-role-pill">{typeLabel(row.type)}</span>
                                        </td>
                                        <td>
                                            <span className={`staff-role-pill${row.has_content ? '' : ' text-muted'}`}>
                                                {row.has_content ? 'Saved' : 'Empty'}
                                            </span>
                                        </td>
                                        <td>
                                            <a href={row.url} target="_blank" rel="noreferrer" className="wp-url">
                                                /{row.slug}
                                            </a>
                                        </td>
                                        <td className="text-right">
                                            <div className="d-inline-flex gap-2">
                                                <button type="button" className="btn btn-soft-primary btn-sm" onClick={() => openEdit(row)}>
                                                    Edit
                                                </button>
                                                {row.can_delete ? (
                                                    <button
                                                        type="button"
                                                        className="btn btn-soft-danger btn-sm"
                                                        onClick={() => onDelete(row)}
                                                    >
                                                        Delete
                                                    </button>
                                                ) : null}
                                            </div>
                                        </td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </div>
            </Panel>
        </div>
    );
}

export default WebsitePagesPage;
