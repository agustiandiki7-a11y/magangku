
@extends('layouts.mahasiswa')

@section('judul', 'Dashboard')

@section('konten')
<div class="welcome">
    <h1>Selamat datang kembali,<br>{{ auth()->user()->name }}! 👋</h1>
    <p>Pantau perjalanan magangmu dan kelola aktivitasmu di sini.</p>
    <div class="line"></div>
</div>

@unless ($mahasiswa->profilLengkap())
    <div class="alert alert-warning">
        <i class="bi bi-person-exclamation"></i>
        <span>
            Profil kamu belum lengkap.
            <a href="{{ route('mahasiswa.profil') }}">Lengkapi sekarang</a>
            agar bisa melamar magang.
        </span>
    </div>
@endunless

{{-- Statistik --}}
<div class="row g-3 mb-3 row-cols-1 row-cols-sm-2 row-cols-lg-3">
    <div class="col">
        <a href="{{ route('mahasiswa.lamaran') }}" class="card stat h-100" style="color:inherit;text-decoration:none">
            <div class="stat-icon"><i class="bi bi-briefcase-fill"></i></div>
            <div>
                <div class="stat-num">{{ str_pad($jumlahLamaran, 2, '0', STR_PAD_LEFT) }}</div>
                <div class="stat-label">Lamaran Saya</div>
            </div>
        </a>
    </div>

    <div class="col">
        <a href="{{ route('mahasiswa.logbook') }}" class="card stat h-100" style="color:inherit;text-decoration:none">
            <div class="stat-icon"><i class="bi bi-journal-bookmark-fill"></i></div>
            <div>
                <div class="stat-num">{{ str_pad($jumlahLogbook, 2, '0', STR_PAD_LEFT) }}</div>
                <div class="stat-label">Logbook Terkirim</div>
            </div>
        </a>
    </div>

    <div class="col">
        <a href="{{ route('mahasiswa.penilaian') }}" class="card stat h-100" style="color:inherit;text-decoration:none">
            <div class="stat-icon warn"><i class="bi bi-star-fill"></i></div>
            <div>
                <div class="stat-num">{{ $jumlahPenilaian }}</div>
                <div class="stat-label">Penilaian Diterima</div>
            </div>
        </a>
    </div>
</div>

