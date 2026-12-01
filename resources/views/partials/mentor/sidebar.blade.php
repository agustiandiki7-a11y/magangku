@php
    $penempatanIdMentor = auth()->user()->mentor->penempatan()->pluck('id');
    $logbookMenungguMenu = \App\Models\Logbook::whereIn('penempatan_id', $penempatanIdMentor)->where('status', 'menunggu')->count();
@endphp
<aside class="sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebarMenu" aria-label="Menu utama">
    <div class="offcanvas-header d-lg-none">
        <x-logo :terang="true" />
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body">
    <div class="brand d-none d-lg-block"><x-logo :terang="true" /></div>
    <div class="role-tag">Panel Mentor</div>

    <nav class="nav flex-column gap-1">
        <a href="{{ route('mentor.dashboard') }}" class="nav-link {{ request()->routeIs('mentor.dashboard') ? 'active' : '' }}"><i class="bi bi-house-door-fill"></i> Dashboard</a>
        <a href="{{ route('mentor.mahasiswa') }}" class="nav-link {{ request()->routeIs('mentor.mahasiswa*') ? 'active' : '' }}"><i class="bi bi-people"></i> Mahasiswa</a>
        <a href="{{ route('mentor.logbook') }}" class="nav-link {{ request()->routeIs('mentor.logbook*') ? 'active' : '' }}">
            <i class="bi bi-journal-check"></i> Logbook
            @if ($logbookMenungguMenu > 0)<span class="badge rounded-pill text-bg-danger count">{{ $logbookMenungguMenu }}</span>@endif
        </a>
        <a href="{{ route('mentor.penilaian') }}" class="nav-link {{ request()->routeIs('mentor.penilaian*') ? 'active' : '' }}"><i class="bi bi-star"></i> Penilaian</a>

        <div class="nav-sep"></div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link"><i class="bi bi-box-arrow-left"></i> Keluar</button>
        </form>
    </nav>

    <div class="foot"><b>MagangKu</b>Membimbing mahasiswa dengan lebih mudah.</div>
    </div>
</aside>
