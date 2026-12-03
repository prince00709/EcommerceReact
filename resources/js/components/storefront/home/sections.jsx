import React, { Suspense, lazy, useState } from 'react';
import { Link } from 'react-router-dom';
import SectionShell from './SectionShell';
import { resolvePublicUrl } from './mediaUrl';
import { useMagnetic } from './useSectionMotion';
import { spa } from '../../../api/client';
import { notify } from '../../../ui/notify';

const CinematicHeroStage = lazy(() =>
    import('./CinematicCanvas').then((m) => ({ default: m.CinematicHeroStage }))
);
const CinematicProductStage = lazy(() =>
    import('./CinematicCanvas').then((m) => ({ default: m.CinematicProductStage }))
);

function Cta({ to, children, className = '', external = false }) {
    const mag = useMagnetic(12);
    if (!children) return null;
    const cls = `ch-btn ${className}`.trim();
    if (external) {
        return (
            <span ref={mag} className="ch-cta-mag">
                <a href={to || '#'} className={cls} target="_blank" rel="noreferrer">
                    {children}
                </a>
            </span>
        );
    }
    return (
        <span ref={mag} className="ch-cta-mag">
            <Link to={to || '/search'} className={cls}>
                {children}
            </Link>
        </span>
    );
}

function SectionHead({ kicker, title, subtitle, action, align = 'left' }) {
    return (
        <div className={`ch-head is-${align}`} data-reveal>
            <div className="ch-head-copy">
                {kicker ? <div className="ch-kicker">{kicker}</div> : null}
                {title ? <h2 className="ch-display">{title}</h2> : null}
                {subtitle ? <p className="ch-lede">{subtitle}</p> : null}
            </div>
            {action || null}
        </div>
    );
}

function productSource(catalog, source) {
    switch (source) {
        case 'todays_deal':
            return catalog?.todays_deal || [];
        case 'best_selling':
            return catalog?.best_selling || [];
        case 'newest':
            return catalog?.newest_products || [];
        case 'featured':
        default:
            return catalog?.featured_products || [];
    }
}

function priceOf(p) {
    return p?.main_price || p?.unit_price || p?.stroked_price || '';
}

function ChProduct({ product, onAdd, variant = 'grid' }) {
    if (!product) return null;
    const img = product.thumbnail || product.thumbnail_image || '/assets/img/placeholder.jpg';
    return (
        <article className={`ch-p is-${variant}`}>
            <Link to={`/product/${product.slug}`} className="ch-p-media">
                <img src={img} alt="" loading="lazy" />
                {product.has_discount ? <span className="ch-p-tag">Sale</span> : null}
            </Link>
            <div className="ch-p-body">
                <Link to={`/product/${product.slug}`} className="ch-p-name">
                    {product.name}
                </Link>
                <div className="ch-p-price">
                    {product.has_discount && product.stroked_price ? <s>{product.stroked_price}</s> : null}
                    <strong>{priceOf(product)}</strong>
                </div>
                {onAdd ? (
                    <button type="button" className="ch-p-add" onClick={() => onAdd(product)}>
                        Add to bag
                    </button>
                ) : null}
            </div>
        </article>
    );
}

export function HeroSection({ section, accent = '#c9a227', ...shell }) {
    const c = section.content || {};
    const style = c.hero_style || 'cinematic';
    const video = resolvePublicUrl(c.video_url || c.video_external || '');
    const image = resolvePublicUrl(c.image_url || '');
    const mobile = resolvePublicUrl(c.image_mobile_url || '');
    const three = section.three || {};
    const use3d = three.enabled || style === 'product_3d';

    return (
        <SectionShell section={section} className={`ch-hero is-${style}${use3d ? ' has-3d' : ''}`} {...shell}>
            <div className="ch-hero-stage">
                <div className="ch-hero-media" data-parallax="0.12">
                    {use3d ? (
                        <Suspense fallback={null}>
                            <CinematicHeroStage accent={accent} config={three} />
                        </Suspense>
                    ) : null}
                    {!use3d || c.media_type === 'video' || image ? (
                        c.media_type === 'video' && video && !use3d ? (
                            <video src={video} poster={image || undefined} muted loop playsInline autoPlay />
                        ) : !use3d ? (
                            <picture>
                                {mobile ? <source media="(max-width: 767px)" srcSet={mobile} /> : null}
                                <img
                                    src={
                                        image ||
                                        'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=2000&q=85'
                                    }
                                    alt=""
                                />
                            </picture>
                        ) : null
                    ) : null}
                </div>
                <div className="ch-hero-veil" />
                <div className={`ch-hero-copy is-${section.layout?.align || 'left'}`}>
                    {c.kicker ? (
                        <div className="ch-kicker" data-reveal>
                            {c.kicker}
                        </div>
                    ) : null}
                    {c.title ? (
                        <h1 className="ch-hero-title" data-reveal>
                            {c.title}
                        </h1>
                    ) : null}
                    {c.subtitle ? (
                        <p className="ch-hero-sub" data-reveal>
                            {c.subtitle}
                        </p>
                    ) : null}
                    <div className="ch-hero-actions" data-reveal>
                        <Cta to={c.cta1_url} className="is-solid">
                            {c.cta1_text}
                        </Cta>
                        <Cta to={c.cta2_url} className="is-line">
                            {c.cta2_text}
                        </Cta>
                    </div>
                </div>
                <div className="ch-hero-scroll" aria-hidden>
                    <span />
                </div>
            </div>
        </SectionShell>
    );
}

