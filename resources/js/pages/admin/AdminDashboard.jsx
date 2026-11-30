import React, { useEffect, useMemo, useRef, useState } from 'react';
import { Link } from 'react-router-dom';
import { adminApi } from '../../api/client';
import PageHeader from '../../components/PageHeader';
import { Alert, PageLoader } from '../../components/ui';

function formatMoney(value) {
    if (value == null || Number.isNaN(Number(value))) return '—';
    try {
        return new Intl.NumberFormat(undefined, { maximumFractionDigits: 2 }).format(Number(value));
    } catch {
        return String(value);
    }
}

function formatDate(value) {
    if (!value) return '—';
    try {
        return new Date(value).toLocaleDateString(undefined, {
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
        });
    } catch {
        return String(value);
    }
}

function statusTone(status) {
    const s = String(status || '').toLowerCase();
    if (s === 'delivered' || s === 'confirmed' || s === 'paid') return 'ok';
    if (s === 'pending' || s === 'on_the_way' || s === 'picked_up' || s === 'unpaid') return 'warn';
    if (s === 'cancelled') return 'bad';
    return 'muted';
}

function SalesChart({ points }) {
    const canvasRef = useRef(null);
    const wrapRef = useRef(null);

    useEffect(() => {
        const canvas = canvasRef.current;
        const wrap = wrapRef.current;
        if (!canvas || !wrap || !points?.length) return undefined;

        const draw = () => {
            const dpr = window.devicePixelRatio || 1;
            const width = Math.max(wrap.clientWidth, 280);
            const height = 200;
            canvas.width = width * dpr;
            canvas.height = height * dpr;
            canvas.style.width = `${width}px`;
            canvas.style.height = `${height}px`;

            const ctx = canvas.getContext('2d');
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            ctx.clearRect(0, 0, width, height);

            const vals = points.map((p) => p.total || 0);
            const max = Math.max(...vals, 1);
            const padX = 12;
            const padY = 18;
            const stepX = (width - padX * 2) / Math.max(vals.length - 1, 1);

            const coords = vals.map((v, i) => ({
                x: padX + i * stepX,
                y: height - padY - (v / max) * (height - padY * 2),
            }));

            const grad = ctx.createLinearGradient(0, padY, 0, height - padY);
            grad.addColorStop(0, 'rgba(14, 165, 233, 0.22)');
            grad.addColorStop(1, 'rgba(14, 165, 233, 0.01)');

            ctx.beginPath();
            coords.forEach((c, i) => {
                if (i === 0) ctx.moveTo(c.x, c.y);
                else ctx.lineTo(c.x, c.y);
            });
            ctx.lineTo(coords[coords.length - 1].x, height - padY);
            ctx.lineTo(coords[0].x, height - padY);
            ctx.closePath();
            ctx.fillStyle = grad;
            ctx.fill();

            ctx.beginPath();
            coords.forEach((c, i) => {
                if (i === 0) ctx.moveTo(c.x, c.y);
                else ctx.lineTo(c.x, c.y);
            });
            ctx.strokeStyle = '#0ea5e9';
            ctx.lineWidth = 2.5;
            ctx.lineJoin = 'round';
            ctx.lineCap = 'round';
            ctx.stroke();

            coords.forEach((c) => {
                ctx.beginPath();
                ctx.fillStyle = '#fff';
                ctx.arc(c.x, c.y, 4, 0, Math.PI * 2);
                ctx.fill();
                ctx.beginPath();
                ctx.fillStyle = '#0ea5e9';
                ctx.arc(c.x, c.y, 2.4, 0, Math.PI * 2);
                ctx.fill();
            });
        };

        draw();
        const ro = typeof ResizeObserver !== 'undefined' ? new ResizeObserver(draw) : null;
        ro?.observe(wrap);
        window.addEventListener('resize', draw);
        return () => {
            ro?.disconnect();
            window.removeEventListener('resize', draw);
        };
    }, [points]);

    if (!points?.length) {
        return <div className="adb-empty">No sales data for this year yet.</div>;
    }

    return (
        <div className="adb-chart" ref={wrapRef}>
            <canvas ref={canvasRef} />
            <div className="adb-chart-labels">
                {points.map((p) => (
                    <span key={p.month}>{p.month}</span>
                ))}
            </div>
        </div>
    );
}

