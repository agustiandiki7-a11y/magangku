<?php

namespace App\Support;

use App\Models\RiwayatAktivitas;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class Sistem
{
    public static function catat(
        string $aksi,
        string $deskripsi
    ): void {
        RiwayatAktivitas::create([
            'user_id' => Auth::id(),
            'aksi' => $aksi,
            'deskripsi' => $deskripsi,
            'ip' => Request::ip(),
        ]);
    }

    public static function notifikasi(
        int $userId,
        string $judul,
        string $pesan,
        string $url
    ): void {
        Notifikasi::create([
            'user_id' => $userId,
            'judul' => $judul,
            'pesan' => $pesan,
            'url' => $url,
        ]);
    }
}
