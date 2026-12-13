<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Mahasiswa - PSM Gita Advayatva</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/psmga.css') }}">
</head>
<body style="background-color: #FAF7F5;">

<header class="public-navbar">
    <a href="{{ route('home') }}" class="brand-box">
        <img src="{{ asset('images/logo-psmga.jpeg') }}" alt="Logo PSMGA">
        <div class="brand-text">
            <h4>PSM GITA ADVAYATVA</h4>
            <small>REGISTRASI CALON ANGGOTA</small>
        </div>
    </a>
    <a href="{{ route('login') }}" class="btn-outline-maroon">Sudah Punya Akun? Masuk</a>
</header>

<div class="container my-5" style="max-width: 820px;">
    <div class="mb-4">
        <h2 style="color: #5C111E; font-weight: 800;">Buat Akun Mahasiswa</h2>
        <p class="text-muted">Lengkapi data diri di bawah ini untuk membuat akun pendaftaran PSM Gita Advayatva.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card-psmga p-4">
        <h5 class="mb-4 pb-2" style="color: #5C111E; font-weight: 700; border-bottom: 1px solid #E8DCDD;">Informasi Akun & Data Diri</h5>

        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" class="form-control" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">NIM</label>
                    <input type="text" name="nim" value="{{ old('nim') }}" class="form-control" placeholder="Nomor Induk Mahasiswa" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@email.com" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Program Studi</label>
                    <select name="program_studi" class="form-select" required>
                        <option value="">-- Pilih Program Studi --</option>
                        <option value="Sistem Informasi" {{ old('program_studi') == 'Sistem Informasi' ? 'selected' : '' }}>Sistem Informasi</option>
                        <option value="Informatika" {{ old('program_studi') == 'Informatika' ? 'selected' : '' }}>Informatika</option>
                        <option value="Manajemen" {{ old('program_studi') == 'Manajemen' ? 'selected' : '' }}>Manajemen</option>
                        <option value="Akuntansi" {{ old('program_studi') == 'Akuntansi' ? 'selected' : '' }}>Akuntansi</option>
                        <option value="Ilmu Komunikasi" {{ old('program_studi') == 'Ilmu Komunikasi' ? 'selected' : '' }}>Ilmu Komunikasi</option>
                        <option value="Hubungan Internasional" {{ old('program_studi') == 'Hubungan Internasional' ? 'selected' : '' }}>Hubungan Internasional</option>
                        <option value="Ilmu Politik" {{ old('program_studi') == 'Ilmu Politik' ? 'selected' : '' }}>Ilmu Politik</option>
                        <option value="Hukum" {{ old('program_studi') == 'Hukum' ? 'selected' : '' }}>Hukum</option>
                        <option value="Kedokteran" {{ old('program_studi') == 'Kedokteran' ? 'selected' : '' }}>Kedokteran</option>
                        <option value="Teknik Industri" {{ old('program_studi') == 'Teknik Industri' ? 'selected' : '' }}>Teknik Industri</option>
                        <option value="Teknik Mesin" {{ old('program_studi') == 'Teknik Mesin' ? 'selected' : '' }}>Teknik Mesin</option>
                        <option value="Lainnya" {{ old('program_studi') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                </div>
            </div>

            <div class="mt-4 d-flex align-items-center gap-3">
                <button type="submit" class="btn-maroon">Buat Akun</button>
                <a href="{{ route('login') }}" style="color: #5C111E; font-weight: 600; text-decoration: none;">Sudah punya akun? Masuk</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>