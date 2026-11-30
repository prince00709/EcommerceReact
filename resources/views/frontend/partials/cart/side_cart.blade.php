@php
    $carts = get_user_cart();

    // Normalise to array of objects
    if (!is_object($carts) && !is_array($carts)) {
        $carts = [];
    }

    $groupedCarts = [];
    $ungroupedCarts = [];
    $total = 0;
    $itemCount = 0;

    foreach ($carts as $cartItem) {
        $groupId = $cartItem->group_product_id ?? null;
        $slotHash = $cartItem->group_product_slot_combination_hash ?? null;

        if ($groupId) {
            $groupKey = $slotHash ? ($groupId . '_' . $slotHash) : $groupId;
            if (!isset($groupedCarts[$groupKey])) {
                $groupedCarts[$groupKey] = [
                    'group_product_id' => $groupId,
                    'items' => [],
                    'total_price' => 0,
                    'quantity' => 0,
                ];
            }
            $groupedCarts[$groupKey]['items'][] = $cartItem;
            $groupedCarts[$groupKey]['total_price'] += $cartItem->price * $cartItem->quantity;
            $groupedCarts[$groupKey]['quantity'] = max($groupedCarts[$groupKey]['quantity'], $cartItem->quantity);
        } else {
            $ungroupedCarts[] = $cartItem;
        }
        $total += $cartItem->price * $cartItem->quantity;
    }

    $itemCount = (is_object($carts) && method_exists($carts, 'count')) ? $carts->count() : count($carts);
@endphp

