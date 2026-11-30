import React from 'react';
import { Link, NavLink, Outlet, useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import { useApp } from '../context/AppContext';

const links = [
    ['Dashboard', '/seller'],
    ['Products', '/seller/products'],
    ['Orders', '/seller/orders'],
    ['Shop', '/seller/shop'],
    ['Withdraw', '/seller/money-withdraw-requests'],
    ['Conversations', '/seller/conversations'],
];

export default function SellerLayout() {
    const { user, logout } = useAuth();
    const { settings } = useApp();
    const navigate = useNavigate();

    return (
        <div className="min-vh-100" style={{ background: '#f5f7fb' }}>
            <header className="bg-white border-bottom px-3 py-2 d-flex justify-content-between align-items-center">
                <Link to="/seller" className="fw-700 text-reset text-decoration-none">
                    {settings?.app_name} Seller
                </Link>
                <div className="d-flex align-items-center gap-3">
                    <span className="fs-13">{user?.name}</span>
                    <button
                        className="btn btn-sm btn-soft-secondary"
                        type="button"
                        onClick={() => logout().then(() => navigate('/seller/login'))}
                    >
                        Logout
                    </button>
                </div>
            </header>
            <div className="container-fluid">
                <div className="row">
                    <aside className="col-md-2 bg-white border-right min-vh-100 py-3">
                        {links.map(([label, to]) => (
                            <NavLink
                                key={to}
                                to={to}
                                end={to === '/seller'}
                                className={({ isActive }) => `d-block px-3 py-2 text-reset ${isActive ? 'bg-soft-primary fw-700' : ''}`}
                            >
                                {label}
                            </NavLink>
                        ))}
                    </aside>
                    <main className="col-md-10 py-4">
                        <Outlet />
                    </main>
                </div>
            </div>
        </div>
    );
}