export function BrandStorySection({ section, accent = '#c9a227', ...shell }) {
    const c = section.content || {};
    const three = section.three || {};
    return (
        <SectionShell section={section} className={`ch-story${three.enabled ? ' has-3d' : ''}`} {...shell}>
            {three.enabled ? (
                <Suspense fallback={null}>
                    <CinematicHeroStage accent={accent} config={three} className="is-story-bg" />
                </Suspense>
            ) : null}
            <div className="ch-story-layout">
                <div className="ch-story-aside">
                    <div className="ch-story-rule" data-reveal />
                    {c.kicker ? (
                        <div className="ch-kicker" data-reveal>
                            {c.kicker}
                        </div>
                    ) : null}
                    {c.eyebrow ? (
                        <div className="ch-eyebrow" data-reveal>
                            {c.eyebrow}
                        </div>
                    ) : null}
                    <h2 className="ch-display" data-reveal>
                        {c.title}
                    </h2>
                    <p className="ch-lede" data-reveal>
                        {c.body}
                    </p>
                    {(c.points || []).length ? (
                        <ul className="ch-checklist" data-stagger>
                            {c.points.map((p) => (
                                <li key={p}>{p}</li>
                            ))}
                        </ul>
                    ) : null}
                    {(c.stats || []).length ? (
                        <div className="ch-metrics" data-stagger>
                            {c.stats.map((s) => (
                                <div key={s.label} className="ch-metric">
                                    <div className="ch-metric-v">{s.value}</div>
                                    <div className="ch-metric-l">{s.label}</div>
                                </div>
                            ))}
                        </div>
                    ) : null}
                    <div className="ch-hero-actions" data-reveal>
                        <Cta to={c.cta_url} className="is-solid">
                            {c.cta_text}
                        </Cta>
                        <Cta to={c.cta2_url} className="is-line">
                            {c.cta2_text}
                        </Cta>
                    </div>
                </div>
                <div className="ch-story-visual" data-stagger>
                    <figure className="ch-story-shot is-a" data-parallax="0.18">
                        <img src={resolvePublicUrl(c.image_url)} alt="" />
                        {c.image_caption ? <figcaption>{c.image_caption}</figcaption> : null}
                    </figure>
                    <figure className="ch-story-shot is-b" data-parallax="0.28">
                        <img src={resolvePublicUrl(c.image_secondary_url || c.image_url)} alt="" />
                    </figure>
                </div>
            </div>
        </SectionShell>
    );
}

export function CategoriesSection({ section, catalog, ...shell }) {
    const c = section.content || {};
    const cats = (catalog?.featured_categories || []).slice(0, Number(c.limit) || 8);
    return (
        <SectionShell section={section} className="ch-cats" {...shell}>
            <SectionHead
                kicker={c.kicker}
                title={c.title}
                subtitle={c.subtitle}
                action={
                    c.view_all_url ? (
                        <Link className="ch-text-link" to={c.view_all_url}>
                            {c.view_all_text || 'View all'}
                        </Link>
                    ) : null
                }
            />
            <div className="ch-bento" data-stagger>
                {cats.map((cat, i) => (
                    <Link
                        key={cat.id}
                        to={`/category/${cat.slug}`}
                        className={`ch-bento-tile is-span-${i === 0 ? 'lg' : i === 1 || i === 2 ? 'md' : 'sm'}`}
                    >
                        <div className="ch-bento-media">
                            {cat.banner ? <img src={cat.banner} alt="" /> : <div className="ch-bento-fallback" />}
                        </div>
                        <div className="ch-bento-meta">
                            <span className="ch-bento-idx">{String(i + 1).padStart(2, '0')}</span>
                            <span className="ch-bento-name">{cat.name}</span>
                            <span className="ch-bento-go">Shop</span>
                        </div>
                    </Link>
                ))}
                {!cats.length ? <div className="ch-empty">No categories yet</div> : null}
            </div>
        </SectionShell>
    );
}