<span id="sc-count-data" data-count="{{ $itemCount }}" hidden></span>
@if ($itemCount > 0)
    <div class="sc-list c-scrollbar-light">
        {{-- Bundles --}}
        @foreach ($groupedCarts as $groupKey => $groupData)
            @php $groupProduct = \App\Models\GroupProduct::find($groupData['group_product_id']); @endphp
            @if ($groupProduct)
                <div class="sc-bundle">
                    @php
                        $bundleFirstItem = $groupData['items'][0];
                        $bundleQty = (int) $groupData['quantity'];
                    @endphp
                    <div class="sc-bundle__head">
                        <div class="sc-item__media">
                            <img src="{{ static_asset('assets/img/placeholder.jpg') }}"
                                data-src="{{ uploaded_asset($groupProduct->thumbnail_img) }}"
                                class="lazyload"
                                onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';"
                                alt="{{ $groupProduct->name }}">
                            <span class="sc-bundle-tag">{{ translate('Bundle') }}</span>
                        </div>
                        <div class="sc-item__info">
                            <div class="sc-item__top">
                                <h6 class="sc-item__name">{{ $groupProduct->name }}</h6>
                                <button type="button" class="sc-item__remove" onclick="sideCartRemoveGroup('{{ $groupKey }}')" aria-label="{{ translate('Remove') }}">
                                    <i class="las la-times"></i>
                                </button>
                            </div>
                            <div class="sc-item__meta">{{ count($groupData['items']) }} {{ translate('items') }}</div>
                            <div class="sc-item__bottom">
                                <div class="sc-qty">
                                    <button type="button" class="sc-qty__btn" onclick="sideCartQty(this, {{ $bundleFirstItem->id }}, {{ max(1, $bundleQty - 1) }})" {{ $bundleQty <= 1 ? 'disabled' : '' }}>−</button>
                                    <span class="sc-qty__val">{{ $bundleQty }}</span>
                                    <button type="button" class="sc-qty__btn" onclick="sideCartQty(this, {{ $bundleFirstItem->id }}, {{ $bundleQty + 1 }})">+</button>
                                </div>
                                <div class="sc-item__price">{{ single_price($groupData['total_price']) }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="sc-bundle__items">
                        @foreach ($groupData['items'] as $bundleItem)
                            @php $bundleProduct = get_single_product($bundleItem->product_id); @endphp
                            @if ($bundleProduct)
                                <div class="sc-bundle__item" data-cart-id="{{ $bundleItem->id }}">
                                    <img src="{{ static_asset('assets/img/placeholder.jpg') }}"
                                        data-src="{{ uploaded_asset($bundleProduct->thumbnail_img) }}"
                                        class="lazyload sc-bundle__item-img"
                                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';"
                                        alt="{{ $bundleProduct->getTranslation('name') }}">
                                    <div class="sc-bundle__item-info">
                                        <span class="sc-bundle__item-name">{{ $bundleProduct->getTranslation('name') }}</span>
                                        @if (!empty($bundleItem->variation))
                                            <span class="sc-bundle__item-meta">{{ $bundleItem->variation }}</span>
                                        @endif
                                    </div>
                                    <div class="sc-bundle__item-qp">
                                        <span class="sc-bundle__item-qty">×{{ $bundleItem->quantity }}</span>
                                        <span class="sc-bundle__item-price">{{ single_price($bundleItem->price * $bundleItem->quantity) }}</span>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach

        {{-- Regular products --}}
        @foreach ($ungroupedCarts as $cartItem)
            @php $product = get_single_product($cartItem->product_id); @endphp
            @if ($product != null)
                <div class="sc-item" data-cart-id="{{ $cartItem->id }}">
                    <a href="{{ route('product', $product->slug) }}" class="sc-item__media">
                        <img src="{{ static_asset('assets/img/placeholder.jpg') }}"
                            data-src="{{ uploaded_asset($product->thumbnail_img) }}"
                            class="lazyload"
                            onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';"
                            alt="{{ $product->getTranslation('name') }}">
                    </a>
                    <div class="sc-item__info">
                        <div class="sc-item__top">
                            <a href="{{ route('product', $product->slug) }}" class="sc-item__name">{{ $product->getTranslation('name') }}</a>
                            <button type="button" class="sc-item__remove" onclick="sideCartRemove({{ $cartItem->id }})" aria-label="{{ translate('Remove') }}">
                                <i class="las la-times"></i>
                            </button>
                        </div>
                        @if (!empty($cartItem->variation))
                            <div class="sc-item__meta">{{ $cartItem->variation }}</div>
                        @endif
                        <div class="sc-item__bottom">
                            <div class="sc-qty">
                                <button type="button" class="sc-qty__btn" onclick="sideCartQty(this, {{ $cartItem->id }}, {{ max(1, $cartItem->quantity - 1) }})" {{ $cartItem->quantity <= 1 ? 'disabled' : '' }}>−</button>
                                <span class="sc-qty__val">{{ $cartItem->quantity }}</span>
                                <button type="button" class="sc-qty__btn" onclick="sideCartQty(this, {{ $cartItem->id }}, {{ $cartItem->quantity + 1 }})">+</button>
                            </div>
                            <div class="sc-item__price">{{ single_price($cartItem->price * $cartItem->quantity) }}</div>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>

    <div class="sc-summary">
        <button type="button" class="sc-clear" onclick="sideCartClearAll()">
            <i class="las la-trash-alt"></i> {{ translate('Clear all') }}
        </button>
        <div class="sc-summary__row">
            <span>{{ translate('Subtotal') }}</span>
            <strong>{{ single_price($total) }}</strong>
        </div>
        <p class="sc-summary__note">{{ translate('Shipping & taxes calculated at checkout') }}</p>
        <div class="sc-summary__actions">
            <a href="{{ route('cart') }}" class="sc-btn sc-btn--ghost">{{ translate('View Cart') }}</a>
            <a href="{{ route('checkout.single_page_checkout') }}" class="sc-btn sc-btn--primary">{{ translate('Checkout') }}</a>
        </div>
    </div>
@else
    <div class="sc-empty">
        <div class="sc-empty__icon"><i class="las la-shopping-bag"></i></div>
        <h6 class="sc-empty__title">{{ translate('Your cart is empty') }}</h6>
        <p class="sc-empty__text">{{ translate('Looks like you haven’t added anything yet.') }}</p>
        <button type="button" class="sc-btn sc-btn--primary" onclick="closeSideCart()">{{ translate('Continue Shopping') }}</button>
    </div>
@endif
