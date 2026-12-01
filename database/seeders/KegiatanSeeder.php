<?php

namespace Database\Seeders;

use App\Models\Lamaran;
use App\Models\Logbook;
use App\Models\Lowongan;
use App\Models\Mahasiswa;
use App\Models\Mentor;
use App\Models\PersetujuanLogbook;
use App\Models\Penempatan;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Lamaran, penempatan magang, dan logbook contoh. Membutuhkan akun dan lowongan yang sudah ada. */
class KegiatanSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $mentor1 = Mentor::whereHas('user', fn ($q) => $q->where('username', 'andi.pratama'))->firstOrFail();

        $diki = Mahasiswa::whereHas('user', fn ($q) => $q->where('username', 'diki'))->firstOrFail();
        $ahmad = Mahasiswa::whereHas('user', fn ($q) => $q->where('username', 'ahmad.fauzi'))->firstOrFail();
        $siti = Mahasiswa::whereHas('user', fn ($q) => $q->where('username', 'siti.nurhaliza'))->firstOrFail();

        $lowWeb = Lowongan::where('judul', 'Web Developer Intern')->firstOrFail();
        $lowUx = Lowongan::where('judul', 'UI/UX Designer Intern')->firstOrFail();
        $lowData = Lowongan::where('judul', 'Data Analyst Intern')->firstOrFail();

        // ---------- Lamaran Diki: 1 diterima (aktif), 1 diproses ----------
        $lamDiterima = Lamaran::create([
            'mahasiswa_id' => $diki->id, 'lowongan_id' => $lowWeb->id, 'status' => 'diterima',
            'motivasi' => 'Saya tertarik mengembangkan kemampuan Laravel di lingkungan kerja nyata.',
            'catatan_admin' => 'Berkas lengkap dan sesuai persyaratan.', 'diverifikasi_oleh' => $admin->id,
            'created_at' => now()->subDays(60), 'updated_at' => now()->subDays(55),
        ]);
        Lamaran::create([
            'mahasiswa_id' => $diki->id, 'lowongan_id' => $lowUx->id, 'status' => 'diproses',
            'motivasi' => 'Saya ingin belajar desain antarmuka dari praktisi.',
            'created_at' => now()->subDays(10), 'updated_at' => now()->subDays(8),
        ]);
        $lamAhmad = Lamaran::create([
            'mahasiswa_id' => $ahmad->id, 'lowongan_id' => $lowWeb->id, 'status' => 'diterima',
            'motivasi' => 'Ingin menerapkan ilmu backend yang saya pelajari di kampus.',
            'diverifikasi_oleh' => $admin->id,
            'created_at' => now()->subDays(58), 'updated_at' => now()->subDays(54),
        ]);
        Lamaran::create([
            'mahasiswa_id' => $siti->id, 'lowongan_id' => $lowData->id, 'status' => 'diajukan',
            'motivasi' => 'Saya menyukai analisis data dan ingin berlatih membuat dashboard.',
            'created_at' => now()->subDays(2), 'updated_at' => now()->subDays(2),
        ]);

        // ---------- Penempatan + logbook ----------
        $pDiki = Penempatan::create([
            'lamaran_id' => $lamDiterima->id, 'mahasiswa_id' => $diki->id, 'mentor_id' => $mentor1->id,
            'tanggal_mulai' => now()->subDays(50)->toDateString(),
            'tanggal_selesai' => now()->subDays(50)->addMonths(4)->toDateString(),
        ]);
        $pAhmad = Penempatan::create([
            'lamaran_id' => $lamAhmad->id, 'mahasiswa_id' => $ahmad->id, 'mentor_id' => $mentor1->id,
            'tanggal_mulai' => now()->subDays(50)->toDateString(),
            'tanggal_selesai' => now()->subDays(50)->addMonths(4)->toDateString(),
        ]);

        $kegiatan = [
            'Pengenalan lingkungan kerja dan setup project Laravel di komputer kantor.',
            'Mempelajari struktur database aplikasi internal dan membaca dokumentasi.',
            'Membuat halaman daftar pelanggan lengkap dengan fitur pencarian.',
            'Memperbaiki bug validasi pada form pendaftaran.',
            'Membuat fitur ekspor laporan ke CSV.',
        ];
        foreach ([$pDiki, $pAhmad] as $penempatan) {
            foreach ($kegiatan as $i => $teks) {
                $tanggal = now()->subDays(12 - ($i * 2));
                if ($tanggal->isWeekend()) {
                    $tanggal = $tanggal->next('Monday');
                }
                $status = $i < 3 ? 'disetujui' : ($i === 3 ? 'revisi' : 'menunggu');
                $logbook = Logbook::create([
                    'penempatan_id' => $penempatan->id, 'tanggal' => $tanggal->toDateString(),
                    'jam_mulai' => '08:00', 'jam_selesai' => '16:00', 'kegiatan' => $teks,
                    'kendala' => $i === 3 ? 'Belum paham aturan validasi bersyarat.' : null, 'status' => $status,
                ]);
                if ($status !== 'menunggu') {
                    PersetujuanLogbook::create([
                        'logbook_id' => $logbook->id, 'mentor_id' => $mentor1->id, 'keputusan' => $status,
                        'catatan' => $status === 'revisi' ? 'Tolong jelaskan langkah perbaikan lebih rinci.' : 'Bagus, lanjutkan.',
                    ]);
                }
            }
        }
    }
}
