import React, { useEffect, useState } from 'react';
import { useParams } from 'react-router-dom';
import { spa, v2 } from '../../api/client';
import { PageLoader, Alert } from '../../components/ui';
import { useCart } from '../../context/CartContext';

export default function ProductPage() {
    const { slug } = useParams();
    const [product, setProduct] = useState(null);
    const [qty, setQty] = useState(1);
    const [error, setError] = useState('');
    const [message, setMessage] = useState('');
    const { addToCart } = useCart();

    useEffect(() => {
        v2.product(slug, 0)
            .then(({ data }) => setProduct(data?.data || data))
            .catch((e) => setError(e.normalizedMessage || 'Product not found'));
    }, [slug]);

    if (error) return <div className="container py-5"><Alert type="danger">{error}</Alert></div>;
    if (!product) return <PageLoader />;

    const onAdd = async () => {
        try {
            await addToCart({ id: product.id, quantity: qty });
            setMessage('Added to cart');
            spa.compareAdd(product.id).catch(() => {});
        } catch (e) {
            setMessage(e.normalizedMessage || 'Failed to add');
        }
    };

    return (
        <div className="container py-4">
            <div className="row">
                <div className="col-md-6 mb-3">
                    <img
                        src={product.thumbnail_image || product.thumbnail_img || product.photos?.[0] || '/assets/img/placeholder.jpg'}
                        alt={product.name}
                        className="img-fluid rounded border"
                    />
                </div>
                <div className="col-md-6">
                    <h2 className="fw-700">{product.name}</h2>
                    <div className="fs-20 text-primary fw-700 mb-3">{product.main_price || product.base_price}</div>
                    <div className="mb-3" dangerouslySetInnerHTML={{ __html: product.description || product.short_description || '' }} />
                    <div className="d-flex align-items-center mb-3" style={{ gap: 8 }}>
                        <input type="number" min={1} className="form-control" style={{ width: 90 }} value={qty} onChange={(e) => setQty(Number(e.target.value) || 1)} />
                        <button className="btn btn-primary" type="button" onClick={onAdd}>
                            Add to cart
                        </button>
                    </div>
                    {message && <Alert>{message}</Alert>}
                </div>
            </div>
        </div>
    );
}
