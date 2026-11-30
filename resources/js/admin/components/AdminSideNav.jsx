import React, { useEffect, useMemo, useState } from 'react';
import { Link, NavLink, useLocation } from 'react-router-dom';
import { useApp } from '../../context/AppContext';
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

function MenuList({ items, depth = 1, openKeys, toggleKey, forceOpen, onNavigate, t }) {
    return (
        <ul className="aiz-side-nav-list">
            {items.map((item) => {
                const key = `${depth}:${item.label}`;
                const hasChildren = Array.isArray(item.children) && item.children.length > 0;
                const open = forceOpen || openKeys.has(key);
                const label = t ? t(item.label) : item.label;

                return (
                    <li className={`aiz-side-nav-item${open ? ' mm-active' : ''}`} key={key}>
                        {hasChildren ? (
                            <>
                                <a
                                    href="#/"
                                    className={`aiz-side-nav-link${open ? ' level-2-active' : ''}`}
                                    aria-expanded={open ? 'true' : 'false'}
                                    onClick={(e) => {
                                        e.preventDefault();
                                        e.stopPropagation();
                                        toggleKey(key);
                                    }}
                                >
                                    {depth === 1 && (
                                        <div className="aiz-side-nav-icon">
                                            <MenuIcon name={item.icon} />
                                        </div>
                                    )}
                                    <span className="aiz-side-nav-text">{label}</span>
                                    <span className="aiz-side-nav-arrow" />
                                </a>
                                {(open || forceOpen) && (
                                    <ul className={`aiz-side-nav-list level-${depth + 1} mm-show`}>
                                        {item.children.map((child) => {
                                            const childKey = `${depth + 1}:${child.label}`;
                                            const childHasChildren = Array.isArray(child.children) && child.children.length > 0;
                                            const childOpen = forceOpen || openKeys.has(childKey);
                                            const childLabel = t ? t(child.label) : child.label;

                                            if (childHasChildren) {
                                                return (
                                                    <li className={`aiz-side-nav-item${childOpen ? ' mm-active' : ''}`} key={childKey}>
                                                        <a
                                                            href="#/"
                                                            className="aiz-side-nav-link"
                                                            aria-expanded={childOpen ? 'true' : 'false'}
                                                            onClick={(e) => {
                                                                e.preventDefault();
                                                                e.stopPropagation();
                                                                toggleKey(childKey);
                                                            }}
                                                        >
                                                            <span className="aiz-side-nav-text">{childLabel}</span>
                                                            <span className="aiz-side-nav-arrow" />
                                                        </a>
                                                        {(childOpen || forceOpen) && (
                                                            <ul className={`aiz-side-nav-list level-${depth + 2} mm-show`}>
                                                                {child.children.map((grand) => (
                                                                    <li className="aiz-side-nav-item" key={`${depth + 2}:${grand.label}`}>
                                                                        <NavLink
                                                                            to={grand.path}
                                                                            className={({ isActive }) => `aiz-side-nav-link${isActive ? ' active' : ''}`}
                                                                            onClick={() => onNavigate?.()}
                                                                        >
                                                                            <span className="aiz-side-nav-text">{t ? t(grand.label) : grand.label}</span>
                                                                        </NavLink>
                                                                    </li>
                                                                ))}
                                                            </ul>
                                                        )}
                                                    </li>
                                                );
                                            }

                                            const exactEnd = item.children.some(
                                                (sib) => sib.path && child.path && sib.path !== child.path && sib.path.startsWith(`${child.path}/`),
                                            );

                                            return (
                                                <li className="aiz-side-nav-item" key={childKey}>
                                                    <NavLink
                                                        to={child.path}
                                                        end={exactEnd}
                                                        className={({ isActive }) => `aiz-side-nav-link${isActive ? ' active' : ''}`}
                                                        onClick={() => onNavigate?.()}
                                                    >
                                                        <span className="aiz-side-nav-text">{childLabel}</span>
                                                    </NavLink>
                                                </li>
                                            );
                                        })}
                                    </ul>
                                )}
                            </>
                        ) : (
                            <NavLink
                                to={item.path}
                                end={item.path === '/admin'}
                                className={({ isActive }) => `aiz-side-nav-link${isActive ? ' active' : ''}`}
                                onClick={() => onNavigate?.()}
                            >
                                {depth === 1 && (
                                    <div className="aiz-side-nav-icon">
                                        <MenuIcon name={item.icon} />
                                    </div>
                                )}
                                <span className="aiz-side-nav-text">{label}</span>
                            </NavLink>
                        )}
                    </li>
                );
            })}
        </ul>
    );
}

export default function AdminSideNav({ logo, appName, onNavigate }) {
    const location = useLocation();
    const { t } = useApp();
    const [query, setQuery] = useState('');
    const [openKeys, setOpenKeys] = useState(() => new Set());

    const visibleMenu = useMemo(() => filterItems(adminMenu, query.trim(), t), [query, t]);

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

    const toggleKey = (key) => {
        setOpenKeys((prev) => {
            const next = new Set(prev);
            if (next.has(key)) next.delete(key);
            else next.add(key);
            return next;
        });
    };

    return (
        <div className="aiz-sidebar-wrap">
            <div className="aiz-sidebar left c-scrollbar">
                <div className="aiz-side-nav-logo-wrap">
                    <Link to="/admin" className="d-block" onClick={() => onNavigate?.()}>
                        {logo ? <img className="mw-100" src={logo} alt={appName || 'Admin'} /> : <span className="text-white fw-700 fs-18">{appName || 'Admin'}</span>}
                    </Link>
                </div>
                <div className="aiz-side-nav-wrap">
                    <div className="px-3 mb-3 position-relative">
                        <input
                            className="form-control bg-transparent rounded-2 form-control-sm text-white fs-14"
                            type="text"
                            placeholder="Search in menu"
                            value={query}
                            onChange={(e) => setQuery(e.target.value)}
                            id="menu-search"
                        />
                        <span className="absolute-top-right pr-3 mr-3" style={{ marginTop: 10 }}>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
                                <path
                                    d="M176.921-769.231l6.255-6.255a5.99,5.99,0,0,0,1.733.949,5.687,5.687,0,0,0,1.885.329,5.317,5.317,0,0,0,3.9-1.608,5.31,5.31,0,0,0,1.609-3.9,5.322,5.322,0,0,0-1.608-3.9,5.306,5.306,0,0,0-3.9-1.611,5.321,5.321,0,0,0-3.9,1.609,5.312,5.312,0,0,0-1.611,3.9,5.554,5.554,0,0,0,.35,1.946,6.043,6.043,0,0,0,.929,1.672l-6.255,6.255Zm9.874-5.82a4.51,4.51,0,0,1-3.317-1.352,4.51,4.51,0,0,1-1.352-3.317,4.51,4.51,0,0,1,1.352-3.317,4.51,4.51,0,0,1,3.317-1.352,4.51,4.51,0,0,1,3.317,1.352,4.51,4.51,0,0,1,1.352,3.317,4.51,4.51,0,0,1-1.352,3.317A4.51,4.51,0,0,1,186.8-775.051Z"
                                    transform="translate(-176.307 785.231)"
                                    fill="#4e5767"
                                />
                            </svg>
                        </span>
                    </div>
                    <MenuList
                        items={visibleMenu}
                        openKeys={openKeys}
                        toggleKey={toggleKey}
                        forceOpen={!!query.trim()}
                        onNavigate={onNavigate}
                        t={t}
                    />
                </div>
            </div>
        </div>
    );
}
