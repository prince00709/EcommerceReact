@php
    // $bundle is a GroupProduct (with slots.slotItems.product eager loaded)
    $bundle_url = route('group_products.show', filled($bundle->slug) ? $bundle->slug : $bundle->id);

    // White site logo for the shopping bag's brand label
    $bcLogo = get_setting('system_logo_white')
        ? uploaded_asset(get_setting('system_logo_white'))
        : (get_setting('header_logo') ? uploaded_asset(get_setting('header_logo')) : static_asset('assets/img/logo.png'));

    // Gather DISTINCT product images that make up this bundle (across all slot items) for the fan
    $pool = [];
    foreach ($bundle->slots as $bSlot) {
        foreach ($bSlot->slotItems as $bItem) {
            if ($bItem->product) {
                $bp = $bItem->product;
                $ids = !empty($bp->thumbnail_img)
                    ? array_values(array_filter(array_map('trim', explode(',', (string) $bp->thumbnail_img))))
                    : [];
                $img = !empty($ids) ? uploaded_asset($ids[0]) : get_image($bp->thumbnail);
                if ($img && !in_array($img, $pool)) {
                    $pool[] = $img;
                }
            }
        }
    }
    if (empty($pool)) {
        $pool = [static_asset('assets/img/placeholder.jpg')];
    }

    // Number of cards in the fan = total bundle quantity (e.g. Buy 3 Get 1 = 4, Buy 7 Get 1 = 8)
    $bBuy = (int) ($bundle->buy_quantity ?? 0);
    $bFree = (int) ($bundle->free_quantity ?? 0);
    $totalQty = $bBuy + $bFree;
    if ($totalQty < 1) {
        $totalQty = max(2, $bundle->slots->count());
    }
    $totalQty = min($totalQty, 10); // sanity cap

    // Fill the fan to the quantity, cycling through the distinct images
    $fanImages = [];
    for ($i = 0; $i < $totalQty; $i++) {
        $fanImages[] = $pool[$i % count($pool)];
    }
    $fanCount = count($fanImages);

    // Bundle base & discounted price from slots
    $bBase = 0;
    $bDisc = 0;
    foreach ($bundle->slots as $bSlot) {
        $avg = $bSlot->slotItems->count() > 0
            ? $bSlot->slotItems->avg(function ($it) { return optional($it->product)->unit_price ?? 0; })
            : 0;
        if ($avg > 0) {
            $bBase += $avg;
            $d = $avg;
            if ($bSlot->discount_type === 'percentage') {
                $d = $avg * (1 - ($bSlot->discount_value / 100));
            } elseif ($bSlot->discount_type === 'flat') {
                $d = max(0, $avg - $bSlot->discount_value);
            }
            if (!$bSlot->is_free) {
                $bDisc += $d;
            }
        }
    }
    $bSave = max(0, $bBase - $bDisc);
    $bPct = $bBase > 0 ? round(($bSave / $bBase) * 100) : 0;
@endphp

