<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk &mdash; SIA KOMAK-TI IPB</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg-canvas: #eef3fa;
            --bg-surface: #ffffff;
            --border: #dce4f0;
            --border-strong: #c3d0e3;
            --ink: #102138;
            --ink-sub: #4a5e78;
            --ink-muted: #788ba3;
            --brand-dark: #0b1e3d;
            --brand-accent: #1e5aa8;
            --brand-gold: #f0b849;
            --brand-soft: #eaf1fb;
            --danger: #c02820;
            --danger-bg: #fef2f2;
            --danger-border: #fecaca;
        }
        body {
            font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #eaf0f9;
            background-image:
                radial-gradient(rgba(15, 37, 68, 0.07) 1px, transparent 1px),
                radial-gradient(circle at 82% 18%, rgba(30, 90, 168, 0.16) 0%, transparent 45%),
                radial-gradient(circle at 70% 85%, rgba(240, 184, 73, 0.15) 0%, transparent 42%);
            background-size: 22px 22px, 100% 100%, 100% 100%;
            color: var(--ink);
            min-height: 100vh;
            display: flex;
            -webkit-font-smoothing: antialiased;
        }
        .auth-shell {
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            width: 100%;
            min-height: 100vh;
        }
        /* Left Institutional Gradient + Micro-Dot Glass Panel */
        .auth-editorial {
            background-image:
                radial-gradient(rgba(255, 255, 255, 0.07) 1px, transparent 1px),
                radial-gradient(circle at 85% 15%, rgba(240, 184, 73, 0.2) 0%, transparent 45%),
                radial-gradient(circle at 15% 85%, rgba(26, 145, 138, 0.28) 0%, transparent 50%),
                linear-gradient(150deg, #091830 0%, #123161 52%, #11435e 100%);
            background-size: 20px 20px, 100% 100%, 100% 100%, 100% 100%;
            color: #eef3fa;
            padding: 56px 64px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border-right: 3px solid var(--brand-gold);
        }
        .brand-mark {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-family: 'Outfit', sans-serif;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #e4eefc;
        }
        .brand-square {
            width: 11px;
            height: 11px;
            background: linear-gradient(135deg, #c98216 0%, #f0b849 100%);
            display: inline-block;
            border-radius: 3px;
        }
        .editorial-body {
            max-width: 440px;
            margin: 48px 0;
        }
        .editorial-eyebrow {
            font-family: 'Outfit', sans-serif;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--brand-gold);
            margin-bottom: 16px;
        }
        .editorial-title {
            font-family: 'Outfit', sans-serif;
            font-size: 36px;
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: -0.02em;
            color: #ffffff;
            margin-bottom: 18px;
        }
        .editorial-desc {
            font-size: 15px;
            line-height: 1.65;
            color: #bfd0e6;
        }
        .ledger-index {
            margin-top: 40px;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
            padding-top: 24px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px 24px;
        }
        .ledger-item-code {
            font-family: 'Outfit', sans-serif;
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: 0.06em;
            color: var(--brand-gold);
            margin-bottom: 3px;
        }
        .ledger-item-label {
            font-size: 13.5px;
            font-weight: 600;
            color: #f3f7fd;
        }
        .editorial-footer {
            font-size: 12.5px;
            color: #8ea9cd;
            display: flex;
            justify-content: space-between;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            padding-top: 20px;
        }
        /* Right Login Form Panel */
        .auth-form-panel {
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 28px;
        }
        .auth-card {
            width: 100%;
            max-width: 410px;
            background: rgba(255, 255, 255, 0.78);
            backdrop-filter: blur(16px) saturate(150%);
            -webkit-backdrop-filter: blur(16px) saturate(150%);
            border: 1px solid rgba(255, 255, 255, 0.9);
            border-top: 4px solid var(--brand-accent);
            border-radius: 16px;
            padding: 38px 34px;
            box-shadow:
                0 16px 38px rgba(11, 30, 61, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.95),
                0 0 0 1px rgba(15, 37, 68, 0.06);
        }
        .auth-card h1 {
            font-family: 'Outfit', sans-serif;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.015em;
            margin-bottom: 6px;
        }
        .auth-card .subtitle {
            font-size: 14px;
            color: var(--ink-sub);
            margin-bottom: 26px;
        }
        .alert-box {
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 13.5px;
            margin-bottom: 18px;
            line-height: 1.5;
        }
        .alert-danger {
            background: var(--danger-bg);
            border: 1px solid var(--danger-border);
            color: var(--danger);
        }
        .alert-success {
            background: var(--brand-soft);
            border: 1px solid #b7d3f5;
            color: var(--brand-dark);
        }
        .alert-box ul { margin: 0; padding-left: 18px; }
        .form-group { margin-bottom: 18px; }
        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--ink);
            margin-bottom: 6px;
        }
        .form-input {
            width: 100%;
            height: 44px;
            padding: 0 14px;
            font-family: inherit;
            font-size: 14px;
            color: var(--ink);
            background: #ffffff;
            border: 1px solid var(--border-strong);
            border-radius: 8px;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .form-input:focus {
            border-color: var(--brand-accent);
            box-shadow: 0 0 0 3px rgba(30, 90, 168, 0.14);
        }
        .form-input.is-invalid {
            border-color: var(--danger);
        }
        .invalid-msg {
            font-size: 12px;
            color: var(--danger);
            margin-top: 5px;
        }
        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
            font-size: 13.5px;
            color: var(--ink-sub);
        }
        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-weight: 500;
            margin: 0;
        }
        .btn-submit {
            width: 100%;
            height: 44px;
            background: linear-gradient(135deg, #0b1e3d 0%, #163b70 55%, #1e5aa8 100%);
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-family: 'Outfit', sans-serif;
            font-size: 14.5px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(20, 54, 102, 0.28);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(30, 90, 168, 0.35);
        }
        .auth-links {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            font-size: 12.5px;
        }
        .auth-links a {
            color: var(--brand-accent);
            text-decoration: none;
            font-weight: 600;
        }
        .auth-links a:hover {
            text-decoration: underline;
        }
        @media (max-width: 860px) {
            .auth-shell { grid-template-columns: 1fr; }
            .auth-editorial { display: none; }
        }
    </style>
</head>
<body>
    <div class="auth-shell">
        <aside class="auth-editorial">
            <div class="brand-mark">
                <span class="brand-square"></span>
                SIA &middot; AABW
            </div>

            <div class="editorial-body">
                <div class="editorial-eyebrow">KOMAK TI &mdash; Sekolah Vokasi IPB</div>
                <h2 class="editorial-title">Sistem Informasi Akuntansi Berbasis Web</h2>
                <p class="editorial-desc">
                    Pencatatan siklus akuntansi terstruktur mulai dari kode akun, jurnal umum,
                    buku besar, neraca lajur 10 kolom, hingga laporan keuangan siap cetak.
                </p>

                <div class="ledger-index">
                    <div>
                        <div class="ledger-item-code">01 / JURNAL</div>
                        <div class="ledger-item-label">Transaksi &amp; Penyesuaian</div>
                    </div>
                    <div>
                        <div class="ledger-item-code">02 / BUKU BESAR</div>
                        <div class="ledger-item-label">Posting &amp; Neraca Saldo</div>
                    </div>
                    <div>
                        <div class="ledger-item-code">03 / WORKSHEET</div>
                        <div class="ledger-item-label">Neraca Lajur 10 Kolom</div>
                    </div>
                    <div>
                        <div class="ledger-item-code">04 / LAPORAN</div>
                        <div class="ledger-item-label">Laba Rugi, Neraca &amp; Arus Kas</div>
                    </div>
                </div>
            </div>

            <div class="editorial-footer">
                <span>&copy; <?= date('Y') ?> KOMAK-TI AKN SV IPB</span>
                <span>La Ode M. Rafi Anaufal</span>
            </div>
        </aside>

        <main class="auth-form-panel">
            <div class="auth-card">
                <h1>Masuk ke Akun</h1>
                <p class="subtitle">Gunakan username atau email terdaftar untuk mengakses buku besar.</p>

                <?php if (session()->has('message')) : ?>
                    <div class="alert-box alert-success"><?= esc(session('message')) ?></div>
                <?php endif ?>

                <?php if (session()->has('error')) : ?>
                    <div class="alert-box alert-danger"><?= esc(session('error')) ?></div>
                <?php endif ?>

                <?php if (session()->has('errors')) : ?>
                    <div class="alert-box alert-danger">
                        <ul>
                            <?php foreach (session('errors') as $error) : ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach ?>
                        </ul>
                    </div>
                <?php endif ?>

                <form action="<?= url_to('login') ?>" method="post">
                    <?= csrf_field() ?>

                    <?php if ($config->validFields === ['email']): ?>
                        <div class="form-group">
                            <label for="login">Email</label>
                            <input type="email" id="login" name="login"
                                class="form-input <?= session('errors.login') ? 'is-invalid' : '' ?>"
                                value="<?= old('login') ?>" placeholder="nama@email.com" required autofocus>
                            <?php if (session('errors.login')): ?>
                                <div class="invalid-msg"><?= esc(session('errors.login')) ?></div>
                            <?php endif ?>
                        </div>
                    <?php else: ?>
                        <div class="form-group">
                            <label for="login">Username atau Email</label>
                            <input type="text" id="login" name="login"
                                class="form-input <?= session('errors.login') ? 'is-invalid' : '' ?>"
                                value="<?= old('login') ?>" placeholder="staff_akuntansi" required autofocus>
                            <?php if (session('errors.login')): ?>
                                <div class="invalid-msg"><?= esc(session('errors.login')) ?></div>
                            <?php endif ?>
                        </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password"
                            class="form-input <?= session('errors.password') ? 'is-invalid' : '' ?>"
                            placeholder="Masukkan password" required>
                        <?php if (session('errors.password')): ?>
                            <div class="invalid-msg"><?= esc(session('errors.password')) ?></div>
                        <?php endif ?>
                    </div>

                    <?php if ($config->allowRemembering): ?>
                        <div class="remember-row">
                            <label class="remember-label">
                                <input type="checkbox" name="remember" <?= old('remember') ? 'checked' : '' ?>>
                                Ingat saya
                            </label>
                            <?php if ($config->activeResetter): ?>
                                <a href="<?= url_to('forgot') ?>" style="color: var(--brand-accent); text-decoration: none; font-weight: 600;">Lupa password?</a>
                            <?php endif ?>
                        </div>
                    <?php endif; ?>

                    <button type="submit" class="btn-submit">Masuk</button>
                </form>

                <?php if ($config->allowRegistration): ?>
                    <div class="auth-links">
                        <span style="color: var(--ink-muted);">Belum punya akun?</span>
                        <a href="<?= url_to('register') ?>">Daftar akun baru</a>
                    </div>
                <?php endif ?>
            </div>
        </main>
    </div>
</body>
</html>
