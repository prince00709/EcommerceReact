import React, { useCallback, useEffect, useMemo, useState } from 'react';
import { Link, Navigate } from 'react-router-dom';
import { adminApi } from '../../../api/client';
import MediaField from '../../../components/MediaField';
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
    emptyStateForm,
    emptyCityForm,
    emptyAreaForm,
    emptyCarrierForm,
} from './SetupShared';

function toSelectOptions(rows, { emptyLabel, emptyValue = '', labelKey = 'name', valueKey = 'id' } = {}) {
    const list = (rows || []).map((r) => ({
        value: String(r[valueKey]),
        label: String(r[labelKey] ?? r.name ?? r[valueKey]),
    }));
    if (emptyLabel != null) return [{ value: emptyValue, label: emptyLabel }, ...list];
    return list;
}

function formatCost(value) {
    const n = Number(value);
    if (!Number.isFinite(n)) return '—';
    return n.toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: 2 });
}

function displayName(value) {
    const s = String(value || '').trim();
    if (!s) return '—';
    return s.replace(/\w\S*/g, (w) => w.charAt(0).toUpperCase() + w.slice(1).toLowerCase());
}

function useCountries({ activeOnly = false } = {}) {
    const [countries, setCountries] = useState([]);
    useEffect(() => {
        adminApi
            .setupCountries({ per_page: 500, page: 1 })
            .then(({ data: res }) => {
                const { rows } = parseListResponse(res);
                let list = [...rows].sort((a, b) => String(a.name || '').localeCompare(String(b.name || '')));
                if (activeOnly) list = list.filter((c) => isActive(c.status));
                setCountries(list);
            })
            .catch(() => {});
    }, [activeOnly]);
    return countries;
}

/** Country scope for location pages — only active countries in the selector. */
function useShippingCountryScope() {
    const { isSingleCountry, countryId, country } = useShippingSetup();
    const countries = useCountries({ activeOnly: true });
    const [pickedId, setPickedId] = useState('');

    const fallbackId = useMemo(() => {
        if (isSingleCountry && countryId) return String(countryId);
        const bd = countries.find(
            (c) => String(c.code || '').toUpperCase() === 'BD' || String(c.name || '').toLowerCase() === 'bangladesh'
        );
        if (bd) return String(bd.id);
        if (countries[0]?.id) return String(countries[0].id);
        return '';
    }, [isSingleCountry, countryId, countries]);

    useEffect(() => {
        if (isSingleCountry && countryId) {
            setPickedId(String(countryId));
            return;
        }
        setPickedId((prev) => {
            if (prev && countries.some((c) => String(c.id) === String(prev))) return prev;
            return fallbackId;
        });
    }, [isSingleCountry, countryId, fallbackId, countries]);

    const activeCountryId = String(
        (isSingleCountry && countryId ? countryId : pickedId) || fallbackId || ''
    );
    const activeCountry =
        (isSingleCountry && country) || countries.find((c) => String(c.id) === activeCountryId) || null;

    return {
        isSingleCountry,
        countries,
        activeCountryId,
        activeCountry,
        setPickedId,
        countryLabel: activeCountry?.name || (activeCountryId ? `Country #${activeCountryId}` : 'Select country'),
        hasActiveCountries: countries.length > 0 || (isSingleCountry && !!countryId),
    };
}

function LocationFilters({
    isSingleCountry,
    countries,
    activeCountryId,
    setPickedId,
    countryLabel,
    search,
    setSearch,
    setPage,
}) {
    return (
        <div className="ship-loc-filters">
            {!isSingleCountry ? (
                <div className="ship-loc-country">
                    <SearchableSelect
                        value={activeCountryId}
                        onChange={(val) => {
                            setPickedId(val);
                            setPage(1);
                        }}
                        options={toSelectOptions(countries)}
                        placeholder={countries.length ? 'Active country…' : 'No active countries'}
                        searchPlaceholder="Search active country…"
                        disabled={!countries.length}
                    />
                </div>
            ) : (
                <span className="staff-role-pill mb-0">{countryLabel}</span>
            )}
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
        </div>
    );
}

function RowActions({ onEdit, onDelete }) {
    return (
        <div className="ship-loc-actions">
            <button type="button" className="btn btn-soft-primary btn-sm" onClick={onEdit}>
                Edit
            </button>
            <button type="button" className="btn btn-soft-danger btn-sm" onClick={onDelete}>
                Delete
            </button>
        </div>
    );
}

function useRowSelection(rows, { total = 0 } = {}) {
    const [selected, setSelected] = useState(() => new Set());
    const [scope, setScope] = useState('page'); // page | all
    const ids = useMemo(() => (rows || []).map((r) => r.id), [rows]);
    const totalCount = Number(total) || 0;

    useEffect(() => {
        setSelected((prev) => {
            if (scope === 'all') return new Set(ids);
            const next = new Set();
            ids.forEach((id) => {
                if (prev.has(id)) next.add(id);
            });
            return next;
        });
    }, [ids, scope]);

    useEffect(() => {
        setScope('page');
        setSelected(new Set());
    }, [totalCount]);

    const allSelected = ids.length > 0 && ids.every((id) => selected.has(id));
    const someSelected = ids.some((id) => selected.has(id)) || scope === 'all';

    const toggleAll = () => {
        if (allSelected && scope === 'page') {
            setSelected(new Set());
            setScope('page');
            return;
        }
        setSelected(new Set(ids));
        setScope('page');
    };

    const toggleOne = (id) => {
        setScope('page');
        setSelected((prev) => {
            const next = new Set(prev);
            if (next.has(id)) next.delete(id);
            else next.add(id);
            return next;
        });
    };

    const selectAllMatching = () => {
        setSelected(new Set(ids));
        setScope('all');
    };

    const selectThisPage = () => {
        setSelected(new Set(ids));
        setScope('page');
    };

    const clear = () => {
        setSelected(new Set());
        setScope('page');
    };

    const pageCount = selected.size;
    const effectiveCount = scope === 'all' ? totalCount || pageCount : pageCount;

    return {
        selected,
        selectedIds: [...selected],
        allSelected: scope === 'all' ? ids.length > 0 : allSelected,
        someSelected,
        toggleAll,
        toggleOne,
        clear,
        selectAllMatching,
        selectThisPage,
        scope,
        pageCount,
        totalCount,
        count: effectiveCount,
        hasSelection: scope === 'all' || pageCount > 0,
    };
}

function BulkStatusBar({
    hasSelection,
    pageCount,
    totalCount,
    scope,
    allPageSelected,
    busy,
    onSelectAllMatching,
    onSelectThisPage,
    onActivate,
    onDeactivate,
    onSetCost,
    onClear,
}) {
    if (!hasSelection) return null;
    const canSelectAll = totalCount > pageCount && pageCount > 0;

    return (
        <div className="ship-bulk-bar">
            <div className="ship-bulk-copy">
                <span className="ship-bulk-count">
                    {scope === 'all'
                        ? `All ${totalCount} matching record(s) selected`
                        : `${pageCount} on this page selected`}
                </span>
                {allPageSelected && scope === 'page' && canSelectAll ? (
                    <button type="button" className="btn btn-link btn-sm px-0 ship-bulk-link" disabled={busy} onClick={onSelectAllMatching}>
                        Select all {totalCount} matching
                    </button>
                ) : null}
                {scope === 'all' ? (
                    <button type="button" className="btn btn-link btn-sm px-0 ship-bulk-link" disabled={busy} onClick={onSelectThisPage}>
                        Use this page only
                    </button>
                ) : null}
            </div>
            <div className="ship-bulk-actions">
                {onSetCost ? (
                    <button type="button" className="btn btn-soft-primary btn-sm" disabled={busy} onClick={onSetCost}>
                        Set cost
                    </button>
                ) : null}
                <button type="button" className="btn btn-soft-success btn-sm" disabled={busy} onClick={onActivate}>
                    Activate
                </button>
                <button type="button" className="btn btn-soft-warning btn-sm" disabled={busy} onClick={onDeactivate}>
                    Deactivate
                </button>
                <button type="button" className="btn btn-light btn-sm" disabled={busy} onClick={onClear}>
                    Clear
                </button>
            </div>
        </div>
    );
}

function makeBulkBar(selection, bulkBusy, onActivate, onDeactivate, onSetCost) {
    return (
        <BulkStatusBar
            hasSelection={selection.hasSelection}
            pageCount={selection.pageCount}
            totalCount={selection.totalCount}
            scope={selection.scope}
            allPageSelected={selection.allSelected}
            busy={bulkBusy}
            onSelectAllMatching={selection.selectAllMatching}
            onSelectThisPage={selection.selectThisPage}
            onActivate={onActivate}
            onDeactivate={onDeactivate}
            onSetCost={onSetCost}
            onClear={selection.clear}
        />
    );
}

