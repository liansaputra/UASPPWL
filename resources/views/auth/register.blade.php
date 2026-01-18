<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Rental Drone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px 0;
        }

        .register-container {
            max-width: 450px;
            width: 100%;
            padding: 20px;
        }

        .card {
            border: none;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .card-header-custom {
            background: #ffffff;
            padding: 40px 30px 10px 30px;
            text-align: center;
            border: none;
        }

        .card-header-custom h3 {
            font-weight: 700;
            color: #1e293b;
            letter-spacing: -1px;
            margin-bottom: 5px;
        }

        .card-body {
            padding: 20px 40px 40px 40px;
            background: #ffffff;
        }

        .form-label {
            font-weight: 600;
            color: #475569;
            font-size: 0.85rem;
            margin-bottom: 8px;
        }

        .form-control {
            padding: 10px 16px;
            border-radius: 12px;
            border: 1.5px solid #e2e8f0;
            transition: all 0.2s ease-in-out;
            font-size: 0.95rem;
        }

        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.1);
            border-color: #22c55e;
            outline: none;
        }

        /* Tombol Daftar Utama */
        .btn-success {
            background: #10b981;
            border: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-success:hover {
            background: #059669;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .brand-logo {
            width: 64px;
            height: 64px;
            background: #ecfdf5;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px auto;
            color: #10b981;
        }

        .login-link {
            color: #10b981;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link:hover {
            text-decoration: underline;
        }

        .footer-text {
            font-size: 0.85rem;
            color: #64748b;
        }

        /* Menghilangkan margin bawah ekstra pada form terakhir */
        .mb-3:last-of-type {
            margin-bottom: 1.5rem !important;
        }
    </style>
</head>
<body>

<div class="register-container">
    <div class="card shadow-sm">
        <div class="card-header-custom">
            <div class="brand-logo">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1h8Zm-7.978-1A.261.261 0 0 1 7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002a.274.274 0 0 1-.014.002H7.022ZM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM6.936 9.28a5.88 5.88 0 0 0-1.23-.247A7.35 7.35 0 0 0 5 9c-4 0-5 3-5 4 0 .667.333 1 1 1h4.216A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816ZM4.92 10A5.493 5.493 0 0 0 4 13H1c0-.26.164-1.03.76-1.724C2.307 10.635 3.27 10 5 10c.145 0 .285.005.42.015a.504.504 0 0 1-.501.485ZM3 5a2 2 0 1 1-4 0 2 2 0 0 1 4 0Z"/>
                </svg>
            </div>
            <h3>Daftar Akun</h3>
            <p class="text-muted small">Mulai petualangan drone Anda sekarang</p>
        </div>

        <div class="card-body">
            <form action="{{ url('/register') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" placeholder="Masukkan nama lengkap" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                </div>
                
                <button type="submit" class="btn btn-success w-100 shadow-sm">Daftar Sekarang</button>
            </form>
            
            <div class="text-center mt-4 footer-text">
                Sudah punya akun? <a href="{{ url('/login') }}" class="login-link">Login di sini</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>