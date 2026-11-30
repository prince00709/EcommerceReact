import React, { useEffect, useState } from 'react';
import { Link, useLocation, useParams } from 'react-router-dom';
import { adminApi } from '../../api/client';
import { Alert, DataTable, PageLoader, PanelCard } from '../../components/ui';

/** Generic page for menu items not yet fully ported — keeps every sidenav link usable */
export function AdminPlaceholderPage() {
    const location = useLocation();
    const title = location.pathname
        .replace(/^\/admin\/?/, '')
        .split('/')
        .filter(Boolean)
        .map((p) => p.replace(/-/g, ' '))
        .join(' / ') || 'Admin';

    return (
        <PanelCard title={title}>
            <Alert type="info">
                This section is wired in the React admin menu (same structure as the Laravel sidenav). Content UI for this
                page is being ported next — navigation and layout are ready.
            </Alert>
            <div className="fs-13 text-muted">Path: {location.pathname}</div>
        </PanelCard>
    );
}

function ResourceList({ title, loader, columns }) {
    const [rows, setRows] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState('');
    useEffect(() => {
        loader()
            .then(({ data }) => setRows(data?.data?.data || data?.data || []))
            .catch((e) => setError(e.normalizedMessage || 'Failed'))
            .finally(() => setLoading(false));
    }, [loader]);
    if (loading) return <PageLoader />;
    if (error) return <Alert type="danger">{error}</Alert>;
    return (
        <PanelCard title={title}>
            <DataTable columns={columns} rows={Array.isArray(rows) ? rows : []} />
        </PanelCard>
    );
}

export function AdminProductsPage() {
    return (
        <ResourceList
            title="Products"
            loader={() => adminApi.products()}
            columns={[
                { key: 'name', label: 'Name' },
                { key: 'unit_price', label: 'Price' },
                { key: 'current_stock', label: 'Stock' },
                {
                    key: 'published',
                    label: 'Published',
                    render: (r) => (
                        <button
                            className="btn btn-sm btn-soft-primary"
                            type="button"
                            onClick={() => adminApi.productStatus(r.id, { published: r.published ? 0 : 1 }).then(() => window.location.reload())}
                        >
                            {r.published ? 'Unpublish' : 'Publish'}
                        </button>
                    ),
                },
            ]}
        />
    );
}

export function AdminCategoriesPage() {
    return (
        <ResourceList
            title="Categories"
            loader={() => adminApi.categories()}
            columns={[
                { key: 'id', label: 'ID' },
                { key: 'name', label: 'Name' },
                { key: 'slug', label: 'Slug' },
                { key: 'level', label: 'Level' },
            ]}
        />
    );
}

export function AdminBrandsPage() {
    return (
        <ResourceList
            title="Brands"
            loader={() => adminApi.brands()}
            columns={[
                { key: 'id', label: 'ID' },
                { key: 'name', label: 'Name' },
                { key: 'slug', label: 'Slug' },
            ]}
        />
    );
}

export function AdminOrdersPage() {
    return (
        <ResourceList
            title="Orders"
            loader={() => adminApi.orders()}
            columns={[
                { key: 'code', label: 'Code', render: (r) => <Link to={`/admin/orders/${r.id}`}>{r.code}</Link> },
                { key: 'payment_status', label: 'Payment' },
                { key: 'delivery_status', label: 'Delivery' },
                { key: 'grand_total', label: 'Total' },
            ]}
        />
    );
}

export function AdminOrderShowPage() {
    const { id } = useParams();
    const [order, setOrder] = useState(null);
    const [status, setStatus] = useState('');
    useEffect(() => {
        adminApi.order(id).then(({ data }) => {
            setOrder(data.data);
            setStatus(data.data.delivery_status);
        });
    }, [id]);
    if (!order) return <PageLoader />;
    return (
        <PanelCard
            title={`Order ${order.code}`}
            actions={
                <button
                    className="btn btn-sm btn-primary"
                    type="button"
                    onClick={() => adminApi.orderUpdate(order.id, { delivery_status: status }).then(({ data }) => setOrder(data.data))}
                >
                    Save status
                </button>
            }
        >
            <div className="mb-3">
                <label>Delivery status</label>
                <select className="form-control" value={status} onChange={(e) => setStatus(e.target.value)}>
                    {['pending', 'confirmed', 'picked_up', 'on_the_way', 'delivered', 'cancelled'].map((s) => (
                        <option key={s} value={s}>
                            {s}
                        </option>
                    ))}
                </select>
            </div>
            <pre className="fs-12 bg-light p-3 rounded">{JSON.stringify(order, null, 2)}</pre>
        </PanelCard>
    );
}

