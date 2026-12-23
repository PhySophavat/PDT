<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#18181B" media="(prefers-color-scheme: dark)">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <style>html{background-color:#ffffff}@media (prefers-color-scheme:dark){html{background-color:#18181B}}body{padding-top:env(safe-area-inset-top)}</style>
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="index, follow">

    @php
      $sysSettings = \App\Models\SystemSetting::allSettings();
      $schoolName = $sysSettings['school_name'] ?? 'សាលារៀន ជំនាន់ថ្មី';
      $schoolNameEn = $sysSettings['school_name_en'] ?? 'New Generation School';
      $logoPath = $sysSettings['school_logo'] ?? '';
      $logoUrl = $logoPath ? (str_starts_with($logoPath, 'http') || str_starts_with($logoPath, 'data:') ? $logoPath : asset('storage/' . ltrim($logoPath, '/'))) : asset('images/logo.png');
      $ogImage = asset('images/og-preview-1200.jpg');
      $pageTitle = $schoolName . ' | ប្រព័ន្ធគ្រប់គ្រងសាលារៀន និងបណ្ណាល័យឌីជីថល';
      $pageDesc = 'ប្រព័ន្ធគ្រប់គ្រងសាលារៀន និងបណ្ណាល័យឌីជីថល ' . $schoolName . ' - វត្តមាន ពិន្ទុ កាលវិភាគ និងបណ្ណាល័យអេឡិចត្រូនិច។';
    @endphp

    <title>ចូលប្រើប្រព័ន្ធ | {{ $schoolName }}</title>
    <link rel="icon" type="image/png" href="{{ $logoUrl }}">
    <link rel="canonical" href="{{ url('/portal') }}">

    <!-- Open Graph / Facebook / Telegram Sharing -->
    <meta property="og:locale" content="km_KH">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $schoolName }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDesc }}">
    <meta property="og:url" content="{{ url('/portal') }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:secure_url" content="{{ $ogImage }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="fb:app_id" content="966242223397117">
    <meta property="og:image:alt" content="{{ $schoolName }}">

    <!-- Twitter / X Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDesc }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <!-- Google Fonts: Kantumruy Pro -->
    <link rel="stylesheet" href="/fonts/kantumruy/kantumruy.css">

    <!-- FontAwesome 6 (self-hosted) -->
    <link rel="stylesheet" href="/fonts/fontawesome/all.min.css">

    <!-- Compiled Vite CSS (Tailwind v4) - resolved from build manifest, independent of APP_DEBUG/APP_ENV -->
    @php
        $manifest = json_decode(file_get_contents(public_path('build/manifest.json')), true) ?? [];
        $viteCssFile = $manifest['resources/css/app.css']['file'] ?? 'assets/app.css';
    @endphp
    <link rel="stylesheet" href="/build/{{ $viteCssFile }}">

    <style>
        body {
            font-family: 'Kantumruy Pro', sans-serif;
        }
        input, button, select, textarea {
            font-family: inherit;
        }

        /* Custom light autofill styles */
        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus,
        input:-webkit-autofill:active {
            -webkit-text-fill-color: #1e293b !important;
            -webkit-box-shadow: 0 0 0px 1000px #ffffff inset !important;
            box-shadow: 0 0 0px 1000px #ffffff inset !important;
            transition: background-color 5000s ease-in-out 0s;
            caret-color: #1e293b;
        }

        /* Dark mode autofill styles */
        .dark input:-webkit-autofill,
        .dark input:-webkit-autofill:hover, 
        .dark input:-webkit-autofill:focus,
        .dark input:-webkit-autofill:active {
            -webkit-text-fill-color: #f1f5f9 !important;
            -webkit-box-shadow: 0 0 0px 1000px #16181D inset !important;
            box-shadow: 0 0 0px 1000px #16181D inset !important;
            transition: background-color 5000s ease-in-out 0s;
            caret-color: #f1f5f9;
        }

        @keyframes float-slow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }
        .animate-float {
            animation: float-slow 4s ease-in-out infinite;
        }
        .animate-float-delayed {
            animation: float-slow 5s ease-in-out 2s infinite;
        }

        @keyframes blob {
            0%, 100% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(24px, -32px) scale(1.08); }
            66% { transform: translate(-20px, 20px) scale(0.94); }
        }
        .animate-blob {
            animation: blob 8s ease-in-out infinite;
        }
        .animation-delay-2000 { animation-delay: 2s; }
        .animation-delay-4000 { animation-delay: 4s; }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(200%); }
        }
        .animate-shimmer { animation: shimmer 3s cubic-bezier(0.4, 0, 0.2, 1) infinite; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up { opacity: 0; animation: fadeUp 0.65s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .animation-delay-100 { animation-delay: 100ms; }
        .animation-delay-200 { animation-delay: 200ms; }
        .animation-delay-300 { animation-delay: 300ms; }
        .animation-delay-400 { animation-delay: 400ms; }

        /* Focus visible for accessibility */
        *:focus-visible {
            outline: 2px solid #2563eb;
            outline-offset: 2px;
        }

        /* Smooth scroll */
        html { scroll-behavior: smooth; }

        /* No scrollbar for overflow-x-auto */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* Minimal floating academic symbols */
        .edu-float {
            animation: eduDrift var(--dur, 22s) ease-in-out var(--delay, 0s) infinite;
        }
        @keyframes eduDrift {
            0%, 100% { transform: translate3d(0, 0, 0) rotate(0deg); }
            25% { transform: translate3d(14px, -20px, 0) rotate(3deg); }
            50% { transform: translate3d(-12px, -10px, 0) rotate(-2deg); }
            75% { transform: translate3d(18px, 16px, 0) rotate(2deg); }
        }
        @media (prefers-reduced-motion: reduce) {
            .edu-float { animation: none; }
        }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-950 font-sans text-slate-800 dark:text-slate-100 antialiased selection:bg-brand-600 selection:text-white min-h-screen">

    <div class="min-h-screen flex flex-col items-center justify-center bg-slate-50 p-4">

        <div class="pointer-events-none fixed inset-0 z-0 overflow-hidden select-none" aria-hidden="true">
            <div class="absolute left-[6%] top-[18%] text-5xl font-serif text-slate-700 [opacity:0.22] edu-float" style="--dur:24s;--delay:-4s">∑</div>
            <div class="absolute right-[7%] top-[14%] text-4xl font-serif text-[#3b82f6] [opacity:0.20] edu-float" style="--dur:28s;--delay:-12s">π</div>
            <div class="absolute left-[10%] top-[72%] text-4xl font-serif text-slate-700 [opacity:0.24] edu-float" style="--dur:22s;--delay:-8s">√</div>
            <div class="absolute right-[9%] top-[76%] text-5xl font-serif text-slate-600 [opacity:0.20] edu-float" style="--dur:26s;--delay:-18s">∞</div>
            <div class="absolute left-[46%] top-[4%] text-2xl font-mono text-[#3b82f6] [opacity:0.18] edu-float" style="--dur:20s;--delay:-2s">x²</div>
            <div class="absolute left-[14%] top-[44%] text-lg font-mono text-slate-700 [opacity:0.20] edu-float" style="--dur:25s;--delay:-6s">F = ma</div>
            <div class="absolute right-[13%] top-[40%] text-lg font-mono text-slate-700 [opacity:0.22] edu-float" style="--dur:23s;--delay:-14s">H₂O</div>
            <div class="absolute left-[38%] bottom-[6%] text-base font-mono text-slate-600 [opacity:0.18] edu-float" style="--dur:27s;--delay:-20s">CO₂</div>
            <div class="absolute right-[20%] bottom-[10%] text-4xl text-[#3b82f6] [opacity:0.22] edu-float" style="--dur:21s;--delay:-9s">⚛</div>
            <div class="absolute left-[60%] top-[8%] text-base font-mono text-slate-700 [opacity:0.18] edu-float" style="--dur:29s;--delay:-5s">DNA</div>
            <div class="absolute left-[18%] top-[8%] text-5xl font-khmer text-slate-700 [opacity:0.22] edu-float" style="--dur:24s;--delay:-16s">ក</div>
            <div class="absolute right-[5%] top-[58%] text-4xl font-khmer text-[#3b82f6] [opacity:0.20] edu-float" style="--dur:26s;--delay:-3s">ខ</div>
            <div class="absolute left-[30%] bottom-[16%] text-3xl font-khmer text-slate-600 [opacity:0.18] edu-float" style="--dur:22s;--delay:-22s">គ</div>
            <div class="absolute right-[36%] top-[10%] text-3xl font-khmer text-slate-700 [opacity:0.20] edu-float" style="--dur:25s;--delay:-11s">។</div>
            <div class="absolute left-[7%] top-[34%] text-3xl font-serif text-slate-700 [opacity:0.20] edu-float" style="--dur:23s;--delay:-7s">A</div>
            <div class="absolute right-[6%] bottom-[26%] text-3xl font-serif text-[#3b82f6] [opacity:0.18] edu-float" style="--dur:28s;--delay:-15s">B</div>
            <div class="absolute left-[34%] top-[10%] text-xl font-mono text-slate-600 [opacity:0.20] edu-float" style="--dur:21s;--delay:-19s">&lt;/&gt;</div>
            <div class="absolute right-[28%] top-[64%] text-xl font-mono text-slate-700 [opacity:0.18] edu-float" style="--dur:26s;--delay:-13s">{ }</div>
            <div class="absolute left-[22%] top-[62%] text-4xl grayscale text-slate-700 [opacity:0.22] edu-float" style="--dur:24s;--delay:-23s">🌍</div>
            <div class="absolute right-[16%] top-[24%] text-3xl text-[#3b82f6] [opacity:0.20] edu-float" style="--dur:20s;--delay:-21s">♪</div>
        </div>

        <div class="relative z-10 w-full max-w-md space-y-6">

        

            

                    <!-- Form Header -->
                    <div class="space-y-3 text-center animate-fade-up">
                        <!-- Security Pill Badge -->
                        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-blue-50/90 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-200/60 dark:border-blue-400/20 text-xs font-semibold tracking-wide">
                            <i class="fa-solid fa-shield-halved text-blue-600 dark:text-blue-400 text-xs"></i>
                            <span class="leading-relaxed">ច្រកចូលសុវត្ថិភាព &bull; SECURE LOGIN</span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-zinc-900 dark:text-white leading-snug font-khmer">
                            ចូលប្រើប្រព័ន្ធ
                        </h2>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400 leading-relaxed font-khmer">
                            សូមបញ្ចូលអ៊ីមែល និងពាក្យសម្ងាត់ដើម្បីបន្ត
                        </p>
                    </div>

                    <!-- Alert Notifications -->
                    @if (session('info'))
                        <div class="flex items-start gap-3 p-3.5 bg-blue-50/80 dark:bg-blue-900/30 border border-blue-200/80 dark:border-blue-900/50 text-blue-800 dark:text-blue-200 rounded-2xl text-xs font-medium shadow-sm animate-in fade-in duration-200" role="status">
                            <i class="fa-solid fa-circle-info text-blue-600 dark:text-blue-400 text-base mt-0.5 shrink-0"></i>
                            <div class="leading-relaxed">{{ session('info') }}</div>
                        </div>
                    @elseif (session('success'))
                        <div class="flex items-start gap-3 p-3.5 bg-emerald-50/80 dark:bg-emerald-900/30 border border-emerald-200/80 dark:border-emerald-900/50 text-emerald-800 dark:text-emerald-200 rounded-2xl text-xs font-medium shadow-sm animate-in fade-in duration-200" role="alert">
                            <i class="fa-solid fa-circle-check text-emerald-600 dark:text-emerald-400 text-base mt-0.5 shrink-0"></i>
                            <div class="leading-relaxed">{{ session('success') }}</div>
                        </div>
                    @elseif (session('lockout_seconds') || session('error') || $errors->any())
                        @php
                            $lockoutSecs = (int) session('lockout_seconds', 0);
                            $errorMessage = session('error') ?: $errors->first();
                        @endphp
                        <div id="lockout-alert" class="p-3.5 bg-rose-50/80 dark:bg-rose-900/30 border border-rose-200/80 dark:border-rose-900/50 text-rose-800 dark:text-rose-200 rounded-2xl text-xs font-medium space-y-2 shadow-sm animate-in fade-in duration-200" role="alert">
                            <div class="flex items-start gap-3">
                                <i class="fa-solid fa-circle-exclamation text-rose-600 dark:text-rose-400 text-base mt-0.5 shrink-0"></i>
                                <div class="flex-1">
                                    <span id="lockout-text" class="leading-relaxed">{{ $errorMessage }}</span>
                                    @if ($lockoutSecs > 0)
                                        <div class="mt-2 flex items-center gap-2 pt-2 border-t border-rose-200/60 dark:border-rose-900/40 text-rose-700 dark:text-rose-300">
                                            <i class="fa-solid fa-clock-rotate-left text-xs animate-spin" style="animation-duration: 3s;"></i>
                                            <span>អាចសាកល្បងម្តងទៀតក្នុងរយៈពេល៖ <strong id="countdown-timer" class="font-mono text-sm font-bold text-rose-800 dark:text-rose-200 bg-rose-100/80 dark:bg-rose-900/50 px-2 py-0.5 rounded-lg border border-rose-200/60 dark:border-rose-900/40 shadow-xs">{{ $lockoutSecs }}</strong> វិនាទី</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Login Form Card: Elevated iOS-style Surface -->
                    <div class="relative z-10 w-full max-w-md bg-white dark:bg-[#16181D] border border-slate-200/80 dark:border-white/[0.08] rounded-2xl shadow-[0_1px_3px_0_rgba(0,0,0,0.07),_0_8px_24px_-4px_rgba(0,0,0,0.08)] dark:shadow-[0_1px_3px_0_rgba(0,0,0,0.4),_0_8px_24px_-4px_rgba(0,0,0,0.5)] p-6 sm:p-8 space-y-5 animate-fade-up animation-delay-100">
                        
                        <form id="login-form" action="{{ route('login') }}" method="POST" class="space-y-5">
                            @csrf

                            <!-- Email Field -->
                            <div class="space-y-1.5">
                                <label for="email" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 tracking-wide font-khmer">
                                    <span>អាសយដ្ឋានអ៊ីមែល (Email)</span>
                                    <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative group">
                                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-zinc-400 dark:text-zinc-500 group-focus-within:text-blue-500 transition-colors duration-200">
                                        <i class="fa-solid fa-envelope text-sm"></i>
                                    </span>
                                    <input 
                                        id="email" 
                                        type="email" 
                                        name="email" 
                                        value="{{ old('email') }}" 
                                        placeholder="name@school.edu.kh" 
                                        required
                                        autofocus
                                        autocomplete="email"
                                        class="w-full pl-10 pr-4 h-12 bg-zinc-100/80 dark:bg-white/[0.05] border border-zinc-200/80 dark:border-white/[0.08] focus:bg-white dark:focus:bg-zinc-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 rounded-xl text-sm font-medium text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-500 transition-all shadow-sm"
                                    >
                                </div>
                            </div>

                            <!-- Password Field with Show/Hide Toggle -->
                            <div class="space-y-1.5">
                                <label for="password" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 tracking-wide font-khmer">
                                    <span>ពាក្យសម្ងាត់</span>
                                    <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative group">
                                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-zinc-400 dark:text-zinc-500 group-focus-within:text-blue-500 transition-colors duration-200">
                                        <i class="fa-solid fa-lock text-sm"></i>
                                    </span>
                                    <input 
                                        id="password" 
                                        type="password" 
                                        name="password" 
                                        placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;" 
                                        required
                                        autocomplete="current-password"
                                        class="w-full pl-10 pr-14 h-12 bg-zinc-100/80 dark:bg-white/[0.05] border border-zinc-200/80 dark:border-white/[0.08] focus:bg-white dark:focus:bg-zinc-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 rounded-xl text-sm font-medium text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-500 transition-all shadow-sm"
                                    >
                                        <button 
                                            type="button" 
                                            id="toggle-password" 
                                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-zinc-400 dark:text-zinc-500 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-zinc-100/70 dark:hover:bg-white/10 rounded-full p-1.5 transition-all duration-200 focus:outline-none cursor-pointer"
                                            title="បង្ហាញ/លាក់ពាក្យសម្ងាត់"
                                            aria-label="បង្ហាញ/លាក់ពាក្យសម្ងាត់"
                                        >
                                        <i class="fa-regular fa-eye text-sm" id="toggle-icon"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Remember Me & Forgot Password Row -->
                            <div class="flex items-center justify-between pt-0.5">
                                <label class="group inline-flex items-center gap-2 cursor-pointer select-none text-xs text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100 transition font-khmer">
                                    <input 
                                        type="checkbox" 
                                        name="remember" 
                                        checked 
                                        class="w-4 h-4 rounded-md border-zinc-300 dark:border-white/20 text-blue-600 dark:text-blue-500 focus:ring-2 focus:ring-blue-500/25 focus:ring-offset-0 cursor-pointer"
                                    >
                                    <span class="font-medium group-hover:text-zinc-900 dark:group-hover:text-white transition">ចងចាំគណនីខ្ញុំ</span>
                                </label>

                                <a 
                                    href="{{ url('/forgot-password') }}" 
                                    class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline transition font-khmer"
                                >
                                    ភ្លេចពាក្យសម្ងាត់?
                                </a>
                            </div>

                            <!-- Primary Submit Button: Apple System Blue (#0071E3) -->
                            <button 
                                type="submit" 
                                id="login-submit-btn"
                                class="relative overflow-hidden w-full h-12 bg-[#0071E3] hover:bg-[#0077ED] active:scale-[0.99] text-white font-semibold rounded-xl shadow-md shadow-[#0071E3]/30 transition-all flex items-center justify-center gap-2.5 cursor-pointer group"
                            >
                                <!-- Gentle Shimmer Sweep Effect -->
                                <span class="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent animate-shimmer pointer-events-none"></span>
                                
                                <i class="fa-solid fa-arrow-right-to-bracket text-sm transition-transform duration-200 group-hover:translate-x-0.5" id="btn-icon"></i>
                                <span id="btn-text" class="tracking-wide">ចូលប្រើប្រព័ន្ធ</span>
                            </button>

                            <!-- Divider + Google OAuth Sign-In -->
                            <div class="flex items-center gap-3">
                                <span class="flex-1 h-px bg-zinc-200 dark:bg-white/10"></span>
                                <span class="text-[11px] font-medium text-zinc-400 dark:text-zinc-500 tracking-wide font-khmer">ឬ</span>
                                <span class="flex-1 h-px bg-zinc-200 dark:bg-white/10"></span>
                            </div>

                            <a 
                                href="{{ route('google.login') }}" 
                                id="google-login-btn"
                                class="w-full h-12 bg-white dark:bg-white/5 border border-slate-200 dark:border-white/15 hover:bg-slate-50 dark:hover:bg-white/10 text-slate-700 dark:text-white rounded-xl py-2.5 text-sm font-medium active:scale-[0.98] transition-all flex items-center justify-center gap-3 cursor-pointer shadow-sm"
                            >
                                <!-- Official Google "G" Multi-Color Icon -->
                                <svg class="w-5 h-5 shrink-0" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                                    <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                                </svg>
                                <span class="tracking-wide">ចូលប្រើដោយប្រើ Google</span>
                            </a>

                            <!-- Live Login Progress Indicator -->
                            <div id="login-loading-indicator" class="hidden p-3 bg-blue-50/80 dark:bg-blue-500/10 border border-blue-200/60 dark:border-blue-400/20 backdrop-blur-md rounded-2xl text-center space-y-1 animate-in fade-in duration-200">
                                <div class="flex items-center justify-center gap-2 text-xs font-bold text-blue-700 dark:text-blue-300">
                                    <i class="fa-solid fa-circle-notch fa-spin text-sm text-blue-600 dark:text-blue-400"></i>
                                    <span>កំពុងផ្ទៀងផ្ទាត់ និងចូលប្រើប្រព័ន្ធ...</span>
                                </div>
                                <p class="text-[11px] text-zinc-500 dark:text-zinc-400 leading-relaxed font-khmer">
                                    សូមរង់ចាំបន្តិច ប្រព័ន្ធកំពុងផ្ទៀងផ្ទាត់ និងរៀបចំផ្ទាំងគ្រប់គ្រង...
                                </p>
                            </div>

                        </form>

                        <!-- Student Registration Link Divider -->
                        <div class="pt-4 border-t border-zinc-200/70 dark:border-white/[0.06] text-center">
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 leading-relaxed font-khmer">
                                មិនទាន់មានគណនីសិស្ស? 
                                <a 
                                    href="{{ route('public.register-student') }}" 
                                    class="font-bold text-blue-600 dark:text-blue-400 hover:underline ml-1 inline-flex items-center gap-1 transition font-khmer"
                                >
                                    <span>ស្នើសុំចុះឈ្មោះចូលរៀន →</span>
                                </a>
                            </p>
                        </div>

                    </div>
        </div>

        <footer class="relative z-10 w-full py-4 text-center text-xs text-zinc-400 dark:text-zinc-500">
            
            <p class="mt-1 text-[11px]">
                Developed by <span class="font-semibold text-zinc-600 dark:text-zinc-400">Phy Sophavat</span>
            </p>
        </footer>
    </div>

    <!-- Scripts -->
    <script>
        // Password Visibility Toggle
        const toggleBtn = document.getElementById('toggle-password');
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggle-icon');

        if (toggleBtn && passwordInput && toggleIcon) {
            toggleBtn.addEventListener('click', () => {
                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                toggleIcon.className = isPassword ? 'fa-regular fa-eye-slash text-sm text-blue-600 dark:text-blue-400' : 'fa-regular fa-eye text-sm';
            });
        }

        // Clean URL to remove ?logged_out=1 or ?logout=1 from browser address bar
        if (window.location.search && (window.location.search.includes('logged_out') || window.location.search.includes('logout'))) {
            try {
                window.history.replaceState(null, document.title, window.location.pathname);
            } catch (e) {}
        }

        // Auto-refresh CSRF token on mobile (Safari / Telegram in-app browser / bfcache)
        const refreshCsrfToken = () => {
            fetch('/csrf-token', { headers: { 'Accept': 'application/json' } })
                .then(res => res.json())
                .then(data => {
                    if (data && data.csrf_token) {
                        document.querySelectorAll('input[name="_token"]').forEach(el => el.value = data.csrf_token);
                        const meta = document.querySelector('meta[name="csrf-token"]');
                        if (meta) meta.setAttribute('content', data.csrf_token);
                    }
                })
                .catch(() => {});
        };

        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'visible') {
                refreshCsrfToken();
            }
        });
        window.addEventListener('focus', refreshCsrfToken);

        // Form Submit Loading Feedback
        const loginForm = document.getElementById('login-form');
        const loginSubmitBtn = document.getElementById('login-submit-btn');
        const btnIcon = document.getElementById('btn-icon');
        const btnText = document.getElementById('btn-text');
        const loadingIndicator = document.getElementById('login-loading-indicator');

        function resetSubmitButton() {
            if (loginSubmitBtn) {
                loginSubmitBtn.disabled = false;
                loginSubmitBtn.classList.remove('opacity-80', 'cursor-wait', 'pointer-events-none');
                if (btnIcon) btnIcon.className = 'fa-solid fa-arrow-right-to-bracket text-sm';
                if (btnText) btnText.textContent = 'ចូលប្រើប្រព័ន្ធ';
            }
            if (loadingIndicator) {
                loadingIndicator.classList.add('hidden');
            }
        }

        if (loginForm && loginSubmitBtn) {
            loginForm.addEventListener('submit', function (e) {
                if (loginSubmitBtn.classList.contains('pointer-events-none')) {
                    e.preventDefault();
                    return;
                }
                if (!loginForm.checkValidity()) {
                    return;
                }

                // Immediately show live loading state & feedback WITHOUT disabling button synchronously
                loginSubmitBtn.classList.add('opacity-80', 'cursor-wait', 'pointer-events-none');
                if (btnIcon) btnIcon.className = 'fa-solid fa-circle-notch fa-spin text-sm';
                if (btnText) btnText.textContent = 'កំពុងចូលប្រើប្រព័ន្ធ...';

                if (loadingIndicator) {
                    loadingIndicator.classList.remove('hidden');
                }

                // Delay disabled flag so browser networking engine dispatches the POST request
                setTimeout(() => {
                    loginSubmitBtn.disabled = true;
                }, 100);
            });
        }

        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                refreshCsrfToken();
                resetSubmitButton();
            }
        });

        // Real-Time Countdown Timer for Rate Limiting / Lockout
        @if (session('lockout_seconds'))
        (function() {
            let timeLeft = {{ (int) session('lockout_seconds') }};
            const countdownEl = document.getElementById('countdown-timer');
            const submitBtn = document.querySelector('button[type="submit"]');
            const lockoutAlert = document.getElementById('lockout-alert');

            if (submitBtn && timeLeft > 0) {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-60', 'cursor-not-allowed', 'pointer-events-none');
                const origSubmitHtml = submitBtn.innerHTML;
                submitBtn.innerHTML = `<i class="fa-solid fa-hourglass-half text-sm animate-pulse"></i> <span>សូមរង់ចាំ (${timeLeft} វិនាទី)</span>`;

                const timerInterval = setInterval(() => {
                    timeLeft--;
                    if (countdownEl) {
                        countdownEl.innerText = timeLeft;
                    }
                    if (submitBtn) {
                        submitBtn.innerHTML = `<i class="fa-solid fa-hourglass-half text-sm animate-pulse"></i> <span>សូមរង់ចាំ (${timeLeft} វិនាទី)</span>`;
                    }

                    if (timeLeft <= 0) {
                        clearInterval(timerInterval);
                        submitBtn.disabled = false;
                        submitBtn.classList.remove('opacity-60', 'cursor-not-allowed', 'pointer-events-none');
                        submitBtn.innerHTML = origSubmitHtml;
                        if (lockoutAlert) {
                            lockoutAlert.className = 'p-3.5 bg-emerald-50/80 dark:bg-emerald-900/30 border border-emerald-200/80 dark:border-emerald-900/50 text-emerald-800 dark:text-emerald-200 rounded-2xl text-xs font-medium animate-in fade-in duration-300';
                            lockoutAlert.innerHTML = `
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-circle-check text-emerald-600 dark:text-emerald-400 text-base"></i>
                                    <span>អ្នកអាចសាកល្បងបញ្ចូលពាក្យសម្ងាត់ដើម្បីចូលម្តងទៀតបានហើយ!</span>
                                </div>
                            `;
                        }
                    }
                }, 1000);
            }
        })();
        @endif
    </script>
</body>
</html>