<?php

namespace Database\Seeders;

use App\Models\Lowongan;
use App\Models\Perusahaan;
use Illuminate\Database\Seeder;

/** Lowongan magang contoh (foto dikelola admin lewat halaman Lowongan, bukan lewat seeder). */
class LowonganSeeder extends Seeder
{
    public function run(): void
    {
        $teknologi = Perusahaan::where('nama', 'PT Teknologi Indonesia')->firstOrFail();
        $kreatif = Perusahaan::where('nama', 'PT Kreatif Indonesia')->firstOrFail();
        $solusi = Perusahaan::where('nama', 'PT Data Solusi')->firstOrFail();
        $maju = Perusahaan::where('nama', 'PT Maju Bersama')->firstOrFail();

        Lowongan::create([
            'perusahaan_id' => $teknologi->id, 'judul' => 'Web Developer Intern', 'bidang' => 'Teknologi Informasi',
            'lokasi' => 'Jakarta', 'durasi_bulan' => 4, 'kuota' => 3,
            'deskripsi' => "Membantu tim membangun dan memelihara aplikasi web internal memakai PHP/Laravel dan MySQL.\nBekerja bersama senior developer dengan code review rutin.",
            'persyaratan' => "Mahasiswa semester 5 ke atas\nMemahami dasar PHP dan SQL\nMampu bekerja dalam tim",
            'batas_daftar' => now()->addMonths(2),
        ]);
        Lowongan::create([
            'perusahaan_id' => $kreatif->id, 'judul' => 'UI/UX Designer Intern', 'bidang' => 'Desain & Kreatif',
            'lokasi' => 'Jakarta', 'durasi_bulan' => 3, 'kuota' => 2,
            'deskripsi' => "Membuat wireframe, prototipe, dan desain antarmuka untuk produk digital klien.\nMengikuti riset pengguna sederhana.",
            'persyaratan' => "Menguasai Figma\nMemiliki portofolio desain\nMemahami prinsip dasar UX",
            'batas_daftar' => now()->addMonths(1),
        ]);
        Lowongan::create([
            'perusahaan_id' => $solusi->id, 'judul' => 'Data Analyst Intern', 'bidang' => 'Data & Analitik',
            'lokasi' => 'Bandung', 'durasi_bulan' => 6, 'kuota' => 2,
            'deskripsi' => 'Membersihkan data, membuat dashboard, dan menyusun laporan analitik mingguan.',
            'persyaratan' => "Memahami SQL dan Excel\nDiutamakan paham Python atau Power BI",
            'batas_daftar' => now()->addMonths(2),
        ]);
        Lowongan::create([
            'perusahaan_id' => $maju->id, 'judul' => 'Staf Administrasi Produksi', 'bidang' => 'Manufaktur',
            'lokasi' => 'Surabaya', 'durasi_bulan' => 3, 'kuota' => 1,
            'deskripsi' => 'Membantu pencatatan produksi harian dan pengarsipan dokumen.',
            'persyaratan' => 'Teliti dan terbiasa memakai Microsoft Office',
            'batas_daftar' => now()->addDays(20),
        ]);
        Lowongan::create([
            'perusahaan_id' => $teknologi->id, 'judul' => 'Mobile App Developer Intern', 'bidang' => 'Teknologi Informasi',
            'lokasi' => 'Jakarta', 'durasi_bulan' => 4, 'kuota' => 2,
            'deskripsi' => 'Mengembangkan fitur aplikasi Android bersama tim mobile.',
            'persyaratan' => 'Paham dasar Kotlin atau Flutter',
            'batas_daftar' => now()->addMonths(1),
        ]);
        Lowongan::create([
            'perusahaan_id' => $kreatif->id, 'judul' => 'Content Creator Intern', 'bidang' => 'Desain & Kreatif',
            'lokasi' => 'Jakarta', 'durasi_bulan' => 3, 'kuota' => 1,
            'deskripsi' => 'Membuat konten media sosial dan materi promosi.',
            'persyaratan' => 'Kreatif dan menguasai editing dasar',
            'batas_daftar' => now()->subDays(5), 'status' => 'tutup',
        ]);
    }
}
