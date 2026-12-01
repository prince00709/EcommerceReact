import React, { useEffect, useMemo, useRef, useState } from 'react';
import { Link, NavLink, useNavigate } from 'react-router-dom';
import { spa } from '../../../api/client';
import { useApp } from '../../../context/AppContext';
import { useAuth } from '../../../context/AuthContext';
import { useCart } from '../../../context/CartContext';
import HeroSlider from './HeroSlider';

/** Unfilled = border only · Filled = border + solid interior color */
function Icon({ name, size = 20, filled = false }) {
    const s = Number(size) || 20;
    const sw = 1.75;
    const paint = filled ? 'currentColor' : 'none';
    const common = {
        width: s,
        height: s,
        viewBox: '0 0 24 24',
        fill: 'none',
        'aria-hidden': true,
        focusable: 'false',
    };

    if (name === 'search') {
        return (
            <svg {...common}>
                <circle
                    cx="10.8"
                    cy="10.8"
                    r="6.4"
                    fill={paint}
                    stroke="currentColor"
                    strokeWidth={sw}
                />
                <path d="M20.2 20.2 15.7 15.7" stroke="currentColor" strokeWidth={sw} strokeLinecap="round" />
            </svg>
        );
    }
    if (name === 'user') {
        return (
            <svg {...common}>
                <circle cx="12" cy="8" r="3.55" fill={paint} stroke="currentColor" strokeWidth={sw} />
                <path
                    d="M5.2 19.35c1.5-2.85 3.75-4.25 6.8-4.25s5.3 1.4 6.8 4.25"
                    fill={paint}
                    stroke="currentColor"
                    strokeWidth={sw}
                    strokeLinecap="round"
                    strokeLinejoin="round"
                />
            </svg>
        );
    }
    if (name === 'heart') {
        return (
            <svg {...common}>
                <path
                    d="M12.01 20.4S4.5 15.2 4.5 9.85A3.95 3.95 0 0 1 12 7.35a3.95 3.95 0 0 1 7.5 2.5c0 5.35-7.49 10.55-7.49 10.55Z"
                    fill={paint}
                    stroke="currentColor"
                    strokeWidth={sw}
                    strokeLinejoin="round"
                />
            </svg>
        );
    }
    if (name === 'bag') {
        return (
            <svg {...common}>
                <path
                    d="M7.05 8.5h9.9l.8 10.35a1.45 1.45 0 0 1-1.45 1.65H7.7a1.45 1.45 0 0 1-1.45-1.65L7.05 8.5Z"
                    fill={paint}
                    stroke="currentColor"
                    strokeWidth={sw}
                    strokeLinejoin="round"
                />
                <path
                    d="M9.35 8.5a2.65 2.65 0 0 1 5.3 0"
                    fill="none"
                    stroke="currentColor"
                    strokeWidth={sw}
                    strokeLinecap="round"
                />
            </svg>
        );
    }
    if (name === 'menu') {
        return (
            <svg {...common}>
                <path d="M4.4 7h15.2M4.4 12h15.2M4.4 17h15.2" stroke="currentColor" strokeWidth={sw} strokeLinecap="round" />
            </svg>
        );
    }
    if (name === 'logout') {
        return (
            <svg {...common}>
                <path
                    d="M10 5H7.2A2.2 2.2 0 0 0 5 7.2v9.6A2.2 2.2 0 0 0 7.2 19H10"
                    fill={paint}
                    stroke="currentColor"
                    strokeWidth={sw}
                    strokeLinecap="round"
                    strokeLinejoin="round"
                />
                <path
                    d="m14 8.2 4.2 3.8L14 15.8M9.4 12H18"
                    fill="none"
                    stroke="currentColor"
                    strokeWidth={sw}
                    strokeLinecap="round"
                    strokeLinejoin="round"
                />
            </svg>
        );
    }
    return null;
}

function utilSizePx(utilities) {
    const n = Number(utilities?.icon_size);
    return Number.isFinite(n) ? Math.min(40, Math.max(14, n)) : 20;
}

function utilFontPx(size) {
    return Math.max(11, Math.round(size * 0.58));
}

function authDisplayMode(utilities, textLayout) {
    const raw = utilities?.auth_display;
    if (raw === 'text' || raw === 'icon' || raw === 'both') return raw;
    return textLayout ? 'text' : 'icon';
}

function utilTone(utilities, key, fallback) {
    if ((utilities?.color_mode || 'mono') !== 'colorful') {
        return null;
    }
    const map = {
        search: utilities.search_color || '#ffffff',
        account: utilities.account_color || '#93c5fd',
        wishlist: utilities.wishlist_color || '#fb7185',
        cart: utilities.cart_color || '#6ee7b7',
        logout: utilities.logout_color || utilities.account_color || '#93c5fd',
    };
    return map[key] || utilities?.icon_color || fallback || null;
}

function utilBtnStyle(utilities, key) {
    const tone = utilTone(utilities, key);
    if (!tone) return undefined;
    return {
        color: tone,
        '--hh-icon': tone,
        '--hh-icon-hover': tone,
        '--hh-util-tint': `${tone}22`,
    };
}

