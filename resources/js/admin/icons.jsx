import React from 'react';

function I({ children, size = 18 }) {
    return (
        <svg
            xmlns="http://www.w3.org/2000/svg"
            width={size}
            height={size}
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            strokeWidth="1.75"
            strokeLinecap="round"
            strokeLinejoin="round"
            aria-hidden="true"
        >
            {children}
        </svg>
    );
}

/** Stroke icons for modern React admin sidenav (currentColor). */
export const AdminIcons = {
    dashboard: (
        <I>
            <rect x="3" y="3" width="7" height="7" rx="1.5" />
            <rect x="14" y="3" width="7" height="7" rx="1.5" />
            <rect x="14" y="14" width="7" height="7" rx="1.5" />
            <rect x="3" y="14" width="7" height="7" rx="1.5" />
        </I>
    ),
    products: (
        <I>
            <path d="M21 8H3v11a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8Z" />
            <path d="M21 8V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v2" />
            <path d="M12 12v4" />
        </I>
    ),
    sales: (
        <I>
            <path d="M4 20V10" />
            <path d="M10 20V4" />
            <path d="M16 20v-7" />
            <path d="M22 20V8" />
        </I>
    ),
    refunds: (
        <I>
            <path d="M3 12a9 9 0 1 0 3-6.7" />
            <path d="M3 4v5h5" />
            <path d="M12 8v4l3 2" />
        </I>
    ),
    customers: (
        <I>
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
        </I>
    ),
    sellers: (
        <I>
            <path d="M3 9h18l-1.5 11h-15L3 9Z" />
            <path d="M8 9V6a4 4 0 0 1 8 0v3" />
        </I>
    ),
    uploads: (
        <I>
            <path d="M12 16V5" />
            <path d="m8 9 4-4 4 4" />
            <path d="M4 19h16" />
        </I>
    ),
    reports: (
        <I>
            <path d="M3 3v18h18" />
            <path d="M7 14l4-4 3 3 5-6" />
        </I>
    ),
    blog: (
        <I>
            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z" />
            <path d="M8 7h8" />
            <path d="M8 11h6" />
        </I>
    ),
    marketing: (
        <I>
            <path d="m3 11 18-5v12L3 13v-2Z" />
            <path d="M11.6 16.8a3 3 0 1 1-5.8-1.6" />
        </I>
    ),
    support: (
        <I>
            <circle cx="12" cy="12" r="9" />
            <path d="M9.1 9a3 3 0 0 1 5.8 1c0 2-3 2.5-3 4" />
            <path d="M12 17h.01" />
        </I>
    ),
    otp: (
        <I>
            <rect x="5" y="2" width="14" height="20" rx="2" />
            <path d="M12 18h.01" />
        </I>
    ),
    payments: (
        <I>
            <rect x="2" y="5" width="20" height="14" rx="2" />
            <path d="M2 10h20" />
            <path d="M6 15h4" />
        </I>
    ),
    website: (
        <I>
            <circle cx="12" cy="12" r="9" />
            <path d="M3 12h18" />
            <path d="M12 3a14 14 0 0 1 0 18" />
            <path d="M12 3a14 14 0 0 0 0 18" />
        </I>
    ),
    settings: (
        <I>
            <circle cx="12" cy="12" r="3" />
            <path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1Z" />
        </I>
    ),
    staff: (
        <I>
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
        </I>
    ),
    system: (
        <I>
            <rect x="2" y="3" width="20" height="14" rx="2" />
            <path d="M8 21h8" />
            <path d="M12 17v4" />
        </I>
    ),
    add: (
        <I>
            <circle cx="12" cy="12" r="9" />
            <path d="M12 8v8" />
            <path d="M8 12h8" />
        </I>
    ),
    list: (
        <I>
            <path d="M8 6h13" />
            <path d="M8 12h13" />
            <path d="M8 18h13" />
            <path d="M3 6h.01" />
            <path d="M3 12h.01" />
            <path d="M3 18h.01" />
        </I>
    ),
    group: (
        <I>
            <rect x="3" y="3" width="7" height="7" rx="1" />
            <rect x="14" y="3" width="7" height="7" rx="1" />
            <rect x="3" y="14" width="7" height="7" rx="1" />
            <path d="M14 17h7" />
            <path d="M17.5 14v7" />
        </I>
    ),
    house: (
        <I>
            <path d="M3 10.5 12 3l9 7.5" />
            <path d="M5 9.5V20h14V9.5" />
        </I>
    ),
    import: (
        <I>
            <path d="M12 3v12" />
            <path d="m8 11 4 4 4-4" />
            <path d="M4 19h16" />
        </I>
    ),
    export: (
        <I>
            <path d="M12 15V3" />
            <path d="m8 7 4-4 4 4" />
            <path d="M4 19h16" />
        </I>
    ),
    feed: (
        <I>
            <path d="M4 11a9 9 0 0 1 9 9" />
            <path d="M4 4a16 16 0 0 1 16 16" />
            <circle cx="5" cy="19" r="1" />
        </I>
    ),
    category: (
        <I>
            <path d="m12 2 3 7h7l-5.5 4.5L18 21l-6-4-6 4 1.5-7.5L2 9h7Z" />
        </I>
    ),
    discount: (
        <I>
            <path d="m9 14 6-6" />
            <circle cx="8.5" cy="8.5" r="1.5" />
            <circle cx="15.5" cy="15.5" r="1.5" />
            <path d="M4 6.5A2.5 2.5 0 0 1 6.5 4H17a3 3 0 0 1 3 3v10.5A2.5 2.5 0 0 1 17.5 20H7a3 3 0 0 1-3-3Z" />
        </I>
    ),
    brand: (
        <I>
            <path d="M20.6 5.6a2 2 0 0 0-2.8 0L7 16.4 3.5 17l.6-3.5L15.4 2.2a2 2 0 0 1 2.8 0l2.4 2.4a2 2 0 0 1 0 2.8Z" />
            <path d="m14 5 5 5" />
        </I>
    ),
    attribute: (
        <I>
            <path d="M4 7h16" />
            <path d="M4 12h10" />
            <path d="M4 17h7" />
            <circle cx="18" cy="12" r="2" />
            <circle cx="15" cy="17" r="2" />
        </I>
    ),
    color: (
        <I>
            <circle cx="13.5" cy="6.5" r="2.5" />
            <circle cx="17.5" cy="10.5" r="2.5" />
            <circle cx="8.5" cy="7.5" r="2.5" />
            <circle cx="6.5" cy="12.5" r="2.5" />
            <path d="M12 22a8 8 0 0 0 7.5-10.5" />
        </I>
    ),
    size: (
        <I>
            <path d="M21 3H8l-5 9 5 9h13" />
            <path d="M10 8h8" />
            <path d="M9 12h9" />
            <path d="M10 16h7" />
        </I>
    ),
    ruler: (
        <I>
            <path d="M21.3 8.7 8.7 21.3a2 2 0 0 1-2.8 0L2.7 18a2 2 0 0 1 0-2.8L15.3 2.7a2 2 0 0 1 2.8 0l3.2 3.2a2 2 0 0 1 0 2.8Z" />
            <path d="m7.5 14.5 2 2" />
            <path d="m10.5 11.5 2 2" />
            <path d="m13.5 8.5 2 2" />
        </I>
    ),
    warranty: (
        <I>
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
            <path d="m9 12 2 2 4-4" />
        </I>
    ),
    review: (
        <I>
            <path d="m12 2 2.4 6.8H22l-5.6 4.3 2.1 7L12 16.4 5.5 20.1l2.1-7L2 8.8h7.6Z" />
        </I>
    ),
    orders: (
        <I>
            <path d="M6 2h12l2 5H4l2-5Z" />
            <path d="M4 7v13a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1V7" />
            <path d="M9 11h6" />
        </I>
    ),
    unpaid: (
        <I>
            <circle cx="12" cy="12" r="9" />
            <path d="M12 7v5l3 2" />
        </I>
    ),
    check: (
        <I>
            <circle cx="12" cy="12" r="9" />
            <path d="m8.5 12.5 2.5 2.5 4.5-5" />
        </I>
    ),
    close: (
        <I>
            <circle cx="12" cy="12" r="9" />
            <path d="m15 9-6 6" />
            <path d="m9 9 6 6" />
        </I>
    ),
    config: (
        <I>
            <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
            <path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 0 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 0 1-4 0v-.1a1.7 1.7 0 0 0-1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 0 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 0 1 0-4h.1a1.7 1.7 0 0 0 1.5-1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 0 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 0 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 0 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9c.3.6.9 1 1.5 1H21a2 2 0 0 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1Z" />
        </I>
    ),
    rating: (
        <I>
            <path d="m12 2 2.4 6.8H22l-5.6 4.3 2.1 7L12 16.4 5.5 20.1l2.1-7L2 8.8h7.6Z" />
        </I>
    ),
    payout: (
        <I>
            <path d="M12 2v20" />
            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
        </I>
    ),
    commission: (
        <I>
            <circle cx="12" cy="12" r="9" />
            <path d="M12 7v10" />
            <path d="M9.5 9.5c0-1.2 1.1-2 2.5-2s2.5.8 2.5 2-1 1.7-2.5 2-2.5.8-2.5 2 1.1 2 2.5 2 2.5-.8 2.5-2" />
        </I>
    ),
    package: (
        <I>
            <path d="m16.5 9.4-9-5.2" />
            <path d="M21 16V8a2 2 0 0 0-1-1.7l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.7l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
            <path d="M3.3 7 12 12l8.7-5" />
            <path d="M12 22V12" />
        </I>
    ),
    form: (
        <I>
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z" />
            <path d="M14 2v6h6" />
            <path d="M8 13h8" />
            <path d="M8 17h6" />
        </I>
    ),
    chart: (
        <I>
            <path d="M3 3v18h18" />
            <path d="M7 16v-5" />
            <path d="M12 16V8" />
            <path d="M17 16v-9" />
        </I>
    ),
    stock: (
        <I>
            <path d="M21 16V8a2 2 0 0 0-1-1.7l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.7l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
            <path d="M3.3 7 12 12l8.7-5" />
            <path d="M12 22V12" />
        </I>
    ),
    wishlist: (
        <I>
            <path d="M19 14c1.5-1.4 2.5-3.2 2.5-5.2A4.8 4.8 0 0 0 12 6.5 4.8 4.8 0 0 0 2.5 8.8c0 2 1 3.8 2.5 5.2L12 21Z" />
        </I>
    ),
    search: (
        <I>
            <circle cx="11" cy="11" r="7" />
            <path d="m20 20-3.5-3.5" />
        </I>
    ),
    wallet: (
        <I>
            <path d="M20 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2Z" />
            <path d="M16 14h.01" />
            <path d="M2 10h20" />
            <path d="M6 7V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v2" />
        </I>
    ),
    post: (
        <I>
            <path d="M12 20h9" />
            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z" />
        </I>
    ),
    flash: (
        <I>
            <path d="M13 2 4 14h7l-1 8 9-12h-7l1-8Z" />
        </I>
    ),
    popup: (
        <I>
            <rect x="3" y="5" width="18" height="14" rx="2" />
            <path d="M8 9h8" />
            <path d="M8 13h5" />
        </I>
    ),
    alert: (
        <I>
            <path d="m10.3 3.9-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.7-3.1l-8-14a2 2 0 0 0-3.4 0Z" />
            <path d="M12 9v4" />
            <path d="M12 17h.01" />
        </I>
    ),
    email: (
        <I>
            <rect x="2" y="4" width="20" height="16" rx="2" />
            <path d="m22 7-10 7L2 7" />
        </I>
    ),
    newsletter: (
        <I>
            <path d="M4 4h16v16H4Z" />
            <path d="M4 8h16" />
            <path d="M8 4v4" />
            <path d="M8 12h8" />
            <path d="M8 16h5" />
        </I>
    ),
    bell: (
        <I>
            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9" />
            <path d="M10.3 21a1.9 1.9 0 0 0 3.4 0" />
        </I>
    ),
    sms: (
        <I>
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2Z" />
            <path d="M8 9h8" />
            <path d="M8 13h5" />
        </I>
    ),
    subscribers: (
        <I>
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path d="M22 11h-6" />
            <path d="M19 8v6" />
        </I>
    ),
    coupon: (
        <I>
            <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z" />
            <path d="M13 5v2" />
            <path d="M13 17v2" />
            <path d="M13 11v2" />
        </I>
    ),
    ticket: (
        <I>
            <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z" />
            <path d="M13 5v14" />
        </I>
    ),
    chat: (
        <I>
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2Z" />
        </I>
    ),
    query: (
        <I>
            <circle cx="12" cy="12" r="9" />
            <path d="M9.1 9a3 3 0 0 1 5.8 1c0 2-3 2.5-3 4" />
            <path d="M12 17h.01" />
        </I>
    ),
    contact: (
        <I>
            <path d="M16 2H8a2 2 0 0 0-2 2v16l4-2 4 2 4-2 4 2V4a2 2 0 0 0-2-2Z" />
            <path d="M9 8h6" />
            <path d="M9 12h6" />
        </I>
    ),
    phone: (
        <I>
            <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.8.6 2.6a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.5-1.1a2 2 0 0 1 2.1-.4c.8.3 1.7.5 2.6.6a2 2 0 0 1 1.7 2Z" />
        </I>
    ),
    template: (
        <I>
            <rect x="3" y="3" width="18" height="18" rx="2" />
            <path d="M3 9h18" />
            <path d="M9 21V9" />
        </I>
    ),
    creditCard: (
        <I>
            <rect x="2" y="5" width="20" height="14" rx="2" />
            <path d="M2 10h20" />
        </I>
    ),
    offline: (
        <I>
            <path d="M12 20h.01" />
            <path d="M8.5 16.4a5 5 0 0 1 7 0" />
            <path d="M5 13a9 9 0 0 1 3-2.2" />
            <path d="M2 8.8A15 15 0 0 1 6 6.2" />
            <path d="M16 6.2a15 15 0 0 1 6 2.6" />
            <path d="M19 13a9 9 0 0 0-1.5-1.4" />
            <path d="m2 2 20 20" />
        </I>
    ),
    home: (
        <I>
            <path d="m3 10 9-7 9 7" />
            <path d="M5 9v11h14V9" />
        </I>
    ),
    layout: (
        <I>
            <rect x="3" y="3" width="18" height="18" rx="2" />
            <path d="M3 9h18" />
            <path d="M9 21V9" />
        </I>
    ),
    element: (
        <I>
            <rect x="3" y="3" width="7" height="7" rx="1" />
            <rect x="14" y="3" width="7" height="7" rx="1" />
            <rect x="14" y="14" width="7" height="7" rx="1" />
            <rect x="3" y="14" width="7" height="7" rx="1" />
        </I>
    ),
    header: (
        <I>
            <rect x="3" y="4" width="18" height="16" rx="2" />
            <path d="M3 8h18" />
        </I>
    ),
    footer: (
        <I>
            <rect x="3" y="4" width="18" height="16" rx="2" />
            <path d="M3 16h18" />
        </I>
    ),
    page: (
        <I>
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z" />
            <path d="M14 2v6h6" />
        </I>
    ),
    appearance: (
        <I>
            <circle cx="12" cy="12" r="4" />
            <path d="M12 2v2" />
            <path d="M12 20v2" />
            <path d="m4.9 4.9 1.4 1.4" />
            <path d="m17.7 17.7 1.4 1.4" />
            <path d="M2 12h2" />
            <path d="M20 12h2" />
            <path d="m6.3 17.7-1.4 1.4" />
            <path d="m19.1 4.9-1.4 1.4" />
        </I>
    ),
    language: (
        <I>
            <circle cx="12" cy="12" r="9" />
            <path d="M3 12h18" />
            <path d="M12 3a14 14 0 0 1 0 18" />
            <path d="M12 3a14 14 0 0 0 0 18" />
        </I>
    ),
    currency: (
        <I>
            <circle cx="12" cy="12" r="9" />
            <path d="M12 6v12" />
            <path d="M15.5 9.5c0-1.4-1.6-2.5-3.5-2.5S8.5 8.1 8.5 9.5 10 11.5 12 12s3.5 1.1 3.5 2.5S13.9 17 12 17s-3.5-1.1-3.5-2.5" />
        </I>
    ),
    tax: (
        <I>
            <path d="M4 4h7l9 9-7 7-9-9V4Z" />
            <circle cx="8.5" cy="8.5" r="1.2" />
        </I>
    ),
    mail: (
        <I>
            <rect x="2" y="4" width="20" height="16" rx="2" />
            <path d="m22 7-10 7L2 7" />
        </I>
    ),
    order: (
        <I>
            <path d="M6 2h12l2 5H4l2-5Z" />
            <path d="M4 7v13a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1V7" />
            <path d="M10 12h4" />
        </I>
    ),
    folder: (
        <I>
            <path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7l-2-2H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2Z" />
        </I>
    ),
    social: (
        <I>
            <circle cx="7" cy="7" r="3" />
            <circle cx="17" cy="7" r="3" />
            <circle cx="7" cy="17" r="3" />
            <path d="m9.5 8.5 5 5" />
            <path d="M14.5 8.5 9.5 15.5" />
        </I>
    ),
    facebook: (
        <I>
            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3Z" />
        </I>
    ),
    whatsapp: (
        <I>
            <path d="M21 11.5a8.4 8.4 0 0 1-12.5 7.3L3 20l1.3-5.3A8.4 8.4 0 1 1 21 11.5Z" />
            <path d="M8.5 10.5c.4 1.6 2 3.2 3.6 3.6" />
        </I>
    ),
    google: (
        <I>
            <path d="M12 12h8.5a8.5 8.5 0 1 1-2.5-6" />
            <path d="M12 12V4" />
        </I>
    ),
    analytics: (
        <I>
            <path d="M3 3v18h18" />
            <path d="m7 14 4-4 3 3 5-6" />
        </I>
    ),
    recaptcha: (
        <I>
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
            <path d="m9 12 2 2 4-4" />
        </I>
    ),
    map: (
        <I>
            <path d="M9 18 3 15V4l6 3 6-3 6 3v11l-6-3-6 3Z" />
            <path d="M9 7v11" />
            <path d="M15 4v11" />
        </I>
    ),
    firebase: (
        <I>
            <path d="M12 22 4 13.5 8.5 3l3 6 2-4 5.5 10.5Z" />
        </I>
    ),
    shipping: (
        <I>
            <path d="M10 17h4V5H2v12h3" />
            <path d="M14 8h4l3 4v5h-3" />
            <circle cx="7.5" cy="17.5" r="2.5" />
            <circle cx="17.5" cy="17.5" r="2.5" />
        </I>
    ),
    globe: (
        <I>
            <circle cx="12" cy="12" r="9" />
            <path d="M3 12h18" />
            <path d="M12 3a14 14 0 0 1 0 18" />
            <path d="M12 3a14 14 0 0 0 0 18" />
        </I>
    ),
    city: (
        <I>
            <path d="M3 21h18" />
            <path d="M5 21V8l7-4 7 4v13" />
            <path d="M9 21v-5h6v5" />
            <path d="M9 10h.01" />
            <path d="M15 10h.01" />
            <path d="M9 14h.01" />
            <path d="M15 14h.01" />
        </I>
    ),
    zone: (
        <I>
            <path d="M12 22s7-4.5 7-11a7 7 0 1 0-14 0c0 6.5 7 11 7 11Z" />
            <circle cx="12" cy="11" r="2.5" />
        </I>
    ),
    truck: (
        <I>
            <path d="M10 17h4V5H2v12h3" />
            <path d="M14 8h4l3 4v5h-3" />
            <circle cx="7.5" cy="17.5" r="2.5" />
            <circle cx="17.5" cy="17.5" r="2.5" />
        </I>
    ),
    shield: (
        <I>
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
        </I>
    ),
    server: (
        <I>
            <rect x="2" y="3" width="20" height="7" rx="2" />
            <rect x="2" y="14" width="20" height="7" rx="2" />
            <path d="M6 6h.01" />
            <path d="M6 17h.01" />
        </I>
    ),
    sitemap: (
        <I>
            <rect x="9" y="2" width="6" height="5" rx="1" />
            <rect x="2" y="17" width="6" height="5" rx="1" />
            <rect x="16" y="17" width="6" height="5" rx="1" />
            <path d="M12 7v4" />
            <path d="M5 13h14" />
            <path d="M5 13v4" />
            <path d="M19 13v4" />
        </I>
    ),
    users: (
        <I>
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
        </I>
    ),
    default: (
        <I>
            <circle cx="12" cy="12" r="8" />
            <path d="M12 8v4" />
            <path d="M12 16h.01" />
        </I>
    ),
};

export function MenuIcon({ name, size }) {
    const icon = AdminIcons[name] || AdminIcons.default;
    if (!size) return icon;
    return (
        <span className="admin-menu-icon" style={{ width: size, height: size, display: 'inline-flex' }}>
            {icon}
        </span>
    );
}
