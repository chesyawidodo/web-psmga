<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PendaftaranController extends Controller
{
    // Menampilkan formulir pendaftaran (untuk Mahasiswa yang login)
    public function create()
    {
        $pendaftaran = Pendaftaran::where('pengguna_id', Auth::id())->first();

        return view('mahasiswa.pendaftaran.create', compact('pendaftaran'));
    }

    // Menyimpan atau memperbarui pendaftaran (untuk Mahasiswa)
    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_whatsapp'   => 'required|string|max:20',
            'minat_pengalaman' => 'nullable|string',
        ]);

        Pendaftaran::updateOrCreate(
            ['pengguna_id' => Auth::id()],
            [
                'nomor_whatsapp'     => $data['nomor_whatsapp'],
                'pilihan_suara'      => '-',
                'minat_pengalaman'   => $data['minat_pengalaman'] ?? null,
                'tanggal_daftar'     => now()->toDateString(),
                'status_pendaftaran' => 'menunggu',
            ]
        );

        return redirect()
            ->route('mahasiswa.dashboard')
            ->with('success', 'Formulir pendaftaran berhasil disimpan dan menunggu verifikasi panitia!');
    }

    // Menampilkan seluruh daftar pendaftar (untuk Admin)
    public function index(Request $request)
    {
        $q = Pendaftaran::with('pengguna')
            ->when($request->search, function ($query, $search) {
                $query->whereHas('pengguna', function ($u) use ($search) {
                    $u->where('nama', 'like', "%{$search}%")
                      ->orWhere('nim', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status_pendaftaran', $status);
            })
            ->latest('tanggal_daftar');

        $pendaftaran = $q->paginate(10)->withQueryString();

        return view('admin.pendaftar.index', compact('pendaftaran'));
    }

    // Menampilkan halaman edit status verifikasi (untuk Admin)
    public function edit(Pendaftaran $pendaftaran)
    {
        return view('admin.pendaftar.edit', compact('pendaftaran'));
    }

    // Memperbarui status verifikasi & catatan admin (untuk Admin)
    public function update(Request $request, Pendaftaran $pendaftaran)
    {
        $data = $request->validate([
            'status_pendaftaran' => 'required|in:menunggu,diverifikasi,perlu_perbaikan,ditolak',
            'catatan_admin'      => 'nullable|string|max:1000',
        ]);

        $pendaftaran->update([
            'status_pendaftaran' => $data['status_pendaftaran'],
            'catatan_admin'      => $data['catatan_admin'] ?? null,
        ]);

        return redirect()
            ->route('admin.pendaftar.index')
            ->with('success', 'Status verifikasi pendaftar berhasil diperbarui!');
    }

    // Menghapus data pendaftaran
    public function destroy(Pendaftaran $pendaftaran)
    {
        $pendaftaran->delete();

        return back()->with('success', 'Data pendaftaran berhasil dihapus.');
    }
}