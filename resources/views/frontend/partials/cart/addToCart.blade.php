<style>
    /* ===== Modern Add-to-cart options modal ===== */
    #addToCart .modal-content{ border:none; border-radius:20px; overflow:hidden; }
    /* touch-action: manipulation disables mobile double-tap-to-zoom inside the modal */
    .atc-modal{ padding:0 !important; touch-action:manipulation; }
    .atc-modal button, .atc-modal a, .atc-modal .btn{ touch-action:manipulation; }
    /* >=16px inputs stop iOS from auto-zooming the page on focus */
    .atc-modal input, .atc-modal .input-number{ font-size:16px !important; }
    .atc-grid{ display:grid; grid-template-columns:minmax(0,1fr) minmax(0,1fr); }
    .atc-gallery{ background:#f6f6f9; padding:22px; display:flex; flex-direction:column; min-width:0; }
    .atc-gallery__main{
        background:#fff; border-radius:16px; overflow:hidden; display:flex; align-items:center; justify-content:center;
        box-shadow:0 8px 26px -18px rgba(17,24,39,.5); aspect-ratio:1/1;
    }
    .atc-gallery__main .product-gallery{ width:100%; }
    .atc-gallery__main .carousel-box{ display:flex !important; align-items:center; justify-content:center; }
    .atc-gallery__main img{ width:100% !important; height:100% !important; max-height:420px; object-fit:contain !important; margin:0 auto; }
    .atc-gallery__thumbs{ margin-top:14px; }
    .atc-gallery__thumbs .carousel-box{
        border:2px solid transparent !important; border-radius:12px !important; overflow:hidden; cursor:pointer;
        background:#fff; transition:border-color .2s ease, transform .2s ease;
    }
    .atc-gallery__thumbs .carousel-box.slick-current,
    .atc-gallery__thumbs .carousel-box:hover{ border-color:#111 !important; transform:translateY(-2px); }
    .atc-gallery__thumbs img{ width:100% !important; height:62px !important; object-fit:cover !important; border-radius:10px; }

    .atc-info{ padding:26px 26px 24px; display:flex; flex-direction:column; min-width:0; }
    .atc-title{ font-size:1.3rem; font-weight:800; line-height:1.3; color:#15161c; margin:0 0 14px; letter-spacing:-.01em; }

    .atc-price{ display:flex; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:6px; }
    .atc-price__now{ font-size:1.5rem; font-weight:800; color:#111; }
    .atc-price__old{ font-size:1rem; color:#9ca3af; text-decoration:line-through; }
    .atc-price__unit{ font-size:.85rem; color:#9ca3af; }
    .atc-price__badge{
        background:#e60023; color:#fff; font-size:.7rem; font-weight:800; padding:3px 9px; border-radius:999px;
        box-shadow:0 6px 14px -6px rgba(230,0,35,.7);
    }
    .atc-clubpoint{
        display:inline-flex; align-items:center; gap:6px; margin-top:8px;
        background:#fff7e6; border:1px solid #ffe3a8; color:#b6791b; border-radius:999px; padding:4px 12px; font-size:.72rem; font-weight:700; width:fit-content;
    }

    .atc-divider{ height:1px; background:#eef0f3; margin:18px 0; }
    .atc-option{ margin-bottom:18px; }
    .atc-option__label{
        display:block; font-size:.7rem; font-weight:800; letter-spacing:.08em; text-transform:uppercase; color:#8a8d98; margin-bottom:10px;
    }
    .atc-option .aiz-radio-inline{ display:flex; flex-wrap:wrap; gap:9px; margin:0; }
    .atc-option .aiz-megabox{ padding:0 !important; margin:0 !important; }

    /* Attribute / size pills */
    .atc-pills .aiz-megabox-elem{
        min-width:46px; padding:10px 16px !important; border:1.5px solid #e3e4ea !important; border-radius:11px !important;
        background:#fff; color:#33353f; font-size:.85rem; font-weight:700; transition:all .2s ease; cursor:pointer; line-height:1;
    }
    .atc-pills .aiz-megabox:hover .aiz-megabox-elem{ border-color:#111 !important; }
    .atc-pills .aiz-megabox input:checked ~ .aiz-megabox-elem{
        background:#111; border-color:#111 !important; color:#fff; box-shadow:0 8px 18px -8px rgba(17,24,39,.5);
    }

    /* Color swatches */
    .atc-swatches .aiz-megabox-elem{
        width:42px; height:42px; padding:3px !important; border:2px solid #e3e4ea !important; border-radius:50% !important;
        transition:all .2s ease; cursor:pointer;
    }
    .atc-swatches .aiz-megabox-elem .size-25px{ width:100% !important; height:100% !important; border-radius:50% !important; }
    .atc-swatches .aiz-megabox:hover .aiz-megabox-elem{ border-color:#9ca3af !important; }
    .atc-swatches .aiz-megabox input:checked ~ .aiz-megabox-elem{
        border-color:#111 !important; box-shadow:0 0 0 3px #fff inset, 0 0 0 2px #111;
    }

    /* Quantity stepper */
    .atc-qty-row{ display:flex; align-items:center; gap:14px; flex-wrap:wrap; }
    .atc-modal .aiz-plus-minus{
        width:128px !important; border:1.5px solid #e3e4ea; border-radius:12px; overflow:hidden; background:#fff;
    }
    .atc-modal .aiz-plus-minus .btn{ background:#f6f6f9 !important; border:none !important; border-radius:0 !important; color:#222 !important; padding:10px 0 !important; }
    .atc-modal .aiz-plus-minus .btn:hover{ background:#ececf2 !important; }
    .atc-modal .aiz-plus-minus .input-number{ font-size:1rem !important; font-weight:700; border:none !important; background:#fff; }
    .atc-avail{ font-size:.78rem; color:#9aa0ab; font-weight:600; }

    /* Total price */
    .atc-total{ display:flex; align-items:center; justify-content:space-between; margin:16px 0 0; padding:14px 16px; background:#f6f6f9; border-radius:14px; }
    .atc-total__label{ font-size:.78rem; font-weight:700; color:#6b7280; text-transform:uppercase; letter-spacing:.05em; }
    .atc-total #chosen_price{ font-size:1.4rem; font-weight:800; color:#111; }
    /* Total now lives inside the actions bar: drop its top margin, add a gap to the button. */
    .atc-actions .atc-total{ margin:0 0 12px !important; }

    /* Actions */
    .atc-actions{ margin-top:auto; padding-top:20px; }
    .atc-modal .add-to-cart{
        width:100%; display:inline-flex; align-items:center; justify-content:center; gap:9px;
        padding:15px 18px !important; border-radius:14px !important; border:none !important;
        background:linear-gradient(135deg,#1b1830 0%,#111 100%) !important; color:#fff !important;
        font-size:.95rem !important; font-weight:800 !important; letter-spacing:.01em; cursor:pointer;
        box-shadow:0 14px 30px -12px rgba(17,24,39,.6); transition:filter .2s ease, transform .2s ease;
    }
    .atc-modal .add-to-cart:hover{ filter:brightness(1.15); transform:translateY(-1px); }
    .atc-modal .add-to-cart i{ font-size:1.2rem; }
    .atc-modal .add-to-cart.btn-soft-primary{ background:#fff !important; color:#111 !important; border:1.5px solid #111 !important; box-shadow:none; }
    .atc-modal .out-of-stock{
        width:100%; padding:15px 18px !important; border-radius:14px !important; background:#f1f1f4 !important; color:#9aa0ab !important;
        border:none !important; font-weight:800 !important;
    }

    /* Thumb slick reset for horizontal row */
    .atc-gallery__thumbs .slick-track{ display:flex !important; }
    .atc-gallery__thumbs .slick-slide{ height:auto !important; margin:0 5px; }

    @media (max-width: 767px){
        #addToCart .modal-content{ border-radius:14px; }
        /* Lift the centered modal above the floating bottom nav (footer glass-dock
           floats ~84px up) so the Add to cart button is never hidden behind it.
           Bottom padding shrinks the vertical-centering area, raising the dialog;
           the cap keeps the body from growing back down under the nav. */
        #addToCart{ padding-bottom: calc(84px + 2 * env(safe-area-inset-bottom, 0px)) !important; }
        #addToCart .modal-body.atc-modal{ max-height: calc(92vh - 84px - 2 * env(safe-area-inset-bottom, 0px)); overflow-y:auto; }
        .atc-grid{ grid-template-columns:1fr; }

        /* Gallery — image shown in full (contain), capped height so the modal fits */
        .atc-gallery{ padding:10px 10px 8px; }
        .atc-gallery__main{ aspect-ratio:auto !important; height:auto !important; max-height:none; border-radius:13px; padding:6px; }
        .atc-gallery__main .carousel-box{ height:auto !important; }
        .atc-gallery__main img{
            width:auto !important; height:auto !important;
            max-width:100% !important; max-height:30vh !important;
            object-fit:contain !important; margin:0 auto !important;
        }
        .atc-gallery__thumbs{ margin-top:7px; }
        .atc-gallery__thumbs img{ height:38px !important; border-radius:7px; }
        .atc-gallery__thumbs .carousel-box{ border-radius:9px !important; }

        /* Compact info */
        .atc-info{ padding:10px 13px 12px; }
        .atc-title{ font-size:.85rem; margin-bottom:5px; line-height:1.22; }
        .atc-price{ gap:6px; margin-bottom:2px; }
        .atc-price__now{ font-size:1rem; }
        .atc-price__old{ font-size:.75rem; }
        .atc-price__badge{ font-size:.58rem; padding:2px 6px; }
        .atc-clubpoint{ font-size:.6rem; padding:2px 8px; margin-top:4px; }
        .atc-divider{ margin:8px 0; }

        .atc-option{ margin-bottom:8px; }
        .atc-option__label{ font-size:.58rem; margin-bottom:4px; }
        .atc-option .aiz-radio-inline{ gap:5px; }

        /* Smaller pills */
        .atc-pills .aiz-megabox-elem{ min-width:34px; padding:5px 10px !important; font-size:.72rem; border-radius:8px !important; }
        /* Smaller swatches */
        .atc-swatches .aiz-megabox-elem{ width:30px; height:30px; padding:2px !important; }

        /* Smaller quantity */
        .atc-modal .aiz-plus-minus{ width:100px !important; border-radius:9px; }
        .atc-modal .aiz-plus-minus .btn{ padding:5px 0 !important; }
        .atc-modal .aiz-plus-minus .input-number{ font-size:16px !important; }
        .atc-avail{ font-size:.64rem; }

        /* Compact total + button */
        .atc-total{ margin-top:7px; padding:7px 11px; border-radius:10px; }
        .atc-total__label{ font-size:.62rem; }
        .atc-total #chosen_price{ font-size:.95rem; }
        /* Pin the Add to cart button to the bottom of the scrollable modal body
           so it's always visible — no need to scroll the modal to reach it.
           NB: this is a centered/floating modal (not anchored to the device edge),
           so NO safe-area padding here — that just leaves a big empty gap under the
           button on notched iPhones. The negative bottom margin eats the .atc-info
           bottom padding so the button sits flush at the modal's bottom. */
        .atc-modal .atc-actions{
            position: sticky; bottom: 0; z-index: 3;
            margin: 8px -13px -12px; padding: 9px 13px 12px;
            background: #fff; box-shadow: 0 -8px 18px -10px rgba(0,0,0,.22);
        }
        .atc-modal .add-to-cart{ padding:10px 14px !important; font-size:.8rem !important; border-radius:11px !important; }
        .atc-modal .add-to-cart i{ font-size:.95rem; }
        .atc-modal .out-of-stock{ padding:10px 14px !important; }
    }
</style>

<div class="modal-body atc-modal c-scrollbar-light">
    @php
        $photos = explode(',', $product->photos);
        $qty = 0;
        foreach ($product->stocks as $key => $stock) {
            $qty += $stock->qty;
        }
        $hasDiscount = home_price($product) != home_discounted_price($product);
    @endphp
    <div class="atc-grid">
        <!-- Gallery -->
        <div class="atc-gallery">
            <div class="atc-gallery__main">
                <div class="aiz-carousel product-gallery" data-nav-for='.product-gallery-thumb' data-fade='true' data-auto-height='true'>
                    @foreach ($photos as $key => $photo)
                        <div class="carousel-box rounded-0">
                            <img class="img-fluid lazyload"
                                src="{{ static_asset('assets/img/placeholder.jpg') }}"
                                data-src="{{ uploaded_asset($photo) }}"
                                onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                        </div>
                    @endforeach
                    @foreach ($product->stocks as $key => $stock)
                        @if ($stock->image != null)
                            <div class="carousel-box rounded-0">
                                <img class="img-fluid lazyload"
                                    src="{{ static_asset('assets/img/placeholder.jpg') }}"
                                    data-src="{{ uploaded_asset($stock->image) }}"
                                    onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
            <div class="atc-gallery__thumbs">
                <div class="aiz-carousel carousel-thumb product-gallery-thumb" data-items='5' data-nav-for='.product-gallery' data-vertical='false' data-focus-select='true' data-infinite='false'>
                    @foreach ($photos as $key => $photo)
                        <div class="carousel-box c-pointer rounded-0">
                            <img class="lazyload mw-100 size-60px mx-auto"
                                src="{{ static_asset('assets/img/placeholder.jpg') }}"
                                data-src="{{ uploaded_asset($photo) }}"
                                onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                        </div>
                    @endforeach
                    @foreach ($product->stocks as $key => $stock)
                        @if ($stock->image != null)
                            <div class="carousel-box c-pointer rounded-0" data-variation="{{ $stock->variant }}">
                                <img class="lazyload mw-100 size-50px mx-auto"
                                    src="{{ static_asset('assets/img/placeholder.jpg') }}"
                                    data-src="{{ uploaded_asset($stock->image) }}"
                                    onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Info -->
        <div class="atc-info">
            <h2 class="atc-title">{{ $product->getTranslation('name') }}</h2>

            <div class="atc-price">
                <span class="atc-price__now">{{ home_discounted_price($product) }}</span>
                @if ($hasDiscount)
                    <del class="atc-price__old">{{ home_price($product) }}</del>
                    @if (discount_in_percentage($product) > 0)
                        <span class="atc-price__badge">-{{ discount_in_percentage($product) }}%</span>
                    @endif
                @endif
                @if ($product->unit != null)
                    <span class="atc-price__unit">/{{ $product->getTranslation('unit') }}</span>
                @endif
            </div>
            @if (addon_is_activated('club_point') && $product->earn_point > 0)
                <span class="atc-clubpoint"><i class="las la-coins"></i> {{ translate('Club Point') }}: {{ $product->earn_point }}</span>
            @endif

            <div class="atc-divider"></div>

            <!-- Choice options form -->
            <form id="option-choice-form">
                @csrf
                <input type="hidden" name="id" value="{{ $product->id }}">

                @if ($product->digital != 1)
                    <!-- Attributes -->
                    @if ($product->choice_options != null)
                        @foreach (json_decode($product->choice_options) as $key => $choice)
                            <div class="atc-option atc-pills">
                                <span class="atc-option__label">{{ get_single_attribute_name($choice->attribute_id) }}</span>
                                <div class="aiz-radio-inline">
                                    @php $valuesCount = count($choice->values); @endphp
                                    @foreach ($choice->values as $key => $value)
                                        <label class="aiz-megabox">
                                            <input type="radio" name="attribute_id_{{ $choice->attribute_id }}" value="{{ $value }}" @if ($valuesCount == 1) checked @endif required>
                                            <span class="aiz-megabox-elem d-flex align-items-center justify-content-center">{{ $value }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @endif

                    <!-- Color -->
                    @if ($product->colors && count(json_decode($product->colors)) > 0)
                        @php
                            $colors = json_decode($product->colors);
                            $colorsCount = count($colors);
                        @endphp
                        <div class="atc-option atc-swatches">
                            <span class="atc-option__label">{{ translate('Color') }}</span>
                            <div class="aiz-radio-inline">
                                @foreach ($colors as $key => $color)
                                    <label class="aiz-megabox" data-toggle="tooltip" data-title="{{ get_single_color_name($color) }}">
                                        <input type="radio" name="color" value="{{ get_single_color_name($color) }}" @if ($colorsCount == 1) checked @endif required>
                                        <span class="aiz-megabox-elem d-flex align-items-center justify-content-center">
                                            <span class="size-25px d-inline-block" style="background: {{ $color }};"></span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Quantity -->
                    <div class="atc-option">
                        <span class="atc-option__label">{{ translate('Quantity') }}</span>
                        <div class="atc-qty-row">
                            <div class="row no-gutters align-items-center aiz-plus-minus">
                                <button class="btn col-auto btn-icon btn-sm rounded-0" type="button" data-type="minus" data-field="quantity" disabled="">
                                    <i class="las la-minus"></i>
                                </button>
                                <input type="number" name="quantity" class="col border-0 text-center flex-grow-1 input-number" placeholder="1" value="{{ $product->min_qty }}" min="{{ $product->min_qty }}" max="10" lang="en">
                                <button class="btn col-auto btn-icon btn-sm rounded-0" type="button" data-type="plus" data-field="quantity">
                                    <i class="las la-plus"></i>
                                </button>
                            </div>
                            <div class="atc-avail">
                                @if ($product->stock_visibility_state == 'quantity')
                                    <span id="available-quantity">{{ $qty }}</span> {{ translate('available') }}
                                @elseif ($product->stock_visibility_state == 'text' && $qty >= 1)
                                    <span id="available-quantity">{{ translate('In Stock') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @else
                    <input type="hidden" name="quantity" value="1">
                @endif

            </form>

            <!-- Add to cart -->
            <div class="atc-actions">
                <!-- Total Price (kept inside the sticky bar so it's always visible with the button) -->
                <div class="atc-total d-none" id="chosen_price_div">
                    <span class="atc-total__label">{{ translate('Total Price') }}</span>
                    <strong id="chosen_price"></strong>
                </div>
                @if ($product->digital == 1)
                    <button type="button" class="btn buy-now add-to-cart"
                        @if (Auth::check() || get_Setting('guest_checkout_activation') == 1) onclick="addToCart()" @else onclick="showLoginModal()" @endif>
                        <i class="la la-shopping-cart"></i>
                        <span>{{ translate('Add to cart') }}</span>
                    </button>
                @elseif ($qty > 0)
                    @if ($product->external_link != null)
                        <a type="button" class="btn add-to-cart btn-soft-primary" href="{{ $product->external_link }}">
                            <i class="las la-share"></i>
                            <span>{{ translate($product->external_link_btn) }}</span>
                        </a>
                    @else
                        <button type="button" class="btn buy-now add-to-cart"
                            @if (Auth::check() || get_Setting('guest_checkout_activation') == 1) onclick="addToCart()" @else onclick="showLoginModal()" @endif>
                            <i class="la la-shopping-cart"></i>
                            <span>{{ translate('Add to cart') }}</span>
                        </button>
                    @endif
                @endif
                <button type="button" class="btn out-of-stock d-none" disabled>
                    <i class="la la-cart-arrow-down"></i> {{ translate('Out of Stock') }}
                </button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $('#option-choice-form input').on('change', function () {
        getVariantPrice();
    });
</script>
