import React, { useCallback, useEffect, useMemo, useState } from 'react';
import { adminApi } from '../../../api/client';
import PageHeader from '../../../components/PageHeader';
import { PageLoader } from '../../../components/ui';
import { useShippingSetup } from '../../../context/ShippingSetupContext';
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
    SearchableSelect,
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

/** Shared config UI — matches PageHeader + staff-panel language */
function humanLabel(key) {
    return String(key || '')
        .replace(/_/g, ' ')
        .replace(/\b\w/g, (c) => c.toUpperCase())
        .replace(/\bId\b/g, 'ID')
        .replace(/\bUrl\b/g, 'URL')
        .replace(/\bAws\b/g, 'AWS')
        .replace(/\bSmtp\b/g, 'SMTP')
        .replace(/\bApi\b/g, 'API');
}

function CfgSection({ title, hint, children, className = '', action }) {
    return (
        <Panel title={title} action={action} className={`staff-panel cfg-section mb-3 ${className}`.trim()}>
            {hint ? <p className="cfg-section-hint">{hint}</p> : null}
            <div className="cfg-section-body">{children}</div>
        </Panel>
    );
}

function CfgStatus({ items }) {
    return (
        <div className="row gutters-16 mb-4">
            {items.map((item) => (
                <div className="col-md-4 mb-3" key={item.label}>
                    <div className="staff-stat">
                        <div className="staff-stat-label">{item.label}</div>
                        <div className="staff-stat-value cfg-stat-value">{item.value}</div>
                        {item.hint ? (
                            <div className="staff-stat-link" style={{ pointerEvents: 'none', color: '#64748b' }}>
                                {item.hint}
                            </div>
                        ) : null}
                    </div>
                </div>
            ))}
        </div>
    );
}

function CfgField({ label, hint, children, wide = false }) {
    return (
        <div className={`cfg-field${wide ? ' is-wide' : ''}`}>
            <label className="cfg-label">
                {label}
                {hint ? <span className="cfg-hint">{hint}</span> : null}
            </label>
            <div className="cfg-control">{children}</div>
        </div>
    );
}

function CfgInput({ type = 'text', value, onChange, placeholder, disabled, mono = false }) {
    return (
        <input
            className={`form-control cfg-input${mono ? ' is-mono' : ''}`}
            type={type}
            value={value ?? ''}
            placeholder={placeholder}
            disabled={disabled}
            onChange={(e) => onChange(e.target.value)}
            autoComplete="off"
        />
    );
}

function CfgTextarea({ value, onChange, rows = 5, placeholder }) {
    return (
        <textarea
            className="form-control cfg-input"
            rows={rows}
            value={value ?? ''}
            placeholder={placeholder}
            onChange={(e) => onChange(e.target.value)}
        />
    );
}

function CfgSelect({ value, onChange, options, placeholder = 'Select…', searchPlaceholder = 'Type to search…' }) {
    return (
        <SearchableSelect
            value={value}
            onChange={onChange}
            options={options}
            placeholder={placeholder}
            searchPlaceholder={searchPlaceholder}
            getOptionValue={(o) => String(o.value)}
            getOptionLabel={(o) => String(o.label)}
        />
    );
}

function CfgSwitch({ label, checked, onChange, hint }) {
    return (
        <div className="cfg-switch-row">
            <div className="cfg-switch-meta">
                <div className="cfg-label mb-0">{label}</div>
                {hint ? <div className="cfg-hint d-block mt-1">{hint}</div> : null}
            </div>
            <Toggle label="" checked={checked} onChange={onChange} />
        </div>
    );
}

function CfgSave({ saving, label = 'Save changes', disabled = false }) {
    return (
        <div className="cfg-save-bar">
            <button type="submit" className="btn btn-primary rounded-2 px-4" disabled={saving || disabled}>
                {saving ? 'Saving…' : label}
            </button>
        </div>
    );
}

/** Wrap form content so Save always sits under the left column like SMTP. */
function CfgFormCol({ children, className = 'col-xl-8' }) {
    return <div className={`${className} cfg-form-col`}>{children}</div>;
}

function CfgPill({ on, onLabel = 'Enabled', offLabel = 'Disabled' }) {
    return <span className={`cfg-pill${on ? ' is-on' : ''}`}>{on ? onLabel : offLabel}</span>;
}

