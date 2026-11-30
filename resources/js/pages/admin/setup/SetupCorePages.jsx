import React, { useCallback, useEffect, useMemo, useState } from 'react';
import { adminApi } from '../../../api/client';
import PageHeader from '../../../components/PageHeader';
import { PageLoader } from '../../../components/ui';
import { useConfirm } from '../../../ui/ConfirmContext';
import { notify } from '../../../ui/notify';
import {
    SetupDrawer,
    Field,
    Toggle,
    Panel,
    StatusBadge,
    ListPager,
    EmptyTableRow,
    setupCrumbs,
    isActive,
    parseListResponse,
    drawerActions,
    emptyTaxForm,
    emptyPickupForm,
} from './SetupShared';

export { LanguagesPage, CurrencyPage, LanguageTranslationsPage } from './SetupLanguageCurrencyPages';

function msg(res, fallback) {
    return res?.data?.message || fallback;
}

// ——— Tax ———
export function TaxPage() {
    const { confirm } = useConfirm();
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [rows, setRows] = useState([]);
    const [meta, setMeta] = useState(null);
    const [page, setPage] = useState(1);
    const [drawerOpen, setDrawerOpen] = useState(false);
    const [editing, setEditing] = useState(null);
    const [form, setForm] = useState(emptyTaxForm);

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupTaxes({ page, per_page: 15 });
            const { rows: list, meta: pag } = parseListResponse(res);
            setRows(list);
            setMeta(pag);
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, [page]);

    useEffect(() => {
        load();
    }, [load]);

    const closeDrawer = (force = false) => {
        if (saving && !force) return;
        setDrawerOpen(false);
        setEditing(null);
        setForm(emptyTaxForm);
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        if (!form.name.trim()) {
            notify.warning('Name is required.');
            return;
        }
        setSaving(true);
        try {
            if (editing) {
                await adminApi.setupTaxUpdate(editing.id, { name: form.name.trim() });
                notify.success('Tax updated.');
            } else {
                await adminApi.setupTaxCreate({ name: form.name.trim() });
                notify.success('Tax created.');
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
        const ok = await confirm({ title: 'Delete tax?', message: `Remove “${row.name}”?`, confirmText: 'Delete', tone: 'danger' });
        if (!ok) return;
        try {
            await adminApi.setupTaxDelete(row.id);
            notify.success('Tax deleted.');
            await load();
        } catch (err) {
            notify.error(err);
        }
    };

    const onToggleStatus = async (row) => {
        try {
            await adminApi.setupTaxStatus(row.id, {});
            notify.success('Tax status updated.');
            await load();
        } catch (err) {
            notify.error(err);
        }
    };

    if (loading && rows.length === 0) return <PageLoader label="Loading taxes…" />;

    return (
        <div className="staff-page">
            <PageHeader
                kicker="Setup"
                title="Vat & TAX"
                description="Define tax names applied to products and checkout."
                crumbs={setupCrumbs('Vat & TAX')}
                actions={
                    <button
                        type="button"
                        className="btn btn-primary rounded-2 px-4"
                        onClick={() => {
                            setEditing(null);
                            setForm(emptyTaxForm);
                            setDrawerOpen(true);
                        }}
                    >
                        Add tax
                    </button>
                }
            />
            <Panel title="Tax list">
                <div className="table-responsive">
                    <table className="table aiz-table mb-0 staff-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Status</th>
                                <th className="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.length === 0 && <EmptyTableRow colSpan={3} message="No taxes defined." />}
                            {rows.map((row) => (
                                <tr key={row.id}>
                                    <td className="fw-600">{row.name}</td>
                                    <td>
                                        <button type="button" className="btn btn-link p-0 border-0" onClick={() => onToggleStatus(row)}>
                                            <StatusBadge active={isActive(row.tax_status)} />
                                        </button>
                                    </td>
                                    <td className="text-right text-nowrap">
                                        <button
                                            type="button"
                                            className="btn btn-soft-primary btn-sm mr-1"
                                            onClick={() => {
                                                setEditing(row);
                                                setForm({ name: row.name || '' });
                                                setDrawerOpen(true);
                                            }}
                                        >
                                            Edit
                                        </button>
                                        <button type="button" className="btn btn-soft-danger btn-sm" onClick={() => onDelete(row)}>
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
                <ListPager meta={meta} page={page} setPage={setPage} />
            </Panel>
            <SetupDrawer open={drawerOpen} title={editing ? 'Edit tax' : 'Add tax'} onClose={closeDrawer}>
                <form onSubmit={onSubmit}>
                    <Field label="Name" required>
                        <input className="form-control" value={form.name} onChange={(e) => setForm({ name: e.target.value })} />
                    </Field>
                    {drawerActions({ saving, onCancel: closeDrawer })}
                </form>
            </SetupDrawer>
        </div>
    );
}

// ——— Pickup points ———
export function PickupPointsPage() {
    const { confirm } = useConfirm();
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [rows, setRows] = useState([]);
    const [meta, setMeta] = useState(null);
    const [staffs, setStaffs] = useState([]);
    const [search, setSearch] = useState('');
    const [page, setPage] = useState(1);
    const [drawerOpen, setDrawerOpen] = useState(false);
    const [editing, setEditing] = useState(null);
    const [form, setForm] = useState(emptyPickupForm);

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupPickupPoints({ search: search || undefined, page, per_page: 15 });
            const { rows: list, meta: pag, extraMeta } = parseListResponse(res);
            setRows(list);
            setMeta(pag);
            setStaffs(extraMeta?.staffs || []);
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, [page, search]);

    useEffect(() => {
        load();
    }, [load]);

    const closeDrawer = (force = false) => {
        if (saving && !force) return;
        setDrawerOpen(false);
        setEditing(null);
        setForm(emptyPickupForm);
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            const payload = {
                name: form.name.trim(),
                address: form.address.trim(),
                phone: form.phone.trim() || null,
                pick_up_status: form.pick_up_status ? 1 : 0,
                staff_id: form.staff_id ? Number(form.staff_id) : null,
            };
            if (editing) {
                await adminApi.setupPickupPointUpdate(editing.id, payload);
                notify.success('Pickup point updated.');
            } else {
                await adminApi.setupPickupPointCreate(payload);
                notify.success('Pickup point created.');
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
        const ok = await confirm({ title: 'Delete pickup point?', message: `Remove “${row.name}”?`, confirmText: 'Delete', tone: 'danger' });
        if (!ok) return;
        try {
            await adminApi.setupPickupPointDelete(row.id);
            notify.success('Pickup point deleted.');
            await load();
        } catch (err) {
            notify.error(err);
        }
    };

    if (loading && rows.length === 0) return <PageLoader label="Loading pickup points…" />;

    return (
        <div className="staff-page">
            <PageHeader
                kicker="Setup"
                title="Pickup points"
                description="In-store or counter locations customers can collect orders from."
                crumbs={setupCrumbs('Pickup points')}
                actions={
                    <button
                        type="button"
                        className="btn btn-primary rounded-2 px-4"
                        onClick={() => {
                            setEditing(null);
                            setForm(emptyPickupForm);
                            setDrawerOpen(true);
                        }}
                    >
                        Add pickup point
                    </button>
                }
            />
            <Panel
                title="Locations"
                action={
                    <input
                        type="search"
                        className="form-control form-control-sm staff-search"
                        placeholder="Search…"
                        value={search}
                        onChange={(e) => {
                            setPage(1);
                            setSearch(e.target.value);
                        }}
                    />
                }
            >
                <div className="table-responsive">
                    <table className="table aiz-table mb-0 staff-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Address</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th className="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.length === 0 && <EmptyTableRow colSpan={5} message="No pickup points." />}
                            {rows.map((row) => (
                                <tr key={row.id}>
                                    <td className="fw-600">{row.name}</td>
                                    <td className="text-muted fs-13">{row.address}</td>
                                    <td>{row.phone || '—'}</td>
                                    <td>
                                        <StatusBadge active={isActive(row.pick_up_status)} />
                                    </td>
                                    <td className="text-right text-nowrap">
                                        <button
                                            type="button"
                                            className="btn btn-soft-primary btn-sm mr-1"
                                            onClick={() => {
                                                setEditing(row);
                                                setForm({
                                                    name: row.name || '',
                                                    address: row.address || '',
                                                    phone: row.phone || '',
                                                    pick_up_status: isActive(row.pick_up_status),
                                                    staff_id: row.staff_id ? String(row.staff_id) : '',
                                                });
                                                setDrawerOpen(true);
                                            }}
                                        >
                                            Edit
                                        </button>
                                        <button type="button" className="btn btn-soft-danger btn-sm" onClick={() => onDelete(row)}>
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
                <ListPager meta={meta} page={page} setPage={setPage} />
            </Panel>
            <SetupDrawer open={drawerOpen} title={editing ? 'Edit pickup point' : 'Add pickup point'} onClose={closeDrawer}>
                <form onSubmit={onSubmit}>
                    <Field label="Name" required>
                        <input className="form-control" value={form.name} onChange={(e) => setForm((f) => ({ ...f, name: e.target.value }))} />
                    </Field>
                    <Field label="Address" required>
                        <textarea className="form-control" rows={3} value={form.address} onChange={(e) => setForm((f) => ({ ...f, address: e.target.value }))} />
                    </Field>
                    <Field label="Phone">
                        <input className="form-control" value={form.phone} onChange={(e) => setForm((f) => ({ ...f, phone: e.target.value }))} />
                    </Field>
                    <Field label="Assigned staff">
                        <select className="form-control" value={form.staff_id} onChange={(e) => setForm((f) => ({ ...f, staff_id: e.target.value }))}>
                            <option value="">None</option>
                            {staffs.map((s) => (
                                <option key={s.id} value={s.id}>
                                    {s.name}
                                </option>
                            ))}
                        </select>
                    </Field>
                    <Toggle label="Pickup enabled" checked={form.pick_up_status} onChange={(v) => setForm((f) => ({ ...f, pick_up_status: v }))} />
                    {drawerActions({ saving, onCancel: closeDrawer })}
                </form>
            </SetupDrawer>
        </div>
    );
}

const SMTP_KEYS = ['MAIL_DRIVER', 'MAIL_HOST', 'MAIL_PORT', 'MAIL_USERNAME', 'MAIL_PASSWORD', 'MAIL_ENCRYPTION', 'MAIL_FROM_ADDRESS', 'MAIL_FROM_NAME'];

export function SmtpSettingsPage() {
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [testing, setTesting] = useState(false);
    const [form, setForm] = useState({});
    const [testEmail, setTestEmail] = useState('');

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupSmtp();
            setForm(res?.data || {});
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        load();
    }, [load]);

    const onSave = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            const { data: res } = await adminApi.setupSmtpUpdate({ ...form });
            setForm(res?.data || form);
            notify.success(msg(res, 'SMTP settings saved.'));
        } catch (err) {
            notify.error(err);
        } finally {
            setSaving(false);
        }
    };

    const onTest = async () => {
        if (!testEmail.trim()) {
            notify.warning('Enter a test email address.');
            return;
        }
        setTesting(true);
        try {
            const { data: res } = await adminApi.setupSmtpTest({ email: testEmail.trim() });
            notify.success(msg(res, 'Test email sent.'));
        } catch (err) {
            notify.error(err);
        } finally {
            setTesting(false);
        }
    };

    if (loading) return <PageLoader label="Loading SMTP…" />;

    return (
        <div className="staff-page">
            <PageHeader kicker="Setup" title="SMTP settings" description="Outgoing mail server for order and account emails." crumbs={setupCrumbs('SMTP')} />
            <Panel title="Mail server">
                <form onSubmit={onSave}>
                    {SMTP_KEYS.map((key) => (
                        <Field key={key} label={key.replace(/_/g, ' ')}>
                            <input
                                className="form-control"
                                type={key.includes('PASSWORD') ? 'password' : 'text'}
                                value={form[key] ?? ''}
                                onChange={(e) => setForm((f) => ({ ...f, [key]: e.target.value }))}
                            />
                        </Field>
                    ))}
                    <button type="submit" className="btn btn-primary px-4" disabled={saving}>
                        {saving ? 'Saving…' : 'Save SMTP'}
                    </button>
                </form>
            </Panel>
            <Panel title="Send test email" className="mt-3">
                <div className="d-flex flex-wrap gap-2 align-items-center">
                    <input
                        type="email"
                        className="form-control"
                        style={{ maxWidth: 320 }}
                        placeholder="you@example.com"
                        value={testEmail}
                        onChange={(e) => setTestEmail(e.target.value)}
                    />
                    <button type="button" className="btn btn-soft-primary" disabled={testing} onClick={onTest}>
                        {testing ? 'Sending…' : 'Send test'}
                    </button>
                </div>
            </Panel>
        </div>
    );
}

export function OrderConfigPage() {
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({ minimum_order_amount_check: false, minimum_order_amount: '' });

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupOrderConfig();
            const d = res?.data || {};
            setForm({
                minimum_order_amount_check: isActive(d.minimum_order_amount_check),
                minimum_order_amount: d.minimum_order_amount != null ? String(d.minimum_order_amount) : '',
            });
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        load();
    }, [load]);

    const onSave = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            const { data: res } = await adminApi.setupOrderConfigUpdate({
                minimum_order_amount_check: form.minimum_order_amount_check ? 1 : 0,
                minimum_order_amount: form.minimum_order_amount,
            });
            notify.success(msg(res, 'Order settings saved.'));
            const d = res?.data || {};
            setForm({
                minimum_order_amount_check: isActive(d.minimum_order_amount_check),
                minimum_order_amount: d.minimum_order_amount != null ? String(d.minimum_order_amount) : '',
            });
        } catch (err) {
            notify.error(err);
        } finally {
            setSaving(false);
        }
    };

    if (loading) return <PageLoader label="Loading order config…" />;

    return (
        <div className="staff-page">
            <PageHeader kicker="Setup" title="Order configuration" description="Minimum order rules at checkout." crumbs={setupCrumbs('Order')} />
            <Panel title="Minimum order">
                <form onSubmit={onSave}>
                    <Toggle
                        label="Enable minimum order amount check"
                        checked={form.minimum_order_amount_check}
                        onChange={(v) => setForm((f) => ({ ...f, minimum_order_amount_check: v }))}
                    />
                    <Field label="Minimum order amount">
                        <input
                            type="number"
                            min="0"
                            step="any"
                            className="form-control"
                            disabled={!form.minimum_order_amount_check}
                            value={form.minimum_order_amount}
                            onChange={(e) => setForm((f) => ({ ...f, minimum_order_amount: e.target.value }))}
                        />
                    </Field>
                    <button type="submit" className="btn btn-primary px-4" disabled={saving}>
                        {saving ? 'Saving…' : 'Save'}
                    </button>
                </form>
            </Panel>
        </div>
    );
}

