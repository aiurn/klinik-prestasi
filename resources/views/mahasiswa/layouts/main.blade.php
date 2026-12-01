
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') | Klinik Prestasi</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    {{-- Boxicons --}}
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css"
          rel="stylesheet">

    {{-- CSS Mahasiswa --}}
    <link rel="stylesheet" href="{{ asset('mahasiswa/css/main.css') }}">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> --}}

    {{-- CSS tambahan dari halaman --}}
    @stack('styles')
</head>

<body>

    {{-- SIDEBAR --}}
    @include('mahasiswa.partials.sidebar')

    {{-- NAVBAR --}}
    @include('mahasiswa.partials.navbar')

    {{-- LATAR GELAP (hanya tampil di layar kecil saat menu terbuka) --}}
    <div class="sidebar_backdrop" id="sidebarBackdrop"></div>

    {{-- KONTEN HALAMAN --}}
    <main class="main_content">
        @yield('content')
    </main>

    {{-- JAVASCRIPT MAHASISWA --}}
    <script src="{{ asset('mahasiswa/js/main.js') }}" defer></script>

    {{-- JavaScript tambahan dari halaman --}}
    @stack('scripts')

</body>

</html>