function AnnouncementBar({ design, onDismiss }) {
    const ann = design?.announcement || {};
    const messages = (ann.messages || []).filter((m) => m && m.enabled !== false && m.text);
    const [i, setI] = useState(0);
    const [hidden, setHidden] = useState(false);
    const isMarquee = (ann.style || 'static') === 'marquee';

    useEffect(() => {
        if (isMarquee || !ann.autoplay || messages.length < 2) return undefined;
        const t = window.setInterval(() => setI((x) => (x + 1) % messages.length), Math.max(2000, ann.interval || 4500));
        return () => window.clearInterval(t);
    }, [ann.autoplay, ann.interval, messages.length, isMarquee]);

    if (hidden || !ann.enabled || !messages.length) return null;
    const msg = messages[i] || messages[0];
    const marqueeText = messages.map((m) => m.text).join('   ·   ');

    return (
        <div
            className={`lux-announcement${isMarquee ? ' is-marquee' : ''}`}
            style={{
                background: ann.bg || '#111',
                color: ann.text || '#fff',
                fontSize: `${ann.font_size || 12}px`,
                fontWeight: ann.font_weight || 500,
                textAlign: ann.align || 'center',
            }}
        >
            {isMarquee ? (
                <div className="lux-announcement-marquee" aria-hidden="true">
                    <div className="lux-announcement-track">
                        <span>{marqueeText}</span>
                        <span>{marqueeText}</span>
                    </div>
                </div>
            ) : (
                <div className="lux-announcement-inner">
                    {msg.url ? (
                        <Link to={msg.url} className="lux-announcement-link">
                            {msg.text}
                        </Link>
                    ) : (
                        <span>{msg.text}</span>
                    )}
                </div>
            )}
            {ann.dismissible !== false ? (
                <button
                    type="button"
                    className="lux-announcement-close"
                    aria-label="Dismiss"
                    onClick={() => {
                        setHidden(true);
                        onDismiss?.();
                    }}
                >
                    ×
                </button>
            ) : null}
        </div>
    );
}

function SearchField({ design, compact = false }) {
    const navigate = useNavigate();
    const [q, setQ] = useState('');
    const search = design?.search || {};
    const u = design?.utilities || {};
    const size = utilSizePx(u);
    const filled = u.icon_style === 'filled';
    const searchStyle = utilBtnStyle(u, 'search');
    const onSubmit = (e) => {
        e.preventDefault();
        navigate(`/search?keyword=${encodeURIComponent(q)}`);
    };
    if (search.enabled === false) return null;
    if (search.mode === 'icon' || compact) {
        return (
            <Link
                to="/search"
                className={`lux-util-btn is-search is-${u.style || 'soft'}`}
                aria-label="Search"
                style={searchStyle}
            >
                <Icon name="search" size={size} filled={filled} />
            </Link>
        );
    }
    return (
        <form className="lux-search" onSubmit={onSubmit} style={{ maxWidth: search.width || 420 }}>
            <input
                value={q}
                onChange={(e) => setQ(e.target.value)}
                placeholder={search.placeholder || 'Search products…'}
                style={{ background: search.bg, borderColor: search.border }}
            />
            <button type="submit" aria-label="Search" style={searchStyle || undefined}>
                <Icon name="search" size={size} filled={filled} />
            </button>
        </form>
    );
}

function AuthControl({ to, onClick, label, icon, showIcon, showText, size, filled, styleKey, utilStyle, className = '' }) {
    const content = (
        <>
            {showIcon ? <Icon name={icon} size={size} filled={filled} /> : null}
            {showText ? <span className="lux-util-label">{label}</span> : null}
        </>
    );
    const mixed = showIcon && showText;
    const linkClass = mixed
        ? `lux-util-link lux-util-account is-mixed ${className}`.trim()
        : showText
          ? `lux-util-link lux-util-account ${className}`.trim()
          : `lux-util-btn is-account is-${styleKey} ${className}`.trim();
    const btnStyle = showText && !mixed ? undefined : utilStyle;

    if (onClick) {
        return (
            <button type="button" className={linkClass} onClick={onClick} aria-label={label} style={btnStyle}>
                {content}
            </button>
        );
    }
    return (
        <Link to={to} className={linkClass} aria-label={label} style={btnStyle}>
            {content}
        </Link>
    );
}

function useViewportDevice(preview, previewDevice = 'desktop') {
    const [viewport, setViewport] = useState('desktop');
    useEffect(() => {
        if (preview) return undefined;
        const mqTablet = window.matchMedia('(max-width: 991px)');
        const mqMobile = window.matchMedia('(max-width: 575px)');
        const sync = () => {
            if (mqMobile.matches) setViewport('mobile');
            else if (mqTablet.matches) setViewport('tablet');
            else setViewport('desktop');
        };
        sync();
        mqTablet.addEventListener('change', sync);
        mqMobile.addEventListener('change', sync);
        return () => {
            mqTablet.removeEventListener('change', sync);
            mqMobile.removeEventListener('change', sync);
        };
    }, [preview]);
    if (preview) return previewDevice || 'desktop';
    return viewport;
}

function deviceUtilFlags(design, device) {
    const u = design?.utilities || {};
    const r = design?.responsive || {};
    const base = {
        search: u.search !== false,
        account: u.account !== false,
        wishlist: u.wishlist !== false,
        cart: u.cart !== false,
        language: !!u.language,
        currency: !!u.currency,
        auth_text: true,
    };
    const key = device === 'tablet' || device === 'mobile' || device === 'desktop' ? device : 'desktop';
    const map = r[key] && typeof r[key] === 'object' ? r[key] : null;
    if (!map) {
        if (key === 'desktop') return base;
        return {
            ...base,
            auth_text: false,
        };
    }
    const pick = (name, fallback) => (Object.prototype.hasOwnProperty.call(map, name) ? !!map[name] : fallback);
    return {
        search: base.search && pick('search', true),
        account: base.account && pick('account', true),
        wishlist: base.wishlist && pick('wishlist', true),
        cart: base.cart && pick('cart', true),
        language: base.language && pick('language', key === 'desktop'),
        currency: base.currency && pick('currency', key === 'desktop'),
        auth_text: pick('auth_text', key === 'desktop'),
    };
}

