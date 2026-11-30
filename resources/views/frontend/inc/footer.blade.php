<style>
    /* ===== Global animation optimization (balanced + performant) ===== */
    /* Honor reduced-motion: neutralize entrance/decorative animations & transitions. */
    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation-duration: 0.001ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.001ms !important;
            scroll-behavior: auto !important;
        }
    }
</style>
<div class="bg-light">
<!-- Last Viewed Products - Fashion Brand Design -->
@if(get_setting('last_viewed_product_activation') == 1 && Auth::check() && auth()->user()->user_type == 'customer')
<div id="section_last_viewed_products" style="background-color: #ffffff; border-top: 1px solid #f0f0f0;">
    @php
    $lastViewedProducts = getLastViewedProducts();
    @endphp
    @if (count($lastViewedProducts) > 0)
        <style>
            /* Animation Keyframes */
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
                from { opacity: 0; transform: scale(0.8); }
                to { opacity: 1; transform: scale(1); }
            }
            
            /* Fashion Brand Last Viewed Section */
            .last-viewed-fashion {
                padding: 50px 0 60px;
            }
            .last-viewed-fashion .section-header {
                text-align: center;
                margin-bottom: 45px;
            }
            
            /* Section Title Animations */
            .last-viewed-fashion:not(.animate-in) .section-title,
            .last-viewed-fashion:not(.animate-in) .section-subtitle {
                opacity: 0;
            }
            .last-viewed-fashion .section-title {
                font-size: 32px;
                font-weight: 300;
                letter-spacing: 3px;
                text-transform: uppercase;
                color: #000000;
                margin-bottom: 10px;
                position: relative;
                display: inline-block;
            }
            .last-viewed-fashion.animate-in .section-title {
                animation: scaleIn 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.05s both;
                opacity: 1;
            }
            .last-viewed-fashion .section-title::after {
                content: '';
                position: absolute;
                bottom: -15px;
                left: 50%;
                transform: translateX(-50%) scaleX(0);
                width: 60px;
                height: 2px;
                background: #000000;
                transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.3s;
            }
            .last-viewed-fashion.animate-in .section-title::after {
                transform: translateX(-50%) scaleX(1);
            }
            .last-viewed-fashion .section-subtitle {
                font-size: 13px;
                letter-spacing: 2px;
                text-transform: uppercase;
                color: #666666;
                margin-top: 20px;
            }
            .last-viewed-fashion.animate-in .section-subtitle {
                animation: fadeInUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.18s both;
                opacity: 1;
            }
            
            /* Product Card Styling with Animation */
            .last-viewed-fashion:not(.animate-in) .fashion-product-card {
                opacity: 0;
                transform: translateY(30px);
            }
            .fashion-product-card {
                background: #ffffff;
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                margin: 0 8px;
                position: relative;
                overflow: visible;
            }
            .last-viewed-fashion.animate-in .fashion-product-card {
                animation: fadeInUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) both;
                opacity: 1;
            }
            .last-viewed-fashion.animate-in .carousel-box:nth-child(1) .fashion-product-card { animation-delay: 0.28s; }
            .last-viewed-fashion.animate-in .carousel-box:nth-child(2) .fashion-product-card { animation-delay: 0.35s; }
            .last-viewed-fashion.animate-in .carousel-box:nth-child(3) .fashion-product-card { animation-delay: 0.42s; }
            .last-viewed-fashion.animate-in .carousel-box:nth-child(4) .fashion-product-card { animation-delay: 0.49s; }
            .last-viewed-fashion.animate-in .carousel-box:nth-child(5) .fashion-product-card { animation-delay: 0.56s; }
            .last-viewed-fashion.animate-in .carousel-box:nth-child(n+6) .fashion-product-card { animation-delay: 0.6s; }
            .fashion-product-card:hover {
                transform: translateY(-8px) !important;
            }
            .fashion-product-image {
                position: relative;
                overflow: hidden;
                background: #ffffff;
                aspect-ratio: 3/4;
            }
            .fashion-product-image img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .fashion-product-card:hover .fashion-product-image img {
                transform: scale(1.08);
            }
            
            /* Product Actions Overlay */
            .fashion-product-actions {
                position: absolute;
                top: 15px;
                right: 15px;
                display: flex;
                flex-direction: column;
                gap: 8px;
                opacity: 0;
                transform: translateX(10px);
                transition: all 0.3s ease;
            }
            .fashion-product-card:hover .fashion-product-actions {
                opacity: 1;
                transform: translateX(0);
            }
            .fashion-action-btn {
                width: 40px;
                height: 40px;
                background: #ffffff;
                border: none;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 2px 12px rgba(0,0,0,0.1);
                transition: all 0.3s ease;
                cursor: pointer;
            }
            .fashion-action-btn:hover {
                background: #000000;
                color: #ffffff;
                transform: scale(1.1);
            }
            .fashion-action-btn svg {
                width: 18px;
                height: 18px;
                fill: currentColor;
            }
            
            /* Product Info */
            .fashion-product-info {
                padding: 20px 10px;
                text-align: center;
            }
            .fashion-product-name {
                font-size: 14px;
                font-weight: 400;
                letter-spacing: 0.5px;
                text-transform: uppercase;
                color: #000000;
                margin-bottom: 10px;
                min-height: 40px;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
                line-height: 1.4;
            }
            .fashion-product-name a {
                color: inherit;
                text-decoration: none;
                transition: color 0.3s ease;
            }
            .fashion-product-name a:hover {
                color: #333333;
            }
            .fashion-product-price {
                font-size: 16px;
                font-weight: 600;
                color: #000000;
                letter-spacing: 0.5px;
            }
            .fashion-product-price-old {
                font-size: 14px;
                color: #888888;
                text-decoration: line-through;
                margin-right: 10px;
            }
            
            /* Discount Badge */
            .fashion-discount-badge {
                position: absolute;
                top: 15px;
                left: 15px;
                background: #000000;
                color: #ffffff;
                padding: 6px 12px;
                font-size: 11px;
                font-weight: 600;
                letter-spacing: 1px;
                z-index: 2;
            }
            
            /* Navigation Arrows Animation */
            .last-viewed-fashion:not(.animate-in) .fashion-nav-arrows {
                opacity: 0;
                transform: translateY(20px);
            }
            .fashion-nav-arrows {
                display: flex;
                gap: 10px;
                justify-content: center;
                margin-top: 40px;
            }
            .last-viewed-fashion.animate-in .fashion-nav-arrows {
                animation: fadeInUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.66s both;
                opacity: 1;
            }
            .fashion-nav-arrow {
                width: 50px;
                height: 50px;
                border: 1px solid #000000;
                background: transparent;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                transition: all 0.3s ease;
                color: #000000;
            }
            .fashion-nav-arrow:hover:not(.link-disable) {
                background: #000000;
                border-color: #000000;
                color: #ffffff;
            }
            .fashion-nav-arrow.link-disable {
                opacity: 0.3;
                cursor: not-allowed;
            }
            
            /* Responsive */
            @media (max-width: 768px) {
                .last-viewed-fashion {
                    padding: 35px 0 40px;
                }
                .last-viewed-fashion .section-title {
                    font-size: 24px;
                    letter-spacing: 2px;
                }
                .last-viewed-fashion .section-subtitle {
                    font-size: 11px;
                }
                .fashion-product-info {
                    padding: 15px 8px;
                }
                .fashion-product-name {
                    font-size: 12px;
                    min-height: 35px;
                }
                .fashion-product-price {
                    font-size: 14px;
                }
                /* Faster animations on mobile */
                .last-viewed-fashion.animate-in .carousel-box:nth-child(n) .fashion-product-card {
                    animation-delay: 0.8s !important;
                }
                .last-viewed-fashion.animate-in .fashion-nav-arrows {
                    animation-delay: 1.2s !important;
                }
            }
        </style>
        
        <section class="last-viewed-fashion">
            <div class="container">
                <!-- Section Header -->
                <div class="section-header">
                    <h2 class="section-title">{{ translate('Recently Viewed') }}</h2>
                    <p class="section-subtitle">{{ translate('Continue Where You Left Off') }}</p>
                </div>
                
                <!-- Products Grid -->
                <div class="px-sm-3 shadow-sm">
                    <div class="aiz-carousel arrow-none" data-items="5" data-xl-items="4" data-lg-items="3" data-md-items="3" data-sm-items="2" data-xs-items="2" data-arrows='true' data-infinite='false' data-autoplay='false'>
                        @foreach ($lastViewedProducts as $key => $lastViewedProduct)
                            @php
                                $product = $lastViewedProduct->product;
                                $product_url = route('product', $product->slug);
                                if ($product->auction_product == 1) {
                                    $product_url = route('auction-product', $product->slug);
                                }
                                $discount = discount_in_percentage($product);
                            @endphp
                            
                            <div class="carousel-box">
                                <div class="fashion-product-card">
                                    <!-- Product Image -->
                                    <div class="fashion-product-image">
                                        <a href="{{ $product_url }}">
                                            <img class="lazyload" 
                                                 src="{{ get_image($product->thumbnail) }}"
                                                 alt="{{ $product->getTranslation('name') }}"
                                                 onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                        </a>
                                        
                                        <!-- Discount Badge -->
                                        @if ($discount > 0)
                                            <div class="fashion-discount-badge">-{{ $discount }}%</div>
                                        @endif
                                        
                                        <!-- Product Actions -->
                                        @if ($product->auction_product == 0)
                                            <div class="fashion-product-actions">
                                                <button class="fashion-action-btn" onclick="addToWishList({{ $product->id }})" title="{{ translate('Add to wishlist') }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                                        <path d="M12,21.35L10.55,20.03C5.4,15.36 2,12.27 2,8.5C2,5.41 4.42,3 7.5,3C9.24,3 10.91,3.81 12,5.08C13.09,3.81 14.76,3 16.5,3C19.58,3 22,5.41 22,8.5C22,12.27 18.6,15.36 13.45,20.03L12,21.35Z"/>
                                                    </svg>
                                                </button>
                                                <a href="{{ $product_url }}" class="fashion-action-btn" title="{{ translate('Quick view') }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                                        <path d="M12,9A3,3 0 0,0 9,12A3,3 0 0,0 12,15A3,3 0 0,0 15,12A3,3 0 0,0 12,9M12,17A5,5 0 0,1 7,12A5,5 0 0,1 12,7A5,5 0 0,1 17,12A5,5 0 0,1 12,17M12,4.5C7,4.5 2.73,7.61 1,12C2.73,16.39 7,19.5 12,19.5C17,19.5 21.27,16.39 23,12C21.27,7.61 17,4.5 12,4.5Z"/>
                                                    </svg>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <!-- Product Info -->
                                    <div class="fashion-product-info">
                                        <h3 class="fashion-product-name">
                                            <a href="{{ $product_url }}">{{ $product->getTranslation('name') }}</a>
                                        </h3>
                                        <div class="fashion-product-price">
                                            @if ($product->auction_product == 0)
                                                @if (home_base_price($product) != home_discounted_base_price($product))
                                                    <span class="fashion-product-price-old">{{ home_base_price($product) }}</span>
                                                @endif
                                                <span>{{ home_discounted_base_price($product) }}</span>
                                            @else
                                                <span>{{ single_price($product->starting_bid) }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                
                <!-- Navigation Arrows -->
                <div class="fashion-nav-arrows">
                    <button class="fashion-nav-arrow arrow-prev link-disable" onclick="navigateLastViewedCarousel('prev')">
                        <i class="las la-angle-left fs-20"></i>
                    </button>
                    <button class="fashion-nav-arrow arrow-next" onclick="navigateLastViewedCarousel('next')">
                        <i class="las la-angle-right fs-20"></i>
                    </button>
                </div>
            </div>
        </section>
        
        <script>
            (function() {
                let animationAttempts = 0;
                let carouselAttempts = 0;
                const maxAttempts = 50;
                
                function initLastViewedAnimation() {
                    const section = document.querySelector('.last-viewed-fashion');
                    
                    if (!section) {
                        animationAttempts++;
                        if (animationAttempts < maxAttempts) {
                            setTimeout(initLastViewedAnimation, 100);
                        }
                        return;
                    }
                    
                    if (section.dataset.observerInit) {
                        return;
                    }
                    
                    section.dataset.observerInit = 'true';
                    
                    if ('IntersectionObserver' in window) {
                        const observer = new IntersectionObserver(function(entries) {
                            entries.forEach(function(entry) {
                                if (entry.isIntersecting) {
                                    entry.target.classList.add('animate-in');
                                } else {
                                    entry.target.classList.remove('animate-in');
                                }
                            });
                        }, {
                            threshold: 0.15,
                            rootMargin: '0px 0px -50px 0px'
                        });
                        
                        observer.observe(section);
                    }
                }
                
                function initLastViewedCarousel() {
                    const carouselElement = document.querySelector('#section_last_viewed_products .aiz-carousel');
                    
                    if (!carouselElement) {
                        carouselAttempts++;
                        if (carouselAttempts < maxAttempts) {
                            setTimeout(initLastViewedCarousel, 100);
                        }
                        return;
                    }
                    
                    // Check if jQuery and slick are available
                    if (typeof jQuery === 'undefined' || !jQuery.fn.slick) {
                        carouselAttempts++;
                        if (carouselAttempts < maxAttempts) {
                            setTimeout(initLastViewedCarousel, 100);
                        }
                        return;
                    }
                    
                    const $carousel = jQuery(carouselElement);
                    
                    // Initialize slick carousel if not already initialized
                    if (!$carousel.hasClass('slick-initialized')) {
                        $carousel.slick({
                            dots: false,
                            arrows: false,
                            infinite: false,
                            speed: 300,
                            slidesToShow: parseInt(carouselElement.getAttribute('data-items')) || 5,
                            slidesToScroll: 1,
                            autoplay: carouselElement.getAttribute('data-autoplay') === 'true',
                            rtl: false,
                            responsive: [
                                {
                                    breakpoint: 1200,
                                    settings: {
                                        slidesToShow: parseInt(carouselElement.getAttribute('data-xl-items')) || 4,
                                        slidesToScroll: 1
                                    }
                                },
                                {
                                    breakpoint: 992,
                                    settings: {
                                        slidesToShow: parseInt(carouselElement.getAttribute('data-lg-items')) || 3,
                                        slidesToScroll: 1
                                    }
                                },
                                {
                                    breakpoint: 768,
                                    settings: {
                                        slidesToShow: parseInt(carouselElement.getAttribute('data-md-items')) || 3,
                                        slidesToScroll: 1
                                    }
                                },
                                {
                                    breakpoint: 576,
                                    settings: {
                                        slidesToShow: parseInt(carouselElement.getAttribute('data-sm-items')) || 2,
                                        slidesToScroll: 1
                                    }
                                },
                                {
                                    breakpoint: 480,
                                    settings: {
                                        slidesToShow: parseInt(carouselElement.getAttribute('data-xs-items')) || 2,
                                        slidesToScroll: 1
                                    }
                                }
                            ]
                        });
                        
                        // Update arrow states after initialization
                        updateArrowStates();
                        
                        // Update arrow states on slide change
                        $carousel.on('afterChange', function() {
                            updateArrowStates();
                        });
                    }
                }
                
                function updateArrowStates() {
                    const $carousel = jQuery('#section_last_viewed_products .aiz-carousel');
                    const $prevArrow = jQuery('#section_last_viewed_products .arrow-prev');
                    const $nextArrow = jQuery('#section_last_viewed_products .arrow-next');
                    
                    if ($carousel.length && $carousel.hasClass('slick-initialized')) {
                        try {
                            const slickInstance = $carousel.slick('getSlick');
                            const currentSlide = slickInstance.currentSlide;
                            const slideCount = slickInstance.slideCount;
                            const slidesToShow = slickInstance.options.slidesToShow;
                            
                            // Update prev arrow
                            if (currentSlide === 0) {
                                $prevArrow.addClass('link-disable');
                            } else {
                                $prevArrow.removeClass('link-disable');
                            }
                            
                            // Update next arrow
                            if (currentSlide >= slideCount - slidesToShow) {
                                $nextArrow.addClass('link-disable');
                            } else {
                                $nextArrow.removeClass('link-disable');
                            }
                        } catch(e) {
                            console.log('Error updating arrow states:', e);
                        }
                    }
                }
                
                // Make navigation function available globally for onclick handlers
                window.navigateLastViewedCarousel = function(direction) {
                    const $carousel = jQuery('#section_last_viewed_products .aiz-carousel');
                    const $arrow = jQuery('#section_last_viewed_products .arrow-' + direction);
                    
                    // Don't navigate if arrow is disabled
                    if ($arrow.hasClass('link-disable')) {
                        return;
                    }
                    
                    if ($carousel.length && $carousel.hasClass('slick-initialized')) {
                        if (direction === 'prev') {
                            $carousel.slick('slickPrev');
                        } else if (direction === 'next') {
                            $carousel.slick('slickNext');
                        }
                        
                        // Update arrow states immediately after navigation
                        setTimeout(function() {
                            updateArrowStates();
                        }, 50);
                    }
                };
                
                initLastViewedAnimation();
                initLastViewedCarousel();
                
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', function() {
                        initLastViewedAnimation();
                        initLastViewedCarousel();
                    });
                }
            })();
        </script>
    @endif
