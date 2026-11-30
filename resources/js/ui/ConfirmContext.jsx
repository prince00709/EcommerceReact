import React, { createContext, useCallback, useContext, useMemo, useRef, useState } from 'react';

const ConfirmContext = createContext(null);

export function ConfirmProvider({ children }) {
    const [state, setState] = useState({
        open: false,
        title: '',
        message: '',
        confirmText: 'Confirm',
        cancelText: 'Cancel',
        tone: 'danger',
        loading: false,
    });
    const resolverRef = useRef(null);

    const close = useCallback((result) => {
        setState((s) => ({ ...s, open: false, loading: false }));
        if (resolverRef.current) {
            resolverRef.current(result);
            resolverRef.current = null;
        }
    }, []);

    const confirm = useCallback((options = {}) => {
        return new Promise((resolve) => {
            resolverRef.current = resolve;
            setState({
                open: true,
                title: options.title || 'Are you sure?',
                message: options.message || 'This action cannot be undone.',
                confirmText: options.confirmText || 'Confirm',
                cancelText: options.cancelText || 'Cancel',
                tone: options.tone || 'danger',
                loading: false,
            });
        });
    }, []);

    const setLoading = useCallback((loading) => {
        setState((s) => ({ ...s, loading: !!loading }));
    }, []);

    const value = useMemo(() => ({ confirm, setLoading }), [confirm, setLoading]);

    return (
        <ConfirmContext.Provider value={value}>
            {children}
            {state.open && (
                <div className="spa-confirm-overlay" role="dialog" aria-modal="true">
                    <div className="spa-confirm-card">
                        <div className={`spa-confirm-icon tone-${state.tone}`}>{state.tone === 'danger' ? '!' : '?'}</div>
                        <h3 className="spa-confirm-title">{state.title}</h3>
                        <p className="spa-confirm-message">{state.message}</p>
                        <div className="spa-confirm-actions">
                            <button type="button" className="btn btn-light" disabled={state.loading} onClick={() => close(false)}>
                                {state.cancelText}
                            </button>
                            <button
                                type="button"
                                className={`btn ${state.tone === 'danger' ? 'btn-danger' : 'btn-primary'}`}
                                disabled={state.loading}
                                onClick={() => close(true)}
                            >
                                {state.loading ? 'Please wait…' : state.confirmText}
                            </button>
                        </div>
                    </div>
                </div>
            )}
        </ConfirmContext.Provider>
    );
}

export function useConfirm() {
    const ctx = useContext(ConfirmContext);
    if (!ctx) throw new Error('useConfirm must be used within ConfirmProvider');
    return ctx;
}
