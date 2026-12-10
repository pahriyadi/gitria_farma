<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title><?= esc($title ?? 'Gitria Klinik - Klinik Pratama & Pelayanan Kesehatan Terpadu') ?></title>
    
    <!-- Meta SEO & Open Graph -->
    <meta name="description" content="Gitria Klinik - Pusat Pelayanan Medis Terpadu, Poliklinik Dokter Spesialis, Farmasi E-Resep, Laboratorium, dan Resto Sehat di Sumbawa Besar.">
    <meta name="keywords" content="klinik sumbawa, dokter spesialis sumbawa, Gitria Klinik, daftar online klinik, rekam medis elektronik, satusehat">
    <meta name="author" content="<?= esc(clinic_setting('clinic_name', 'Gitria Klinik')) ?>">
    <meta name="theme-color" content="#0d9488">

    <?php if (clinic_favicon()): ?>
        <link rel="icon" type="image/x-icon" href="<?= clinic_favicon() ?>">
        <link rel="shortcut icon" href="<?= clinic_favicon() ?>">
    <?php endif; ?>

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Bootstrap 4.6 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <style>
        :root {
            --primary: #0B6F68;
            --primary-dark: #07534F;
            --primary-emerald: #063F3C;
            --primary-light: #15857C;
            --primary-subtle: #FBF8EF;
            --accent-mint: #C7E3DF;
            --gold: #E4B641;
            --gold-bright: #F1BD26;
            --dark-slate: #16302F;
            --text-main: #16302F;
            --text-muted: #355250;
            --bg-light: #FBF8EF;
            --bg-ivory: #FFFEFB;
            --card-border: #E8E4D8;
            --shadow-sm: 0 1px 3px rgba(22, 48, 47, 0.06), 0 1px 2px rgba(22, 48, 47, 0.04);
            --shadow-md: 0 4px 6px -1px rgba(22, 48, 47, 0.07), 0 2px 4px -1px rgba(22, 48, 47, 0.04);
            --shadow-lg: 0 10px 15px -3px rgba(22, 48, 47, 0.08), 0 4px 6px -2px rgba(22, 48, 47, 0.03);
            --shadow-xl: 0 20px 30px -6px rgba(6, 63, 60, 0.10), 0 10px 12px -5px rgba(6, 63, 60, 0.04);
            --radius-sm: 10px;
            --radius-md: 14px;
            --radius-lg: 18px;
            --radius-xl: 24px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            max-width: 100%;
            overflow-x: hidden;
            position: relative;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--text-main);
            background-color: var(--bg-ivory);
            line-height: 1.6;
            letter-spacing: -0.01em;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-weight: 700;
            color: var(--dark-slate);
            letter-spacing: -0.02em;
        }

        /* Top Hotline Announcement Bar */
        .top-info-bar {
            background-color: #063F3C;
            color: #C7E3DF;
            font-size: 12px;
            padding: 8px 0;
            font-weight: 500;
            border-bottom: 1px solid rgba(228, 182, 65, 0.25);
        }
        .top-info-bar a {
            color: #E4B641;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .top-info-bar a:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        /* Navbar Header */
        .navbar-main {
            background: rgba(255, 254, 251, 0.85);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--card-border);
            padding: 12px 0;
            position: sticky;
            top: 0;
            z-index: 1040;
            transition: all 0.3s ease;
        }
        .navbar-brand {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: clamp(15px, 3.8vw, 19px);
            color: var(--dark-slate);
            display: flex;
            align-items: center;
            letter-spacing: -0.5px;
            max-width: 80%;
        }
        .navbar-brand img {
            height: clamp(32px, 5vw, 40px);
            max-width: 44px;
            object-fit: contain;
            margin-right: 10px;
            flex-shrink: 0;
        }
        .navbar-brand span {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .navbar-toggler {
            padding: 6px 10px;
            font-size: 18px;
            border-radius: 8px;
            background: var(--bg-light);
        }
        .navbar-toggler:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.25);
        }
        .nav-link {
            font-weight: 600;
            font-size: 13.5px;
            color: #475569 !important;
            padding: 8px 14px !important;
            border-radius: 8px;
            transition: all 0.2s ease;
            min-height: 40px;
            display: flex;
            align-items: center;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--primary-dark) !important;
            background-color: var(--primary-subtle);
        }

        /* Buttons (Pill Style ala ARM ERA) */
        .btn-brand-primary {
            background-color: var(--primary);
            color: #ffffff !important;
            border: 1px solid var(--primary);
            font-weight: 700;
            font-size: 14px;
            padding: 10px 24px;
            border-radius: 9999px;
            box-shadow: 0 4px 12px rgba(11, 111, 104, 0.22);
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
        }
        .btn-brand-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(11, 111, 104, 0.28);
        }
        .btn-brand-outline {
            background-color: rgba(255, 255, 255, 0.72);
            color: var(--primary-dark) !important;
            border: 1.5px solid rgba(11, 111, 104, 0.35);
            font-weight: 700;
            font-size: 14px;
            padding: 9px 22px;
            border-radius: 9999px;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
        }
        .btn-brand-outline:hover {
            background-color: var(--primary-subtle);
            border-color: var(--primary);
        }

        .btn {
            white-space: normal !important;
            word-break: normal;
            max-width: 100%;
        }

        /* Status Pills */
        .status-pill {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 8px 14px;
            border-radius: 12px;
            font-size: 11.5px;
            max-width: 100%;
            margin-bottom: 8px;
            line-height: 1.4;
            text-align: center;
            box-sizing: border-box;
            width: 100%;
        }
        .status-pill-open {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }
        .status-pill-closed {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }
        .status-pill .status-title {
            font-weight: 800;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .status-pill .status-time {
            font-size: 11px;
            font-weight: 600;
            opacity: 0.9;
        }

        /* Hero Section (Warm Ivory + Subtle Hexagonal Pattern + Gold/Teal Glow) */
        .hero-section {
            padding: clamp(35px, 6vw, 75px) 0 clamp(35px, 5vw, 65px);
            background-color: #FFFEFB;
            background-image:
                radial-gradient(circle at 88% 18%, rgba(228, 182, 65, 0.16) 0%, transparent 42%),
                radial-gradient(circle at 10% 15%, rgba(11, 111, 104, 0.08) 0%, transparent 45%),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='98' viewBox='0 0 56 98'%3E%3Cg fill='none' stroke='%230B6F68' stroke-opacity='0.045' stroke-width='1'%3E%3Cpath d='M28 0l28 16.3v32.7L28 65.3 0 49V16.3L28 0zm0 98l28-16.3V49L28 32.7 0 49v32.7L28 98z'/%3E%3C/g%3E%3C/svg%3E");
            border-bottom: 1px solid var(--card-border);
            position: relative;
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            background: #FBF8EF;
            color: #07534F;
            border: 1px solid rgba(228, 182, 65, 0.45);
            padding: 6px 14px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 16px;
            border: 1px solid #a7f3d0;
            max-width: 100%;
            line-height: 1.4;
        }
        .hero-title {
            font-size: clamp(24px, 4.2vw + 8px, 42px);
            font-weight: 800;
            line-height: 1.2;
            color: var(--dark-slate);
            margin-bottom: 16px;
            letter-spacing: -0.03em;
        }
        .hero-title .text-gradient {
            background: linear-gradient(135deg, #0B6F68 0%, #15857C 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-subtitle {
            font-size: clamp(14px, 1.5vw + 8px, 16px);
            color: var(--text-muted);
            line-height: 1.65;
            margin-bottom: 24px;
            max-width: 580px;
        }

        /* Quick Booking Card */
        .quick-booking-card {
            background: #FFFEFB;
            border: 1px solid var(--card-border);
            border-radius: var(--radius-xl);
            padding: clamp(18px, 3.5vw, 28px);
            box-shadow: var(--shadow-xl);
            position: relative;
            z-index: 10;
        }

        /* Section Headings */
        .section-tag {
            display: inline-block;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--primary);
            background: var(--primary-subtle);
            border: 1px solid rgba(228, 182, 65, 0.35);
            padding: 4px 12px;
            border-radius: 9999px;
            margin-bottom: 8px;
        }
        .section-title {
            font-size: clamp(22px, 3.2vw + 6px, 32px);
            font-weight: 800;
            color: var(--dark-slate);
            margin-bottom: 8px;
            letter-spacing: -0.02em;
        }
        .section-desc {
            font-size: clamp(13.5px, 1.2vw + 6px, 15px);
            color: var(--text-muted);
            max-width: 650px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* Service Cards */
        .service-card {
            background: #ffffff;
            border: 1px solid var(--card-border);
            border-radius: var(--radius-lg);
            padding: clamp(18px, 2.5vw, 24px);
            height: 100%;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
        }
        .service-card:hover {
            border-color: var(--primary-light);
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }
        .service-icon-box {
            width: 50px;
            height: 50px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 16px;
            flex-shrink: 0;
        }

        /* Doctor Cards */
        .doctor-card {
            background: #ffffff;
            border: 1px solid var(--card-border);
            border-radius: var(--radius-lg);
            overflow: hidden;
            transition: all 0.25s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .doctor-card:hover {
            border-color: var(--primary-light);
            box-shadow: var(--shadow-md);
            transform: translateY(-3px);
        }
        .doctor-avatar-box {
            height: clamp(130px, 20vw, 160px);
            background: linear-gradient(135deg, #f0fdf4 0%, #ccfbf1 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        /* Article Cards */
        .article-card {
            background: #ffffff;
            border: 1px solid var(--card-border);
            border-radius: var(--radius-lg);
            overflow: hidden;
            transition: all 0.25s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .article-card:hover {
            border-color: var(--primary-light);
            box-shadow: var(--shadow-lg);
            transform: translateY(-4px);
        }
        .article-thumb {
            height: clamp(150px, 22vw, 180px);
            width: 100%;
            object-fit: cover;
            background: #f1f5f9;
        }
        .article-thumb-fallback {
            height: clamp(150px, 22vw, 180px);
            background: linear-gradient(135deg, #0d9488 0%, #0369a1 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 40px;
        }
        .article-body {
            padding: clamp(16px, 2.5vw, 20px);
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }
        .article-cat-badge {
            font-size: 11px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 20px;
            background: #e0f2fe;
            color: #0369a1;
            display: inline-block;
            margin-bottom: 8px;
        }
        .article-title {
            font-size: 15px;
            font-weight: 700;
            line-height: 1.35;
            color: var(--dark-slate);
            margin-bottom: 8px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .article-summary {
            font-size: 12.5px;
            color: var(--text-muted);
            line-height: 1.5;
            margin-bottom: 14px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            flex-grow: 1;
        }
        .article-meta {
            font-size: 11px;
            color: #94a3b8;
            border-top: 1px solid #f1f5f9;
            padding-top: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 4px;
        }

        /* Step Card */
        .step-item-card {
            background: #ffffff;
            border: 1px solid var(--card-border);
            border-radius: var(--radius-lg);
            padding: clamp(16px, 2.5vw, 22px);
            position: relative;
            height: 100%;
            transition: transform 0.2s ease;
        }
        .step-item-card:hover {
            transform: translateY(-2px);
            border-color: var(--primary-light);
        }
        .step-number-badge {
            width: 36px;
            height: 36px;
            background: var(--primary);
            color: #ffffff;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 15px;
            margin-bottom: 12px;
        }

        /* Footer (Deep Emerald ARM ERA) */
        .footer-main {
            background-color: #063F3C;
            color: #C7E3DF;
            padding: clamp(40px, 6vw, 60px) 0 25px;
            font-size: 13px;
        }
        .footer-main h5 {
            color: #FFFEFB;
            font-size: 14.5px;
            font-weight: 700;
            margin-bottom: 16px;
        }
        .footer-main a {
            color: #C7E3DF;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .footer-main a:hover {
            color: #E4B641;
        }

        /* Floating WhatsApp Button */
        .floating-wa-btn {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background-color: #25d366;
            color: #ffffff !important;
            width: 54px;
            height: 54px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            box-shadow: 0 4px 14px rgba(37, 211, 102, 0.45);
            z-index: 1020;
            transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s ease;
            box-sizing: border-box;
            touch-action: manipulation;
            -webkit-tap-highlight-color: transparent;
            text-decoration: none !important;
        }
        @media (hover: hover) and (pointer: fine) {
            .floating-wa-btn:hover {
                transform: translateY(-3px) scale(1.06);
                box-shadow: 0 8px 20px rgba(37, 211, 102, 0.55);
                color: #ffffff !important;
            }
        }

        /* Responsive Media Queries */
        @media (max-width: 991.98px) {
            .navbar-collapse {
                background: #ffffff;
                padding: 16px;
                border-radius: var(--radius-md);
                box-shadow: var(--shadow-xl);
                margin-top: 12px;
                border: 1px solid var(--card-border);
            }
            .hero-title br {
                display: none;
            }
        }

        @media (max-width: 575.98px) {
            .floating-wa-btn {
                bottom: 16px;
                right: 16px;
                width: 48px;
                height: 48px;
                font-size: 23px;
                box-shadow: 0 3px 10px rgba(37, 211, 102, 0.4);
            }
            .hero-action-btns .btn {
                width: 100%;
                margin-bottom: 8px;
            }
            .hero-stats-col {
                text-align: center;
            }
            .top-info-bar .container {
                font-size: 11px;
                justify-content: center !important;
                text-align: center;
            }
            .trust-badges-wrap img {
                height: 28px !important;
                margin: 4px;
            }
        }

        /* ============================================================== */
        /* PENYELARASAN STYLE SISTEM: STRICT TABLE & PAPER DARK MODE      */
        /* ============================================================== */
        .table-clean-grid {
            border-collapse: collapse !important;
        }
        .table-clean-grid th,
        .table-clean-grid td {
            border: 1px solid #b8b8b8 !important;
        }

        .btn-public-theme {
            background: rgba(13, 148, 136, 0.08);
            border: 1px solid rgba(13, 148, 136, 0.25);
            color: #0d9488;
            border-radius: 20px;
            padding: 6px 12px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
        }
        .btn-public-theme:hover {
            background: rgba(13, 148, 136, 0.16);
        }

        body.dark-mode {
            background-color: #14171a !important;
            color: #f0f6fc !important;
        }
        body.dark-mode h1, body.dark-mode h2, body.dark-mode h3,
        body.dark-mode h4, body.dark-mode h5, body.dark-mode h6,
        body.dark-mode .text-dark,
        body.dark-mode .section-title,
        body.dark-mode .navbar-brand {
            color: #f0f6fc !important;
        }
        body.dark-mode .text-muted,
        body.dark-mode .section-desc,
        body.dark-mode .hero-subtitle {
            color: #9ca3af !important;
        }
        body.dark-mode .navbar-main {
            background: rgba(24, 27, 31, 0.92) !important;
            border-bottom: 1px solid #374151 !important;
        }
        body.dark-mode .navbar-main .nav-link {
            color: #d1d5db !important;
        }
        body.dark-mode .navbar-main .nav-link:hover {
            color: #14b8a6 !important;
            background: rgba(20, 184, 166, 0.1);
        }
        body.dark-mode .navbar-toggler {
            background: #1f2328 !important;
        }
        body.dark-mode .navbar-toggler i {
            color: #f0f6fc !important;
        }
        body.dark-mode .hero-section {
            background: radial-gradient(circle at 80% 20%, rgba(13, 148, 136, 0.16), transparent 45%), #14171a !important;
        }
        body.dark-mode .hero-badge,
        body.dark-mode .section-tag {
            background: rgba(20, 184, 166, 0.15) !important;
            color: #5eead4 !important;
            border-color: rgba(20, 184, 166, 0.3) !important;
        }
        body.dark-mode #layanan,
        body.dark-mode #artikel,
        body.dark-mode #tarif {
            background: #14171a !important;
            border-bottom-color: #374151 !important;
        }
        body.dark-mode #dokter,
        body.dark-mode #cara-daftar {
            background: #181b1f !important;
            border-bottom-color: #374151 !important;
        }
        body.dark-mode .quick-booking-card,
        body.dark-mode .service-card,
        body.dark-mode .doctor-card,
        body.dark-mode .article-card,
        body.dark-mode .step-card,
        body.dark-mode .step-item-card,
        body.dark-mode .card,
        body.dark-mode .modal-content {
            background: #1f2328 !important;
            border-color: #374151 !important;
            color: #f0f6fc !important;
        }
        body.dark-mode .alert-light {
            background: #181b1f !important;
            border-color: #374151 !important;
            color: #d1d5db !important;
        }
        body.dark-mode .status-pill-closed {
            background: rgba(239, 68, 68, 0.14) !important;
            border-color: rgba(239, 68, 68, 0.35) !important;
            color: #fca5a5 !important;
        }
        body.dark-mode .status-pill-open {
            background: rgba(16, 185, 129, 0.14) !important;
            border-color: rgba(16, 185, 129, 0.35) !important;
            color: #6ee7b7 !important;
        }
        body.dark-mode .doctor-avatar-box,
        body.dark-mode .article-thumb {
            background: #181b1f !important;
            border-bottom: 1px solid #374151;
        }
        body.dark-mode .modal-body.bg-light,
        body.dark-mode .bg-light,
        body.dark-mode thead.bg-light {
            background: #181b1f !important;
            color: #f0f6fc !important;
        }
        body.dark-mode .form-control {
            background: #14171a !important;
            border-color: #374151 !important;
            color: #f0f6fc !important;
        }
        body.dark-mode .table-clean-grid th,
        body.dark-mode .table-clean-grid td {
            border-color: #374151 !important;
            color: #e5e7eb !important;
        }
        body.dark-mode .badge-light {
            background: #181b1f !important;
            border-color: #374151 !important;
            color: #d1d5db !important;
        }
        body.dark-mode .btn-public-theme {
            background: rgba(255, 255, 255, 0.08);
            border-color: #374151;
            color: #facc15;
        }
    </style>
    <?= view('public/_theme_assets') ?>
</head>
<body>

<!-- Top Announcement & Hotline -->
<div class="top-info-bar">
    <div class="container d-flex flex-wrap justify-content-between align-items-center">
        <div class="d-flex align-items-center flex-wrap">
            <span class="badge badge-success mr-2 font-weight-bold" style="font-size: 10px; background: #059669; padding: 4px 8px;">IGD 24 JAM</span>
            <span class="text-truncate"><i class="fas fa-location-dot mr-1"></i> <?= esc(clinic_setting('clinic_address', 'Kelurahan Brang Biji, Sumbawa Besar, NTB')) ?></span>
        </div>
        <div class="d-none d-md-flex align-items-center" style="gap: 15px;">
            <span><i class="fab fa-whatsapp mr-1"></i> Hotline: <a href="https://api.whatsapp.com/send?phone=<?= clinic_setting('clinic_phone', '6281234567890') ?>" target="_blank"><?= esc(clinic_setting('clinic_phone', '(0371) 23456')) ?></a></span>
            <span><i class="fas fa-shield-alt mr-1 text-teal"></i> SATUSEHAT Kemenkes RI</span>
        </div>
    </div>
</div>

<!-- Glass Navbar Header -->
<nav class="navbar navbar-expand-lg navbar-light navbar-main">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url() ?>">
            <?php if (clinic_logo()): ?>
                <img src="<?= clinic_logo() ?>" alt="Logo">
            <?php else: ?>
                <span class="text-teal mr-2" style="font-size: 24px;"><i class="fas fa-hospital-user"></i></span>
            <?php endif; ?>
            <span><?= esc(clinic_setting('clinic_name', 'GITRIA KLINIK')) ?></span>
        </a>
        
        <button class="navbar-toggler border-0" type="button" data-toggle="collapse" data-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Toggle navigation">
            <i class="fas fa-bars text-dark"></i>
        </button>

        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ml-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="#beranda"><i class="fas fa-house-chimney-medical d-lg-none mr-2 text-teal"></i>Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="#layanan"><i class="fas fa-stethoscope d-lg-none mr-2 text-teal"></i>Layanan Medis</a></li>
                <li class="nav-item"><a class="nav-link" href="#dokter"><i class="fas fa-user-md d-lg-none mr-2 text-teal"></i>Dokter</a></li>
                <li class="nav-item"><a class="nav-link" href="#artikel"><i class="fas fa-newspaper d-lg-none mr-2 text-teal"></i>Artikel &amp; Berita</a></li>
                <li class="nav-item"><a class="nav-link" href="#cara-daftar"><i class="fas fa-list-ol d-lg-none mr-2 text-teal"></i>Alur Daftar</a></li>
                <li class="nav-item"><a class="nav-link" href="#tarif"><i class="fas fa-receipt d-lg-none mr-2 text-teal"></i>Tarif</a></li>
                <li class="nav-item ml-lg-2 mt-2 mt-lg-0 d-flex align-items-center" style="gap: 8px;">
                    <button type="button" class="btn-public-theme" id="btn-public-theme-toggle" title="Ganti Mode Terang / Gelap">
                        <i class="fas fa-moon" id="icon-public-theme"></i>
                        <span class="d-lg-none" id="label-public-theme">Mode Gelap</span>
                    </button>
                    <a href="<?= base_url('login') ?>" class="btn btn-brand-outline btn-sm font-weight-bold w-100 w-lg-auto">
                        <i class="fas fa-user-doctor mr-1"></i> Portal Nakes
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- 1. Hero Section -->
<section class="hero-section" id="beranda">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="hero-badge">
                    <i class="fas fa-shield-halved mr-1.5 text-teal"></i> Pusat Layanan Medis Terpadu &amp; Terpercaya
                </div>
                <h1 class="hero-title">
                    Kesehatan Anda Prioritas Kami, <br>
                    <span class="text-gradient">Pelayanan Ramah &amp; Modern</span>.
                </h1>
                <p class="hero-subtitle">
                    Klinik Pratama rawat jalan dengan dokter spesialis &amp; umum, instalasi farmasi e-resep otomatis, laboratorium diagnostik akurat, dan resto nutrisi sehat terpadu.
                </p>
                <div class="d-flex flex-wrap align-items-center mb-4 hero-action-btns" style="gap: 10px;">
                    <?php if (!empty($isOnlineOpen)): ?>
                        <a href="<?= base_url('daftar-online') ?>" class="btn btn-brand-primary btn-md font-weight-bold">
                            <i class="fas fa-ticket-alt mr-1.5"></i> Daftar Antrean Online
                        </a>
                        <button type="button" class="btn btn-brand-outline btn-md font-weight-bold" data-toggle="modal" data-target="#modalDaftarWa">
                            <i class="fab fa-whatsapp mr-1.5 text-success"></i> Daftar via WhatsApp
                        </button>
                    <?php else: ?>
                        <button type="button" class="btn btn-brand-outline btn-md font-weight-bold" data-toggle="modal" data-target="#modalDaftarWa">
                            <i class="fas fa-clock mr-1.5 text-warning"></i> Status Pendaftaran: Tutup
                        </button>
                        <a href="#dokter" class="btn btn-brand-primary btn-md font-weight-bold">
                            <i class="fas fa-user-md mr-1.5"></i> Cek Jadwal Dokter
                        </a>
                    <?php endif; ?>
                </div>
                <div class="row pt-3 border-top" style="border-top-color: var(--card-border) !important;">
                    <div class="col-4 hero-stats-col">
                        <div class="h5 font-weight-bold mb-0 text-dark" style="font-size: clamp(16px, 2.5vw, 20px);">24 Jam</div>
                        <small class="text-muted" style="font-size: 11px;">Siaga Medis &amp; IGD</small>
                    </div>
                    <div class="col-4 hero-stats-col">
                        <div class="h5 font-weight-bold mb-0 text-dark" style="font-size: clamp(16px, 2.5vw, 20px);"><?= count($doctors) ?>+ Dokter</div>
                        <small class="text-muted" style="font-size: 11px;">Spesialis &amp; Umum</small>
                    </div>
                    <div class="col-4 hero-stats-col">
                        <div class="h5 font-weight-bold mb-0 text-teal" style="font-size: clamp(15px, 2.3vw, 19px);">SATUSEHAT</div>
                        <small class="text-muted" style="font-size: 11px;">Standar Kemenkes RI</small>
                    </div>
                </div>
            </div>
            
            <!-- Quick Reservation Card -->
            <div class="col-lg-5 text-center mt-4 mt-lg-0">
                <div class="quick-booking-card">
                    <div class="text-center mb-3">
                        <?php if (!empty($isOnlineOpen)): ?>
                            <div class="status-pill status-pill-open">
                                <div class="status-title">
                                    <i class="fas fa-circle mr-1 text-success" style="font-size: 8px;"></i> Pendaftaran Dibuka
                                </div>
                                <div class="status-time">
                                    (<?= esc($openTime) ?> - <?= esc($closeTime) ?> WITA)
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="status-pill status-pill-closed">
                                <div class="status-title">
                                    <i class="fas fa-ban mr-1 text-danger"></i> Pendaftaran Online &amp; WA Tutup
                                </div>
                                <div class="status-time">
                                    (Buka <?= esc($openTime) ?> - <?= esc($closeTime) ?> WITA)
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <h4 class="mt-2 mb-1" style="font-size: 18px;">Reservasi Antrean Cepat</h4>
                        <small class="text-muted">Pilih poliklinik dan tanggal untuk mendapatkan nomor antrean digital</small>
                    </div>

                    <?php if (!empty($isOnlineOpen)): ?>
                        <form action="<?= base_url('daftar-online') ?>" method="get">
                            <div class="form-group text-left mb-2">
                                <label class="font-weight-bold text-xs text-uppercase text-muted mb-1">Pilih Poliklinik Tujuan:</label>
                                <select name="polyclinic_id" class="form-control form-control-md font-weight-bold" style="font-size: 13.5px; border-radius: 8px; height: 44px;">
                                    <?php foreach ($polyclinics as $p): ?>
                                        <option value="<?= $p->id ?>">Poliklinik <?= esc($p->name) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group text-left mb-3">
                                <label class="font-weight-bold text-xs text-uppercase text-muted mb-1">Rencana Tanggal Kunjungan:</label>
                                <input type="date" name="visit_date" class="form-control form-control-md font-weight-bold" value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-d') ?>" style="font-size: 13.5px; border-radius: 8px; height: 44px;">
                            </div>
                            <button type="submit" class="btn btn-brand-primary btn-block font-weight-bold py-2.5" style="font-size: 14.5px;">
                                <i class="fas fa-arrow-right mr-1.5"></i> Lanjutkan Pendaftaran
                            </button>
                        </form>
                        <div class="mt-3 text-center">
                            <small class="text-muted">Pasien lama cukup masukkan <strong>No. RM / NIK</strong> untuk verifikasi instan.</small>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-light border text-left p-3 my-3 text-xs text-muted" style="border-radius: 8px;">
                            <i class="fas fa-info-circle text-teal mr-1"></i> <?= esc($closedMessage) ?>
                        </div>
                        <button type="button" class="btn btn-secondary btn-block font-weight-bold py-2.5 mt-2 text-wrap" data-toggle="modal" data-target="#modalDaftarWa" style="white-space: normal; line-height: 1.4; font-size: 13.5px;">
                            <i class="fas fa-clock mr-1"></i> Pendaftaran Online &amp; WA Sedang Tutup
                        </button>
                        <div class="mt-3 text-center">
                            <small class="text-muted">Untuk kondisi darurat, silakan langsung menuju <strong>IGD Gitria Klinik (24 Jam)</strong>.</small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Layanan Medis Terpadu -->
<section class="py-5" id="layanan" style="background: #ffffff; border-bottom: 1px solid var(--card-border);">
    <div class="container py-2">
        <div class="text-center mb-4 mb-md-5">
            <span class="section-tag">Fasilitas &amp; Layanan</span>
            <h2 class="section-title">Layanan Medis Terintegrasi Modern</h2>
            <p class="section-desc">Pusat kesehatan komprehensif didukung fasilitas mutakhir dan tenaga medis berdedikasi tinggi.</p>
        </div>

        <div class="row">
            <!-- 1. Poliklinik -->
            <div class="col-lg-4 col-md-6 col-12 mb-4">
                <div class="service-card">
                    <div class="service-icon-box" style="background:#ccfbf1; color:#0f766e;">
                        <i class="fas fa-stethoscope"></i>
                    </div>
                    <h5 class="font-weight-bold mb-2" style="font-size: 16px;">Poliklinik Spesialis &amp; Umum</h5>
                    <p class="text-muted text-xs mb-0">Pelayanan rawat jalan dokter spesialis penyakit dalam, anak, gigi, dan umum dengan rekam medis digital terintegrasi.</p>
                </div>
            </div>
            <!-- 2. Farmasi E-Resep -->
            <div class="col-lg-4 col-md-6 col-12 mb-4">
                <div class="service-card">
                    <div class="service-icon-box" style="background:#e0e7ff; color:#4338ca;">
                        <i class="fas fa-pills"></i>
                    </div>
                    <h5 class="font-weight-bold mb-2" style="font-size: 16px;">Instalasi Farmasi E-Resep</h5>
                    <p class="text-muted text-xs mb-0">Resep obat digital langsung terhubung dari ruang dokter ke instalasi farmasi. Cepat, tepat dosis, dan bebas antre lama.</p>
                </div>
            </div>
            <!-- 3. Laboratorium -->
            <div class="col-lg-4 col-md-6 col-12 mb-4">
                <div class="service-card">
                    <div class="service-icon-box" style="background:#fee2e2; color:#b91c1c;">
                        <i class="fas fa-microscope"></i>
                    </div>
                    <h5 class="font-weight-bold mb-2" style="font-size: 16px;">Laboratorium Diagnostik</h5>
                    <p class="text-muted text-xs mb-0">Pemeriksaan darah lengkap, tes urin, profil lipid, gula darah, dan uji diagnostik akurat standar Kemenkes RI.</p>
                </div>
            </div>
            <!-- 4. Rawat Inap & Observasi -->
            <div class="col-lg-4 col-md-6 col-12 mb-4">
                <div class="service-card">
                    <div class="service-icon-box" style="background:#fef3c7; color:#b45309;">
                        <i class="fas fa-bed-pulse"></i>
                    </div>
                    <h5 class="font-weight-bold mb-2" style="font-size: 16px;">Rawat Inap &amp; Observasi</h5>
                    <p class="text-muted text-xs mb-0">Ruang observasi dan rawat inap berstandar higienis dengan monitoring tanda vital perawat 24 jam.</p>
                </div>
            </div>
            <!-- 5. Resto Gizi Sehat -->
            <div class="col-lg-4 col-md-6 col-12 mb-4">
                <div class="service-card">
                    <div class="service-icon-box" style="background:#dcfce7; color:#15803d;">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h5 class="font-weight-bold mb-2" style="font-size: 16px;">Resto Gizi &amp; Diet Medis</h5>
                    <p class="text-muted text-xs mb-0">Penyediaan menu bergizi terukur oleh ahli gizi klinis untuk mendukung pemulihan pasien dan santapan keluarga.</p>
                </div>
            </div>
            <!-- 6. IGD 24 Jam & Homecare -->
            <div class="col-lg-4 col-md-6 col-12 mb-4">
                <div class="service-card">
                    <div class="service-icon-box" style="background:#f3e8ff; color:#7e22ce;">
                        <i class="fas fa-truck-medical"></i>
                    </div>
                    <h5 class="font-weight-bold mb-2" style="font-size: 16px;">IGD 24 Jam &amp; Homecare</h5>
                    <p class="text-muted text-xs mb-0">Penanganan kegawatdaruratan medis darurat 24 jam setiap hari serta layanan perawat homecare ke rumah pasien.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. Jadwal Dokter Spesialis & Umum -->
<section class="py-5" id="dokter" style="background: var(--bg-light); border-bottom: 1px solid var(--card-border);">
    <div class="container py-2">
        <div class="text-center mb-4 mb-md-5">
            <span class="section-tag">Tim Medis Profesional</span>
            <h2 class="section-title">Jadwal Praktek Dokter</h2>
            <p class="section-desc">Dokter spesialis dan dokter umum bersertifikat resmi Surat Izin Praktik (SIP) siap memberikan pelayanan medis prima.</p>
        </div>

        <div class="row">
            <?php if (!empty($doctors)): foreach ($doctors as $doc): ?>
                <div class="col-xl-3 col-lg-4 col-sm-6 col-12 mb-4">
                    <div class="doctor-card shadow-xs">
                        <div class="doctor-avatar-box">
                            <div class="text-center">
                                <span class="text-teal" style="font-size: 48px;"><i class="fas fa-user-doctor"></i></span>
                            </div>
                        </div>
                        <div class="p-3 text-center flex-grow-1 d-flex flex-column justify-content-between">
                            <div>
                                <span class="badge badge-subtle-teal font-weight-bold text-xs mb-1" style="background:#ccfbf1; color:#0f766e; padding: 4px 8px; border-radius: 6px;">
                                    <?= esc($doc->polyclinic_name ?? 'Poliklinik') ?>
                                </span>
                                <h6 class="font-weight-bold text-dark mb-1" style="font-size: 14.5px; line-height: 1.35;"><?= esc($doc->name ?? 'Dokter') ?></h6>
                                <small class="text-muted d-block text-xs mb-2">SIP: <?= esc($doc->sip_number ?? '445/SIP/DINKES/2024') ?></small>
                            </div>
                            <div class="pt-2 border-top text-xs text-secondary mt-auto">
                                <i class="fas fa-clock text-teal mr-1"></i> <?= esc($doc->schedule_days ?? 'Senin - Sabtu') ?> <br>
                                <span class="font-weight-bold text-dark"><?= esc($doc->schedule_time ?? '08:00 - 14:00 WITA') ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; else: ?>
                <div class="col-12 text-center text-muted py-4">Data dokter sedang dimutakhirkan.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- 4. SECTION ARTIKEL & EDUKASI KESEHATAN -->
<section class="py-5" id="artikel" style="background: #ffffff; border-bottom: 1px solid var(--card-border);">
    <div class="container py-2">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
            <div>
                <span class="section-tag">Wawasan &amp; Tips Medis</span>
                <h2 class="section-title mb-1">Artikel &amp; Edukasi Kesehatan</h2>
                <p class="section-desc text-left m-0">Informasi kesehatan terpercaya, panduan pencegahan penyakit, dan kabar terbaru.</p>
            </div>
            <div class="mt-3 mt-md-0">
                <a href="<?= base_url('berita') ?>" class="btn btn-brand-outline btn-sm font-weight-bold w-100 w-md-auto">
                    <i class="fas fa-list mr-1"></i> Semua Artikel
                </a>
            </div>
        </div>

        <div class="row">
            <?php if (!empty($articles)): foreach ($articles as $art): ?>
                <div class="col-lg-4 col-md-6 col-12 mb-4">
                    <div class="article-card shadow-xs">
                        <?php if (!empty($art->image_url) && file_exists(FCPATH . $art->image_url)): ?>
                            <img src="<?= base_url($art->image_url) ?>" alt="<?= esc($art->title) ?>" class="article-thumb">
                        <?php else: ?>
                            <div class="article-thumb-fallback">
                                <i class="fas fa-heart-pulse"></i>
                            </div>
                        <?php endif; ?>
                        
                        <div class="article-body">
                            <div>
                                <span class="article-cat-badge"><?= esc($art->category) ?></span>
                            </div>
                            <h5 class="article-title" title="<?= esc($art->title) ?>">
                                <?= esc($art->title) ?>
                            </h5>
                            <p class="article-summary">
                                <?= esc($art->summary) ?>
                            </p>
                            <div class="mb-3">
                                <button type="button" class="btn btn-outline-teal btn-sm btn-block font-weight-bold btn-read-article" data-slug="<?= esc($art->slug) ?>">
                                    <i class="fas fa-book-open mr-1"></i> Baca Selengkapnya
                                </button>
                            </div>
                            <div class="article-meta">
                                <span><i class="fas fa-user-doctor mr-1"></i> <?= esc($art->author) ?></span>
                                <span><i class="fas fa-calendar-alt mr-1"></i> <?= date('d M Y', strtotime($art->created_at)) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; else: ?>
                <div class="col-12 text-center text-muted py-4">Belum ada artikel yang diterbitkan.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- 5. Alur Pelayanan Pasien (4 Langkah Mudah) -->
<section class="py-5" id="cara-daftar" style="background: var(--bg-light); border-bottom: 1px solid var(--card-border);">
    <div class="container py-2">
        <div class="text-center mb-4 mb-md-5">
            <span class="section-tag">Alur Pelayanan Pasien</span>
            <h2 class="section-title">Panduan 4 Langkah Pendaftaran Berobat</h2>
            <p class="section-desc">Kemudahan pendaftaran mandiri dari rumah untuk pasien baru maupun pasien lama yang telah memiliki Nomor Rekam Medis (No. RM).</p>
        </div>

        <div class="row">
            <div class="col-xl-3 col-md-6 col-12 mb-3">
                <div class="step-item-card shadow-xs">
                    <div class="step-number-badge">1</div>
                    <h6 class="font-weight-bold text-dark mb-1">Daftar Mandiri</h6>
                    <p class="text-muted text-xs mb-0">Daftar melalui formulir online di website ini atau lewat Kiosk APM Mandiri saat tiba di klinik.</p>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-12 mb-3">
                <div class="step-item-card shadow-xs">
                    <div class="step-number-badge">2</div>
                    <h6 class="font-weight-bold text-dark mb-1">Nomor Antrean &amp; QR</h6>
                    <p class="text-muted text-xs mb-0">Dapatkan tiket nomor antrean digital lengkap dengan estimasi jam pelayanan dokter.</p>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-12 mb-3">
                <div class="step-item-card shadow-xs">
                    <div class="step-number-badge">3</div>
                    <h6 class="font-weight-bold text-dark mb-1">Pemeriksaan Medis</h6>
                    <p class="text-muted text-xs mb-0">Skrining tanda vital oleh perawat, dilanjutkan konsultasi &amp; tindakan medis oleh dokter.</p>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-12 mb-3">
                <div class="step-item-card shadow-xs">
                    <div class="step-number-badge">4</div>
                    <h6 class="font-weight-bold text-dark mb-1">E-Resep &amp; Kasir</h6>
                    <p class="text-muted text-xs mb-0">Resep otomatis tersalurkan ke Instalasi Farmasi. Pembayaran mudah via Tunai, QRIS, atau Kartu Debit.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6. Transparansi Tarif Layanan -->
<section class="py-5" id="tarif" style="background: #ffffff; border-bottom: 1px solid var(--card-border);">
    <div class="container py-2">
        <div class="text-center mb-4 mb-md-5">
            <span class="section-tag">Transparansi Biaya</span>
            <h2 class="section-title">Katalog Tarif Layanan &amp; Tindakan</h2>
            <p class="section-desc">Biaya pelayanan terstandar, transparan, dan terjangkau untuk seluruh masyarakat.</p>
        </div>

        <div class="card border shadow-sm" style="border-radius: var(--radius-lg); overflow: hidden;">
            <div class="table-responsive">
                <table class="table table-clean-grid table-hover mb-0" style="font-size: 13px;">
                    <thead class="bg-light">
                        <tr>
                            <th class="py-3 px-3 px-md-4 text-xs font-weight-bold text-uppercase">Nama Tindakan / Layanan</th>
                            <th class="py-3 px-3 px-md-4 text-xs font-weight-bold text-uppercase">Kategori</th>
                            <th class="py-3 px-3 px-md-4 text-xs font-weight-bold text-uppercase text-right">Tarif Pasien Umum</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($services)): foreach ($services as $s): ?>
                            <tr>
                                <td class="py-3 px-3 px-md-4 font-weight-bold text-dark"><?= esc($s->name) ?></td>
                                <td class="py-3 px-3 px-md-4"><span class="badge badge-light border text-xs"><?= esc($s->category_name ?? 'Pelayanan Medis') ?></span></td>
                                <td class="py-3 px-3 px-md-4 font-weight-bold text-teal text-right text-nowrap">Rp <?= number_format($s->price, 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">Katalog tarif dapat dilihat langsung di meja kasir.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- Floating WhatsApp Widget -->
<a href="https://api.whatsapp.com/send?phone=<?= clinic_setting('clinic_phone', '6281234567890') ?>&text=Halo%20Admin%20Sawamawa%20Medical%20Center,%20saya%20ingin%20berkonsultasi%20mengenai%20layanan%20medis." target="_blank" class="floating-wa-btn" title="Chat WhatsApp Admin" aria-label="Chat WhatsApp Admin">
    <i class="fab fa-whatsapp"></i>
</a>

<!-- 7. Footer Elegan Deep Slate -->
<footer class="footer-main">
    <div class="container">
        <div class="row pb-4 border-bottom" style="border-color: #334155 !important;">
            <div class="col-lg-5 col-md-6 col-12 mb-4 mb-lg-0">
                <div class="h6 text-white font-weight-bold mb-2"><?= esc(clinic_setting('clinic_name', 'GITRIA KLINIK')) ?></div>
                <p class="text-xs" style="color: #94a3b8; max-width: 380px;">Klinik Pratama Rawat Jalan, Pelayanan Farmasi e-Resep, Laboratorium Diagnostik, dan Resto Gizi Terpadu Sumbawa Besar, NTB.</p>
                <div class="mt-3">
                    <span class="badge badge-dark border py-2 px-3 text-teal font-weight-bold" style="background:#1e293b; border-color:#334155 !important; color:#2dd4bf !important;">
                        <i class="fas fa-shield-alt mr-1"></i> Terintegrasi SATUSEHAT Kemenkes RI
                    </span>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-6 mb-4 mb-md-0">
                <h5>Tautan Cepat</h5>
                <ul class="list-unstyled text-xs">
                    <li class="mb-2"><a href="<?= base_url('daftar-online') ?>">Daftar Antrean Online</a></li>
                    <li class="mb-2"><a href="<?= base_url('berita') ?>">Pusat Edukasi &amp; Berita</a></li>
                    <li class="mb-2"><a href="#cara-daftar">Panduan Pendaftaran</a></li>
                    <li class="mb-2"><a href="#dokter">Jadwal Praktek Dokter</a></li>
                    <li class="mb-2"><a href="#tarif">Katalog Tarif Layanan</a></li>
                    <li class="mb-2"><a href="<?= base_url('login') ?>">Portal Login Nakes</a></li>
                </ul>
            </div>
            <div class="col-lg-4 col-md-3 col-6">
                <h5>Kontak Resmi</h5>
                <p class="text-xs mb-1 text-white font-weight-bold"><i class="fab fa-whatsapp mr-1 text-teal"></i> <?= esc(clinic_setting('clinic_phone', '0812-3456-7890')) ?></p>
                <p class="text-xs mb-1 text-white"><i class="fas fa-envelope mr-1 text-teal"></i> <?= esc(clinic_setting('clinic_email', 'info@sawamawamedicalcenter.id')) ?></p>
                <p class="text-xs mt-2" style="color: #94a3b8;"><?= esc(clinic_setting('clinic_address', 'Kelurahan Brang Biji, Sumbawa Besar, NTB')) ?></p>
            </div>
        </div>

        <!-- ISO & Standard Keamanan Data Pasien Ribbon -->
        <div class="row pt-4 pb-3 mt-3 border-top align-items-center" style="border-color: #334155 !important;">
            <div class="col-lg-4 mb-3 mb-lg-0 text-center text-lg-left">
                <strong class="text-white d-block text-xs mb-1 font-weight-bold">
                    <i class="fas fa-shield-halved text-teal mr-1"></i> Standar Kualitas &amp; Keamanan Data:
                </strong>
                <p class="text-xs mb-0" style="color: #94a3b8; font-size: 11px;">
                    Seluruh data rekam medis elektronik (RME), identitas pasien, dan resep farmasi dienkripsi standar internasional ISO &amp; Kemenkes RI.
                </p>
            </div>
            <div class="col-lg-8">
                <div class="d-flex flex-wrap justify-content-center justify-content-lg-end align-items-center trust-badges-wrap" style="gap: 8px;">
                    <img src="<?= base_url('assets/images/iso-27001.svg') ?>" alt="ISO/IEC 27001 ISMS Certified" title="ISO/IEC 27001 - Sistem Manajemen Keamanan Informasi" style="height: 34px; width: auto; max-width: 100%; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                    <img src="<?= base_url('assets/images/iso-27701.svg') ?>" alt="ISO/IEC 27701 PIMS Certified" title="ISO/IEC 27701 - Perlindungan Privasi Data Pribadi Pasien" style="height: 34px; width: auto; max-width: 100%; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                    <img src="<?= base_url('assets/images/iso-9001.svg') ?>" alt="ISO 9001:2015 Quality Management" title="ISO 9001:2015 - Sistem Manajemen Mutu Layanan" style="height: 34px; width: auto; max-width: 100%; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                    <img src="<?= base_url('assets/images/satusehat-logo.svg') ?>" alt="SATUSEHAT Kemenkes RI" title="SATUSEHAT Kemenkes RI - Interoperabilitas RME Nasional" style="height: 34px; width: auto; max-width: 100%; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                    <img src="<?= base_url('assets/images/ssl-secure.svg') ?>" alt="256-Bit SSL TLS 1.3 Encryption" title="256-Bit SSL TLS 1.3 End-to-End Encryption" style="height: 34px; width: auto; max-width: 100%; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                </div>
            </div>
        </div>

        <div class="pt-3 text-center text-xs" style="color: #64748b;">
            &copy; 2026 PT. ARM ERA CORPORAT &mdash; <?= esc(clinic_setting('clinic_name', 'Gitria Klinik')) ?>. All rights reserved.
        </div>
    </div>
</footer>

<!-- Modal Pendaftaran Berobat via WhatsApp -->
<div class="modal fade" id="modalDaftarWa" tabindex="-1" role="dialog" aria-labelledby="modalDaftarWaTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px; overflow: hidden;">
            <div class="modal-header text-white p-3" style="background: linear-gradient(135deg, #0d9488 0%, #059669 100%);">
                <div>
                    <h5 class="modal-title font-weight-bold d-flex align-items-center mb-0" id="modalDaftarWaTitle" style="font-size: 17px;">
                        <i class="fab fa-whatsapp fa-lg mr-2"></i> Pendaftaran Berobat via WhatsApp
                    </h5>
                    <small class="text-white-50">Layanan reservasi langsung ke WhatsApp Admin Gitria Klinik Medical Center</small>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-3 p-md-4 bg-light">
                <?php if (empty($isOnlineOpen)): ?>
                    <div class="alert alert-warning border shadow-none p-3 text-center mb-3" style="border-radius: 8px; background: #fffbeb; border-color: #fde68a !important;">
                        <i class="fas fa-clock text-warning fa-lg mr-1"></i> <strong class="text-dark">Layanan Pendaftaran Berobat via WhatsApp Sedang Ditutup</strong>
                        <div class="text-xs text-secondary mt-1"><?= esc($closedMessage) ?></div>
                        <div class="mt-2 text-xs font-weight-bold text-dark">
                            <i class="fas fa-hospital mr-1 text-teal"></i> Untuk kondisi darurat medis, silakan langsung menuju IGD Gitria Klinik (Siaga 24 Jam).
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Pilihan Tipe Pasien: Baru vs Lama -->
                <div class="row mb-3">
                    <div class="col-6">
                        <div class="card p-2 p-md-3 text-center border patient-type-select-wa" id="wa-type-baru" style="cursor: pointer; border-radius: 8px; border: 2px solid #0d9488 !important; background: #f0fdf4;">
                            <i class="fas fa-user-plus text-teal fa-2x mb-1"></i>
                            <h6 class="font-weight-bold text-dark mb-0" style="font-size: 13px;">Pasien Baru</h6>
                            <small class="text-muted d-none d-sm-block" style="font-size: 10.5px;">Belum punya No. Rekam Medis</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card p-2 p-md-3 text-center border patient-type-select-wa" id="wa-type-lama" style="cursor: pointer; border-radius: 8px; border: 2px solid #cbd5e1; background: #ffffff;">
                            <i class="fas fa-id-card text-secondary fa-2x mb-1"></i>
                            <h6 class="font-weight-bold text-dark mb-0" style="font-size: 13px;">Pasien Lama</h6>
                            <small class="text-muted d-none d-sm-block" style="font-size: 10.5px;">Sudah punya No. RM</small>
                        </div>
                    </div>
                </div>

                <!-- Form Fields Container -->
                <div class="card p-3 border rounded bg-white shadow-none" style="border: 1px solid #e2e8f0 !important;">
                    
                    <!-- 1. Fields Khusus Pasien Baru -->
                    <div id="wa-fields-baru">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="text-xs font-weight-bold text-dark">Nama Lengkap Pasien <span class="text-danger">*</span></label>
                                <input type="text" id="wa_new_name" class="form-control form-control-sm" placeholder="Contoh: Budi Santoso" <?= empty($isOnlineOpen) ? 'disabled' : '' ?>>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="text-xs font-weight-bold text-dark">NIK KTP (16 Digit) <span class="text-danger">*</span></label>
                                <input type="text" id="wa_new_nik" maxlength="16" class="form-control form-control-sm" placeholder="5204xxxxxxxxxxxx" <?= empty($isOnlineOpen) ? 'disabled' : '' ?>>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 col-sm-6 form-group">
                                <label class="text-xs font-weight-bold text-dark">Tanggal Lahir <span class="text-danger">*</span></label>
                                <input type="date" id="wa_new_dob" class="form-control form-control-sm" <?= empty($isOnlineOpen) ? 'disabled' : '' ?>>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <label class="text-xs font-weight-bold text-dark">Jenis Kelamin</label>
                                <select id="wa_new_gender" class="form-control form-control-sm" <?= empty($isOnlineOpen) ? 'disabled' : '' ?>>
                                    <option value="Laki-laki">Laki-laki (L)</option>
                                    <option value="Perempuan">Perempuan (P)</option>
                                </select>
                            </div>
                            <div class="col-md-4 col-12 form-group">
                                <label class="text-xs font-weight-bold text-dark">No. WhatsApp Pasien</label>
                                <input type="text" id="wa_new_phone" class="form-control form-control-sm" placeholder="0812xxxxxxxx" <?= empty($isOnlineOpen) ? 'disabled' : '' ?>>
                            </div>
                        </div>
                        <div class="form-group mb-0">
                            <label class="text-xs font-weight-bold text-dark">Alamat Domisili / Tempat Tinggal</label>
                            <input type="text" id="wa_new_address" class="form-control form-control-sm" placeholder="Jl. Kartini No. 5, Sumbawa Besar" <?= empty($isOnlineOpen) ? 'disabled' : '' ?>>
                        </div>
                    </div>

                    <!-- 2. Fields Khusus Pasien Lama -->
                    <div id="wa-fields-lama" style="display: none;">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="text-xs font-weight-bold text-dark">Nomor Rekam Medis (No. RM) / NIK <span class="text-danger">*</span></label>
                                <input type="text" id="wa_old_rm" class="form-control form-control-sm" placeholder="RM-000123 atau NIK 16 digit" <?= empty($isOnlineOpen) ? 'disabled' : '' ?>>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="text-xs font-weight-bold text-dark">Nama Lengkap Pasien <span class="text-danger">*</span></label>
                                <input type="text" id="wa_old_name" class="form-control form-control-sm" placeholder="Nama sesuai rekam medis" <?= empty($isOnlineOpen) ? 'disabled' : '' ?>>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="text-xs font-weight-bold text-dark">Tanggal Lahir Pasien <span class="text-danger">*</span></label>
                                <input type="date" id="wa_old_dob" class="form-control form-control-sm" <?= empty($isOnlineOpen) ? 'disabled' : '' ?>>
                            </div>
                            <div class="col-md-6 form-group mb-0">
                                <label class="text-xs font-weight-bold text-dark">No. WhatsApp Pasien</label>
                                <input type="text" id="wa_old_phone" class="form-control form-control-sm" placeholder="0812xxxxxxxx" <?= empty($isOnlineOpen) ? 'disabled' : '' ?>>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Pelayanan & Jadwal Kunjungan (Umum untuk Keduanya) -->
                    <hr class="my-2">
                    <div class="row mt-2">
                        <div class="col-md-6 form-group">
                            <label class="text-xs font-weight-bold text-dark">Poliklinik / Tindakan yang Dituju <span class="text-danger">*</span></label>
                            <select id="wa_poly" class="form-control form-control-sm font-weight-bold" <?= empty($isOnlineOpen) ? 'disabled' : '' ?>>
                                <?php if (!empty($polyclinics)): foreach ($polyclinics as $p): ?>
                                    <option value="Poliklinik <?= esc($p->name) ?>">Poliklinik <?= esc($p->name) ?></option>
                                <?php endforeach; endif; ?>
                                <?php if (!empty($services)): foreach ($services as $srv): ?>
                                    <option value="Tindakan: <?= esc($srv->name) ?>">Tindakan: <?= esc($srv->name) ?></option>
                                <?php endforeach; endif; ?>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="text-xs font-weight-bold text-dark">Rencana Tanggal Kunjungan <span class="text-danger">*</span></label>
                            <input type="date" id="wa_visit_date" class="form-control form-control-sm font-weight-bold" value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-d') ?>" <?= empty($isOnlineOpen) ? 'disabled' : '' ?>>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label class="text-xs font-weight-bold text-dark">Keluhan Utama / Gejala / Alasan Kunjungan</label>
                        <textarea id="wa_complaints" class="form-control form-control-sm" rows="2" placeholder="Tuliskan keluhan atau riwayat kontrol Anda..." <?= empty($isOnlineOpen) ? 'disabled' : '' ?>></textarea>
                    </div>
                </div>

            </div>
            <div class="modal-footer bg-white p-3 d-flex justify-content-between flex-wrap" style="gap: 8px;">
                <button type="button" class="btn btn-light btn-sm text-secondary font-weight-bold" data-dismiss="modal">
                    Tutup
                </button>
                <?php if (!empty($isOnlineOpen)): ?>
                    <button type="button" class="btn btn-success btn-md font-weight-bold px-4 shadow-sm" id="btn-submit-wa-booking">
                        <i class="fab fa-whatsapp mr-1"></i> Kirim Format Pendaftaran ke WhatsApp
                    </button>
                <?php else: ?>
                    <button type="button" class="btn btn-secondary btn-md font-weight-bold px-4 shadow-sm" disabled>
                        <i class="fas fa-ban mr-1"></i> Pendaftaran Sedang Tutup
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Quick Article Reader -->
<div class="modal fade" id="modalArticleReader" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px; overflow: hidden;">
            <div class="modal-header text-white p-3" style="background: linear-gradient(135deg, #0f766e 0%, #0d9488 100%);">
                <div class="d-flex align-items-center">
                    <span class="badge badge-light text-teal font-weight-bold text-xs mr-2" id="reader_category">Kesehatan</span>
                    <small class="text-white-50" id="reader_date">Tanggal</small>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-3 p-md-4 bg-white" style="font-size: 14.5px; line-height: 1.75; color: #334155;">
                <h3 class="font-weight-bold text-dark mb-2" id="reader_title" style="font-size: clamp(18px, 2.5vw, 22px); line-height: 1.35;">Judul Artikel</h3>
                <div class="d-flex align-items-center text-xs text-muted mb-3 pb-2 border-bottom flex-wrap" style="gap: 8px;">
                    <span class="mr-3"><i class="fas fa-user-doctor text-teal mr-1"></i> <strong id="reader_author" class="text-dark">Penulis</strong></span>
                    <span><i class="fas fa-eye mr-1"></i> <span id="reader_views">0</span> pembaca</span>
                </div>
                <div id="reader_image_box" class="mb-3 text-center" style="display: none;">
                    <img id="reader_image" src="" alt="Cover" class="img-fluid rounded" style="max-height: 320px; width: 100%; object-fit: cover;">
                </div>
                <div id="reader_content">
                    <!-- Konten artikel dimasukkan via JS -->
                </div>
            </div>
            <div class="modal-footer bg-light p-3 d-flex justify-content-between flex-wrap" style="gap: 8px;">
                <button type="button" class="btn btn-secondary btn-sm font-weight-bold" data-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-teal btn-sm font-weight-bold" id="btn-share-article-wa">
                    <i class="fab fa-whatsapp mr-1"></i> Bagikan Artikel
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 4 & jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function() {
        const isOnlineOpen = <?= !empty($isOnlineOpen) ? 'true' : 'false' ?>;
        let currentWaType = 'baru'; // 'baru' atau 'lama'
        let currentArticleTitle = '';
        let currentArticleSlug = '';

        // Switch Pasien Baru vs Lama
        $('#wa-type-baru').click(function() {
            currentWaType = 'baru';
            $('.patient-type-select-wa').css({'border': '2px solid #cbd5e1', 'background': '#ffffff'});
            $(this).css({'border': '2px solid #0d9488 !important', 'background': '#f0fdf4'});
            $('#wa-fields-baru').slideDown(150);
            $('#wa-fields-lama').slideUp(150);
        });

        $('#wa-type-lama').click(function() {
            currentWaType = 'lama';
            $('.patient-type-select-wa').css({'border': '2px solid #cbd5e1', 'background': '#ffffff'});
            $(this).css({'border': '2px solid #0d9488 !important', 'background': '#f0fdf4'});
            $('#wa-fields-lama').slideDown(150);
            $('#wa-fields-baru').slideUp(150);
        });

        // Submit WhatsApp Booking Generator
        $('#btn-submit-wa-booking').click(function() {
            if (!isOnlineOpen) {
                alert('Mohon maaf, layanan pendaftaran online dan WhatsApp saat ini sedang ditutup.');
                return;
            }

            const adminPhone = '<?= clinic_setting('clinic_phone', '6281234567890') ?>'.replace(/[^0-9]/g, '');
            const targetPhone = adminPhone.startsWith('0') ? ('62' + adminPhone.substring(1)) : adminPhone;

            const poly = $('#wa_poly').val() || '-';
            const visitDate = $('#wa_visit_date').val() || '-';
            const complaints = $('#wa_complaints').val().trim() || '-';

            let msg = '';

            if (currentWaType === 'baru') {
                const name = $('#wa_new_name').val().trim();
                const nik = $('#wa_new_nik').val().trim();
                const dob = $('#wa_new_dob').val();
                const gender = $('#wa_new_gender').val();
                const phone = $('#wa_new_phone').val().trim();
                const address = $('#wa_new_address').val().trim();

                if (!name || !nik || !dob) {
                    alert('Mohon lengkapi Nama Lengkap, NIK (16 digit), dan Tanggal Lahir Pasien.');
                    return;
                }

                msg = `*PENDAFTARAN BEROBAT VIA WHATSAPP*\n` +
                      `*<?= esc(clinic_setting('clinic_name', 'Gitria Klinik')) ?>*\n` +
                      `---------------------------------------\n` +
                      `• *Status Pasien:* PASIEN BARU\n` +
                      `• *Nama Lengkap:* ${name}\n` +
                      `• *NIK KTP:* ${nik}\n` +
                      `• *Tanggal Lahir:* ${dob}\n` +
                      `• *Jenis Kelamin:* ${gender}\n` +
                      `• *No. WhatsApp Pasien:* ${phone || '-'}\n` +
                      `• *Alamat Domisili:* ${address || '-'}\n` +
                      `• *Layanan / Poliklinik:* ${poly}\n` +
                      `• *Rencana Tanggal Kunjungan:* ${visitDate}\n` +
                      `• *Keluhan Utama:* ${complaints}\n` +
                      `---------------------------------------\n` +
                      `Mohon konfirmasi jadwal & nomor antrean kami. Terima kasih.`;
            } else {
                const rm = $('#wa_old_rm').val().trim();
                const name = $('#wa_old_name').val().trim();
                const dob = $('#wa_old_dob').val();
                const phone = $('#wa_old_phone').val().trim();

                if (!rm || !name || !dob) {
                    alert('Mohon lengkapi No. RM / NIK, Nama Lengkap, dan Tanggal Lahir Pasien.');
                    return;
                }

                msg = `*PENDAFTARAN BEROBAT VIA WHATSAPP*\n` +
                      `*<?= esc(clinic_setting('clinic_name', 'Gitria Klinik')) ?>*\n` +
                      `---------------------------------------\n` +
                      `• *Status Pasien:* PASIEN LAMA\n` +
                      `• *No. Rekam Medis (RM) / NIK:* ${rm}\n` +
                      `• *Nama Lengkap:* ${name}\n` +
                      `• *Tanggal Lahir:* ${dob}\n` +
                      `• *No. WhatsApp Pasien:* ${phone || '-'}\n` +
                      `• *Layanan / Poliklinik:* ${poly}\n` +
                      `• *Rencana Tanggal Kunjungan:* ${visitDate}\n` +
                      `• *Keluhan / Catatan Kontrol:* ${complaints}\n` +
                      `---------------------------------------\n` +
                      `Mohon konfirmasi jadwal & nomor antrean kami. Terima kasih.`;
            }

            const waUrl = `https://api.whatsapp.com/send?phone=${targetPhone}&text=${encodeURIComponent(msg)}`;
            window.open(waUrl, '_blank');
            $('#modalDaftarWa').modal('hide');
        });

        // Quick Article Reader Trigger
        $('.btn-read-article').click(function() {
            const slug = $(this).data('slug');
            if (!slug) return;

            $.ajax({
                url: '<?= base_url('berita/') ?>' + slug,
                type: 'GET',
                dataType: 'json',
                headers: {'X-Requested-With': 'XMLHttpRequest'},
                success: function(res) {
                    if (res.status === 'success' && res.article) {
                        const art = res.article;
                        currentArticleTitle = art.title;
                        currentArticleSlug = slug;

                        $('#reader_title').text(art.title);
                        $('#reader_category').text(art.category);
                        $('#reader_author').text(art.author);
                        $('#reader_date').text(art.created_at);
                        $('#reader_views').text(art.views);
                        $('#reader_content').html(art.content);

                        if (art.image_url) {
                            $('#reader_image').attr('src', art.image_url);
                            $('#reader_image_box').show();
                        } else {
                            $('#reader_image_box').hide();
                        }

                        $('#modalArticleReader').modal('show');
                    } else {
                        window.location.href = '<?= base_url('berita/') ?>' + slug;
                    }
                },
                error: function() {
                    window.location.href = '<?= base_url('berita/') ?>' + slug;
                }
            });
        });

        // Share Article to WhatsApp
        $('#btn-share-article-wa').click(function() {
            const shareUrl = window.location.origin + '<?= base_url('berita/') ?>' + currentArticleSlug;
            const text = `*${currentArticleTitle}*\nBaca selengkapnya artikel kesehatan dari <?= esc(clinic_setting('clinic_name', 'Gitria Klinik'), 'js') ?> di:\n${shareUrl}`;
            window.open(`https://api.whatsapp.com/send?text=${encodeURIComponent(text)}`, '_blank');
        });

        // Public Landing Dark / Light Mode Toggle (Selaras dengan Sistem ERP)
        function applyPublicTheme(theme) {
            const isDark = theme === 'dark';
            $('body').toggleClass('dark-mode', isDark);
            if (isDark) {
                $('#icon-public-theme').removeClass('fa-moon').addClass('fa-sun');
                $('#label-public-theme').text('Mode Terang');
            } else {
                $('#icon-public-theme').removeClass('fa-sun').addClass('fa-moon');
                $('#label-public-theme').text('Mode Gelap');
            }
        }
        const savedPublicTheme = localStorage.getItem('public_theme') || localStorage.getItem('theme') || 'light';
        applyPublicTheme(savedPublicTheme);

        $('#btn-public-theme-toggle').on('click', function() {
            const nextTheme = $('body').hasClass('dark-mode') ? 'light' : 'dark';
            localStorage.setItem('public_theme', nextTheme);
            applyPublicTheme(nextTheme);
        });
    });
</script>

</body>
</html>
