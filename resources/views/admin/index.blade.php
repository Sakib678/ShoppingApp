<x-background-layout title="Inventory">
<section class="admin-panel">
    <aside class="admin-sidebar">
        <p class="eyebrow">REPLAY / ADMIN</p>
        <a aria-current="page" href="{{ route('admin.index') }}">Inventory</a>
        <a href="{{ route('product.create') }}">Add product</a>
        <a href="{{ route('home') }}">View storefront</a>
        <a href="{{ route('profile.edit') }}">Account settings</a>
    </aside>
    <div class="admin-main">
        <div class="section-head"><div><p class="eyebrow">CATALOGUE MANAGEMENT</p><h1>Dashboard</h1><p>Manage your Replay collection.</p></div><a class="replay-btn" href="{{ route('product.create') }}">+ Add product</a></div>
        <div class="admin-stats">
            @foreach($stats as $label => $count)
                <div><p>{{ $label }}</p><strong>{{ $count }}</strong></div>
            @endforeach
        </div>
        <div class="admin-inventory">
            <h2>Product inventory</h2>
            <form class="catalogue-search" method="GET" action="{{ route('admin.index') }}">
                <div><label for="admin-search">Search products</label><input id="admin-search" name="search" maxlength="100" value="{{ request('search') }}"></div>
                <div><label for="admin-category">Category</label><select id="admin-category" name="category"><option value="">All categories</option>@foreach(['Book','Music','Game'] as $category)<option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>@endforeach</select></div>
                <button class="replay-btn" type="submit">Apply</button>
            </form>
            @foreach($errors->all() as $error)<p role="alert">{{ $error }}</p>@endforeach
            <div class="admin-table-wrap" role="region" aria-label="Product inventory" tabindex="0"><table class="admin-table" role="table">
                <thead><tr role="row"><th scope="col">Product</th><th scope="col">Category</th><th scope="col">Price</th><th scope="col">Actions</th></tr></thead>
                <tbody role="rowgroup">
                @forelse($products as $product)
                    <tr role="row"><td role="cell"><div class="admin-product"><div class="admin-thumb"><x-product-image :product="$product"/></div><div><a href="{{ route('product.show', $product->id) }}"><strong>{{ $product->title }}</strong></a><small>{{ $product->name }}</small></div></div></td><td role="cell">{{ $product->productType->type ?? 'Uncategorised' }}</td><td role="cell">£{{ number_format($product->price, 2) }}</td><td role="cell"><div class="admin-actions"><a href="{{ route('product.edit', $product->id) }}" aria-label="Edit {{ $product->title }}">Edit</a><form method="POST" action="{{ route('product.destroy', $product->id) }}" onsubmit="return confirm('Delete this product? This cannot be undone.')">@csrf @method('DELETE')<button type="submit" aria-label="Delete {{ $product->title }}">Delete</button></form></div></td></tr>
                @empty<tr role="row"><td colspan="4">No matching products.</td></tr>@endforelse
                </tbody>
            </table></div>
            <div class="pagination">{{ $products->links() }}</div>
        </div>
    </div>
</section>
</x-background-layout>
