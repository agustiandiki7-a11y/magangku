<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Menambah kolom jenis_kelamin pada tabel profil mahasiswa.
 * Aman dijalankan di database yang sudah berisi data: kolom boleh kosong (NULL) dan hanya dibuat bila belum ada.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('mahasiswa', 'jenis_kelamin')) {
            Schema::table('mahasiswa', function (Blueprint $table) {
                $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable()->after('nim');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('mahasiswa', 'jenis_kelamin')) {
            Schema::table('mahasiswa', function (Blueprint $table) {
                $table->dropColumn('jenis_kelamin');
            });
        }
    }
};
