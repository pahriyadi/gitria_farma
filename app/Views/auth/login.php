<?php
$lp           = landing_page_config();
$lpLogoUrl    = clinic_logo();
$lpLogoHeight = max(28, min(96, (int)($lp['lp_logo_height'] ?? 48)));
$lpLogoShape  = $lp['lp_logo_shape'] ?? 'auto';
$lpLogoRadius = $lpLogoShape === 'circle' ? '9999px' : ($lpLogoShape === 'rounded' ? '12px' : '0');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc(clinic_setting('clinic_name', 'Gitria Klinik')) ?> | Portal Login Terpadu</title>

    <?php if (clinic_favicon()): ?>
        <link rel="icon" type="image/x-icon" href="<?= clinic_favicon() ?>">
        <link rel="shortcut icon" href="<?= clinic_favicon() ?>">
    <?php endif; ?>

    <!-- Google Fonts: Inter & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap 4.6 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <style>
        :root {
            --primary: #0B6F68;
            --primary-dark: #063F3C;
            --primary-light: #15857C;
            --primary-subtle: #FBF8EF;
            --gold-accent: #E4B641;
            --gold-bright: #F1BD26;
            --bg-ivory: #FAF6EC;
            --dark-slate: #16302F;
            --text-main: #16302F;
            --text-muted: #5F7775;
            --card-border: #E8E4D8;
            --radius-xl: 24px;
            --radius-lg: 18px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            max-width: 100%;
            overflow-x: clip;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            font-family: 'Inter', 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--text-main);
            background-color: var(--bg-ivory);
            background-image:
                radial-gradient(ellipse 55% 60% at 12% 24%, rgba(241, 189, 38, 0.22) 0%, transparent 65%),
                radial-gradient(ellipse 50% 55% at 88% 30%, rgba(11, 111, 104, 0.16) 0%, transparent 65%),
                radial-gradient(ellipse 50% 50% at 50% 88%, rgba(228, 182, 65, 0.14) 0%, transparent 65%),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='98' viewBox='0 0 56 98'%3E%3Cg fill='none' stroke='%230B6F68' stroke-opacity='0.08' stroke-width='1.1'%3E%3Cpath d='M28 0l28 16.3v32.7L28 65.3 0 49V16.3L28 0zm0 98l28-16.3V49L28 32.7 0 49v32.7L28 98z'/%3E%3C/g%3E%3C/svg%3E");
            display: flex;
            align-items: center;
            justify-content: center;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-weight: 700;
            color: var(--dark-slate);
            letter-spacing: -0.02em;
        }

        .btn-brand-outline {
            background: rgba(255, 254, 251, 0.72);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            color: var(--primary);
            border: 1.5px solid rgba(11, 111, 104, 0.28);
            border-radius: 9999px;
            padding: 5px 12px;
            font-weight: 600;
            font-size: 12px;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-decoration: none !important;
        }
        .btn-brand-outline:hover {
            background: #FBF8EF;
            border-color: var(--primary);
            color: var(--primary-dark);
        }

        /* Main Login Wrapper (Pas 1 Layar Penuh Tanpa Scroll) */
        .login-main-container {
            width: 100%;
            max-width: 940px;
            margin: 0 auto;
            padding: 16px;
        }

        /* Frosted Glass Card (Identik Kartu Efek Kaca Landing Page) */
        .login-glass-card {
            width: 100%;
            background: rgba(255, 254, 251, 0.78);
            backdrop-filter: blur(22px) saturate(185%);
            -webkit-backdrop-filter: blur(22px) saturate(185%);
            border: 1.5px solid rgba(255, 255, 255, 0.92);
            border-radius: var(--radius-xl);
            overflow: hidden;
            box-shadow: 0 24px 52px -12px rgba(6, 63, 60, 0.16), inset 0 1px 1px rgba(255, 255, 255, 0.95);
        }

        /* Left Showcase Panel */
        .login-showcase-panel {
            padding: clamp(22px, 3vw, 32px) clamp(20px, 3vw, 30px);
            background: linear-gradient(160deg, rgba(251, 248, 239, 0.78) 0%, rgba(243, 237, 224, 0.58) 100%);
            border-right: 1px solid rgba(22, 48, 47, 0.08);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
        }

        .corp-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 10.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: var(--primary);
            background: rgba(241, 189, 38, 0.18);
            border: 1px solid rgba(228, 182, 65, 0.45);
            padding: 4px 11px;
            border-radius: 9999px;
            margin-bottom: 14px;
        }

        .clinic-avatar-box {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            background: linear-gradient(135deg, #0B6F68 0%, #063F3C 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 21px;
            box-shadow: 0 10px 22px rgba(6, 63, 60, 0.22);
            margin-bottom: 12px;
        }

        .clinic-avatar-img {
            width: auto;
            height: <?= $lpLogoHeight ?>px;
            max-width: 220px;
            border-radius: <?= $lpLogoRadius ?>;
            object-fit: contain;
            margin-bottom: 12px;
            display: block;
        }

        .showcase-heading {
            font-size: clamp(20px, 2.2vw, 24px);
            font-weight: 800;
            color: var(--dark-slate);
            line-height: 1.25;
            margin-bottom: 8px;
        }
        .text-gradient {
            background: linear-gradient(135deg, #063F3C 0%, #0B6F68 55%, #15857C 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .showcase-subtext {
            color: var(--text-muted);
            font-size: 12.8px;
            line-height: 1.55;
            margin-bottom: 16px;
        }

        .unit-feature-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .unit-feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .hex-icon-sm {
            width: 40px;
            height: 44px;
            clip-path: polygon(50% 0%, 95% 25%, 95% 75%, 50% 100%, 5% 75%, 5% 25%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }
        .unit-feature-title {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--dark-slate);
            line-height: 1.25;
        }
        .unit-feature-desc {
            font-size: 12px;
            color: var(--text-muted);
            line-height: 1.4;
        }

        /* Right Form Panel */
        .login-form-panel {
            padding: clamp(22px, 3vw, 32px) clamp(20px, 3vw, 34px);
            display: flex;
            flex-direction: column;
            justify-content: center;
            height: 100%;
        }

        .form-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--dark-slate);
            margin-bottom: 3px;
        }
        .form-subtitle {
            font-size: 12.5px;
            color: var(--text-muted);
            margin-bottom: 16px;
        }

        .login-input-label {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--dark-slate);
            margin-bottom: 6px;
        }
        .login-input-group {
            position: relative;
        }
        .login-input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary);
            font-size: 14px;
            pointer-events: none;
        }
        .login-form-control {
            width: 100%;
            height: 44px;
            padding: 10px 14px 10px 40px;
            border-radius: 12px;
            border: 1.5px solid #d5d0c3;
            background: rgba(255, 255, 255, 0.85);
            color: var(--dark-slate);
            font-size: 13.5px;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .login-form-control:focus {
            outline: none;
            background: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(11, 111, 104, 0.14);
        }
        .btn-toggle-pwd {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: 0;
            color: var(--text-muted);
            padding: 4px 6px;
            cursor: pointer;
        }

        .btn-brand-primary {
            width: 100%;
            background: linear-gradient(135deg, #0B6F68 0%, #063F3C 100%);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 9999px;
            padding: 11px 22px;
            font-weight: 700;
            font-size: 14px;
            box-shadow: 0 10px 24px rgba(6, 63, 60, 0.22), inset 0 1px 0 rgba(255, 255, 255, 0.25);
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
        }
        .btn-brand-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 28px rgba(6, 63, 60, 0.3);
            color: #ffffff;
        }

        .google-divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 16px 0;
            color: var(--text-muted);
            font-size: 11.5px;
            font-weight: 600;
        }
        .google-divider::before,
        .google-divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid rgba(22, 48, 47, 0.12);
        }
        .google-divider::before { margin-right: 10px; }
        .google-divider::after { margin-left: 10px; }

        .login-trust-pill {
            margin-top: 14px;
            padding: 10px 12px;
            border-radius: 12px;
            background: rgba(11, 111, 104, 0.06);
            border: 1px solid rgba(11, 111, 104, 0.15);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Dark Mode Support (Paper Dark Mode) */
        body.dark-mode {
            background-color: #121619 !important;
            background-image:
                radial-gradient(ellipse 55% 60% at 12% 24%, rgba(241, 189, 38, 0.10) 0%, transparent 65%),
                radial-gradient(ellipse 50% 55% at 88% 30%, rgba(20, 184, 166, 0.09) 0%, transparent 65%),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='98' viewBox='0 0 56 98'%3E%3Cg fill='none' stroke='%23E4B641' stroke-opacity='0.055' stroke-width='1'%3E%3Cpath d='M28 0l28 16.3v32.7L28 65.3 0 49V16.3L28 0zm0 98l28-16.3V49L28 32.7 0 49v32.7L28 98z'/%3E%3C/g%3E%3C/svg%3E") !important;
            color: #f0f6fc !important;
        }
        body.dark-mode .login-glass-card {
            background: rgba(24, 27, 31, 0.72) !important;
            border-color: rgba(255, 255, 255, 0.14) !important;
            box-shadow: 0 28px 60px rgba(0, 0, 0, 0.55) !important;
        }
        body.dark-mode .login-showcase-panel {
            background: linear-gradient(160deg, rgba(20, 24, 28, 0.78) 0%, rgba(16, 20, 24, 0.65) 100%) !important;
            border-right-color: rgba(255, 255, 255, 0.08) !important;
        }
        body.dark-mode .showcase-heading,
        body.dark-mode .form-title,
        body.dark-mode .unit-feature-title,
        body.dark-mode .login-input-label,
        body.dark-mode .login-trust-pill strong {
            color: #f0f6fc !important;
        }
        body.dark-mode .text-gradient {
            background: linear-gradient(135deg, #5eead4 0%, #2dd4bf 55%, #F1BD26 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        body.dark-mode .showcase-subtext,
        body.dark-mode .unit-feature-desc,
        body.dark-mode .form-subtitle,
        body.dark-mode .login-trust-pill small,
        body.dark-mode .google-divider {
            color: #94a3b8 !important;
        }
        body.dark-mode .login-form-control {
            background: #14171a !important;
            border-color: #374151 !important;
            color: #f0f6fc !important;
        }
        body.dark-mode .login-form-control:focus {
            border-color: #14b8a6 !important;
        }
        body.dark-mode .login-trust-pill {
            background: rgba(20, 184, 166, 0.08);
            border-color: rgba(20, 184, 166, 0.22);
        }
        body.dark-mode .btn-brand-outline {
            background: rgba(31, 35, 40, 0.72);
            border-color: rgba(255, 255, 255, 0.2);
            color: #f0f6fc;
        }

        @media (max-width: 991.98px) {
            .login-showcase-panel {
                border-right: 0;
                border-bottom: 1px solid rgba(22, 48, 47, 0.08);
            }
        }
    </style>
    <?= view('public/_theme_assets') ?>
</head>
<body>

<!-- Main Login Container (Pas 1 Layar Penuh) -->
<div class="login-main-container">
    <div class="login-glass-card">
        <div class="row no-gutters">

            <!-- LEFT PANEL: Ekosistem PT. ARM ERA KORPORAT -->
            <div class="col-lg-6">
                <div class="login-showcase-panel">
                    <div>
                        <div class="corp-badge">
                            <i class="fas fa-shield-halved"></i> <span data-lp-text="lp_login_corp_badge"><?= esc($lp['lp_login_corp_badge']) ?></span>
                        </div>

                        <img src="<?= esc($lpLogoUrl) ?>" alt="Logo" id="lpLoginLogoImg" class="clinic-avatar-img" style="<?= $lpLogoUrl ? '' : 'display:none;' ?>">
                        <div class="clinic-avatar-box" id="lpLoginLogoFallback" style="<?= $lpLogoUrl ? 'display:none;' : '' ?>">
                            <i class="fas fa-hospital-user"></i>
                        </div>

                        <h2 class="showcase-heading">
                            <span data-lp-text="lp_login_heading_line1"><?= esc($lp['lp_login_heading_line1']) ?></span> <br>
                            <span class="text-gradient" data-lp-text="lp_login_heading_highlight"><?= esc($lp['lp_login_heading_highlight']) ?></span>
                        </h2>

                        <p class="showcase-subtext" data-lp-text="lp_login_subtext">
                            <?= esc($lp['lp_login_subtext']) ?>
                        </p>

                        <div class="unit-feature-list">
                            <div class="unit-feature-item">
                                <div class="hex-icon-sm" style="background: #ccfbf1; color: #0f766e;">
                                    <i class="fas fa-stethoscope"></i>
                                </div>
                                <div>
                                    <div class="unit-feature-title">Gitria Klinik</div>
                                    <div class="unit-feature-desc">Poliklinik, RME SOAP, Lab &amp; SATUSEHAT Kemenkes RI.</div>
                                </div>
                            </div>

                            <div class="unit-feature-item">
                                <div class="hex-icon-sm" style="background: #fef3c7; color: #b45309;">
                                    <i class="fas fa-spa"></i>
                                </div>
                                <div>
                                    <div class="unit-feature-title">Gitria Derma</div>
                                    <div class="unit-feature-desc">Manajemen produk skincare buatan sendiri (Online &amp; Offline).</div>
                                </div>
                            </div>

                            <div class="unit-feature-item">
                                <div class="hex-icon-sm" style="background: #e0f2fe; color: #0369a1;">
                                    <i class="fas fa-prescription-bottle-medical"></i>
                                </div>
                                <div>
                                    <div class="unit-feature-title">Gitria Farma</div>
                                    <div class="unit-feature-desc">Instalasi farmasi e-Resep, multi-gudang &amp; stok batch.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 mt-3 border-top" style="border-color: rgba(22, 48, 47, 0.08) !important;">
                        <div class="d-flex flex-wrap align-items-center mb-2" style="gap: 6px;">
                            <span class="badge badge-light border text-muted font-weight-bold" style="font-size: 10px; border-radius: 6px; padding: 3px 7px;">ISO 27001</span>
                            <span class="badge badge-light border text-muted font-weight-bold" style="font-size: 10px; border-radius: 6px; padding: 3px 7px;">ISO 27701</span>
                            <span class="badge badge-light border text-muted font-weight-bold" style="font-size: 10px; border-radius: 6px; padding: 3px 7px;">SATUSEHAT</span>
                            <span class="badge badge-light border text-muted font-weight-bold" style="font-size: 10px; border-radius: 6px; padding: 3px 7px;">256-Bit SSL</span>
                        </div>
                        <small class="text-muted d-block" style="font-size: 10.5px;">
                            &copy; <?= date('Y') ?> <strong>PT. ARM ERA KORPORAT</strong> &mdash; <?= esc(clinic_setting('clinic_name', 'Gitria Klinik')) ?>
                        </small>
                    </div>
                </div>
            </div>

            <!-- RIGHT PANEL: Form Login -->
            <div class="col-lg-6">
                <div class="login-form-panel">
                    <!-- Aksi Cepat di Dalam Card: Mode Gelap & Beranda -->
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom" style="border-color: rgba(22, 48, 47, 0.08) !important;">
                        <a href="<?= base_url() ?>" class="btn-brand-outline">
                            <i class="fas fa-house"></i> Beranda
                        </a>
                        <button type="button" class="btn-public-theme" id="btn-public-theme-toggle" title="Ganti Mode Terang / Gelap" style="padding: 5px 12px; font-size: 12px;">
                            <i class="fas fa-moon" id="icon-public-theme"></i>
                            <span id="label-public-theme">Gelap</span>
                        </button>
                    </div>

                    <h3 class="form-title" data-lp-text="lp_login_form_title"><?= esc($lp['lp_login_form_title']) ?></h3>
                    <p class="form-subtitle" data-lp-text="lp_login_form_subtitle"><?= esc($lp['lp_login_form_subtitle']) ?></p>

                    <!-- Error Flashdata -->
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger border-0 p-3 mb-3 d-flex align-items-start" style="background: rgba(239, 68, 68, 0.12); color: #b91c1c; border-radius: 12px; font-size: 12.5px;">
                            <i class="fas fa-circle-exclamation mr-2 mt-1" style="font-size: 15px;"></i>
                            <div style="flex: 1;"><?= session()->getFlashdata('error') ?></div>
                        </div>
                    <?php endif; ?>

                    <!-- Success Flashdata -->
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success border-0 p-3 mb-3 d-flex align-items-start" style="background: rgba(16, 185, 129, 0.14); color: #047857; border-radius: 12px; font-size: 12.5px;">
                            <i class="fas fa-circle-check mr-2 mt-1" style="font-size: 15px;"></i>
                            <div style="flex: 1;"><?= session()->getFlashdata('success') ?></div>
                        </div>
                    <?php endif; ?>

                    <?php
                        $isGoogleAuthActive      = !empty($isGoogleAuthActive);
                        $googleClientId          = (string) ($googleClientId ?? '');
                        $hideManualFormByDefault = !empty($hideManualFormByDefault);
                    ?>

                    <?php if ($isGoogleAuthActive): ?>
                        <form action="<?= base_url('login') ?>" method="post" id="form-google-login" class="d-none">
                            <?= csrf_field() ?>
                            <input type="hidden" name="auth_type" value="google">
                            <input type="hidden" name="google_credential" id="google_credential_input">
                        </form>

                        <div id="google-signin-wrapper" class="mb-2">
                            <div id="google-signin-button" class="d-flex justify-content-center"></div>
                            <div id="google-signin-loading" class="text-center text-teal small font-weight-bold mt-2 d-none">
                                <i class="fas fa-spinner fa-spin mr-1"></i> Memverifikasi akun Google Anda...
                            </div>
                        </div>

                        <?php if ($hideManualFormByDefault): ?>
                            <div class="text-center mt-2 mb-3">
                                <a href="javascript:void(0)" id="btn-toggle-emergency-login" class="text-muted small" style="font-size: 11.5px; text-decoration: underline;">
                                    <i class="fas fa-key mr-1"></i> Login Darurat Admin
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="google-divider">atau masuk dengan kredensial</div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <div id="manual-login-container" style="<?= $hideManualFormByDefault ? 'display:none;' : '' ?>">
                        <form action="<?= base_url('login') ?>" method="post" id="form-auth-login">
                            <?= csrf_field() ?>
                            <input type="hidden" name="auth_type" value="password">

                            <div class="mb-3">
                                <label class="login-input-label" for="username_input">
                                    <span>Username / Email</span>
                                    <small class="text-muted font-weight-normal">Kredensial Petugas</small>
                                </label>
                                <div class="login-input-group">
                                    <i class="fas fa-user login-input-icon"></i>
                                    <input type="text" name="username" id="username_input" class="login-form-control" placeholder="Masukkan username / email" autocomplete="username" required autofocus>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="login-input-label" for="login-password">
                                    <span>Kata Sandi (Password)</span>
                                    <small class="text-muted font-weight-normal">Sensitif Huruf</small>
                                </label>
                                <div class="login-input-group">
                                    <i class="fas fa-key login-input-icon"></i>
                                    <input type="password" name="password" id="login-password" class="login-form-control" placeholder="Masukkan kata sandi akun" autocomplete="current-password" required style="padding-right: 40px;">
                                    <button type="button" class="btn-toggle-pwd" id="btn-toggle-login-pwd" title="Lihat Password" tabindex="-1">
                                        <i class="fas fa-eye" id="icon-login-pwd"></i>
                                    </button>
                                </div>
                            </div>

                            <button type="submit" class="btn-brand-primary" id="btn-submit-login">
                                <i class="fas fa-right-to-bracket"></i> Masuk ke Sistem
                            </button>
                        </form>
                    </div>

                    <div class="login-trust-pill">
                        <i class="fas fa-shield-halved fa-lg" style="color: #0B6F68;"></i>
                        <div>
                            <strong class="d-block font-weight-bold" data-lp-text="lp_login_trust_title" style="font-size: 11.5px;">
                                <?= esc($lp['lp_login_trust_title']) ?>
                            </strong>
                            <small class="d-block" data-lp-text="lp_login_trust_desc" style="font-size: 10.5px;">
                                <?= esc($lp['lp_login_trust_desc']) ?>
                            </small>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function() {
        // Toggle Show/Hide Password
        $('#btn-toggle-login-pwd').click(function(e) {
            e.preventDefault();
            const input = $('#login-password');
            const icon = $('#icon-login-pwd');
            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                icon.removeClass('fa-eye').addClass('fa-eye-slash text-success');
                $(this).attr('title', 'Sembunyikan Password');
            } else {
                input.attr('type', 'password');
                icon.removeClass('fa-eye-slash text-success').addClass('fa-eye');
                $(this).attr('title', 'Lihat Password');
            }
        });

        // Submit button loading animation
        $('#form-auth-login').on('submit', function() {
            const btn = $('#btn-submit-login');
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> Mengautentikasi...');
        });

        // Toggle Login Darurat Admin (Mode google_only)
        $('#btn-toggle-emergency-login').on('click', function() {
            $('#manual-login-container').slideToggle(200);
            $('#username_input').focus();
        });

        // Sinkronisasi tombol Google saat tema diubah oleh _theme_assets.php
        $('#btn-public-theme-toggle').on('click', function() {
            setTimeout(function() {
                if (typeof window.renderGoogleButton === 'function') {
                    window.renderGoogleButton();
                }
            }, 50);
        });
    });

    // Live Preview Listener dari Studio Pengaturan
    window.addEventListener('message', function(event) {
        if (event.origin !== window.location.origin || !event.data || typeof event.data !== 'object') {
            return;
        }
        const msg = event.data;

        if (msg.type === 'lp_update' && msg.payload) {
            const p = msg.payload;
            document.querySelectorAll('[data-lp-text]').forEach(function(el) {
                const key = el.getAttribute('data-lp-text');
                if (Object.prototype.hasOwnProperty.call(p, key)) {
                    el.textContent = p[key] ?? '';
                }
            });

            const logoImg = document.getElementById('lpLoginLogoImg');
            const logoFb  = document.getElementById('lpLoginLogoFallback');
            if (logoImg && logoFb) {
                const logoUrl = p.__clinic_logo_url !== undefined ? p.__clinic_logo_url : logoImg.getAttribute('src');
                const hasLogo = String(logoUrl || '').trim() !== '';
                const h = Math.max(28, Math.min(96, parseInt(p.lp_logo_height || '48', 10) || 48));
                const r = p.lp_logo_shape === 'circle' ? '9999px' : (p.lp_logo_shape === 'rounded' ? '12px' : '0');
                if (hasLogo) {
                    logoImg.src = logoUrl;
                    logoImg.style.display = 'block';
                    logoImg.style.height = h + 'px';
                    logoImg.style.borderRadius = r;
                    logoFb.style.display = 'none';
                } else {
                    logoImg.style.display = 'none';
                    logoFb.style.display = 'flex';
                }
            }
        }

        if (msg.type === 'lp_theme' && (msg.theme === 'dark' || msg.theme === 'light')) {
            document.body.classList.toggle('dark-mode', msg.theme === 'dark');
            if (typeof window.renderGoogleButton === 'function') {
                window.renderGoogleButton();
            }
        }
    });
</script>

<?php if ($isGoogleAuthActive): ?>
<script>
    window.handleGoogleCredentialResponse = function(response) {
        if (!response || !response.credential) {
            return;
        }
        $('#google-signin-loading').removeClass('d-none');
        $('#google_credential_input').val(response.credential);
        document.getElementById('form-google-login').submit();
    };

    window.renderGoogleButton = function() {
        const btnContainer = document.getElementById('google-signin-button');
        if (!btnContainer || typeof google === 'undefined' || !google.accounts || !google.accounts.id) {
            return;
        }
        btnContainer.innerHTML = '';
        const isDark = document.body.classList.contains('dark-mode');
        google.accounts.id.renderButton(btnContainer, {
            theme: isDark ? 'filled_black' : 'outline',
            size: 'large',
            type: 'standard',
            shape: 'rectangular',
            text: 'signin_with',
            logo_alignment: 'left',
            width: 340
        });
    };

    window.initGoogleSignIn = function() {
        if (typeof google === 'undefined' || !google.accounts || !google.accounts.id) {
            return;
        }
        google.accounts.id.initialize({
            client_id: '<?= esc($googleClientId, 'js') ?>',
            callback: window.handleGoogleCredentialResponse,
            auto_select: false,
            cancel_on_tap_outside: true
        });
        window.renderGoogleButton();
    };
</script>
<script src="https://accounts.google.com/gsi/client" async defer onload="initGoogleSignIn()"></script>
<?php endif; ?>

</body>
</html>
