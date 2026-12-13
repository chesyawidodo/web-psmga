@extends('layouts.dashboard')

@section('title', 'Dashboard Mahasiswa - PSM Gita Advayatva')
@section('page-title', 'Dashboard Mahasiswa')
@section('page-subtitle', 'Informasi pendaftaran dan proses seleksi Anda')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h3 style="color: #5C111E; font-weight: 800;">Halo, {{ $user->nama }}!</h3>
        <p class="text-muted mb-0">Selamat datang di portal penerimaan anggota PSM Gita Advayatva.</p>
    </div>
    <a href="{{ route('mahasiswa.profil.edit') }}" class="btn-outline-maroon">✎ Edit Biodata Akun</a>
</div>

<!-- 3 Kartu Status -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card-psmga h-100 mb-0">
            <small class="text-muted fw-semibold">Status Pendaftaran</small>
            @if(!$pendaftaran)
                <div class="stat-value text-danger" style="font-size: 24px;">Belum Mengisi</div>
                <small class="text-muted">Silakan isi formulir pendaftaran</small>
            @elseif($pendaftaran->status_pendaftaran === 'diverifikasi')
                <div class="stat-value text-success" style="font-size: 24px;">Terverifikasi</div>
                <small class="text-muted">Data telah diperiksa panitia</small>
            @elseif($pendaftaran->status_pendaftaran === 'perlu_perbaikan')
                <div class="stat-value text-warning" style="font-size: 24px;">Perlu Perbaikan</div>
                <small class="text-muted">Periksa kembali data formulir Anda</small>
            @else
                <div class="stat-value text-warning" style="font-size: 24px;">Menunggu Verifikasi</div>
                <small class="text-muted">Formulir sedang diperiksa admin</small>
            @endif
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-psmga h-100 mb-0">
            <small class="text-muted fw-semibold">Jadwal Tersedia</small>
            <div class="stat-value" style="color: #5C111E;">{{ $jumlahJadwal }}</div>
            <small class="text-muted">Jadwal yang sudah dipublikasikan</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-psmga h-100 mb-0">
            <small class="text-muted fw-semibold">Pengumuman</small>
            @if($pengumumanAktif && now()->greaterThanOrEqualTo($pengumumanAktif->tanggal_publikasi))
                <div class="stat-value text-success" style="font-size: 24px;">Terbuka</div>
                <small class="text-muted">Silakan cek menu Pengumuman</small>
            @else
                <div class="stat-value" style="color: #92400E; font-size: 24px;">Tertutup</div>
                <small class="text-muted">Menunggu waktu pembukaan</small>
            @endif
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Kolom Kiri: Progress Pendaftaran -->
    <div class="col-md-6">
        <div class="card-psmga h-100">
            <h5 class="mb-4" style="color: #5C111E; font-weight: 700;">Progress Pendaftaran</h5>

            <div class="d-flex align-items-center gap-3 mb-3">
                <span class="badge rounded-circle p-2" style="background: #F7ECEE; color: #5C111E; width: 34px; height: 34px;">01</span>
                <div>
                    <div class="fw-bold">Akun Dibuat</div>
                    <small class="text-success fw-semibold">Selesai</small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3 mb-3">
                <span class="badge rounded-circle p-2" style="background: #F7ECEE; color: #5C111E; width: 34px; height: 34px;">02</span>
                <div>
                    <div class="fw-bold">Data Pendaftaran</div>
                    @if($pendaftaran)
                        <small class="text-success fw-semibold">Selesai ({{ $pendaftaran->pilihan_suara }})</small>
                    @else
                        <a href="{{ route('mahasiswa.pendaftaran.create') }}" class="text-danger fw-semibold" style="font-size: 13px;">Belum diisi — Klik untuk mengisi</a>
                    @endif
                </div>
            </div>

            <div class="d-flex align-items-center gap-3 mb-3">
                <span class="badge rounded-circle p-2" style="background: #F7ECEE; color: #5C111E; width: 34px; height: 34px;">03</span>
                <div>
                    <div class="fw-bold">Verifikasi Panitia</div>
                    @if($pendaftaran && $pendaftaran->status_pendaftaran === 'diverifikasi')
                        <small class="text-success fw-semibold">Selesai</small>
                    @else
                        <small class="text-warning fw-semibold">Menunggu</small>
                    @endif
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <span class="badge rounded-circle p-2" style="background: #F7ECEE; color: #5C111E; width: 34px; height: 34px;">04</span>
                <div>
                    <div class="fw-bold">Wawancara & Audisi</div>
                    <small class="text-muted fw-semibold">{{ $jumlahJadwal > 0 ? 'Jadwal Tersedia' : 'Menunggu Jadwal' }}</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Informasi Penting -->
    <div class="col-md-6">
        <div class="card-psmga h-100">
            <h5 class="mb-3" style="color: #5C111E; font-weight: 700;">Informasi Penting</h5>
            <p class="text-muted" style="font-size: 14px; line-height: 1.6;">
                Jadwal wawancara dan audisi akan muncul pada menu <strong>Jadwal Saya</strong> setelah panitia mempublikasikannya. Pastikan kamu memeriksa halaman ini secara berkala.
            </p>

            <div class="p-3 rounded-3 mt-3" style="background-color: #FEF3C7; border: 1px solid #FDE68A;">
                <div class="fw-bold" style="color: #92400E;">Status Pengumuman Seleksi</div>
                <p class="mb-2 mt-1" style="font-size: 13px; color: #78350F;">
                    Countdown akan ditampilkan di halaman pengumuman ketika panitia sudah menentukan waktu rilis resmi.
                </p>
                <a href="{{ route('mahasiswa.pengumuman') }}" class="btn btn-sm btn-maroon">Lihat Halaman Pengumuman</a>
            </div>
        </div>
    </div>
</div>
@endsection