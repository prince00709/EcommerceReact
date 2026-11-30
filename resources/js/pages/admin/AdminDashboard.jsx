import React, { useEffect, useMemo, useRef, useState } from 'react';
import { Link } from 'react-router-dom';
import { adminApi } from '../../api/client';
import { Alert, PageLoader } from '../../components/ui';

const CAT_BADGES = ['badge-danger', 'badge-warning', 'badge-primary'];
const BRAND_BADGES = ['badge-success', 'badge-primary', 'badge-info'];

function SalesChart({ points }) {
    const canvasRef = useRef(null);

    useEffect(() => {
        const canvas = canvasRef.current;
        if (!canvas || !points?.length) return;
        const ctx = canvas.getContext('2d');
        const w = canvas.width;
        const h = canvas.height;
        ctx.clearRect(0, 0, w, h);

        const vals = points.map((p) => p.total || 0);
        const max = Math.max(...vals, 1);
        const pad = 10;
        const stepX = (w - pad * 2) / Math.max(vals.length - 1, 1);

        ctx.strokeStyle = '#009ef7';
        ctx.fillStyle = 'rgba(0, 158, 247, 0.12)';
        ctx.lineWidth = 2;
        ctx.beginPath();
        vals.forEach((v, i) => {
            const x = pad + i * stepX;
            const y = h - pad - (v / max) * (h - pad * 2);
            if (i === 0) ctx.moveTo(x, y);
            else ctx.lineTo(x, y);
        });
        ctx.stroke();
        ctx.lineTo(pad + (vals.length - 1) * stepX, h - pad);
        ctx.lineTo(pad, h - pad);
        ctx.closePath();
        ctx.fill();

        vals.forEach((v, i) => {
            const x = pad + i * stepX;
            const y = h - pad - (v / max) * (h - pad * 2);
            ctx.beginPath();
            ctx.fillStyle = '#009ef7';
            ctx.arc(x, y, 3.5, 0, Math.PI * 2);
            ctx.fill();
            ctx.beginPath();
            ctx.fillStyle = '#fff';
            ctx.arc(x, y, 1.5, 0, Math.PI * 2);
            ctx.fill();
        });
    }, [points]);

    return <canvas ref={canvasRef} className="w-100" width={320} height={140} />;
}