function BulkCostModal({ open, title, count, busy, onClose, onSave }) {
    const [cost, setCost] = useState('');
    useEffect(() => {
        if (open) setCost('');
    }, [open]);
    if (!open) return null;
    return (
        <div className="ship-modal-backdrop" role="dialog" aria-modal="true">
            <div className="ship-modal-card">
                <div className="ship-modal-head">
                    <h3 className="mb-0">{title}</h3>
                    <button type="button" className="btn btn-light btn-sm" onClick={onClose} disabled={busy}>
                        Close
                    </button>
                </div>
                <p className="ship-modal-hint mb-3">Apply one shipping cost to {count} selected record(s).</p>
                <Field label="Cost" required>
                    <input
                        type="number"
                        min="0"
                        step="any"
                        className="form-control"
                        value={cost}
                        onChange={(e) => setCost(e.target.value)}
                        placeholder="0.00"
                        autoFocus
                    />
                </Field>
                <div className="ship-modal-actions">
                    <button type="button" className="btn btn-light" disabled={busy} onClick={onClose}>
                        Cancel
                    </button>
                    <button
                        type="button"
                        className="btn btn-primary"
                        disabled={busy || cost === ''}
                        onClick={() => onSave(Number(cost))}
                    >
                        {busy ? 'Saving…' : 'Apply cost'}
                    </button>
                </div>
            </div>
        </div>
    );
}

function MultiPickList({ label, options, values, onChange, searchPlaceholder = 'Search…' }) {
    const [q, setQ] = useState('');
    const selected = useMemo(() => new Set((values || []).map(String)), [values]);
    const filtered = useMemo(() => {
        const term = q.trim().toLowerCase();
        if (!term) return options || [];
        return (options || []).filter((o) => String(o.label || '').toLowerCase().includes(term));
    }, [options, q]);

    const toggle = (val) => {
        const next = new Set(selected);
        const key = String(val);
        if (next.has(key)) next.delete(key);
        else next.add(key);
        onChange([...next]);
    };

    const selectFiltered = () => {
        const next = new Set(selected);
        filtered.forEach((o) => next.add(String(o.value)));
        onChange([...next]);
    };

    const clearAll = () => onChange([]);

    return (
        <div className="ship-multipick">
            <div className="ship-multipick-head">
                <span className="staff-label mb-0">{label}</span>
                <div className="d-flex gap-2">
                    <button type="button" className="btn btn-link btn-sm px-0" onClick={selectFiltered}>
                        Select shown
                    </button>
                    <button type="button" className="btn btn-link btn-sm px-0" onClick={clearAll}>
                        Clear
                    </button>
                </div>
            </div>
            <input
                type="search"
                className="form-control form-control-sm mb-2"
                placeholder={searchPlaceholder}
                value={q}
                onChange={(e) => setQ(e.target.value)}
            />
            <div className="ship-multipick-list">
                {filtered.length === 0 ? <div className="text-muted small py-2">No matches.</div> : null}
                {filtered.map((o) => (
                    <label key={o.value} className="ship-multipick-item">
                        <input type="checkbox" checked={selected.has(String(o.value))} onChange={() => toggle(o.value)} />
                        <span>{o.label}</span>
                    </label>
                ))}
            </div>
            <div className="ship-multipick-foot">{selected.size} selected</div>
        </div>
    );
}

function SelectAllCheckbox({ checked, indeterminate, onChange }) {
    const ref = React.useRef(null);
    useEffect(() => {
        if (ref.current) ref.current.indeterminate = !!indeterminate && !checked;
    }, [indeterminate, checked]);
    return (
        <input
            ref={ref}
            type="checkbox"
            className="ship-row-check"
            checked={checked}
            onChange={onChange}
            aria-label="Select all"
        />
    );
}

export function ShippingCountriesPage() {
    const { isSingleCountry, country } = useShippingSetup();
    const [loading, setLoading] = useState(true);
    const [rows, setRows] = useState([]);
    const [meta, setMeta] = useState(null);
    const [search, setSearch] = useState('');
    const [page, setPage] = useState(1);
    const [bulkBusy, setBulkBusy] = useState(false);
    const selection = useRowSelection(rows, { total: meta?.total ?? rows.length });

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupCountries({ search: search || undefined, page, per_page: 15 });
            const { rows: list, meta: pag } = parseListResponse(res);
            setRows(Array.isArray(list) ? list : []);
            setMeta(pag);
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, [page, search]);

    useEffect(() => {
        load();
    }, [load]);

    const onStatus = async (row, checked) => {
        try {
            await adminApi.setupCountryStatus(row.id, { status: checked, name: row.name });
            notify.success('Country updated.');
            await load();
        } catch (err) {
            notify.error(err);
        }
    };

    const onBulkStatus = async (status) => {
        if (!selection.hasSelection) return;
        setBulkBusy(true);
        try {
            await adminApi.setupCountriesBulkStatus({
                status: status ? 1 : 0,
                scope: selection.scope,
                ids: selection.scope === 'page' ? selection.selectedIds : undefined,
                search: search || undefined,
            });
            notify.success(
                status
                    ? `${selection.scope === 'all' ? 'All matching' : 'Selected'} countries activated.`
                    : `${selection.scope === 'all' ? 'All matching' : 'Selected'} countries deactivated.`
            );
            selection.clear();
            await load();
        } catch (err) {
            notify.error(err);
        } finally {
            setBulkBusy(false);
        }
    };

    if (isSingleCountry) {
        return <Navigate to="/admin/setup/shipping/method" replace />;
    }

    if (loading && rows.length === 0) return <PageLoader label="Loading countries…" />;

    return (
        <div className="staff-page">
            <PageHeader
                kicker="Shipping"
                title="Shipping countries"
                description="Enable countries available for international delivery. Select this page or all matching results to bulk activate/deactivate."
                crumbs={setupCrumbs('Shipping', 'Countries')}
            />
            <Panel
                title="Countries"
                hint={country ? `Active focus: ${country.name}` : `${meta?.total ?? rows.length} country record(s)`}
                flush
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
                {loading ? (
                    <PageLoader label="Loading countries…" />
                ) : (
                    <MotionTable
                        rows={rows}
                        meta={meta}
                        page={page}
                        setPage={setPage}
                        selectable
                        selectedIds={selection.selectedIds}
                        allSelected={selection.allSelected}
                        someSelected={selection.someSelected}
                        onToggleAll={selection.toggleAll}
                        onToggleOne={selection.toggleOne}
                        bulkBar={makeBulkBar(selection, bulkBusy, () => onBulkStatus(true), () => onBulkStatus(false))}
                        columns={[
                            ['Name', (r) => <span className="ship-loc-name">{displayName(r.name)}</span>],
                            ['Code', (r) => <span className="ship-loc-muted">{r.code || '—'}</span>],
                            [
                                'Status',
                                (r) => (
                                    <Toggle compact label="" checked={isActive(r.status)} onChange={(v) => onStatus(r, v)} />
                                ),
                            ],
                        ]}
                    />
                )}
            </Panel>
        </div>
    );
}

