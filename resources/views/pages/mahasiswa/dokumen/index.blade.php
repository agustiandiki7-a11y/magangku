@extends('layouts.mahasiswa')

@section('judul', 'Dokumen Saya')

@section('konten')
<div class="page-head">
    <div>
        <h1>Dokumen Saya</h1>
        <p>Simpan CV, sertifikat, dan dokumen persyaratan. Hanya kamu, admin, dan mentor pembimbingmu yang dapat membukanya.</p>
    </div>
</div>

<div class="row g-3">
    {{-- Form unggah: file tersimpan di storage PRIVAT, bukan di folder publik --}}
    <div class="col-12 col-lg-4">
        <form method="POST" action="{{ route('mahasiswa.dokumen.store') }}" enctype="multipart/form-data" class="card">
            <div class="card-head"><h2><i class="bi bi-cloud-upload"></i> Unggah Dokumen</h2></div>
            @csrf
            <div class="mb-3">
                <label class="form-label" for="jenis">Jenis dokumen</label>
                <select id="jenis" name="jenis" class="form-select" required>
                    @foreach (\App\Models\DokumenMahasiswa::JENIS as $kode => $info)
                        <option value="{{ $kode }}" @selected(old('jenis') === $kode)>{{ $info[0] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label" for="judul">Judul <span class="text-body-secondary fw-normal">(opsional)</span></label>
                <input id="judul" name="judul" class="form-control" maxlength="150" placeholder="Mis. Sertifikat Laravel Dasar" value="{{ old('judul') }}">
            </div>
            <div class="mb-3">
                <label class="form-label" for="berkas">Berkas</label>
                <input id="berkas" type="file" name="berkas" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                <div class="form-text">PDF (CV, surat lamaran, persyaratan). Sertifikat boleh PDF/JPG/PNG. Maks. 2 MB.</div>
            </div>
            <button class="btn btn-primary w-100" type="submit"><i class="bi bi-upload"></i> Unggah</button>
        </form>
    </div>

    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead><tr><th>Dokumen</th><th>Jenis</th><th>Ukuran</th><th>Diunggah</th><th></th></tr></thead>
                    <tbody>
                        @forelse ($dokumen as $d)
                            <tr>
                                <td><b>{{ $d->judul ?: $d->nama_asli }}</b><div class="text-body-secondary small">{{ $d->nama_asli }}</div></td>
                                <td><span class="badge rounded-pill bg-primary-subtle text-primary-emphasis">{{ $d->nama_jenis }}</span></td>
                                <td class="text-nowrap">{{ $d->ukuran_tampil }}</td>
                                <td class="text-nowrap">{{ $d->created_at->translatedFormat('d M Y') }}</td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('dokumen-mahasiswa.unduh', $d) }}" target="_blank" class="btn btn-outline-secondary btn-sm">Buka</a>
                                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#modalGanti"
                                                data-action="{{ route('mahasiswa.dokumen.update', $d) }}"
                                                data-values="{{ json_encode(['judul' => $d->judul]) }}">Ganti</button>
                                        <form method="POST" action="{{ route('mahasiswa.dokumen.destroy', $d) }}" data-confirm="Hapus dokumen ini?">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><div class="empty"><i class="bi bi-folder2-open"></i>Belum ada dokumen. Unggah CV kamu lebih dulu.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal ganti berkas / judul. Alamat form diisi otomatis dari data-action pada tombol "Ganti". --}}
<x-modal id="modalGanti">
<x-slot:judul>Ganti Dokumen</x-slot:judul>
    <form method="POST" action="" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="modal-body">
            <div class="mb-3"><label class="form-label">Judul</label><input name="judul" class="form-control" maxlength="150"></div>
            <div class="mb-0">
                <label class="form-label">Berkas baru <span class="text-body-secondary fw-normal">(kosongkan bila hanya mengubah judul)</span></label>
                <input type="file" name="berkas" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                <div class="form-text">Berkas lama otomatis dihapus setelah berkas baru tersimpan. Maks. 2 MB.</div>
            </div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary">Simpan</button></div>
    </form>
</x-modal>
@endsection
