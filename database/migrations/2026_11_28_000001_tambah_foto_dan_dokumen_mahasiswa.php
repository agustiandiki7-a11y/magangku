<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration BARU (migration lama tidak diubah supaya database yang sudah ada tetap aman).
 *  1. Kolom `foto` di lowongan, perusahaan, dan users (hanya menyimpan PATH file, bukan filenya).
 *  2. Tabel `dokumen_mahasiswa`: CV, sertifikat, surat lamaran, dokumen persyaratan milik mahasiswa.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lowongan', function (Blueprint $table) {
            $table->string('foto')->nullable()->after('persyaratan');
        });

        Schema::table('perusahaan', function (Blueprint $table) {
            $table->string('foto')->nullable()->after('website');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('foto')->nullable();
        });

        Schema::create('dokumen_mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
            $table->enum('jenis', ['cv', 'sertifikat', 'surat_lamaran', 'persyaratan'])->index();
            $table->string('judul')->nullable();   // mis. "Sertifikat Laravel Dasar"
            $table->string('path');                // lokasi file di Storage public (storage/app/public)
            $table->string('nama_asli');
            $table->unsignedInteger('ukuran')->default(0); // byte
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_mahasiswa');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('foto'));
        Schema::table('perusahaan', fn (Blueprint $t) => $t->dropColumn('foto'));
        Schema::table('lowongan', fn (Blueprint $t) => $t->dropColumn('foto'));
    }
};
