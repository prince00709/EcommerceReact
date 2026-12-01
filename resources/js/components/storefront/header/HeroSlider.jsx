import React, { useEffect, useMemo, useRef, useState } from 'react';
import { Link } from 'react-router-dom';
import { appBasePath } from '../../../bootstrap';

const FALLBACK =
    'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=2000&q=85';

const DISPLAY_CTA = new Set(['script', 'serif', 'display']);

function isVideoSrc(url) {
    if (!url || typeof url !== 'string') return false;
    const clean = url.split('?')[0].toLowerCase();
    return /\.(mp4|webm|ogg|mov|m4v)$/.test(clean) || clean.includes('/video');
}

function resolvePublicMediaUrl(url) {
    if (!url || typeof url !== 'string') return '';
    const trimmed = url.trim();
    if (!trimmed) return '';
    if (/^(https?:)?\/\//i.test(trimmed) || trimmed.startsWith('blob:') || trimmed.startsWith('data:')) {
        return trimmed;
    }
    let path = trimmed.replace(/^\/+/, '');
    if (path.startsWith('public/')) path = path.slice(7);
    const base = (appBasePath || '').replace(/\/$/, '');
    return `${base}/public/${path}`.replace(/([^:]\/)\/+/g, '$1');
}

function HeroMedia({ slide, img, fit, isActive }) {
    const videoRef = useRef(null);
    const rawVideoUrl =
        slide.video_url ||
        slide.video_external ||
        (slide.media_type === 'video' && (slide.image_url || slide.image_external)) ||
        '';
    const videoUrl = resolvePublicMediaUrl(rawVideoUrl);
    const useVideo = slide.media_type === 'video' || (!!videoUrl && isVideoSrc(videoUrl));
    const src = useVideo ? videoUrl : '';

    useEffect(() => {
        const el = videoRef.current;
        if (!el || !useVideo) return undefined;
        if (isActive) {
            el.currentTime = 0;
            const play = el.play();
            if (play && typeof play.catch === 'function') play.catch(() => {});
        } else {
            el.pause();
        }
        return undefined;
    }, [isActive, useVideo, src]);

    if (useVideo && src) {
        return (
            <div className={`lux-hero-bg lux-hero-video is-fit-${fit}`}>
                <video
                    ref={videoRef}
                    className="lux-hero-video-el"
                    src={src}
                    poster={img && img !== FALLBACK ? img : undefined}
                    muted
                    loop
                    playsInline
                    autoPlay={isActive}
                    preload={isActive ? 'auto' : 'metadata'}
                />
            </div>
        );
    }

    return (
        <div
            className={`lux-hero-bg is-fit-${fit}`}
            style={{
                backgroundImage: `url(${img})`,
                backgroundPosition: slide.focal || 'center center',
            }}
        />
    );
}

function CtaLabel({ text, styleKey }) {
    const value = String(text || '');
    if (!value) return null;
    if (styleKey === 'display') {
        return (
            <>
                <span className="lux-hero-cta-flourish">{value.charAt(0)}</span>
                {value.slice(1) ? <span className="lux-hero-cta-rest">{value.slice(1)}</span> : null}
            </>
        );
    }
    return value;
}

