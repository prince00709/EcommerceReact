import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { spa } from '../../api/client';
import { PageLoader, ProductCard } from '../../components/ui';
import { useCart } from '../../context/CartContext';
import { notify } from '../../ui/notify';

function Section({ title, children, to }) {
    return (
        <section className="container py-4 py-lg-5">
            <div className="d-flex justify-content-between align-items-end mb-4">
                <h2 className="spa-section-title mb-0">{title}</h2>
                {to && (
                    <Link to={to} className="fs-13 fw-600 text-dark">
                        View all
                    </Link>
                )}
            </div>
            {children}
        </section>
    );
}

export default function HomePage() {
    const [data, setData] = useState(null);
    const [error, setError] = useState('');
    const { addToCart } = useCart();

    useEffect(() => {
        spa.home()
            .then(({ data: res }) => setData(res.data))
            .catch((e) => setError(e.normalizedMessage || 'Failed to load home'));
    }, []);

    if (error) return <div className="container py-5 text-danger">{error}</div>;
    if (!data) return <PageLoader label="Loading storefront..." />;

    const onAdd = async (product) => {
        try {
            await addToCart({ id: product.id, quantity: 1 });
            notify.success('Added to cart');
        } catch (e) {
            notify.error(e.normalizedMessage || 'Could not add to cart');
        }
    };

    return (
        <div>
            {(data.sliders || []).length > 0 && (
                <div className="spa-hero">
                    {(data.sliders || []).slice(0, 1).map((img, i) => (
                        <a href={data.slider_links?.[i] || '#'} key={i}>
                            <img src={img} alt="" />
                        </a>
                    ))}
                </div>
            )}

            <Section title="Featured Categories" to="/categories">
                <div className="row">
                    {(data.featured_categories || []).map((c) => (
                        <div className="col-6 col-md-2 mb-3" key={c.id}>
                            <Link to={`/category/${c.slug}`} className="d-block text-center text-reset">
                                {c.banner && <img src={c.banner} alt="" className="img-fluid rounded mb-2" />}
                                <div className="fs-13 fw-600">{c.name}</div>
                            </Link>
                        </div>
                    ))}
                    {!data.featured_categories?.length && <div className="col-12 text-secondary">No categories yet</div>}
                </div>
            </Section>

            <Section title="Today's Deal" to="/search?todays_deal=1">
                <div className="row">
                    {(data.todays_deal || []).map((p) => (
                        <div className="col-6 col-md-3 col-xl-2" key={p.id}>
                            <ProductCard product={p} onAdd={onAdd} />
                        </div>
                    ))}
                    {!data.todays_deal?.length && <div className="col-12 text-secondary">No deals right now</div>}
                </div>
            </Section>

            <Section title="Featured Products" to="/search?featured=1">
                <div className="row">
                    {(data.featured_products || []).map((p) => (
                        <div className="col-6 col-md-3 col-xl-2" key={p.id}>
                            <ProductCard product={p} onAdd={onAdd} />
                        </div>
                    ))}
                </div>
            </Section>

            <Section title="Best Selling" to="/search?best_selling=1">
                <div className="row">
                    {(data.best_selling || []).map((p) => (
                        <div className="col-6 col-md-3 col-xl-2" key={p.id}>
                            <ProductCard product={p} onAdd={onAdd} />
                        </div>
                    ))}
                </div>
            </Section>

            <Section title="New Arrivals">
                <div className="row">
                    {(data.newest_products || []).map((p) => (
                        <div className="col-6 col-md-3 col-xl-2" key={p.id}>
                            <ProductCard product={p} onAdd={onAdd} />
                        </div>
                    ))}
                </div>
            </Section>
        </div>
    );
}
