@extends('layouts.admin')

@section('judul', 'Penempatan')

@section('konten')
<div class="page-head">
    <div>
        <h1>Penempatan Magang</h1>
        <p>Pantau mahasiswa yang sedang magang, ganti mentor pembimbing, atau tandai penempatan selesai.</p>
    </div>
</div>

<div class="tabs">
    <a href="{{ route('admin.penempatan') }}" class="tab {{ ! request('status') ? 'active' : '' }}">Semua</a>
    @foreach (['aktif' => 'Aktif', 'selesai' => 'Selesai'] as $kode => $teks)
        <a href="{{ route('admin.penempatan', ['status' => $kode]) }}" class="tab {{ request('status') === $kode ? 'active' : '' }}">
            {{ $teks }}<span class="n">{{ $hitung[$kode] ?? 0 }}</span>
        </a>
    @endforeach
</div>

<form method="GET" class="filter-bar">
    @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
    <input type="search" name="q" class="form-control flex-grow-1" placeholder="Cari nama mahasiswa..." value="{{ request('q') }}">
    <button class="btn btn-primary" type="submit">Cari</button>
</form>

<div class="card" style="padding:0">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Mahasiswa</th><th>Perusahaan</th><th>Mentor</th><th>Periode</th><th>Logbook</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($daftar as $p)
                    <tr>
                        <td><b>{{ $p->mahasiswa->user->name }}</b><div class="text-body-secondary small">{{ $p->mahasiswa->nim }}</div></td>
                        <td>{{ $p->lamaran->lowongan->perusahaan->nama }}<div class="text-body-secondary small">{{ $p->lamaran->lowongan->judul }}</div></td>
                        <td>{{ $p->mentor->user->name }}</td>
                        <td class="text-nowrap small">{{ $p->tanggal_mulai->format('d/m/Y') }}<br>s/d {{ $p->tanggal_selesai->format('d/m/Y') }}</td>
                        <td>{{ $p->logbook_count }}</td>
                        <td><x-badge-status :status="$p->status" /></td>
                        <td class="text-end">
                            <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#modalUbah"
                                    data-action="{{ route('admin.penempatan.update', $p) }}"
                                    data-values="{{ json_encode(['mentor_id' => $p->mentor_id, 'tanggal_mulai' => $p->tanggal_mulai->toDateString(), 'tanggal_selesai' => $p->tanggal_selesai->toDateString(), 'status' => $p->status]) }}">Ubah</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7"><div class="empty"><i class="bi bi-diagram-3"></i>Belum ada penempatan. Penempatan dibuat otomatis saat lamaran diterima.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<x-pagination :paginator="$daftar" />

<x-modal id="modalUbah">
<x-slot:judul>Ubah Penempatan</x-slot:judul>
    <form method="POST" action="">
        @csrf @method('PUT')
        <div class="modal-body">
            <div class="mb-3">
                <label class="form-label">Mentor pembimbing</label>
                <select name="mentor_id" class="form-select" required>
                    @foreach ($mentor as $m)
                        <option value="{{ $m->id }}">{{ $m->user->name }} - {{ $m->perusahaan->nama }}</option>
                    @endforeach
                </select>
                <div class="form-text">Mentor harus dari perusahaan yang sama dengan lowongan.</div>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-6"><label class="form-label">Tanggal mulai</label><input type="date" name="tanggal_mulai" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Tanggal selesai</label><input type="date" name="tanggal_selesai" class="form-control" required></div>
            </div>
            <div class="mb-1">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="aktif">Aktif</option>
                    <option value="selesai">Selesai</option>
                </select>
            </div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary">Simpan</button></div>
    </form>
</x-modal>
@endsection
