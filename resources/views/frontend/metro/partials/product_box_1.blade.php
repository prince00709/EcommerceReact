@php
    $cart_added = [];
@endphp
<div class="aiz-card-box h-auto bg-white p-1 hov-scale-img border-none rounded-lg shadow-sm hove-shadow-md product-box-hover" style="transition: background-color 0.3s ease;">
    <div class="position-relative img-cover overflow-hidden" style="aspect-ratio: 4/5; min-height: 240px; max-height: 400px;">
        @php
            $product_url = route('product', $product->slug);
            if ($product->auction_product == 1) {
                $product_url = route('auction-product', $product->slug);
            }

            $thumbnailImages = [];
            if (!empty($product->thumbnail_img)) {
                $thumbnailImages = array_values(array_filter(array_map('trim', explode(',', (string) $product->thumbnail_img))));
            }

            if (empty($thumbnailImages) && !empty($product->photos)) {
                $thumbnailImages = array_values(array_filter(array_map('trim', explode(',', (string) $product->photos))));
            }

            $primaryThumb = !empty($thumbnailImages) ? $thumbnailImages[0] : null;

            $seller = $product->user ? $product->user->name : translate('Unknown');
            $total_sales = $product->num_of_sale ?? 0;
            $rating = round($product->reviews->avg('rating'), 1);
        @endphp
        <!-- Image -->
        <a href="{{ $product_url }}" class="d-block bg-light rounded-lg p-0 h-100">
            @if (count($thumbnailImages) > 1)
                <div class="product-thumb-swiper" data-slide-count="{{ count($thumbnailImages) }}">
                    @foreach ($thumbnailImages as $thumbId)
                        <div class="product-thumb-slide">
                            <img class="lazyload mx-auto img-cover has-transition rounded-lg w-100 h-100"
                                src="{{ uploaded_asset($thumbId) }}"
                                alt="{{ $product->getTranslation('name') }}" title="{{ $product->getTranslation('name') }}"
                                style="object-fit: cover; aspect-ratio: 4/5; width: 100%; height: 100%; min-height: 240px; max-height: 400px;"
                                onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                        </div>
                    @endforeach
                </div>
            @else
                <img class="lazyload mx-auto img-cover has-transition rounded-lg w-100 h-100"
                    src="{{ $primaryThumb ? uploaded_asset($primaryThumb) : get_image($product->thumbnail) }}"
                    alt="{{ $product->getTranslation('name') }}" title="{{ $product->getTranslation('name') }}"
                    style="object-fit: cover; aspect-ratio: 4/5; width: 100%; height: 100%; min-height: 240px; max-height: 400px;"
                    onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
            @endif
        </a>

        @if (count($thumbnailImages) > 1)
            <div class="product-thumb-controls">
                <button type="button" class="product-thumb-nav prev" aria-label="Previous image">‹</button>
                <button type="button" class="product-thumb-nav next" aria-label="Next image">›</button>
            </div>
            <div class="product-thumb-dots">
                @foreach ($thumbnailImages as $index => $thumbId)
                    <button type="button" class="product-thumb-dot @if ($index === 0) active @endif" data-slide-index="{{ $index }}"
                        aria-label="Go to image {{ $index + 1 }}"></button>
                @endforeach
            </div>
        @endif

        <!-- Discount percentage tag -->
        @if (discount_in_percentage($product) > 0)
            <span class="absolute-top-left ml-1 mt-1 fw-800 text-white text-center rounded-pill"
                style="background:#e60023;font-size:14px;line-height:1;padding:6px 11px;letter-spacing:0.3px;box-shadow:0 4px 12px rgba(230,0,35,0.5);z-index:5;">-{{ discount_in_percentage($product) }}%</span>
        @endif
        <!-- Wholesale tag -->
        @if ($product->wholesale_product)
            <span class="absolute-top-left fs-11 text-white fw-700 px-2 lh-1-8 ml-1 mt-1"
                style="background-color: #455a64; @if (discount_in_percentage($product) > 0) top:40px; @endif">
                {{ translate('Wholesale') }}
            </span>
        @endif
        @if ($product->auction_product == 0)
            <!-- wishlisht & compare icons -->
            <div class="absolute-top-right aiz-p-hov-icon">
                <a href="javascript:void(0)" class="hov-svg-white rounded-circle" onclick="addToWishList({{ $product->id }})"
                    data-toggle="tooltip" data-title="{{ translate('Add to wishlist') }}" data-placement="left">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="14.4" viewBox="0 0 16 14.4">
                        <g id="_51a3dbe0e593ba390ac13cba118295e4" data-name="51a3dbe0e593ba390ac13cba118295e4"
                            transform="translate(-3.05 -4.178)">
                            <path id="Path_32649" data-name="Path 32649"
                                d="M11.3,5.507l-.247.246L10.8,5.506A4.538,4.538,0,1,0,4.38,11.919l.247.247,6.422,6.412,6.422-6.412.247-.247A4.538,4.538,0,1,0,11.3,5.507Z"
                                transform="translate(0 0)" fill="#919199" />
                            <path id="Path_32650" data-name="Path 32650"
                                d="M11.3,5.507l-.247.246L10.8,5.506A4.538,4.538,0,1,0,4.38,11.919l.247.247,6.422,6.412,6.422-6.412.247-.247A4.538,4.538,0,1,0,11.3,5.507Z"
                                transform="translate(0 0)" fill="#919199" />
                        </g>
                    </svg>
                </a>
                <a href="javascript:void(0)" class="hov-svg-white rounded-circle" onclick="addToCompare({{ $product->id }})"
                    data-toggle="tooltip" data-title="{{ translate('Add to compare') }}" data-placement="left">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
                        <path id="_9f8e765afedd47ec9e49cea83c37dfea" data-name="9f8e765afedd47ec9e49cea83c37dfea"
                            d="M18.037,5.547v.8a.8.8,0,0,1-.8.8H7.221a.4.4,0,0,0-.4.4V9.216a.642.642,0,0,1-1.1.454L2.456,6.4a.643.643,0,0,1,0-.909L5.723,2.227a.642.642,0,0,1,1.1.454V4.342a.4.4,0,0,0,.4.4H17.234a.8.8,0,0,1,.8.8Zm-3.685,4.86a.642.642,0,0,0-1.1.454v1.661a.4.4,0,0,1-.4.4H2.84a.8.8,0,0,0-.8.8v.8a.8.8,0,0,0,.8.8H12.854a.4.4,0,0,1,.4.4V17.4a.642.642,0,0,0,1.1.454l3.267-3.268a.643.643,0,0,0,0-.909Z"
                            transform="translate(-2.037 -2.038)" fill="#919199" />
                    </svg>
                </a>
            </div>
            {{-- <!-- add to cart -->
            <a class="cart-btn absolute-bottom-left w-100 h-35px aiz-p-hov-icon text-white fs-13 fw-700 d-flex flex-column justify-content-center align-items-center @if (in_array($product->id, $cart_added)) active @endif"
                href="javascript:void(0)"
                onclick="showAddToCartModal({{ $product->id }})">
                <span class="cart-btn-text">
                    {{ translate('Add to Cart') }}
                </span>
                <span><i class="las la-2x la-shopping-cart"></i></span>
            </a> --}}
        @endif
        @if (
            $product->auction_product == 1 &&
                $product->auction_start_date <= strtotime('now') &&
                $product->auction_end_date >= strtotime('now'))
            <!-- Place Bid -->
            @php
                $carts = get_user_cart();
                if (count($carts) > 0) {
                    $cart_added = $carts->pluck('product_id')->toArray();
                }
                $highest_bid = $product->bids->max('amount');
                $min_bid_amount = $highest_bid != null ? $highest_bid + 1 : $product->starting_bid;
            @endphp
            <a class="cart-btn absolute-bottom-left w-100 h-35px aiz-p-hov-icon text-white fs-13 fw-700 d-flex flex-column justify-content-center align-items-center @if (in_array($product->id, $cart_added)) active @endif"
                href="javascript:void(0)" onclick="bid_single_modal({{ $product->id }}, {{ $min_bid_amount }})">
                <span class="cart-btn-text">{{ translate('Place Bid') }}</span>
                <span><i class="las la-2x la-gavel"></i></span>
            </a>
        @endif
    </div>

    <div class="p-2 py-md-3 text-center">
        <!-- Product name -->
        <h3 class="fw-400 fs-13 text-truncate-2 lh-1-4 mb-0 h-35px text-center">
            <a href="{{ $product_url }}" class="d-block text-reset hov-text-primary"
                title="{{ $product->getTranslation('name') }}">{{ $product->getTranslation('name') }}</a>
        </h3>
        <div class="fs-14 d-flex justify-content-center mt-1">
            <div class="">
                <span class="fw-700  text-dark mr-1">{{ home_discounted_base_price($product) }}</span>
            </div>
            @if ($product->auction_product == 0)
                <!-- Previous price -->
                @if (home_base_price($product) != home_discounted_base_price($product))
                    <div class="disc-amounts has-transition">
                        <del class="fw-400 text-secondary mr-1">{{ home_base_price($product) }}</del>
                    </div>
                @endif
                <!-- price -->
                {{-- <div class="">
                    <span class="fw-700 text-primary">{{ home_discounted_base_price($product) }}</span>
                </div> --}}
            @endif
            @if ($product->auction_product == 1)
                <!-- Bid Amount -->
                <div class="">
                    <span class="fw-700 text-primary">{{ single_price($product->starting_bid) }}</span>
                </div>
            @endif
        </div>
    </div>
    <!-- Total Sales & Rating -->
    {{-- <div class="flex items-center justify-center space-x-3 text-xs text-gray-500 mb-2">
            <span><i class="las la-shopping-bag text-primary"></i> {{ $total_sales }} {{ translate('Sold') }}</span>
            <span><i class="las la-star text-yellow-400"></i> {{ $rating }}/5</span>
        </div> --}}

        <!-- Shop Name -->
        {{-- <div class="p-1" >
            @if ($product->added_by == 'seller' && get_setting('vendor_system_activation') == 1)
                <span class="text-secondary fw-400 mr-4 w-80px" style="font-size: 10px!important;">{{ translate('Sold by') }}</span>
                <a href="{{ route('shop.visit', $product->user->shop->slug) }}"
                    class="text-reset hov-text-primary text-am fw-700">{{ $product->user->shop->name }}</a>
            @else
                <p class="mb-0 text-sm fw-700" style="font-size: 10px!important;">{{ translate('Inhouse product') }}</p>
            @endif
        </div> --}}

        <!-- add to cart -->
        <div class="d-flex justify-content-center py-2 border-top border-light">
            <a class="shadow-sm btn btn-sm metro-add-cart-btn d-flex align-items-center gap-2 @if (in_array($product->id, $cart_added)) active @endif"
                href="javascript:void(0)"
                onclick="showAddToCartModal({{ $product->id }})">
                <i class="las la-shopping-cart fs-18"></i>
                <span>{{ translate('Add to cart') }}</span>
            </a>
        </div>

