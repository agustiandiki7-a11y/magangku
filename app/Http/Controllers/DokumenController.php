<?php

namespace App\Http\Controllers;

use App\Models\DokumenLamaran;
use App\Models\DokumenMahasiswa;
use App\Support\Berkas;

/**
 * Unduh dokumen lamaran. File disimpan di Storage public (storage/app/public), tetapi tombol unduh
 * di aplikasi selalu lewat controller ini, jadi akses dicek per role:
 *  - admin: semua dokumen
 *  - mahasiswa: hanya dokumen miliknya
 *  - mentor: hanya dokumen mahasiswa bimbingannya
 */
class DokumenController extends Controller
{
    public function unduh(DokumenLamaran $dokumen)
    {
        $user = auth()->user();
        $dokumen->load('lamaran');
        $lamaran = $dokumen->lamaran;

        $boleh = match ($user->role) {
            'admin' => true,
            'mahasiswa' => $user->mahasiswa && $lamaran->mahasiswa_id === $user->mahasiswa->id,
            'mentor' => $user->mentor && $lamaran->penempatan
                && $lamaran->penempatan->mentor_id === $user->mentor->id,
            default => false,
        };

        abort_unless($boleh, 403, 'Anda tidak berhak membuka dokumen ini.');

        return Berkas::kirim($dokumen->path, $dokumen->nama_asli);
    }

    /**
     * Unduh dokumen pribadi mahasiswa ("Dokumen Saya"). Aturan akses sama:
     *  - admin: semua; mahasiswa: miliknya; mentor: hanya mahasiswa yang punya penempatan di bawahnya.
     */
    public function unduhMahasiswa(DokumenMahasiswa $dokumen)
    {
        $user = auth()->user();

        $boleh = match ($user->role) {
            'admin' => true,
            'mahasiswa' => $user->mahasiswa && $dokumen->mahasiswa_id === $user->mahasiswa->id,
            'mentor' => $user->mentor && \App\Models\Penempatan::where('mahasiswa_id', $dokumen->mahasiswa_id)
                ->where('mentor_id', $user->mentor->id)->exists(),
            default => false,
        };

        abort_unless($boleh, 403, 'Anda tidak berhak membuka dokumen ini.');

        return Berkas::kirim($dokumen->path, $dokumen->nama_asli);
    }
}
