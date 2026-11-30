@php
    $pdpPrimary = get_setting('base_color', '#d43533');
    $pdpAccent = get_setting('secondary_base_color', '#ffc519');
    $pdpHex = ltrim($pdpPrimary, '#');
    if (strlen($pdpHex) === 3) {
        $pdpHex = $pdpHex[0].$pdpHex[0].$pdpHex[1].$pdpHex[1].$pdpHex[2].$pdpHex[2];
    }
    $pdpPrimaryRgb = strlen($pdpHex) === 6
        ? hexdec(substr($pdpHex,0,2)).','.hexdec(substr($pdpHex,2,2)).','.hexdec(substr($pdpHex,4,2))
        : '212,53,51';
@endphp
<style>
    :root {
        --pdp-primary: {{ $pdpPrimary }};
        --pdp-accent: {{ $pdpAccent }};
        --pdp-primary-rgb: {{ $pdpPrimaryRgb }};
        --pdp-ink: #0f172a;
        --pdp-ink-2: #334155;
        --pdp-muted: #64748b;
        --pdp-line: #e2e8f0;
        --pdp-surface: #ffffff;
        --pdp-soft: #f8fafc;
        --pdp-soft-2: #f1f5f9;
        --pdp-radius: 20px;
        --pdp-radius-md: 14px;
        --pdp-radius-sm: 10px;
        --pdp-shadow: 0 20px 50px -12px rgba(15, 23, 42, 0.12);
        --pdp-shadow-sm: 0 8px 24px -8px rgba(15, 23, 42, 0.1);
    }

    .pdp-page {
        background: linear-gradient(180deg, #f8fafc 0%, #fff 280px);
        padding-bottom: 2rem;
    }
    .pdp-page .container { max-width: 1240px; }

    /* Breadcrumb */
    .pdp-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.35rem;
        padding: 0.75rem 0 1.25rem;
        font-size: 0.8125rem;
        color: var(--pdp-muted);
    }
    .pdp-breadcrumb a {
        color: var(--pdp-muted);
        text-decoration: none;
        transition: color 0.15s;
    }
    .pdp-breadcrumb a:hover { color: var(--pdp-primary); }
    .pdp-breadcrumb .sep { opacity: 0.45; font-size: 0.7rem; }
    .pdp-breadcrumb .current { color: var(--pdp-ink-2); font-weight: 500; }

    /* Main layout */
    .pdp-main { align-items: flex-start; }
    @media (min-width: 992px) {
        .pdp-gallery-col { position: sticky; top: 1.5rem; }
        .pdp-info-sticky { position: sticky; top: 1.5rem; }
    }

    /* Gallery */
    .pdp-gallery-wrap {
        background: var(--pdp-surface);
        border: 1px solid var(--pdp-line);
        border-radius: var(--pdp-radius);
        box-shadow: var(--pdp-shadow-sm);
        padding: 1rem;
        position: relative;
        overflow: hidden;
    }
    .pdp-gallery-wrap::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at 30% 0%, rgba(var(--pdp-primary-rgb), 0.04), transparent 55%);
        pointer-events: none;
    }
    .pdp-gallery-main {
        border-radius: var(--pdp-radius-md);
        background: var(--pdp-soft);
        overflow: hidden;
        min-height: 380px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    @media (min-width: 768px) { .pdp-gallery-main { min-height: 480px; } }
    .pdp-gallery-main .product-gallery-carousel {
        width: 100%;
        height: 100%;
        border-radius: var(--pdp-radius-md);
    }
    .pdp-gallery-main .carousel-box,
    .pdp-gallery-main .carousel-box img {
        border-radius: var(--pdp-radius-md) !important;
    }
    .pdp-gallery-main .carousel-box img {
        max-height: 480px;
        width: auto;
        object-fit: contain;
    }
    .pdp-gallery-badge {
        position: absolute;
        top: 1.25rem;
        left: 1.25rem;
        z-index: 5;
        background: #e60023;
        color: #fff;
        font-size: 0.8125rem;
        font-weight: 800;
        padding: 0.35rem 0.7rem;
        border-radius: 100px;
        letter-spacing: 0.02em;
        box-shadow: 0 4px 12px rgba(230, 0, 35, 0.45);
    }
    .pdp-gallery-thumbs { margin-top: 0.875rem; }
    .pdp-gallery-thumbs .carousel-box {
        border-radius: var(--pdp-radius-sm) !important;
        border: 2px solid transparent !important;
        transition: border-color 0.2s, transform 0.2s;
        overflow: hidden;
    }
    .pdp-gallery-thumbs .carousel-box.slick-current,
    .pdp-gallery-thumbs .carousel-box:hover {
        border-color: var(--pdp-primary) !important;
        transform: translateY(-2px);
    }
    .pdp-gallery-thumbs .carousel-box img {
        border-radius: 8px !important;
        border: none !important;
    }

    /* Info panel */
    .pdp-panel { color: var(--pdp-ink); }
    .pdp-header { margin-bottom: 1.25rem; }
    .pdp-eyebrow {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem 0.75rem;
        margin-bottom: 0.625rem;
    }
    .pdp-brand {
        font-size: 0.6875rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--pdp-primary);
        text-decoration: none;
    }
    .pdp-brand:hover { opacity: 0.8; color: var(--pdp-primary); }
    .pdp-title {
        font-size: clamp(1.375rem, 2.5vw, 1.875rem);
        font-weight: 800;
        line-height: 1.25;
        letter-spacing: -0.03em;
        color: var(--pdp-ink);
        margin: 0;
    }

    /* Price card */
    .pdp-price-card {
        background: linear-gradient(135deg, var(--pdp-soft) 0%, #fff 100%);
        border: 1px solid var(--pdp-line);
        border-radius: var(--pdp-radius-md);
        padding: 1.125rem 1.25rem;
        margin-bottom: 1.5rem;
        position: relative;
        overflow: hidden;
    }
    .pdp-price-card::after {
        content: '';
        position: absolute;
        right: -30px;
        top: -30px;
        width: 120px;
        height: 120px;
        background: rgba(var(--pdp-primary-rgb), 0.06);
        border-radius: 50%;
    }
    .pdp-price-row {
        display: flex;
        align-items: baseline;
        flex-wrap: wrap;
        gap: 0.5rem 0.75rem;
        position: relative;
        z-index: 1;
    }
    .pdp-price-now {
        font-size: clamp(1.75rem, 4vw, 2.25rem);
        font-weight: 800;
        color: var(--pdp-primary);
        letter-spacing: -0.04em;
        line-height: 1;
    }
    .pdp-price-was {
        font-size: 1.0625rem;
        color: var(--pdp-muted);
        text-decoration: line-through;
    }
    .pdp-save-badge {
        font-size: 0.75rem;
        font-weight: 700;
        color: #fff;
        background: linear-gradient(135deg, #ef4444, #dc2626);
        padding: 0.3rem 0.65rem;
        border-radius: 100px;
    }
    .pdp-price-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 0.75rem;
        position: relative;
        z-index: 1;
    }
    .pdp-meta-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.75rem;
        font-weight: 500;
        color: var(--pdp-ink-2);
        background: #fff;
        border: 1px solid var(--pdp-line);
        padding: 0.35rem 0.7rem;
        border-radius: 100px;
    }
    .pdp-meta-pill i { color: var(--pdp-primary); font-size: 0.9rem; }
    .pdp-meta-pill--green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
    .pdp-meta-pill--green i { color: #059669; }
    .pdp-meta-pill--link { text-decoration: none; transition: all 0.15s; }
    .pdp-meta-pill--link:hover { border-color: var(--pdp-primary); color: var(--pdp-primary); }

    /* Trust row — shown on all breakpoints (incl. mobile) */
    .pdp-trust-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.625rem;
        margin-bottom: 1.5rem;
    }
    .pdp-trust-item {
        display: flex;
        align-items: center;
        gap: 0.625rem;
        padding: 0.75rem;
        background: var(--pdp-soft);
        border-radius: var(--pdp-radius-sm);
        border: 1px solid transparent;
    }
    /* Mobile: compact vertical badges so all three fit on a phone */
    @media (max-width: 767.98px) {
        .pdp-trust-grid { gap: 0.5rem; margin-bottom: 1.25rem; }
        .pdp-trust-item {
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 0.375rem;
            padding: 0.625rem 0.375rem;
        }
        .pdp-trust-icon { width: 2rem; height: 2rem; font-size: 1rem; }
        .pdp-trust-text strong { font-size: 0.6875rem; }
        .pdp-trust-text span { font-size: 0.625rem; }
    }
    .pdp-trust-icon {
        width: 2.25rem;
        height: 2.25rem;
        border-radius: 10px;
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--pdp-primary);
        font-size: 1.125rem;
        flex-shrink: 0;
        box-shadow: var(--pdp-shadow-sm);
    }
    .pdp-trust-text strong {
        display: block;
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--pdp-ink);
        line-height: 1.2;
    }
    .pdp-trust-text span {
        font-size: 0.6875rem;
        color: var(--pdp-muted);
    }

    /* Options */
    .pdp-form { margin-bottom: 0; }
    .pdp-option {
        margin-bottom: 1.375rem;
        padding-bottom: 1.375rem;
        border-bottom: 1px solid var(--pdp-line);
    }
    .pdp-option:last-of-type { border-bottom: none; padding-bottom: 0; }
    .pdp-option-head {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 0.5rem;
        margin-bottom: 0.75rem;
    }
    .pdp-option-label {
        font-size: 0.8125rem;
        font-weight: 700;
        color: var(--pdp-ink);
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin: 0;
    }
    .pdp-option-selected {
        font-size: 0.8125rem;
        color: var(--pdp-muted);
        font-weight: 500;
    }
    .pdp-option-selected b { color: var(--pdp-primary); font-weight: 700; }

    .pdp-options { display: flex; flex-wrap: wrap; gap: 0.5rem; }
    .pdp-panel .aiz-megabox input { display: none; }
    .pdp-variant-btn {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        min-width: 3rem;
        min-height: 2.75rem;
        padding: 0.5rem 1.125rem !important;
        border-radius: var(--pdp-radius-sm) !important;
        border: 1.5px solid var(--pdp-line) !important;
        background: #fff !important;
        font-size: 0.875rem !important;
        font-weight: 600 !important;
        color: var(--pdp-ink-2) !important;
        cursor: pointer;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .pdp-variant-btn:hover {
        border-color: var(--pdp-primary) !important;
        color: var(--pdp-primary) !important;
        transform: translateY(-1px);
    }
    .pdp-panel .aiz-megabox input:checked ~ .pdp-variant-btn {
        border-color: var(--pdp-primary) !important;
        background: rgba(var(--pdp-primary-rgb), 0.06) !important;
        color: var(--pdp-primary) !important;
        box-shadow: 0 0 0 1px var(--pdp-primary);
    }

    .pdp-color-swatch {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        width: 2.75rem !important;
        height: 2.75rem !important;
        padding: 3px !important;
        border-radius: 50% !important;
        border: 2px solid var(--pdp-line) !important;
        background: #fff !important;
        cursor: pointer;
        transition: all 0.2s;
        position: relative;
    }
    .pdp-color-dot {
        display: block;
        width: 100%;
        height: 100%;
        border-radius: 50%;
        border: 1px solid rgba(0,0,0,0.06);
    }
    .pdp-panel .aiz-megabox input:checked ~ .pdp-color-swatch {
        border-color: var(--pdp-primary) !important;
        box-shadow: 0 0 0 2px rgba(var(--pdp-primary-rgb), 0.2);
    }
    .pdp-panel .aiz-megabox input:checked ~ .pdp-color-swatch::after {
        content: '✓';
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 0.75rem;
        font-weight: 800;
        text-shadow: 0 1px 3px rgba(0,0,0,0.5);
    }

    /* Quantity */
    .pdp-qty-wrap { display: flex; align-items: center; flex-wrap: wrap; gap: 0.75rem; }
    .pdp-qty-stepper {
        display: inline-flex;
        align-items: center;
        background: #fff;
        border: 1.5px solid var(--pdp-line);
        border-radius: var(--pdp-radius-sm);
        overflow: hidden;
        box-shadow: var(--pdp-shadow-sm);
    }
    .pdp-qty-btn {
        width: 2.75rem;
        height: 2.75rem;
        border: none;
        background: var(--pdp-soft);
        color: var(--pdp-ink);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.15s;
        font-size: 1rem;
    }
    .pdp-qty-btn:hover:not(:disabled) { background: var(--pdp-line); }
    .pdp-qty-btn:disabled { opacity: 0.35; cursor: not-allowed; }
    .pdp-qty-input {
        width: 3.25rem;
        text-align: center;
        border: none;
        font-size: 1.0625rem;
        font-weight: 700;
        color: var(--pdp-ink);
        background: transparent;
        -moz-appearance: textfield;
    }
    .pdp-qty-input::-webkit-outer-spin-button,
    .pdp-qty-input::-webkit-inner-spin-button { -webkit-appearance: none; }
    .pdp-stock {
        font-size: 0.8125rem;
        color: var(--pdp-muted);
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }
    .pdp-stock--in { color: #059669; font-weight: 600; }
    .pdp-stock-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #10b981;
        animation: pdpPulse 2s infinite;
    }
    @keyframes pdpPulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.4; }
    }

    /* Actions */
    .pdp-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.75rem;
        margin-top: 1.5rem;
    }
    .pdp-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 1rem 1.25rem;
        font-size: 0.9375rem;
        font-weight: 700;
        border-radius: var(--pdp-radius-sm);
        border: none;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        line-height: 1.2;
        letter-spacing: -0.01em;
    }
    .pdp-btn--primary {
        background: var(--pdp-primary);
        color: #fff;
        box-shadow: 0 8px 24px -4px rgba(var(--pdp-primary-rgb), 0.45);
    }
    .pdp-btn--primary:hover {
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 12px 28px -4px rgba(var(--pdp-primary-rgb), 0.5);
        filter: brightness(1.05);
    }
    .pdp-btn--outline {
        background: #fff;
        color: var(--pdp-ink);
        border: 1.5px solid var(--pdp-line);
    }
    .pdp-btn--outline:hover {
        border-color: var(--pdp-ink);
        background: var(--pdp-soft);
    }
    .pdp-btn--whatsapp {
        background: #25d366;
        color: #fff;
        grid-column: span 1;
    }
    .pdp-btn--whatsapp:hover { background: #1da851; color: #fff; }
    .pdp-btn--ghost {
        background: transparent;
        color: var(--pdp-muted);
        border: 1.5px dashed var(--pdp-line);
        padding: 0.625rem 1rem;
        font-size: 0.8125rem;
        font-weight: 600;
    }
    .pdp-btn--ghost:hover { border-color: var(--pdp-ink-2); color: var(--pdp-ink); border-style: solid; }
    /* Black Size Guide button */
    .pdp-btn--sizechart {
        background: #000;
        color: #fff;
        border: 1.5px solid #000;
    }
    .pdp-btn--sizechart:hover {
        background: #1a1a1a;
        color: #fff;
        border-color: #1a1a1a;
        border-style: solid;
    }
    .pdp-btn--disabled { background: var(--pdp-soft-2); color: #94a3b8; }

    .pdp-secondary { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 0.875rem; }
    .pdp-extras {
        margin-top: 1.25rem;
        padding-top: 1.25rem;
        border-top: 1px dashed var(--pdp-line);
    }
    .pdp-extra-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem 0.75rem;
        margin-bottom: 0.75rem;
    }
    .pdp-extra-row:last-child { margin-bottom: 0; }
    .pdp-extra-label {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--pdp-muted);
        min-width: 80px;
    }
    .pdp-link { font-size: 0.8125rem; font-weight: 600; color: var(--pdp-primary); text-decoration: none; }
    .pdp-link:hover { text-decoration: underline; }

    /* Mobile compact layout */
    @media (max-width: 991px) {
        .pdp-page { padding-bottom: 0.25rem; }
        .pdp-bottom-section { padding-bottom: 0.5rem; }
        .pdp-page.pt-3 { padding-top: 0.5rem !important; }
        .pdp-page .container { padding-left: 10px; padding-right: 10px; }
        .pdp-breadcrumb { display: none; }

        .pdp-gallery-wrap {
            padding: 0.5rem;
            border-radius: 10px;
            box-shadow: none;
            border-color: #eef2f6;
        }
        .pdp-gallery-badge {
            top: 0.625rem;
            left: 0.625rem;
            font-size: 0.8125rem;
            font-weight: 800;
            padding: 0.3rem 0.65rem;
        }
        .pdp-gallery-main { min-height: 420px; }
        .pdp-gallery-main .carousel-box img {
            max-height: 480px !important;
            height: auto !important;
        }
        .pdp-gallery-main > div { min-height: 420px !important; }
        .pdp-gallery-thumbs { margin-top: 0.5rem; }
        .pdp-gallery-thumbs .size-60px { width: 44px !important; height: 44px !important; }

        .pdp-panel { padding: 0; }
        .pdp-header { margin-bottom: 0.5rem; }
        .pdp-eyebrow { margin-bottom: 0.25rem; gap: 0.35rem; }
        .pdp-brand { font-size: 0.5625rem; }
        .pdp-title {
            font-size: 0.9375rem;
            font-weight: 700;
            line-height: 1.3;
        }

        .pdp-price-card {
            padding: 0.625rem 0.75rem;
            margin-bottom: 0.625rem;
            border-radius: 8px;
        }
        .pdp-price-now { font-size: 1.25rem; }
        .pdp-price-was { font-size: 0.8125rem; }
        .pdp-save-badge { font-size: 0.625rem; padding: 0.15rem 0.4rem; }
        .pdp-price-meta { gap: 0.3rem; margin-top: 0.4rem; }
        .pdp-meta-pill {
            font-size: 0.625rem;
            padding: 0.2rem 0.45rem;
            gap: 0.2rem;
        }
        .pdp-meta-pill i { font-size: 0.75rem; }

        .pdp-option {
            margin-bottom: 0.625rem;
            padding-bottom: 0.625rem;
        }
        .pdp-option-head { margin-bottom: 0.4rem; }
        .pdp-option-label {
            font-size: 0.6875rem;
            letter-spacing: 0.04em;
        }
        .pdp-option-selected { font-size: 0.6875rem; }
        .pdp-options { gap: 0.35rem; }
        .pdp-variant-btn {
            min-width: 2.25rem !important;
            min-height: 2rem !important;
            padding: 0.25rem 0.625rem !important;
            font-size: 0.75rem !important;
            border-radius: 6px !important;
        }
        .pdp-color-swatch {
            width: 2rem !important;
            height: 2rem !important;
        }

        .pdp-qty-btn { width: 2rem; height: 2rem; font-size: 0.875rem; }
        .pdp-qty-input { width: 2.25rem; font-size: 0.875rem; }
        .pdp-stock { font-size: 0.6875rem; margin-left: 0.5rem; }
        .pdp-stock-dot { width: 5px; height: 5px; }

        .pdp-actions {
            display: grid !important;
            grid-template-columns: 1fr 1fr;
            gap: 0.4rem;
            margin-top: 0.625rem;
            padding-top: 0.625rem;
        }
        .pdp-btn {
            padding: 0.625rem 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            border-radius: 8px;
            gap: 0.3rem;
            min-width: 0;
        }
        .pdp-btn i { font-size: 0.875rem; }
        .pdp-btn--ghost {
            padding: 0.4rem 0.625rem;
            font-size: 0.6875rem;
        }
        .pdp-secondary { gap: 0.35rem; margin-top: 0.5rem; }
        .pdp-extras { margin-top: 0.625rem; padding-top: 0.625rem; }
        .pdp-extra-row { gap: 0.35rem; margin-bottom: 0.4rem; }
        .pdp-extra-label { font-size: 0.625rem; min-width: 60px; }
        .pdp-warranty { padding: 0.5rem 0.625rem; margin-bottom: 0.625rem; font-size: 0.75rem; }

        .pdp-desc-card { border-radius: 10px; }
        .pdp-desc-tabs { padding: 0.5rem 0.625rem 0; }
        .pdp-desc-tab {
            padding: 0.5rem 0.75rem;
            font-size: 0.75rem;
        }
        .pdp-desc-content { padding: 0.875rem 0.75rem; }
        .aiz-editor-data { font-size: 0.8125rem; line-height: 1.6; }

        .pdp-bottom-section { margin-bottom: 0.75rem !important; }
        .pdp-bottom-section .container { padding-left: 10px; padding-right: 10px; }
        .pdp-seller-inner { padding: 0.875rem; }
        .pdp-seller-label { font-size: 0.625rem; margin-bottom: 0.5rem; }
        .pdp-seller-visit-btn { padding: 0.5rem; font-size: 0.75rem; }
    }

    /* Bottom section */
    .pdp-bottom-section { padding-top: 0.5rem; }
    .pdp-bottom-section .container { max-width: 1240px; }

    /* Description card */
    .pdp-desc-card {
        background: var(--pdp-surface);
        border-radius: var(--pdp-radius);
        border: 1px solid var(--pdp-line);
        box-shadow: var(--pdp-shadow-sm);
        overflow: hidden;
    }
    .pdp-desc-tabs {
        display: flex;
        gap: 0.25rem;
        padding: 1rem 1.25rem 0;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        background: var(--pdp-soft);
        border-bottom: 1px solid var(--pdp-line);
    }
    .pdp-desc-tab {
        padding: 0.625rem 1.125rem;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--pdp-muted);
        text-decoration: none;
        border-radius: var(--pdp-radius-sm) var(--pdp-radius-sm) 0 0;
        white-space: nowrap;
        transition: all 0.2s;
        border: 1px solid transparent;
        border-bottom: none;
        margin-bottom: -1px;
    }
    .pdp-desc-tab:hover { color: var(--pdp-ink); }
    .pdp-desc-tab.active,
    .pdp-desc-tab.active.show {
        color: var(--pdp-ink);
        background: var(--pdp-surface);
        border-color: var(--pdp-line);
    }
    .pdp-desc-content { padding: 1.75rem 1.5rem; }
    @media (min-width: 768px) { .pdp-desc-content { padding: 2.25rem 2rem; } }
    .pdp-download-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.875rem 1.75rem;
        background: var(--pdp-primary);
        color: #fff;
        font-weight: 700;
        border-radius: var(--pdp-radius-sm);
        text-decoration: none;
        box-shadow: 0 8px 20px -4px rgba(var(--pdp-primary-rgb), 0.4);
        transition: transform 0.2s;
    }
    .pdp-download-btn:hover { color: #fff; transform: translateY(-2px); }
    .aiz-editor-data { line-height: 1.75; color: var(--pdp-ink-2); overflow-x: auto; }
    .aiz-editor-data img { max-width: 100%; border-radius: var(--pdp-radius-sm); }
    .aiz-editor-data table { max-width: 100%; }

    /* Seller card */
    .pdp-seller-card {
        background: var(--pdp-surface);
        border-radius: var(--pdp-radius);
        border: 1px solid var(--pdp-line);
        box-shadow: var(--pdp-shadow-sm);
        overflow: hidden;
    }
    .pdp-seller-inner { padding: 1.375rem; }
    .pdp-seller-label {
        font-size: 0.6875rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: var(--pdp-muted);
        margin-bottom: 0.875rem;
    }
    .pdp-seller-visit-btn {
        display: block;
        text-align: center;
        padding: 0.75rem;
        font-size: 0.875rem;
        font-weight: 700;
        color: var(--pdp-ink);
        background: var(--pdp-soft);
        border: 1.5px solid var(--pdp-line);
        border-radius: var(--pdp-radius-sm);
        text-decoration: none;
        transition: all 0.2s;
    }
    .pdp-seller-visit-btn:hover {
        background: var(--pdp-primary);
        border-color: var(--pdp-primary);
        color: #fff;
    }

    .pdp-wholesale-table {
        border: 1px solid var(--pdp-line);
        border-radius: var(--pdp-radius-md);
        overflow: hidden;
        margin-bottom: 1rem;
    }
    .pdp-wholesale-table th {
        background: var(--pdp-soft);
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border: none;
    }
    .pdp-warranty {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 1rem;
        padding: 0.75rem 1rem;
        background: var(--pdp-soft);
        border-radius: var(--pdp-radius-sm);
    }
    .pdp-total-price { margin-top: 0.75rem; }
</style>
