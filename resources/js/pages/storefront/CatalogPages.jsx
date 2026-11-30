import React, { useEffect, useState } from 'react';
import { Link, useParams, useSearchParams } from 'react-router-dom';
import { spa, v2 } from '../../api/client';
import { PageLoader, ProductCard, Alert } from '../../components/ui';
import { useCart } from '../../context/CartContext';
import { notify } from '../../ui/notify';

function ProductGrid({ fetcher, title }) {
    const [items, setItems] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState('');
    const { addToCart } = useCart();

    useEffect(() => {
        let mounted = true;
        setLoading(true);
        fetcher()
            .then(({ data }) => {
                if (!mounted) return;
                const list = data?.data?.data || data?.data || data || [];
                setItems(Array.isArray(list) ? list : []);
            })
            .catch((e) => mounted && setError(e.normalizedMessage || 'Failed to load'))
            .finally(() => mounted && setLoading(false));
        return () => {
            mounted = false;
        };
    }, [fetcher]);

    if (loading) return <PageLoader />;
    if (error) return <Alert type="danger">{error}</Alert>;

    return (
        <div className="container py-4">
            <h3 className="fw-700 mb-3">{title}</h3>
            <div className="row">
                {items.map((p) => (
                    <div className="col-6 col-md-3" key={p.id || p.slug}>
                        <ProductCard
                            product={{
                                ...p,
                                thumbnail: p.thumbnail_image || p.thumbnail,
                                main_price: p.main_price || p.base_price || p.unit_price,
                            }}
                            onAdd={async (product) => {
                                try {
                                    await addToCart({ id: product.id, quantity: 1 });
                                    notify.success('Added to cart');
                                } catch (e) {
                                    notify.error(e.normalizedMessage || 'Could not add');
                                }
                            }}
                        />
                    </div>
                ))}
            </div>
            {!items.length && <Alert>No products found.</Alert>}
        </div>
    );
}

export function SearchPage() {
    const [params] = useSearchParams();
    const keyword = params.get('keyword') || '';
    return <ProductGrid title={keyword ? `Search: ${keyword}` : 'Products'} fetcher={() => v2.search({ name: keyword, page: 1 })} />;
}

export function CategoryPage() {
    const { slug } = useParams();
    return <ProductGrid title={`Category: ${slug}`} fetcher={() => v2.categoryProducts(slug, { page: 1 })} />;
}

export function BrandPage() {
    const { slug } = useParams();
    return <ProductGrid title={`Brand: ${slug}`} fetcher={() => v2.brandProducts(slug, { page: 1 })} />;
}

export function CategoriesPage() {
    const [items, setItems] = useState([]);
    useEffect(() => {
        v2.categories()
            .then(({ data }) => setItems(data?.data || data || []))
            .catch(() => {});
    }, []);
    return (
        <div className="container py-4">
            <h3 className="fw-700 mb-3">Categories</h3>
            <div className="row">
                {(Array.isArray(items) ? items : items?.data || []).map((c) => (
                    <div className="col-6 col-md-3 mb-3" key={c.id}>
                        <Link to={`/category/${c.slug}`} className="card p-3 text-reset text-decoration-none h-100">
                            <div className="fw-600">{c.name}</div>
                        </Link>
                    </div>
                ))}
            </div>
        </div>
    );
}

export function BrandsPage() {
    const [items, setItems] = useState([]);
    useEffect(() => {
        v2.brands()
            .then(({ data }) => setItems(data?.data || data || []))
            .catch(() => {});
    }, []);
    return (
        <div className="container py-4">
            <h3 className="fw-700 mb-3">Brands</h3>
            <div className="row">
                {(Array.isArray(items) ? items : items?.data || []).map((b) => (
                    <div className="col-6 col-md-3 mb-3" key={b.id}>
                        <Link to={`/brand/${b.slug}`} className="card p-3 text-reset text-decoration-none h-100">
                            <div className="fw-600">{b.name}</div>
                        </Link>
                    </div>
                ))}
            </div>
        </div>
    );
}

export function FlashDealsPage() {
    const [items, setItems] = useState([]);
    useEffect(() => {
        v2.flashDeals()
            .then(({ data }) => setItems(data?.data || data || []))
            .catch(() => {});
    }, []);
    return (
        <div className="container py-4">
            <h3 className="fw-700 mb-3">Flash Deals</h3>
            <div className="row">
                {(Array.isArray(items) ? items : []).map((d) => (
                    <div className="col-md-4 mb-3" key={d.id}>
                        <div className="card">
                            {d.banner && <img src={d.banner} className="card-img-top" alt="" />}
                            <div className="card-body">
                                <h5>{d.title}</h5>
                                <Link to={`/flash-deal/${d.slug}`} className="btn btn-primary btn-sm">
                                    View deal
                                </Link>
                            </div>
                        </div>
                    </div>
                ))}
            </div>
        </div>
    );
}

