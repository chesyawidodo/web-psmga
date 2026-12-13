<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\JadwalSeleksi;
use App\Models\Penilaian;
use Illuminate\Support\Facades\Auth;

class PengujiController extends Controller
{
    public function index()
    {
        $pesertaTerverifikasi = Pendaftaran::where('status_pendaftaran', 'diverifikasi')->count();
        $jumlahJadwal = JadwalSeleksi::where('status_publikasi', 'dipublikasikan')->count();
        $sudahDinilai = Penilaian::where('penguji_id', Auth::id())->count();

        $jadwals = JadwalSeleksi::where('status_publikasi', 'dipublikasikan')
            ->orderBy('tanggal', 'asc')
            ->get();

        return view('penguji.dashboard', compact(
            'pesertaTerverifikasi',
            'jumlahJadwal',
            'sudahDinilai',
            'jadwals'
        ));
    }
}