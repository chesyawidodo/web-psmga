@extends('layouts.dashboard')

@section('title', 'Jadwal Saya - PSM Gita Advayatva')
@section('page-title', 'Jadwal Saya')
@section('page-subtitle', 'Jadwal seleksi yang telah dipublikasikan panitia')

@section('content')
<div class="card-psmga">
    <h4 style="color: #5C111E; font-weight: 800;">Jadwal Seleksi Saya</h4>
    <p class="text-muted mb-4">Periksa tanggal, waktu, dan lokasi seleksi yang harus kamu hadiri.</p>

    @forelse($jadwals as $jadwal)
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 p-3 mb-3 rounded-3" style="border: 1px solid #E8DCDD; background: #FFFFFF;">
            <div class="d-flex align-items-center gap-3">
                <div class="text-center text-white rounded-3 p-2" style="background: #5C111E; min-width: 72px;">
                    <div style="font-size: 22px; font-weight: 800; line-height: 1;">{{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d') }}</div>
                    <small class="text-uppercase" style="font-size: 11px;">{{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('M Y') }}</small>
                </div>

                <div>
                    <h5 class="mb-1 fw-bold" style="color: #5C111E;">{{ $jadwal->jenis_seleksi }}</h5>
                    <div class="text-muted" style="font-size: 13.5px;">
                        <strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d F Y') }} ·
                        <strong>Waktu:</strong> {{ substr($jadwal->waktu_mulai, 0, 5) }} - {{ substr($jadwal->waktu_selesai, 0, 5) }} ·
                        <strong>Lokasi:</strong> {{ $jadwal->lokasi }}
                    </div>
                </div>
            </div>

            <span class="badge-status bg-dipublikasikan">Dipublikasikan</span>
        </div>
    @empty
        <div class="p-4 text-center rounded-3" style="background: #FAF7F5;">
            <h6 class="fw-bold" style="color: #5C111E;">Belum melihat jadwal?</h6>
            <p class="text-muted mb-0">Jadwal yang belum dipublikasikan oleh panitia tidak akan ditampilkan pada halaman ini.</p>
        </div>
    @endforelse
</div>
@endsection