export function AdminCustomersPage() {
    return (
        <ResourceList
            title="Customers"
            loader={() => adminApi.customers()}
            columns={[
                { key: 'name', label: 'Name' },
                { key: 'email', label: 'Email' },
                { key: 'phone', label: 'Phone' },
                { key: 'banned', label: 'Banned', render: (r) => (r.banned ? 'Yes' : 'No') },
            ]}
        />
    );
}

export function AdminSellersPage() {
    return (
        <ResourceList
            title="Sellers"
            loader={() => adminApi.sellers()}
            columns={[
                { key: 'name', label: 'Shop' },
                { key: 'user', label: 'Owner', render: (r) => r.user?.name },
                { key: 'verification_status', label: 'Verified' },
            ]}
        />
    );
}

export function AdminMarketingPage() {
    const [coupons, setCoupons] = useState([]);
    const [deals, setDeals] = useState([]);
    useEffect(() => {
        adminApi.coupons().then(({ data }) => setCoupons(data?.data?.data || data?.data || []));
        adminApi.flashDeals().then(({ data }) => setDeals(data?.data?.data || data?.data || []));
    }, []);
    return (
        <div className="row">
            <div className="col-md-6">
                <PanelCard title="Coupons">
                    <DataTable columns={[{ key: 'code', label: 'Code' }, { key: 'type', label: 'Type' }]} rows={coupons} />
                </PanelCard>
            </div>
            <div className="col-md-6">
                <PanelCard title="Flash Deals">
                    <DataTable columns={[{ key: 'title', label: 'Title' }, { key: 'status', label: 'Status' }]} rows={deals} />
                </PanelCard>
            </div>
        </div>
    );
}

export function AdminReportsPage() {
    const [data, setData] = useState(null);
    useEffect(() => {
        adminApi.reports().then(({ data: res }) => setData(res.data));
    }, []);
    return (
        <PanelCard title="Reports">
            {!data ? <PageLoader /> : <pre className="fs-12 bg-light p-3 rounded">{JSON.stringify(data, null, 2)}</pre>}
        </PanelCard>
    );
}

export function AdminStaffPage() {
    const [staff, setStaff] = useState([]);
    const [roles, setRoles] = useState([]);
    useEffect(() => {
        adminApi.staff().then(({ data }) => setStaff(data?.data?.data || data?.data || []));
        adminApi.roles().then(({ data }) => setRoles(data?.data || []));
    }, []);
    return (
        <div className="row">
            <div className="col-md-7">
                <PanelCard title="Staff">
                    <DataTable columns={[{ key: 'id', label: 'ID' }, { key: 'user', label: 'User', render: (r) => r.user?.name || r.user?.email }]} rows={staff} />
                </PanelCard>
            </div>
            <div className="col-md-5">
                <PanelCard title="Roles">
                    <DataTable columns={[{ key: 'name', label: 'Role' }]} rows={roles} />
                </PanelCard>
            </div>
        </div>
    );
}

export function AdminSettingsPage() {
    const [settings, setSettings] = useState({});
    const [message, setMessage] = useState('');
    useEffect(() => {
        adminApi.settings({ types: 'website_name,homepage_select,contact_email,contact_phone' }).then(({ data }) => setSettings(data.data || {}));
    }, []);
    const save = async () => {
        const { data } = await adminApi.settingsUpdate(settings);
        setMessage(data.message || 'Saved');
    };
    return (
        <PanelCard title="Website Settings" actions={<button className="btn btn-sm btn-primary" type="button" onClick={save}>Save</button>}>
            {message && <Alert>{message}</Alert>}
            {Object.keys(settings).map((key) => (
                <div className="form-group mb-2" key={key}>
                    <label>{key}</label>
                    <input className="form-control" value={settings[key] || ''} onChange={(e) => setSettings({ ...settings, [key]: e.target.value })} />
                </div>
            ))}
        </PanelCard>
    );
}

export function AdminAddonsPage() {
    return (
        <PanelCard title="Addons">
            <Alert type="info">Addon management remains available in system tools. React surfaces for Preorder, Affiliate, Wholesale, POS, OTP, Refunds and Club Points are mounted under storefront/seller/admin routes.</Alert>
            <ul>
                <li>
                    <Link to="/preorder">Preorder storefront</Link>
                </li>
                <li>
                    <Link to="/affiliate">Affiliate</Link>
                </li>
                <li>
                    <Link to="/admin/pos">POS</Link>
                </li>
            </ul>
        </PanelCard>
    );
}
