@once
<style>
    /* Shared styles for category-shop sections (Featured Categories, Banner1, Banner2) */
            @keyframes shimmer {
                0% { background-position: -200% center; }
                100% { background-position: 200% center; }
            }
            @keyframes fcFloat {
                0%, 100% { transform: translateY(0px) scale(1); }
                50% { transform: translateY(-22px) scale(1.04); }
            }
            @keyframes fcFloatAlt {
                0%, 100% { transform: translateY(0px) scale(1); }
                50% { transform: translateY(26px) scale(0.96); }
            }
            @keyframes fadeInUp {
                from { opacity: 0; transform: translateY(34px); }
                to { opacity: 1; transform: translateY(0); }
            }
            @keyframes fadeInUp3d {
                from { opacity: 0; transform: perspective(1200px) translateY(48px) rotateX(-12deg); }
                to { opacity: 1; transform: perspective(1200px) translateY(0) rotateX(0deg); }
            }
            @keyframes slideInLeft {
                from { opacity: 0; transform: translateX(-40px); }
                to { opacity: 1; transform: translateX(0); }
            }
            @keyframes slideInRight {
                from { opacity: 0; transform: translateX(40px); }
                to { opacity: 1; transform: translateX(0); }
            }

            /* ===== Featured Categories — modern 3D section ===== */
            .featured-section-wrapper {
                position: relative;
                overflow: hidden;
                padding: 3rem 0 3.5rem;
                background:
                    radial-gradient(1000px 520px at 12% -8%, rgba(99,102,241,0.10), transparent 60%),
                    radial-gradient(900px 520px at 92% 0%, rgba(236,72,153,0.08), transparent 58%),
                    linear-gradient(180deg, #fafafb 0%, #f4f5f8 100%);
                perspective: 1600px;
            }
            .featured-section-wrapper::before,
            .featured-section-wrapper::after {
                content: "";
                position: absolute;
                border-radius: 50%;
                filter: blur(60px);
                z-index: 0;
                pointer-events: none;
            }
            .featured-section-wrapper::before {
                width: 360px; height: 360px;
                top: -120px; left: -80px;
                background: radial-gradient(circle, rgba(99,102,241,0.22), transparent 70%);
            }
            .featured-section-wrapper::after {
                width: 420px; height: 420px;
                bottom: -160px; right: -100px;
                background: radial-gradient(circle, rgba(236,72,153,0.18), transparent 70%);
            }
            .featured-section-wrapper .container-fluid,
            .featured-section-wrapper > .container-fluid { position: relative; z-index: 1; }

            .featured-eyebrow {
                position: relative;
                display: inline-flex !important;
                align-items: center;
                gap: 10px;
            }
            .featured-eyebrow::before,
            .featured-eyebrow::after {
                content: "";
                width: 28px;
                height: 2px;
                border-radius: 2px;
                background: linear-gradient(90deg, transparent, currentColor);
                opacity: 0.55;
            }
            .featured-eyebrow::after {
                background: linear-gradient(90deg, currentColor, transparent);
            }
            .featured-title {
                background: linear-gradient(100deg, #111 0%, #4338ca 45%, #db2777 100%);
                -webkit-background-clip: text;
                background-clip: text;
                -webkit-text-fill-color: transparent;
                background-size: 200% auto;
            }
            .featured-section-wrapper.animate-in .featured-title {
                animation: fadeInUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.12s both;
            }

            /* Featured section header animations */
            .featured-section-wrapper.animate-in .featured-eyebrow {
                animation: slideInLeft 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.05s both;
                opacity: 1;
            }
            .featured-section-wrapper.animate-in .featured-subtitle {
                animation: slideInRight 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.2s both;
                opacity: 1;
            }

            /* Featured product cards animations */
            .featured-section-wrapper.animate-in .fcp-grid__item {
                animation: fadeInUp3d 0.5s cubic-bezier(0.22, 1, 0.36, 1) both;
                opacity: 1;
            }
            .featured-section-wrapper.animate-in .fcp-grid__item:nth-child(1) { animation-delay: 0.26s; }
            .featured-section-wrapper.animate-in .fcp-grid__item:nth-child(2) { animation-delay: 0.32s; }
            .featured-section-wrapper.animate-in .fcp-grid__item:nth-child(3) { animation-delay: 0.38s; }
            .featured-section-wrapper.animate-in .fcp-grid__item:nth-child(4) { animation-delay: 0.44s; }
            .featured-section-wrapper.animate-in .fcp-grid__item:nth-child(5) { animation-delay: 0.50s; }
            .featured-section-wrapper.animate-in .fcp-grid__item:nth-child(6) { animation-delay: 0.56s; }
            .featured-section-wrapper.animate-in .fcp-grid__item:nth-child(n+7) { animation-delay: 0.6s; }

            .featured-cat-tabs-wrap {
                margin-bottom: 2rem;
            }
            .featured-cat-tabs {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                justify-content: center;
                padding: 6px;
                overflow: visible;
                background: rgba(255,255,255,0.55);
                border: 1px solid rgba(255,255,255,0.7);
                border-radius: 18px;
                box-shadow: 0 10px 30px -12px rgba(17,24,39,0.18), inset 0 1px 0 rgba(255,255,255,0.6);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                max-width: max-content;
                margin-left: auto;
                margin-right: auto;
            }
            .featured-cat-tab {
                position: relative;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 11px 24px;
                border-radius: 12px;
                border: 1px solid transparent;
                background: transparent;
                color: #4b5563;
                font-size: 0.875rem;
                font-weight: 600;
                cursor: pointer;
                transition: color 0.25s ease, transform 0.25s cubic-bezier(0.22,1,0.36,1), box-shadow 0.25s ease, background 0.25s ease;
                line-height: 1.35;
                text-align: center;
                transform-style: preserve-3d;
            }
            .featured-cat-tab:hover {
                color: #111;
                background: rgba(255,255,255,0.85);
                box-shadow: 0 8px 18px -8px rgba(17,24,39,0.25);
                transform: translateY(-2px);
            }
            .featured-cat-tab.is-active {
                background: linear-gradient(135deg, #1f2937 0%, #111 100%);
                border-color: rgba(255,255,255,0.12);
                color: #fff;
                box-shadow: 0 12px 26px -8px rgba(17,24,39,0.55), inset 0 1px 0 rgba(255,255,255,0.18);
                transform: translateY(-3px);
            }
            .featured-cat-tab.is-active::after {
                content: "";
                position: absolute;
                left: 50%;
                bottom: -7px;
                transform: translateX(-50%);
                width: 22px;
                height: 3px;
                border-radius: 3px;
                background: linear-gradient(90deg, #6366f1, #db2777);
            }
            .featured-cat-panel {
                position: relative;
                min-height: 200px;
            }
            .featured-cat-loader {
                display: none;
                position: absolute;
                inset: 0;
                background: rgba(255,255,255,0.8);
                backdrop-filter: blur(3px);
                z-index: 5;
                align-items: center;
                justify-content: center;
                border-radius: 12px;
            }
            .featured-cat-loader.is-visible { display: flex; }
            .featured-cat-spinner {
                width: 36px;
                height: 36px;
                border: 3px solid #e5e7eb;
                border-top-color: #111;
                border-radius: 50%;
                animation: featuredCatSpin 0.7s linear infinite;
            }
            @keyframes featuredCatSpin { to { transform: rotate(360deg); } }
            .featured-cat-grid {
                display: grid;
                grid-template-columns: repeat(6, minmax(0, 1fr));
                gap: 18px;
                transition: opacity 0.3s ease;
            }
            .featured-cat-grid.is-loading {
                opacity: 0.45;
                pointer-events: none;
            }
            .featured-cat-grid .fcp-grid__item {
                perspective: 1100px;
            }

            /* Featured category product cards */
            .featured-cat-grid .fcp-card {
                position: relative;
                display: flex;
                flex-direction: column;
                height: 100%;
                background: #fff;
                border: 1px solid rgba(17,24,39,0.06);
                border-radius: 18px;
                overflow: hidden;
                transform-style: preserve-3d;
                transition: transform 0.4s cubic-bezier(0.22,1,0.36,1), box-shadow 0.4s ease, border-color 0.3s ease;
                box-shadow: 0 2px 6px rgba(17,24,39,0.05), 0 10px 24px -16px rgba(17,24,39,0.18);
            }
            .featured-cat-grid .fcp-card::before {
                content: "";
                position: absolute;
                inset: 0;
                border-radius: inherit;
                padding: 1px;
                background: linear-gradient(135deg, rgba(99,102,241,0.6), rgba(219,39,119,0.55));
                -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
                -webkit-mask-composite: xor;
                mask-composite: exclude;
                opacity: 0;
                transition: opacity 0.35s ease;
                z-index: 6;
                pointer-events: none;
            }
            .featured-cat-grid .fcp-card:hover {
                border-color: transparent;
                box-shadow: 0 18px 40px -18px rgba(67,56,202,0.35), 0 30px 60px -30px rgba(219,39,119,0.3);
            }
            .featured-cat-grid .fcp-card.is-tilting {
                transition: transform 0.12s ease-out, box-shadow 0.4s ease;
                box-shadow: 0 26px 55px -20px rgba(67,56,202,0.4), 0 40px 80px -40px rgba(219,39,119,0.32);
            }
            .featured-cat-grid .fcp-card:hover::before { opacity: 1; }
            .featured-cat-grid .fcp-card.product-box-hover:hover {
                background-color: #fff !important;
            }
            .featured-cat-grid .fcp-card__media {
                aspect-ratio: 4 / 5 !important;
                min-height: unset !important;
                max-height: none !important;
                height: auto !important;
                background: #f5f5f5;
                transform: translateZ(0);
            }
            .featured-cat-grid .fcp-card__media::after {
                content: "";
                position: absolute;
                inset: 0;
                z-index: 3;
                background: linear-gradient(180deg, transparent 55%, rgba(17,24,39,0.18) 100%);
                opacity: 0;
                transition: opacity 0.35s ease;
                pointer-events: none;
            }
            .featured-cat-grid .fcp-card:hover .fcp-card__media::after { opacity: 1; }
            .featured-cat-grid .fcp-card__img {
                transition: transform 0.6s cubic-bezier(0.22,1,0.36,1);
            }
            .featured-cat-grid .fcp-card:hover .fcp-card__img {
                transform: scale(1.07);
            }
            .featured-cat-grid .fcp-card__img-wrap {
                width: 100%;
                height: 100%;
            }
            .featured-cat-grid .fcp-card__img,
            .featured-cat-grid .product-thumb-slide .fcp-card__img {
                width: 100% !important;
                height: 100% !important;
                min-height: unset !important;
                max-height: none !important;
                aspect-ratio: unset !important;
                object-fit: cover !important;
                object-position: center center !important;
                display: block;
            }
            .featured-cat-grid .product-thumb-swiper {
                height: 100% !important;
            }
            .featured-cat-grid .product-thumb-slide {
                height: 100%;
            }
            .featured-cat-grid .product-thumb-controls {
                opacity: 0;
                transition: opacity 0.2s ease;
            }
            .featured-cat-grid .fcp-card:hover .product-thumb-controls {
                opacity: 1;
            }
            .featured-cat-grid .product-thumb-nav {
                width: 30px;
                height: 30px;
                font-size: 16px;
                background: rgba(0,0,0,0.55);
            }
            .featured-cat-grid .product-thumb-dots {
                bottom: 10px;
                padding: 4px 8px;
                border-radius: 20px;
                background: rgba(0,0,0,0.35);
                backdrop-filter: blur(4px);
            }
            .featured-cat-grid .product-thumb-dot {
                width: 6px;
                height: 6px;
                background: rgba(255,255,255,0.55);
            }
            .featured-cat-grid .product-thumb-dot.active {
                width: 16px;
                background: #fff;
            }
            .featured-cat-grid .fcp-card__badge {
                position: absolute;
                top: 10px;
                left: 10px;
                z-index: 4;
                padding: 4px 10px;
                border-radius: 999px;
                background: linear-gradient(135deg, #f43f5e 0%, #db2777 100%);
                color: #fff;
                font-size: 0.625rem;
                font-weight: 800;
                letter-spacing: 0.02em;
                line-height: 1.3;
                box-shadow: 0 6px 16px -6px rgba(219,39,119,0.7);
                transform: translateZ(40px);
            }
            .featured-cat-grid .fcp-card__body {
                padding: 12px 12px 10px;
                flex: 1;
                text-align: center;
                transform: translateZ(28px);
            }
            .featured-cat-grid .fcp-card__title {
                margin: 0 0 6px;
                font-size: 0.8125rem;
                font-weight: 500;
                line-height: 1.4;
                min-height: 2.4em;
                text-align: center;
            }
            .featured-cat-grid .fcp-card__title a {
                color: #222;
                text-decoration: none;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
                text-align: center;
            }
            .featured-cat-grid .fcp-card__title a:hover {
                color: var(--primary);
            }
            .featured-cat-grid .fcp-card__price-row {
                display: flex;
                align-items: center;
                justify-content: center;
                flex-wrap: wrap;
                gap: 6px;
            }
            .featured-cat-grid .fcp-card__price {
                font-size: 1rem;
                font-weight: 800;
                color: #111;
            }
            .featured-cat-grid .fcp-card__price-old {
                font-size: 0.75rem;
                color: #9ca3af;
            }
            .featured-cat-grid .fcp-card__add-btn {
                position: relative;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 7px;
                width: 100%;
                padding: 12px 12px;
                border: none;
                background: linear-gradient(135deg, #1f2937 0%, #111 100%);
                color: #fff;
                font-size: 0.75rem;
                font-weight: 700;
                letter-spacing: 0.02em;
                cursor: pointer;
                overflow: hidden;
                transition: transform 0.25s ease;
                transform: translateZ(20px);
            }
            .featured-cat-grid .fcp-card__add-btn::before {
                content: "";
                position: absolute;
                inset: 0;
                background: #fff;
                opacity: 0;
                transition: opacity 0.3s ease;
                z-index: 0;
            }
            .featured-cat-grid .fcp-card__add-btn > * {
                position: relative;
                z-index: 1;
            }
            .featured-cat-grid .fcp-card__add-btn:hover {
                color: #111;
                box-shadow: inset 0 1px 0 rgba(17,24,39,0.08);
            }
            .featured-cat-grid .fcp-card__add-btn:hover::before { opacity: 1; }
            .featured-cat-grid .fcp-card__add-btn:active { transform: translateZ(20px) scale(0.98); }
            .featured-cat-grid .fcp-card__add-btn i {
                font-size: 1.05rem;
            }

            .catshop-empty {
                grid-column: 1 / -1;
                text-align: center;
                padding: 3rem 1.5rem;
                background: #f9fafb;
                border-radius: 12px;
                border: 1.5px dashed #e5e7eb;
            }
            .catshop-empty i { font-size: 2.25rem; color: #d1d5db; margin-bottom: 10px; display: block; }
            .catshop-empty p { color: #6b7280; margin: 0 0 14px; font-size: 0.9rem; }
            .catshop-empty__link {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                color: #111;
                font-weight: 600;
                font-size: 0.875rem;
                text-decoration: none;
            }
            .featured-cat-footer {
                display: flex;
                justify-content: center;
                margin-top: 2.25rem;
                padding: 0 4px;
            }
            .featured-cat-view-all {
                position: relative;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                width: 100%;
                max-width: 440px;
                padding: 16px 20px;
                border-radius: 16px;
                border: 1px solid rgba(255,255,255,0.7);
                background: rgba(255,255,255,0.6);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                color: #111 !important;
                text-decoration: none !important;
                overflow: hidden;
                transition: box-shadow 0.3s ease, transform 0.3s cubic-bezier(0.22,1,0.36,1);
                box-shadow: 0 10px 30px -14px rgba(17,24,39,0.25), inset 0 1px 0 rgba(255,255,255,0.6);
            }
            .featured-cat-view-all::before {
                content: "";
                position: absolute;
                inset: 0;
                border-radius: inherit;
                padding: 1px;
                background: linear-gradient(135deg, rgba(99,102,241,0.6), rgba(219,39,119,0.55));
                -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
                -webkit-mask-composite: xor;
                mask-composite: exclude;
                opacity: 0;
                transition: opacity 0.3s ease;
            }
            .featured-cat-view-all:hover {
                box-shadow: 0 18px 40px -16px rgba(67,56,202,0.35);
                transform: translateY(-3px);
            }
            .featured-cat-view-all:hover::before { opacity: 1; }
            .featured-cat-view-all__text {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                gap: 2px;
                min-width: 0;
            }
            .featured-cat-view-all__label {
                font-size: 0.6875rem;
                font-weight: 600;
                letter-spacing: 0.06em;
                text-transform: uppercase;
                color: #9ca3af;
            }
            .featured-cat-view-all__name {
                font-size: 0.9375rem;
                font-weight: 700;
                color: #111;
                line-height: 1.3;
                word-break: break-word;
            }
            .featured-cat-view-all__icon {
                flex-shrink: 0;
                width: 40px;
                height: 40px;
                border-radius: 50%;
                background: linear-gradient(135deg, #1f2937 0%, #111 100%);
                color: #fff;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.125rem;
                box-shadow: 0 8px 18px -8px rgba(17,24,39,0.6);
                transition: background 0.3s ease, transform 0.3s ease;
            }
            .featured-cat-view-all:hover .featured-cat-view-all__icon {
                background: linear-gradient(135deg, #6366f1 0%, #db2777 100%);
                transform: translateX(4px) scale(1.05);
            }
            @media (max-width: 1399px) {
                .featured-cat-grid { grid-template-columns: repeat(5, minmax(0, 1fr)); }
            }
            @media (max-width: 1199px) {
                .featured-cat-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
            }
            @media (max-width: 991px) {
                .featured-cat-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; }
            }
            @media (max-width: 767px) {
                .featured-section-wrapper {
                    margin-top: calc(1.5rem + 52px) !important;
                    margin-bottom: 1.5rem !important;
                }
                /* Banner category-shop sections sit mid-page, so they use normal spacing
                   (no header offset) for consistent gaps between sections. */
                .catshop-section.featured-section-wrapper {
                    margin-top: 1.5rem !important;
                    margin-bottom: 1.5rem !important;
                }
                .featured-cat-tabs {
                    display: grid;
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    gap: 8px;
                }
                .featured-cat-tab {
                    width: 100%;
                    padding: 10px 10px;
                    font-size: 0.75rem;
                    border-radius: 8px;
                    min-height: 42px;
                }
                .featured-cat-tab:last-child:nth-child(odd) {
                    grid-column: 1 / -1;
                }
                .featured-cat-view-all {
                    max-width: 100%;
                    padding: 12px 14px;
                }
                .featured-cat-view-all__name {
                    font-size: 0.875rem;
                }
                .featured-cat-view-all__icon {
                    width: 32px;
                    height: 32px;
                    font-size: 1rem;
                }
                .featured-cat-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    gap: 8px;
                }
                .featured-cat-grid .fcp-card__title {
                    font-size: 0.75rem;
                }
                .featured-cat-grid .fcp-card__price {
                    font-size: 0.875rem;
                }
                .featured-cat-grid .fcp-card__add-btn {
                    padding: 9px 10px;
                    font-size: 0.6875rem;
                }
                .featured-cat-grid .product-thumb-controls {
                    opacity: 1;
                }
                .featured-cat-grid .product-thumb-nav {
                    width: 26px;
                    height: 26px;
                    font-size: 14px;
                }
                .featured-cat-grid .fcp-card__body { transform: none; }
                .featured-cat-grid .fcp-card__add-btn { transform: none; }
                .featured-cat-grid .fcp-card__badge { transform: none; }
            }
            @media (hover: none) {
                .featured-cat-grid .fcp-card { transform: none !important; }
            }
            @media (prefers-reduced-motion: reduce) {
                .featured-section-wrapper::before,
                .featured-section-wrapper::after { animation: none; }
                .featured-section-wrapper.animate-in .featured-title { animation: none; }
                .featured-cat-grid .fcp-card,
                .featured-cat-grid .fcp-card__img { transition: none; }
            }
</style>
@endonce
