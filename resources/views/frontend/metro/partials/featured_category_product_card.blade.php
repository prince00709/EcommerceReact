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
    $hasDiscount = $product->auction_product == 0 && home_base_price($product) != home_discounted_base_price($product);
    $discountPct = discount_in_percentage($product);
@endphp

<article class="fcp-card product-box-hover">
    <div class="fcp-card__media position-relative img-cover overflow-hidden">
        <a href="{{ $product_url }}" class="fcp-card__img-wrap d-block h-100" title="{{ $product->getTranslation('name') }}">
            @if (count($thumbnailImages) > 1)
                <div class="product-thumb-swiper" data-slide-count="{{ count($thumbnailImages) }}">
                    @foreach ($thumbnailImages as $thumbId)
                        <div class="product-thumb-slide">
                            <img class="lazyload fcp-card__img"
                                src="{{ uploaded_asset($thumbId) }}"
                                alt="{{ $product->getTranslation('name') }}"
                                onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                        </div>
                    @endforeach
                </div>
            @else
                <img class="lazyload fcp-card__img fcp-card__img--single"
                    src="{{ $primaryThumb ? uploaded_asset($primaryThumb) : get_image($product->thumbnail) }}"
                    alt="{{ $product->getTranslation('name') }}"
                    onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
            @endif
        </a>

        @if (count($thumbnailImages) > 1)
            <div class="product-thumb-controls">
                <button type="button" class="product-thumb-nav prev" aria-label="{{ translate('Previous image') }}">‹</button>
                <button type="button" class="product-thumb-nav next" aria-label="{{ translate('Next image') }}">›</button>
            </div>
            <div class="product-thumb-dots">
                @foreach ($thumbnailImages as $index => $thumbId)
                    <button type="button" class="product-thumb-dot @if ($index === 0) active @endif"
                        data-slide-index="{{ $index }}"
                        aria-label="{{ translate('Go to image') }} {{ $index + 1 }}"></button>
                @endforeach
            </div>
        @endif

        @if ($discountPct > 0)
            <span class="fcp-card__badge">-{{ $discountPct }}%</span>
        @endif
    </div>

    <div class="fcp-card__body">
        <h3 class="fcp-card__title">
            <a href="{{ $product_url }}">{{ $product->getTranslation('name') }}</a>
        </h3>
        <div class="fcp-card__price-row">
            @if ($product->auction_product == 1)
                <span class="fcp-card__price">{{ single_price($product->starting_bid) }}</span>
            @else
                <span class="fcp-card__price">{{ home_discounted_base_price($product) }}</span>
                @if ($hasDiscount)
                    <del class="fcp-card__price-old">{{ home_base_price($product) }}</del>
                @endif
            @endif
        </div>
    </div>

    @if ($product->auction_product == 0)
        <button type="button" class="fcp-card__add-btn" onclick="showAddToCartModal({{ $product->id }})">
            <i class="las la-shopping-cart"></i>
            <span>{{ translate('Add to cart') }}</span>
        </button>
    @endif
</article>
