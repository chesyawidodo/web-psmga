<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\JadwalSeleksi;
use App\Models\Pengumuman;
use App\Models\HasilSeleksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class MahasiswaController extends Controller
{
    // 10. Dashboard Mahasiswa
    public function index()
    {
        $user = Auth::user();
        $pendaftaran = Pendaftaran::where('pengguna_id', $user->id)->first();

        $jumlahJadwal = JadwalSeleksi::where('status_publikasi', 'dipublikasikan')->count();

        $pengumumanAktif = Pengumuman::where('status_publikasi', 'dipublikasikan')
            ->latest('tanggal_publikasi')
            ->first();

        return view('mahasiswa.dashboard', compact(
            'user',
            'pendaftaran',
            'jumlahJadwal',
            'pengumumanAktif'
        ));
    }

    // Form Edit Biodata / Profil Mahasiswa
    public function editProfil()
    {
        $user = Auth::user();
        return view('mahasiswa.profil', compact('user'));
    }

    // Simpan Perubahan Biodata / Profil Mahasiswa
    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'nama'          => 'required|string|max:100',
            'nim'           => 'required|string|max:20|unique:pengguna,nim,' . $user->id,
            'program_studi' => 'required|string|max:100',
            'email'         => 'required|email|unique:pengguna,email,' . $user->id,
            'password'      => 'nullable|min:8|confirmed',
        ]);

        $updateData = [
            'nama'          => $data['nama'],
            'nim'           => $data['nim'],
            'program_studi' => $data['program_studi'],
            'email'         => $data['email'],
        ];

        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        $user->update($updateData);

        return redirect()->route('mahasiswa.profil.edit')
            ->with('success', 'Biodata akun berhasil diperbarui!');
    }

    // 12. Jadwal Mahasiswa
    public function jadwal()
    {
        $pendaftaran = Pendaftaran::where('pengguna_id', Auth::id())->first();

        $jadwals = JadwalSeleksi::where('status_publikasi', 'dipublikasikan')
            ->orderBy('tanggal', 'asc')
            ->orderBy('waktu_mulai', 'asc')
            ->get();

        return view('mahasiswa.jadwal', compact('pendaftaran', 'jadwals'));
    }

    // 13. Pengumuman & Hasil Seleksi Mahasiswa
    public function pengumuman()
    {
        $pendaftaran = Pendaftaran::where('pengguna_id', Auth::id())->first();

        $pengumumans = Pengumuman::where('status_publikasi', 'dipublikasikan')
            ->latest('tanggal_publikasi')
            ->get();

        $hasilSeleksi = $pendaftaran
            ? HasilSeleksi::where('pendaftaran_id', $pendaftaran->id)->get()
            : collect();

        return view('mahasiswa.pengumuman', compact(
            'pendaftaran',
            'pengumumans',
            'hasilSeleksi'
        ));
    }
}