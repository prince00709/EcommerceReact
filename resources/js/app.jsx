import './bootstrap';
import React from 'react';
import { createRoot } from 'react-dom/client';
import { Toaster } from 'sonner';
import AppRouter from './router';
import { AuthProvider } from './context/AuthContext';
import { AppProvider } from './context/AppContext';
import { CartProvider } from './context/CartContext';
import { ConfirmProvider } from './ui/ConfirmContext';
import './spa.css';

function Root() {
    return (
        <AppProvider>
            <AuthProvider>
                <CartProvider>
                    <ConfirmProvider>
                        <AppRouter />
                        <Toaster
                            position="top-right"
                            richColors
                            closeButton
                            expand
                            toastOptions={{
                                className: 'spa-toast',
                                duration: 3500,
                            }}
                        />
                    </ConfirmProvider>
                </CartProvider>
            </AuthProvider>
        </AppProvider>
    );
}

const el = document.getElementById('root');
if (el) {
    createRoot(el).render(
        <React.StrictMode>
            <Root />
        </React.StrictMode>
    );
}
