import React, { useEffect, useState } from 'react';
import { Link, NavLink, Outlet, useNavigate } from 'react-router-dom';
import { spa } from '../api/client';
import { useApp } from '../context/AppContext';
import { useAuth } from '../context/AuthContext';
import { useCart } from '../context/CartContext';

export default function StorefrontLayout() {
    const { settings } = useApp();
    const { user, logout, isAuthenticated } = useAuth();
    const { items } = useCart();
    const navigate = useNavigate();
    const [header, setHeader] = useState(null);
    const [footer, setFooter] = useState(null);
    const [q, setQ] = useState('');
    const [openCat, setOpenCat] = useState(null);
    const [mobileNav, setMobileNav] = useState(false);

    useEffect(() => {
        spa.header()
            .then(({ data }) => data?.result && setHeader(data.data))
            .catch(() => {});
        spa.footer()
            .then(({ data }) => data?.result && setFooter(data.data))
            .catch(() => {});
    }, []);

    const onSearch = (e) => {
        e.preventDefault();
        navigate(`/search?keyword=${encodeURIComponent(q)}`);
    };

    return (
        <div className="spa-storefront">
            <header className="border-bottom bg-white sticky-top" style={{ zIndex: 1040 }}>
                <div className="container py-3 d-flex align-items-center justify-content-between" style={{ gap: 16 }}>
                    <div className="d-flex align-items-center" style={{ gap: 12 }}>
                        <button type="button" className="btn btn-light d-lg-none" onClick={() => setMobileNav((v) => !v)}>
                            ☰
                        </button>
                        <Link to="/" className="d-flex align-items-center text-reset text-decoration-none">
                            {(header?.logo || settings?.logo) && (
                                <img src={header?.logo || settings?.logo} alt={settings?.app_name} style={{ maxHeight: 44 }} />
                            )}
                            {!header?.logo && !settings?.logo && <span className="fw-800 fs-20">{settings?.app_name || 'Store'}</span>}
                        </Link>
                    </div>

                    <form className="flex-grow-1 d-none d-md-flex justify-content-center" onSubmit={onSearch} style={{ maxWidth: 560 }}>
                        <div className="input-group">
                            <input
                                className="form-control"
                                placeholder="Search products..."
                                value={q}
                                onChange={(e) => setQ(e.target.value)}
                            />
                            <div className="input-group-append">
                                <button className="btn btn-dark" type="submit">
                                    Search
                                </button>
                            </div>
                        </div>
                    </form>

                    <div className="d-flex align-items-center" style={{ gap: 14 }}>
                        <Link to="/cart" className="text-reset fw-600 fs-13">
                            Cart ({items?.length || 0})
                        </Link>
                        {isAuthenticated ? (
                            <>
                                <Link to="/dashboard" className="text-reset fw-600 fs-13">
                                    {user?.name}
                                </Link>
                                <button className="btn btn-sm btn-soft-secondary" type="button" onClick={() => logout().then(() => navigate('/'))}>
                                    Logout
                                </button>
                            </>
                        ) : (
                            <Link to="/users/login" className="btn btn-sm btn-dark">
                                Login
                            </Link>
                        )}
                    </div>
                </div>

                <nav className={`border-top ${mobileNav ? 'd-block' : 'd-none d-lg-block'}`}>
                    <div className="container d-flex flex-wrap align-items-center py-2" style={{ gap: '1.35rem' }}>
                        {(header?.categories || []).map((cat) => (
                            <div
                                key={cat.id}
                                className="position-relative"
                                onMouseEnter={() => setOpenCat(cat.id)}
                                onMouseLeave={() => setOpenCat(null)}
                            >
                                <NavLink to={`/category/${cat.slug}`} className="text-uppercase fw-600 fs-12 text-reset text-decoration-none">
                                    {cat.name}
                                </NavLink>
                                {openCat === cat.id && cat.children?.length > 0 && (
                                    <div className="position-absolute bg-white border shadow-sm p-3" style={{ minWidth: 240, top: '100%', left: 0, zIndex: 20 }}>
                                        {cat.children.map((child) => (
                                            <Link key={child.id} to={`/category/${child.slug}`} className="d-block py-1 text-reset">
                                                {child.name}
                                            </Link>
                                        ))}
                                    </div>
                                )}
                            </div>
                        ))}
                        <Link to="/categories" className="text-uppercase fw-600 fs-12 text-reset">
                            All
                        </Link>
                        <Link to="/brands" className="text-uppercase fw-600 fs-12 text-reset">
                            Brands
                        </Link>
                        <Link to="/flash-deals" className="text-uppercase fw-600 fs-12 text-reset">
                            Flash Deals
                        </Link>
                        <Link to="/blog" className="text-uppercase fw-600 fs-12 text-reset">
                            Blog
                        </Link>
                    </div>
                </nav>
            </header>

            <main>
                <Outlet />
            </main>

            <footer className="bg-dark text-white mt-5 pt-5 pb-4">
                <div className="container">
                    <div className="row">
                        <div className="col-md-4 mb-3">
                            {footer?.logo && <img src={footer.logo} alt="" style={{ maxHeight: 40 }} className="mb-3" />}
                            <div className="opacity-70 fs-13">{footer?.about}</div>
                        </div>
                        <div className="col-md-4 mb-3">
                            <h6 className="text-white">Contact</h6>
                            <div className="fs-13 opacity-70">
                                <div>{footer?.address}</div>
                                <div>{footer?.phone}</div>
                                <div>{footer?.email}</div>
                            </div>
                        </div>
                        <div className="col-md-4 mb-3">
                            <h6 className="text-white">Links</h6>
                            <Link to="/contact" className="d-block text-white-50 fs-13">
                                Contact
                            </Link>
                            <Link to="/track-your-order" className="d-block text-white-50 fs-13">
                                Track Order
                            </Link>
                            <Link to="/compare" className="d-block text-white-50 fs-13">
                                Compare
                            </Link>
                        </div>
                    </div>
                    <div className="border-top border-secondary pt-3 mt-3 fs-12 opacity-50">
                        © {new Date().getFullYear()} {settings?.app_name}
                    </div>
                </div>
            </footer>
        </div>
    );
}
