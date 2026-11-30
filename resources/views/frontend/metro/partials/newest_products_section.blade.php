@if (count($newest_products) > 0)
    @php
        $lang = get_system_language()->code;
        $newest_eyebrow = get_setting('metro_newest_products_eyebrow', null, $lang) ?: translate('Fresh Arrivals');
        $newest_title = get_setting('metro_newest_products_title', null, $lang) ?: translate('New Products');
        $newest_subtitle = get_setting('metro_newest_products_subtitle', null, $lang) ?: translate('Be the first to discover our latest additions and trending styles');
        $newest_badge_label = get_setting('metro_newest_products_badge_label', null, $lang) ?: translate('Just Dropped');
        $newest_view_all_label = get_setting('metro_newest_products_view_all_label', null, $lang) ?: translate('View All Products');
    @endphp
    <style>
        /* Product Card 4:5 Aspect Ratio Styling - MUCH BIGGER */
        #section_newest .carousel-box {
            padding: 0 12px;
        }
        #section_newest .aiz-card-box {
            border: 2px solid #e8e8e8;
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
            background: #fff;
            height: 100%;
        }
        #section_newest .aiz-card-box:hover {
            border-color: #000;
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.15);
        }
        /* Image container with 4:5 ratio - MAXIMUM SIZE */
        #section_newest .position-relative {
            aspect-ratio: 4 / 5 !important;
            height: auto !important;
            width: 100%;
            min-height: unset !important;
        }
        #section_newest .aiz-card-box .img-fit,
        #section_newest .aiz-card-box img {
            aspect-ratio: 4 / 5;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        #section_newest .aiz-card-box:hover img {
            transform: scale(1.08);
        }
        #section_newest .aiz-card-box-data {
            padding: 20px 16px;
        }
        /* Ensure text content doesn't overflow */
        #section_newest .p-2 {
            padding: 20px 16px !important;
        }
        /* Product name text visibility */
        #section_newest .aiz-card-box h3,
        #section_newest .aiz-card-box h3 a,
        #section_newest .aiz-card-box .text-reset,
        #section_newest .aiz-card-box a.text-reset {
            color: #1a1a1a !important;
            transition: color 0.3s ease;
        }
        #section_newest .aiz-card-box:hover h3,
        #section_newest .aiz-card-box:hover h3 a,
        #section_newest .aiz-card-box:hover .text-reset,
        #section_newest .aiz-card-box:hover a.text-reset {
            color: #565056ff !important;
        }
        @media (max-width: 767px) {
            #section_newest .position-relative {
                aspect-ratio: 4 / 5 !important;
            }
            #section_newest .carousel-box {
                padding: 0 8px;
            }
        }
        
        .newest-wrapper {
            background: #000;
            color: #fff;
            padding: 4rem 0;
            position: relative;
            overflow: hidden;
        }
        .newest-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                repeating-linear-gradient(
                    45deg,
                    transparent,
                    transparent 60px,
                    rgba(255,255,255,0.02) 60px,
                    rgba(255,255,255,0.02) 120px
                );
            pointer-events: none;
        }
        .newest-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
            position: relative;
            z-index: 1;
        }
        .newest-header {
            text-align: center;
            margin-bottom: 0rem;
        }
        .newest-eyebrow {
            font-size: 11px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #999;
            font-weight: 600;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }
        .newest-eyebrow::before,
        .newest-eyebrow::after {
            content: '';
            width: 40px;
            height: 1px;
            background: #333;
        }
        .newest-title {
            font-size: clamp(32px, 5vw, 48px);
            font-weight: 800;
            color: #fff;
            letter-spacing: -1px;
            margin-bottom: 16px;
            line-height: 1.2;
        }
        .newest-subtitle {
            font-size: 15px;
            color: #aaa;
            max-width: 600px;
            margin: 0 auto 32px;
            line-height: 1.6;
        }
        .newest-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 20px;
            background: #fff;
            color: #000;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            box-shadow: 0 4px 16px rgba(255,255,255,0.1);
            position: relative;
            overflow: hidden;
        }
        @keyframes shine {
            to { left: 100%; }
        }
        @keyframes subtleFloat {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-40px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(40px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        
        /* Initial hidden state */
        .newest-wrapper:not(.animate-in) .newest-eyebrow,
        .newest-wrapper:not(.animate-in) .newest-title,
        .newest-wrapper:not(.animate-in) .newest-subtitle,
        .newest-wrapper:not(.animate-in) .newest-divider {
            opacity: 0;
        }
        
        /* Animated states with different animations */
        .newest-wrapper.animate-in .newest-eyebrow {
            animation: slideInLeft 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.05s both;
            opacity: 1;
        }
        .newest-wrapper.animate-in .newest-title {
            animation: fadeInUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.12s both;
            opacity: 1;
        }
        .newest-wrapper.animate-in .newest-subtitle {
            animation: slideInRight 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.2s both;
            opacity: 1;
        }
        .newest-wrapper.animate-in .newest-divider {
            animation: scaleIn 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.28s both;
            opacity: 1;
        }

        /* Product cards animations */
        .newest-wrapper:not(.animate-in) .carousel-box {
            opacity: 0;
            transform: translateY(30px);
        }
        .newest-wrapper.animate-in .carousel-box {
            animation: fadeInUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) both;
            opacity: 1;
        }
        .newest-wrapper.animate-in .carousel-box:nth-child(1) { animation-delay: 0.3s; }
        .newest-wrapper.animate-in .carousel-box:nth-child(2) { animation-delay: 0.36s; }
        .newest-wrapper.animate-in .carousel-box:nth-child(3) { animation-delay: 0.42s; }
        .newest-wrapper.animate-in .carousel-box:nth-child(4) { animation-delay: 0.48s; }
        .newest-wrapper.animate-in .carousel-box:nth-child(5) { animation-delay: 0.54s; }
        .newest-wrapper.animate-in .carousel-box:nth-child(n+6) { animation-delay: 0.6s; }
        
        .newest-controls {
            display: flex;
            gap: 16px;
            justify-content: center;
            align-items: center;
            margin-top: 32px;
            flex-wrap: wrap;
        }
        .newest-nav-btn {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: transparent;
            border: 2px solid #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        .newest-nav-btn::before {
            content: '';
            position: absolute;
            inset: 0;
            background: #fff;
            transform: scale(0);
            transition: transform 0.3s ease;
            border-radius: 50%;
        }
        .newest-nav-btn:hover::before {
            transform: scale(1);
        }
        .newest-nav-btn i {
            font-size: 20px;
            color: #fff;
            position: relative;
            z-index: 1;
            transition: color 0.3s ease;
        }
        .newest-nav-btn:hover i {
            color: #000;
        }
        .newest-nav-btn:hover {
            transform: scale(1.05);
        }
        .newest-view-all {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            background: #fff;
            border-radius: 50px;
            border: 2px solid #fff;
            color: #000;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .newest-view-all:hover {
            background: transparent;
            color: #fff;
            transform: translateY(-2px);
        }
        .newest-view-all svg {
            transition: transform 0.3s ease;
        }
        .newest-view-all:hover svg {
            transform: translateX(4px);
        }
        .newest-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, #333 20%, #333 80%, transparent 100%);
            margin: 1rem auto;
            max-width: 200px;
        }
        @media (max-width: 768px) {
            .newest-wrapper {
                padding: 2rem 0;
            }
            .newest-header {
                margin-bottom: 2rem;
            }
            .newest-eyebrow::before,
            .newest-eyebrow::after {
                width: 20px;
            }
            .newest-controls {
                gap: 12px;
            }
        }
    </style>
    <section class="newest-wrapper">
        <div class="newest-container">
            <!-- Header -->
            <div class="newest-header">
                <div class="newest-eyebrow">
                    <span>{{ $newest_eyebrow }}</span>
                </div>
                <h2 class="newest-title">{{ $newest_title }}</h2>
                <p class="newest-subtitle">{{ $newest_subtitle }}</p>
                <div class="newest-badge">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>
                    </svg>
                    <span>{{ $newest_badge_label }}</span>
                </div>
            </div>
            
            <div class="newest-divider"></div>
            
            <!-- Products -->
            <div class="px-2 px-md-3">
                <div id="newest-products-carousel" class="aiz-carousel arrow-none sm-gutters-16" data-items="4" data-xl-items="4" data-lg-items="3" data-md-items="2" data-sm-items="2" data-xs-items="2" data-arrows='false' data-infinite='false' data-gap="24">
                    @foreach ($newest_products as $key => $new_product)
                    <div class="carousel-box px-2">
                        @include('frontend.'.get_setting('homepage_select').'.partials.product_box_1',['product' => $new_product])
                    </div>
                    @endforeach
                </div>
            </div>
            
            <!-- Controls -->
            <div class="newest-controls">
                <a class="newest-view-all" href="{{ route('search',['sort_by'=>'newest']) }}">
                    <span>{{ $newest_view_all_label }}</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
                <a class="newest-nav-btn" onclick="$('#newest-products-carousel').slick('slickPrev')">
                    <i class="las la-angle-left"></i>
                </a>
                <a class="newest-nav-btn" onclick="$('#newest-products-carousel').slick('slickNext')">
                    <i class="las la-angle-right"></i>
                </a>
            </div>
        </div>
    </section>
    
    <script>
        // Trigger animations every time section comes into view
        (function() {
            let attempts = 0;
            const maxAttempts = 50;
            
            function initAnimation() {
                const newestSection = document.querySelector('.newest-wrapper');
                
                if (!newestSection) {
                    attempts++;
                    if (attempts < maxAttempts) {
                        setTimeout(initAnimation, 100);
                    }
                    return;
                }
                
                if (newestSection.dataset.observerInit) {
                    return;
                }
                
                newestSection.dataset.observerInit = 'true';
                
                if ('IntersectionObserver' in window) {
                    const observer = new IntersectionObserver(function(entries) {
                        entries.forEach(function(entry) {
                            if (entry.isIntersecting) {
                                // Add animation class when entering viewport
                                entry.target.classList.add('animate-in');
                            } else {
                                // Remove animation class when leaving viewport
                                entry.target.classList.remove('animate-in');
                            }
                        });
                    }, {
                        threshold: 0.15,
                        rootMargin: '0px 0px -50px 0px'
                    });
                    
                    observer.observe(newestSection);
                }
            }
            
            initAnimation();
            
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initAnimation);
            }
            
            // Watch for when content is added to #section_newest
            if (typeof MutationObserver !== 'undefined') {
                const container = document.getElementById('section_newest');
                if (container) {
                    new MutationObserver(function(mutations) {
                        if (mutations.some(m => m.addedNodes.length > 0)) {
                            setTimeout(initAnimation, 50);
                        }
                    }).observe(container, { childList: true, subtree: true });
                }
            }
        })();
    </script>
@endif