</div>

<style>
    .metro-add-cart-btn {
        background: #000;
        color: #fff;
        border: 1px solid #000;
        border-radius: 8px;
        transition: all 0.25s ease;
    }

    .metro-add-cart-btn i,
    .metro-add-cart-btn span {
        color: inherit;
    }

    .metro-add-cart-btn:hover,
    .metro-add-cart-btn:focus,
    .metro-add-cart-btn.active {
        background: #fff;
        color: #000;
        border-color: #000;
        text-decoration: none;
    }

    .product-box-hover:hover {
        background-color: #f8f9fa !important; /* bg-light equivalent */
        transform: none !important;
    }

    .product-box-hover {
        position: relative;
        overflow: hidden;
    }

    .product-box-hover .position-relative.img-cover {
        overflow: hidden;
        border-radius: 0.5rem;
    }

    .product-box-hover .position-relative.img-cover img {
        transition: transform 0.35s ease;
        transform-origin: center center;
    }

    .product-box-hover .position-relative.img-cover > a > img {
        transition: transform 0.35s ease;
        transform-origin: center center;
    }

    @media (hover: hover) and (pointer: fine) {
        .product-box-hover:hover .position-relative.img-cover > a > img {
            transform: scale(1.06);
        }
        .product-box-hover:hover .product-thumb-swiper > .product-thumb-slide > img {
            transform: none;
        }
        .product-box-hover:hover .product-thumb-swiper > .product-thumb-slide.is-active > img {
            transform: scale(1.06);
        }
    }

    @media (hover: none), (pointer: coarse) {
        .product-box-hover:hover .position-relative.img-cover img {
            transform: none !important;
        }
        .product-box-hover.touch-zooming .position-relative.img-cover > a > img {
            transform: scale(1.06) !important;
        }
        .product-box-hover.touch-zooming .product-thumb-swiper > .product-thumb-slide > img {
            transform: none !important;
        }
        .product-box-hover.touch-zooming .product-thumb-swiper > .product-thumb-slide.is-active > img {
            transform: scale(1.06) !important;
        }
    }

    .product-box-hover .product-thumb-swiper {
        height: 100%;
        display: flex;
        overflow-x: auto;
        overflow-y: hidden;
        scroll-snap-type: x mandatory;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        scroll-behavior: smooth;
        touch-action: pan-x;
    }

    .product-box-hover .product-thumb-swiper::-webkit-scrollbar {
        display: none;
    }

    .product-box-hover .product-thumb-swiper > .product-thumb-slide {
        flex: 0 0 100%;
        width: 100%;
        min-width: 100%;
        max-width: 100%;
        scroll-snap-align: start;
        overflow: hidden;
        border-radius: 0.5rem;
    }

    .product-box-hover .product-thumb-swiper > .product-thumb-slide > img {
        width: 100%;
        min-width: 100%;
        max-width: 100%;
        height: 100%;
        transition: transform 0.35s ease;
        transform-origin: center center;
    }

    .product-box-hover .product-thumb-controls {
        position: absolute;
        left: 0;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        display: flex;
        justify-content: space-between;
        padding: 0 6px;
        pointer-events: none;
        z-index: 3;
    }

    .product-box-hover .product-thumb-nav {
        pointer-events: auto;
        width: 28px;
        height: 28px;
        border: 0;
        border-radius: 999px;
        background: rgba(0, 0, 0, 0.48);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        line-height: 1;
        cursor: pointer;
    }

    .product-box-hover .product-thumb-dots {
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        bottom: 8px;
        display: flex;
        gap: 4px;
        z-index: 3;
    }

    .product-box-hover .product-thumb-dot {
        width: 6px;
        height: 6px;
        border-radius: 999px;
        border: 0;
        background: rgba(255, 255, 255, 0.65);
        padding: 0;
        cursor: pointer;
    }

    .product-box-hover .product-thumb-dot.active {
        background: #fff;
        width: 14px;
    }

    /* iPhone Pro Max (e.g., 16 Pro Max ~430px wide):
       On some iOS/in-app browsers the image can leave a light strip at the bottom,
       making white dots look invisible. Keep dots readable without affecting other screens. */
    @supports (-webkit-touch-callout: none) {
        @media (min-width: 420px) and (max-width: 480px) {
            .product-box-hover .position-relative.img-cover{
                position: relative !important;
                /* iOS Safari sometimes treats `aspect-ratio` + percentage heights inconsistently.
                   Use a padding-ratio fallback so the wrapper height matches the image area. */
                aspect-ratio: auto !important;
                min-height: 0 !important;
                max-height: none !important;
            }

            .product-box-hover .position-relative.img-cover::before{
                content: '';
                display: block;
                padding-top: 125%; /* 4/5 -> 5/4 = 125% height */
            }

            .product-box-hover .position-relative.img-cover > a{
                position: absolute !important;
                inset: 0 !important;
                height: auto !important;
            }

            .product-box-hover .product-thumb-dots {
                position: absolute !important;
                left: 50% !important;
                transform: translateX(-50%) !important;
                bottom: 10px;
                padding: 3px 7px;
                border-radius: 999px;
                background: rgba(0, 0, 0, 0.32);
                backdrop-filter: blur(6px);
                -webkit-backdrop-filter: blur(6px);
                z-index: 6;
            }

            /* Prevent iOS from creating a bottom “blank strip” by letting the image
               fill the card height (inline max-height/aspect-ratio can cause mismatch). */
            .product-box-hover .product-thumb-slide > img,
            .product-box-hover .position-relative.img-cover > a > img {
                max-height: none !important;
                min-height: 0 !important;
                aspect-ratio: auto !important;
                height: 100% !important;
            }

            .product-box-hover .product-thumb-swiper,
            .product-box-hover .product-thumb-slide {
                height: 100% !important;
            }

            .product-box-hover .product-thumb-dot {
                background: rgba(255, 255, 255, 0.8);
            }
            .product-box-hover .product-thumb-dot.active {
                background: #fff;
            }
        }
    }

    /* Mobile view - icons further from edge */
    @media (max-width: 767px) {
        .product-box-hover .position-relative.img-cover {
            width: 100%;
            /* background: #f8f9fa;*/
        }

        .product-box-hover .position-relative.img-cover > a {
            width: 100%;
            display: block;
        }

        .product-box-hover .position-relative.img-cover > a > img {
            width: 100% !important;
            display: block;
            margin: 0 auto;
            /* object-fit: contain !important; */
            object-position: center center;
            transform: none !important;
            -webkit-transform: none !important;
        }
        /* 
        .product-box-hover .product-thumb-swiper > .product-thumb-slide > img {
            object-fit: contain !important;
            object-position: center center !important;
        } */

        .product-box-hover .absolute-top-right {
            position: absolute;
            top: 8px;
            right: 8px;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
        }

        .product-box-hover .aiz-p-hov-icon a {
            margin-right: 0;
        }

        .product-box-hover .product-thumb-nav {
            width: 30px;
            height: 30px;
            font-size: 19px;
        }

        .product-box-hover:hover img {
            transform: none !important;
            -webkit-transform: none !important;
        }

        .product-box-hover .d-flex.justify-content-center.py-2 {
            padding-left: 8px;
            padding-right: 8px;
        }

        .product-box-hover .d-flex.justify-content-center.py-2 .btn {
            width: 100%;
            justify-content: center;
            padding-left: 8px;
            padding-right: 8px;
        }
    }

    /* Tablet/Medium Desktop view - 992px to 1199px */
    @media (min-width: 992px) and (max-width: 1199px) {
        .product-box-hover .aiz-card-box {
            padding: 0.5rem !important;
        }

        .product-box-hover .position-relative.img-cover {
            min-height: 220px !important;
            max-height: 320px !important;
            width: 100% !important;
        }

        .product-box-hover .position-relative.img-cover > a {
            width: 100% !important;
            display: block !important;
        }

        .product-box-hover .position-relative.img-cover img {
            min-height: 220px !important;
            max-height: 320px !important;
            width: 100% !important;
            display: block !important;
            margin: 0 auto !important;
            object-position: center center !important;
        }

        .product-box-hover .p-2.py-md-3 {
            padding: 0.75rem !important;
        }

        .product-box-hover h3.fw-400 {
            font-size: 12px !important;
            height: 32px !important;
        }

        .product-box-hover .fs-14 {
            font-size: 13px !important;
        }

        .product-box-hover .d-flex.justify-content-center.py-2 {
            padding: 0.5rem !important;
        }

        .product-box-hover .d-flex.justify-content-center.py-2 .btn {
            font-size: 12px !important;
            padding: 0.35rem 0.75rem !important;
        }

        .product-box-hover .d-flex.justify-content-center.py-2 .btn i {
            font-size: 16px !important;
        }

        .product-box-hover .product-thumb-nav {
            width: 26px;
            height: 26px;
            font-size: 17px;
        }

        .product-box-hover .product-thumb-dot {
            width: 5px;
            height: 5px;
        }

        .product-box-hover .product-thumb-dot.active {
            width: 12px;
        }
    }

    /* Desktop view - icons at edge */
    @media (min-width: 768px) {
        .product-box-hover .absolute-top-right {
            position: absolute;
            top: 0;
            right: 0;
        }
    }
