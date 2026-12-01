@extends('layouts.admin')

@php
    $judulHalaman = match (request('role')) {
        'mahasiswa' => 'Mahasiswa',
        'mentor' => 'Mentor',
        default => 'Semua Pengguna',
    };
@endphp

@section('judul', $judulHalaman)

@section('konten')
<div class="page-head">
    <div>
        <h1>{{ $judulHalaman }}</h1>
        <p>Kelola akun admin, mahasiswa, dan mentor.</p>
    </div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah"><i class="bi bi-plus-lg"></i> Tambah Pengguna</button>
</div>

<div class="tabs">
    <a href="{{ route('admin.pengguna') }}" class="tab {{ ! request('role') ? 'active' : '' }}">Semua<span class="n">{{ $hitung->sum() }}</span></a>
    @foreach (['mahasiswa' => 'Mahasiswa', 'mentor' => 'Mentor', 'admin' => 'Admin'] as $kode => $teks)
        <a href="{{ route('admin.pengguna', ['role' => $kode]) }}" class="tab {{ request('role') === $kode ? 'active' : '' }}">{{ $teks }}<span class="n">{{ $hitung[$kode] ?? 0 }}</span></a>
    @endforeach
</div>

<form method="GET" class="filter-bar">
    @if (request('role'))<input type="hidden" name="role" value="{{ request('role') }}">@endif
    <input type="search" name="q" class="form-control flex-grow-1" placeholder="Cari nama, email, atau username..." value="{{ request('q') }}">
    <button class="btn btn-primary" type="submit">Cari</button>
</form>

<div class="card" style="padding:0">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Pengguna</th><th>Role</th><th>Detail</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($daftar as $u)
                    @php
                        $nilaiForm = [
                            'name' => $u->name, 'username' => $u->username, 'email' => $u->email, 'role' => $u->role,
                            'nim' => $u->mahasiswa?->nim, 'jenis_kelamin' => $u->mahasiswa?->jenis_kelamin, 'kampus' => $u->mahasiswa?->kampus,
                            'jurusan' => $u->mahasiswa?->jurusan,
                            'perusahaan_id' => $u->mentor?->perusahaan_id, 'jabatan' => $u->mentor?->jabatan,
                            'no_hp' => $u->mahasiswa?->no_hp ?? $u->mentor?->no_hp,
                        ];
                    @endphp
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar">{{ $u->inisial }}</span>
                                <div><b>{{ $u->name }}</b><div class="text-body-secondary small">{{ $u->email }} · &#64;{{ $u->username }}</div></div>
                            </div>
                        </td>
                        <td><span class="badge badge rounded-pill badge-status bg-primary-subtle text-primary-emphasis">{{ ucfirst($u->role) }}</span></td>
                        <td class="small">
                            @if ($u->mahasiswa)
                                {{ $u->mahasiswa->nim ?: '-' }} · {{ $u->mahasiswa->jurusan ?: '-' }}<div class="text-body-secondary">{{ $u->mahasiswa->jenis_kelamin ?: 'Jenis kelamin belum diisi' }}</div>
                            @elseif ($u->mentor)
                                {{ $u->mentor->perusahaan->nama }}
                            @else
                                <span class="text-body-secondary">-</span>
                            @endif
                        </td>
                        <td><span class="badge badge {{ $u->is_active ? 'badge-ok' : 'badge-muted' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td>
                            <div class="actions">
                                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#modalUbah"
                                        data-action="{{ route('admin.pengguna.update', $u) }}"
                                        data-values="{{ json_encode($nilaiForm) }}">Ubah</button>
                                @if ($u->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.pengguna.toggle', $u) }}">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-outline-secondary btn-sm">{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.pengguna.destroy', $u) }}" data-confirm="Hapus pengguna {{ $u->name }}? Tindakan ini tidak bisa dibatalkan.">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5"><div class="empty"><i class="bi bi-people"></i>Pengguna tidak ditemukan.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<x-pagination :paginator="$daftar" />

