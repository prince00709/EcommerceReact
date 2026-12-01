import React, { useMemo, useState } from 'react';
import { Link } from 'react-router-dom';
import { spa } from '../../api/client';
import { notify } from '../../ui/notify';

/** Soft editorial photo that fades cleanly into black (reference style). */
const BLEND_FALLBACK =
    'https://images.unsplash.com/photo-1515488042361-ee00e0ddd4e4?auto=format&fit=crop&w=1600&q=80';

function posValue(axis, custom) {
    if (axis === 'custom') return custom || '50%';
    return axis || 'center';
}

/** Official brand badge colors (real logos). */
const SOCIAL_BRAND = {
    facebook: '#1877F2',
    instagram: 'url(#lux-ig-grad)',
    tiktok: '#000000',
    twitter: '#000000',
    linkedin: '#0A66C2',
    youtube: '#FF0000',
    pinterest: '#E60023',
    whatsapp: '#25D366',
};

const SOCIAL_KEYS = [
    { key: 'facebook', hrefKey: 'facebook_link', label: 'Facebook' },
    { key: 'instagram', hrefKey: 'instagram_link', label: 'Instagram' },
    { key: 'tiktok', hrefKey: 'tiktok_link', label: 'TikTok' },
    { key: 'twitter', hrefKey: 'twitter_link', label: 'X / Twitter' },
    { key: 'linkedin', hrefKey: 'linkedin_link', label: 'LinkedIn' },
    { key: 'youtube', hrefKey: 'youtube_link', label: 'YouTube' },
    { key: 'pinterest', hrefKey: 'pinterest_link', label: 'Pinterest' },
    { key: 'whatsapp', hrefKey: 'whatsapp_link', label: 'WhatsApp' },
];