function UtilSwitcher({ value, options, onChange, ariaLabel, kind = 'lang' }) {
    const [open, setOpen] = useState(false);
    const rootRef = useRef(null);
    const current = options.find((o) => o.value === value) || options[0];

    useEffect(() => {
        if (!open) return undefined;
        const onDoc = (e) => {
            if (rootRef.current && !rootRef.current.contains(e.target)) setOpen(false);
        };
        const onKey = (e) => {
            if (e.key === 'Escape') setOpen(false);
        };
        document.addEventListener('mousedown', onDoc);
        document.addEventListener('keydown', onKey);
        return () => {
            document.removeEventListener('mousedown', onDoc);
            document.removeEventListener('keydown', onKey);
        };
    }, [open]);

    if (!options.length || !current) return null;

    return (
        <div className={`lux-lc is-${kind}${open ? ' is-open' : ''}`} ref={rootRef}>
            <button
                type="button"
                className="lux-lc-trigger"
                aria-label={ariaLabel}
                aria-haspopup="listbox"
                aria-expanded={open}
                onClick={() => setOpen((v) => !v)}
            >
                <span className="lux-lc-code">{current.short || current.label}</span>
                <svg className="lux-lc-caret" width="10" height="10" viewBox="0 0 10 10" aria-hidden="true">
                    <path d="M2 3.5L5 6.5L8 3.5" fill="none" stroke="currentColor" strokeWidth="1.4" strokeLinecap="round" />
                </svg>
            </button>
            {open ? (
                <ul className="lux-lc-menu" role="listbox" aria-label={ariaLabel}>
                    {options.map((opt) => (
                        <li key={opt.value}>
                            <button
                                type="button"
                                role="option"
                                aria-selected={opt.value === current.value}
                                className={`lux-lc-option${opt.value === current.value ? ' is-active' : ''}`}
                                onClick={() => {
                                    onChange(opt.value);
                                    setOpen(false);
                                }}
                            >
                                <span className="lux-lc-option-code">{opt.short || opt.label}</span>
                                {opt.meta ? <span className="lux-lc-option-meta">{opt.meta}</span> : null}
                            </button>
                        </li>
                    ))}
                </ul>
            ) : null}
        </div>
    );
}

function UtilityActions({ design, compactMobile = false, device = 'desktop' }) {
    const { user, logout, isAuthenticated } = useAuth();
    const { items } = useCart();
    const { languages = [], currencies = [], locale, setLocale, settings } = useApp();
    const navigate = useNavigate();
    const u = design?.utilities || {};
    const flags = deviceUtilFlags(design, device);
    const compact = device === 'tablet' || device === 'mobile' || compactMobile;
    const size = utilSizePx(u);
    const font = utilFontPx(size);
    const filled = u.icon_style === 'filled';
    const style = u.style || 'soft';
    const colorful = u.color_mode === 'colorful';
    const cartTone = utilTone(u, 'cart');
    const textLayout = !compact && (style === 'text' || u.layout === 'text');
    const authMode = flags.auth_text ? authDisplayMode(u, textLayout) : 'icon';
    const showAuthIcon = authMode === 'icon' || authMode === 'both';
    const showAuthText = authMode === 'text' || authMode === 'both';
    const defaultCurrencyId = String(settings?.system_default_currency || currencies[0]?.id || '');
    const [currencyId, setCurrencyId] = useState(defaultCurrencyId);

    useEffect(() => {
        if (defaultCurrencyId) setCurrencyId(defaultCurrencyId);
    }, [defaultCurrencyId]);

    const languageOptions = useMemo(
        () =>
            (languages || []).map((l) => ({
                value: l.code,
                label: (l.code || '').toUpperCase(),
                short: (l.code || '').toUpperCase(),
                meta: l.name || '',
            })),
        [languages]
    );
    const currencyOptions = useMemo(
        () =>
            (currencies || []).map((c) => ({
                value: String(c.id),
                label: c.code || c.symbol || c.name,
                short: c.code || c.symbol || c.name,
                meta: c.symbol && c.code ? c.symbol : c.name || '',
            })),
        [currencies]
    );

    const showSearch = flags.search;
    const showAccount = flags.account;
    const showWishlist = flags.wishlist;
    const showCart = flags.cart;
    const showLanguage = flags.language && languageOptions.length > 0;
    const showCurrency = flags.currency && currencyOptions.length > 0;

    if (!showSearch && !showAccount && !showWishlist && !showCart && !showLanguage && !showCurrency) return null;

    const onCurrencyChange = async (id) => {
        setCurrencyId(id);
        try {
            await spa.setCurrency(Number(id));
        } catch {
            /* preview / offline — keep UI selection */
        }
    };

    return (
        <div
            className={`lux-utils is-${style}${colorful ? ' is-colorful' : ''}${textLayout ? ' is-text-layout' : ''}${
                compact ? ' is-compact-mobile' : ''
            } is-device-${device}`}
            style={{
                gap: compact ? 6 : u.spacing || 8,
                '--hh-icon': u.icon_color || 'currentColor',
                '--hh-icon-hover': u.icon_hover || '#8B7355',
                '--hh-util-size': `${size}px`,
                '--hh-util-font': `${font}px`,
            }}
        >
            {showSearch ? (
                <SearchField
                    design={design}
                    compact={
                        design?.search?.mode === 'icon' ||
                        (compact && design?.responsive?.hide_search_field_mobile !== false)
                    }
                />
            ) : null}
            {showLanguage ? (
                <UtilSwitcher
                    kind="lang"
                    ariaLabel="Language"
                    value={locale || languageOptions[0]?.value}
                    options={languageOptions}
                    onChange={(code) => setLocale(code).catch(() => {})}
                />
            ) : null}
            {showCurrency ? (
                <UtilSwitcher
                    kind="currency"
                    ariaLabel="Currency"
                    value={currencyId || currencyOptions[0]?.value}
                    options={currencyOptions}
                    onChange={onCurrencyChange}
                />
            ) : null}
            {showWishlist ? (
                <Link
                    to="/wishlists"
                    className={`lux-util-btn is-wishlist is-${style === 'text' ? 'soft' : style}`}
                    aria-label="Wishlist"
                    style={utilBtnStyle(u, 'wishlist')}
                >
                    <Icon name="heart" size={size} filled={filled} />
                </Link>
            ) : null}
            {showCart ? (
                <Link
                    to="/cart"
                    className={`lux-util-btn is-cart is-${textLayout || compact ? 'minimal' : style}${
                        textLayout ? ' is-text-cart' : ''
                    }`}
                    aria-label="Cart"
                    style={utilBtnStyle(u, 'cart')}
                >
                    <Icon name="bag" size={size} filled={filled} />
                    {textLayout ? (
                        <span className="lux-util-count">({items?.length || 0})</span>
                    ) : (
                        <span
                            className="lux-util-badge"
                            style={{
                                background:
                                    colorful && cartTone && (!u.badge_bg || u.badge_bg === '#111111' || u.badge_bg === '#111')
                                        ? cartTone
                                        : u.badge_bg || '#111',
                                color: u.badge_text || '#fff',
                            }}
                        >
                            {items?.length || 0}
                        </span>
                    )}
                </Link>
            ) : null}
            {showAccount ? (
                isAuthenticated ? (
                    <>
                        <AuthControl
                            to="/dashboard"
                            label={user?.name || 'Account'}
                            icon="user"
                            showIcon={showAuthIcon}
                            showText={showAuthText}
                            size={size}
                            filled={filled}
                            styleKey={style}
                            utilStyle={utilBtnStyle(u, 'account')}
                        />
                        <AuthControl
                            onClick={() => logout().then(() => navigate('/'))}
                            label="Logout"
                            icon="logout"
                            showIcon={showAuthIcon}
                            showText={showAuthText}
                            size={size}
                            filled={filled}
                            styleKey={style}
                            utilStyle={utilBtnStyle(u, 'logout')}
                        />
                    </>
                ) : (
                    <>
                        <AuthControl
                            to="/users/login"
                            label="Sign in"
                            icon="user"
                            showIcon={showAuthIcon}
                            showText={showAuthText}
                            size={size}
                            filled={filled}
                            styleKey={style}
                            utilStyle={utilBtnStyle(u, 'account')}
                        />
                        {showAuthText && !compact ? (
                            <AuthControl
                                to="/users/registration"
                                label="Create account"
                                icon="user"
                                showIcon={false}
                                showText
                                size={size}
                                filled={filled}
                                styleKey={style}
                                utilStyle={utilBtnStyle(u, 'account')}
                            />
                        ) : null}
                    </>
                )
            ) : null}
        </div>
    );
}