const FS_GROUPS = [
    {
        title: 'Driver',
        keys: ['FILESYSTEM_DRIVER'],
    },
    {
        title: 'AWS S3',
        keys: ['AWS_ACCESS_KEY_ID', 'AWS_SECRET_ACCESS_KEY', 'AWS_DEFAULT_REGION', 'AWS_BUCKET', 'AWS_URL'],
    },
    {
        title: 'Backblaze',
        keys: [
            'BACKBLAZE_ACCESS_KEY_ID',
            'BACKBLAZE_SECRET_ACCESS_KEY',
            'BACKBLAZE_DEFAULT_REGION',
            'BACKBLAZE_BUCKET',
            'BACKBLAZE_ENDPOINT',
            'BACKBLAZE_URL',
        ],
    },
    {
        title: 'Cache & session',
        keys: ['CACHE_DRIVER', 'SESSION_DRIVER', 'REDIS_HOST', 'REDIS_PASSWORD', 'REDIS_PORT'],
    },
];

export function FilesystemPage() {
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({});

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupFilesystem();
            setForm(res?.data || {});
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        load();
    }, [load]);

    const onSave = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            const { data: res } = await adminApi.setupFilesystemUpdate({ ...form });
            setForm(res?.data || form);
            notify.success(msg(res, 'Filesystem settings saved.'));
        } catch (err) {
            notify.error(err);
        } finally {
            setSaving(false);
        }
    };

    if (loading) return <PageLoader label="Loading filesystem…" />;

    return (
        <div className="staff-page">
            <PageHeader
                kicker="Setup"
                title="File system & cache"
                description="Storage driver, cloud credentials, and cache/session drivers."
                crumbs={setupCrumbs('Filesystem')}
            />
            <form onSubmit={onSave}>
                {FS_GROUPS.map((g) => (
                    <Panel key={g.title} title={g.title} className="mb-3">
                        {g.keys.map((key) => (
                            <Field key={key} label={key}>
                                {key === 'FILESYSTEM_DRIVER' ? (
                                    <select className="form-control" value={form[key] ?? 'local'} onChange={(e) => setForm((f) => ({ ...f, [key]: e.target.value }))}>
                                        <option value="local">local</option>
                                        <option value="s3">aws / s3</option>
                                        <option value="backblaze">backblaze</option>
                                    </select>
                                ) : (
                                    <input
                                        className="form-control"
                                        type={key.includes('PASSWORD') || key.includes('SECRET') ? 'password' : 'text'}
                                        value={form[key] ?? ''}
                                        onChange={(e) => setForm((f) => ({ ...f, [key]: e.target.value }))}
                                    />
                                )}
                            </Field>
                        ))}
                    </Panel>
                ))}
                <button type="submit" className="btn btn-primary px-4" disabled={saving}>
                    {saving ? 'Saving…' : 'Save configuration'}
                </button>
            </form>
        </div>
    );
}

