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

            @if (Auth::check())
                <button type="button" class="icon-btn bell-btn" aria-label="Notifikasi" title="Notifikasi">
                    <i class="fa-solid fa-bell"></i>
                    <span class="notif-dot"></span>
                </button>

                <div class="profile-dropdown-wrap" id="guestProfileDropdown">
                    <button type="button" class="profile-trigger-btn" id="guestProfileBtn" aria-expanded="false" aria-haspopup="true">
                        <img src="{{ Auth::user()->avatar ? asset(Auth::user()->avatar) : asset('adminassets/images/avatar/avatar-1.jpg') }}" alt="{{ Auth::user()->name }}" class="profile-avatar-img">
                        <span class="profile-name">{{ Auth::user()->name }}</span>
                    </button>
                    <div class="profile-menu" id="guestProfileMenu" role="menu">
                        <a href="{{ route('profile.index') }}" class="profile-menu-item" role="menuitem">
                            <i class="fa-solid fa-circle-user"></i>
                            <span>My Profile</span>
                        </a>
                        <a href="{{ route('profile.settings') }}" class="profile-menu-item" role="menuitem">
                            <i class="fa-solid fa-gear"></i>
                            <span>Settings</span>
                        </a>
                        @if (Auth::user()->canAccessAdmin())
                            <a href="{{ route('dashboard') }}" class="profile-menu-item" role="menuitem">
                                <i class="fa-solid fa-gauge-high"></i>
                                <span>Dashboard</span>
                            </a>
                        @endif
                        <div class="profile-menu-item profile-menu-meta">
                            <i class="fa-solid fa-life-ring"></i>
                            <span>{{ session('last_login') ?? '-' }}</span>
                        </div>
                        <div class="profile-menu-divider"></div>
                        <form action="{{ route('logout') }}" method="POST" class="profile-logout-form">
                            @csrf
                            <button type="submit" class="profile-menu-item profile-menu-logout" role="menuitem">
                                <i class="fa-solid fa-right-from-bracket"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="nav-auth">
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-sm">Register</a>
                </div>
            @endif

            <button class="icon-btn" aria-label="Keranjang"><i class="fa-solid fa-bag-shopping"></i><span class="cart-count" id="cartCount">0</span></button>
        </div>
    </div>
</header>
