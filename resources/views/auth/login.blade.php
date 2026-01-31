<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sistem Informasi Arsip</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f9;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: url('img/gedung.jpg'); 
            background-size: cover;
            background-blend-mode: overlay;
        }
        
        .login-card {
            width: 100%;
            max-width: 450px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            border-top: 5px solid #0d6efd; /* Garis Biru Dinas atas */
        }

        .login-header {
            background-color: #ffffff;
            padding: 35px 20px 15px;
            text-align: center;
            border-bottom: 1px solid #f0f2f5;
        }

        /* --- CSS BARU UNTUK 2 LOGO --- */
        .logo-container {
            display: flex;          /* Biar sejajar ke samping */
            justify-content: center; /* Biar di tengah */
            align-items: center;     /* Biar rata tengah secara vertikal */
            gap: 25px;               /* Jarak antar kedua logo */
            margin-bottom: 20px;
        }

        .logo-dinas {
            height: 75px;   /* Kita atur tingginya, lebarnya menyesuaikan otomatis */
            width: auto;
            filter: drop-shadow(0px 2px 2px rgba(0,0,0,0.1)); /* Efek bayangan halus */
        }
        /* --------------------------- */

        .app-title {
            font-weight: 800;
            color: #212529;
            font-size: 1.3rem;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .app-subtitle {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 0;
            font-weight: 500;
        }

        .login-body {
            padding: 40px 30px;
        }

        .form-control {
            padding: 12px;
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            font-size: 0.95rem;
        }

        .form-control:focus {
            background-color: #fff;
            border-color: #0d6efd;
            box-shadow: none;
        }

        .btn-login {
            background-color: #0d6efd;
            border: none;
            padding: 12px;
            font-weight: 600;
            width: 100%;
            border-radius: 5px;
            font-size: 1rem;
            transition: all 0.2s;
        }

        .btn-login:hover {
            background-color: #0b5ed7;
            transform: translateY(-2px);
        }

        .form-label {
            font-size: 0.8rem;
            letter-spacing: 1px;
            color: #8898aa;
        }
        
        .auth-links { text-align: center; margin-top: 20px; font-size: 0.9rem; }
        .auth-links a { text-decoration: none; color: #0d6efd; font-weight: 600; }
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
            
            <h1 class="app-title">Sistem Informasi Arsip Surat</h1>
            <p class="app-subtitle">Dinas Pekerjaan Umum dan Penataan Ruang</p>
        </div>

        <div class="login-body">
            @if ($errors->any())
                <div class="alert alert-danger text-center p-2 mb-4 small bg-danger text-white border-0 fw-bold">
                    Login Gagal. Periksa Email dan Password.
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label text-uppercase fw-bold">Email/Username</label>
                    <input type="email" name="email" class="form-control" placeholder="Email/Username" required autofocus>
                </div>

                <div class="mb-4">
                    <label class="form-label text-uppercase fw-bold">Password</label>

                    <div class="input-group">
                        <input type="password" name="password" id="passwordInput" class="form-control" placeholder="••••••••" required>
                        
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword" style="border-color: #e9ecef;">
                            <i class="bi bi-eye-slash" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                        <label class="form-check-label small text-secondary" for="remember_me">
                            Ingat Saya di Perangkat Ini
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-login">
                    MASUK KE SISTEM
                </button>
            </form>

            <div class="auth-links">
                Belum punya akun? <a href="{{ route('register') }}">Daftar Pegawai Baru</a>
            </div>
        </div>
    </div>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#passwordInput');
        const icon = document.querySelector('#toggleIcon');

        togglePassword.addEventListener('click', function (e) {
            // 1. Cek tipe saat ini (password atau text?)
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            
            // 2. Ubah tipenya
            password.setAttribute('type', type);

            // 3. Ganti Ikon (Mata Melek <-> Mata Merem)
            if (type === 'text') {
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            } else {
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            }
        });
    </script>

</body>
</html>
