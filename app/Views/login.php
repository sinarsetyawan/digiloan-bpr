<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — BPR Kreditur</title>
    <meta name="description" content="Halaman login sistem BPR Kreditur">
    <link rel="stylesheet" href="<?= base_url('assets/custom/fonts/inter/inter.css') ?>">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --primary:       #2563eb;
            --primary-dark:  #1d4ed8;
            --primary-light: #3b82f6;
            --secondary:     #0f172a;
            --accent:        #06b6d4;
            --success:       #10b981;
            --danger:        #ef4444;
            --warning:       #f59e0b;
            --text-main:     #1e293b;
            --text-muted:    #64748b;
            --bg-card:       rgba(255,255,255,0.85);
            --border:        rgba(226,232,240,0.8);
            --shadow:        0 25px 60px rgba(0,0,0,0.18);
            --radius:        16px;
            --transition:    all 0.3s cubic-bezier(.4,0,.2,1);
        }

        html, body {
            height: 100%;
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 35%, #1e40af 70%, #0ea5e9 100%);
            position: relative;
            overflow: hidden;
        }

        /* ========== ANIMATED BACKGROUND ========== */
        .bg-canvas {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
        }

        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.25;
            animation: floatOrb 8s ease-in-out infinite;
        }
        .orb-1 {
            width: 500px; height: 500px;
            background: radial-gradient(circle, #3b82f6, #1d4ed8);
            top: -150px; left: -150px;
            animation-duration: 9s;
        }
        .orb-2 {
            width: 400px; height: 400px;
            background: radial-gradient(circle, #06b6d4, #0891b2);
            bottom: -120px; right: -120px;
            animation-duration: 11s;
            animation-delay: -3s;
        }
        .orb-3 {
            width: 300px; height: 300px;
            background: radial-gradient(circle, #8b5cf6, #6d28d9);
            top: 50%; right: 10%;
            animation-duration: 13s;
            animation-delay: -6s;
        }

        @keyframes floatOrb {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33%       { transform: translate(30px, -40px) scale(1.05); }
            66%       { transform: translate(-20px, 30px) scale(0.95); }
        }

        /* Grid dots */
        .bg-grid {
            position: fixed;
            inset: 0;
            background-image: radial-gradient(circle, rgba(255,255,255,0.06) 1px, transparent 1px);
            background-size: 40px 40px;
            z-index: 0;
        }

        /* Floating particles */
        .particles {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
        }
        .particle {
            position: absolute;
            width: 4px; height: 4px;
            border-radius: 50%;
            background: rgba(255,255,255,0.4);
            animation: particleFloat linear infinite;
        }

        @keyframes particleFloat {
            0%   { transform: translateY(100vh) rotate(0deg); opacity: 0; }
            10%  { opacity: 1; }
            90%  { opacity: 1; }
            100% { transform: translateY(-10vh) rotate(720deg); opacity: 0; }
        }

        /* ========== MAIN CONTAINER ========== */
        .login-wrapper {
            position: relative;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 24px;
        }

        .login-card {
            background: var(--bg-card);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: var(--radius);
            box-shadow: var(--shadow), 0 0 0 1px rgba(255,255,255,0.05) inset;
            width: 100%;
            max-width: 440px;
            padding: 48px 40px;
            animation: cardSlideUp 0.7s cubic-bezier(.34,1.56,.64,1) both;
        }

        @keyframes cardSlideUp {
            from { opacity: 0; transform: translateY(40px) scale(0.95); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* ========== LOGO & HEADER ========== */
        .login-header {
            text-align: center;
            margin-bottom: 36px;
        }

        .logo-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 68px; height: 68px;
            border-radius: 20px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            box-shadow: 0 8px 24px rgba(37,99,235,0.4);
            margin-bottom: 20px;
            animation: logoPulse 3s ease-in-out infinite;
        }

        @keyframes logoPulse {
            0%, 100% { box-shadow: 0 8px 24px rgba(37,99,235,0.4); }
            50%       { box-shadow: 0 8px 36px rgba(37,99,235,0.65); }
        }

        .logo-wrap svg {
            width: 34px; height: 34px;
            fill: white;
        }

        .login-title {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--text-main);
            letter-spacing: -0.5px;
            margin-bottom: 6px;
        }

        .login-subtitle {
            font-size: 0.88rem;
            color: var(--text-muted);
            font-weight: 400;
        }

        /* ========== ALERTS ========== */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 0.855rem;
            margin-bottom: 20px;
            animation: alertIn 0.4s ease both;
        }
        @keyframes alertIn {
            from { opacity: 0; transform: translateY(-8px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .alert-error {
            background: rgba(239,68,68,0.1);
            border: 1px solid rgba(239,68,68,0.25);
            color: #b91c1c;
        }
        .alert-success {
            background: rgba(16,185,129,0.1);
            border: 1px solid rgba(16,185,129,0.25);
            color: #065f46;
        }
        .alert svg { flex-shrink: 0; margin-top: 1px; }

        /* ========== FORM ========== */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 7px;
            letter-spacing: 0.01em;
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            pointer-events: none;
            transition: var(--transition);
        }

        .form-input {
            width: 100%;
            padding: 12px 44px 12px 44px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-size: 0.92rem;
            font-family: inherit;
            color: var(--text-main);
            background: rgba(255,255,255,0.7);
            transition: var(--transition);
            outline: none;
        }
        .form-input:focus {
            border-color: var(--primary);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.12);
        }
        .form-input:focus + .input-icon,
        .input-wrap:focus-within .input-icon {
            color: var(--primary);
        }
        .form-input::placeholder { color: #b0bec5; }

        /* Password toggle */
        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: var(--text-muted);
            padding: 4px;
            display: flex;
            align-items: center;
            transition: var(--transition);
        }
        .toggle-password:hover { color: var(--primary); }

        .form-error-msg {
            font-size: 0.78rem;
            color: var(--danger);
            margin-top: 5px;
            display: none;
        }
        .form-error-msg.show { display: block; }

        /* ========== REMEMBER & FORGOT ========== */
        .form-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.83rem;
            color: var(--text-muted);
            cursor: pointer;
            user-select: none;
        }
        .checkbox-label input[type="checkbox"] {
            width: 16px; height: 16px;
            accent-color: var(--primary);
            cursor: pointer;
        }

        .forgot-link {
            font-size: 0.83rem;
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
        }
        .forgot-link:hover { color: var(--primary-dark); text-decoration: underline; }

        /* ========== SUBMIT BUTTON ========== */
        .btn-login {
            width: 100%;
            padding: 13px 24px;
            border: none;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 600;
            font-family: inherit;
            color: white;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(37,99,235,0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            opacity: 0;
            transition: opacity 0.3s;
        }
        .btn-login:hover::before { opacity: 1; }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(37,99,235,0.45); }
        .btn-login:active { transform: translateY(0); }

        .btn-login .btn-text,
        .btn-login .btn-icon { position: relative; z-index: 1; }

        /* Ripple */
        .btn-login .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,0.35);
            transform: scale(0);
            animation: rippleEffect 0.6s linear;
            pointer-events: none;
        }
        @keyframes rippleEffect {
            to { transform: scale(4); opacity: 0; }
        }

        /* Loading spinner */
        .spinner {
            width: 18px; height: 18px;
            border: 2.5px solid rgba(255,255,255,0.4);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
            display: none;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .btn-login.loading .spinner { display: block; }
        .btn-login.loading .btn-text { display: none; }
        .btn-login.loading .btn-icon { display: none; }

        /* ========== DIVIDER ========== */
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 24px 0;
            color: var(--text-muted);
            font-size: 0.8rem;
        }
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        /* ========== FOOTER INFO ========== */
        .login-footer {
            text-align: center;
            margin-top: 24px;
        }
        .login-footer p {
            font-size: 0.78rem;
            color: var(--text-muted);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: rgba(37,99,235,0.08);
            color: var(--primary);
            border-radius: 20px;
            padding: 4px 10px;
            font-size: 0.72rem;
            font-weight: 600;
            margin-top: 12px;
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 480px) {
            .login-card  { padding: 36px 24px; }
            .login-title { font-size: 1.4rem; }
        }

        /* ========== FLOATING LABEL ANIMATION ========== */
        .input-wrap .form-input:not(:placeholder-shown) ~ .input-icon,
        .input-wrap .form-input:focus ~ .input-icon {
            color: var(--primary);
        }

        /* Input shake on error */
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%       { transform: translateX(-8px); }
            40%       { transform: translateX(8px); }
            60%       { transform: translateX(-5px); }
            80%       { transform: translateX(5px); }
        }
        .shake { animation: shake 0.4s ease; }
    </style>
