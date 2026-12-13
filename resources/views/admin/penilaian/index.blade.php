@extends('layouts.dashboard')

@section('title', 'Rekap Penilaian & Hasil Seleksi - PSM Gita Advayatva')
@section('page-title', 'Rekap Penilaian & Hasil Seleksi')
@section('page-subtitle', 'Tetapkan kelulusan akhir peserta berdasarkan gabungan nilai Audisi dan Wawancara')

@section('content')
<div class="card-psmga">
    <h5 class="mb-3" style="color: #5C111E; font-weight: 700;">Rekap Gabungan Penilaian Peserta</h5>

    <div class="table-responsive">
        <table class="table-psmga">
            <thead>
                <tr>
                    <th>Nama Peserta</th>
                    <th>NIM & Prodi</th>
                    <th>Nilai Audisi</th>
                    <th>Nilai Wawancara</th>
                    <th>Rata-rata</th>
                    <th>Catatan Penguji</th>
                    <th>Keputusan Akhir</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pesertas as $p)
                    @php
                        $audisi    = $p->penilaian->firstWhere('jenis_penilaian', 'audisi');
                        $wawancara = $p->penilaian->firstWhere('jenis_penilaian', 'wawancara');

                        $daftarNilai = collect([
                            $audisi?->nilai_akhir,
                            $wawancara?->nilai_akhir,
                        ])->filter(fn($v) => $v !== null);

                        $rataRata = $daftarNilai->count() > 0 ? round($daftarNilai->avg(), 2) : 0;
                        $hasilAkhir = $p->hasilSeleksi->first();
                    @endphp
                    <tr>
                        <td class="fw-bold">{{ $p->pengguna->nama ?? '-' }}</td>
                        <td>{{ $p->pengguna->nim ?? '-' }} · {{ $p->pengguna->program_studi ?? '-' }}</td>
                        <td>
                            @if($audisi)
                                <span class="fw-bold" style="color: #5C111E;">{{ number_format($audisi->nilai_akhir, 2) }}</span>
                            @else
                                <span class="badge bg-light text-muted border">Belum dinilai</span>
                            @endif
                        </td>
                        <td>
                            @if($wawancara)
                                <span class="fw-bold" style="color: #5C111E;">{{ number_format($wawancara->nilai_akhir, 2) }}</span>
                            @else
                                <span class="badge bg-light text-muted border">Belum dinilai</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge" style="background-color: #F7ECEE; color: #5C111E; font-size: 13px;">
                                {{ number_format($rataRata, 2) }}
                            </span>
                        </td>
                        <td style="font-size: 13px;">
                            <div><strong>Audisi:</strong> {{ $audisi?->catatan_penguji ?: '-' }}</div>
                            <div><strong>Wawancara:</strong> {{ $wawancara?->catatan_penguji ?: '-' }}</div>
                        </td>
                        <td>
                            <form action="{{ route('admin.hasil.store') }}" method="POST" class="d-flex gap-2 align-items-center">
                                @csrf
                                <input type="hidden" name="pendaftaran_id" value="{{ $p->id }}">
                                <select name="status_hasil" class="form-select form-select-sm" style="width: 145px;">
                                    <option value="lulus" {{ ($hasilAkhir?->status_hasil ?? '') === 'lulus' ? 'selected' : '' }}>Lulus</option>
                                    <option value="tidak_lulus" {{ ($hasilAkhir?->status_hasil ?? '') === 'tidak_lulus' ? 'selected' : '' }}>Tidak Lulus</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-maroon">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data penilaian yang dikirimkan oleh Penguji.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection