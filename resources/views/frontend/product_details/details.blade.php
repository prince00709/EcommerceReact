@php
    $qty = 0;
    foreach ($detailedProduct->stocks as $stock) {
        $qty += $stock->qty;
    }
@endphp
<div class="pdp-panel">
    <div class="pdp-header">
        <div class="pdp-eyebrow">
            @if ($detailedProduct->brand != null)
                <a href="{{ route('products.brand', $detailedProduct->brand->slug) }}" class="pdp-brand">
                    {{ $detailedProduct->brand->name }}
                </a>
            @endif
        </div>
        <h1 class="pdp-title">{{ $detailedProduct->getTranslation('name') }}</h1>
    </div>

    @if ($detailedProduct->auction_product)
        <div class="pdp-price-card">
            @php $highest_bid = $detailedProduct->bids->max('amount'); @endphp
            <span class="pdp-option-label d-block mb-2">{{ translate('Highest Bid') }}</span>
            <div class="pdp-price-row">
                <span class="pdp-price-now">@if ($highest_bid != null){{ single_price($highest_bid) }}@endif</span>
            </div>
            <div class="pdp-price-meta mt-2">
                <span class="pdp-meta-pill"><i class="las la-gavel"></i> {{ translate('Starting Bid') }}: {{ single_price($detailedProduct->starting_bid) }}</span>
                @if ($detailedProduct->auction_end_date > strtotime('now'))
                    <span class="pdp-meta-pill"><i class="las la-clock"></i> {{ translate('Auction Will End') }}</span>
                @else
                    <span class="pdp-meta-pill">{{ translate('Ended') }}</span>
                @endif
            </div>
            @if ($detailedProduct->auction_end_date > strtotime('now'))
                <div class="mt-3 aiz-count-down align-items-center" data-date="{{ date('Y/m/d H:i:s', $detailedProduct->auction_end_date) }}"></div>
            @endif
            @if (Auth::check() && Auth::user()->product_bids->where('product_id', $detailedProduct->id)->first() != null)
                <p class="mb-0 mt-2" style="font-size:0.875rem;color:var(--pdp-muted);">
                    {{ translate('My Bidded Amount') }}: <strong>{{ single_price(Auth::user()->product_bids->where('product_id', $detailedProduct->id)->first()->amount) }}</strong>
                </p>
            @endif
        </div>
    @elseif ($detailedProduct->wholesale_product == 1)
        <div class="pdp-wholesale-table">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>{{ translate('Min Qty') }}</th>
                        <th>{{ translate('Max Qty') }}</th>
                        <th>{{ translate('Unit Price') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($detailedProduct->stocks->first()->wholesalePrices as $wholesalePrice)
                        <tr>
                            <td>{{ $wholesalePrice->min_qty }}</td>
                            <td>{{ $wholesalePrice->max_qty }}</td>
                            <td>{{ single_price($wholesalePrice->price) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="pdp-price-card">
            <div class="pdp-price-row">
                <span class="pdp-price-now">{{ home_discounted_price($detailedProduct) }}</span>
                @if (home_price($detailedProduct) != home_discounted_price($detailedProduct))
                    <del class="pdp-price-was">{{ home_price($detailedProduct) }}</del>
                    @if (discount_in_percentage($detailedProduct) > 0)
                        <span class="pdp-save-badge">{{ translate('Save') }} {{ discount_in_percentage($detailedProduct) }}%</span>
                    @endif
                @endif
                @if ($detailedProduct->unit != null)
                    <span style="font-size:0.875rem;color:var(--pdp-muted);">/{{ $detailedProduct->getTranslation('unit') }}</span>
                @endif
            </div>
            <div class="pdp-price-meta">
                @if ($qty >= 1)
                    <span class="pdp-meta-pill pdp-meta-pill--green"><i class="las la-check-circle"></i> {{ translate('In Stock') }}</span>
                @endif
                @if ($detailedProduct->est_shipping_days)
                    <span class="pdp-meta-pill"><i class="las la-shipping-fast"></i> {{ $detailedProduct->est_shipping_days }} {{ translate('Days') }}</span>
                @endif
                @if (addon_is_activated('club_point') && $detailedProduct->earn_point > 0)
                    <span class="pdp-meta-pill"><i class="las la-coins"></i> {{ $detailedProduct->earn_point }} {{ translate('Club Point') }}</span>
                @endif
                @if(get_setting('product_query_activation') == 1)
                    <a href="javascript:void(0);" onclick="goToView('product_query')" class="pdp-meta-pill pdp-meta-pill--link">
                        <i class="las la-question-circle"></i> {{ translate('Ask a question') }}
                    </a>
                @endif
            </div>
        </div>
    @endif

    @if (!$detailedProduct->auction_product)
        <div class="pdp-trust-grid">
            <div class="pdp-trust-item">
                <div class="pdp-trust-icon"><i class="las la-truck"></i></div>
                <div class="pdp-trust-text">
                    <strong>{{ translate('Fast Delivery') }}</strong>
                    <span>{{ $detailedProduct->est_shipping_days ? $detailedProduct->est_shipping_days.' '.translate('Days') : translate('Nationwide') }}</span>
                </div>
            </div>
            <div class="pdp-trust-item">
                <div class="pdp-trust-icon"><i class="las la-shield-alt"></i></div>
                <div class="pdp-trust-text">
                    <strong>{{ translate('Secure Payment') }}</strong>
                    <span>{{ translate('100% protected') }}</span>
                </div>
            </div>
            <div class="pdp-trust-item">
                <div class="pdp-trust-icon"><i class="las la-undo-alt"></i></div>
                <div class="pdp-trust-text">
                    <strong>{{ translate('Easy Returns') }}</strong>
                    <span>{{ $detailedProduct->refundable == 1 ? translate('Refundable') : translate('Quality assured') }}</span>
                </div>
            </div>
        </div>
    @endif

    @if ($detailedProduct->has_warranty == 1 && $detailedProduct->warranty_id != null)
        <div class="pdp-warranty">
            <img src="{{ uploaded_asset($detailedProduct->warranty->logo) }}" height="28" alt="">
            <span style="font-size:0.875rem;font-weight:600;">{{ $detailedProduct->warranty->getTranslation('text') }}</span>
            @if($detailedProduct->warranty_note_id != null)
                <a href="javascript:void(0);" data-toggle="modal" data-target="#warranty-note-modal" class="pdp-link">{{ translate('Details') }}</a>
            @endif
        </div>
    @endif

    @if ($detailedProduct->auction_product != 1)
        <form id="option-choice-form" class="pdp-form">
            @csrf
            <input type="hidden" name="id" value="{{ $detailedProduct->id }}">

            @if ($detailedProduct->digital == 0)
                @if ($detailedProduct->choice_options != null)
                    @foreach (json_decode($detailedProduct->choice_options) as $choice)
                        @php
                            $valuesCount = count($choice->values);
                            $attrName = get_single_attribute_name($choice->attribute_id);
                        @endphp
                        <div class="pdp-option" data-option-group="{{ $choice->attribute_id }}">
                            <div class="pdp-option-head">
                                <span class="pdp-option-label">{{ $attrName }}</span>
                                <span class="pdp-option-selected">{{ translate('Selected') }}: <b class="pdp-selected-val">{{ $valuesCount == 1 ? $choice->values[0] : '—' }}</b></span>
                            </div>
                            <div class="aiz-radio-inline pdp-options">
                                @foreach ($choice->values as $value)
                                    <label class="aiz-megabox pl-0 mr-0 mb-0">
                                        <input type="radio" name="attribute_id_{{ $choice->attribute_id }}"
                                            value="{{ $value }}" class="pdp-variant-input"
                                            data-label="{{ $value }}"
                                            @if ($valuesCount == 1) checked @endif required>
                                        <span class="aiz-megabox-elem pdp-variant-btn">{{ $value }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                @endif

                @if ($detailedProduct->colors != null && count(json_decode($detailedProduct->colors)) > 0)
                    @php
                        $colors = json_decode($detailedProduct->colors);
                        $colorsCount = count($colors);
                        $firstColorName = get_single_color_name($colors[0]);
                    @endphp
                    <div class="pdp-option" data-option-group="color">
                        <div class="pdp-option-head">
                            <span class="pdp-option-label">{{ translate('Color') }}</span>
                            <span class="pdp-option-selected">{{ translate('Selected') }}: <b class="pdp-selected-val">{{ $colorsCount == 1 ? $firstColorName : '—' }}</b></span>
                        </div>
                        <div class="aiz-radio-inline pdp-options">
                            @foreach ($colors as $color)
                                <label class="aiz-megabox pl-0 mr-0 mb-0" data-toggle="tooltip" data-title="{{ get_single_color_name($color) }}">
                                    <input type="radio" name="color" value="{{ get_single_color_name($color) }}"
                                        class="pdp-variant-input" data-label="{{ get_single_color_name($color) }}"
                                        @if ($colorsCount == 1) checked @endif required>
                                    <span class="aiz-megabox-elem pdp-color-swatch">
                                        <span class="pdp-color-dot" style="background: {{ $color }};"></span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="pdp-option">
                    <div class="pdp-option-head">
                        <span class="pdp-option-label">{{ translate('Quantity') }}</span>
                    </div>
                    <div class="product-quantity pdp-qty-wrap">
                        <div class="pdp-qty-stepper aiz-plus-minus">
                            <button class="pdp-qty-btn" type="button" data-type="minus" data-field="quantity" disabled="">
                                <i class="las la-minus"></i>
                            </button>
                            <input type="number" name="quantity" class="pdp-qty-input input-number"
                                value="{{ $detailedProduct->min_qty }}" min="{{ $detailedProduct->min_qty }}" max="10" lang="en">
                            <button class="pdp-qty-btn" type="button" data-type="plus" data-field="quantity">
                                <i class="las la-plus"></i>
                            </button>
                        </div>
                        <span class="pdp-stock avialable-amount">
                            @if ($detailedProduct->stock_visibility_state == 'quantity')
                                <span class="pdp-stock-dot"></span>
                                <span id="available-quantity">{{ $qty }}</span> {{ translate('available') }}
                            @elseif($detailedProduct->stock_visibility_state == 'text' && $qty >= 1)
                                <span class="pdp-stock-dot"></span>
                                <span id="available-quantity" class="pdp-stock--in">{{ translate('In Stock') }}</span>
                            @endif
                        </span>
                    </div>
                </div>
            @else
                <input type="hidden" name="quantity" value="1">
            @endif

            <div class="pdp-total-price d-none" id="chosen_price_div">
                <span class="pdp-option-label">{{ translate('Total Price') }}</span>
                <strong id="chosen_price" class="pdp-price-now"></strong>
            </div>
        </form>
    @endif

    @if ($detailedProduct->auction_product)
        @if ($detailedProduct->auction_end_date >= strtotime('now'))
            <div class="pdp-actions">
                @if (Auth::check() && $detailedProduct->user_id == Auth::user()->id)
                    <span class="pdp-meta-pill pdp-meta-pill--link" style="grid-column:1/-1;">{{ translate('Seller cannot Place Bid to His Own Product') }}</span>
                @else
                    <button type="button" class="pdp-btn pdp-btn--primary buy-now" style="grid-column:1/-1;" onclick="bid_modal()">
                        <i class="las la-gavel"></i>
                        @if (Auth::check() && Auth::user()->product_bids->where('product_id', $detailedProduct->id)->first() != null)
                            {{ translate('Change Bid') }}
                        @else
                            {{ translate('Place Bid') }}
                        @endif
                    </button>
                @endif
            </div>
        @endif
    @else
        <div class="pdp-actions">
            @if ($detailedProduct->digital == 0)
                @if (((get_setting('product_external_link_for_seller') == 1) && ($detailedProduct->added_by == "seller") && ($detailedProduct->external_link != null)) ||
                (($detailedProduct->added_by != "seller") && ($detailedProduct->external_link != null)))
                    <a class="pdp-btn pdp-btn--primary buy-now add-to-cart" style="grid-column:1/-1;" href="{{ $detailedProduct->external_link }}">
                        <i class="la la-share"></i> {{ translate($detailedProduct->external_link_btn) }}
                    </a>
                @else
                    <button type="button" class="pdp-btn pdp-btn--outline add-to-cart"
                        @if (Auth::check() || get_Setting('guest_checkout_activation')==1) onclick="addToCart()" @else onclick="showLoginModal()" @endif>
                        <i class="las la-shopping-bag"></i> {{ translate('Add to cart') }}
                    </button>
                    <button type="button" class="pdp-btn pdp-btn--primary buy-now add-to-cart"
                        @if (Auth::check() || get_Setting('guest_checkout_activation')==1) onclick="buyNow()" @else onclick="showLoginModal()" @endif>
                        <i class="la la-shopping-cart"></i> {{ translate('Buy Now') }}
                    </button>
                @endif
                <button type="button" class="pdp-btn pdp-btn--disabled out-of-stock d-none" style="grid-column:1/-1;" disabled>
                    <i class="la la-cart-arrow-down"></i> {{ translate('Out of Stock') }}
                </button>
            @elseif ($detailedProduct->digital == 1)
                <button type="button" class="pdp-btn pdp-btn--outline add-to-cart"
                    @if (Auth::check() || get_Setting('guest_checkout_activation')==1) onclick="addToCart()" @else onclick="showLoginModal()" @endif>
                    <i class="las la-shopping-bag"></i> {{ translate('Add to cart') }}
                </button>
                <button type="button" class="pdp-btn pdp-btn--primary buy-now add-to-cart"
                    @if (Auth::check() || get_Setting('guest_checkout_activation')==1) onclick="buyNow()" @else onclick="showLoginModal()" @endif>
                    <i class="la la-shopping-cart"></i> {{ translate('Buy Now') }}
                </button>
            @endif
        </div>

        @php
            $sizeChartId = ($detailedProduct->main_category && $detailedProduct->main_category->sizeChart) ? $detailedProduct->main_category->sizeChart->id : 0;
            $sizeChartName = ($detailedProduct->main_category && $detailedProduct->main_category->sizeChart) ? $detailedProduct->main_category->sizeChart->name : null;
        @endphp

        @if (get_setting('whatsapp_order') == 1 || $sizeChartId != 0 || (Auth::check() && addon_is_activated('affiliate_system') && get_affliate_option_status() && Auth::user()->affiliate_user != null && Auth::user()->affiliate_user->status) || addon_is_activated('refund_request'))
            <div class="pdp-extras">
                @if (get_setting('whatsapp_order') == 1 || $sizeChartId != 0)
                    <div class="pdp-secondary">
                        @if (get_setting('whatsapp_order') == 1)
                            @php
                                $message = str_replace(
                                    ['[[storeName]]', '[[productTitle]]', '[[productUrl]]'],
                                    [env('APP_NAME'), $detailedProduct->getTranslation('name'), URL::to('/product').'/'.$detailedProduct->slug],
                                    get_setting('order_messege_template')
                                );
                                $whatsappUrl = "https://wa.me/".preg_replace('/[^0-9]/', '', env('WHATSAPP_NUMBER'))."?text=".urlencode($message);
                            @endphp
                            @if (($detailedProduct->added_by == 'seller' && get_setting('whatsapp_order_seller_prods') == 1) || ($detailedProduct->added_by == 'admin'))
                                <a class="pdp-btn pdp-btn--whatsapp" href="{{ $whatsappUrl }}" target="_blank">
                                    <i class="lab la-whatsapp"></i> {{ translate('WhatsApp Order') }}
                                </a>
                            @endif
                        @endif
                        @if($sizeChartId != 0)
                            <button type="button" class="pdp-btn pdp-btn--ghost pdp-btn--sizechart" onclick='showSizeChartDetail({{ $sizeChartId }}, "{{ $sizeChartName }}")'>
                                <i class="las la-ruler"></i> {{ translate('Size Guide') }}
                            </button>
                        @endif
                    </div>
                @endif

                @if (Auth::check() && addon_is_activated('affiliate_system') && get_affliate_option_status() && Auth::user()->affiliate_user != null && Auth::user()->affiliate_user->status)
                    @php
                        if (Auth::user()->referral_code == null) {
                            Auth::user()->referral_code = substr(Auth::user()->id . Str::random(10), 0, 10);
                            Auth::user()->save();
                        }
                        $referral_code_url = URL::to('/product') . '/' . $detailedProduct->slug . "?product_referral_code=" . Auth::user()->referral_code;
                    @endphp
                    <div class="pdp-extra-row">
                        <button type="button" id="ref-cpurl-btn" class="pdp-btn pdp-btn--ghost"
                            data-attrcpy="{{ translate('Copied') }}" onclick="CopyToClipboard(this)"
                            data-url="{{ $referral_code_url }}">
                            <i class="las la-link"></i> {{ translate('Copy Promote Link') }}
                        </button>
                    </div>
                @endif

                @php $refund_sticker = get_setting('refund_sticker'); @endphp
                @if (addon_is_activated('refund_request'))
                    <div class="pdp-extra-row">
                        <span class="pdp-extra-label">{{ translate('Refund') }}</span>
                        @if ($detailedProduct->refundable == 1)
                            <a href="{{ route('returnpolicy') }}" target="_blank">
                                <img src="{{ $refund_sticker != null ? uploaded_asset($refund_sticker) : static_asset('assets/img/refund-sticker.jpg') }}" height="26" alt="">
                            </a>
                            <a href="{{ route('returnpolicy') }}" class="pdp-link" target="_blank">{{ translate('View Policy') }}</a>
                        @else
                            <span style="font-size:0.875rem;color:var(--pdp-muted);">{{ translate('Not Applicable') }}</span>
                        @endif
                    </div>
                @endif

                @if ($detailedProduct->digital == 1 && $detailedProduct->added_by == 'seller')
                    <div class="pdp-extra-row">
                        <span class="pdp-extra-label">{{ translate('Seller') }}</span>
                        @if ($detailedProduct->user->shop->verification_status == 1)
                            <span class="pdp-meta-pill pdp-meta-pill--green"><i class="las la-check-circle"></i> {{ translate('Verified') }}</span>
                        @else
                            <span class="pdp-meta-pill">{{ translate('Unverified') }}</span>
                        @endif
                    </div>
                @endif
            </div>
        @endif
    @endif
</div>
