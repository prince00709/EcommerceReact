import React, { useCallback, useEffect, useMemo, useState } from 'react';
import { Link } from 'react-router-dom';
import { adminApi } from '../../api/client';
import PageHeader from '../../components/PageHeader';
import { PageLoader } from '../../components/ui';
import { useConfirm } from '../../ui/ConfirmContext';
import { notify } from '../../ui/notify';

const emptyStaffForm = {
    name: '',
    email: '',
    mobile: '',
    password: '',
    role_id: '',
};

function StaffDrawer({ open, title, children, onClose, wide = false }) {
    if (!open) return null;
    return (
        <div className="staff-drawer-overlay" onClick={onClose} role="presentation">
            <aside className={`staff-drawer${wide ? ' is-wide' : ''}`} onClick={(e) => e.stopPropagation()} role="dialog" aria-modal="true">
                <div className="staff-drawer-head">
                    <h3 className="mb-0">{title}</h3>
                    <button type="button" className="staff-drawer-close" onClick={onClose} aria-label="Close">
                        ×
                    </button>
                </div>
                <div className="staff-drawer-body">{children}</div>
            </aside>
        </div>
    );
}

function Field({ label, required, children, hint }) {
    return (
        <div className="staff-field">
            <label className="staff-label">
                {label}
                {required && <span className="text-danger"> *</span>}
            </label>
            {children}
            {hint && <div className="staff-hint">{hint}</div>}
        </div>
    );
}