function Logo({ data, design, transparent = false }) {
    const { settings } = useApp();
    const brand = design?.brand || {};
    const url =
        (transparent && data?.header_logo_transparent_url) ||
        data?.header_logo_url ||
        data?.logo ||
        settings?.logo;
    const name = brand.text || data?.website_name || settings?.app_name || 'Store';
    const width = brand.width || 140;

    return (
        <Link to={brand.link || '/'} className="lux-logo" style={{ textAlign: brand.align || 'left' }}>
            {url && !brand.text_mode ? (
                <img src={url} alt={name} style={{ maxWidth: width, maxHeight: brand.height || 44 }} />
            ) : (
                <span className="lux-logo-text">{name}</span>
            )}
        </Link>
    );
}

function NavMenu({ design, categories = [], mega = false, promoImageUrl = null }) {
    const nav = design?.nav || {};
    const items = (nav.items || []).filter((i) => i && i.enabled !== false);
    const [open, setOpen] = useState(null);
    const openMode = nav.open_mode || 'hover';

    const megaEnabled = mega && design?.mega?.enabled !== false;
    const catMega = megaEnabled && (categories || []).length > 0;
    const promoOn = design?.mega?.promo?.enabled !== false;

    return (
        <nav
            className={`lux-nav${megaEnabled ? ' has-mega' : ''}`}
            style={{
                fontSize: `${nav.font_size || 12}px`,
                fontWeight: nav.font_weight || 600,
                letterSpacing: nav.letter_spacing || '0.08em',
                textTransform: nav.text_transform || 'uppercase',
                justifyContent: nav.align === 'center' ? 'center' : nav.align === 'right' ? 'flex-end' : 'flex-start',
                color: nav.color || 'inherit',
            }}
        >
            {items.map((item) => (
                <div
                    key={item.id}
                    className="lux-nav-item"
                    onMouseEnter={() => openMode === 'hover' && setOpen(item.id)}
                    onMouseLeave={() => openMode === 'hover' && setOpen(null)}
                >
                    <NavLink
                        to={item.url || '/'}
                        className="lux-nav-link"
                        onClick={() => openMode === 'click' && setOpen((v) => (v === item.id ? null : item.id))}
                    >
                        {item.label}
                    </NavLink>
                    {open === item.id && item.children?.length ? (
                        <div className="lux-nav-drop">
                            {item.children
                                .filter((c) => c.enabled !== false)
                                .map((c) => (
                                    <Link key={c.id} to={c.url || '/'} className="lux-nav-drop-link">
                                        {c.label}
                                    </Link>
                                ))}
                        </div>
                    ) : null}
                </div>
            ))}
            {catMega
                ? categories.slice(0, Number(design?.mega?.columns) > 0 ? Number(design.mega.columns) + 2 : 6).map((cat) => {
                      const kids = cat.children || [];
                      const showPanel = kids.length > 0 || promoOn;
                      return (
                          <div
                              key={`cat-${cat.id}`}
                              className="lux-nav-item"
                              onMouseEnter={() => openMode !== 'click' && setOpen(`cat-${cat.id}`)}
                              onMouseLeave={() => openMode !== 'click' && setOpen(null)}
                          >
                              <NavLink
                                  to={`/category/${cat.slug}`}
                                  className="lux-nav-link"
                                  onClick={(e) => {
                                      if (openMode === 'click' && showPanel) {
                                          e.preventDefault();
                                          setOpen((v) => (v === `cat-${cat.id}` ? null : `cat-${cat.id}`));
                                      }
                                  }}
                              >
                                  {cat.name}
                              </NavLink>
                              {open === `cat-${cat.id}` && showPanel ? (
                                  <div className="lux-mega is-mega">
                                      <div className="lux-mega-cols">
                                          {kids.length ? (
                                              kids.map((child) => (
                                                  <div key={child.id} className="lux-mega-col">
                                                      <Link to={`/category/${child.slug}`} className="lux-mega-title">
                                                          {child.name}
                                                      </Link>
                                                      {(child.children || []).slice(0, 8).map((g) => (
                                                          <Link key={g.id} to={`/category/${g.slug}`} className="lux-mega-link">
                                                              {g.name}
                                                          </Link>
                                                      ))}
                                                  </div>
                                              ))
                                          ) : (
                                              <div className="lux-mega-col">
                                                  <Link to={`/category/${cat.slug}`} className="lux-mega-title">
                                                      {cat.name}
                                                  </Link>
                                                  <Link to={`/category/${cat.slug}`} className="lux-mega-link">
                                                      Shop all
                                                  </Link>
                                              </div>
                                          )}
                                      </div>
                                      {promoOn ? (
                                          <Link to={design?.mega?.promo?.url || '/search'} className="lux-mega-promo">
                                              {promoImageUrl ? (
                                                  <img src={promoImageUrl} alt="" />
                                              ) : (
                                                  <div className="lux-mega-promo-fallback" />
                                              )}
                                              <div>
                                                  <strong>{design?.mega?.promo?.title || 'Featured'}</strong>
                                                  <span>{design?.mega?.promo?.text || ''}</span>
                                                  <em>{design?.mega?.promo?.cta || 'Shop'}</em>
                                              </div>
                                          </Link>
                                      ) : null}
                                  </div>
                              ) : null}
                          </div>
                      );
                  })
                : null}
        </nav>
    );
}

