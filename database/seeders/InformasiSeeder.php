<?php

namespace Database\Seeders;

use App\Models\Informasi;
use App\Models\Mahasiswa;
use App\Models\Notifikasi;
use App\Models\RiwayatAktivitas;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Pengumuman website, notifikasi, dan riwayat aktivitas contoh. */
class InformasiSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $mentorUser1 = User::where('username', 'andi.pratama')->firstOrFail();
        $diki = Mahasiswa::whereHas('user', fn ($q) => $q->where('username', 'diki'))->firstOrFail();

        // ---------- Informasi website ----------
        Informasi::create([
            'judul' => 'Pendaftaran Magang Periode Semester Genap Dibuka',
            'isi' => 'Mahasiswa dapat mulai melamar lowongan magang melalui MagangKu. Pastikan profil dan dokumen persyaratan sudah lengkap sebelum mengirim lamaran.',
        ]);
        Informasi::create([
            'judul' => 'Panduan Pengisian Logbook Harian',
            'isi' => 'Logbook diisi setiap hari kerja dan akan diperiksa oleh mentor pembimbing. Logbook yang berstatus revisi dapat diperbaiki dan dikirim ulang.',
        ]);
        Informasi::create([
            'judul' => 'Ketentuan Dokumen Persyaratan',
            'isi' => 'Dokumen wajib berupa CV dan transkrip nilai dalam format PDF dengan ukuran maksimal 2 MB per berkas.',
        ]);

        // ---------- Notifikasi & riwayat ----------
        Notifikasi::create([
            'user_id' => $diki->user_id, 'judul' => 'Lamaran diterima',
            'pesan' => 'Lamaran Anda di PT Teknologi Indonesia diterima. Pembimbing: Andi Pratama.',
            'tautan' => '/mahasiswa/lamaran', 'created_at' => now()->subDays(55), 'updated_at' => now()->subDays(55),
        ]);
        Notifikasi::create([
            'user_id' => $diki->user_id, 'judul' => 'Logbook perlu revisi',
            'pesan' => 'Mentor meminta revisi pada salah satu logbook Anda.',
            'tautan' => '/mahasiswa/logbook',
        ]);
        Notifikasi::create([
            'user_id' => $mentorUser1->id, 'judul' => 'Logbook baru menunggu',
            'pesan' => 'Diki Agustian mengirim logbook baru untuk diperiksa.', 'tautan' => '/mentor/logbook',
        ]);
        RiwayatAktivitas::create([
            'user_id' => $admin->id, 'aksi' => 'lamaran.diterima',
            'deskripsi' => 'Menerima lamaran Diki Agustian di PT Teknologi Indonesia',
            'ip' => '127.0.0.1', 'created_at' => now()->subDays(55), 'updated_at' => now()->subDays(55),
        ]);
        RiwayatAktivitas::create([
            'user_id' => $admin->id, 'aksi' => 'sistem.seed',
            'deskripsi' => 'Data awal MagangKu dibuat', 'ip' => '127.0.0.1',
        ]);
    }
}
