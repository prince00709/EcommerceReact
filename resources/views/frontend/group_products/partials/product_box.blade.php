@php
    $group_product_url = route('group_products.show', filled($group_product->slug) ? $group_product->slug : $group_product->id);
    $thumbnail = $group_product->thumbnail_img ? uploaded_asset($group_product->thumbnail_img) : static_asset('assets/img/placeholder.jpg');

    // Bundle base & discounted price (prefer controller-computed values, else derive from slots)
    if (isset($group_product->computed_price)) {
        $boxBasePrice = $group_product->computed_base_price ?? 0;
        $boxDiscountedPrice = $group_product->computed_price ?? 0;
    } else {
        $boxBasePrice = 0;
        $boxDiscountedPrice = 0;
        foreach ($group_product->slots as $slot) {
            $slotProducts = $slot->slotItems;
            $avgPrice = $slotProducts->count() > 0
                ? $slotProducts->avg(function ($item) { return optional($item->product)->unit_price ?? 0; })
                : 0;
            if ($avgPrice > 0) {
                $boxBasePrice += $avgPrice;
                $discountedPrice = $avgPrice;
                if ($slot->discount_type === 'percentage') {
                    $discountedPrice = $avgPrice * (1 - ($slot->discount_value / 100));
                } elseif ($slot->discount_type === 'flat') {
                    $discountedPrice = max(0, $avgPrice - $slot->discount_value);
                }
                if (!$slot->is_free) {
                    $boxDiscountedPrice += $discountedPrice;
                }
            }
        }
    }

    $boxSave = max(0, $boxBasePrice - $boxDiscountedPrice);
    $boxSavePct = $boxBasePrice > 0 ? round(($boxSave / $boxBasePrice) * 100) : 0;
@endphp

@once
    <style>
        .gpb-card{
            display:flex; flex-direction:column; height:100%; background:#fff;
            border:1px solid #ececf1; border-radius:16px; overflow:hidden;
            transition:transform .3s cubic-bezier(.22,1,.36,1), box-shadow .3s ease, border-color .3s ease;
        }
        .gpb-card:hover{ transform:translateY(-4px); box-shadow:0 18px 40px -22px rgba(17,24,39,.4); border-color:#111; }
        .gpb-card__media{ position:relative; display:block; aspect-ratio:4/5; background:#f5f5f7; overflow:hidden; }
        .gpb-card__media img{ width:100%; height:100%; object-fit:cover; transition:transform .6s cubic-bezier(.22,1,.36,1); }
        .gpb-card:hover .gpb-card__media img{ transform:scale(1.06); }
        .gpb-badge{ position:absolute; z-index:2; font-size:.62rem; font-weight:800; padding:4px 9px; border-radius:999px; line-height:1.3; }
        .gpb-badge--bundle{ top:10px; right:10px; background:#16a34a; color:#fff; box-shadow:0 6px 14px -6px rgba(22,163,74,.55); }
        .gpb-badge--off{ top:10px; left:10px; background:#e60023; color:#fff; box-shadow:0 6px 14px -6px rgba(230,0,35,.65); }
        .gpb-card__body{ padding:12px 13px 13px; display:flex; flex-direction:column; flex:1; }
        .gpb-card__title{ margin:0 0 8px; font-size:.85rem; font-weight:600; line-height:1.35; min-height:2.3em; }
        .gpb-card__title a{ color:#1f2230; text-decoration:none; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
        .gpb-card__title a:hover{ color:var(--primary); }
        .gpb-price{ display:flex; align-items:baseline; flex-wrap:wrap; gap:8px; }
        .gpb-price__now{ font-size:1.05rem; font-weight:800; color:#111; }
        .gpb-price__old{ font-size:.8rem; color:#9ca3af; text-decoration:line-through; }
        .gpb-save{ display:inline-flex; align-items:center; gap:4px; align-self:flex-start; margin-top:7px;
            font-size:.66rem; font-weight:800; color:#16a34a; background:#e8f8ee; padding:3px 10px; border-radius:999px; }
        .gpb-btn{ margin-top:12px; display:flex; align-items:center; justify-content:center; gap:7px; padding:11px 12px;
            border-radius:11px; background:linear-gradient(135deg,#1b1830 0%,#111 100%); color:#fff !important;
            font-size:.78rem; font-weight:700; text-decoration:none !important; transition:filter .2s ease, transform .2s ease; }
        .gpb-btn:hover{ filter:brightness(1.18); transform:translateY(-1px); }
        .gpb-btn i{ font-size:1rem; }
        @media (max-width:575px){
            .gpb-card__title{ font-size:.78rem; }
            .gpb-price__now{ font-size:.95rem; }
            .gpb-btn{ padding:10px; font-size:.72rem; }
        }
    </style>
@endonce

<article class="gpb-card">
    <a href="{{ $group_product_url }}" class="gpb-card__media" title="{{ $group_product->name }}">
        <img class="lazyload" src="{{ static_asset('assets/img/placeholder.jpg') }}"
            data-src="{{ $thumbnail }}"
            alt="{{ $group_product->name }}"
            onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
        <span class="gpb-badge gpb-badge--bundle">{{ translate('Bundle') }}</span>
        @if ($boxSavePct > 0)
            <span class="gpb-badge gpb-badge--off">-{{ $boxSavePct }}%</span>
        @endif
    </a>

    <div class="gpb-card__body">
        <h3 class="gpb-card__title">
            <a href="{{ $group_product_url }}">{{ $group_product->name }}</a>
        </h3>

        <div class="gpb-price">
            <span class="gpb-price__now">{{ single_price($boxDiscountedPrice) }}</span>
            @if ($boxSave > 0)
                <span class="gpb-price__old">{{ single_price($boxBasePrice) }}</span>
            @endif
        </div>
        @if ($boxSave > 0)
            <span class="gpb-save"><i class="las la-tags"></i> {{ translate('Save') }} {{ single_price($boxSave) }}</span>
        @endif

        <a class="gpb-btn" href="{{ $group_product_url }}">
            <i class="las la-eye"></i>
            <span>{{ translate('View Details') }}</span>
        </a>
    </div>
</article>
