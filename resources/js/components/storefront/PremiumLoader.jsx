import React from 'react';

/** Deprecated — storefront no longer shows a loading screen. Kept for safe imports. */
export default function PremiumLoader() {
    return null;
}

export class HomeErrorBoundary extends React.Component {
    constructor(props) {
        super(props);
        this.state = { error: null };
    }

    static getDerivedStateFromError(error) {
        return { error };
    }

    componentDidCatch(error) {
        // Keep chrome visible; surface a calm recovery UI.
        console.error('Homepage render failed', error);
        try {
            window.__homeRenderError = String(error?.stack || error?.message || error);
        } catch {
            /* ignore */
        }
    }

    render() {
        if (this.state.error) {
            const detail = String(this.state.error?.message || this.state.error || '');
            return (
                <div className="ch-home-error">
                    <div className="ch-kicker">Studio</div>
                    <h2 className="ch-display">Something interrupted the homepage</h2>
                    <p className="ch-body is-wide">Refresh to reload the edit. Your header and cart are still available.</p>
                    {detail ? <pre className="ch-error-detail">{detail}</pre> : null}
                    <button type="button" className="ch-btn is-line" onClick={() => window.location.reload()}>
                        Refresh page
                    </button>
                </div>
            );
        }
        return this.props.children;
    }
}
