import React, { useEffect, useLayoutEffect, useMemo, useRef, useState } from 'react';
import { createPortal } from 'react-dom';

export function SetupDrawer({ open, title, children, onClose, wide = false, footer }) {
    if (!open) return null;
    return (
        <div className="staff-drawer-overlay" onClick={onClose} role="presentation">
            <aside
                className={`staff-drawer${wide ? ' is-wide' : ''}`}
                onClick={(e) => e.stopPropagation()}
                role="dialog"
                aria-modal="true"
            >
                <div className="staff-drawer-head">
                    <h3 className="mb-0">{title}</h3>
                    <button type="button" className="staff-drawer-close" onClick={onClose} aria-label="Close">
                        ×
                    </button>
                </div>
                <div className="staff-drawer-body">{children}</div>
                {footer}
            </aside>
        </div>
    );
}

export function Field({ label, required, children, hint, className = '' }) {
    return (
        <div className={`staff-field ${className}`.trim()}>
            {label ? (
                <label className="staff-label">
                    {label}
                    {required ? <span className="staff-req">*</span> : null}
                </label>
            ) : null}
            <div className="staff-control">{children}</div>
            {hint ? <div className="staff-hint">{hint}</div> : null}
        </div>
    );
}

function optionValueOf(o, getOptionValue) {
    if (getOptionValue) return String(getOptionValue(o) ?? '');
    if (o && typeof o === 'object') {
        if (Object.prototype.hasOwnProperty.call(o, 'value')) return String(o.value);
        if (Object.prototype.hasOwnProperty.call(o, 'id')) return String(o.id);
    }
    return String(o ?? '');
}

function optionLabelOf(o, getOptionLabel) {
    if (getOptionLabel) return String(getOptionLabel(o) ?? '');
    if (o && typeof o === 'object') {
        if (Object.prototype.hasOwnProperty.call(o, 'label')) return String(o.label);
        if (Object.prototype.hasOwnProperty.call(o, 'name')) return String(o.name);
    }
    return String(o ?? '');
}