</div>
@endif

<!-- footer Description -->
@if (get_setting('footer_title') != null || get_setting('footer_description') != null)
    <section class="bg-light border-top border-bottom mt-auto">
        <div class="container py-4">
            <h1 class="fs-18 fw-700 text-gray-dark mb-3">{{ get_setting('footer_title', null, $system_language->code) }}</h1>
            @php
                $fullDescription = nl2br(get_setting('footer_description', null, $system_language->code));
                $truncateAt = 200;
                $shortDescription = Str::limit(strip_tags($fullDescription), $truncateAt, '');
            @endphp
            
            <div class="footer-desc-container">
                <!-- Desktop view -->
                <div class="d-none d-md-block fs-13 text-gray-dark text-justify">
                    {!! $fullDescription !!}
                </div>
                
                <!-- Mobile view -->
                <div class="d-md-none">
                    <div class="footer-short-desc fs-13 text-gray-dark text-justify">
                        {!! $shortDescription !!}
                        @if(strlen(strip_tags($fullDescription)) > $truncateAt)
                            <a class="footer-read-more text-primary cursor-pointer" 
                               data-toggle="collapse" 
                               href="#footerMobileDesc">
                                ... Read more
                            </a>
                        @endif
                    </div>
                    <div class="collapse footer-full-desc fs-13 text-gray-dark text-justify" id="footerMobileDesc">
                        {!! $fullDescription !!}
                        <a class="footer-read-less text-primary cursor-pointer" data-toggle="collapse" href="#footerMobileDesc">
                            Read less
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

