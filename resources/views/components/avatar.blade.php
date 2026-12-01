{{-- Foto profil bulat; bila belum ada foto, tampil inisial nama. Pakai: <x-avatar :user="$user" kelas="avatar-lg" /> --}}
@props(['user', 'kelas' => ''])
@if ($user->foto_url)
    <img src="{{ $user->foto_url }}" alt="Foto {{ $user->name }}" class="avatar {{ $kelas }}">
@else
    <span class="avatar {{ $kelas }}">{{ $user->inisial }}</span>
@endif
