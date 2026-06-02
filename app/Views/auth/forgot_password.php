<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password — <?= APP_NAME ?></title>
    <meta name="description" content="Reset password sistem <?= APP_NAME ?>">
    <link rel="stylesheet" href="<?= base_url('assets/custom/fonts/inter/inter.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/custom/css/style.css') ?>">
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

<!-- Main Card -->
<div class="login-wrapper">
    <div class="login-card">

        <!-- Header -->
        <div class="login-header">
            <div class="logo-wrap">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M2 10.5L12 2l10 8.5V21a1 1 0 01-1 1H3a1 1 0 01-1-1V10.5z" opacity=".3"/>
                    <path d="M12 2L2 10.5V21a1 1 0 001 1h5v-7h8v7h5a1 1 0 001-1V10.5L12 2zm0 2.31L20 11v9h-3v-7H7v7H4V11l8-6.69zM9 14h2v6H9v-6zm4 0h2v6h-2v-6z"/>
                </svg>
            </div>
            <h1 class="login-title">Lupa Password</h1>
            <p class="login-subtitle">Masukkan email terdaftar untuk menerima link reset</p>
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

        <!-- Forgot Password Form -->
        <form id="forgotForm" action="<?= base_url('forgot-password') ?>" method="post" novalidate>
            <?= csrf_field() ?>

            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <div class="input-wrap">
                    <input
                        id="email"
                        name="email"
                        type="email"
                        class="form-input"
                        placeholder="Masukkan email terdaftar"
                        value="<?= old('email') ?>"
                        autocomplete="email"
                        required
                    >
                    <span class="input-icon">
                        <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="2" y="4" width="20" height="16" rx="2"/>
                            <path d="M22 6l-10 7L2 6"/>
                        </svg>
                    </span>
                </div>
                <span class="form-error-msg" id="emailError">Email wajib diisi dengan benar.</span>
            </div>

            <button type="submit" class="btn-login" id="btnSubmit">
                <div class="spinner"></div>
                <span class="btn-text">Kirim Link Reset</span>
                <span class="btn-icon">
                    <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path d="M5 12h14m-7-7l7 7-7 7"/>
                    </svg>
                </span>
            </button>
        </form>

        <!-- Footer -->
        <div class="login-footer">
            <p><a href="<?= base_url('login') ?>" class="forgot-link">&larr; Kembali ke Login</a></p>
        </div>

    </div>
</div>

<script>
    /* FLOATING PARTICLES */
    (function () {
        const container = document.getElementById('particles');
        for (let i = 0; i < 20; i++) {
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

    /* RIPPLE EFFECT */
    document.getElementById('btnSubmit').addEventListener('click', function (e) {
        const btn = this, rect = btn.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const ripple = document.createElement('span');
        ripple.className = 'ripple';
        ripple.style.cssText = `width:${size}px;height:${size}px;left:${e.clientX - rect.left - size / 2}px;top:${e.clientY - rect.top - size / 2}px;`;
        btn.appendChild(ripple);
        setTimeout(() => ripple.remove(), 700);
    });

    /* VALIDATION + LOADING */
    const form  = document.getElementById('forgotForm');
    const email = document.getElementById('email');
    const emailErr = document.getElementById('emailError');
    const btn   = document.getElementById('btnSubmit');

    function showError(input, errEl, message) {
        errEl.textContent = message;
        errEl.classList.add('show');
        input.style.borderColor = 'var(--danger)';
        input.classList.add('shake');
        input.addEventListener('animationend', () => input.classList.remove('shake'), { once: true });
    }
    email.addEventListener('input', () => { emailErr.classList.remove('show'); email.style.borderColor = ''; });

    form.addEventListener('submit', function (e) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!re.test(email.value.trim())) {
            e.preventDefault();
            showError(email, emailErr, 'Masukkan alamat email yang valid.');
            return;
        }
        btn.classList.add('loading');
        btn.disabled = true;
    });

    /* AUTO DISMISS ALERTS */
    document.querySelectorAll('.alert').forEach(function (el) {
        setTimeout(function () {
            el.style.transition = 'opacity 0.5s, transform 0.5s';
            el.style.opacity = '0';
            el.style.transform = 'translateY(-8px)';
            setTimeout(() => el.remove(), 500);
        }, 8000);
    });
</script>

</body>
</html>
