import React, { useCallback, useEffect, useState } from 'react';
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
    emptyStateForm,
    emptyCityForm,
    emptyAreaForm,
    emptyDivisionForm,
    emptyDistrictForm,
    emptyZoneForm,
    emptyCarrierForm,
} from './SetupShared';

export function ShippingCountriesPage() {
    const [loading, setLoading] = useState(true);
    const [rows, setRows] = useState([]);
    const [meta, setMeta] = useState(null);
    const [search, setSearch] = useState('');
    const [page, setPage] = useState(1);

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupCountries({ search: search || undefined, page, per_page: 15 });
            const { rows: list, meta: pag } = parseListResponse(res);
            setRows(list);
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

    if (loading && rows.length === 0) return <PageLoader label="Loading countries…" />;

    return (
        <div className="staff-page">
            <PageHeader kicker="Shipping" title="Shipping countries" description="Enable countries available for delivery." crumbs={setupCrumbs('Shipping', 'Countries')} />
            <Panel
                title="Countries"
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
                                <th>Code</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.length === 0 && <EmptyTableRow colSpan={3} message="No countries." />}
                            {rows.map((row) => (
                                <tr key={row.id}>
                                    <td className="fw-600">{row.name}</td>
                                    <td>{row.code}</td>
                                    <td>
                                        <Toggle label="" checked={isActive(row.status)} onChange={(v) => onStatus(row, v)} />
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
                <ListPager meta={meta} page={page} setPage={setPage} />
            </Panel>
        </div>
    );
}

function useCountries() {
    const [countries, setCountries] = useState([]);
    useEffect(() => {
        adminApi.setupCountries({ per_page: 500, page: 1 })
            .then(({ data: res }) => {
                const { rows } = parseListResponse(res);
                setCountries(rows);
            })
            .catch(() => {});
    }, []);
    return countries;
}

export function ShippingStatesPage() {
    const { confirm } = useConfirm();
    const countries = useCountries();
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [rows, setRows] = useState([]);
    const [meta, setMeta] = useState(null);
    const [search, setSearch] = useState('');
    const [countryFilter, setCountryFilter] = useState('');
    const [page, setPage] = useState(1);
    const [drawerOpen, setDrawerOpen] = useState(false);
    const [editing, setEditing] = useState(null);
    const [form, setForm] = useState(emptyStateForm);

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupStates({
                search: search || undefined,
                country_id: countryFilter || undefined,
                page,
                per_page: 15,
            });
            const { rows: list, meta: pag } = parseListResponse(res);
            setRows(list);
            setMeta(pag);
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, [page, search, countryFilter]);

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
            const payload = { name: form.name.trim(), country_id: Number(form.country_id) };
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

    if (loading && rows.length === 0) return <PageLoader label="Loading states…" />;

    return (
        <div className="staff-page">
            <PageHeader
                kicker="Shipping"
                title="Shipping states"
                description="States or provinces within active countries."
                crumbs={setupCrumbs('Shipping', 'States')}
                actions={
                    <button type="button" className="btn btn-primary rounded-2 px-4" onClick={() => { setEditing(null); setForm(emptyStateForm); setDrawerOpen(true); }}>
                        Add state
                    </button>
                }
            />
            <Panel
                title="States"
                action={
                    <div className="d-flex flex-wrap gap-2">
                        <select className="form-control form-control-sm" value={countryFilter} onChange={(e) => { setCountryFilter(e.target.value); setPage(1); }}>
                            <option value="">All countries</option>
                            {countries.map((c) => (
                                <option key={c.id} value={c.id}>
                                    {c.name}
                                </option>
                            ))}
                        </select>
                        <input
                            type="search"
                            className="form-control form-control-sm staff-search"
                            placeholder="Search…"
                            value={search}
                            onChange={(e) => { setPage(1); setSearch(e.target.value); }}
                        />
                    </div>
                }
            >
                <motionTable
                    rows={rows}
                    meta={meta}
                    page={page}
                    setPage={setPage}
                    columns={[
                        ['Name', (r) => r.name],
                        ['Country', (r) => r.country?.name || r.country_id],
                        ['Status', (r) => <Toggle key="s" label="" checked={isActive(r.status)} onChange={(v) => onStatus(r, v)} />],
                        [
                            'Actions',
                            (r) => (
                                <div className="text-right text-nowrap" key="a">
                                    <button type="button" className="btn btn-soft-primary btn-sm mr-1" onClick={() => { setEditing(r); setForm({ name: r.name || '', country_id: String(r.country_id || '') }); setDrawerOpen(true); }}>
                                        Edit
                                    </button>
                                    <button type="button" className="btn btn-soft-danger btn-sm" onClick={() => onDelete(r)}>
                                        Delete
                                    </button>
                                </div>
                            ),
                        ],
                    ]}
                />
            </Panel>
            <SetupDrawer open={drawerOpen} title={editing ? 'Edit state' : 'Add state'} onClose={closeDrawer}>
                <form onSubmit={onSubmit}>
                    <Field label="Name" required>
                        <input className="form-control" value={form.name} onChange={(e) => setForm((f) => ({ ...f, name: e.target.value }))} />
                    </Field>
                    <Field label="Country" required>
                        <select className="form-control" value={form.country_id} onChange={(e) => setForm((f) => ({ ...f, country_id: e.target.value }))} required>
                            <option value="">Select…</option>
                            {countries.map((c) => (
                                <option key={c.id} value={c.id}>
                                    {c.name}
                                </option>
                            ))}
                        </select>
                    </Field>
                    {drawerActions({ saving, onCancel: closeDrawer })}
                </form>
            </SetupDrawer>
        </div>
    );
}

function motionTable({ rows, meta, page, setPage, columns }) {
    return (
        <>
            <div className="table-responsive">
                <table className="table aiz-table mb-0 staff-table">
                    <thead>
                        <tr>
                            {columns.map(([h]) => (
                                <th key={h} className={h === 'Actions' ? 'text-right' : undefined}>
                                    {h}
                                </th>
                            ))}
                        </tr>
                    </thead>
                    <tbody>
                        {rows.length === 0 && <EmptyTableRow colSpan={columns.length} message="No records." />}
                        {rows.map((row) => (
                            <tr key={row.id}>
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
    const countries = useCountries();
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

    const loadStates = useCallback(async (countryId) => {
        if (!countryId) {
            setStates([]);
            return;
        }
        try {
            const { data: res } = await adminApi.setupStates({ country_id: countryId, per_page: 500, page: 1 });
            setStates(parseListResponse(res).rows);
        } catch {
            setStates([]);
        }
    }, []);

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupCities({ search: search || undefined, page, per_page: 15 });
            const { rows: list, meta: pag } = parseListResponse(res);
            setRows(list);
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
        loadStates(form.country_id);
    }, [form.country_id, loadStates]);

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
                country_id: form.country_id ? Number(form.country_id) : null,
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

    if (loading && rows.length === 0) return <PageLoader label="Loading cities…" />;

    return (
        <div className="staff-page">
            <PageHeader
                kicker="Shipping"
                title="Shipping cities"
                crumbs={setupCrumbs('Shipping', 'Cities')}
                actions={
                    <button type="button" className="btn btn-primary rounded-2 px-4" onClick={() => { setEditing(null); setForm(emptyCityForm); setDrawerOpen(true); }}>
                        Add city
                    </button>
                }
            />
            <Panel
                title="Cities"
                action={
                    <input
                        type="search"
                        className="form-control form-control-sm staff-search"
                        placeholder="Search…"
                        value={search}
                        onChange={(e) => { setPage(1); setSearch(e.target.value); }}
                    />
                }
            >
                <motionTable
                    rows={rows}
                    meta={meta}
                    page={page}
                    setPage={setPage}
                    columns={[
                        ['Name', (r) => r.name],
                        ['Cost', (r) => r.cost],
                        ['Status', (r) => <Toggle key="s" label="" checked={isActive(r.status)} onChange={(v) => onStatus(r, v)} />],
                        [
                            'Actions',
                            (r) => (
                                <div className="text-right text-nowrap" key="a">
                                    <button
                                        type="button"
                                        className="btn btn-soft-primary btn-sm mr-1"
                                        onClick={() => {
                                            setEditing(r);
                                            setForm({
                                                name: r.name || '',
                                                cost: r.cost != null ? String(r.cost) : '',
                                                country_id: r.country_id ? String(r.country_id) : '',
                                                state_id: r.state_id ? String(r.state_id) : '',
                                            });
                                            setDrawerOpen(true);
                                        }}
                                    >
                                        Edit
                                    </button>
                                    <button type="button" className="btn btn-soft-danger btn-sm" onClick={() => onDelete(r)}>
                                        Delete
                                    </button>
                                </div>
                            ),
                        ],
                    ]}
                />
            </Panel>
            <SetupDrawer open={drawerOpen} title={editing ? 'Edit city' : 'Add city'} onClose={closeDrawer}>
                <form onSubmit={onSubmit}>
                    <Field label="Name" required>
                        <input className="form-control" value={form.name} onChange={(e) => setForm((f) => ({ ...f, name: e.target.value }))} />
                    </Field>
                    <Field label="Shipping cost">
                        <input type="number" min="0" step="any" className="form-control" value={form.cost} onChange={(e) => setForm((f) => ({ ...f, cost: e.target.value }))} />
                    </Field>
                    <Field label="Country" required>
                        <select className="form-control" value={form.country_id} onChange={(e) => setForm((f) => ({ ...f, country_id: e.target.value, state_id: '' }))}>
                            <option value="">Select…</option>
                            {countries.map((c) => (
                                <option key={c.id} value={c.id}>
                                    {c.name}
                                </option>
                            ))}
                        </select>
                    </Field>
                    <Field label="State">
                        <select className="form-control" value={form.state_id} onChange={(e) => setForm((f) => ({ ...f, state_id: e.target.value }))}>
                            <option value="">None</option>
                            {states.map((s) => (
                                <option key={s.id} value={s.id}>
                                    {s.name}
                                </option>
                            ))}
                        </select>
                    </Field>
                    {drawerActions({ saving, onCancel: closeDrawer })}
                </form>
            </SetupDrawer>
        </div>
    );
}

export function ShippingAreasPage() {
    const { confirm } = useConfirm();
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

    useEffect(() => {
        adminApi.setupCities({ per_page: 500, page: 1 })
            .then(({ data: res }) => setCities(parseListResponse(res).rows))
            .catch(() => {});
    }, []);

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupAreas({ search: search || undefined, page, per_page: 15 });
            const { rows: list, meta: pag } = parseListResponse(res);
            setRows(list);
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

    if (loading && rows.length === 0) return <PageLoader label="Loading areas…" />;

    return (
        <div className="staff-page">
            <PageHeader
                kicker="Shipping"
                title="Shipping areas"
                crumbs={setupCrumbs('Shipping', 'Areas')}
                actions={
                    <button type="button" className="btn btn-primary rounded-2 px-4" onClick={() => { setEditing(null); setForm(emptyAreaForm); setDrawerOpen(true); }}>
                        Add area
                    </button>
                }
            />
            <Panel
                title="Areas"
                action={
                    <input type="search" className="form-control form-control-sm staff-search" placeholder="Search…" value={search} onChange={(e) => { setPage(1); setSearch(e.target.value); }} />
                }
            >
                <motionTable
                    rows={rows}
                    meta={meta}
                    page={page}
                    setPage={setPage}
                    columns={[
                        ['Name', (r) => r.name],
                        ['City', (r) => r.city?.name || r.city_id],
                        ['Cost', (r) => r.cost],
                        ['Status', (r) => <Toggle key="s" label="" checked={isActive(r.status)} onChange={(v) => onStatus(r, v)} />],
                        [
                            'Actions',
                            (r) => (
                                <div className="text-right text-nowrap" key="a">
                                    <button
                                        type="button"
                                        className="btn btn-soft-primary btn-sm mr-1"
                                        onClick={() => {
                                            setEditing(r);
                                            setForm({ name: r.name || '', cost: r.cost != null ? String(r.cost) : '', city_id: String(r.city_id || '') });
                                            setDrawerOpen(true);
                                        }}
                                    >
                                        Edit
                                    </button>
                                    <button type="button" className="btn btn-soft-danger btn-sm" onClick={() => onDelete(r)}>
                                        Delete
                                    </button>
                                </div>
                            ),
                        ],
                    ]}
                />
            </Panel>
            <SetupDrawer open={drawerOpen} title={editing ? 'Edit area' : 'Add area'} onClose={closeDrawer}>
                <form onSubmit={onSubmit}>
                    <Field label="Name" required>
                        <input className="form-control" value={form.name} onChange={(e) => setForm((f) => ({ ...f, name: e.target.value }))} />
                    </Field>
                    <Field label="Cost">
                        <input type="number" min="0" step="any" className="form-control" value={form.cost} onChange={(e) => setForm((f) => ({ ...f, cost: e.target.value }))} />
                    </Field>
                    <Field label="City" required>
                        <select className="form-control" value={form.city_id} onChange={(e) => setForm((f) => ({ ...f, city_id: e.target.value }))} required>
                            <option value="">Select…</option>
                            {cities.map((c) => (
                                <option key={c.id} value={c.id}>
                                    {c.name}
                                </option>
                            ))}
                        </select>
                    </Field>
                    {drawerActions({ saving, onCancel: closeDrawer })}
                </form>
            </SetupDrawer>
        </div>
    );
}

export function ShippingDivisionsPage() {
    const { confirm } = useConfirm();
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [rows, setRows] = useState([]);
    const [meta, setMeta] = useState(null);
    const [search, setSearch] = useState('');
    const [page, setPage] = useState(1);
    const [drawerOpen, setDrawerOpen] = useState(false);
    const [editing, setEditing] = useState(null);
    const [form, setForm] = useState(emptyDivisionForm);

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupDivisions({ search: search || undefined, page, per_page: 15 });
            const { rows: list, meta: pag } = parseListResponse(res);
            setRows(list);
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

    const closeDrawer = (force = false) => {
        if (saving && !force) return;
        setDrawerOpen(false);
        setEditing(null);
        setForm(emptyDivisionForm);
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            const payload = { name: form.name.trim() };
            if (editing) {
                await adminApi.setupDivisionUpdate(editing.id, payload);
                notify.success('Division updated.');
            } else {
                await adminApi.setupDivisionCreate(payload);
                notify.success('Division created.');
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
        const ok = await confirm({ title: 'Delete division?', message: row.name, confirmText: 'Delete', tone: 'danger' });
        if (!ok) return;
        try {
            await adminApi.setupDivisionDelete(row.id);
            notify.success('Division deleted.');
            await load();
        } catch (err) {
            notify.error(err);
        }
    };

    const onStatus = async (row, checked) => {
        try {
            await adminApi.setupDivisionStatus(row.id, { status: checked });
            notify.success('Status updated.');
            await load();
        } catch (err) {
            notify.error(err);
        }
    };

    if (loading && rows.length === 0) return <PageLoader label="Loading divisions…" />;

    return (
        <div className="staff-page">
            <PageHeader
                kicker="Shipping"
                title="Shipping divisions"
                crumbs={setupCrumbs('Shipping', 'Divisions')}
                actions={
                    <button type="button" className="btn btn-primary rounded-2 px-4" onClick={() => { setEditing(null); setForm(emptyDivisionForm); setDrawerOpen(true); }}>
                        Add division
                    </button>
                }
            />
            <Panel title="Divisions" action={<input type="search" className="form-control form-control-sm staff-search" value={search} onChange={(e) => { setPage(1); setSearch(e.target.value); }} placeholder="Search…" />}>
                <motionTable
                    rows={rows}
                    meta={meta}
                    page={page}
                    setPage={setPage}
                    columns={[
                        ['Name', (r) => r.name],
                        ['Status', (r) => <Toggle key="s" label="" checked={isActive(r.status)} onChange={(v) => onStatus(r, v)} />],
                        [
                            'Actions',
                            (r) => (
                                <div className="text-right text-nowrap" key="a">
                                    <button type="button" className="btn btn-soft-primary btn-sm mr-1" onClick={() => { setEditing(r); setForm({ name: r.name || '' }); setDrawerOpen(true); }}>
                                        Edit
                                    </button>
                                    <button type="button" className="btn btn-soft-danger btn-sm" onClick={() => onDelete(r)}>
                                        Delete
                                    </button>
                                </div>
                            ),
                        ],
                    ]}
                />
            </Panel>
            <SetupDrawer open={drawerOpen} title={editing ? 'Edit division' : 'Add division'} onClose={closeDrawer}>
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

export function ShippingDistrictsPage() {
    const { confirm } = useConfirm();
    const [divisions, setDivisions] = useState([]);
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [rows, setRows] = useState([]);
    const [meta, setMeta] = useState(null);
    const [search, setSearch] = useState('');
    const [page, setPage] = useState(1);
    const [drawerOpen, setDrawerOpen] = useState(false);
    const [editing, setEditing] = useState(null);
    const [form, setForm] = useState(emptyDistrictForm);

    useEffect(() => {
        adminApi.setupDivisions({ per_page: 500, page: 1 })
            .then(({ data: res }) => setDivisions(parseListResponse(res).rows))
            .catch(() => {});
    }, []);

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupDistricts({ search: search || undefined, page, per_page: 15 });
            const { rows: list, meta: pag } = parseListResponse(res);
            setRows(list);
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

    const closeDrawer = (force = false) => {
        if (saving && !force) return;
        setDrawerOpen(false);
        setEditing(null);
        setForm(emptyDistrictForm);
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            const payload = { name: form.name.trim(), postal_code: form.postal_code || null, division_id: Number(form.division_id) };
            if (editing) {
                await adminApi.setupDistrictUpdate(editing.id, payload);
                notify.success('District updated.');
            } else {
                await adminApi.setupDistrictCreate(payload);
                notify.success('District created.');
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
        const ok = await confirm({ title: 'Delete district?', message: row.name, confirmText: 'Delete', tone: 'danger' });
        if (!ok) return;
        try {
            await adminApi.setupDistrictDelete(row.id);
            notify.success('District deleted.');
            await load();
        } catch (err) {
            notify.error(err);
        }
    };

    if (loading && rows.length === 0) return <PageLoader label="Loading districts…" />;

    return (
        <div className="staff-page">
            <PageHeader
                kicker="Shipping"
                title="Shipping districts"
                crumbs={setupCrumbs('Shipping', 'Districts')}
                actions={
                    <button type="button" className="btn btn-primary rounded-2 px-4" onClick={() => { setEditing(null); setForm(emptyDistrictForm); setDrawerOpen(true); }}>
                        Add district
                    </button>
                }
            />
            <Panel title="Districts" action={<input type="search" className="form-control form-control-sm staff-search" value={search} onChange={(e) => { setPage(1); setSearch(e.target.value); }} placeholder="Search…" />}>
                <motionTable
                    rows={rows}
                    meta={meta}
                    page={page}
                    setPage={setPage}
                    columns={[
                        ['Name', (r) => r.name],
                        ['Postal code', (r) => r.postal_code || '—'],
                        ['Division', (r) => r.division?.name || r.division_id],
                        [
                            'Actions',
                            (r) => (
                                <div className="text-right text-nowrap" key="a">
                                    <button
                                        type="button"
                                        className="btn btn-soft-primary btn-sm mr-1"
                                        onClick={() => {
                                            setEditing(r);
                                            setForm({ name: r.name || '', postal_code: r.postal_code || '', division_id: String(r.division_id || '') });
                                            setDrawerOpen(true);
                                        }}
                                    >
                                        Edit
                                    </button>
                                    <button type="button" className="btn btn-soft-danger btn-sm" onClick={() => onDelete(r)}>
                                        Delete
                                    </button>
                                </div>
                            ),
                        ],
                    ]}
                />
            </Panel>
            <SetupDrawer open={drawerOpen} title={editing ? 'Edit district' : 'Add district'} onClose={closeDrawer} wide>
                <form onSubmit={onSubmit}>
                    <Field label="Name" required>
                        <input className="form-control" value={form.name} onChange={(e) => setForm((f) => ({ ...f, name: e.target.value }))} />
                    </Field>
                    <Field label="Postal code">
                        <input className="form-control" value={form.postal_code} onChange={(e) => setForm((f) => ({ ...f, postal_code: e.target.value }))} />
                    </Field>
                    <Field label="Division" required>
                        <select className="form-control" value={form.division_id} onChange={(e) => setForm((f) => ({ ...f, division_id: e.target.value }))} required>
                            <option value="">Select…</option>
                            {divisions.map((d) => (
                                <option key={d.id} value={d.id}>
                                    {d.name}
                                </option>
                            ))}
                        </select>
                    </Field>
                    {drawerActions({ saving, onCancel: closeDrawer })}
                </form>
            </SetupDrawer>
        </div>
    );
}

export function ShippingZonesPage() {
    const { confirm } = useConfirm();
    const [motionDivisions, setMotionDivisions] = useState([]);
    const [motionAreas, setMotionAreas] = useState([]);
    const [parentZones, setParentZones] = useState([]);
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [rows, setRows] = useState([]);
    const [meta, setMeta] = useState(null);
    const [page, setPage] = useState(1);
    const [drawerOpen, setDrawerOpen] = useState(false);
    const [editing, setEditing] = useState(null);
    const [form, setForm] = useState(emptyZoneForm);

    const loadRefs = useCallback(async () => {
        try {
            const [divRes, areaRes, zoneRes] = await Promise.all([
                adminApi.setupDivisions({ per_page: 500, page: 1 }),
                adminApi.setupAreas({ per_page: 500, page: 1 }),
                adminApi.setupZones({ per_page: 500, page: 1 }),
            ]);
            setMotionDivisions(parseListResponse(divRes.data).rows);
            setMotionAreas(parseListResponse(areaRes.data).rows);
            const zRows = parseListResponse(zoneRes.data).rows;
            setParentZones(zRows.filter((z) => !z.parent_zone_id));
        } catch {
            /* ignore */
        }
    }, []);

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupZones({ page, per_page: 15 });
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
        loadRefs();
    }, [load, loadRefs]);

    const openEdit = (row) => {
        setEditing(row);
        setForm({
            name: row.name || '',
            status: isActive(row.status),
            parent_zone_id: row.parent_zone_id ? String(row.parent_zone_id) : '',
            advanced_payment: isActive(row.advanced_payment),
            division_ids: (row.divisions || []).map((d) => d.id),
            area_ids: (row.areas || []).map((a) => a.id),
        });
        setDrawerOpen(true);
    };

    const closeDrawer = (force = false) => {
        if (saving && !force) return;
        setDrawerOpen(false);
        setEditing(null);
        setForm(emptyZoneForm);
    };

    const toggleId = (key, id) => {
        setForm((f) => {
            const set = new Set(f[key]);
            if (set.has(id)) set.delete(id);
            else set.add(id);
            return { ...f, [key]: [...set] };
        });
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            const payload = {
                name: form.name.trim(),
                status: form.status ? 1 : 0,
                parent_zone_id: form.parent_zone_id ? Number(form.parent_zone_id) : null,
                advanced_payment: form.advanced_payment,
                division_ids: form.parent_zone_id ? undefined : form.division_ids,
                area_ids: form.parent_zone_id ? form.area_ids : undefined,
            };
            if (editing) {
                await adminApi.setupZoneUpdate(editing.id, payload);
                notify.success('Zone updated.');
            } else {
                await adminApi.setupZoneCreate(payload);
                notify.success('Zone created.');
            }
            setSaving(false);
            closeDrawer(true);
            await load();
            await loadRefs();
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
            await loadRefs();
        } catch (err) {
            notify.error(err);
        }
    };

    if (loading && rows.length === 0) return <PageLoader label="Loading zones…" />;

    const isSubZone = !!form.parent_zone_id;

    return (
        <div className="staff-page">
            <PageHeader
                kicker="Shipping"
                title="Shipping zones"
                description="Top-level zones map to divisions; sub-zones map to areas."
                crumbs={setupCrumbs('Shipping', 'Zones')}
                actions={
                    <button type="button" className="btn btn-primary rounded-2 px-4" onClick={() => { setEditing(null); setForm(emptyZoneForm); setDrawerOpen(true); }}>
                        Add zone
                    </button>
                }
            />
            <Panel title="Zones">
                <motionTable
                    rows={rows}
                    meta={meta}
                    page={page}
                    setPage={setPage}
                    columns={[
                        ['Name', (r) => r.name],
                        ['Parent', (r) => r.parent_zone?.name || '—'],
                        ['Status', (r) => <StatusBadge active={isActive(r.status)} />],
                        [
                            'Actions',
                            (r) => (
                                <div className="text-right text-nowrap" key="a">
                                    <button type="button" className="btn btn-soft-primary btn-sm mr-1" onClick={() => openEdit(r)}>
                                        Edit
                                    </button>
                                    <button type="button" className="btn btn-soft-danger btn-sm" onClick={() => onDelete(r)}>
                                        Delete
                                    </button>
                                </div>
                            ),
                        ],
                    ]}
                />
            </Panel>
            <SetupDrawer open={drawerOpen} title={editing ? 'Edit zone' : 'Add zone'} onClose={closeDrawer} wide>
                <form onSubmit={onSubmit}>
                    <Field label="Name" required>
                        <input className="form-control" value={form.name} onChange={(e) => setForm((f) => ({ ...f, name: e.target.value }))} />
                    </Field>
                    <Toggle label="Active" checked={form.status} onChange={(v) => setForm((f) => ({ ...f, status: v }))} />
                    <Toggle label="Advanced payment" checked={form.advanced_payment} onChange={(v) => setForm((f) => ({ ...f, advanced_payment: v }))} />
                    <Field label="Parent zone" hint="Leave empty for a top-level zone (assign divisions). Set parent to create a sub-zone (assign areas).">
                        <select
                            className="form-control"
                            value={form.parent_zone_id}
                            onChange={(e) => setForm((f) => ({ ...f, parent_zone_id: e.target.value, division_ids: [], area_ids: [] }))}
                        >
                            <option value="">Top-level zone</option>
                            {parentZones
                                .filter((z) => !editing || z.id !== editing.id)
                                .map((z) => (
                                    <option key={z.id} value={z.id}>
                                        {z.name}
                                    </option>
                                ))}
                        </select>
                    </Field>
                    {!isSubZone ? (
                        <Field label="Divisions">
                            <div className="staff-perm-grid">
                                {motionDivisions.map((d) => (
                                    <label key={d.id} className="setup-toggle">
                                        <input type="checkbox" checked={form.division_ids.includes(d.id)} onChange={() => toggleId('division_ids', d.id)} />
                                        <span className="setup-toggle-label ml-2">{d.name}</span>
                                    </label>
                                ))}
                            </div>
                        </Field>
                    ) : (
                        <Field label="Areas">
                            <div className="staff-perm-grid">
                                {motionAreas.map((a) => (
                                    <label key={a.id} className="setup-toggle">
                                        <input type="checkbox" checked={form.area_ids.includes(a.id)} onChange={() => toggleId('area_ids', a.id)} />
                                        <span className="setup-toggle-label ml-2">{a.name}</span>
                                    </label>
                                ))}
                            </div>
                        </Field>
                    )}
                    {drawerActions({ saving, onCancel: closeDrawer })}
                </form>
            </SetupDrawer>
        </div>
    );
}

export function ShippingCarriersPage() {
    const { confirm } = useConfirm();
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [rows, setRows] = useState([]);
    const [meta, setMeta] = useState(null);
    const [page, setPage] = useState(1);
    const [drawerOpen, setDrawerOpen] = useState(false);
    const [editing, setEditing] = useState(null);
    const [form, setForm] = useState(emptyCarrierForm);

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const { data: res } = await adminApi.setupCarriers({ page, per_page: 15 });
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
        setForm(emptyCarrierForm);
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            const payload = {
                carrier_name: form.carrier_name.trim(),
                transit_time: form.transit_time.trim() || null,
                free_shipping: form.free_shipping ? 1 : 0,
            };
            if (editing) {
                await adminApi.setupCarrierUpdate(editing.id, payload);
                notify.success('Carrier updated.');
            } else {
                await adminApi.setupCarrierCreate(payload);
                notify.success('Carrier created.');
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

    if (loading && rows.length === 0) return <PageLoader label="Loading carriers…" />;

    return (
        <div className="staff-page">
            <PageHeader
                kicker="Shipping"
                title="Shipping carriers"
                description="Carrier names, transit times, and free-shipping flags."
                crumbs={setupCrumbs('Shipping', 'Carriers')}
                actions={
                    <button type="button" className="btn btn-primary rounded-2 px-4" onClick={() => { setEditing(null); setForm(emptyCarrierForm); setDrawerOpen(true); }}>
                        Add carrier
                    </button>
                }
            />
            <Panel title="Carriers">
                <motionTable
                    rows={rows}
                    meta={meta}
                    page={page}
                    setPage={setPage}
                    columns={[
                        ['Name', (r) => r.name],
                        ['Transit time', (r) => r.transit_time || '—'],
                        ['Free shipping', (r) => <StatusBadge key="f" active={isActive(r.free_shipping)} activeLabel="Yes" inactiveLabel="No" />],
                        [
                            'Actions',
                            (r) => (
                                <div className="text-right text-nowrap" key="a">
                                    <button
                                        type="button"
                                        className="btn btn-soft-primary btn-sm mr-1"
                                        onClick={() => {
                                            setEditing(r);
                                            setForm({
                                                carrier_name: r.name || '',
                                                transit_time: r.transit_time || '',
                                                free_shipping: isActive(r.free_shipping),
                                            });
                                            setDrawerOpen(true);
                                        }}
                                    >
                                        Edit
                                    </button>
                                    <button type="button" className="btn btn-soft-danger btn-sm" onClick={() => onDelete(r)}>
                                        Delete
                                    </button>
                                </div>
                            ),
                        ],
                    ]}
                />
            </Panel>
            <SetupDrawer open={drawerOpen} title={editing ? 'Edit carrier' : 'Add carrier'} onClose={closeDrawer}>
                <form onSubmit={onSubmit}>
                    <Field label="Carrier name" required>
                        <input className="form-control" value={form.carrier_name} onChange={(e) => setForm((f) => ({ ...f, carrier_name: e.target.value }))} />
                    </Field>
                    <Field label="Transit time">
                        <input className="form-control" value={form.transit_time} onChange={(e) => setForm((f) => ({ ...f, transit_time: e.target.value }))} placeholder="e.g. 3–5 business days" />
                    </Field>
                    <Toggle label="Free shipping" checked={form.free_shipping} onChange={(v) => setForm((f) => ({ ...f, free_shipping: v }))} />
                    {drawerActions({ saving, onCancel: closeDrawer })}
                </form>
            </SetupDrawer>
        </div>
    );
}