export function ShippingStatesPage() {
    const { confirm } = useConfirm();
    const { isSingleCountry, countries, activeCountryId, activeCountry, setPickedId, countryLabel, hasActiveCountries } =
        useShippingCountryScope();
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [rows, setRows] = useState([]);
    const [meta, setMeta] = useState(null);
    const [search, setSearch] = useState('');
    const [page, setPage] = useState(1);
    const [drawerOpen, setDrawerOpen] = useState(false);
    const [editing, setEditing] = useState(null);
    const [form, setForm] = useState(emptyStateForm);
    const [bulkBusy, setBulkBusy] = useState(false);
    const selection = useRowSelection(rows, { total: meta?.total ?? rows.length });

    const load = useCallback(async () => {
        if (!activeCountryId) {
            setRows([]);
            setMeta(null);
            setLoading(false);
            return;
        }
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupStates({
                search: search || undefined,
                country_id: activeCountryId,
                page,
                per_page: 15,
            });
            const { rows: list, meta: pag } = parseListResponse(res);
            setRows(Array.isArray(list) ? list : []);
            setMeta(pag);
        } catch (e) {
            setRows([]);
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, [page, search, activeCountryId]);

    useEffect(() => {
        load();
    }, [load]);

    const closeDrawer = (force = false) => {
        if (saving && !force) return;
        setDrawerOpen(false);
        setEditing(null);
        setForm(emptyStateForm);
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            const payload = {
                name: form.name.trim(),
                country_id: Number(form.country_id || activeCountryId),
            };
            if (editing) {
                await adminApi.setupStateUpdate(editing.id, payload);
                notify.success('State updated.');
            } else {
                await adminApi.setupStateCreate(payload);
                notify.success('State created.');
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
        const ok = await confirm({ title: 'Delete state?', message: row.name, confirmText: 'Delete', tone: 'danger' });
        if (!ok) return;
        try {
            await adminApi.setupStateDelete(row.id);
            notify.success('State deleted.');
            await load();
        } catch (err) {
            notify.error(err);
        }
    };

    const onStatus = async (row, checked) => {
        try {
            await adminApi.setupStateStatus(row.id, { status: checked });
            notify.success('Status updated.');
            await load();
        } catch (err) {
            notify.error(err);
        }
    };

    const onBulkStatus = async (status) => {
        if (!selection.hasSelection) return;
        setBulkBusy(true);
        try {
            await adminApi.setupStatesBulkStatus({
                status: status ? 1 : 0,
                scope: selection.scope,
                ids: selection.scope === 'page' ? selection.selectedIds : undefined,
                search: search || undefined,
                country_id: activeCountryId || undefined,
            });
            notify.success(status ? 'States activated.' : 'States deactivated.');
            selection.clear();
            await load();
        } catch (err) {
            notify.error(err);
        } finally {
            setBulkBusy(false);
        }
    };

    const openAdd = () => {
        if (!activeCountryId) {
            notify.error('Enable at least one country first.');
            return;
        }
        setEditing(null);
        setForm({
            ...emptyStateForm,
            country_id: activeCountryId,
        });
        setDrawerOpen(true);
    };

    return (
        <div className="staff-page">
            <PageHeader
                kicker="Shipping"
                title="Shipping states"
                description={`Manage states / provinces for ${countryLabel}. Only active countries can be selected.`}
                crumbs={setupCrumbs('Shipping', 'States')}
                actions={
                    <button type="button" className="btn btn-primary rounded-2 px-4" onClick={openAdd} disabled={!hasActiveCountries}>
                        Add state
                    </button>
                }
            />
            <Panel
                title="States"
                hint={
                    activeCountryId
                        ? `${meta?.total ?? rows.length} record(s) · ${countryLabel}`
                        : 'Enable a country under Shipping Countries to manage states.'
                }
                flush
                action={
                    <LocationFilters
                        isSingleCountry={isSingleCountry}
                        countries={countries}
                        activeCountryId={activeCountryId}
                        setPickedId={setPickedId}
                        countryLabel={countryLabel}
                        search={search}
                        setSearch={setSearch}
                        setPage={setPage}
                    />
                }
            >
                {!activeCountryId ? (
                    <div className="text-center text-muted py-5 px-3">No active country selected. Activate a country first.</div>
                ) : loading ? (
                    <PageLoader label="Loading states…" />
                ) : (
                    <MotionTable
                        rows={rows}
                        meta={meta}
                        page={page}
                        setPage={setPage}
                        selectable
                        selectedIds={selection.selectedIds}
                        allSelected={selection.allSelected}
                        someSelected={selection.someSelected}
                        onToggleAll={selection.toggleAll}
                        onToggleOne={selection.toggleOne}
                        bulkBar={makeBulkBar(selection, bulkBusy, () => onBulkStatus(true), () => onBulkStatus(false))}
                        columns={[
                            ['Name', (r) => <span className="ship-loc-name">{displayName(r.name)}</span>],
                            ...(!isSingleCountry
                                ? [['Country', (r) => <span className="ship-loc-muted">{r.country?.name || activeCountry?.name || '—'}</span>]]
                                : []),
                            [
                                'Status',
                                (r) => (
                                    <Toggle
                                        compact
                                        label=""
                                        checked={isActive(r.status)}
                                        onChange={(v) => onStatus(r, v)}
                                    />
                                ),
                            ],
                            [
                                'Actions',
                                (r) => (
                                    <RowActions
                                        onEdit={() => {
                                            setEditing(r);
                                            setForm({ name: r.name || '', country_id: String(r.country_id || activeCountryId) });
                                            setDrawerOpen(true);
                                        }}
                                        onDelete={() => onDelete(r)}
                                    />
                                ),
                            ],
                        ]}
                    />
                )}
            </Panel>
            <SetupDrawer open={drawerOpen} title={editing ? 'Edit state' : 'Add state'} onClose={closeDrawer}>
                <form onSubmit={onSubmit}>
                    <Field label="Name" required hint="State / province display name.">
                        <input
                            className="form-control"
                            value={form.name}
                            onChange={(e) => setForm((f) => ({ ...f, name: e.target.value }))}
                            placeholder="e.g. Dhaka"
                            autoComplete="off"
                        />
                    </Field>
                    <Field label="Country" required>
                        {isSingleCountry ? (
                            <input className="form-control" value={countryLabel} disabled readOnly />
                        ) : (
                            <SearchableSelect
                                value={form.country_id}
                                onChange={(val) => setForm((f) => ({ ...f, country_id: val }))}
                                options={toSelectOptions(countries)}
                                placeholder="Active country…"
                                searchPlaceholder="Search active country…"
                            />
                        )}
                    </Field>
                    {drawerActions({ saving, onCancel: closeDrawer })}
                </form>
            </SetupDrawer>
        </div>
    );
}

function MotionTable({
    rows,
    meta,
    page,
    setPage,
    columns,
    selectable = false,
    selectedIds = [],
    allSelected = false,
    someSelected = false,
    onToggleAll,
    onToggleOne,
    bulkBar = null,
}) {
    const selectedSet = useMemo(() => new Set(selectedIds), [selectedIds]);
    const colCount = columns.length + (selectable ? 1 : 0);

    return (
        <>
            {bulkBar}
            <div className="table-responsive">
                <table className="table aiz-table mb-0 staff-table">
                    <thead>
                        <tr>
                            {selectable ? (
                                <th style={{ width: 42 }}>
                                    <SelectAllCheckbox
                                        checked={allSelected}
                                        indeterminate={someSelected && !allSelected}
                                        onChange={onToggleAll}
                                    />
                                </th>
                            ) : null}
                            {columns.map(([h]) => (
                                <th key={h} className={h === 'Actions' ? 'text-right' : undefined}>
                                    {h}
                                </th>
                            ))}
                        </tr>
                    </thead>
                    <tbody>
                        {rows.length === 0 && <EmptyTableRow colSpan={colCount} message="No records." />}
                        {rows.map((row) => (
                            <tr key={row.id} className={selectedSet.has(row.id) ? 'is-selected' : undefined}>
                                {selectable ? (
                                    <td>
                                        <input
                                            type="checkbox"
                                            className="ship-row-check"
                                            checked={selectedSet.has(row.id)}
                                            onChange={() => onToggleOne(row.id)}
                                            aria-label={`Select ${row.name || row.id}`}
                                        />
                                    </td>
                                ) : null}
                                {columns.map(([h, render]) => (
                                    <td key={h} className={h === 'Actions' ? 'text-right' : undefined}>
                                        {render(row)}
                                    </td>
                                ))}
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
            <ListPager meta={meta} page={page} setPage={setPage} />
        </>
    );
}

export function ShippingCitiesPage() {
    const { confirm } = useConfirm();
    const { isSingleCountry, countries, activeCountryId, activeCountry, setPickedId, countryLabel, hasActiveCountries } =
        useShippingCountryScope();
    const [states, setStates] = useState([]);
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [rows, setRows] = useState([]);
    const [meta, setMeta] = useState(null);
    const [search, setSearch] = useState('');
    const [page, setPage] = useState(1);
    const [drawerOpen, setDrawerOpen] = useState(false);
    const [editing, setEditing] = useState(null);
    const [form, setForm] = useState(emptyCityForm);
    const [bulkBusy, setBulkBusy] = useState(false);
    const [costOpen, setCostOpen] = useState(false);
    const selection = useRowSelection(rows, { total: meta?.total ?? rows.length });

    const loadStates = useCallback(async (cid) => {
        if (!cid) {
            setStates([]);
            return;
        }
        try {
            const { data: res } = await adminApi.setupStates({ country_id: cid, per_page: 500, page: 1 });
            setStates(parseListResponse(res).rows);
        } catch {
            setStates([]);
        }
    }, []);

    const load = useCallback(async () => {
        if (!activeCountryId) {
            setRows([]);
            setMeta(null);
            setLoading(false);
            return;
        }
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupCities({
                search: search || undefined,
                page,
                per_page: 15,
                country_id: activeCountryId,
            });
            const { rows: list, meta: pag } = parseListResponse(res);
            setRows(Array.isArray(list) ? list : []);
            setMeta(pag);
        } catch (e) {
            setRows([]);
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, [page, search, activeCountryId]);

    useEffect(() => {
        load();
    }, [load]);

    useEffect(() => {
        loadStates(form.country_id || activeCountryId);
    }, [form.country_id, activeCountryId, loadStates]);

    const closeDrawer = (force = false) => {
        if (saving && !force) return;
        setDrawerOpen(false);
        setEditing(null);
        setForm(emptyCityForm);
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            const payload = {
                name: form.name.trim(),
                cost: form.cost !== '' ? Number(form.cost) : 0,
                country_id: Number(form.country_id || activeCountryId),
                state_id: form.state_id ? Number(form.state_id) : null,
            };
            if (editing) {
                await adminApi.setupCityUpdate(editing.id, payload);
                notify.success('City updated.');
            } else {
                await adminApi.setupCityCreate(payload);
                notify.success('City created.');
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
        const ok = await confirm({ title: 'Delete city?', message: row.name, confirmText: 'Delete', tone: 'danger' });
        if (!ok) return;
        try {
            await adminApi.setupCityDelete(row.id);
            notify.success('City deleted.');
            await load();
        } catch (err) {
            notify.error(err);
        }
    };

    const onStatus = async (row, checked) => {
        try {
            await adminApi.setupCityStatus(row.id, { status: checked });
            notify.success('Status updated.');
            await load();
        } catch (err) {
            notify.error(err);
        }
    };

    const onBulkStatus = async (status) => {
        if (!selection.hasSelection) return;
        setBulkBusy(true);
        try {
            await adminApi.setupCitiesBulkStatus({
                status: status ? 1 : 0,
                scope: selection.scope,
                ids: selection.scope === 'page' ? selection.selectedIds : undefined,
                search: search || undefined,
                country_id: activeCountryId || undefined,
            });
            notify.success(status ? 'Cities activated.' : 'Cities deactivated.');
            selection.clear();
            await load();
        } catch (err) {
            notify.error(err);
        } finally {
            setBulkBusy(false);
        }
    };

    const onBulkCost = async (cost) => {
        if (!selection.hasSelection) return;
        setBulkBusy(true);
        try {
            await adminApi.setupCitiesBulkCost({
                cost,
                scope: selection.scope,
                ids: selection.scope === 'page' ? selection.selectedIds : undefined,
                search: search || undefined,
                country_id: activeCountryId || undefined,
            });
            notify.success('Cities cost updated.');
            setCostOpen(false);
            selection.clear();
            await load();
        } catch (err) {
            notify.error(err);
        } finally {
            setBulkBusy(false);
        }
    };

    const openAddCity = () => {
        if (!activeCountryId) {
            notify.error('Enable at least one country first.');
            return;
        }
        setEditing(null);
        setForm({ ...emptyCityForm, country_id: activeCountryId });
        setDrawerOpen(true);
    };

    return (
        <div className="staff-page">
            <PageHeader
                kicker="Shipping"
                title="Shipping cities"
                description={`Manage cities for ${countryLabel}. Only active countries can be selected.`}
                crumbs={setupCrumbs('Shipping', 'Cities')}
                actions={
                    <button type="button" className="btn btn-primary rounded-2 px-4" onClick={openAddCity} disabled={!hasActiveCountries}>
                        Add city
                    </button>
                }
            />
            <Panel
                title="Cities"
                hint={
                    activeCountryId
                        ? `${meta?.total ?? rows.length} record(s) · ${countryLabel}`
                        : 'Enable a country under Shipping Countries to manage cities.'
                }
                flush
                action={
                    <LocationFilters
                        isSingleCountry={isSingleCountry}
                        countries={countries}
                        activeCountryId={activeCountryId}
                        setPickedId={setPickedId}
                        countryLabel={countryLabel}
                        search={search}
                        setSearch={setSearch}
                        setPage={setPage}
                    />
                }
            >
                {!activeCountryId ? (
                    <div className="text-center text-muted py-5 px-3">No active country selected. Activate a country first.</div>
                ) : loading ? (
                    <PageLoader label="Loading cities…" />
                ) : (
                    <MotionTable
                        rows={rows}
                        meta={meta}
                        page={page}
                        setPage={setPage}
                        selectable
                        selectedIds={selection.selectedIds}
                        allSelected={selection.allSelected}
                        someSelected={selection.someSelected}
                        onToggleAll={selection.toggleAll}
                        onToggleOne={selection.toggleOne}
                        bulkBar={makeBulkBar(
                            selection,
                            bulkBusy,
                            () => onBulkStatus(true),
                            () => onBulkStatus(false),
                            () => setCostOpen(true)
                        )}
                        columns={[
                            ['Name', (r) => <span className="ship-loc-name">{displayName(r.name)}</span>],
                            ...(!isSingleCountry
                                ? [['Country', (r) => <span className="ship-loc-muted">{r.country?.name || activeCountry?.name || '—'}</span>]]
                                : []),
                            ['State', (r) => <span className="ship-loc-muted">{displayName(r.state?.name) || '—'}</span>],
                            ['Cost', (r) => formatCost(r.cost)],
                            [
                                'Status',
                                (r) => (
                                    <Toggle compact label="" checked={isActive(r.status)} onChange={(v) => onStatus(r, v)} />
                                ),
                            ],
                            [
                                'Actions',
                                (r) => (
                                    <RowActions
                                        onEdit={() => {
                                            setEditing(r);
                                            setForm({
                                                name: r.name || '',
                                                cost: r.cost != null ? String(r.cost) : '',
                                                country_id: r.country_id ? String(r.country_id) : activeCountryId,
                                                state_id: r.state_id ? String(r.state_id) : '',
                                            });
                                            setDrawerOpen(true);
                                        }}
                                        onDelete={() => onDelete(r)}
                                    />
                                ),
                            ],
                        ]}
                    />
                )}
            </Panel>
            <BulkCostModal
                open={costOpen}
                title="Set city shipping cost"
                count={selection.count}
                busy={bulkBusy}
                onClose={() => setCostOpen(false)}
                onSave={onBulkCost}
            />
            <SetupDrawer open={drawerOpen} title={editing ? 'Edit city' : 'Add city'} onClose={closeDrawer}>
                <form onSubmit={onSubmit}>
                    <Field label="Name" required>
                        <input className="form-control" value={form.name} onChange={(e) => setForm((f) => ({ ...f, name: e.target.value }))} placeholder="City name" autoComplete="off" />
                    </Field>
                    <Field label="Shipping cost" hint="Optional city-level rate when city-wise shipping is used.">
                        <input type="number" min="0" step="any" className="form-control" value={form.cost} onChange={(e) => setForm((f) => ({ ...f, cost: e.target.value }))} placeholder="0.00" />
                    </Field>
                    <Field label="Country" required>
                        {isSingleCountry ? (
                            <input className="form-control" value={countryLabel} disabled readOnly />
                        ) : (
                            <SearchableSelect
                                value={form.country_id}
                                onChange={(val) => setForm((f) => ({ ...f, country_id: val, state_id: '' }))}
                                options={toSelectOptions(countries)}
                                placeholder="Active country…"
                                searchPlaceholder="Search active country…"
                            />
                        )}
                    </Field>
                    <Field label="State">
                        <SearchableSelect
                            value={form.state_id}
                            onChange={(val) => setForm((f) => ({ ...f, state_id: val }))}
                            options={toSelectOptions(states, { emptyLabel: 'None' })}
                            placeholder="None"
                            searchPlaceholder="Search state…"
                        />
                    </Field>
                    {drawerActions({ saving, onCancel: closeDrawer })}
                </form>
            </SetupDrawer>
        </div>
    );
}

export function ShippingAreasPage() {
    const { confirm } = useConfirm();
    const { isSingleCountry, countries, activeCountryId, setPickedId, countryLabel, hasActiveCountries } =
        useShippingCountryScope();
    const [cities, setCities] = useState([]);
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [rows, setRows] = useState([]);
    const [meta, setMeta] = useState(null);
    const [search, setSearch] = useState('');
    const [page, setPage] = useState(1);
    const [drawerOpen, setDrawerOpen] = useState(false);
    const [editing, setEditing] = useState(null);
    const [form, setForm] = useState(emptyAreaForm);
    const [bulkBusy, setBulkBusy] = useState(false);
    const [costOpen, setCostOpen] = useState(false);
    const selection = useRowSelection(rows, { total: meta?.total ?? rows.length });

    useEffect(() => {
        if (!activeCountryId) {
            setCities([]);
            return;
        }
        adminApi
            .setupCities({ per_page: 500, page: 1, country_id: activeCountryId })
            .then(({ data: res }) => setCities(parseListResponse(res).rows))
            .catch(() => setCities([]));
    }, [activeCountryId]);

    const load = useCallback(async () => {
        if (!activeCountryId) {
            setRows([]);
            setMeta(null);
            setLoading(false);
            return;
        }
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupAreas({
                search: search || undefined,
                page,
                per_page: 15,
                country_id: activeCountryId,
            });
            const { rows: list, meta: pag } = parseListResponse(res);
            setRows(Array.isArray(list) ? list : []);
            setMeta(pag);
        } catch (e) {
            setRows([]);
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, [page, search, activeCountryId]);

    useEffect(() => {
        load();
    }, [load]);

    const closeDrawer = (force = false) => {
        if (saving && !force) return;
        setDrawerOpen(false);
        setEditing(null);
        setForm(emptyAreaForm);
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            const payload = { name: form.name.trim(), cost: form.cost !== '' ? Number(form.cost) : 0, city_id: Number(form.city_id) };
            if (editing) {
                await adminApi.setupAreaUpdate(editing.id, payload);
                notify.success('Area updated.');
            } else {
                await adminApi.setupAreaCreate(payload);
                notify.success('Area created.');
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
        const ok = await confirm({ title: 'Delete area?', message: row.name, confirmText: 'Delete', tone: 'danger' });
        if (!ok) return;
        try {
            await adminApi.setupAreaDelete(row.id);
            notify.success('Area deleted.');
            await load();
        } catch (err) {
            notify.error(err);
        }
    };

    const onStatus = async (row, checked) => {
        try {
            await adminApi.setupAreaStatus(row.id, { status: checked });
            notify.success('Status updated.');
            await load();
        } catch (err) {
            notify.error(err);
        }
    };

    const onBulkStatus = async (status) => {
        if (!selection.hasSelection) return;
        setBulkBusy(true);
        try {
            await adminApi.setupAreasBulkStatus({
                status: status ? 1 : 0,
                scope: selection.scope,
                ids: selection.scope === 'page' ? selection.selectedIds : undefined,
                search: search || undefined,
                country_id: activeCountryId || undefined,
            });
            notify.success(status ? 'Areas activated.' : 'Areas deactivated.');
            selection.clear();
            await load();
        } catch (err) {
            notify.error(err);
        } finally {
            setBulkBusy(false);
        }
    };

    const onBulkCost = async (cost) => {
        if (!selection.hasSelection) return;
        setBulkBusy(true);
        try {
            await adminApi.setupAreasBulkCost({
                cost,
                scope: selection.scope,
                ids: selection.scope === 'page' ? selection.selectedIds : undefined,
                search: search || undefined,
                country_id: activeCountryId || undefined,
            });
            notify.success('Areas cost updated.');
            setCostOpen(false);
            selection.clear();
            await load();
        } catch (err) {
            notify.error(err);
        } finally {
            setBulkBusy(false);
        }
    };

    const openAddArea = () => {
        if (!activeCountryId) {
            notify.error('Enable at least one country first.');
            return;
        }
        setEditing(null);
        setForm(emptyAreaForm);
        setDrawerOpen(true);
    };

    return (
        <div className="staff-page">
            <PageHeader
                kicker="Shipping"
                title="Shipping areas"
                description={`Manage delivery areas for ${countryLabel}. Only active countries can be selected.`}
                crumbs={setupCrumbs('Shipping', 'Areas')}
                actions={
                    <button type="button" className="btn btn-primary rounded-2 px-4" onClick={openAddArea} disabled={!hasActiveCountries}>
                        Add area
                    </button>
                }
            />
            <Panel
                title="Areas"
                hint={
                    activeCountryId
                        ? `${meta?.total ?? rows.length} record(s) · ${countryLabel}`
                        : 'Enable a country under Shipping Countries to manage areas.'
                }
                flush
                action={
                    <LocationFilters
                        isSingleCountry={isSingleCountry}
                        countries={countries}
                        activeCountryId={activeCountryId}
                        setPickedId={setPickedId}
                        countryLabel={countryLabel}
                        search={search}
                        setSearch={setSearch}
                        setPage={setPage}
                    />
                }
            >
                {!activeCountryId ? (
                    <div className="text-center text-muted py-5 px-3">No active country selected. Activate a country first.</div>
                ) : loading ? (
                    <PageLoader label="Loading areas…" />
                ) : (
                    <MotionTable
                        rows={rows}
                        meta={meta}
                        page={page}
                        setPage={setPage}
                        selectable
                        selectedIds={selection.selectedIds}
                        allSelected={selection.allSelected}
                        someSelected={selection.someSelected}
                        onToggleAll={selection.toggleAll}
                        onToggleOne={selection.toggleOne}
                        bulkBar={makeBulkBar(
                            selection,
                            bulkBusy,
                            () => onBulkStatus(true),
                            () => onBulkStatus(false),
                            () => setCostOpen(true)
                        )}
                        columns={[
                            ['Name', (r) => <span className="ship-loc-name">{displayName(r.name)}</span>],
                            ['City', (r) => <span className="ship-loc-muted">{displayName(r.city?.name) || '—'}</span>],
                            ['Cost', (r) => formatCost(r.cost)],
                            [
                                'Status',
                                (r) => (
                                    <Toggle compact label="" checked={isActive(r.status)} onChange={(v) => onStatus(r, v)} />
                                ),
                            ],
                            [
                                'Actions',
                                (r) => (
                                    <RowActions
                                        onEdit={() => {
                                            setEditing(r);
                                            setForm({
                                                name: r.name || '',
                                                cost: r.cost != null ? String(r.cost) : '',
                                                city_id: String(r.city_id || ''),
                                            });
                                            setDrawerOpen(true);
                                        }}
                                        onDelete={() => onDelete(r)}
                                    />
                                ),
                            ],
                        ]}
                    />
                )}
            </Panel>
            <BulkCostModal
                open={costOpen}
                title="Set area shipping cost"
                count={selection.count}
                busy={bulkBusy}
                onClose={() => setCostOpen(false)}
                onSave={onBulkCost}
            />
            <SetupDrawer open={drawerOpen} title={editing ? 'Edit area' : 'Add area'} onClose={closeDrawer}>
                <form onSubmit={onSubmit}>
                    <Field label="Name" required>
                        <input className="form-control" value={form.name} onChange={(e) => setForm((f) => ({ ...f, name: e.target.value }))} placeholder="Area name" autoComplete="off" />
                    </Field>
                    <Field label="Cost" hint="Area-wise delivery charge.">
                        <input type="number" min="0" step="any" className="form-control" value={form.cost} onChange={(e) => setForm((f) => ({ ...f, cost: e.target.value }))} placeholder="0.00" />
                    </Field>
                    <Field label="City" required>
                        <SearchableSelect
                            value={form.city_id}
                            onChange={(val) => setForm((f) => ({ ...f, city_id: val }))}
                            options={toSelectOptions(cities, { emptyLabel: 'Select…' })}
                            placeholder="Select…"
                            searchPlaceholder="Search city…"
                        />
                    </Field>
                    {drawerActions({ saving, onCancel: closeDrawer })}
                </form>
            </SetupDrawer>
        </div>
    );
}

export function ShippingZonesPage() {
    const { confirm } = useConfirm();
    const { shippingType, isSingleCountry, loading: shippingLoading } = useShippingSetup();
    const { countries, activeCountryId, setPickedId, countryLabel, hasActiveCountries } = useShippingCountryScope();
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [rows, setRows] = useState([]);
    const [meta, setMeta] = useState(null);
    const [search, setSearch] = useState('');
    const [page, setPage] = useState(1);
    const [view, setView] = useState('list');
    const [editing, setEditing] = useState(null);
    const [cities, setCities] = useState([]);
    const [areas, setAreas] = useState([]);
    const [form, setForm] = useState({ name: '', cost: '', status: true, city_ids: [], area_ids: [] });

    const showZones = shippingType === 'zone_wise_shipping' || shippingType === 'carrier_wise_shipping';

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupZones({ search: search || undefined, page, per_page: 15 });
            const { rows: list, meta: pag } = parseListResponse(res);
            setRows(Array.isArray(list) ? list : []);
            setMeta(pag);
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
        if (!activeCountryId || view !== 'form') return;
        adminApi
            .setupCities({ per_page: 500, page: 1, country_id: activeCountryId })
            .then(({ data: res }) => setCities(parseListResponse(res).rows))
            .catch(() => setCities([]));
        adminApi
            .setupAreas({ per_page: 500, page: 1, country_id: activeCountryId })
            .then(({ data: res }) => setAreas(parseListResponse(res).rows))
            .catch(() => setAreas([]));
    }, [activeCountryId, view]);

    const selectedCityIds = useMemo(() => new Set((form.city_ids || []).map(String)), [form.city_ids]);

    const filteredAreas = useMemo(() => {
        if (!selectedCityIds.size) return [];
        return (areas || []).filter((a) => selectedCityIds.has(String(a.city_id)));
    }, [areas, selectedCityIds]);

    const areaOptions = useMemo(
        () =>
            filteredAreas.map((a) => ({
                value: String(a.id),
                label: a.city?.name ? `${displayName(a.name)} (${displayName(a.city.name)})` : displayName(a.name),
            })),
        [filteredAreas]
    );

    const onCityIdsChange = (vals) => {
        const nextCities = (vals || []).map(String);
        const allowed = new Set(nextCities);
        setForm((f) => ({
            ...f,
            city_ids: nextCities,
            // Keep only areas that still belong to selected cities
            area_ids: (f.area_ids || []).filter((aid) => {
                const area = areas.find((a) => String(a.id) === String(aid));
                return area && allowed.has(String(area.city_id));
            }),
        }));
    };

    const openCreate = () => {
        setEditing(null);
        setForm({
            name: '',
            cost: '',
            status: true,
            city_ids: [],
            area_ids: [],
        });
        setView('form');
    };

    const openEdit = (row) => {
        setEditing(row);
        setForm({
            name: row.name || '',
            cost: row.cost != null ? String(row.cost) : '',
            status: isActive(row.status),
            city_ids: (row.cities || []).map((c) => String(c.id)),
            area_ids: (row.areas || []).map((a) => String(a.id)),
        });
        setView('form');
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        if (!form.name.trim()) {
            notify.error('Zone name is required.');
            return;
        }
        if (!form.city_ids.length && !form.area_ids.length) {
            notify.error('Select at least one city or area.');
            return;
        }
        setSaving(true);
        try {
            const payload = {
                name: form.name.trim(),
                cost: form.cost !== '' ? Number(form.cost) : 0,
                status: form.status ? 1 : 0,
                city_ids: form.city_ids.map(Number),
                area_ids: form.area_ids.map(Number),
            };
            if (editing) {
                await adminApi.setupZoneUpdate(editing.id, payload);
                notify.success('Zone updated.');
            } else {
                await adminApi.setupZoneCreate(payload);
                notify.success('Zone created.');
            }
            setSaving(false);
            setView('list');
            await load();
        } catch (err) {
            notify.error(err);
            setSaving(false);
        }
    };

    const onDelete = async (row) => {
        const ok = await confirm({ title: 'Delete zone?', message: row.name, confirmText: 'Delete', tone: 'danger' });
        if (!ok) return;
        try {
            await adminApi.setupZoneDelete(row.id);
            notify.success('Zone deleted.');
            await load();
        } catch (err) {
            notify.error(err);
        }
    };

    const onStatus = async (row, checked) => {
        try {
            await adminApi.setupZoneStatus(row.id, { status: checked ? 1 : 0 });
            notify.success('Status updated.');
            await load();
        } catch (err) {
            notify.error(err);
        }
    };

    if (shippingLoading) return <PageLoader label="Loading shipping setup…" />;

    if (!showZones) {
        return (
            <div className="staff-page">
                <PageHeader
                    kicker="Shipping"
                    title="Shipping zones"
                    description="Zones appear when shipping method is Zone wise or Carrier wise."
                    crumbs={setupCrumbs('Shipping', 'Zones')}
                />
                <Panel title="Zones unavailable">
                    <p className="mb-3 text-muted">
                        Current method is <strong>{String(shippingType || 'flat_rate').replace(/_/g, ' ')}</strong>. Select{' '}
                        <strong>Zone wise</strong> or <strong>Carrier wise</strong> to manage zones from cities/areas.
                    </p>
                    <Link className="btn btn-primary" to="/admin/setup/shipping/method">
                        Open shipping method
                    </Link>
                </Panel>
            </div>
        );
    }

    if (view === 'form') {
        return (
            <div className="staff-page">
                <PageHeader
                    kicker="Shipping"
                    title={editing ? 'Edit zone' : 'Add zone'}
                    description="Group cities and areas into a delivery zone, then set a zone cost (used by Zone wise shipping)."
                    crumbs={setupCrumbs('Shipping', { label: 'Zones', to: '/admin/setup/shipping/zones' }, editing ? 'Edit' : 'Add')}
                    actions={
                        <button type="button" className="btn btn-primary rounded-2 px-4" disabled={saving} onClick={() => setView('list')}>
                            Back
                        </button>
                    }
                />
                <form onSubmit={onSubmit}>
                    <Panel title="Zone details">
                        <div className="ship-carrier-grid">
                            <Field label="Zone name" required>
                                <input
                                    className="form-control"
                                    value={form.name}
                                    onChange={(e) => setForm((f) => ({ ...f, name: e.target.value }))}
                                    placeholder="e.g. Inside Dhaka"
                                    required
                                />
                            </Field>
                            <Field label="Zone cost" hint="Used when shipping method is Zone wise.">
                                <input
                                    type="number"
                                    min="0"
                                    step="any"
                                    className="form-control"
                                    value={form.cost}
                                    onChange={(e) => setForm((f) => ({ ...f, cost: e.target.value }))}
                                    placeholder="0.00"
                                />
                            </Field>
                            {!isSingleCountry ? (
                                <Field label="Country filter" hint="Filter cities/areas list while building this zone.">
                                    <SearchableSelect
                                        value={activeCountryId}
                                        onChange={setPickedId}
                                        options={toSelectOptions(countries)}
                                        placeholder="Active country…"
                                        searchPlaceholder="Search country…"
                                    />
                                </Field>
                            ) : (
                                <Field label="Country">
                                    <input className="form-control" value={countryLabel} disabled readOnly />
                                </Field>
                            )}
                            <div className="cfg-switch-row">
                                <div className="cfg-switch-meta">
                                    <div className="staff-label mb-0" style={{ textTransform: 'none', letterSpacing: 0, fontSize: '13.5px', fontWeight: 700 }}>
                                        Active
                                    </div>
                                </div>
                                <Toggle label="" checked={form.status} onChange={(v) => setForm((f) => ({ ...f, status: v }))} />
                            </div>
                        </div>
                    </Panel>
                    <Panel
                        title="Locations"
                        hint="Select cities first — Areas list then shows only those cities’ areas. Saving a city also syncs all its areas on the server."
                    >
                        <div className="row gutters-16">
                            <div className="col-md-6 mb-3">
                                <MultiPickList
                                    label="Cities"
                                    options={toSelectOptions(cities)}
                                    values={form.city_ids}
                                    onChange={onCityIdsChange}
                                    searchPlaceholder="Search cities…"
                                />
                            </div>
                            <div className="col-md-6 mb-3">
                                <MultiPickList
                                    label="Areas"
                                    options={areaOptions}
                                    values={form.area_ids}
                                    onChange={(vals) => setForm((f) => ({ ...f, area_ids: vals }))}
                                    searchPlaceholder={
                                        selectedCityIds.size ? 'Search areas of selected cities…' : 'Select a city first…'
                                    }
                                />
                                {!selectedCityIds.size ? (
                                    <div className="staff-hint mt-2 mb-0">Select one or more cities to load their areas.</div>
                                ) : null}
                            </div>
                        </div>
                    </Panel>
                    <div className="ship-carrier-save">
                        <button type="submit" className="btn btn-primary px-4" disabled={saving || !hasActiveCountries}>
                            {saving ? 'Saving…' : 'Save zone'}
                        </button>
                    </div>
                </form>
            </div>
        );
    }

    return (
        <div className="staff-page">
            <PageHeader
                kicker="Shipping"
                title="Shipping zones"
                description="Build zones from cities/areas. Zone wise uses zone cost; Carrier wise can price each zone separately."
                crumbs={setupCrumbs('Shipping', 'Zones')}
                actions={
                    <button type="button" className="btn btn-primary rounded-2 px-4" onClick={openCreate}>
                        Add zone
                    </button>
                }
            />
            <Panel title="Zones" flush hint={`${meta?.total ?? rows.length} zone(s)`} action={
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
            }>
                {loading ? (
                    <PageLoader label="Loading zones…" />
                ) : (
                    <MotionTable
                        rows={rows}
                        meta={meta}
                        page={page}
                        setPage={setPage}
                        columns={[
                            ['Name', (r) => <span className="ship-loc-name">{displayName(r.name)}</span>],
                            ['Cost', (r) => formatCost(r.cost)],
                            ['Cities', (r) => r.cities?.length ?? r.cities_count ?? 0],
                            ['Areas', (r) => r.areas?.length ?? r.areas_count ?? 0],
                            ['Status', (r) => <Toggle compact label="" checked={isActive(r.status)} onChange={(v) => onStatus(r, v)} />],
                            ['Actions', (r) => <RowActions onEdit={() => openEdit(r)} onDelete={() => onDelete(r)} />],
                        ]}
                    />
                )}
            </Panel>
        </div>
    );
}

function blankCarrierRange() {
    return { delimiter1: '0.00', delimiter2: '0.00' };
}

function buildCarrierEditorState(carrier, zones) {
    const zoneList = zones || [];
    const ranges = (carrier?.carrier_ranges || []).map((r) => ({
        delimiter1: String(r.delimiter1 ?? '0.00'),
        delimiter2: String(r.delimiter2 ?? '0.00'),
        billing_type: r.billing_type || 'weight_based',
        id: r.id,
    }));
    const zoneEnabled = {};
    const carrierPrice = {};
    const basePrice = ranges.map(() => '');
    zoneList.forEach((z) => {
        zoneEnabled[z.id] = false;
        carrierPrice[z.id] = ranges.map(() => '');
    });

    (carrier?.carrier_range_prices || []).forEach((p) => {
        const rangeIdx = ranges.findIndex((r) => String(r.id) === String(p.carrier_range_id));
        if (rangeIdx < 0) return;
        if (p.zone_id == null || p.zone_id === '') {
            basePrice[rangeIdx] = String(p.price ?? '');
            return;
        }
        const zi = String(p.zone_id);
        if (!carrierPrice[zi]) carrierPrice[zi] = ranges.map(() => '');
        zoneEnabled[zi] = true;
        carrierPrice[zi][rangeIdx] = String(p.price ?? '');
    });

    if (!ranges.length) {
        ranges.push(blankCarrierRange());
        basePrice.push('');
        zoneList.forEach((z) => {
            carrierPrice[z.id] = [''];
        });
    }

    return {
        form: {
            carrier_name: carrier?.name || '',
            transit_time: carrier?.transit_time || '',
            logo: carrier?.logo != null ? String(carrier.logo) : '',
            logo_url: carrier?.logo_url || '',
            free_shipping: isActive(carrier?.free_shipping),
            billing_type: ranges[0]?.billing_type || carrier?.billing_type || 'weight_based',
        },
        ranges: ranges.map(({ delimiter1, delimiter2 }) => ({ delimiter1, delimiter2 })),
        zoneEnabled,
        carrierPrice,
        basePrice,
    };
}

export function ShippingCarriersPage() {
    const { confirm } = useConfirm();
    const { shippingType, loading: shippingLoading } = useShippingSetup();
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [rows, setRows] = useState([]);
    const [meta, setMeta] = useState(null);
    const [zones, setZones] = useState([]);
    const [page, setPage] = useState(1);
    const [view, setView] = useState('list'); // list | form
    const [editing, setEditing] = useState(null);
    const [form, setForm] = useState(emptyCarrierForm);
    const [ranges, setRanges] = useState([blankCarrierRange()]);
    const [zoneEnabled, setZoneEnabled] = useState({});
    const [carrierPrice, setCarrierPrice] = useState({});
    const [basePrice, setBasePrice] = useState(['']);
    const [bulkBusy, setBulkBusy] = useState(false);
    const selection = useRowSelection(rows, { total: meta?.total ?? rows.length });
    const isCarrierWise = shippingType === 'carrier_wise_shipping';
    // Zone pricing only for carrier-wise + zones that have cities/areas attached
    const pricingZones = useMemo(() => {
        if (!isCarrierWise) return [];
        return (zones || []).filter((z) => {
            const cities = Number(z.cities_count ?? z.cities?.length ?? 0);
            const areas = Number(z.areas_count ?? z.areas?.length ?? 0);
            return cities + areas > 0 || (z.cities?.length || 0) + (z.areas?.length || 0) > 0;
        });
    }, [zones, isCarrierWise]);
    const useZonePricing = isCarrierWise && pricingZones.length > 0;

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupCarriers({ page, per_page: 15 });
            const { rows: list, meta: pag, extraMeta } = parseListResponse(res);
            setRows(Array.isArray(list) ? list : []);
            setMeta(pag);
            const zoneList = Array.isArray(extraMeta?.zones) ? extraMeta.zones : [];
            setZones(zoneList);
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, [page]);

    useEffect(() => {
        load();
    }, [load]);

    const openCreate = () => {
        const state = buildCarrierEditorState(null, useZonePricing ? pricingZones : []);
        setEditing(null);
        setForm(state.form);
        setRanges(state.ranges);
        setZoneEnabled(state.zoneEnabled);
        setCarrierPrice(state.carrierPrice);
        setBasePrice(state.basePrice || ['']);
        setView('form');
    };

    const openEdit = (row) => {
        const full = rows.find((r) => r.id === row.id) || row;
        const state = buildCarrierEditorState(full, useZonePricing ? pricingZones : []);
        setEditing(full);
        setForm(state.form);
        setRanges(state.ranges);
        setZoneEnabled(state.zoneEnabled);
        setCarrierPrice(state.carrierPrice);
        setBasePrice(state.basePrice || state.ranges.map(() => ''));
        setView('form');
    };

    const backToList = () => {
        if (saving) return;
        setView('list');
        setEditing(null);
        setForm(emptyCarrierForm);
        setRanges([blankCarrierRange()]);
        setBasePrice(['']);
    };

    const toggleZone = (zoneId, checked) => {
        const zi = String(zoneId);
        setZoneEnabled((prev) => ({ ...prev, [zi]: checked }));
        if (!checked) {
            setCarrierPrice((prev) => ({
                ...prev,
                [zi]: (prev[zi] || ranges.map(() => '')).map(() => ''),
            }));
        }
    };

    const setPrice = (zoneId, rangeIdx, value) => {
        const zi = String(zoneId);
        setCarrierPrice((prev) => {
            const list = [...(prev[zi] || ranges.map(() => ''))];
            while (list.length < ranges.length) list.push('');
            list[rangeIdx] = value;
            return { ...prev, [zi]: list };
        });
    };

    const setRangeField = (idx, key, value) => {
        setRanges((prev) => prev.map((r, i) => (i === idx ? { ...r, [key]: value } : r)));
    };

    const addRange = () => {
        const last = ranges[ranges.length - 1];
        const d1 = Number(last?.delimiter1 || 0);
        const d2 = Number(last?.delimiter2 || 0);
        if (!d2 || d2 === d1 || d2 < d1) {
            notify.error('Please validate the last range before creating a new one.');
            return;
        }
        setRanges((prev) => [...prev, { delimiter1: Number(d2).toFixed(2), delimiter2: '0.00' }]);
        setBasePrice((prev) => [...prev, '']);
        setCarrierPrice((prev) => {
            const next = { ...prev };
            Object.keys(next).forEach((zi) => {
                next[zi] = [...(next[zi] || []), ''];
            });
            return next;
        });
    };

    const removeRange = (idx) => {
        if (ranges.length <= 1) return;
        setRanges((prev) => prev.filter((_, i) => i !== idx));
        setBasePrice((prev) => prev.filter((_, i) => i !== idx));
        setCarrierPrice((prev) => {
            const next = {};
            Object.keys(prev).forEach((zi) => {
                next[zi] = (prev[zi] || []).filter((_, i) => i !== idx);
            });
            return next;
        });
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        if (!form.carrier_name.trim() || !form.transit_time.trim()) {
            notify.error('Carrier name and transit time are required.');
            return;
        }

        const selectedZones = Object.keys(zoneEnabled).filter((id) => zoneEnabled[id]);
        if (!form.free_shipping) {
            if (useZonePricing && !selectedZones.length) {
                notify.error('Enable at least one zone and set costs.');
                return;
            }
            for (let i = 0; i < ranges.length; i++) {
                const a = Number(ranges[i].delimiter1);
                const b = Number(ranges[i].delimiter2);
                if (!(b > a)) {
                    notify.error('Please put the last range greater than first range.');
                    return;
                }
                if (i > 0 && Number(ranges[i].delimiter1) !== Number(ranges[i - 1].delimiter2)) {
                    notify.error('Please put the first range equal to the previous last range.');
                    return;
                }
            }
        }

        const pricePayload = {};
        selectedZones.forEach((zi) => {
            pricePayload[zi] = ranges.map((_, idx) => Number(carrierPrice[zi]?.[idx] || 0));
        });

        const payload = {
            carrier_name: form.carrier_name.trim(),
            transit_time: form.transit_time.trim(),
            logo: form.logo || null,
            free_shipping: form.free_shipping ? 1 : 0,
            shipping_type: form.free_shipping ? 1 : 0,
            billing_type: form.billing_type,
            delimiter1: ranges.map((r) => r.delimiter1),
            delimiter2: ranges.map((r) => r.delimiter2),
            zones: useZonePricing ? selectedZones.map(Number) : [],
            carrier_price: useZonePricing ? pricePayload : {},
            base_price: useZonePricing ? [] : ranges.map((_, idx) => Number(basePrice[idx] || 0)),
        };

        setSaving(true);
        try {
            if (editing) {
                await adminApi.setupCarrierUpdate(editing.id, payload);
                notify.success('Carrier updated.');
            } else {
                await adminApi.setupCarrierCreate(payload);
                notify.success('Carrier created.');
            }
            setSaving(false);
            setView('list');
            setEditing(null);
            await load();
        } catch (err) {
            notify.error(err);
            setSaving(false);
        }
    };

    const onDelete = async (row) => {
        const ok = await confirm({ title: 'Delete carrier?', message: row.name, confirmText: 'Delete', tone: 'danger' });
        if (!ok) return;
        try {
            await adminApi.setupCarrierDelete(row.id);
            notify.success('Carrier deleted.');
            await load();
        } catch (err) {
            notify.error(err);
        }
    };

    const onStatus = async (row, checked) => {
        try {
            await adminApi.setupCarrierStatus(row.id, { status: checked ? 1 : 0 });
            notify.success('Status updated.');
            await load();
        } catch (err) {
            notify.error(err);
        }
    };

    const onBulkStatus = async (status) => {
        if (!selection.hasSelection) return;
        setBulkBusy(true);
        try {
            await adminApi.setupCarriersBulkStatus({
                status: status ? 1 : 0,
                scope: selection.scope,
                ids: selection.scope === 'page' ? selection.selectedIds : undefined,
            });
            notify.success(status ? 'Carriers activated.' : 'Carriers deactivated.');
            selection.clear();
            await load();
        } catch (err) {
            notify.error(err);
        } finally {
            setBulkBusy(false);
        }
    };

    if (shippingLoading) return <PageLoader label="Loading shipping setup…" />;

    if (!isCarrierWise) {
        return (
            <div className="staff-page">
                <PageHeader
                    kicker="Shipping"
                    title="Shipping carriers"
                    description="Carriers are available only when shipping method is Carrier wise."
                    crumbs={setupCrumbs('Shipping', 'Carriers')}
                />
                <Panel title="Carriers unavailable">
                    <p className="mb-3 text-muted">
                        Current method is <strong>{String(shippingType || 'flat_rate').replace(/_/g, ' ')}</strong>. Switch to{' '}
                        <strong>Carrier wise</strong> to manage carriers
                        {shippingType === 'zone_wise_shipping' ? ' (zones stay under Shipping Zones)' : ''}.
                    </p>
                    <Link className="btn btn-primary" to="/admin/setup/shipping/method">
                        Open shipping method
                    </Link>
                </Panel>
            </div>
        );
    }

    if (loading && rows.length === 0 && view === 'list') return <PageLoader label="Loading carriers…" />;

    if (view === 'form') {
        const unit = form.billing_type === 'price_based' ? '$' : 'kg';
        const rangeLabel =
            form.billing_type === 'price_based'
                ? 'Will be applied when the price is'
                : 'Will be applied when the weight is';
        const rangeTitle =
            form.billing_type === 'price_based' ? 'Price based carrier price range' : 'Weight based carrier price range';

        return (
            <div className="staff-page ship-carrier-page">
                <PageHeader
                    kicker="Shipping"
                    title={editing ? 'Edit carrier' : 'Add new carrier'}
                    description={
                        useZonePricing
                            ? 'Carrier + zone pricing: set weight/price ranges per delivery zone.'
                            : 'Carrier-only pricing: set ranges without zones. Attach cities/areas to a zone to unlock zone pricing.'
                    }
                    crumbs={setupCrumbs('Shipping', { label: 'Carriers', to: '/admin/setup/shipping/carriers' }, editing ? 'Edit' : 'Add')}
                    actions={
                        <button type="button" className="btn btn-primary rounded-2 px-4" onClick={backToList} disabled={saving}>
                            Back
                        </button>
                    }
                />
                <form onSubmit={onSubmit}>
                    <Panel title="Carrier information" hint="Basic carrier profile shown at checkout.">
                        <div className="ship-carrier-grid">
                            <Field label="Carrier name" required>
                                <input
                                    className="form-control"
                                    value={form.carrier_name}
                                    onChange={(e) => setForm((f) => ({ ...f, carrier_name: e.target.value }))}
                                    placeholder="e.g. Steadfast, Pathao"
                                    required
                                />
                            </Field>
                            <Field label="Transit time" required hint="Shown to customers when choosing this carrier.">
                                <input
                                    className="form-control"
                                    value={form.transit_time}
                                    onChange={(e) => setForm((f) => ({ ...f, transit_time: e.target.value }))}
                                    placeholder="e.g. 1–3 business days"
                                    required
                                />
                            </Field>
                            <Field label="Logo" hint="Shown at checkout next to the carrier name.">
                                <MediaField
                                    value={form.logo}
                                    url={form.logo_url}
                                    onChange={(id, url) => setForm((f) => ({ ...f, logo: id, logo_url: url }))}
                                />
                            </Field>
                            <div className="cfg-switch-row">
                                <div className="cfg-switch-meta">
                                    <div className="staff-label mb-0" style={{ textTransform: 'none', letterSpacing: 0, fontSize: '13.5px', fontWeight: 700, color: '#0f172a' }}>
                                        Free shipping?
                                    </div>
                                    <div className="staff-hint mb-0">When on, billing ranges are hidden.</div>
                                </div>
                                <Toggle label="" checked={form.free_shipping} onChange={(v) => setForm((f) => ({ ...f, free_shipping: v }))} />
                            </div>
                            {!form.free_shipping ? (
                                <Field label="Billing type" required>
                                    <SearchableSelect
                                        value={form.billing_type}
                                        onChange={(val) => setForm((f) => ({ ...f, billing_type: val || 'weight_based' }))}
                                        options={[
                                            { value: 'weight_based', label: 'According to Weight' },
                                            { value: 'price_based', label: 'According to Price' },
                                        ]}
                                        placeholder="Select billing type…"
                                        searchPlaceholder="Search…"
                                        searchable
                                    />
                                </Field>
                            ) : null}
                        </div>
                    </Panel>

                    {!form.free_shipping ? (
                        <Panel
                            title={rangeTitle}
                            hint={
                                useZonePricing
                                    ? 'Tick zones to enable, then set cost for each range. Method: carrier + zone.'
                                    : 'No usable zones yet — set a base carrier cost per range. Create a zone with cities/areas first.'
                            }
                        >
                            {!useZonePricing ? (
                                <div className="ship-inline-note mb-3">
                                    Tip: create zones from cities/areas, then edit this carrier again to set zone-wise costs.{' '}
                                    <Link to="/admin/setup/shipping/zones">Manage zones</Link>
                                </div>
                            ) : null}
                            <div className="ship-range-wrap">
                                {ranges.map((range, idx) => (
                                    <div className="ship-range-card" key={`range-${idx}`}>
                                        <div className="ship-range-head">
                                            <strong>Range {idx + 1}</strong>
                                            {ranges.length > 1 ? (
                                                <button type="button" className="btn btn-soft-danger btn-sm" onClick={() => removeRange(idx)}>
                                                    Delete
                                                </button>
                                            ) : null}
                                        </div>
                                        <div className="ship-range-thresholds">
                                            <div className="ship-range-line">
                                                <span>{rangeLabel}</span>
                                                <span className="ship-range-op">&gt;=</span>
                                                <div className="input-group">
                                                    <div className="input-group-prepend">
                                                        <span className="input-group-text">{unit}</span>
                                                    </div>
                                                    <input
                                                        type="number"
                                                        step="0.01"
                                                        className="form-control"
                                                        value={range.delimiter1}
                                                        onChange={(e) => setRangeField(idx, 'delimiter1', e.target.value)}
                                                    />
                                                </div>
                                            </div>
                                            <div className="ship-range-line">
                                                <span>{rangeLabel}</span>
                                                <span className="ship-range-op">&lt;</span>
                                                <div className="input-group">
                                                    <div className="input-group-prepend">
                                                        <span className="input-group-text">{unit}</span>
                                                    </div>
                                                    <input
                                                        type="number"
                                                        step="0.01"
                                                        className="form-control"
                                                        value={range.delimiter2}
                                                        onChange={(e) => setRangeField(idx, 'delimiter2', e.target.value)}
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                        <div className="ship-zone-list">
                                            {useZonePricing ? (
                                                pricingZones.map((zone) => {
                                                    const zi = String(zone.id);
                                                    const enabled = !!zoneEnabled[zi];
                                                    return (
                                                        <div className="ship-zone-row" key={`${zone.id}-${idx}`}>
                                                            <label className="ship-zone-check">
                                                                <input
                                                                    type="checkbox"
                                                                    checked={enabled}
                                                                    onChange={(e) => toggleZone(zone.id, e.target.checked)}
                                                                />
                                                                <span>{zone.name}</span>
                                                            </label>
                                                            <div className="input-group">
                                                                <div className="input-group-prepend">
                                                                    <span className="input-group-text">$</span>
                                                                </div>
                                                                <input
                                                                    type="number"
                                                                    step="0.01"
                                                                    min="0"
                                                                    className="form-control"
                                                                    placeholder="cost"
                                                                    disabled={!enabled}
                                                                    value={carrierPrice[zi]?.[idx] ?? ''}
                                                                    onChange={(e) => setPrice(zone.id, idx, e.target.value)}
                                                                    required={enabled}
                                                                />
                                                            </div>
                                                        </div>
                                                    );
                                                })
                                            ) : (
                                                <div className="ship-zone-row">
                                                    <span className="ship-zone-check">
                                                        <span>Base carrier cost</span>
                                                    </span>
                                                    <div className="input-group">
                                                        <div className="input-group-prepend">
                                                            <span className="input-group-text">$</span>
                                                        </div>
                                                        <input
                                                            type="number"
                                                            step="0.01"
                                                            min="0"
                                                            className="form-control"
                                                            placeholder="cost"
                                                            value={basePrice[idx] ?? ''}
                                                            onChange={(e) =>
                                                                setBasePrice((prev) => {
                                                                    const next = [...prev];
                                                                    next[idx] = e.target.value;
                                                                    return next;
                                                                })
                                                            }
                                                            required
                                                        />
                                                    </div>
                                                </div>
                                            )}
                                        </div>
                                    </div>
                                ))}
                                <button type="button" className="btn btn-primary btn-sm" onClick={addRange}>
                                    Add new range
                                </button>
                            </div>
                        </Panel>
                    ) : null}

                    <div className="ship-carrier-save">
                        <button type="submit" className="btn btn-primary px-4" disabled={saving}>
                            {saving ? 'Saving…' : 'Save carrier'}
                        </button>
                    </div>
                </form>
            </div>
        );
    }

    return (
        <div className="staff-page ship-carrier-page">
            <PageHeader
                kicker="Shipping"
                title="Shipping carriers"
                description="Add, edit, and delete carriers with zone-wise weight or price ranges."
                crumbs={setupCrumbs('Shipping', 'Carriers')}
                actions={
                    <button type="button" className="btn btn-primary rounded-2 px-4" onClick={openCreate}>
                        Add new carrier
                    </button>
                }
            />
            <Panel title="Carriers" flush hint={`${meta?.total ?? rows.length} carrier(s)`}>
                <MotionTable
                    rows={rows}
                    meta={meta}
                    page={page}
                    setPage={setPage}
                    selectable
                    selectedIds={selection.selectedIds}
                    allSelected={selection.allSelected}
                    someSelected={selection.someSelected}
                    onToggleAll={selection.toggleAll}
                    onToggleOne={selection.toggleOne}
                    bulkBar={makeBulkBar(selection, bulkBusy, () => onBulkStatus(true), () => onBulkStatus(false))}
                    columns={[
                        [
                            'Logo',
                            (r) =>
                                r.logo_url ? (
                                    <img src={r.logo_url} alt="" className="ship-carrier-logo" />
                                ) : (
                                    <span className="ship-loc-muted">—</span>
                                ),
                        ],
                        ['Name', (r) => <span className="ship-loc-name">{displayName(r.name)}</span>],
                        ['Transit time', (r) => <span className="ship-loc-muted">{r.transit_time || '—'}</span>],
                        [
                            'Free shipping',
                            (r) => <StatusBadge key="f" active={isActive(r.free_shipping)} activeLabel="Yes" inactiveLabel="No" />,
                        ],
                        [
                            'Status',
                            (r) => (
                                <Toggle compact label="" checked={isActive(r.status)} onChange={(v) => onStatus(r, v)} />
                            ),
                        ],
                        [
                            'Actions',
                            (r) => <RowActions onEdit={() => openEdit(r)} onDelete={() => onDelete(r)} />,
                        ],
                    ]}
                />
            </Panel>
        </div>
    );
}