</style>

<script>
    // Refactored: make product card JS callable
    window.metroProductThumbSliderInit = function() {
        if (window.__metroProductThumbSliderBound) {
            return;
        }
        window.__metroProductThumbSliderBound = true;

        function getSlideIndex(swiper) {
            var width = swiper.clientWidth || 1;
            return Math.round(swiper.scrollLeft / width);
        }

        function setActiveDot(card, index) {
            var dots = card.querySelectorAll('.product-thumb-dot');
            dots.forEach(function(dot) {
                dot.classList.remove('active');
            });
            if (dots[index]) {
                dots[index].classList.add('active');
            }

            var swiper = card.querySelector('.product-thumb-swiper');
            if (swiper) {
                var slides = swiper.querySelectorAll('.product-thumb-slide');
                slides.forEach(function(slide) {
                    slide.classList.remove('is-active');
                });
                if (slides[index]) {
                    slides[index].classList.add('is-active');
                }
            }
        }

        function goToSlide(card, nextIndex) {
            var swiper = card.querySelector('.product-thumb-swiper');
            if (!swiper) return;

            var count = parseInt(swiper.getAttribute('data-slide-count') || '0', 10);
            if (!count) return;

            var index = nextIndex;
            if (index < 0) index = count - 1;
            if (index >= count) index = 0;

            var slideWidth = swiper.clientWidth;
            swiper.scrollTo({
                left: slideWidth * index,
                behavior: 'smooth'
            });
            setActiveDot(card, index);
        }

        document.addEventListener('click', function(event) {
            var prevBtn = event.target.closest('.product-thumb-nav.prev');
            var nextBtn = event.target.closest('.product-thumb-nav.next');
            var dotBtn = event.target.closest('.product-thumb-dot');

            if (!prevBtn && !nextBtn && !dotBtn) return;

            event.preventDefault();
            event.stopPropagation();

            var card = event.target.closest('.position-relative.img-cover');
            if (!card) return;

            var swiper = card.querySelector('.product-thumb-swiper');
            if (!swiper) return;

            var current = getSlideIndex(swiper);

            if (prevBtn) {
                goToSlide(card, current - 1);
            } else if (nextBtn) {
                goToSlide(card, current + 1);
            } else if (dotBtn) {
                var index = parseInt(dotBtn.getAttribute('data-slide-index') || '0', 10);
                goToSlide(card, index);
            }
        });

        document.addEventListener('scroll', function(event) {
            var swiper = event.target;
            if (!swiper || !swiper.classList || !swiper.classList.contains('product-thumb-swiper')) return;

            var card = swiper.closest('.position-relative.img-cover');
            if (!card) return;
            setActiveDot(card, getSlideIndex(swiper));
        }, true);

        document.querySelectorAll('.position-relative.img-cover').forEach(function(card) {
            var swiper = card.querySelector('.product-thumb-swiper');
            if (!swiper) return;
            setActiveDot(card, getSlideIndex(swiper));
        });

        function getTouchCard(target) {
            var imageWrap = target.closest('.position-relative.img-cover');
            if (!imageWrap) return null;
            return imageWrap.closest('.product-box-hover');
        }

        document.addEventListener('touchstart', function(event) {
            var card = getTouchCard(event.target);
            if (!card) return;
            card.classList.add('touch-zooming');
        }, { passive: true });

        function clearTouchZoom(event) {
            var card = getTouchCard(event.target);
            if (!card) return;
            card.classList.remove('touch-zooming');
        }

        document.addEventListener('touchend', clearTouchZoom, { passive: true });
        document.addEventListener('touchcancel', clearTouchZoom, { passive: true });
    };

    // Auto-run on first load
    window.metroProductThumbSliderInit();
</script>
