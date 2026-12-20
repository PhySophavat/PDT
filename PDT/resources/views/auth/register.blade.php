<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#ffffff">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>ចុះឈ្មោះ | {{ $school_name }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Kantumruy+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            900: '#1e3a8a',
                        },
                        slate: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            900: '#0f172a',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Kantumruy Pro', 'Inter', sans-serif; }
        input, button { font-family: inherit; }
    </style>
</head>
<body class="bg-slate-50 dark:bg-[#0D0F12] text-slate-800 dark:text-slate-100 antialiased min-h-screen flex flex-col">

    <nav class="bg-white/80 dark:bg-[#121418]/85 backdrop-blur-md border-b border-slate-200/70 dark:border-white/[0.08] sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="/portal" class="flex items-center gap-2.5 group">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-8 h-8 rounded-xl object-contain ring-1 ring-zinc-200/70 dark:ring-white/10 bg-white/80 dark:bg-white/[0.05] p-0.5 shrink-0" onerror="this.src='/images/logo.png';">
                    <div class="min-w-0">
                        <span class="text-sm sm:text-base font-bold font-sans tracking-tight block leading-tight text-navy-900 dark:text-white">Sala Portal</span>
                        <span class="block text-[10px] text-zinc-500 dark:text-zinc-400 leading-tight truncate max-w-[180px] sm:max-w-none">{{ $school_name }}</span>
                    </div>
                </a>
                <a href="/login" class="text-sm font-medium text-zinc-600 dark:text-zinc-300 hover:text-brand-600 dark:hover:text-brand-400 transition-colors">
                    ចូលប្រើប្រព័ន្ធ
                </a>
            </div>
        </div>
    </nav>

    <main class="flex-1 max-w-3xl mx-auto px-4 sm:px-6 py-12 sm:py-16 lg:py-20">
        <div class="bg-white dark:bg-[#16181D] rounded-3xl border border-slate-200/80 dark:border-white/[0.08] shadow-xl shadow-black/[0.04] dark:shadow-black/40 p-6 sm:p-10">
            <div class="text-center mb-10 sm:mb-12">
                <div class="w-16 h-16 rounded-2xl bg-brand-50 dark:bg-brand-900/20 flex items-center justify-center text-brand-600 dark:text-brand-400 mx-auto mb-4">
                    <i class="fa-solid fa-user-plus text-2xl"></i>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-navy-900 dark:text-white leading-snug khmer-text mb-3">
                    ចុះឈ្មោះចូលរៀន
                </h1>
                <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed max-w-md mx-auto">
                    សូមជម្រាប់មកកន្លែងចុះឈ្មោះសិស្សានុសិស្ត័ភាព លោកគ្រូ និងអាណត្តិបណ្តុៈនៅ {{ $school_name }}។
                </p>
            </div>

            <div class="space-y-6">
                <!-- Student Registration -->
                <div class="bg-white dark:bg-[#121418] border border-slate-200/60 dark:border-white/[0.06] rounded-2xl p-6 sm:p-8 hover:border-brand-300/50 dark:hover:border-brand-500/30 transition-all cursor-pointer group" onclick="window.location.href='/register-student'">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-emerald-50 dark:bg-emerald-900/20 flex items-center justify-center text-emerald-600 dark:text-emerald-400 shrink-0 group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-user-graduate text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-navy-900 dark:text-white khmer-text mb-1">ចុះឈ្មោះសិស្ស</h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400 khmer-text">សម្រាប់សិស្សថ្មីដែលចង់ចុះឈ្មោះចូលរៀននៅសាលា</p>
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end">
                        <span class="text-sm font-medium text-brand-600 dark:text-brand-400">បើកមើល → <i class="fa-solid fa-arrow-right ml-1 text-xs"></i></span>
                    </div>
                </div>

                <!-- Teacher Registration -->
                <div class="bg-white dark:bg-[#121418] border border-slate-200/60 dark:border-white/[0.06] rounded-2xl p-6 sm:p-8 hover:border-brand-300/50 dark:hover:border-brand-500/30 transition-all cursor-pointer group" onclick="window.location.href='/register-teacher'">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-blue-600 dark:text-blue-400 shrink-0 group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-chalkboard-user text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-navy-900 dark:text-white khmer-text mb-1">ចុះឈ្មោះគ្រូ</h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400 khmer-text">សម្រាប់លោកគ្រូ/អ្នកគ្រូដែលចង់ចុះឈ្មោះធ្វើការនៅសាលា</p>
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end">
                        <span class="text-sm font-medium text-brand-600 dark:text-brand-400">បើកមើល → <i class="fa-solid fa-arrow-right ml-1 text-xs"></i></span>
                    </div>
                </div>

                <!-- Parent Registration -->
                <div class="bg-white dark:bg-[#121418] border border-slate-200/60 dark:border-white/[0.06] rounded-2xl p-6 sm:p-8 hover:border-brand-300/50 dark:hover:border-brand-500/30 transition-all cursor-pointer group" onclick="window.location.href='/register-parent'">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-purple-50 dark:bg-purple-900/20 flex items-center justify-center text-purple-600 dark:text-purple-400 shrink-0 group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-users text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-navy-900 dark:text-white khmer-text mb-1">ចុះឈ្មោះអាណត្តិបណ្តុៈ</h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400 khmer-text">សម្រាប់មាតានិងបុត្ររបស់សិស្សានុសិស្ត័ភាព</p>
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end">
                        <span class="text-sm font-medium text-brand-600 dark:text-brand-400">បើកមើល → <i class="fa-solid fa-arrow-right ml-1 text-xs"></i></span>
                    </div>
                </div>
            </div>

            <div class="mt-10 sm:mt-12 pt-8 border-t border-slate-200/60 dark:border-white/[0.06] text-center">
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-4">
                    រួចហើយមានគណនីឬទេ?
                </p>
                <a href="/login" class="text-sm font-medium text-brand-600 dark:text-brand-400 hover:underline transition-colors">
                    ចូលប្រើប្រព័ន្ធ
                </a>
            </div>
        </div>
    </main>

    <footer class="border-t border-slate-200/70 dark:border-white/[0.06] bg-white/60 dark:bg-[#0D0F12]/60 backdrop-blur-md py-4 sm:py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-xs text-zinc-400 dark:text-zinc-500 text-center">
                &copy; 2026 Sala Portal &bull; {{ $school_name }}
            </p>
        </div>
    </footer>

</body>
</html>