const SOCIAL_PROVIDERS = [
    { toggle: 'google_login', title: 'Google', env: ['GOOGLE_CLIENT_ID', 'GOOGLE_CLIENT_SECRET'] },
    { toggle: 'facebook_login', title: 'Facebook', env: ['FACEBOOK_CLIENT_ID', 'FACEBOOK_CLIENT_SECRET'] },
    { toggle: 'twitter_login', title: 'Twitter', env: ['TWITTER_CLIENT_ID', 'TWITTER_CLIENT_SECRET'] },
    {
        toggle: 'apple_login',
        title: 'Apple',
        env: ['SIGN_IN_WITH_APPLE_CLIENT_ID', 'SIGN_IN_WITH_APPLE_CLIENT_SECRET', 'SIGN_IN_WITH_APPLE_LOGIN', 'SIGN_IN_WITH_APPLE_REDIRECT'],
    },
];

export function SocialLoginPage() {
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [env, setEnv] = useState({});
    const [toggles, setToggles] = useState({});

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupSocialLogin();
            setEnv(res?.data?.env || {});
            setToggles(res?.data?.toggles || {});
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        load();
    }, [load]);

    const onSave = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            const payload = { ...env };
            SOCIAL_PROVIDERS.forEach((p) => {
                payload[p.toggle] = isActive(toggles[p.toggle]) ? 1 : 0;
            });
            const { data: res } = await adminApi.setupSocialLoginUpdate(payload);
            setEnv(res?.data?.env || env);
            setToggles(res?.data?.toggles || toggles);
            notify.success(msg(res, 'Social login saved.'));
        } catch (err) {
            notify.error(err);
        } finally {
            setSaving(false);
        }
    };

    if (loading) return <PageLoader label="Loading social login…" />;

    return (
        <div className="staff-page">
            <PageHeader kicker="Setup" title="Social media logins" description="OAuth providers for customer sign-in." crumbs={setupCrumbs('Social login')} />
            <form onSubmit={onSave}>
                {SOCIAL_PROVIDERS.map((p) => (
                    <Panel key={p.toggle} title={p.title} className="mb-3">
                        <Toggle
                            label={`Enable ${p.title} login`}
                            checked={isActive(toggles[p.toggle])}
                            onChange={(v) => setToggles((t) => ({ ...t, [p.toggle]: v ? 1 : 0 }))}
                        />
                        {p.env.map((key) => (
                            <Field key={key} label={key}>
                                <input
                                    className="form-control"
                                    type={key.includes('SECRET') ? 'password' : 'text'}
                                    value={env[key] ?? ''}
                                    onChange={(e) => setEnv((f) => ({ ...f, [key]: e.target.value }))}
                                />
                            </Field>
                        ))}
                    </Panel>
                ))}
                <button type="submit" className="btn btn-primary px-4" disabled={saving}>
                    {saving ? 'Saving…' : 'Save'}
                </button>
            </form>
        </div>
    );
}

