<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use App\Models\JadwalSeleksi;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    public function index()
    {
        $pengumumans = Pengumuman::latest('tanggal_publikasi')->get();
        $jadwals = JadwalSeleksi::all();
        $pengumumanUtama = Pengumuman::where('jenis_pengumuman', 'hasil_seleksi')
            ->latest('tanggal_publikasi')
            ->first();

        return view('admin.pengumuman.index', compact('pengumumans', 'jadwals', 'pengumumanUtama'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul'             => 'required|string|max:150',
            'jenis_pengumuman'  => 'required|in:jadwal_audisi,jadwal_wawancara,hasil_seleksi,informasi_umum',
            'isi'               => 'required|string',
            'jadwal_seleksi_id' => 'nullable|exists:jadwal_seleksi,id',
            'tanggal_publikasi' => 'required|date',
            'status_publikasi'  => 'required|in:draft,terjadwal,dipublikasikan',
        ]);

        Pengumuman::create($data);

        return back()->with('success', 'Pengumuman berhasil dibuat.');
    }

    public function update(Request $request, Pengumuman $pengumuman)
    {
        $data = $request->validate([
            'status_publikasi' => 'required|in:draft,terjadwal,dipublikasikan',
        ]);

        $pengumuman->update($data);

        return back()->with('success', 'Status pengumuman berhasil diperbarui.');
    }

    public function destroy(Pengumuman $pengumuman)
    {
        $pengumuman->delete();
        return back()->with('success', 'Pengumuman berhasil dihapus.');
    }
}