<x-modal id="modalTambah" :buka-saat-error="true">
<x-slot:judul>Tambah Pengguna</x-slot:judul>
    <form method="POST" action="{{ route('admin.pengguna.store') }}">
        @csrf
        <div class="modal-body">
            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-select" data-role-select>
                    <option value="mahasiswa" @selected(old('role') === 'mahasiswa')>Mahasiswa</option>
                    <option value="mentor" @selected(old('role') === 'mentor')>Mentor</option>
                    <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                </select>
            </div>
            <div class="mb-3"><label class="form-label">Nama lengkap</label><input name="name" class="form-control" value="{{ old('name') }}" required></div>
            <div class="row g-3 mb-3">
                <div class="col-md-6"><label class="form-label">Username</label><input name="username" class="form-control" value="{{ old('username') }}" required></div>
                <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" autocomplete="new-password" required>
                    <div class="form-text">Minimal 8 karakter, huruf dan angka.</div>
                </div>
                <div class="col-md-6"><label class="form-label">No. HP</label><input name="no_hp" class="form-control" value="{{ old('no_hp') }}"></div>
            </div>

            <div data-role-field="mahasiswa">
                <div class="mb-3"><label class="form-label">NIM</label><input name="nim" class="form-control" value="{{ old('nim') }}"></div>
                <div class="mb-3"><label class="form-label">Jenis kelamin</label>
                    <select name="jenis_kelamin" class="form-select">
                        <option value="">Pilih...</option>
                        @foreach (\App\Models\Mahasiswa::JENIS_KELAMIN as $jk)
                            <option value="{{ $jk }}" @selected(old('jenis_kelamin') === $jk)>{{ $jk }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6"><label class="form-label">Kampus</label><input name="kampus" class="form-control" value="{{ old('kampus') }}"></div>
                    <div class="col-md-6"><label class="form-label">Jurusan</label><input name="jurusan" class="form-control" value="{{ old('jurusan') }}"></div>
                </div>
            </div>
            <div data-role-field="mentor" class="hidden">
                <div class="mb-3">
                    <label class="form-label">Perusahaan</label>
                    <select name="perusahaan_id" class="form-select">
                        <option value="">-- Pilih perusahaan --</option>
                        @foreach ($perusahaan as $p)
                            <option value="{{ $p->id }}" @selected((string) old('perusahaan_id') === (string) $p->id)>{{ $p->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3"><label class="form-label">Jabatan</label><input name="jabatan" class="form-control" value="{{ old('jabatan') }}"></div>
            </div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary">Simpan</button></div>
    </form>
</x-modal>

<x-modal id="modalUbah">
<x-slot:judul>Ubah Pengguna</x-slot:judul>
    <form method="POST" action="">
        @csrf @method('PUT')
        {{-- role tidak bisa diubah; field disembunyikan sesuai role saat dialog dibuka --}}
        <input type="hidden" name="role" value="mahasiswa" data-role-select>
        <div class="modal-body">
            <div class="mb-3"><label class="form-label">Nama lengkap</label><input name="name" class="form-control" required></div>
            <div class="row g-3 mb-3">
                <div class="col-md-6"><label class="form-label">Username</label><input name="username" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Password baru (opsional)</label>
                    <input type="password" name="password" class="form-control" autocomplete="new-password">
                    <div class="form-text">Kosongkan bila tidak diganti.</div>
                </div>
                <div class="col-md-6"><label class="form-label">No. HP</label><input name="no_hp" class="form-control"></div>
            </div>

            <div data-role-field="mahasiswa">
                <div class="mb-3"><label class="form-label">NIM</label><input name="nim" class="form-control"></div>
                <div class="mb-3"><label class="form-label">Jenis kelamin</label>
                    <select name="jenis_kelamin" class="form-select">
                        <option value="">Pilih...</option>
                        @foreach (\App\Models\Mahasiswa::JENIS_KELAMIN as $jk)
                            <option value="{{ $jk }}" @selected(false)>{{ $jk }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6"><label class="form-label">Kampus</label><input name="kampus" class="form-control"></div>
                    <div class="col-md-6"><label class="form-label">Jurusan</label><input name="jurusan" class="form-control"></div>
                </div>
            </div>
            <div data-role-field="mentor" class="hidden">
                <div class="mb-3">
                    <label class="form-label">Perusahaan</label>
                    <select name="perusahaan_id" class="form-select">
                        <option value="">-- Pilih perusahaan --</option>
                        @foreach ($perusahaan as $p)
                            <option value="{{ $p->id }}">{{ $p->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3"><label class="form-label">Jabatan</label><input name="jabatan" class="form-control"></div>
            </div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary">Simpan Perubahan</button></div>
    </form>
</x-modal>
@endsection
