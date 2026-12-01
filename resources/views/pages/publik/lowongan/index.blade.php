@extends('layouts.publik')

@section('judul', 'Lowongan')

@section('banner')
    <h1>Lowongan Magang</h1>
    <p class="text-body-secondary">Temukan peluang magang terbaik untuk masa depanmu.</p>

    <form method="GET" action="{{ route('lowongan') }}" class="filter-bar mb-0">
        <input type="search" name="q" class="form-control flex-grow-1" placeholder="Cari posisi atau perusahaan..." value="{{ request('q') }}">
        <select name="bidang" class="form-select">
            <option value="">Semua Bidang</option>
            @foreach ($daftarBidang as $b)
                <option value="{{ $b }}" @selected(request('bidang') === $b)>{{ $b }}</option>
            @endforeach
        </select>
        <select name="lokasi" class="form-select">
            <option value="">Semua Lokasi</option>
            @foreach ($daftarLokasi as $l)
                <option value="{{ $l }}" @selected(request('lokasi') === $l)>{{ $l }}</option>
            @endforeach
        </select>
        <button class="btn btn-primary" type="submit">Cari</button>
    </form>
@endsection

@section('konten')
<section class="section">
    <div class="container">
        @if ($daftar->isEmpty())
            <div class="card empty"><i class="bi bi-search"></i>Tidak ada lowongan yang cocok dengan pencarianmu.</div>
        @else
            <div class="row g-3">
                @foreach ($daftar as $l)
                    <div class="col-12 col-md-6 col-lg-4"><x-kartu-lowongan :lowongan="$l" :lengkap="true" :badge="true">
                        <a href="{{ route('lowongan.detail', $l) }}" class="btn btn-outline-secondary btn-sm">Lihat Detail</a>
                    </x-kartu-lowongan></div>
                @endforeach
            </div>
            <x-pagination :paginator="$daftar" />
        @endif
    </div>
</section>
@endsection