function catImage(cat, prefer = 'banner') {
    if (prefer === 'banner') return cat?.banner || cat?.icon || null;
    return cat?.icon || cat?.banner || null;
}

function CatThumb({ cat, size = 36, prefer = 'icon' }) {
    const src = catImage(cat, prefer);
    if (src) {
        return <img src={src} alt="" width={size} height={size} className="lux-cat-thumb-img" />;
    }
    const letter = String(cat?.name || '?').trim().charAt(0).toUpperCase();
    return (
        <span className="lux-cat-thumb-fallback" style={{ width: size, height: size }}>
            {letter}
        </span>
    );
}

function MegaThumb({ cat, size = 44, className = '' }) {
    const src = catImage(cat, 'banner');
    if (src) {
        return (
            <span className={`lux-mega-thumb ${className}`.trim()} style={{ width: size, height: size }}>
                <img src={src} alt="" />
            </span>
        );
    }
    return (
        <span className={`lux-mega-thumb is-fallback ${className}`.trim()} style={{ width: size, height: size }}>
            {String(cat?.name || '?').trim().charAt(0).toUpperCase()}
        </span>
    );
}

function AllCategoriesMega({ categories = [], open, onClose, design, promoImageUrl = null }) {
    if (!open || !categories.length) return null;
    const mega = design?.mega || {};
    const cols = Math.min(5, Math.max(3, Number(mega.columns) || 4));
    const showImages = mega.show_images !== false;
    const showSubs = mega.show_subs !== false;
    const showAccentLine =
        design?.general?.accent_line != null ? !!design.general.accent_line : !!design?.general?.border;
    const accentColor = design?.general?.accent_line_color || design?.colors?.accent || '#C9A227';
    const promoOn = mega.promo?.enabled === true;
    const promoImage = promoImageUrl || null;

    return (
        <div
            className={`lux-mega-panel${showAccentLine ? ' has-accent-line' : ' no-accent-line'}${
                promoOn ? ' has-promo' : ''
            }`}
            style={{
                '--hh-mega-cols': cols,
                '--hh-border-color': accentColor,
            }}
            onMouseLeave={onClose}
        >
            <div className="lux-mega-panel-inner">
                <div className="lux-mega-columns">
                    {categories.map((cat) => {
                        const kids = showSubs ? cat.children || [] : [];
                        return (
                            <div key={cat.id} className="lux-mega-block">
                                <Link
                                    to={`/category/${cat.slug}`}
                                    className="lux-mega-block-head"
                                    onClick={onClose}
                                >
                                    {showImages ? <MegaThumb cat={cat} size={48} /> : null}
                                    <span className="lux-mega-block-title">{cat.name}</span>
                                </Link>
                                {kids.length ? (
                                    <ul className="lux-mega-block-list">
                                        {kids.map((child) => (
                                            <li key={child.id}>
                                                <Link
                                                    to={`/category/${child.slug}`}
                                                    className="lux-mega-block-link"
                                                    onClick={onClose}
                                                >
                                                    {showImages ? <MegaThumb cat={child} size={28} /> : null}
                                                    <span>{child.name}</span>
                                                </Link>
                                            </li>
                                        ))}
                                    </ul>
                                ) : null}
                            </div>
                        );
                    })}
                </div>
                {promoOn ? (
                    <Link
                        to={mega.promo?.url || '/search'}
                        className="lux-mega-promo-panel"
                        onClick={onClose}
                        style={
                            promoImage
                                ? { backgroundImage: `url(${promoImage})` }
                                : undefined
                        }
                    >
                        <span className="lux-mega-promo-shade" />
                        <span className="lux-mega-promo-copy">
                            <strong>{mega.promo?.title || 'New Season'}</strong>
                            {mega.promo?.text ? <span>{mega.promo.text}</span> : null}
                            <em>{mega.promo?.cta || 'Shop now'}</em>
                        </span>
                    </Link>
                ) : null}
            </div>
        </div>
    );
}