function buildCta(slide, n, typography = {}, colors = {}) {
    const styleKey = slide[`cta${n}_style`] || (n === 1 ? 'solid' : 'outline');
    const rawShape = slide[`cta${n}_shape`];
    const shape =
        rawShape === 'none' || rawShape === 'off'
            ? 'none'
            : rawShape === 'rounded' || rawShape === 'square' || rawShape === 'pill'
              ? rawShape
              : isDisplayStyle(styleKey)
                ? 'none'
                : 'pill';
    const shaped = shape !== 'none';
    const isDisplay = isDisplayStyle(styleKey);
    const defaults =
        n === 1
            ? {
                  bg: colors.cta_bg && colors.cta_bg !== '#111111' ? colors.cta_bg : '#ffffff',
                  color: colors.cta_text && colors.cta_text !== '#ffffff' ? colors.cta_text : '#111111',
                  border: '#ffffff',
              }
            : {
                  bg: colors.cta2_bg || 'transparent',
                  color: colors.cta2_text || '#ffffff',
                  border: colors.cta2_border || '#ffffff',
              };
    const bg = slide[`cta${n}_bg`] || defaults.bg;
    const color = slide[`cta${n}_color`] || (isDisplay ? '#ffffff' : defaults.color);
    const border = slide[`cta${n}_border`] || defaults.border;
    const displayFont =
        styleKey === 'script'
            ? '"Great Vibes", "Bodoni Moda", cursive'
            : '"Bodoni Moda", "Cormorant Garamond", Georgia, serif';
    const font =
        slide[`cta${n}_font`] ||
        (isDisplay ? displayFont : typography.cta_font || typography.body_font || '"Public Sans", system-ui, sans-serif');
    const defaultSize = styleKey === 'display' ? 42 : isDisplay ? 36 : 11;
    const fontSize = Number(slide[`cta${n}_font_size`]) || (isDisplay ? defaultSize : Number(typography.cta_font_size) || 11);
    const fontWeight =
        Number(slide[`cta${n}_font_weight`]) ||
        (isDisplay ? 500 : Number(typography.cta_font_weight) || 700);
    const letterSpacing =
        slide[`cta${n}_letter_spacing`] || (isDisplay ? '0.02em' : typography.cta_letter_spacing || '0.11em');
    const textTransform = isDisplay ? 'none' : typography.cta_text_transform || 'uppercase';

    const style = {
        color,
        borderColor: border,
        fontFamily: font,
        fontSize: `${fontSize}px`,
        fontWeight,
        letterSpacing,
        textTransform,
    };

    if (styleKey === 'solid') {
        style.background = bg || '#ffffff';
        style.borderWidth = 0;
        style.borderStyle = 'solid';
    } else if (styleKey === 'outline') {
        style.background = !bg || bg === 'transparent' ? 'transparent' : bg;
        style.borderWidth = 1;
        style.borderStyle = 'solid';
    } else if (styleKey === 'soft') {
        style.background = !bg || bg === 'transparent' ? 'rgba(255,255,255,0.14)' : bg;
        style.borderWidth = 0;
    } else if (isDisplay || styleKey === 'text') {
        if (shaped && isDisplay) {
            // Shape ON → keep fashion type, but show a real button shell
            const hasFill = bg && bg !== 'transparent';
            style.background = hasFill ? bg : 'rgba(255,255,255,0.08)';
            style.borderWidth = 1;
            style.borderStyle = 'solid';
            style.borderColor = border && border !== 'transparent' ? border : 'rgba(255,255,255,0.55)';
            style.paddingLeft = '1.35rem';
            style.paddingRight = '1.35rem';
            style.paddingTop = '0.55rem';
            style.paddingBottom = '0.55rem';
            style.minHeight = '48px';
            style.boxShadow = 'none';
        } else {
            style.background = 'transparent';
            style.borderWidth = 0;
            style.paddingLeft = 0;
            style.paddingRight = 0;
            style.minHeight = 0;
            style.boxShadow = 'none';
        }
        if (styleKey === 'serif' || styleKey === 'display') {
            style.fontStyle = 'italic';
        }
    }

    if (!shaped && (styleKey === 'solid' || styleKey === 'outline' || styleKey === 'soft')) {
        style.borderRadius = '0';
        style.minHeight = '42px';
    }

    return {
        className: `lux-hero-cta is-${styleKey} is-${shape}${shaped ? ' has-shape' : ' no-shape'}`,
        style,
        styleKey,
    };
}

function isDisplayStyle(styleKey) {
    return DISPLAY_CTA.has(styleKey);
}

function HeroCta({ slide, n, typography, colors, fallbackUrl }) {
    const text = slide[`cta${n}_text`];
    if (!text) return null;
    const cfg = buildCta(slide, n, typography, colors);
    return (
        <Link to={slide[`cta${n}_url`] || fallbackUrl} className={cfg.className} style={cfg.style}>
            <CtaLabel text={text} styleKey={cfg.styleKey} />
        </Link>
    );
}

