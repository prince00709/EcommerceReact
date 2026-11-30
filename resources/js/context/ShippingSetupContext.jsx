import React, { createContext, useCallback, useContext, useEffect, useMemo, useState } from 'react';
import { adminApi } from '../api/client';

const ShippingSetupContext = createContext(null);

export function ShippingSetupProvider({ children }) {
    const [shipping, setShipping] = useState(null);
    const [loading, setLoading] = useState(true);

    const refresh = useCallback(async () => {
        try {
            const { data: res } = await adminApi.setupShippingMethod();
            setShipping(res?.data || null);
        } catch {
            setShipping(null);
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        refresh();
    }, [refresh]);

    const value = useMemo(
        () => ({
            shipping,
            loading,
            refresh,
            scope: shipping?.shipping_scope === 'single_country' ? 'single_country' : 'international',
            countryId: shipping?.shipping_country_id ? String(shipping.shipping_country_id) : '',
            country: shipping?.shipping_country || null,
            shippingType: shipping?.shipping_type || 'flat_rate',
            isSingleCountry: shipping?.shipping_scope === 'single_country',
            isInternational: shipping?.shipping_scope !== 'single_country',
        }),
        [shipping, loading, refresh]
    );

    return <ShippingSetupContext.Provider value={value}>{children}</ShippingSetupContext.Provider>;
}

export function useShippingSetup() {
    const ctx = useContext(ShippingSetupContext);
    if (!ctx) {
        return {
            shipping: null,
            loading: false,
            refresh: async () => {},
            scope: 'international',
            countryId: '',
            country: null,
            shippingType: 'flat_rate',
            isSingleCountry: false,
            isInternational: true,
        };
    }
    return ctx;
}