<!-- footer top Bar - Editorial Minimalist Design -->
<section class="footer-policy-section mt-auto" style="background: #ffffff; border-top: 2px solid #000000; border-bottom: 2px solid #000000;">
    <div class="container py-5 py-md-6">
        <div class="row align-items-stretch g-0">
            <!-- Terms & conditions -->
            <div class="col-lg-3 col-md-6 col-6 policy-item-wrapper" data-animation="fade">
                <a class="policy-item h-100 d-flex flex-column justify-content-between p-4 p-md-4 position-relative" href="{{ route('terms') }}">
                    <div class="policy-content">
                        <div class="policy-icon-minimal mb-3">
                            <i class="las la-file-contract"></i>
                        </div>
                        <h4 class="policy-heading mb-2">{{ translate('Terms & conditions') }}</h4>
                        <p class="policy-description mb-0">Legal agreement terms</p>
                    </div>
                    <div class="policy-action">
                        <span class="policy-link-text">Read More</span>
                        <i class="las la-long-arrow-alt-right ml-2"></i>
                    </div>
                </a>
            </div>

            <!-- Return Policy -->
            <div class="col-lg-3 col-md-6 col-6 policy-item-wrapper" data-animation="fade">
                <a class="policy-item h-100 d-flex flex-column justify-content-between p-4 p-md-4 position-relative" href="{{ route('returnpolicy') }}">
                    <div class="policy-content">
                        <div class="policy-icon-minimal mb-3">
                            <i class="las la-undo-alt"></i>
                        </div>
                        <h4 class="policy-heading mb-2">{{ translate('Return Policy') }}</h4>
                        <p class="policy-description mb-0">Easy returns process</p>
                    </div>
                    <div class="policy-action">
                        <span class="policy-link-text">Read More</span>
                        <i class="las la-long-arrow-alt-right ml-2"></i>
                    </div>
                </a>
            </div>

            <!-- Support Policy -->
            <div class="col-lg-3 col-md-6 col-6 policy-item-wrapper" data-animation="fade">
                <a class="policy-item h-100 d-flex flex-column justify-content-between p-4 p-md-4 position-relative" href="{{ route('supportpolicy') }}">
                    <div class="policy-content">
                        <div class="policy-icon-minimal mb-3">
                            <i class="las la-headset"></i>
                        </div>
                        <h4 class="policy-heading mb-2">{{ translate('Support Policy') }}</h4>
                        <p class="policy-description mb-0">Customer support info</p>
                    </div>
                    <div class="policy-action">
                        <span class="policy-link-text">Read More</span>
                        <i class="las la-long-arrow-alt-right ml-2"></i>
                    </div>
                </a>
            </div>

            <!-- Privacy Policy -->
            <div class="col-lg-3 col-md-6 col-6 policy-item-wrapper" data-animation="fade">
                <a class="policy-item h-100 d-flex flex-column justify-content-between p-4 p-md-4 position-relative" href="{{ route('privacypolicy') }}">
                    <div class="policy-content">
                        <div class="policy-icon-minimal mb-3">
                            <i class="las la-shield-alt"></i>
                        </div>
                        <h4 class="policy-heading mb-2">{{ translate('Privacy Policy') }}</h4>
                        <p class="policy-description mb-0">Data protection details</p>
                    </div>
                    <div class="policy-action">
                        <span class="policy-link-text">Read More</span>
                        <i class="las la-long-arrow-alt-right ml-2"></i>
                    </div>
                </a>
            </div>
        </div>
    </div>
    
    <style>
        /* Editorial Minimalist Animations - Directional */
        @keyframes policySlideFromTop {
            from { 
                opacity: 0; 
                transform: translateY(-40px) scale(0.95);
            }
            to { 
                opacity: 1; 
                transform: translateY(0) scale(1);
            }
        }
        
        @keyframes policySlideFromRight {
            from { 
                opacity: 0; 
                transform: translateX(40px) scale(0.95);
            }
            to { 
                opacity: 1; 
                transform: translateX(0) scale(1);
            }
        }
        
        @keyframes policySlideFromLeft {
            from { 
                opacity: 0; 
                transform: translateX(-40px) scale(0.95);
            }
            to { 
                opacity: 1; 
                transform: translateX(0) scale(1);
            }
        }
        
        @keyframes policySlideFromBottom {
            from { 
                opacity: 0; 
                transform: translateY(40px) scale(0.95);
            }
            to { 
                opacity: 1; 
                transform: translateY(0) scale(1);
            }
        }
        
        .footer-policy-section {
            overflow: hidden;
            position: relative;
        }
        
        /* Policy Item Wrapper */
        .policy-item-wrapper {
            opacity: 0;
            border-right: 1px solid #e0e0e0;
        }
        
        .policy-item-wrapper:last-child {
            border-right: none;
        }
        
        /* Directional animations for each card */
        .policy-item-wrapper:nth-child(1).animate-in {
            animation: policySlideFromTop 0.5s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .policy-item-wrapper:nth-child(2).animate-in {
            animation: policySlideFromRight 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.08s forwards;
        }

        .policy-item-wrapper:nth-child(3).animate-in {
            animation: policySlideFromLeft 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.16s forwards;
        }

        .policy-item-wrapper:nth-child(4).animate-in {
            animation: policySlideFromBottom 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.24s forwards;
        }
        
        /* Policy Item Styling */

        .policy-item {
            text-decoration: none;
            background: #ffffff;
            border: none;
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            overflow: hidden;
            min-height: 210px;
            justify-content: center !important;
            gap: 14px;
        }
        /* Thin accent bar that grows on hover (fills the top void) */
        .policy-item::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: #000000;
            transform: scaleX(0);
            transform-origin: left center;
            transition: transform 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
            z-index: 2;
        }
        .policy-item:hover::after {
            background: #ffffff;
            transform: scaleX(1);
        }

        .policy-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #000000;
            transform: translateY(100%);
            transition: transform 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
            z-index: 1;
        }

        .policy-item:hover::before {
            transform: translateY(0);
        }

        /* Policy Number */
        .policy-number {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 48px;
            font-weight: 900;
            color: #000000;
            line-height: 1;
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
            z-index: 2;
        }

        .policy-item:hover .policy-number {
            color: #f5f5f5;
            transform: scale(1.2);
        }

        /* Policy Content */
        .policy-content {
            position: relative;
            z-index: 2;
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        /* Policy Icon Minimal */
        .policy-icon-minimal {
            width: 64px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #000000;
            border-radius: 0;
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
            box-shadow: 8px 8px 0 rgba(0, 0, 0, 0.06);
        }

        .policy-icon-minimal i {
            font-size: 30px;
            color: #ffffff;
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .policy-item:hover .policy-icon-minimal {
            box-shadow: 8px 8px 0 rgba(255, 255, 255, 0.18);
        }

        .policy-item:hover .policy-icon-minimal {
            background: #ffffff;
            transform: rotate(360deg);
        }

        .policy-item:hover .policy-icon-minimal i {
            color: #000000;
        }

        /* Policy Heading */
        .policy-heading {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: #000000;
            line-height: 1.3;
            padding-bottom: 12px;
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
        }
        /* Short divider line under heading to add structure */
        .policy-heading::after {
            content: '';
            display: block;
            width: 36px;
            height: 2px;
            margin-top: 12px;
            background: #000000;
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .policy-item:hover .policy-heading {
            color: #ffffff;
        }
        .policy-item:hover .policy-heading::after {
            width: 56px;
            background: #ffffff;
        }

        /* Policy Description */
        .policy-description {
            font-size: 13px;
            color: #666666;
            letter-spacing: 0.3px;
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .policy-item:hover .policy-description {
            color: #cccccc;
        }

        /* Policy Action */
        .policy-action {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #000000;
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
            margin-top: 4px;
        }

        .policy-action i {
            font-size: 18px;
            transition: transform 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .policy-item:hover .policy-action {
            color: #ffffff;
        }

        .policy-item:hover .policy-action i {
            transform: translateX(10px);
        }
        
        /* Responsive - Tablet */
        @media (max-width: 991.98px) {
            .policy-item-wrapper {
                border-right: none;
                border-bottom: 1px solid #e0e0e0;
            }
            
            .policy-item-wrapper:last-child {
                border-bottom: none;
            }
            
            .policy-item {
                min-height: 195px;
            }

            .policy-heading {
                font-size: 15px;
            }

            .policy-description {
                font-size: 12px;
            }

            .policy-icon-minimal {
                width: 54px;
                height: 54px;
            }

            .policy-icon-minimal i {
                font-size: 24px;
            }
        }
        
        /* Responsive - Mobile */
        @media (max-width: 575.98px) {
            .policy-item-wrapper {
                border-right: 1px solid #e0e0e0;
                border-bottom: 1px solid #e0e0e0;
            }
            
            .policy-item-wrapper:nth-child(2n) {
                border-right: none;
            }
            
            .policy-item-wrapper:nth-last-child(-n+2) {
                border-bottom: none;
            }
            
            .policy-item {
                padding: 1.25rem !important;
                min-height: 170px;
            }

            .policy-heading {
                font-size: 13px;
                letter-spacing: 0.3px;
                padding-bottom: 8px;
            }
            .policy-heading::after {
                margin-top: 8px;
                width: 28px;
            }

            .policy-description {
                font-size: 11px;
                display: none;
            }

            .policy-icon-minimal {
                width: 48px;
                height: 48px;
                margin-bottom: 0.5rem !important;
            }

            .policy-icon-minimal i {
                font-size: 22px;
            }
            
            .policy-action {
                font-size: 10px;
                margin-top: 10px;
            }
            
            .policy-action i {
                font-size: 14px;
            }
            
            /* Faster animations on mobile */
            .policy-item-wrapper:nth-child(1).animate-in {
                animation-duration: 0.5s !important;
                animation-delay: 0s !important;
            }
            
            .policy-item-wrapper:nth-child(2).animate-in {
                animation-duration: 0.5s !important;
                animation-delay: 0.05s !important;
            }
            
            .policy-item-wrapper:nth-child(3).animate-in {
                animation-duration: 0.5s !important;
                animation-delay: 0.1s !important;
            }
            
            .policy-item-wrapper:nth-child(4).animate-in {
                animation-duration: 0.5s !important;
                animation-delay: 0.15s !important;
            }
        }
        
        /* Touch device interactions */
        @media (hover: none) {
            .policy-item:active::before {
                transform: translateY(0);
            }
            
            .policy-item:active .policy-number {
                color: #f5f5f5;
                transform: scale(1.2);
            }
            
            .policy-item:active .policy-icon-minimal {
                background: #000000;
            }
            
            .policy-item:active .policy-icon-minimal i {
                color: #ffffff;
            }
            
            .policy-item:active .policy-heading {
                color: #000000;
            }
            
            .policy-item:active .policy-description {
                color: #666666;
            }
            
            .policy-item:active .policy-action {
                color: #000000;
            }
        }
    </style>
    
    <script>
        (function() {
            let policyAttempts = 0;
            const maxAttempts = 50;
            
            function initPolicyAnimation() {
                const policyItems = document.querySelectorAll('.policy-item-wrapper');
                
                if (!policyItems.length) {
                    policyAttempts++;
                    if (policyAttempts < maxAttempts) {
                        setTimeout(initPolicyAnimation, 100);
                    }
                    return;
                }
                
                if ('IntersectionObserver' in window) {
                    const observer = new IntersectionObserver(function(entries) {
                        entries.forEach(function(entry) {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('animate-in');
                            } else {
                                entry.target.classList.remove('animate-in');
                            }
                        });
                    }, {
                        threshold: 0.15,
                        rootMargin: '0px 0px -100px 0px'
                    });
                    
                    policyItems.forEach(function(item) {
                        observer.observe(item);
                    });
                }
            }
            
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initPolicyAnimation);
            } else {
                initPolicyAnimation();
            }
        })();
    </script>
</section>

<!-- Modern Footer Design -->
<section class="text-light footer-widget pt-md-5 pb-md-0" style="background-color: #000000 !important;">
    <div class="container py-5">
        <!-- footer logo -->
        <div class="mb-5 d-md-none d-block text-center">
            <a href="{{ route('home') }}" class="d-inline-block">
                @if(get_setting('footer_logo') != null)
                    <img class="lazyload h-45px" src="{{ static_asset('assets/img/placeholder-rect.jpg') }}" data-src="{{ uploaded_asset(get_setting('footer_logo')) }}" alt="{{ env('APP_NAME') }}" height="45">
                @else
                    <img class="lazyload h-45px" src="{{ static_asset('assets/img/placeholder-rect.jpg') }}" data-src="{{ static_asset('assets/img/logo.png') }}" alt="{{ env('APP_NAME') }}" height="45">
                @endif
            </a>
        </div>

        <!-- Main Footer Grid -->
        <div class="row pb-4 d-none d-lg-flex">
            <!-- Column 1: Company -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="fs-15 fw-700 text-white mb-4">{{ get_setting('widget_one',null,App::getLocale()) ?: translate('Vibes') }}</h5>
                <ul class="list-unstyled footer-links">
                    @if ( get_setting('widget_one_labels',null,App::getLocale()) !=  null )
                        @foreach (json_decode( get_setting('widget_one_labels',null,App::getLocale()), true) as $key => $value)
                        @php
                            $widget_one_links = '';
                            if(isset(json_decode(get_setting('widget_one_links'), true)[$key])) {
                                $widget_one_links = json_decode(get_setting('widget_one_links'), true)[$key];
                            }
                        @endphp
                        <li class="mb-2">
                            <a href="{{ $widget_one_links }}" class="fs-14 text-white opacity-75 hover-opacity-100 d-inline-block">
                                {{ $value }}
                            </a>
                        </li>
                        @endforeach
                    @endif
                </ul>
                @if(get_setting('contact_address'))
                <div class="mt-3">
                    <span class="fs-14 text-white opacity-75 d-block">
                        <i class="las la-map-marker-alt mr-2"></i>{{ get_setting('contact_address') }}
                    </span>
                </div>
                @endif
                <!-- Contact Info -->
                <div class="mt-4">
                    <p class="fs-14 text-white mb-2">{{ get_setting('contact_phone') }}</p>
                    <a href="mailto:{{ get_setting('contact_email') }}" class="fs-14 text-white opacity-75 hover-opacity-100">{{ get_setting('contact_email')  }}</a>
                </div>
            </div>

            <!-- Column 2: Customer Service -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="fs-15 fw-700 text-white mb-4">{{ translate('Customer Service') }}</h5>
                <ul class="list-unstyled footer-links">
                    <li class="mb-2">
                        <a href="{{ route('terms') }}" class="fs-14 text-white opacity-75 footer-list-link d-flex align-items-center">
                            <i class="las la-angle-double-right footer-arrow-icon"></i>
                            <span class="flex-grow-1">{{ translate('Terms & Conditions') }}</span>
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('returnpolicy') }}" class="fs-14 text-white opacity-75 footer-list-link d-flex align-items-center">
                            <i class="las la-angle-double-right footer-arrow-icon"></i>
                            <span class="flex-grow-1">{{ translate('Return Policy') }}</span>
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('supportpolicy') }}" class="fs-14 text-white opacity-75 footer-list-link d-flex align-items-center">
                            <i class="las la-angle-double-right footer-arrow-icon"></i>
                            <span class="flex-grow-1">{{ translate('Support Policy') }}</span>
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('privacypolicy') }}" class="fs-14 text-white opacity-75 footer-list-link d-flex align-items-center">
                            <i class="las la-angle-double-right footer-arrow-icon"></i>
                            <span class="flex-grow-1">{{ translate('Privacy Policy') }}</span>
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('orders.track') }}" class="fs-14 text-white opacity-75 footer-list-link d-flex align-items-center">
                            <i class="las la-angle-double-right footer-arrow-icon"></i>
                            <span class="flex-grow-1">{{ translate('Track Order') }}</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Column 3: My Account & Resources -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="fs-15 fw-700 text-white mb-4">{{ translate('My Account') }}</h5>
                <ul class="list-unstyled footer-links">
                    @if (Auth::check())
                        <li class="mb-2">
                            <a class="fs-14 text-white opacity-75 footer-list-link d-flex align-items-center" href="{{ route('logout') }}">
                                <i class="las la-angle-double-right footer-arrow-icon"></i>
                                <span class="flex-grow-1">{{ translate('Logout') }}</span>
                            </a>
                        </li>
                    @else
                        <li class="mb-2">
                            <a class="fs-14 text-white opacity-75 footer-list-link d-flex align-items-center" href="{{ route('user.login') }}">
                                <i class="las la-angle-double-right footer-arrow-icon"></i>
                                <span class="flex-grow-1">{{ translate('Login') }}</span>
                            </a>
                        </li>
                    @endif
                    <li class="mb-2">
                        <a class="fs-14 text-white opacity-75 footer-list-link d-flex align-items-center" href="{{ route('purchase_history.index') }}">
                            <i class="las la-angle-double-right footer-arrow-icon"></i>
                            <span class="flex-grow-1">{{ translate('Order History') }}</span>
                        </a>
                    </li>
                    {{-- <li class="mb-2">
                        <a class="fs-14 text-white opacity-75 footer-list-link d-flex align-items-center" href="{{ route('wishlists.index') }}">
                            <i class="las la-angle-double-right footer-arrow-icon"></i>
                            <span class="flex-grow-1">{{ translate('My Wishlist') }}</span>
                        </a>
                    </li> --}}

                    @if (get_setting('vendor_system_activation') == 1)
                        <li class="mb-2">
                            <a class="fs-14 text-white opacity-75 footer-list-link d-flex align-items-center" href="{{ route(get_setting('seller_registration_verify') === '1' ? 'shop-reg.verification' : 'shops.create')  }}">
                                <i class="las la-angle-double-right footer-arrow-icon"></i>
                                <span class="flex-grow-1">{{ translate('Become A Seller') }}</span>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>

            <!-- Column 4: Stay Connected -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="fs-15 fw-700 text-white mb-4">{{ translate('Stay Connected') }}</h5>
                
                <!-- Social Icons -->
                @if ( get_setting('show_social_links') )
                    <div class="mb-4">
                        <ul class="list-inline mb-0">
                            @if (!empty(get_setting('instagram_link')))
                                <li class="list-inline-item mr-3">
                                    <a href="{{ get_setting('instagram_link') }}" target="_blank" class="social-icon-link social-instagram d-inline-block" style="font-size: 24px; background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                                        <i class="lab la-instagram"></i>
                                    </a>
                                </li>
                            @endif
                            @if (!empty(get_setting('facebook_link')))
                                <li class="list-inline-item mr-3">
                                    <a href="{{ get_setting('facebook_link') }}" target="_blank" class="social-icon-link social-facebook d-inline-block" style="font-size: 24px; color: #1877F2;">
                                        <i class="lab la-facebook-f"></i>
                                    </a>
                                </li>
                            @endif
                            @if (!empty(get_setting('twitter_link')))
                                <li class="list-inline-item mr-3">
                                    <a href="{{ get_setting('twitter_link') }}" target="_blank" class="social-icon-link social-twitter d-inline-block" style="font-size: 24px; color: #1DA1F2;">
                                        <i class="lab la-twitter"></i>
                                    </a>
                                </li>
                            @endif
                            @if (!empty(get_setting('youtube_link')))
                                <li class="list-inline-item mr-3">
                                    <a href="{{ get_setting('youtube_link') }}" target="_blank" class="social-icon-link social-youtube d-inline-block" style="font-size: 24px; color: #FF0000;">
                                        <i class="lab la-youtube"></i>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                @endif

                <p class="fs-13 text-white opacity-75 mb-3">{{ translate('Be one of the first to receive new product launches, sale offers, collabs & more.') }}</p>
                
                <!-- Newsletter Signup -->
                @if(get_setting('newsletter_activation'))
                    <form method="POST" action="{{ route('subscribers.store') }}">
                        @csrf
                        <div class="position-relative">
                            <input type="email" name="email" class="form-control bg-transparent text-white px-3 py-2" style="border: 1px solid #fff; border-radius: 25px; padding-right: 45px !important;" placeholder="{{ translate('Your email') }}" required>
                            <button type="submit" class="btn btn-link text-white position-absolute" style="right: 5px; top: 50%; transform: translateY(-50%); padding: 0; width: 35px; height: 35px;">
                                <i class="las la-arrow-right fs-18"></i>
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        <!-- Mobile Apps & Brand Section -->
        <div class="row py-4 border-top d-none d-lg-flex" style="border-color: #333 !important;">
            <!-- Language/Currency Selector Area -->
            <div class="col-lg-6">
                <div class="d-flex align-items-center flex-wrap">
                    <!-- You can add country flags here if needed -->
                    <span class="text-white fs-13 opacity-75">{{ translate('Bangladesh | BDT') }}</span>
                </div>
            </div>
            
            <!-- Mobile Apps -->
            <div class="col-lg-6 text-lg-right">
            <div class="mb-0 d-sm-none d-md-block">
            <a href="{{ route('home') }}" class="d-inline-block">
                @if(get_setting('footer_logo') != null)
                    <img class="lazyload h-45px" src="{{ static_asset('assets/img/placeholder-rect.jpg') }}" data-src="{{ uploaded_asset(get_setting('footer_logo')) }}" alt="{{ env('APP_NAME') }}" height="45">
                @else
                    <img class="lazyload h-45px" src="{{ static_asset('assets/img/placeholder-rect.jpg') }}" data-src="{{ static_asset('assets/img/logo.png') }}" alt="{{ env('APP_NAME') }}" height="45">
                @endif
            </a>
        </div>
                <!-- @if((get_setting('play_store_link') != null) || (get_setting('app_store_link') != null))
                    <div class="d-inline-flex align-items-center">
                        @if(get_setting('play_store_link') != null)
                            <a href="{{ get_setting('play_store_link') }}" target="_blank" class="mr-3">
                                <img class="lazyload" src="{{ static_asset('assets/img/placeholder-rect.jpg') }}" data-src="{{ static_asset('assets/img/play.png') }}" alt="Play Store" height="40">
                            </a>
                        @endif
                        @if(get_setting('app_store_link') != null)
                            <a href="{{ get_setting('app_store_link') }}" target="_blank">
                                <img class="lazyload" src="{{ static_asset('assets/img/placeholder-rect.jpg') }}" data-src="{{ static_asset('assets/img/app.png') }}" alt="App Store" height="40">
                            </a>
                        @endif
                    </div>
                @endif -->
            </div>
        </div>
    </div>
