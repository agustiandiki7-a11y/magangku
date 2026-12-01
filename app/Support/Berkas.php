<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class Berkas
{
    public static function aturanFoto(): array
    {
        return [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048',
        ];
    }

    public static function foto(
        Request $request,
        string $folder,
        ?string $fotoLama = null
    ): array {
        if ($request->boolean('hapus_foto')) {
            self::hapus($fotoLama);

            return ['foto' => null];
        }

        if (! $request->hasFile('foto')) {
            return [];
        }

        $fotoBaru = $request->file('foto')
            ->store($folder, 'public');

        self::hapus($fotoLama);

        return ['foto' => $fotoBaru];
    }

    public static function hapus(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
