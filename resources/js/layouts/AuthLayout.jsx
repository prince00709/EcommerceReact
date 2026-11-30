import React from 'react';
import { Link, Outlet } from 'react-router-dom';
import { useApp } from '../context/AppContext';

export default function AuthLayout() {
    const { settings } = useApp();
    return (
        <div className="min-vh-100 d-flex align-items-center" style={{ background: 'linear-gradient(160deg,#f8fafc,#e2e8f0)' }}>
            <div className="container py-5">
                <div className="text-center mb-4">
                    <Link to="/" className="text-reset text-decoration-none">
                        {settings?.logo ? (
                            <img src={settings.logo} alt={settings.app_name} style={{ maxHeight: 48 }} />
                        ) : (
                            <h3 className="fw-700">{settings?.app_name || 'Store'}</h3>
                        )}
                    </Link>
                </div>
                <div className="row justify-content-center">
                    <div className="col-md-5">
                        <div className="card shadow-sm border-0">
                            <div className="card-body p-4">
                                <Outlet />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}