</section>

<!-- Mobile Accordion Footer Widgets -->
<section class="d-lg-none text-light footer-mobile" style="background-color: #000000 !important;">
    <div class="container py-4">
        <!-- Company -->
        <div class="footer-acc-wrap is-open" style="background-color: #000000;">
            <div class="footer-acc-head" style="background-color: #000000; border-bottom: 1px solid #333;">
                <button type="button" class="footer-acc-btn fs-14 text-white bg-transparent py-3">{{ get_setting('widget_one',null,App::getLocale()) ?: translate('Vibes') }}</button>
            </div>
            <div class="footer-acc-panel bg-transparent" style="background-color: #000000 !important;">
                <ul class="list-unstyled py-3">
                    @if ( get_setting('widget_one_labels',null,App::getLocale()) !=  null )
                        @foreach (json_decode( get_setting('widget_one_labels',null,App::getLocale()), true) as $key => $value)
                        @php
                            $widget_one_links = '';
                            if(isset(json_decode(get_setting('widget_one_links'), true)[$key])) {
                                $widget_one_links = json_decode(get_setting('widget_one_links'), true)[$key];
                            }
                        @endphp
                        <li class="mb-2">
                            <a href="{{ $widget_one_links }}" class="fs-14 text-white opacity-75">
                                {{ $value }}
                            </a>
                        </li>
                        @endforeach
                    @endif
                    <li class="mt-3">
                        <p class="fs-14 text-white mb-2">{{ get_setting('contact_phone') }}</p>
                        <a href="mailto:{{ get_setting('contact_email') }}" class="fs-14 text-white opacity-75">{{ get_setting('contact_email')  }}</a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Customer Service -->
        <div class="footer-acc-wrap is-open" style="background-color: #000000;">
            <div class="footer-acc-head" style="background-color: #000000; border-bottom: 1px solid #333;">
                <button type="button" class="footer-acc-btn fs-14 text-white bg-transparent py-3">{{ translate('Customer Service') }}</button>
            </div>
            <div class="footer-acc-panel bg-transparent" style="background-color: #000000 !important;">
                <ul class="list-unstyled py-3">
                    <li class="mb-2">
                        <a href="{{ route('terms') }}" class="fs-14 text-white opacity-75">
                            {{ translate('Terms & Conditions') }}
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('returnpolicy') }}" class="fs-14 text-white opacity-75">
                            {{ translate('Return Policy') }}
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('supportpolicy') }}" class="fs-14 text-white opacity-75">
                            {{ translate('Support Policy') }}
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('privacypolicy') }}" class="fs-14 text-white opacity-75">
                            {{ translate('Privacy Policy') }}
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('orders.track') }}" class="fs-14 text-white opacity-75">
                            {{ translate('Track Order') }}
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- My Account -->
        <div class="footer-acc-wrap is-open" style="background-color: #000000;">
            <div class="footer-acc-head" style="background-color: #000000; border-bottom: 1px solid #333;">
                <button type="button" class="footer-acc-btn fs-14 text-white bg-transparent py-3">{{ translate('My Account') }}</button>
            </div>
            <div class="footer-acc-panel bg-transparent" style="background-color: #000000 !important;">
                <ul class="list-unstyled py-3">
                    @if (Auth::check())
                        <li class="mb-2">
                            <a class="fs-14 text-white opacity-75" href="{{ route('logout') }}">
                                {{ translate('Logout') }}
                            </a>
                        </li>
                    @else
                        <li class="mb-2">
                            <a class="fs-14 text-white opacity-75" href="{{ route('user.login') }}">
                                {{ translate('Login') }}
                            </a>
                        </li>
                    @endif
                    <li class="mb-2">
                        <a class="fs-14 text-white opacity-75" href="{{ route('purchase_history.index') }}">
                            {{ translate('Order History') }}
                        </a>
                    </li>
                    {{-- <li class="mb-2">
                        <a class="fs-14 text-white opacity-75" href="{{ route('wishlists.index') }}">
                            {{ translate('My Wishlist') }}
                        </a>
                    </li> --}}
                    @if (get_setting('vendor_system_activation') == 1)
                        <li class="mb-2">
                            <a class="fs-14 text-white opacity-75" href="{{ route(get_setting('seller_registration_verify') === '1' ? 'shop-reg.verification' : 'shops.create')  }}">
                                {{ translate('Become A Seller') }}
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>

        <!-- Stay Connected -->
        <div class="footer-acc-wrap is-open" style="background-color: #000000;">
            <div class="footer-acc-head" style="background-color: #000000; border-bottom: 1px solid #333;">
                <button type="button" class="footer-acc-btn fs-14 text-white bg-transparent py-3">{{ translate('Stay Connected') }}</button>
            </div>
            <div class="footer-acc-panel bg-transparent" style="background-color: #000000 !important;">
                <div class="py-3">
                    <!-- Social Icons -->
                    @if ( get_setting('show_social_links') )
                        <div class="mb-3">
                            <ul class="list-inline mb-0">
                                @if (!empty(get_setting('instagram_link')))
                                    <li class="list-inline-item mr-3">
                                        <a href="{{ get_setting('instagram_link') }}" target="_blank" class="social-icon-link social-instagram" style="font-size: 24px; background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                                            <i class="lab la-instagram"></i>
                                        </a>
                                    </li>
                                @endif
                                @if (!empty(get_setting('facebook_link')))
                                    <li class="list-inline-item mr-3">
                                        <a href="{{ get_setting('facebook_link') }}" target="_blank" class="social-icon-link social-facebook" style="font-size: 24px; color: #1877F2;">
                                            <i class="lab la-facebook-f"></i>
                                        </a>
                                    </li>
                                @endif
                                @if (!empty(get_setting('twitter_link')))
                                    <li class="list-inline-item mr-3">
                                        <a href="{{ get_setting('twitter_link') }}" target="_blank" class="social-icon-link social-twitter" style="font-size: 24px; color: #1DA1F2;">
                                            <i class="lab la-twitter"></i>
                                        </a>
                                    </li>
                                @endif
                                @if (!empty(get_setting('youtube_link')))
                                    <li class="list-inline-item mr-3">
                                        <a href="{{ get_setting('youtube_link') }}" target="_blank" class="social-icon-link social-youtube" style="font-size: 24px; color: #FF0000;">
                                            <i class="lab la-youtube"></i>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    @endif

                    <p class="fs-13 text-white opacity-75 mb-3">{{ translate('Be one of the first to receive new product launches, sale offers, collabs & more.') }}</p>
                    
                    <!-- Newsletter Signup -->
                    @if(get_setting('newsletter_activation'))
                        <form method="POST" action="{{ route('subscribers.store') }}">
                            @csrf
                            <div class="position-relative">
                                <input type="email" name="email" class="form-control bg-transparent text-white px-3 py-2" style="border: 1px solid #fff; border-radius: 25px; padding-right: 45px !important;" placeholder="{{ translate('Your email') }}" required>
                                <button type="submit" class="btn btn-link text-white position-absolute" style="right: 5px; top: 50%; transform: translateY(-50%); padding: 0; width: 35px; height: 35px;">
                                    <i class="las la-arrow-right fs-18"></i>
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <!-- Mobile Apps -->
        @if((get_setting('play_store_link') != null) || (get_setting('app_store_link') != null))
            <div class="py-4 border-top" style="border-color: #333 !important;">
                <div class="d-flex align-items-center">
                    @if(get_setting('play_store_link') != null)
                        <a href="{{ get_setting('play_store_link') }}" target="_blank" class="mr-3">
                            <img class="lazyload" src="{{ static_asset('assets/img/placeholder-rect.jpg') }}" data-src="{{ static_asset('assets/img/play.png') }}" alt="Play Store" height="40">
                        </a>
                    @endif
                    @if(get_setting('app_store_link') != null)
                        <a href="{{ get_setting('app_store_link') }}" target="_blank">
                            <img class="lazyload" src="{{ static_asset('assets/img/placeholder-rect.jpg') }}" data-src="{{ static_asset('assets/img/app.png') }}" alt="App Store" height="40">
                        </a>
                    @endif
                </div>
            </div>
        @endif
    </div>