export function FacebookChatPage() {
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({ facebook_chat: false, FACEBOOK_PAGE_ID: '' });

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupFacebookChat();
            const d = res?.data || {};
            setForm({ facebook_chat: isActive(d.facebook_chat), FACEBOOK_PAGE_ID: d.FACEBOOK_PAGE_ID ?? '' });
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        load();
    }, [load]);

    const onSave = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            const { data: res } = await adminApi.setupFacebookChatUpdate({
                facebook_chat: form.facebook_chat ? 1 : 0,
                FACEBOOK_PAGE_ID: form.FACEBOOK_PAGE_ID,
            });
            const d = res?.data || {};
            setForm({ facebook_chat: isActive(d.facebook_chat), FACEBOOK_PAGE_ID: d.FACEBOOK_PAGE_ID ?? '' });
            notify.success(msg(res, 'Facebook chat saved.'));
        } catch (err) {
            notify.error(err);
        } finally {
            setSaving(false);
        }
    };

    if (loading) return <PageLoader label="Loading…" />;

    return (
        <div className="staff-page">
            <PageHeader kicker="Setup" title="Facebook chat" description="Messenger customer chat widget." crumbs={setupCrumbs('Facebook chat')} />
            <Panel title="Configuration">
                <form onSubmit={onSave}>
                    <Toggle label="Enable Facebook chat" checked={form.facebook_chat} onChange={(v) => setForm((f) => ({ ...f, facebook_chat: v }))} />
                    <Field label="Facebook page ID">
                        <input className="form-control" value={form.FACEBOOK_PAGE_ID} onChange={(e) => setForm((f) => ({ ...f, FACEBOOK_PAGE_ID: e.target.value }))} />
                    </Field>
                    <button type="submit" className="btn btn-primary px-4" disabled={saving}>
                        {saving ? 'Saving…' : 'Save'}
                    </button>
                </form>
            </Panel>
        </div>
    );
}