function MobileDrawer({ open, onClose, design, categories = [] }) {
    if (!open) return null;
    const items = (design?.nav?.items || []).filter((i) => i && i.enabled !== false);
    return (
        <div className="lux-drawer">
            <div className="lux-drawer-backdrop" onClick={onClose} />
            <aside className="lux-drawer-panel">
                <div className="lux-drawer-head">
                    <strong>Menu</strong>
                    <button type="button" onClick={onClose} aria-label="Close">
                        ×
                    </button>
                </div>
                <div className="lux-drawer-body">
                    {items.map((item) => (
                        <Link key={item.id} to={item.url || '/'} className="lux-drawer-link" onClick={onClose}>
                            {item.label}
                        </Link>
                    ))}
                    <div className="lux-drawer-section">Categories</div>
                    {(categories || []).map((cat) => (
                        <div key={cat.id} className="lux-drawer-cat">
                            <Link to={`/category/${cat.slug}`} className="lux-drawer-link is-cat" onClick={onClose}>
                                <CatThumb cat={cat} size={28} />
                                <span>{cat.name}</span>
                            </Link>
                            {(cat.children || []).slice(0, 6).map((child) => (
                                <Link
                                    key={child.id}
                                    to={`/category/${child.slug}`}
                                    className="lux-drawer-link is-sub"
                                    onClick={onClose}
                                >
                                    {child.name}
                                </Link>
                            ))}
                        </div>
                    ))}
                </div>
            </aside>
        </div>
    );
}

function useHeaderChrome(data, { preview = false, previewDevice = 'desktop' } = {}) {
    const design = data?.design || {};
    const [drawer, setDrawer] = useState(false);
    const device = useViewportDevice(preview, previewDevice);
    const utilSize = utilSizePx(design.utilities);
    const utilFont = utilFontPx(utilSize);
    const cssVars = {
        '--hh-bg': design.general?.bg || '#fff',
        '--hh-text': design.general?.text || '#111',
        '--hh-accent': design.colors?.accent || '#8B7355',
        '--hh-nav': design.nav?.color || design.general?.text || '#111',
        '--hh-nav-hover': design.nav?.hover || '#8B7355',
        '--hh-heading-font': design.typography?.heading_font || '"Cormorant Garamond", Georgia, serif',
        '--hh-body-font': design.typography?.body_font || '"Public Sans", system-ui, sans-serif',
        '--hh-nav-font': design.typography?.nav_font || '"Public Sans", system-ui, sans-serif',
        '--hh-hero-title': `${design.typography?.hero_heading_size || 64}px`,
        '--hh-hero-title-m': `${design.typography?.hero_heading_size_mobile || 36}px`,
        '--hh-max': `${design.general?.max_width || 1360}px`,
        '--hh-z': design.general?.z_index || 1040,
        '--hh-util-size': `${utilSize}px`,
        '--hh-util-font': `${utilFont}px`,
        '--hh-util-btn': `${Math.max(32, utilSize + 16)}px`,
    };
    return { design, drawer, setDrawer, cssVars, preview, device };
}

function Shell({
    data,
    design,
    cssVars,
    children,
    transparent,
    sticky,
    className = '',
    preview,
    previewDevice = 'desktop',
    showAnnouncement = true,
    footer = null,
    onMouseLeave,
}) {
    // Prefer explicit accent_line; fall back to border for older saves
    const showAccentLine = design.general?.accent_line != null ? !!design.general.accent_line : !!design.general?.border;
    const borderColor =
        design.general?.accent_line_color ||
        design.general?.border_color ||
        design.colors?.accent ||
        'rgba(201, 162, 39, 0.85)';
    return (
        <div
            className={`lux-header-root is-${design.preset || 'classic'}${preview ? ' is-preview' : ''}${transparent ? ' is-transparent' : ''} is-device-${previewDevice} ${className}`}
            style={{
                ...cssVars,
                ...(showAccentLine ? { '--hh-border-color': borderColor } : {}),
            }}
            onMouseLeave={onMouseLeave}
        >
            {showAnnouncement && design.sections?.announcement !== false && design.announcement?.enabled ? (
                <AnnouncementBar design={design} />
            ) : null}
            <div
                className={`lux-header-bar${sticky ? ' is-sticky' : ''}${design.general?.border ? ' has-border' : ''}${
                    showAccentLine ? ' has-accent-line' : ''
                }${design.general?.shadow ? ' has-shadow' : ''}`}
                style={{
                    background: transparent ? 'transparent' : design.general?.bg || '#fff',
                    color: transparent ? '#fff' : design.general?.text || '#111',
                    minHeight: design.general?.height || 72,
                    zIndex: design.general?.z_index || 1040,
                }}
            >
                <div className="lux-header-inner">{children}</div>
            </div>
            {footer}
        </div>
    );
}

function ClassicHeader({ data, preview, previewDevice }) {
    const { design, drawer, setDrawer, cssVars, preview: isPreview, device } = useHeaderChrome(data, { preview, previewDevice });
    const sticky = design.general?.sticky !== false;
    const utilStyle = design.utilities?.style || 'soft';

    return (
        <>
            <Shell data={data} design={design} cssVars={cssVars} sticky={sticky} preview={isPreview} previewDevice={previewDevice}>
                <div className="lux-header-row is-classic-top">
                    <button type="button" className={`lux-util-btn is-${utilStyle} d-lg-none`} onClick={() => setDrawer(true)} aria-label="Menu">
                        <Icon name="menu" size={utilSizePx(design.utilities)} />
                    </button>
                    <Logo data={data} design={design} />
                    <div className="lux-header-grow">
                        <SearchField design={design} />
                    </div>
                    <UtilityActions
                        device={device}
                        design={{ ...design, search: { ...design.search, mode: 'icon' }, utilities: { ...design.utilities, search: false } }}
                    />
                </div>
                {design.nav?.enabled !== false && design.sections?.nav !== false ? (
                    <div className="lux-header-row is-classic-nav d-none d-lg-flex">
                        <NavMenu design={design} categories={data?.categories || []} />
                    </div>
                ) : null}
            </Shell>
            <MobileDrawer open={drawer} onClose={() => setDrawer(false)} design={design} categories={data?.categories} />
        </>
    );
}