</section>

<!-- FOOTER COPYRIGHT BAR -->
<footer class="pt-1 pb-1 pb-xl-1 text-white" style="background-color: #4a3f35;">
    <div class="container">
        <div class="row align-items-center py-3">
            <!-- Copyright -->
            <div class="col-lg-6 col-md-6 order-1 order-md-0 mb-3 mb-md-0">
                <div class="text-center text-md-left fs-13" current-verison="{{get_setting("current_version")}}">
                    {!! get_setting('frontend_copyright_text', null, App::getLocale()) !!}
                </div>
            </div>

            <!-- Back to Top & Payment Methods -->
            <div class="col-lg-6 col-md-6 mb-3 mb-md-0">
                <div class="d-flex align-items-center justify-content-center justify-content-md-end">
                    <!-- Payment Method Images -->
                    @if ( get_setting('payment_method_images') !=  null )
                        <ul class="list-inline mb-0 mr-4">
                            @foreach (explode(',', get_setting('payment_method_images')) as $key => $value)
                                <li class="list-inline-item mr-2">
                                    <img src="{{ uploaded_asset($value) }}" height="20" class="mw-100 h-auto" style="max-height: 20px" alt="{{ translate('payment_method') }}">
                                </li>
                            @endforeach
                        </ul>
                    @endif
                    
                    <!-- Back to Top -->
                    <a href="#" onclick="scrollToTop(); return false;" class="text-white text-decoration-none fs-13 d-flex align-items-center hover-opacity-75">
                        <span class="mr-2">{{ translate('Back to top') }}</span>
                        <i class="las la-arrow-up arrow-up-animated"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>

