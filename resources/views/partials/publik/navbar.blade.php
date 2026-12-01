<header class="public-nav">
    <nav class="navbar navbar-expand-md">
        <div class="container">
            <a class="navbar-brand m-0" href="{{ route('beranda') }}"><x-logo /></a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuPublik" aria-controls="menuPublik" aria-expanded="false" aria-label="Buka menu">
                <i class="bi bi-list fs-3"></i>
            </button>
            <div class="collapse navbar-collapse" id="menuPublik">
                <ul class="navbar-nav ms-auto align-items-md-center gap-md-2">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('informasi') ? 'active' : '' }}" href="{{ route('informasi') }}">Informasi</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('lowongan*') ? 'active' : '' }}" href="{{ route('lowongan') }}">Lowongan</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}" href="{{ route('tentang') }}">Tentang</a></li>
                    <li class="nav-item ms-md-2 py-2 py-md-0">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Masuk</a>
                        @endauth
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