export function AllStaffsPage() {
    const { confirm } = useConfirm();
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [rows, setRows] = useState([]);
    const [meta, setMeta] = useState(null);
    const [search, setSearch] = useState('');
    const [page, setPage] = useState(1);
    const [roles, setRoles] = useState([]);
    const [drawerOpen, setDrawerOpen] = useState(false);
    const [editing, setEditing] = useState(null);
    const [form, setForm] = useState(emptyStaffForm);

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const [{ data: staffRes }, { data: rolesRes }] = await Promise.all([
                adminApi.staff({ search: search || undefined, page, per_page: 12 }),
                adminApi.roles(),
            ]);
            const payload = staffRes?.data;
            setRows(payload?.data || []);
            setMeta(payload || null);
            setRoles(rolesRes?.data || []);
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, [page, search]);

    useEffect(() => {
        load();
    }, [load]);

    const openCreate = () => {
        setEditing(null);
        setForm({ ...emptyStaffForm, role_id: roles[0]?.id ? String(roles[0].id) : '' });
        setDrawerOpen(true);
    };

    const openEdit = (row) => {
        setEditing(row);
        setForm({
            name: row.user?.name || '',
            email: row.user?.email || '',
            mobile: row.user?.phone || '',
            password: '',
            role_id: row.role_id ? String(row.role_id) : '',
        });
        setDrawerOpen(true);
    };

    const closeDrawer = () => {
        if (saving) return;
        setDrawerOpen(false);
        setEditing(null);
        setForm(emptyStaffForm);
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        if (!form.name.trim() || !form.email.trim() || !form.role_id) {
            notify.warning('Name, email and role are required.');
            return;
        }
        if (!editing && !form.password) {
            notify.warning('Password is required for new staff.');
            return;
        }

        setSaving(true);
        try {
            const payload = {
                name: form.name.trim(),
                email: form.email.trim(),
                mobile: form.mobile.trim() || null,
                role_id: Number(form.role_id),
            };
            if (form.password) payload.password = form.password;

            if (editing) {
                await adminApi.staffUpdate(editing.id, payload);
                notify.success('Staff updated successfully.');
            } else {
                payload.password = form.password;
                await adminApi.staffCreate(payload);
                notify.success('Staff created successfully.');
            }
            setSaving(false);
            setDrawerOpen(false);
            setEditing(null);
            setForm(emptyStaffForm);
            await load();
        } catch (err) {
            notify.error(err);
            setSaving(false);
        }
    };

    const onDelete = async (row) => {
        const ok = await confirm({
            title: 'Delete staff?',
            message: `Remove ${row.user?.name || 'this staff member'} and their login access?`,
            confirmText: 'Delete staff',
            tone: 'danger',
        });
        if (!ok) return;
        try {
            await adminApi.staffDelete(row.id);
            notify.success('Staff deleted successfully.');
            await load();
        } catch (err) {
            notify.error(err);
        }
    };

    const stats = useMemo(() => {
        const total = meta?.total ?? rows.length;
        const withRole = rows.filter((r) => r.role_id).length;
        return { total, withRole, roles: roles.length };
    }, [meta, rows, roles]);

    if (loading && rows.length === 0) return <PageLoader label="Loading staff…" />;

    return (
        <div className="staff-page">
            <PageHeader
                kicker="Staffs"
                title="All staffs"
                description="Invite team members, assign roles, and manage their access to the admin panel."
                crumbs={[
                    { label: 'Admin', to: '/admin' },
                    { label: 'Staffs' },
                    { label: 'All staffs' },
                ]}
                actions={
                    <button type="button" className="btn btn-primary rounded-2 px-4" onClick={openCreate}>
                        Add staff
                    </button>
                }
            />

            <div className="row gutters-16 mb-4">
                <div className="col-md-4 mb-3">
                    <div className="staff-stat">
                        <div className="staff-stat-label">Total staff</div>
                        <div className="staff-stat-value">{stats.total}</div>
                    </div>
                </div>
                <div className="col-md-4 mb-3">
                    <div className="staff-stat">
                        <div className="staff-stat-label">On this page</div>
                        <div className="staff-stat-value">{stats.withRole}</div>
                    </div>
                </div>
                <div className="col-md-4 mb-3">
                    <div className="staff-stat">
                        <div className="staff-stat-label">Available roles</div>
                        <div className="staff-stat-value">{stats.roles}</div>
                        <Link to="/admin/staff/roles" className="staff-stat-link">
                            Manage permissions →
                        </Link>
                    </div>
                </div>
            </div>

            <div className="sys-panel staff-panel">
                <div className="sys-panel-head">
                    <div className="staff-toolbar">
                        <div>
                            <h3 className="mb-0">Staff directory</h3>
                            <div className="text-muted fs-12 mt-1">Search, edit, or remove team accounts</div>
                        </div>
                        <div className="staff-search">
                            <input
                                type="search"
                                className="form-control form-control-sm"
                                placeholder="Search name, email, phone…"
                                value={search}
                                onChange={(e) => {
                                    setPage(1);
                                    setSearch(e.target.value);
                                }}
                            />
                        </div>
                    </div>
                </div>

                <div className="table-responsive">
                    <table className="table aiz-table mb-0 staff-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Staff</th>
                                <th>Contact</th>
                                <th>Role</th>
                                <th className="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.length === 0 && (
                                <tr>
                                    <td colSpan={5}>
                                        <div className="staff-empty">
                                            <div className="staff-empty-title">No staff found</div>
                                            <div className="staff-empty-text">Invite your first team member to manage the store.</div>
                                            <button type="button" className="btn btn-primary btn-sm" onClick={openCreate}>
                                                Add staff
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            )}
                            {rows.map((row, idx) => (
                                <tr key={row.id}>
                                    <td className="text-muted fs-13">{(meta?.from || 1) + idx}</td>
                                    <td>
                                        <div className="staff-person">
                                            <div className="staff-avatar">{(row.user?.name || '?').charAt(0).toUpperCase()}</div>
                                            <div>
                                                <div className="fw-700">{row.user?.name || '—'}</div>
                                                <div className="text-muted fs-12">ID #{row.id}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div className="fw-600 fs-13">{row.user?.email || '—'}</div>
                                        <div className="text-muted fs-12">{row.user?.phone || 'No phone'}</div>
                                    </td>
                                    <td>
                                        <span className="staff-role-pill">{row.role?.name || 'Unassigned'}</span>
                                    </td>
                                    <td className="text-right text-nowrap">
                                        <button type="button" className="btn btn-soft-primary btn-sm mr-1" onClick={() => openEdit(row)}>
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

                {meta?.last_page > 1 && (
                    <div className="staff-pager">
                        <button type="button" className="btn btn-light btn-sm" disabled={page <= 1} onClick={() => setPage((p) => p - 1)}>
                            Previous
                        </button>
                        <span className="fs-13 text-muted">
                            Page {meta.current_page} of {meta.last_page}
                        </span>
                        <button
                            type="button"
                            className="btn btn-light btn-sm"
                            disabled={page >= meta.last_page}
                            onClick={() => setPage((p) => p + 1)}
                        >
                            Next
                        </button>
                    </div>
                )}
            </div>

            <StaffDrawer open={drawerOpen} title={editing ? 'Edit staff' : 'Add staff'} onClose={closeDrawer}>
                <form onSubmit={onSubmit} className="staff-form-grid">
                    <Field label="Full name" required>
                        <input
                            className="form-control"
                            value={form.name}
                            onChange={(e) => setForm((f) => ({ ...f, name: e.target.value }))}
                            placeholder="e.g. Ayesha Rahman"
                            required
                        />
                    </Field>
                    <Field label="Email" required>
                        <input
                            type="email"
                            className="form-control"
                            value={form.email}
                            onChange={(e) => setForm((f) => ({ ...f, email: e.target.value }))}
                            placeholder="name@company.com"
                            required
                        />
                    </Field>
                    <Field label="Mobile">
                        <input
                            className="form-control"
                            value={form.mobile}
                            onChange={(e) => setForm((f) => ({ ...f, mobile: e.target.value }))}
                            placeholder="01XXXXXXXXX"
                        />
                    </Field>
                    <Field label="Role" required>
                        <select
                            className="form-control"
                            value={form.role_id}
                            onChange={(e) => setForm((f) => ({ ...f, role_id: e.target.value }))}
                            required
                        >
                            <option value="">Select role</option>
                            {roles.map((r) => (
                                <option key={r.id} value={r.id}>
                                    {r.name}
                                </option>
                            ))}
                        </select>
                    </Field>
                    <Field
                        label="Password"
                        required={!editing}
                        hint={editing ? 'Leave blank to keep the current password.' : 'Minimum 6 characters.'}
                    >
                        <input
                            type="password"
                            className="form-control"
                            value={form.password}
                            onChange={(e) => setForm((f) => ({ ...f, password: e.target.value }))}
                            autoComplete="new-password"
                            required={!editing}
                            minLength={editing && !form.password ? undefined : 6}
                            placeholder={editing ? '••••••••' : 'Create a password'}
                        />
                    </Field>
                    <div className="staff-drawer-actions">
                        <button type="button" className="btn btn-light" onClick={closeDrawer} disabled={saving}>
                            Cancel
                        </button>
                        <button type="submit" className="btn btn-primary px-4" disabled={saving}>
                            {saving ? 'Saving…' : editing ? 'Update staff' : 'Create staff'}
                        </button>
                    </div>
                </form>
            </StaffDrawer>
        </div>
    );
}

export function StaffRolesPage() {
    const { confirm } = useConfirm();
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [roles, setRoles] = useState([]);
    const [groups, setGroups] = useState([]);
    const [drawerOpen, setDrawerOpen] = useState(false);
    const [editing, setEditing] = useState(null);
    const [name, setName] = useState('');
    const [selected, setSelected] = useState(() => new Set());
    const [filter, setFilter] = useState('');

    const load = useCallback(async () => {
        setLoading(true);
        try {
            const [{ data: rolesRes }, { data: permRes }] = await Promise.all([
                adminApi.roles(),
                adminApi.permissionsGrouped(),
            ]);
            setRoles(rolesRes?.data || []);
            setGroups(permRes?.data || []);
        } catch (e) {
            notify.error(e);
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        load();
    }, [load]);

    const openCreate = () => {
        setEditing(null);
        setName('');
        setSelected(new Set());
        setFilter('');
        setDrawerOpen(true);
    };

    const openEdit = (role) => {
        setEditing(role);
        setName(role.name || '');
        setSelected(new Set((role.permission_ids || []).map(Number)));
        setFilter('');
        setDrawerOpen(true);
    };

    const closeDrawer = () => {
        if (saving) return;
        setDrawerOpen(false);
        setEditing(null);
        setName('');
        setSelected(new Set());
    };

    const togglePermission = (id) => {
        setSelected((prev) => {
            const next = new Set(prev);
            if (next.has(id)) next.delete(id);
            else next.add(id);
            return next;
        });
    };

    const toggleSection = (group) => {
        const ids = group.permissions.map((p) => p.id);
        const allOn = ids.every((id) => selected.has(id));
        setSelected((prev) => {
            const next = new Set(prev);
            ids.forEach((id) => {
                if (allOn) next.delete(id);
                else next.add(id);
            });
            return next;
        });
    };

    const filteredGroups = useMemo(() => {
        const q = filter.trim().toLowerCase();
        if (!q) return groups;
        return groups
            .map((g) => ({
                ...g,
                permissions: g.permissions.filter(
                    (p) => p.label.toLowerCase().includes(q) || p.name.toLowerCase().includes(q) || g.label.toLowerCase().includes(q),
                ),
            }))
            .filter((g) => g.permissions.length > 0);
    }, [groups, filter]);

    const onSubmit = async (e) => {
        e.preventDefault();
        if (!name.trim()) {
            notify.warning('Role name is required.');
            return;
        }
        setSaving(true);
        try {
            const payload = {
                name: name.trim(),
                permissions: Array.from(selected),
            };
            if (editing) {
                await adminApi.roleUpdate(editing.id, payload);
                notify.success('Role updated successfully.');
            } else {
                await adminApi.roleCreate(payload);
                notify.success('Role created successfully.');
            }
            setSaving(false);
            setDrawerOpen(false);
            setEditing(null);
            setName('');
            setSelected(new Set());
            await load();
        } catch (err) {
            notify.error(err);
            setSaving(false);
        }
    };

    const onDelete = async (role) => {
        const ok = await confirm({
            title: 'Delete role?',
            message: `Permanently remove the “${role.name}” role and its permission map?`,
            confirmText: 'Delete role',
            tone: 'danger',
        });
        if (!ok) return;
        try {
            await adminApi.roleDelete(role.id);
            notify.success('Role deleted successfully.');
            await load();
        } catch (err) {
            notify.error(err);
        }
    };

    if (loading) return <PageLoader label="Loading roles & permissions…" />;

    return (
        <div className="staff-page">
            <PageHeader
                kicker="Staffs"
                title="Staff permissions"
                description="Create roles and fine-tune which admin modules each role can access."
                crumbs={[
                    { label: 'Admin', to: '/admin' },
                    { label: 'Staffs', to: '/admin/staff' },
                    { label: 'Staff permissions' },
                ]}
                actions={
                    <button type="button" className="btn btn-primary rounded-2 px-4" onClick={openCreate}>
                        Add new role
                    </button>
                }
            />

            <div className="row gutters-16 mb-4">
                <div className="col-md-4 mb-3">
                    <div className="staff-stat">
                        <div className="staff-stat-label">Roles</div>
                        <div className="staff-stat-value">{roles.length}</div>
                    </div>
                </div>
                <div className="col-md-4 mb-3">
                    <div className="staff-stat">
                        <div className="staff-stat-label">Permission groups</div>
                        <div className="staff-stat-value">{groups.length}</div>
                    </div>
                </div>
                <div className="col-md-4 mb-3">
                    <div className="staff-stat">
                        <div className="staff-stat-label">Total permissions</div>
                        <div className="staff-stat-value">{groups.reduce((n, g) => n + g.permissions.length, 0)}</div>
                    </div>
                </div>
            </div>

            <div className="sys-panel staff-panel">
                <div className="sys-panel-head">
                    <div>
                        <h3 className="mb-0">Roles</h3>
                        <div className="text-muted fs-12 mt-1">Each role controls which admin modules staff can open</div>
                    </div>
                </div>
                <div className="p-3 p-md-4">
                    {roles.length === 0 && (
                        <div className="staff-empty">
                            <div className="staff-empty-title">No roles yet</div>
                            <div className="staff-empty-text">Create a role, then assign staff to it.</div>
                            <button type="button" className="btn btn-primary btn-sm" onClick={openCreate}>
                                Add new role
                            </button>
                        </div>
                    )}
                    {roles.map((role) => (
                        <div className="staff-role-card" key={role.id}>
                            <div className="staff-role-card-main">
                                <div className="staff-role-icon">{(role.name || 'R').charAt(0).toUpperCase()}</div>
                                <div>
                                    <div className="fw-800">{role.name}</div>
                                    <div className="text-muted fs-12 mt-1">
                                        Role ID #{role.id} ·{' '}
                                        <span className="staff-role-pill">{role.permissions_count || 0} permissions</span>
                                    </div>
                                </div>
                            </div>
                            <div className="staff-role-actions">
                                <button type="button" className="btn btn-soft-primary btn-sm" onClick={() => openEdit(role)}>
                                    Edit permissions
                                </button>
                                <button type="button" className="btn btn-soft-danger btn-sm" onClick={() => onDelete(role)}>
                                    Delete
                                </button>
                            </div>
                        </div>
                    ))}
                </div>
            </div>

            <StaffDrawer
                open={drawerOpen}
                title={editing ? `Edit role — ${editing.name}` : 'Add new role'}
                onClose={closeDrawer}
                wide
            >
                <form onSubmit={onSubmit} className="staff-role-form staff-form-grid">
                    <Field label="Role name" required>
                        <input
                            className="form-control"
                            value={name}
                            onChange={(e) => setName(e.target.value)}
                            placeholder="e.g. Sales Manager"
                            required
                        />
                    </Field>

                    <div className="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                        <div>
                            <div className="fw-800">Permissions</div>
                            <div className="text-muted fs-12">Toggle modules this role can access</div>
                        </div>
                        <div className="staff-search staff-search-sm">
                            <input
                                type="search"
                                className="form-control form-control-sm"
                                placeholder="Filter permissions…"
                                value={filter}
                                onChange={(e) => setFilter(e.target.value)}
                            />
                        </div>
                    </div>
                    <div className="staff-perm-meta mb-3">
                        <span className="staff-role-pill">{selected.size} selected</span>
                        <button type="button" className="btn btn-link btn-sm p-0" onClick={() => setSelected(new Set())}>
                            Clear all
                        </button>
                    </div>

                    <div className="staff-perm-scroll">
                        {filteredGroups.map((group) => {
                            const ids = group.permissions.map((p) => p.id);
                            const allOn = ids.length > 0 && ids.every((id) => selected.has(id));
                            const someOn = ids.some((id) => selected.has(id));
                            return (
                                <div className="staff-perm-group" key={group.section}>
                                    <div className="staff-perm-group-head">
                                        <div>
                                            <div className="fw-700">{group.label}</div>
                                            <div className="fs-12 text-muted">{group.permissions.length} permissions</div>
                                        </div>
                                        <button type="button" className="btn btn-light btn-sm" onClick={() => toggleSection(group)}>
                                            {allOn ? 'Unselect all' : someOn ? 'Select remaining' : 'Select all'}
                                        </button>
                                    </div>
                                    <div className="staff-perm-grid">
                                        {group.permissions.map((perm) => {
                                            const on = selected.has(perm.id);
                                            return (
                                                <label key={perm.id} className={`staff-perm-chip${on ? ' is-on' : ''}`}>
                                                    <input
                                                        type="checkbox"
                                                        checked={on}
                                                        onChange={() => togglePermission(perm.id)}
                                                    />
                                                    <span>{perm.label}</span>
                                                </label>
                                            );
                                        })}
                                    </div>
                                </div>
                            );
                        })}
                        {filteredGroups.length === 0 && <div className="text-muted py-4 text-center">No permissions match your filter.</div>}
                    </div>

                    <div className="staff-drawer-actions">
                        <button type="button" className="btn btn-light" onClick={closeDrawer} disabled={saving}>
                            Cancel
                        </button>
                        <button type="submit" className="btn btn-primary" disabled={saving}>
                            {saving ? 'Saving…' : editing ? 'Save role' : 'Create role'}
                        </button>
                    </div>
                </form>
            </StaffDrawer>
        </div>
    );
}
