<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Rental Drone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .login-container {
            max-width: 420px;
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
            padding: 12px 16px;
            border-radius: 12px;
            border: 1.5px solid #e2e8f0;
            transition: all 0.2s ease-in-out;
            font-size: 0.95rem;
        }

        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
            border-color: #3b82f6;
            outline: none;
        }

        /* Tombol Login Utama */
        .btn-primary {
            background: #2563eb;
            border: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-primary:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        /* Tombol Registrasi */
        .btn-outline-secondary {
            border: 1.5px solid #e2e8f0;
            color: #475569;
            padding: 10px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.2s;
        }

        .btn-outline-secondary:hover {
            background-color: #f8fafc;
            color: #1e293b;
            border-color: #cbd5e1;
        }

        .alert {
            border-radius: 12px;
            font-size: 0.85rem;
            border: none;
            background-color: #fee2e2;
            color: #b91c1c;
        }

        .brand-logo {
            width: 64px;
            height: 64px;
            background: #eff6ff;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px auto;
            color: #2563eb;
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 25px 0;
            color: #94a3b8;
            font-size: 0.8rem;
        }

        .divider::before, .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e2e8f0;
        }

        .divider:not(:empty)::before { margin-right: .5em; }
        .divider:not(:empty)::after { margin-left: .5em; }

        .footer-note {
            font-size: 0.75rem;
            color: #94a3b8;
            line-height: 1.5;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="card">
        <div class="card-header-custom">
            <div class="brand-logo">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M7 2a1 1 0 1 1 2 0v1h3a1 1 0 0 1 1 1v2.5s2.5.5 2.5 1.5-2.5 1.5-2.5 1.5V12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9.5S.5 9 .5 8s2.5-1.5 2.5-1.5V4a1 1 0 0 1 1-1h3V2ZM3.5 11h9V7.5a.5.5 0 0 0-.5-.5H4a.5.5 0 0 0-.5.5V11Z"/>
                </svg>
            </div>
            <h3>Rental Drone</h3>
            <p class="text-muted small">Masuk untuk mengelola penyewaan</p>
        </div>

        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" id="email" placeholder="contoh@email.com" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" id="password" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 shadow-sm">Login</button>
            </form>
            
            <div class="divider">ATAU</div>

            <div class="d-grid">
                <a href="{{ url('/register') }}" class="btn btn-outline-secondary">Daftar Akun Baru</a>
            </div>

            <div class="text-center mt-4 footer-note">
                <p class="mb-0">Gunakan akun admin yang telah dibuat melalui database seeder.</p>
            </div>
        </div>
    </div>
</div>

</body>
</html>