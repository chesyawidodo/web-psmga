<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\Penilaian;
use App\Models\HasilSeleksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    private function getDataLaporan(Request $request)
    {
        $awal  = $request->input('awal', now()->subMonths(6)->startOfMonth()->toDateString());
        $akhir = $request->input('akhir', now()->endOfMonth()->toDateString());
        $tahap = $request->input('tahap', 'semua'); // 'semua', 'audisi', atau 'wawancara'

        $base = Pendaftaran::whereBetween('tanggal_daftar', [$awal, $akhir]);

        $totalPendaftar = (clone $base)->count();

        // Hitung jumlah peserta unik yang lulus (mencegah perhitungan ganda)
        $lolosSeleksi = HasilSeleksi::whereHas('pendaftaran', function ($q) use ($awal, $akhir) {
            $q->whereBetween('tanggal_daftar', [$awal, $akhir]);
        })->where('status_hasil', 'lulus')
          ->distinct('pendaftaran_id')
          ->count('pendaftaran_id');

        $tidakLolos = HasilSeleksi::whereHas('pendaftaran', function ($q) use ($awal, $akhir) {
            $q->whereBetween('tanggal_daftar', [$awal, $akhir]);
        })->where('status_hasil', 'tidak_lulus')
          ->distinct('pendaftaran_id')
          ->count('pendaftaran_id');

        $menungguSeleksi = max(0, $totalPendaftar - ($lolosSeleksi + $tidakLolos));

        // Rata-rata nilai (bisa difilter berdasarkan tahap Audisi / Wawancara / Semua)
        $queryNilai = Penilaian::whereHas('pendaftaran', function ($q) use ($awal, $akhir) {
            $q->whereBetween('tanggal_daftar', [$awal, $akhir]);
        });

        if (in_array($tahap, ['audisi', 'wawancara'])) {
            $queryNilai->where('jenis_penilaian', $tahap);
        }

        $rataRataNilai = $queryNilai->avg('nilai_akhir') ?? 0;

        // Juga siapkan rata-rata terpisah masing-masing tahap jika ingin ditampilkan di card/PDF
        $rataAudisi = Penilaian::whereHas('pendaftaran', function ($q) use ($awal, $akhir) {
            $q->whereBetween('tanggal_daftar', [$awal, $akhir]);
        })->where('jenis_penilaian', 'audisi')->avg('nilai_akhir') ?? 0;

        $rataWawancara = Penilaian::whereHas('pendaftaran', function ($q) use ($awal, $akhir) {
            $q->whereBetween('tanggal_daftar', [$awal, $akhir]);
        })->where('jenis_penilaian', 'wawancara')->avg('nilai_akhir') ?? 0;

        $tingkatKelulusan = $totalPendaftar > 0
            ? min(100, round(($lolosSeleksi / $totalPendaftar) * 100, 1))
            : 0;

        // Grafik Tren Pendaftar Bulanan
        $tren = Pendaftaran::selectRaw("DATE_FORMAT(tanggal_daftar, '%Y-%m') as bulan, COUNT(*) as jumlah")
            ->whereBetween('tanggal_daftar', [$awal, $akhir])
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        // Komposisi Program Studi
        $komposisiProdi = Pendaftaran::join('pengguna', 'pendaftaran.pengguna_id', '=', 'pengguna.id')
            ->whereBetween('pendaftaran.tanggal_daftar', [$awal, $akhir])
            ->select('pengguna.program_studi', DB::raw('COUNT(*) as total'))
            ->groupBy('pengguna.program_studi')
            ->orderByDesc('total')
            ->get();

        // Prediksi Sederhana Tren 6 Bulan Terakhir
        $lastSix = Pendaftaran::selectRaw("DATE_FORMAT(tanggal_daftar, '%Y-%m') as bulan, COUNT(*) as jumlah")
            ->where('tanggal_daftar', '>=', now()->subMonths(6)->startOfMonth()->toDateString())
            ->groupBy('bulan')
            ->pluck('jumlah');

        $prediksiBerikutnya = $lastSix->count() ? round($lastSix->avg(), 1) : 0;

        return compact(
            'awal',
            'akhir',
            'tahap',
            'totalPendaftar',
            'lolosSeleksi',
            'tidakLolos',
            'menungguSeleksi',
            'rataRataNilai',
            'rataAudisi',
            'rataWawancara',
            'tingkatKelulusan',
            'tren',
            'komposisiProdi',
            'prediksiBerikutnya'
        );
    }

    // 09. Halaman Laporan Analitik
    public function index(Request $request)
    {
        $data = $this->getDataLaporan($request);
        return view('admin.laporan.index', $data);
    }

    // 14. Halaman Cetak Laporan_Penerimaan_Anggota.pdf
    public function cetakPdf(Request $request)
    {
        $data = $this->getDataLaporan($request);
        $daftarPeserta = Pendaftaran::with(['pengguna', 'penilaian', 'hasilSeleksi'])
            ->whereBetween('tanggal_daftar', [$data['awal'], $data['akhir']])
            ->get();

        $data['daftarPeserta'] = $daftarPeserta;

        return view('admin.laporan.pdf', $data);
    }
}