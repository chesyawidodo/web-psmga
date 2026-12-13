@extends('layouts.dashboard')

@section('title', 'Penilaian Peserta - PSM Gita Advayatva')
@section('page-title', 'Penilaian Peserta')
@section('page-subtitle', 'Penilaian audisi dan wawancara calon anggota')

@section('content')
<div class="card-psmga">
    <h5 class="mb-3" style="color: #5C111E; font-weight: 700;">Kelola Penilaian Peserta</h5>

    <!-- Pilih Peserta -->
    <form method="GET" action="{{ route('penguji.penilaian.index') }}" class="row g-3 align-items-end">
        <div class="col-md-7">
            <label class="form-label fw-semibold">Pilih Peserta yang Dinilai</label>
            <select name="pendaftaran_id" class="form-select" onchange="this.form.submit()">
                @forelse($pesertas as $p)
                    <option value="{{ $p->id }}" {{ $pesertaAktif && $pesertaAktif->id == $p->id ? 'selected' : '' }}>
                        {{ $p->pengguna->nama }} | {{ $p->pengguna->nim }} | {{ $p->pengguna->program_studi }}
                    </option>
                @empty
                    <option value="">Belum ada peserta yang diverifikasi Admin</option>
                @endforelse
            </select>
        </div>

        @if($pesertaAktif)
            <div class="col-md-5 d-flex flex-wrap gap-2">
                <span class="badge-status {{ $nilaiAudisi ? 'bg-diverifikasi' : 'bg-menunggu' }}">
                    Audisi: {{ $nilaiAudisi ? 'Tersimpan (' . $nilaiAudisi->nilai_akhir . ')' : 'Belum' }}
                </span>
                <span class="badge-status {{ $nilaiWawancara ? 'bg-diverifikasi' : 'bg-menunggu' }}">
                    Wawancara: {{ $nilaiWawancara ? 'Tersimpan (' . $nilaiWawancara->nilai_akhir . ')' : 'Belum' }}
                </span>
                @if(in_array($pesertaAktif->pilihan_suara, ['Sopran', 'Alto', 'Tenor', 'Bass']))
                    <span class="badge-status bg-diverifikasi">
                        Suara: {{ $pesertaAktif->pilihan_suara }}
                    </span>
                @endif
            </div>
        @endif
    </form>
</div>