export function ProductsSection({ section, catalog, onAdd, accent = '#c9a227', ...shell }) {
    const c = section.content || {};
    const products = productSource(catalog, c.source).slice(0, Number(c.limit) || 8);
    const [lead, ...rest] = products;
    const three = section.three || {};
    return (
        <SectionShell section={section} className={`ch-shop${three.enabled ? ' has-3d' : ''}`} {...shell}>
            <SectionHead
                kicker={c.kicker}
                title={c.title}
                subtitle={c.subtitle}
                action={
                    c.view_all_url ? (
                        <Link className="ch-text-link" to={c.view_all_url}>
                            {c.view_all_text || 'View all'}
                        </Link>
                    ) : null
                }
            />
            <div className="ch-shop-layout">
                {lead ? (
                    <div className="ch-shop-lead" data-reveal>
                        {three.enabled ? (
                            <div className="ch-shop-3d">
                                <Suspense fallback={null}>
                                    <CinematicProductStage
                                        imageUrl={lead.thumbnail || lead.thumbnail_image}
                                        accent={accent}
                                        config={three}
                                    />
                                </Suspense>
                                <div className="ch-shop-3d-meta">
                                    <ChProduct product={lead} onAdd={onAdd} variant="feature" />
                                </div>
                            </div>
                        ) : (
                            <ChProduct product={lead} onAdd={onAdd} variant="feature" />
                        )}
                    </div>
                ) : null}
                <div className="ch-shop-grid" data-stagger>
                    {rest.map((p) => (
                        <ChProduct key={p.id} product={p} onAdd={onAdd} />
                    ))}
                    {!products.length ? <div className="ch-empty">No products in this edit yet</div> : null}
                </div>
            </div>
        </SectionShell>
    );
}

export function PromoSection({ section, catalog, onAdd, accent = '#c9a227', ...shell }) {
    const c = section.content || {};
    const image = resolvePublicUrl(c.image_url || '');
    const deals = productSource(catalog, c.product_source || 'todays_deal').slice(0, 3);
    const three = section.three || {};
    return (
        <SectionShell section={section} className={`ch-promo${three.enabled ? ' has-3d' : ''}`} {...shell}>
            {three.enabled ? (
                <Suspense fallback={null}>
                    <CinematicHeroStage accent={accent} config={three} className="is-story-bg" />
                </Suspense>
            ) : null}
            <div className="ch-promo-split">
                <div className="ch-promo-panel">
                    {c.badge ? (
                        <div className="ch-chip" data-reveal>
                            {c.badge}
                        </div>
                    ) : null}
                    {c.kicker ? (
                        <div className="ch-kicker" data-reveal>
                            {c.kicker}
                        </div>
                    ) : null}
                    <h2 className="ch-display is-xl" data-reveal>
                        {c.title}
                    </h2>
                    <p className="ch-lede" data-reveal>
                        {c.subtitle || c.body}
                    </p>
                    {(c.bullets || []).length ? (
                        <ul className="ch-checklist" data-stagger>
                            {c.bullets.map((b) => (
                                <li key={b}>{b}</li>
                            ))}
                        </ul>
                    ) : null}
                    <div className="ch-hero-actions" data-reveal>
                        <Cta to={c.cta_url} className="is-solid">
                            {c.cta_text}
                        </Cta>
                        <Cta to={c.cta2_url} className="is-line">
                            {c.cta2_text}
                        </Cta>
                    </div>
                </div>
                <div className="ch-promo-stage">
                    <div className="ch-promo-bg" style={image ? { backgroundImage: `url(${image})` } : undefined} />
                    <div className="ch-promo-cards" data-stagger>
                        {deals.map((p) => (
                            <ChProduct key={p.id} product={p} onAdd={onAdd} variant="compact" />
                        ))}
                    </div>
                </div>
            </div>
        </SectionShell>
    );
}

