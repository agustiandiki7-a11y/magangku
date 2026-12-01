<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - MagangKu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>
<body>
<div class="auth">
    <aside class="auth-side">
        <x-logo :terang="true" :ukuran="38" />
        <h2>Mulai perjalanan magangmu hari ini</h2>
        <p>Buat akun mahasiswa, lengkapi profil, lalu lamar lowongan yang kamu minati.</p>
        <ul>
            <li><i class="bi bi-1-circle"></i> Daftar akun mahasiswa</li>
            <li><i class="bi bi-2-circle"></i> Lengkapi profil dan dokumen</li>
            <li><i class="bi bi-3-circle"></i> Kirim lamaran dan pantau statusnya</li>
        </ul>
    </aside>

    <main class="auth-main">
        <div class="auth-box" style="max-width:460px">
            <h1>Daftar Akun Mahasiswa</h1>
            <p class="text-body-secondary">Akun mentor dan admin dibuat oleh admin sistem.</p>

            <x-alert judul-error="Pendaftaran belum berhasil:" />

            <form method="POST" action="{{ route('register.proses') }}" novalidate>
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="name">Nama lengkap</label>
                    <input id="name" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label" for="username">Username</label>
                        <input id="username" name="username" class="form-control" value="{{ old('username') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="nim">NIM</label>
                        <input id="nim" name="nim" class="form-control" value="{{ old('nim') }}" required>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-7">
                        <label class="form-label" for="email">Email</label>
                        <input id="email" name="email" type="email" class="form-control" value="{{ old('email') }}" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label" for="jenis_kelamin">Jenis kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" class="form-select" required>
                            <option value="">Pilih...</option>
                            @foreach (\App\Models\Mahasiswa::JENIS_KELAMIN as $jk)
                                <option value="{{ $jk }}" @selected(old('jenis_kelamin') === $jk)>{{ $jk }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label" for="kampus">Kampus</label>
                        <input id="kampus" name="kampus" class="form-control" value="{{ old('kampus') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="jurusan">Jurusan</label>
                        <input id="jurusan" name="jurusan" class="form-control" value="{{ old('jurusan') }}" required>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label" for="password">Password</label>
                        <input id="password" name="password" type="password" class="form-control" autocomplete="new-password" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="password_confirmation">Ulangi password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password" required>
                    </div>
                </div>
                <p class="form-text" style="margin-top:-.4rem;margin-bottom:1rem">Minimal 8 karakter, mengandung huruf dan angka.</p>
                <button type="submit" class="btn btn-primary w-100">Daftar</button>
            </form>

            <p class="text-center small mt-3">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </div>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/js/app.js') }}"></script>
</body>
</html>