export default function HeroSlider({
    hero = {},
    variant = 'editorial', // editorial | split
    previewDevice = 'desktop',
    typography = {},
    colors = {},
}) {
    const slides = useMemo(
        () => (hero.slides || []).filter((s) => s && s.enabled !== false),
        [hero.slides]
    );
    const [index, setIndex] = useState(0);
    const [paused, setPaused] = useState(false);
    const layout = hero.layout || (variant === 'editorial' ? 'studio' : 'standard');

    useEffect(() => {
        setIndex(0);
    }, [slides.length]);

    useEffect(() => {
        const current = slides[index];
        const videoPlaying =
            current?.media_type === 'video' ||
            !!(current?.video_url || current?.video_external) ||
            isVideoSrc(current?.image_url || current?.image_external || '');
        if (!hero.autoplay || paused || slides.length < 2 || videoPlaying) return undefined;
        const t = window.setInterval(() => {
            setIndex((i) => (i + 1) % slides.length);
        }, Math.max(2000, Number(hero.interval) || 5500));
        return () => window.clearInterval(t);
    }, [hero.autoplay, hero.interval, paused, slides, index]);

    if (!slides.length) return null;
    const slide = slides[index] || slides[0];
    const isMobile = previewDevice === 'mobile';
    const img =
        (isMobile && slide.image_mobile_url) ||
        slide.image_url ||
        slide.image_mobile_url ||
        FALLBACK;
    const height = isMobile ? hero.height_mobile || 560 : hero.height || 720;
    const overlayOpacity = (Number(slide.overlay_opacity ?? hero.overlay_opacity ?? 35) || 0) / 100;
    const overlayColor = slide.overlay_color || hero.overlay_color || '#000';
    const titleStyle = slide.title_style || hero.title_style || 'serif';
    const fit = slide.image_fit || hero.image_fit || (layout === 'studio' ? 'contain' : 'cover');
    const go = (dir) => {
        if (!slides.length) return;
        setIndex((i) => (i + dir + slides.length) % slides.length);
    };

    const hasCopy = !!(slide.title || slide.subtitle || slide.description || slide.footer_line || slide.cta1_text || slide.cta2_text);

    const content = (
        <div
            className={`lux-hero-copy is-${slide.align || 'center'}${layout === 'studio' ? ' is-studio' : ''} is-title-${titleStyle}`}
        >
            {slide.title ? (
                <h1 className="lux-hero-title" style={slide.heading_color ? { color: slide.heading_color } : undefined}>
                    {slide.title}
                </h1>
            ) : null}
            {slide.subtitle ? (
                <div className="lux-hero-kicker" style={slide.kicker_color ? { color: slide.kicker_color } : undefined}>
                    {slide.subtitle}
                </div>
            ) : null}
            {slide.description ? (
                <p className="lux-hero-desc" style={slide.description_color ? { color: slide.description_color } : undefined}>
                    {slide.description}
                </p>
            ) : null}
            {(slide.cta1_text || slide.cta2_text) && (
                <div
                    className="lux-hero-ctas"
                    style={{
                        gap: `${Number(hero.cta_gap) || (DISPLAY_CTA.has(slide.cta1_style) || DISPLAY_CTA.has(slide.cta2_style) ? 28 : 12)}px`,
                    }}
                >
                    <HeroCta slide={slide} n={1} typography={typography} colors={colors} fallbackUrl="/search" />
                    <HeroCta slide={slide} n={2} typography={typography} colors={colors} fallbackUrl="/search?sort_by=newest" />
                </div>
            )}
            {slide.footer_line ? (
                <div className="lux-hero-footer-line" style={slide.footer_color ? { color: slide.footer_color } : undefined}>
                    {slide.footer_line}
                </div>
            ) : null}
        </div>
    );

    if (variant === 'split') {
        const imageRight = (hero.split_side || 'image_right') === 'image_right';
        return (
            <section
                className={`lux-hero is-split${imageRight ? '' : ' is-flip'}`}
                style={{ minHeight: height }}
                onMouseEnter={() => hero.pause_on_hover && setPaused(true)}
                onMouseLeave={() => setPaused(false)}
            >
                <div className="lux-hero-split-text" style={{ background: slide.bg || '#111' }}>
                    {content}
                </div>
                <div className="lux-hero-split-media">
                    <HeroMedia slide={slide} img={img} fit={fit} isActive />
                </div>
                {hero.show_arrows !== false && slides.length > 1 ? (
                    <div className="lux-hero-arrows">
                        <button type="button" onClick={() => go(-1)} aria-label="Previous">
                            ‹
                        </button>
                        <button type="button" onClick={() => go(1)} aria-label="Next">
                            ›
                        </button>
                    </div>
                ) : null}
                {hero.show_dots !== false && slides.length > 1 ? (
                    <div className="lux-hero-dots">
                        {slides.map((s, i) => (
                            <button
                                key={s.id || i}
                                type="button"
                                className={i === index ? 'is-active' : ''}
                                onClick={() => setIndex(i)}
                                aria-label={`Slide ${i + 1}`}
                            />
                        ))}
                    </div>
                ) : null}
            </section>
        );
    }

    const body = (
        <section
            className={`lux-hero is-editorial is-${hero.transition || 'fade'}${layout === 'studio' ? ' is-studio' : ''}`}
            style={{ minHeight: height, background: slide.bg || '#000' }}
            onMouseEnter={() => hero.pause_on_hover && setPaused(true)}
            onMouseLeave={() => setPaused(false)}
        >
            <HeroMedia slide={slide} img={img} fit={fit} isActive />
            {overlayOpacity > 0 ? (
                <div className="lux-hero-overlay" style={{ background: overlayColor, opacity: overlayOpacity }} />
            ) : null}
            {hasCopy ? <div className={`lux-hero-inner${layout === 'studio' ? ' is-studio' : ''}`}>{content}</div> : null}
            {hero.show_arrows !== false && slides.length > 1 ? (
                <div className="lux-hero-arrows">
                    <button type="button" onClick={() => go(-1)} aria-label="Previous">
                        ‹
                    </button>
                    <button type="button" onClick={() => go(1)} aria-label="Next">
                        ›
                    </button>
                </div>
            ) : null}
            {hero.show_dots !== false && slides.length > 1 ? (
                <div className="lux-hero-dots">
                    {slides.map((s, i) => (
                        <button
                            key={s.id || i}
                            type="button"
                            className={i === index ? 'is-active' : ''}
                            onClick={() => setIndex(i)}
                            aria-label={`Slide ${i + 1}`}
                        />
                    ))}
                </div>
            ) : null}
        </section>
    );

    if (slide.clickable && slide.click_url) {
        return (
            <Link to={slide.click_url} className="lux-hero-clickable">
                {body}
            </Link>
        );
    }

    return body;
}
