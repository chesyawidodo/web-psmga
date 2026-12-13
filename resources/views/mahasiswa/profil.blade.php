@extends('layouts.dashboard')

@section('title', 'Edit Biodata - PSM Gita Advayatva')
@section('page-title', 'Biodata Akun Mahasiswa')
@section('page-subtitle', 'Perbarui informasi nama lengkap, NIM, program studi, atau email Anda')

@section('content')
<div class="card-psmga" style="max-width: 760px;">
    <h5 class="mb-4 pb-2" style="color: #5C111E; font-weight: 700; border-bottom: 1px solid #E8DCDD;">
        Edit Informasi Biodata
    </h5>

    <form action="{{ route('mahasiswa.profil.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">NIM</label>
                <input type="text" name="nim" value="{{ old('nim', $user->nim) }}" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Program Studi</label>
                <input type="text" name="program_studi" value="{{ old('program_studi', $user->program_studi) }}" class="form-control" required>
            </div>

            <div class="col-12 mt-4">
                <h6 class="fw-bold" style="color: #5C111E;">Ganti Password (Opsional)</h6>
                <small class="text-muted">Kosongkan jika tidak ingin mengubah password saat ini.</small>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Password Baru</label>
                <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn-maroon">Simpan Perubahan</button>
            <a href="{{ route('mahasiswa.dashboard') }}" class="btn-outline-maroon">Kembali ke Dashboard</a>
        </div>
    </form>
</div>
@endsection