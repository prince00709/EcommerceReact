@php
    $best_selling_products = get_best_selling_products(20);
@endphp
@if (get_setting('best_selling') == 1 && count($best_selling_products) > 0)
    @php
        $lang = get_system_language()->code;
        $best_selling_eyebrow = get_setting('metro_best_selling_eyebrow', null, $lang) ?: translate('Customer Favorites');
        $best_selling_title = get_setting('metro_best_selling_title', null, $lang) ?: translate('Best Selling Products');
        $best_selling_subtitle = get_setting('metro_best_selling_subtitle', null, $lang) ?: translate('Discover our most popular items, loved by customers worldwide for their quality and style');
        $best_selling_badge_label = get_setting('metro_best_selling_badge_label', null, $lang) ?: translate('Top Rated');
    @endphp
    <style>
        /* Product Card 4:5 Aspect Ratio Styling - MUCH BIGGER */
        #section_best_selling .carousel-box {
            padding: 0 12px;
        }
        #section_best_selling .aiz-card-box {
            border: 2px solid #e8e8e8;
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
            background: #fff;
            height: 100%;
        }
        #section_best_selling .aiz-card-box:hover {
            border-color: #000;
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.15);
        }
        /* Image container with 4:5 ratio - MAXIMUM SIZE */
        #section_best_selling .position-relative {
            aspect-ratio: 4 / 5 !important;
            height: auto !important;
            width: 100%;
            min-height: unset !important;
        }
        #section_best_selling .aiz-card-box .img-fit,
        #section_best_selling .aiz-card-box img {
            aspect-ratio: 4 / 5;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        #section_best_selling .aiz-card-box:hover img {
            transform: scale(1.08);
        }
        #section_best_selling .aiz-card-box-data {
            padding: 20px 16px;
        }
        /* Ensure text content doesn't overflow */
        #section_best_selling .p-2 {
            padding: 20px 16px !important;
        }
        @media (max-width: 767px) {
            #section_best_selling .position-relative {
                aspect-ratio: 4 / 5 !important;
            }
            #section_best_selling .carousel-box {
                padding: 0 8px;
            }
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
        .best-selling-wrapper:not(.animate-in) .best-selling-eyebrow,
        .best-selling-wrapper:not(.animate-in) .best-selling-title,
        .best-selling-wrapper:not(.animate-in) .best-selling-subtitle,
        .best-selling-wrapper:not(.animate-in) .best-selling-divider {
            opacity: 0;
        }
        
        /* Animated states with different animations */
            .best-selling-wrapper.animate-in .best-selling-eyebrow {
                animation: slideInLeft 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.05s both;
                opacity: 1;
            }
            .best-selling-wrapper.animate-in .best-selling-title {
                animation: fadeInUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.12s both;
                opacity: 1;
            }
            .best-selling-wrapper.animate-in .best-selling-subtitle {
                animation: slideInRight 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.2s both;
                opacity: 1;
            }
            .best-selling-wrapper.animate-in .best-selling-divider {
                animation: scaleIn 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.28s both;
                opacity: 1;
            }

        /* Product cards animations */
        .best-selling-wrapper:not(.animate-in) .carousel-box {
            opacity: 0;
            transform: translateY(30px);
        }
            .best-selling-wrapper.animate-in .carousel-box {
                animation: fadeInUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) both;
                opacity: 1;
            }
            .best-selling-wrapper.animate-in .carousel-box:nth-child(1) { animation-delay: 0.3s; }
            .best-selling-wrapper.animate-in .carousel-box:nth-child(2) { animation-delay: 0.36s; }
            .best-selling-wrapper.animate-in .carousel-box:nth-child(3) { animation-delay: 0.42s; }
            .best-selling-wrapper.animate-in .carousel-box:nth-child(4) { animation-delay: 0.48s; }
            .best-selling-wrapper.animate-in .carousel-box:nth-child(5) { animation-delay: 0.54s; }
            .best-selling-wrapper.animate-in .carousel-box:nth-child(n+6) { animation-delay: 0.6s; }
        
        .best-selling-wrapper {
            background: linear-gradient(180deg, #ffffff 0%, #f8f9fa 100%);
            padding: 3rem 0;
            position: relative;
        }
        .best-selling-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, #000 50%, transparent 100%);
        }
        .best-selling-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .best-selling-header {
            text-align: center;
            margin-bottom: 0rem;
            animation: fadeInUp 0.5s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .best-selling-eyebrow {
            font-size: 11px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #666;
            font-weight: 600;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }
        .best-selling-eyebrow::before,
        .best-selling-eyebrow::after {
            content: '';
            width: 40px;
            height: 1px;
            background: #ddd;
        }
        .best-selling-title {
            font-size: clamp(32px, 5vw, 48px);
            font-weight: 800;
            color: #000;
            letter-spacing: -1px;
            margin-bottom: 16px;
            line-height: 1.2;
        }
        .best-selling-subtitle {
            font-size: 15px;
            color: #666;
            max-width: 600px;
            margin: 0 auto 32px;
            line-height: 1.6;
        }
        .best-selling-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 20px;
            background: #000;
            color: #fff;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            box-shadow: 0 4px 16px rgba(0,0,0,0.2);
        }
        .best-selling-nav {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin-top: 24px;
        }
        .best-selling-nav-btn {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #fff;
            border: 2px solid #000;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        .best-selling-nav-btn::before {
            content: '';
            position: absolute;
            inset: 0;
            background: #000;
            transform: scale(0);
            transition: transform 0.3s ease;
            border-radius: 50%;
        }
        .best-selling-nav-btn:hover::before {
            transform: scale(1);
        }
        .best-selling-nav-btn i {
            font-size: 20px;
            color: #000;
            position: relative;
            z-index: 1;
            transition: color 0.3s ease;
        }
        .best-selling-nav-btn:hover i {
            color: #fff;
        }
        .best-selling-nav-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 16px rgba(0,0,0,0.15);
        }
        .best-selling-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, #e0e0e0 20%, #e0e0e0 80%, transparent 100%);
            margin: 1rem auto;
            max-width: 200px;
        }
        @media (max-width: 768px) {
            .best-selling-wrapper {
                padding: 2rem 0;
            }
            .best-selling-header {
                margin-bottom: 0rem;
            }
            .best-selling-eyebrow::before,
            .best-selling-eyebrow::after {
                width: 20px;
            }
        }
    </style>
    <section class="best-selling-wrapper">
        <div class="best-selling-container">
            <!-- Header -->
            <div class="best-selling-header">
                <div class="best-selling-eyebrow">
                    <span>{{ $best_selling_eyebrow }}</span>
                </div>
                <h2 class="best-selling-title">{{ $best_selling_title }}</h2>
                <p class="best-selling-subtitle">{{ $best_selling_subtitle }}</p>
                <div class="best-selling-badge">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <span>{{ $best_selling_badge_label }}</span>
                </div>
            </div>
            
            <div class="best-selling-divider"></div>
            
            <!-- Products -->
            <div class="px-2 px-md-3">
                <div id="best-selling-carousel" class="aiz-carousel sm-gutters-16 arrow-none" data-items="4" data-xl-items="4" data-lg-items="3" data-md-items="2" data-sm-items="2" data-xs-items="2" data-arrows='false' data-infinite='false' data-gap="24">
                    @foreach ($best_selling_products as $key => $product)
                        <div class="carousel-box px-2">
                            @include('frontend.'.get_setting('homepage_select').'.partials.product_box_1',['product' => $product])
                        </div>
                    @endforeach
                </div>
            </div>
            
            <!-- Navigation -->
            <div class="best-selling-nav">
                <a class="best-selling-nav-btn" onclick="$('#best-selling-carousel').slick('slickPrev')">
                    <i class="las la-angle-left"></i>
                </a>
                <a class="best-selling-nav-btn" onclick="$('#best-selling-carousel').slick('slickNext')">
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
                const bestSellingSection = document.querySelector('.best-selling-wrapper');
                if (!bestSellingSection) {
                    attempts++;
                    if (attempts < maxAttempts) {
                        setTimeout(initAnimation, 100);
                    }
                    return;
                }
                if (bestSellingSection.dataset.observerInit) {
                    return;
                }
                bestSellingSection.dataset.observerInit = 'true';
                if ('IntersectionObserver' in window) {
                    const observer = new IntersectionObserver(function(entries) {
                        entries.forEach(function(entry) {
                            if (entry.isIntersecting) {
                                // Add animation class when entering viewport
                                entry.target.classList.add('animate-in');
                                // Re-initialize product card JS for zoom effect
                                if (window.metroProductThumbSliderInit) {
                                    window.__metroProductThumbSliderBound = false;
                                    window.metroProductThumbSliderInit();
                                }
                            } else {
                                // Remove animation class when leaving viewport
                                entry.target.classList.remove('animate-in');
                            }
                        });
                    }, {
                        threshold: 0.15,
                        rootMargin: '0px 0px -50px 0px'
                    });
                    observer.observe(bestSellingSection);
                }
            }
            initAnimation();
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initAnimation);
            }
        })();
    </script>
@endif
