@php
    /*
     |--------------------------------------------------------------------------
     | Reusable "category shop" section — same concept & design as the
     | Featured Categories section (category tabs + AJAX product grid + animated
     | gradient title). Used by Featured Categories, Banner 1 and Banner 2.
     |--------------------------------------------------------------------------
     | Expects:
     |   $sectionId      unique string (e.g. 'banner1-catshop')
     |   $categories     collection of Category models (tabs)
     |   $products       initial products collection (first category)
     |   $activeCategory first/active Category
     |   $eyebrow,$title,$subtitle  optional heading texts
     */
    $sectionId = $sectionId ?? 'catshop-' . uniqid();
    $eyebrow = $eyebrow ?? null;
    $title = $title ?? null;
    $subtitle = $subtitle ?? null;
    $gridId = $sectionId . '-grid';
    $loaderId = $sectionId . '-loader';
    $homepage = get_setting('homepage_select');
@endphp

@include('frontend.' . $homepage . '.partials.category_shop_styles')

<section class="mb-4 mb-md-5 mt-4 mt-md-5 featured-section-wrapper catshop-section"
    id="{{ $sectionId }}"
    data-load-url="{{ route('home.section.category_products.load') }}"
    data-token="{{ csrf_token() }}">
    <div class="container-fluid">
        <!-- Title Section -->
        @if(!empty($eyebrow) || !empty($title) || !empty($subtitle))
            <div class="text-center mb-4 mb-md-5" style="padding: 0 15px;">
                @if(!empty($eyebrow))
                    <span class="featured-eyebrow d-block text-uppercase text-muted mb-2" style="font-size: 12px; letter-spacing: 3px; font-weight: 600;">{{ $eyebrow }}</span>
                @endif
                @if(!empty($title))
                    <h2 class="featured-title ascolour-press-title mb-2" style="font-size: clamp(28px, 4vw, 40px); font-weight: 700; color: #111; letter-spacing: -0.5px;">
                        {{ $title }}
                    </h2>
                @endif
                @if(!empty($subtitle))
                    <p class="featured-subtitle text-muted mb-0" style="font-size: 15px; max-width: 600px; margin: 0 auto;">{{ $subtitle }}</p>
                @endif
            </div>
        @endif

        <!-- Category Tabs + Products -->
        <div class="px-2 px-md-3">
            <div class="featured-cat-tabs-wrap">
                <div class="featured-cat-tabs" role="tablist">
                    @foreach ($categories as $index => $category)
                        <button type="button"
                            class="featured-cat-tab {{ $index === 0 ? 'is-active' : '' }}"
                            role="tab"
                            data-category-id="{{ $category->id }}"
                            data-category-url="{{ route('products.category', $category->slug) }}"
                            data-category-name="{{ $category->getTranslation('name') }}"
                            aria-selected="{{ $index === 0 ? 'true' : 'false' }}">
                            {{ $category->getTranslation('name') }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="featured-cat-panel">
                <div class="featured-cat-loader" id="{{ $loaderId }}">
                    <div class="featured-cat-spinner"></div>
                </div>
                <div class="featured-cat-grid" id="{{ $gridId }}">{!! \Cache::remember(home_category_grid_cache_key($activeCategory->id), 3600, function () use ($products, $activeCategory, $homepage) {
                    return view('frontend.' . $homepage . '.partials.category_products_grid', ['products' => $products, 'category' => $activeCategory])->render();
                }) !!}</div>
            </div>
        </div>
    </div>
</section>

@once
    <script>
        (function() {
            function initCatshopTilt(section) {
                if (window.matchMedia && (window.matchMedia('(hover: none)').matches || window.matchMedia('(prefers-reduced-motion: reduce)').matches)) return;
                var MAX_TILT = 7;
                section.querySelectorAll('.featured-cat-grid .fcp-card').forEach(function(card) {
                    if (card.dataset.tiltInit) return;
                    card.dataset.tiltInit = 'true';
                    var frame = null;
                    function apply(e) {
                        var rect = card.getBoundingClientRect();
                        var px = (e.clientX - rect.left) / rect.width;
                        var py = (e.clientY - rect.top) / rect.height;
                        var rotY = (px - 0.5) * 2 * MAX_TILT;
                        var rotX = (0.5 - py) * 2 * MAX_TILT;
                        card.style.transform = 'perspective(1100px) rotateX(' + rotX.toFixed(2) + 'deg) rotateY(' + rotY.toFixed(2) + 'deg) translateY(-6px) scale(1.02)';
                    }
                    card.addEventListener('mouseenter', function() { card.classList.add('is-tilting'); });
                    card.addEventListener('mousemove', function(e) {
                        if (frame) cancelAnimationFrame(frame);
                        frame = requestAnimationFrame(function() { apply(e); });
                    });
                    card.addEventListener('mouseleave', function() {
                        if (frame) cancelAnimationFrame(frame);
                        card.classList.remove('is-tilting');
                        card.style.transform = '';
                    });
                });
            }

            function initCatshopSection(section) {
                if (section.dataset.catshopInit) return;
                section.dataset.catshopInit = 'true';

                var tabs = section.querySelectorAll('.featured-cat-tab');
                var grid = section.querySelector('.featured-cat-grid');
                var loader = section.querySelector('.featured-cat-loader');
                var loadUrl = section.getAttribute('data-load-url');
                var token = section.getAttribute('data-token');

                // Per-section client cache: fetched tab HTML is kept in memory so
                // re-clicking a viewed category is instant, and hovering prefetches.
                var htmlCache = {};
                var inflight = {};

                if ('IntersectionObserver' in window) {
                    var observer = new IntersectionObserver(function(entries) {
                        entries.forEach(function(entry) {
                            entry.target.classList.toggle('animate-in', entry.isIntersecting);
                        });
                    }, { threshold: 0.15, rootMargin: '0px 0px -50px 0px' });
                    observer.observe(section);
                } else {
                    section.classList.add('animate-in');
                }

                function applyGrid(html) {
                    if (grid) grid.innerHTML = html;
                    if (typeof window.metroProductThumbSliderInit === 'function') {
                        window.metroProductThumbSliderInit();
                    }
                    initCatshopTilt(section);
                }

                // Always prefer the live, server-refreshed token (AIZ.extra.refreshToken()
                // keeps AIZ.data.csrf fresh, and the meta tag is the current rendered token).
                // The baked data-token is only a last-resort fallback. This prevents 419 / Page
                // Expired when the page is served stale from browser back-forward or CDN cache.
                function liveToken() {
                    return (window.AIZ && AIZ.data && AIZ.data.csrf)
                        || $('meta[name="csrf-token"]').attr('content')
                        || token;
                }

                function fetchCategory(cid) {
                    if (htmlCache[cid]) return $.Deferred().resolve(htmlCache[cid]).promise();
                    if (inflight[cid]) return inflight[cid];
                    inflight[cid] = $.post(loadUrl, { _token: liveToken(), category_id: cid })
                        .then(function(html) {
                            htmlCache[cid] = html;
                            delete inflight[cid];
                            return html;
                        }, function(err) {
                            delete inflight[cid];
                            return $.Deferred().reject(err).promise();
                        });
                    return inflight[cid];
                }

                // Seed the cache with the server-rendered first tab so returning to it is instant.
                var activeTab = section.querySelector('.featured-cat-tab.is-active');
                if (activeTab && grid) {
                    htmlCache[activeTab.dataset.categoryId] = grid.innerHTML;
                }

                tabs.forEach(function(tab) {
                    var cid = tab.dataset.categoryId;

                    // Prefetch on hover / touch so the first click feels instant.
                    var prefetch = function() { fetchCategory(cid); };
                    tab.addEventListener('mouseenter', prefetch);
                    tab.addEventListener('touchstart', prefetch, { passive: true });

                    tab.addEventListener('click', function() {
                        if (tab.classList.contains('is-active')) return;

                        tabs.forEach(function(t) {
                            t.classList.remove('is-active');
                            t.setAttribute('aria-selected', 'false');
                        });
                        tab.classList.add('is-active');
                        tab.setAttribute('aria-selected', 'true');

                        if (htmlCache[cid]) {
                            applyGrid(htmlCache[cid]); // instant, no network
                            return;
                        }

                        if (loader) loader.classList.add('is-visible');
                        if (grid) grid.classList.add('is-loading');
                        fetchCategory(cid)
                            .then(function(html) { applyGrid(html); })
                            .always(function() {
                                if (loader) loader.classList.remove('is-visible');
                                if (grid) grid.classList.remove('is-loading');
                            });
                    });
                });

                initCatshopTilt(section);
            }

            function initAllCatshop() {
                document.querySelectorAll('.catshop-section').forEach(initCatshopSection);
                if (typeof window.metroProductThumbSliderInit === 'function') {
                    window.metroProductThumbSliderInit();
                }
            }

            initAllCatshop();
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initAllCatshop);
            }
        })();
    </script>
    @include('frontend.' . get_setting('homepage_select') . '.partials.product_thumb_slider_init')
@endonce
