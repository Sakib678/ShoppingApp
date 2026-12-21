<x-background-layout>
    @php($showHero = !request()->filled('search') && !request()->filled('filter') && $products->currentPage() === 1)
    @if($showHero)
        <section class="hero">
            <div>
                <p class="eyebrow">THE CULTURE COLLECTION / 01</p>
                <h1>Good things<br>on <em>repeat.</em></h1>
                <p>Find your next favourite story, record or world. A curated collection for the endlessly curious.</p>
                <a class="replay-btn" href="#collection">Explore the collection &darr;</a>
            </div>
            <div class="hero-art" aria-hidden="true">
                <div class="orbit"></div>
                <div class="hero-disc"></div>
                <span>PLAY<br>IT<br>AGAIN.</span>
            </div>
        </section>
        <div class="category-grid">
            @foreach(['book' => 'Books', 'music' => 'Music', 'game' => 'Games'] as $key => $label)
                <a href="{{ route('home', ['filter' => $key]) }}">
                    <span class="eyebrow">EXPLORE / 0{{ $loop->iteration }}</span>
                    <strong>{{ $label }} <x-arrow-up-right/></strong>
                </a>
            @endforeach
        </div>
    @endif

    <section id="collection" class="collection">
        <div class="section-head">
            <div>
                <p class="eyebrow">THE CATALOGUE</p>
                @if($showHero)
                    <h2>Find your next favourite.</h2>
                @else
                    <h1>Browse the collection</h1>
                @endif
            </div>
            <p>{{ $products->total() }} {{ Str::plural('title', $products->total()) }}</p>
        </div>
        <form class="catalogue-search" method="GET" action="{{ route('home') }}">
            <div>
                <label for="search">Search titles or creators</label>
                <input id="search" name="search" maxlength="100" value="{{ request('search') }}" placeholder="Search the collection">
            </div>
            <div>
                <label for="filter">Category / sort</label>
                <select name="filter" id="filter">
                    @foreach(['' => 'All titles', 'book' => 'Books', 'music' => 'Music', 'game' => 'Games', 'price_asc' => 'Price: low to high', 'price_desc' => 'Price: high to low'] as $key => $label)
                        <option value="{{ $key }}" @selected(request('filter', '') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="replay-btn">Apply</button>
        </form>
        @foreach($errors->all() as $error)
            <p role="alert">{{ $error }}</p>
        @endforeach
        <div class="product-grid">
            @forelse($products as $product)
                <x-product-card :product="$product"/>
            @empty
                <p>No matching titles. <a href="{{ route('home') }}">Browse all titles.</a></p>
            @endforelse
        </div>
        <div class="pagination">{{ $products->links() }}</div>
    </section>
</x-background-layout>
