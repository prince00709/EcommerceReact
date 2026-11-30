import React, { useEffect, useState } from 'react';
import { sellerApi } from '../../api/client';
import { Alert, DataTable, PageLoader, PanelCard } from '../../components/ui';

export function SellerDashboard() {
    const [data, setData] = useState(null);
    const [error, setError] = useState('');
    useEffect(() => {
        sellerApi
            .dashboard()
            .then(({ data: res }) => setData(res.data || res))
            .catch((e) => setError(e.normalizedMessage || 'Failed to load dashboard'));
    }, []);
    if (error) return <Alert type="danger">{error}</Alert>;
    if (!data) return <PageLoader />;
    return (
        <PanelCard title="Seller Dashboard">
            <pre className="fs-12 bg-light p-3 rounded">{JSON.stringify(data, null, 2)}</pre>
        </PanelCard>
    );
}

export function SellerProductsPage() {
    const [rows, setRows] = useState([]);
    const [loading, setLoading] = useState(true);
    useEffect(() => {
        sellerApi
            .products()
            .then(({ data }) => setRows(data?.data?.data || data?.data || []))
            .finally(() => setLoading(false));
    }, []);
    if (loading) return <PageLoader />;
    return (
        <PanelCard title="Products">
            <DataTable
                columns={[
                    { key: 'name', label: 'Name' },
                    { key: 'unit_price', label: 'Price' },
                    { key: 'current_stock', label: 'Stock' },
                    { key: 'published', label: 'Published', render: (r) => (r.published ? 'Yes' : 'No') },
                ]}
                rows={Array.isArray(rows) ? rows : []}
            />
        </PanelCard>
    );
}

export function SellerOrdersPage() {
    const [rows, setRows] = useState([]);
    useEffect(() => {
        sellerApi
            .orders()
            .then(({ data }) => setRows(data?.data?.data || data?.data || []))
            .catch(() => {});
    }, []);
    return (
        <PanelCard title="Orders">
            <DataTable
                columns={[
                    { key: 'code', label: 'Code' },
                    { key: 'payment_status', label: 'Payment' },
                    { key: 'delivery_status', label: 'Delivery' },
                    { key: 'grand_total', label: 'Total' },
                ]}
                rows={Array.isArray(rows) ? rows : []}
            />
        </PanelCard>
    );
}

export function SellerShopPage() {
    const [shop, setShop] = useState(null);
    useEffect(() => {
        sellerApi
            .shop()
            .then(({ data }) => setShop(data?.data || data))
            .catch(() => {});
    }, []);
    return (
        <PanelCard title="Shop Settings">
            {!shop ? <PageLoader /> : <pre className="fs-12 bg-light p-3 rounded">{JSON.stringify(shop, null, 2)}</pre>}
        </PanelCard>
    );
}

export function SellerPlaceholder({ title }) {
    return (
        <PanelCard title={title}>
            <Alert type="info">{title} module is wired in the seller React shell and uses `/api/v2/seller` where available.</Alert>
        </PanelCard>
    );
}