export function NewArrivalsSection({ section, catalog, onAdd, ...shell }) {
    const c = section.content || {};
    const products = productSource(catalog, c.source || 'newest').slice(0, Number(c.limit) || 10);
    return (
        <SectionShell section={section} className="ch-arrivals" {...shell}>
            <SectionHead
                kicker={c.kicker}
                title={c.title}
                subtitle={c.subtitle}
                action={
                    c.view_all_url ? (
                        <Link className="ch-text-link" to={c.view_all_url}>
                            {c.view_all_text || 'View all'}
                        </Link>
                    ) : null
                }
            />
            <div className="ch-magazine" data-stagger>
                {products.map((p, i) => (
                    <article key={p.id} className="ch-mag-item">
                        <div className="ch-mag-num">{String(i + 1).padStart(2, '0')}</div>
                        <Link to={`/product/${p.slug}`} className="ch-mag-media">
                            <img src={p.thumbnail || p.thumbnail_image} alt="" loading="lazy" />
                        </Link>
                        <div className="ch-mag-copy">
                            <Link to={`/product/${p.slug}`} className="ch-mag-title">
                                {p.name}
                            </Link>
                            <div className="ch-p-price">
                                <strong>{priceOf(p)}</strong>
                            </div>
                            {onAdd ? (
                                <button type="button" className="ch-p-add" onClick={() => onAdd(p)}>
                                    Add to bag
                                </button>
                            ) : null}
                        </div>
                    </article>
                ))}
            </div>
        </SectionShell>
    );
}

export function EditorialSection({ section, ...shell }) {
    const c = section.content || {};
    return (
        <SectionShell section={section} className="ch-editorial" {...shell}>
            <div className="ch-ed-wrap">
                <div className="ch-ed-media is-tall" data-parallax="0.2">
                    <img src={resolvePublicUrl(c.image_left_url)} alt="" />
                    {c.caption_left ? <span>{c.caption_left}</span> : null}
                </div>
                <div className="ch-ed-center">
                    {c.kicker ? (
                        <div className="ch-kicker" data-reveal>
                            {c.kicker}
                        </div>
                    ) : null}
                    <h2 className="ch-display" data-reveal>
                        {c.title}
                    </h2>
                    <p className="ch-lede is-center" data-reveal>
                        {c.body}
                    </p>
                    {c.quote ? (
                        <blockquote className="ch-pullquote" data-reveal>
                            {c.quote}
                        </blockquote>
                    ) : null}
                    <div className="ch-hero-actions is-center" data-reveal>
                        <Cta to={c.cta_url} className="is-solid">
                            {c.cta_text}
                        </Cta>
                        <Cta to={c.cta2_url} className="is-line">
                            {c.cta2_text}
                        </Cta>
                    </div>
                </div>
                <div className="ch-ed-stack">
                    <div className="ch-ed-media is-short" data-parallax="0.32">
                        <img src={resolvePublicUrl(c.image_right_url)} alt="" />
                        {c.caption_right ? <span>{c.caption_right}</span> : null}
                    </div>
                    <div className="ch-ed-rule" aria-hidden />
                </div>
            </div>
        </SectionShell>
    );
}

export function CollectionsSection({ section, ...shell }) {
    const c = section.content || {};
    const items = c.items || [];
    return (
        <SectionShell section={section} className="ch-collections" {...shell}>
            <SectionHead kicker={c.kicker} title={c.title} subtitle={c.subtitle} />
            <div className="ch-col-rows" data-stagger>
                {items.map((item, i) => (
                    <Link
                        key={`${item.title}-${i}`}
                        to={item.url || '/search'}
                        className={`ch-col-row is-${i % 2 === 0 ? 'ltr' : 'rtl'}`}
                    >
                        <div className="ch-col-visual">
                            <img src={resolvePublicUrl(item.image_url)} alt="" />
                        </div>
                        <div className="ch-col-copy">
                            <div className="ch-col-idx">{String(i + 1).padStart(2, '0')}</div>
                            {item.subtitle ? <div className="ch-eyebrow">{item.subtitle}</div> : null}
                            <h3 className="ch-col-title">{item.title}</h3>
                            {item.text ? <p className="ch-lede">{item.text}</p> : null}
                            <span className="ch-text-link">Enter collection</span>
                        </div>
                    </Link>
                ))}
            </div>
        </SectionShell>
    );
}

export function TrustSection({ section, ...shell }) {
    const c = section.content || {};
    return (
        <SectionShell section={section} className="ch-trust" {...shell}>
            <SectionHead kicker={c.kicker} title={c.title} subtitle={c.subtitle} align="center" />
            <div className="ch-trust-strip" data-stagger>
                {(c.items || []).map((item, i) => (
                    <div key={i} className="ch-trust-cell">
                        {item.stat ? <div className="ch-trust-stat">{item.stat}</div> : <div className="ch-trust-dot" />}
                        <div className="ch-trust-title">{item.title}</div>
                        <p>{item.text}</p>
                    </div>
                ))}
            </div>
        </SectionShell>
    );
}

