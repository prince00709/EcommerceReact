import React, { useEffect, useMemo, useState } from 'react';
import { Link, NavLink, useLocation } from 'react-router-dom';
import { useApp } from '../../context/AppContext';
import { useShippingSetup } from '../../context/ShippingSetupContext';
import { applyShippingMenuFilter } from '../shippingMenu';
import { MenuIcon } from '../icons';
import { adminMenu } from '../menu';

function pathMatches(pathname, path) {
    if (!path) return false;
    if (path === '/admin') return pathname === '/admin' || pathname === '/admin/';
    return pathname === path || pathname.startsWith(`${path}/`);
}

function itemContainsActive(item, pathname) {
    if (item.path && pathMatches(pathname, item.path)) return true;
    return (item.children || []).some((child) => itemContainsActive(child, pathname));
}

function filterItems(items, query, t) {
    if (!query) return items;
    const q = query.toLowerCase();
    return items
        .map((item) => {
            const label = `${item.label} ${t ? t(item.label) : ''}`.toLowerCase();
            const self = label.includes(q);
            const children = item.children ? filterItems(item.children, query, t) : [];
            if (self || children.length) {
                return { ...item, children: children.length ? children : item.children };
            }
            return null;
        })
        .filter(Boolean);
}

function Chevron({ open }) {
    return (
        <span className={`asn-chevron${open ? ' is-open' : ''}`} aria-hidden="true">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.2">
                <path d="m9 6 6 6-6 6" strokeLinecap="round" strokeLinejoin="round" />
            </svg>
        </span>
    );
}

function FlatLinks({ items, onNavigate, t, depth = 0 }) {
    return (
        <ul className={`asn-flyout-list asn-flyout-depth-${depth}`}>
            {items.map((item) => {
                const label = t ? t(item.label) : item.label;
                const hasChildren = Array.isArray(item.children) && item.children.length > 0;
                if (hasChildren) {
                    return (
                        <li key={`${depth}-${item.label}`}>
                            <div className="asn-flyout-group">{label}</div>
                            <FlatLinks items={item.children} onNavigate={onNavigate} t={t} depth={depth + 1} />
                        </li>
                    );
                }
                return (
                    <li key={`${depth}-${item.label}`}>
                        <NavLink
                            to={item.path}
                            className={({ isActive }) => `asn-flyout-link${isActive ? ' is-active' : ''}`}
                            onClick={() => onNavigate?.()}
                        >
                            {label}
                        </NavLink>
                    </li>
                );
            })}
        </ul>
    );
}

function positionFlyout(el) {
    if (!el) return;
    const item = el.closest('.asn-item');
    if (!item) return;
    const rect = item.getBoundingClientRect();
    const maxH = Math.min(420, window.innerHeight - 16);
    let top = rect.top;
    if (top + Math.min(220, maxH) > window.innerHeight - 8) {
        top = Math.max(8, window.innerHeight - Math.min(220, maxH) - 8);
    }
    el.style.top = `${top}px`;
    el.style.left = `${rect.right + 10}px`;
    el.style.right = 'auto';
    if (document.documentElement.getAttribute('dir') === 'rtl') {
        el.style.left = 'auto';
        el.style.right = `${window.innerWidth - rect.left + 10}px`;
    }
}

function MenuList({ items, depth = 1, openKeys, toggleKey, forceOpen, onNavigate, t, collapsed, pathname }) {
    return (
        <ul className={`asn-list asn-depth-${depth}`}>
            {items.map((item) => {
                const key = `${depth}:${item.label}`;
                const hasChildren = Array.isArray(item.children) && item.children.length > 0;
                const open = !collapsed && (forceOpen || openKeys.has(key));
                const label = t ? t(item.label) : item.label;
                const iconName = item.icon || 'default';
                const activeBranch = itemContainsActive(item, pathname);

                const onFlyEnter = (e) => {
                    if (!collapsed) return;
                    const fly = e.currentTarget.querySelector('.asn-flyout');
                    positionFlyout(fly);
                };

                if (hasChildren) {
                    return (
                        <li
                            className={`asn-item${open ? ' is-open' : ''}${activeBranch ? ' is-branch-active' : ''}`}
                            key={key}
                            onMouseEnter={onFlyEnter}
                        >
                            <button
                                type="button"
                                className={`asn-link asn-parent${open || (collapsed && activeBranch) ? ' is-expanded' : ''}${activeBranch ? ' is-active' : ''}`}
                                aria-expanded={open}
                                title={collapsed ? label : undefined}
                                onClick={() => {
                                    if (collapsed) return;
                                    toggleKey(key);
                                }}
                            >
                                <span className="asn-icon">
                                    <MenuIcon name={iconName} />
                                </span>
                                <span className="asn-text">{label}</span>
                                {!collapsed ? <Chevron open={open} /> : null}
                            </button>

                            {!collapsed ? (
                                <div className={`asn-submenu${open || forceOpen ? ' is-open' : ''}`}>
                                    <MenuList
                                        items={item.children}
                                        depth={depth + 1}
                                        openKeys={openKeys}
                                        toggleKey={toggleKey}
                                        forceOpen={forceOpen}
                                        onNavigate={onNavigate}
                                        t={t}
                                        collapsed={collapsed}
                                        pathname={pathname}
                                    />
                                </div>
                            ) : (
                                <div className="asn-flyout" role="menu">
                                    <div className="asn-flyout-title">{label}</div>
                                    <FlatLinks items={item.children} onNavigate={onNavigate} t={t} />
                                </div>
                            )}
                        </li>
                    );
                }

                const siblings = items.filter((sib) => sib.path);
                const exactEnd = siblings.some(
                    (sib) => sib.path && item.path && sib.path !== item.path && sib.path.startsWith(`${item.path}/`)
                );

                return (
                    <li className="asn-item" key={key} onMouseEnter={onFlyEnter}>
                        <NavLink
                            to={item.path}
                            end={item.path === '/admin' || exactEnd}
                            title={collapsed ? label : undefined}
                            className={({ isActive }) => `asn-link${isActive ? ' is-active' : ''}`}
                            onClick={() => onNavigate?.()}
                        >
                            <span className="asn-icon">
                                <MenuIcon name={iconName} />
                            </span>
                            <span className="asn-text">{label}</span>
                        </NavLink>
                        {collapsed ? (
                            <div className="asn-flyout asn-flyout-tip" role="tooltip">
                                <div className="asn-flyout-title">{label}</div>
                            </div>
                        ) : null}
                    </li>
                );
            })}
        </ul>
    );
}

