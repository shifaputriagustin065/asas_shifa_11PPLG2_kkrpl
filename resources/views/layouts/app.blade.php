<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - PPLG SMKN 4 Tasikmalaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html {
            scroll-behavior: smooth;
        }
        body {
            background-color: #eff6ff;
            color: #1e3a8a;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            margin: 0;
        }
        .navbar-custom {
            background-color: #1d6fa5;
        }
        .navbar-custom .navbar-brand,
        .navbar-custom .nav-link {
            color: #ffffff;
            font-weight: 600;
        }
        .navbar-custom .nav-link:hover,
        .navbar-custom .nav-link.active {
            color: #dbeafe;
        }
        main {
            flex: 1 0 auto;
            width: 100%;
        }
        footer {
            background-color: #dbeafe;
            color: #1e40af;
            width: 100%;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('halaman-depan') }}">My PPLG</a>
            <div class="d-flex gap-3">
                @php
                    $isAdminPage = request()->is('dashboard*', 'data-guru*', 'guru*', 'tentang*');$isBerandaUmum = request()->routeIs('halaman-depan', 'pplg.figma');
                @endphp

                @if ($isAdminPage)
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                       href="{{ route('dashboard') }}">Dashboard</a>
                    <a class="nav-link {{ request()->routeIs('data-guru', 'guru.*') ? 'active' : '' }}"
                       href="{{ route('data-guru') }}">Data Guru</a>
                    <a class="nav-link {{ request()->routeIs('tentang', 'tentang.*') ? 'active' : '' }}"
                       href="{{ route('tentang') }}">Tentang</a>
                @else
                    <a class="nav-link {{ $isBerandaUmum ? 'active' : '' }}"
                       href="{{ $isBerandaUmum ? '#section-beranda' : route('halaman-depan') }}">Dashboard</a>
                    <a class="nav-link"
                       href="{{ $isBerandaUmum ? '#section-data-guru' : route('halaman-depan') . '#section-data-guru' }}">Data Guru</a>
                    <a class="nav-link"
                       href="{{ $isBerandaUmum ? '#section-tentang' : route('halaman-depan') . '#section-tentang' }}">Tentang</a>
                @endif
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="text-center py-3">
        &copy; 2026 PPLG SMKN 4 Tasikmalaya. All Rights Reserved.
    </footer>

</body>
</html>