/* Keep legacy helpers for Tax / Pickup pages */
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
                        <input className="form-control" value={form.name} onChange={(e) => setForm((f) => ({ ...f, name: e.target.value }))} placeholder="Pickup point name" autoComplete="off" />
                    </Field>
                    <Field label="Address" required>
                        <textarea className="form-control" rows={3} value={form.address} onChange={(e) => setForm((f) => ({ ...f, address: e.target.value }))} placeholder="Street, area, city…" />
                    </Field>
                    <Field label="Phone">
                        <input className="form-control" value={form.phone} onChange={(e) => setForm((f) => ({ ...f, phone: e.target.value }))} placeholder="Contact number" autoComplete="off" />
                    </Field>
                    <Field label="Assigned staff">
                        <SearchableSelect
                            value={form.staff_id}
                            onChange={(val) => setForm((f) => ({ ...f, staff_id: val }))}
                            options={[
                                { value: '', label: 'None' },
                                ...staffs.map((s) => ({ value: String(s.id), label: s.name })),
                            ]}
                            placeholder="None"
                            searchPlaceholder="Search staff…"
                        />
                    </Field>
                    <div className="cfg-switch-row">
                        <div className="cfg-switch-meta">
                            <div className="staff-label mb-0" style={{ textTransform: 'none', letterSpacing: 0, fontSize: '13.5px', fontWeight: 700, color: '#0f172a' }}>
                                Pickup enabled
                            </div>
                            <div className="staff-hint mb-0">Customers can choose this point at checkout.</div>
                        </div>
                        <Toggle label="" checked={form.pick_up_status} onChange={(v) => setForm((f) => ({ ...f, pick_up_status: v }))} />
                    </div>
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
    const configured = !!(form.MAIL_HOST && form.MAIL_FROM_ADDRESS);

    return (
        <div className="staff-page setup-cfg-page">
            <PageHeader
                kicker="Setup"
                title="SMTP Settings"
                description="Outgoing mail for orders, password resets, and account notifications."
                crumbs={setupCrumbs('SMTP')}
            />
            <CfgStatus
                items={[
                    { label: 'Driver', value: driver || '—', hint: 'MAIL_DRIVER' },
                    { label: 'Host', value: form.MAIL_HOST || '—', hint: form.MAIL_PORT ? `Port ${form.MAIL_PORT}` : 'MAIL_HOST' },
                    { label: 'Status', value: configured ? 'Ready' : 'Incomplete', hint: configured ? 'Host + from set' : 'Fill host & from' },
                ]}
            />
            <form onSubmit={onSave}>
                <div className="row gutters-16">
                    <div className="col-xl-8 mb-3">
                        <CfgSection
                            title="Mail configuration"
                            hint="Server credentials and the From identity used on every outgoing email."
                        >
                            <div className="cfg-grid">
                                {SMTP_KEYS.map((key) => (
                                    <CfgField key={key} label={humanLabel(key)}>
                                        <CfgInput
                                            type={key.includes('PASSWORD') ? 'password' : 'text'}
                                            value={form[key]}
                                            onChange={(v) => setForm((f) => ({ ...f, [key]: v }))}
                                            mono
                                        />
                                    </CfgField>
                                ))}
                            </div>
                        </CfgSection>
                        <CfgSave saving={saving} label="Save SMTP" />
                    </div>
                    <div className="col-xl-4 mb-3">
                        <CfgSection title="Send test email" hint="Saves are applied first — use this after updating settings.">
                            <CfgField label="Recipient email" wide>
                                <CfgInput type="email" value={testEmail} onChange={setTestEmail} placeholder="you@example.com" />
                            </CfgField>
                            <button type="button" className="btn btn-soft-primary btn-block rounded-2" disabled={testing} onClick={onTest}>
                                {testing ? 'Sending…' : 'Send test'}
                            </button>
                        </CfgSection>
                    </div>
                </div>
            </form>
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
        <div className="staff-page setup-cfg-page">
            <PageHeader
                kicker="Setup"
                title="Order Configuration"
                description="Minimum cart total required before customers can check out."
                crumbs={setupCrumbs('Order')}
            />
            <CfgStatus
                items={[
                    {
                        label: 'Rule',
                        value: form.minimum_order_amount_check ? 'On' : 'Off',
                        hint: form.minimum_order_amount_check ? 'Enforced at checkout' : 'No cart minimum',
                    },
                    {
                        label: 'Minimum amount',
                        value: form.minimum_order_amount_check ? form.minimum_order_amount || '0' : '—',
                        hint: 'Default currency',
                    },
                    {
                        label: 'Applies to',
                        value: 'Checkout',
                        hint: 'Before shipping & discounts',
                    },
                ]}
            />
            <form onSubmit={onSave}>
                <div className="row gutters-16">
                    <div className="col-xl-8 mb-3">
                        <CfgSection
                            title="Minimum order"
                            hint="Compared to cart subtotal before shipping and discounts."
                            action={<CfgPill on={form.minimum_order_amount_check} />}
                        >
                            <CfgSwitch
                                label="Require minimum order amount"
                                checked={form.minimum_order_amount_check}
                                onChange={(v) => setForm((f) => ({ ...f, minimum_order_amount_check: v }))}
                            />
                            <CfgField label="Minimum amount" hint="System default currency" wide>
                                <CfgInput
                                    type="number"
                                    value={form.minimum_order_amount}
                                    onChange={(v) => setForm((f) => ({ ...f, minimum_order_amount: v }))}
                                    disabled={!form.minimum_order_amount_check}
                                    placeholder="0"
                                />
                            </CfgField>
                        </CfgSection>
                        <CfgSave saving={saving} />
                    </div>
                </div>
            </form>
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
        <div className="staff-page setup-cfg-page">
            <PageHeader
                kicker="Setup"
                title="File System & Cache"
                description="Upload storage, cloud credentials, and cache / session drivers."
                crumbs={setupCrumbs('Filesystem')}
            />
            <CfgStatus
                items={[
                    { label: 'Storage', value: String(driver).toUpperCase(), hint: 'FILESYSTEM_DRIVER' },
                    { label: 'Cache', value: form.CACHE_DRIVER || '—', hint: 'CACHE_DRIVER' },
                    { label: 'Session', value: form.SESSION_DRIVER || '—', hint: 'SESSION_DRIVER' },
                ]}
            />
            <form onSubmit={onSave}>
                <div className="row gutters-16">
                    {FS_GROUPS.map((g) => (
                        <div className="col-xl-6" key={g.title}>
                            <CfgSection
                                title={g.title}
                                hint={
                                    g.title === 'Driver'
                                        ? 'Local stores files on this server. S3 and Backblaze use the cloud.'
                                        : undefined
                                }
                            >
                                <div className="cfg-grid">
                                    {g.keys.map((key) => {
                                        if (key === 'FILESYSTEM_DRIVER') {
                                            return (
                                                <CfgField key={key} label="Filesystem driver" wide>
                                                    <CfgSelect
                                                        value={form[key] ?? 'local'}
                                                        onChange={(v) => setForm((f) => ({ ...f, [key]: v }))}
                                                        options={[
                                                            { value: 'local', label: 'Local' },
                                                            { value: 's3', label: 'AWS S3' },
                                                            { value: 'backblaze', label: 'Backblaze' },
                                                        ]}
                                                        searchPlaceholder="Search driver…"
                                                    />
                                                </CfgField>
                                            );
                                        }
                                        if (key === 'CACHE_DRIVER') {
                                            return (
                                                <CfgField key={key} label="Cache driver">
                                                    <CfgSelect
                                                        value={form[key] ?? 'file'}
                                                        onChange={(v) => setForm((f) => ({ ...f, [key]: v }))}
                                                        options={[
                                                            { value: 'file', label: 'File' },
                                                            { value: 'redis', label: 'Redis' },
                                                            { value: 'database', label: 'Database' },
                                                            { value: 'array', label: 'Array' },
                                                            { value: 'memcached', label: 'Memcached' },
                                                        ]}
                                                        searchPlaceholder="Search driver…"
                                                    />
                                                </CfgField>
                                            );
                                        }
                                        if (key === 'SESSION_DRIVER') {
                                            return (
                                                <CfgField key={key} label="Session driver">
                                                    <CfgSelect
                                                        value={form[key] ?? 'file'}
                                                        onChange={(v) => setForm((f) => ({ ...f, [key]: v }))}
                                                        options={[
                                                            { value: 'file', label: 'File' },
                                                            { value: 'cookie', label: 'Cookie' },
                                                            { value: 'database', label: 'Database' },
                                                            { value: 'redis', label: 'Redis' },
                                                            { value: 'array', label: 'Array' },
                                                        ]}
                                                        searchPlaceholder="Search driver…"
                                                    />
                                                </CfgField>
                                            );
                                        }
                                        return (
                                            <CfgField key={key} label={humanLabel(key)} wide={g.keys.length === 1}>
                                                <CfgInput
                                                    type={key.includes('PASSWORD') || key.includes('SECRET') ? 'password' : 'text'}
                                                    value={form[key]}
                                                    onChange={(v) => setForm((f) => ({ ...f, [key]: v }))}
                                                    mono
                                                />
                                            </CfgField>
                                        );
                                    })}
                                </div>
                            </CfgSection>
                        </div>
                    ))}
                </div>
                <CfgSave saving={saving} label="Save configuration" />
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
        <div className="staff-page setup-cfg-page">
            <PageHeader
                kicker="Setup"
                title="Social Media Logins"
                description="OAuth providers for customer sign-in — Google, Facebook, Twitter, Apple."
                crumbs={setupCrumbs('Social login')}
            />
            <CfgStatus
                items={[
                    { label: 'Providers', value: String(SOCIAL_PROVIDERS.length), hint: 'Available below' },
                    { label: 'Enabled', value: String(enabledCount), hint: 'Shown on login / register' },
                    { label: 'Auth type', value: 'OAuth', hint: 'Client ID + secret' },
                ]}
            />
            <form onSubmit={onSave}>
                <div className="row gutters-16">
                    {SOCIAL_PROVIDERS.map((p) => {
                        const on = isActive(toggles[p.toggle]);
                        return (
                            <div className="col-xl-6" key={p.toggle}>
                                <CfgSection title={p.title} action={<CfgPill on={on} />}>
                                    <CfgSwitch
                                        label={`Enable ${p.title} login`}
                                        checked={on}
                                        onChange={(v) => setToggles((t) => ({ ...t, [p.toggle]: v ? 1 : 0 }))}
                                    />
                                    <div className="cfg-grid">
                                        {p.env.map((key) => (
                                            <CfgField key={key} label={humanLabel(key)} wide={p.env.length === 1}>
                                                <CfgInput
                                                    type={key.includes('SECRET') ? 'password' : 'text'}
                                                    value={env[key]}
                                                    onChange={(v) => setEnv((f) => ({ ...f, [key]: v }))}
                                                    mono
                                                />
                                            </CfgField>
                                        ))}
                                    </div>
                                </CfgSection>
                            </div>
                        );
                    })}
                </div>
                <CfgSave saving={saving} label="Save social logins" />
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
        <div className="staff-page setup-cfg-page">
            <PageHeader
                kicker="Setup"
                title="Facebook Chat"
                description="Messenger customer chat widget on the storefront."
                crumbs={setupCrumbs('Facebook chat')}
            />
            <CfgStatus
                items={[
                    { label: 'Widget', value: form.facebook_chat ? 'On' : 'Off', hint: 'Storefront chat' },
                    { label: 'Page ID', value: form.FACEBOOK_PAGE_ID || '—', hint: 'Facebook Page' },
                    { label: 'Channel', value: 'Messenger', hint: 'Customer support' },
                ]}
            />
            <form onSubmit={onSave}>
                <div className="row gutters-16">
                    <div className="col-xl-8">
                        <CfgSection
                            title="Messenger"
                            hint="Find the numeric Page ID under Facebook Page → About."
                            action={<CfgPill on={form.facebook_chat} />}
                        >
                            <CfgSwitch
                                label="Enable Facebook chat"
                                checked={form.facebook_chat}
                                onChange={(v) => setForm((f) => ({ ...f, facebook_chat: v }))}
                            />
                            <CfgField label="Facebook page ID" wide>
                                <CfgInput
                                    value={form.FACEBOOK_PAGE_ID}
                                    onChange={(v) => setForm((f) => ({ ...f, FACEBOOK_PAGE_ID: v }))}
                                    placeholder="123456789012345"
                                    mono
                                />
                            </CfgField>
                        </CfgSection>
                        <CfgSave saving={saving} />
                    </div>
                </div>
            </form>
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
        <div className="staff-page setup-cfg-page">
            <PageHeader
                kicker="Setup"
                title="WhatsApp Chat"
                description="Floating chat button and optional order notifications."
                crumbs={setupCrumbs('WhatsApp')}
            />
            <CfgStatus
                items={[
                    { label: 'Chat widget', value: form.whatsapp_chat ? 'On' : 'Off' },
                    { label: 'Order via WhatsApp', value: form.whatsapp_order ? 'On' : 'Off' },
                    { label: 'Number', value: form.WHATSAPP_NUMBER || '—', hint: 'With country code' },
                ]}
            />
            <form onSubmit={onSave}>
                <div className="row gutters-16">
                    <div className="col-xl-8">
                        <CfgSection title="Features">
                            <CfgSwitch
                                label="WhatsApp chat widget"
                                checked={form.whatsapp_chat}
                                onChange={(v) => setForm((f) => ({ ...f, whatsapp_chat: v }))}
                            />
                            <CfgSwitch
                                label="Order via WhatsApp"
                                checked={form.whatsapp_order}
                                onChange={(v) => setForm((f) => ({ ...f, whatsapp_order: v }))}
                            />
                            <CfgSwitch
                                label="Include seller products on order message"
                                checked={form.whatsapp_order_seller_prods}
                                onChange={(v) => setForm((f) => ({ ...f, whatsapp_order_seller_prods: v }))}
                            />
                        </CfgSection>
                        <CfgSection title="Contact & template" hint="Use country code without + (example: 8801XXXXXXXXX).">
                            <CfgField label="WhatsApp number" wide>
                                <CfgInput
                                    value={form.WHATSAPP_NUMBER}
                                    onChange={(v) => setForm((f) => ({ ...f, WHATSAPP_NUMBER: v }))}
                                    mono
                                />
                            </CfgField>
                            <CfgField label="Order message template" wide>
                                <CfgTextarea
                                    value={form.order_messege_template}
                                    onChange={(v) => setForm((f) => ({ ...f, order_messege_template: v }))}
                                    rows={6}
                                />
                            </CfgField>
                        </CfgSection>
                        <CfgSave saving={saving} />
                    </div>
                </div>
            </form>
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
        <div className="staff-page setup-cfg-page">
            <PageHeader
                kicker="Setup"
                title="Facebook Comment"
                description="Facebook Comments plugin for blog posts."
                crumbs={setupCrumbs('Facebook comment')}
            />
            <CfgStatus
                items={[
                    { label: 'Plugin', value: form.facebook_comment ? 'On' : 'Off' },
                    { label: 'App ID', value: form.FACEBOOK_APP_ID || '—', hint: 'developers.facebook.com' },
                    { label: 'Used on', value: 'Blog posts', hint: 'Comment threads' },
                ]}
            />
            <form onSubmit={onSave}>
                <div className="row gutters-16">
                    <div className="col-xl-8">
                        <CfgSection
                            title="Comments plugin"
                            hint="Requires a Facebook App ID from developers.facebook.com."
                            action={<CfgPill on={form.facebook_comment} />}
                        >
                            <CfgSwitch
                                label="Enable Facebook comments"
                                checked={form.facebook_comment}
                                onChange={(v) => setForm((f) => ({ ...f, facebook_comment: v }))}
                            />
                            <CfgField label="Facebook App ID" wide>
                                <CfgInput
                                    value={form.FACEBOOK_APP_ID}
                                    onChange={(v) => setForm((f) => ({ ...f, FACEBOOK_APP_ID: v }))}
                                    placeholder="App ID"
                                    mono
                                />
                            </CfgField>
                        </CfgSection>
                        <CfgSave saving={saving} />
                    </div>
                </div>
            </form>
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
        <div className="staff-page setup-cfg-page">
            <PageHeader
                kicker="Setup"
                title="Analytics Tools"
                description="Google Analytics, Tag Manager, and Meta Pixel for storefront tracking."
                crumbs={setupCrumbs('Google', 'Analytics')}
            />
            <CfgStatus
                items={[
                    { label: 'Tools on', value: `${toolsOn} / 3`, hint: 'Active trackers' },
                    { label: 'GA ID', value: env.TRACKING_ID || '—', hint: 'TRACKING_ID' },
                    { label: 'GTM', value: env.GOOGLE_TAG_MANAGER_ID || '—', hint: 'Container' },
                ]}
            />
            <form onSubmit={onSave}>
                <div className="row gutters-16">
                    <div className="col-xl-4">
                        <CfgSection title="Google Analytics" action={<CfgPill on={isActive(toggles.google_analytics)} />}>
                            <CfgSwitch
                                label="Enable Analytics"
                                checked={isActive(toggles.google_analytics)}
                                onChange={(v) => setToggles((t) => ({ ...t, google_analytics: v ? 1 : 0 }))}
                            />
                            <CfgField label="Tracking ID" wide>
                                <CfgInput
                                    value={env.TRACKING_ID}
                                    onChange={(v) => setEnv((f) => ({ ...f, TRACKING_ID: v }))}
                                    placeholder="G-XXXXXXXX"
                                    mono
                                />
                            </CfgField>
                        </CfgSection>
                    </div>
                    <div className="col-xl-4">
                        <CfgSection title="Tag Manager" action={<CfgPill on={isActive(toggles.google_tag_manager)} />}>
                            <CfgSwitch
                                label="Enable Tag Manager"
                                checked={isActive(toggles.google_tag_manager)}
                                onChange={(v) => setToggles((t) => ({ ...t, google_tag_manager: v ? 1 : 0 }))}
                            />
                            <CfgField label="Container ID" wide>
                                <CfgInput
                                    value={env.GOOGLE_TAG_MANAGER_ID}
                                    onChange={(v) => setEnv((f) => ({ ...f, GOOGLE_TAG_MANAGER_ID: v }))}
                                    placeholder="GTM-XXXXXXX"
                                    mono
                                />
                            </CfgField>
                        </CfgSection>
                    </div>
                    <div className="col-xl-4">
                        <CfgSection title="Meta Pixel" action={<CfgPill on={isActive(toggles.facebook_pixel)} />}>
                            <CfgSwitch
                                label="Enable Pixel"
                                checked={isActive(toggles.facebook_pixel)}
                                onChange={(v) => setToggles((t) => ({ ...t, facebook_pixel: v ? 1 : 0 }))}
                            />
                            <CfgField label="Pixel ID" wide>
                                <CfgInput
                                    value={env.FACEBOOK_PIXEL_ID}
                                    onChange={(v) => setEnv((f) => ({ ...f, FACEBOOK_PIXEL_ID: v }))}
                                    mono
                                />
                            </CfgField>
                        </CfgSection>
                    </div>
                </div>
                <CfgSave saving={saving} label="Save analytics" />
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
        <div className="staff-page setup-cfg-page">
            <PageHeader
                kicker="Setup"
                title="Google reCAPTCHA"
                description="Bot protection for login, register, and other public forms."
                crumbs={setupCrumbs('Google', 'reCAPTCHA')}
            />
            <CfgStatus
                items={[
                    { label: 'Status', value: on ? 'On' : 'Off', hint: 'Form protection' },
                    { label: 'Threshold', value: env.RECAPTCHA_SCORE_THRESHOLD || '—', hint: '0–1 score' },
                    { label: 'Version', value: 'v3', hint: 'Invisible challenge' },
                ]}
            />
            <form onSubmit={onSave}>
                <div className="row gutters-16">
                    <div className="col-xl-8">
                        <CfgSection
                            title="reCAPTCHA v3"
                            hint="Score threshold is 0–1. Higher is stricter. Typical: 0.5."
                            action={<CfgPill on={on} />}
                        >
                            <CfgSwitch label="Enable reCAPTCHA" checked={on} onChange={setOn} />
                            <div className="cfg-grid">
                                <CfgField label="Site key">
                                    <CfgInput value={env.CAPTCHA_KEY} onChange={(v) => setEnv((f) => ({ ...f, CAPTCHA_KEY: v }))} mono />
                                </CfgField>
                                <CfgField label="Secret key">
                                    <CfgInput
                                        type="password"
                                        value={env.RECAPTCHA_SECRET_KEY}
                                        onChange={(v) => setEnv((f) => ({ ...f, RECAPTCHA_SECRET_KEY: v }))}
                                        mono
                                    />
                                </CfgField>
                                <CfgField label="Score threshold" wide>
                                    <CfgInput
                                        value={env.RECAPTCHA_SCORE_THRESHOLD}
                                        onChange={(v) => setEnv((f) => ({ ...f, RECAPTCHA_SCORE_THRESHOLD: v }))}
                                        placeholder="0.5"
                                    />
                                </CfgField>
                            </div>
                        </CfgSection>
                        <CfgSave saving={saving} />
                    </div>
                </div>
            </form>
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
        <div className="staff-page setup-cfg-page">
            <PageHeader
                kicker="Setup"
                title="Google Map"
                description="Maps API key and default pin location for storefront maps."
                crumbs={setupCrumbs('Google', 'Map')}
            />
            <CfgStatus
                items={[
                    { label: 'Maps', value: on ? 'On' : 'Off' },
                    { label: 'Latitude', value: location.google_map_latitude || '—' },
                    { label: 'Longitude', value: location.google_map_longtitude || '—' },
                ]}
            />
            <form onSubmit={onSave}>
                <div className="row gutters-16">
                    <div className="col-xl-8">
                        <CfgSection
                            title="Map settings"
                            hint="Restrict the API key to your domain in Google Cloud Console."
                            action={<CfgPill on={on} />}
                        >
                            <CfgSwitch label="Enable Google Map" checked={on} onChange={setOn} />
                            <CfgField label="Map API key" wide>
                                <CfgInput
                                    type="password"
                                    value={env.MAP_API_KEY}
                                    onChange={(v) => setEnv((f) => ({ ...f, MAP_API_KEY: v }))}
                                    mono
                                />
                            </CfgField>
                            <div className="cfg-grid">
                                <CfgField label="Default latitude">
                                    <CfgInput
                                        value={location.google_map_latitude ?? ''}
                                        onChange={(v) => setLocation((l) => ({ ...l, google_map_latitude: v }))}
                                        placeholder="23.8103"
                                    />
                                </CfgField>
                                <CfgField label="Default longitude">
                                    <CfgInput
                                        value={location.google_map_longtitude ?? ''}
                                        onChange={(v) => setLocation((l) => ({ ...l, google_map_longtitude: v }))}
                                        placeholder="90.4125"
                                    />
                                </CfgField>
                            </div>
                        </CfgSection>
                        <CfgSave saving={saving} />
                    </div>
                </div>
            </form>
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
        <div className="staff-page setup-cfg-page">
            <PageHeader
                kicker="Setup"
                title="Google Firebase"
                description="Enable Firebase push notifications for the storefront and app."
                crumbs={setupCrumbs('Google', 'Firebase')}
            />
            <CfgStatus
                items={[
                    { label: 'Firebase', value: on ? 'On' : 'Off', hint: 'Feature flag' },
                    { label: 'Use case', value: 'Push', hint: 'App & storefront' },
                    { label: 'Requires', value: 'Credentials', hint: 'Env / mobile config' },
                ]}
            />
            <form onSubmit={onSave}>
                <div className="row gutters-16">
                    <div className="col-xl-8">
                        <CfgSection
                            title="Firebase"
                            hint="Enable only after Firebase credentials are configured in your environment."
                            action={<CfgPill on={on} />}
                        >
                            <CfgSwitch label="Enable Google Firebase" checked={on} onChange={setOn} />
                        </CfgSection>
                        <CfgSave saving={saving} />
                    </div>
                </div>
            </form>
        </div>
    );
}

