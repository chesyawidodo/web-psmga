@extends('layouts.public')

@section('title', 'Tentang Kami - PSM Gita Advayatva')

@section('content')
<section class="container my-5">
    <div class="row align-items-center g-4 mb-5">
        <div class="col-md-7">
            <div style="color: #E09F3E; font-weight: 700; font-size: 13px; letter-spacing: 1px;">TENTANG KAMI</div>
            <h1 style="color: #5C111E; font-weight: 800; font-size: 38px;">Mengenal PSM Gita Advayatva</h1>
            <p style="font-size: 16px; line-height: 1.7; color: #4A3B3D;">
                PSM Gita Advayatva merupakan Unit Kegiatan Mahasiswa paduan suara di
                UPN "Veteran" Jakarta yang menjadi wadah bagi mahasiswa untuk
                mengembangkan bakat, kreativitas, dan kecintaan terhadap seni suara.
            </p>
            <a href="{{ route('register') }}" class="btn-maroon mt-2">Daftar Anggota Baru</a>
        </div>
        <div class="col-md-5 text-center">
            <div class="card-psmga d-inline-block p-4">
                <img src="{{ asset('images/logo-psmga.jpeg') }}" alt="Logo PSMGA" style="width: 220px; border-radius: 12px;">
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card-psmga h-100">
                <h5 style="color: #5C111E; font-weight: 700;">Visi</h5>
                <p class="text-muted mb-0">Menjadi wadah pengembangan seni paduan suara yang berprestasi dan berkarakter.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-psmga h-100">
                <h5 style="color: #5C111E; font-weight: 700;">Misi</h5>
                <p class="text-muted mb-0">Mengembangkan kualitas vokal, disiplin, kebersamaan, dan apresiasi musik.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-psmga h-100">
                <h5 style="color: #5C111E; font-weight: 700;">Kegiatan</h5>
                <p class="text-muted mb-0">Latihan rutin, audisi anggota, penampilan acara kampus, dan kompetisi paduan suara.</p>
            </div>
        </div>
    </div>
</section>
@endsection