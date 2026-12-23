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
    <meta name="robots" content="noindex, nofollow">

    @php
        $sysSettings = \App\Models\SystemSetting::allSettings();
        $schoolName = $sysSettings['school_name'] ?? 'សាលារៀន ជំនាន់ថ្មី';
        $logoPath = $sysSettings['school_logo'] ?? '';
        $logoUrl = $logoPath ? (str_starts_with($logoPath, 'http') || str_starts_with($logoPath, 'data:') ? $logoPath : asset('storage/' . ltrim($logoPath, '/'))) : asset('images/logo.png');
    @endphp

    @php
        $classError = $errors->first('class_id');
        $nonClassErrorMessages = $errors->has('class_id')
            ? $errors->except('class_id')->all()
            : $errors->all();
    @endphp

    <title>ជ្រើសរើសថ្នាក់ | {{ $schoolName }}</title>
    <link rel="icon" type="image/png" href="{{ $logoUrl }}">

    <link rel="stylesheet" href="/fonts/kantumruy/kantumruy.css">
    <link rel="stylesheet" href="/fonts/fontawesome/all.min.css">

    @php
        $manifest = json_decode(file_get_contents(public_path('build/manifest.json')), true) ?? [];
        $viteCssFile = $manifest['resources/css/app.css']['file'] ?? 'assets/app.css';
    @endphp
    <link rel="stylesheet" href="/build/{{ $viteCssFile }}">

    <style>
        body { font-family: 'Kantumruy Pro', sans-serif; }
        input, button, select, textarea { font-family: inherit; }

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

        .dark select.form-select {
            background-color: #1e293b;
            color: #f1f5f9;
            border-color: rgba(255,255,255,0.08);
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2'><path stroke-linecap='round' stroke-linejoin='round' d='M6 9l6 6 6-6'/></svg>");
        }
        .dark option {
            background-color: #1e293b;
            color: #f1f5f9;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up { opacity: 0; animation: fadeUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards; }

        @media (prefers-reduced-motion: reduce) {
            .animate-fade-up { animation: none; opacity: 1; }
            html { scroll-behavior: auto; }
        }

        *:focus-visible { outline: 2px solid #2563eb; outline-offset: 2px; }
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-950 font-sans text-slate-800 dark:text-slate-100 antialiased selection:bg-blue-600 selection:text-white min-h-screen">

    <script>
        (function() {
            try {
                var stored = localStorage.getItem('theme');
                var dark = stored ? stored === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (dark) document.documentElement.classList.add('dark');
            } catch (e) {}
        })();
    </script>

    <div class="pointer-events-none fixed inset-0 z-0 overflow-hidden aria-hidden" aria-hidden="true">
        <div class="absolute -left-24 -top-24 h-72 w-72 rounded-full bg-blue-200/40 blur-3xl dark:bg-blue-500/10"></div>
        <div class="absolute -bottom-24 -right-24 h-72 w-72 rounded-full bg-slate-300/40 blur-3xl dark:bg-white/[0.04]"></div>
    </div>

    <main class="relative z-10 min-h-screen flex flex-col items-center justify-center px-4 py-8 sm:px-6 sm:py-12">

        <div class="w-full max-w-md">

            <div class="mb-5 flex flex-col items-center gap-2 text-center animate-fade-up">
                <div class="flex items-center gap-2.5">
                    <img
                        src="{{ $logoUrl }}"
                        alt="{{ $schoolName }}"
                        class="h-9 w-9 object-contain"
                        onerror="this.onerror=null;this.classList.add('hidden');document.getElementById('brand-fallback').classList.remove('hidden');"
                    >
                    <div id="brand-fallback" class="hidden h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                        <i class="fa-solid fa-graduation-cap text-lg"></i>
                    </div>
                    <span class="text-sm font-semibold tracking-tight text-zinc-700 dark:text-zinc-200">{{ $schoolName }}</span>
                </div>
            </div>

            @if (session('error') || count($nonClassErrorMessages) > 0)
                <div class="mb-4 flex items-start gap-3 rounded-xl border border-rose-200/80 bg-rose-50/90 p-3.5 text-xs font-medium text-rose-800 shadow-sm dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-200" role="alert">
                    <i class="fa-solid fa-circle-exclamation mt-0.5 shrink-0 text-base text-rose-600 dark:text-rose-400"></i>
                    <div class="flex-1 leading-relaxed">
                        @if (session('error'))
                            <div class="leading-relaxed">{{ session('error') }}</div>
                        @endif
                        @foreach ($nonClassErrorMessages as $message)
                            <div class="leading-relaxed">{{ $message }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <section class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-[0_1px_2px_rgba(15,23,42,0.04),0_12px_32px_-12px_rgba(15,23,42,0.12)] dark:border-white/10 dark:bg-[#16181D] dark:shadow-[0_1px_2px_rgba(0,0,0,0.4),0_12px_32px_-12px_rgba(0,0,0,0.6)] animate-fade-up">

                <div class="space-y-2.5 border-b border-slate-100 px-6 pb-5 text-center dark:border-white/10 sm:px-8 sm:pb-6">
                    <div class="inline-flex items-center gap-1.5 rounded-full border border-blue-200/70 bg-blue-50/80 px-3 py-1 text-[11px] font-semibold tracking-wide text-blue-700 dark:border-blue-400/20 dark:bg-blue-500/10 dark:text-blue-300">
                        <i class="fa-solid fa-user-plus text-[11px]"></i>
                        <span>ចុះឈ្មោះតាម Google &bull; REGISTER</span>
                    </div>
                    <h1 class="text-xl font-bold leading-tight tracking-tight text-zinc-900 dark:text-white sm:text-2xl font-khmer">
                        ជ្រើសរើសថ្នាក់រៀន
                    </h1>
                    <p class="text-sm leading-relaxed text-zinc-500 dark:text-zinc-400 font-khmer">
                        សូមជ្រើសរើសថ្នាក់ដែលអ្នកចង់ស្នើសុំចូលរៀន។ ប្រាក់សោកសម្បត្តិរបស់អ្នកនឹងត្រូវអនុម័តពីគណៈគ្រប់គ្រងសាលា។
                    </p>
                </div>

                <div class="space-y-6 px-5 py-6 sm:px-8 sm:py-7">

                    <div class="flex items-center gap-3.5 rounded-xl border border-slate-200/80 bg-zinc-50/80 p-3.5 dark:border-white/10 dark:bg-white/[0.04]">
                        <img
                            src="{{ $pending['avatar'] ?: asset('images/logo.png') }}"
                            alt="{{ $pending['name'] }}"
                            class="h-12 w-12 shrink-0 rounded-full object-cover ring-2 ring-white shadow-sm dark:ring-white/10"
                            onerror="this.onerror=null;this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\'><rect width=\'24\' height=\'24\' fill=\'%23eef2f7\'/><circle cx=\'12\' cy=\'9\' r=\'3.2\' fill=\'%2394a3b8\'/><path d=\'M5 20c0-3.5 3.1-6 7-6s7 2.5 7 6\' fill=\'%2394a3b8\'/></svg>';"
                        >
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold leading-tight text-zinc-900 dark:text-white font-khmer">{{ $pending['name'] }}</p>
                            <p class="mt-0.5 truncate text-xs text-zinc-500 dark:text-zinc-400">{{ $pending['email'] }}</p>
                            <div class="mt-1.5 flex items-center gap-1.5">
                                <i class="fa-brands fa-google text-[13px] text-[#4285F4]" aria-hidden="true"></i>
                                <span class="text-[11px] font-medium text-zinc-500 dark:text-zinc-400">Google account</span>
                            </div>
                        </div>
                    </div>

                    <form id="class-form" action="{{ route('google.complete-registration') }}" method="POST" class="space-y-4" novalidate>
                        @csrf

                        <div>
                            <div class="mb-2 flex items-center justify-between gap-3">
                                <label for="class_id" class="block text-sm font-semibold text-zinc-800 dark:text-zinc-200 font-khmer">
                                    <span>ថ្នាក់រៀន (Class)</span>
                                    <span class="text-rose-500" aria-hidden="true">*</span>
                                </label>
                                <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600 dark:bg-white/10 dark:text-slate-300">
                                    <i class="fa-solid fa-school text-[10px]" aria-hidden="true"></i>
                                    {{ $classes->count() }} ថ្នាក់
                                </span>
                            </div>

                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex w-11 items-center justify-center text-zinc-400 transition-colors duration-150 group-focus-within:text-blue-600 dark:text-zinc-500 dark:group-focus-within:text-blue-400" aria-hidden="true">
                                    <i class="fa-solid fa-school text-base"></i>
                                </span>
                                <select
                                    id="class_id"
                                    name="class_id"
                                    required
                                    autocomplete="off"
                                    aria-describedby="class-help class-feedback"
                                    aria-invalid="false"
                                    class="form-select h-12 w-full appearance-none rounded-xl border border-slate-200/90 bg-white pl-11 pr-11 text-sm font-medium text-zinc-900 shadow-sm transition-colors duration-150 hover:border-slate-300 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-white/10 dark:bg-zinc-900 dark:text-zinc-100 dark:hover:border-white/15"
                                >
                                    <option value="" selected disabled>— ជ្រើសរើសថ្នាក់រៀន —</option>
                                    @foreach ($classes as $class)
                                        <option value="{{ $class['id'] }}">{{ $class['label'] }}</option>
                                    @endforeach
                                </select>
                                <span class="pointer-events-none absolute inset-y-0 right-0 flex w-11 items-center justify-center text-zinc-400 dark:text-zinc-500" aria-hidden="true">
                                    <i class="fa-solid fa-chevron-down text-xs"></i>
                                </span>
                            </div>

                            <p id="class-help" class="mt-2 text-xs leading-relaxed text-zinc-500 dark:text-zinc-400 font-khmer">
                                ជ្រើសរើសថ្នាក់រៀនមួយដែលអ្នកចង់ស្នើសុំចូលរៀន។
                            </p>

                            <div id="class-feedback" class="mt-2 min-h-[1.25rem] text-xs font-medium" aria-live="polite">
                                <div id="class-summary" class="hidden items-center gap-2 text-emerald-700 dark:text-emerald-300">
                                    <i class="fa-solid fa-circle-check shrink-0" aria-hidden="true"></i>
                                    <span id="class-summary-text" class="truncate font-khmer"></span>
                                </div>
                                <div id="class-error" class="@if ($classError) flex @else hidden @endif items-center gap-2 text-rose-600 dark:text-rose-400" @if ($classError) role="alert" @endif>
                                    <i class="fa-solid fa-circle-exclamation shrink-0" aria-hidden="true"></i>
                                    <span id="class-error-text" class="font-khmer">{{ $classError }}</span>
                                </div>
                            </div>
                        </div>

                        <button
                            type="submit"
                            id="submit-btn"
                            class="group flex h-12 w-full items-center justify-center gap-2.5 rounded-xl bg-[#0071E3] px-5 text-sm font-semibold text-white shadow-sm transition-all duration-150 hover:bg-[#0077ED] hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 active:scale-[0.99] disabled:cursor-not-allowed disabled:opacity-60 disabled:shadow-none dark:focus-visible:ring-offset-[#16181D]"
                        >
                            <i id="submit-icon" class="fa-solid fa-paper-plane text-sm transition-transform duration-150 group-hover:translate-x-0.5" aria-hidden="true"></i>
                            <span class="tracking-wide">បញ្ជូនសំណើសុំចូលរៀន</span>
                        </button>

                        <div id="loading-indicator" class="hidden items-center justify-center gap-2.5 rounded-lg border border-blue-200/70 bg-blue-50/80 px-3.5 py-3 text-sm font-semibold text-blue-700 dark:border-blue-400/20 dark:bg-blue-500/10 dark:text-blue-300" role="status" aria-live="polite">
                            <i class="fa-solid fa-circle-notch fa-spin text-sm" aria-hidden="true"></i>
                            <span>កំពុងបញ្ជូនសំណើរ...</span>
                        </div>
                    </form>

                    <div class="border-t border-slate-100 pt-4 text-center dark:border-white/10">
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-zinc-500 transition-colors duration-150 hover:text-blue-600 dark:text-zinc-400 dark:hover:text-blue-400">
                            <i class="fa-solid fa-arrow-left text-[11px]" aria-hidden="true"></i>
                            ត្រឡប់ក្រោយការចូលប្រើប្រព័ន្ធ
                        </a>
                    </div>
                </div>
            </section>
        </div>

        <footer class="relative z-10 mt-8 text-center text-[11px] text-zinc-400 dark:text-zinc-500">
            Developed by <span class="font-semibold text-zinc-600 dark:text-zinc-400">Phy Sophavat</span>
        </footer>
    </main>

    <script>
        (function () {
            var form = document.getElementById('class-form');
            var btn = document.getElementById('submit-btn');
            var icon = document.getElementById('submit-icon');
            var indicator = document.getElementById('loading-indicator');
            var select = document.getElementById('class_id');
            var summary = document.getElementById('class-summary');
            var summaryText = document.getElementById('class-summary-text');
            var errorBox = document.getElementById('class-error');
            var errorText = document.getElementById('class-error-text');

            if (!form || !btn || !select) return;

            function setLoading(on) {
                btn.disabled = on;
                btn.classList.toggle('opacity-60', on);
                btn.classList.toggle('cursor-wait', on);
                btn.classList.toggle('pointer-events-none', on);
                form.setAttribute('aria-busy', on ? 'true' : 'false');
                if (indicator) {
                    indicator.classList.toggle('hidden', !on);
                    indicator.classList.toggle('flex', on);
                }
            }

            window.__showClassError = function (message) {
                if (!message) return;
                if (summary) summary.classList.add('hidden');
                if (errorText) errorText.textContent = message;
                if (errorBox) {
                    errorBox.classList.remove('hidden');
                    errorBox.classList.add('flex');
                }
                select.setAttribute('aria-invalid', 'true');
                select.classList.add('border-rose-400', 'dark:border-rose-500/60');
            };

            function clearFieldError() {
                if (errorBox) {
                    errorBox.classList.add('hidden');
                    errorBox.classList.remove('flex');
                }
                select.removeAttribute('aria-invalid');
                select.classList.remove('border-rose-400', 'dark:border-rose-500/60');
            }

            function updateSummary() {
                if (!summary || !summaryText) return;
                var option = select.selectedOptions && select.selectedOptions[0];
                if (select.value && option) {
                    summaryText.textContent = option.text;
                    summary.classList.remove('hidden');
                    summary.classList.add('flex');
                } else {
                    summary.classList.add('hidden');
                    summary.classList.remove('flex');
                }
            }

            select.addEventListener('change', function () {
                clearFieldError();
                updateSummary();
            });

            form.addEventListener('submit', function (e) {
                if (!select.value) {
                    e.preventDefault();
                    window.__showClassError('សូមជ្រើសរើសថ្នាក់រៀនមួយមុនបញ្ចូន។');
                    select.focus();
                    return;
                }

                e.preventDefault();
                clearFieldError();
                setLoading(true);

                // Submit natively after a short delay so the loading state is visible.
                // form.submit() bypasses this submit handler (avoids a loop).
                setTimeout(function () {
                    form.submit();
                }, 400);
            });
        })();
    </script>
</body>
</html>