const SHIPPING_METHODS = [
    { value: 'area_wise_shipping', title: 'Area wise', hint: 'Rates per city / area' },
    { value: 'zone_wise_shipping', title: 'Zone wise', hint: 'Build zones from cities/areas and set zone costs' },
    { value: 'product_wise_shipping', title: 'Product wise', hint: 'Each product carries shipping cost' },
    { value: 'flat_rate', title: 'Flat rate', hint: 'Single cost for all orders' },
    { value: 'seller_wise_shipping', title: 'Seller wise', hint: 'Shipping handled per seller' },
    { value: 'carrier_wise_shipping', title: 'Carrier wise', hint: 'Carrier rates; uses zones when zones exist' },
];

export function ShippingMethodPage() {
    const { refresh: refreshShipping } = useShippingSetup();
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [selected, setSelected] = useState('flat_rate');
    const [scope, setScope] = useState('international');
    const [countryId, setCountryId] = useState('');
    const [countries, setCountries] = useState([]);

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupShippingMethod();
            const d = res?.data || {};
            setSelected(d.shipping_type || 'flat_rate');
            setScope(d.shipping_scope === 'single_country' ? 'single_country' : 'international');
            setCountryId(d.shipping_country_id ? String(d.shipping_country_id) : '');
            const list = [...(d.countries || [])].sort((a, b) =>
                String(a.name || '').localeCompare(String(b.name || ''))
            );
            setCountries(list);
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
        if (scope === 'single_country' && !countryId) {
            notify.error('Select a country for particular-country shipping.');
            return;
        }
        setSaving(true);
        try {
            const { data: res } = await adminApi.setupShippingMethodUpdate({
                shipping_type: selected,
                shipping_scope: scope,
                shipping_country_id: scope === 'single_country' ? Number(countryId) : null,
            });
            const d = res?.data || {};
            setSelected(d.shipping_type || selected);
            setScope(d.shipping_scope === 'single_country' ? 'single_country' : 'international');
            setCountryId(d.shipping_country_id ? String(d.shipping_country_id) : '');
            if (Array.isArray(d.countries) && d.countries.length) {
                setCountries(
                    [...d.countries].sort((a, b) => String(a.name || '').localeCompare(String(b.name || '')))
                );
            }
            await refreshShipping();
            notify.success(msg(res, 'Shipping method updated.'));
        } catch (err) {
            notify.error(err);
        } finally {
            setSaving(false);
        }
    };

    if (loading) return <PageLoader label="Loading shipping method…" />;

    return (
        <div className="staff-page ship-method-page">
            <PageHeader
                kicker="Setup"
                title="Shipping method"
                description="Choose coverage and cost method. Zone wise builds zones from cities/areas; Carrier wise can price by those zones."
                crumbs={setupCrumbs('Shipping method')}
            />
            <form onSubmit={onSave}>
                <Panel title="Shipping coverage" hint="Controls which countries appear in States, Cities, and Areas.">
                    <div className="row gutters-16 mb-1">
                        <div className="col-md-6 mb-3">
                            <label className={`setup-radio-card${scope === 'international' ? ' is-selected' : ''}`}>
                                <input
                                    type="radio"
                                    name="shipping_scope"
                                    value="international"
                                    checked={scope === 'international'}
                                    onChange={() => setScope('international')}
                                />
                                <span className="setup-radio-card-dot" aria-hidden="true" />
                                <span className="setup-radio-card-body">
                                    <span className="setup-radio-card-title">International</span>
                                    <span className="setup-radio-card-hint">
                                        Ship worldwide. Enable countries, then manage each country’s states, cities, and areas.
                                    </span>
                                </span>
                            </label>
                        </div>
                        <div className="col-md-6 mb-3">
                            <label className={`setup-radio-card${scope === 'single_country' ? ' is-selected' : ''}`}>
                                <input
                                    type="radio"
                                    name="shipping_scope"
                                    value="single_country"
                                    checked={scope === 'single_country'}
                                    onChange={() => setScope('single_country')}
                                />
                                <span className="setup-radio-card-dot" aria-hidden="true" />
                                <span className="setup-radio-card-body">
                                    <span className="setup-radio-card-title">Particular country</span>
                                    <span className="setup-radio-card-hint">
                                        Ship inside one country only. States, cities, and areas show that country’s data.
                                    </span>
                                </span>
                            </label>
                        </div>
                    </div>
                    {scope === 'single_country' ? (
                        <Field label="Country" required hint="Only this country’s states, cities, and areas will be used.">
                            <SearchableSelect
                                value={countryId}
                                onChange={setCountryId}
                                options={[
                                    { value: '', label: 'Select country…' },
                                    ...countries.map((c) => ({
                                        value: String(c.id),
                                        label: `${c.name}${c.code ? ` (${c.code})` : ''}`,
                                    })),
                                ]}
                                placeholder="Select country…"
                                searchPlaceholder="Search country…"
                            />
                        </Field>
                    ) : null}
                </Panel>

                <Panel title="Cost calculation method" hint="How order shipping fees are calculated.">
                    <div className="row gutters-16">
                        {SHIPPING_METHODS.map((m) => (
                            <div className="col-md-6 col-xl-4 mb-3" key={m.value}>
                                <label className={`setup-radio-card${selected === m.value ? ' is-selected' : ''}`}>
                                    <input
                                        type="radio"
                                        name="shipping_type"
                                        value={m.value}
                                        checked={selected === m.value}
                                        onChange={() => setSelected(m.value)}
                                    />
                                    <span className="setup-radio-card-dot" aria-hidden="true" />
                                    <span className="setup-radio-card-body">
                                        <span className="setup-radio-card-title">{m.title}</span>
                                        <span className="setup-radio-card-hint">{m.hint}</span>
                                    </span>
                                </label>
                            </div>
                        ))}
                    </div>
                </Panel>

                <div className="cfg-save-bar">
                    <button type="submit" className="btn btn-primary px-4" disabled={saving}>
                        {saving ? 'Saving…' : 'Save shipping setup'}
                    </button>
                </div>
            </form>
        </div>
    );
}

