<!DOCTYPE html>
<html lang="km" prefix="og: https://ogp.me/ns#">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#174B91">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="robots" content="index, follow">
    <meta name="description" content="{{ $school_name }} - ប្រព័ន្ធគ្រប់គ្រងសាលារៀន និងបណ្ណាល័យឌីជីថល ជាប់សំរាប់សិស្សានុសិស្ស គ្រូបង្រៀន និងអាណត្តិបណ្តុៈ។">
    <meta name="keywords" content="{{ $school_name }}, Sala Portal, សាលារៀន ជំនាន់ថ្មី, បណ្ណល័យ, ប្រព័ន្ធគ្រប់គ្រងសាលារៀន">
    <meta name="author" content="{{ $school_name }}">

    <title>{{ $school_name }} | Sala Portal</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <!-- Open Graph -->
    <meta property="og:locale" content="km_KH">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $school_name }} | Sala Portal">
    <meta property="og:title" content="{{ $school_name }} - ប្រព័ន្ធគ្រប់គ្រងសាលារៀន និងបណ្ណល័យ">
    <meta property="og:description" content="{{ $school_name }} - ប្រព័ន្ធគ្រប់គ្រងសាលារៀន និងបណ្ណល័យ ជាប់សំរាប់សិស្សានុសិស្ស គ្រូបង្រៀន និងអាណត្តិបណ្តុៈ។">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ asset('images/og-preview-1200.jpg') }}">
    <meta property="og:image:secure_url" content="{{ asset('images/og-preview-1200.jpg') }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $school_name }} - Sala Portal">
    <meta property="fb:app_id" content="966242223397117">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $school_name }} | Sala Portal">
    <meta name="twitter:description" content="{{ $school_name }} - ប្រព័ន្ធគ្រប់គ្រងសាលារៀន និងបណ្ណល័យ">
    <meta name="twitter:image" content="{{ asset('images/og-preview-1200.jpg') }}">

    <!-- Canonical -->
    <link rel="canonical" href="{{ url('/') }}">

    <!-- Google Fonts: Inter + Noto Sans Khmer + Kantumruy Pro -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Kantumruy+Pro:wght@300;400;500;600;700&family=Noto+Sans+Khmer:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        khmer: ["'Kantumruy Pro'", "'Noto Sans Khmer'", 'sans-serif'],
                        sans: ["'Inter'", "'Kantumruy Pro'", "'Noto Sans Khmer'", 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#174B91',
                        },
                        sky: {
                            500: '#60A5FA',
                        },
                        purple: {
                            500: '#A78BFA',
                        },
                        mint: {
                            500: '#5ECDB1',
                        },
                        brand: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            500: '#174B91',
                            600: '#1e40af',
                            700: '#1e3a8a',
                            800: '#174B91',
                            900: '#0f2b5c',
                        },
                        neutral: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#64748B',
                            600: '#475569',
                            700: '#334155',
                            800: '#1e293b',
                            900: '#172B4D',
                        }
                    },
                }
            }
        }
    </script>

    <style>
        :root {
            --color-navy: #174B91;
            --color-sky: #60A5FA;
            --color-purple: #A78BFA;
            --color-mint: #5ECDB1;
            --color-bg: #F8FAFC;
            --color-surface: #FFFFFF;
            --color-text: #172B4D;
            --color-muted: #64748B;
        }

        body {
            font-family: 'Inter', 'Noto Sans Khmer', sans-serif;
            background-color: var(--color-bg);
            color: var(--color-text);
        }

        .khmer-text {
            font-family: 'Noto Sans Khmer', sans-serif;
        }

        .text-navy { color: var(--color-navy); }
        .bg-navy { background-color: var(--color-navy); }
        .border-navy { border-color: var(--color-navy); }
        .text-sky { color: var(--color-sky); }
        .bg-sky { background-color: var(--color-sky); }
        .text-purple { color: var(--color-purple); }
        .bg-purple { background-color: var(--color-purple); }
        .text-mint { color: var(--color-mint); }
        .bg-mint { background-color: var(--color-mint); }
        .bg-surface { background-color: var(--color-surface); }
        .text-brand-900 { color: #172B4D; }
        .bg-brand-50 { background-color: #f8fafc; }

        .btn-primary {
            background: var(--color-navy);
            color: #FFFFFF;
            border-radius: 12px;
            transition: background 0.2s ease, transform 0.1s ease;
        }
        .btn-primary:hover {
            background: #0f2b5c;
        }
        .btn-primary:active {
            transform: scale(0.98);
        }

        .btn-outline {
            background: transparent;
            color: var(--color-navy);
            border: 1px solid var(--color-navy);
            border-radius: 12px;
            transition: all 0.2s ease, transform 0.1s ease;
        }
        .btn-outline:hover {
            background: var(--color-navy);
            color: #FFFFFF;
        }
        .btn-outline:active {
            transform: scale(0.98);
        }

        .card {
            background: var(--color-surface);
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
            transition: box-shadow 0.2s ease, transform 0.2s ease;
        }
        .card:hover {
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.08);
            transform: translateY(-2px);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        .badge-navy { background: #eaf2fb; color: var(--color-navy); }
        .badge-sky { background: #dbeafe; color: #1d4ed8; }
        .badge-purple { background: #ede9fe; color: #7c3aed; }
        .badge-mint { background: #ccfbf1; color: #0f766e; }

        /* Static design: no automatic animations */
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        .glass-navbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid #e2e8f0;
        }

        .nav-link {
            transition: color 0.2s ease, background 0.2s ease;
        }
        /* Floating Academic Symbols Animations - travel across entire Hero background */
        @keyframes travelLR {
            0% { transform: translateX(-140px) translateY(0) rotate(0deg); opacity: 0.14; }
            25% { transform: translateX(100px) translateY(-18px) rotate(2deg); opacity: 0.24; }
            50% { transform: translateX(340px) translateY(8px) rotate(-2deg); opacity: 0.20; }
            75% { transform: translateX(580px) translateY(-10px) rotate(1deg); opacity: 0.26; }
            100% { transform: translateX(820px) translateY(0) rotate(0deg); opacity: 0.14; }
        }
        @keyframes travelRL {
            0% { transform: translateX(900px) translateY(0) rotate(0deg); opacity: 0.12; }
            25% { transform: translateX(660px) translateY(15px) rotate(-1deg); opacity: 0.22; }
            50% { transform: translateX(420px) translateY(-8px) rotate(3deg); opacity: 0.18; }
            75% { transform: translateX(180px) translateY(12px) rotate(-2deg); opacity: 0.28; }
            100% { transform: translateX(-60px) translateY(0) rotate(0deg); opacity: 0.12; }
        }
        @keyframes travelTB {
            0% { transform: translateY(-120px) translateX(0) rotate(0deg); opacity: 0.13; }
            25% { transform: translateY(120px) translateX(-10px) rotate(1deg); opacity: 0.23; }
            50% { transform: translateY(360px) translateX(14px) rotate(-1deg); opacity: 0.19; }
            75% { transform: translateY(600px) translateX(-6px) rotate(2deg); opacity: 0.25; }
            100% { transform: translateY(840px) translateX(0) rotate(0deg); opacity: 0.13; }
        }
        @keyframes travelBT {
            0% { transform: translateY(920px) translateX(0) rotate(0deg); opacity: 0.11; }
            25% { transform: translateY(600px) translateX(12px) rotate(-1deg); opacity: 0.21; }
            50% { transform: translateY(280px) translateX(-16px) rotate(2deg); opacity: 0.17; }
            75% { transform: translateY(60px) translateX(10px) rotate(-1deg); opacity: 0.27; }
            100% { transform: translateY(-260px) translateX(0) rotate(0deg); opacity: 0.11; }
        }
        @keyframes travelDiagTLBR {
            0% { transform: translate(-160px, -140px) rotate(0deg); opacity: 0.12; }
            25% { transform: translate(180px, 100px) rotate(3deg); opacity: 0.24; }
            50% { transform: translate(520px, 340px) rotate(-2deg); opacity: 0.20; }
            75% { transform: translate(860px, 580px) rotate(1deg); opacity: 0.26; }
            100% { transform: translate(1200px, 820px) rotate(0deg); opacity: 0.12; }
        }
        @keyframes travelDiagTRBL {
            0% { transform: translate(1200px, -140px) rotate(0deg); opacity: 0.13; }
            25% { transform: translate(860px, 100px) rotate(-2deg); opacity: 0.23; }
            50% { transform: translate(520px, 340px) rotate(1deg); opacity: 0.19; }
            75% { transform: translate(180px, 580px) rotate(-3deg); opacity: 0.25; }
            100% { transform: translate(-160px, 820px) rotate(0deg); opacity: 0.13; }
        }
        @keyframes driftSlow {
            0%, 100% { transform: translate(0, 0) rotate(0deg); opacity: 0.15; }
            33% { transform: translate(28px, -20px) rotate(1deg); opacity: 0.25; }
            66% { transform: translate(-18px, 22px) rotate(-1deg); opacity: 0.18; }
        }

        /* Respect prefers-reduced-motion */
        @media (prefers-reduced-motion: reduce) {
            #floatingSymbols > div {
                animation: none !important;
                transform: none !important;
                opacity: 0.16 !important;
            }
        }

        /* Tablet: reduce symbol scale moderately */
        @media (max-width: 1024px) and (min-width: 769px) {
            #floatingSymbols > div {
                font-size: 0.9em !important;
                opacity: 0.10 !important;
            }
        }

        /* Mobile: fewer symbols, smaller sizes */
        @media (max-width: 768px) {
            #floatingSymbols > div {
                font-size: 0.75em !important;
                opacity: 0.06 !important;
                animation-duration: 14s !important;
            }
        }

        /* Floating Book Gallery Animations */
        @keyframes floatBook {
            0% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(15px, -12px) rotate(1deg); }
            50% { transform: translate(-10px, 18px) rotate(-1deg); }
            75% { transform: translate(8px, -8px) rotate(0.5deg); }
            100% { transform: translate(0, 0) rotate(0deg); }
        }

        .floating-book {
            perspective: 1000px;
            transform-style: preserve-3d;
        }

        .floating-book .book-cover-3d {
            transform-style: preserve-3d;
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s ease;
            border-radius: 16px;
            overflow: hidden;
            position: relative;
        }

        .floating-book .book-cover-3d::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, transparent 50%, rgba(0,0,0,0.05) 100%);
            border-radius: 16px;
            pointer-events: none;
            z-index: 1;
        }

        .floating-book .book-depth {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(0,0,0,0.15) 0%, transparent 20%, transparent 80%, rgba(0,0,0,0.1) 100%);
            border-radius: 16px;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .floating-book:hover {
            z-index: 100 !important;
        }

        .floating-book:hover .book-cover-3d {
            transform: scale(1.08) rotate(0deg) translateY(-8px) !important;
            box-shadow: 0 32px 64px -12px rgba(23,75,145,0.35), 0 0 0 1px rgba(23,75,145,0.1) !important;
        }

        .floating-book:hover .book-depth {
            opacity: 1;
        }

        .floating-book .book-title-tooltip {
            position: absolute;
            bottom: -36px;
            left: 50%;
            transform: translateX(-50%) translateY(8px);
            background: rgba(23, 43, 92, 0.95);
            color: white;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 500;
            white-space: nowrap;
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            opacity: 0;
            visibility: hidden;
            transition: all 0.25s ease;
            pointer-events: none;
            z-index: 10;
            backdrop-filter: blur(8px);
        }

        .floating-book .book-title-tooltip::before {
            content: '';
            position: absolute;
            top: -5px;
            left: 50%;
            transform: translateX(-50%);
            border: 5px solid transparent;
            border-bottom-color: rgba(23, 43, 92, 0.95);
        }

        .floating-book:hover .book-title-tooltip {
            opacity: 1;
            visibility: visible;
            transform: translateX(-50%) translateY(0);
        }

        .subject-tag {
            display: inline-flex;
            align-items: center;
        }

        /* ============ LIGHT MODE HERO SECTION STYLES ============ */

        /* Floating Mini Books Orbit Animation */
        @keyframes floatOrbit {
            0% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(6px, -8px) rotate(1deg); }
            50% { transform: translate(-4px, 6px) rotate(-1deg); }
            75% { transform: translate(3px, -4px) rotate(0.5deg); }
            100% { transform: translate(0, 0) rotate(0deg); }
        }

        .orbit-book {
            perspective: 600px;
            transform-style: preserve-3d;
        }

        .orbit-book .orbit-book-cover {
            transform-style: preserve-3d;
            transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.5s ease;
            border-radius: 8px;
            overflow: hidden;
            position: relative;
            width: 80px;
            height: 110px;
        }

        .orbit-book .orbit-book-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .orbit-book .orbit-book-cover::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.6) 0%, transparent 50%, rgba(15,23,42,0.08) 100%);
            border-radius: 8px;
            pointer-events: none;
            z-index: 1;
        }

        .orbit-book .orbit-book-glare {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.3) 40%, rgba(255,255,255,0.15) 60%, transparent 100%);
            border-radius: 8px;
            pointer-events: none;
            opacity: 0.8;
        }

        .orbit-book:hover {
            z-index: 100 !important;
        }

        .orbit-book:hover .orbit-book-cover {
            transform: scale(1.2) rotate(0deg) translateY(-8px) !important;
            box-shadow: 0 16px 32px -6px rgba(37,99,235,0.4), 0 0 0 2px rgba(37,99,235,0.2) !important;
        }

        /* Subject Tags - Light Mode */
        .subject-tag {
            display: inline-flex;
            align-items: center;
        }

        /* Responsive: Floating Mini Books (10 books in oval frame - top & bottom arcs) */
        @media (max-width: 1024px) {
            .orbit-book .orbit-book-cover {
                width: 72px;
                height: 98px;
            }
        }

        @media (max-width: 768px) {
            /* Hide inner books on mobile: keep corners (1, 5, 6, 10) + top-center (3) + bottom-center (8) */
            #floatingMiniBooks .orbit-book:nth-child(2),
            #floatingMiniBooks .orbit-book:nth-child(4),
            #floatingMiniBooks .orbit-book:nth-child(7),
            #floatingMiniBooks .orbit-book:nth-child(9) {
                display: none;
            }
            .orbit-book .orbit-book-cover {
                width: 52px;
                height: 72px;
            }
        }

        @media (max-width: 480px) {
            /* On very small screens, keep only 4 corners */
            #floatingMiniBooks .orbit-book:nth-child(3),
            #floatingMiniBooks .orbit-book:nth-child(8) {
                display: none;
            }
            .orbit-book .orbit-book-cover {
                width: 46px;
                height: 64px;
            }
        }

        @media (max-width: 640px) {
            /* Keep the mobile hero compact and free of overlapping decorations */
            #floatingMiniBooks {
                display: none;
            }
        }

        @media (max-width: 360px) {
            .orbit-book .orbit-book-cover {
                width: 40px;
                height: 56px;
            }
        }

        /* Smooth scroll for anchor links */
        html {
            scroll-behavior: smooth;
        }

        #library {
            scroll-margin-top: 90px;
        }

        .nav-link,
        .nav-mobile-link {
            transition: background-color 0.25s ease, color 0.25s ease, box-shadow 0.25s ease;
        }

        .nav-link.is-active {
            background-color: #ffffff;
            color: #0f2d59;
            box-shadow: 0 1px 2px rgba(15, 45, 89, 0.12);
        }

        .nav-mobile-link.is-active {
            background-color: #e2e8f0;
            color: #0f2d59;
        }
    </style>