<script>
    function scrollToTop() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }
    // Footer mobile accordions: open by default, click heading to collapse/expand
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.footer-acc-btn, .footer-acc-head');
        if (!btn) return;
        var wrap = btn.closest('.footer-acc-wrap');
        if (wrap) wrap.classList.toggle('is-open');
    });
</script>

<style>
    /* ===== Footer mobile: centered + collapsible accordions ===== */
    .footer-mobile{ text-align:center; }
    .footer-mobile .list-unstyled{ padding-left:0; }
    .footer-mobile .list-inline{ justify-content:center; display:flex; flex-wrap:wrap; }
    .footer-mobile form{ max-width:340px; margin-left:auto; margin-right:auto; }

    .footer-acc-wrap{ overflow:hidden; }
    .footer-acc-head{ cursor:pointer; }
    .footer-acc-btn{
        width:100%; text-align:center; border:none; cursor:pointer;
        display:flex; align-items:center; justify-content:center; gap:9px;
    }
    .footer-acc-btn::after{
        content:''; width:8px; height:8px; margin-top:-3px;
        border-right:2px solid currentColor; border-bottom:2px solid currentColor;
        transform:rotate(45deg); transition:transform .3s ease; opacity:.75;
    }
    .footer-acc-wrap:not(.is-open) .footer-acc-btn::after{ transform:rotate(-45deg); }
    .footer-acc-panel{
        max-height:1500px; opacity:1; overflow:hidden;
        transition:max-height .35s ease, opacity .3s ease;
    }
    .footer-acc-wrap:not(.is-open) .footer-acc-panel{ max-height:0; opacity:0; }

    /* Footer Link Hover Effects */
    .footer-links a:hover,
    .opacity-75:hover {
        opacity: 1 !important;
        transition: opacity 0.3s ease;
    }
    
    .hover-opacity-100:hover {
        opacity: 1 !important;
        transition: opacity 0.3s ease;
    }
    
    .hover-opacity-75:hover {
        opacity: 0.75 !important;
        transition: opacity 0.3s ease;
    }
    
    /* Animated Arrow Up Icon */
    .arrow-up-animated {
        animation: bounceUpDown 1.5s ease-in-out infinite;
        display: inline-block;
    }
    
    @keyframes bounceUpDown {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-8px);
        }
    }
    
    /* Footer List Link Hover Effects */
    .footer-list-link {
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        padding: 4px 0;
        position: relative;
    }
    
    .footer-list-link .footer-arrow-icon {
        font-size: 14px;
        margin-right: 8px;
        opacity: 0.5;
        transform: translateX(0);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .footer-list-link span {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .footer-list-link:hover {
        color: #667eea !important;
        opacity: 1 !important;
        text-decoration: none;
        transform: translateX(5px);
    }
    
    .footer-list-link:hover span {
        font-size: 15px !important;
        font-weight: 500;
    }
    
    .footer-list-link:hover .footer-arrow-icon {
        opacity: 1;
        transform: translateX(5px);
        color: #667eea;
        animation: arrowPulse 0.6s ease-in-out;
    }
    
    @keyframes arrowPulse {
        0%, 100% {
            transform: translateX(5px) scale(1);
        }
        50% {
            transform: translateX(8px) scale(1.1);
        }
    }
    
    /* Social Icon Hover Effects */
    .social-icon-link {
        transition: all 0.3s ease;
        display: inline-block;
    }
    
    .social-icon-link:hover {
        transform: translateY(-3px) scale(1.1);
        text-decoration: none;
    }
    
    /* Instagram - Gradient Pink to Purple */
    .social-instagram:hover {
        background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    /* Facebook - Blue */
    .social-facebook:hover {
        color: #1877F2 !important;
    }
    
    /* Twitter - Light Blue */
    .social-twitter:hover {
        color: #1DA1F2 !important;
    }
    
    /* YouTube - Red */
    .social-youtube:hover {
        color: #FF0000 !important;
    }
</style>

@php
    $mnavPrimary = get_setting('base_color', '#d43533');
    $mnavHex = ltrim($mnavPrimary, '#');
    if (strlen($mnavHex) === 3) {
        $mnavHex = $mnavHex[0].$mnavHex[0].$mnavHex[1].$mnavHex[1].$mnavHex[2].$mnavHex[2];
    }
    $mnavRgb = strlen($mnavHex) === 6
        ? hexdec(substr($mnavHex,0,2)).','.hexdec(substr($mnavHex,2,2)).','.hexdec(substr($mnavHex,4,2))
        : '212,53,51';
    $mnavCartCount = count(get_user_cart());
@endphp
<style>
    :root {
        --mnav-primary: {{ $mnavPrimary }};
        --mnav-primary-rgb: {{ $mnavRgb }};
    }
    @media (max-width: 1199px) {
        body {
            padding-bottom: calc(62px + env(safe-area-inset-bottom, 0px)) !important;
        }
    }
    .vibes-mnav.aiz-mobile-bottom-nav {
        position: fixed;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 10080;
        margin: 0 !important;
        border: none !important;
        border-top: 1px solid rgba(15, 23, 42, 0.08) !important;
        background: rgba(255, 255, 255, 0.97) !important;
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        box-shadow: 0 -4px 24px rgba(15, 23, 42, 0.1);
        padding: 6px 8px calc(6px + env(safe-area-inset-bottom, 0px));
    }
    .vibes-mnav__inner {
        display: flex;
        align-items: center;
        justify-content: space-around;
        max-width: 520px;
        margin: 0 auto;
        gap: 2px;
    }
    .vibes-mnav__item {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 3px;
        padding: 4px 2px;
        min-height: 50px;
        text-decoration: none !important;
        color: #64748b;
        border-radius: 10px;
        transition: color 0.2s, background 0.2s;
        -webkit-tap-highlight-color: transparent;
        position: relative;
    }
    .vibes-mnav__icon-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        line-height: 1;
    }
    .vibes-mnav__item i {
        font-size: 1.25rem;
        line-height: 1;
        transition: transform 0.2s;
    }
    .vibes-mnav__label {
        font-size: 0.625rem;
        font-weight: 600;
        line-height: 1.2;
        letter-spacing: 0.01em;
        white-space: nowrap;
    }
    .vibes-mnav__item--active {
        color: var(--mnav-primary) !important;
        background: rgba(var(--mnav-primary-rgb), 0.08);
    }
    .vibes-mnav__item--active i { transform: scale(1.05); }
    .vibes-mnav__item:active { background: rgba(var(--mnav-primary-rgb), 0.12); }

    .vibes-mnav__badge {
        position: absolute;
        top: -5px;
        right: -9px;
        min-width: 16px;
        height: 16px;
        padding: 0 4px;
        border-radius: 100px;
        background: #ef4444;
        color: #fff;
        font-size: 0.5625rem;
        font-weight: 700;
        line-height: 16px;
        text-align: center;
        border: 1.5px solid #fff;
    }
    .vibes-mnav__badge:empty,
    .vibes-mnav__badge[data-count="0"] {
        display: none !important;
    }
    .vibes-mnav__dot {
        position: absolute;
        top: 0;
        right: 0;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #ef4444;
        border: 1.5px solid #fff;
    }
    .vibes-mnav__avatar {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        object-fit: cover;
        border: 1.5px solid #e2e8f0;
    }
    .vibes-mnav__item--active .vibes-mnav__avatar {
        border-color: var(--mnav-primary);
    }
    .vibes-mnav__item--cart.vibes-mnav__item--filled {
        background: #0f172a !important;
        color: #fff !important;
    }
    .vibes-mnav__item--cart.vibes-mnav__item--filled .vibes-mnav__label {
        color: #fff !important;
    }
    .vibes-mnav__item--cart.vibes-mnav__item--filled i {
        color: #fff !important;
    }
    .vibes-mnav__item--cart.vibes-mnav__item--filled.vibes-mnav__item--active {
        background: #1e293b !important;
        color: #fff !important;
    }
    .vibes-mnav__item--cart.vibes-mnav__item--filled .vibes-mnav__badge {
        background: var(--mnav-primary);
        border-color: #0f172a;
    }
</style>

{{-- ===== Cinematic 3D upgrade: floating glass dock nav + fiery discount badges ===== --}}
<style>
    /* ---------- Modern cinematic 3D bottom nav (floating glass dock) ---------- */
    @media (max-width: 1199px) {
        body {
            padding-bottom: calc(82px + env(safe-area-inset-bottom, 0px)) !important;
        }
    }
    .vibes-mnav.aiz-mobile-bottom-nav {
        left: 12px !important;
        right: 12px !important;
        bottom: calc(10px + env(safe-area-inset-bottom, 0px)) !important;
        border-radius: 24px !important;
        border: 1px solid rgba(255, 255, 255, 0.55) !important;
        border-top: 1px solid rgba(255, 255, 255, 0.7) !important;
        background:
            linear-gradient(180deg, rgba(255, 255, 255, 0.95) 0%, rgba(244, 247, 251, 0.9) 100%) !important;
        backdrop-filter: blur(22px) saturate(170%);
        -webkit-backdrop-filter: blur(22px) saturate(170%);
        /* The dock already clears the home indicator via `bottom: 10px + safe-area`,
           so DON'T add safe-area to the internal padding too — that double-counts it
           and leaves a tall empty gap inside the dock once iOS Safari's toolbar
           collapses on scroll (safe-area jumps from 0 to ~34px). Keep it symmetric. */
        padding: 9px 10px !important;
        box-shadow:
            0 1px 0 rgba(255, 255, 255, 0.95) inset,
            0 -10px 22px -16px rgba(15, 23, 42, 0.25) inset,
            0 16px 38px -10px rgba(15, 23, 42, 0.42),
            0 6px 16px -8px rgba(15, 23, 42, 0.28) !important;
        transition: box-shadow .3s ease;
    }
    .vibes-mnav__inner { gap: 4px; }
    .vibes-mnav__item {
        border-radius: 14px;
        transition: transform .25s cubic-bezier(.34,1.56,.64,1), background .25s ease, color .2s ease, box-shadow .25s ease;
        will-change: transform;
    }
    .vibes-mnav__item i { transition: transform .25s cubic-bezier(.34,1.56,.64,1), filter .25s ease; }
    .vibes-mnav__item:active { transform: translateY(1px) scale(.97); }
    /* Raised 3D active pill with brand glow + lifted icon */
    .vibes-mnav__item--active {
        color: var(--mnav-primary) !important;
        background: linear-gradient(180deg, rgba(var(--mnav-primary-rgb), 0.18) 0%, rgba(var(--mnav-primary-rgb), 0.07) 100%) !important;
        box-shadow:
            0 1px 0 rgba(255, 255, 255, 0.9) inset,
            0 -2px 6px rgba(var(--mnav-primary-rgb), 0.18) inset,
            0 8px 18px -8px rgba(var(--mnav-primary-rgb), 0.6);
        transform: translateY(-3px);
    }
    .vibes-mnav__item--active i {
        transform: translateY(-1px) scale(1.12);
        filter: drop-shadow(0 4px 8px rgba(var(--mnav-primary-rgb), 0.55));
    }
    .vibes-mnav__item--active .vibes-mnav__label { font-weight: 800; }
    /* Cart filled item keeps its premium dark look but floats in 3D too */
    .vibes-mnav__item--cart.vibes-mnav__item--filled {
        background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%) !important;
        box-shadow:
            0 1px 0 rgba(255, 255, 255, 0.12) inset,
            0 10px 22px -10px rgba(15, 23, 42, 0.8);
        transform: translateY(-3px);
    }
    @media (prefers-reduced-motion: reduce) {
        .vibes-mnav__item, .vibes-mnav__item i { transition: none !important; }
        .vibes-mnav__item--active, .vibes-mnav__item--cart.vibes-mnav__item--filled { transform: none !important; }
    }

</style>

<!-- Mobile bottom nav -->
<nav class="aiz-mobile-bottom-nav vibes-mnav d-xl-none" aria-label="{{ translate('Mobile navigation') }}">
    <div class="vibes-mnav__inner">
        <a href="{{ route('cart') }}" class="vibes-mnav__item vibes-mnav__item--cart {{ $mnavCartCount > 0 ? 'vibes-mnav__item--filled' : '' }} {{ areActiveRoutes(['cart'], 'vibes-mnav__item--active') }}">
            <span class="vibes-mnav__icon-wrap">
                <i class="las la-shopping-cart"></i>
                <span class="vibes-mnav__badge cart-count" data-count="{{ $mnavCartCount }}" @if($mnavCartCount <= 0) style="display:none" @endif>{{ $mnavCartCount }}</span>
            </span>
            <span class="vibes-mnav__label">{{ translate('Cart') }}</span>
        </a>

        <a href="{{ route('home') }}" class="vibes-mnav__item {{ areActiveRoutes(['home'], 'vibes-mnav__item--active') }}">
            <span class="vibes-mnav__icon-wrap"><i class="las la-home"></i></span>
            <span class="vibes-mnav__label">{{ translate('Home') }}</span>
        </a>

        <a href="{{ route('categories.all') }}" class="vibes-mnav__item {{ areActiveRoutes(['categories.all'], 'vibes-mnav__item--active') }}">
            <span class="vibes-mnav__icon-wrap"><i class="las la-th-large"></i></span>
            <span class="vibes-mnav__label">{{ translate('Categories') }}</span>
        </a>

        @if (Auth::check() && auth()->user()->user_type == 'customer')
            <a href="{{ route('customer.all-notifications') }}" class="vibes-mnav__item {{ areActiveRoutes(['customer.all-notifications'], 'vibes-mnav__item--active') }}">
                <span class="vibes-mnav__icon-wrap">
                    <i class="las la-bell"></i>
                    @if(count(Auth::user()->unreadNotifications) > 0)
                        <span class="vibes-mnav__dot"></span>
                    @endif
                </span>
                <span class="vibes-mnav__label">{{ translate('Alerts') }}</span>
            </a>
        @endif

        @if (Auth::check())
            @if(isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="vibes-mnav__item">
                    <span class="vibes-mnav__icon-wrap">
                        @if($user->avatar_original != null)
                            <img src="{{ $user_avatar }}" alt="" class="vibes-mnav__avatar">
                        @else
                            <i class="las la-user-shield"></i>
                        @endif
                    </span>
                    <span class="vibes-mnav__label">{{ translate('Account') }}</span>
                </a>
            @elseif(isSeller())
                <a href="{{ route('dashboard') }}" class="vibes-mnav__item">
                    <span class="vibes-mnav__icon-wrap">
                        @if($user->avatar_original != null)
                            <img src="{{ $user_avatar }}" alt="" class="vibes-mnav__avatar">
                        @else
                            <i class="las la-store"></i>
                        @endif
                    </span>
                    <span class="vibes-mnav__label">{{ translate('Account') }}</span>
                </a>
            @else
                <a href="javascript:void(0)" class="vibes-mnav__item mobile-side-nav-thumb"
                    data-toggle="class-toggle" data-backdrop="static" data-target=".aiz-mobile-side-nav">
                    <span class="vibes-mnav__icon-wrap">
                        @if($user->avatar_original != null)
                            <img src="{{ $user_avatar }}" alt="" class="vibes-mnav__avatar">
                        @else
                            <i class="las la-user"></i>
                        @endif
                    </span>
                    <span class="vibes-mnav__label">{{ translate('Account') }}</span>
                </a>
            @endif
        @else
            <a href="{{ route('user.login') }}" class="vibes-mnav__item {{ areActiveRoutes(['user.login', 'user.registration'], 'vibes-mnav__item--active') }}">
                <span class="vibes-mnav__icon-wrap"><i class="las la-user"></i></span>
                <span class="vibes-mnav__label">{{ translate('Login') }}</span>
            </a>
        @endif
    </div>
</nav>

@if (Auth::check() && auth()->user()->user_type == 'customer')
    <!-- User Side nav -->
    <div class="aiz-mobile-side-nav collapse-sidebar-wrap sidebar-xl d-xl-none z-1035">
        <div class="overlay dark c-pointer overlay-fixed" data-toggle="class-toggle" data-backdrop="static" data-target=".aiz-mobile-side-nav" data-same=".mobile-side-nav-thumb"></div>
        <div class="collapse-sidebar bg-white">
            @include('frontend.inc.user_side_nav')
        </div>
    </div>
@endif
</div>