<div class="topbar"><div class="container"><span><i class="fa-solid fa-truck-fast"></i> Gratis ongkir untuk pesanan tertentu</span><span>Temukan bahan favoritmu di Joymaker</span></div></div>
<header>
    <div class="container nav-wrap">
        <a href="{{ route('home') }}" class="logo">
            <img src="{{ asset('guestassets/images/joymaker.png') }}" style="height: 45px; width: 90px;" alt="Joymaker">
        </a>
        <button class="icon-btn menu-toggle" id="menuToggle" aria-label="Buka menu"><i class="fa-solid fa-bars"></i></button>
        <ul class="nav-links" id="navLinks">
            <li><a href="{{ route('home') }}#home">Home</a></li>
            <li><a href="{{ route('home') }}#categories">Kategori</a></li>
            <li><a href="{{ route('home') }}#products">Produk</a></li>
            <li><a href="{{ route('home') }}#deal">Promo</a></li>
            <li><a href="{{ route('home') }}#contact">Kontak</a></li>
        </ul>
        <div class="nav-actions">
            <a class="icon-btn" aria-label="Cari" href="{{ route('home') }}#products"><i class="fa-solid fa-magnifying-glass"></i></a>
            <div class="nav-auth">
                @auth
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                @else
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-sm">Register</a>
                @endauth
            </div>
            <button class="icon-btn" aria-label="Keranjang"><i class="fa-solid fa-bag-shopping"></i><span class="cart-count" id="cartCount">0</span></button>
        </div>
    </div>
</header>
