@php $notifBaru = auth()->user()->jumlahNotifikasiBaru(); @endphp
<header class="topbar">
    <div class="topbar-left">
        <button type="button" class="icon-btn d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-label="Buka menu"><i class="bi bi-list"></i></button>
        <div class="crumb">
            <span>Mahasiswa</span><i class="bi bi-chevron-right"></i><b>@yield('judul', 'Dashboard')</b>
        </div>
    </div>
    <div class="topbar-right">
        <a href="{{ route('notifikasi.index') }}" class="icon-btn" aria-label="Notifikasi">
            <i class="bi bi-bell"></i>
            @if ($notifBaru > 0)<span class="dot badge rounded-pill text-bg-danger">{{ $notifBaru > 9 ? '9+' : $notifBaru }}</span>@endif
        </a>
        <div class="dropdown">
            <button type="button" class="btn user-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <x-avatar :user="auth()->user()" />
                <span class="name d-none d-sm-inline">{{ auth()->user()->name }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><span class="dropdown-item-text small text-body-secondary">{{ auth()->user()->email }}</span></li>
                <li><a href="{{ route('mahasiswa.profil') }}" class="dropdown-item"><i class="bi bi-person me-2"></i>Profil Saya</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-left me-2"></i>Keluar</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
