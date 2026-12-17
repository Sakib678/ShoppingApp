<header class="replay-header"><nav class="shell nav" aria-label="Main navigation">
<a class="wordmark" href="{{ route('home') }}">REPLAY<span>.</span></a>
<div class="nav-links"><a href="{{ route('home') }}">Discover</a><a href="{{ route('home',['filter'=>'book']) }}">Books</a><a href="{{ route('home',['filter'=>'music']) }}">Music</a><a href="{{ route('home',['filter'=>'game']) }}">Games</a></div>
<div class="nav-links">@can('create-product')<a href="{{ route('product.create') }}">Add product</a><a href="{{ route('admin.index') }}">Manage</a>@endcan
@auth<a href="{{ route('profile.edit') }}">Account</a><form method="POST" action="{{ route('logout') }}">@csrf<button>Log out</button></form>
@else<a href="{{ route('login') }}">Log in</a><a class="nav-cta" href="{{ route('register') }}">Join</a>@endauth</div></nav></header>