export function WhatsappChatPage() {
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({
        whatsapp_chat: false,
        whatsapp_order: false,
        whatsapp_order_seller_prods: false,
        WHATSAPP_NUMBER: '',
        order_messege_template: '',
    });

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupWhatsapp();
            const d = res?.data || {};
            setForm({
                whatsapp_chat: isActive(d.whatsapp_chat),
                whatsapp_order: isActive(d.whatsapp_order),
                whatsapp_order_seller_prods: isActive(d.whatsapp_order_seller_prods),
                WHATSAPP_NUMBER: d.WHATSAPP_NUMBER ?? '',
                order_messege_template: d.order_messege_template ?? '',
            });
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        load();
    }, [load]);

    const onSave = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            const { data: res } = await adminApi.setupWhatsappUpdate({
                whatsapp_chat: form.whatsapp_chat ? 1 : 0,
                whatsapp_order: form.whatsapp_order ? 1 : 0,
                whatsapp_order_seller_prods: form.whatsapp_order_seller_prods ? 1 : 0,
                WHATSAPP_NUMBER: form.WHATSAPP_NUMBER,
                order_messege_template: form.order_messege_template,
            });
            notify.success(msg(res, 'WhatsApp settings saved.'));
            await load();
        } catch (err) {
            notify.error(err);
        } finally {
            setSaving(false);
        }
    };

    if (loading) return <PageLoader label="Loading…" />;

    return (
        <div className="staff-page">
            <PageHeader kicker="Setup" title="WhatsApp chat" description="Floating WhatsApp button and order notifications." crumbs={setupCrumbs('WhatsApp')} />
            <Panel title="Settings">
                <form onSubmit={onSave}>
                    <Toggle label="WhatsApp chat widget" checked={form.whatsapp_chat} onChange={(v) => setForm((f) => ({ ...f, whatsapp_chat: v }))} />
                    <Toggle label="Order via WhatsApp" checked={form.whatsapp_order} onChange={(v) => setForm((f) => ({ ...f, whatsapp_order: v }))} />
                    <Toggle
                        label="Seller products on order message"
                        checked={form.whatsapp_order_seller_prods}
                        onChange={(v) => setForm((f) => ({ ...f, whatsapp_order_seller_prods: v }))}
                    />
                    <Field label="WhatsApp number">
                        <input className="form-control" value={form.WHATSAPP_NUMBER} onChange={(e) => setForm((f) => ({ ...f, WHATSAPP_NUMBER: e.target.value }))} />
                    </Field>
                    <Field label="Order message template">
                        <textarea
                            className="form-control"
                            rows={5}
                            value={form.order_messege_template}
                            onChange={(e) => setForm((f) => ({ ...f, order_messege_template: e.target.value }))}
                        />
                    </Field>
                    <button type="submit" className="btn btn-primary px-4" disabled={saving}>
                        {saving ? 'Saving…' : 'Save'}
                    </button>
                </form>
            </Panel>
        </div>
    );
}

