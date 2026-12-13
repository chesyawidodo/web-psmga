<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\JadwalSeleksi;
use App\Models\Penilaian;
use App\Models\HasilSeleksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenilaianController extends Controller
{
    // Halaman Penilaian Peserta (Penguji)
    public function index(Request $request)
    {
        $pesertas = Pendaftaran::with(['pengguna', 'penilaian'])
            ->where('status_pendaftaran', 'diverifikasi')
            ->get();

        $selectedId = $request->input('pendaftaran_id', $pesertas->first()?->id);
        $pesertaAktif = $pesertas->where('id', $selectedId)->first();

        $nilaiAudisi = $pesertaAktif
            ? Penilaian::where('pendaftaran_id', $pesertaAktif->id)->where('jenis_penilaian', 'audisi')->first()
            : null;

        $nilaiWawancara = $pesertaAktif
            ? Penilaian::where('pendaftaran_id', $pesertaAktif->id)->where('jenis_penilaian', 'wawancara')->first()
            : null;

        $jadwals = JadwalSeleksi::orderBy('tanggal', 'asc')
            ->orderBy('waktu_mulai', 'asc')
            ->get();

        $jadwalAudisi = $jadwals->first(function ($j) {
            return str_contains(strtolower($j->jenis_seleksi), 'audisi');
        }) ?? $jadwals->first();

        $jadwalWawancara = $jadwals->first(function ($j) {
            return str_contains(strtolower($j->jenis_seleksi), 'wawancara');
        }) ?? $jadwals->first();

        return view('penguji.penilaian', compact(
            'pesertas',
            'pesertaAktif',
            'nilaiAudisi',
            'nilaiWawancara',
            'jadwals',
            'jadwalAudisi',
            'jadwalWawancara'
        ));
    }

    // Simpan Nilai Audisi / Wawancara (Penguji)
    public function store(Request $request)
    {
        $request->validate([
            'pendaftaran_id'    => 'required|exists:pendaftaran,id',
            'jadwal_seleksi_id' => 'required|exists:jadwal_seleksi,id',
            'jenis_penilaian'   => 'required|in:audisi,wawancara',
            'catatan_penguji'   => 'nullable|string',
        ]);

        $data = [
            'pendaftaran_id'    => $request->pendaftaran_id,
            'jadwal_seleksi_id' => $request->jadwal_seleksi_id,
            'penguji_id'        => Auth::id(),
            'jenis_penilaian'   => $request->jenis_penilaian,
            'catatan_penguji'   => $request->catatan_penguji,
        ];

        if ($request->jenis_penilaian === 'audisi') {
            $request->validate([
                'pilihan_suara'        => 'required|in:Sopran,Alto,Tenor,Bass',
                'teknik_vokal'         => 'required|numeric|min:0|max:100',
                'ketepatan_nada'       => 'required|numeric|min:0|max:100',
                'ekspresi_musikalitas' => 'required|numeric|min:0|max:100',
            ]);

            $data['teknik_vokal']         = $request->teknik_vokal;
            $data['ketepatan_nada']       = $request->ketepatan_nada;
            $data['ekspresi_musikalitas'] = $request->ekspresi_musikalitas;
            $data['nilai_akhir']          = round(($request->teknik_vokal + $request->ketepatan_nada + $request->ekspresi_musikalitas) / 3, 2);

            // Simpan hasil penentuan jenis suara oleh penguji ke data pendaftaran peserta
            Pendaftaran::where('id', $request->pendaftaran_id)->update([
                'pilihan_suara' => $request->pilihan_suara,
            ]);
        } else {
            $request->validate([
                'motivasi_bergabung' => 'required|numeric|min:0|max:100',
                'komunikasi_sikap'   => 'required|numeric|min:0|max:100',
                'komitmen_waktu'     => 'required|numeric|min:0|max:100',
            ]);

            $data['motivasi_bergabung'] = $request->motivasi_bergabung;
            $data['komunikasi_sikap']   = $request->komunikasi_sikap;
            $data['komitmen_waktu']     = $request->komitmen_waktu;
            $data['nilai_akhir']        = round(($request->motivasi_bergabung + $request->komunikasi_sikap + $request->komitmen_waktu) / 3, 2);
        }

        Penilaian::updateOrCreate(
            [
                'pendaftaran_id'  => $request->pendaftaran_id,
                'jenis_penilaian' => $request->jenis_penilaian,
            ],
            $data
        );

        return redirect()
            ->route('penguji.penilaian.index', ['pendaftaran_id' => $request->pendaftaran_id])
            ->with('success', 'Penilaian ' . ucfirst($request->jenis_penilaian) . ' berhasil disimpan.');
    }

    // Halaman Rekap Penilaian & Penetapan Kelulusan (Admin - Dikelompokkan Per Peserta)
    public function rekapAdmin()
    {
        $pesertas = Pendaftaran::with(['pengguna', 'penilaian', 'hasilSeleksi'])
            ->whereHas('penilaian')
            ->latest()
            ->get();

        return view('admin.penilaian.index', compact('pesertas'));
    }

    // Simpan Keputusan Lulus / Tidak Lulus Akhir (1 Keputusan per Peserta)
    public function simpanHasil(Request $request)
    {
        $data = $request->validate([
            'pendaftaran_id' => 'required|exists:pendaftaran,id',
            'status_hasil'   => 'required|in:lulus,tidak_lulus',
            'catatan'        => 'nullable|string',
        ]);

        $penilaianUtama = Penilaian::where('pendaftaran_id', $data['pendaftaran_id'])->first();

        HasilSeleksi::where('pendaftaran_id', $data['pendaftaran_id'])->delete();

        HasilSeleksi::create([
            'pendaftaran_id' => $data['pendaftaran_id'],
            'penilaian_id'   => $penilaianUtama?->id,
            'jenis_seleksi'  => 'audisi',
            'status_hasil'   => $data['status_hasil'],
            'catatan'        => $data['catatan'] ?? null,
        ]);

        return back()->with('success', 'Keputusan akhir hasil seleksi peserta berhasil ditetapkan.');
    }
}