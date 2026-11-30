import React, { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import { Link, useNavigate, useParams } from 'react-router-dom';
import { adminApi } from '../../../api/client';
import CurrencyFlag from '../../../components/CurrencyFlag';
import LangFlag from '../../../components/LangFlag';
import PageHeader from '../../../components/PageHeader';
import { PageLoader } from '../../../components/ui';
import { useApp } from '../../../context/AppContext';
import { useConfirm } from '../../../ui/ConfirmContext';
import { notify } from '../../../ui/notify';
import {
    SetupDrawer,
    Field,
    Toggle,
    Panel,
    ListPager,
    EmptyTableRow,
    SearchableSelect,
    setupCrumbs,
    isActive,
    parseListResponse,
    drawerActions,
    emptyLanguageForm,
    emptyCurrencyForm,
} from './SetupShared';

function LanguageOptionRow({ lang }) {
    return (
        <span className="lang-option-row">
            <LangFlag code={lang.code} size={18} />
            <span className="lang-option-name">{lang.name}</span>
            <span className="lang-option-code">{lang.code}</span>
        </span>
    );
}

function CurrencyOptionRow({ currency }) {
    return (
        <span className="currency-option-row">
            <CurrencyFlag code={currency.code} symbol={currency.symbol} size={20} />
            <span className="currency-option-name">{currency.name}</span>
            <span className="currency-option-code">
                {currency.code}
                {currency.symbol ? ` · ${currency.symbol}` : ''}
            </span>
        </span>
    );
}

function msg(res, fallback) {
    return res?.data?.message || res?.message || fallback;
}

function SetupSearch({ value, onChange, placeholder, onKeyDown, className = '' }) {
    return (
        <div className={`setup-search ${className}`.trim()}>
            <span className="setup-search-icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                    <circle cx="11" cy="11" r="8" />
                    <path d="m21 21-4.35-4.35" />
                </svg>
            </span>
            <input
                type="search"
                className="form-control setup-search-input"
                placeholder={placeholder}
                value={value}
                onChange={onChange}
                onKeyDown={onKeyDown}
            />
        </div>
    );
}

function useDebouncedSearch(setSearch, delay = 300) {
    const [draft, setDraft] = useState('');

    useEffect(() => {
        const handle = window.setTimeout(() => {
            setSearch(draft.trim());
        }, delay);
        return () => window.clearTimeout(handle);
    }, [draft, delay, setSearch]);

    return [draft, setDraft];
}

// ——— Languages ———
export function LanguagesPage() {
    const { confirm } = useConfirm();
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [defaultSaving, setDefaultSaving] = useState(false);
    const [rows, setRows] = useState([]);
    const [meta, setMeta] = useState(null);
    const [allLanguages, setAllLanguages] = useState([]);
    const [defaultLang, setDefaultLang] = useState('');
    const [defaultPick, setDefaultPick] = useState('');
    const [search, setSearch] = useState('');
    const [searchDraft, setSearchDraft] = useDebouncedSearch(setSearch);
    const [page, setPage] = useState(1);
    const [drawerOpen, setDrawerOpen] = useState(false);
    const [editing, setEditing] = useState(null);
    const [form, setForm] = useState(emptyLanguageForm);

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupLanguages({
                search: search || undefined,
                page,
                per_page: 15,
            });
            const { rows: list, meta: pag, extraMeta } = parseListResponse(res);
            setRows(list);
            setMeta(pag);
            const def = extraMeta?.default_language || '';
            setDefaultLang(def);
            setDefaultPick(def);
            setAllLanguages(extraMeta?.all_languages || list);
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, [page, search]);

    useEffect(() => {
        load();
    }, [load]);

    useEffect(() => {
        setPage(1);
    }, [search]);

    const activeLanguageOptions = useMemo(() => {
        const source = allLanguages.length ? allLanguages : rows;
        return source.filter(
            (l) => isActive(l.status) || l.code === defaultLang || l.code === defaultPick
        );
    }, [allLanguages, rows, defaultLang, defaultPick]);

    const openCreate = () => {
        setEditing(null);
        setForm(emptyLanguageForm);
        setDrawerOpen(true);
    };

    const openEdit = (row) => {
        setEditing(row);
        setForm({
            name: row.name || '',
            code: row.code || '',
            app_lang_code: row.app_lang_code || '',
        });
        setDrawerOpen(true);
    };

    const closeDrawer = (force = false) => {
        if (saving && !force) return;
        setDrawerOpen(false);
        setEditing(null);
        setForm(emptyLanguageForm);
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        if (!form.name.trim() || !form.code.trim() || !form.app_lang_code.trim()) {
            notify.warning('Name, code and app language code are required.');
            return;
        }
        setSaving(true);
        try {
            const payload = {
                name: form.name.trim(),
                code: form.code.trim(),
                app_lang_code: form.app_lang_code.trim(),
            };
            if (editing) {
                await adminApi.setupLanguageUpdate(editing.id, payload);
                notify.success('Language updated successfully.');
            } else {
                await adminApi.setupLanguageCreate(payload);
                notify.success('Language created successfully.');
            }
            setSaving(false);
            closeDrawer(true);
            await load();
        } catch (err) {
            notify.error(err);
            setSaving(false);
        }
    };

    const onDelete = async (row) => {
        const ok = await confirm({
            title: 'Delete language?',
            message: `Remove “${row.name}” from the store?`,
            confirmText: 'Delete',
            tone: 'danger',
        });
        if (!ok) return;
        try {
            await adminApi.setupLanguageDelete(row.id);
            notify.success('Language deleted.');
            await load();
        } catch (err) {
            notify.error(err);
        }
    };

    const patchRow = (id, patch) => {
        setRows((prev) => prev.map((r) => (r.id === id ? { ...r, ...patch } : r)));
    };

    const onStatus = async (row, checked) => {
        const next = checked ? 1 : 0;
        patchRow(row.id, { status: next });
        try {
            await adminApi.setupLanguageStatus(row.id, { status: next });
            notify.success('Status updated.');
            await load();
        } catch (err) {
            notify.error(err);
            patchRow(row.id, { status: row.status });
        }
    };

    const onRtl = async (row, checked) => {
        const next = checked ? 1 : 0;
        patchRow(row.id, { rtl: next });
        try {
            await adminApi.setupLanguageRtl(row.id, { rtl: next });
            notify.success('RTL updated.');
            await load();
        } catch (err) {
            notify.error(err);
            patchRow(row.id, { rtl: row.rtl });
        }
    };

    const saveDefaultLanguage = async (e) => {
        e.preventDefault();
        if (!defaultPick) {
            notify.warning('Select a default language.');
            return;
        }
        setDefaultSaving(true);
        try {
            const { data: res } = await adminApi.setupDefaultLanguage({ code: defaultPick });
            const saved = res?.data?.default_language || res?.data?.code || defaultPick;
            notify.success(msg(res, 'Default language updated.'));
            setDefaultLang(saved);
            setDefaultPick(saved);
            await load();
        } catch (err) {
            notify.error(err);
        } finally {
            setDefaultSaving(false);
        }
    };

    const rowOffset = ((meta?.current_page ?? page) - 1) * (meta?.per_page ?? 15);

    const selectedDefault = useMemo(
        () => activeLanguageOptions.find((l) => l.code === defaultPick) || null,
        [activeLanguageOptions, defaultPick]
    );

    if (loading && rows.length === 0) return <PageLoader label="Loading languages…" />;

    return (
        <div className="staff-page setup-lang-page">
            <PageHeader
                kicker="Setup"
                title="Languages"
                description="Manage storefront languages, RTL, and translations."
                crumbs={setupCrumbs('Languages')}
                actions={
                    <button type="button" className="btn btn-primary rounded-2 px-4" onClick={openCreate}>
                        Add New Language
                    </button>
                }
            />

            <div className="row gutters-16 mb-4">
                <div className="col-lg-5 mb-3">
                    <div className="setup-card lang-default-card">
                        <div className="setup-card-head lang-default-card-head">
                            <div>
                                <h5 className="mb-0">System default language</h5>
                                <p className="lang-default-card-sub mb-0">Used for storefront &amp; admin fallbacks</p>
                            </div>
                            {selectedDefault && (
                                <span className="lang-default-preview">
                                    <LangFlag code={selectedDefault.code} size={22} />
                                </span>
                            )}
                        </div>
                        <div className="setup-card-body">
                            <form className="lang-default-form" onSubmit={saveDefaultLanguage}>
                                <SearchableSelect
                                    value={defaultPick}
                                    onChange={(val) => setDefaultPick(val)}
                                    options={activeLanguageOptions}
                                    placeholder="Select language…"
                                    searchPlaceholder="Type language name…"
                                    getOptionValue={(l) => String(l.code)}
                                    getOptionLabel={(l) => `${l.name} (${l.code})`}
                                    renderValue={(l) => <LanguageOptionRow lang={l} />}
                                    renderOption={(l) => <LanguageOptionRow lang={l} />}
                                />
                                <button type="submit" className="btn btn-primary lang-default-save" disabled={defaultSaving}>
                                    {defaultSaving ? 'Saving…' : 'Save default'}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <div className="col-lg-7 mb-3">
                    <div className="lang-tips">
                        <div className="lang-tip">
                            <span className="lang-tip-num">1</span>
                            <div>
                                <strong>Add a language</strong>
                                <p>Set name, code, and Flutter app lang code, then save.</p>
                            </div>
                        </div>
                        <div className="lang-tip">
                            <span className="lang-tip-num">2</span>
                            <div>
                                <strong>Pick the default</strong>
                                <p>Choose any active language above and click Save default.</p>
                            </div>
                        </div>
                        <div className="lang-tip">
                            <span className="lang-tip-num">3</span>
                            <div>
                                <strong>Translate content</strong>
                                <p>Use Manage Translations, Google Translate, or sync for the app.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <Panel
                title="All languages"
                className="setup-lang-panel"
                action={
                    <SetupSearch
                        value={searchDraft}
                        onChange={(e) => setSearchDraft(e.target.value)}
                        placeholder="Search name, code…"
                    />
                }
            >
                <div className="table-responsive">
                    <table className="table aiz-table mb-0 staff-table lang-table">
                        <thead>
                            <tr>
                                <th style={{ width: 48 }}>#</th>
                                <th>Language</th>
                                <th>Code</th>
                                <th>App code</th>
                                <th>RTL</th>
                                <th>Status</th>
                                <th className="text-right">Options</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.length === 0 && <EmptyTableRow colSpan={7} message="No languages found." />}
                            {rows.map((row, idx) => {
                                const isDefault = defaultLang === row.code;
                                const canDelete = row.code !== 'en' && !isDefault;
                                return (
                                    <tr key={row.id} className={isDefault ? 'lang-row-default' : undefined}>
                                        <td className="text-muted fs-13">{rowOffset + idx + 1}</td>
                                        <td>
                                            <div className="lang-name-cell">
                                                <LangFlag code={row.code} size={22} className="lang-name-flag" />
                                                <div className="lang-name-meta">
                                                    <span className="lang-name-text">{row.name}</span>
                                                    {isDefault && <span className="lang-default-badge">Default</span>}
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span className="lang-code-pill">{row.code}</span>
                                        </td>
                                        <td className="text-muted fs-13">{row.app_lang_code}</td>
                                        <td>
                                            <Toggle
                                                label=""
                                                checked={isActive(row.rtl)}
                                                onChange={(v) => onRtl(row, v)}
                                            />
                                        </td>
                                        <td>
                                            <Toggle
                                                label=""
                                                checked={isActive(row.status)}
                                                onChange={(v) => onStatus(row, v)}
                                                disabled={isDefault}
                                            />
                                        </td>
                                        <td className="text-right text-nowrap">
                                            <div className="lang-row-actions">
                                                <Link
                                                    to={`/admin/setup/languages/${row.id}/translations`}
                                                    className="btn btn-soft-primary btn-sm"
                                                >
                                                    Translations
                                                </Link>
                                                <button
                                                    type="button"
                                                    className="btn btn-soft-secondary btn-sm"
                                                    onClick={() => openEdit(row)}
                                                    title="Edit"
                                                >
                                                    Edit
                                                </button>
                                                {canDelete && (
                                                    <button
                                                        type="button"
                                                        className="btn btn-soft-danger btn-sm"
                                                        onClick={() => onDelete(row)}
                                                    >
                                                        Delete
                                                    </button>
                                                )}
                                            </div>
                                        </td>
                                    </tr>
                                );
                            })}
                        </tbody>
                    </table>
                </div>
                <ListPager meta={meta} page={page} setPage={setPage} />
            </Panel>

            <SetupDrawer open={drawerOpen} title={editing ? 'Edit language' : 'Add language'} onClose={closeDrawer}>
                <form onSubmit={onSubmit}>
                    <Field label="Name" required>
                        <input
                            className="form-control"
                            value={form.name}
                            onChange={(e) => setForm((f) => ({ ...f, name: e.target.value }))}
                            placeholder="e.g. English"
                            autoComplete="off"
                        />
                    </Field>
                    <Field label="Code" required hint="ISO language code used in the storefront.">
                        <div className="lang-code-field">
                            <input
                                className="form-control"
                                value={form.code}
                                onChange={(e) => setForm((f) => ({ ...f, code: e.target.value }))}
                                disabled={editing?.code === 'en'}
                                placeholder="e.g. en"
                                autoComplete="off"
                            />
                            {form.code ? <LangFlag code={form.code} size={22} /> : null}
                        </div>
                    </Field>
                    <Field label="Flutter app lang code" required>
                        <input
                            className="form-control"
                            value={form.app_lang_code}
                            onChange={(e) => setForm((f) => ({ ...f, app_lang_code: e.target.value }))}
                            placeholder="e.g. en"
                            autoComplete="off"
                        />
                    </Field>
                    {drawerActions({ saving, onCancel: closeDrawer })}
                </form>
            </SetupDrawer>
        </div>
    );
}