export function FacebookCommentPage() {
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({ facebook_comment: false, FACEBOOK_APP_ID: '' });

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupFacebookComment();
            const d = res?.data || {};
            setForm({
                facebook_comment: isActive(d.facebook_comment),
                FACEBOOK_APP_ID: d.FACEBOOK_APP_ID ?? '',
            });
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        load();
    }, [load]);

    const onSave = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            const { data: res } = await adminApi.setupFacebookCommentUpdate({
                facebook_comment: form.facebook_comment ? 1 : 0,
                types: ['FACEBOOK_APP_ID'],
                FACEBOOK_APP_ID: form.FACEBOOK_APP_ID,
            });
            const d = res?.data || {};
            setForm((f) => ({ ...f, facebook_comment: isActive(d.facebook_comment) }));
            notify.success(msg(res, 'Facebook comment saved.'));
        } catch (err) {
            notify.error(err);
        } finally {
            setSaving(false);
        }
    };

    if (loading) return <PageLoader label="Loading…" />;

    return (
        <div className="staff-page">
            <PageHeader kicker="Setup" title="Facebook comment" description="Comments plugin on blog posts." crumbs={setupCrumbs('Facebook comment')} />
            <Panel title="Configuration">
                <form onSubmit={onSave}>
                    <Toggle label="Enable Facebook comments" checked={form.facebook_comment} onChange={(v) => setForm((f) => ({ ...f, facebook_comment: v }))} />
                    <Field label="Facebook App ID">
                        <input className="form-control" value={form.FACEBOOK_APP_ID} onChange={(e) => setForm((f) => ({ ...f, FACEBOOK_APP_ID: e.target.value }))} />
                    </Field>
                    <button type="submit" className="btn btn-primary px-4" disabled={saving}>
                        {saving ? 'Saving…' : 'Save'}
                    </button>
                </form>
            </Panel>
        </div>
    );
}

export function GoogleAnalyticsPage() {
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [toggles, setToggles] = useState({});
    const [env, setEnv] = useState({});

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupGoogleAnalytics();
            setToggles(res?.data?.toggles || {});
            setEnv(res?.data?.env || {});
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        load();
    }, [load]);

    const onSave = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            const payload = {
                ...env,
                google_analytics: isActive(toggles.google_analytics) ? 1 : 0,
                google_tag_manager: isActive(toggles.google_tag_manager) ? 1 : 0,
                facebook_pixel: isActive(toggles.facebook_pixel) ? 1 : 0,
            };
            const { data: res } = await adminApi.setupGoogleAnalyticsUpdate(payload);
            setToggles(res?.data?.toggles || toggles);
            setEnv(res?.data?.env || env);
            notify.success(msg(res, 'Analytics saved.'));
        } catch (err) {
            notify.error(err);
        } finally {
            setSaving(false);
        }
    };

    if (loading) return <PageLoader label="Loading analytics…" />;

    return (
        <div className="staff-page">
            <PageHeader kicker="Setup" title="Analytics tools" description="Google Analytics, Tag Manager, and Meta pixel." crumbs={setupCrumbs('Google', 'Analytics')} />
            <Panel title="Tracking">
                <form onSubmit={onSave}>
                    <Toggle
                        label="Google Analytics"
                        checked={isActive(toggles.google_analytics)}
                        onChange={(v) => setToggles((t) => ({ ...t, google_analytics: v ? 1 : 0 }))}
                    />
                    <Field label="Tracking ID (TRACKING_ID)">
                        <input className="form-control" value={env.TRACKING_ID ?? ''} onChange={(e) => setEnv((f) => ({ ...f, TRACKING_ID: e.target.value }))} />
                    </Field>
                    <Toggle
                        label="Google Tag Manager"
                        checked={isActive(toggles.google_tag_manager)}
                        onChange={(v) => setToggles((t) => ({ ...t, google_tag_manager: v ? 1 : 0 }))}
                    />
                    <Field label="GTM ID">
                        <input
                            className="form-control"
                            value={env.GOOGLE_TAG_MANAGER_ID ?? ''}
                            onChange={(e) => setEnv((f) => ({ ...f, GOOGLE_TAG_MANAGER_ID: e.target.value }))}
                        />
                    </Field>
                    <Toggle
                        label="Facebook Pixel"
                        checked={isActive(toggles.facebook_pixel)}
                        onChange={(v) => setToggles((t) => ({ ...t, facebook_pixel: v ? 1 : 0 }))}
                    />
                    <Field label="Pixel ID">
                        <input className="form-control" value={env.FACEBOOK_PIXEL_ID ?? ''} onChange={(e) => setEnv((f) => ({ ...f, FACEBOOK_PIXEL_ID: e.target.value }))} />
                    </Field>
                    <button type="submit" className="btn btn-primary px-4" disabled={saving}>
                        {saving ? 'Saving…' : 'Save'}
                    </button>
                </form>
            </Panel>
        </div>
    );
}

