<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Pintu masuk seeder: php artisan db:seed
 * URUTAN PENTING (data yang dirujuk harus dibuat lebih dulu):
 *   perusahaan -> akun (admin/mentor/mahasiswa) -> lowongan -> lamaran/penempatan/logbook -> informasi
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PerusahaanSeeder::class,
            UserSeeder::class,
            LowonganSeeder::class,
            KegiatanSeeder::class,
            InformasiSeeder::class,
        ]);
    }
}
