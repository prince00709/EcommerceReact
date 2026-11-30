import React, { useEffect, useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { v2 } from '../../api/client';
import { Alert, PageLoader, PanelCard } from '../../components/ui';
import { useCart } from '../../context/CartContext';
import { useAuth } from '../../context/AuthContext';

export function CartPage() {
    const { items, summary, loading, refresh, tempUserId } = useCart();
    const { isAuthenticated } = useAuth();

    if (loading) return <PageLoader />;

    return (
        <div className="container py-4">
            <h3 className="fw-700 mb-3">Shopping Cart</h3>
            {!items?.length ? (
                <Alert>
                    Cart is empty. <Link to="/">Continue shopping</Link>
                </Alert>
            ) : (
                <div className="row">
                    <div className="col-md-8">
                        <PanelCard title="Items">
                            {items.map((item) => (
                                <div key={item.id} className="d-flex justify-content-between border-bottom py-2">
                                    <div>
                                        <div className="fw-600">{item.product_name || item.name}</div>
                                        <div className="fs-13 text-muted">Qty: {item.quantity}</div>
                                    </div>
                                    <div className="fw-700">{item.price || item.total}</div>
                                </div>
                            ))}
                        </PanelCard>
                    </div>
                    <div className="col-md-4">
                        <PanelCard title="Summary">
                            <pre className="fs-12 bg-light p-2 rounded">{JSON.stringify(summary || { items: items.length }, null, 2)}</pre>
                            <Link className="btn btn-primary btn-block mt-2" to={isAuthenticated ? '/checkout' : '/users/login'}>
                                Proceed to checkout
                            </Link>
                            <button className="btn btn-soft-secondary btn-block mt-2" type="button" onClick={refresh}>
                                Refresh
                            </button>
                            {!isAuthenticated && <div className="fs-11 text-muted mt-2">Guest id: {tempUserId}</div>}
                        </PanelCard>
                    </div>
                </div>
            )}
        </div>
    );
}

export function CheckoutPage() {
    const { items, refresh, tempUserId } = useCart();
    const { isAuthenticated } = useAuth();
    const navigate = useNavigate();
    const [paymentTypes, setPaymentTypes] = useState([]);
    const [payment, setPayment] = useState('cash_on_delivery');
    const [message, setMessage] = useState('');
    const [loading, setLoading] = useState(false);

    useEffect(() => {
        refresh();
        v2.paymentTypes({})
            .then(({ data }) => setPaymentTypes(data?.data || data || []))
            .catch(() => setPaymentTypes([{ payment_type: 'cash_on_delivery', title: 'Cash on Delivery' }]));
    }, [refresh]);

    const placeOrder = async () => {
        setLoading(true);
        setMessage('');
        try {
            const payload = {
                payment_type: payment,
                ...(isAuthenticated ? {} : { temp_user_id: tempUserId }),
            };
            const { data } = await v2.orderStore(payload);
            setMessage(data?.message || 'Order placed');
            if (data?.result !== false) {
                setTimeout(() => navigate('/order-confirmed'), 800);
            }
        } catch (e) {
            setMessage(e.normalizedMessage || 'Checkout failed');
        } finally {
            setLoading(false);
        }
    };

    if (!items?.length) {
        return (
            <div className="container py-4">
                <Alert>
                    No items in cart. <Link to="/cart">Back to cart</Link>
                </Alert>
            </div>
        );
    }

    return (
        <div className="container py-4">
            <h3 className="fw-700 mb-3">Checkout</h3>
            <div className="row">
                <div className="col-md-7 mb-3">
                    <PanelCard title="Payment method">
                        {(Array.isArray(paymentTypes) ? paymentTypes : []).map((p) => (
                            <label key={p.payment_type || p.name} className="d-block border rounded p-2 mb-2">
                                <input
                                    type="radio"
                                    className="mr-2"
                                    checked={payment === (p.payment_type || p.name)}
                                    onChange={() => setPayment(p.payment_type || p.name)}
                                />
                                {p.title || p.payment_type || p.name}
                            </label>
                        ))}
                        {!paymentTypes?.length && (
                            <label className="d-block">
                                <input type="radio" checked readOnly className="mr-2" /> Cash on Delivery
                            </label>
                        )}
                    </PanelCard>
                </div>
                <div className="col-md-5">
                    <PanelCard title="Place order">
                        <div className="mb-2">{items.length} item(s)</div>
                        {message && <Alert>{message}</Alert>}
                        <button className="btn btn-primary btn-block" type="button" disabled={loading} onClick={placeOrder}>
                            {loading ? 'Processing...' : 'Confirm order'}
                        </button>
                        <div className="fs-12 text-muted mt-2">
                            Online gateways redirect through existing Laravel payment callback routes.
                        </div>
                    </PanelCard>
                </div>
            </div>
        </div>
    );
}

export function OrderConfirmedPage() {
    return (
        <div className="container py-5 text-center">
            <h2 className="fw-700 text-success">Order confirmed</h2>
            <p>Thank you for your purchase.</p>
            <Link to="/purchase_history" className="btn btn-primary mr-2">
                View orders
            </Link>
            <Link to="/" className="btn btn-soft-secondary">
                Continue shopping
            </Link>
        </div>
    );
}
