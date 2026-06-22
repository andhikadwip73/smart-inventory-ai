<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Smart Inventory AI</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            background: #0F0E1A;
            overflow: hidden;
        }

        /* ===== LEFT PANEL ===== */
        .left-panel {
            width: 52%;
            background: linear-gradient(145deg, #1A1A3E 0%, #2A2D6E 50%, #1E1060 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 48px;
            position: relative;
            overflow: hidden;
        }

        /* Decorative blobs */
        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.25;
            pointer-events: none;
        }
        .blob-1 {
            width: 380px; height: 380px;
            background: #5B4FCF;
            top: -100px; left: -80px;
        }
        .blob-2 {
            width: 280px; height: 280px;
            background: #4CD9C0;
            bottom: -60px; right: -60px;
        }
        .blob-3 {
            width: 200px; height: 200px;
            background: #A855F7;
            top: 50%; left: 60%;
            transform: translate(-50%, -50%);
        }

        .left-content {
            position: relative;
            z-index: 1;
            text-align: center;
            max-width: 400px;
        }

        .brand-logo {
            width: 68px; height: 68px;
            background: linear-gradient(135deg, #5B4FCF, #7B6FE0);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            font-size: 30px;
            color: white;
            box-shadow: 0 12px 32px rgba(91, 79, 207, 0.5);
        }

        .brand-title {
            font-size: 28px;
            font-weight: 800;
            color: #FFFFFF;
            letter-spacing: -0.5px;
            margin-bottom: 8px;
        }

        .brand-title span {
            color: #4CD9C0;
        }

        .brand-subtitle {
            font-size: 14px;
            color: #8A8FBB;
            line-height: 1.6;
            margin-bottom: 48px;
        }

        /* Feature cards */
        .feature-cards {
            display: flex;
            flex-direction: column;
            gap: 14px;
            width: 100%;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 14px;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            text-align: left;
            backdrop-filter: blur(10px);
        }

        .feature-icon {
            width: 42px; height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .feature-icon.purple { background: rgba(91, 79, 207, 0.3); color: #9B8FEE; }
        .feature-icon.teal   { background: rgba(76, 217, 192, 0.2); color: #4CD9C0; }
        .feature-icon.yellow { background: rgba(251, 191, 36, 0.2); color: #FBD024; }

        .feature-text .title {
            font-size: 13px;
            font-weight: 600;
            color: #FFFFFF;
            margin-bottom: 2px;
        }

        .feature-text .desc {
            font-size: 11.5px;
            color: #7A7FA8;
        }

        /* ===== RIGHT PANEL ===== */
        .right-panel {
            width: 48%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 56px;
            background: #FFFFFF;
        }

        .login-box {
            width: 100%;
            max-width: 380px;
        }

        .login-header {
            margin-bottom: 36px;
        }

        .login-header .welcome {
            font-size: 13px;
            color: #5B4FCF;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .login-header h2 {
            font-size: 26px;
            font-weight: 800;
            color: #1A1A2E;
            letter-spacing: -0.5px;
            margin-bottom: 6px;
        }

        .login-header p {
            font-size: 13.5px;
            color: #8A8FA8;
        }

        /* Form */
        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 7px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9CA3AF;
            font-size: 16px;
        }

        .form-input {
            width: 100%;
            padding: 11px 14px 11px 42px;
            border: 1.5px solid #E5E7EB;
            border-radius: 10px;
            font-size: 13.5px;
            font-family: 'Inter', sans-serif;
            color: #1A1A2E;
            background: #F9FAFB;
            transition: all 0.2s ease;
            outline: none;
        }

        .form-input:focus {
            border-color: #5B4FCF;
            background: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(91, 79, 207, 0.1);
        }

        .form-input::placeholder {
            color: #C4C8D4;
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9CA3AF;
            font-size: 16px;
            cursor: pointer;
            background: none;
            border: none;
            padding: 0;
        }

        .toggle-password:hover {
            color: #5B4FCF;
        }

        /* Remember + Forgot */
        .form-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 13px;
            color: #6B7280;
            cursor: pointer;
        }

        .remember-me input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: #5B4FCF;
            cursor: pointer;
        }

        .forgot-link {
            font-size: 12.5px;
            color: #5B4FCF;
            text-decoration: none;
            font-weight: 600;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        /* Submit button */
        .btn-login {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #5B4FCF, #7B6FE0);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.25s ease;
            letter-spacing: 0.02em;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(91, 79, 207, 0.4);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* Error alert */
        .alert-error {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            border-radius: 10px;
            padding: 11px 14px;
            font-size: 13px;
            color: #DC2626;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 18px;
        }

        /* Bottom text */
        .login-bottom {
            margin-top: 28px;
            text-align: center;
        }

        .ai-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: linear-gradient(135deg, rgba(91,79,207,0.08), rgba(76,217,192,0.08));
            border: 1px solid rgba(91, 79, 207, 0.15);
            border-radius: 20px;
            padding: 6px 14px;
            font-size: 12px;
            color: #5B4FCF;
            font-weight: 500;
        }
    </style>
</head>
<body>

    <!-- LEFT PANEL -->
    <div class="left-panel">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>

        <div class="left-content">
            <div class="brand-logo">
                <i class="bi bi-boxes"></i>
            </div>
            <h1 class="brand-title">Smart <span>Inventory</span> AI</h1>
            <p class="brand-subtitle">
                Sistem manajemen stok cerdas berbasis AI<br>untuk usaha kuliner di lingkungan kampus.
            </p>

            <div class="feature-cards">
                <div class="feature-card">
                    <div class="feature-icon purple">
                        <i class="bi bi-robot"></i>
                    </div>
                    <div class="feature-text">
                        <div class="title">Prediksi Stok AI</div>
                        <div class="desc">Rekomendasi kebutuhan stok besok secara otomatis</div>
                    </div>
                </div>
                <div class="feature-card">
                    <div class="feature-icon teal">
                        <i class="bi bi-bar-chart-line"></i>
                    </div>
                    <div class="feature-text">
                        <div class="title">Analisis Penjualan</div>
                        <div class="desc">Pantau tren penjualan harian & mingguan secara real-time</div>
                    </div>
                </div>
                <div class="feature-card">
                    <div class="feature-icon yellow">
                        <i class="bi bi-bell-fill"></i>
                    </div>
                    <div class="feature-text">
                        <div class="title">Peringatan Stok</div>
                        <div class="desc">Notifikasi otomatis saat stok hampir habis</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="right-panel">
        <div class="login-box">

            <div class="login-header">
                <div class="welcome">Selamat Datang 👋</div>
                <h2>Masuk ke Akun Anda</h2>
                <p>Kelola inventaris dengan lebih cerdas dan efisien</p>
            </div>

            <!-- Error Messages -->
            @if($errors->any())
            <div class="alert-error">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ $errors->first() }}
            </div>
            @endif

            @if(session('error'))
            <div class="alert-error">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ session('error') }}
            </div>
            @endif

            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">Email</label>
                    <div class="input-wrapper">
                        <i class="bi bi-envelope input-icon"></i>
                        <input
                            type="email"
                            name="email"
                            class="form-input"
                            placeholder="nama@email.com"
                            value="{{ old('email') }}"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="input-wrapper">
                        <i class="bi bi-lock input-icon"></i>
                        <input
                            type="password"
                            name="password"
                            id="passwordInput"
                            class="form-input"
                            placeholder="Masukkan password"
                            required
                        >
                        <button type="button" class="toggle-password" onclick="togglePassword()">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="form-footer">
                    <label class="remember-me">
                        <input type="checkbox" name="remember">
                        Ingat saya
                    </label>
                    <a href="#" class="forgot-link">Lupa password?</a>
                </div>

                <button type="submit" class="btn-login">
                    <i class="bi bi-arrow-right-circle-fill"></i>
                    Masuk Sekarang
                </button>
            </form>

            <div class="login-bottom">
                <div class="ai-badge">
                    <i class="bi bi-stars"></i>
                    Powered by AI · Smart Inventory System
                </div>
            </div>

        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('passwordInput');
            const icon = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>
</body>
</html>