<?php
$lp = $lp ?? landing_page_config();
$isLpPreview = isset($_GET['lp_preview']) && $_GET['lp_preview'] === '1';
?>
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
            overflow-x: clip;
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

        /* Top Hotline Announcement Bar (Frosted Deep Emerald Glass) */
        .top-info-bar {
            background: rgba(6, 63, 60, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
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

        /* Navbar Header (Frosted Ivory Glass) */
        .navbar-main {
            background: rgba(255, 254, 251, 0.74);
            backdrop-filter: blur(20px) saturate(185%);
            -webkit-backdrop-filter: blur(20px) saturate(185%);
            border-bottom: 1px solid rgba(232, 228, 216, 0.75);
            box-shadow: 0 4px 20px rgba(6, 63, 60, 0.04);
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
            width: auto;
            height: 42px;
            max-width: 220px;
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

        /* Buttons (Frosted Glass Pill Style ala ARM ERA) */
        .btn-brand-primary {
            background: rgba(11, 111, 104, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.22);
            font-weight: 700;
            font-size: 14px;
            padding: 10px 24px;
            border-radius: 9999px;
            box-shadow: 0 6px 16px rgba(11, 111, 104, 0.26), inset 0 1px 0 rgba(255, 255, 255, 0.25);
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
        }
        .btn-brand-primary:hover {
            background: rgba(7, 83, 79, 0.96);
            border-color: rgba(228, 182, 65, 0.45);
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(11, 111, 104, 0.32);
        }
        .btn-brand-outline {
            background: rgba(255, 254, 251, 0.65);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            color: var(--primary-dark) !important;
            border: 1.5px solid rgba(11, 111, 104, 0.32);
            font-weight: 700;
            font-size: 14px;
            padding: 9px 22px;
            border-radius: 9999px;
            box-shadow: 0 4px 12px rgba(6, 63, 60, 0.06), inset 0 1px 0 rgba(255, 255, 255, 0.8);
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
        }
        .btn-brand-outline:hover {
            background: rgba(251, 248, 239, 0.9);
            border-color: var(--primary);
            transform: translateY(-1px);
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

        /* Hero Section (Warm Ivory + Bee Honeycomb Pattern + Gold/Teal Glow) */
        .hero-section {
            padding: clamp(35px, 6vw, 75px) 0 clamp(35px, 5vw, 65px);
            background-color: #FFFEFB;
            background-image:
                radial-gradient(circle at 86% 24%, rgba(228, 182, 65, 0.22) 0%, transparent 38%),
                radial-gradient(circle at 12% 18%, rgba(11, 111, 104, 0.08) 0%, transparent 44%),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='98' viewBox='0 0 56 98'%3E%3Cg fill='none' stroke='%230B6F68' stroke-opacity='0.08' stroke-width='1.15'%3E%3Cpath d='M28 0l28 16.3v32.7L28 65.3 0 49V16.3L28 0zm0 98l28-16.3V49L28 32.7 0 49v32.7L28 98z'/%3E%3C/g%3E%3C/svg%3E");
            border-bottom: 1px solid var(--card-border);
            position: relative;
            overflow: hidden;
        }
        .hero-ring-decor {
            position: absolute;
            top: -110px;
            right: -90px;
            width: 520px;
            height: 520px;
            border-radius: 50%;
            border: 44px solid rgba(228, 182, 65, 0.14);
            pointer-events: none;
            z-index: 0;
        }
        .hero-honeycomb-cluster {
            position: absolute;
            top: -28px;
            right: -24px;
            width: 155px;
            height: 155px;
            pointer-events: none;
            z-index: 1;
            opacity: 0.92;
            filter: drop-shadow(0 8px 18px rgba(228, 182, 65, 0.28));
        }
        .hero-honeycomb-cluster-bl {
            position: absolute;
            bottom: -24px;
            left: -26px;
            width: 115px;
            height: 115px;
            pointer-events: none;
            z-index: 1;
            opacity: 0.85;
            filter: drop-shadow(0 6px 14px rgba(11, 111, 104, 0.2));
        }
        @media (max-width: 767.98px) {
            .hero-honeycomb-cluster, .hero-honeycomb-cluster-bl {
                opacity: 0.55;
                transform: scale(0.8);
            }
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

        /* Quick Booking Card (Frosted Glassmorphism Efek Kaca) */
        .quick-booking-card {
            background: rgba(255, 254, 251, 0.72);
            backdrop-filter: blur(22px) saturate(180%);
            -webkit-backdrop-filter: blur(22px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.85);
            border-radius: var(--radius-xl);
            padding: clamp(18px, 3.5vw, 28px);
            box-shadow: 0 24px 48px -12px rgba(6, 63, 60, 0.14), inset 0 1px 0 rgba(255, 255, 255, 0.9);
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

        /* Service Cards (Clean Frosted Glass) */
        .service-card {
            background: rgba(255, 254, 251, 0.72);
            backdrop-filter: blur(22px) saturate(185%);
            -webkit-backdrop-filter: blur(22px) saturate(185%);
            border: 1.5px solid rgba(255, 255, 255, 0.92);
            box-shadow: 0 20px 42px -12px rgba(6, 63, 60, 0.14), inset 0 1px 1px rgba(255, 255, 255, 0.95);
            border-radius: var(--radius-lg);
            padding: clamp(18px, 2.5vw, 24px);
            height: 100%;
            position: relative;
            z-index: 2;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
        }
        .service-card:hover {
            background: rgba(255, 254, 251, 0.72);
            border-color: rgba(11, 111, 104, 0.45);
            transform: translateY(-4px);
            box-shadow: 0 24px 46px -12px rgba(6, 63, 60, 0.18), inset 0 1px 1px rgba(255, 255, 255, 1);
        }
        .service-icon-box {
            width: 54px;
            height: 58px;
            clip-path: polygon(50% 0%, 95% 25%, 95% 75%, 50% 100%, 5% 75%, 5% 25%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            margin-bottom: 16px;
            flex-shrink: 0;
        }

        /* Doctor Cards (True Frosted Glass) */
        .doctor-card {
            background: rgba(255, 254, 251, 0.72);
            backdrop-filter: blur(22px) saturate(185%);
            -webkit-backdrop-filter: blur(22px) saturate(185%);
            border: 1.5px solid rgba(255, 255, 255, 0.92);
            box-shadow: 0 20px 42px -12px rgba(6, 63, 60, 0.14), inset 0 1px 1px rgba(255, 255, 255, 0.95);
            border-radius: var(--radius-lg);
            overflow: hidden;
            position: relative;
            z-index: 2;
            transition: all 0.25s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .doctor-card:hover {
            background: rgba(255, 254, 251, 0.72);
            border-color: rgba(11, 111, 104, 0.45);
            box-shadow: 0 24px 46px -12px rgba(6, 63, 60, 0.18);
            transform: translateY(-3px);
        }
        .doctor-avatar-box {
            height: clamp(130px, 20vw, 160px);
            background: linear-gradient(135deg, rgba(251, 248, 239, 0.42) 0%, rgba(199, 227, 223, 0.32) 100%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.55);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        /* Article Cards (True Frosted Glass) */
        .article-card {
            background: rgba(255, 254, 251, 0.72);
            backdrop-filter: blur(22px) saturate(185%);
            -webkit-backdrop-filter: blur(22px) saturate(185%);
            border: 1.5px solid rgba(255, 255, 255, 0.92);
            box-shadow: 0 20px 42px -12px rgba(6, 63, 60, 0.14), inset 0 1px 1px rgba(255, 255, 255, 0.95);
            border-radius: var(--radius-lg);
            overflow: hidden;
            position: relative;
            z-index: 2;
            transition: all 0.25s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .article-card:hover {
            background: rgba(255, 254, 251, 0.72);
            border-color: rgba(11, 111, 104, 0.45);
            box-shadow: 0 24px 46px -12px rgba(6, 63, 60, 0.18);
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
        /* Unit Bisnis PT. ARM ERA KORPORAT Cards */
        .unit-card {
            background: rgba(255, 254, 251, 0.78);
            backdrop-filter: blur(22px) saturate(185%);
            -webkit-backdrop-filter: blur(22px) saturate(185%);
            border: 1.5px solid rgba(255, 255, 255, 0.92);
            box-shadow: 0 20px 42px -12px rgba(6, 63, 60, 0.14), inset 0 1px 1px rgba(255, 255, 255, 0.95);
            border-radius: var(--radius-lg);
            padding: clamp(20px, 2.8vw, 28px);
            height: 100%;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .unit-card:hover {
            transform: translateY(-5px);
            border-color: rgba(11, 111, 104, 0.45);
            box-shadow: 0 26px 50px -12px rgba(6, 63, 60, 0.2);
        }
        .unit-top-bar {
            height: 4px;
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
        }
        .unit-highlight-chip {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 600;
            color: var(--dark-slate);
            background: rgba(11, 111, 104, 0.06);
            border: 1px solid rgba(11, 111, 104, 0.12);
            border-radius: 8px;
            padding: 6px 10px;
            margin-bottom: 6px;
        }

        /* Galeri Fasilitas Indoor & Outdoor */
        .gallery-filter-btn {
            border-radius: 9999px;
            padding: 6px 18px;
            font-size: 12.5px;
            font-weight: 700;
            border: 1.5px solid rgba(11, 111, 104, 0.28);
            background: rgba(255, 254, 251, 0.78);
            color: var(--dark-slate);
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .gallery-filter-btn.active,
        .gallery-filter-btn:hover {
            background: linear-gradient(135deg, #0B6F68 0%, #063F3C 100%);
            color: #ffffff;
            border-color: #063F3C;
            box-shadow: 0 6px 16px rgba(6, 63, 60, 0.2);
        }
        .gallery-card {
            background: rgba(255, 254, 251, 0.76);
            backdrop-filter: blur(20px) saturate(185%);
            -webkit-backdrop-filter: blur(20px) saturate(185%);
            border: 1.5px solid rgba(255, 255, 255, 0.92);
            box-shadow: 0 18px 38px -12px rgba(6, 63, 60, 0.14);
            border-radius: var(--radius-lg);
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: all 0.25s ease;
        }
        .gallery-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 24px 46px -12px rgba(6, 63, 60, 0.2);
        }
        .gallery-thumb-box {
            position: relative;
            height: 205px;
            overflow: hidden;
            cursor: pointer;
        }
        .gallery-thumb-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.35s ease;
        }
        .gallery-card:hover .gallery-thumb-box img {
            transform: scale(1.05);
        }
        .gallery-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            padding: 20px;
            text-align: center;
        }
        .gallery-placeholder.indoor {
            background: linear-gradient(135deg, #063F3C 0%, #0B6F68 55%, #14B8A6 100%);
        }
        .gallery-placeholder.outdoor {
            background: linear-gradient(135deg, #92400E 0%, #D97706 55%, #F1BD26 100%);
        }
        .gallery-cat-pill {
            position: absolute;
            top: 12px;
            left: 12px;
            font-size: 10.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 4px 10px;
            border-radius: 9999px;
            background: rgba(15, 23, 42, 0.72);
            backdrop-filter: blur(8px);
            color: #ffffff;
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
            width: 40px;
            height: 44px;
            background: linear-gradient(135deg, #0B6F68 0%, #07534F 100%);
            color: #FFFEFB;
            clip-path: polygon(50% 0%, 95% 25%, 95% 75%, 50% 100%, 5% 75%, 5% 25%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 15px;
            margin-bottom: 12px;
        }
        .step-item-card:hover .step-number-badge {
            background: linear-gradient(135deg, #F1BD26 0%, #D97706 100%);
            color: #16302F;
        }

        /* Deep Emerald Honeycomb + Glassmorphism 4-Step Cards (ARM ERA Style) */
        .emerald-glass-section {
            background-color: #063F3C !important;
            background-image:
                radial-gradient(circle at 82% 85%, rgba(228, 182, 65, 0.14) 0%, transparent 45%),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='98' viewBox='0 0 56 98'%3E%3Cg fill='none' stroke='%23ffffff' stroke-opacity='0.045' stroke-width='1.1'%3E%3Cpath d='M28 0l28 16.3v32.7L28 65.3 0 49V16.3L28 0zm0 98l28-16.3V49L28 32.7 0 49v32.7L28 98z'/%3E%3C/g%3E%3C/svg%3E") !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
            position: relative;
            overflow: hidden;
        }
        .emerald-glass-ring {
            position: absolute;
            bottom: -140px;
            right: -80px;
            width: 360px;
            height: 360px;
            border-radius: 50%;
            border: 36px solid rgba(228, 182, 65, 0.12);
            pointer-events: none;
            z-index: 0;
        }
        .emerald-glass-card {
            background: rgba(255, 255, 255, 0.055) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.14) !important;
            border-radius: 20px;
            padding: 26px 22px;
            height: 100%;
            position: relative;
            z-index: 2;
            transition: all 0.25s ease;
        }
        .emerald-glass-card:hover {
            background: rgba(255, 255, 255, 0.095) !important;
            border-color: rgba(241, 189, 38, 0.45) !important;
            transform: translateY(-4px);
            box-shadow: 0 18px 34px rgba(0, 0, 0, 0.22);
        }
        .emerald-glass-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: #F1BD26;
            color: #063F3C;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 800;
            box-shadow: 0 6px 16px rgba(241, 189, 38, 0.28);
        }
        .emerald-glass-num {
            font-size: 28px;
            font-weight: 800;
            color: rgba(255, 255, 255, 0.2);
            line-height: 1;
            letter-spacing: -0.03em;
        }
        .emerald-step-arrow {
            position: absolute;
            right: -18px;
            top: 50%;
            transform: translateY(-50%);
            color: #E4B641;
            font-size: 16px;
            z-index: 3;
            pointer-events: none;
        }
        @media (max-width: 1199.98px) {
            .emerald-step-arrow { display: none; }
        }

        /* Footer (Deep Emerald ARM ERA + Subtle Honeycomb) */
        .footer-main {
            background-color: #063F3C;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='98' viewBox='0 0 56 98'%3E%3Cg fill='none' stroke='%23ffffff' stroke-opacity='0.035' stroke-width='1'%3E%3Cpath d='M28 0l28 16.3v32.7L28 65.3 0 49V16.3L28 0zm0 98l28-16.3V49L28 32.7 0 49v32.7L28 98z'/%3E%3C/g%3E%3C/svg%3E");
            color: #C7E3DF;
            padding: clamp(40px, 6vw, 60px) 0 25px;
            font-size: 13px;
        }

        /* Alternating Honeycomb Section Themes (Rich Warm Ivory & Champagne Sand with Harmonious Ambient Mesh) */
        .honeycomb-ivory-section {
            background-color: #FAF6EC;
            background-image:
                radial-gradient(ellipse 55% 60% at 12% 24%, rgba(241, 189, 38, 0.22) 0%, transparent 65%),
                radial-gradient(ellipse 50% 55% at 88% 30%, rgba(11, 111, 104, 0.14) 0%, transparent 65%),
                radial-gradient(ellipse 50% 50% at 50% 88%, rgba(228, 182, 65, 0.14) 0%, transparent 65%),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='98' viewBox='0 0 56 98'%3E%3Cg fill='none' stroke='%230B6F68' stroke-opacity='0.075' stroke-width='1.1'%3E%3Cpath d='M28 0l28 16.3v32.7L28 65.3 0 49V16.3L28 0zm0 98l28-16.3V49L28 32.7 0 49v32.7L28 98z'/%3E%3C/g%3E%3C/svg%3E");
            border-bottom: 1px solid var(--card-border);
        }
        .honeycomb-sand-section {
            background-color: #F3EDE0;
            background-image:
                radial-gradient(ellipse 55% 60% at 86% 24%, rgba(11, 111, 104, 0.18) 0%, transparent 65%),
                radial-gradient(ellipse 55% 55% at 14% 76%, rgba(241, 189, 38, 0.22) 0%, transparent 65%),
                radial-gradient(ellipse 45% 45% at 50% 15%, rgba(199, 227, 223, 0.35) 0%, transparent 60%),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='98' viewBox='0 0 56 98'%3E%3Cg fill='none' stroke='%23B45309' stroke-opacity='0.075' stroke-width='1.1'%3E%3Cpath d='M28 0l28 16.3v32.7L28 65.3 0 49V16.3L28 0zm0 98l28-16.3V49L28 32.7 0 49v32.7L28 98z'/%3E%3C/g%3E%3C/svg%3E");
            border-bottom: 1px solid var(--card-border);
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
            background: rgba(24, 27, 31, 0.78) !important;
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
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
            background-color: #14171a !important;
            background-image:
                radial-gradient(circle at 86% 24%, rgba(228, 182, 65, 0.14) 0%, transparent 40%),
                radial-gradient(circle at 12% 18%, rgba(11, 111, 104, 0.18) 0%, transparent 45%),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='98' viewBox='0 0 56 98'%3E%3Cg fill='none' stroke='%23E4B641' stroke-opacity='0.09' stroke-width='1.15'%3E%3Cpath d='M28 0l28 16.3v32.7L28 65.3 0 49V16.3L28 0zm0 98l28-16.3V49L28 32.7 0 49v32.7L28 98z'/%3E%3C/g%3E%3C/svg%3E") !important;
        }
        body.dark-mode .hero-ring-decor {
            border-color: rgba(228, 182, 65, 0.1) !important;
        }
        body.dark-mode .hero-badge,
        body.dark-mode .section-tag {
            background: rgba(20, 184, 166, 0.15) !important;
            color: #5eead4 !important;
            border-color: rgba(20, 184, 166, 0.3) !important;
        }
        body.dark-mode .honeycomb-ivory-section {
            background-color: #121619 !important;
            background-image:
                radial-gradient(ellipse 55% 60% at 12% 24%, rgba(241, 189, 38, 0.10) 0%, transparent 65%),
                radial-gradient(ellipse 50% 55% at 88% 30%, rgba(20, 184, 166, 0.08) 0%, transparent 65%),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='98' viewBox='0 0 56 98'%3E%3Cg fill='none' stroke='%23E4B641' stroke-opacity='0.055' stroke-width='1'%3E%3Cpath d='M28 0l28 16.3v32.7L28 65.3 0 49V16.3L28 0zm0 98l28-16.3V49L28 32.7 0 49v32.7L28 98z'/%3E%3C/g%3E%3C/svg%3E") !important;
            border-bottom-color: #374151 !important;
        }
        body.dark-mode .honeycomb-sand-section {
            background-color: #161B1E !important;
            background-image:
                radial-gradient(ellipse 55% 60% at 86% 24%, rgba(20, 184, 166, 0.11) 0%, transparent 65%),
                radial-gradient(ellipse 55% 55% at 14% 76%, rgba(228, 182, 65, 0.09) 0%, transparent 65%),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='98' viewBox='0 0 56 98'%3E%3Cg fill='none' stroke='%2314b8a6' stroke-opacity='0.06' stroke-width='1'%3E%3Cpath d='M28 0l28 16.3v32.7L28 65.3 0 49V16.3L28 0zm0 98l28-16.3V49L28 32.7 0 49v32.7L28 98z'/%3E%3C/g%3E%3C/svg%3E") !important;
            border-bottom-color: #374151 !important;
        }
        body.dark-mode .quick-booking-card {
            background: rgba(24, 27, 31, 0.72) !important;
            backdrop-filter: blur(22px) saturate(180%);
            -webkit-backdrop-filter: blur(22px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.14) !important;
            box-shadow: 0 24px 48px -12px rgba(0, 0, 0, 0.48) !important;
            color: #f0f6fc !important;
        }
        body.dark-mode .service-card,
        body.dark-mode .unit-card,
        body.dark-mode .gallery-card,
        body.dark-mode .doctor-card,
        body.dark-mode .article-card,
        body.dark-mode .step-card,
        body.dark-mode .step-item-card,
        body.dark-mode .card,
        body.dark-mode .modal-content {
            background: rgba(24, 27, 31, 0.58) !important;
            backdrop-filter: blur(22px) saturate(190%);
            -webkit-backdrop-filter: blur(22px) saturate(190%);
            border: 1.5px solid rgba(255, 255, 255, 0.14) !important;
            box-shadow: 0 20px 44px -12px rgba(0, 0, 0, 0.5) !important;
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
        body.dark-mode .unit-highlight-chip {
            background: rgba(20, 184, 166, 0.12);
            border-color: rgba(20, 184, 166, 0.25);
            color: #e2e8f0;
        }
        body.dark-mode .gallery-filter-btn {
            background: rgba(31, 35, 40, 0.75);
            border-color: rgba(255, 255, 255, 0.16);
            color: #e2e8f0;
        }
    </style>
    <?= view('public/_theme_assets') ?>
</head>
<body>

<!-- Top Announcement & Hotline -->
<?php if ($isLpPreview || ($lp['lp_topbar_visible'] ?? '1') === '1'): ?>
<div class="top-info-bar" id="lpTopbar" style="<?= ($lp['lp_topbar_visible'] ?? '1') === '1' ? '' : 'display:none;' ?>">
    <div class="container d-flex flex-wrap justify-content-between align-items-center">
        <div class="d-flex align-items-center flex-wrap">
            <span class="badge badge-success mr-2 font-weight-bold" data-lp-text="lp_topbar_badge" style="font-size: 10px; background: #059669; padding: 4px 8px;"><?= esc($lp['lp_topbar_badge']) ?></span>
            <span class="text-truncate"><i class="fas fa-location-dot mr-1"></i> <?= esc(clinic_setting('clinic_address', 'Kelurahan Brang Biji, Sumbawa Besar, NTB')) ?></span>
        </div>
        <div class="d-none d-md-flex align-items-center" style="gap: 15px;">
            <span><i class="fab fa-whatsapp mr-1"></i> Hotline: <a href="https://api.whatsapp.com/send?phone=<?= clinic_setting('clinic_phone', '6281234567890') ?>" target="_blank"><?= esc(clinic_setting('clinic_phone', '(0371) 23456')) ?></a></span>
            <span><i class="fas fa-shield-alt mr-1 text-teal"></i> <span data-lp-text="lp_topbar_satusehat"><?= esc($lp['lp_topbar_satusehat']) ?></span></span>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Glass Navbar Header -->
<nav class="navbar navbar-expand-lg navbar-light navbar-main">
    <div class="container">
        <?php
        $lpLogoUrl    = clinic_logo();
        $lpLogoHeight = max(24, min(90, (int)($lp['lp_logo_height'] ?? 42)));
        $lpLogoShape  = $lp['lp_logo_shape'] ?? 'auto';
        $lpLogoMode   = $lp['lp_logo_mode'] ?? 'logo_and_text';
        $lpLogoRadius = $lpLogoShape === 'circle' ? '9999px' : ($lpLogoShape === 'rounded' ? '10px' : '0');
        ?>
        <a class="navbar-brand" href="<?= base_url() ?>">
            <img src="<?= esc($lpLogoUrl) ?>" alt="Logo" id="lpNavLogoImg" style="<?= $lpLogoUrl ? '' : 'display:none;' ?> height: <?= $lpLogoHeight ?>px; width: auto; max-width: 220px; object-fit: contain; border-radius: <?= $lpLogoRadius ?>; <?= $lpLogoMode === 'logo_only' ? 'margin-right: 0;' : '' ?>">
            <span class="text-teal mr-2" id="lpNavLogoFallback" style="font-size: 24px; <?= $lpLogoUrl ? 'display:none;' : '' ?>"><i class="fas fa-hospital-user"></i></span>
            <span id="lpNavBrandText" style="<?= ($lpLogoUrl && $lpLogoMode === 'logo_only') ? 'display:none;' : '' ?>"><?= esc(clinic_setting('clinic_name', 'GITRIA KLINIK')) ?></span>
        </a>
        
        <button class="navbar-toggler border-0" type="button" data-toggle="collapse" data-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Toggle navigation">
            <i class="fas fa-bars text-dark"></i>
        </button>

        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ml-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="#beranda"><i class="fas fa-house-chimney-medical d-lg-none mr-2 text-teal"></i>Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="#unit-bisnis"><i class="fas fa-sitemap d-lg-none mr-2 text-teal"></i>Unit Bisnis</a></li>
                <li class="nav-item"><a class="nav-link" href="#layanan"><i class="fas fa-stethoscope d-lg-none mr-2 text-teal"></i>Layanan Medis</a></li>
                <li class="nav-item"><a class="nav-link" href="#dokter"><i class="fas fa-user-md d-lg-none mr-2 text-teal"></i>Dokter</a></li>
                <li class="nav-item"><a class="nav-link" href="#galeri"><i class="fas fa-images d-lg-none mr-2 text-teal"></i>Galeri</a></li>
                <li class="nav-item"><a class="nav-link" href="#artikel"><i class="fas fa-newspaper d-lg-none mr-2 text-teal"></i>Artikel</a></li>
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
    <div class="hero-ring-decor" aria-hidden="true"></div>
    <div class="container" style="position: relative; z-index: 2;">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="hero-badge">
                    <i class="fas fa-shield-halved mr-1.5 text-teal"></i> <span data-lp-text="lp_hero_badge"><?= esc($lp['lp_hero_badge']) ?></span>
                </div>
                <h1 class="hero-title">
                    <span data-lp-text="lp_hero_title_line1"><?= esc($lp['lp_hero_title_line1']) ?></span> <br>
                    <span class="text-gradient" data-lp-text="lp_hero_title_highlight"><?= esc($lp['lp_hero_title_highlight']) ?></span>.
                </h1>
                <p class="hero-subtitle" data-lp-text="lp_hero_subtitle"><?= esc($lp['lp_hero_subtitle']) ?></p>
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
                        <div class="h5 font-weight-bold mb-0 text-dark" data-lp-text="lp_hero_stat1_val" style="font-size: clamp(16px, 2.5vw, 20px);"><?= esc($lp['lp_hero_stat1_val']) ?></div>
                        <small class="text-muted" data-lp-text="lp_hero_stat1_label" style="font-size: 11px;"><?= esc($lp['lp_hero_stat1_label']) ?></small>
                    </div>
                    <div class="col-4 hero-stats-col">
                        <div class="h5 font-weight-bold mb-0 text-dark" style="font-size: clamp(16px, 2.5vw, 20px);"><?= count($doctors) ?>+ Dokter</div>
                        <small class="text-muted" data-lp-text="lp_hero_stat2_label" style="font-size: 11px;"><?= esc($lp['lp_hero_stat2_label']) ?></small>
                    </div>
                    <div class="col-4 hero-stats-col">
                        <div class="h5 font-weight-bold mb-0 text-teal" data-lp-text="lp_hero_stat3_val" style="font-size: clamp(15px, 2.3vw, 19px);"><?= esc($lp['lp_hero_stat3_val']) ?></div>
                        <small class="text-muted" data-lp-text="lp_hero_stat3_label" style="font-size: 11px;"><?= esc($lp['lp_hero_stat3_label']) ?></small>
                    </div>
                </div>
            </div>
            
            <!-- Quick Reservation Card + Bee Honeycomb Cluster Decor -->
            <div class="col-lg-5 text-center mt-4 mt-lg-0" style="position: relative;">
                <!-- Ornamen Sarang Lebah Emas (Top Right) -->
                <svg class="hero-honeycomb-cluster" viewBox="0 0 180 180" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <defs>
                        <linearGradient id="honeyGoldGrad" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0%" stop-color="#FDE047"/>
                            <stop offset="55%" stop-color="#F1BD26"/>
                            <stop offset="100%" stop-color="#D97706"/>
                        </linearGradient>
                    </defs>
                    <!-- Center Hex -->
                    <polygon points="90,62 114,76 114,104 90,118 66,104 66,76" fill="url(#honeyGoldGrad)" stroke="#B45309" stroke-width="3.5" stroke-linejoin="round"/>
                    <!-- Top Hex -->
                    <polygon points="90,10 114,24 114,52 90,66 66,52 66,24" fill="url(#honeyGoldGrad)" stroke="#B45309" stroke-width="3.5" stroke-linejoin="round" opacity="0.92"/>
                    <!-- Top Right Hex -->
                    <polygon points="136,36 160,50 160,78 136,92 112,78 112,50" fill="url(#honeyGoldGrad)" stroke="#B45309" stroke-width="3.5" stroke-linejoin="round"/>
                    <!-- Bottom Right Hex -->
                    <polygon points="136,88 160,102 160,130 136,144 112,130 112,102" fill="#0B6F68" stroke="#063F3C" stroke-width="3.5" stroke-linejoin="round" opacity="0.9"/>
                    <!-- Bottom Hex -->
                    <polygon points="90,114 114,128 114,156 90,170 66,156 66,128" fill="url(#honeyGoldGrad)" stroke="#B45309" stroke-width="3.5" stroke-linejoin="round" opacity="0.85"/>
                    <!-- Bottom Left Hex -->
                    <polygon points="44,88 68,102 68,130 44,144 20,130 20,102" fill="url(#honeyGoldGrad)" stroke="#B45309" stroke-width="3.5" stroke-linejoin="round" opacity="0.75"/>
                    <!-- Top Left Hex -->
                    <polygon points="44,36 68,50 68,78 44,92 20,78 20,50" fill="#0B6F68" stroke="#063F3C" stroke-width="3.5" stroke-linejoin="round" opacity="0.82"/>
                </svg>

                <!-- Ornamen Sarang Lebah Teal & Emas (Bottom Left) -->
                <svg class="hero-honeycomb-cluster-bl" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <polygon points="60,14 82,27 82,53 60,66 38,53 38,27" fill="#0B6F68" stroke="#063F3C" stroke-width="3" stroke-linejoin="round" opacity="0.85"/>
                    <polygon points="36,54 58,67 58,93 36,106 14,93 14,67" fill="#F1BD26" stroke="#B45309" stroke-width="3" stroke-linejoin="round" opacity="0.9"/>
                    <polygon points="84,54 106,67 106,93 84,106 62,93 62,67" fill="#E4B641" stroke="#B45309" stroke-width="3" stroke-linejoin="round" opacity="0.75"/>
                </svg>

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

<!-- 1B. Ekosistem 3 Unit Bisnis PT. ARM ERA KORPORAT -->
<?php if ($isLpPreview || ($lp['lp_units_visible'] ?? '1') === '1'): ?>
<section class="py-5 honeycomb-sand-section" id="unit-bisnis" style="<?= ($lp['lp_units_visible'] ?? '1') === '1' ? '' : 'display:none;' ?>">
    <div class="container py-2">
        <div class="text-center mb-4 mb-md-5">
            <span class="section-tag" data-lp-text="lp_units_tag"><?= esc($lp['lp_units_tag']) ?></span>
            <h2 class="section-title" data-lp-text="lp_units_title"><?= esc($lp['lp_units_title']) ?></h2>
            <p class="section-desc" data-lp-text="lp_units_desc"><?= esc($lp['lp_units_desc']) ?></p>
        </div>

        <div class="row" id="lpUnitsGrid">
            <?php
            $unitItems = is_array($lp['lp_units_items'] ?? null) ? $lp['lp_units_items'] : [];
            foreach ($unitItems as $unit):
                if (isset($unit['active']) && !$unit['active']) {
                    continue;
                }
                $accent     = $unit['accent'] ?? '#0B6F68';
                $highlights = array_filter(array_map('trim', explode('|', (string)($unit['highlights'] ?? ''))));
                $ctaLink    = $unit['cta_link'] ?? '#layanan';
                $isExternal = str_starts_with($ctaLink, 'http');
            ?>
            <div class="col-lg-4 col-md-6 col-12 mb-4">
                <div class="unit-card">
                    <div class="unit-top-bar" style="background: <?= esc($accent) ?>;"></div>
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="service-icon-box mb-0" style="background: <?= esc($accent) ?>22; color: <?= esc($accent) ?>;">
                            <i class="<?= esc($unit['icon'] ?? 'fas fa-building') ?>"></i>
                        </div>
                        <span class="badge font-weight-bold px-2 py-1" style="background: <?= esc($accent) ?>18; color: <?= esc($accent) ?>; border: 1px solid <?= esc($accent) ?>35; border-radius: 999px; font-size: 10.5px;">
                            <?= esc($unit['badge'] ?? 'Unit Bisnis') ?>
                        </span>
                    </div>
                    <h4 class="font-weight-bold mb-1" style="font-size: 18px; letter-spacing: -0.02em;"><?= esc($unit['name'] ?? '') ?></h4>
                    <div class="text-xs font-weight-bold mb-2" style="color: <?= esc($accent) ?>;"><?= esc($unit['subtitle'] ?? '') ?></div>
                    <p class="text-muted text-xs mb-3" style="line-height: 1.6;"><?= esc($unit['desc'] ?? '') ?></p>

                    <div class="mb-3 flex-grow-1">
                        <?php foreach ($highlights as $hl): ?>
                            <div class="unit-highlight-chip">
                                <i class="fas fa-check-circle" style="color: <?= esc($accent) ?>;"></i>
                                <span><?= esc($hl) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <a href="<?= esc($ctaLink) ?>" <?= $isExternal ? 'target="_blank" rel="noopener"' : '' ?> class="btn btn-sm font-weight-bold btn-block mt-auto" style="background: <?= esc($accent) ?>; color: #ffffff; border-radius: 999px; padding: 8px 14px;">
                        <?= esc($unit['cta_text'] ?? 'Pelajari Lebih Lanjut') ?> <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 2. Layanan Medis Terpadu -->
<?php if ($isLpPreview || ($lp['lp_layanan_visible'] ?? '1') === '1'): ?>
<section class="py-5 honeycomb-ivory-section" id="layanan" style="<?= ($lp['lp_layanan_visible'] ?? '1') === '1' ? '' : 'display:none;' ?>">
    <div class="container py-2">
        <div class="text-center mb-4 mb-md-5">
            <span class="section-tag" data-lp-text="lp_layanan_tag"><?= esc($lp['lp_layanan_tag']) ?></span>
            <h2 class="section-title" data-lp-text="lp_layanan_title"><?= esc($lp['lp_layanan_title']) ?></h2>
            <p class="section-desc" data-lp-text="lp_layanan_desc"><?= esc($lp['lp_layanan_desc']) ?></p>
        </div>

        <div class="row" id="lpLayananGrid">
            <?php
            $layananItems = is_array($lp['lp_layanan_items'] ?? null) ? $lp['lp_layanan_items'] : [];
            foreach ($layananItems as $srvItem):
                if (isset($srvItem['active']) && !$srvItem['active']) {
                    continue;
                }
                $bgColor   = $srvItem['bg_color'] ?? '#ccfbf1';
                $textColor = $srvItem['text_color'] ?? '#0f766e';
                $iconClass = $srvItem['icon'] ?? 'fas fa-stethoscope';
            ?>
            <div class="col-lg-4 col-md-6 col-12 mb-4">
                <div class="service-card">
                    <div class="service-icon-box" style="background:<?= esc($bgColor) ?>; color:<?= esc($textColor) ?>;">
                        <i class="<?= esc($iconClass) ?>"></i>
                    </div>
                    <h5 class="font-weight-bold mb-2" style="font-size: 16px;"><?= esc($srvItem['title'] ?? '') ?></h5>
                    <p class="text-muted text-xs mb-0"><?= esc($srvItem['desc'] ?? '') ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 3. Jadwal Dokter Spesialis & Umum -->
<?php if ($isLpPreview || ($lp['lp_dokter_visible'] ?? '1') === '1'): ?>
<section class="py-5 honeycomb-sand-section" id="dokter" style="<?= ($lp['lp_dokter_visible'] ?? '1') === '1' ? '' : 'display:none;' ?>">
    <div class="container py-2">
        <div class="text-center mb-4 mb-md-5">
            <span class="section-tag" data-lp-text="lp_dokter_tag"><?= esc($lp['lp_dokter_tag']) ?></span>
            <h2 class="section-title" data-lp-text="lp_dokter_title"><?= esc($lp['lp_dokter_title']) ?></h2>
            <p class="section-desc" data-lp-text="lp_dokter_desc"><?= esc($lp['lp_dokter_desc']) ?></p>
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
<?php endif; ?>

<!-- 4. SECTION ARTIKEL & EDUKASI KESEHATAN -->
<?php if ($isLpPreview || ($lp['lp_artikel_visible'] ?? '1') === '1'): ?>
<section class="py-5 honeycomb-ivory-section" id="artikel" style="<?= ($lp['lp_artikel_visible'] ?? '1') === '1' ? '' : 'display:none;' ?>">
    <div class="container py-2">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
            <div>
                <span class="section-tag" data-lp-text="lp_artikel_tag"><?= esc($lp['lp_artikel_tag']) ?></span>
                <h2 class="section-title mb-1" data-lp-text="lp_artikel_title"><?= esc($lp['lp_artikel_title']) ?></h2>
                <p class="section-desc text-left m-0" data-lp-text="lp_artikel_desc"><?= esc($lp['lp_artikel_desc']) ?></p>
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
<?php endif; ?>

<!-- 4B. Galeri Fasilitas Indoor & Outdoor -->
<?php if ($isLpPreview || ($lp['lp_gallery_visible'] ?? '1') === '1'): ?>
<section class="py-5 honeycomb-sand-section" id="galeri" style="<?= ($lp['lp_gallery_visible'] ?? '1') === '1' ? '' : 'display:none;' ?>">
    <div class="container py-2">
        <div class="text-center mb-4">
            <span class="section-tag" data-lp-text="lp_gallery_tag"><?= esc($lp['lp_gallery_tag']) ?></span>
            <h2 class="section-title" data-lp-text="lp_gallery_title"><?= esc($lp['lp_gallery_title']) ?></h2>
            <p class="section-desc" data-lp-text="lp_gallery_desc"><?= esc($lp['lp_gallery_desc']) ?></p>

            <div class="d-flex justify-content-center flex-wrap mt-3" id="lpGalleryFilterBar" style="gap: 8px;">
                <button type="button" class="gallery-filter-btn active" data-filter="all">Semua Area</button>
                <button type="button" class="gallery-filter-btn" data-filter="indoor"><i class="fas fa-door-open mr-1"></i> Indoor</button>
                <button type="button" class="gallery-filter-btn" data-filter="outdoor"><i class="fas fa-tree-city mr-1"></i> Outdoor</button>
            </div>
        </div>

        <div class="row" id="lpGalleryGrid">
            <?php
            $galleryItems = is_array($lp['lp_gallery_items'] ?? null) ? $lp['lp_gallery_items'] : [];
            foreach ($galleryItems as $g):
                if (isset($g['active']) && !$g['active']) {
                    continue;
                }
                $cat      = ($g['category'] ?? 'indoor') === 'outdoor' ? 'outdoor' : 'indoor';
                $imgUrl   = trim((string)($g['image_url'] ?? ''));
                $fullImg  = $imgUrl !== '' ? (str_starts_with($imgUrl, 'http') ? $imgUrl : base_url($imgUrl)) : '';
            ?>
            <div class="col-lg-4 col-md-6 col-12 mb-4 lp-gallery-col" data-cat="<?= esc($cat) ?>">
                <div class="gallery-card">
                    <div class="gallery-thumb-box" data-title="<?= esc($g['title'] ?? '') ?>" data-caption="<?= esc($g['caption'] ?? '') ?>" data-img="<?= esc($fullImg) ?>" data-cat="<?= esc($cat) ?>">
                        <?php if ($fullImg !== ''): ?>
                            <img src="<?= esc($fullImg) ?>" alt="<?= esc($g['title'] ?? 'Galeri Fasilitas') ?>">
                        <?php else: ?>
                            <div class="gallery-placeholder <?= esc($cat) ?>">
                                <i class="fas <?= $cat === 'outdoor' ? 'fa-building-columns' : 'fa-clinic-medical' ?> fa-2x mb-2" style="opacity: 0.92;"></i>
                                <div class="font-weight-bold" style="font-size: 13px;"><?= esc($g['title'] ?? '') ?></div>
                                <small style="opacity: 0.8; font-size: 11px;">Foto dapat diunggah di Studio Landing Page</small>
                            </div>
                        <?php endif; ?>
                        <span class="gallery-cat-pill">
                            <i class="fas <?= $cat === 'outdoor' ? 'fa-sun' : 'fa-building' ?> mr-1"></i> <?= strtoupper($cat) ?>
                        </span>
                    </div>
                    <div class="p-3">
                        <h6 class="font-weight-bold mb-1" style="font-size: 14.5px;"><?= esc($g['title'] ?? '') ?></h6>
                        <p class="text-muted text-xs mb-0" style="line-height: 1.5;"><?= esc($g['caption'] ?? '') ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 5. Alur Pelayanan Pasien (Deep Emerald Honeycomb + Glassmorphism 4-Step Cards) -->
<?php if ($isLpPreview || ($lp['lp_alur_visible'] ?? '1') === '1'): ?>
<section class="py-5 emerald-glass-section" id="cara-daftar" style="<?= ($lp['lp_alur_visible'] ?? '1') === '1' ? '' : 'display:none;' ?>">
    <div class="emerald-glass-ring" aria-hidden="true"></div>
    <div class="container py-3" style="position: relative; z-index: 2;">
        <div class="text-center mb-4 mb-md-5">
            <span class="section-tag" data-lp-text="lp_alur_tag" style="background: rgba(241, 189, 38, 0.16); color: #F1BD26; border-color: rgba(241, 189, 38, 0.35);"><?= esc($lp['lp_alur_tag']) ?></span>
            <h2 class="section-title text-white" data-lp-text="lp_alur_title"><?= esc($lp['lp_alur_title']) ?></h2>
            <p class="section-desc" data-lp-text="lp_alur_desc" style="color: #C7E3DF;"><?= esc($lp['lp_alur_desc']) ?></p>
        </div>

        <div class="row" id="lpAlurGrid">
            <?php
            $alurItems = is_array($lp['lp_alur_items'] ?? null) ? $lp['lp_alur_items'] : [];
            $alurCount = count($alurItems);
            foreach ($alurItems as $idx => $stepItem):
            ?>
            <div class="col-xl-3 col-md-6 col-12 <?= $idx < $alurCount - 1 ? 'mb-4 mb-xl-0 ' : '' ?>position-relative">
                <div class="emerald-glass-card">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div class="emerald-glass-icon">
                            <i class="<?= esc($stepItem['icon'] ?? 'fas fa-circle-check') ?>"></i>
                        </div>
                        <span class="emerald-glass-num"><?= esc($stepItem['num'] ?? str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT)) ?></span>
                    </div>
                    <h6 class="font-weight-bold text-white mb-2" style="font-size: 16px;"><?= esc($stepItem['title'] ?? '') ?></h6>
                    <p class="mb-0" style="color: rgba(255, 255, 255, 0.78); font-size: 13px; line-height: 1.6;">
                        <?= esc($stepItem['desc'] ?? '') ?>
                    </p>
                </div>
                <?php if ($idx < $alurCount - 1): ?>
                    <span class="emerald-step-arrow" aria-hidden="true"><i class="fas fa-arrow-right"></i></span>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 6. Transparansi Tarif Layanan -->
<?php if ($isLpPreview || ($lp['lp_tarif_visible'] ?? '1') === '1'): ?>
<section class="py-5 honeycomb-sand-section" id="tarif" style="<?= ($lp['lp_tarif_visible'] ?? '1') === '1' ? '' : 'display:none;' ?>">
    <div class="container py-2">
        <div class="text-center mb-4 mb-md-5">
            <span class="section-tag" data-lp-text="lp_tarif_tag"><?= esc($lp['lp_tarif_tag']) ?></span>
            <h2 class="section-title" data-lp-text="lp_tarif_title"><?= esc($lp['lp_tarif_title']) ?></h2>
            <p class="section-desc" data-lp-text="lp_tarif_desc"><?= esc($lp['lp_tarif_desc']) ?></p>
        </div>

        <div class="card shadow-sm" style="border-radius: var(--radius-lg); overflow: hidden; background: rgba(255, 254, 251, 0.56); backdrop-filter: blur(22px) saturate(190%); -webkit-backdrop-filter: blur(22px) saturate(190%); border: 1.5px solid rgba(255, 255, 255, 0.92); box-shadow: 0 18px 40px -12px rgba(6, 63, 60, 0.12), inset 0 1px 1px rgba(255, 255, 255, 0.95);">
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
<?php endif; ?>

<!-- Floating WhatsApp Widget -->
<a href="https://api.whatsapp.com/send?phone=<?= clinic_setting('clinic_phone', '6281234567890') ?>&text=<?= rawurlencode($lp['lp_wa_greeting']) ?>" target="_blank" class="floating-wa-btn" id="lpFloatingWa" title="Chat WhatsApp Admin" aria-label="Chat WhatsApp Admin">
    <i class="fab fa-whatsapp"></i>
</a>

<!-- 7. Footer Elegan Deep Slate -->
<footer class="footer-main" id="lpFooter">
    <div class="container">
        <div class="row pb-4 border-bottom" style="border-color: #334155 !important;">
            <div class="col-lg-5 col-md-6 col-12 mb-4 mb-lg-0">
                <div class="h6 text-white font-weight-bold mb-2"><?= esc(clinic_setting('clinic_name', 'GITRIA KLINIK')) ?></div>
                <p class="text-xs" data-lp-text="lp_footer_desc" style="color: #94a3b8; max-width: 380px;"><?= esc($lp['lp_footer_desc']) ?></p>
                <div class="mt-3">
                    <span class="badge badge-dark border py-2 px-3 text-teal font-weight-bold" style="background:#1e293b; border-color:#334155 !important; color:#2dd4bf !important;">
                        <i class="fas fa-shield-alt mr-1"></i> <span data-lp-text="lp_footer_satusehat"><?= esc($lp['lp_footer_satusehat']) ?></span>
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
            &copy; <span data-lp-text="lp_footer_copyright"><?= esc($lp['lp_footer_copyright']) ?></span> &mdash; <?= esc(clinic_setting('clinic_name', 'Gitria Klinik')) ?>. All rights reserved.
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

<!-- Modal Lightbox Galeri Indoor & Outdoor -->
<div class="modal fade" id="modalGalleryPreview" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header text-white p-3" style="background: linear-gradient(135deg, #063F3C 0%, #0B6F68 100%);">
                <div class="d-flex align-items-center" style="gap: 8px;">
                    <span class="badge badge-warning text-dark font-weight-bold text-xs text-uppercase" id="gal_modal_cat">INDOOR</span>
                    <h6 class="modal-title font-weight-bold text-white mb-0" id="gal_modal_title">Galeri Fasilitas</h6>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0 bg-dark text-center" id="gal_modal_media"></div>
            <div class="modal-footer bg-white justify-content-start py-2 px-3">
                <p class="text-xs text-muted mb-0" id="gal_modal_caption"></p>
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
    });

    // Filter Galeri Indoor & Outdoor + Lightbox Preview
    $(document).on('click', '.gallery-filter-btn', function() {
        $('.gallery-filter-btn').removeClass('active');
        $(this).addClass('active');
        const filter = $(this).data('filter');
        $('.lp-gallery-col').each(function() {
            const cat = $(this).data('cat');
            if (filter === 'all' || cat === filter) {
                $(this).fadeIn(180);
            } else {
                $(this).hide();
            }
        });
    });

    $(document).on('click', '.gallery-thumb-box', function() {
        const title = $(this).attr('data-title') || '';
        const caption = $(this).attr('data-caption') || '';
        const img = $(this).attr('data-img') || '';
        const cat = ($(this).attr('data-cat') || 'indoor').toUpperCase();

        $('#gal_modal_cat').text(cat);
        $('#gal_modal_title').text(title);
        $('#gal_modal_caption').text(caption);
        if (img) {
            $('#gal_modal_media').html('<img src="' + img + '" alt="' + $('<div>').text(title).html() + '" style="max-height: 72vh; max-width: 100%; object-fit: contain;">');
        } else {
            $('#gal_modal_media').html('<div class="p-5 text-white"><i class="fas fa-image fa-3x mb-3 opacity-75"></i><div class="font-weight-bold">' + $('<div>').text(title).html() + '</div><small class="text-light">Foto belum diunggah di Studio Landing Page</small></div>');
        }
        $('#modalGalleryPreview').modal('show');
    });

    // Live Preview Listener (digunakan oleh Studio Pengaturan Landing Page di Backend)
    window.addEventListener('message', function(event) {
        if (event.origin !== window.location.origin || !event.data || typeof event.data !== 'object') {
            return;
        }
        const msg = event.data;

        if (msg.type === 'lp_update' && msg.payload) {
            const p = msg.payload;

            // Update teks langsung
            document.querySelectorAll('[data-lp-text]').forEach(function(el) {
                const key = el.getAttribute('data-lp-text');
                if (Object.prototype.hasOwnProperty.call(p, key)) {
                    el.textContent = p[key] ?? '';
                }
            });

            // Update logo fleksibel (ukuran & bentuk mengikuti gambar)
            const navLogoImg = document.getElementById('lpNavLogoImg');
            const navLogoFb  = document.getElementById('lpNavLogoFallback');
            const navText    = document.getElementById('lpNavBrandText');
            if (navLogoImg && navLogoFb && navText) {
                const logoUrl = p.__clinic_logo_url !== undefined ? p.__clinic_logo_url : navLogoImg.getAttribute('src');
                const hasLogo = String(logoUrl || '').trim() !== '';
                const h = Math.max(24, Math.min(90, parseInt(p.lp_logo_height || '42', 10) || 42));
                const r = p.lp_logo_shape === 'circle' ? '9999px' : (p.lp_logo_shape === 'rounded' ? '10px' : '0');
                const logoOnly = (p.lp_logo_mode === 'logo_only') && hasLogo;

                if (hasLogo) {
                    navLogoImg.src = logoUrl;
                    navLogoImg.style.display = '';
                    navLogoImg.style.height = h + 'px';
                    navLogoImg.style.borderRadius = r;
                    navLogoImg.style.marginRight = logoOnly ? '0' : '10px';
                    navLogoFb.style.display = 'none';
                } else {
                    navLogoImg.style.display = 'none';
                    navLogoFb.style.display = '';
                }
                navText.style.display = logoOnly ? 'none' : '';
            }

            // Toggle visibilitas section
            const sectionMap = {
                lp_topbar_visible: 'lpTopbar',
                lp_units_visible: 'unit-bisnis',
                lp_layanan_visible: 'layanan',
                lp_dokter_visible: 'dokter',
                lp_artikel_visible: 'artikel',
                lp_gallery_visible: 'galeri',
                lp_alur_visible: 'cara-daftar',
                lp_tarif_visible: 'tarif',
            };
            Object.keys(sectionMap).forEach(function(k) {
                const el = document.getElementById(sectionMap[k]);
                if (el && Object.prototype.hasOwnProperty.call(p, k)) {
                    el.style.display = (String(p[k]) === '1') ? '' : 'none';
                }
            });

            // Render ulang grid 3 Unit Bisnis PT. ARM ERA KORPORAT
            const unitsGrid = document.getElementById('lpUnitsGrid');
            if (unitsGrid && Array.isArray(p.lp_units_items)) {
                unitsGrid.innerHTML = p.lp_units_items
                    .filter(function(u) { return u && u.active !== false; })
                    .map(function(u) {
                        const accent = u.accent || '#0B6F68';
                        const col = document.createElement('div');
                        col.className = 'col-lg-4 col-md-6 col-12 mb-4';
                        const card = document.createElement('div');
                        card.className = 'unit-card';

                        const bar = document.createElement('div');
                        bar.className = 'unit-top-bar';
                        bar.style.background = accent;
                        card.appendChild(bar);

                        const head = document.createElement('div');
                        head.className = 'd-flex justify-content-between align-items-start mb-3';
                        const iconBox = document.createElement('div');
                        iconBox.className = 'service-icon-box mb-0';
                        iconBox.style.background = accent + '22';
                        iconBox.style.color = accent;
                        const ico = document.createElement('i');
                        ico.className = u.icon || 'fas fa-building';
                        iconBox.appendChild(ico);

                        const badge = document.createElement('span');
                        badge.className = 'badge font-weight-bold px-2 py-1';
                        badge.style.background = accent + '18';
                        badge.style.color = accent;
                        badge.style.border = '1px solid ' + accent + '35';
                        badge.style.borderRadius = '999px';
                        badge.style.fontSize = '10.5px';
                        badge.textContent = u.badge || 'Unit Bisnis';
                        head.appendChild(iconBox);
                        head.appendChild(badge);
                        card.appendChild(head);

                        const h4 = document.createElement('h4');
                        h4.className = 'font-weight-bold mb-1';
                        h4.style.fontSize = '18px';
                        h4.textContent = u.name || '';
                        card.appendChild(h4);

                        const sub = document.createElement('div');
                        sub.className = 'text-xs font-weight-bold mb-2';
                        sub.style.color = accent;
                        sub.textContent = u.subtitle || '';
                        card.appendChild(sub);

                        const desc = document.createElement('p');
                        desc.className = 'text-muted text-xs mb-3';
                        desc.style.lineHeight = '1.6';
                        desc.textContent = u.desc || '';
                        card.appendChild(desc);

                        const hlWrap = document.createElement('div');
                        hlWrap.className = 'mb-3 flex-grow-1';
                        String(u.highlights || '').split('|').map(s => s.trim()).filter(Boolean).forEach(function(hl) {
                            const chip = document.createElement('div');
                            chip.className = 'unit-highlight-chip';
                            const check = document.createElement('i');
                            check.className = 'fas fa-check-circle';
                            check.style.color = accent;
                            const span = document.createElement('span');
                            span.textContent = hl;
                            chip.appendChild(check);
                            chip.appendChild(span);
                            hlWrap.appendChild(chip);
                        });
                        card.appendChild(hlWrap);

                        const cta = document.createElement('a');
                        cta.href = u.cta_link || '#layanan';
                        cta.className = 'btn btn-sm font-weight-bold btn-block mt-auto';
                        cta.style.background = accent;
                        cta.style.color = '#ffffff';
                        cta.style.borderRadius = '999px';
                        cta.style.padding = '8px 14px';
                        cta.textContent = (u.cta_text || 'Pelajari Lebih Lanjut') + ' ';
                        const arr = document.createElement('i');
                        arr.className = 'fas fa-arrow-right ml-1';
                        cta.appendChild(arr);
                        card.appendChild(cta);

                        col.appendChild(card);
                        return col.outerHTML;
                    }).join('');
            }

            // Render ulang grid Galeri Indoor & Outdoor
            const galleryGrid = document.getElementById('lpGalleryGrid');
            if (galleryGrid && Array.isArray(p.lp_gallery_items)) {
                const baseOrigin = '<?= rtrim(base_url(), '/') ?>/';
                galleryGrid.innerHTML = p.lp_gallery_items
                    .filter(function(g) { return g && g.active !== false; })
                    .map(function(g) {
                        const cat = g.category === 'outdoor' ? 'outdoor' : 'indoor';
                        const rawImg = String(g.image_url || '').trim();
                        const fullImg = rawImg ? (rawImg.startsWith('http') ? rawImg : baseOrigin + rawImg.replace(/^\/+/, '')) : '';

                        const col = document.createElement('div');
                        col.className = 'col-lg-4 col-md-6 col-12 mb-4 lp-gallery-col';
                        col.setAttribute('data-cat', cat);

                        const card = document.createElement('div');
                        card.className = 'gallery-card';

                        const thumb = document.createElement('div');
                        thumb.className = 'gallery-thumb-box';
                        thumb.setAttribute('data-title', g.title || '');
                        thumb.setAttribute('data-caption', g.caption || '');
                        thumb.setAttribute('data-img', fullImg);
                        thumb.setAttribute('data-cat', cat);

                        if (fullImg) {
                            const img = document.createElement('img');
                            img.src = fullImg;
                            img.alt = g.title || 'Galeri Fasilitas';
                            thumb.appendChild(img);
                        } else {
                            const ph = document.createElement('div');
                            ph.className = 'gallery-placeholder ' + cat;
                            const ico = document.createElement('i');
                            ico.className = 'fas ' + (cat === 'outdoor' ? 'fa-building-columns' : 'fa-clinic-medical') + ' fa-2x mb-2';
                            ico.style.opacity = '0.92';
                            const t = document.createElement('div');
                            t.className = 'font-weight-bold';
                            t.style.fontSize = '13px';
                            t.textContent = g.title || '';
                            const s = document.createElement('small');
                            s.style.opacity = '0.8';
                            s.style.fontSize = '11px';
                            s.textContent = 'Foto dapat diunggah di Studio Landing Page';
                            ph.appendChild(ico);
                            ph.appendChild(t);
                            ph.appendChild(s);
                            thumb.appendChild(ph);
                        }

                        const pill = document.createElement('span');
                        pill.className = 'gallery-cat-pill';
                        pill.innerHTML = '<i class="fas ' + (cat === 'outdoor' ? 'fa-sun' : 'fa-building') + ' mr-1"></i> ' + cat.toUpperCase();
                        thumb.appendChild(pill);
                        card.appendChild(thumb);

                        const body = document.createElement('div');
                        body.className = 'p-3';
                        const h6 = document.createElement('h6');
                        h6.className = 'font-weight-bold mb-1';
                        h6.style.fontSize = '14.5px';
                        h6.textContent = g.title || '';
                        const cap = document.createElement('p');
                        cap.className = 'text-muted text-xs mb-0';
                        cap.style.lineHeight = '1.5';
                        cap.textContent = g.caption || '';
                        body.appendChild(h6);
                        body.appendChild(cap);
                        card.appendChild(body);

                        col.appendChild(card);
                        return col.outerHTML;
                    }).join('');
            }

            // Render ulang grid Layanan
            const layananGrid = document.getElementById('lpLayananGrid');
            if (layananGrid && Array.isArray(p.lp_layanan_items)) {
                layananGrid.innerHTML = p.lp_layanan_items
                    .filter(function(item) { return item && item.active !== false; })
                    .map(function(item) {
                        const col = document.createElement('div');
                        col.className = 'col-lg-4 col-md-6 col-12 mb-4';
                        const card = document.createElement('div');
                        card.className = 'service-card';

                        const iconBox = document.createElement('div');
                        iconBox.className = 'service-icon-box';
                        iconBox.style.background = item.bg_color || '#ccfbf1';
                        iconBox.style.color = item.text_color || '#0f766e';
                        const icon = document.createElement('i');
                        icon.className = item.icon || 'fas fa-stethoscope';
                        iconBox.appendChild(icon);

                        const h5 = document.createElement('h5');
                        h5.className = 'font-weight-bold mb-2';
                        h5.style.fontSize = '16px';
                        h5.textContent = item.title || '';

                        const desc = document.createElement('p');
                        desc.className = 'text-muted text-xs mb-0';
                        desc.textContent = item.desc || '';

                        card.appendChild(iconBox);
                        card.appendChild(h5);
                        card.appendChild(desc);
                        col.appendChild(card);
                        return col.outerHTML;
                    }).join('');
            }

            // Render ulang grid Alur 4 Langkah
            const alurGrid = document.getElementById('lpAlurGrid');
            if (alurGrid && Array.isArray(p.lp_alur_items)) {
                const total = p.lp_alur_items.length;
                alurGrid.innerHTML = p.lp_alur_items.map(function(step, idx) {
                    const col = document.createElement('div');
                    col.className = 'col-xl-3 col-md-6 col-12 ' + (idx < total - 1 ? 'mb-4 mb-xl-0 ' : '') + 'position-relative';

                    const card = document.createElement('div');
                    card.className = 'emerald-glass-card';

                    const top = document.createElement('div');
                    top.className = 'd-flex justify-content-between align-items-start mb-4';
                    const iconWrap = document.createElement('div');
                    iconWrap.className = 'emerald-glass-icon';
                    const icon = document.createElement('i');
                    icon.className = step.icon || 'fas fa-circle-check';
                    iconWrap.appendChild(icon);

                    const num = document.createElement('span');
                    num.className = 'emerald-glass-num';
                    num.textContent = step.num || String(idx + 1).padStart(2, '0');
                    top.appendChild(iconWrap);
                    top.appendChild(num);

                    const h6 = document.createElement('h6');
                    h6.className = 'font-weight-bold text-white mb-2';
                    h6.style.fontSize = '16px';
                    h6.textContent = step.title || '';

                    const pEl = document.createElement('p');
                    pEl.className = 'mb-0';
                    pEl.style.color = 'rgba(255, 255, 255, 0.78)';
                    pEl.style.fontSize = '13px';
                    pEl.style.lineHeight = '1.6';
                    pEl.textContent = step.desc || '';

                    card.appendChild(top);
                    card.appendChild(h6);
                    card.appendChild(pEl);
                    col.appendChild(card);

                    if (idx < total - 1) {
                        const arrow = document.createElement('span');
                        arrow.className = 'emerald-step-arrow';
                        arrow.setAttribute('aria-hidden', 'true');
                        arrow.innerHTML = '<i class="fas fa-arrow-right"></i>';
                        col.appendChild(arrow);
                    }

                    return col.outerHTML;
                }).join('');
            }
        }

        if (msg.type === 'lp_scroll' && msg.target) {
            const targetEl = document.querySelector(msg.target);
            if (targetEl) {
                targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        if (msg.type === 'lp_theme' && (msg.theme === 'dark' || msg.theme === 'light')) {
            if (msg.theme === 'dark') {
                document.body.classList.add('dark-mode');
            } else {
                document.body.classList.remove('dark-mode');
            }
        }
    });
</script>

</body>
</html>
