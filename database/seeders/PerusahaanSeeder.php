<?php

namespace Database\Seeders;

use App\Models\Perusahaan;
use Illuminate\Database\Seeder;

/** Data perusahaan mitra. Dijalankan paling awal karena mentor dan lowongan membutuhkannya. */
class PerusahaanSeeder extends Seeder
{
    public function run(): void
    {
        Perusahaan::create([
            'nama' => 'PT Teknologi Indonesia', 'bidang' => 'Teknologi Informasi', 'kota' => 'Jakarta',
            'alamat' => 'Jl. Jenderal Sudirman No. 10, Jakarta Selatan',
            'deskripsi' => 'Perusahaan pengembang perangkat lunak dan layanan digital untuk korporasi.',
            'website' => 'https://teknologi-indonesia.example',
        ]);
        Perusahaan::create([
            'nama' => 'PT Kreatif Indonesia', 'bidang' => 'Desain & Kreatif', 'kota' => 'Jakarta',
            'alamat' => 'Jl. Kemang Raya No. 25, Jakarta Selatan',
            'deskripsi' => 'Studio desain produk digital dan branding.',
        ]);
        Perusahaan::create([
            'nama' => 'PT Data Solusi', 'bidang' => 'Data & Analitik', 'kota' => 'Bandung',
            'alamat' => 'Jl. Asia Afrika No. 8, Bandung',
            'deskripsi' => 'Konsultan analitik data dan business intelligence.',
        ]);
        Perusahaan::create([
            'nama' => 'PT Maju Bersama', 'bidang' => 'Manufaktur', 'kota' => 'Surabaya',
            'alamat' => 'Kawasan Industri Rungkut, Surabaya',
            'deskripsi' => 'Perusahaan manufaktur komponen otomotif.',
        ]);
    }
}
