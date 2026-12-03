import React from 'react';

export default function BootScreen({ label = 'Preparing admin…' }) {
    return (
        <div
            className="spa-boot-screen"
            style={{
                minHeight: '100vh',
                display: 'flex',
                alignItems: 'center',
                justifyContent: 'center',
                background: '#0f1218',
                padding: 24,
            }}
        >
            <div
                className="spa-boot-card"
                style={{
                    width: 'min(380px, 100%)',
                    background: 'rgba(255,255,255,0.04)',
                    border: '1px solid rgba(255,255,255,0.08)',
                    borderRadius: 18,
                    padding: '2rem 1.5rem',
                    textAlign: 'center',
                    color: '#fff',
                }}
            >
                <div
                    className="spa-boot-mark"
                    style={{
                        width: 52,
                        height: 52,
                        margin: '0 auto 1rem',
                        borderRadius: 14,
                        display: 'flex',
                        alignItems: 'center',
                        justifyContent: 'center',
                        fontWeight: 800,
                        fontSize: '1.35rem',
                        background: 'linear-gradient(135deg, #009ef7, #8f60ee)',
                    }}
                >
                    V
                </div>
                <div
                    className="spa-boot-spinner"
                    aria-hidden="true"
                    style={{
                        width: 34,
                        height: 34,
                        margin: '0 auto 1rem',
                        borderRadius: '50%',
                        border: '3px solid rgba(255,255,255,0.15)',
                        borderTopColor: '#009ef7',
                        animation: 'spa-spin 0.8s linear infinite',
                    }}
                />
                <div className="spa-boot-label" style={{ fontSize: '1rem', fontWeight: 700 }}>
                    {label}
                </div>
                <div className="spa-boot-sub" style={{ marginTop: '0.35rem', fontSize: 12, color: 'rgba(255,255,255,0.55)' }}>
                    Checking your session…
                </div>
            </div>
        </div>
    );
}
