@extends('layouts.mahasiswa')

@section('judul', 'Ajukan Lamaran')

@section('konten')
<div class="page-head">
    <div>
        <a href="{{ route('mahasiswa.lowongan.show', $lowongan) }}" class="small"><i class="bi bi-arrow-left"></i> Kembali ke detail lowongan</a>
        <h1 class="mt-2">Ajukan Lamaran</h1>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-7"><form method="POST" action="{{ route('mahasiswa.ajukan.store', $lowongan) }}" enctype="multipart/form-data" class="card h-100">
        @csrf

        <div class="mb-3">
            <label class="form-label" for="motivasi">Motivasi melamar</label>
            <textarea id="motivasi" name="motivasi" class="form-control @error('motivasi') is-invalid @enderror" style="min-height:140px" required>{{ old('motivasi') }}</textarea>
            <div class="form-text">Ceritakan mengapa kamu tertarik pada posisi ini (minimal 30 karakter).</div>
        </div>

        <div class="mb-3">
            <label class="form-label" for="cv">CV <span class="text-body-secondary">(PDF, maks. 2 MB)</span></label>
            <input id="cv" type="file" name="cv" accept="application/pdf" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="transkrip">Transkrip nilai <span class="text-body-secondary">(PDF, maks. 2 MB)</span></label>
            <input id="transkrip" type="file" name="transkrip" accept="application/pdf" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="surat_pengantar">Surat pengantar kampus <span class="text-body-secondary">(opsional, PDF, maks. 2 MB)</span></label>
            <input id="surat_pengantar" type="file" name="surat_pengantar" accept="application/pdf" class="form-control">
        </div>

        <button class="btn btn-primary" type="submit"><i class="bi bi-send"></i> Kirim Lamaran</button>
    </form></div>

    <div class="col-12 col-lg-5"><aside>
        <div class="card">
            <h3>Lowongan</h3>
            <div class="job mb-2">
                <div class="logo-box">{{ $lowongan->perusahaan->inisial }}</div>
                <div class="job-info"><b>{{ $lowongan->judul }}</b><div class="text-body-secondary small">{{ $lowongan->perusahaan->nama }}</div></div>
            </div>
            <dl class="kv">
                <dt>Lokasi</dt><dd>{{ $lowongan->lokasi }}</dd>
                <dt>Durasi</dt><dd>{{ $lowongan->durasi_bulan }} bulan</dd>
                <dt>Batas daftar</dt><dd>{{ $lowongan->batas_daftar->translatedFormat('d F Y') }}</dd>
            </dl>
        </div>
        <div class="card mt-3">
            <h3>Data Pelamar</h3>
            <dl class="kv">
                <dt>Nama</dt><dd>{{ auth()->user()->name }}</dd>
                <dt>NIM</dt><dd>{{ $mahasiswa->nim }}</dd>
                <dt>Kampus</dt><dd>{{ $mahasiswa->kampus }}</dd>
                <dt>Jurusan</dt><dd>{{ $mahasiswa->jurusan }}</dd>
            </dl>
            <a href="{{ route('mahasiswa.profil') }}" class="small">Ubah profil</a>
        </div>
    </aside></div>
</div>
@endsection
