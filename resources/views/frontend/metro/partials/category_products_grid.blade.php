@if (count($products) > 0)
    @foreach ($products as $product)
        <div class="fcp-grid__item">
            @include('frontend.' . get_setting('homepage_select') . '.partials.featured_category_product_card', ['product' => $product])
        </div>
    @endforeach
@else
    <div class="catshop-empty">
        <i class="las la-box-open"></i>
        <p>{{ translate('No products found in this category yet.') }}</p>
        <a href="{{ route('products.category', $category->slug) }}" class="catshop-empty__link">
            {{ translate('Browse Category') }}
            <i class="las la-arrow-right"></i>
        </a>
    </div>
@endif