function EditorialHeroHeader({ data, preview, previewDevice }) {
    const { design, drawer, setDrawer, cssVars, preview: isPreview, device } = useHeaderChrome(data, { preview, previewDevice });
    const [catsOpen, setCatsOpen] = useState(false);
    const utilStyle = design.utilities?.style || 'text';
    const navItems = (design.nav?.items || []).filter((i) => i && i.enabled !== false);
    const desktop = design.desktop || {};
    const mega = design.mega || {};
    const navEnabled =
        desktop.show_nav !== false && design.nav?.enabled !== false && design.sections?.nav !== false;
    const showCategories = desktop.show_categories !== false && mega.enabled !== false;
    const showNavLinks = mega.show_nav_links !== false && desktop.show_nav !== false;
    const showLogo = desktop.show_logo !== false;
    const showUtilities = desktop.show_utilities !== false && design.sections?.utilities !== false;
    const catsPos = desktop.categories_position || mega.trigger_position || 'left';
    const logoPos = desktop.logo_position || design.brand?.align || 'center';
    const brandCentered = logoPos === 'center';
    const megaOn = mega.enabled !== false;
    const transparent = design.general?.transparent !== false;
    const showAnnouncement = design.sections?.announcement !== false && design.announcement?.enabled;
    const megaCategories =
        (data?.categories || []).length > 0 ? data.categories : data?.all_categories || [];
    const editorialVars = {
        ...cssVars,
        ...(transparent
            ? {
                  '--hh-nav':
                      !design.nav?.color || design.nav.color === '#111111' || design.nav.color === '#111'
                          ? '#ffffff'
                          : design.nav.color,
                  '--hh-text': '#ffffff',
              }
            : {}),
    };

    const openMode = design.nav?.open_mode || 'hover';
    const categoriesNav = showCategories ? (
        <nav className="lux-nav is-editorial-left">
            <button
                type="button"
                className={`lux-nav-link is-editorial-cat${catsOpen ? ' is-open' : ''}`}
                onMouseEnter={() => {
                    if (megaOn && openMode !== 'click') setCatsOpen(true);
                }}
                onFocus={() => {
                    if (megaOn && openMode !== 'click') setCatsOpen(true);
                }}
                onClick={() => {
                    if (!megaOn) return;
                    if (openMode === 'click') setCatsOpen((v) => !v);
                    else setCatsOpen(true);
                }}
                aria-expanded={catsOpen}
                aria-haspopup="true"
            >
                <span className="lux-util-label">All Categories</span>
            </button>
            {showNavLinks && navEnabled
                ? navItems.map((item) => (
                      <Link key={item.id} to={item.url || '/'} className="lux-nav-link is-editorial-cat">
                          {item.label}
                      </Link>
                  ))
                : null}
        </nav>
    ) : navEnabled && showNavLinks ? (
        <nav className="lux-nav is-editorial-left">
            {navItems.map((item) => (
                <Link key={item.id} to={item.url || '/'} className="lux-nav-link is-editorial-cat">
                    {item.label}
                </Link>
            ))}
        </nav>
    ) : null;

    const logoNode = showLogo ? (
        <div className={brandCentered ? 'lux-logo-center' : `lux-logo-slot is-${logoPos}`}>
            <Logo
                data={data}
                design={{ ...design, brand: { ...design.brand, align: logoPos } }}
                transparent={transparent}
            />
        </div>
    ) : null;

    const utilsNode = showUtilities ? (
        <UtilityActions
            device={device}
            compactMobile={device !== 'desktop'}
            design={{
                ...design,
                utilities: {
                    ...design.utilities,
                    style: utilStyle,
                    layout: design.utilities?.layout || 'text',
                },
                search: {
                    ...design.search,
                    mode: design.search?.mode || 'field',
                },
            }}
        />
    ) : null;

    return (
        <div
            className={`lux-header-stack is-editorial${isPreview ? ' is-preview' : ''} is-device-${previewDevice}${
                brandCentered ? ' has-logo-center' : ''
            }`}
        >
            {showAnnouncement ? <AnnouncementBar design={design} /> : null}
            <div className="lux-editorial-stage">
                <Shell
                    data={data}
                    design={design}
                    cssVars={editorialVars}
                    transparent={transparent}
                    sticky={false}
                    preview={isPreview}
                    previewDevice={previewDevice}
                    showAnnouncement={false}
                    className={`is-over-hero${catsOpen ? ' is-mega-open' : ''}`}
                    onMouseLeave={() => setCatsOpen(false)}
                    footer={
                        showCategories && megaOn ? (
                            <AllCategoriesMega
                                categories={megaCategories}
                                open={catsOpen}
                                onClose={() => setCatsOpen(false)}
                                design={design}
                                promoImageUrl={data?.mega_promo_image_url}
                            />
                        ) : null
                    }
                >
                    <div className={`lux-header-row is-editorial-row is-logo-${logoPos}`}>
                        <button
                            type="button"
                            className="lux-util-btn is-minimal lux-menu-btn d-lg-none"
                            onClick={() => setDrawer(true)}
                            aria-label="Menu"
                        >
                            <Icon name="menu" size={utilSizePx(design.utilities)} />
                        </button>
                        <div className={`lux-header-side is-left d-none d-lg-flex${catsPos === 'right' ? ' is-empty' : ''}`}>
                            {catsPos !== 'right' ? categoriesNav : null}
                            {logoPos === 'left' && !brandCentered ? logoNode : null}
                        </div>
                        {brandCentered ? logoNode : null}
                        <div className="lux-header-side is-right">
                            {logoPos === 'right' && !brandCentered ? logoNode : null}
                            {catsPos === 'right' ? (
                                <div className="d-none d-lg-flex lux-editorial-cats-right">{categoriesNav}</div>
                            ) : null}
                            {utilsNode}
                        </div>
                    </div>
                </Shell>
                {design.sections?.hero !== false && design.hero?.enabled !== false ? (
                    <HeroSlider
                        hero={design.hero}
                        variant="editorial"
                        previewDevice={previewDevice}
                        typography={design.typography}
                        colors={design.colors}
                    />
                ) : null}
            </div>
            <MobileDrawer
                open={drawer}
                onClose={() => setDrawer(false)}
                design={design}
                categories={megaCategories}
            />
        </div>
    );
}

