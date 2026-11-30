import React from 'react';

export default function BootScreen({ label = 'Preparing admin…' }) {
    return (
        <div className="spa-boot-screen">
            <div className="spa-boot-card">
                <div className="spa-boot-mark">V</div>
                <div className="spa-boot-spinner" aria-hidden="true" />
                <div className="spa-boot-label">{label}</div>
                <div className="spa-boot-sub">Loading secure session & panel</div>
            </div>
        </div>
    );
}
