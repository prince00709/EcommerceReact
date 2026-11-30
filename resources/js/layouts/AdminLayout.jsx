import React, { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import { Link, NavLink, Outlet, useLocation, useNavigate } from 'react-router-dom';
import AdminSideNav from '../admin/components/AdminSideNav';
import LangFlag from '../components/LangFlag';
import { useApp } from '../context/AppContext';
import { useAuth } from '../context/AuthContext';
import { notify } from '../ui/notify';

function isDesktop() {
    return typeof window !== 'undefined' && window.matchMedia('(min-width: 1200px)').matches;
}

export default function AdminLayout() {
    const { user, logout } = useAuth();
    const { settings, languages, locale, setLocale } = useApp();
    const navigate = useNavigate();
    const location = useLocation();
    const [desktopClosed, setDesktopClosed] = useState(false);
    const [mobileOpen, setMobileOpen] = useState(false);
    const [addOpen, setAddOpen] = useState(false);
    const [langOpen, setLangOpen] = useState(false);
    const [langBusy, setLangBusy] = useState(false);
    const langRef = useRef(null);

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
            if (isDesktop()) {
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
    }, [location.pathname]);

    useEffect(() => {
        const onDoc = (e) => {
            if (langRef.current && !langRef.current.contains(e.target)) setLangOpen(false);
        };
        document.addEventListener('mousedown', onDoc);
        return () => document.removeEventListener('mousedown', onDoc);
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
            setDesktopClosed((v) => !v);
        } else {
            setMobileOpen((v) => !v);
        }
    };

    const closeMobile = () => setMobileOpen(false);

    return (
        <div className="aiz-main-wrapper">
            <div className="aiz-sidebar-overlay" onClick={closeMobile} role="presentation" />
            <AdminSideNav logo={settings?.admin_logo || settings?.logo} appName={settings?.app_name || 'Vibes'} onNavigate={closeMobile} />

            <div className="aiz-content-wrapper">
                <div className="aiz-topbar px-15px px-lg-25px d-flex align-items-stretch justify-content-between">
                    <div className="d-flex">
                        <div className="aiz-topbar-nav-toggler d-flex align-items-center justify-content-start ml-0 mr-2">
                            <button
                                type="button"
                                className="btn btn-topbar has-transition btn-icon p-0 d-flex align-items-center"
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
                        </div>
                    </div>

                    <div className="d-flex justify-content-between align-items-stretch flex-grow-1">
                        <div className="d-flex justify-content-around align-items-center align-items-stretch">
                            <div className="aiz-topbar-item mr-3">
                                <div className="d-flex align-items-center">
                                    <Link
                                        to="/"
                                        target="_blank"
                                        className="btn btn-topbar has-transition btn-icon btn-circle btn-light p-0 hov-bg-primary hov-svg-white d-flex align-items-center justify-content-center"
                                        title="Browse Website"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
                                            <path d="M56,48a8,8,0,1,0,8,8A8,8,0,0,0,56,48Z" transform="translate(-48 -48)" fill="#717580" />
                                        </svg>
                                    </Link>
                                </div>
                            </div>

                            <div className="aiz-topbar-item mr-2 d-none d-xl-block">
                                <div className="d-flex align-items-center h-100">
                                    <NavLink to="/admin" end className={({ isActive }) => `aiz-topbar-menu fs-13 fw-600 d-flex align-items-center justify-content-center${isActive ? ' active' : ''}`}>
                                        Dashboard
                                    </NavLink>
                                    <NavLink to="/admin/orders" className={({ isActive }) => `aiz-topbar-menu fs-13 fw-600 d-flex align-items-center justify-content-center${isActive ? ' active' : ''}`}>
                                        Orders
                                    </NavLink>
                                    <NavLink to="/admin/reports/earning" className={({ isActive }) => `aiz-topbar-menu fs-13 fw-600 d-flex align-items-center justify-content-center${isActive ? ' active' : ''}`}>
                                        Earnings
                                    </NavLink>
                                    <NavLink to="/admin/website/homepage" className={({ isActive }) => `aiz-topbar-menu fs-13 fw-600 d-flex align-items-center justify-content-center${isActive ? ' active' : ''}`}>
                                        Homepage Settings
                                    </NavLink>
                                </div>
                            </div>

                            <div className="d-flex justify-content-around align-items-center align-items-stretch">
                                <div className="aiz-topbar-item d-none d-sm-block position-relative">
                                    <button type="button" className="btn btn-soft-blue btn-sm d-flex align-items-center rounded-2" onClick={() => setAddOpen((v) => !v)}>
                                        <span className="fw-500 mx-2 mr-0 d-none d-md-block">Add New</span>
                                        <span className="fs-18">+</span>
                                    </button>
                                    {addOpen && (
                                        <div className="dropdown-menu dropdown-menu-left show dropdown-menu-md" style={{ display: 'block', position: 'absolute', top: '100%', left: 0, zIndex: 20 }}>
                                            <Link to="/admin/products/create" className="dropdown-item" onClick={() => setAddOpen(false)}>
                                                New Product
                                            </Link>
                                            <Link to="/admin/categories" className="dropdown-item" onClick={() => setAddOpen(false)}>
                                                New Category
                                            </Link>
                                            <Link to="/admin/brands" className="dropdown-item" onClick={() => setAddOpen(false)}>
                                                New Brand
                                            </Link>
                                        </div>
                                    )}
                                </div>
                            </div>
                        </div>

                        <div className="admin-topbar-end d-flex align-items-center">
                            <div className="aiz-topbar-item d-flex align-items-center" ref={langRef}>
                                <div className="position-relative">
                                    <button
                                        type="button"
                                        className="admin-lang-switcher"
                                        onClick={() => setLangOpen((v) => !v)}
                                        disabled={langBusy || !(languages || []).length}
                                        title="Switch language"
                                        aria-haspopup="listbox"
                                        aria-expanded={langOpen}
                                    >
                                        <span className="admin-lang-switcher-flag">
                                            <LangFlag code={currentLanguage?.code || locale} size={16} />
                                        </span>
                                        <span className="admin-lang-switcher-meta">
                                            <span className="admin-lang-switcher-label">Language</span>
                                            <span className="admin-lang-switcher-name">
                                                {currentLanguage?.name || locale || 'English'}
                                            </span>
                                        </span>
                                        <span className="admin-lang-switcher-caret" aria-hidden="true">
                                            ▾
                                        </span>
                                    </button>
                                    {langOpen && (
                                        <div className="dropdown-menu dropdown-menu-right show admin-lang-menu" role="listbox">
                                            <div className="admin-lang-menu-title">Select language</div>
                                            {(languages || []).map((lang) => (
                                                <button
                                                    type="button"
                                                    key={lang.code}
                                                    role="option"
                                                    aria-selected={lang.code === locale}
                                                    className={`dropdown-item admin-lang-item${lang.code === locale ? ' active' : ''}`}
                                                    onClick={() => changeLanguage(lang.code)}
                                                >
                                                    <LangFlag code={lang.code} size={18} />
                                                    <span className="admin-lang-item-name">{lang.name}</span>
                                                    <span className="admin-lang-item-code">{lang.code}</span>
                                                </button>
                                            ))}
                                        </div>
                                    )}
                                </div>
                            </div>

                            <div className="admin-topbar-divider" aria-hidden="true" />

                            <div className="aiz-topbar-item d-flex align-items-center">
                                <div className="admin-user-chip d-flex align-items-center">
                                    <div className="admin-user-chip-text d-none d-md-block">
                                        <span className="admin-user-chip-name">{user?.name || 'Admin'}</span>
                                    </div>
                                    <div className="avatar avatar-sm overflow-hidden rounded-circle bg-soft-primary d-flex align-items-center justify-content-center admin-user-avatar">
                                        {(user?.name || 'A').charAt(0)}
                                    </div>
                                    <button
                                        type="button"
                                        className="btn btn-sm btn-soft-secondary admin-logout-btn"
                                        onClick={() => logout().then(() => navigate('/admin/login'))}
                                    >
                                        Logout
                                    </button>
                                </div>
                            </div>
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
    );
}