export function GoogleRecaptchaPage() {
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [on, setOn] = useState(false);
    const [env, setEnv] = useState({});

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupGoogleRecaptcha();
            setOn(isActive(res?.data?.toggle));
            setEnv(res?.data?.env || {});
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        load();
    }, [load]);

    const onSave = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            const payload = { ...env, google_recaptcha: on ? 1 : 0 };
            const { data: res } = await adminApi.setupGoogleRecaptchaUpdate(payload);
            setOn(isActive(res?.data?.toggle));
            setEnv(res?.data?.env || env);
            notify.success(msg(res, 'reCAPTCHA saved.'));
        } catch (err) {
            notify.error(err);
        } finally {
            setSaving(false);
        }
    };

    if (loading) return <PageLoader label="Loading reCAPTCHA…" />;

    return (
        <div className="staff-page">
            <PageHeader kicker="Setup" title="Google reCAPTCHA" description="Bot protection on forms." crumbs={setupCrumbs('Google', 'reCAPTCHA')} />
            <Panel title="reCAPTCHA v3">
                <form onSubmit={onSave}>
                    <Toggle label="Enable reCAPTCHA" checked={on} onChange={setOn} />
                    {['CAPTCHA_KEY', 'RECAPTCHA_SECRET_KEY', 'RECAPTCHA_SCORE_THRESHOLD'].map((key) => (
                        <Field key={key} label={key}>
                            <input
                                className="form-control"
                                type={key.includes('SECRET') ? 'password' : 'text'}
                                value={env[key] ?? ''}
                                onChange={(e) => setEnv((f) => ({ ...f, [key]: e.target.value }))}
                            />
                        </Field>
                    ))}
                    <button type="submit" className="btn btn-primary px-4" disabled={saving}>
                        {saving ? 'Saving…' : 'Save'}
                    </button>
                </form>
            </Panel>
        </div>
    );
}

export function GoogleMapPage() {
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [on, setOn] = useState(false);
    const [env, setEnv] = useState({});
    const [location, setLocation] = useState({ google_map_latitude: '', google_map_longtitude: '' });

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupGoogleMap();
            setOn(isActive(res?.data?.toggle));
            setEnv(res?.data?.env || {});
            setLocation(res?.data?.location || {});
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        load();
    }, [load]);

    const onSave = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            const payload = {
                ...env,
                ...location,
                google_map: on ? 1 : 0,
                MAP_API_KEY: env.MAP_API_KEY,
            };
            const { data: res } = await adminApi.setupGoogleMapUpdate(payload);
            setOn(isActive(res?.data?.toggle));
            setEnv(res?.data?.env || env);
            setLocation(res?.data?.location || location);
            notify.success(msg(res, 'Map settings saved.'));
        } catch (err) {
            notify.error(err);
        } finally {
            setSaving(false);
        }
    };

    if (loading) return <PageLoader label="Loading map…" />;

    return (
        <div className="staff-page">
            <PageHeader kicker="Setup" title="Google Map" description="Store locator defaults and API key." crumbs={setupCrumbs('Google', 'Map')} />
            <Panel title="Map settings">
                <form onSubmit={onSave}>
                    <Toggle label="Enable Google Map" checked={on} onChange={setOn} />
                    <Field label="Map API key">
                        <input className="form-control" value={env.MAP_API_KEY ?? ''} onChange={(e) => setEnv((f) => ({ ...f, MAP_API_KEY: e.target.value }))} />
                    </Field>
                    <Field label="Default latitude">
                        <input
                            className="form-control"
                            value={location.google_map_latitude ?? ''}
                            onChange={(e) => setLocation((l) => ({ ...l, google_map_latitude: e.target.value }))}
                        />
                    </Field>
                    <Field label="Default longitude">
                        <input
                            className="form-control"
                            value={location.google_map_longtitude ?? ''}
                            onChange={(e) => setLocation((l) => ({ ...l, google_map_longtitude: e.target.value }))}
                        />
                    </Field>
                    <button type="submit" className="btn btn-primary px-4" disabled={saving}>
                        {saving ? 'Saving…' : 'Save'}
                    </button>
                </form>
            </Panel>
        </div>
    );
}

export function GoogleFirebasePage() {
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [on, setOn] = useState(false);

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupGoogleFirebase();
            setOn(isActive(res?.data?.google_firebase));
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        load();
    }, [load]);

    const onSave = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            const { data: res } = await adminApi.setupGoogleFirebaseUpdate({ google_firebase: on ? 1 : 0 });
            setOn(isActive(res?.data?.google_firebase));
            notify.success(msg(res, 'Firebase setting saved.'));
        } catch (err) {
            notify.error(err);
        } finally {
            setSaving(false);
        }
    };

    if (loading) return <PageLoader label="Loading…" />;

    return (
        <div className="staff-page">
            <PageHeader kicker="Setup" title="Google Firebase" description="Push notifications via Firebase." crumbs={setupCrumbs('Google', 'Firebase')} />
            <Panel title="Firebase">
                <form onSubmit={onSave}>
                    <Toggle label="Enable Google Firebase" checked={on} onChange={setOn} />
                    <button type="submit" className="btn btn-primary px-4 mt-3" disabled={saving}>
                        {saving ? 'Saving…' : 'Save'}
                    </button>
                </form>
            </Panel>
        </div>
    );
}

