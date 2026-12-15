<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#0f1115" media="(prefers-color-scheme: dark)">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <style>html{background-color:#ffffff}@media (prefers-color-scheme:dark){html{background-color:#0f1115}}body{padding-top:env(safe-area-inset-top)}</style>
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

    <!-- Google Fonts: Kantumruy Pro for Khmer, Inter for English -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Kantumruy+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        khmer: ["'Kantumruy Pro'", 'sans-serif'],
                        sans: ["'Inter'", "'Kantumruy Pro'", 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                            950: '#172554',
                        },
                        slate: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#64748b',
                            600: '#475569',
                            700: '#334155',
                            800: '#1e293b',
                            900: '#0f172a',
                            950: '#020617',
                        }
                    },
                    boxShadow: {
                        'soft': '0 2px 15px -3px rgba(0, 0, 0, 0.07), 0 10px 20px -2px rgba(0, 0, 0, 0.04)',
                        'card': '0 1px 3px 0 rgba(0, 0, 0, 0.07), 0 1px 2px -1px rgba(0, 0, 0, 0.05)',
                        'card-hover': '0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.05)',
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Kantumruy Pro', 'Inter', sans-serif;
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
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-950 font-sans text-slate-800 dark:text-slate-100 antialiased selection:bg-brand-600 selection:text-white min-h-screen">

    <div class="min-h-screen flex flex-col lg:flex-row">

        <!-- ======================================================== -->
        <!-- LEFT PANEL: Brand & Features (Apple Education Portal)    -->
        <!-- ALWAYS DEEP BLUE GRADIENT - HIGH CONTRAST IN BOTH MODES  -->
        <!-- ======================================================== -->
        <div class="hidden lg:flex lg:w-1/2 xl:w-7/12 relative overflow-hidden bg-gradient-to-br from-[#0B57D0] via-[#0842A0] to-[#04246B] text-white flex-col justify-between select-none">

            <!-- Ambient Background Glow & Decorative Elements -->
            <div class="absolute -top-32 -left-32 w-96 h-96 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-white/5 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute inset-0 bg-[radial-gradient(rgba(255,255,255,0.06)_1px,transparent_1px)] [background-size:28px_28px] opacity-50 pointer-events-none"></div>

            <!-- Content Area (Top Brand & Center Hero) -->
            <div class="relative z-10 flex-1 flex flex-col justify-between p-10 xl:p-14">

                <!-- Top Left: Brand Header -->
                <div class="flex items-center gap-3.5 animate-fade-up">
                    @if(!empty($logoUrl))
                        <img src="{{ $logoUrl }}" alt="Logo" class="w-12 h-12 object-contain rounded-xl ring-1 ring-white/20 bg-white/10 backdrop-blur-md p-1.5 shadow-soft" onerror="this.onerror=null; this.src='/images/logo.png';">
                    @else
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-tr from-white/30 to-white/10 flex items-center justify-center text-white shadow-soft border border-white/20">
                            <i class="fa-solid fa-graduation-cap text-xl"></i>
                        </div>
                    @endif
                    <div>
                        <div class="flex items-center gap-2">
                            <h1 class="text-2xl font-bold tracking-tight text-white font-sans">portal sala</h1>
                            <span class="px-2 py-0.5 rounded-full bg-white/15 text-white text-[10px] font-bold border border-white/20">2026</span>
                        </div>
                        <p class="text-xs text-blue-100/90 font-medium">{{ $schoolName }} &bull; {{ $schoolNameEn }}</p>
                    </div>
                </div>

                <!-- Center Content: Hero Badge, Headline & Features -->
                <div class="my-auto py-6 space-y-8 max-w-xl">

                    <!-- Hero Badge -->
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/20 backdrop-blur-md animate-fade-up animation-delay-100">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span class="text-xs font-semibold text-blue-100 tracking-wide">Next-Generation School Management Portal</span>
                    </div>

                    <!-- Main Khmer Headline -->
                    <div class="space-y-3 animate-fade-up animation-delay-200">
                        <h2 class="text-3xl xl:text-4xl font-bold text-white leading-snug tracking-tight font-khmer">
                            អនាគតនៃការអប់រំឌីជីថល <br>
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-200 via-indigo-200 to-emerald-200 font-extrabold">
                                ប្រកបដោយគុណភាព &bull; ឧត្តមភាព
                            </span>
                        </h2>
                        <p class="text-base text-blue-100/90 font-medium leading-relaxed font-khmer">
                            គ្រប់គ្រងការសិក្សា បណ្ណាល័យឌីជីថល វត្តមាន និងពិន្ទុប្រឡងរបស់សិស្សានុសិស្សបានរហ័ស ងាយស្រួល និងសុវត្ថិភាពខ្ពស់ នៅក្នុងប្រព័ន្ធតែមួយ។
                        </p>
                    </div>

                    <!-- Refined Feature Cards: Sleek Translucent Dark-Blue Glass -->
                    <div class="space-y-3 animate-fade-up animation-delay-300">
                        <!-- Feature 1 -->
                        <div class="flex items-center gap-3.5 group p-4 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 transition-all duration-300 hover:bg-white/15 hover:border-white/25">
                            <div class="w-10 h-10 flex-shrink-0 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center text-blue-100 group-hover:bg-white/25 group-hover:border-white/30 group-hover:text-white transition-all duration-200">
                                <i class="fa-solid fa-book-open-reader text-lg"></i>
                            </div>
                            <div class="pt-0.5">
                                <h3 class="text-sm font-semibold text-white font-khmer">បណ្ណាល័យ MoEYS</h3>
                                <p class="text-xs text-blue-100/90 leading-relaxed font-khmer">សៀវភៅពុម្ព និងឯកសារស្រាវជ្រាវគ្រប់កម្រិតថ្នាក់</p>
                            </div>
                        </div>

                        <!-- Feature 2 -->
                        <div class="flex items-center gap-3.5 group p-4 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 transition-all duration-300 hover:bg-white/15 hover:border-white/25">
                            <div class="w-10 h-10 flex-shrink-0 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center text-blue-100 group-hover:bg-white/25 group-hover:border-white/30 group-hover:text-white transition-all duration-200">
                                <i class="fa-solid fa-chart-line text-lg"></i>
                            </div>
                            <div class="pt-0.5">
                                <h3 class="text-sm font-semibold text-white font-khmer">តាមដានវត្តមាន &amp; ពិន្ទុ</h3>
                                <p class="text-xs text-blue-100/90 leading-relaxed font-khmer">ទិន្នន័យជាក់ស្ដែង Real-Time ជូនអាណាព្យាបាល</p>
                            </div>
                        </div>

                        <!-- Feature 3 -->
                        <div class="flex items-center gap-3.5 group p-4 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 transition-all duration-300 hover:bg-white/15 hover:border-white/25">
                            <div class="w-10 h-10 flex-shrink-0 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center text-blue-100 group-hover:bg-white/25 group-hover:border-white/30 group-hover:text-white transition-all duration-200">
                                <i class="fa-solid fa-shield-halved text-lg"></i>
                            </div>
                            <div class="pt-0.5">
                                <h3 class="text-sm font-semibold text-white font-khmer">សុវត្ថិភាពទិន្នន័យ</h3>
                                <p class="text-xs text-blue-100/90 leading-relaxed font-khmer">ការពារឯកជនភាព និងទិន្នន័យតាមស្តង់ដារខ្ពស់</p>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Bottom Bar with Quote & Status -->
                <footer class="relative z-10 w-full px-10 xl:px-14 border-t border-white/15 bg-white/5 backdrop-blur-md flex items-center justify-between text-xs text-blue-100/70 shrink-0 py-4 animate-fade-up animation-delay-400">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-quote-left text-blue-200 text-xs"></i>
                        <span class="italic text-blue-100/90 font-khmer">«ការអប់រំគឺជាស្ពានឆ្ពោះទៅកាន់អនាគតដ៏ភ្លឺស្វាង»</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 text-emerald-300 font-semibold text-[11px]">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            ប្រព័ន្ធដំណើរការប្រក្រតី
                        </span>
                    </div>
                </footer>

            </div>

        </div>

        <!-- ======================================================== -->
        <!-- RIGHT PANEL: Apple ID / iCloud Style Login Card          -->
        <!-- ======================================================== -->
        <div class="relative w-full lg:w-1/2 xl:w-5/12 flex-1 flex flex-col justify-between bg-[#F5F5F7] dark:bg-[#0D0F12] text-slate-800 dark:text-slate-100 min-h-[100dvh] lg:min-h-screen overflow-hidden overflow-y-auto selection:bg-brand-600 selection:text-white">

            <!-- Subtle Ambient Background Pattern -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none select-none z-0">
                <div class="absolute inset-0 bg-[radial-gradient(rgba(11,87,208,0.04)_1px,transparent_1px)] [background-size:32px_32px] dark:[radial-gradient(rgba(255,255,255,0.02)_1px,transparent_1px)] dark:[background-size:32px_32px]"></div>
                <div class="absolute -top-24 -right-24 w-80 h-80 sm:w-96 sm:h-96 bg-[#0B57D0]/15 rounded-full blur-[90px] animate-blob"></div>
                <div class="absolute -bottom-28 -left-20 w-80 h-80 sm:w-96 sm:h-96 bg-[#0842A0]/15 rounded-full blur-[90px] animate-blob animation-delay-2000"></div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 sm:w-80 sm:h-80 bg-[#10B981]/10 rounded-full blur-[100px] animate-blob animation-delay-4000"></div>
            </div>

            <!-- Mobile Top Bar: iOS Frosted Glass -->
            <div class="lg:hidden relative z-20 w-full px-4 sm:px-6 py-3 sm:py-3.5 bg-white/85 dark:bg-[#121418]/85 backdrop-blur-xl border-b border-zinc-200/70 dark:border-white/[0.08] flex items-center justify-between text-slate-800 dark:text-slate-100 shrink-0">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 min-w-0">
                    @if(!empty($logoUrl))
                        <img src="{{ $logoUrl }}" alt="Logo" class="w-8 h-8 sm:w-9 sm:h-9 object-contain rounded-xl ring-1 ring-zinc-200/70 dark:ring-white/10 bg-zinc-100/80 dark:bg-white/[0.05] p-0.5 shrink-0" onerror="this.onerror=null; this.src='/images/logo.png';">
                    @else
                        <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-gradient-to-tr from-[#0B57D0] to-[#0842A0] flex items-center justify-center text-white shadow-sm shrink-0 ring-1 ring-white/20">
                            <i class="fa-solid fa-graduation-cap text-sm"></i>
                        </div>
                    @endif
                    <div class="min-w-0">
                        <span class="text-sm sm:text-base font-bold font-sans tracking-tight block leading-tight">portal sala</span>
                        <span class="block text-[10px] text-zinc-500 dark:text-zinc-400 leading-tight truncate max-w-[180px] sm:max-w-none">{{ $schoolName }}</span>
                    </div>
                </a>
                <a href="{{ url('/register-student') }}" class="text-sm font-medium text-zinc-700 dark:text-zinc-200 flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-zinc-100 hover:bg-zinc-200 dark:bg-white/[0.08] dark:hover:bg-white/[0.12] border border-zinc-200/80 dark:border-white/[0.1] shrink-0 transition active:scale-95">
                    <span>ចុះឈ្មោះ</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <!-- Login Container -->
            <div class="relative z-10 flex-1 flex items-center justify-center p-4 sm:p-8 lg:p-10 my-auto">
                <div class="w-full max-w-sm sm:max-w-md space-y-6">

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
                    @if (session('success'))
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
                    <div class="relative z-10 bg-white dark:bg-[#16181D] border border-zinc-200/80 dark:border-white/[0.08] rounded-3xl shadow-xl shadow-black/[0.04] dark:shadow-black/40 p-6 sm:p-8 space-y-5 animate-fade-up animation-delay-100">
                        
                        <form id="login-form" action="{{ url('/portal') }}" method="POST" class="space-y-5">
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
                                        class="w-full pl-10 pr-4 h-12 bg-zinc-100/80 dark:bg-white/[0.05] border border-zinc-200/80 dark:border-white/[0.08] focus:bg-white dark:focus:bg-zinc-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15 rounded-xl text-sm font-medium text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-500 transition-all shadow-sm"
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
                                        class="w-full pl-10 pr-14 h-12 bg-zinc-100/80 dark:bg-white/[0.05] border border-zinc-200/80 dark:border-white/[0.08] focus:bg-white dark:focus:bg-zinc-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15 rounded-xl text-sm font-medium text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-500 transition-all shadow-sm"
                                    >
                                    <button 
                                        type="button" 
                                        id="toggle-password" 
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-zinc-400 dark:text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-200 hover:bg-zinc-200/70 dark:hover:bg-white/10 rounded-full p-1.5 transition-colors focus:outline-none cursor-pointer"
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
                                class="relative overflow-hidden w-full h-12 bg-[#0071E3] hover:bg-[#0077ED] active:scale-[0.99] text-white font-semibold rounded-xl shadow-md shadow-[#0071E3]/30 transition-all flex items-center justify-center gap-2 cursor-pointer group"
                            >
                                <!-- Gentle Shimmer Sweep Effect -->
                                <span class="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent animate-shimmer pointer-events-none"></span>
                                
                                <i class="fa-solid fa-arrow-right-to-bracket text-sm transition-transform duration-200 group-hover:translate-x-0.5" id="btn-icon"></i>
                                <span id="btn-text" class="tracking-wide">ចូលប្រើប្រព័ន្ធ</span>
                            </button>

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
            </div>

            <!-- Footer & Branding -->
            <footer class="relative z-10 w-full py-3.5 sm:py-0 px-4 sm:px-8 border-t border-zinc-200/70 dark:border-white/[0.06] bg-white/60 dark:bg-[#0D0F12]/60 backdrop-blur-md flex items-center justify-center sm:justify-between sm:h-16 text-xs text-zinc-400 dark:text-zinc-500 shrink-0 animate-fade-up animation-delay-200">
                <p class="hidden sm:block font-medium text-zinc-600 dark:text-zinc-400 text-xs">
                    &copy; 2026 portal sala &bull; {{ $schoolName }}
                </p>
                <p class="text-[11px] text-zinc-400 dark:text-zinc-500 text-center sm:text-right">
                    Developed by <span class="font-semibold text-zinc-600 dark:text-zinc-400">Phy Sophavat</span>
                </p>
            </footer>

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