function SocialGlyph({ network, brand }) {
    const cutProps = brand ? { fill: '#ffffff' } : { className: 'lux-social-cut' };

    switch (network) {
        case 'facebook':
            return (
                <>
                    {brand ? <circle cx="12" cy="12" r="12" fill={SOCIAL_BRAND.facebook} /> : <circle cx="12" cy="12" r="10.2" />}
                    <path
                        {...cutProps}
                        d="M13.35 18.2v-5.05h1.7l.25-1.96h-1.95V9.92c0-.57.16-.96.98-.96h1.04V7.2A13.9 13.9 0 0 0 13.52 7c-1.86 0-3.13 1.13-3.13 3.22v1.97H8.7v1.96h1.69v5.05h2.96z"
                    />
                </>
            );
        case 'instagram':
            return brand ? (
                <>
                    <defs>
                        <radialGradient id="lux-ig-grad" cx="30%" cy="107%" r="150%">
                            <stop offset="0%" stopColor="#fdf497" />
                            <stop offset="5%" stopColor="#fdf497" />
                            <stop offset="45%" stopColor="#fd5949" />
                            <stop offset="60%" stopColor="#d6249f" />
                            <stop offset="90%" stopColor="#285AEB" />
                        </radialGradient>
                    </defs>
                    <circle cx="12" cy="12" r="12" fill="url(#lux-ig-grad)" />
                    <path
                        fill="#fff"
                        fillRule="evenodd"
                        clipRule="evenodd"
                        d="M12 6.4c-1.9 0-2.13.01-2.88.04-1.86.09-2.73.96-2.82 2.82-.03.75-.04.98-.04 2.88s.01 2.13.04 2.88c.09 1.85.96 2.73 2.82 2.82.75.03.98.04 2.88.04s2.13-.01 2.88-.04c1.85-.09 2.73-.97 2.82-2.82.03-.75.04-.98.04-2.88s-.01-2.13-.04-2.88c-.09-1.86-.97-2.73-2.82-2.82-.75-.03-.98-.04-2.88-.04zm0 1.44c1.87 0 2.09.01 2.82.04 1.38.06 2.02.72 2.08 2.08.03.73.04.95.04 2.82s-.01 2.09-.04 2.82c-.06 1.35-.7 2.02-2.08 2.08-.73.03-.95.04-2.82.04s-2.09-.01-2.82-.04c-1.39-.06-2.02-.73-2.08-2.08-.03-.73-.04-.95-.04-2.82s.01-2.09.04-2.82c.06-1.36.7-2.02 2.08-2.08.73-.03.95-.04 2.82-.04zm0 1.62a3.3 3.3 0 1 0 0 6.6 3.3 3.3 0 0 0 0-6.6zm0 5.44a2.14 2.14 0 1 1 0-4.28 2.14 2.14 0 0 1 0 4.28zm3.42-5.62a.77.77 0 1 1 0-1.54.77.77 0 0 1 0 1.54z"
                    />
                </>
            ) : (
                <path
                    fillRule="evenodd"
                    clipRule="evenodd"
                    d="M12 2.16c3.2 0 3.58.01 4.85.07 3.25.15 4.77 1.69 4.92 4.92.06 1.27.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.15 3.23-1.66 4.77-4.92 4.92-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-3.26-.15-4.77-1.7-4.92-4.92-.06-1.27-.07-1.65-.07-4.85s.01-3.58.07-4.85C2.38 3.92 3.9 2.38 7.15 2.23 8.42 2.17 8.8 2.16 12 2.16m0 1.8c-3.15 0-3.52.01-4.76.07-2.5.11-3.66 1.27-3.78 3.78-.06 1.24-.07 1.61-.07 4.76s.01 3.52.07 4.76c.12 2.5 1.28 3.66 3.78 3.78 1.24.06 1.61.07 4.76.07s3.52-.01 4.76-.07c2.5-.12 3.66-1.28 3.78-3.78.06-1.24.07-1.61.07-4.76s-.01-3.52-.07-4.76c-.12-2.51-1.28-3.67-3.78-3.78-1.24-.06-1.61-.07-4.76-.07m0 3.07a5.14 5.14 0 1 1 0 10.28 5.14 5.14 0 0 1 0-10.28m0 1.8a3.34 3.34 0 1 0 0 6.68 3.34 3.34 0 0 0 0-6.68m5.34-2.54a1.2 1.2 0 1 1 0 2.4 1.2 1.2 0 0 1 0-2.4"
                />
            );
        case 'tiktok':
            return brand ? (
                <>
                    <circle cx="12" cy="12" r="12" fill="#010101" />
                    <path
                        fill="#25F4EE"
                        d="M16.7 8.05a3.9 3.9 0 0 1-2.28-2.35h-1.74v7.63a1.94 1.94 0 1 1-1.67-1.92V9.55a3.71 3.71 0 1 0 3.37 3.69V9.55c.7.5 1.52.79 2.32.83V8.05z"
                        transform="translate(.4 .2)"
                    />
                    <path
                        fill="#FE2C55"
                        d="M16.7 8.05a3.9 3.9 0 0 1-2.28-2.35h-1.74v7.63a1.94 1.94 0 1 1-1.67-1.92V9.55a3.71 3.71 0 1 0 3.37 3.69V9.55c.7.5 1.52.79 2.32.83V8.05z"
                        transform="translate(-.35 -.15)"
                    />
                    <path
                        fill="#fff"
                        d="M16.7 8.05a3.9 3.9 0 0 1-2.28-2.35h-1.74v7.63a1.94 1.94 0 1 1-1.67-1.92V9.55a3.71 3.71 0 1 0 3.37 3.69V9.55c.7.5 1.52.79 2.32.83V8.05z"
                    />
                </>
            ) : (
                <path d="M19.6 7.35a5.7 5.7 0 0 1-3.35-3.45h-2.55v11.2a2.85 2.85 0 1 1-2.45-2.82V9.6a5.45 5.45 0 1 0 4.95 5.42V9.55c1.02.73 2.23 1.16 3.4 1.22V7.35z" />
            );
        case 'twitter':
            return brand ? (
                <>
                    <circle cx="12" cy="12" r="12" fill="#000" />
                    <path
                        fill="#fff"
                        d="M15.9 6.9h1.7l-3.72 4.25L18.3 17.1h-2.93l-2.3-3-2.62 3H9.75l3.98-4.55L9.1 6.9h3l2.07 2.74L15.9 6.9zm-.6 9.54h.95L10.8 7.9h-1.02l5.52 8.54z"
                    />
                </>
            ) : (
                <path d="M16.9 4.2h2.5l-5.46 6.24L20.4 19.8h-4.3l-3.37-4.4-3.85 4.4H6.37l5.84-6.68L3.7 4.2h4.41l3.04 4.02L16.9 4.2zm-.88 14.02h1.39L8.1 5.62H6.61l9.41 12.6z" />
            );
        case 'youtube':
            return brand ? (
                <>
                    <circle cx="12" cy="12" r="12" fill={SOCIAL_BRAND.youtube} />
                    <path fill="#fff" d="M10.1 8.7v6.6l5.7-3.3-5.7-3.3z" />
                </>
            ) : (
                <>
                    <path d="M22.5 7.4a2.7 2.7 0 0 0-1.9-1.92C18.9 5 12 5 12 5s-6.9 0-8.6.48A2.7 2.7 0 0 0 1.5 7.4 28.4 28.4 0 0 0 1 12a28.4 28.4 0 0 0 .5 4.6 2.7 2.7 0 0 0 1.9 1.92C5.1 19 12 19 12 19s6.9 0 8.6-.48a2.7 2.7 0 0 0 1.9-1.92A28.4 28.4 0 0 0 23 12a28.4 28.4 0 0 0-.5-4.6z" />
                    <path className="lux-social-cut" d="M10.2 15.1V8.9L15.7 12l-5.5 3.1z" />
                </>
            );
        case 'linkedin':
            return brand ? (
                <>
                    <circle cx="12" cy="12" r="12" fill={SOCIAL_BRAND.linkedin} />
                    <path
                        fill="#fff"
                        d="M8.55 10.2H6.9v6.45h1.65V10.2zm-.82-2.65a.96.96 0 1 1 0-1.92.96.96 0 0 1 0 1.92zM17.2 12.8c0-1.75-.37-3.1-2.42-3.1-.98 0-1.64.54-1.93 1.05h-.03V9.35h-1.58c.02.4 0 6.45 0 6.45h1.65v-3.6c0-.19.01-.39.07-.52.16-.39.51-.78 1.11-.78.78 0 1.1.59 1.1 1.46v3.44H17.2V12.8z"
                    />
                </>
            ) : (
                <>
                    <rect x="3.1" y="3.1" width="17.8" height="17.8" rx="3.2" ry="3.2" />
                    <path
                        className="lux-social-cut"
                        d="M8.05 10.15H6.2v7.2h1.85v-7.2zm-.93-2.97a1.08 1.08 0 1 1 0-2.16 1.08 1.08 0 0 1 0 2.16zM17.8 13.05c0-1.95-.42-3.45-2.7-3.45-1.1 0-1.83.6-2.15 1.17h-.03V10.15h-1.77c.02.45 0 7.2 0 7.2h1.85v-4.02c0-.215.016-.43.08-.584.175-.43.573-.875 1.24-.875.875 0 1.225.66 1.225 1.63v3.85H17.8v-4.1z"
                    />
                </>
            );
        case 'pinterest':
            return brand ? (
                <>
                    <circle cx="12" cy="12" r="12" fill={SOCIAL_BRAND.pinterest} />
                    <path
                        fill="#fff"
                        d="M12.1 6.4c-2.9 0-5.15 2.05-5.15 4.85 0 1.72.97 3.05 2.5 3.05.32 0 .62-.16.72-.36l.2-.76c.08-.26.05-.35-.13-.58-.35-.4-.56-.92-.56-1.48 0-1.9 1.42-3.6 3.7-3.6 2.02 0 3.13 1.23 3.13 2.88 0 2.17-1.05 4-2.6 4-.81 0-1.41-.66-1.22-1.48.23-1 .68-2.08.68-2.8 0-.65-.35-1.18-1.07-1.18-.85 0-1.53.88-1.53 2.05 0 .75.25 1.25.25 1.25l-1.02 4.32c-.3 1.28-.05 2.85-.03 3.01.02.1.14.13.2.05.1-.12 1.3-1.62 1.71-3.11.16-.58.9-3.48.9-3.48.45.85 1.74 1.6 3.13 1.6 4.12 0 4.9-3.65 4.9-5.75 0-2.8-2.53-4.75-5.66-4.75z"
                    />
                </>
            ) : (
                <path d="M12.02 2.1c-5.45 0-9.88 4.4-9.88 9.84 0 4.16 2.58 7.72 6.23 9.05-.09-.77-.17-1.96.03-2.8.18-.77 1.15-4.88 1.15-4.88s-.29-.58-.29-1.44c0-1.35.78-2.36 1.76-2.36.83 0 1.23.62 1.23 1.37 0 .83-.53 2.08-.8 3.23-.23.97.49 1.76 1.44 1.76 1.73 0 3.06-1.83 3.06-4.46 0-2.33-1.68-3.96-4.08-3.96-2.78 0-4.41 2.08-4.41 4.23 0 .84.32 1.74.73 2.23.08.1.09.18.07.28l-.28 1.11c-.04.18-.14.22-.33.13-1.25-.58-2.03-2.4-2.03-3.87 0-3.15 2.29-6.05 6.61-6.05 3.47 0 6.17 2.48 6.17 5.79 0 3.46-2.18 6.24-5.2 6.24-.99 0-1.92-.53-2.24-1.15l-.61 2.32c-.22.87-.84 1.97-1.25 2.64A9.9 9.9 0 0 0 12.02 22c5.45 0 9.88-4.4 9.88-9.84 0-5.44-4.43-9.84-9.88-9.84z" />
            );
        case 'whatsapp':
            return brand ? (
                <>
                    <circle cx="12" cy="12" r="12" fill={SOCIAL_BRAND.whatsapp} />
                    <path
                        fill="#fff"
                        d="M17.05 14.15c-.22-.11-1.3-.64-1.5-.71-.2-.08-.35-.11-.5.11s-.57.71-.7.86c-.13.14-.26.16-.48.05-.22-.11-.92-.34-1.75-1.08-.65-.58-1.08-1.3-1.21-1.51-.12-.22-.01-.34.1-.44.1-.1.22-.26.33-.39.11-.13.14-.22.22-.37.07-.14.04-.27-.02-.38-.06-.11-.5-1.2-.68-1.64-.18-.43-.36-.37-.5-.38h-.42c-.15 0-.38.05-.58.27-.2.22-.76.74-.76 1.81s.78 2.1.89 2.25c.11.14 1.54 2.35 3.73 3.3.52.22.93.36 1.24.46.52.17 1 .14 1.37.09.42-.06 1.3-.53 1.48-1.04.18-.51.18-.95.13-1.04-.05-.09-.2-.14-.42-.25zM12.04 19.3h-.01a7.1 7.1 0 0 1-3.62-.99l-.26-.15-2.7.7.72-2.63-.17-.27a7.1 7.1 0 0 1-1.09-3.79c0-3.93 3.2-7.13 7.14-7.13a7.05 7.05 0 0 1 5.04 2.09 7.05 7.05 0 0 1 2.08 5.03c-.01 3.94-3.21 7.14-7.13 7.14zm6.07-13.17A8.56 8.56 0 0 0 12.04 3.7C7.25 3.7 3.35 7.59 3.35 12.37c0 1.53.4 3.02 1.16 4.34L2.8 21.1l4.15-1.09a8.67 8.67 0 0 0 5.08 1.29h.01c4.79 0 8.68-3.89 8.69-8.68a8.6 8.6 0 0 0-2.62-6.15z"
                    />
                </>
            ) : (
                <path d="M17.2 14.05c-.24-.12-1.44-.71-1.66-.79-.22-.08-.38-.12-.55.12s-.63.79-.77.95c-.14.16-.28.18-.52.06-.24-.12-1.02-.38-1.94-.2-.74-.64-1.2-1.43-1.34-1.67-.14-.24-.02-.37.1-.49.11-.11.24-.28.36-.42.12-.14.16-.24.24-.4.08-.16.04-.3-.02-.42-.06-.12-.55-1.31-.75-1.8-.2-.47-.4-.41-.55-.42h-.46c-.16 0-.42.06-.64.3-.22.24-.85.83-.85 2.02s.87 2.35 1 2.51c.12.16 1.71 2.61 4.15 3.66.58.25 1.03.4 1.38.51.58.19 1.11.16 1.53.1.47-.07 1.44-.59 1.65-1.16.2-.57.2-1.06.14-1.16-.05-.1-.22-.16-.46-.28zM12.04 20.55h-.01a8.05 8.05 0 0 1-4.1-1.12l-.3-.18-3.05.8.82-2.97-.2-.3a8.04 8.04 0 0 1-1.24-4.3C3.96 7.96 7.59 4.35 12.05 4.35a7.99 7.99 0 0 1 5.71 2.36 7.98 7.98 0 0 1 2.36 5.7c-.01 4.45-3.63 8.06-8.08 8.14zm6.86-14.9A9.7 9.7 0 0 0 12.04 2.6C6.61 2.6 2.2 7 2.2 12.42c0 1.73.45 3.42 1.31 4.91L2 21.9l4.7-1.23a9.82 9.82 0 0 0 5.33 1.46h.01c5.43 0 9.84-4.4 9.85-9.83a9.73 9.73 0 0 0-2.99-6.95z" />
            );
        default:
            return null;
    }
}