const SHIPPING_METHODS = [
    { value: 'area_wise_shipping', title: 'Area wise', hint: 'Rates per city / area' },
    { value: 'product_wise_shipping', title: 'Product wise', hint: 'Each product carries shipping cost' },
    { value: 'flat_rate', title: 'Flat rate', hint: 'Single cost for all orders' },
    { value: 'seller_wise_shipping', title: 'Seller wise', hint: 'Shipping handled per seller' },
    { value: 'carrier_wise_shipping', title: 'Carrier wise', hint: 'Third-party carriers and zones' },
];

export function ShippingMethodPage() {
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [selected, setSelected] = useState('flat_rate');

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupShippingMethod();
            setSelected(res?.data?.shipping_type || 'flat_rate');
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        load();
    }, [load]);

    const onSave = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            const { data: res } = await adminApi.setupShippingMethodUpdate({ shipping_type: selected });
            setSelected(res?.data?.shipping_type || selected);
            notify.success(msg(res, 'Shipping method updated.'));
        } catch (err) {
            notify.error(err);
        } finally {
            setSaving(false);
        }
    };

    if (loading) return <PageLoader label="Loading shipping method…" />;

    return (
        <div className="staff-page">
            <PageHeader kicker="Setup" title="Shipping method" description="How delivery costs are calculated store-wide." crumbs={setupCrumbs('Shipping method')} />
            <form onSubmit={onSave}>
                <div className="row gutters-16 mb-4">
                    {SHIPPING_METHODS.map((m) => (
                        <div className="col-md-6 col-xl-4 mb-3" key={m.value}>
                            <label className={`setup-radio-card${selected === m.value ? ' is-selected' : ''}`}>
                                <input type="radio" name="shipping_type" value={m.value} checked={selected === m.value} onChange={() => setSelected(m.value)} />
                                <span className="setup-radio-card-title">{m.title}</span>
                                <span className="setup-radio-card-hint">{m.hint}</span>
                            </label>
                        </div>
                    ))}
                </div>
                <button type="submit" className="btn btn-primary px-4" disabled={saving}>
                    {saving ? 'Saving…' : 'Save method'}
                </button>
            </form>
        </div>
    );
}

export function ShippingConfigPage() {
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({ flat_rate_shipping_cost: '', shipping_cost_admin: '', has_state: false });

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupShippingConfig();
            const d = res?.data || {};
            setForm({
                flat_rate_shipping_cost: d.flat_rate_shipping_cost != null ? String(d.flat_rate_shipping_cost) : '',
                shipping_cost_admin: d.shipping_cost_admin != null ? String(d.shipping_cost_admin) : '',
                has_state: isActive(d.has_state),
            });
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        load();
    }, [load]);

    const onSave = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            const { data: res } = await adminApi.setupShippingConfigUpdate({
                flat_rate_shipping_cost: form.flat_rate_shipping_cost,
                shipping_cost_admin: form.shipping_cost_admin,
                has_state: form.has_state ? 1 : 0,
            });
            notify.success(msg(res, 'Shipping configuration saved.'));
            await load();
        } catch (err) {
            notify.error(err);
        } finally {
            setSaving(false);
        }
    };

    if (loading) return <PageLoader label="Loading shipping config…" />;

    return (
        <div className="staff-page">
            <PageHeader kicker="Setup" title="Shipping configuration" description="Flat rates and regional structure." crumbs={setupCrumbs('Shipping configuration')} />
            <Panel title="Costs & regions">
                <form onSubmit={onSave}>
                    <Field label="Flat rate shipping cost">
                        <input
                            type="number"
                            min="0"
                            step="any"
                            className="form-control"
                            value={form.flat_rate_shipping_cost}
                            onChange={(e) => setForm((f) => ({ ...f, flat_rate_shipping_cost: e.target.value }))}
                        />
                    </Field>
                    <Field label="Shipping cost (admin)">
                        <input
                            type="number"
                            min="0"
                            step="any"
                            className="form-control"
                            value={form.shipping_cost_admin}
                            onChange={(e) => setForm((f) => ({ ...f, shipping_cost_admin: e.target.value }))}
                        />
                    </Field>
                    <Toggle label="Use states in address (has_state)" checked={form.has_state} onChange={(v) => setForm((f) => ({ ...f, has_state: v }))} />
                    <button type="submit" className="btn btn-primary px-4" disabled={saving}>
                        {saving ? 'Saving…' : 'Save'}
                    </button>
                </form>
            </Panel>
        </div>
    );
}