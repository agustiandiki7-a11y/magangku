{{--
    Kartu lowongan. Pakai:
        <x-kartu-lowongan :lowongan="$l" :lengkap="true" :badge="true">
            <a href="..." class="btn btn-outline btn-sm">Lihat Detail</a>
        </x-kartu-lowongan>
    lengkap = tampilkan kuota dan batas daftar; badge = tampilkan badge "Dibuka".
--}}
@props(['lowongan', 'lengkap' => false, 'badge' => false])
<div class="card job-card {{ $lowongan->foto_url ? 'has-photo' : '' }}">
    @if ($lowongan->foto_url)
        <img src="{{ $lowongan->foto_url }}" alt="Foto {{ $lowongan->judul }}" class="photo" loading="lazy">
    @endif
    <div class="job @if ($lowongan->foto_url) mt-1 @endif">
        <div class="logo-box">{{ $lowongan->perusahaan->inisial }}</div>
        <div class="job-info">
            <h3>{{ $lowongan->judul }}</h3>
            <div class="muted small">{{ $lowongan->perusahaan->nama }}</div>
        </div>
        @if ($badge)<x-badge-status status="buka" />@endif
    </div>
    <div class="job-meta">
        <span><i class="bi bi-geo-alt"></i> {{ $lowongan->lokasi }}</span>
        <span><i class="bi bi-calendar3"></i> {{ $lowongan->durasi_bulan }} bulan</span>
        @if ($lengkap)<span><i class="bi bi-people"></i> Kuota {{ $lowongan->kuota }}</span>@endif
    </div>
    @if ($lengkap)
        <div class="muted small">Batas daftar: {{ $lowongan->batas_daftar->translatedFormat('d F Y') }}</div>
    @endif
    {{ $slot }}
</div>