@if($pesertaAktif)
    @if($jadwals->count() === 0)
        <div class="alert alert-warning">Admin belum membuat jadwal seleksi di database. Silakan minta Admin menambahkan jadwal terlebih dahulu sebelum menyimpan penilaian.</div>
    @else
        @php
            $suaraSaatIni = in_array($pesertaAktif->pilihan_suara, ['Sopran', 'Alto', 'Tenor', 'Bass']) ? $pesertaAktif->pilihan_suara : '';
            $genderAwal = in_array($suaraSaatIni, ['Tenor', 'Bass']) ? 'L' : (in_array($suaraSaatIni, ['Sopran', 'Alto']) ? 'P' : '');
        @endphp

        <div class="row g-4">
            <!-- KARTU KIRI: PENILAIAN AUDISI -->
            <div class="col-md-6">
                <div class="card-psmga h-100">
                    <span class="badge mb-2" style="background: #5C111E;">AUDISI</span>
                    <h5 class="fw-bold" style="color: #5C111E;">Penilaian Audisi</h5>
                    <p class="text-muted mb-2" style="font-size: 13px;">Kemampuan musikal, kualitas vokal, dan penentuan jenis suara</p>

                    @if($jadwalAudisi)
                        <div class="p-2 px-3 rounded-3 mb-3" style="background: #FAF7F5; border: 1px solid #E8DCDD; font-size: 13px;">
                            <strong>Jadwal:</strong> {{ $jadwalAudisi->jenis_seleksi }} ({{ \Carbon\Carbon::parse($jadwalAudisi->tanggal)->format('d M Y') }}{{ $jadwalAudisi->waktu_mulai ? ', ' . \Carbon\Carbon::parse($jadwalAudisi->waktu_mulai)->format('H:i') . ' WIB' : '' }})
                        </div>
                    @endif

                    <form action="{{ route('penguji.penilaian.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="pendaftaran_id" value="{{ $pesertaAktif->id }}">
                        <input type="hidden" name="jenis_penilaian" value="audisi">
                        <input type="hidden" name="jadwal_seleksi_id" value="{{ $nilaiAudisi->jadwal_seleksi_id ?? $jadwalAudisi->id }}">

                        <!-- Penentuan Jenis Suara oleh Penguji -->
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold">Jenis Kelamin Peserta *</label>
                                <select id="pilihGender" class="form-select" onchange="updatePilihanSuara()" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="P" {{ $genderAwal === 'P' ? 'selected' : '' }}>Perempuan</option>
                                    <option value="L" {{ $genderAwal === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">Range / Jenis Suara *</label>
                                <select name="pilihan_suara" id="pilihSuara" class="form-select" data-selected="{{ $suaraSaatIni }}" required>
                                    <option value="">-- Pilih Suara --</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label fw-semibold">Teknik Vokal</label>
                            <input type="number" step="0.01" min="0" max="100" name="teknik_vokal" value="{{ $nilaiAudisi->teknik_vokal ?? '' }}" class="form-control" required>
                        </div>

                        <div class="mb-2">
                            <label class="form-label fw-semibold">Ketepatan Nada</label>
                            <input type="number" step="0.01" min="0" max="100" name="ketepatan_nada" value="{{ $nilaiAudisi->ketepatan_nada ?? '' }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Ekspresi & Musikalitas</label>
                            <input type="number" step="0.01" min="0" max="100" name="ekspresi_musikalitas" value="{{ $nilaiAudisi->ekspresi_musikalitas ?? '' }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Catatan Penguji</label>
                            <textarea name="catatan_penguji" rows="2" class="form-control" placeholder="Tambahkan catatan...">{{ $nilaiAudisi->catatan_penguji ?? '' }}</textarea>
                        </div>

                        <button type="submit" class="btn-maroon w-100">Simpan Penilaian Audisi</button>
                    </form>
                </div>
            </div>

            <!-- KARTU KANAN: PENILAIAN WAWANCARA -->
            <div class="col-md-6">
                <div class="card-psmga h-100">
                    <span class="badge mb-2" style="background: #E09F3E; color: #2B1B1D;">WAWANCARA</span>
                    <h5 class="fw-bold" style="color: #5C111E;">Penilaian Wawancara</h5>
                    <p class="text-muted mb-2" style="font-size: 13px;">Kesiapan, motivasi, dan komitmen (Skala 0 - 100)</p>

                    @if($jadwalWawancara)
                        <div class="p-2 px-3 rounded-3 mb-3" style="background: #FAF7F5; border: 1px solid #E8DCDD; font-size: 13px;">
                            <strong>Jadwal:</strong> {{ $jadwalWawancara->jenis_seleksi }} ({{ \Carbon\Carbon::parse($jadwalWawancara->tanggal)->format('d M Y') }}{{ $jadwalWawancara->waktu_mulai ? ', ' . \Carbon\Carbon::parse($jadwalWawancara->waktu_mulai)->format('H:i') . ' WIB' : '' }})
                        </div>
                    @endif

                    <form action="{{ route('penguji.penilaian.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="pendaftaran_id" value="{{ $pesertaAktif->id }}">
                        <input type="hidden" name="jenis_penilaian" value="wawancara">
                        <input type="hidden" name="jadwal_seleksi_id" value="{{ $nilaiWawancara->jadwal_seleksi_id ?? $jadwalWawancara->id }}">

                        <div class="mb-2">
                            <label class="form-label fw-semibold">Motivasi Bergabung</label>
                            <input type="number" step="0.01" min="0" max="100" name="motivasi_bergabung" value="{{ $nilaiWawancara->motivasi_bergabung ?? '' }}" class="form-control" required>
                        </div>

                        <div class="mb-2">
                            <label class="form-label fw-semibold">Komunikasi & Sikap</label>
                            <input type="number" step="0.01" min="0" max="100" name="komunikasi_sikap" value="{{ $nilaiWawancara->komunikasi_sikap ?? '' }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Komitmen Waktu</label>
                            <input type="number" step="0.01" min="0" max="100" name="komitmen_waktu" value="{{ $nilaiWawancara->komitmen_waktu ?? '' }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Catatan Penguji</label>
                            <textarea name="catatan_penguji" rows="2" class="form-control" placeholder="Tambahkan catatan...">{{ $nilaiWawancara->catatan_penguji ?? '' }}</textarea>
                        </div>

                        <button type="submit" class="btn-maroon w-100">Simpan Penilaian Wawancara</button>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endif
@endsection

@push('scripts')
<script>
function updatePilihanSuara(initialValue = '') {
    const gender = document.getElementById('pilihGender')?.value;
    const selectSuara = document.getElementById('pilihSuara');
    if (!selectSuara) return;

    selectSuara.innerHTML = '<option value="">-- Pilih Suara --</option>';

    let opsi = [];
    if (gender === 'P') {
        opsi = ['Sopran', 'Alto'];
    } else if (gender === 'L') {
        opsi = ['Tenor', 'Bass'];
    }

    opsi.forEach(suara => {
        const opt = document.createElement('option');
        opt.value = suara;
        opt.textContent = suara;
        if (initialValue === suara) {
            opt.selected = true;
        }
        selectSuara.appendChild(opt);
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const selectSuara = document.getElementById('pilihSuara');
    if (selectSuara) {
        updatePilihanSuara(selectSuara.dataset.selected || '');
    }
});
</script>
@endpush