<!DOCTYPE html>
<html lang="km" data-theme="dark">
<head>
@php
        $errors = $errors ?? null;
        $sysSettings = \App\Models\SystemSetting::allSettings();
        $schoolName = $sysSettings['school_name'] ?? 'សាលារៀន ជំនាន់ថ្មី';
        $logoPath = $sysSettings['school_logo'] ?? '';
        $logoUrl = $logoPath ? (str_starts_with($logoPath, 'http') || str_starts_with($logoPath, 'data:') ? $logoPath : asset('storage/' . ltrim($logoPath, '/'))) : asset('images/logo.png');
        $classError = $errors ? $errors->first('class_id') : null;
        $schoolError = $errors ? (session('error') ?: ($errors->has('class_id') ? $errors->except('class_id')->first() : $errors->first())) : session('error');
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#111827">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <script>
        (function () {
            try {
                var stored = null;
                try { stored = localStorage.getItem('gsc-theme'); } catch (e) {}
                document.documentElement.setAttribute('data-theme', stored === 'light' ? 'light' : 'dark');
            } catch (e) {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>

    <title>ជ្រើសរើសថ្នាក់ | {{ $schoolName ?? 'Sala Portal' }}</title>
    <link rel="icon" type="image/png" href="{{ $logoUrl ?? asset('images/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="/fonts/kantumruy/kantumruy.css">

    <style>
        :root {
            --bg: #111827;
            --surface: #1E293B;
            --input: #1E293B;
            --border: #334155;
            --border-strong: #475569;
            --primary: #3B82F6;
            --primary-hover: #2563EB;
            --text: #F8FAFC;
            --muted: #94A3B8;
            --ring: rgba(59, 130, 246, 0.35);
            --success: #34D399;
            --success-bg: rgba(52, 211, 153, 0.12);
            --danger: #F87171;
            --danger-bg: rgba(248, 113, 113, 0.12);
            --danger-border: rgba(248, 113, 113, 0.40);
            --shadow: 0 1px 2px rgba(2, 6, 23, 0.55), 0 14px 34px -14px rgba(2, 6, 23, 0.70);
            --shadow-pop: 0 8px 24px -8px rgba(2, 6, 23, 0.75), 0 2px 6px rgba(2, 6, 23, 0.50);
            --scroll-thumb: #334155;
            --radius: 12px;
        }
        [data-theme="light"] {
            --bg: #F8FAFC;
            --surface: #FFFFFF;
            --input: #FFFFFF;
            --border: #E2E8F0;
            --border-strong: #CBD5E1;
            --primary: #2563EB;
            --primary-hover: #1D4ED8;
            --text: #0F172A;
            --muted: #64748B;
            --ring: rgba(37, 99, 235, 0.28);
            --success: #059669;
            --success-bg: #ECFDF5;
            --danger: #DC2626;
            --danger-bg: #FEF2F2;
            --danger-border: #FCA5A5;
            --shadow: 0 1px 2px rgba(15, 23, 42, 0.06), 0 12px 32px -14px rgba(15, 23, 42, 0.18);
            --shadow-pop: 0 10px 28px -12px rgba(15, 23, 42, 0.28), 0 2px 6px rgba(15, 23, 42, 0.06);
            --scroll-thumb: #CBD5E1;
        }

        * { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; scroll-behavior: smooth; }
        body {
            margin: 0;
            font-family: 'Noto Sans Khmer', 'Kantumruy Pro', system-ui, -apple-system, 'Segoe UI', sans-serif;
            background-color: var(--bg);
            color: var(--text);
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
            padding-top: env(safe-area-inset-top);
        }
        input, button, select, textarea { font-family: inherit; color: inherit; }
        ::selection { background: var(--primary); color: #fff; }

        /* decorative background glows */
        .bg-glows { position: fixed; inset: 0; z-index: 0; overflow: hidden; pointer-events: none; }
        .bg-glows::before, .bg-glows::after {
            content: ""; position: absolute; border-radius: 50%; filter: blur(60px);
        }
        .bg-glows::before { width: 22rem; height: 22rem; top: -8rem; left: -6rem; background: rgba(59, 130, 246, 0.16); }
        .bg-glows::after { width: 20rem; height: 20rem; bottom: -10rem; right: -8rem; background: rgba(148, 163, 184, 0.12); }
        [data-theme="light"] .bg-glows::before { background: rgba(59, 130, 246, 0.12); }
        [data-theme="light"] .bg-glows::after { background: rgba(148, 163, 184, 0.16); }

        .shell {
            position: relative;
            z-index: 10;
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }
        @media (min-width: 640px) { .shell { padding: 3rem 1.5rem; } }

        .card {
            width: 100%;
            max-width: 460px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: visible;
        }

        /* ---------- header ---------- */
        .brand { display: flex; align-items: center; justify-content: center; gap: 0.625rem; margin-bottom: 1.25rem; }
        .brand img { height: 2.25rem; width: 2.25rem; object-fit: contain; }
        .brand-fallback {
            display: none; height: 2.25rem; width: 2.25rem; align-items: center; justify-content: center;
            border-radius: var(--radius); background: rgba(59, 130, 246, 0.12); color: var(--primary);
        }
        .brand-name { font-size: 0.875rem; font-weight: 600; letter-spacing: -0.01em; color: var(--text); }

        .alert {
            display: flex; align-items: flex-start; gap: 0.75rem;
            margin-bottom: 1rem; padding: 0.875rem 1rem;
            border-radius: var(--radius);
            border: 1px solid var(--danger-border);
            background: var(--danger-bg);
            color: var(--danger);
            font-size: 0.75rem; font-weight: 500; line-height: 1.5;
        }
        .alert svg { flex-shrink: 0; margin-top: 1px; }

        .card-header {
            padding: 1.5rem 1.5rem 0.5rem;
            text-align: center;
            border-bottom: 1px solid var(--border);
        }
        .pill {
            display: inline-flex; align-items: center; gap: 0.375rem;
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            border: 1px solid rgba(59, 130, 246, 0.30);
            background: rgba(59, 130, 246, 0.12);
            color: var(--primary);
            font-size: 0.6875rem; font-weight: 600; letter-spacing: 0.02em;
        }
        [data-theme="light"] .pill { border-color: rgba(37, 99, 235, 0.25); background: rgba(37, 99, 235, 0.08); }
        .card-title {
            margin: 0.75rem 0 0.5rem;
            font-size: 1.25rem; font-weight: 700; line-height: 1.3; letter-spacing: -0.01em;
            color: var(--text);
        }
        @media (min-width: 640px) { .card-title { font-size: 1.5rem; } }
        .card-desc {
            margin: 0 auto;
            max-width: 36ch;
            font-size: 0.8125rem; line-height: 1.65; color: var(--muted);
        }

        /* ---------- account ---------- */
        .account {
            display: flex; align-items: center; gap: 0.875rem;
            margin: 1.25rem 1.5rem 0;
            padding: 0.875rem;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            background: var(--input);
        }
        .avatar {
            height: 3rem; width: 3rem; flex-shrink: 0;
            border-radius: 50%; object-fit: cover;
            border: 2px solid var(--surface);
            box-shadow: 0 0 0 1px var(--border);
        }
        .avatar-fallback {
            display: none; height: 3rem; width: 3rem; flex-shrink: 0;
            border-radius: 50%; align-items: center; justify-content: center;
            background: rgba(148, 163, 184, 0.18); color: var(--muted);
        }
        .account-body { min-width: 0; flex: 1; }
        .account-name { margin: 0; font-size: 0.875rem; font-weight: 600; line-height: 1.35; color: var(--text); }
        .account-email { margin: 0.125rem 0 0; font-size: 0.75rem; color: var(--muted); }
        .account-meta { display: flex; align-items: center; gap: 0.375rem; margin-top: 0.375rem; font-size: 0.6875rem; font-weight: 500; color: var(--muted); }
        .google-mark { width: 14px; height: 14px; flex-shrink: 0; }

        /* ---------- form ---------- */
        .form { padding: 1.25rem 1.5rem 1.5rem; display: flex; flex-direction: column; gap: 1.25rem; }

        .field { display: flex; flex-direction: column; gap: 0.5rem; }
        .label-row { display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; }
        .label {
            display: flex; align-items: center; gap: 0.25rem;
            font-size: 0.875rem; font-weight: 600; color: var(--text);
        }
        .req { color: var(--danger); }
        .count-badge {
            display: inline-flex; align-items: center;
            padding: 0.125rem 0.625rem;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: transparent;
            color: var(--muted);
            font-size: 0.6875rem; font-weight: 600; white-space: nowrap;
        }

        /* ---------- combobox ---------- */
        .combo { position: relative; }
        .combo-trigger {
            width: 100%;
            display: flex; align-items: center; gap: 0.625rem;
            min-height: 3rem; /* consistent input height */
            padding: 0 2.75rem 0 0.875rem;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            background: var(--input);
            color: var(--text);
            font-size: 0.875rem; font-weight: 500; text-align: left;
            cursor: pointer;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        }
        .combo-trigger:hover { border-color: var(--border-strong); }
        .combo-trigger:focus-visible {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--ring);
        }
        .combo-placeholder { color: var(--muted); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .combo-value { display: flex; align-items: center; gap: 0.5rem; min-width: 0; }
        .combo-value[hidden] { display: none; }
        .combo-code {
            flex-shrink: 0;
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 2.25rem; padding: 0.125rem 0.5rem;
            border-radius: 0.5rem;
            background: rgba(59, 130, 246, 0.16);
            color: var(--primary);
            font-size: 0.75rem; font-weight: 700; letter-spacing: 0.01em;
        }
        [data-theme="light"] .combo-code { background: rgba(37, 99, 235, 0.10); }
        .combo-value-meta { min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; color: var(--text); }
        .combo-chevron {
            position: absolute; right: 0.875rem; top: 50%;
            transform: translateY(-50%);
            width: 1.125rem; height: 1.125rem;
            color: var(--muted);
            pointer-events: none;
            transition: transform 0.18s ease, color 0.15s ease;
        }
        .combo-trigger:hover .combo-chevron { color: var(--text); }
        .combo-open .combo-chevron { transform: translateY(-50%) rotate(180deg); color: var(--primary); }

        .combo-panel {
            position: absolute; left: 0; right: 0; top: calc(100% + 6px);
            z-index: 40;
            display: flex; flex-direction: column;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            background: var(--surface);
            box-shadow: var(--shadow-pop);
            overflow: hidden;
        }
        .combo-panel[hidden] { display: none; }

        .combo-search {
            display: flex; align-items: center; gap: 0.5rem;
            padding: 0.5rem 0.75rem;
            border-bottom: 1px solid var(--border);
        }
        .combo-search svg { flex-shrink: 0; width: 1rem; height: 1rem; color: var(--muted); }
        .combo-search input {
            flex: 1; min-width: 0;
            border: 0; background: transparent; outline: none;
            color: var(--text);
            font-size: 0.875rem;
            padding: 0.25rem 0;
        }
        .combo-search input::placeholder { color: var(--muted); }

        .combo-options {
            max-height: 280px;      /* requirement: 280px */
            overflow-y: auto;
            overscroll-behavior: contain;
            scroll-behavior: smooth;
            padding: 0.375rem;
            scrollbar-width: thin;
            scrollbar-color: var(--scroll-thumb) transparent;
        }
        .combo-options::-webkit-scrollbar { width: 8px; }
        .combo-options::-webkit-scrollbar-track { background: transparent; }
        .combo-options::-webkit-scrollbar-thumb {
            background: var(--scroll-thumb); border-radius: 999px;
            border: 2px solid var(--surface);
        }

        .combo-group { }
        .combo-group[hidden] { display: none; }
        .combo-group-label {
            padding: 0.5rem 0.5rem 0.25rem;
            font-size: 0.6875rem; font-weight: 700; letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--muted);
        }
        .combo-option {
            width: 100%;
            display: flex; align-items: center; gap: 0.625rem;
            padding: 0.5rem 0.625rem;
            border: 0; border-radius: 0.5rem;
            background: transparent;
            color: var(--text);
            text-align: left;
            cursor: pointer;
            transition: background-color 0.12s ease;
        }
        .combo-option:hover { background: rgba(148, 163, 184, 0.12); }
        .combo-option.is-active { background: rgba(59, 130, 246, 0.18); }
        .combo-option.is-selected { background: rgba(59, 130, 246, 0.14); box-shadow: inset 0 0 0 1px rgba(59, 130, 246, 0.35); }
        .combo-option[hidden] { display: none; }
        .combo-option-code {
            flex-shrink: 0;
            min-width: 2.25rem; text-align: center;
            padding: 0.125rem 0.375rem;
            border-radius: 0.375rem;
            background: var(--border);
            color: var(--text);
            font-size: 0.75rem; font-weight: 700;
        }
        .combo-option.is-selected .combo-option-code {
            background: rgba(59, 130, 246, 0.25);
            color: var(--primary);
        }
        .combo-option-text { display: flex; flex-direction: column; gap: 0.0625rem; min-width: 0; }
        .combo-option-title { font-size: 0.8125rem; font-weight: 500; color: var(--text); }
        .combo-option-sub { font-size: 0.6875rem; color: var(--muted); }
        .combo-check { margin-left: auto; flex-shrink: 0; width: 1rem; height: 1rem; color: var(--primary); opacity: 0; }
        .combo-option.is-selected .combo-check { opacity: 1; }

        .combo-empty {
            padding: 1.25rem 1rem;
            text-align: center;
            font-size: 0.8125rem;
            color: var(--muted);
        }
        .combo-empty[hidden] { display: none; }

        .feedback { min-height: 1.25rem; font-size: 0.75rem; font-weight: 500; }
        .feedback > div { display: none; }
        .feedback.is-summary > div#class-summary,
        .feedback.is-error > div#class-error { display: flex; }
        .feedback.is-summary > div#class-summary { align-items: flex-start; gap: 0.375rem; color: var(--success); }
        .feedback.is-error > div#class-error { align-items: flex-start; gap: 0.375rem; color: var(--danger); }
        .feedback svg { flex-shrink: 0; margin-top: 1px; }

        /* ---------- submit ---------- */
        .submit {
            width: 100%;
            display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
            min-height: 3rem;
            padding: 0 1rem;
            border: 0; border-radius: var(--radius);
            background: var(--primary);
            color: #fff;
            font-size: 0.875rem; font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease, transform 0.1s ease, box-shadow 0.15s ease;
        }
        .submit:hover:not(:disabled) { background: var(--primary-hover); }
        .submit:focus-visible { outline: none; box-shadow: 0 0 0 4px var(--ring); }
        .submit:active:not(:disabled) { transform: translateY(1px); }
        .submit:disabled { opacity: 0.65; cursor: not-allowed; }
        .submit svg { width: 1rem; height: 1rem; }

        .loading {
            display: none;
            align-items: center; justify-content: center; gap: 0.5rem;
            padding: 0.75rem 1rem;
            border: 1px solid rgba(59, 130, 246, 0.30);
            border-radius: var(--radius);
            background: rgba(59, 130, 246, 0.10);
            color: var(--primary);
            font-size: 0.8125rem; font-weight: 600;
        }
        .loading.is-active { display: flex; }
        .loading svg { width: 1rem; height: 1rem; animation: spin 0.9s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        .back-link {
            display: inline-flex; align-items: center; gap: 0.375rem;
            font-size: 0.75rem; font-weight: 600;
            color: var(--muted);
            text-decoration: none;
            transition: color 0.15s ease;
        }
        .back-link:hover { color: var(--primary); }
        .back-link svg { width: 0.875rem; height: 0.875rem; }

        .footer {
            margin-top: 1.5rem;
            text-align: center;
            font-size: 0.6875rem;
            color: var(--muted);
        }
        .footer strong { color: var(--text); font-weight: 600; }

        :focus-visible { outline: 2px solid var(--primary); outline-offset: 2px; }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            * { animation-duration: 0.001ms !important; transition-duration: 0.001ms !important; }
            .combo-options { scroll-behavior: auto; }
        }
    </style>
</head>
<body>
    <div class="bg-glows" aria-hidden="true"></div>

    <main class="shell">
        <div class="brand">
            <img
                src="{{ $logoUrl }}"
                alt="{{ $schoolName }}"
                onerror="this.onerror=null;this.style.display='none';document.getElementById('brand-fallback').style.display='flex';"
            >
            <div id="brand-fallback" class="brand-fallback" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M12 3 1 9l11 6 9-4.91V17h2V9L12 3ZM5 11.09V17h14v-5.91L12 15l-7-3.91Z"/></svg>
            </div>
            <span class="brand-name">{{ $schoolName }}</span>
        </div>

        <div class="card">

            <div class="card-header">
                <div class="pill">
                    <svg class="google-mark" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.51h6.47a5.53 5.53 0 0 1-2.4 3.63v3.02h3.84c2.26-2.09 3.56-5.17 3.56-8.89z"/><path fill="#34A853" d="M12 24c3.24 0 5.96-1.08 7.94-2.89l-3.84-3.02c-1.08.72-2.45 1.15-4.1 1.15-3.15 0-5.83-2.11-6.79-4.96H1.28v3.12A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.21 14.29a7.2 7.2 0 0 1 0-4.58V6.59H1.28a12 12 0 0 0 0 10.82l3.93-3.12z"/><path fill="#EA4335" d="M12 4.75c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.18 15.23 0 12 0 7.31 0 3.24 2.69 1.28 6.59l3.93 3.12C6.17 6.86 8.85 4.75 12 4.75z"/></svg>
                    <span>ចុះឈ្មោះតាម Google &bull; REGISTER</span>
                </div>
                <h1 class="card-title">ជ្រើសរើសថ្នាក់រៀន</h1>
                <p class="card-desc">សូមជ្រើសរើសថ្នាក់រៀនដែលអ្នកចង់ចូលរៀន។<br>សំណើរបស់អ្នកនឹងត្រូវពិនិត្យ និងអនុម័ត<br>ដោយអ្នកគ្រប់គ្រងសាលា។</p>
            </div>

            @if ($schoolError ?? false)
                <div class="alert" role="alert">
                    <svg viewBox="0 0 20 20" fill="currentColor" width="18" height="18" aria-hidden="true"><path fill-rule="evenodd" d="M18 10A8 8 0 1 1 2 10a8 8 0 0 1 16 0Zm-8-4a1 1 0 0 1 1 1v4a1 1 0 1 1-2 0V7a1 1 0 0 1 1-1Zm0 8a1 1 0 1 0 0 2 1 1 0 0 0 0-2Z" clip-rule="evenodd"/></svg>
                    <div>{{ $schoolError }}</div>
                </div>
            @endif

            <div class="account">
                <img
                    src="{{ $pending['avatar'] ?: asset('images/logo.png') }}"
                    alt="{{ $pending['name'] }}"
                    class="avatar"
                    onerror="this.onerror=null;this.style.display='none';document.getElementById('avatar-fallback').style.display='flex';"
                >
                <div id="avatar-fallback" class="avatar-fallback" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm0 2c-4 0-7 2-7 4.5V21h14v-2.5c0-2.5-3-4.5-7-4.5Z"/></svg>
                </div>
                <div class="account-body">
                    <p class="account-name">{{ $pending['name'] }}</p>
                    <p class="account-email">{{ $pending['email'] }}</p>
                    <div class="account-meta">
                        <svg class="google-mark" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.51h6.47a5.53 5.53 0 0 1-2.4 3.63v3.02h3.84c2.26-2.09 3.56-5.17 3.56-8.89z"/><path fill="#34A853" d="M12 24c3.24 0 5.96-1.08 7.94-2.89l-3.84-3.02c-1.08.72-2.45 1.15-4.1 1.15-3.15 0-5.83-2.11-6.79-4.96H1.28v3.12A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.21 14.29a7.2 7.2 0 0 1 0-4.58V6.59H1.28a12 12 0 0 0 0 10.82l3.93-3.12z"/><path fill="#EA4335" d="M12 4.75c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.18 15.23 0 12 0 7.31 0 3.24 2.69 1.28 6.59l3.93 3.12C6.17 6.86 8.85 4.75 12 4.75z"/></svg>
                        <span>Google account</span>
                    </div>
                </div>
            </div>

            <form id="class-form" action="{{ route('google.complete-registration') }}" method="POST" class="form" novalidate>
                @csrf

                <div class="field">
                    <div class="label-row">
                        <label class="label" id="class-label">
                            <span>ថ្នាក់រៀន (Class)</span>
                            <span class="req" aria-hidden="true">*</span>
                        </label>
                        <span class="count-badge">{{ $classes->count() }} ថ្នាក់</span>
                    </div>

                    <div class="combo" id="class-combo">
                        <button
                            type="button"
                            id="class-trigger"
                            class="combo-trigger"
                            aria-haspopup="listbox"
                            aria-expanded="false"
                            aria-controls="class-listbox"
                            aria-labelledby="class-label"
                            aria-describedby="class-help class-feedback"
                        >
                            <span id="class-placeholder" class="combo-placeholder">— ជ្រើសរើសថ្នាក់រៀន —</span>
                            <span id="class-value" class="combo-value" hidden>
                                <span id="class-value-code" class="combo-code"></span>
                                <span id="class-value-meta" class="combo-value-meta"></span>
                            </span>
                            <svg id="class-chevron" class="combo-chevron" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M5 7.5 10 12.5 15 7.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>

                        <div id="class-listbox" class="combo-panel" hidden>
                            <div class="combo-search">
                                <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="9" cy="9" r="6"/><path d="m17 17-3.5-3.5" stroke-linecap="round"/></svg>
                                <input
                                    id="class-search"
                                    type="text"
                                    role="combobox"
                                    aria-expanded="false"
                                    aria-controls="class-options"
                                    aria-label="ស្វែងរកថ្នាក់"
                                    autocomplete="off"
                                    spellcheck="false"
                                    placeholder="ស្វែងរកថ្នាក់..."
                                >
                            </div>
                            <div id="class-options" class="combo-options" role="listbox" aria-label="បញ្ជីថ្នាក់រៀន">
                                @foreach ($classes->groupBy('grade') as $grade => $group)
                                    <div class="combo-group" role="group" aria-label="ថ្នាក់ {{ $grade }}">
                                        <div class="combo-group-label">ថ្នាក់ {{ $grade }}</div>
                                        @foreach ($group as $c)
                                            @php
                                                $search = strtolower($c['name'] . ' ' . $c['grade'] . ' ' . $c['section'] . ' ' . ($c['room_number'] ?? ''));
                                                $meta = 'ថ្នាក់ ' . $c['grade'] . ' · ផ្សេងទៅសាលា ' . $c['section'];
                                                if (! empty($c['room_number'])) { $meta .= ' · ' . $c['room_number']; }
                                                $label = $c['name'] . ' · ' . $meta;
                                            @endphp
                                            <div
                                                class="combo-option"
                                                id="class-option-{{ $c['id'] }}"
                                                role="option"
                                                tabindex="-1"
                                                aria-selected="false"
                                                data-class-id="{{ $c['id'] }}"
                                                data-code="{{ $c['name'] }}"
                                                data-meta="{{ $meta }}"
                                                data-label="{{ $label }}"
                                                data-search="{{ $search }}"
                                            >
                                                <span class="combo-option-code">{{ $c['name'] }}</span>
                                                <span class="combo-option-text">
                                                    <span class="combo-option-title">ថ្នាក់ {{ $c['grade'] }} · ផ្សេងទៅសាលា {{ $c['section'] }}</span>
                                                    @if (! empty($c['room_number']))
                                                        <span class="combo-option-sub">បន្ទប់ {{ $c['room_number'] }}</span>
                                                    @endif
                                                </span>
                                                <svg class="combo-check" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="m4 10.5 4 4 8-8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                            <div id="class-empty" class="combo-empty" hidden>រកមិនឃើញថ្នាក់ដែលកំណត់។ សូមសាកមួយទៀត។</div>
                        </div>

                        <input type="hidden" id="class_id" name="class_id" value="">
                    </div>

                    <p id="class-help" class="card-desc" style="margin:0;font-size:0.75rem;line-height:1.5;">
                        ចុងកាន់ដែលគេចុះឈ្មោះ នឹងត្រូវអនុម័តដោយគណពលរដ្ឋាភិបាលសាលា។
                    </p>

                    <div id="class-feedback" class="feedback" aria-live="polite">
                        <div id="class-summary">
                            <svg viewBox="0 0 20 20" fill="currentColor" width="16" height="16" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.7-9.7a1 1 0 0 0-1.4-1.4L9 10.6 7.7 9.3a1 1 0 1 0-1.4 1.4l2.3 2.3a1 1 0 0 0 1.4 0l3.8-3.8Z" clip-rule="evenodd"/></svg>
                            <span id="class-summary-text"></span>
                        </div>
                        <div id="class-error">
                            <svg viewBox="0 0 20 20" fill="currentColor" width="16" height="16" aria-hidden="true"><path fill-rule="evenodd" d="M18 10A8 8 0 1 1 2 10a8 8 0 0 1 16 0Zm-8-4a1 1 0 0 1 1 1v4a1 1 0 1 1-2 0V7a1 1 0 0 1 1-1Zm0 8a1 1 0 1 0 0 2 1 1 0 0 0 0-2Z" clip-rule="evenodd"/></svg>
                            <span id="class-error-text">{{ $classError ?? '' }}</span>
                        </div>
                    </div>
                </div>

                <button type="submit" id="submit-btn" class="submit">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 10.5 17 3.5 13.5 17 10.5 12.5 3 10.5Z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <span>បញ្ជូនសំណើសុំចូលរៀន</span>
                </button>

                <div id="loading-indicator" class="loading" role="status" aria-live="polite">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M10 2a8 8 0 1 0 8 8" stroke-linecap="round"/></svg>
                    <span>កំពុងបញ្ជូនសំណើរ...</span>
                </div>
            </form>

            <div style="padding: 0 1.5rem 1.25rem; text-align:center;">
                <a href="{{ route('login') }}" class="back-link">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5 5 10l7 5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    ត្រឡប់ក្រោយការចូលប្រព័ន្ធ
                </a>
            </div>
        </div>

        <div class="footer">
            Developed by <strong>Phy Sophavat</strong>
        </div>
    </main>

    <script>
        (function () {
            var combo = document.getElementById('class-combo');
            if (!combo) return;

            var trigger = document.getElementById('class-trigger');
            var panel = document.getElementById('class-listbox');
            var placeholder = document.getElementById('class-placeholder');
            var value = document.getElementById('class-value');
            var valueCode = document.getElementById('class-value-code');
            var valueMeta = document.getElementById('class-value-meta');
            var chevron = document.getElementById('class-chevron');
            var search = document.getElementById('class-search');
            var optionsBox = document.getElementById('class-options');
            var empty = document.getElementById('class-empty');
            var hidden = document.getElementById('class_id');
            var feedback = document.getElementById('class-feedback');
            var summary = document.getElementById('class-summary');
            var summaryText = document.getElementById('class-summary-text');
            var errorBox = document.getElementById('class-error');
            var errorText = document.getElementById('class-error-text');
            var form = document.getElementById('class-form');
            var submitBtn = document.getElementById('submit-btn');
            var indicator = document.getElementById('loading-indicator');

            var allOptions = Array.prototype.slice.call(optionsBox.querySelectorAll('.combo-option'));
            var activeIndex = -1;

            function isOpen() { return panel && !panel.hidden; }
            function visibleOptions() {
                return allOptions.filter(function (o) { return o.hidden !== true; });
            }
            function clearActive() {
                allOptions.forEach(function (o) { o.classList.remove('is-active'); });
                activeIndex = -1;
                if (search) search.removeAttribute('aria-activedescendant');
            }
            function setActive(idx) {
                var vis = visibleOptions();
                if (!vis.length) { clearActive(); return; }
                if (idx < 0) idx = 0;
                if (idx >= vis.length) idx = vis.length - 1;
                clearActive();
                activeIndex = idx;
                var opt = vis[idx];
                opt.classList.add('is-active');
                search.setAttribute('aria-activedescendant', opt.id);
                if (opt.scrollIntoView) opt.scrollIntoView({ block: 'nearest' });
            }
            function applyFilter(q) {
                q = (q || '').trim().toLowerCase();
                var any = false;
                Array.prototype.forEach.call(optionsBox.querySelectorAll('.combo-group'), function (g) {
                    var opts = Array.prototype.slice.call(g.querySelectorAll('.combo-option'));
                    var match = opts.filter(function (o) {
                        return !q || (o.getAttribute('data-search') || '').indexOf(q) !== -1;
                    });
                    opts.forEach(function (o) { o.hidden = match.indexOf(o) === -1; });
                    g.hidden = match.length === 0;
                    if (match.length) any = true;
                });
                if (empty) empty.hidden = any;
                activeIndex = -1;
                clearActive();
            }
            function open() {
                if (isOpen()) return;
                panel.hidden = false;
                trigger.setAttribute('aria-expanded', 'true');
                combo.classList.add('combo-open');
                applyFilter('');
                var selected = allOptions.filter(function (o) { return o.getAttribute('aria-selected') === 'true'; })[0];
                if (selected) {
                    var vis = visibleOptions();
                    setActive(vis.indexOf(selected));
                } else {
                    clearActive();
                }
                search.focus();
            }
            function close(returnFocus) {
                if (!isOpen()) return;
                panel.hidden = true;
                trigger.setAttribute('aria-expanded', 'false');
                combo.classList.remove('combo-open');
                clearActive();
                if (returnFocus !== false) trigger.focus();
            }
            function selectOption(opt) {
                if (!opt) return;
                hidden.value = opt.getAttribute('data-class-id');
                valueCode.textContent = opt.getAttribute('data-code') || '';
                valueMeta.textContent = opt.getAttribute('data-meta') || '';
                placeholder.hidden = true;
                value.hidden = false;
                allOptions.forEach(function (o) {
                    var on = o === opt;
                    o.setAttribute('aria-selected', on ? 'true' : 'false');
                    o.classList.toggle('is-selected', on);
                });
                if (summaryText) summaryText.textContent = opt.getAttribute('data-label') || '';
                if (summary) { summary.style.display = 'flex'; }
                feedback.classList.remove('is-error');
                feedback.classList.add('is-summary');
                if (errorBox) errorBox.style.display = 'none';
                trigger.removeAttribute('aria-invalid');
                close();
            }
            function showError(message) {
                if (!message) return;
                if (summaryText) summaryText.textContent = '';
                if (summary) summary.style.display = 'none';
                if (errorText) errorText.textContent = message;
                if (errorBox) errorBox.style.display = 'flex';
                feedback.classList.remove('is-summary');
                feedback.classList.add('is-error');
                trigger.setAttribute('aria-invalid', 'true');
            }

            if (trigger) {
                trigger.addEventListener('click', function () { if (isOpen()) close(); else open(); });
                trigger.addEventListener('keydown', function (e) {
                    if (e.key === 'ArrowDown' || e.key === 'ArrowUp') { e.preventDefault(); open(); }
                });
            }
            if (search) {
                search.addEventListener('input', function () { applyFilter(search.value); });
                search.addEventListener('keydown', function (e) {
                    var vis = visibleOptions();
                    if (e.key === 'ArrowDown') { e.preventDefault(); setActive(activeIndex + 1); }
                    else if (e.key === 'ArrowUp') { e.preventDefault(); setActive(activeIndex - 1); }
                    else if (e.key === 'Home') { e.preventDefault(); setActive(0); }
                    else if (e.key === 'End') { e.preventDefault(); setActive(vis.length - 1); }
                    else if (e.key === 'Enter') {
                        e.preventDefault();
                        if (activeIndex >= 0 && vis[activeIndex]) selectOption(vis[activeIndex]);
                        else if (vis.length) selectOption(vis[0]);
                    } else if (e.key === 'Escape') { e.preventDefault(); close(); }
                    else if (e.key === 'Tab') { if (isOpen()) close(false); }
                });
            }
            if (optionsBox) {
                optionsBox.addEventListener('mousedown', function (e) {
                    var opt = e.target.closest ? e.target.closest('.combo-option') : null;
                    if (opt) e.preventDefault();
                });
                optionsBox.addEventListener('click', function (e) {
                    var opt = e.target.closest ? e.target.closest('.combo-option') : null;
                    if (opt) selectOption(opt);
                });
            }
            document.addEventListener('click', function (e) {
                if (isOpen() && !combo.contains(e.target)) close(false);
            });
            if (search) {
                search.addEventListener('focusout', function () {
                    setTimeout(function () {
                        if (isOpen() && !combo.contains(document.activeElement)) close(false);
                    }, 0);
                });
            }

            function setLoading(on) {
                if (!submitBtn) return;
                submitBtn.disabled = on;
                if (indicator) indicator.classList.toggle('is-active', on);
                if (form) form.setAttribute('aria-busy', on ? 'true' : 'false');
            }

            if (form) {
                form.addEventListener('submit', function (e) {
                    if (!hidden.value) {
                        e.preventDefault();
                        showError('សូមជ្រើសរើសថ្នាក់រៀនមួយមុនបញ្ចូន។');
                        trigger.focus();
                        return;
                    }
                    e.preventDefault();
                    setLoading(true);
                    setTimeout(function () { form.submit(); }, 400);
                });
            }
        })();
    </script>
</body>
</html>