// ——— Language translations ———
export function LanguageTranslationsPage() {
    const { id } = useParams();
    const navigate = useNavigate();
    const { refreshTranslations, locale } = useApp();
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [googleLoading, setGoogleLoading] = useState(false);
    const [syncLoading, setSyncLoading] = useState(false);
    const [language, setLanguage] = useState(null);
    const [rows, setRows] = useState([]);
    const [pagination, setPagination] = useState(null);
    const [page, setPage] = useState(1);
    const [searchDraft, setSearchDraft] = useState('');
    const [search, setSearch] = useState('');
    const [values, setValues] = useState({});
    const [dirtyCount, setDirtyCount] = useState(0);
    const dirtyRef = useRef({});

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupLanguageTranslations(id, {
                search: search || undefined,
                page,
                per_page: 50,
            });
            const payload = res?.data ?? res;
            setLanguage(payload?.language ?? null);
            const list = payload?.rows ?? [];
            setRows(list);
            setPagination(payload?.pagination ?? null);
            setValues((prev) => {
                const merged = { ...prev };
                list.forEach((row) => {
                    if (!dirtyRef.current[row.lang_key]) {
                        merged[row.lang_key] = row.value ?? '';
                    }
                });
                return merged;
            });
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, [id, page, search]);

    useEffect(() => {
        load();
    }, [load]);

    const applySearch = () => {
        setPage(1);
        setSearch(searchDraft.trim());
    };

    const onValueChange = (langKey, next) => {
        setValues((v) => ({ ...v, [langKey]: next }));
        if (!dirtyRef.current[langKey]) {
            dirtyRef.current[langKey] = true;
            setDirtyCount(Object.keys(dirtyRef.current).length);
        }
    };

    const onSave = async (e) => {
        e.preventDefault();
        const payload = {};
        Object.keys(dirtyRef.current).forEach((key) => {
            payload[key] = values[key] ?? '';
        });
        if (!Object.keys(payload).length) {
            notify.warning('No translation changes to save.');
            return;
        }
        setSaving(true);
        try {
            const { data: res } = await adminApi.setupLanguageTranslationsSave(id, { values: payload });
            notify.success(msg(res, 'Translations saved.'));
            dirtyRef.current = {};
            setDirtyCount(0);
            await load();
            // Refresh SPA UI strings when the edited language is active (or English fallback).
            if (!language?.code || language.code === locale || language.code === 'en') {
                await refreshTranslations(locale);
            }
        } catch (err) {
            notify.error(err);
        } finally {
            setSaving(false);
        }
    };

    const onGoogleTranslate = async () => {
        if (language?.code === 'en') return;
        setGoogleLoading(true);
        try {
            const { data: res } = await adminApi.setupLanguageTranslationsGoogle(id);
            notify.success(msg(res, 'Google Translate finished.'));
            dirtyRef.current = {};
            setDirtyCount(0);
            await load();
            if (language?.code === locale) {
                await refreshTranslations(locale);
            }
        } catch (err) {
            notify.error(err);
        } finally {
            setGoogleLoading(false);
        }
    };

    const onSyncApp = async () => {
        setSyncLoading(true);
        try {
            const { data: res } = await adminApi.setupLanguageTranslationsSync(id);
            notify.success(msg(res, 'App translations synced.'));
        } catch (err) {
            notify.error(err);
        } finally {
            setSyncLoading(false);
        }
    };

    const onExportArb = async () => {
        try {
            const { data } = await adminApi.setupLanguageTranslationsExportArb(id);
            const blob = data instanceof Blob ? data : new Blob([data]);
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            const fileCode = language?.app_lang_code || language?.code || 'lang';
            link.href = url;
            link.download = `app_${fileCode}.arb`;
            document.body.appendChild(link);
            link.click();
            link.remove();
            URL.revokeObjectURL(url);
        } catch (err) {
            notify.error(err);
        }
    };

    const rowOffset = ((pagination?.current_page ?? page) - 1) * (pagination?.per_page ?? 50);
    const crumbs = setupCrumbs({ label: 'Languages', to: '/admin/setup/languages' }, 'Translations');
    const isEnglish = language?.code === 'en';

    if (loading && !language) return <PageLoader label="Loading translations…" />;

    return (
        <div className="staff-page setup-lang-page trans-page">
            <PageHeader
                kicker="Setup · Languages"
                title={language?.name ? `${language.name} translations` : 'Translations'}
                description="Edit website text for this language. Save to apply on the admin & storefront."
                crumbs={crumbs}
                actions={
                    <button type="button" className="btn btn-light rounded-2" onClick={() => navigate('/admin/setup/languages')}>
                        ← Back
                    </button>
                }
            />

            <div className="trans-tools mb-4">
                {!isEnglish && (
                    <div className="trans-tool-card">
                        <div className="trans-tool-body">
                            <h6>Translate by Google</h6>
                            <p>Auto-fill empty keys from English using Google Translate.</p>
                        </div>
                        <button
                            type="button"
                            className="btn btn-primary btn-sm"
                            disabled={googleLoading}
                            onClick={onGoogleTranslate}
                        >
                            {googleLoading ? 'Translating…' : 'Run Google Translate'}
                        </button>
                    </div>
                )}
                <div className="trans-tool-card">
                    <div className="trans-tool-body">
                        <h6>Sync for Flutter app</h6>
                        <p>
                            Copies these website strings into the <strong>mobile app</strong> translation table
                            (not used by this React admin UI).
                        </p>
                    </div>
                    <button type="button" className="btn btn-dark btn-sm" disabled={syncLoading} onClick={onSyncApp}>
                        {syncLoading ? 'Syncing…' : 'Sync for app'}
                    </button>
                </div>
                <div className="trans-tool-card">
                    <div className="trans-tool-body">
                        <h6>Export ARB file</h6>
                        <p>
                            Downloads a Flutter <code>.arb</code> localization file from the <strong>app</strong>{' '}
                            translations (run Sync first if you just edited values here).
                        </p>
                    </div>
                    <button type="button" className="btn btn-outline-dark btn-sm" onClick={onExportArb}>
                        Export .arb
                    </button>
                </div>
            </div>

            {!isEnglish && (
                <div className="trans-note mb-4">
                    Google Translate can take a while. Keep this tab open until it finishes.
                </div>
            )}

            <form onSubmit={onSave} className="trans-editor">
                <div className="trans-editor-head">
                    <div>
                        <h5 className="mb-0">String list</h5>
                        <p className="trans-editor-sub mb-0">
                            {dirtyCount > 0 ? (
                                <span className="trans-dirty">{dirtyCount} unsaved change{dirtyCount === 1 ? '' : 's'}</span>
                            ) : (
                                'Search a key, edit the value, then save.'
                            )}
                        </p>
                    </div>
                    <SetupSearch
                        value={searchDraft}
                        onChange={(e) => setSearchDraft(e.target.value)}
                        placeholder="Search key or English text…"
                        onKeyDown={(e) => {
                            if (e.key === 'Enter') {
                                e.preventDefault();
                                applySearch();
                            }
                        }}
                    />
                </div>

                <div className="trans-list">
                    {rows.length === 0 && (
                        <div className="trans-empty">No translation keys found for this search.</div>
                    )}
                    {rows.map((row, idx) => {
                        const dirty = !!dirtyRef.current[row.lang_key];
                        return (
                            <div className={`trans-row${dirty ? ' is-dirty' : ''}`} key={row.lang_key}>
                                <div className="trans-row-index">{rowOffset + idx + 1}</div>
                                <div className="trans-row-key">
                                    <div className="trans-row-english">{row.english || row.lang_key}</div>
                                    <code className="trans-row-code">{row.lang_key}</code>
                                </div>
                                <div className="trans-row-value">
                                    <label className="trans-row-label" htmlFor={`tr-${row.lang_key}`}>
                                        {isEnglish ? 'English value' : `${language?.name || 'Translated'} value`}
                                    </label>
                                    <input
                                        id={`tr-${row.lang_key}`}
                                        type="text"
                                        className="trans-input"
                                        value={values[row.lang_key] ?? ''}
                                        onChange={(e) => onValueChange(row.lang_key, e.target.value)}
                                        placeholder="Enter translation…"
                                    />
                                </div>
                            </div>
                        );
                    })}
                </div>

                <div className="trans-editor-foot">
                    <ListPager meta={pagination} page={page} setPage={setPage} />
                    <button type="submit" className="btn btn-primary px-4 trans-save-btn" disabled={saving || dirtyCount === 0}>
                        {saving ? 'Saving…' : dirtyCount > 0 ? `Save ${dirtyCount} change${dirtyCount === 1 ? '' : 's'}` : 'Save translations'}
                    </button>
                </div>
            </form>
        </div>
    );
}