export function NewsletterSection({ section, preview, ...shell }) {
    const c = section.content || {};
    const [email, setEmail] = useState('');
    const [busy, setBusy] = useState(false);
    const onSubmit = async (e) => {
        e.preventDefault();
        if (preview) return;
        if (!email.trim()) return;
        setBusy(true);
        try {
            await spa.subscribe({ email: email.trim() });
            notify.success('Subscribed');
            setEmail('');
        } catch (err) {
            notify.error(err);
        } finally {
            setBusy(false);
        }
    };
    return (
        <SectionShell section={section} className="ch-news" {...shell}>
            <div className="ch-news-card">
                <div className="ch-news-copy">
                    {c.kicker ? (
                        <div className="ch-kicker" data-reveal>
                            {c.kicker}
                        </div>
                    ) : null}
                    <h2 className="ch-display" data-reveal>
                        {c.title}
                    </h2>
                    <p className="ch-lede" data-reveal>
                        {c.subtitle || c.body}
                    </p>
                    {(c.perks || []).length ? (
                        <ul className="ch-checklist" data-stagger>
                            {c.perks.map((p) => (
                                <li key={p}>{p}</li>
                            ))}
                        </ul>
                    ) : null}
                </div>
                <form className="ch-news-form" data-reveal onSubmit={onSubmit}>
                    <label className="ch-news-label" htmlFor={`news-${section.id}`}>
                        Email address
                    </label>
                    <input
                        id={`news-${section.id}`}
                        type="email"
                        value={email}
                        onChange={(e) => setEmail(e.target.value)}
                        placeholder={c.placeholder || 'you@studio.com'}
                        required={!preview}
                    />
                    <button type="submit" className="ch-btn is-solid" disabled={busy}>
                        {c.button_text || 'Subscribe'}
                    </button>
                    {c.fineprint ? <p className="ch-fine">{c.fineprint}</p> : null}
                </form>
            </div>
        </SectionShell>
    );
}

export function SocialSection({ section, ...shell }) {
    const c = section.content || {};
    const external = /^https?:\/\//i.test(c.cta_url || '');
    return (
        <SectionShell section={section} className="ch-social" {...shell}>
            <SectionHead
                kicker={c.kicker}
                title={c.title}
                subtitle={c.subtitle}
                action={
                    c.cta_text ? (
                        <Cta to={c.cta_url} external={external} className="is-line">
                            {c.cta_text}
                        </Cta>
                    ) : null
                }
            />
            <div className="ch-feed" data-stagger>
                {(c.images || []).map((src, i) => (
                    <figure key={i} className={`ch-feed-shot is-r${(i % 5) + 1}`}>
                        <img src={resolvePublicUrl(src)} alt="" loading="lazy" />
                    </figure>
                ))}
            </div>
        </SectionShell>
    );
}

export function CustomSection({ section, ...shell }) {
    const c = section.content || {};
    return (
        <SectionShell section={section} className="ch-custom" {...shell}>
            <div className="ch-custom-panel">
                {c.title ? (
                    <h2 className="ch-display" data-reveal>
                        {c.title}
                    </h2>
                ) : null}
                {c.body ? (
                    <p className="ch-lede" data-reveal>
                        {c.body}
                    </p>
                ) : null}
                {c.image_url ? (
                    <div className="ch-custom-media" data-reveal>
                        <img src={resolvePublicUrl(c.image_url)} alt="" />
                    </div>
                ) : null}
                {c.cta_text ? (
                    <div data-reveal>
                        <Cta to={c.cta_url} className="is-solid">
                            {c.cta_text}
                        </Cta>
                    </div>
                ) : null}
            </div>
        </SectionShell>
    );
}

const MAP = {
    hero: HeroSection,
    brand_story: BrandStorySection,
    categories: CategoriesSection,
    products: ProductsSection,
    promo: PromoSection,
    new_arrivals: NewArrivalsSection,
    editorial: EditorialSection,
    collections: CollectionsSection,
    trust: TrustSection,
    newsletter: NewsletterSection,
    social: SocialSection,
    custom: CustomSection,
};

export function renderHomeSection(section, props) {
    const Comp = MAP[section.type] || CustomSection;
    return <Comp key={section.id} section={section} {...props} />;
}