/** Live-filter select: type to narrow options. Menu portals to body so parent overflow cannot clip it. */
export function SearchableSelect({
    value,
    onChange,
    options = [],
    placeholder = 'Select…',
    searchPlaceholder = 'Type to search…',
    getOptionValue,
    getOptionLabel,
    renderOption,
    renderValue,
    disabled = false,
    searchable = true,
}) {
    const [open, setOpen] = useState(false);
    const [query, setQuery] = useState('');
    const [menuStyle, setMenuStyle] = useState(null);
    const rootRef = useRef(null);
    const menuRef = useRef(null);
    const searchRef = useRef(null);

    const selected = useMemo(
        () => options.find((o) => optionValueOf(o, getOptionValue) === String(value ?? '')) || null,
        [options, value, getOptionValue]
    );

    const filtered = useMemo(() => {
        if (!searchable) return options;
        const q = query.trim().toLowerCase();
        if (!q) return options;
        return options.filter((o) => {
            const label = optionLabelOf(o, getOptionLabel).toLowerCase();
            const val = optionValueOf(o, getOptionValue).toLowerCase();
            return label.includes(q) || val.includes(q);
        });
    }, [options, query, getOptionLabel, getOptionValue, searchable]);

    const close = () => {
        setOpen(false);
        setQuery('');
    };

    const updateMenuPosition = () => {
        const trigger = rootRef.current;
        if (!trigger) return;
        const rect = trigger.getBoundingClientRect();
        const gap = 4;
        const estimatedHeight = Math.min(280, 48 + filtered.length * 40 + (searchable ? 40 : 0));
        const spaceBelow = window.innerHeight - rect.bottom - gap;
        const spaceAbove = rect.top - gap;
        const openUp = spaceBelow < estimatedHeight && spaceAbove > spaceBelow;
        const maxHeight = Math.max(120, Math.min(280, openUp ? spaceAbove : spaceBelow));
        const width = Math.max(rect.width, 160);
        const left = Math.min(Math.max(8, rect.left), window.innerWidth - width - 8);

        setMenuStyle({
            position: 'fixed',
            zIndex: 2100,
            left,
            width,
            maxHeight,
            ...(openUp
                ? { bottom: window.innerHeight - rect.top + gap, top: 'auto' }
                : { top: rect.bottom + gap, bottom: 'auto' }),
        });
    };

    useLayoutEffect(() => {
        if (!open) {
            setMenuStyle(null);
            return undefined;
        }
        updateMenuPosition();
        const onReposition = () => updateMenuPosition();
        window.addEventListener('resize', onReposition);
        window.addEventListener('scroll', onReposition, true);
        return () => {
            window.removeEventListener('resize', onReposition);
            window.removeEventListener('scroll', onReposition, true);
        };
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [open, filtered.length, searchable]);

    useEffect(() => {
        if (!open) return undefined;
        const onDoc = (e) => {
            const inTrigger = rootRef.current?.contains(e.target);
            const inMenu = menuRef.current?.contains(e.target);
            if (!inTrigger && !inMenu) close();
        };
        document.addEventListener('mousedown', onDoc);
        return () => document.removeEventListener('mousedown', onDoc);
    }, [open]);

    useEffect(() => {
        if (open && searchable) {
            setQuery('');
            const t = window.setTimeout(() => searchRef.current?.focus(), 0);
            return () => window.clearTimeout(t);
        }
        return undefined;
    }, [open, searchable]);

    const menu =
        open && menuStyle
            ? createPortal(
                  <div className="setup-combo-menu setup-combo-menu-portal" ref={menuRef} style={menuStyle}>
                      {searchable && (
                          <input
                              ref={searchRef}
                              type="text"
                              className="form-control form-control-sm setup-combo-search"
                              placeholder={searchPlaceholder}
                              value={query}
                              autoComplete="off"
                              autoCorrect="off"
                              autoCapitalize="off"
                              spellCheck={false}
                              onChange={(e) => setQuery(e.target.value)}
                              onKeyDown={(e) => {
                                  if (e.key === 'Escape') close();
                              }}
                          />
                      )}
                      <div className="setup-combo-list" style={{ maxHeight: searchable ? 'calc(100% - 42px)' : '100%' }}>
                          {filtered.length === 0 && <div className="setup-combo-empty">No matches</div>}
                          {filtered.map((o) => {
                              const val = optionValueOf(o, getOptionValue);
                              const active = String(value ?? '') === val;
                              return (
                                  <button
                                      type="button"
                                      key={val}
                                      className={`setup-combo-option${active ? ' is-active' : ''}`}
                                      onClick={() => {
                                          onChange(val, o);
                                          close();
                                      }}
                                  >
                                      {renderOption ? renderOption(o, active) : optionLabelOf(o, getOptionLabel)}
                                  </button>
                              );
                          })}
                      </div>
                  </div>,
                  document.body
              )
            : null;

    return (
        <div className={`setup-combo${disabled ? ' is-disabled' : ''}${open ? ' is-open' : ''}`} ref={rootRef}>
            <button
                type="button"
                className="setup-combo-trigger form-control text-left"
                disabled={disabled}
                onClick={() => {
                    if (disabled) return;
                    setQuery('');
                    setOpen((v) => !v);
                }}
            >
                <span className={`setup-combo-value${selected ? '' : ' text-muted'}`}>
                    {selected
                        ? renderValue
                            ? renderValue(selected)
                            : optionLabelOf(selected, getOptionLabel)
                        : placeholder}
                </span>
                <span className="setup-combo-caret" aria-hidden="true">
                    ▾
                </span>
            </button>
            {menu}
        </div>
    );
}

export function Toggle({ label, checked, onChange, hint, disabled, compact = false }) {
    const on = !!checked;
    return (
        <div className={compact ? 'ship-loc-status' : 'staff-field mb-2'}>
            <label className={`setup-toggle${disabled ? ' is-disabled' : ''}`}>
                <input
                    type="checkbox"
                    className="setup-toggle-input"
                    checked={on}
                    disabled={disabled}
                    onChange={(e) => onChange(e.target.checked)}
                />
                <span className="setup-toggle-track" aria-hidden="true" />
                {label ? <span className="setup-toggle-label">{label}</span> : null}
            </label>
            {hint && <div className="staff-hint">{hint}</div>}
        </div>
    );
}

export function Panel({ title, hint, action, children, className = '', flush = false }) {
    return (
        <div className={`sys-panel ${className}`.trim()}>
            {title ? (
                <div className="sys-panel-head d-flex justify-content-between align-items-start flex-wrap gap-2">
                    <div className="sys-panel-head-copy">
                        <h3 className="mb-0">{title}</h3>
                        {hint ? <p className="sys-panel-hint mb-0 mt-1">{hint}</p> : null}
                    </div>
                    {action ? <div className="sys-panel-head-action">{action}</div> : null}
                </div>
            ) : null}
            <div className={`sys-panel-body${flush ? ' is-flush' : ''}`}>{children}</div>
        </div>
    );
}

export function StatusBadge({ active, activeLabel = 'Active', inactiveLabel = 'Inactive' }) {
    const on = isActive(active);
    return (
        <span className={`staff-role-pill${on ? '' : ' text-muted'}`} style={on ? undefined : { background: 'rgba(0,0,0,0.06)' }}>
            {on ? activeLabel : inactiveLabel}
        </span>
    );
}

export function StatStrip({ items }) {
    return (
        <div className="row gutters-16 mb-4">
            {items.map(([label, value]) => (
                <div className="col-md-4 col-lg-3 mb-3" key={label}>
                    <div className="staff-stat">
                        <div className="staff-stat-label">{label}</div>
                        <div className="staff-stat-value">{value}</div>
                    </div>
                </div>
            ))}
        </div>
    );
}

export function ListPager({ meta, page, setPage }) {
    if (!meta || meta.last_page <= 1) return null;
    return (
        <div className="staff-pager">
            <button type="button" className="btn btn-light btn-sm" disabled={page <= 1} onClick={() => setPage((p) => p - 1)}>
                Previous
            </button>
            <span className="fs-13 text-muted">
                Page {meta.current_page} of {meta.last_page}
            </span>
            <button
                type="button"
                className="btn btn-light btn-sm"
                disabled={page >= meta.last_page}
                onClick={() => setPage((p) => p + 1)}
            >
                Next
            </button>
        </div>
    );
}

export function EmptyTableRow({ colSpan, message }) {
    return (
        <tr>
            <td colSpan={colSpan} className="text-center py-5 text-muted">
                {message}
            </td>
        </tr>
    );
}

export function setupCrumbs(...segments) {
    const crumbs = [{ label: 'Admin', to: '/admin' }, { label: 'Setup & configurations' }];
    segments.forEach((s) => {
        if (typeof s === 'string') crumbs.push({ label: s });
        else crumbs.push(s);
    });
    return crumbs;
}

export function isActive(value) {
    return value === true || value === 1 || value === '1';
}

export function togglePayload(key, checked) {
    return { [key]: checked ? 1 : 0 };
}

/** Parse list endpoints: accepts full API body `{ result, data, meta }` or a bare paginator. */
export function parseListResponse(payload) {
    if (payload == null) return { rows: [], meta: null, extraMeta: null, message: undefined };

    // Full axios body: { result, data: paginator|array }
    let root = payload;
    if (typeof payload === 'object' && Object.prototype.hasOwnProperty.call(payload, 'result')) {
        root = payload;
    } else if (typeof payload === 'object' && Array.isArray(payload.data) && payload.current_page != null) {
        // Bare Laravel paginator
        root = { data: payload };
    } else if (Array.isArray(payload)) {
        return { rows: payload, meta: null, extraMeta: null, message: undefined };
    } else {
        root = { data: payload, meta: payload?.meta, message: payload?.message };
    }

    const paginator = root.data;
    let rows = [];
    if (Array.isArray(paginator?.data)) rows = paginator.data;
    else if (Array.isArray(paginator)) rows = paginator;
    else if (Array.isArray(paginator?.data?.data)) rows = paginator.data.data; // rare double wrap
    else if (Array.isArray(root?.data?.data?.data)) rows = root.data.data.data;

    const meta =
        paginator && typeof paginator === 'object' && !Array.isArray(paginator)
            ? paginator
            : root.meta && typeof root.meta === 'object'
              ? root.meta
              : null;
    const extraMeta = root.meta ?? null;
    return { rows, meta, extraMeta, message: root.message };
}

export function drawerActions({ saving, onCancel, submitLabel = 'Save' }) {
    return (
        <div className="staff-drawer-actions">
            <button type="button" className="btn btn-light" disabled={saving} onClick={onCancel}>
                Cancel
            </button>
            <button type="submit" className="btn btn-primary px-4" disabled={saving}>
                {saving ? 'Saving…' : submitLabel}
            </button>
        </div>
    );
}

export const emptyLanguageForm = { name: '', code: '', app_lang_code: '' };
export const emptyCurrencyForm = { name: '', symbol: '', code: '', exchange_rate: '' };
export const emptyTaxForm = { name: '' };
export const emptyPickupForm = { name: '', address: '', phone: '', pick_up_status: 1, staff_id: '' };
export const emptyStateForm = { name: '', country_id: '' };
export const emptyCityForm = { name: '', cost: '', country_id: '', state_id: '' };
export const emptyAreaForm = { name: '', cost: '', city_id: '' };
export const emptyCarrierForm = {
    carrier_name: '',
    transit_time: '',
    logo: '',
    logo_url: '',
    free_shipping: false,
    billing_type: 'weight_based',
};