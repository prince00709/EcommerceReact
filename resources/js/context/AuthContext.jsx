import React, { createContext, useCallback, useContext, useEffect, useMemo, useRef, useState } from 'react';
import { spa } from '../api/client';

const AuthContext = createContext(null);

function withTimeout(promise, ms, label) {
    let timer;
    return Promise.race([
        promise,
        new Promise((_, reject) => {
            timer = setTimeout(() => reject(new Error(`${label} timed out`)), ms);
        }),
    ]).finally(() => clearTimeout(timer));
}

export function AuthProvider({ children }) {
    const [user, setUser] = useState(null);
    const [bootstrapped, setBootstrapped] = useState(false);
    const [loading, setLoading] = useState(true);
    const inflight = useRef(null);

    const refresh = useCallback(async () => {
        // Prevent StrictMode / overlapping boots from deadlocking PHP sessions.
        if (inflight.current) return inflight.current;

        inflight.current = (async () => {
            try {
                const token = localStorage.getItem('spa_access_token');
                // Cookie/session CSRF only needed when we don't already have a bearer token.
                if (!token) {
                    await withTimeout(spa.csrf(), 8000, 'csrf');
                }
                const { data } = await withTimeout(spa.me(), 10000, 'me');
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
                inflight.current = null;
            }
        })();

        return inflight.current;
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
        setBootstrapped(true);
        setLoading(false);
        return data;
    }, []);

    const register = useCallback(async (payload) => {
        await spa.csrf();
        const { data } = await spa.register(payload);
        if (data?.access_token) {
            localStorage.setItem('spa_access_token', data.access_token);
        }
        setUser(data.user);
        setBootstrapped(true);
        setLoading(false);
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
