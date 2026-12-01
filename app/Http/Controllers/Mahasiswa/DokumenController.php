<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\DokumenMahasiswa;
use App\Support\Berkas;
use App\Support\Sistem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * "Dokumen Saya": mahasiswa mengelola CV, sertifikat, surat lamaran, dan dokumen persyaratan.
 * File disimpan lewat Storage::disk('public') (storage/app/public/dokumen/...), database hanya menyimpan path-nya.
 * Setiap aksi hanya boleh pada dokumen milik mahasiswa yang sedang login (lihat milikSaya()).
 */
class DokumenController extends Controller
{
    public function index()
    {
        $dokumen = auth()->user()->mahasiswa->dokumen()->latest()->get();

        return view('pages.mahasiswa.dokumen.index', ['dokumen' => $dokumen]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->aturan($request->input('jenis')), $this->pesan());

        $file = $request->file('berkas');
        $folder = DokumenMahasiswa::JENIS[$data['jenis']][1];

        auth()->user()->mahasiswa->dokumen()->create([
            'jenis' => $data['jenis'],
            'judul' => $data['judul'] ?? null,
            'path' => Berkas::simpan($file, "dokumen/{$folder}"),
            'nama_asli' => Berkas::namaAman($file->getClientOriginalName()),
            'ukuran' => $file->getSize(),
        ]);

        Sistem::catat('dokumen.tambah', 'Mengunggah dokumen ' . DokumenMahasiswa::JENIS[$data['jenis']][0]);

        return back()->with('sukses', 'Dokumen berhasil diunggah.');
    }

    /** Ganti file dokumen yang sudah ada (jenis tidak berubah). File lama dihapus. */
    public function update(Request $request, DokumenMahasiswa $dokumen): RedirectResponse
    {
        $this->milikSaya($dokumen);

        $request->validate([
            'judul' => ['nullable', 'string', 'max:150'],
            // Saat mengganti, berkas boleh dikosongkan (hanya judul yang diubah): "required" diganti "nullable".
            'berkas' => array_map(
                fn ($r) => $r === 'required' ? 'nullable' : $r,
                $this->aturan($dokumen->jenis)['berkas']
            ),
        ], $this->pesan());

        $dokumen->judul = $request->input('judul');

        if ($request->hasFile('berkas')) {
            $file = $request->file('berkas');
            $folder = DokumenMahasiswa::JENIS[$dokumen->jenis][1];
            $dokumen->path = Berkas::simpan($file, "dokumen/{$folder}", $dokumen->path);
            $dokumen->nama_asli = Berkas::namaAman($file->getClientOriginalName());
            $dokumen->ukuran = $file->getSize();
        }
        $dokumen->save();

        Sistem::catat('dokumen.ubah', 'Memperbarui dokumen ' . $dokumen->nama_jenis);

        return back()->with('sukses', 'Dokumen diperbarui.');
    }

    public function destroy(DokumenMahasiswa $dokumen): RedirectResponse
    {
        $this->milikSaya($dokumen);

        Berkas::hapus($dokumen->path);
        $jenis = $dokumen->nama_jenis;
        $dokumen->delete();

        Sistem::catat('dokumen.hapus', "Menghapus dokumen {$jenis}");

        return back()->with('sukses', 'Dokumen dihapus.');
    }

    /** Aturan validasi: ekstensi, MIME type, dan ukuran (maks 2 MB), berbeda per jenis dokumen. */
    private function aturan(?string $jenis): array
    {
        $ekstensi = DokumenMahasiswa::JENIS[$jenis][2] ?? ['pdf'];
        $mime = collect($ekstensi)->map(fn ($e) => match ($e) {
            'pdf' => 'application/pdf',
            'png' => 'image/png',
            default => 'image/jpeg',
        })->unique()->implode(',');

        return [
            'jenis' => ['required', Rule::in(array_keys(DokumenMahasiswa::JENIS))],
            'judul' => ['nullable', 'string', 'max:150'],
            'berkas' => ['required', 'file', 'mimes:' . implode(',', $ekstensi), 'mimetypes:' . $mime, 'max:2048'],
        ];
    }

    private function pesan(): array
    {
        return [
            'berkas.required' => 'Pilih berkas yang akan diunggah.',
            'berkas.mimes' => 'Format berkas tidak diizinkan untuk jenis dokumen ini.',
            'berkas.mimetypes' => 'Isi berkas tidak sesuai dengan format yang diizinkan.',
            'berkas.max' => 'Ukuran berkas maksimal 2 MB.',
        ];
    }

    /** Pagar keamanan: mahasiswa tidak boleh mengubah/menghapus dokumen mahasiswa lain. */
    private function milikSaya(DokumenMahasiswa $dokumen): void
    {
        abort_unless($dokumen->mahasiswa_id === auth()->user()->mahasiswa->id, 403);
    }
}
