
<aside class="sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebarMenu" aria-label="Menu utama">

    <div class="offcanvas-header d-lg-none">
        <x-logo :terang="true" />
        <button
            type="button"
            class="btn-close btn-close-white"
            data-bs-dismiss="offcanvas"
            data-bs-target="#sidebarMenu"
            aria-label="Tutup">
        </button>
    </div>

    <div class="offcanvas-body">

        <div class="brand d-none d-lg-block">
            <x-logo :terang="true" />
        </div>

        <div class="role-tag">Mahasiswa</div>

        <nav class="nav flex-column gap-1">

            {{-- Dashboard --}}
            <a href="{{ route('mahasiswa.dashboard') }}"
                class="nav-link {{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door-fill"></i>
                Dashboard
            </a>

            <div class="nav-label">Magang</div>

            {{-- Cari Lowongan --}}
            <a href="{{ route('mahasiswa.lowongan') }}"
                class="nav-link {{ request()->routeIs('mahasiswa.lowongan*') || request()->routeIs('mahasiswa.ajukan*') ? 'active' : '' }}">
                <i class="bi bi-search"></i>
                Cari Lowongan
            </a>

            {{-- Lamaran Saya --}}
            <a href="{{ route('mahasiswa.lamaran') }}"
                class="nav-link {{ request()->routeIs('mahasiswa.lamaran*') ? 'active' : '' }}">
                <i class="bi bi-send"></i>
                Lamaran Saya
            </a>

            {{-- Riwayat --}}
            <a href="{{ route('mahasiswa.riwayat') }}"
                class="nav-link {{ request()->routeIs('mahasiswa.riwayat') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i>
                Riwayat
            </a>

            {{-- Logbook --}}
            <a href="{{ route('mahasiswa.logbook') }}"
                class="nav-link {{ request()->routeIs('mahasiswa.logbook*') ? 'active' : '' }}">
                <i class="bi bi-journal-bookmark"></i>
                Logbook
            </a>

            {{-- Penilaian --}}
            <a href="{{ route('mahasiswa.penilaian') }}"
                class="nav-link {{ request()->routeIs('mahasiswa.penilaian') ? 'active' : '' }}">
                <i class="bi bi-star"></i>
                Penilaian
            </a>

            <div class="nav-label">Akun</div>

            {{-- Profil --}}
            <a href="{{ route('mahasiswa.profil') }}"
                class="nav-link {{ request()->routeIs('mahasiswa.profil*') ? 'active' : '' }}">
                <i class="bi bi-person"></i>
                Profil Saya
            </a>

            <div class="nav-sep"></div>

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link">
                    <i class="bi bi-box-arrow-left"></i>
                    Logout
                </button>
            </form>

        </nav>

        <div class="foot">
            <b>MagangKu</b>
            <i>Mulai langkah kariermu bersama kami.</i>
        </div>

    </div>
</aside>
