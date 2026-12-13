<header class="topbar">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-light border mobile-menu" id="menuToggle" aria-label="Buka menu"><i class="bi bi-list fs-5"></i></button>
        <div>
            <div class="fw-bold">@yield('title')</div>
            <small class="text-secondary">@yield('subtitle')</small>
        </div>
    </div>
    <div class="search-box"><i class="bi bi-search"></i><input type="search" placeholder="Cari sesuatu..."></div>
    <div class="d-flex align-items-center gap-3">
        @if (Auth::check())
            <button type="button" class="btn btn-light border-0 bg-transparent position-relative p-1" aria-label="Notifikasi" title="Notifikasi">
                <i class="bi bi-bell-fill fs-5 text-dark"></i>
                <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
            </button>

            <div class="dropdown">
                <button class="btn btn-link text-decoration-none d-flex align-items-center gap-2 p-1 text-dark dropdown-toggle profile-trigger" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="{{ Auth::user()->avatar ? asset(Auth::user()->avatar) : asset('adminassets/images/avatar/avatar-1.jpg') }}" alt="{{ Auth::user()->name }}" width="34" height="34" class="rounded-circle object-fit-cover border">
                    <span class="fw-semibold small d-none d-sm-inline">{{ Auth::user()->name }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3 py-2 mt-2" style="min-width: 240px;">
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2 py-2 px-3" href="{{ route('profile.index') }}">
                            <i class="bi bi-person-circle text-secondary fs-6"></i>
                            <span>My Profile</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2 py-2 px-3" href="{{ route('profile.settings') }}">
                            <i class="bi bi-gear-fill text-secondary fs-6"></i>
                            <span>Settings</span>
                        </a>
                    </li>
                    <li>
                        <span class="dropdown-item-text d-flex align-items-center gap-2 py-2 px-3 text-secondary small">
                            <i class="bi bi-life-preserver text-secondary fs-6"></i>
                            <span class="text-truncate">{{ session('last_login') ?? '-' }}</span>
                        </span>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="dropdown-item d-flex align-items-center gap-2 py-2 px-3 text-danger fw-medium">
                                <i class="bi bi-box-arrow-right fs-6"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        @else
            <a class="btn btn-primary px-3" href="{{ route('login') }}">Login</a>
        @endif
    </div>
</header>
