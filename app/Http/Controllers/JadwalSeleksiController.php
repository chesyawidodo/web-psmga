<?php

namespace App\Http\Controllers;

use App\Models\JadwalSeleksi;
use Illuminate\Http\Request;

class JadwalSeleksiController extends Controller
{
    public function index()
    {
        $jadwals = JadwalSeleksi::orderBy('tanggal', 'asc')->get();
        return view('admin.jadwal.index', compact('jadwals'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'jenis_seleksi'    => 'required|string|max:50',
            'tanggal'          => 'required|date',
            'waktu_mulai'      => 'required',
            'waktu_selesai'    => 'required',
            'lokasi'           => 'required|string|max:150',
            'status_publikasi' => 'required|in:draft,dipublikasikan',
        ]);

        JadwalSeleksi::create($data);

        return back()->with('success', 'Jadwal seleksi berhasil ditambahkan.');
    }

    public function update(Request $request, JadwalSeleksi $jadwal)
    {
        $data = $request->validate([
            'jenis_seleksi'    => 'required|string|max:50',
            'tanggal'          => 'required|date',
            'waktu_mulai'      => 'required',
            'waktu_selesai'    => 'required',
            'lokasi'           => 'required|string|max:150',
            'status_publikasi' => 'required|in:draft,dipublikasikan',
        ]);

        $jadwal->update($data);

        return back()->with('success', 'Jadwal seleksi berhasil diperbarui.');
    }

    public function destroy(JadwalSeleksi $jadwal)
    {
        $jadwal->delete();
        return back()->with('success', 'Jadwal seleksi berhasil dihapus.');
    }
}