export function ContactPage() {
    const [form, setForm] = useState({ name: '', email: '', phone: '', content: '' });
    const [msg, setMsg] = useState('');
    const submit = async (e) => {
        e.preventDefault();
        try {
            const { data } = await spa.contact(form);
            setMsg(data.message || 'Sent');
            setForm({ name: '', email: '', phone: '', content: '' });
        } catch (err) {
            setMsg(err.normalizedMessage || 'Failed');
        }
    };
    return (
        <div className="container py-4" style={{ maxWidth: 640 }}>
            <h3 className="fw-700 mb-3">Contact</h3>
            {msg && <Alert>{msg}</Alert>}
            <form onSubmit={submit} className="card p-3">
                {['name', 'email', 'phone'].map((k) => (
                    <div className="form-group mb-2" key={k}>
                        <input
                            className="form-control"
                            placeholder={k}
                            value={form[k]}
                            onChange={(e) => setForm({ ...form, [k]: e.target.value })}
                            required={k !== 'phone'}
                        />
                    </div>
                ))}
                <textarea
                    className="form-control mb-3"
                    rows={4}
                    placeholder="Message"
                    value={form.content}
                    onChange={(e) => setForm({ ...form, content: e.target.value })}
                    required
                />
                <button className="btn btn-primary" type="submit">
                    Send
                </button>
            </form>
        </div>
    );
}

export function TrackOrderPage() {
    const [code, setCode] = useState('');
    const [data, setData] = useState(null);
    const [error, setError] = useState('');
    const submit = async (e) => {
        e.preventDefault();
        setError('');
        try {
            const res = await spa.trackOrder({ order_code: code });
            setData(res.data.data);
        } catch (err) {
            setData(null);
            setError(err.normalizedMessage || 'Not found');
        }
    };
    return (
        <div className="container py-4" style={{ maxWidth: 640 }}>
            <h3 className="fw-700 mb-3">Track Order</h3>
            <form onSubmit={submit} className="d-flex mb-3">
                <input className="form-control" value={code} onChange={(e) => setCode(e.target.value)} placeholder="Order code" />
                <button className="btn btn-primary ml-2" type="submit">
                    Track
                </button>
            </form>
            {error && <Alert type="danger">{error}</Alert>}
            {data && (
                <div className="card p-3">
                    <div>
                        <strong>{data.code}</strong>
                    </div>
                    <div>Payment: {data.payment_status}</div>
                    <div>Delivery: {data.delivery_status}</div>
                    <div>Total: {data.grand_total}</div>
                </div>
            )}
        </div>
    );
}

export function CmsPage() {
    const { slug } = useParams();
    const [page, setPage] = useState(null);
    const [error, setError] = useState('');
    useEffect(() => {
        spa.page(slug)
            .then(({ data }) => setPage(data.data))
            .catch((e) => setError(e.normalizedMessage || 'Page not found'));
    }, [slug]);
    if (error) return <div className="container py-5">{error}</div>;
    if (!page) return <PageLoader />;
    return (
        <div className="container py-4">
            <h2 className="fw-700 mb-3">{page.title}</h2>
            <div className="cms-page-body" dangerouslySetInnerHTML={{ __html: page.content || '' }} />
        </div>
    );
}

export function ComparePage() {
    const [items, setItems] = useState([]);
    useEffect(() => {
        spa.compare()
            .then(({ data }) => setItems(data.data || []))
            .catch(() => {});
    }, []);
    return (
        <div className="container py-4">
            <h3 className="fw-700 mb-3">Compare</h3>
            <div className="row">
                {items.map((p) => (
                    <div className="col-md-3" key={p.id}>
                        <ProductCard product={p} />
                    </div>
                ))}
            </div>
            {!items.length && <Alert>No products to compare.</Alert>}
        </div>
    );
}

export function BlogPage() {
    const [items, setItems] = useState([]);
    useEffect(() => {
        v2.blogs()
            .then(({ data }) => setItems(data?.data || data || []))
            .catch(() => {});
    }, []);
    return (
        <div className="container py-4">
            <h3 className="fw-700 mb-3">Blog</h3>
            <div className="row">
                {(Array.isArray(items) ? items : []).map((b) => (
                    <div className="col-md-4 mb-3" key={b.id || b.slug}>
                        <div className="card h-100">
                            <div className="card-body">
                                <h5>{b.title}</h5>
                                <Link to={`/blog/${b.slug}`}>Read</Link>
                            </div>
                        </div>
                    </div>
                ))}
            </div>
        </div>
    );
}

export function SmokePage() {
    return (
        <div className="container py-5 text-center">
            <h2 className="fw-700">React SPA is running</h2>
            <p className="text-muted">Phase 0 smoke route OK. Axios + Vite + React Router wired into Laravel.</p>
            <div className="d-flex justify-content-center flex-wrap" style={{ gap: 10 }}>
                <Link to="/" className="btn btn-primary">
                    Go to storefront
                </Link>
                <Link to="/admin/login" className="btn btn-dark">
                    React Admin
                </Link>
            </div>
        </div>
    );
}