<article class="bcol3d">
    <a href="{{ $bundle_url }}" class="bcol3d__stage" title="{{ $bundle->name }}">
        <div class="bcol3d__fan">
            @php
                $n = max(1, $fanCount);
                $lw = $n <= 3 ? 46 : ($n <= 5 ? 40 : ($n <= 7 ? 34 : 30)); // card width (% of stage)
                $cardW = $lw;          // % of stage width
                $cardH = $lw * 1.25;   // % of stage height (stage is square, card is 4/5)
                $ringR = 27;           // ring radius in stage %
            @endphp
            @foreach ($fanImages as $i => $img)
                @php
                    if ($i === 0 || $n === 1) {
                        // one image always stays in the middle (front, on top)
                        $tx = 0; $ty = 0; $tz = 26; $ry = 0; $rz = 0; $zi = 120;
                    } else {
                        $k = $i - 1; $m = $n - 1;                 // surrounding cards
                        if ($m === 1) {                          // 2 total -> 1 on the right
                            $dx = 23; $dy = 0;
                        } elseif ($m === 2) {                    // 3 total -> left & right (no up/down)
                            $dx = ($k === 0 ? -24 : 24); $dy = 0;
                        } elseif ($m === 3) {                    // 4 total -> balanced around centre
                            $coords = [[-22, -11], [22, -11], [0, 22]];
                            $dx = $coords[$k][0]; $dy = $coords[$k][1];
                        } else {                                 // 5+ -> evenly on all sides
                            $angle = deg2rad(-90 + ($k / $m) * 360);
                            $dx = $ringR * cos($angle);
                            $dy = $ringR * sin($angle);
                        }
                        $tx = round($dx / $cardW * 100, 1);       // % of own width
                        $ty = round($dy / $cardH * 100, 1);       // % of own height
                        $tz = -18;                                // slightly behind the center one
                        $ry = round($dx * 0.7, 1);                // gentle 3D tilt
                        $rz = round($dx * 0.35, 1);
                        $zi = 100 - $k;
                    }
                @endphp
                <img class="bcol3d__layer" src="{{ $img }}" alt="{{ $bundle->name }}"
                    style="width:{{ $lw }}%; z-index:{{ $zi }}; --tx:{{ $tx }}%; --ty:{{ $ty }}%; --tz:{{ $tz }}px; --ry:{{ $ry }}deg; --rz:{{ $rz }}deg; --i:{{ $i }}; --n:{{ $n }};"
                    onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
            @endforeach
        </div>
        <span class="bcol3d__badge">{{ translate('Bundle') }} -{{ $bPct }}%</span>
        <!-- realistic rope tie + bow (appear when the shirts gather on hover) -->
        <span class="bcol3d__tie" aria-hidden="true">
            <span class="bcol3d__rope bcol3d__rope--v"></span>
            <span class="bcol3d__rope bcol3d__rope--h"></span>
            <svg class="bcol3d__bow" viewBox="0 0 60 46">
                <defs>
                    <linearGradient id="bcRope" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0" stop-color="#e3c489"/>
                        <stop offset=".5" stop-color="#bf9450"/>
                        <stop offset="1" stop-color="#8a6325"/>
                    </linearGradient>
                </defs>
                <path d="M30 23 L20 44 L27 39 Z" fill="url(#bcRope)" stroke="#6e4d1d" stroke-width=".8"/>
                <path d="M30 23 L40 44 L33 39 Z" fill="url(#bcRope)" stroke="#6e4d1d" stroke-width=".8"/>
                <path d="M30 23 C9 5, 1 31, 24 27 Z" fill="url(#bcRope)" stroke="#6e4d1d" stroke-width=".9"/>
                <path d="M30 23 C51 5, 59 31, 36 27 Z" fill="url(#bcRope)" stroke="#6e4d1d" stroke-width=".9"/>
                <ellipse cx="30" cy="24" rx="5.2" ry="6" fill="#c69a55" stroke="#6e4d1d" stroke-width="1"/>
                <ellipse cx="28.4" cy="22" rx="1.6" ry="2.2" fill="rgba(255,255,255,.4)"/>
            </svg>
        </span>
        <span class="bcol3d__bag" aria-hidden="true">
            <svg class="bcol3d__bagsvg" viewBox="0 0 56 62">
                <defs>
                    <linearGradient id="bcBagF" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0" stop-color="#ffffff"/><stop offset=".55" stop-color="#f3f5f8"/><stop offset="1" stop-color="#dde1e8"/>
                    </linearGradient>
                    <linearGradient id="bcBagS" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0" stop-color="#ccd1d9"/><stop offset="1" stop-color="#b0b6c0"/>
                    </linearGradient>
                    <linearGradient id="bcBagT" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#f7f9fb"/><stop offset="1" stop-color="#e2e6ec"/>
                    </linearGradient>
                </defs>
                <ellipse cx="26" cy="59" rx="20" ry="3" fill="rgba(0,0,0,.16)"/>
                <path d="M20 18 V13 a8 8 0 0 1 16 0 V18" fill="none" stroke="#9aa0ab" stroke-width="2" stroke-linecap="round"/>
                <path d="M40 18 L48 23 V54 L40 58 Z" fill="url(#bcBagS)"/>
                <path d="M8 18 H40 V58 H8 Z" fill="url(#bcBagF)"/>
                <path d="M8 18 H40 L48 23 H16 Z" fill="url(#bcBagT)"/>
                <path d="M17 18 V13 a8 8 0 0 1 16 0 V18" fill="none" stroke="#c7ccd4" stroke-width="2.2" stroke-linecap="round"/>
                <line x1="8" y1="18" x2="8" y2="58" stroke="rgba(0,0,0,.06)" stroke-width="1"/>
                <line x1="40" y1="18" x2="40" y2="58" stroke="rgba(0,0,0,.08)" stroke-width="1"/>
                <rect x="11" y="20" width="7" height="37" fill="rgba(255,255,255,.3)"/>
            </svg>
            <img class="bcol3d__bag-logo" src="{{ $bcLogo }}" alt=""
                onerror="this.onerror=null;this.style.display='none';">
        </span>
    </a>
    <div class="bcol3d__body">
        <h3 class="bcol3d__title"><a href="{{ $bundle_url }}">{{ $bundle->name }}</a></h3>
        <div class="bcol3d__price">
            <span class="bcol3d__now">{{ single_price($bDisc) }}</span>
            @if ($bSave > 0)
                <del class="bcol3d__old">{{ single_price($bBase) }}</del>
            @endif
        </div>
        @if ($bSave > 0)
            <span class="bcol3d__save"><i class="las la-tags"></i> {{ translate('Save') }} {{ single_price($bSave) }}</span>
        @endif
        <a href="{{ $bundle_url }}" class="bcol3d__btn">
            <i class="las la-eye"></i> <span>{{ translate('View Details') }}</span>
        </a>
    </div>
</article>
