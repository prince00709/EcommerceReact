import React, { createContext, useCallback, useContext, useEffect, useMemo, useState } from 'react';
import { spa } from '../api/client';

const AuthContext = createContext(null);

export function AuthProvider({ children }) {
    const [user, setUser] = useState(null);
    const [bootstrapped, setBootstrapped] = useState(false);
    const [loading, setLoading] = useState(true);

    const refresh = useCallback(async () => {
        try {
            await spa.csrf();
            const { data } = await spa.me();
            if (data?.result && data.user) {
                setUser(data.user);
            } else {
                setUser(null);
            }
        } catch {
            setUser(null);
        } finally {
            setBootstrapped(true);
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        refresh();
    }, [refresh]);

    const login = useCallback(async (payload) => {
        await spa.csrf();
        const { data } = await spa.login(payload);
        if (data?.access_token) {
            localStorage.setItem('spa_access_token', data.access_token);
        }
        setUser(data.user);
        return data;
    }, []);

    const register = useCallback(async (payload) => {
        await spa.csrf();
        const { data } = await spa.register(payload);
        if (data?.access_token) {
            localStorage.setItem('spa_access_token', data.access_token);
        }
        setUser(data.user);
        return data;
    }, []);

    const logout = useCallback(async () => {
        try {
            await spa.logout();
        } finally {
            localStorage.removeItem('spa_access_token');
            setUser(null);
        }
    }, []);

    const setUserData = useCallback((next) => {
        setUser(next || null);
    }, []);

    const value = useMemo(
        () => ({
            user,
            loading,
            bootstrapped,
            isAuthenticated: !!user,
            login,
            register,
            logout,
            refresh,
            setUserData,
            hasPermission: (perm) => !!user?.permissions?.includes(perm),
            isType: (...types) => types.includes(user?.user_type || user?.type),
        }),
        [user, loading, bootstrapped, login, register, logout, refresh, setUserData]
    );

    return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}

export function useAuth() {
    const ctx = useContext(AuthContext);
    if (!ctx) throw new Error('useAuth must be used within AuthProvider');
    return ctx;
}
