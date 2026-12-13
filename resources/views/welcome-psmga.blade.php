@extends('layouts.public')

@section('title', 'Beranda - PSM Gita Advayatva')

@section('content')
<section class="hero-banner">
    <div class="hero-content">
        <div class="hero-eyebrow">PADUAN SUARA MAHASISWA</div>
        <h1>PSM GITA<br>ADVAYATVA</h1>
        <p class="hero-tagline">Ungkapkan Cinta dan Suara Hati</p>
        <p class="hero-desc">
            Ruang untuk bertumbuh, berkarya, dan menyatukan suara dalam harmoni
            bersama keluarga besar PSM Gita Advayatva UPN "Veteran" Jakarta.
        </p>
        <div class="d-flex gap-3 flex-wrap">
            <a href="{{ route('register') }}" class="btn-gold">Gabung Sekarang</a>
            <a href="{{ route('tentang') }}" class="btn-maroon" style="border: 1px solid rgba(255,255,255,0.3);">Pelajari Lebih Lanjut</a>
        </div>
    </div>

    <div class="hero-logo-box">
        <img src="{{ asset('images/logo-psmga.jpeg') }}" alt="Logo PSM Gita Advayatva">
    </div>
</section>

<section id="informasi" class="container my-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card-psmga h-100">
                <h5 style="color: #5C111E; font-weight: 700;">Vokal & Musik</h5>
                <p class="text-muted mb-0">Mengasah teknik vokal, kepekaan nada, dan musikalitas melalui pelatihan terarah.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-psmga h-100">
                <h5 style="color: #5C111E; font-weight: 700;">Kebersamaan</h5>
                <p class="text-muted mb-0">Membangun solidaritas, disiplin, dan kerja sama dalam tim paduan suara.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-psmga h-100">
                <h5 style="color: #5C111E; font-weight: 700;">Prestasi</h5>
                <p class="text-muted mb-0">Berkarya dan tampil di berbagai kesempatan, konser kampus, maupun kompetisi.</p>
            </div>
        </div>
    </div>
</section>
@endsection