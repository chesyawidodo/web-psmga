@extends('layouts.dashboard')

@section('title', 'Laporan Analitik - PSM Gita Advayatva')
@section('page-title', 'Laporan Analitik')
@section('page-subtitle', 'Analisis data pendaftaran dan evaluasi penerimaan anggota')

@section('content')
<!-- Filter Periode, Tahap & Tombol Cetak PDF -->
<div class="card-psmga">
    <form method="GET" action="{{ route('admin.laporan.index') }}" class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label fw-semibold">Dari Tanggal</label>
            <input type="date" name="awal" value="{{ $awal }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label fw-semibold">Sampai Tanggal</label>
            <input type="date" name="akhir" value="{{ $akhir }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label fw-semibold">Tahap Penilaian</label>
            <select name="tahap" class="form-select">
                <option value="semua" {{ ($tahap ?? 'semua') === 'semua' ? 'selected' : '' }}>Semua Tahap (Gabungan)</option>
                <option value="audisi" {{ ($tahap ?? '') === 'audisi' ? 'selected' : '' }}>Khusus Audisi</option>
                <option value="wawancara" {{ ($tahap ?? '') === 'wawancara' ? 'selected' : '' }}>Khusus Wawancara</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn-maroon w-50">Filter</button>
            <a href="{{ route('admin.laporan.pdf', ['awal' => $awal, 'akhir' => $akhir, 'tahap' => $tahap ?? 'semua']) }}" target="_blank" class="btn-outline-maroon w-50 text-center">
                Cetak PDF
            </a>
        </div>
    </form>
</div>

<!-- 4 Kartu Statistik -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card-psmga mb-0 h-100">
            <small class="text-muted fw-semibold">Jumlah Pendaftar</small>
            <div class="stat-value" style="color: #5C111E;">{{ $totalPendaftar }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-psmga mb-0 h-100">
            <small class="text-muted fw-semibold">
                Rata-rata Nilai
                @if(($tahap ?? 'semua') === 'audisi')
                    (Audisi)
                @elseif(($tahap ?? 'semua') === 'wawancara')
                    (Wawancara)
                @else
                    (Gabungan)
                @endif
            </small>
            <div class="stat-value" style="color: #059669;">{{ number_format($rataRataNilai, 2, ',', '.') }}</div>
            <small class="text-muted d-block mt-1" style="font-size: 12px;">
                Audisi: <strong>{{ number_format($rataAudisi ?? 0, 2, ',', '.') }}</strong> ·
                Wawancara: <strong>{{ number_format($rataWawancara ?? 0, 2, ',', '.') }}</strong>
            </small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-psmga mb-0 h-100">
            <small class="text-muted fw-semibold">Lolos Seleksi</small>
            <div class="stat-value" style="color: #D97706;">{{ $lolosSeleksi }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-psmga mb-0 h-100">
            <small class="text-muted fw-semibold">Tingkat Kelulusan</small>
            <div class="stat-value" style="color: #5C111E;">{{ $tingkatKelulusan }}%</div>
        </div>
    </div>
</div>

<!-- Grafik Tren & Komposisi Prodi -->
<div class="row g-4 mb-4">
    <div class="col-md-7">
        <div class="card-psmga h-100 mb-0">
            <h5 class="mb-3" style="color: #5C111E; font-weight: 700;">Tren Pendaftar Bulanan</h5>
            <canvas id="chartLaporanTren" height="130"></canvas>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card-psmga h-100 mb-0">
            <h5 class="mb-3" style="color: #5C111E; font-weight: 700;">Komposisi Program Studi</h5>
            @forelse($komposisiProdi as $prodi)
                @php
                    $persen = $totalPendaftar > 0 ? round(($prodi->total / $totalPendaftar) * 100) : 0;
                @endphp
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1" style="font-size: 13.5px;">
                        <span class="fw-semibold">{{ $prodi->program_studi ?: 'Tidak Diisi' }}</span>
                        <span class="text-muted">{{ $prodi->total }} ({{ $persen }}%)</span>
                    </div>
                    <div class="progress" style="height: 10px; background-color: #F7ECEE;">
                        <div class="progress-bar" style="width: {{ $persen }}%; background-color: #5C111E;"></div>
                    </div>
                </div>
            @empty
                <p class="text-muted text-center py-4 mb-0">Belum ada data program studi pada periode ini.</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Kotak Prediksi Pendaftar -->
<div class="card-psmga">
    <h5 style="color: #5C111E; font-weight: 700;">Prediksi Pendaftar</h5>
    <p class="text-muted mb-0" style="line-height: 1.6;">
        Berdasarkan tren enam bulan terakhir, estimasi rata-rata pendaftar pada periode berikutnya adalah sekitar
        <strong style="color: #5C111E;">{{ $prediksiBerikutnya }} pendaftar per bulan</strong>.
        Hasil prediksi ini dapat menjadi bahan evaluasi panitia dalam menyiapkan kapasitas ruang audisi dan jadwal wawancara.
    </p>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const labelsLap = {!! json_encode($tren->pluck('bulan')->count() ? $tren->pluck('bulan') : ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun']) !!};
const valuesLap = {!! json_encode($tren->pluck('jumlah')->count() ? $tren->pluck('jumlah') : [0, 0, 0, 0, 0, 0]) !!};

new Chart(document.getElementById('chartLaporanTren'), {
    type: 'line',
    data: {
        labels: labelsLap,
        datasets: [{
            label: 'Pendaftar',
            data: valuesLap,
            borderColor: '#5C111E',
            backgroundColor: 'rgba(92, 17, 30, 0.1)',
            tension: 0.3,
            fill: true,
            pointBackgroundColor: '#E09F3E',
            pointRadius: 5
        }]
    },
    options: { plugins: { legend: { display: false } } }
});
</script>
@endpush