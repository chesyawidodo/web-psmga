@extends('layouts.dashboard')

@section('title', 'Verifikasi Pendaftar - PSM Gita Advayatva')
@section('page-title', 'Detail & Verifikasi Pendaftar')
@section('page-subtitle', 'Periksa kelengkapan data dan tentukan status verifikasi peserta')

@section('content')
<div class="card-psmga" style="max-width: 820px;">
    <h5 class="mb-4 pb-2" style="color: #5C111E; font-weight: 700; border-bottom: 1px solid #E8DCDD;">
        Data Peserta: {{ $pendaftaran->pengguna->nama ?? '-' }}
    </h5>

    <div class="row g-3 mb-4 p-3 rounded-3" style="background-color: #FAF7F5; border: 1px solid #E8DCDD;">
        <div class="col-md-6">
            <small class="text-muted d-block">Nama Lengkap</small>
            <strong>{{ $pendaftaran->pengguna->nama ?? '-' }}</strong>
        </div>
        <div class="col-md-6">
            <small class="text-muted d-block">NIM</small>
            <strong>{{ $pendaftaran->pengguna->nim ?? '-' }}</strong>
        </div>
        <div class="col-md-6">
            <small class="text-muted d-block">Program Studi</small>
            <strong>{{ $pendaftaran->pengguna->program_studi ?? '-' }}</strong>
        </div>
        <div class="col-md-6">
            <small class="text-muted d-block">Email</small>
            <strong>{{ $pendaftaran->pengguna->email ?? '-' }}</strong>
        </div>
        <div class="col-md-6">
            <small class="text-muted d-block">Nomor WhatsApp</small>
            <strong>{{ $pendaftaran->nomor_whatsapp ?? '-' }}</strong>
        </div>
        <div class="col-md-6">
            <small class="text-muted d-block">Pilihan Suara</small>
            <strong>{{ $pendaftaran->pilihan_suara ?? '-' }}</strong>
        </div>
        <div class="col-12">
            <small class="text-muted d-block">Minat & Pengalaman Paduan Suara / Musik</small>
            <p class="mb-0">{{ $pendaftaran->minat_pengalaman ?: '-' }}</p>
        </div>
    </div>

    <form action="{{ route('admin.pendaftar.update', $pendaftaran->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Status Pendaftaran</label>
            <select name="status_pendaftaran" class="form-select" required>
                <option value="menunggu" {{ $pendaftaran->status_pendaftaran === 'menunggu' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="diverifikasi" {{ $pendaftaran->status_pendaftaran === 'diverifikasi' ? 'selected' : '' }}>Diverifikasi</option>
                <option value="perlu_perbaikan" {{ $pendaftaran->status_pendaftaran === 'perlu_perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                <option value="ditolak" {{ $pendaftaran->status_pendaftaran === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Catatan Admin (Opsional)</label>
            <textarea name="catatan_admin" rows="3" class="form-control" placeholder="Tambahkan catatan jika diperlukan...">{{ old('catatan_admin', $pendaftaran->catatan_admin) }}</textarea>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn-maroon">Simpan Status</button>
            <a href="{{ route('admin.pendaftar.index') }}" class="btn-outline-maroon">Kembali</a>
        </div>
    </form>
</div>
@endsection