<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deadline. — Masuk / Daftar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f4f1ea;
            background-image: radial-gradient(#d5cfc2 1.2px, transparent 1.2px);
            background-size: 24px 24px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            color: #1a1a1a;
        }

        .auth-card {
            width: 100%;
            max-width: 440px;
            background: #fffdf9;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.08);
            border: 1px solid #e6e0d5;
        }

        .auth-header {
            background: #171717;
            color: #ffffff;
            padding: 32px 28px 28px;
            position: relative;
            overflow: hidden;
        }

        .auth-header h1 {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1.15;
            margin-bottom: 10px;
            max-width: 280px;
        }

        .auth-header p {
            font-size: 0.92rem;
            color: #c7c7c7;
            line-height: 1.5;
            max-width: 290px;
        }

        .header-badge {
            position: absolute;
            right: -14px;
            top: 22px;
            width: 82px;
            height: 82px;
            border-radius: 20px;
            background: #d8eadb;
            border: 2px solid #2b2b2b;
            transform: rotate(12deg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #171717;
        }

        .auth-body {
            padding: 24px 28px 30px;
        }

        .tab-switcher {
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #efebe2;
            padding: 5px;
            border-radius: 14px;
            margin-bottom: 20px;
            gap: 4px;
        }

        .tab-btn {
            border: none;
            background: transparent;
            padding: 10px 12px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 700;
            color: #6b675e;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .tab-btn span {
            color: #4f7d63;
            font-size: 0.8rem;
            margin-right: 4px;
            font-weight: 800;
        }

        .tab-btn.active {
            background: #ffffff;
            color: #171717;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        .tab-btn.active span {
            color: #171717;
        }

        .alert-error {
            background: #fdecec;
            color: #8f2d2d;
            border: 1px solid #f5c6c6;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 0.88rem;
            font-weight: 500;
            margin-bottom: 18px;
        }

        .alert-success {
            background: #e9f6ec;
            color: #1e5f34;
            border: 1px solid #bfe4c9;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 0.88rem;
            font-weight: 500;
            margin-bottom: 18px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 700;
            margin-bottom: 6px;
            color: #262626;
        }

        .input-wrapper {
            position: relative;
        }

        .form-control {
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1.5px solid #dfd8cb;
            background: #ffffff;
            font-family: inherit;
            font-size: 0.92rem;
            color: #1a1a1a;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control::placeholder {
            color: #a19b8f;
        }

        .form-control:focus {
            border-color: #171717;
            box-shadow: 0 0 0 3px rgba(23, 23, 23, 0.08);
        }

        .form-control.has-toggle {
            padding-right: 44px;
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #6b675e;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
        }

        .password-toggle:hover {
            color: #171717;
        }

        .submit-btn {
            width: 100%;
            margin-top: 8px;
            padding: 13px 16px;
            border: none;
            border-radius: 12px;
            background: #171717;
            color: #ffffff;
            font-family: inherit;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.1s ease;
        }

        .submit-btn:hover {
            background: #2e2e2e;
        }

        .submit-btn:active {
            transform: scale(0.99);
        }

        .hidden {
            display: none !important;
        }
    </style>
</head>
<body>
    @php
        $initialTab = old('form_type', session('auth_tab', 'login'));
    @endphp

    <div class="auth-card">
        <div class="auth-header">
            <h1 id="header-title">
                {{ $initialTab === 'register' ? 'Buka lembar baru.' : 'Kembali fokus.' }}
            </h1>
            <p id="header-subtitle">
                {{ $initialTab === 'register'
                    ? 'Buat akun untuk mulai mencatat tugas dan tenggatmu.'
                    : 'Masuk untuk melanjutkan catatan tugas dan tenggatmu.' }}
            </p>
            <div class="header-badge" aria-hidden="true">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="4" y="4" width="16" height="16" rx="3"></rect>
                    <path d="m9 12 2 2 4-4"></path>
                </svg>
            </div>
        </div>

        <div class="auth-body">
            <div class="tab-switcher">
                <button type="button" class="tab-btn {{ $initialTab === 'login' ? 'active' : '' }}" id="tab-login" onclick="switchTab('login')">
                    <span>01</span> Masuk
                </button>
                <button type="button" class="tab-btn {{ $initialTab === 'register' ? 'active' : '' }}" id="tab-register" onclick="switchTab('register')">
                    <span>02</span> Daftar akun
                </button>
            </div>

            @if (session('success'))
                <div id="auth-success-alert" class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any() || session('error'))
                <div id="auth-error-alert" class="alert-error">
                    {{ session('error') ?? $errors->first() }}
                </div>
            @endif

            <form id="form-login" method="POST" action="{{ route('login.post') }}" class="{{ $initialTab === 'login' ? '' : 'hidden' }}">
                @csrf
                <input type="hidden" name="form_type" value="login">

                <div class="form-group">
                    <label for="login-email">Email kampus</label>
                    <input type="email" id="login-email" name="email" class="form-control" placeholder="Contoh: adellia@binus.ac.id" value="{{ old('form_type') === 'login' ? old('email') : '' }}" required>
                </div>

                <div class="form-group">
                    <label for="login-password">Kata sandi</label>
                    <div class="input-wrapper">
                        <input type="password" id="login-password" name="password" class="form-control has-toggle" placeholder="Masukkan kata sandi" required>
                        <button type="button" class="password-toggle" onclick="togglePassword('login-password', this)" aria-label="Tampilkan kata sandi">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"></path>
                                <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"></path>
                                <line x1="1" y1="1" x2="23" y2="23"></line>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="submit-btn">Masuk</button>
            </form>

            <form id="form-register" method="POST" action="{{ route('register.post') }}" class="{{ $initialTab === 'register' ? '' : 'hidden' }}">
                @csrf
                <input type="hidden" name="form_type" value="register">

                <div class="form-group">
                    <label for="register-name">Nama lengkap</label>
                    <input type="text" id="register-name" name="name" class="form-control" placeholder="Contoh: Adellia Valencia" value="{{ old('form_type') === 'register' ? old('name') : '' }}" required>
                </div>

                <div class="form-group">
                    <label for="register-email">Email kampus</label>
                    <input type="email" id="register-email" name="email" class="form-control" placeholder="Contoh: adellia@binus.ac.id" value="{{ old('form_type') === 'register' ? old('email') : '' }}" required>
                </div>

                <div class="form-group">
                    <label for="register-password">Kata sandi</label>
                    <div class="input-wrapper">
                        <input type="password" id="register-password" name="password" class="form-control has-toggle" placeholder="Minimal 8 karakter" required>
                        <button type="button" class="password-toggle" onclick="togglePassword('register-password', this)" aria-label="Tampilkan kata sandi">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"></path>
                                <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"></path>
                                <line x1="1" y1="1" x2="23" y2="23"></line>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="register-password-confirmation">Konfirmasi kata sandi</label>
                    <div class="input-wrapper">
                        <input type="password" id="register-password-confirmation" name="password_confirmation" class="form-control has-toggle" placeholder="Ulangi kata sandi" required>
                        <button type="button" class="password-toggle" onclick="togglePassword('register-password-confirmation', this)" aria-label="Tampilkan kata sandi">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"></path>
                                <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"></path>
                                <line x1="1" y1="1" x2="23" y2="23"></line>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="submit-btn">Buat akun</button>
            </form>
        </div>
    </div>

    <script>
        const EYE_OPEN_SVG = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
            <circle cx="12" cy="12" r="3"></circle>
        </svg>`;

        const EYE_OFF_SVG = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"></path>
            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"></path>
            <line x1="1" y1="1" x2="23" y2="23"></line>
        </svg>`;

        function switchTab(tab) {
            const isRegister = tab === 'register';

            document.getElementById('tab-login').classList.toggle('active', !isRegister);
            document.getElementById('tab-register').classList.toggle('active', isRegister);

            document.getElementById('form-login').classList.toggle('hidden', isRegister);
            document.getElementById('form-register').classList.toggle('hidden', !isRegister);

            document.getElementById('header-title').textContent = isRegister
                ? 'Buka lembar baru.'
                : 'Kembali fokus.';

            document.getElementById('header-subtitle').textContent = isRegister
                ? 'Buat akun untuk mulai mencatat tugas dan tenggatmu.'
                : 'Masuk untuk melanjutkan catatan tugas dan tenggatmu.';

            const errorAlert = document.getElementById('auth-error-alert');
            if (errorAlert) {
                errorAlert.style.display = 'none';
            }

            const successAlert = document.getElementById('auth-success-alert');
            if (successAlert) {
                successAlert.style.display = 'none';
            }
        }

        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.innerHTML = isHidden ? EYE_OPEN_SVG : EYE_OFF_SVG;
        }
    </script>
</body>
</html>