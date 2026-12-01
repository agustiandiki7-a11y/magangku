<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'jenis_kelamin',
        'username',
        'email',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relasi ke data mahasiswa.
     */
    public function mahasiswa(): HasOne
    {
        return $this->hasOne(Mahasiswa::class);
    }

    /**
     * Relasi ke data mentor.
     */
    public function mentor(): HasOne
    {
        return $this->hasOne(Mentor::class);
    }

    /**
     * Relasi ke notifikasi.
     */
    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class);
    }

    /**
     * Pemeriksaan role admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Pemeriksaan role mahasiswa.
     */
    public function isMahasiswa(): bool
    {
        return $this->role === 'mahasiswa';
    }

    /**
     * Pemeriksaan role mentor.
     */
    public function isMentor(): bool
    {
        return $this->role === 'mentor';
    }

    /**
     * Menentukan route dashboard berdasarkan role.
     */
    public function dashboardRoute(): string
    {
        return match ($this->role) {
            'admin' => 'admin.dashboard',
            'mentor' => 'mentor.dashboard',
            'mahasiswa' => 'mahasiswa.dashboard',
            default => 'login',
        };
    }

    /**
     * Mengambil inisial nama pengguna.
     */
    public function getInisialAttribute(): string
    {
        $kata = preg_split('/\s+/', trim($this->name));

        $huruf = mb_substr($kata[0] ?? '', 0, 1);

        if (count($kata) > 1) {
            $huruf .= mb_substr($kata[1], 0, 1);
        }

        return mb_strtoupper($huruf);
    }

    /**
     * Menghitung notifikasi yang belum dibaca.
     */
    public function jumlahNotifikasiBaru(): int
    {
        return $this->notifikasi()
            ->whereNull('dibaca_pada')
            ->count();
    }
}
