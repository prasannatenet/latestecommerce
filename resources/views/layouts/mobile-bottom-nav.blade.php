<nav class="mobile-bottom-nav" aria-label="Bottom navigation">
    <a href="/" class="nav-item {{ request()->is('/') ? 'is-active' : '' }}" aria-label="Home">
        <span class="nav-icon material-symbols-outlined">home</span>
        <span class="nav-label">Home</span>
    </a>

    <button type="button" class="nav-item mobile-nav-search-trigger {{ request()->routeIs('search') ? 'is-active' : '' }}" aria-label="Open search" aria-expanded="false" aria-controls="mobile-search-panel">
        <span class="nav-icon material-symbols-outlined">search</span>
        <span class="nav-label">Search</span>
    </button>

    @php
    @endphp

    <button type="button" class="nav-item nav-item--center mobile-nav-cart-trigger {{ request()->routeIs('cart.index') || request()->is('cart/*') ? 'is-active' : '' }}" aria-label="Open shopping bag" aria-controls="cart-drawer" aria-expanded="false">
        <span class="nav-icon material-symbols-outlined">shopping_bag</span>
        <span class="nav-label">Bag</span>
    </button>

    <button type="button" class="nav-item mobile-nav-wishlist-trigger {{ request()->routeIs('wishlist.index', 'account.wishlist') ? 'is-active' : '' }}" aria-label="Open wishlist" aria-controls="wishlist-drawer" aria-expanded="false">
        <span class="nav-icon material-symbols-outlined">favorite</span>
        <span class="nav-label">Wishlist</span>
    </button>

    @auth
    <button type="button" class="nav-item mobile-nav-account-trigger {{ request()->routeIs('account.*') ? 'is-active' : '' }}" aria-label="Open account menu" aria-controls="mobile-account-menu" aria-expanded="false">
        <span class="nav-icon material-symbols-outlined">person</span>
        <span class="nav-label">Account</span>
    </button>
    @else
    <a href="{{ route('login') }}" class="nav-item {{ request()->routeIs('login', 'register') ? 'is-active' : '' }}" aria-label="Sign in">
        <span class="nav-icon material-symbols-outlined">person</span>
        <span class="nav-label">Account</span>
    </a>
    @endauth
</nav>

<div class="mobile-search-panel" id="mobile-search-panel" aria-hidden="true" inert>
    <form class="search" role="search" action="{{ route('search') }}" method="GET" autocomplete="off">
        <input type="search" name="q" placeholder="What are you looking for?" aria-label="Search products"
            aria-autocomplete="list" aria-expanded="false" aria-controls="mobile-search-suggestions"
            data-category-names='@json(($searchCategoryNames ?? collect())->all())'
            data-suggestions-url="{{ route('search.suggestions') }}">
        <div class="search-suggestions" id="mobile-search-suggestions" role="listbox" aria-label="Search suggestions" hidden></div>
        <button type="submit" aria-label="Search"><span class="material-symbols-outlined" aria-hidden="true">search</span></button>
    </form>
</div>

@auth
<div class="mobile-account-menu" id="mobile-account-menu" aria-hidden="true" inert>
    <a href="{{ route('account.index') }}">My account</a>
    <a href="{{ route('account.orders') }}">My orders</a>
    <a href="{{ route('account.addresses') }}">My addresses</a>
    <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit">Sign out</button></form>
</div>
@endauth
