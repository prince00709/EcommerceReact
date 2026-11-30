import React, { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import { Link, NavLink, Outlet, useLocation, useNavigate } from 'react-router-dom';
import AdminSideNav from '../admin/components/AdminSideNav';
import LangFlag from '../components/LangFlag';
import { useApp } from '../context/AppContext';
import { useAuth } from '../context/AuthContext';
import { ShippingSetupProvider } from '../context/ShippingSetupContext';
import { notify } from '../ui/notify';

function isDesktop() {
    return typeof window !== 'undefined' && window.matchMedia('(min-width: 1200px)').matches;
}

export default function AdminLayout() {
    const { user, logout } = useAuth();
    const { settings, languages, locale, setLocale, t } = useApp();
    const navigate = useNavigate();
    const location = useLocation();
    const [desktopClosed, setDesktopClosed] = useState(() => {
        try {
            return localStorage.getItem('admin.sidebar.collapsed') === '1';
        } catch {
            return false;
        }
    });
    const [isXl, setIsXl] = useState(() => isDesktop());
    const [mobileOpen, setMobileOpen] = useState(false);
    const [addOpen, setAddOpen] = useState(false);
    const [langOpen, setLangOpen] = useState(false);
    const [userOpen, setUserOpen] = useState(false);
    const [langBusy, setLangBusy] = useState(false);
    const addRef = useRef(null);
    const langRef = useRef(null);
    const userRef = useRef(null);

    const currentLanguage = useMemo(
        () => (languages || []).find((l) => l.code === locale) || (languages || [])[0] || null,
        [languages, locale]
    );

    const syncBodyClasses = useCallback(() => {
        document.body.classList.add('aiz-main-wrapper-body');
        document.body.classList.toggle('side-menu-closed', isDesktop() && desktopClosed);
        document.body.classList.toggle('side-menu-open', !isDesktop() && mobileOpen);
    }, [desktopClosed, mobileOpen]);

    useEffect(() => {
        syncBodyClasses();
        const onResize = () => {
            const xl = isDesktop();
            setIsXl(xl);
            if (xl) {
                setMobileOpen(false);
            }
            syncBodyClasses();
        };
        window.addEventListener('resize', onResize);
        return () => {
            window.removeEventListener('resize', onResize);
            document.body.classList.remove('aiz-main-wrapper-body', 'side-menu-open', 'side-menu-closed');
        };
    }, [syncBodyClasses]);

    useEffect(() => {
        setMobileOpen(false);
        setAddOpen(false);
        setLangOpen(false);
        setUserOpen(false);
    }, [location.pathname]);

    useEffect(() => {
        const onDoc = (e) => {
            if (addRef.current && !addRef.current.contains(e.target)) setAddOpen(false);
            if (langRef.current && !langRef.current.contains(e.target)) setLangOpen(false);
            if (userRef.current && !userRef.current.contains(e.target)) setUserOpen(false);
        };
        const onKey = (e) => {
            if (e.key === 'Escape') {
                setAddOpen(false);
                setLangOpen(false);
                setUserOpen(false);
            }
        };
        document.addEventListener('mousedown', onDoc);
        document.addEventListener('keydown', onKey);
        return () => {
            document.removeEventListener('mousedown', onDoc);
            document.removeEventListener('keydown', onKey);
        };
    }, []);

    const changeLanguage = async (code) => {
        if (!code || code === locale || langBusy) return;
        setLangBusy(true);
        try {
            await setLocale(code);
            setLangOpen(false);
            notify.success('Language updated.');
        } catch (e) {
            notify.error(e);
        } finally {
            setLangBusy(false);
        }
    };

    const toggleSidebar = () => {
        if (isDesktop()) {
            setDesktopClosed((v) => {
                const next = !v;
                try {
                    localStorage.setItem('admin.sidebar.collapsed', next ? '1' : '0');
                } catch {
                    /* ignore */
                }
                return next;
            });
        } else {
            setMobileOpen((v) => !v);
        }
    };

    const closeMobile = () => setMobileOpen(false);

    return (
        <ShippingSetupProvider>
        <div className="aiz-main-wrapper">
            <div className="aiz-sidebar-overlay" onClick={closeMobile} role="presentation" />
            <AdminSideNav
                logo={settings?.admin_logo || settings?.logo_black || settings?.logo}
                logoMark={settings?.admin_logo_mark || settings?.admin_logo || settings?.logo_black}
                appName={settings?.app_name || 'Vibes'}
                onNavigate={closeMobile}
                collapsed={isXl && desktopClosed}
            />

            <div className="aiz-content-wrapper">
                <div className="aiz-topbar px-15px px-lg-25px d-flex align-items-center justify-content-between">
                    <div className="admin-topbar-left">
                        <button
                            type="button"
                            className="btn btn-topbar has-transition btn-icon p-0"
                            onClick={toggleSidebar}
                            aria-label="Toggle sidebar"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
                                <g transform="translate(0 16) rotate(-90)">
                                    <rect width="2" height="7" rx="1" fill="#9da3ae" />
                                    <rect width="2" height="11" rx="1" transform="translate(14)" fill="#9da3ae" />
                                    <rect width="2" height="16" rx="1" transform="translate(7)" fill="#9da3ae" />
                                </g>
                            </svg>
                        </button>

                        <Link
                            to="/"
                            target="_blank"
                            className="btn btn-topbar has-transition btn-icon btn-circle btn-light p-0 hov-bg-primary hov-svg-white"
                            title="Browse Website"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
                                <path d="M56,48a8,8,0,1,0,8,8A8,8,0,0,0,56,48Z" transform="translate(-48 -48)" fill="#717580" />
                            </svg>
                        </Link>

                        <nav className="admin-topbar-nav d-none d-xl-flex">
                            <NavLink to="/admin" end className={({ isActive }) => `aiz-topbar-menu fs-13 fw-600${isActive ? ' active' : ''}`}>
                                {t('Dashboard')}
                            </NavLink>
                            <NavLink to="/admin/orders" className={({ isActive }) => `aiz-topbar-menu fs-13 fw-600${isActive ? ' active' : ''}`}>
                                {t('Orders')}
                            </NavLink>
                            <NavLink to="/admin/reports/earning" className={({ isActive }) => `aiz-topbar-menu fs-13 fw-600${isActive ? ' active' : ''}`}>
                                {t('Earnings')}
                            </NavLink>
                            <NavLink to="/admin/website/homepage" className={({ isActive }) => `aiz-topbar-menu fs-13 fw-600${isActive ? ' active' : ''}`}>
                                {t('Homepage Settings')}
                            </NavLink>
                        </nav>

                        <div className="admin-add-wrap d-none d-sm-flex position-relative" ref={addRef}>
                            <button
                                type="button"
                                className={`admin-add-btn${addOpen ? ' is-open' : ''}`}
                                onClick={() => {
                                    setLangOpen(false);
                                    setAddOpen((v) => !v);
                                }}
                                aria-haspopup="menu"
                                aria-expanded={addOpen}
                            >
                                <span>{t('Add New')}</span>
                                <span className="admin-add-plus" aria-hidden="true">
                                    +
                                </span>
                            </button>
                            {addOpen && (
                                <div className="admin-add-menu" role="menu">
                                    <Link to="/admin/products/create" className="admin-add-item" role="menuitem" onClick={() => setAddOpen(false)}>
                                        {t('New Product')}
                                    </Link>
                                    <Link to="/admin/categories" className="admin-add-item" role="menuitem" onClick={() => setAddOpen(false)}>
                                        {t('New Category')}
                                    </Link>
                                    <Link to="/admin/brands" className="admin-add-item" role="menuitem" onClick={() => setAddOpen(false)}>
                                        {t('New Brand')}
                                    </Link>
                                </div>
                            )}
                        </div>
                    </div>

                    <div className="admin-topbar-end d-flex align-items-center">
                        <div className="position-relative" ref={langRef}>
                            <button
                                type="button"
                                className={`admin-lang-switcher${langOpen ? ' is-open' : ''}`}
                                onClick={() => {
                                    setAddOpen(false);
                                    setLangOpen((v) => !v);
                                }}
                                disabled={langBusy || !(languages || []).length}
                                title="Switch language"
                                aria-haspopup="listbox"
                                aria-expanded={langOpen}
                            >
                                <span className="admin-lang-switcher-flag">
                                    <LangFlag code={currentLanguage?.code || locale} size={20} />
                                </span>
                                        <span className="admin-lang-switcher-meta d-none d-md-flex">
                                            <span className="admin-lang-switcher-label">{t('Language')}</span>
                                            <span className="admin-lang-switcher-name">
                                                {currentLanguage?.name || locale || 'English'}
                                            </span>
                                        </span>
                                <span className="admin-lang-switcher-code d-md-none">
                                    {(currentLanguage?.code || locale || 'en').toUpperCase()}
                                </span>
                                <span className="admin-lang-switcher-caret" aria-hidden="true">
                                    ▾
                                </span>
                            </button>
                            {langOpen && (
                                <div className="admin-lang-menu" role="listbox">
                                    <div className="admin-lang-menu-title">{t('Select language')}</div>
                                    {(languages || []).map((lang) => (
                                        <button
                                            type="button"
                                            key={lang.code}
                                            role="option"
                                            aria-selected={lang.code === locale}
                                            className={`admin-lang-item${lang.code === locale ? ' is-active' : ''}`}
                                            onClick={() => changeLanguage(lang.code)}
                                        >
                                            <LangFlag code={lang.code} size={20} />
                                            <span className="admin-lang-item-name">{lang.name}</span>
                                            <span className="admin-lang-item-code">{lang.code}</span>
                                        </button>
                                    ))}
                                </div>
                            )}
                        </div>

                        <div className="admin-topbar-divider" aria-hidden="true" />

                        <div className="admin-user-menu position-relative" ref={userRef}>
                            <button
                                type="button"
                                className={`admin-user-chip${userOpen ? ' is-open' : ''}`}
                                onClick={() => {
                                    setAddOpen(false);
                                    setLangOpen(false);
                                    setUserOpen((v) => !v);
                                }}
                                aria-haspopup="menu"
                                aria-expanded={userOpen}
                            >
                                <span className="admin-user-avatar" aria-hidden="true">
                                    {user?.avatar_original ? (
                                        <img src={user.avatar_original} alt="" />
                                    ) : (
                                        (user?.name || 'A').charAt(0)
                                    )}
                                </span>
                                <span className="admin-user-chip-text d-none d-md-block">
                                    <span className="admin-user-chip-name">{user?.name || 'Admin'}</span>
                                    <span className="admin-user-chip-role">
                                        {user?.user_type === 'staff' ? t('Staff') : t('Administrator')}
                                    </span>
                                </span>
                                <span className="admin-user-caret" aria-hidden="true">
                                    ▾
                                </span>
                            </button>
                            {userOpen ? (
                                <div className="admin-user-dropdown" role="menu">
                                    <div className="admin-user-dropdown-head">
                                        <strong>{user?.name || 'Admin'}</strong>
                                        <span>{user?.email}</span>
                                    </div>
                                    <Link
                                        to="/admin/profile"
                                        className="admin-user-dropdown-item"
                                        role="menuitem"
                                        onClick={() => setUserOpen(false)}
                                    >
                                        {t('Manage Profile')}
                                    </Link>
                                    <button
                                        type="button"
                                        className="admin-user-dropdown-item is-danger"
                                        role="menuitem"
                                        onClick={() => {
                                            setUserOpen(false);
                                            logout().then(() => navigate('/admin/login'));
                                        }}
                                    >
                                        {t('Logout')}
                                    </button>
                                </div>
                            ) : null}
                        </div>
                    </div>
                </div>

                <div className="aiz-main-content">
                    <div className="px-15px px-lg-25px">
                        <Outlet />
                    </div>
                </div>
            </div>
        </div>
        </ShippingSetupProvider>
    );
}
