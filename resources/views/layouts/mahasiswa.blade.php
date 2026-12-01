<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head', ['peran' => ''])
</head>
<body>
{{-- Layout utama MAHASISWA. Halaman lain memakai: @extends('layouts.mahasiswa') + @section('konten') --}}
<div class="app">
    @include('partials.mahasiswa.sidebar')

    <div class="main">
        @include('partials.mahasiswa.navbar')
        <div class="content">
            <x-alert />
            @yield('konten')
        </div>
    </div>
</div>
@include('partials.scripts')
@stack('scripts')
</body>
</html>
