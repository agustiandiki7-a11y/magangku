
<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
<body class="d-flex flex-column min-vh-100">

    {{-- Navbar --}}
    @include('partials.publik.navbar')

    {{-- Konten halaman --}}
    <main class="flex-grow-1">
        @hasSection('banner')
            <div class="page-banner">
                <div class="container">
                    @yield('banner')
                </div>
            </div>
        @endif

        @yield('konten')
    </main>

    {{-- Footer --}}
    @include('partials.publik.footer')

    @include('partials.scripts')
</body>
</html>
