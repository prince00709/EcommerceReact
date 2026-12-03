import React from 'react';
import { useSectionMotion } from './useSectionMotion';
import { resolvePublicUrl } from './mediaUrl';

export default function SectionShell({
    section,
    children,
    className = '',
    preview = false,
    selected = false,
    onSelect,
    motionEnabled = true,
}) {
    const layout = section.layout || {};
    const animation = section.animation || {};
    const ref = useSectionMotion(animation, motionEnabled && !preview);
    const bgImage = resolvePublicUrl(layout.bg_image_url || '');
    const bgVideo = resolvePublicUrl(layout.bg_video_url || layout.bg_video_external || '');
    const overlayOpacity = (Number(layout.overlay_opacity) || 0) / 100;
    const padY = preview ? Math.min(64, Number(layout.padding_y) || 64) : Number(layout.padding_y) || 96;
    const style = {
        '--ch-pad-y': `${padY}px`,
        '--ch-pad-y-m': `${Number(layout.padding_y_mobile) || 56}px`,
        '--ch-radius': `${Number(layout.radius) || 0}px`,
        background: layout.bg || undefined,
        color: layout.text_color || undefined,
        minHeight: layout.min_height ? `${layout.min_height}px` : layout.height === '100vh' ? '100vh' : undefined,
        height: layout.height && layout.height !== 'auto' && layout.height !== '100vh' ? layout.height : undefined,
    };

    return (
        <section
            ref={ref}
            id={section.id}
            className={`ch-section is-${section.type} is-width-${layout.width || 'full'}${selected ? ' is-selected' : ''} ${className}`}
            style={style}
            data-section-id={section.id}
            onClick={onSelect ? (e) => { e.stopPropagation(); onSelect(section.id); } : undefined}
        >
            {bgImage || bgVideo ? (
                <div className="ch-section-media" aria-hidden>
                    {bgVideo ? (
                        <video className="ch-section-video" src={bgVideo} muted loop playsInline autoPlay poster={bgImage || undefined} />
                    ) : (
                        <div className="ch-section-bg" data-parallax={layout.parallax || 0.2} style={{ backgroundImage: `url(${bgImage})` }} />
                    )}
                    {overlayOpacity > 0 ? (
                        <div className="ch-section-overlay" style={{ background: layout.overlay_color || '#000', opacity: overlayOpacity }} />
                    ) : null}
                </div>
            ) : null}
            <div className={`ch-section-inner${layout.width === 'contained' ? ' is-contained' : ''}`}>{children}</div>
        </section>
    );
}
