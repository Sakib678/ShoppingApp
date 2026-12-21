@props(['product'])
<article class="product-card">
    <a class="cover" href="{{ route('product.show', $product->id) }}" aria-label="View {{ $product->title }}">
        <x-product-image :product="$product"/>
    </a>
    <div class="card-body">
        <p class="eyebrow">{{ $product->productType->type ?? 'Title' }}</p>
        <h3><a href="{{ route('product.show', $product->id) }}">{{ $product->title }}</a></h3>
        <p>{{ $product->name }}</p>
        <div class="card-bottom">
            <strong>£{{ number_format($product->price, 2) }}</strong>
            <a href="{{ route('product.show', $product->id) }}" aria-label="View title {{ $product->title }}">View title <x-arrow-up-right/></a>
        </div>
        @can('edit-product')
            <a class="edit-link" href="{{ route('product.edit', $product->id) }}">Edit product</a>
        @endcan
    </div>
</article>
