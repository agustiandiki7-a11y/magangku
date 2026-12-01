
@extends('layouts.publik')

@section('judul', 'Beranda')

@section('banner')
    <h1>Selamat Datang di MagangKu</h1>
    <p class="text-body-secondary">
        Sistem Informasi Pengajuan dan Pengelolaan Magang Mahasiswa.
        Temukan peluang magang dan kelola kegiatanmu dengan mudah.
    </p>
@endsection

@section('konten')

<section class="section">
    <div class="container">

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card h-100 p-4">
                    <i class="bi bi-search fs-3 text-primary mb-3"></i>
                    <h5 class="fw-bold">Cari Lowongan</h5>
                    <p class="text-body-secondary mb-3">
                        Temukan kesempatan magang berdasarkan bidang
                        dan lokasi yang sesuai.
                    </p>
                    <a href="{{ route('lowongan') }}"
                       class="btn btn-outline-primary mt-auto">
                        Jelajahi Lowongan
                    </a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 p-4">
                    <i class="bi bi-file-earmark-check fs-3 text-primary mb-3"></i>
                    <h5 class="fw-bold">Pengajuan Lamaran</h5>
                    <p class="text-body-secondary mb-3">
                        Ajukan lamaran magang dan lengkapi dokumen
                        persyaratan secara online.
                    </p>
                    <a href="{{ route('lowongan') }}"
                       class="btn btn-outline-primary mt-auto">
                        Mulai Melamar
                    </a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 p-4">
                    <i class="bi bi-journal-check fs-3 text-primary mb-3"></i>
                    <h5 class="fw-bold">Pengelolaan Magang</h5>
                    <p class="text-body-secondary mb-3">
                        Pantau kegiatan magang, isi logbook,
                        dan lihat hasil penilaian.
                    </p>
                    <a href="{{ route('login') }}"
                       class="btn btn-outline-primary mt-auto">
                        Masuk ke Sistem
                    </a>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="fw-bold mb-1">Lowongan Magang Terbaru</h2>
                <p class="text-body-secondary mb-0">
                    Beberapa peluang magang yang tersedia.
                </p>
            </div>

            <a href="{{ route('lowongan') }}" class="text-decoration-none">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        @if ($lowongan->isEmpty())
            <div class="card empty">
                <i class="bi bi-briefcase"></i>
                Belum ada lowongan magang yang tersedia.
            </div>
        @else
            <div class="row g-3 mb-5">
                @foreach ($lowongan as $l)
                    <div class="col-12 col-md-6 col-lg-4">
                        <x-kartu-lowongan
                            :lowongan="$l"
                            :lengkap="true"
                            :badge="true"
                        >
                            <a href="{{ route('lowongan.detail', $l) }}"
                               class="btn btn-outline-secondary btn-sm">
                                Lihat Detail
                            </a>
                        </x-kartu-lowongan>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="fw-bold mb-1">Informasi Terbaru</h2>
                <p class="text-body-secondary mb-0">
                    Pengumuman dan panduan seputar program magang.
                </p>
            </div>

            <a href="{{ route('informasi') }}" class="text-decoration-none">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="card p-3">
            @forelse ($informasi as $info)
                <div class="py-2">
                    <h5 class="fw-bold mb-1">{{ $info->judul }}</h5>
                    <small class="text-body-secondary">
                        {{ $info->created_at?->format('d F Y') }}
                    </small>
                </div>

                @if (!$loop->last)
                    <hr>
                @endif
            @empty
                <div class="text-center py-4">
                    Belum ada informasi terbaru.
                </div>
            @endforelse
        </div>

    </div>
</section>

@endsection
