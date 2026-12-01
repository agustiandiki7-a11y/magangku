<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head', ['peran' => 'Admin '])
</head>
<body>
{{-- Layout utama ADMIN. Halaman admin lain memakai: @extends('layouts.admin') + @section('konten') --}}
<div class="app">
    @include('partials.admin.sidebar')

    <div class="main">
        @include('partials.admin.navbar')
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
