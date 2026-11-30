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

function SetupStat({ label, value, hint }) {
    return (
        <div className="staff-stat">
            <div className="staff-stat-label">{label}</div>
            <div className="staff-stat-value">{value}</div>
            {hint ? <div className="staff-stat-link" style={{ pointerEvents: 'none', color: '#64748b' }}>{hint}</div> : null}
        </div>
    );
}

function HowItWorks({ title = 'How it works', steps = [] }) {
    return (
        <div className="setup-how-card">
            <div className="setup-how-title">{title}</div>
            <ol className="setup-how-steps">
                {steps.map((step, i) => (
                    <li key={i}>
                        <span className="setup-how-num">{i + 1}</span>
                        <span>{step}</span>
                    </li>
                ))}
            </ol>
        </div>
    );
}

function ConfigCard({ title, subtitle, badge, children, className = '' }) {
    return (
        <div className={`setup-config-card ${className}`.trim()}>
            <div className="setup-config-card-head">
                <div>
                    <h5 className="mb-0">{title}</h5>
                    {subtitle ? <p className="setup-config-card-sub mb-0">{subtitle}</p> : null}
                </div>
                {badge ? <span className={`setup-config-badge ${badge.on ? 'is-on' : 'is-off'}`}>{badge.label}</span> : null}
            </div>
            <div className="setup-config-card-body">{children}</div>
        </div>
    );
}

function SaveBar({ saving, label = 'Save changes', disabled = false }) {
    return (
        <div className="setup-save-bar">
            <button type="submit" className="btn btn-primary px-4" disabled={saving || disabled}>
                {saving ? 'Saving…' : label}
            </button>
        </div>
    );
}

