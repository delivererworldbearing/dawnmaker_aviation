<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Dawnmaker Aviation</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dawnmaker.css') }}">
</head>
<body class="dm-login-bg">
    <div class="dm-login-card p-4 p-md-5">
        <div class="text-center mb-4">
            <div class="mb-2" style="font-size: 2.5rem; color: #f59e0b;">
                <i class="bi bi-airplane-engines-fill"></i>
            </div>
            <h3 class="mb-1 dm-brand-text">DAWNMAKER <span class="dm-brand-accent">AVIATION</span></h3>
            <p class="small mb-0" style="color: #cbd5e1;">Sistem Manajemen Awak Penerbang</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success py-2 small">{{ session('success') }}</div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label small">Email</label>
                <input type="text"
                       name="email"
                       id="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}"
                       placeholder="nama@dawnmaker.com">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label small">Password</label>
                <input type="password"
                       name="password"
                       id="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Masukkan password">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label small" for="remember" style="color: #cbd5e1;">Ingat saya</label>
            </div>

            <button type="submit" class="btn btn-dawn w-100 py-2">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Kokpit
            </button>
        </form>

        <div class="mt-4 pt-3 small" style="border-top: 1px solid rgba(255,255,255,0.12); color: #94a3b8;">
            <div class="mb-1"><strong style="color:#f59e0b;">Akun Demo:</strong></div>
            <div>Admin: <code>admin@dawnmaker.com</code> / <code>admin123</code></div>
            <div>Pilot: <code>phainon@dawnmaker.com</code> / <code>pilot123</code></div>
        </div>
    </div>
</body>
</html>