export default function AdminSideNav({ logo, logoMark, appName, onNavigate, collapsed = false }) {
    const location = useLocation();
    const { t } = useApp();
    const { shipping } = useShippingSetup();
    const [query, setQuery] = useState('');
    const [openKeys, setOpenKeys] = useState(() => new Set());

    const scopedMenu = useMemo(() => applyShippingMenuFilter(adminMenu, shipping), [shipping]);
    const visibleMenu = useMemo(() => filterItems(scopedMenu, query.trim(), t), [scopedMenu, query, t]);

    useEffect(() => {
        const keys = new Set();
        const walk = (items, depth = 1, parents = []) => {
            items.forEach((item) => {
                const key = `${depth}:${item.label}`;
                if (itemContainsActive(item, location.pathname)) {
                    parents.forEach((p) => keys.add(p));
                    if (item.children?.length) keys.add(key);
                }
                if (item.children?.length) walk(item.children, depth + 1, [...parents, key]);
            });
        };
        walk(adminMenu);
        setOpenKeys((prev) => {
            const next = new Set(prev);
            keys.forEach((k) => next.add(k));
            return next;
        });
    }, [location.pathname]);

    useEffect(() => {
        if (collapsed) setQuery('');
    }, [collapsed]);

    const toggleKey = (key) => {
        setOpenKeys((prev) => {
            const next = new Set(prev);
            if (next.has(key)) next.delete(key);
            else next.add(key);
            return next;
        });
    };

    return (
        <div className={`aiz-sidebar-wrap asn-shell${collapsed ? ' is-collapsed' : ''}`}>
            <aside className="aiz-sidebar left c-scrollbar asn-sidebar">
                <div className="aiz-side-nav-logo-wrap asn-brand">
                    <Link to="/admin" className="asn-brand-link" onClick={() => onNavigate?.()} title={appName || 'Admin'}>
                        {collapsed && logoMark ? (
                            <img className="asn-brand-logo asn-brand-logo-mark" src={logoMark} alt={appName || 'Admin'} />
                        ) : logo ? (
                            <img className="asn-brand-logo" src={logo} alt={appName || 'Admin'} />
                        ) : (
                            <span className="asn-brand-fallback">{collapsed ? (appName || 'A').charAt(0) : appName || 'Admin'}</span>
                        )}
                    </Link>
                </div>

                <div className="aiz-side-nav-wrap asn-body">
                    {!collapsed ? (
                        <div className="asn-search">
                            <span className="asn-search-icon" aria-hidden="true">
                                <MenuIcon name="search" />
                            </span>
                            <input
                                className="asn-search-input"
                                type="search"
                                placeholder="Search menu…"
                                value={query}
                                onChange={(e) => setQuery(e.target.value)}
                                id="menu-search"
                                autoComplete="off"
                            />
                            {query ? (
                                <button type="button" className="asn-search-clear" onClick={() => setQuery('')} aria-label="Clear search">
                                    ×
                                </button>
                            ) : null}
                        </div>
                    ) : null}

                    <nav className="asn-nav" aria-label="Admin">
                        <MenuList
                            items={visibleMenu}
                            openKeys={openKeys}
                            toggleKey={toggleKey}
                            forceOpen={!!query.trim()}
                            onNavigate={onNavigate}
                            t={t}
                            collapsed={collapsed}
                            pathname={location.pathname}
                        />
                        {!collapsed && visibleMenu.length === 0 ? <div className="asn-empty">No menu matches “{query}”</div> : null}
                    </nav>
                </div>

                <div className="asn-footer">
                    <Link to="/admin/support/tickets" className="asn-link asn-help" title="Support" onClick={() => onNavigate?.()}>
                        <span className="asn-icon">
                            <MenuIcon name="ticket" />
                        </span>
                        <span className="asn-text">Support</span>
                    </Link>
                </div>
            </aside>
        </div>
    );
}
