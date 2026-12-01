@extends('layouts.mahasiswa')

@section('judul', 'Cari Lowongan')

@section('konten')
<div class="page-head">
    <div>
        <h1>Lowongan Magang</h1>
        <p>Temukan peluang magang terbaik untuk masa depanmu.</p>
    </div>
</div>

<form method="GET" action="{{ route('mahasiswa.lowongan') }}" class="filter-bar">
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

@if ($daftar->isEmpty())
    <div class="card empty"><i class="bi bi-search"></i>Tidak ada lowongan yang cocok.</div>
@else
    <div class="row g-3">
        @foreach ($daftar as $l)
            <div class="col-12 col-md-6 col-lg-4"><x-kartu-lowongan :lowongan="$l" :lengkap="true">
                <div class="d-flex gap-2">
                    <a href="{{ route('mahasiswa.lowongan.show', $l) }}" class="btn btn-outline-secondary btn-sm">Detail</a>
                    @if (in_array($l->id, $sudahDilamar))
                        <span class="badge badge rounded-pill badge-status bg-primary-subtle text-primary-emphasis" style="align-self:center">Sudah dilamar</span>
                    @else
                        <a href="{{ route('mahasiswa.ajukan', $l) }}" class="btn btn-primary btn-sm">Lamar</a>
                    @endif
                </div>
            </x-kartu-lowongan></div>
        @endforeach
    </div>
    <x-pagination :paginator="$daftar" />
@endif
@endsection