function LuxuryCenteredHeader({ data, preview, previewDevice }) {
    const { design, drawer, setDrawer, cssVars, preview: isPreview, device } = useHeaderChrome(data, { preview, previewDevice });
    const utilStyle = design.utilities?.style || 'soft';
    return (
        <div className={`lux-header-stack is-luxury${isPreview ? ' is-preview' : ''} is-device-${previewDevice} has-logo-center`}>
            <Shell data={data} design={design} cssVars={cssVars} sticky={design.general?.sticky !== false} preview={isPreview} previewDevice={previewDevice}>
                <div className="lux-header-row is-luxury-top">
                    <button type="button" className={`lux-util-btn is-${utilStyle} lux-menu-btn d-lg-none`} onClick={() => setDrawer(true)} aria-label="Menu">
                        <Icon name="menu" size={utilSizePx(design.utilities)} />
                    </button>
                    <div className="lux-header-side is-left d-none d-lg-flex" />
                    <div className="lux-logo-center">
                        <Logo data={data} design={{ ...design, brand: { ...design.brand, align: 'center' } }} />
                    </div>
                    <div className="lux-header-side is-right">
                        <UtilityActions design={design} compactMobile={device !== 'desktop'} device={device} />
                    </div>
                </div>
                {design.nav?.enabled !== false && design.sections?.nav !== false ? (
                    <div className="lux-header-row is-luxury-nav d-none d-lg-flex">
                        <NavMenu design={{ ...design, nav: { ...design.nav, align: 'center' } }} />
                    </div>
                ) : null}
            </Shell>
            <MobileDrawer open={drawer} onClose={() => setDrawer(false)} design={design} categories={data?.categories} />
        </div>
    );
}

function SplitHeroHeader({ data, preview, previewDevice }) {
    const { design, drawer, setDrawer, cssVars, preview: isPreview, device } = useHeaderChrome(data, { preview, previewDevice });
    const utilStyle = design.utilities?.style || 'soft';
    return (
        <div className="lux-header-stack is-split">
            <Shell data={data} design={design} cssVars={cssVars} sticky={design.general?.sticky !== false} preview={isPreview} previewDevice={previewDevice}>
                <div className="lux-header-row is-split-row">
                    <button type="button" className={`lux-util-btn is-${utilStyle} d-lg-none`} onClick={() => setDrawer(true)} aria-label="Menu">
                        <Icon name="menu" size={utilSizePx(design.utilities)} />
                    </button>
                    <Logo data={data} design={design} />
                    {design.nav?.enabled !== false && design.sections?.nav !== false ? (
                        <div className="d-none d-lg-flex lux-header-grow">
                            <NavMenu design={design} />
                        </div>
                    ) : (
                        <div className="d-none d-lg-flex lux-header-grow" />
                    )}
                    <UtilityActions design={design} device={device} compactMobile={device !== 'desktop'} />
                </div>
            </Shell>
            {design.sections?.hero !== false && design.hero?.enabled !== false ? (
                <HeroSlider
                    hero={design.hero}
                    variant="split"
                    previewDevice={previewDevice}
                    typography={design.typography}
                    colors={design.colors}
                />
            ) : null}
            <MobileDrawer open={drawer} onClose={() => setDrawer(false)} design={design} categories={data?.categories} />
        </div>
    );
}

function MegaPromoHeader({ data, preview, previewDevice }) {
    const { design, drawer, setDrawer, cssVars, preview: isPreview, device } = useHeaderChrome(data, { preview, previewDevice });
    const utilStyle = design.utilities?.style || 'soft';

    return (
        <>
            <Shell data={data} design={design} cssVars={cssVars} sticky={design.general?.sticky !== false} preview={isPreview} previewDevice={previewDevice}>
                <div className="lux-header-row is-classic-top">
                    <button type="button" className={`lux-util-btn is-${utilStyle} d-lg-none`} onClick={() => setDrawer(true)} aria-label="Menu">
                        <Icon name="menu" size={utilSizePx(design.utilities)} />
                    </button>
                    <Logo data={data} design={design} />
                    <div className="lux-header-grow">
                        <SearchField design={design} />
                    </div>
                    <UtilityActions
                        device={device}
                        compactMobile={device !== 'desktop'}
                        design={{ ...design, utilities: { ...design.utilities, search: false } }}
                    />
                </div>
                {design.nav?.enabled !== false && design.sections?.nav !== false ? (
                    <div className="lux-header-row is-classic-nav d-none d-lg-flex">
                        <NavMenu
                            design={design}
                            categories={data?.categories || []}
                            mega={design.mega?.enabled !== false}
                            promoImageUrl={data?.mega_promo_image_url}
                        />
                    </div>
                ) : null}
            </Shell>
            <MobileDrawer open={drawer} onClose={() => setDrawer(false)} design={design} categories={data?.categories} />
        </>
    );
}

export default function StorefrontHeader({
    data,
    preview = false,
    previewDevice = 'desktop',
    forcePreset = null,
}) {
    const preset = forcePreset || data?.design?.preset || 'classic';

    if (!data) return null;

    if (preset === 'editorial_hero') {
        return <EditorialHeroHeader data={data} preview={preview} previewDevice={previewDevice} />;
    }
    if (preset === 'luxury_centered') {
        return <LuxuryCenteredHeader data={data} preview={preview} previewDevice={previewDevice} />;
    }
    if (preset === 'split_hero') {
        return <SplitHeroHeader data={data} preview={preview} previewDevice={previewDevice} />;
    }
    if (preset === 'mega_promo') {
        return <MegaPromoHeader data={data} preview={preview} previewDevice={previewDevice} />;
    }
    return <ClassicHeader data={data} preview={preview} previewDevice={previewDevice} />;
}
