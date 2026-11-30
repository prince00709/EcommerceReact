import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { v2 } from '../../api/client';
import { Alert, DataTable, PageLoader, PanelCard } from '../../components/ui';
import { useAuth } from '../../context/AuthContext';

export function CustomerDashboard() {
    const { user } = useAuth();
    const [stats, setStats] = useState({ orders: 0, wishlist: 0, wallet: '—' });
    const [orders, setOrders] = useState([]);

    useEffect(() => {
        v2.profile()
            .then(({ data }) => {
                const d = data?.data || data || {};
                setStats((s) => ({
                    ...s,
                    orders: d.cart_item_count ?? d.order_count ?? s.orders,
                    wishlist: d.wishlist_item_count ?? d.wishlist_count ?? s.wishlist,
                }));
            })
            .catch(() => {});
        v2.wallet()
            .then(({ data }) => {
                const bal = data?.balance ?? data?.data?.balance ?? data?.data;
                if (bal !== undefined && bal !== null && typeof bal !== 'object') {
                    setStats((s) => ({ ...s, wallet: bal }));
                } else if (data?.data?.balance !== undefined) {
                    setStats((s) => ({ ...s, wallet: data.data.balance }));
                }
            })
            .catch(() => {});
        v2.purchaseHistory()
            .then(({ data }) => {
                const rows = data?.data?.data || data?.data || [];
                setOrders(Array.isArray(rows) ? rows.slice(0, 5) : []);
                setStats((s) => ({ ...s, orders: Array.isArray(rows) ? rows.length : s.orders }));
            })
            .catch(() => {});
        v2.wishlists()
            .then(({ data }) => {
                const rows = data?.data || data || [];
                const list = Array.isArray(rows) ? rows : rows?.data || [];
                setStats((s) => ({ ...s, wishlist: list.length }));
            })
            .catch(() => {});
    }, []);

    return (
        <div>
            <div className="mb-3">
                <h4 className="fw-700 mb-1">Hello, {user?.name || 'Customer'}</h4>
                <p className="text-secondary mb-0 fs-13">Manage your orders, wishlist and account from one place.</p>
            </div>
            <div className="row gutters-16 mb-3">
                <div className="col-md-4 mb-3">
                    <div className="customer-stat">
                        <div className="label">Orders</div>
                        <div className="value">{stats.orders}</div>
                        <Link to="/purchase_history" className="fs-12 fw-600">
                            View history
                        </Link>
                    </div>
                </div>
                <div className="col-md-4 mb-3">
                    <div className="customer-stat">
                        <div className="label">Wishlist</div>
                        <div className="value">{stats.wishlist}</div>
                        <Link to="/wishlists" className="fs-12 fw-600">
                            View wishlist
                        </Link>
                    </div>
                </div>
                <div className="col-md-4 mb-3">
                    <div className="customer-stat">
                        <div className="label">Wallet</div>
                        <div className="value">{stats.wallet}</div>
                        <Link to="/wallet" className="fs-12 fw-600">
                            Wallet details
                        </Link>
                    </div>
                </div>
            </div>
            <PanelCard title="Recent orders">
                {orders.length ? (
                    <DataTable
                        columns={[
                            { key: 'code', label: 'Code' },
                            { key: 'payment_status', label: 'Payment' },
                            { key: 'delivery_status', label: 'Delivery' },
                            { key: 'grand_total', label: 'Total', render: (r) => r.grand_total || r.price },
                        ]}
                        rows={orders}
                    />
                ) : (
                    <Alert type="info">No orders yet. Start shopping from the storefront.</Alert>
                )}
            </PanelCard>
        </div>
    );
}

export function OrdersPage() {
    const [rows, setRows] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState('');

    useEffect(() => {
        v2.purchaseHistory()
            .then(({ data }) => setRows(data?.data?.data || data?.data || []))
            .catch((e) => setError(e.normalizedMessage || 'Failed to load orders'))
            .finally(() => setLoading(false));
    }, []);

    if (loading) return <PageLoader />;
    if (error) return <Alert type="danger">{error}</Alert>;

    return (
        <PanelCard title="Purchase History">
            <DataTable
                columns={[
                    { key: 'code', label: 'Code' },
                    { key: 'payment_status', label: 'Payment' },
                    { key: 'delivery_status', label: 'Delivery' },
                    { key: 'grand_total', label: 'Total', render: (r) => r.grand_total || r.price },
                ]}
                rows={Array.isArray(rows) ? rows : []}
            />
        </PanelCard>
    );
}

export function WishlistPage() {
    const [rows, setRows] = useState([]);
    useEffect(() => {
        v2.wishlists()
            .then(({ data }) => setRows(data?.data || data || []))
            .catch(() => {});
    }, []);
    return (
        <PanelCard title="Wishlist">
            <DataTable
                columns={[
                    { key: 'product', label: 'Product', render: (r) => r.product?.name || r.name },
                    {
                        key: 'slug',
                        label: 'Action',
                        render: (r) => <Link to={`/product/${r.product?.slug || r.slug}`}>View</Link>,
                    },
                ]}
                rows={Array.isArray(rows) ? rows : rows?.data || []}
            />
        </PanelCard>
    );
}

export function WalletPage() {
    const [balance, setBalance] = useState(null);
    useEffect(() => {
        v2.wallet()
            .then(({ data }) => setBalance(data?.balance ?? data?.data ?? data))
            .catch(() => setBalance('N/A'));
    }, []);
    return (
        <PanelCard title="Wallet">
            <h3 className="fw-700">{typeof balance === 'object' ? JSON.stringify(balance) : balance}</h3>
        </PanelCard>
    );
}

export function AddressesPage() {
    const [rows, setRows] = useState([]);
    useEffect(() => {
        v2.addresses()
            .then(({ data }) => setRows(data?.data || data || []))
            .catch(() => {});
    }, []);
    return (
        <PanelCard title="Addresses">
            <DataTable
                columns={[
                    { key: 'address', label: 'Address' },
                    { key: 'postal_code', label: 'Postal' },
                    { key: 'phone', label: 'Phone' },
                ]}
                rows={Array.isArray(rows) ? rows : []}
            />
        </PanelCard>
    );
}

export function SupportTicketsPage() {
    return (
        <PanelCard title="Support Tickets">
            <Alert type="info">Support ticket CRUD is available via the legacy endpoints; React list UI hooks here. Create tickets from contact or existing API when enabled.</Alert>
        </PanelCard>
    );
}

export function ProfilePage() {
    const { user } = useAuth();
    return (
        <PanelCard title="Profile">
            <div>Name: {user?.name}</div>
            <div>Email: {user?.email}</div>
            <div>Phone: {user?.phone}</div>
            <div>Type: {user?.user_type}</div>
        </PanelCard>
    );
}
