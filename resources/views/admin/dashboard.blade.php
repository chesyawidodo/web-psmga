@extends('layouts.dashboard')

@section('title', 'Dashboard Admin - PSM Gita Advayatva')
@section('page-title', 'Dashboard Admin')
@section('page-subtitle', 'Ringkasan proses penerimaan anggota PSM Gita Advayatva')

@section('content')
<div class="mb-4">
    <h3 style="color: #5C111E; font-weight: 800;">Selamat Datang, Admin</h3>
    <p class="text-muted mb-0">Pantau data pendaftar, jadwal seleksi, dan hasil penilaian secara terintegrasi.</p>
</div>

<!-- 4 Kartu Indikator -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card-psmga mb-0">
            <small class="text-muted fw-semibold">Total Pendaftar</small>
            <div class="stat-value" style="color: #5C111E;">{{ $total }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-psmga mb-0">
            <small class="text-muted fw-semibold">Menunggu Verifikasi</small>
            <div class="stat-value" style="color: #D97706;">{{ $menunggu }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-psmga mb-0">
            <small class="text-muted fw-semibold">Diterima (Lulus)</small>
            <div class="stat-value" style="color: #059669;">{{ $diterima }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-psmga mb-0">
            <small class="text-muted fw-semibold">Ditolak (Tidak Lulus)</small>
            <div class="stat-value" style="color: #DC2626;">{{ $ditolak }}</div>
        </div>
    </div>
</div>

<!-- Grafik Tren & Status -->
<div class="row g-4 mb-4">
    <div class="col-md-8">
        <div class="card-psmga h-100 mb-0">
            <h5 class="mb-3" style="color: #5C111E; font-weight: 700;">Tren Pendaftaran per Bulan</h5>
            <canvas id="chartTren" height="120"></canvas>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-psmga h-100 mb-0">
            <h5 class="mb-3" style="color: #5C111E; font-weight: 700;">Status Pendaftar</h5>
            <canvas id="chartStatus" height="190"></canvas>
            <div class="mt-3 text-center" style="font-size: 13px;">
                <span class="text-success fw-bold">Lulus: {{ $diterima }}</span> ·
                <span class="text-danger fw-bold">Tidak Lulus: {{ $ditolak }}</span> ·
                <span class="text-warning fw-bold">Menunggu: {{ $menunggu }}</span>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Aktivitas Terbaru -->
<div class="card-psmga">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0" style="color: #5C111E; font-weight: 700;">Aktivitas Terbaru</h5>
        <a href="{{ route('admin.pendaftar.index') }}" class="btn-outline-maroon btn-sm">Lihat Semua</a>
    </div>

    <div class="table-responsive">
        <table class="table-psmga">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Program Studi</th>
                    <th>Pilihan Suara</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($aktivitasTerbaru as $item)
                    @php
                        $hasilAkhir = $item->hasilSeleksi->first();
                        if ($hasilAkhir) {
                            $labelStatus = $hasilAkhir->status_hasil === 'lulus' ? 'Lulus' : 'Tidak Lulus';
                            $badgeClass  = $hasilAkhir->status_hasil === 'lulus' ? 'bg-diverifikasi' : 'bg-ditolak';
                        } else {
                            $labelStatus = $item->status_pendaftaran === 'menunggu'
                                ? 'Menunggu Verifikasi'
                                : ucfirst(str_replace('_', ' ', $item->status_pendaftaran));
                            $badgeClass  = 'bg-' . $item->status_pendaftaran;
                        }
                    @endphp
                    <tr>
                        <td class="fw-semibold">{{ $item->pengguna->nama ?? '-' }}</td>
                        <td>{{ $item->pengguna->nim ?? '-' }}</td>
                        <td>{{ $item->pengguna->program_studi ?? '-' }}</td>
                        <td>{{ $item->pilihan_suara }}</td>
                        <td>
                            <span class="badge-status {{ $badgeClass }}">
                                {{ $labelStatus }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data pendaftar masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const labelsTren = {!! json_encode($labels->count() ? $labels : ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun']) !!};
const dataTren = {!! json_encode($values->count() ? $values : [0, 0, 0, 0, 0, 0]) !!};

new Chart(document.getElementById('chartTren'), {
    type: 'line',
    data: {
        labels: labelsTren,
        datasets: [{
            label: 'Jumlah Pendaftar',
            data: dataTren,
            borderColor: '#5C111E',
            backgroundColor: 'rgba(92, 17, 30, 0.12)',
            tension: 0.35,
            fill: true,
            pointBackgroundColor: '#E09F3E',
            pointRadius: 5
        }]
    },
    options: { plugins: { legend: { display: false } } }
});

new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {
        labels: ['Lulus', 'Tidak Lulus', 'Menunggu', 'Dalam Seleksi'],
        datasets: [{
            data: [{{ $diterima }}, {{ $ditolak }}, {{ $menunggu }}, {{ $diverifikasi }}],
            backgroundColor: ['#059669', '#DC2626', '#E09F3E', '#5C111E']
        }]
    },
    options: { cutout: '68%', plugins: { legend: { display: false } } }
});
</script>
@endpush