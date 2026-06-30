<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KerajinanKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: url('https://images.unsplash.com/photo-1565193566173-7a0ee3dbe261?w=1920&h=1080&fit=crop') center/cover no-repeat;
            position: relative;
        }
        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(255,255,255,0.6);
            backdrop-filter: blur(8px);
        }
        .login-card {
            position: relative;
            z-index: 1;
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(12px);
            border-radius: 16px;
            padding: 40px 36px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.15);
        }
        .login-card h2 {
            text-align: center;
            color: #1e293b;
            font-weight: 700;
            margin-bottom: 8px;
            font-size: 1.6rem;
        }
        .login-card .subtitle {
            text-align: center;
            color: #4f46e5;
            font-weight: 500;
            font-size: 0.85rem;
            margin-bottom: 28px;
        }
        .form-label {
            font-weight: 500;
            color: #334155;
            font-size: 0.85rem;
        }
        .form-control {
            border-radius: 8px;
            padding: 10px 14px;
            border: 1px solid #e2e8f0;
            font-size: 0.9rem;
        }
        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79,70,229,0.15);
        }
        .btn-login {
            width: 100%;
            background: #3b82f6;
            color: #fff;
            border: none;
            padding: 11px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: background 0.2s;
        }
        .btn-login:hover { background: #2563eb; color: #fff; }
        .footer-text {
            text-align: center;
            margin-top: 18px;
            font-size: 0.8rem;
            color: #64748b;
        }
        .alert { font-size: 0.85rem; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>Login</h2>
        <p class="subtitle">KerajinanKu | Sistem Informasi</p>

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="/login">
            @csrf
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control @error('username') is-invalid @enderror"
                       value="{{ old('username') }}" placeholder="Masukkan username" autofocus>
                @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                       placeholder="Masukkan password">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-login mt-2">Login</button>
        </form>
        <p class="footer-text">KerajinanKu | Sistem Informasi</p>
    </div>
</body>
</html>