export default function AdminDashboard() {
    const [data, setData] = useState(null);
    const [error, setError] = useState('');
    const [catFilter, setCatFilter] = useState('all');

    useEffect(() => {
        adminApi
            .dashboard()
            .then(({ data: res }) => setData(res.data))
            .catch((e) => setError(e.normalizedMessage || 'Failed to load dashboard'));
    }, []);

    const chartPoints = useMemo(() => data?.sales_stat || [], [data]);

    if (error) return <Alert type="danger">{error}</Alert>;
    if (!data) return <PageLoader label="Loading dashboard..." />;

    return (
        <div className="row gutters-16">
            <div className="col-lg-6">
                <div className="row gutters-16">
                    <div className="col-sm-6">
                        <div className="dashboard-box bg-white h-220px mb-2rem overflow-hidden">
                            <div className="d-flex flex-column justify-content-between h-100">
                                <div className="d-flex justify-content-between">
                                    <div>
                                        <h1 className="fs-30 fw-600 text-dark mb-1">{data.total_customers}</h1>
                                        <h3 className="fs-13 fw-600 text-secondary mb-0">Total Customer</h3>
                                    </div>
                                </div>
                                <div>
                                    <h3 className="fs-13 fw-600 mb-1">
                                        <span className="badge badge-md badge-dot badge-circle badge-danger mr-2" />
                                        Top Customers
                                    </h3>
                                    <div className="symbol-group d-flex">
                                        {(data.top_customers || []).map((c) => (
                                            <div key={c.id} className="symbol size-40px rounded-circle overflow-hidden mr-1" title={c.name} style={{ width: 40, height: 40 }}>
                                                {c.avatar ? (
                                                    <img src={c.avatar} alt="" className="h-100 w-100 img-fit" style={{ objectFit: 'cover' }} />
                                                ) : (
                                                    <div className="h-100 w-100 bg-soft-primary d-flex align-items-center justify-content-center fw-700">{(c.name || '?')[0]}</div>
                                                )}
                                            </div>
                                        ))}
                                        {!data.top_customers?.length && <span className="fs-12 text-secondary">No data yet</span>}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="col-sm-6">
                        <div className="dashboard-box bg-white h-220px mb-2rem overflow-hidden">
                            <div className="d-flex flex-column justify-content-between h-100">
                                <div className="d-flex justify-content-between">
                                    <div>
                                        <h1 className="fs-30 fw-600 text-dark mb-1">{data.total_products}</h1>
                                        <h3 className="fs-13 fw-600 text-secondary mb-0">Total Products</h3>
                                    </div>
                                </div>
                                <div>
                                    <div className="d-flex justify-content-between mb-2">
                                        <h3 className="fs-13 fw-600 mb-0 text-truncate mr-2">
                                            <span className="badge badge-md badge-dot badge-circle badge-success mr-2" />
                                            In-house Products
                                        </h3>
                                        <h3 className="fs-13 fw-600 mb-0">{data.total_inhouse_products}</h3>
                                    </div>
                                    <div className="d-flex justify-content-between">
                                        <h3 className="fs-13 fw-600 text-truncate mr-2 mb-0">
                                            <span className="badge badge-md badge-dot badge-circle badge-primary mr-2" />
                                            Sellers Products
                                        </h3>
                                        <h3 className="fs-13 fw-600 mb-0">{data.total_sellers_products}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="col-sm-6">
                        <div className="dashboard-box bg-white h-220px mb-2rem overflow-hidden">
                            <div className="d-flex flex-column justify-content-between h-100">
                                <div>
                                    <h1 className="fs-30 fw-600 text-dark mb-1">{data.total_categories}</h1>
                                    <h3 className="fs-13 fw-600 text-secondary mb-0">Total Category</h3>
                                </div>
                                <div>
                                    {(data.top_categories || []).map((c, i) => (
                                        <div className="d-flex justify-content-between mb-1" key={c.id || i}>
                                            <h3 className="fs-13 opacity-60 mb-0 d-flex align-items-center text-truncate mr-2">
                                                <span className={`badge badge-sm badge-dot ${CAT_BADGES[i] || 'badge-primary'} mr-2`} style={{ height: 4, width: 20 }} />
                                                {c.name}
                                            </h3>
                                            <h3 className="fs-13 fw-600 mb-0">{c.total_formatted}</h3>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="col-sm-6">
                        <div className="dashboard-box bg-white h-220px mb-2rem overflow-hidden">
                            <div className="d-flex flex-column justify-content-between h-100">
                                <div>
                                    <h1 className="fs-30 fw-600 text-dark mb-1">{data.total_brands}</h1>
                                    <h3 className="fs-13 fw-600 text-secondary mb-0">Total Brands</h3>
                                </div>
                                <div>
                                    <h3 className="fs-13 fw-600 text-secondary mb-2">Top Brands</h3>
                                    {(data.top_brands || []).map((b, i) => (
                                        <div className="d-flex justify-content-between mb-0" key={b.id || i}>
                                            <h3 className="fs-13 fw-600 mb-0 text-truncate mr-2">
                                                <span className={`badge badge-md badge-dot badge-circle ${BRAND_BADGES[i] || 'badge-info'} mr-2`} />
                                                {b.name}
                                            </h3>
                                            <h3 className="fs-13 fw-600 mb-0">{b.total_formatted}</h3>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div className="col-lg-6">
                <div className="row gutters-16">
                    <div className="col-sm-12 col-xl-6">
                        <div className="dashboard-box bg-soft-primary mb-2rem overflow-hidden" style={{ minHeight: 470 }}>
                            <div className="d-flex flex-column justify-content-between h-100">
                                <div>
                                    <h1 className="fs-30 fw-600 text-primary mb-1">{data.total_sale_short}</h1>
                                    <h3 className="fs-13 fw-600 text-primary mb-0">Total Sales</h3>
                                </div>
                                <div className="d-flex align-items-center justify-content-between p-3 rounded-2 bg-primary text-white mr-2 my-3">
                                    <h3 className="fs-13 fw-600 mb-0">Sales this month</h3>
                                    <h3 className="fs-13 fw-600 mb-0">{data.sale_this_month_formatted}</h3>
                                </div>
                                <div>
                                    <h3 className="fs-13 fw-600 text-primary mb-2">Sales Stat</h3>
                                    <SalesChart points={chartPoints} />
                                </div>
                                <div className="mt-3">
                                    <div className="d-flex justify-content-between mb-1">
                                        <h3 className="fs-13 fw-600 mb-0">
                                            <span className="badge badge-md badge-dot badge-circle badge-info mr-2" />
                                            In-house Sales
                                        </h3>
                                        <h3 className="fs-13 fw-600 mb-0">{data.admin_sale_this_month_formatted}</h3>
                                    </div>
                                    <div className="d-flex justify-content-between">
                                        <h3 className="fs-13 fw-600 mb-0">
                                            <span className="badge badge-md badge-dot badge-circle badge-success mr-2" />
                                            Sellers Sales
                                        </h3>
                                        <h3 className="fs-13 fw-600 mb-0">{data.seller_sale_this_month_formatted}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div className="col-lg-6">
                <div className="dashboard-box bg-white mb-2rem overflow-hidden">
                    <div className="row gutters-16">
                        <div className="col-sm-6">
                            <div className="dashboard-box bg-soft-info h-lg-300px mb-3 overflow-hidden">
                                <div className="d-flex flex-column justify-content-between h-100">
                                    <div>
                                        <h1 className="fs-30 fw-600 text-info mb-1">{data.total_order}</h1>
                                        <h3 className="fs-13 fw-600 text-secondary mb-0">Total Order</h3>
                                    </div>
                                    <Link to="/admin/orders" className="btn btn-md btn-info btn-block rounded-2 mt-3">
                                        All Orders
                                    </Link>
                                </div>
                            </div>
                            <div className="bg-danger rounded-2 h-90px d-flex align-items-center justify-content-between text-white px-2rem mb-3 mb-sm-0">
                                <p className="fs-13 fw-600 mb-0">Pending order</p>
                                <h1 className="fs-24 fw-600 mb-0">{data.total_pending_order}</h1>
                            </div>
                        </div>
                        <div className="col-sm-6">
                            <div className="bg-soft-primary rounded-2 h-90px d-flex align-items-center justify-content-between text-primary px-2rem mb-3">
                                <p className="fs-13 fw-600 text-dark mb-0">Order Placed</p>
                                <h1 className="fs-24 fw-600 mb-0">{data.total_placed_order}</h1>
                            </div>
                            <div className="bg-soft-success rounded-2 h-90px d-flex align-items-center justify-content-between text-success px-2rem mb-3">
                                <span className="fs-13 fw-600 text-dark mb-0">Confirmed Order</span>
                                <h1 className="fs-24 fw-600 mb-0">{data.total_confirmed_order}</h1>
                            </div>
                            <div className="bg-soft-danger rounded-2 h-90px d-flex align-items-center justify-content-between text-danger px-2rem mb-3">
                                <span className="fs-13 fw-600 text-dark mb-0">Processed Order</span>
                                <h1 className="fs-24 fw-600 mb-0">{data.total_picked_up_order}</h1>
                            </div>
                            <div className="bg-soft-warning rounded-2 h-90px d-flex align-items-center justify-content-between text-warning px-2rem">
                                <span className="fs-13 fw-600 text-dark mb-0">Order Shipped</span>
                                <h1 className="fs-24 fw-600 mb-0">{data.total_shipped_order}</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div className="col-lg-6">
                <div className="row gutters-16">
                    <div className="col-sm-6">
                        <div className="dashboard-box px-0 mb-2rem overflow-hidden" style={{ minHeight: 420 }}>
                            <div className="mb-2 px-2rem">
                                <h2 className="fs-16 fw-600 text-primary mb-1">In-house Top Category</h2>
                                <h4 className="fs-13 fw-600 text-secondary mb-0">By Sales</h4>
                            </div>
                            <ul className="nav nav-tabs dashboard-tab dashboard-tab-primary border-0 px-2rem mb-3">
                                {['all', 'today', 'week', 'month'].map((f) => (
                                    <li className="nav-item" key={f}>
                                        <button type="button" className={`nav-link${catFilter === f ? ' active' : ''}`} onClick={() => setCatFilter(f)}>
                                            {f.charAt(0).toUpperCase() + f.slice(1)}
                                        </button>
                                    </li>
                                ))}
                            </ul>
                            <div className="px-2rem">
                                {(data.inhouse_top_categories || []).map((c) => (
                                    <div className="d-flex align-items-center justify-content-between mb-3" key={c.id}>
                                        <div className="d-flex align-items-center text-truncate mr-2">
                                            {c.image && <img src={c.image} alt="" className="size-40px rounded mr-2" style={{ width: 40, height: 40, objectFit: 'cover' }} />}
                                            <span className="fs-13 fw-600 text-truncate">{c.name}</span>
                                        </div>
                                        <span className="fs-13 fw-700 text-danger">{c.total_formatted}</span>
                                    </div>
                                ))}
                                {!data.inhouse_top_categories?.length && <div className="text-secondary fs-13">No category sales yet</div>}
                            </div>
                        </div>
                    </div>
                    <div className="col-sm-6">
                        <div className="dashboard-box px-0 mb-2rem overflow-hidden" style={{ minHeight: 420 }}>
                            <div className="mb-3 px-2rem">
                                <h2 className="fs-16 fw-600 text-primary mb-1">In-house Top Brands</h2>
                                <h4 className="fs-13 fw-600 text-secondary mb-0">By Sales</h4>
                            </div>
                            <div className="px-2rem">
                                {(data.inhouse_top_brands || []).map((b) => (
                                    <div className="d-flex align-items-center justify-content-between mb-3" key={b.id}>
                                        <div className="d-flex align-items-center text-truncate mr-2">
                                            {b.logo && <img src={b.logo} alt="" className="size-40px rounded mr-2" style={{ width: 40, height: 40, objectFit: 'contain' }} />}
                                            <span className="fs-13 fw-600 text-truncate">{b.name}</span>
                                        </div>
                                        <span className="fs-13 fw-700 text-danger">{b.total_formatted}</span>
                                    </div>
                                ))}
                                {!data.inhouse_top_brands?.length && <div className="text-secondary fs-13">No brand sales yet</div>}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}
