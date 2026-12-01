@extends('layouts.mahasiswa')

@section('judul', 'Notifikasi')

@section('konten')
<div class="page-head">
    <div>
        <h1>Notifikasi</h1>
        <p>Pemberitahuan terbaru terkait lamaran dan magangmu.</p>
    </div>
    <form method="POST" action="{{ route('notifikasi.baca-semua') }}">
        @csrf
        <button class="btn btn-outline-secondary"><i class="bi bi-check2-all"></i> Tandai semua dibaca</button>
    </form>
</div>

<div class="card">
    <ul class="timeline">
        @forelse ($daftar as $n)
            <li>
                <span class="tl-icon"><i class="bi {{ $n->sudahDibaca() ? 'bi-bell' : 'bi-bell-fill' }}"></i></span>
                <div class="tl-body">
                    <a href="{{ route('notifikasi.baca', $n) }}" style="color:inherit"><b>{{ $n->judul }} @unless ($n->sudahDibaca())<span class="badge badge rounded-pill badge-status bg-primary-subtle text-primary-emphasis">Baru</span>@endunless</b></a>
                    <span class="text-body-secondary small">{{ $n->pesan }}</span>
                </div>
                <span class="tl-time">{{ $n->created_at->diffForHumans() }}</span>
            </li>
        @empty
            <li class="empty"><i class="bi bi-bell"></i>Belum ada notifikasi.</li>
        @endforelse
    </ul>
</div>
<x-pagination :paginator="$daftar" />
@endsection
