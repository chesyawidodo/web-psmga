<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PSM Gita Advayatva - UPN "Veteran" Jakarta')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/psmga.css') }}">
</head>
<body>

<header class="public-navbar">
    <a href="{{ route('home') }}" class="brand-box">
        <img src="{{ asset('images/logo-psmga.jpeg') }}" alt="Logo PSMGA">
        <div class="brand-text">
            <h4>PSM GITA ADVAYATVA</h4>
            <small>UPN "VETERAN" JAKARTA</small>
        </div>
    </a>

    <nav class="public-nav-links">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
        <a href="{{ route('tentang') }}" class="{{ request()->routeIs('tentang') ? 'active' : '' }}">Tentang Kami</a>
        <a href="{{ route('home') }}#informasi">Informasi</a>
        <a href="{{ route('home') }}#kontak">Kontak</a>

        @auth
            @if(auth()->user()->peran === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="btn-maroon">Dashboard Admin</a>
            @elseif(auth()->user()->peran === 'penguji')
                <a href="{{ route('penguji.dashboard') }}" class="btn-maroon">Dashboard Penguji</a>
            @else
                <a href="{{ route('mahasiswa.dashboard') }}" class="btn-maroon">Dashboard Saya</a>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn-maroon">Masuk</a>
        @endauth
    </nav>
</header>

<main>
    @yield('content')
</main>

<footer id="kontak" class="text-center py-4 mt-5" style="border-top: 1px solid #E8DCDD; background: #FFFFFF; color: #6E5D60; font-size: 13.5px;">
    <strong>UKM Paduan Suara Mahasiswa Gita Advayatva</strong> · UPN "Veteran" Jakarta<br>
    Sekretariat UKM Kampus Pondok Labu, Jakarta Selatan · Email: psmga@upnvj.ac.id<br>
    <small>© {{ date('Y') }} PSM Gita Advayatva. Seluruh hak cipta dilindungi.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>