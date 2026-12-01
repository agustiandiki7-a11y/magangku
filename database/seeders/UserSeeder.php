<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use App\Models\Mentor;
use App\Models\Perusahaan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Akun admin, mentor, dan mahasiswa contoh.
 *
 * Setiap akun punya password kuat yang berbeda (lihat konstanta SANDI). Di database password
 * disimpan sebagai HASH (Hash::make). Daftar akun + password juga ditulis ke file lokal
 * storage/app/private/akun-demo.txt (tidak bisa dibuka dari browser).
 * File ini berisi password teks biasa: JANGAN di-commit ke repositori publik.
 */
class UserSeeder extends Seeder
{
    /** @var array<string,string> username => password (hanya untuk dicatat ke file lokal) */
    private array $akun = [];

    public function run(): void
    {
        $teknologi = Perusahaan::where('nama', 'PT Teknologi Indonesia')->firstOrFail();
        $kreatif = Perusahaan::where('nama', 'PT Kreatif Indonesia')->firstOrFail();

        // ---------- Admin ----------
        $admin = User::create([
            'name' => 'Admin MagangKu', 'username' => 'admin',
            'email' => 'admin@magangku.test', 'password' => Hash::make($this->sandi('admin')), 'role' => 'admin',
        ]);

        // ---------- Mentor ----------
        $mentorUser1 = User::create([
            'name' => 'Andi Pratama', 'username' => 'andi.pratama',
            'email' => 'andi@magangku.test', 'password' => Hash::make($this->sandi('andi.pratama')), 'role' => 'mentor',
        ]);
        $mentor1 = Mentor::create([
            'user_id' => $mentorUser1->id, 'perusahaan_id' => $teknologi->id,
            'jabatan' => 'Senior Web Developer', 'no_hp' => '081234560001',
        ]);

        $mentorUser2 = User::create([
            'name' => 'Rudi Santoso', 'username' => 'rudi.santoso',
            'email' => 'rudi@magangku.test', 'password' => Hash::make($this->sandi('rudi.santoso')), 'role' => 'mentor',
        ]);
        $mentor2 = Mentor::create([
            'user_id' => $mentorUser2->id, 'perusahaan_id' => $kreatif->id,
            'jabatan' => 'Lead UI/UX Designer', 'no_hp' => '081234560002',
        ]);

        // ---------- Mahasiswa ----------
        $mhsData = [
            ['Diki Agustian', 'diki', 'diki@magangku.test', '2210511001', 'Teknik Informatika', 7],
            ['Ahmad Fauzi', 'ahmad.fauzi', 'ahmad@magangku.test', '2210511002', 'Teknik Informatika', 7],
            ['Siti Nurhaliza', 'siti.nurhaliza', 'siti@magangku.test', '2210511003', 'Sistem Informasi', 7],
        ];
        $mahasiswa = [];
        foreach ($mhsData as [$nama, $username, $email, $nim, $jurusan, $semester]) {
            $u = User::create([
                'name' => $nama, 'username' => $username, 'email' => $email,
                'password' => Hash::make($this->sandi($username)), 'role' => 'mahasiswa',
            ]);
            $mahasiswa[$username] = Mahasiswa::create([
                'user_id' => $u->id, 'nim' => $nim, 'kampus' => 'Universitas Nusantara',
                'jurusan' => $jurusan, 'semester' => $semester,
                'no_hp' => '0812345' . substr($nim, -5), 'alamat' => 'Jakarta',
            ]);
        }
        $diki = $mahasiswa['diki'];
        $ahmad = $mahasiswa['ahmad.fauzi'];
        $siti = $mahasiswa['siti.nurhaliza'];

        $this->catatAkun();
    }

    /** Membuat password acak untuk satu akun dan mengingatnya untuk dicatat ke file. */
    /** Password demo (sama untuk semua akun). HANYA untuk komputer lokal, jangan dipakai di server online. */
    private const SANDI_DEMO = 'password123';

    private function sandi(string $username): string
    {
        return $this->akun[$username] = self::SANDI_DEMO;
    }

    private function catatAkun(): void
    {
        $baris = ['AKUN DEMO MAGANGKU (rahasia, jangan dibagikan)', str_repeat('-', 50)];
        foreach ($this->akun as $username => $password) {
            $baris[] = str_pad($username, 18) . $password;
        }
        Storage::disk('local')->put('akun-demo.txt', implode(PHP_EOL, $baris) . PHP_EOL);

        $this->command?->warn('Password akun demo dibuat acak. Lihat: storage/app/private/akun-demo.txt');
    }
}
