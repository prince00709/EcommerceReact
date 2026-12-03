import React, { createContext, useCallback, useContext, useEffect, useMemo, useState } from 'react';
import { spa } from '../api/client';
import { translateKey } from '../utils/translate';

const AppContext = createContext(null);

const RTL_CSS_ID = 'spa-bootstrap-rtl';

function resolveHtmlLang(code) {
    if (!code) return 'en';
    if (code === 'sa' || code === 'ar') return 'ar';
    if (code === 'bd' || code === 'bn') return 'bn';
    return code;
}

function syncRtlStylesheet(rtl) {
    if (typeof document === 'undefined') return;
    const existing = document.getElementById(RTL_CSS_ID);
    if (rtl) {
        if (existing) return;
        const base = (document.querySelector('meta[name="app-basename"]')?.content || '').replace(/\/$/, '');
        const link = document.createElement('link');
        link.id = RTL_CSS_ID;
        link.rel = 'stylesheet';
        link.href = `${window.location.origin}${base}/public/assets/css/bootstrap-rtl.min.css`;
        document.head.appendChild(link);
    } else if (existing) {
        existing.remove();
    }
}

function applyDocumentDirection(rtl, locale) {
    if (typeof document === 'undefined') return;
    const dir = rtl ? 'rtl' : 'ltr';
    document.documentElement.setAttribute('dir', dir);
    document.documentElement.lang = resolveHtmlLang(locale);
    document.body.classList.toggle('rtl', !!rtl);
    document.body.classList.toggle('ltr', !rtl);
    document.body.classList.toggle('text-right', !!rtl);
    document.body.classList.toggle('text-left', !rtl);
    syncRtlStylesheet(!!rtl);
}

const PAGE_HEADER_DEFAULTS = {
    admin_page_header_bg_mode: 'gradient',
    admin_page_header_bg: '#090909',
    admin_page_header_bg_from: '#090909',
    admin_page_header_bg_to: '#102033',
    admin_page_header_text: '#ffffff',
    admin_page_header_muted: '#a3a3a3',
};

export function applyPageHeaderThemeVars(source = {}) {
    if (typeof document === 'undefined') return;
    const root = document.documentElement;
    const mode = source.admin_page_header_bg_mode || PAGE_HEADER_DEFAULTS.admin_page_header_bg_mode;
    const solid = source.admin_page_header_bg || PAGE_HEADER_DEFAULTS.admin_page_header_bg;
    const from = source.admin_page_header_bg_from || PAGE_HEADER_DEFAULTS.admin_page_header_bg_from;
    const to = source.admin_page_header_bg_to || PAGE_HEADER_DEFAULTS.admin_page_header_bg_to;
    const text = source.admin_page_header_text || PAGE_HEADER_DEFAULTS.admin_page_header_text;
    const muted = source.admin_page_header_muted || PAGE_HEADER_DEFAULTS.admin_page_header_muted;
    const bg =
        mode === 'solid'
            ? solid
            : `linear-gradient(135deg, ${from} 0%, ${to} 100%)`;

    root.style.setProperty('--page-hero-bg', bg);
    root.style.setProperty('--page-hero-text', text);
    root.style.setProperty('--page-hero-muted', muted);
    root.style.setProperty('--page-hero-border', mode === 'solid' ? solid : from);
}

