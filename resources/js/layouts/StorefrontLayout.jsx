import React, { useEffect, useState } from 'react';
import { Outlet } from 'react-router-dom';
import { spa } from '../api/client';
import LuxuryFooter from '../components/storefront/LuxuryFooter';
import StorefrontHeader from '../components/storefront/header/StorefrontHeader';
import { useApp } from '../context/AppContext';

export default function StorefrontLayout() {
    const { settings } = useApp();
    const [header, setHeader] = useState(null);
    const [footer, setFooter] = useState(null);

    useEffect(() => {
        spa.header()
            .then(({ data }) => data?.result && setHeader(data.data))
            .catch(() => {});
        spa.footer()
            .then(({ data }) => data?.result && setFooter(data.data))
            .catch(() => {});
    }, []);

    return (
        <div className="spa-storefront">
            {header ? <StorefrontHeader data={header} /> : null}

            <main>
                <Outlet />
            </main>

            {footer ? (
                <LuxuryFooter data={footer} />
            ) : (
                <footer className="bg-dark text-white mt-5 pt-5 pb-4">
                    <div className="container fs-12 opacity-50">© {new Date().getFullYear()} {settings?.app_name}</div>
                </footer>
            )}
        </div>
    );
}
