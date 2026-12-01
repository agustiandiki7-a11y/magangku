<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lowongan;
use App\Models\Perusahaan;
use App\Support\Berkas;
use App\Support\Sistem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LowonganController extends Controller
{
    public function index(Request $request)
    {
        $query = Lowongan::with('perusahaan')->withCount('lamaran')->latest();

        if ($q = trim((string) $request->query('q'))) {
            $query->where('judul', 'like', "%{$q}%");
        }
        if (in_array($request->query('status'), ['buka', 'tutup'], true)) {
            $query->where('status', $request->query('status'));
        }

        return view('pages.admin.lowongan.index', [
            'daftar' => $query->paginate(10)->withQueryString(),
            'perusahaan' => Perusahaan::where('is_active', true)->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $data = array_merge($data, Berkas::foto($request, 'foto-lowongan'));

        $lowongan = Lowongan::create($data);
        Sistem::catat('lowongan.tambah', "Menambah lowongan {$lowongan->judul}");

        return back()->with('sukses', 'Lowongan berhasil ditambahkan.');
    }

    public function update(Request $request, Lowongan $lowongan): RedirectResponse
    {
        $data = $this->validasi($request);
        // Foto baru menggantikan yang lama (file lama dihapus), atau dihapus bila "hapus_foto" dicentang.
        $data = array_merge($data, Berkas::foto($request, 'foto-lowongan', $lowongan->foto));

        $lowongan->update($data);
        Sistem::catat('lowongan.ubah', "Mengubah lowongan {$lowongan->judul}");

        return back()->with('sukses', 'Lowongan diperbarui.');
    }

    public function destroy(Lowongan $lowongan): RedirectResponse
    {
        if ($lowongan->lamaran()->exists()) {
            return back()->with('gagal', 'Lowongan sudah punya lamaran. Ubah statusnya menjadi "tutup" saja.');
        }

        $judul = $lowongan->judul;
        Berkas::hapus($lowongan->foto);
        $lowongan->delete();
        Sistem::catat('lowongan.hapus', "Menghapus lowongan {$judul}");

        return back()->with('sukses', 'Lowongan dihapus.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'perusahaan_id' => ['required', 'exists:perusahaan,id'],
            'judul' => ['required', 'string', 'max:150'],
            'bidang' => ['required', 'string', 'max:100'],
            'lokasi' => ['required', 'string', 'max:100'],
            'durasi_bulan' => ['required', 'integer', 'between:1,12'],
            'kuota' => ['required', 'integer', 'between:1,500'],
            'deskripsi' => ['required', 'string', 'max:5000'],
            'persyaratan' => ['nullable', 'string', 'max:3000'],
            'batas_daftar' => ['required', 'date'],
            'status' => ['required', Rule::in(['buka', 'tutup'])],
            'foto' => Berkas::aturanFoto(),
            'hapus_foto' => ['nullable', 'boolean'],
        ], [
            'foto.image' => 'Foto harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        // "foto" dan "hapus_foto" diurus terpisah oleh Berkas::foto(), bukan disimpan apa adanya.
        unset($data['foto'], $data['hapus_foto']);

        return $data;
    }
}
