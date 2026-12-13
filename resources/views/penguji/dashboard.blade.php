@extends('layouts.dashboard')

@section('title', 'Dashboard Penguji - PSM Gita Advayatva')
@section('page-title', 'Dashboard Penguji')
@section('page-subtitle', 'Ringkasan jadwal seleksi dan penilaian calon anggota')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card-psmga mb-0">
            <small class="text-muted fw-semibold">Peserta Terverifikasi</small>
            <div class="stat-value" style="color: #5C111E;">{{ $pesertaTerverifikasi }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-psmga mb-0">
            <small class="text-muted fw-semibold">Jadwal Aktif</small>
            <div class="stat-value" style="color: #D97706;">{{ $jumlahJadwal }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-psmga mb-0">
            <small class="text-muted fw-semibold">Penilaian Tersimpan</small>
            <div class="stat-value" style="color: #059669;">{{ $sudahDinilai }}</div>
        </div>
    </div>
</div>

<div class="card-psmga">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0" style="color: #5C111E; font-weight: 700;">Jadwal Audisi & Wawancara</h5>
        <a href="{{ route('penguji.penilaian.index') }}" class="btn-maroon">Mulai Penilaian Peserta →</a>
    </div>

    <table class="table-psmga">
        <thead>
            <tr>
                <th>Tahap Seleksi</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Lokasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jadwals as $j)
                <tr>
                    <td class="fw-bold">{{ $j->jenis_seleksi }}</td>
                    <td>{{ \Carbon\Carbon::parse($j->tanggal)->translatedFormat('d F Y') }}</td>
                    <td>{{ substr($j->waktu_mulai, 0, 5) }} - {{ substr($j->waktu_selesai, 0, 5) }}</td>
                    <td>{{ $j->lokasi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-3">Belum ada jadwal seleksi dipublikasikan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection