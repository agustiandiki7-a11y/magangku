<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head', ['peran' => 'Mentor '])
</head>
<body>
{{-- Layout utama MENTOR. Halaman lain memakai: @extends('layouts.mentor') + @section('konten') --}}
<div class="app">
    @include('partials.mentor.sidebar')

    <div class="main">
        @include('partials.mentor.navbar')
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