function SocialIcons({ data, design }) {
    const social = design?.social || {};
    if (!(data?.show_social_links ?? social.enabled !== false)) return null;

    const brand = (social.color_mode || social.colors || 'mono') === 'brand';
    const items = SOCIAL_KEYS.map((row) => ({
        ...row,
        href: data?.[row.hrefKey],
    })).filter((i) => i.href);

    if (!items.length) return null;
    const size = Number(social.size) > 0 ? Number(social.size) : brand ? 28 : 18;
    const style = brand ? 'brand' : social.style || 'circular';

    return (
        <div className={`lux-footer-social is-${style}${brand ? ' is-brand' : ''}`} style={{ gap: social.spacing || 12 }}>
            {items.map((item) => (
                <a
                    key={item.key}
                    href={item.href}
                    target="_blank"
                    rel="noreferrer"
                    aria-label={item.label}
                    className={`lux-footer-social-link is-${item.key}`}
                >
                    <svg
                        width={size}
                        height={size}
                        viewBox="0 0 24 24"
                        aria-hidden="true"
                        focusable="false"
                    >
                        <SocialGlyph network={item.key} brand={brand} />
                    </svg>
                </a>
            ))}
        </div>
    );
}

function FooterLink({ link, children }) {
    const url = link?.url || link?.link || '#';
    const external = /^https?:\/\//i.test(url) || link?.new_tab;
    if (external) {
        return (
            <a
                href={url}
                target={link?.new_tab ? '_blank' : undefined}
                rel={link?.new_tab ? 'noreferrer' : undefined}
                className="lux-footer-link"
            >
                {children}
            </a>
        );
    }
    return (
        <Link to={url || '/'} className="lux-footer-link">
            {children}
        </Link>
    );
}

