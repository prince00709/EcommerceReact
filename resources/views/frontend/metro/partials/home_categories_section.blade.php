@if (get_setting('home_categories') != null)
    @php
        $home_categories = json_decode(get_setting('home_categories'));
        $categories = get_category($home_categories);
    @endphp
    @if (count($categories) > 0)
        <style>
            .category-section-item .category-shell {
                border-radius: 16px;
                overflow: hidden;
                box-shadow: 0 4px 20px rgba(0,0,0,0.08);
                gap: 0;
                align-items: stretch;
            }
            .category-section-item .category-banner-col {
                flex: 0 0 clamp(260px, 28vw, 380px);
                min-height: clamp(220px, 32vw, 420px);
                overflow: hidden;
            }
            .category-section-item .category-products-col {
                min-width: 0;
            }

            .category-section-item .home-category-banner::before,
            .category-section-item .home-category-banner::after {
                display: none !important;
                content: none !important;
            }

            /* Product Card 4:5 Aspect Ratio Styling - MUCH BIGGER */
            .category-section-item .carousel-box {
                padding: 10px 12px 14px;
            }
            .category-section-item .aiz-card-box {
                border: 0;
                border-radius: 16px;
                overflow: hidden;
                transition: all 0.3s ease;
                background: #fff;
                height: 100%;
                display: flex;
                flex-direction: column;
                position: relative;
            }
            .category-section-item .aiz-card-box::after {
                content: '';
                position: absolute;
                inset: 0;
                border: 2px solid #e8e8e8;
                border-radius: inherit;
                pointer-events: none;
                z-index: 3;
                transition: border-color 0.3s ease;
            }
            /* Product image container ratio */
            .category-section-item .carousel-box .aiz-card-box > .position-relative {
                aspect-ratio: 4 / 5 !important;
                height: auto !important;
                min-height: unset !important;
            }
            .category-section-item .aiz-card-box .img-fit,
            .category-section-item .aiz-card-box img {
                aspect-ratio: 4 / 5;
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform 0.4s ease;
                transform-origin: center top;
            }
            .category-section-item .aiz-card-box-data {
                padding: 20px 16px;
            }
            /* Ensure text content doesn't overflow */
            .category-section-item .p-2 {
                padding: 14px 12px !important;
                min-height: 96px;
            }
            .category-section-item .home-category-banner img {
                min-height: 100%;
            }

            @media (max-width: 1199.98px) {
                .category-section-item .category-banner-col {
                    flex-basis: clamp(240px, 30vw, 320px);
                }
                .category-section-item .aiz-carousel {
                    --items-gap: 10px;
                }
            }

            @media (max-width: 991.98px) {
                .category-section-item .category-shell {
                    border-radius: 14px;
                }
                .category-section-item .category-banner-col {
                    flex-basis: clamp(220px, 34vw, 280px);
                    min-height: clamp(200px, 30vw, 280px);
                }
            }

            @media (max-width: 767px) {
                .category-section-item .category-shell {
                    flex-direction: column;
                    border-radius: 12px;
                }
                .category-section-item .category-banner-col {
                    flex: 0 0 auto;
                    width: 100%;
                    min-height: 220px;
                }
                .category-section-item .category-products-col {
                    width: 100%;
                }
                .category-section-item .carousel-box {
                    padding: 8px 6px 10px;
                }
                .category-section-item .aiz-card-box {
                    border-width: 1px;
                    border-radius: 12px;
                }
                .category-section-item .aiz-card-box::after {
                    border-width: 1px;
                    border-radius: 12px;
                }
                .category-section-item .carousel-box .aiz-card-box > .position-relative {
                    aspect-ratio: 3 / 4 !important;
                }
                .category-section-item .p-2 {
                    min-height: 88px;
                    padding: 12px 10px !important;
                }
            }

            @media (max-width: 575px) {
                .category-section-item .category-banner-col {
                    min-height: 190px;
                }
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
            
            /* Category section animations */
            .category-section-item:not(.animate-in) .home-category-banner,
            .category-section-item:not(.animate-in) .carousel-box {
                opacity: 0;
            }
            .category-section-item.animate-in .home-category-banner {
                animation: slideInLeft 0.6s ease-out 0.12s both;
                opacity: 1;
            }
            .category-section-item.animate-in .carousel-box {
                animation: fadeInUp 0.35s ease-out both;
                opacity: 1;
            }
            .category-section-item.animate-in .carousel-box:nth-child(1) { animation-delay: 0.5s; }
            .category-section-item.animate-in .carousel-box:nth-child(2) { animation-delay: 0.6s; }
            .category-section-item.animate-in .carousel-box:nth-child(3) { animation-delay: 0.7s; }
            .category-section-item.animate-in .carousel-box:nth-child(4) { animation-delay: 0.8s; }
            .category-section-item.animate-in .carousel-box:nth-child(5) { animation-delay: 0.9s; }
            .category-section-item.animate-in .carousel-box:nth-child(6) { animation-delay: 1s; }
            
            @media (hover: hover) and (pointer: fine) {
                .category-section-item .aiz-card-box:hover {
                    transform: none;
                    box-shadow: 0 12px 40px rgba(0,0,0,0.15);
                }
                .category-section-item .aiz-card-box:hover::after {
                    border-color: #000;
                }
                .category-section-item .aiz-card-box:hover img {
                    transform: scale(1.08);
                }
                .category-section-item .home-category-banner:hover img {
                    transform: scale(1.05);
                }

                /* Category banner hover effects */
                .home-category-banner:hover .category-banner-overlay {
                    background: linear-gradient(135deg, rgba(0,0,0,0.4) 0%, rgba(0,0,0,0.6) 100%) !important;
                }
                .home-category-banner:hover .category-banner-title {
                    transform: translateY(-5px);
                    font-size: 24px !important;
                }
                .home-category-banner:hover .category-shop-now {
                    background: rgba(255,255,255,0.95);
                    color: #000;
                    border-color: #fff;
                    transform: scale(1.1);
                    box-shadow: 0 4px 20px rgba(255,255,255,0.3);
                }
            }

            @media (hover: none), (pointer: coarse) {
                .category-section-item .aiz-card-box:hover {
                    transform: none;
                    box-shadow: none;
                }
                .category-section-item .aiz-card-box:hover::after {
                    border-color: #e8e8e8;
                }
                .category-section-item .aiz-card-box:hover img {
                    transform: none !important;
                }
                .category-section-item .home-category-banner img {
                    transform: none !important;
                }
            }

            /* Remove extra rectangular outer frame, keep inner rounded card */
            .category-section-item .category-section-container {
                box-shadow: none !important;
                background: transparent !important;
            }
        </style>
        <div class="py-4">
            @foreach ($categories as $category_key => $category)
                @php
                    $category_name = $category->getTranslation('name');
                @endphp
                <section class="py-3 category-section-item" style="" data-category-index="{{ $category_key }}">
                    <div class="custom-container category-section-container">
                        <div class="d-flex flex-column flex-md-row bg-white category-shell">
                            <!-- Category Banner - Left Side -->
                            <div class="position-relative category-banner-col">
                                <a href="{{ route('products.category', $category->slug) }}" class="d-block h-100 w-100 home-category-banner">
                                    <img src="{{ isset($category->coverImage->file_name) ? my_asset($category->coverImage->file_name) : static_asset('assets/img/placeholder.jpg') }}"
                                        alt="{{ $category_name }}"
                                        class="w-100 h-100"
                                        style="object-fit: cover; transition: transform 0.4s ease;"
                                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                    <!-- Overlay with gradient -->
                                    <div class="position-absolute w-100 h-100 category-banner-overlay" style="top: 0; left: 0; background: linear-gradient(135deg, rgba(0,0,0,0.2) 0%, rgba(0,0,0,0.4) 100%); transition: background 0.3s ease;">
                                        <div class="d-flex flex-column justify-content-center align-items-center h-100 text-center px-3">
                                            <h3 class="text-white mb-2 category-banner-title" style="font-size: 22px; font-weight: 700; letter-spacing: 0.5px; text-shadow: 0 2px 8px rgba(0,0,0,0.3); transition: all 0.3s ease;">
                                                {{ $category_name }}
                                            </h3>
                                            <div class="text-white category-shop-now" style="font-size: 15px; font-weight: 600; opacity: 0.9; text-shadow: 0 1px 4px rgba(0,0,0,0.3); transition: all 0.3s ease; padding: 8px 20px; border: 2px solid rgba(255,255,255,0.5); border-radius: 30px;">
                                                {{ translate('Shop Now') }} →
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            
                            <!-- Category Products - Right Side -->
                            <div class="flex-grow-1 p-2 p-md-4 category-products-col">
                                <div class="aiz-carousel arrow-x-0 arrow-inactive-none" data-items="5"
                                    data-xxl-items="5" data-xl-items="4" data-lg-items="3" data-md-items="2" data-sm-items="2"
                                    data-xs-items="1" data-arrows='true' data-infinite='false' data-gap="12">
                                    @foreach (get_cached_products($category->id) as $product_key => $product)
                                        <div
                                            class="carousel-box px-3 position-relative has-transition">
                                            @include('frontend.'.get_setting('homepage_select').'.partials.product_box_2', ['product' => $product])
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            @endforeach
        </div>
        <script>
            (function() {
                let attempts = 0;
                const maxAttempts = 50;
                
                function initCategoryAnimations() {
                    const sections = document.querySelectorAll('.category-section-item');
                    
                    if (!sections || sections.length === 0) {
                        attempts++;
                        if (attempts < maxAttempts) {
                            setTimeout(initCategoryAnimations, 100);
                        }
                        return;
                    }
                    
                    // Check if already initialized
                    if (sections[0].dataset.observerInit) {
                        return;
                    }
                    
                    sections.forEach(section => {
                        section.dataset.observerInit = 'true';
                    });
                    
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
                        
                        sections.forEach(section => {
                            observer.observe(section);
                        });
                    }
                }
                
                initCategoryAnimations();
                
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initCategoryAnimations);
                }
            })();
        </script>
    @endif
@endif
