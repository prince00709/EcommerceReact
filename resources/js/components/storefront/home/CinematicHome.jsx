import React, { Suspense, lazy, useEffect, useMemo } from 'react';
import { renderHomeSection } from './sections';

const CinematicAtmosphere = lazy(() =>
    import('./CinematicCanvas').then((m) => ({ default: m.default }))
);

function deviceVisible(section, device) {
    const v = section.visibility || {};
    if (device === 'mobile') return v.mobile !== false;
    if (device === 'tablet') return v.tablet !== false;
    return v.desktop !== false;
}

export default function CinematicHome({
    design,
    catalog,
    onAdd,
    preview = false,
    previewDevice = 'desktop',
    selectedId = null,
    onSelectSection,
    motionEnabled,
}) {
    const theme = design?.theme || {};
    const sections = useMemo(
        () => (design?.sections || []).filter((s) => s && s.enabled !== false && deviceVisible(s, previewDevice)),
        [design?.sections, previewDevice]
    );
    const motion = motionEnabled ?? (design?.motion?.enabled !== false && !preview);
    const showAtmosphere = !preview && motion && design?.motion?.atmosphere !== false;

    useEffect(() => {
        if (preview) return undefined;
        document.body.classList.add('has-cinematic-home');
        return () => {
            document.body.classList.remove('has-cinematic-home', 'has-cinematic-hero');
        };
    }, [preview]);

    const style = {
        '--ch-bg': theme.bg || '#050505',
        '--ch-surface': theme.surface || '#0d0d0d',
        '--ch-text': theme.text || '#f5f5f5',
        '--ch-muted': theme.muted || 'rgba(255,255,255,0.68)',
        '--ch-accent': theme.accent || '#c9a227',
        '--ch-display': theme.font_display || '"Bodoni Moda", "Times New Roman", serif',
        '--ch-body': theme.font_body || '"Segoe UI", system-ui, sans-serif',
    };

    return (
        <div
            className={`ch-home${preview ? ' is-preview' : ''} is-device-${previewDevice}`}
            style={style}
            onClick={onSelectSection ? () => onSelectSection(null) : undefined}
        >
            {showAtmosphere ? (
                <Suspense fallback={null}>
                    <CinematicAtmosphere accent={theme.accent || '#c9a227'} />
                </Suspense>
            ) : null}

            {sections.map((section) =>
                renderHomeSection(section, {
                    catalog,
                    onAdd,
                    preview,
                    selected: selectedId === section.id,
                    onSelect: onSelectSection,
                    motionEnabled: motion,
                    accent: theme.accent || '#c9a227',
                })
            )}
            {!sections.length ? (
                <div className="ch-empty-home">
                    <p>No homepage sections enabled.</p>
                </div>
            ) : null}
        </div>
    );
}