</head>
<body class="antialiased min-h-screen flex flex-col overflow-x-hidden">

<!-- ============ PUBLIC HEADER ============ -->
    <header class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-slate-200/70">
<div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex items-center justify-between h-16 sm:h-[72px]">
                <!-- Logo + Branding -->
                <div class="flex min-w-0 items-center gap-3 cursor-pointer" onclick="window.location.href='/'">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 bg-[#0f2d59] rounded-xl flex items-center justify-center text-white shadow-md shadow-[#0f2d59]/20 shrink-0">
                        <i class="fa-solid fa-school text-sm sm:text-base"></i>
                    </div>
                    <div class="min-w-0 leading-tight">
                        <div class="text-sm sm:text-base font-bold text-[#0f2d59] khmer-text tracking-tight truncate">{{ $school_name }}</div>
                        <div class="text-[10px] sm:text-xs text-[#1e3a8a] font-semibold uppercase tracking-wider truncate">SALA PORTAL</div>
                    </div>
                </div>

<!-- Desktop Navigation -->
                <nav class="hidden md:flex items-center bg-slate-100/80 p-1 rounded-full border border-slate-200/60">
                    <a href="#home" data-nav-link="home" class="nav-link is-active px-4 py-1.5 rounded-full text-sm font-medium text-slate-600 whitespace-nowrap hover:text-[#0f2d59]">ទំព័រដើម</a>
                    <a href="#library" data-nav-link="library" class="nav-link px-4 py-1.5 rounded-full text-sm font-medium text-slate-600 whitespace-nowrap hover:text-[#0f2d59]">បណ្ណាល័យ</a>
                    @guest
                    <a href="#about" data-nav-link="about" class="nav-link px-4 py-1.5 rounded-full text-sm font-medium text-slate-600 whitespace-nowrap hover:text-[#0f2d59]">គោលបំណង</a>
                    @else
                    <a href="#about" data-nav-link="about" class="nav-link px-4 py-1.5 rounded-full text-sm font-medium text-slate-600 whitespace-nowrap hover:text-[#0f2d59]">គោលបំណង</a>
                    @endguest
                    <a href="#contact" data-nav-link="contact" class="nav-link px-4 py-1.5 rounded-full text-sm font-medium text-slate-600 whitespace-nowrap hover:text-[#0f2d59]">ទំនាក់ទំនង</a>
                </nav>

                <!-- Login Button + Mobile Menu -->
                <div class="flex items-center gap-3">
                    <a href="/login" class="hidden sm:inline-flex items-center gap-2 px-5 py-2.5 bg-[#0f2d59] hover:bg-[#163d75] text-white text-xs sm:text-sm font-bold rounded-full shadow-md shadow-[#0f2d59]/25 whitespace-nowrap transition-colors duration-200 active:scale-95">
                        <i class="fa-solid fa-right-to-bracket text-[11px]"></i>
                        <span>ចូលប្រើប្រព័ន្ធ</span>
                    </a>
                    <button id="mobileMenuToggle" class="md:hidden shrink-0 p-2 text-slate-600 hover:text-[#0f2d59] rounded-lg transition-colors duration-200" aria-label="បើកម៉ិញ្ញាម">
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation Drawer -->
            <div class="md:hidden bg-white border-b border-slate-200 overflow-hidden transition-all max-h-0 duration-300" id="mobileMenu">
                <div class="px-6 py-3 space-y-1 border-b border-slate-200 pb-3">
                    <a href="#home" data-nav-link="home" class="nav-mobile-link is-active block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100 hover:text-[#0f2d59] whitespace-nowrap">ទំព័រដើម</a>
                    <a href="#library" data-nav-link="library" class="nav-mobile-link block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100 hover:text-[#0f2d59] whitespace-nowrap">បណ្ណាល័យ</a>
                    @guest
                    <a href="#about" data-nav-link="about" class="nav-mobile-link block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100 hover:text-[#0f2d59] whitespace-nowrap">គោលបំណង</a>
                    @else
                    <a href="#about" data-nav-link="about" class="nav-mobile-link block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100 hover:text-[#0f2d59] whitespace-nowrap">គោលបំណង</a>
                    @endguest
                    <a href="#contact" data-nav-link="contact" class="nav-mobile-link block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100 hover:text-[#0f2d59] whitespace-nowrap">ទំនាក់ទំនង</a>
                </div>
                <div class="px-6 py-4">
                    <a href="/login" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-[#0f2d59] hover:bg-[#163d75] text-white text-xs sm:text-sm font-bold rounded-full shadow-md shadow-[#0f2d59]/25 whitespace-nowrap transition-colors duration-200 active:scale-95">
                        <i class="fa-solid fa-right-to-bracket text-[12px]"></i>
                        ចូលប្រើប្រព័ន្ធ
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- ============ HERO SECTION: Light Mode UI with Floating Mini Books ============ -->
    <section class="relative overflow-hidden" id="home" aria-label="ស្វែងរកសៀវភៅឌីជីថល" style="scroll-margin-top: 90px;">
        <!-- Light Radial Gradient Background -->
        <div class="absolute inset-0 z-0 pointer-events-none" style="background: radial-gradient(ellipse 70% 50% at 50% 30%, #e0f2fe 0%, #f1f5f9 50%, #ffffff 100%);"></div>
        
        <!-- Subtle pattern overlay -->
        <div class="absolute inset-0 z-0 pointer-events-none opacity-[0.03]" style="background-image: linear-gradient(rgba(15,23,42,0.02) 1px, transparent 1px), linear-gradient(90deg, rgba(15,23,42,0.02) 1px, transparent 1px); background-size: 60px 60px;"></div>

        <!-- Main Content Container -->
        <div class="relative z-10 flex flex-col items-center justify-center px-4 pt-8 pb-8 sm:min-h-[55vh] sm:min-h-[440px] sm:px-6 lg:px-8 sm:py-14">
            
            <!-- Hero Orbit Stage: Single relative container for books + text -->
            <div class="hero-orbit-stage relative z-20 w-full max-w-[1120px] px-0 py-0 sm:min-h-[500px] sm:px-6 sm:py-[60px]">
                
                <!-- Floating Books: 5 in top arc, 5 in bottom arc (positioned relative to .hero-orbit-stage) -->
                <div class="absolute inset-0 pointer-events-none" id="floatingMiniBooks" aria-hidden="true">
                    @php
                        $featuredBooksArray = $featured_books->toArray();
                        $orbitBooks = array_slice($featuredBooksArray, 0, 10);
                        // Top arc (5 books) - using top percentages
                        // Bottom arc (5 books) - using bottom percentages
                        $orbitPositions = [
                            // Top arc - Book 1
                            ['left' => '4%',  'top' => '22%', 'rotate' => '-16deg', 'delay' => '0s',    'duration' => '7s', 'z' => '10'],
                            // Top arc - Book 2
                            ['left' => '20%', 'top' => '6%',  'rotate' => '-9deg',  'delay' => '0.5s',  'duration' => '8s', 'z' => '10'],
                            // Top arc - Book 3
                            ['left' => '47%', 'top' => '2%',  'rotate' => '4deg',   'delay' => '1s',    'duration' => '7.5s', 'z' => '12', 'transform' => 'translateX(-50%)'],
                            // Top arc - Book 4
                            ['right' => '20%', 'top' => '6%',  'rotate' => '9deg',   'delay' => '1.5s',  'duration' => '8s', 'z' => '10'],
                            // Top arc - Book 5
                            ['right' => '4%',  'top' => '22%', 'rotate' => '16deg',  'delay' => '2s',    'duration' => '7s', 'z' => '10'],
                            // Bottom arc - Book 6
                            ['left' => '4%',  'bottom' => '20%', 'rotate' => '14deg',  'delay' => '2.5s', 'duration' => '7.5s', 'z' => '10'],
                            // Bottom arc - Book 7
                            ['left' => '20%', 'bottom' => '6%',  'rotate' => '-8deg',  'delay' => '3s',   'duration' => '8s', 'z' => '10'],
                            // Bottom arc - Book 8
                            ['left' => '47%', 'bottom' => '2%',  'rotate' => '-4deg',  'delay' => '3.5s', 'duration' => '7.5s', 'z' => '12', 'transform' => 'translateX(-50%)'],
                            // Bottom arc - Book 9
                            ['right' => '20%', 'bottom' => '6%',  'rotate' => '8deg',   'delay' => '4s',   'duration' => '8s', 'z' => '10'],
                            // Bottom arc - Book 10
                            ['right' => '4%',  'bottom' => '20%', 'rotate' => '-14deg', 'delay' => '4.5s', 'duration' => '7s', 'z' => '10'],
                        ];
                    @endphp
                    @foreach($orbitBooks as $index => $book)
                        <?php
                            $pos = $orbitPositions[$index] ?? ['left' => '50%', 'top' => '50%', 'rotate' => '0deg', 'delay' => '0s', 'duration' => '7s', 'z' => '10'];
                            $coverUrl = $book['cover_image'] 
                                ? '/api/library/image-proxy?url=' . urlencode($book['cover_image'])
                                : 'https://via.placeholder.com/120x160/f1f5f9/94a3b8?text=No+Cover';
                            $bookLink = '/library?search=' . urlencode($book['title']);
                        ?>
                        <a href="{{ $bookLink }}" 
                           class="orbit-book absolute"
                           style="
                               {{ isset($pos['left']) ? 'left: ' . $pos['left'] . ';' : '' }}
                               {{ isset($pos['right']) ? 'right: ' . $pos['right'] . ';' : '' }}
                               {{ isset($pos['top']) ? 'top: ' . $pos['top'] . ';' : '' }}
                               {{ isset($pos['bottom']) ? 'bottom: ' . $pos['bottom'] . ';' : '' }}
                               z-index: {{ $pos['z'] }};
                               animation: floatOrbit {{ $pos['duration'] }} ease-in-out infinite;
                               animation-delay: {{ $pos['delay'] }};
                               transform-origin: center center;
                               {{ isset($pos['transform']) ? 'transform: ' . $pos['transform'] . ';' : '' }}
                           "
                           title="{{ $book['title'] }}"
                           aria-label="{{ $book['title'] }} by {{ $book['author'] ?? 'Unknown' }}">
                            <div class="orbit-book-cover" style="transform: rotate({{ $pos['rotate'] }});">
                                <img src="{{ $coverUrl }}" 
                                     alt="{{ $book['title'] }}" 
                                     loading="lazy"
                                     class="w-full h-auto rounded-lg border-2 border-white shadow-[0_4px_14px_-2px_rgba(15,23,42,0.15),_0_0_0_1px_rgba(15,23,42,0.05)]"
                                     onerror="this.onerror=null; this.src='https://via.placeholder.com/120x160/f1f5f9/94a3b8?text=No+Cover';">
                                <div class="orbit-book-glare"></div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <!-- CENTER: Text Content (z-30, above books) -->
                <div class="relative z-30 flex flex-col items-center justify-center text-center min-h-0 sm:min-h-[280px]">
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 khmer-text leading-tight mb-4 tracking-tight">
                        Explore. Learn. <span class="bg-gradient-to-r from-[#0f2d59] to-blue-600 bg-clip-text text-transparent">Grow.</span>
                    </h1>
                    <p class="text-sm sm:text-xl text-slate-600 font-medium khmer-text leading-relaxed max-w-xl mx-auto">
                        ស្វែងរកចំណេះដឹងថ្មីៗតាមរយៈសៀវភៅ និងឯកសារសិក្សាឌីជីថល ដោយងាយស្រួល គ្រប់ពេលវេលា និង<span class="text-[#0f2d59] font-semibold">ឥតគិតថ្លៃ</span>។
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ QUICK STATS BAR ============ -->
    <section class="py-12 bg-white border-y border-black/5">
        <div class="max-w-5xl mx-auto px-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="flex flex-col items-center justify-center text-center py-10 px-6 rounded-3xl bg-[#f5f5f7] border border-black/5 transition duration-300 hover:bg-[#ededf0]">
                    <i class="fa-solid fa-book text-[#86868b] text-xl sm:text-2xl mb-4"></i>
                    <div class="text-[#1d1d1f] text-4xl sm:text-5xl font-semibold tracking-tight">{{ $stats['books_formatted'] }}</div>
                    <div class="text-[#6e6e73] text-sm sm:text-base font-medium mt-2">សៀវភៅឌីជីថល</div>
                </div>
                <div class="flex flex-col items-center justify-center text-center py-10 px-6 rounded-3xl bg-[#f5f5f7] border border-black/5 transition duration-300 hover:bg-[#ededf0]">
                    <i class="fa-solid fa-users text-[#86868b] text-xl sm:text-2xl mb-4"></i>
                    <div class="text-[#1d1d1f] text-4xl sm:text-5xl font-semibold tracking-tight">{{ $stats['students_formatted'] }}</div>
                    <div class="text-[#6e6e73] text-sm sm:text-base font-medium mt-2">សិស្សានុសិស្ស</div>
                </div>
                <div class="flex flex-col items-center justify-center text-center py-10 px-6 rounded-3xl bg-[#f5f5f7] border border-black/5 transition duration-300 hover:bg-[#ededf0]">
                    <i class="fa-solid fa-circle-check text-[#0071e3] text-xl sm:text-2xl mb-4"></i>
                    <div class="text-[#1d1d1f] text-4xl sm:text-5xl font-semibold tracking-tight">100%</div>
                    <div class="text-[#6e6e73] text-sm sm:text-base font-medium mt-2">ឥតគិតថ្លៃ</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ FEATURED BOOKS ============ -->
    <section id="library" class="py-16 sm:py-20 bg-slate-50 scroll-mt-24">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 mb-8 sm:mb-12">
                <div>
                    <h2 class="text-3xl sm:text-4xl font-bold text-brand-900 khmer-text mb-3 tracking-tight">សៀវភៅឌីជីថលពេញនិយម</h2>
                    <p class="text-brand-500 text-sm sm:text-base">សៀវភៅ និងឯកសារអប់រំអនឡាញដែលមានអ្នកអានច្រើនបំផុត។</p>
                </div>
@guest
                    <a href="#library" class="inline-flex w-auto self-start items-center gap-2 px-4 py-2 text-sm btn-primary font-bold shadow-sm shadow-navy/25 border border-white/40 whitespace-nowrap">
@else
                    <a href="#library" class="inline-flex w-auto self-start items-center gap-2 px-4 py-2 text-sm btn-primary font-bold shadow-sm shadow-navy/25 border border-white/40 whitespace-nowrap">
@endguest
                    <span>មើលសៀវភៅទាំងអស់</span>
                    <i class="fa-solid fa-arrow-right text-[11px]"></i>
                    </a>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-5 lg:grid-cols-5" id="bookGrid" role="tabpanel">
                @foreach($featured_books as $book)
<div class="book-card card h-full flex flex-col overflow-hidden group" data-subject="{{ $book['grade'] ?: 'និងកីឡា' }}">
                    <img src="{{ $book['cover_image'] }}" alt="{{ $book['title'] }}" class="w-full aspect-[4/5] object-cover bg-gradient-to-br from-slate-100 to-slate-100/80">
                    <div class="p-3 sm:p-6 flex-1 flex flex-col">
                        <span class="text-[10px] sm:text-xs font-medium text-navy uppercase tracking-wider block mb-2">{{ $book['grade'] ?: 'និងកីឡា' }}</span>
                        <h3 class="text-sm sm:text-base font-semibold text-brand-900 line-clamp-2 leading-tight mb-3 break-words group-hover:text-navy transition-colors">{{ $book['title'] }}</h3>
                        <p class="text-xs text-brand-500">{{ $book['author'] ?: 'អ្នកនិពន្ធគ្រូបង្រៀន' }}</p>
                        @auth
                            <a href="{{ $book['link'] }}#book-{{ $book['id'] }}" class="inline-flex mt-auto w-full sm:w-auto items-center justify-center gap-1.5 px-4 py-2 bg-blue-50 text-blue-900 border border-blue-200 rounded-full text-xs font-bold hover:bg-blue-900 hover:text-white hover:border-blue-900 transition-all duration-200 active:scale-[0.98]">
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                អានបានក្នុងបណ្ណល័យ
                            </a>
                        @else
                            <a href="/login?redirect=/library#book-{{ $book['id'] }}" class="inline-flex mt-auto w-full sm:w-auto items-center justify-center gap-1.5 px-4 py-2 bg-blue-50 text-blue-900 border border-blue-200 rounded-full text-xs font-bold hover:bg-blue-900 hover:text-white hover:border-blue-900 transition-all duration-200 active:scale-[0.98]">
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                ចូលដើម្បីអាន
                            </a>
                        @endauth
                    </div>
                </div>
                @endforeach
                @if(empty($featured_books))
                    <div class="col-span-full py-16 text-center card">
                        <i class="fa-solid fa-book-open text-4xl text-brand-200 mb-4"></i>
                        <h3 class="text-lg font-bold text-brand-900 mb-2">មិនមានសៀវភៅនៅឡើយ</h3>
                        <p class="text-brand-500 text-sm">កំពុងបន្ថែមសៀវភៅថ្មីចូលបណ្ណល័យ។</p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    @include('partials.platform-features')

<!-- ============ PURPOSE SECTION ============ -->
    <section id="about" class="py-10 px-4 sm:py-24 sm:px-0 bg-surface scroll-mt-24">
        <div class="max-w-7xl mx-auto px-0 sm:px-6">
            <div class="max-w-3xl mx-auto text-center">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-navy/10 border border-navy/20 text-navy text-[10px] sm:text-xs font-semibold mb-6 sm:mb-10 mx-auto">
                    <i class="fa-solid fa-copyright text-[10px]"></i>
                    គោលបំណង និងការគោរពសិទ្ធិ
                </div>
                <h2 class="text-4xl sm:text-5xl font-bold text-brand-900 khmer-text leading-tight mb-4 sm:mb-6 tracking-tight">ការគោរពសិទ្ធិអ្នកនិពន្ធ និងម្ចាស់ស្នាដៃ</h2>

                <div class="space-y-4 text-left sm:text-center">
                    <p class="text-sm sm:text-base leading-relaxed">
                        Sala Portal ត្រូវបានបង្កើតឡើងក្នុងគោលបំណងចែករំលែកចំណេះដឹង និងធនធានអប់រំដល់សិស្សានុសិស្ស លោកគ្រូ អ្នកគ្រូ និងអ្នកសិក្សាទូទៅ ដោយផ្តល់ភាពងាយស្រួលក្នុងការស្វែងរក និងប្រើប្រាស់សៀវភៅ ឯកសារសិក្សា និងធនធានអប់រំផ្សេងៗ។ យើងមានបំណងបង្កើតឱ្យមានវេទិកាសិក្សាឌីជីថលមួយដែលអ្នកគ្រប់គ្នាអាចទទួលបានចំណេះដឹងដោយសេរី និងឥតគិតថ្លៃ។
                    </p>
                    <p class="text-sm sm:text-base leading-relaxed font-semibold">
                        Sala Portal មិនគិតថ្លៃសេវាប្រើប្រាស់ពីអ្នកប្រើប្រាស់ឡើយ។ យើងជឿជាក់ថា ចំណេះដឹងគួរតែអាចចែករំលែក និងទទួលបានដោយមិនមានឧបសគ្គផ្នែកហិរញ្ញវត្ថុ ដើម្បីរួមចំណែកលើកកម្ពស់វិស័យអប់រំ និងបង្កើតឱកាសសិក្សាកាន់តែទូលំទូលាយសម្រាប់មនុស្សគ្រប់រូប។
                    </p>
                    <h3 class="text-xl sm:text-2xl font-bold text-brand-900 khmer-text">ការគោរពសិទ្ធិអ្នកនិពន្ធ និងម្ចាស់ស្នាដៃ</h3>
                    <p class="text-sm sm:text-base leading-relaxed">
                        យើងខ្ញុំមានការគោរព និងផ្តល់តម្លៃខ្ពស់ចំពោះសិទ្ធិអ្នកនិពន្ធ អ្នកបោះពុម្ពផ្សាយ និងម្ចាស់ស្នាដៃទាំងអស់។ ការចែករំលែកសៀវភៅ និងឯកសារអប់រំនៅលើវេទិកានេះ មានគោលបំណងបម្រើដល់ការសិក្សា និងការស្រាវជ្រាវ ដោយមិនមានគោលបំណងធ្វើអាជីវកម្ម ឬរកប្រាក់ចំណេញពីស្នាដៃរបស់អ្នកដទៃឡើយ។
                    </p>
                    <p class="text-sm sm:text-base leading-relaxed">
                        ប្រសិនបើលោកគ្រូ អ្នកគ្រូ អ្នកនិពន្ធ អ្នកបោះពុម្ពផ្សាយ ឬម្ចាស់សិទ្ធិលើសៀវភៅណាមួយ មិនពេញចិត្តចំពោះការដាក់បង្ហាញ ឬការភ្ជាប់ទៅកាន់ឯកសាររបស់ខ្លួននៅលើ Sala Portal សូមទាក់ទងមកកាន់ក្រុមការងារយើងខ្ញុំ ដើម្បីស្នើសុំការកែតម្រូវ ឬដកចេញ។
                    </p>
                    <p class="text-sm sm:text-base leading-relaxed">
                        យើងខ្ញុំនឹងពិនិត្យ និងចាត់វិធានការដោះស្រាយឱ្យបានឆាប់រហ័ស និងដោយការគោរពចំពោះសិទ្ធិរបស់ម្ចាស់ស្នាដៃ។
                    </p>
                    <p class="text-sm sm:text-base leading-relaxed font-semibold text-brand-700">
                        ចំណេះដឹងសម្រាប់គ្រប់គ្នា ចែករំលែកដោយសេរី និងឥតគិតថ្លៃ។
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ FOOTER ============ -->
    <footer class="bg-slate-100 border-t border-slate-200 py-8 px-4 sm:py-16 sm:px-0">
        <div class="max-w-7xl mx-auto px-0 sm:px-6">
            <div class="flex flex-col space-y-6 md:grid md:grid-cols-3 md:gap-10 md:space-y-0 mb-12 sm:mb-16">
                <div class="col-span-1 md:col-span-1">
                    <div class="flex items-center gap-2 mb-5">
                        <div class="w-8 h-8 bg-navy rounded-xl flex items-center justify-center text-white">
                            <i class="fa-solid fa-school text-xs sm:text-sm"></i>
                        </div>
                        <div class="text-base sm:text-lg font-bold text-brand-900 khmer-text whitespace-nowrap">{{ $school_name }}</div>
                    </div>
                    <p class="text-sm text-brand-500 leading-relaxed max-w-sm">
                        ប្រព័ន្ធគ្រប់គ្រងសាលារៀន និងបណ្ណាល័យ សម្រាប់សិស្សានុសិស្ស លោកគ្រូ អ្នកគ្រូ និងការសិក្សាស្រាវជ្រាវនៅសាលារៀន ជំនាន់ថ្មី។
                    </p>
                </div>
                <div class="col-span-1 md:col-span-1">
                    <h4 class="text-[10px] sm:text-xs font-bold text-brand-700 uppercase tracking-wider mb-6 whitespace-nowrap">មេនុយប្រើប្រាស់</h4>
                    <ul class="space-y-3">
                        <li><a href="#home" class="text-sm text-brand-500 hover:text-navy transition-colors whitespace-nowrap">ទំព័រដើម</a></li>
                        <li><a href="#library" class="text-sm text-brand-500 hover:text-navy transition-colors whitespace-nowrap">បណ្ណាល័យ</a></li>
                        <li><a href="#about" class="text-sm text-brand-500 hover:text-navy transition-colors whitespace-nowrap">គោលបំណង</a></li>
                        <li><a href="/login" class="text-sm text-brand-500 hover:text-navy transition-colors whitespace-nowrap">ចូលប្រើប្រព័ន្ធ</a></li>
                    </ul>
                </div>
                <!-- Right: Contact section + Social icons (left-aligned) -->
                <div id="contact" class="col-span-1 md:col-span-1 flex flex-col gap-6">
                    <div class="space-y-3 w-full">
                        <h4 class="text-[10px] sm:text-xs font-bold text-brand-700 uppercase tracking-wider mb-6 whitespace-nowrap">ទំនាក់ទំនង</h4>
                        <div class="flex items-start gap-3 min-w-0 text-sm text-brand-500/60">
                            <span class="break-words">មិនទាន់ដាក់បង្ហាញ</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- ============ JAVASCRIPT ============ -->
    <script>
        // Header search handler
        function handleHeaderSearch() {
            const input = document.getElementById('headerSearch');
            const query = input.value.trim();
            if (!query) return;
            window.location.href = '/library?search=' + encodeURIComponent(query);
        }

        // Mobile menu toggle
        document.getElementById('mobileMenuToggle')?.addEventListener('click', function() {
            const menu = document.getElementById('mobileMenu');
            const currentHeight = menu.style.maxHeight;
            if (currentHeight && currentHeight !== '0px') {
                menu.style.maxHeight = '0';
            } else {
                menu.style.maxHeight = menu.scrollHeight + 'px';
            }
        });

        // Active navigation pill tracking
        (function () {
            const navLinks = Array.from(document.querySelectorAll('[data-nav-link]'));
            if (!navLinks.length) return;

            const sections = navLinks
                .map((link) => document.getElementById(link.dataset.navLink))
                .filter(Boolean);

            function setActiveSection(id) {
                navLinks.forEach((link) => {
                    link.classList.toggle('is-active', link.dataset.navLink === id);
                });
            }

            navLinks.forEach((link) => {
                link.addEventListener('click', () => setActiveSection(link.dataset.navLink));
            });

            function updateActiveSection() {
                const offset = window.innerHeight * 0.35;
                let active = sections[0];
                let activeTop = -Infinity;

                sections.forEach((section) => {
                    const top = section.getBoundingClientRect().top;
                    if (top <= offset && top > activeTop) {
                        active = section;
                        activeTop = top;
                    }
                });

                setActiveSection(active.id);
            }

            let ticking = false;
            function onScroll() {
                if (!ticking) {
                    ticking = true;
                    requestAnimationFrame(() => {
                        updateActiveSection();
                        ticking = false;
                    });
                }
            }

            window.addEventListener('scroll', onScroll, { passive: true });
            window.addEventListener('resize', updateActiveSection);
            window.addEventListener('load', updateActiveSection);
            requestAnimationFrame(updateActiveSection);

            function activateFromHash() {
                const id = decodeURIComponent((window.location.hash || '').replace('#', ''));
                if (id && document.getElementById(id)) setActiveSection(id);
            }

            window.addEventListener('hashchange', activateFromHash);
        })();
    </script>
</body>
</html>