
@extends('layouts.publik')

@section('judul', 'Informasi')

@section('banner')
    <h1>Informasi</h1>
    <p class="text-body-secondary mb-0">
        Pengumuman dan panduan seputar program magang.
    </p>
@endsection

@section('konten')
<section class="section">
    <div class="container">

        <div class="card">
            @forelse ($daftar as $i)
                <div class="info-item">

                    <h3 class="mb-1">
                        {{ $i->judul }}
                    </h3>

                    <div class="text-body-secondary small mb-3">
                        <i class="bi bi-calendar3 me-1"></i>
                        {{ $i->created_at?->translatedFormat('d F Y') ?? '-' }}
                    </div>

                    <p class="mb-0 prewrap">
                        {{ $i->isi }}
                    </p>

                </div>
            @empty
                <div class="empty">
                    <i class="bi bi-megaphone"></i>
                    Belum ada informasi yang tersedia.
                </div>
            @endforelse
        </div>

        @if ($daftar->hasPages())
            <x-pagination :paginator="$daftar" />
        @endif

    </div>
</section>
@endsection
