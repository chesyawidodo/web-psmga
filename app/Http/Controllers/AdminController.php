<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\JadwalSeleksi;
use App\Models\Pengumuman;
use App\Models\HasilSeleksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        $total = Pendaftaran::count();

        // Berkas yang belum lolos verifikasi ('menunggu' atau 'perlu_perbaikan')
        $menunggu = Pendaftaran::whereIn('status_pendaftaran', ['menunggu', 'perlu_perbaikan'])->count();

        // Keputusan Lulus & Tidak Lulus diambil dari tabel hasil_seleksi (dihitung unik per pendaftaran_id)
        $diterima = HasilSeleksi::where('status_hasil', 'lulus')
            ->distinct('pendaftaran_id')
            ->count('pendaftaran_id');

        // Peserta tidak lolos = dinyatakan 'tidak_lulus' di hasil_seleksi ATAU berkasnya 'ditolak' saat verifikasi
        $tidakLulusIds = HasilSeleksi::where('status_hasil', 'tidak_lulus')->pluck('pendaftaran_id');
        $ditolakBerkasIds = Pendaftaran::where('status_pendaftaran', 'ditolak')->pluck('id');
        $ditolak = $tidakLulusIds->merge($ditolakBerkasIds)->unique()->count();

        // Peserta yang sudah diverifikasi berkasnya dan masih dalam proses seleksi (belum ada keputusan lulus/tidak lulus)
        $sudahAdaKeputusanIds = HasilSeleksi::pluck('pendaftaran_id')->unique();
        $diverifikasi = Pendaftaran::where('status_pendaftaran', 'diverifikasi')
            ->whereNotIn('id', $sudahAdaKeputusanIds)
            ->count();

        $aktivitasTerbaru = Pendaftaran::with(['pengguna', 'hasilSeleksi'])
            ->latest()
            ->take(5)
            ->get();

        $pendaftarTerbaru = $aktivitasTerbaru;

        $jadwalTerdekat = JadwalSeleksi::where('status_publikasi', 'dipublikasikan')
            ->orderBy('tanggal', 'asc')
            ->orderBy('waktu_mulai', 'asc')
            ->take(5)
            ->get();

        // Data grafik tren pendaftaran per bulan
        $trenBulanan = Pendaftaran::select(
                DB::raw("DATE_FORMAT(tanggal_daftar, '%b %Y') as bulan"),
                DB::raw('COUNT(*) as jumlah')
            )
            ->groupBy('bulan')
            ->orderByRaw('MIN(tanggal_daftar) ASC')
            ->get();

        $labels = $trenBulanan->pluck('bulan');
        $values = $trenBulanan->pluck('jumlah');

        return view('admin.dashboard', compact(
            'total',
            'menunggu',
            'diverifikasi',
            'diterima',
            'ditolak',
            'aktivitasTerbaru',
            'pendaftarTerbaru',
            'jadwalTerdekat',
            'labels',
            'values'
        ));
    }
}