<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard - PSM Gita Advayatva')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/psmga.css') }}">
    @stack('styles')
</head>
<body>

<div class="dashboard-wrapper">
    <!-- SIDEBAR MARUN -->
    <aside class="sidebar">
        <div>
            <div class="sidebar-brand">
                <img src="{{ asset('images/logo-psmga.jpeg') }}" alt="Logo">
                <span>PSM GITA<br>ADVAYATVA</span>
            </div>

            <div class="sidebar-label">MENU UTAMA</div>

            <ul class="sidebar-menu">
                @if(auth()->user()->peran === 'admin')
                    <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">◆ Dashboard</a></li>
                    <li><a href="{{ route('admin.pendaftar.index') }}" class="{{ request()->routeIs('admin.pendaftar.*') ? 'active' : '' }}">◇ Data Pendaftar</a></li>
                    <li><a href="{{ route('admin.jadwal.index') }}" class="{{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}">◇ Jadwal Seleksi</a></li>
                    <li><a href="{{ route('admin.pengumuman.index') }}" class="{{ request()->routeIs('admin.pengumuman.*') ? 'active' : '' }}">◇ Pengumuman</a></li>
                    <li><a href="{{ route('admin.penilaian.index') }}" class="{{ request()->routeIs('admin.penilaian.*') ? 'active' : '' }}">◇ Penilaian</a></li>
                    <li><a href="{{ route('admin.laporan.index') }}" class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">◇ Laporan</a></li>

                @elseif(auth()->user()->peran === 'mahasiswa')
                    <li><a href="{{ route('mahasiswa.dashboard') }}" class="{{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}">◆ Dashboard Saya</a></li>
                    <li><a href="{{ route('mahasiswa.profil.edit') }}" class="{{ request()->routeIs('mahasiswa.profil.*') ? 'active' : '' }}">◇ Biodata Saya</a></li>
                    <li><a href="{{ route('mahasiswa.pendaftaran.create') }}" class="{{ request()->routeIs('mahasiswa.pendaftaran.*') ? 'active' : '' }}">◇ Pendaftaran</a></li>
                    <li><a href="{{ route('mahasiswa.jadwal') }}" class="{{ request()->routeIs('mahasiswa.jadwal') ? 'active' : '' }}">◇ Jadwal Saya</a></li>
                    <li><a href="{{ route('mahasiswa.pengumuman') }}" class="{{ request()->routeIs('mahasiswa.pengumuman') ? 'active' : '' }}">◇ Pengumuman</a></li>

                @elseif(auth()->user()->peran === 'penguji')
                    <li><a href="{{ route('penguji.dashboard') }}" class="{{ request()->routeIs('penguji.dashboard') ? 'active' : '' }}">◆ Dashboard</a></li>
                    <li><a href="{{ route('penguji.penilaian.index') }}" class="{{ request()->routeIs('penguji.penilaian.*') ? 'active' : '' }}">◇ Penilaian Peserta</a></li>
                @endif
            </ul>
        </div>

        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout-sidebar">↪ Keluar</button>
            </form>
        </div>
    </aside>

    <!-- AREA UTAMA KANAN -->
    <div class="main-area">
        <header class="topbar-dashboard">
            <div class="topbar-title">
                <h2>@yield('page-title', 'Dashboard')</h2>
                <p>@yield('page-subtitle', 'Sistem Penerimaan Anggota Baru PSM Gita Advayatva')</p>
            </div>
            <div class="role-badge">
                {{ auth()->user()->peran }} · {{ auth()->user()->nama }}
            </div>
        </header>

        <div class="content-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>