// ——— Currency ———
export function CurrencyPage() {
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [settingsSaving, setSettingsSaving] = useState(false);
    const [rows, setRows] = useState([]);
    const [meta, setMeta] = useState(null);
    const [extraMeta, setExtraMeta] = useState(null);
    const [search, setSearch] = useState('');
    const [searchDraft, setSearchDraft] = useDebouncedSearch(setSearch);
    const [page, setPage] = useState(1);
    const [drawerOpen, setDrawerOpen] = useState(false);
    const [editing, setEditing] = useState(null);
    const [form, setForm] = useState(emptyCurrencyForm);
    const [settings, setSettings] = useState({
        system_default_currency: '',
        symbol_format: '1',
        decimal_separator: '1',
        no_of_decimals: '2',
    });

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupCurrencies({ search: search || undefined, page, per_page: 15 });
            const { rows: list, meta: pag, extraMeta: em } = parseListResponse(res);
            setRows(list);
            setMeta(pag);
            setExtraMeta(em);
            if (em?.settings) {
                setSettings({
                    system_default_currency:
                        em.settings.system_default_currency != null ? String(em.settings.system_default_currency) : '',
                    symbol_format: String(em.settings.symbol_format ?? '1'),
                    decimal_separator: String(em.settings.decimal_separator ?? '1'),
                    no_of_decimals: String(em.settings.no_of_decimals ?? '2'),
                });
            }
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, [page, search]);

    useEffect(() => {
        load();
    }, [load]);

    useEffect(() => {
        setPage(1);
    }, [search]);

    const openCreate = () => {
        setEditing(null);
        setForm(emptyCurrencyForm);
        setDrawerOpen(true);
    };

    const openEdit = (row) => {
        setEditing(row);
        setForm({
            name: row.name || '',
            symbol: row.symbol || '',
            code: row.code || '',
            exchange_rate: row.exchange_rate != null ? String(row.exchange_rate) : '',
        });
        setDrawerOpen(true);
    };

    const closeDrawer = (force = false) => {
        if (saving && !force) return;
        setDrawerOpen(false);
        setEditing(null);
        setForm(emptyCurrencyForm);
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            const payload = {
                name: form.name.trim(),
                symbol: form.symbol.trim(),
                code: form.code.trim(),
                exchange_rate: Number(form.exchange_rate),
            };
            if (editing) {
                await adminApi.setupCurrencyUpdate(editing.id, payload);
                notify.success('Currency updated.');
            } else {
                await adminApi.setupCurrencyCreate(payload);
                notify.success('Currency created.');
            }
            setSaving(false);
            closeDrawer(true);
            await load();
        } catch (err) {
            notify.error(err);
            setSaving(false);
        }
    };

    const patchRow = (rowId, patch) => {
        setRows((prev) => prev.map((r) => (r.id === rowId ? { ...r, ...patch } : r)));
    };

    const onStatus = async (row, checked) => {
        const next = checked ? 1 : 0;
        patchRow(row.id, { status: next });
        try {
            await adminApi.setupCurrencyStatus(row.id, { status: next });
            notify.success('Currency status updated.');
            await load();
        } catch (err) {
            notify.error(err);
            patchRow(row.id, { status: row.status });
        }
    };

    const saveSettings = async (e) => {
        e.preventDefault();
        setSettingsSaving(true);
        try {
            const { data: res } = await adminApi.setupCurrencySettingsUpdate({
                system_default_currency: settings.system_default_currency ? Number(settings.system_default_currency) : null,
                symbol_format: Number(settings.symbol_format),
                decimal_separator: Number(settings.decimal_separator),
                no_of_decimals: Number(settings.no_of_decimals),
            });
            notify.success(msg(res, 'Currency settings saved.'));
            await load();
        } catch (err) {
            notify.error(err);
        } finally {
            setSettingsSaving(false);
        }
    };

    const currencyOptions = extraMeta?.all_currencies?.length
        ? extraMeta.all_currencies
        : extraMeta?.active_currencies || [];
    const defaultCurrencyOptions = (currencyOptions.length ? currencyOptions : rows).filter(
        (c) => isActive(c.status) || String(c.id) === String(settings.system_default_currency)
    );
    const selectedDefault = useMemo(
        () => defaultCurrencyOptions.find((c) => String(c.id) === String(settings.system_default_currency)) || null,
        [defaultCurrencyOptions, settings.system_default_currency]
    );
    const activeCount = useMemo(() => rows.filter((r) => isActive(r.status)).length, [rows]);

    if (loading && rows.length === 0) return <PageLoader label="Loading currencies…" />;

    return (
        <div className="staff-page setup-currency-page">
            <PageHeader
                kicker="Setup"
                title="Currency"
                description="Exchange rates, symbols, and storefront price formatting."
                crumbs={setupCrumbs('Currency')}
                actions={
                    <button type="button" className="btn btn-primary rounded-2 px-4" onClick={openCreate}>
                        Add currency
                    </button>
                }
            />

            <div className="row gutters-16 mb-4">
                <div className="col-md-4 mb-3">
                    <div className="staff-stat">
                        <div className="staff-stat-label">Currencies</div>
                        <div className="staff-stat-value">{meta?.total ?? rows.length}</div>
                    </div>
                </div>
                <div className="col-md-4 mb-3">
                    <div className="staff-stat">
                        <div className="staff-stat-label">Active on this page</div>
                        <div className="staff-stat-value">{activeCount}</div>
                    </div>
                </div>
                <div className="col-md-4 mb-3">
                    <div className="staff-stat">
                        <div className="staff-stat-label">System default</div>
                        <div className="currency-default-stat">
                            {selectedDefault ? (
                                <>
                                    <CurrencyFlag code={selectedDefault.code} symbol={selectedDefault.symbol} size={24} />
                                    <div>
                                        <div className="fw-800">{selectedDefault.code}</div>
                                        <div className="text-muted fs-12">{selectedDefault.name}</div>
                                    </div>
                                </>
                            ) : (
                                <span className="text-muted fs-13">Not set</span>
                            )}
                        </div>
                    </div>
                </div>
            </div>

            <div className="row gutters-16">
                <div className="col-xl-8 mb-3">
                    <Panel
                        title="All currencies"
                        className="staff-panel"
                        action={
                            <SetupSearch
                                value={searchDraft}
                                onChange={(e) => setSearchDraft(e.target.value)}
                                placeholder="Search name, code…"
                            />
                        }
                    >
                        <div className="table-responsive">
                            <table className="table aiz-table mb-0 staff-table currency-table">
                                <thead>
                                    <tr>
                                        <th>Currency</th>
                                        <th>Symbol</th>
                                        <th>Code</th>
                                        <th>Rate</th>
                                        <th>Status</th>
                                        <th className="text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {rows.length === 0 && <EmptyTableRow colSpan={6} message="No currencies yet." />}
                                    {rows.map((row) => {
                                        const isDefault = String(row.id) === String(settings.system_default_currency);
                                        return (
                                            <tr key={row.id} className={isDefault ? 'currency-row-default' : undefined}>
                                                <td>
                                                    <div className="currency-name-cell">
                                                        <span className="currency-flag-wrap">
                                                            <CurrencyFlag code={row.code} symbol={row.symbol} size={24} />
                                                        </span>
                                                        <div className="currency-name-meta">
                                                            <span className="currency-name-text">{row.name}</span>
                                                            {isDefault && <span className="lang-default-badge">Default</span>}
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span className="currency-symbol-pill">{row.symbol}</span>
                                                </td>
                                                <td>
                                                    <span className="lang-code-pill">{row.code}</span>
                                                </td>
                                                <td className="fw-700">{row.exchange_rate}</td>
                                                <td>
                                                    <Toggle
                                                        label=""
                                                        checked={isActive(row.status)}
                                                        onChange={(v) => onStatus(row, v)}
                                                        disabled={isDefault}
                                                    />
                                                </td>
                                                <td className="text-right">
                                                    <button
                                                        type="button"
                                                        className="btn btn-soft-primary btn-sm"
                                                        onClick={() => openEdit(row)}
                                                    >
                                                        Edit
                                                    </button>
                                                </td>
                                            </tr>
                                        );
                                    })}
                                </tbody>
                            </table>
                        </div>
                        <ListPager meta={meta} page={page} setPage={setPage} />
                    </Panel>
                </div>
                <div className="col-xl-4 mb-3">
                    <div className="setup-card setup-currency-settings">
                        <div className="setup-card-head lang-default-card-head">
                            <div>
                                <h5 className="mb-0">Currency settings</h5>
                                <p className="lang-default-card-sub mb-0">Default currency &amp; price display format</p>
                            </div>
                            {selectedDefault && (
                                <span className="lang-default-preview">
                                    <CurrencyFlag code={selectedDefault.code} symbol={selectedDefault.symbol} size={22} />
                                </span>
                            )}
                        </div>
                        <div className="setup-card-body">
                            <form onSubmit={saveSettings} className="lang-default-form">
                                <Field label="System default currency">
                                    <SearchableSelect
                                        value={settings.system_default_currency}
                                        onChange={(val) => setSettings((s) => ({ ...s, system_default_currency: val }))}
                                        options={defaultCurrencyOptions}
                                        placeholder="Select…"
                                        searchPlaceholder="Type currency name or code…"
                                        getOptionValue={(c) => String(c.id)}
                                        getOptionLabel={(c) => `${c.name} (${c.code}) ${c.symbol || ''}`.trim()}
                                        renderValue={(c) => <CurrencyOptionRow currency={c} />}
                                        renderOption={(c) => <CurrencyOptionRow currency={c} />}
                                    />
                                </Field>
                                <Field label="Symbol format">
                                    <SearchableSelect
                                        value={settings.symbol_format}
                                        onChange={(val) => setSettings((s) => ({ ...s, symbol_format: val }))}
                                        options={[
                                            { value: '1', label: '$1,234.56' },
                                            { value: '2', label: '1,234.56$' },
                                            { value: '3', label: '$ 1,234.56' },
                                            { value: '4', label: '1,234.56 $' },
                                        ]}
                                        placeholder="Select…"
                                        searchPlaceholder="Search format…"
                                    />
                                </Field>
                                <Field label="Decimal separator">
                                    <SearchableSelect
                                        value={settings.decimal_separator}
                                        onChange={(val) => setSettings((s) => ({ ...s, decimal_separator: val }))}
                                        options={[
                                            { value: '1', label: '1,234.56' },
                                            { value: '2', label: '1.234,56' },
                                        ]}
                                        placeholder="Select…"
                                        searchPlaceholder="Search…"
                                    />
                                </Field>
                                <Field label="Decimal places">
                                    <SearchableSelect
                                        value={settings.no_of_decimals}
                                        onChange={(val) => setSettings((s) => ({ ...s, no_of_decimals: val }))}
                                        options={[
                                            { value: '0', label: '12345' },
                                            { value: '1', label: '1234.5' },
                                            { value: '2', label: '123.45' },
                                            { value: '3', label: '12.345' },
                                        ]}
                                        placeholder="Select…"
                                        searchPlaceholder="Search…"
                                    />
                                </Field>
                                <button type="submit" className="btn btn-primary lang-default-save" disabled={settingsSaving}>
                                    {settingsSaving ? 'Saving…' : 'Save settings'}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <SetupDrawer open={drawerOpen} title={editing ? 'Edit currency' : 'Add currency'} onClose={closeDrawer}>
                <form onSubmit={onSubmit} className="staff-form-grid">
                    <Field label="Name" required>
                        <input
                            className="form-control"
                            value={form.name}
                            onChange={(e) => setForm((f) => ({ ...f, name: e.target.value }))}
                            placeholder="e.g. Bangladeshi Taka"
                        />
                    </Field>
                    <Field label="Symbol" required>
                        <input
                            className="form-control"
                            value={form.symbol}
                            onChange={(e) => setForm((f) => ({ ...f, symbol: e.target.value }))}
                            placeholder="৳"
                        />
                    </Field>
                    <Field label="Code" required>
                        <div className="lang-code-field">
                            <input
                                className="form-control"
                                value={form.code}
                                onChange={(e) => setForm((f) => ({ ...f, code: e.target.value.toUpperCase() }))}
                                placeholder="BDT"
                            />
                            {form.code ? <CurrencyFlag code={form.code} symbol={form.symbol} size={24} /> : null}
                        </div>
                    </Field>
                    <Field label="Exchange rate" required hint="Relative to your system default currency.">
                        <input
                            type="number"
                            step="any"
                            min="0"
                            className="form-control"
                            value={form.exchange_rate}
                            onChange={(e) => setForm((f) => ({ ...f, exchange_rate: e.target.value }))}
                            placeholder="1"
                        />
                    </Field>
                    {drawerActions({ saving, onCancel: closeDrawer })}
                </form>
            </SetupDrawer>
        </div>
    );
}