function KpiCard({ label, value, hint, tone = 'sky', to }) {
    const body = (
        <>
            <div className="adb-kpi-label">{label}</div>
            <div className="adb-kpi-value">{value}</div>
            {hint ? <div className="adb-kpi-hint">{hint}</div> : null}
            <span className="adb-kpi-go" aria-hidden="true">
                Open →
            </span>
        </>
    );
    return (
        <Link to={to} className={`adb-kpi adb-kpi-${tone}`}>
            {body}
        </Link>
    );
}

function Panel({ title, subtitle, action, children, className = '', to }) {
    return (
        <section className={`adb-panel ${className}`.trim()}>
            <header className="adb-panel-head">
                <div>
                    {to ? (
                        <Link to={to} className="adb-panel-title-link">
                            <h2 className="adb-panel-title">{title}</h2>
                        </Link>
                    ) : (
                        <h2 className="adb-panel-title">{title}</h2>
                    )}
                    {subtitle ? <p className="adb-panel-sub">{subtitle}</p> : null}
                </div>
                {action ? <div className="adb-panel-action">{action}</div> : null}
            </header>
            <div className="adb-panel-body">{children}</div>
        </section>
    );
}

function RankRow({ image, name, meta, value, fallback, to }) {
    const inner = (
        <>
            <div className="adb-rank-media">
                {image ? <img src={image} alt="" /> : <span>{fallback || (name || '?').charAt(0)}</span>}
            </div>
            <div className="adb-rank-meta">
                <div className="adb-rank-name">{name || '—'}</div>
                {meta ? <div className="adb-rank-sub">{meta}</div> : null}
            </div>
            {value ? <div className="adb-rank-value">{value}</div> : null}
        </>
    );
    if (to) {
        return (
            <Link to={to} className="adb-rank-row is-clickable">
                {inner}
            </Link>
        );
    }
    return <div className="adb-rank-row">{inner}</div>;
}

function PipelineItem({ label, value, max, tone, to }) {
    const pct = max > 0 ? Math.min(100, Math.round((Number(value) / max) * 100)) : 0;
    return (
        <Link to={to} className={`adb-pipe-item adb-pipe-${tone} is-clickable`}>
            <div className="adb-pipe-row">
                <span>{label}</span>
                <strong>{value}</strong>
            </div>
            <div className="adb-pipe-track">
                <span style={{ width: `${pct}%` }} />
            </div>
        </Link>
    );
}

function AttentionCard({ label, value, hint, to, tone = 'warn' }) {
    return (
        <Link to={to} className={`adb-attn adb-attn-${tone}`}>
            <div className="adb-attn-value">{value}</div>
            <div className="adb-attn-label">{label}</div>
            {hint ? <div className="adb-attn-hint">{hint}</div> : null}
        </Link>
    );
}

function QuickAction({ to, label, hint }) {
    return (
        <Link to={to} className="adb-qa">
            <span className="adb-qa-label">{label}</span>
            {hint ? <span className="adb-qa-hint">{hint}</span> : null}
        </Link>
    );
}

function StatLink({ to, label, value }) {
    return (
        <Link to={to} className="adb-stat-row is-clickable">
            <span>{label}</span>
            <strong>{value}</strong>
        </Link>
    );
}

const QUICK_ACTIONS = [
    { to: '/admin/orders', label: 'All orders', hint: 'Process deliveries' },
    { to: '/admin/orders/unpaid', label: 'Unpaid orders', hint: 'Collect payment' },
    { to: '/admin/products/create', label: 'Add product', hint: 'Create listing' },
    { to: '/admin/products', label: 'Products', hint: 'Catalog manage' },
    { to: '/admin/customers', label: 'Customers', hint: 'Buyer accounts' },
    { to: '/admin/sellers', label: 'Sellers', hint: 'Marketplace' },
    { to: '/admin/refunds', label: 'Refunds', hint: 'Review requests' },
    { to: '/admin/support/tickets', label: 'Support', hint: 'Open tickets' },
    { to: '/admin/marketing/coupons', label: 'Coupons', hint: 'Promotions' },
    { to: '/admin/marketing/flash-deals', label: 'Flash deals', hint: 'Timed offers' },
    { to: '/admin/reports/earning', label: 'Earnings', hint: 'Revenue report' },
    { to: '/admin/website/homepage', label: 'Homepage', hint: 'Storefront UI' },
];

