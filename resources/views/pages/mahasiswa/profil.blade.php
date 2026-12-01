@extends('layouts.mahasiswa')

@section('judul', 'Profil Saya')

@section('konten')
<div class="page-head">
    <div>
        <h1>Profil Saya</h1>
        <p>Data ini dipakai saat kamu melamar magang.</p>
    </div>
</div>

@unless ($mahasiswa->profilLengkap())
    <div class="alert alert-warning"><i class="bi bi-info-circle"></i><span>Lengkapi NIM, kampus, jurusan, dan no. HP untuk bisa melamar.</span></div>
@endunless

<div class="row g-3">
    <div class="col-12 col-lg-7"><form method="POST" action="{{ route('mahasiswa.profil.update') }}" class="card h-100" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="card-head"><h2><i class="bi bi-person"></i> Data Pribadi</h2></div>

        <div class="d-flex align-items-center gap-3 mb-3">
            <x-avatar :user="$user" kelas="avatar-lg" />
            <div class="photo-field flex-grow-1">
                <label class="form-label">Foto profil <span class="text-body-secondary fw-normal">(JPG, PNG, WEBP, maks. 2 MB)</span></label>
                <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                @if ($user->foto)
                    <div class="form-check mt-2">
                        <input type="checkbox" name="hapus_foto" value="1" class="form-check-input" id="hapusFotoProfil">
                        <label class="form-check-label small" for="hapusFotoProfil">Hapus foto profil</label>
                    </div>
                @endif
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label">Nama lengkap</label><input name="name" class="form-control" value="{{ old('name', $user->name) }}" required></div>
            <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required></div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label">NIM</label><input name="nim" class="form-control" value="{{ old('nim', $mahasiswa->nim) }}" required></div>
            <div class="col-md-6"><label class="form-label">Jenis kelamin</label>
                <select name="jenis_kelamin" class="form-select">
                    <option value="">Pilih...</option>
                    @foreach (\App\Models\Mahasiswa::JENIS_KELAMIN as $jk)
                        <option value="{{ $jk }}" @selected(old('jenis_kelamin', $mahasiswa->jenis_kelamin) === $jk)>{{ $jk }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label">No. HP</label><input name="no_hp" class="form-control" value="{{ old('no_hp', $mahasiswa->no_hp) }}" required></div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label">Kampus</label><input name="kampus" class="form-control" value="{{ old('kampus', $mahasiswa->kampus) }}" required></div>
            <div class="col-md-6"><label class="form-label">Jurusan</label><input name="jurusan" class="form-control" value="{{ old('jurusan', $mahasiswa->jurusan) }}" required></div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label">Semester</label><input type="number" name="semester" min="1" max="14" class="form-control" value="{{ old('semester', $mahasiswa->semester) }}"></div>
            <div class="col-md-6"><label class="form-label">Username</label><input class="form-control" value="{{ $user->username }}" disabled></div>
        </div>
        <div class="mb-3"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control">{{ old('alamat', $mahasiswa->alamat) }}</textarea></div>
        <button class="btn btn-primary" type="submit">Simpan Profil</button>
    </form></div>

    <div class="col-12 col-lg-5"><form method="POST" action="{{ route('mahasiswa.profil.password') }}" class="card h-100" style="align-self:start">
        @csrf @method('PUT')
        <div class="card-head"><h2><i class="bi bi-shield-lock"></i> Ganti Password</h2></div>
        <div class="mb-3"><label class="form-label">Password lama</label><input type="password" name="password_lama" class="form-control" autocomplete="current-password" required></div>
        <div class="mb-3"><label class="form-label">Password baru</label><input type="password" name="password" class="form-control" autocomplete="new-password" required></div>
        <div class="mb-3"><label class="form-label">Ulangi password baru</label><input type="password" name="password_confirmation" class="form-control" autocomplete="new-password" required></div>
        <p class="form-text">Minimal 8 karakter, huruf dan angka.</p>
        <button class="btn btn-outline-secondary" type="submit">Ganti Password</button>
    </form></div>
</div>
@endsection