export function ShippingConfigPage() {
    const { scope, country, shippingType, refresh: refreshShipping } = useShippingSetup();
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
            await Promise.all([load(), refreshShipping()]);
        } catch (err) {
            notify.error(err);
        } finally {
            setSaving(false);
        }
    };

    if (loading) return <PageLoader label="Loading shipping config…" />;

    const scopeLabel =
        scope === 'single_country'
            ? `Particular country${country?.name ? `: ${country.name}` : ''}`
            : 'International';

    return (
        <div className="staff-page">
            <PageHeader
                kicker="Setup"
                title="Shipping configuration"
                description={`Coverage: ${scopeLabel} · Method: ${String(shippingType || '').replace(/_/g, ' ')}`}
                crumbs={setupCrumbs('Shipping configuration')}
            />
            <Panel title="Costs & regions" hint="Change coverage / method from Select Shipping Method.">
                <form onSubmit={onSave}>
                    <div className="row gutters-16">
                        <div className="col-md-6">
                            <Field label="Flat rate shipping cost" hint="Used when flat rate method is active.">
                                <input
                                    type="number"
                                    min="0"
                                    step="any"
                                    className="form-control"
                                    value={form.flat_rate_shipping_cost}
                                    onChange={(e) => setForm((f) => ({ ...f, flat_rate_shipping_cost: e.target.value }))}
                                    placeholder="0.00"
                                />
                            </Field>
                        </div>
                        <div className="col-md-6">
                            <Field label="Shipping cost (admin)" hint="Fallback / admin-side shipping amount.">
                                <input
                                    type="number"
                                    min="0"
                                    step="any"
                                    className="form-control"
                                    value={form.shipping_cost_admin}
                                    onChange={(e) => setForm((f) => ({ ...f, shipping_cost_admin: e.target.value }))}
                                    placeholder="0.00"
                                />
                            </Field>
                        </div>
                    </div>
                    <div className="cfg-switch-row">
                        <div className="cfg-switch-meta">
                            <div className="staff-label mb-0" style={{ textTransform: 'none', letterSpacing: 0, fontSize: '13.5px', fontWeight: 700, color: '#0f172a' }}>
                                Use states in address
                            </div>
                            <div className="staff-hint mb-0">Enable state / province fields in checkout address forms.</div>
                        </div>
                        <Toggle label="" checked={form.has_state} onChange={(v) => setForm((f) => ({ ...f, has_state: v }))} />
                    </div>
                    <div className="cfg-save-bar">
                        <button type="submit" className="btn btn-primary px-4" disabled={saving}>
                            {saving ? 'Saving…' : 'Save configuration'}
                        </button>
                    </div>
                </form>
            </Panel>
        </div>
    );
}