export function AppProvider({ children }) {
    const [settings, setSettings] = useState(null);
    const [languages, setLanguages] = useState([]);
    const [currencies, setCurrencies] = useState([]);
    const [locale, setLocaleState] = useState('en');
    const [rtl, setRtl] = useState(false);
    const [translations, setTranslations] = useState({});
    const [translationsFallback, setTranslationsFallback] = useState({});
    const [loading, setLoading] = useState(true);

    const applyTranslationMaps = useCallback((payload = {}) => {
        setTranslations(payload.translations || {});
        setTranslationsFallback(payload.translations_fallback || {});
    }, []);

    const applyPageHeaderTheme = useCallback((source = {}) => {
        const fromPayload = source.page_header || source;
        applyPageHeaderThemeVars({ ...PAGE_HEADER_DEFAULTS, ...fromPayload });
    }, []);

    const ingestBootstrap = useCallback(
        (payload = {}) => {
            setSettings(payload);
            setLanguages(payload.languages || []);
            setCurrencies(payload.currencies || []);
            applyTranslationMaps(payload);
            const nextLocale = payload.locale || payload.default_language || 'en';
            setLocaleState(nextLocale);
            const nextRtl = !!payload.rtl;
            setRtl(nextRtl);
            applyDocumentDirection(nextRtl, nextLocale);
            applyPageHeaderThemeVars({
                ...PAGE_HEADER_DEFAULTS,
                ...(payload.page_header || {}),
                ...(payload.settings || {}),
            });
        },
        [applyTranslationMaps]
    );

    useEffect(() => {
        let mounted = true;
        // Slight stagger so auth/me is less likely to collide with PHP session locks.
        const timer = setTimeout(() => {
            spa.bootstrap()
                .then(({ data }) => {
                    if (!mounted || !data?.result) {
                        if (mounted) {
                            setSettings({ app_name: 'Store', homepage: 'metro' });
                            applyPageHeaderThemeVars(PAGE_HEADER_DEFAULTS);
                        }
                        return;
                    }
                    ingestBootstrap(data.data || {});
                })
                .catch(() => {
                    if (mounted) {
                        setSettings({ app_name: 'Store', homepage: 'metro' });
                        applyPageHeaderThemeVars(PAGE_HEADER_DEFAULTS);
                    }
                })
                .finally(() => mounted && setLoading(false));
        }, 50);
        return () => {
            mounted = false;
            clearTimeout(timer);
        };
    }, [ingestBootstrap]);

    const refreshBootstrap = useCallback(async () => {
        const { data } = await spa.bootstrap();
        if (!data?.result) return null;
        ingestBootstrap(data.data || {});
        return data.data;
    }, [ingestBootstrap]);

    const refreshTranslations = useCallback(async (nextLocale) => {
        const { data } = await spa.translations(nextLocale || undefined);
        if (!data?.result) return null;
        applyTranslationMaps(data);
        return data;
    }, [applyTranslationMaps]);

    const setLocale = useCallback(async (code) => {
        const localeCode = typeof code === 'string' ? code : code?.code;
        const { data } = await spa.setLocale(localeCode);
        if (!data?.result) {
            throw new Error(data?.message || 'Failed to change language');
        }
        const nextLocale = data.locale || localeCode;
        const nextRtl = !!data.rtl;
        setLocaleState(nextLocale);
        setRtl(nextRtl);
        applyDocumentDirection(nextRtl, nextLocale);
        if (data.translations || data.translations_fallback) {
            applyTranslationMaps(data);
        } else {
            await refreshTranslations(nextLocale);
        }
        setSettings((prev) => (prev ? { ...prev, locale: nextLocale, rtl: nextRtl } : prev));
        return data;
    }, [applyTranslationMaps, refreshTranslations]);

    const t = useCallback(
        (key) => translateKey(key, translations, translationsFallback),
        [translations, translationsFallback]
    );

    const value = useMemo(
        () => ({
            settings,
            loading,
            languages,
            currencies,
            locale,
            rtl,
            translations,
            setLocale,
            refreshTranslations,
            refreshBootstrap,
            applyPageHeaderTheme,
            t,
        }),
        [
            settings,
            loading,
            languages,
            currencies,
            locale,
            rtl,
            translations,
            setLocale,
            refreshTranslations,
            refreshBootstrap,
            applyPageHeaderTheme,
            t,
        ]
    );

    return <AppContext.Provider value={value}>{children}</AppContext.Provider>;
}

export function useApp() {
    const ctx = useContext(AppContext);
    if (!ctx) throw new Error('useApp must be used within AppProvider');
    return ctx;
}

/** Shortcut when only translate() is needed. */
export function useTranslate() {
    return useApp().t;
}