function NewsletterForm({ content }) {
    const [email, setEmail] = useState('');
    const [busy, setBusy] = useState(false);

    const submit = async (e) => {
        e.preventDefault();
        if (!email.trim()) return;
        setBusy(true);
        try {
            const { data: res } = await spa.subscribe({ email: email.trim() });
            notify.success(res?.message || content.newsletter_success || 'Subscribed.');
            setEmail('');
        } catch (err) {
            notify.error(err?.response?.data?.message || content.newsletter_error || err);
        } finally {
            setBusy(false);
        }
    };

    return (
        <form className="lux-footer-news-form" onSubmit={submit}>
            <input
                type="email"
                required
                value={email}
                onChange={(e) => setEmail(e.target.value)}
                placeholder={content.newsletter_placeholder || 'Your email address'}
                aria-label="Email"
            />
            <button type="submit" disabled={busy} aria-label={content.newsletter_button || 'Subscribe'}>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round" />
                </svg>
            </button>
        </form>
    );
}

/**
 * Luxury Editorial footer — single blended image→black surface (reference match).
 */
export default function LuxuryFooter({
    data,
    preview = false,
    previewDevice = 'desktop',
    className = '',
}) {
    const design = data?.design || {};
    const content = data?.content || {};
    const bg = design.background || {};
    const colors = design.colors || {};
    const type = design.typography || {};
    const layout = design.layout || {};
    const brand = design.brand || {};
    const sections = design.sections || {};
    const [openAcc, setOpenAcc] = useState({});

    const isPreviewMobile = preview && previewDevice === 'mobile';

    const blendImage = useMemo(() => {
        if (isPreviewMobile && data?.background_image_mobile_url) return data.background_image_mobile_url;
        return data?.background_image_url || data?.brand_panel_image_url || BLEND_FALLBACK;
    }, [data, isPreviewMobile]);

    const cssVars = {
        '--lf-bg': bg.color || '#000000',
        '--lf-heading': colors.heading || '#D4B595',
        '--lf-body': colors.body || '#FFFFFF',
        '--lf-muted': colors.muted || '#B8ADA0',
        '--lf-link': colors.link || '#FFFFFF',
        '--lf-link-hover': colors.link_hover || '#D4B595',
        '--lf-accent': colors.accent || '#D4B595',
        '--lf-divider': colors.divider || 'rgba(255,255,255,0.14)',
        '--lf-copyright': colors.copyright || '#8a837a',
        '--lf-social': colors.social || '#FFFFFF',
        '--lf-social-hover': colors.social_hover || '#D4B595',
        '--lf-input-bg': colors.newsletter_input_bg || 'rgba(0,0,0,0.35)',
        '--lf-input-border': colors.newsletter_input_border || 'rgba(255,255,255,0.28)',
        '--lf-btn-bg': colors.newsletter_btn_bg || '#D4B595',
        '--lf-btn-text': colors.newsletter_btn_text || '#111111',
        '--lf-heading-font': type.heading_font || '"Cormorant Garamond", Georgia, serif',
        '--lf-body-font': type.body_font || '"Public Sans", system-ui, sans-serif',
        '--lf-brand-font': type.brand_font || '"Cormorant Garamond", Georgia, serif',
        '--lf-col-heading-size': `${type.column_heading_size || 18}px`,
        '--lf-body-size': `${type.body_size || 14}px`,
        '--lf-brand-size': `${type.brand_title_size || 44}px`,
        '--lf-tagline-size': `${type.tagline_size || 15}px`,
        '--lf-copyright-size': `${type.copyright_size || 12}px`,
        '--lf-weight': type.font_weight || 400,
        '--lf-heading-weight': type.heading_weight || 500,
        '--lf-lh': type.line_height || 1.7,
        '--lf-ls': type.letter_spacing || '0.01em',
        '--lf-tt': type.text_transform || 'none',
        '--lf-htt': type.heading_transform || 'none',
        '--lf-max': `${layout.max_width || 1280}px`,
        '--lf-gap': `${layout.column_gap || 28}px`,
        '--lf-min-h': `${layout.min_height || 300}px`,
        '--lf-blend-pos': `${posValue(bg.position_x, bg.position_x_custom)} ${posValue(bg.position_y, bg.position_y_custom)}`,
    };

    const brandTitle = content.brand_title || data?.website_name || 'Ondelie';
    const showLogo =
        brand.enabled !== false &&
        data?.footer_logo_url &&
        (brand.mode === 'logo' || brand.mode === 'auto' || !brand.mode);
    const showTextBrand = brand.enabled !== false && (brand.mode === 'text' || !showLogo);
    const navColumns = (content.nav_columns || []).filter((c) => c?.enabled !== false);
    const newsletterOn = sections.newsletter !== false && design.newsletter?.enabled !== false;
    const contactOn = sections.contact !== false && design.contact?.enabled !== false;
    const widgetsOn = sections.widgets !== false;
    const socialOn = sections.social !== false && (data?.show_social_links ?? design.social?.enabled !== false);
    const copyrightHtml =
        data?.frontend_copyright_text ||
        `© ${new Date().getFullYear()} ${data?.website_name || 'Ondelie'}. All rights reserved.`;

    const deviceClass = preview ? `is-preview is-${previewDevice}` : 'is-live';

    return (
        <footer
            className={`lux-footer ${deviceClass}${layout.show_dividers === false ? ' no-dividers' : ''} ${className}`.trim()}
            style={{ ...cssVars, backgroundColor: bg.color || '#000000' }}
            data-preset={design.preset || 'luxury_editorial'}
        >
            {/* Blended left image — fades into black, not a separate panel */}
            {blendImage ? (
                <div
                    className="lux-footer-blend"
                    aria-hidden="true"
                    style={{
                        backgroundImage: `url(${blendImage})`,
                        backgroundPosition: 'var(--lf-blend-pos)',
                        backgroundSize: bg.size || 'cover',
                        backgroundRepeat: 'no-repeat',
                    }}
                />
            ) : null}

            <div className="lux-footer-inner">
                <div className="lux-footer-main">
                    {brand.enabled !== false && sections.brand !== false ? (
                        <div className="lux-footer-brand">
                            {showLogo ? (
                                <img
                                    src={data.footer_logo_url}
                                    alt={brandTitle}
                                    className="lux-footer-logo"
                                    style={{
                                        width: brand.logo_width ? `${brand.logo_width}px` : undefined,
                                        height: brand.logo_height ? `${brand.logo_height}px` : 'auto',
                                    }}
                                    loading="lazy"
                                />
                            ) : null}
                            {showTextBrand ? <div className="lux-footer-brand-title">{brandTitle}</div> : null}
                            {content.tagline ? <p className="lux-footer-tagline">{content.tagline}</p> : null}
                            {content.brand_description ? (
                                <p className="lux-footer-desc">{content.brand_description}</p>
                            ) : null}
                            {contactOn ? (
                                <div className="lux-footer-contact">
                                    {data.contact_address ? <div>{data.contact_address}</div> : null}
                                    {data.contact_phone ? (
                                        <a href={`tel:${data.contact_phone}`} className="lux-footer-link">
                                            {data.contact_phone}
                                        </a>
                                    ) : null}
                                    {data.contact_email ? (
                                        <a href={`mailto:${data.contact_email}`} className="lux-footer-link">
                                            {data.contact_email}
                                        </a>
                                    ) : null}
                                </div>
                            ) : null}
                        </div>
                    ) : null}

                    {widgetsOn
                        ? navColumns.map((col, idx) => (
                              <div
                                  key={col.id || col.title}
                                  className={`lux-footer-col${idx === 0 ? ' is-first' : ''}${
                                      idx === navColumns.length - 1 ? ' is-last' : ''
                                  }`}
                              >
                                  <button
                                      type="button"
                                      className={`lux-footer-col-head${openAcc[col.id] ? ' is-open' : ''}`}
                                      onClick={() => setOpenAcc((s) => ({ ...s, [col.id]: !s[col.id] }))}
                                  >
                                      <span>{col.title}</span>
                                      <span className="lux-footer-acc-ico" aria-hidden="true" />
                                  </button>
                                  <ul className={`lux-footer-col-list${openAcc[col.id] ? ' is-open' : ''}`}>
                                      {(col.links || []).map((link, li) => (
                                          <li key={`${col.id}-${li}`}>
                                              <FooterLink link={link}>{link.label}</FooterLink>
                                          </li>
                                      ))}
                                  </ul>
                              </div>
                          ))
                        : null}

                    {(newsletterOn || socialOn) && (
                        <div className="lux-footer-connect">
                            {newsletterOn ? (
                                <>
                                    <div className="lux-footer-col-title">
                                        {content.newsletter_heading || 'Stay Connected'}
                                    </div>
                                    {content.newsletter_description ? (
                                        <p className="lux-footer-news-desc">{content.newsletter_description}</p>
                                    ) : null}
                                    <div className="lux-footer-connect-row">
                                        <NewsletterForm content={content} />
                                        {socialOn ? <SocialIcons data={data} design={design} /> : null}
                                    </div>
                                </>
                            ) : socialOn ? (
                                <SocialIcons data={data} design={design} />
                            ) : null}
                        </div>
                    )}
                </div>

                {sections.bottom !== false ? (
                    <div className="lux-footer-bottom">
                        <div
                            className="lux-footer-copy"
                            style={{ textAlign: design.copyright?.align || 'left' }}
                            dangerouslySetInnerHTML={{ __html: copyrightHtml }}
                        />
                        {design.payment?.enabled !== false &&
                        (data?.payment_method_images_url || data?.payment_method_images_urls?.length) ? (
                            <div className="lux-footer-pay">
                                {data.payment_method_images_urls?.length ? (
                                    data.payment_method_images_urls.map((url) => (
                                        <img key={url} src={url} alt="" loading="lazy" />
                                    ))
                                ) : (
                                    <img src={data.payment_method_images_url} alt="" loading="lazy" />
                                )}
                            </div>
                        ) : null}
                    </div>
                ) : null}
            </div>
        </footer>
    );
}
