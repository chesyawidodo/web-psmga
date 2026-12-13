<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke Akun - PSM Gita Advayatva</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #3B0911 0%, #5C111E 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            background: #FFFFFF;
            border-radius: 18px;
            padding: 38px 34px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.25);
        }
        .btn-maroon {
            background-color: #5C111E;
            color: #FFFFFF;
            font-weight: 700;
            border-radius: 10px;
            padding: 11px;
            border: none;
        }
        .btn-maroon:hover {
            background-color: #751929;
            color: #FFFFFF;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <img src="{{ asset('images/logo-psmga.jpeg') }}" alt="Logo PSMGA" style="width: 72px; height: 72px; border-radius: 12px; object-fit: cover; margin-bottom: 14px;">
        <h3 style="color: #5C111E; font-weight: 800; margin-bottom: 4px;">Masuk ke Akun</h3>
        <p class="text-muted" style="font-size: 13.5px;">Portal Penerimaan Anggota PSM Gita Advayatva</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger py-2" style="font-size: 13.5px;">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold" style="font-size: 13.5px;">Email</label>
            <input type="text" name="email" value="{{ old('email') }}" class="form-control" placeholder="Masukkan email akun" required autofocus>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold" style="font-size: 13.5px;">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
        </div>

        <button type="submit" class="btn btn-maroon w-100 mb-3">Masuk</button>
    </form>

    <div class="text-center" style="font-size: 13.5px;">
        <span class="text-muted">Belum punya akun?</span>
        <a href="{{ route('register') }}" style="color: #5C111E; font-weight: 700; text-decoration: none;">Daftar di sini</a>
        <div class="mt-2">
            <a href="{{ route('home') }}" class="text-muted" style="font-size: 12.5px; text-decoration: none;">← Kembali ke Beranda</a>
        </div>
    </div>
</div>

</body>
</html>