export default function AdminDashboard() {
    const [data, setData] = useState(null);
    const [error, setError] = useState('');
    const [range, setRange] = useState('all');

    useEffect(() => {
        adminApi
            .dashboard()
            .then(({ data: res }) => setData(res.data))
            .catch((e) => setError(e.normalizedMessage || 'Failed to load dashboard'));
    }, []);

    const chartPoints = useMemo(() => data?.sales_stat || [], [data]);
    const recentOrders = useMemo(() => data?.recent_orders || [], [data]);
    const todayLabel = useMemo(
        () =>
            new Date().toLocaleDateString(undefined, {
                weekday: 'long',
                month: 'long',
                day: 'numeric',
            }),
        []
    );

    if (error) return <Alert type="danger">{error}</Alert>;
    if (!data) return <PageLoader label="Loading dashboard…" />;

    const orderMax = Math.max(
        data.total_order || 0,
        data.total_placed_order || 0,
        data.total_pending_order || 0,
        data.total_confirmed_order || 0,
        data.total_picked_up_order || 0,
        data.total_shipped_order || 0,
        data.total_delivered_order || 0,
        1
    );

    const categoryList = range === 'all' ? data.inhouse_top_categories || [] : data.top_categories || [];
    const salesToday = data.sales?.today_formatted || (data.sales?.today != null ? formatMoney(data.sales.today) : '—');

    return (
        <div className="staff-page adb-page">
            <PageHeader
                kicker="Overview"
                title="Dashboard"
                description={`${todayLabel} · Daily ops hub — every card opens its page.`}
                actions={
                    <div className="adb-hero-actions">
                        <Link to="/admin/orders" className="btn btn-sm btn-soft-secondary">
                            Orders
                        </Link>
                        <Link to="/admin/reports/earning" className="btn btn-sm btn-soft-secondary">
                            Earnings
                        </Link>
                        <Link to="/admin/products/create" className="btn btn-sm btn-primary">
                            Add product
                        </Link>
                    </div>
                }
            />

            <div className="adb-attn-grid">
                <AttentionCard
                    label="Pending orders"
                    value={data.total_pending_order}
                    hint="Needs confirmation"
                    to="/admin/orders"
                    tone="warn"
                />
                <AttentionCard
                    label="Unpaid orders"
                    value={data.unpaid_orders ?? 0}
                    hint="Awaiting payment"
                    to="/admin/orders/unpaid"
                    tone="rose"
                />
                <AttentionCard
                    label="Refund requests"
                    value={data.pending_refunds ?? 0}
                    hint="Review now"
                    to="/admin/refunds"
                    tone="amber"
                />
                <AttentionCard
                    label="Open tickets"
                    value={data.open_tickets ?? 0}
                    hint="Customer support"
                    to="/admin/support/tickets"
                    tone="sky"
                />
                <AttentionCard
                    label="Seller applications"
                    value={data.pending_sellers ?? 0}
                    hint="Approve sellers"
                    to="/admin/sellers/pending"
                    tone="violet"
                />
                <AttentionCard
                    label="Orders today"
                    value={data.orders_today ?? 0}
                    hint={`Sales ${salesToday}`}
                    to="/admin/orders"
                    tone="emerald"
                />
            </div>

            <div className="adb-kpi-grid">
                <KpiCard
                    label="Customers"
                    value={data.total_customers}
                    hint={`${(data.top_customers || []).length} top buyers tracked`}
                    tone="sky"
                    to="/admin/customers"
                />
                <KpiCard
                    label="Products"
                    value={data.total_products}
                    hint={`${data.total_inhouse_products} in-house · ${data.total_sellers_products} seller`}
                    tone="emerald"
                    to="/admin/products"
                />
                <KpiCard
                    label="Orders"
                    value={data.total_order}
                    hint={`${data.total_delivered_order ?? 0} delivered · ${data.total_cancelled_order ?? 0} cancelled`}
                    tone="amber"
                    to="/admin/orders"
                />
                <KpiCard
                    label="Total sales"
                    value={data.total_sale_short}
                    hint={`${data.sale_this_month_formatted} this month`}
                    tone="slate"
                    to="/admin/reports/earning"
                />
            </div>

            <div className="adb-block">
                <Panel title="Quick actions" subtitle="Common daily shortcuts">
                    <div className="adb-qa-grid">
                        {QUICK_ACTIONS.map((a) => (
                            <QuickAction key={a.to} {...a} />
                        ))}
                    </div>
                </Panel>
            </div>

            <div className="adb-main-grid">
                <Panel
                    className="adb-span-2"
                    title="Sales performance"
                    subtitle={`${new Date().getFullYear()} monthly revenue trend`}
                    to="/admin/reports/earning"
                    action={
                        <Link to="/admin/reports/earning" className="adb-pill">
                            {data.sale_this_month_formatted} this month
                        </Link>
                    }
                >
                    <Link to="/admin/reports/earning" className="adb-chart-link">
                        <SalesChart points={chartPoints} />
                    </Link>
                    <div className="adb-sales-split">
                        <Link to="/admin/orders/inhouse" className="is-clickable">
                            <span>In-house sales</span>
                            <strong>{data.admin_sale_this_month_formatted}</strong>
                        </Link>
                        <Link to="/admin/orders/seller" className="is-clickable">
                            <span>Seller sales</span>
                            <strong>{data.seller_sale_this_month_formatted}</strong>
                        </Link>
                        <Link to="/admin/sellers" className="is-clickable">
                            <span>Active sellers</span>
                            <strong>{data.total_sellers ?? data.counts?.sellers ?? 0}</strong>
                        </Link>
                    </div>
                </Panel>

                <Panel title="Order pipeline" subtitle="Tap a status to open orders" action={<Link to="/admin/orders">All orders</Link>} to="/admin/orders">
                    <div className="adb-pipe-list">
                        <PipelineItem label="Placed" value={data.total_placed_order} max={orderMax} tone="sky" to="/admin/orders" />
                        <PipelineItem label="Pending" value={data.total_pending_order} max={orderMax} tone="amber" to="/admin/orders" />
                        <PipelineItem label="Confirmed" value={data.total_confirmed_order} max={orderMax} tone="emerald" to="/admin/orders" />
                        <PipelineItem label="Processed" value={data.total_picked_up_order} max={orderMax} tone="rose" to="/admin/orders" />
                        <PipelineItem label="Shipped" value={data.total_shipped_order} max={orderMax} tone="violet" to="/admin/orders" />
                        <PipelineItem label="Delivered" value={data.total_delivered_order ?? 0} max={orderMax} tone="emerald" to="/admin/orders" />
                        <PipelineItem label="Cancelled" value={data.total_cancelled_order ?? 0} max={orderMax} tone="rose" to="/admin/orders" />
                    </div>
                </Panel>
            </div>

            <div className="adb-triple-grid">
                <Panel title="Catalog" subtitle="Inventory snapshot" to="/admin/products" action={<Link to="/admin/products">Manage</Link>}>
                    <div className="adb-stat-list">
                        <StatLink to="/admin/categories" label="Categories" value={data.total_categories} />
                        <StatLink to="/admin/brands" label="Brands" value={data.total_brands} />
                        <StatLink to="/admin/products/inhouse" label="In-house products" value={data.total_inhouse_products} />
                        <StatLink to="/admin/products/seller/physical" label="Seller products" value={data.total_sellers_products} />
                        <StatLink to="/admin/reviews" label="Product reviews" value="Open" />
                        <StatLink to="/admin/reports/stock" label="Stock report" value="Open" />
                    </div>
                </Panel>

                <Panel
                    title="Top categories"
                    subtitle="By sales"
                    to="/admin/categories"
                    action={
                        <div className="adb-seg">
                            {['all', 'top'].map((f) => (
                                <button key={f} type="button" className={range === f ? 'is-active' : ''} onClick={() => setRange(f)}>
                                    {f === 'all' ? 'In-house' : 'Overall'}
                                </button>
                            ))}
                        </div>
                    }
                >
                    <div className="adb-rank-list">
                        {categoryList.map((c) => (
                            <RankRow
                                key={c.id || c.name}
                                image={c.image}
                                name={c.name}
                                value={c.total_formatted}
                                to={c.id ? `/admin/categories` : '/admin/categories'}
                            />
                        ))}
                        {!categoryList.length && <div className="adb-empty">No category sales yet</div>}
                    </div>
                </Panel>

                <Panel title="Top brands" subtitle="By in-house sales" to="/admin/brands" action={<Link to="/admin/brands">All brands</Link>}>
                    <div className="adb-rank-list">
                        {(data.inhouse_top_brands || []).map((b) => (
                            <RankRow key={b.id || b.name} image={b.logo} name={b.name} value={b.total_formatted} to="/admin/brands" />
                        ))}
                        {!data.inhouse_top_brands?.length && <div className="adb-empty">No brand sales yet</div>}
                    </div>
                </Panel>
            </div>

            <div className="adb-bottom-grid">
                <Panel
                    className="adb-span-2"
                    title="Recent orders"
                    subtitle="Latest activity — click a row to open"
                    action={<Link to="/admin/orders">Open all</Link>}
                    to="/admin/orders"
                >
                    <div className="adb-table-wrap">
                        <table className="adb-table">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Status</th>
                                    <th>Payment</th>
                                    <th>Total</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                {recentOrders.map((o) => (
                                    <tr key={o.id} className="is-clickable-row">
                                        <td colSpan={5} className="p-0">
                                            <Link to={`/admin/orders/${o.id}`} className="adb-order-row">
                                                <span className="adb-order-code">{o.code}</span>
                                                <span className={`adb-badge adb-badge-${statusTone(o.delivery_status)}`}>
                                                    {String(o.delivery_status || '—').replace(/_/g, ' ')}
                                                </span>
                                                <span className={`adb-badge adb-badge-${statusTone(o.payment_status)}`}>
                                                    {o.payment_status || '—'}
                                                </span>
                                                <span className="adb-mono">{formatMoney(o.grand_total)}</span>
                                                <span className="adb-muted">{formatDate(o.created_at)}</span>
                                            </Link>
                                        </td>
                                    </tr>
                                ))}
                                {!recentOrders.length && (
                                    <tr>
                                        <td colSpan={5} className="adb-empty-cell">
                                            No recent orders
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>
                </Panel>

                <Panel title="Top customers" subtitle="Highest lifetime spend" to="/admin/customers" action={<Link to="/admin/customers">All customers</Link>}>
                    <div className="adb-rank-list">
                        {(data.top_customers || []).map((c) => (
                            <RankRow
                                key={c.id}
                                image={c.avatar}
                                name={c.name}
                                meta={c.total != null ? `Spend ${formatMoney(c.total)}` : null}
                                fallback={(c.name || '?')[0]}
                                to="/admin/customers"
                            />
                        ))}
                        {!data.top_customers?.length && <div className="adb-empty">No customer data yet</div>}
                    </div>
                </Panel>
            </div>

            <div className="adb-ops-grid">
                <Panel title="Sales & reports" subtitle="Analytics shortcuts" to="/admin/reports/earning">
                    <div className="adb-stat-list">
                        <StatLink to="/admin/reports/earning" label="Earning report" value="Open" />
                        <StatLink to="/admin/reports/inhouse-sale" label="In-house product sale" value="Open" />
                        <StatLink to="/admin/reports/seller-sale" label="Seller product sale" value="Open" />
                        <StatLink to="/admin/reports/wishlist" label="Wishlist report" value="Open" />
                        <StatLink to="/admin/reports/searches" label="User searches" value="Open" />
                        <StatLink to="/admin/reports/wallet" label="Wallet recharge" value="Open" />
                    </div>
                </Panel>
                <Panel title="Marketing" subtitle="Grow conversion" to="/admin/marketing/coupons">
                    <div className="adb-stat-list">
                        <StatLink to="/admin/marketing/flash-deals" label="Flash deals" value="Open" />
                        <StatLink to="/admin/marketing/coupons" label="Coupons" value="Open" />
                        <StatLink to="/admin/marketing/newsletters" label="Newsletters" value="Open" />
                        <StatLink to="/admin/marketing/subscribers" label="Subscribers" value="Open" />
                        <StatLink to="/admin/marketing/bulk-sms" label="Bulk SMS" value="Open" />
                        <StatLink to="/admin/marketing/notifications/custom" label="Custom notification" value="Open" />
                    </div>
                </Panel>
                <Panel title="Store setup" subtitle="Config & storefront" to="/admin/setup/order">
                    <div className="adb-stat-list">
                        <StatLink to="/admin/website/homepage" label="Homepage settings" value="Open" />
                        <StatLink to="/admin/setup/order" label="Order configuration" value="Open" />
                        <StatLink to="/admin/setup/shipping/configuration" label="Shipping config" value="Open" />
                        <StatLink to="/admin/setup/smtp" label="SMTP settings" value="Open" />
                        <StatLink to="/admin/payments/methods" label="Payment methods" value="Open" />
                        <StatLink to="/admin/staff" label="Staff & roles" value="Open" />
                    </div>
                </Panel>
            </div>
        </div>
    );
}
