<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Warung Sembako Ahmad</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            background: #f0f2f5;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        /* ── Wrapper ── */
        .login-wrapper {
            width: 100%;
            max-width: 900px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 24px 64px rgba(0,0,0,0.18);
            display: flex;
            min-height: 560px;
            animation: slideUp 0.45s cubic-bezier(.22,.68,0,1.2) both;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(28px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── Panel Kiri (Branding) ── */
        .brand-panel {
            width: 42%;
            flex-shrink: 0;
            background: linear-gradient(160deg, #1a2035 0%, #0f3460 60%, #1a2035 100%);
            position: relative;
            overflow: hidden;
            padding: 48px 36px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: #fff;
        }

        /* Decorative circles */
        .brand-panel::before {
            content: '';
            position: absolute;
            width: 280px; height: 280px;
            border-radius: 50%;
            border: 40px solid rgba(255,255,255,0.04);
            top: -80px; right: -80px;
            pointer-events: none;
        }
        .brand-panel::after {
            content: '';
            position: absolute;
            width: 200px; height: 200px;
            border-radius: 50%;
            border: 30px solid rgba(255,255,255,0.05);
            bottom: -50px; left: -50px;
            pointer-events: none;
        }
        .deco-circle {
            position: absolute;
            width: 120px; height: 120px;
            border-radius: 50%;
            background: rgba(13,110,253,0.12);
            bottom: 80px; right: -30px;
            pointer-events: none;
        }

        .brand-logo {
            width: 180px;
            height: 180px;
            background: transparent;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
            overflow: hidden;
        }
        .brand-logo img { width: 100%; height: 100%; object-fit: contain;  display: flex; align-items: center; justify-content: center; }
        .brand-title { font-size: 1.35rem; font-weight: 800; line-height: 1.2; margin-bottom: 6px; }
        .brand-sub   { font-size: 0.82rem; color: rgba(255,255,255,0.55); line-height: 1.5; }

        .feature-list { list-style: none; padding: 0; margin: 0; }
        .feature-list li {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255,255,255,0.07);
            font-size: 0.85rem; color: rgba(255,255,255,0.75);
        }
        .feature-list li:last-child { border-bottom: none; }
        .feature-list .fi {
            width: 32px; height: 32px; border-radius: 8px; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.95rem;
        }
        .fi-blue   { background: rgba(13,110,253,0.25);  color: #6ea8fe; }
        .fi-green  { background: rgba(25,135,84,0.25);   color: #75b798; }
        .fi-orange { background: rgba(253,126,20,0.25);  color: #ffa756; }
        .fi-purple { background: rgba(111,66,193,0.25);  color: #c29ffa; }

        .brand-footer {
            font-size: 0.72rem;
            color: rgba(255,255,255,0.3);
            margin-top: 8px;
        }

        /* ── Panel Kanan (Form) ── */
        .form-panel {
            flex: 1;
            background: #fff;
            padding: 48px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-panel .welcome-label {
            font-size: 0.75rem; font-weight: 700; letter-spacing: .12em;
            text-transform: uppercase; color: #0d6efd; margin-bottom: 6px;
        }
        .form-panel h2 {
            font-size: 1.65rem; font-weight: 800;
            color: #1a2035; margin-bottom: 6px;
        }
        .form-panel .sub-text {
            font-size: 0.85rem; color: #6c757d; margin-bottom: 36px;
        }

        .form-label { font-size: 0.82rem; font-weight: 600; color: #374151; margin-bottom: 6px; }

        .input-group-text {
            background: #f8f9fa;
            border-right: none;
            color: #6c757d;
        }
        .form-control {
            border-left: none;
            font-size: 0.9rem;
            padding: 10px 14px;
        }
        .form-control:focus { box-shadow: none; border-color: #0d6efd; }
        .input-group:focus-within .input-group-text { border-color: #0d6efd; color: #0d6efd; }
        .input-group:focus-within .form-control { border-color: #0d6efd; }

        .show-pass-btn {
            background: #f8f9fa; border: 1px solid #dee2e6; border-left: none;
            cursor: pointer; padding: 0 12px; color: #6c757d;
            transition: color 0.15s;
        }
        .show-pass-btn:hover { color: #0d6efd; }

        .btn-login {
            background: linear-gradient(135deg, #0d6efd, #0a58ca);
            border: none; color: #fff;
            padding: 12px; font-size: 0.95rem; font-weight: 700;
            border-radius: 10px; width: 100%;
            transition: all 0.2s; letter-spacing: .02em;
        }
        .btn-login:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(13,110,253,0.4); }
        .btn-login:active { transform: translateY(0); }

        .divider { position: relative; text-align: center; margin: 20px 0 4px; }
        .divider::before {
            content: ''; position: absolute; top: 50%; left: 0; right: 0;
            height: 1px; background: #e5e7eb;
        }
        .divider span {
            position: relative; background: #fff;
            padding: 0 12px; font-size: 0.75rem; color: #9ca3af;
        }

        .copyright {
            font-size: 0.72rem; color: #9ca3af;
            text-align: center; margin-top: 28px;
        }

        /* ── Alert error ── */
        .alert-login {
            border-radius: 10px; font-size: 0.85rem;
            border: none; background: #fff3cd;
            color: #856404; padding: 10px 14px;
            margin-bottom: 20px;
            display: flex; align-items: center; gap: 8px;
        }

        /* ── Mobile ── */
        @media (max-width: 700px) {
            body { padding: 0; align-items: stretch; background: #fff; }
            .login-wrapper {
                flex-direction: column;
                border-radius: 0;
                box-shadow: none;
                min-height: 100vh;
            }
            .brand-panel {
                width: 100%;
                padding: 28px 24px 24px;
                min-height: auto;
                flex-direction: row;
                align-items: center;
                gap: 16px;
            }
            .brand-panel::before, .brand-panel::after, .deco-circle { display: none; }
            .brand-top { display: flex; align-items: center; gap: 14px; }
            .brand-logo { width: 56px; height: 56px; margin-bottom: 0; }
            .brand-title { font-size: 1rem; }
            .brand-sub { font-size: 0.75rem; }
            .feature-list, .brand-footer, .brand-bottom { display: none !important; }
            .form-panel { padding: 28px 24px 36px; flex: 1; }
            .form-panel h2 { font-size: 1.35rem; }
            .form-panel .sub-text { margin-bottom: 24px; }
        }
        @media (min-width: 701px) {
            .brand-top {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<div class="login-wrapper">

    {{-- ── Panel Kiri ── --}}
    <div class="brand-panel">
        <div class="deco-circle"></div>

        <div class="brand-top ">
            <div class="brand-logo"><img src="{{ asset('images/logo.png') }}" alt="Logo Warung Sembako Ahmad"></div>
            <div>
                <div class="brand-title">Warung Sembako<br>Ahmad</div>
                <div class="brand-sub">Sistem Informasi Manajemen<br>Stok & Penjualan</div>
            </div>
        </div>

        {{-- <div class="brand-bottom">
            <ul class="feature-list mt-4">
                <li>
                    <div class="fi fi-blue"><i class="bi bi-graph-up-arrow"></i></div>
                    <span>Pantau penjualan & laporan real-time</span>
                </li>
                <li>
                    <div class="fi fi-green"><i class="bi bi-box-seam"></i></div>
                    <span>Manajemen stok & notifikasi menipis</span>
                </li>
                <li>
                    <div class="fi fi-orange"><i class="bi bi-receipt"></i></div>
                    <span>Cetak struk + QR Code transaksi</span>
                </li>
                <li>
                    <div class="fi fi-purple"><i class="bi bi-people"></i></div>
                    <span>Multi-role: Admin & Kasir</span>
                </li>
            </ul>
        </div> --}}

        <div class="brand-footer">
            STT Nurul Fikri · Skripsi 2025
        </div>
    </div>

    {{-- ── Panel Kanan ── --}}
    <div class="form-panel">
        <div class="welcome-label">Selamat datang</div>
        <h2>Masuk ke Akun</h2>
        <p class="sub-text">Silakan login untuk mengakses sistem.</p>

        @if($errors->any())
        <div class="alert-login">
            <i class="bi bi-exclamation-triangle-fill"></i>
            {{ $errors->first() }}
        </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="username"
                        class="form-control @error('username') is-invalid @enderror"
                        value="{{ old('username') }}"
                        placeholder="Masukkan username"
                        autofocus autocomplete="username">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="passwordInput"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Masukkan password"
                        autocomplete="current-password">
                    <button type="button" class="show-pass-btn" onclick="togglePass()" title="Tampilkan password">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check mb-0">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember" style="font-size:0.83rem;">Ingat saya</label>
                </div>
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
            </button>
        </form>

        <div class="copyright">
            &copy; {{ date('Y') }} Warung Sembako Ahmad · Laravel 10
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePass() {
    const input = document.getElementById('passwordInput');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}
</script>
</body>
</html>
