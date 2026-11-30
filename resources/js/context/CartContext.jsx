import React, { createContext, useCallback, useContext, useEffect, useMemo, useState } from 'react';
import { v2 } from '../api/client';
import { useAuth } from './AuthContext';

const CartContext = createContext(null);

function getTempUserId() {
    let id = localStorage.getItem('temp_user_id');
    if (!id) {
        id = [...crypto.getRandomValues(new Uint8Array(10))].map((b) => b.toString(16).padStart(2, '0')).join('');
        localStorage.setItem('temp_user_id', id);
    }
    return id;
}

export function CartProvider({ children }) {
    const { isAuthenticated } = useAuth();
    const [items, setItems] = useState([]);
    const [summary, setSummary] = useState(null);
    const [loading, setLoading] = useState(false);

    const params = useMemo(() => {
        return isAuthenticated ? {} : { temp_user_id: getTempUserId() };
    }, [isAuthenticated]);

    const refresh = useCallback(async () => {
        setLoading(true);
        try {
            const [{ data: cartData }, { data: summaryData }] = await Promise.all([
                v2.carts(params),
                v2.cartSummary(params).catch(() => ({ data: null })),
            ]);
            const list = cartData?.data || cartData || [];
            setItems(Array.isArray(list) ? list : list?.data || []);
            setSummary(summaryData?.data || summaryData || null);
        } catch {
            setItems([]);
        } finally {
            setLoading(false);
        }
    }, [params]);

    useEffect(() => {
        refresh();
    }, [refresh]);

    const addToCart = useCallback(
        async (payload) => {
            const body = isAuthenticated ? payload : { ...payload, temp_user_id: getTempUserId() };
            const { data } = await v2.addToCart(body);
            await refresh();
            return data;
        },
        [isAuthenticated, refresh]
    );

    const value = useMemo(
        () => ({ items, summary, loading, refresh, addToCart, tempUserId: getTempUserId() }),
        [items, summary, loading, refresh, addToCart]
    );

    return <CartContext.Provider value={value}>{children}</CartContext.Provider>;
}

export function useCart() {
    const ctx = useContext(CartContext);
    if (!ctx) throw new Error('useCart must be used within CartProvider');
    return ctx;
}