function EnvInput({ label, hint, type, value, onChange, placeholder }) {
    return (
        <Field label={label} hint={hint}>
            <input
                className="form-control"
                type={type || (String(label).toLowerCase().includes('secret') || String(label).toLowerCase().includes('password') ? 'password' : 'text')}
                value={value ?? ''}
                placeholder={placeholder}
                onChange={(e) => onChange(e.target.value)}
                autoComplete="off"
            />
        </Field>
    );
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
    const [statusBusy, setStatusBusy] = useState(null);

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

    const activeCount = useMemo(() => rows.filter((r) => isActive(r.tax_status)).length, [rows]);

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
        const ok = await confirm({
            title: 'Delete tax?',
            message: `Remove “${row.name}”? Product tax links for this name will also be cleared.`,
            confirmText: 'Delete',
            tone: 'danger',
        });
        if (!ok) return;
        try {
            await adminApi.setupTaxDelete(row.id);
            notify.success('Tax deleted.');
            await load();
        } catch (err) {
            notify.error(err);
        }
    };

    const onToggleStatus = async (row, next) => {
        if (statusBusy === row.id) return;
        const prev = row.tax_status;
        setStatusBusy(row.id);
        setRows((list) => list.map((r) => (r.id === row.id ? { ...r, tax_status: next ? 1 : 0 } : r)));
        try {
            await adminApi.setupTaxStatus(row.id, {});
            notify.success(next ? 'Tax activated.' : 'Tax deactivated.');
        } catch (err) {
            notify.error(err);
            setRows((list) => list.map((r) => (r.id === row.id ? { ...r, tax_status: prev } : r)));
        } finally {
            setStatusBusy(null);
        }
    };

    if (loading && rows.length === 0) return <PageLoader label="Loading taxes…" />;

    return (
        <div className="staff-page setup-tax-page">
            <PageHeader
                kicker="Setup"
                title="Vat & TAX"
                description="Create tax names (VAT, GST…) then assign rates on each product. Only active taxes apply at checkout."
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

            <div className="row gutters-16 mb-4">
                <div className="col-md-4 mb-3">
                    <SetupStat label="Tax names" value={meta?.total ?? rows.length} hint="Catalog of tax types" />
                </div>
                <div className="col-md-4 mb-3">
                    <SetupStat label="Active on this page" value={activeCount} hint="Available for products" />
                </div>
                <div className="col-md-4 mb-3">
                    <SetupStat label="Where rates live" value="Products" hint="Percent or flat amount" />
                </div>
            </div>

            <div className="row gutters-16">
                <div className="col-xl-8 mb-3">
                    <Panel title="Tax list" className="staff-panel">
                        <div className="table-responsive">
                            <table className="table aiz-table mb-0 staff-table">
                                <thead>
                                    <tr>
                                        <th>Tax name</th>
                                        <th>Status</th>
                                        <th className="text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {rows.length === 0 && (
                                        <EmptyTableRow colSpan={3} message="No taxes yet. Add VAT, GST, or a custom tax name." />
                                    )}
                                    {rows.map((row) => (
                                        <tr key={row.id}>
                                            <td>
                                                <div className="tax-name-cell">
                                                    <span className="tax-name-icon" aria-hidden="true">
                                                        %
                                                    </span>
                                                    <div>
                                                        <div className="fw-700">{row.name}</div>
                                                        <div className="text-muted fs-12">Assigned per product at edit time</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <Toggle
                                                    label=""
                                                    checked={isActive(row.tax_status)}
                                                    disabled={statusBusy === row.id}
                                                    onChange={(v) => onToggleStatus(row, v)}
                                                />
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
                </div>
                <div className="col-xl-4 mb-3">
                    <HowItWorks
                        steps={[
                            'Add a tax name here (e.g. VAT, GST, Service tax).',
                            'Keep it Active so it appears when editing products.',
                            'On each product, set the rate as percent (%) or flat amount.',
                            'At checkout, only active taxes linked to cart products are charged.',
                        ]}
                    />
                    <div className="setup-tip-card mt-3">
                        <div className="setup-tip-title">Tip</div>
                        <p className="mb-0">
                            This page does not store the percentage. Rates are product-level, so the same VAT name can be 5% on one
                            item and 15% on another.
                        </p>
                    </div>
                </div>
            </div>

            <SetupDrawer open={drawerOpen} title={editing ? 'Edit tax' : 'Add tax'} onClose={closeDrawer}>
                <form onSubmit={onSubmit} className="staff-form-grid">
                    <Field label="Tax name" required hint="Shown on product edit and invoices (e.g. VAT, GST).">
                        <input
                            className="form-control"
                            value={form.name}
                            onChange={(e) => setForm({ name: e.target.value })}
                            placeholder="e.g. VAT"
                            autoFocus
                        />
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

    const driver = (form.MAIL_DRIVER || 'smtp').toLowerCase();

    return (
        <div className="staff-page">
            <PageHeader
                kicker="Setup"
                title="SMTP settings"
                description="Outgoing mail for orders, password resets, and account notifications."
                crumbs={setupCrumbs('SMTP')}
            />

            <div className="row gutters-16 mb-4">
                <div className="col-md-4 mb-3">
                    <SetupStat label="Driver" value={driver || '—'} hint="MAIL_DRIVER" />
                </div>
                <div className="col-md-4 mb-3">
                    <SetupStat label="Host" value={form.MAIL_HOST || '—'} hint={form.MAIL_PORT ? `Port ${form.MAIL_PORT}` : 'MAIL_HOST'} />
                </div>
                <div className="col-md-4 mb-3">
                    <SetupStat label="From" value={form.MAIL_FROM_ADDRESS || '—'} hint={form.MAIL_FROM_NAME || 'MAIL_FROM_ADDRESS'} />
                </div>
            </div>

            <div className="row gutters-16">
                <div className="col-xl-8 mb-3">
                    <form onSubmit={onSave}>
                        <ConfigCard title="Mail server" subtitle="Credentials from your email provider (Gmail, SES, Mailgun, etc.)">
                            <div className="row gutters-16">
                                {SMTP_KEYS.map((key) => (
                                    <div className="col-md-6" key={key}>
                                        <EnvInput
                                            label={key.replace(/_/g, ' ')}
                                            type={key.includes('PASSWORD') ? 'password' : 'text'}
                                            value={form[key]}
                                            onChange={(v) => setForm((f) => ({ ...f, [key]: v }))}
                                        />
                                    </div>
                                ))}
                            </div>
                            <SaveBar saving={saving} label="Save SMTP" />
                        </ConfigCard>
                    </form>
                </div>
                <div className="col-xl-4 mb-3">
                    <ConfigCard title="Send test email" subtitle="Verify the server can deliver mail">
                        <Field label="Recipient">
                            <input
                                type="email"
                                className="form-control"
                                placeholder="you@example.com"
                                value={testEmail}
                                onChange={(e) => setTestEmail(e.target.value)}
                            />
                        </Field>
                        <button type="button" className="btn btn-soft-primary btn-block" disabled={testing} onClick={onTest}>
                            {testing ? 'Sending…' : 'Send test'}
                        </button>
                    </ConfigCard>
                    <HowItWorks
                        title="Checklist"
                        steps={[
                            'Save host, port, username, password, and encryption.',
                            'Set From address to a mailbox your provider allows.',
                            'Send a test email before going live.',
                        ]}
                    />
                </div>
            </div>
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
            <PageHeader
                kicker="Setup"
                title="Order configuration"
                description="Checkout rules for the smallest order customers can place."
                crumbs={setupCrumbs('Order')}
            />

            <div className="row gutters-16 mb-4">
                <div className="col-md-6 mb-3">
                    <SetupStat
                        label="Minimum order rule"
                        value={form.minimum_order_amount_check ? 'On' : 'Off'}
                        hint={form.minimum_order_amount_check ? 'Enforced at checkout' : 'No cart minimum'}
                    />
                </div>
                <div className="col-md-6 mb-3">
                    <SetupStat
                        label="Minimum amount"
                        value={form.minimum_order_amount_check ? form.minimum_order_amount || '0' : '—'}
                        hint="In system default currency"
                    />
                </div>
            </div>

            <div className="row gutters-16">
                <div className="col-xl-7 mb-3">
                    <form onSubmit={onSave}>
                        <ConfigCard
                            title="Minimum order"
                            subtitle="Block checkout when the cart subtotal is below this amount"
                            badge={{
                                on: form.minimum_order_amount_check,
                                label: form.minimum_order_amount_check ? 'Enabled' : 'Disabled',
                            }}
                        >
                            <Toggle
                                label="Enable minimum order amount check"
                                checked={form.minimum_order_amount_check}
                                onChange={(v) => setForm((f) => ({ ...f, minimum_order_amount_check: v }))}
                            />
                            <Field label="Minimum order amount" hint="Compared against cart total before shipping and discounts.">
                                <input
                                    type="number"
                                    min="0"
                                    step="any"
                                    className="form-control"
                                    disabled={!form.minimum_order_amount_check}
                                    value={form.minimum_order_amount}
                                    onChange={(e) => setForm((f) => ({ ...f, minimum_order_amount: e.target.value }))}
                                    placeholder="0"
                                />
                            </Field>
                            <SaveBar saving={saving} />
                        </ConfigCard>
                    </form>
                </div>
                <div className="col-xl-5 mb-3">
                    <HowItWorks
                        steps={[
                            'Turn on the minimum order check.',
                            'Enter the lowest cart total you will accept.',
                            'Customers below that amount cannot complete checkout.',
                        ]}
                    />
                </div>
            </div>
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

    const driver = form.FILESYSTEM_DRIVER || 'local';

    return (
        <div className="staff-page">
            <PageHeader
                kicker="Setup"
                title="File system & cache"
                description="Where uploads live, and which drivers power cache and sessions."
                crumbs={setupCrumbs('Filesystem')}
            />

            <div className="row gutters-16 mb-4">
                <div className="col-md-4 mb-3">
                    <SetupStat label="Storage driver" value={driver} hint="Product images & uploads" />
                </div>
                <div className="col-md-4 mb-3">
                    <SetupStat label="Cache" value={form.CACHE_DRIVER || '—'} hint="CACHE_DRIVER" />
                </div>
                <div className="col-md-4 mb-3">
                    <SetupStat label="Session" value={form.SESSION_DRIVER || '—'} hint="SESSION_DRIVER" />
                </div>
            </div>

            <form onSubmit={onSave}>
                <div className="row gutters-16">
                    {FS_GROUPS.map((g) => (
                        <div className="col-xl-6 mb-3" key={g.title}>
                            <ConfigCard title={g.title} subtitle={`${g.keys.length} settings`}>
                                {g.keys.map((key) =>
                                    key === 'FILESYSTEM_DRIVER' ? (
                                        <Field key={key} label={key} hint="local keeps files on this server; s3 / backblaze use cloud storage.">
                                            <select
                                                className="form-control"
                                                value={form[key] ?? 'local'}
                                                onChange={(e) => setForm((f) => ({ ...f, [key]: e.target.value }))}
                                            >
                                                <option value="local">local</option>
                                                <option value="s3">aws / s3</option>
                                                <option value="backblaze">backblaze</option>
                                            </select>
                                        </Field>
                                    ) : (
                                        <EnvInput
                                            key={key}
                                            label={key}
                                            type={key.includes('PASSWORD') || key.includes('SECRET') ? 'password' : 'text'}
                                            value={form[key]}
                                            onChange={(v) => setForm((f) => ({ ...f, [key]: v }))}
                                        />
                                    )
                                )}
                            </ConfigCard>
                        </div>
                    ))}
                </div>
                <SaveBar saving={saving} label="Save configuration" />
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

    const enabledCount = SOCIAL_PROVIDERS.filter((p) => isActive(toggles[p.toggle])).length;

    return (
        <div className="staff-page">
            <PageHeader
                kicker="Setup"
                title="Social media logins"
                description="Let customers sign in with Google, Facebook, Twitter, or Apple."
                crumbs={setupCrumbs('Social login')}
            />

            <div className="row gutters-16 mb-4">
                <div className="col-md-4 mb-3">
                    <SetupStat label="Providers" value={SOCIAL_PROVIDERS.length} hint="Configured below" />
                </div>
                <div className="col-md-4 mb-3">
                    <SetupStat label="Enabled" value={enabledCount} hint="Visible on login / register" />
                </div>
                <div className="col-md-4 mb-3">
                    <SetupStat label="Credentials" value="OAuth" hint="Client ID + secret from each console" />
                </div>
            </div>

            <form onSubmit={onSave}>
                <div className="row gutters-16">
                    {SOCIAL_PROVIDERS.map((p) => {
                        const on = isActive(toggles[p.toggle]);
                        return (
                            <div className="col-xl-6 mb-3" key={p.toggle}>
                                <ConfigCard
                                    title={p.title}
                                    subtitle={`Enable ${p.title} login and paste app credentials`}
                                    badge={{ on, label: on ? 'Enabled' : 'Disabled' }}
                                    className="setup-social-card"
                                >
                                    <Toggle
                                        label={`Enable ${p.title} login`}
                                        checked={on}
                                        onChange={(v) => setToggles((t) => ({ ...t, [p.toggle]: v ? 1 : 0 }))}
                                    />
                                    {p.env.map((key) => (
                                        <EnvInput
                                            key={key}
                                            label={key}
                                            type={key.includes('SECRET') ? 'password' : 'text'}
                                            value={env[key]}
                                            onChange={(v) => setEnv((f) => ({ ...f, [key]: v }))}
                                        />
                                    ))}
                                </ConfigCard>
                            </div>
                        );
                    })}
                </div>
                <SaveBar saving={saving} label="Save social logins" />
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
            <PageHeader
                kicker="Setup"
                title="Facebook chat"
                description="Messenger customer chat widget on the storefront."
                crumbs={setupCrumbs('Facebook chat')}
            />
            <div className="row gutters-16">
                <div className="col-xl-7 mb-3">
                    <form onSubmit={onSave}>
                        <ConfigCard
                            title="Messenger widget"
                            subtitle="Uses your Facebook Page ID for the chat plugin"
                            badge={{ on: form.facebook_chat, label: form.facebook_chat ? 'Enabled' : 'Disabled' }}
                        >
                            <Toggle
                                label="Enable Facebook chat"
                                checked={form.facebook_chat}
                                onChange={(v) => setForm((f) => ({ ...f, facebook_chat: v }))}
                            />
                            <EnvInput
                                label="Facebook page ID"
                                hint="Numeric Page ID from Facebook Page settings → About."
                                value={form.FACEBOOK_PAGE_ID}
                                onChange={(v) => setForm((f) => ({ ...f, FACEBOOK_PAGE_ID: v }))}
                                placeholder="e.g. 123456789012345"
                            />
                            <SaveBar saving={saving} />
                        </ConfigCard>
                    </form>
                </div>
                <div className="col-xl-5 mb-3">
                    <HowItWorks
                        steps={[
                            'Create or open your Facebook Page.',
                            'Copy the Page ID into the field.',
                            'Enable the widget and save — it appears on the storefront.',
                        ]}
                    />
                </div>
            </div>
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
            <PageHeader
                kicker="Setup"
                title="WhatsApp chat"
                description="Floating chat button and optional order messages via WhatsApp."
                crumbs={setupCrumbs('WhatsApp')}
            />
            <div className="row gutters-16 mb-4">
                <div className="col-md-4 mb-3">
                    <SetupStat label="Chat widget" value={form.whatsapp_chat ? 'On' : 'Off'} />
                </div>
                <div className="col-md-4 mb-3">
                    <SetupStat label="Order via WhatsApp" value={form.whatsapp_order ? 'On' : 'Off'} />
                </div>
                <div className="col-md-4 mb-3">
                    <SetupStat label="Number" value={form.WHATSAPP_NUMBER || '—'} hint="Include country code" />
                </div>
            </div>
            <div className="row gutters-16">
                <div className="col-xl-8 mb-3">
                    <form onSubmit={onSave}>
                        <ConfigCard title="WhatsApp settings" subtitle="Storefront button and order notification template">
                            <Toggle
                                label="WhatsApp chat widget"
                                checked={form.whatsapp_chat}
                                onChange={(v) => setForm((f) => ({ ...f, whatsapp_chat: v }))}
                            />
                            <Toggle
                                label="Order via WhatsApp"
                                checked={form.whatsapp_order}
                                onChange={(v) => setForm((f) => ({ ...f, whatsapp_order: v }))}
                            />
                            <Toggle
                                label="Include seller products on order message"
                                checked={form.whatsapp_order_seller_prods}
                                onChange={(v) => setForm((f) => ({ ...f, whatsapp_order_seller_prods: v }))}
                            />
                            <EnvInput
                                label="WhatsApp number"
                                hint="Full international number without + or spaces works best (e.g. 8801XXXXXXXXX)."
                                value={form.WHATSAPP_NUMBER}
                                onChange={(v) => setForm((f) => ({ ...f, WHATSAPP_NUMBER: v }))}
                            />
                            <Field label="Order message template" hint="Placeholders from your theme are kept as-is.">
                                <textarea
                                    className="form-control"
                                    rows={6}
                                    value={form.order_messege_template}
                                    onChange={(e) => setForm((f) => ({ ...f, order_messege_template: e.target.value }))}
                                />
                            </Field>
                            <SaveBar saving={saving} />
                        </ConfigCard>
                    </form>
                </div>
                <div className="col-xl-4 mb-3">
                    <HowItWorks
                        steps={[
                            'Enter the business WhatsApp number with country code.',
                            'Enable the floating chat widget for visitors.',
                            'Optionally enable order-via-WhatsApp and customize the template.',
                        ]}
                    />
                </div>
            </div>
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
            <PageHeader
                kicker="Setup"
                title="Facebook comment"
                description="Facebook Comments plugin for blog posts."
                crumbs={setupCrumbs('Facebook comment')}
            />
            <div className="row gutters-16">
                <div className="col-xl-7 mb-3">
                    <form onSubmit={onSave}>
                        <ConfigCard
                            title="Comments plugin"
                            subtitle="Requires a Facebook App ID"
                            badge={{
                                on: form.facebook_comment,
                                label: form.facebook_comment ? 'Enabled' : 'Disabled',
                            }}
                        >
                            <Toggle
                                label="Enable Facebook comments"
                                checked={form.facebook_comment}
                                onChange={(v) => setForm((f) => ({ ...f, facebook_comment: v }))}
                            />
                            <EnvInput
                                label="Facebook App ID"
                                value={form.FACEBOOK_APP_ID}
                                onChange={(v) => setForm((f) => ({ ...f, FACEBOOK_APP_ID: v }))}
                                placeholder="App ID from developers.facebook.com"
                            />
                            <SaveBar saving={saving} />
                        </ConfigCard>
                    </form>
                </div>
                <div className="col-xl-5 mb-3">
                    <HowItWorks
                        steps={[
                            'Create a Facebook App and copy the App ID.',
                            'Paste it here and enable comments.',
                            'Comments appear on blog detail pages that support the plugin.',
                        ]}
                    />
                </div>
            </div>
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

    const toolsOn = [toggles.google_analytics, toggles.google_tag_manager, toggles.facebook_pixel].filter((v) =>
        isActive(v)
    ).length;

    return (
        <div className="staff-page">
            <PageHeader
                kicker="Setup"
                title="Analytics tools"
                description="Google Analytics, Tag Manager, and Meta Pixel for storefront tracking."
                crumbs={setupCrumbs('Google', 'Analytics')}
            />
            <div className="row gutters-16 mb-4">
                <div className="col-md-4 mb-3">
                    <SetupStat label="Tools enabled" value={`${toolsOn} / 3`} />
                </div>
                <div className="col-md-4 mb-3">
                    <SetupStat label="GA tracking" value={env.TRACKING_ID || '—'} hint="TRACKING_ID" />
                </div>
                <div className="col-md-4 mb-3">
                    <SetupStat label="GTM" value={env.GOOGLE_TAG_MANAGER_ID || '—'} hint="Container ID" />
                </div>
            </div>
            <form onSubmit={onSave}>
                <div className="row gutters-16">
                    <div className="col-xl-4 mb-3">
                        <ConfigCard
                            title="Google Analytics"
                            subtitle="Measurement / tracking ID"
                            badge={{
                                on: isActive(toggles.google_analytics),
                                label: isActive(toggles.google_analytics) ? 'On' : 'Off',
                            }}
                        >
                            <Toggle
                                label="Enable Google Analytics"
                                checked={isActive(toggles.google_analytics)}
                                onChange={(v) => setToggles((t) => ({ ...t, google_analytics: v ? 1 : 0 }))}
                            />
                            <EnvInput
                                label="Tracking ID"
                                value={env.TRACKING_ID}
                                onChange={(v) => setEnv((f) => ({ ...f, TRACKING_ID: v }))}
                                placeholder="G-XXXXXXXX or UA-…"
                            />
                        </ConfigCard>
                    </div>
                    <div className="col-xl-4 mb-3">
                        <ConfigCard
                            title="Tag Manager"
                            subtitle="GTM container"
                            badge={{
                                on: isActive(toggles.google_tag_manager),
                                label: isActive(toggles.google_tag_manager) ? 'On' : 'Off',
                            }}
                        >
                            <Toggle
                                label="Enable Google Tag Manager"
                                checked={isActive(toggles.google_tag_manager)}
                                onChange={(v) => setToggles((t) => ({ ...t, google_tag_manager: v ? 1 : 0 }))}
                            />
                            <EnvInput
                                label="GTM ID"
                                value={env.GOOGLE_TAG_MANAGER_ID}
                                onChange={(v) => setEnv((f) => ({ ...f, GOOGLE_TAG_MANAGER_ID: v }))}
                                placeholder="GTM-XXXXXXX"
                            />
                        </ConfigCard>
                    </div>
                    <div className="col-xl-4 mb-3">
                        <ConfigCard
                            title="Meta Pixel"
                            subtitle="Facebook / Instagram ads"
                            badge={{
                                on: isActive(toggles.facebook_pixel),
                                label: isActive(toggles.facebook_pixel) ? 'On' : 'Off',
                            }}
                        >
                            <Toggle
                                label="Enable Facebook Pixel"
                                checked={isActive(toggles.facebook_pixel)}
                                onChange={(v) => setToggles((t) => ({ ...t, facebook_pixel: v ? 1 : 0 }))}
                            />
                            <EnvInput
                                label="Pixel ID"
                                value={env.FACEBOOK_PIXEL_ID}
                                onChange={(v) => setEnv((f) => ({ ...f, FACEBOOK_PIXEL_ID: v }))}
                            />
                        </ConfigCard>
                    </div>
                </div>
                <SaveBar saving={saving} label="Save analytics" />
            </form>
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
            <PageHeader
                kicker="Setup"
                title="Google reCAPTCHA"
                description="Bot protection for login, register, and other public forms."
                crumbs={setupCrumbs('Google', 'reCAPTCHA')}
            />
            <div className="row gutters-16">
                <div className="col-xl-7 mb-3">
                    <form onSubmit={onSave}>
                        <ConfigCard
                            title="reCAPTCHA v3"
                            subtitle="Site key, secret, and score threshold"
                            badge={{ on, label: on ? 'Enabled' : 'Disabled' }}
                        >
                            <Toggle label="Enable reCAPTCHA" checked={on} onChange={setOn} />
                            <EnvInput
                                label="CAPTCHA_KEY (site key)"
                                value={env.CAPTCHA_KEY}
                                onChange={(v) => setEnv((f) => ({ ...f, CAPTCHA_KEY: v }))}
                            />
                            <EnvInput
                                label="RECAPTCHA_SECRET_KEY"
                                type="password"
                                value={env.RECAPTCHA_SECRET_KEY}
                                onChange={(v) => setEnv((f) => ({ ...f, RECAPTCHA_SECRET_KEY: v }))}
                            />
                            <EnvInput
                                label="RECAPTCHA_SCORE_THRESHOLD"
                                hint="0.0–1.0. Higher = stricter (typical: 0.5)."
                                value={env.RECAPTCHA_SCORE_THRESHOLD}
                                onChange={(v) => setEnv((f) => ({ ...f, RECAPTCHA_SCORE_THRESHOLD: v }))}
                                placeholder="0.5"
                            />
                            <SaveBar saving={saving} />
                        </ConfigCard>
                    </form>
                </div>
                <div className="col-xl-5 mb-3">
                    <HowItWorks
                        steps={[
                            'Create keys in the Google reCAPTCHA admin console.',
                            'Paste site key and secret here.',
                            'Enable the toggle — forms that support it will verify visitors.',
                        ]}
                    />
                </div>
            </div>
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
            <PageHeader
                kicker="Setup"
                title="Google Map"
                description="Maps API key and default pin location for storefront maps."
                crumbs={setupCrumbs('Google', 'Map')}
            />
            <div className="row gutters-16 mb-4">
                <div className="col-md-4 mb-3">
                    <SetupStat label="Maps" value={on ? 'Enabled' : 'Disabled'} />
                </div>
                <div className="col-md-4 mb-3">
                    <SetupStat label="Latitude" value={location.google_map_latitude || '—'} />
                </div>
                <div className="col-md-4 mb-3">
                    <SetupStat label="Longitude" value={location.google_map_longtitude || '—'} />
                </div>
            </div>
            <div className="row gutters-16">
                <div className="col-xl-7 mb-3">
                    <form onSubmit={onSave}>
                        <ConfigCard
                            title="Map settings"
                            subtitle="Google Maps JavaScript / Places API key"
                            badge={{ on, label: on ? 'Enabled' : 'Disabled' }}
                        >
                            <Toggle label="Enable Google Map" checked={on} onChange={setOn} />
                            <EnvInput
                                label="Map API key"
                                type="password"
                                value={env.MAP_API_KEY}
                                onChange={(v) => setEnv((f) => ({ ...f, MAP_API_KEY: v }))}
                            />
                            <div className="row gutters-16">
                                <div className="col-md-6">
                                    <Field label="Default latitude">
                                        <input
                                            className="form-control"
                                            value={location.google_map_latitude ?? ''}
                                            onChange={(e) => setLocation((l) => ({ ...l, google_map_latitude: e.target.value }))}
                                            placeholder="23.8103"
                                        />
                                    </Field>
                                </div>
                                <div className="col-md-6">
                                    <Field label="Default longitude">
                                        <input
                                            className="form-control"
                                            value={location.google_map_longtitude ?? ''}
                                            onChange={(e) => setLocation((l) => ({ ...l, google_map_longtitude: e.target.value }))}
                                            placeholder="90.4125"
                                        />
                                    </Field>
                                </div>
                            </div>
                            <SaveBar saving={saving} />
                        </ConfigCard>
                    </form>
                </div>
                <div className="col-xl-5 mb-3">
                    <HowItWorks
                        steps={[
                            'Create a Maps API key in Google Cloud Console.',
                            'Restrict it to your domain, then paste it here.',
                            'Set default lat/lng so maps open near your store.',
                        ]}
                    />
                </div>
            </div>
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
            <PageHeader
                kicker="Setup"
                title="Google Firebase"
                description="Enable Firebase-powered push notifications for the storefront / app."
                crumbs={setupCrumbs('Google', 'Firebase')}
            />
            <div className="row gutters-16">
                <div className="col-xl-7 mb-3">
                    <form onSubmit={onSave}>
                        <ConfigCard
                            title="Firebase"
                            subtitle="Master switch for Firebase push features"
                            badge={{ on, label: on ? 'Enabled' : 'Disabled' }}
                        >
                            <Toggle label="Enable Google Firebase" checked={on} onChange={setOn} />
                            <p className="setup-config-note mb-0">
                                Turn this on only after Firebase project credentials are configured in your environment /
                                mobile app config. This toggle activates the feature flag used by the storefront.
                            </p>
                            <SaveBar saving={saving} />
                        </ConfigCard>
                    </form>
                </div>
                <div className="col-xl-5 mb-3">
                    <HowItWorks
                        steps={[
                            'Create a Firebase project and download app credentials.',
                            'Wire keys into your env / mobile config as documented.',
                            'Enable this toggle to activate Firebase features in the shop.',
                        ]}
                    />
                </div>
            </div>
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