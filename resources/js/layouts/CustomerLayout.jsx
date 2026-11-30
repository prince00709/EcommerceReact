import React from 'react';
import { NavLink, Outlet } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';

const links = [
    ['Dashboard', '/dashboard'],
    ['Purchase History', '/purchase_history'],
    ['Wishlist', '/wishlists'],
    ['Wallet', '/wallet'],
    ['Addresses', '/addresses'],
    ['Support Ticket', '/support_ticket'],
    ['Manage Profile', '/profile'],
];

export default function CustomerLayout() {
    const { user } = useAuth();

    return (
        <div className="customer-shell py-4">
            <div className="container">
                <div className="row gutters-16">
                    <div className="col-lg-3 mb-3">
                        <div className="customer-side-card p-3 mb-3">
                            <div className="d-flex align-items-center mb-2">
                                <div
                                    className="rounded-circle bg-soft-primary d-flex align-items-center justify-content-center fw-700 mr-2"
                                    style={{ width: 44, height: 44, color: '#009ef7' }}
                                >
                                    {(user?.name || 'C').charAt(0)}
                                </div>
                                <div>
                                    <div className="fw-700 text-dark">{user?.name}</div>
                                    <div className="fs-12 text-secondary">{user?.email}</div>
                                </div>
                            </div>
                        </div>
                        <div className="customer-side-card p-2">
                            {links.map(([label, to]) => (
                                <NavLink key={to} to={to} end={to === '/dashboard'} className={({ isActive }) => `customer-side-link${isActive ? ' active' : ''}`}>
                                    {label}
                                </NavLink>
                            ))}
                        </div>
                    </div>
                    <div className="col-lg-9">
                        <Outlet />
                    </div>
                </div>
            </div>
        </div>
    );
}
