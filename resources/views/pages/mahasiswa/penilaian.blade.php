@extends('layouts.mahasiswa')

@section('judul', 'Penilaian')

@section('konten')
<div class="page-head">
    <div>
        <h1>Penilaian Magang</h1>
        <p>Hasil penilaian dari mentor pembimbing.</p>
    </div>
</div>

@forelse ($daftar as $p)
    <div class="card mb-3">
        <div class="card-head">
            <h2><i class="bi bi-building"></i> {{ $p->lamaran->lowongan->perusahaan->nama }}</h2>
            <x-badge-status :status="$p->status" />
        </div>

        @if ($p->penilaian)
            @php $n = $p->penilaian; @endphp
            <div class="row g-3">
                <div class="col-12 col-lg-6"><div>
                    <div class="text-body-secondary small">Nilai akhir</div>
                    <div class="score-big">{{ number_format($n->nilai_akhir, 1) }}</div>
                    <div class="mt-2"><span class="badge badge rounded-pill badge-status bg-success-subtle text-success-emphasis">{{ $n->predikat }}</span></div>
                    <p class="small text-body-secondary mt-2">Dinilai oleh {{ $n->mentor->user->name }} pada {{ $n->updated_at->translatedFormat('d F Y') }}</p>
                    @if ($n->catatan)
                        <div class="label">Catatan mentor</div>
                        <p class="prewrap mb-0">{{ $n->catatan }}</p>
                    @endif
                </div></div>
                <div class="col-12 col-lg-6"><div>
                    @foreach (\App\Models\Penilaian::KOMPONEN as $kolom => $label)
                        <div class="score-row">
                            <div class="top"><span>{{ $label }}</span><b>{{ $n->$kolom }}</b></div>
                            <div class="progress" role="progressbar" aria-valuenow="{{ $n->$kolom }}" aria-valuemin="0" aria-valuemax="100"><div class="progress-bar" style="width: {{ $n->$kolom }}%"></div></div>
                        </div>
                    @endforeach
                </div></div>
            </div>
        @else
            <div class="empty"><i class="bi bi-hourglass-split"></i>Penilaian belum diberikan oleh mentor.</div>
        @endif
    </div>
@empty
    <div class="card empty"><i class="bi bi-star"></i>Belum ada penilaian. Penilaian muncul setelah kamu menjalani magang.</div>
@endforelse
@endsection
