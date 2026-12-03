import React from 'react';
import { Navigate, useLocation } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import BootScreen from './BootScreen';

export function RequireAuth({ children, redirectTo = '/users/login' }) {
    const { isAuthenticated, loading } = useAuth();
    const location = useLocation();
    if (loading) return <BootScreen label="Checking your session…" />;
    if (!isAuthenticated) return <Navigate to={redirectTo} replace state={{ from: location }} />;
    return children;
}

export function RequireUserType({ types = [], children, redirectTo = '/' }) {
    const { user, loading, isAuthenticated, bootstrapped } = useAuth();
    const isAdminArea = types.includes('admin') || types.includes('staff');
    // Only block on the initial boot — never soft-lock the panel forever.
    if (loading && !bootstrapped) {
        return <BootScreen label={isAdminArea ? 'Opening admin panel…' : 'Loading your account…'} />;
    }
    if (!isAuthenticated) {
        const login = isAdminArea ? '/admin/login' : types.includes('seller') ? '/seller/login' : '/users/login';
        return <Navigate to={login} replace />;
    }
    if (!types.includes(user?.user_type) && !types.includes(user?.type)) {
        return <Navigate to={redirectTo} replace />;
    }
    return children;
}

export function RequirePermission({ permission, children, redirectTo = '/admin' }) {
    const { hasPermission, isType, loading } = useAuth();
    if (loading) return <BootScreen label="Checking permissions…" />;
    if (isType('admin') || hasPermission(permission)) return children;
    return <Navigate to={redirectTo} replace />;
}