</head>
<body>

<!-- Background layers -->
<div class="bg-canvas">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
</div>
<div class="bg-grid"></div>
<div class="particles" id="particles"></div>

<!-- Main Login Card -->
<div class="login-wrapper">
    <div class="login-card">

        <!-- Header -->
        <div class="login-header">
            <div class="logo-wrap">
                <!-- Bank/Finance icon -->
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M2 10.5L12 2l10 8.5V21a1 1 0 01-1 1H3a1 1 0 01-1-1V10.5z" opacity=".3"/>
                    <path d="M12 2L2 10.5V21a1 1 0 001 1h5v-7h8v7h5a1 1 0 001-1V10.5L12 2zm0 2.31L20 11v9h-3v-7H7v7H4V11l8-6.69zM9 14h2v6H9v-6zm4 0h2v6h-2v-6z"/>
                </svg>
            </div>
            <h1 class="login-title">Selamat Datang</h1>
            <p class="login-subtitle">Masuk ke Sistem BPR Kreditur</p>
        </div>

        <!-- Alerts -->
        <?php if (session('error')): ?>
        <div class="alert alert-error" role="alert">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/>
            </svg>
            <span><?= esc(session('error')) ?></span>
        </div>
        <?php endif; ?>

        <?php if (session('success')): ?>
        <div class="alert alert-success" role="alert">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
            <span><?= esc(session('success')) ?></span>
        </div>
        <?php endif; ?>

        <?php if (session('errors')): ?>
        <div class="alert alert-error" role="alert">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/>
            </svg>
            <ul style="margin:0;padding-left:16px;">
                <?php foreach (session('errors') as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <!-- Login Form -->
        <form id="loginForm" action="<?= base_url('login/authenticate') ?>" method="post" novalidate>
            <?= csrf_field() ?>

            <!-- Username / Email -->
            <div class="form-group">
                <label class="form-label" for="login">Username atau Email</label>
                <div class="input-wrap">
                    <input
                        id="login"
                        name="login"
                        type="text"
                        class="form-input"
                        placeholder="Masukkan username atau email"
                        value="<?= old('login') ?>"
                        autocomplete="username"
                        required
                    >
                    <span class="input-icon">
                        <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </span>
                </div>
                <span class="form-error-msg" id="loginError">Username atau email wajib diisi.</span>
            </div>

            <!-- Password -->
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <div class="input-wrap">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        class="form-input"
                        placeholder="Masukkan password Anda"
                        autocomplete="current-password"
                        required
                    >
                    <span class="input-icon">
                        <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0110 0v4"/>
                        </svg>
                    </span>
                    <button type="button" class="toggle-password" id="togglePassword" aria-label="Toggle password visibility">
                        <!-- Eye icon -->
                        <svg id="eyeIcon" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <!-- Eye-off icon (hidden by default) -->
                        <svg id="eyeOffIcon" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display:none">
                            <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </button>
                </div>
                <span class="form-error-msg" id="passwordError">Password wajib diisi (min. 6 karakter).</span>
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="form-row">
                <label class="checkbox-label">
                    <input type="checkbox" name="remember" id="remember" value="1">
                    Ingat saya
                </label>
                <a href="#" class="forgot-link">Lupa password?</a>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn-login" id="btnLogin">
                <div class="spinner"></div>
                <span class="btn-text">Masuk</span>
                <span class="btn-icon">
                    <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path d="M5 12h14m-7-7l7 7-7 7"/>
                    </svg>
                </span>
            </button>

        </form>

        <!-- Footer -->
        <div class="login-footer">
            <p>Sistem Informasi Kredit &copy; <?= date('Y') ?></p>
            <span class="badge">
                <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/>
                </svg>
                Koneksi Aman
            </span>
        </div>

    </div>
</div>

<script>
    /* =========================================
       FLOATING PARTICLES
    ========================================= */
    (function () {
        const container = document.getElementById('particles');
        const count = 20;
        for (let i = 0; i < count; i++) {
            const p = document.createElement('div');
            p.className = 'particle';
            p.style.cssText = `
                left:${Math.random() * 100}%;
                width:${2 + Math.random() * 4}px;
                height:${2 + Math.random() * 4}px;
                animation-duration:${8 + Math.random() * 14}s;
                animation-delay:${-Math.random() * 20}s;
                opacity:${0.2 + Math.random() * 0.4};
            `;
            container.appendChild(p);
        }
    })();

    /* =========================================
       PASSWORD TOGGLE
    ========================================= */
    const pwdInput   = document.getElementById('password');
    const toggleBtn  = document.getElementById('togglePassword');
    const eyeIcon    = document.getElementById('eyeIcon');
    const eyeOffIcon = document.getElementById('eyeOffIcon');

    toggleBtn.addEventListener('click', function () {
        const isHidden = pwdInput.type === 'password';
        pwdInput.type  = isHidden ? 'text' : 'password';
        eyeIcon.style.display    = isHidden ? 'none' : '';
        eyeOffIcon.style.display = isHidden ? '' : 'none';
    });

    /* =========================================
       RIPPLE EFFECT ON BUTTON
    ========================================= */
    document.getElementById('btnLogin').addEventListener('click', function (e) {
        const btn    = this;
        const rect   = btn.getBoundingClientRect();
        const size   = Math.max(rect.width, rect.height);
        const x      = e.clientX - rect.left - size / 2;
        const y      = e.clientY - rect.top  - size / 2;
        const ripple = document.createElement('span');
        ripple.className = 'ripple';
        ripple.style.cssText = `width:${size}px;height:${size}px;left:${x}px;top:${y}px;`;
        btn.appendChild(ripple);
        setTimeout(() => ripple.remove(), 700);
    });

    /* =========================================
       FORM VALIDATION + LOADING STATE
    ========================================= */
    const loginForm  = document.getElementById('loginForm');
    const loginInput = document.getElementById('login');
    const loginErr   = document.getElementById('loginError');
    const passwordErr = document.getElementById('passwordError');
    const btnLogin   = document.getElementById('btnLogin');

    function showError(input, errEl, message) {
        errEl.textContent = message;
        errEl.classList.add('show');
        input.style.borderColor = 'var(--danger)';
        input.classList.add('shake');
        input.addEventListener('animationend', () => input.classList.remove('shake'), { once: true });
    }

    function clearError(input, errEl) {
        errEl.classList.remove('show');
        input.style.borderColor = '';
    }

    loginInput.addEventListener('input', () => clearError(loginInput, loginErr));
    pwdInput.addEventListener('input',   () => clearError(pwdInput, passwordErr));

    loginForm.addEventListener('submit', function (e) {
        let valid = true;

        if (loginInput.value.trim().length < 3) {
            e.preventDefault();
            showError(loginInput, loginErr, 'Username atau email minimal 3 karakter.');
            valid = false;
        }

        if (pwdInput.value.length < 6) {
            e.preventDefault();
            showError(pwdInput, passwordErr, 'Password minimal 6 karakter.');
            valid = false;
        }

        if (valid) {
            btnLogin.classList.add('loading');
            btnLogin.disabled = true;
        }
    });

    /* =========================================
       AUTO DISMISS ALERTS AFTER 6s
    ========================================= */
    document.querySelectorAll('.alert').forEach(function (el) {
        setTimeout(function () {
            el.style.transition = 'opacity 0.5s, transform 0.5s';
            el.style.opacity    = '0';
            el.style.transform  = 'translateY(-8px)';
            setTimeout(() => el.remove(), 500);
        }, 6000);
    });
</script>

</body>
</html>
