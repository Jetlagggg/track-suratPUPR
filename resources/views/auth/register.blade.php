<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Akun Baru</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* Kita pakai CSS yang sama persis biar konsisten */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f9;
            min-height: 100vh; /* Pakai min-height biar kalau form panjang gak kepotong */
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: url('img/gedung.jpg');
            background-size: cover;
            background-blend-mode: overlay;
            padding: 20px; /* Tambah padding buat HP */
        }
        .login-card {
            width: 100%;
            max-width: 500px; /* Sedikit lebih lebar dari login */
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            border-top: 5px solid #198754; /* Kita bedain dikit warnanya jadi HIJAU buat Register */
        }
        .login-header {
            background-color: #ffffff;
            padding: 30px 20px 10px;
            text-align: center;
            border-bottom: 1px solid #f0f2f5;
        }
        .logo-container {
            display: flex; justify-content: center; align-items: center; gap: 20px; margin-bottom: 15px;
        }
        .logo-dinas { height: 60px; width: auto; filter: drop-shadow(0px 2px 2px rgba(0,0,0,0.1)); }
        .app-title { font-weight: 800; color: #212529; font-size: 1.2rem; margin-bottom: 5px; text-transform: uppercase; }
        .login-body { padding: 30px 30px; }
        .form-control { padding: 10px; background-color: #f8f9fa; border: 1px solid #e9ecef; }
        .form-control:focus { background-color: #fff; border-color: #198754; box-shadow: none; }
        .btn-register { background-color: #198754; border: none; padding: 12px; font-weight: 600; width: 100%; border-radius: 5px; transition: all 0.2s; color: white;}
        .btn-register:hover { background-color: #146c43; transform: translateY(-2px); color: white;}
        .form-label { font-size: 0.75rem; letter-spacing: 1px; color: #8898aa; font-weight: bold; margin-bottom: 5px;}
        .auth-links { text-align: center; margin-top: 20px; font-size: 0.9rem; }
        .auth-links a { text-decoration: none; color: #198754; font-weight: 600; }
        .auth-links a:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-header">
            <div class="logo-container">
    <img src="{{ asset('img/kubar.png') }}" alt="Logo Pemda" class="logo-dinas">
    <img src="{{ asset('img/pupr.png') }}" alt="Logo Dinas" class="logo-dinas">
</div>
            
            <h1 class="app-title">Registrasi Pegawai Baru</h1>
            <p class="text-muted small">Silakan lengkapi data diri Anda</p>
        </div>

        <div class="login-body">
            @if ($errors->any())
                <div class="alert alert-danger p-2 mb-3 small">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">NAMA LENGKAP</label>
                    <input type="text" name="name" class="form-control" placeholder="Nama" value="{{ old('name') }}" required autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label">ALAMAT EMAIL</label>
                    <input type="email" name="email" class="form-control" placeholder="example@domain.com" value="{{ old('email') }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">PASSWORD</label>
                        <input type="password" name="password" class="form-control" placeholder="Min. 8 karakter" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">ULANGI PASSWORD</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Ketik ulang" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-register">
                    DAFTAR SEKARANG
                </button>
            </form>

            <div class="auth-links">
                Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
            </div>
        </div>
    </div>

</body>
</html>