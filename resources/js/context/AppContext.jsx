import React, { createContext, useContext, useEffect, useMemo, useState } from 'react';
import { spa } from '../api/client';

const AppContext = createContext(null);

export function AppProvider({ children }) {
    const [settings, setSettings] = useState(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        let mounted = true;
        spa.bootstrap()
            .then(({ data }) => {
                if (mounted && data?.result) setSettings(data.data);
            })
            .catch(() => {
                if (mounted) setSettings({ app_name: 'Store', homepage: 'metro' });
            })
            .finally(() => mounted && setLoading(false));
        return () => {
            mounted = false;
        };
    }, []);

    const value = useMemo(() => ({ settings, loading }), [settings, loading]);

    return <AppContext.Provider value={value}>{children}</AppContext.Provider>;
}

export function useApp() {
    const ctx = useContext(AppContext);
    if (!ctx) throw new Error('useApp must be used within AppProvider');
    return ctx;
}