{{-- Informasi dan aktivitas --}}
<div class="row g-3 mb-3">

    {{-- Tempat Magang --}}
    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-head">
                <h2><i class="bi bi-building"></i> Informasi Tempat Magang</h2>

                @if ($penempatan)
                    <x-badge-status :status="$penempatan->status === 'aktif' ? 'aktif' : 'selesai'" />
                @endif
            </div>

            @if ($penempatan)
                @php
                    $lowongan = $penempatan->lamaran->lowongan;
                @endphp

                <div class="job mb-3">
                    <div class="logo-box lg">{{ $lowongan->perusahaan->inisial }}</div>
                    <div class="job-info">
                        <h3 class="mb-0">{{ $lowongan->perusahaan->nama }}</h3>
                        <div class="text-body-secondary">{{ $lowongan->judul }}</div>
                    </div>
                </div>

                <dl class="kv">
                    <dt><i class="bi bi-person"></i> Pembimbing</dt>
                    <dd>
                        {{ $penempatan->mentor->user->name }}
                        <span class="text-body-secondary small">
                            ({{ $penempatan->mentor->jabatan }})
                        </span>
                    </dd>

                    <dt><i class="bi bi-calendar3"></i> Periode</dt>
                    <dd>
                        {{ $penempatan->tanggal_mulai->translatedFormat('d M Y') }}
                        –
                        {{ $penempatan->tanggal_selesai->translatedFormat('d M Y') }}
                    </dd>

                    <dt><i class="bi bi-geo-alt"></i> Lokasi</dt>
                    <dd>{{ $lowongan->lokasi }}</dd>
                </dl>

                {{-- Progres Magang --}}
                @php
                    $totalHari = max(
                        $penempatan->tanggal_mulai->diffInDays($penempatan->tanggal_selesai),
                        1
                    );

                    $hariJalan = $penempatan->status === 'selesai'
                        ? $totalHari
                        : min(
                            max($penempatan->tanggal_mulai->diffInDays(now(), false), 0),
                            $totalHari
                        );

                    $persen = (int) round($hariJalan / $totalHari * 100);
                @endphp

                <div class="mt-3">
                    <div class="progress-meta">
                        <span>Progres magang</span>
                        <b>{{ $persen }}%</b>
                    </div>

                    <div class="progress"
                        role="progressbar"
                        aria-label="Progres magang"
                        aria-valuenow="{{ $persen }}"
                        aria-valuemin="0"
                        aria-valuemax="100">
                        <div class="progress-bar" style="width: {{ $persen }}%"></div>
                    </div>
                </div>
            @else
                <div class="empty">
                    <i class="bi bi-building"></i>
                    Kamu belum memiliki tempat magang.<br>
                    <a href="{{ route('mahasiswa.lowongan') }}">Cari lowongan sekarang</a>
                </div>
            @endif
        </div>
    </div>

    {{-- Aktivitas Terbaru --}}
    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-head">
                <h2><i class="bi bi-lightning-charge-fill"></i> Aktivitas Terbaru</h2>
                <a href="{{ route('notifikasi.index') }}" class="small">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <ul class="timeline">
                @forelse ($aktivitas as $a)
                    <li>
                        <span class="tl-icon"><i class="bi bi-bell"></i></span>

                        <div class="tl-body">
                            <b>{{ $a->judul }}</b>
                            <span class="text-body-secondary small">
                                {{ \Illuminate\Support\Str::limit($a->pesan, 70) }}
                            </span>
                        </div>

                        <span class="tl-time">{{ $a->created_at->diffForHumans() }}</span>
                    </li>
                @empty
                    <li class="empty">Belum ada aktivitas.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

{{-- Lowongan dan akses cepat --}}
<div class="row g-3">

    {{-- Lowongan Terbaru --}}
    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-head">
                <h2><i class="bi bi-megaphone-fill"></i> Lowongan Magang Terbaru</h2>
                <a href="{{ route('mahasiswa.lowongan') }}" class="small">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            @forelse ($lowonganBaru as $l)
                <div class="job">
                    <div class="logo-box">{{ $l->perusahaan->inisial }}</div>

                    <div class="job-info">
                        <h3>{{ $l->judul }}</h3>

                        <div class="text-body-secondary small">
                            {{ $l->perusahaan->nama }}
                        </div>

                        <div class="job-meta">
                            <span>
                                <i class="bi bi-geo-alt"></i>
                                {{ $l->lokasi }}
                            </span>

                            <span>
                                <i class="bi bi-briefcase"></i>
                                Magang · {{ $l->durasi_bulan }} Bulan
                            </span>
                        </div>

                        <a href="{{ route('mahasiswa.lowongan.show', $l) }}"
                            class="btn btn-primary btn-sm mt-2">
                            Lamar Sekarang
                        </a>
                    </div>
                </div>
            @empty
                <div class="empty">
                    <i class="bi bi-briefcase"></i>
                    Tidak ada lowongan baru.
                </div>
            @endforelse
        </div>
    </div>

    {{-- Akses Cepat --}}
    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-head">
                <h2><i class="bi bi-grid-fill"></i> Akses Cepat</h2>
            </div>

            <div class="quick">
                <a href="{{ route('mahasiswa.lowongan') }}">
                    <i class="bi bi-search"></i>
                    Cari Lowongan
                </a>

                <a href="{{ route('mahasiswa.lamaran') }}">
                    <i class="bi bi-file-earmark-text"></i>
                    Lamaran Saya
                </a>

                <a href="{{ route('mahasiswa.logbook') }}">
                    <i class="bi bi-journal-bookmark"></i>
                    Logbook
                </a>

                <a href="{{ route('mahasiswa.profil') }}">
                    <i class="bi bi-person-fill"></i>
                    Profil Saya
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
