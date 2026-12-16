<!DOCTYPE html>
<html lang="km">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: light)">
  <meta name="theme-color" content="#111827" media="(prefers-color-scheme: dark)">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <style>html{background-color:#ffffff}@media (prefers-color-scheme:dark){html{background-color:#111827}}body{padding-top:env(safe-area-inset-top)}</style>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @php
    $sysSettings = \App\Models\SystemSetting::allSettings();
    $schoolName = $sysSettings['school_name'] ?? 'សាលារៀន ជំនាន់ថ្មី';
    $schoolNameEn = $sysSettings['school_name_en'] ?? 'New Generation School';
    $logoPath = $sysSettings['school_logo'] ?? '';
    $logoUrl = $logoPath ? (str_starts_with($logoPath, 'http') || str_starts_with($logoPath, 'data:') ? $logoPath : asset('storage/' . ltrim($logoPath, '/'))) : asset('images/logo.png');
  @endphp
  <title>ចុះឈ្មោះសិស្សថ្មី | {{ $schoolName }}</title>
  <link rel="icon" type="image/png" href="{{ $logoUrl }}">
  <link rel="canonical" href="{{ url('/register-student') }}">

  <!-- Typography & Icons -->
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
    body { font-family: 'Kantumruy Pro', 'Inter', sans-serif; }
    input, select, textarea, button { font-family: inherit; }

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
    select:-webkit-autofill {
      -webkit-text-fill-color: #1e293b !important;
      -webkit-box-shadow: 0 0 0px 1000px #ffffff inset !important;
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
    .dark select:-webkit-autofill {
      -webkit-text-fill-color: #f1f5f9 !important;
      -webkit-box-shadow: 0 0 0px 1000px #16181D inset !important;
    }

    /* Focus visible for accessibility */
    *:focus-visible {
      outline: 2px solid #2563eb;
      outline-offset: 2px;
    }

    /* Smooth scroll */
    html { scroll-behavior: smooth; }

    /* Animations */
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(12px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-up { animation: fadeUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards; }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    .animate-fade-in { animation: fadeIn 0.3s ease-out forwards; }

    /* Radio card selection */
    .radio-card input[type="radio"] { display: none; }
    .radio-card { transition: all 0.2s ease; }
    .radio-card.selected {
      background-color: #eff6ff;
      border-color: #3b82f6;
      color: #1d4ed8;
    }
    .dark .radio-card.selected {
      background-color: rgba(59, 130, 246, 0.15);
      border-color: #3b82f6;
      color: #93c5fd;
    }
    .radio-card-male.selected { color: #1d4ed8; }
    .radio-card-female.selected { color: #db2777; }
    .dark .radio-card-male.selected { color: #93c5fd; }
    .dark .radio-card-female.selected { color: #f472b6; }

    /* Photo upload zone */
    .photo-dropzone { transition: all 0.2s ease; }
    .photo-dropzone.drag-over {
      background-color: #eff6ff;
      border-color: #3b82f6;
    }
    .dark .photo-dropzone.drag-over {
      background-color: rgba(59, 130, 246, 0.1);
      border-color: #3b82f6;
    }

    /* Input error/valid states */
    .input-error {
      border-color: #ef4444 !important;
      background-color: #fef2f2 !important;
      box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15) !important;
    }
    .dark .input-error {
      background-color: rgba(239, 68, 68, 0.15) !important;
      box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.2) !important;
    }
    .input-valid {
      border-color: #10b981 !important;
    }

    /* Select styling for dark mode */
    .dark select.form-select {
      background-color: #1e293b;
      color: #f1f5f9;
      border-color: rgba(255,255,255,0.08);
    }
    .dark select.form-select:focus {
      background-color: #1e293b;
      color: #f1f5f9;
    }
    .dark option {
      background-color: #1e293b;
      color: #f1f5f9;
    }
  </style>
</head>
<body class="bg-[#F5F5F7] dark:bg-[#0D0F12] font-sans text-slate-800 dark:text-slate-100 antialiased min-h-screen py-8 px-3 sm:px-6 flex flex-col items-center justify-start">

  <div class="w-full max-w-3xl my-2">

    <!-- Top Brand & Title -->
    <div class="text-center mb-6 animate-fade-up">
      <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 px-4 py-1.5 bg-white/90 dark:bg-[#1C1C1E]/90 backdrop-blur-xl rounded-full shadow-sm border border-zinc-200/70 dark:border-white/[0.08] mb-2.5 transition hover:border-blue-300 dark:hover:border-blue-800">
        @if(!empty($logoUrl))
          <img src="{{ $logoUrl }}" alt="Logo" class="w-6 h-6 object-contain rounded-lg ring-1 ring-zinc-200/70 dark:ring-white/10 shrink-0" onerror="this.onerror=null; this.src='/images/logo.png';">
        @else
          <div class="w-6 h-6 rounded-lg bg-gradient-to-tr from-blue-600 to-indigo-500 flex items-center justify-center text-white shadow-sm shrink-0 ring-1 ring-blue-500/20">
            <i class="fa-solid fa-graduation-cap text-xs"></i>
          </div>
        @endif
        <div class="min-w-0">
          <span class="text-xs sm:text-sm font-bold font-sans tracking-tight block leading-tight text-zinc-900 dark:text-white">portal sala</span>
          <span class="block text-[10px] text-zinc-500 dark:text-zinc-400 leading-tight truncate max-w-[160px] sm:max-w-none">{{ $schoolName }}</span>
        </div>
      </a>

      @if (session('registration_success'))
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-zinc-900 dark:text-white font-khmer">
          ប័ណ្ណទទួលពាក្យចុះឈ្មោះចូលរៀន
        </h1>
        <p class="text-xs sm:text-sm text-zinc-500 dark:text-zinc-400 mt-1 max-w-md mx-auto">
          ការចុះឈ្មោះរបស់អ្នកត្រូវបានកត់ត្រា និងកំពុងស្ថិតក្នុងដំណាក់កាលត្រួតពិនិត្យ
        </p>
      @else
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-zinc-900 dark:text-white font-khmer">
          ទម្រង់ចុះឈ្មោះសិស្សថ្មី
        </h1>
        <p class="text-xs sm:text-sm text-zinc-500 dark:text-zinc-400 mt-1 max-w-md mx-auto">
          សូមបំពេញព័ត៌មានខាងក្រោមតាមជំហាននីមួយៗ ដើម្បីស្នើសុំចុះឈ្មោះចូលរៀនក្នុងឆ្នាំសិក្សាថ្មី
        </p>
      @endif
    </div>

    @if (session('registration_success'))
      <!-- Success Confirmation Screen -->
      <div class="bg-white dark:bg-[#16181D] rounded-3xl shadow-xl border border-zinc-200/80 dark:border-white/[0.08] p-6 sm:p-10 text-center transition-all animate-fade-up relative overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-emerald-500 via-teal-500 to-blue-600"></div>

        <div class="relative w-20 h-20 mx-auto mb-4 flex items-center justify-center">
          <div class="absolute inset-0 rounded-full bg-emerald-100 dark:bg-emerald-900/30 animate-ping opacity-60"></div>
          <div class="w-16 h-16 rounded-full bg-gradient-to-tr from-emerald-600 to-teal-500 text-white flex items-center justify-center text-3xl shadow-lg shadow-emerald-500/30 relative z-10">
            <i class="fa-solid fa-check"></i>
          </div>
        </div>

        <div class="inline-flex items-center gap-1.5 px-3.5 py-1 bg-emerald-50/80 dark:bg-emerald-900/30 border border-emerald-200/80 dark:border-emerald-900/50 text-emerald-800 dark:text-emerald-200 text-xs font-bold rounded-full uppercase tracking-wider mb-2">
          <i class="fa-solid fa-circle-check text-emerald-600 dark:text-emerald-400"></i>
          <span>បញ្ជូនពាក្យស្នើសុំជោគជ័យ</span>
        </div>

        <h2 class="text-2xl sm:text-3xl font-bold text-zinc-900 dark:text-white tracking-tight mt-1 mb-2 font-khmer">
          ការចុះឈ្មោះត្រូវបានបញ្ជូនដោយជោគជ័យ!
        </h2>
        <p class="text-xs sm:text-sm text-zinc-500 dark:text-zinc-400 max-w-lg mx-auto mb-6 leading-relaxed font-khmer">
          សូមអរគុណ! ព័ត៌មានរបស់សិស្ស <strong>{{ session('registered_name') }}</strong> ត្រូវបានរក្សាទុកក្នុងប្រព័ន្ធរួចរាល់។
        </p>

        <!-- Summary Receipt Card -->
        <div class="bg-zinc-100/80 dark:bg-white/[0.04] border border-zinc-200/80 dark:border-white/[0.08] rounded-2xl p-4 sm:p-5 max-w-xl mx-auto text-left mb-4 space-y-3">
          <div class="flex items-center justify-between pb-2.5 border-b border-zinc-200/70 dark:border-white/[0.06] text-xs">
            <span class="text-zinc-500 dark:text-zinc-400 font-medium">លេខកូដពាក្យស្នើសុំ៖</span>
            <span class="font-bold text-blue-600 dark:text-blue-400 font-mono text-sm">#REG-{{ session('registered_id') ?? date('Ymd') . '-01' }}</span>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
            <div>
              <span class="text-zinc-500 dark:text-zinc-400 text-[11px] block">ឈ្មោះសិស្ស៖</span>
              <span class="font-bold text-zinc-900 dark:text-white text-xs block">{{ session('registered_name') ?? '---' }}</span>
            </div>
            <div>
              <span class="text-zinc-500 dark:text-zinc-400 text-[11px] block">ថ្នាក់ដែលស្នើសុំ៖</span>
              <span class="font-bold text-blue-600 dark:text-blue-400 text-xs block">ថ្នាក់ទី {{ session('registered_grade') ?? '---' }}</span>
            </div>
            <div>
              <span class="text-zinc-500 dark:text-zinc-400 text-[11px] block">លេខទូរស័ព្ទ៖</span>
              <span class="font-bold text-zinc-900 dark:text-white text-xs block font-mono">{{ session('registered_phone') ?? '---' }}</span>
            </div>
            <div>
              <span class="text-zinc-500 dark:text-zinc-400 text-[11px] block">អ៊ីមែលទំនាក់ទំនង៖</span>
              <span class="font-bold text-zinc-900 dark:text-white text-xs block font-mono break-all">{{ session('registered_email') ?? '---' }}</span>
            </div>
          </div>
        </div>

        @if (session('telegram_deep_link'))
        <!-- Telegram 1-Click Auto Connect Banner -->
        <div class="max-w-xl mx-auto mb-6 p-4 sm:p-5 bg-gradient-to-r from-sky-500/10 via-blue-500/10 to-indigo-500/10 dark:from-sky-500/5 dark:via-blue-500/5 dark:to-indigo-500/5 border-2 border-sky-400/40 dark:border-sky-400/30 rounded-2xl text-left shadow-sm">
          <div class="flex items-start gap-3 sm:gap-4">
            <div class="w-12 h-12 rounded-2xl bg-sky-500 text-white flex items-center justify-center text-2xl shadow-md shrink-0">
              <i class="fa-brands fa-telegram"></i>
            </div>
           
          </div>
        </div>
        @endif

        <!-- Action Buttons -->
        <div class="flex flex-wrap items-center justify-center gap-3">
          <a
            href="{{ route('login') }}"
            class="px-6 py-2.5 bg-blue-600 hover:bg-blue-500 active:scale-[0.98] text-white text-xs font-bold rounded-xl shadow-md shadow-blue-600/20 transition flex items-center gap-2"
          >
            <i class="fa-solid fa-arrow-right-to-bracket text-xs"></i>
            <span>ត្រឡប់ទៅទំព័រចូលប្រព័ន្ធ</span>
          </a>
          <a
            href="{{ route('public.register-student') }}"
            class="px-6 py-2.5 bg-zinc-100 hover:bg-zinc-200 dark:bg-white/[0.06] dark:hover:bg-white/[0.1] text-zinc-700 dark:text-zinc-200 text-xs font-bold rounded-xl transition flex items-center gap-2 border border-zinc-200/80 dark:border-white/[0.08]"
          >
            <i class="fa-solid fa-user-plus text-xs"></i>
            <span>ចុះឈ្មោះសិស្សថ្មីម្នាក់ទៀត</span>
          </a>
        </div>
      </div>
    @else
      <!-- Multi-step Registration Card -->
      <div class="bg-white dark:bg-[#16181D] rounded-3xl shadow-sm border border-zinc-200/80 dark:border-white/[0.08] overflow-hidden animate-fade-up">

        <!-- STEPPER PROGRESS BAR: Apple-Style Segmented (No redundant top ribbon) -->
        <div class="px-6 sm:px-10 pt-5 pb-4 border-b border-zinc-200/70 dark:border-white/[0.06] bg-zinc-50/50 dark:bg-white/[0.02] flex items-center justify-between">
          <span class="inline-flex items-center px-3 py-1 bg-blue-50/70 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 text-xs font-semibold rounded-full font-khmer whitespace-nowrap">ឆ្នាំសិក្សា ២០២៦</span>
          <div class="relative flex items-center justify-between max-w-lg mx-auto flex-1">
            <!-- Background connecting line -->
            <div class="absolute top-1/2 left-0 right-0 h-0.5 bg-zinc-200/70 dark:bg-white/[0.08] -translate-y-1/2 z-0"></div>
            <!-- Dynamic filled progress line -->
            <div id="step-progress-line" class="absolute top-1/2 left-0 h-0.5 bg-blue-600 -translate-y-1/2 transition-all duration-300 z-0" style="width: 0%;"></div>

            <!-- Step 1 -->
            <div class="step-nav-item relative z-10 flex flex-col items-center cursor-pointer" onclick="goToStep(1)" role="button" tabindex="0" aria-label="ជំហាន ១ ព័ត៌មានសិស្ស">
              <div id="step-circle-1" class="w-10 h-10 sm:w-11 sm:h-11 rounded-full flex items-center justify-center font-bold text-sm sm:text-base bg-blue-600 text-white ring-4 ring-blue-500/15 shadow-sm transition-all duration-200">
                1
              </div>
              <span id="step-label-1" class="text-[11px] sm:text-xs font-semibold text-blue-600 dark:text-blue-400 mt-2 whitespace-nowrap font-khmer">ព័ត៌មានសិស្ស</span>
            </div>

            <!-- Step 2 -->
            <div class="step-nav-item relative z-10 flex flex-col items-center cursor-pointer" onclick="goToStep(2)" role="button" tabindex="0" aria-label="ជំហាន ២ អាណាព្យាបាល">
              <div id="step-circle-2" class="w-10 h-10 sm:w-11 sm:h-11 rounded-full flex items-center justify-center font-bold text-sm sm:text-base bg-zinc-100 dark:bg-white/[0.06] text-zinc-400 dark:text-zinc-500 border border-zinc-200/80 dark:border-white/[0.08] shadow-sm transition-all duration-200">
                2
              </div>
              <span id="step-label-2" class="text-[11px] sm:text-xs font-medium text-zinc-400 dark:text-zinc-500 mt-2 whitespace-nowrap font-khmer">អាណាព្យាបាល</span>
            </div>

            <!-- Step 3 -->
            <div class="step-nav-item relative z-10 flex flex-col items-center cursor-pointer" onclick="goToStep(3)" role="button" tabindex="0" aria-label="ជំហាន ៣ ផ្ទៀងផ្ទាត់ & បញ្ជូន">
              <div id="step-circle-3" class="w-10 h-10 sm:w-11 sm:h-11 rounded-full flex items-center justify-center font-bold text-sm sm:text-base bg-zinc-100 dark:bg-white/[0.06] text-zinc-400 dark:text-zinc-500 border border-zinc-200/80 dark:border-white/[0.08] shadow-sm transition-all duration-200">
                3
              </div>
              <span id="step-label-3" class="text-[11px] sm:text-xs font-medium text-zinc-400 dark:text-zinc-500 mt-2 whitespace-nowrap font-khmer">ផ្ទៀងផ្ទាត់ & បញ្ជូន</span>
            </div>
          </div>
        </div>

        @if ($errors->any())
          <div class="p-4 mx-6 mt-6 bg-rose-50/80 dark:bg-rose-900/30 border border-rose-200/80 dark:border-rose-900/50 rounded-2xl text-rose-800 dark:text-rose-200 text-xs">
            <div class="flex items-center gap-2 font-bold mb-1">
              <i class="fa-solid fa-triangle-exclamation"></i>
              <span>សូមពិនិត្យព័ត៌មានឡើងវិញ៖</span>
            </div>
            <ul class="list-disc list-inside space-y-0.5">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form id="registration-form" action="{{ route('public.register-student.post') }}" method="POST" enctype="multipart/form-data" class="p-5 sm:p-8">
          @csrf

          <!-- Honeypot Field for Spam Bot Protection -->
          <div class="hidden" style="display:none !important;" aria-hidden="true">
            <label for="hp_website_trap">Leave this blank</label>
            <input type="text" name="hp_website_trap" id="hp_website_trap" tabindex="-1" autocomplete="off" value="" />
          </div>

          <!-- ============================================== -->
          <!-- STEP 1: STUDENT INFORMATION                   -->
          <!-- ============================================== -->
          <div id="step-pane-1" class="space-y-5 animate-fade-in">
            <!-- Section Header -->
            <div class="flex items-center justify-between pb-4 border-b border-zinc-200/70 dark:border-white/[0.06] mb-2">
              <div class="flex items-center gap-2.5">
                <span class="w-7 h-7 rounded-xl bg-blue-50/70 dark:bg-blue-500/15 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold text-xs font-khmer">១</span>
                <h2 class="text-base font-bold text-zinc-900 dark:text-white font-khmer">ព័ត៌មានផ្ទាល់ខ្លួនសិស្ស</h2>
              </div>
              <span class="inline-flex items-center px-3 py-1 bg-blue-50/70 dark:bg-blue-500/15 text-blue-600 dark:text-blue-400 text-xs font-semibold rounded-full font-khmer">ជំហាន ១ នៃ ៣</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <!-- Khmer Name -->
              <div>
                <label for="name_khmer" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 tracking-wide mb-1.5 font-khmer">
                  ឈ្មោះពេញជាភាសាខ្មែរ <span class="text-rose-500">*</span>
                </label>
                <div class="relative group">
                  <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-zinc-400 dark:text-zinc-500 group-focus-within:text-blue-500 transition-colors duration-200">
                    <i class="fa-solid fa-user text-sm"></i>
                  </span>
                  <input
                    type="text"
                    id="name_khmer"
                    name="name_khmer"
                    value="{{ old('name_khmer') }}"
                    placeholder="ឧ. សុខ សុភក្ត្រ"
                    class="w-full pl-10 pr-4 h-12 bg-zinc-100/80 dark:bg-white/[0.05] border border-zinc-200/80 dark:border-white/[0.08] focus:bg-white dark:focus:bg-zinc-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15 rounded-xl text-sm font-medium text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-500 transition-all shadow-sm"
                  />
                </div>
                <p id="error-name_khmer" class="hidden text-xs text-rose-500 mt-1.5 flex items-center gap-1 font-medium font-khmer">
                  <i class="fa-solid fa-circle-exclamation text-[11px]"></i>
                  <span>សូមបញ្ចូលឈ្មោះពេញជាភាសាខ្មែរ</span>
                </p>
              </div>

              <!-- Latin Name -->
              <div>
                <label for="name_latin" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 tracking-wide mb-1.5 font-khmer">
                  ឈ្មោះជាអក្សរឡាតាំង <span class="text-rose-500">*</span>
                </label>
                <div class="relative group">
                  <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-zinc-400 dark:text-zinc-500 group-focus-within:text-blue-500 transition-colors duration-200">
                    <i class="fa-solid fa-signature text-sm"></i>
                  </span>
                  <input
                    type="text"
                    id="name_latin"
                    name="name_latin"
                    value="{{ old('name_latin') }}"
                    placeholder="e.g. SOK SOPHEAK"
                    class="w-full pl-10 pr-4 h-12 bg-zinc-100/80 dark:bg-white/[0.05] border border-zinc-200/80 dark:border-white/[0.08] focus:bg-white dark:focus:bg-zinc-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15 rounded-xl text-sm font-medium text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-500 uppercase transition-all shadow-sm"
                  />
                </div>
                <p id="error-name_latin" class="hidden text-xs text-rose-500 mt-1.5 flex items-center gap-1 font-medium font-khmer">
                  <i class="fa-solid fa-circle-exclamation text-[11px]"></i>
                  <span>សូមបញ្ចូលឈ្មោះជាអក្សរឡាតាំង (A-Z)</span>
                </p>
              </div>

              <!-- Gender: Apple-Style Radio Cards -->
              <div>
                <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 tracking-wide mb-1.5 font-khmer">
                  ភេទ <span class="text-rose-500">*</span>
                </label>
                <div class="grid grid-cols-2 gap-3">
                  <label class="radio-card radio-card-male h-12 rounded-xl border bg-zinc-100/60 dark:bg-white/[0.04] border-zinc-200/80 dark:border-white/[0.08] flex items-center justify-center gap-2 cursor-pointer text-xs font-semibold text-zinc-700 dark:text-zinc-300 transition-all"
                    onclick="selectGender('male')"
                  >
                    <input type="radio" name="gender" value="male" {{ old('gender', 'male') === 'male' ? 'checked' : '' }} class="sr-only" id="gender-male" onchange="selectGender('male')">
                    <i class="fa-solid fa-mars text-blue-500"></i>
                    <span>ប្រុស</span>
                  </label>
                  <label class="radio-card radio-card-female h-12 rounded-xl border bg-zinc-100/60 dark:bg-white/[0.04] border-zinc-200/80 dark:border-white/[0.08] flex items-center justify-center gap-2 cursor-pointer text-xs font-semibold text-zinc-700 dark:text-zinc-300 transition-all"
                    onclick="selectGender('female')"
                  >
                    <input type="radio" name="gender" value="female" {{ old('gender') === 'female' ? 'checked' : '' }} class="sr-only" id="gender-female" onchange="selectGender('female')">
                    <i class="fa-solid fa-venus text-rose-500"></i>
                    <span>ស្រី</span>
                  </label>
                </div>
              </div>

              <!-- Date of Birth -->
              <div>
                <div class="flex items-center justify-between mb-1.5">
                  <label for="date_of_birth" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 tracking-wide font-khmer">
                    ថ្ងៃខែឆ្នាំកំណើត <span class="text-rose-500">*</span>
                  </label>
                  <span id="dob-age-badge" class="hidden text-[10px] font-bold px-2 py-0.5 rounded-full"></span>
                </div>
                <div class="relative group">
                  <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-zinc-400 dark:text-zinc-500 group-focus-within:text-blue-500 transition-colors duration-200">
                    <i class="fa-regular fa-calendar text-sm"></i>
                  </span>
                  <input
                    type="date"
                    id="date_of_birth"
                    name="date_of_birth"
                    max="{{ \Carbon\Carbon::now()->subYears(10)->format('Y-m-d') }}"
                    value="{{ old('date_of_birth') }}"
                    class="w-full pl-10 pr-4 h-12 bg-zinc-100/80 dark:bg-white/[0.05] border border-zinc-200/80 dark:border-white/[0.08] focus:bg-white dark:focus:bg-zinc-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15 rounded-xl text-sm font-medium text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-500 transition-all shadow-sm cursor-pointer"
                  />
                </div>
                <p id="error-date_of_birth" class="hidden text-xs text-rose-500 mt-1.5 flex items-center gap-1 font-medium font-khmer">
                  <i class="fa-solid fa-circle-exclamation text-[11px]"></i>
                  <span id="error-date_of_birth-text">សូមជ្រើសរើសថ្ងៃខែឆ្នាំកំណើត</span>
                </p>
                <p id="hint-date_of_birth" class="text-zinc-500 dark:text-zinc-400 text-[11px] mt-1.5 flex items-start gap-1.5 leading-relaxed font-khmer">
                  <i class="fa-solid fa-circle-info text-[10px] mt-0.5 shrink-0 text-zinc-400 dark:text-zinc-500"></i>
                  <span>សិស្សត្រូវមានអាយុយ៉ាងតិច ១០ ឆ្នាំឡើងទៅ (កើតនៅត្រឹម ឬមុនថ្ងៃទី {{ \Carbon\Carbon::now()->subYears(10)->format('d/m/Y') }})</span>
                </p>
              </div>

              <!-- Student Phone -->
              <div>
                <label for="phone" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 tracking-wide mb-1.5 font-khmer">
                  លេខទូរស័ព្ទសិស្ស <span class="text-rose-500">*</span>
                </label>
                <div class="relative group">
                  <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-zinc-400 dark:text-zinc-500 group-focus-within:text-blue-500 transition-colors duration-200">
                    <i class="fa-solid fa-phone text-sm"></i>
                  </span>
                  <input
                    type="tel"
                    id="phone"
                    name="phone"
                    value="{{ old('phone') }}"
                    placeholder="ឧ. 012 345 678"
                    class="w-full pl-10 pr-4 h-12 bg-zinc-100/80 dark:bg-white/[0.05] border border-zinc-200/80 dark:border-white/[0.08] focus:bg-white dark:focus:bg-zinc-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15 rounded-xl text-sm font-medium text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-500 transition-all shadow-sm font-mono"
                  />
                </div>
                <p class="text-zinc-500 dark:text-zinc-400 text-[11px] mt-1.5 flex items-start gap-1.5 leading-relaxed font-khmer">
                  <i class="fa-solid fa-circle-info text-blue-500 text-[10px] mt-0.5 shrink-0"></i>
                  <span>សូមបញ្ចូលលេខជាភាសាអង់គ្លេស (0-9) ឧ. 012345678 (កុំប្រើលេខខ្មែរ ០-៩)</span>
                </p>
                <p id="error-phone" class="hidden text-xs text-rose-500 mt-1.5 flex items-center gap-1 font-medium font-khmer">
                  <i class="fa-solid fa-circle-exclamation text-[11px]"></i>
                  <span>លេខទូរស័ព្ទមិនត្រឹមត្រូវ (សូមប្រើលេខជាភាសាអង់គ្លេស 0-9 ចាប់ផ្ដើមដោយលេខ 0 មាន 9 ទៅ 10 ខ្ទង់)</span>
                </p>
              </div>

              <!-- Student Email -->
              <div>
                <label for="email" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 tracking-wide mb-1.5 font-khmer">
                  អ៊ីមែលសិស្ស (សម្រាប់ផ្ញើគណនីចូលរៀន) <span class="text-rose-500">*</span>
                </label>
                <div class="relative group">
                  <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-zinc-400 dark:text-zinc-500 group-focus-within:text-blue-500 transition-colors duration-200">
                    <i class="fa-solid fa-envelope text-sm"></i>
                  </span>
                  <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="ឧ. student@example.com"
                    class="w-full pl-10 pr-4 h-12 bg-zinc-100/80 dark:bg-white/[0.05] border border-zinc-200/80 dark:border-white/[0.08] focus:bg-white dark:focus:bg-zinc-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15 rounded-xl text-sm font-medium text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-500 transition-all shadow-sm font-mono"
                  />
                </div>
                <p id="error-email" class="hidden text-xs text-rose-500 mt-1.5 flex items-center gap-1 font-medium font-khmer">
                  <i class="fa-solid fa-circle-exclamation text-[11px]"></i>
                  <span>សូមបញ្ចូលទម្រង់អ៊ីមែលឱ្យបានត្រឹមត្រូវ (ឧ. name@gmail.com)</span>
                </p>
              </div>

              <!-- Student ID Card (optional) -->
              <div>
                <label for="student_id_card" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 tracking-wide mb-1.5 flex items-center justify-between font-khmer">
                  <span>អត្តលេខសិស្ស (Student ID)</span>
                  <span class="text-xs text-zinc-400 dark:text-zinc-500 font-normal">(ប្រសិនបើមាន ឬទុកទំនេរ)</span>
                </label>
                <div class="relative group">
                  <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-zinc-400 dark:text-zinc-500 group-focus-within:text-blue-500 transition-colors duration-200">
                    <i class="fa-solid fa-id-badge text-sm"></i>
                  </span>
                  <input
                    type="text"
                    id="student_id_card"
                    name="student_id_card"
                    value="{{ old('student_id_card') }}"
                    placeholder="ឧ. 1234"
                    class="w-full pl-10 pr-4 h-12 bg-zinc-100/80 dark:bg-white/[0.05] border border-zinc-200/80 dark:border-white/[0.08] focus:bg-white dark:focus:bg-zinc-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15 rounded-xl text-sm font-medium text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-500 uppercase transition-all shadow-sm font-mono"
                  />
                </div>
              </div>

              <!-- Requested Grade -->
              <div>
                <label for="grade" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 tracking-wide mb-1.5 font-khmer">
                  កម្រិតថ្នាក់ដែលចង់ស្នើសុំចូលរៀន <span class="text-rose-500">*</span>
                </label>
                <div class="relative group">
                  <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-zinc-400 dark:text-zinc-500 group-focus-within:text-blue-500 transition-colors duration-200">
                    <i class="fa-solid fa-graduation-cap text-sm"></i>
                  </span>
                  <select
                    id="grade"
                    name="grade"
                    class="form-select w-full pl-10 pr-4 h-12 bg-zinc-100/80 dark:bg-white/[0.05] border border-zinc-200/80 dark:border-white/[0.08] focus:bg-white dark:focus:bg-zinc-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15 rounded-xl text-sm font-semibold text-zinc-900 dark:text-zinc-100 transition-all shadow-sm appearance-none cursor-pointer"
                  >
                    <option value="">-- សូមជ្រើសរើសថ្នាក់រៀន --</option>
                    @foreach ($classes as $cl)
                      <option value="{{ $cl }}" {{ old('grade') === $cl ? 'selected' : '' }}>
                        ថ្នាក់ {{ $cl }}
                      </option>
                    @endforeach
                  </select>
                </div>
                <p id="error-grade" class="hidden text-xs text-rose-500 mt-1.5 flex items-center gap-1 font-medium font-khmer">
                  <i class="fa-solid fa-circle-exclamation text-[11px]"></i>
                  <span>សូមជ្រើសរើសកម្រិតថ្នាក់ដែលចង់ចូលរៀន</span>
                </p>
              </div>

              <!-- Current Address -->
              <div class="sm:col-span-2">
                <label for="address" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 tracking-wide mb-1.5 font-khmer">
                  អាសយដ្ឋានបច្ចុប្បន្ន <span class="text-rose-500">*</span>
                </label>
                <div class="relative group">
                  <span class="absolute top-3 left-4 pointer-events-none text-zinc-400 dark:text-zinc-500 group-focus-within:text-blue-500 transition-colors duration-200">
                    <i class="fa-solid fa-location-dot text-sm"></i>
                  </span>
                  <textarea
                    id="address"
                    name="address"
                    rows="2"
                    placeholder="ផ្ទះលេខ ផ្លូវ ភូមិ ឃុំ/សង្កាត់ ក្រុង/ស្រុក/ខណ្ឌ ខេត្ត/រាជធានី"
                    class="w-full pl-10 pr-4 h-24 bg-zinc-100/80 dark:bg-white/[0.05] border border-zinc-200/80 dark:border-white/[0.08] focus:bg-white dark:focus:bg-zinc-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15 rounded-xl text-sm font-medium text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-500 transition-all shadow-sm resize-none"
                  >{{ old('address') }}</textarea>
                </div>
                <p id="error-address" class="hidden text-xs text-rose-500 mt-1.5 flex items-center gap-1 font-medium font-khmer">
                  <i class="fa-solid fa-circle-exclamation text-[11px]"></i>
                  <span>សូមបញ្ចូលអាសយដ្ឋានបច្ចុប្បន្ន</span>
                </p>
              </div>

              <!-- Photo Upload: Apple-Style Dropzone -->
              <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 tracking-wide mb-1.5 flex items-center justify-between font-khmer">
                  <span>រូបថតសិស្ស</span>
                  <span class="text-xs text-zinc-400 dark:text-zinc-500 font-normal">(មិនទាមទារជាចាំបាច់)</span>
                </label>
                <div
                  id="photo-dropzone"
                  class="photo-dropzone border-2 border-dashed border-zinc-300 dark:border-white/15 bg-zinc-50/80 dark:bg-white/[0.03] hover:bg-zinc-100/80 dark:hover:bg-white/[0.06] rounded-2xl p-4 flex items-center gap-4 cursor-pointer transition-colors"
                  role="button"
                  tabindex="0"
                  aria-label="ជ្រើសរើសរូបថតសិស្ស"
                >
                  <div id="photo-preview-box" class="w-16 h-16 sm:w-18 sm:h-18 rounded-xl bg-zinc-200/50 dark:bg-white/10 flex items-center justify-center text-zinc-400 dark:text-zinc-500 overflow-hidden flex-shrink-0 border border-zinc-200/80 dark:border-white/[0.08] relative">
                    <i class="fa-regular fa-image text-2xl sm:text-3xl" id="photo-placeholder-icon"></i>
                    <img id="photo-preview-img" src="" alt="រូបថតសិស្ស" class="w-full h-full object-cover hidden" />
                  </div>
                  <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2.5 mb-1.5">
                      <button
                        type="button"
                        id="photo-select-btn"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-blue-600 hover:bg-blue-500 active:scale-[0.98] text-white text-xs font-bold rounded-full shadow-sm shadow-blue-600/20 transition flex-shrink-0"
                      >
                        <i class="fa-solid fa-upload text-[10px]"></i>
                        <span>ជ្រើសរើសរូបថត</span>
                      </button>
                      <button
                        type="button"
                        id="photo-clear-btn"
                        class="hidden inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-zinc-100/80 dark:bg-white/[0.06] hover:bg-zinc-200/80 dark:hover:bg-white/[0.1] text-zinc-700 dark:text-zinc-300 text-xs font-bold rounded-full transition border border-zinc-200/80 dark:border-white/[0.08] flex-shrink-0"
                      >
                        <i class="fa-solid fa-xmark text-[10px]"></i>
                        <span>លុប</span>
                      </button>
                    </div>
                    <input
                      type="file"
                      id="photo-input"
                      name="photo"
                      accept="image/*"
                      class="sr-only"
                      aria-label="ជ្រើសរើសរូបថតសិស្ស"
                    />
                    <p class="text-[11px] text-zinc-500 dark:text-zinc-400 font-khmer">PNG, JPG, WebP (អតិបរមា 3MB)</p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Step 1 Navigation -->
            <div class="pt-4 border-t border-zinc-200/70 dark:border-white/[0.06] flex items-center justify-end">
              <button
                type="button"
                onclick="validateAndGoNext(1)"
                class="w-full sm:w-auto h-12 bg-blue-600 hover:bg-blue-500 active:scale-[0.99] text-white font-semibold rounded-xl shadow-md shadow-blue-600/20 transition flex items-center justify-center gap-2 cursor-pointer"
              >
                <span>បន្ទាប់៖ ព័ត៌មានអាណាព្យាបាល</span>
                <i class="fa-solid fa-arrow-right text-sm"></i>
              </button>
            </div>
          </div>

          <!-- ============================================== -->
          <!-- STEP 2: GUARDIAN INFORMATION                  -->
          <!-- ============================================== -->
          <div id="step-pane-2" class="space-y-5 hidden animate-fade-in">
            <!-- Section Header -->
            <div class="flex items-center justify-between pb-4 border-b border-zinc-200/70 dark:border-white/[0.06] mb-2">
              <div class="flex items-center gap-2.5">
                <span class="w-7 h-7 rounded-xl bg-blue-50/70 dark:bg-blue-500/15 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold text-xs font-khmer">២</span>
                <h2 class="text-base font-bold text-zinc-900 dark:text-white font-khmer">ព័ត៌មានឪពុកម្តាយ ឬអាណាព្យាបាល</h2>
              </div>
              <span class="inline-flex items-center px-3 py-1 bg-blue-50/70 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 text-xs font-semibold rounded-full font-khmer whitespace-nowrap">ជំហាន ២ នៃ ៣</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <!-- Father Name -->
              <div>
                <label for="father_name" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 tracking-wide mb-1.5 font-khmer">
                  ឈ្មោះឪពុក <span class="text-rose-500">*</span>
                </label>
                <div class="relative group">
                  <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-zinc-400 dark:text-zinc-500 group-focus-within:text-blue-500 transition-colors duration-200">
                    <i class="fa-solid fa-person text-sm"></i>
                  </span>
                  <input
                    type="text"
                    id="father_name"
                    name="father_name"
                    value="{{ old('father_name') }}"
                    placeholder="ឈ្មោះពេញរបស់ឪពុក"
                    class="w-full pl-10 pr-4 h-12 bg-zinc-100/80 dark:bg-white/[0.05] border border-zinc-200/80 dark:border-white/[0.08] focus:bg-white dark:focus:bg-zinc-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15 rounded-xl text-sm font-medium text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-500 transition-all shadow-sm"
                  />
                </div>
                <p id="error-father_name" class="hidden text-xs text-rose-500 mt-1.5 flex items-center gap-1 font-medium font-khmer">
                  <i class="fa-solid fa-circle-exclamation text-[11px]"></i>
                  <span>សូមបញ្ចូលឈ្មោះឪពុក</span>
                </p>
              </div>

              <!-- Mother Name -->
              <div>
                <label for="mother_name" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 tracking-wide mb-1.5 font-khmer">
                  ឈ្មោះម្តាយ <span class="text-rose-500">*</span>
                </label>
                <div class="relative group">
                  <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-zinc-400 dark:text-zinc-500 group-focus-within:text-blue-500 transition-colors duration-200">
                    <i class="fa-solid fa-person-dress text-sm"></i>
                  </span>
                  <input
                    type="text"
                    id="mother_name"
                    name="mother_name"
                    value="{{ old('mother_name') }}"
                    placeholder="ឈ្មោះពេញរបស់ម្តាយ"
                    class="w-full pl-10 pr-4 h-12 bg-zinc-100/80 dark:bg-white/[0.05] border border-zinc-200/80 dark:border-white/[0.08] focus:bg-white dark:focus:bg-zinc-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15 rounded-xl text-sm font-medium text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-500 transition-all shadow-sm"
                  />
                </div>
                <p id="error-mother_name" class="hidden text-xs text-rose-500 mt-1.5 flex items-center gap-1 font-medium font-khmer">
                  <i class="fa-solid fa-circle-exclamation text-[11px]"></i>
                  <span>សូមបញ្ចូលឈ្មោះម្តាយ</span>
                </p>
              </div>

              <!-- Guardian Phone -->
              <div class="sm:col-span-2">
                <label for="parent_phone" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 tracking-wide mb-1.5 font-khmer">
                  លេខទូរស័ព្ទអាណាព្យាបាល (ឪពុក ឬម្តាយ) <span class="text-rose-500">*</span>
                </label>
                <div class="relative group">
                  <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-zinc-400 dark:text-zinc-500 group-focus-within:text-blue-500 transition-colors duration-200">
                    <i class="fa-solid fa-phone-volume text-sm"></i>
                  </span>
                  <input
                    type="tel"
                    id="parent_phone"
                    name="parent_phone"
                    value="{{ old('parent_phone') }}"
                    placeholder="ឧ. 012 888 999"
                    class="w-full pl-10 pr-4 h-12 bg-zinc-100/80 dark:bg-white/[0.05] border border-zinc-200/80 dark:border-white/[0.08] focus:bg-white dark:focus:bg-zinc-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15 rounded-xl text-sm font-medium text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-500 transition-all shadow-sm font-mono"
                  />
                </div>
                <p class="text-zinc-500 dark:text-zinc-400 text-[11px] mt-1.5 flex items-start gap-1.5 leading-relaxed font-khmer">
                  <i class="fa-solid fa-circle-info text-blue-500 text-[10px] mt-0.5 shrink-0"></i>
                  <span>លេខទូរស័ព្ទទំនាក់ទំនងអាណាព្យាបាលណាមួយ (0-9) ចាប់ដោយ 0</span>
                </p>
                <!-- Telegram Alert Banner -->
                <div class="mt-3 p-4 bg-sky-50/70 dark:bg-sky-500/[0.07] border border-sky-200/70 dark:border-sky-400/20 rounded-2xl flex items-start gap-3">
                  <div class="w-9 h-9 rounded-xl bg-sky-500 text-white flex items-center justify-center text-lg shadow-sm shrink-0 mt-0.5">
                    <i class="fa-brands fa-telegram"></i>
                  </div>
                  <div class="flex-1 text-xs text-zinc-700 dark:text-zinc-300 leading-relaxed font-khmer">
                    <div class="flex items-center justify-between gap-2 mb-1">
                      <span class="font-bold text-sky-900 dark:text-sky-200">ភ្ជាប់ Telegram ទទួលដំណឹងវត្តមាន &amp; ច្បាប់</span>
                      <span class="whitespace-nowrap px-2.5 py-0.5 rounded-full bg-sky-500/15 text-sky-600 dark:text-sky-400 text-xs font-semibold">ស្វ័យប្រវត្តិ</span>
                    </div>
                    <p class="text-[11px] text-zinc-600 dark:text-zinc-400">
                      ក្រោយបញ្ចូលលេខទូរស័ព្ទរួច អ្នកអាចចុចប៊ូតុងខាងក្រោមដើម្បីបើក Telegram និងភ្ជាប់ស្វ័យប្រវត្តិ (Auto-Start)៖
                    </p>
                    <div class="mt-2.5">
                      <a
                        id="step2TelegramBtn"
                        href="https://t.me/SalaParentAlertBot"
                        target="_blank"
                        class="w-full h-11 bg-[#0088CC] hover:bg-[#0077B5] active:scale-[0.99] text-white font-semibold rounded-xl shadow-sm transition-all flex items-center justify-center gap-2"
                      >
                        <i class="fa-brands fa-telegram text-sm"></i>
                        <span id="step2TelegramText">បើក Telegram @SalaParentAlertBot</span>
                        <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i>
                      </a>
                    </div>
                  </div>
                </div>
                <p id="error-parent_phone" class="hidden text-xs text-rose-500 mt-1.5 flex items-center gap-1 font-medium font-khmer">
                  <i class="fa-solid fa-circle-exclamation text-[11px]"></i>
                  <span>លេខទូរស័ព្ទមិនត្រឹមត្រូវ (សូមប្រើលេខជាភាសាអង់គ្លេស 0-9 ចាប់ផ្ដើមដោយលេខ 0 មាន 9 ទៅ 10 ខ្ទង់)</span>
                </p>
              </div>

              <!-- Guardian Occupation -->
              <div>
                <label for="parent_occupation" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 tracking-wide mb-1.5 flex items-center justify-between font-khmer">
                  <span>មុខរបរឪពុកម្តាយ ឬអាណាព្យាបាល</span>
                  <span class="text-xs text-zinc-400 dark:text-zinc-500 font-normal">(មិនទាមទារជាចាំបាច់)</span>
                </label>
                <div class="relative group">
                  <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-zinc-400 dark:text-zinc-500 group-focus-within:text-blue-500 transition-colors duration-200">
                    <i class="fa-solid fa-briefcase text-sm"></i>
                  </span>
                  <input
                    type="text"
                    id="parent_occupation"
                    name="parent_occupation"
                    value="{{ old('parent_occupation') }}"
                    placeholder="ឧ. មន្ត្រីរាជការ, អាជីវករ, កសិករ"
                    class="w-full pl-10 pr-4 h-12 bg-zinc-100/80 dark:bg-white/[0.05] border border-zinc-200/80 dark:border-white/[0.08] focus:bg-white dark:focus:bg-zinc-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15 rounded-xl text-sm font-medium text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-500 transition-all shadow-sm"
                  />
                </div>
              </div>
            </div>

            <!-- Step 2 Navigation -->
            <div class="pt-4 border-t border-zinc-200/70 dark:border-white/[0.06] flex items-center justify-between gap-3">
              <button
                type="button"
                onclick="goToStep(1)"
                class="h-12 px-5 bg-zinc-100/80 dark:bg-white/[0.06] hover:bg-zinc-200/80 dark:hover:bg-white/[0.1] text-zinc-700 dark:text-zinc-200 text-xs font-bold rounded-xl transition flex items-center justify-center gap-2 cursor-pointer border border-zinc-200/80 dark:border-white/[0.08] whitespace-nowrap"
              >
                <i class="fa-solid fa-arrow-left text-sm"></i>
                <span>ត្រឡប់ក្រោយ</span>
              </button>
              <button
                type="button"
                onclick="validateAndGoNext(2)"
                class="w-full sm:w-auto h-12 bg-blue-600 hover:bg-blue-500 active:scale-[0.99] text-white font-semibold rounded-xl shadow-md shadow-blue-600/20 transition flex items-center justify-center gap-2 cursor-pointer"
              >
                <span>បន្ទាប់៖ ផ្ទៀងផ្ទាត់ & បញ្ជូន</span>
                <i class="fa-solid fa-arrow-right text-sm"></i>
              </button>
            </div>
          </div>

          <!-- ============================================== -->
          <!-- STEP 3: REVIEW & SUBMIT                       -->
          <!-- ============================================== -->
          <div id="step-pane-3" class="space-y-5 hidden animate-fade-in">
            <!-- Section Header -->
            <div class="flex items-center justify-between pb-4 border-b border-zinc-200/70 dark:border-white/[0.06] mb-2">
              <div class="flex items-center gap-2.5">
                <span class="w-7 h-7 rounded-xl bg-purple-50/70 dark:bg-purple-500/15 text-purple-600 dark:text-purple-400 flex items-center justify-center font-bold text-xs font-khmer">៣</span>
                <h2 class="text-base font-bold text-zinc-900 dark:text-white font-khmer">ផ្ទៀងផ្ទាត់ព័ត៌មាន និងបញ្ជូនពាក្យ</h2>
              </div>
              <span class="inline-flex items-center px-3 py-1 bg-purple-50/70 dark:bg-purple-500/15 text-purple-600 dark:text-purple-400 text-xs font-semibold rounded-full font-khmer">ជំហាន ៣ នៃ ៣</span>
            </div>

            <div class="p-4 bg-amber-50/70 dark:bg-amber-500/10 border border-amber-200/80 dark:border-amber-900/30 rounded-2xl text-xs text-amber-900 dark:text-amber-200 flex items-start gap-2.5">
              <i class="fa-solid fa-circle-info text-amber-600 dark:text-amber-400 text-sm mt-0.5 shrink-0"></i>
              <p class="font-khmer leading-relaxed">សូមពិនិត្យផ្ទៀងផ្ទាត់ព័ត៌មានខាងក្រោមឱ្យបានច្បាស់លាស់។ ប្រសិនបើមានចំណុចខុសឆ្គង លោកអ្នកអាចចុចប៊ូតុង <strong>«កែសម្រួល»</strong> ដើម្បីកែឡើងវិញបាន។</p>
            </div>

            <!-- Review Summary Cards -->
            <div class="space-y-4">
              <!-- Student Review Card -->
              <div class="bg-zinc-50/80 dark:bg-white/[0.03] border border-zinc-200/80 dark:border-white/[0.08] rounded-2xl overflow-hidden divide-y divide-zinc-200/60 dark:divide-white/[0.05]">
                <!-- Section Header -->
                <div class="px-4 py-3 border-b border-zinc-200/70 dark:border-white/[0.06] flex items-center justify-between">
                  <h3 class="text-xs font-semibold text-blue-600 dark:text-blue-400 uppercase tracking-wide flex items-center gap-1.5 font-khmer">
                    <i class="fa-solid fa-user-graduate text-sm"></i>
                    <span>ព័ត៌មានសិស្ស</span>
                  </h3>
                  <button type="button" onclick="goToStep(1)" class="bg-blue-50/70 dark:bg-blue-500/15 text-blue-600 dark:text-blue-400 text-xs font-semibold px-3 py-1 rounded-full hover:bg-blue-100 dark:hover:bg-blue-500/25 transition-colors flex items-center gap-1 whitespace-nowrap">
                    <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                    <span>កែសម្រួល</span>
                  </button>
                </div>
                <!-- Data Rows -->
                <div class="p-4 space-y-3">
                  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1.5 py-2">
                    <span class="text-xs text-zinc-500 dark:text-zinc-400 font-khmer">ឈ្មោះពេញ (ខ្មែរ / Latin)</span>
                    <span id="review-names" class="text-sm font-semibold text-zinc-900 dark:text-zinc-100 tabular-nums font-khmer text-right sm:text-left">---</span>
                  </div>
                  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1.5 py-2 border-t border-zinc-200/60 dark:border-white/[0.05]">
                    <span class="text-xs text-zinc-500 dark:text-zinc-400 font-khmer">ភេទ / ថ្ងៃខែឆ្នាំកំណើត</span>
                    <span id="review-gender-dob" class="text-sm font-semibold text-zinc-900 dark:text-zinc-100 tabular-nums font-khmer text-right sm:text-left">---</span>
                  </div>
                  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1.5 py-2 border-t border-zinc-200/60 dark:border-white/[0.05]">
                    <span class="text-xs text-zinc-500 dark:text-zinc-400 font-khmer">លេខទូរស័ព្ទ / អ៊ីមែល</span>
                    <span id="review-contact" class="text-sm font-semibold text-zinc-900 dark:text-zinc-100 tabular-nums font-mono text-right sm:text-left">---</span>
                  </div>
                  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1.5 py-2 border-t border-zinc-200/60 dark:border-white/[0.05]">
                    <span class="text-xs text-zinc-500 dark:text-zinc-400 font-khmer">ថ្នាក់ដែលស្នើសុំចូលរៀន</span>
                    <span id="review-grade" class="inline-flex px-2.5 py-0.5 bg-blue-500/10 text-blue-600 dark:text-blue-400 rounded-full text-xs font-semibold font-khmer text-right sm:text-left">---</span>
                  </div>
                  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1.5 py-2 border-t border-zinc-200/60 dark:border-white/[0.05]">
                    <span class="text-xs text-zinc-500 dark:text-zinc-400 font-khmer">អាសយដ្ឋានបច្ចុប្បន្ន</span>
                    <span id="review-address" class="text-sm font-medium text-zinc-700 dark:text-zinc-300 tabular-nums font-khmer text-right sm:text-left">---</span>
                  </div>
                </div>
              </div>

              <!-- Guardian Review Card -->
              <div class="bg-zinc-50/80 dark:bg-white/[0.03] border border-zinc-200/80 dark:border-white/[0.08] rounded-2xl overflow-hidden divide-y divide-zinc-200/60 dark:divide-white/[0.05]">
                <!-- Section Header -->
                <div class="px-4 py-3 border-b border-zinc-200/70 dark:border-white/[0.06] flex items-center justify-between">
                  <h3 class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 uppercase tracking-wide flex items-center gap-1.5 font-khmer">
                    <i class="fa-solid fa-people-roof text-sm"></i>
                    <span>ព័ត៌មានអាណាព្យាបាល</span>
                  </h3>
                  <button type="button" onclick="goToStep(2)" class="bg-emerald-50/70 dark:bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 text-xs font-semibold px-3 py-1 rounded-full hover:bg-emerald-100 dark:hover:bg-emerald-500/25 transition-colors flex items-center gap-1 whitespace-nowrap">
                    <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                    <span>កែសម្រួល</span>
                  </button>
                </div>
                <!-- Data Rows -->
                <div class="p-4 space-y-3">
                  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1.5 py-2">
                    <span class="text-xs text-zinc-500 dark:text-zinc-400 font-khmer">ឈ្មោះឪពុក</span>
                    <span id="review-father-name" class="text-sm font-semibold text-zinc-900 dark:text-zinc-100 tabular-nums font-khmer text-right sm:text-left">---</span>
                  </div>
                  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1.5 py-2 border-t border-zinc-200/60 dark:border-white/[0.05]">
                    <span class="text-xs text-zinc-500 dark:text-zinc-400 font-khmer">ឈ្មោះម្តាយ</span>
                    <span id="review-mother-name" class="text-sm font-semibold text-zinc-900 dark:text-zinc-100 tabular-nums font-khmer text-right sm:text-left">---</span>
                  </div>
                  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1.5 py-2 border-t border-zinc-200/60 dark:border-white/[0.05]">
                    <span class="text-xs text-zinc-500 dark:text-zinc-400 font-khmer">លេខទូរស័ព្ទអាណាព្យាបាល</span>
                    <span id="review-parent-phone" class="text-sm font-semibold text-zinc-900 dark:text-zinc-100 tabular-nums font-mono text-right sm:text-left">---</span>
                  </div>
                  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1.5 py-2 border-t border-zinc-200/60 dark:border-white/[0.05]">
                    <span class="text-xs text-zinc-500 dark:text-zinc-400 font-khmer">មុខរបរ</span>
                    <span id="review-parent-occ" class="text-sm font-semibold text-zinc-900 dark:text-zinc-100 tabular-nums font-khmer text-right sm:text-left">---</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Agreement Checkbox: Apple-Style Interactive Card -->
            <div class="bg-zinc-50/90 dark:bg-white/[0.04] border border-zinc-200/80 dark:border-white/[0.08] hover:border-blue-500/50 rounded-2xl p-4 flex items-start gap-3.5 cursor-pointer transition-colors">
              <input type="checkbox" id="terms_agree" required class="w-5 h-5 mt-0.5 rounded-md border-zinc-300 dark:border-white/20 text-blue-600 focus:ring-2 focus:ring-blue-500/25 cursor-pointer">
              <label for="terms_agree" class="flex-1 leading-relaxed text-sm text-zinc-700 dark:text-zinc-300 font-khmer cursor-pointer">
                ខ្ញុំសូមបញ្ជាក់ថាព័ត៌មានដែលបានបំពេញខាងលើទាំងអស់ពិតជាត្រឹមត្រូវពិតប្រាកដមែន ហើយយល់ព្រមគោរពតាមបទបញ្ជាផ្ទៃក្នុងរបស់សាលារៀន។
              </label>
            </div>

            <!-- Step 3 Navigation: Fixed Mobile Stacking -->
            <div class="pt-4 border-t border-zinc-200/70 dark:border-white/[0.06] flex flex-col-reverse sm:flex-row gap-3">
              <button
                type="button"
                onclick="goToStep(2)"
                class="w-full sm:w-auto h-12 px-5 bg-zinc-100/80 dark:bg-white/[0.06] hover:bg-zinc-200/80 dark:hover:bg-white/[0.1] text-zinc-700 dark:text-zinc-200 text-xs font-bold rounded-xl transition flex items-center justify-center gap-2 cursor-pointer border border-zinc-200/80 dark:border-white/[0.08] whitespace-nowrap"
              >
                <i class="fa-solid fa-arrow-left text-sm"></i>
                <span>ត្រឡប់ក្រោយ</span>
              </button>
              <button
                type="submit"
                id="submit-btn"
                class="w-full sm:flex-1 h-12 bg-blue-600 hover:bg-blue-500 active:scale-[0.99] text-white font-semibold rounded-xl shadow-md shadow-blue-600/20 flex items-center justify-center gap-2 whitespace-nowrap"
              >
                <i class="fa-solid fa-paper-plane text-sm"></i>
                <span>បញ្ជូនពាក្យចុះឈ្មោះជាផ្លូវការ</span>
              </button>
            </div>
          </div>

        </form>

      </div>
    @endif

    <!-- Footer -->
    <div class="text-center mt-6 text-xs text-zinc-500 dark:text-zinc-400">
      <p>&copy; {{ date('Y') }} {{ $schoolName }}. រក្សាសិទ្ធិគ្រប់យ៉ាង។</p>
    </div>

  </div>

  <!-- MULTI-STEP LOGIC & FORM VALIDATION SCRIPT -->
  <script>
    let currentStep = 1;

    // Elements
    const stepLine = document.getElementById('step-progress-line');
    const panes = [
      document.getElementById('step-pane-1'),
      document.getElementById('step-pane-2'),
      document.getElementById('step-pane-3')
    ];

    // Calculate Age helper
    function calculateStudentAge(birthDateStr) {
      if (!birthDateStr) return -1;
      const dob = new Date(birthDateStr);
      if (isNaN(dob.getTime())) return -1;
      const today = new Date();
      let age = today.getFullYear() - dob.getFullYear();
      const m = today.getMonth() - dob.getMonth();
      if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
        age--;
      }
      return age;
    }

    // Real-time Validation Rules
    const validators = {
      name_khmer: (val) => val.trim().length >= 2,
      name_latin: (val) => /^[a-zA-Z\s]{2,60}$/.test(val.trim()),
      date_of_birth: (val) => {
        if (!val || val.trim() === '') return false;
        const age = calculateStudentAge(val);
        return age >= 10;
      },
      phone: (val) => /^0[0-9]{8,9}$/.test(val.replace(/[\s-]/g, '')),
      email: (val) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val.trim()),
      grade: (val) => val.trim() !== '',
      address: (val) => val.trim().length >= 3,
      father_name: (val) => val.trim().length >= 2,
      mother_name: (val) => val.trim().length >= 2,
      parent_phone: (val) => /^0[0-9]{8,9}$/.test(val.replace(/[\s-]/g, ''))
    };

    function validateField(fieldId) {
      const input = document.getElementById(fieldId);
      const errorMsg = document.getElementById(`error-${fieldId}`);
      if (!input || !validators[fieldId]) return true;

      const isValid = validators[fieldId](input.value);

      if (fieldId === 'date_of_birth') {
        const errorText = document.getElementById('error-date_of_birth-text');
        const ageBadge = document.getElementById('dob-age-badge');
        const val = input.value ? input.value.trim() : '';
        if (!val) {
          if (errorText) errorText.textContent = 'សូមជ្រើសរើសថ្ងៃខែឆ្នាំកំណើត';
          if (ageBadge) ageBadge.classList.add('hidden');
        } else {
          const age = calculateStudentAge(val);
          if (age < 0) {
            if (errorText) errorText.textContent = 'ទម្រង់ថ្ងៃខែឆ្នាំកំណើតមិនត្រឹមត្រូវ';
            if (ageBadge) ageBadge.classList.add('hidden');
          } else if (age < 10) {
            if (errorText) errorText.textContent = `សិស្សត្រូវមានអាយុយ៉ាងតិច ១០ ឆ្នាំឡើងទៅ (បច្ចុប្បន្នទើបតែ ${age} ឆ្នាំប៉ុណ្ណោះ)`;
            if (ageBadge) {
              ageBadge.textContent = `អាយុ៖ ${age} ឆ្នាំ (មិនទាន់គ្រប់ ១០ ឆ្នាំ)`;
              ageBadge.className = 'text-[10px] font-bold px-2 py-0.5 rounded-full bg-rose-50/80 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 border border-rose-200/80 dark:border-rose-900/50';
              ageBadge.classList.remove('hidden');
            }
          } else {
            if (ageBadge) {
              ageBadge.textContent = `អាយុ៖ ${age} ឆ្នាំ ✓`;
              ageBadge.className = 'text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50/80 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 border border-emerald-200/80 dark:border-emerald-900/50';
              ageBadge.classList.remove('hidden');
            }
          }
        }
      }

      if (!isValid) {
        input.classList.add('input-error');
        input.classList.remove('input-valid');
        if (errorMsg) errorMsg.classList.remove('hidden');
      } else {
        input.classList.remove('input-error');
        input.classList.add('input-valid');
        if (errorMsg) errorMsg.classList.add('hidden');
      }
      return isValid;
    }

    // Gender Selection
    function selectGender(gender) {
      const maleRadio = document.getElementById('gender-male');
      const femaleRadio = document.getElementById('gender-female');
      const maleCard = maleRadio.closest('.radio-card');
      const femaleCard = femaleRadio.closest('.radio-card');

      if (gender === 'male') {
        maleRadio.checked = true;
        maleCard.classList.add('selected');
        femaleCard.classList.remove('selected');
      } else {
        femaleRadio.checked = true;
        femaleCard.classList.add('selected');
        maleCard.classList.remove('selected');
      }
      validateField('gender'); // validate gender field if needed
    }

    // Initialize gender selection on load
    document.addEventListener('DOMContentLoaded', () => {
      const checkedGender = document.querySelector('input[name="gender"]:checked');
      if (checkedGender) {
        selectGender(checkedGender.value);
      }
    });

    // Auto-convert Khmer numerals (០-៩) to English digits (0-9)
    function convertKhmerToLatinDigits(str) {
      if (!str) return str;
      const khmerDigits = ['០', '១', '២', '៣', '៤', '៥', '៦', '៧', '៨', '៩'];
      return str.split('').map(ch => {
        const idx = khmerDigits.indexOf(ch);
        return idx !== -1 ? String(idx) : ch;
      }).join('');
    }

    ['phone', 'parent_phone'].forEach(fieldId => {
      const el = document.getElementById(fieldId);
      if (el) {
        el.addEventListener('input', (e) => {
          const converted = convertKhmerToLatinDigits(e.target.value);
          if (converted !== e.target.value) {
            e.target.value = converted;
          }
        });
      }
    });

    // Real-Time Telegram Deep Link for Step 2
    const parentPhoneInput = document.getElementById('parent_phone');
    const step2TelegramBtn = document.getElementById('step2TelegramBtn');
    const step2TelegramText = document.getElementById('step2TelegramText');

    function updateTelegramDeepLink() {
      if (!parentPhoneInput || !step2TelegramBtn) return;
      const clean = parentPhoneInput.value.replace(/[^0-9]/g, '');
      if (clean && clean.length >= 8) {
        step2TelegramBtn.href = `https://t.me/SalaParentAlertBot?start=reg_${clean}`;
        if (step2TelegramText) {
          step2TelegramText.textContent = `🚀 បើក Telegram & ភ្ជាប់ (${clean})`;
        }
        step2TelegramBtn.classList.remove('bg-sky-600', 'hover:bg-sky-700');
        step2TelegramBtn.classList.add('bg-blue-600', 'hover:bg-blue-700', 'ring-2', 'ring-blue-400/40');
      } else {
        step2TelegramBtn.href = 'https://t.me/SalaParentAlertBot';
        if (step2TelegramText) {
          step2TelegramText.textContent = 'បើក Telegram @SalaParentAlertBot';
        }
        step2TelegramBtn.classList.add('bg-sky-600', 'hover:bg-sky-700');
        step2TelegramBtn.classList.remove('bg-blue-600', 'hover:bg-blue-700', 'ring-2', 'ring-blue-400/40');
      }
    }

    if (parentPhoneInput) {
      parentPhoneInput.addEventListener('input', updateTelegramDeepLink);
      parentPhoneInput.addEventListener('change', updateTelegramDeepLink);
      updateTelegramDeepLink();
    }

    // Photo Upload Dropzone
    const photoInput = document.getElementById('photo-input');
    const photoBox = document.getElementById('photo-preview-box');
    const photoImg = document.getElementById('photo-preview-img');
    const photoPlaceholderIcon = document.getElementById('photo-placeholder-icon');
    const photoClearBtn = document.getElementById('photo-clear-btn');
    const dropzone = document.getElementById('photo-dropzone');

    function updatePhotoPreview(file) {
      if (file) {
        const reader = new FileReader();
        reader.onload = function(evt) {
          photoImg.src = evt.target.result;
          photoImg.classList.remove('hidden');
          photoPlaceholderIcon.classList.add('hidden');
          photoClearBtn.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
      } else {
        photoImg.src = '';
        photoImg.classList.add('hidden');
        photoPlaceholderIcon.classList.remove('hidden');
        photoClearBtn.classList.add('hidden');
      }
    }

    if (photoInput && photoBox) {
      photoInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
          if (file.size > 3 * 1024 * 1024) {
            alert('ឯកសារធំពេកជាង 3MB សូមជ្រើសរើសឯកសារតិចជាងនេះ');
            photoInput.value = '';
            return;
          }
          updatePhotoPreview(file);
        }
      });

      // Click dropzone to open file picker
      dropzone.addEventListener('click', (e) => {
        if (e.target === photoClearBtn || e.target.closest('#photo-clear-btn') || e.target === photoInput) return;
        photoInput.click();
      });

      // Drag and drop
      dropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropzone.classList.add('drag-over');
      });
      dropzone.addEventListener('dragleave', (e) => {
        e.preventDefault();
        dropzone.classList.remove('drag-over');
      });
      dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.classList.remove('drag-over');
        const file = e.dataTransfer.files[0];
        if (file && file.type.startsWith('image/')) {
          if (file.size > 3 * 1024 * 1024) {
            alert('ឯកសារធំពេកជាង 3MB សូមជ្រើសរើសឯកសារតិចជាងនេះ');
            return;
          }
          photoInput.files = e.dataTransfer.files;
          updatePhotoPreview(file);
        }
      });

      // Clear button
      photoClearBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        photoInput.value = '';
        updatePhotoPreview(null);
      });
    }

    // Keyboard accessibility for dropzone
    dropzone.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        photoInput.click();
      }
    });

    // Attach real-time input listeners
    Object.keys(validators).forEach(fieldId => {
      const el = document.getElementById(fieldId);
      if (el) {
        el.addEventListener('input', () => validateField(fieldId));
        el.addEventListener('blur', () => validateField(fieldId));
      }
    });

    // Step 1 Validation
    function validateStep1() {
      const fields = ['name_khmer', 'name_latin', 'date_of_birth', 'phone', 'email', 'grade', 'address'];
      let allValid = true;
      let firstInvalid = null;

      fields.forEach(field => {
        const ok = validateField(field);
        if (!ok && allValid) {
          allValid = false;
          firstInvalid = document.getElementById(field);
        }
      });

      // Gender validation
      const genderRadio = document.querySelector('input[name="gender"]:checked');
      if (!genderRadio) {
        allValid = false;
        if (!firstInvalid) firstInvalid = document.querySelector('.radio-card');
      }

      if (firstInvalid) {
        firstInvalid.focus();
      }
      return allValid;
    }

    // Step 2 Validation
    function validateStep2() {
      const fields = ['father_name', 'mother_name', 'parent_phone'];
      let allValid = true;
      let firstInvalid = null;

      fields.forEach(field => {
        const ok = validateField(field);
        if (!ok && allValid) {
          allValid = false;
          firstInvalid = document.getElementById(field);
        }
      });

      if (firstInvalid) {
        firstInvalid.focus();
      }
      return allValid;
    }

    function validateAndGoNext(fromStep) {
      if (fromStep === 1) {
        if (validateStep1()) {
          goToStep(2);
        }
      } else if (fromStep === 2) {
        if (validateStep2()) {
          updateReviewSummary();
          goToStep(3);
        }
      }
    }

    function goToStep(step) {
      // Prevent skipping ahead without validating previous steps
      if (step === 2 && !validateStep1()) return;
      if (step === 3 && (!validateStep1() || !validateStep2())) return;

      currentStep = step;

      // Update Panes Visibility
      panes.forEach((pane, idx) => {
        if (pane) {
          if (idx + 1 === step) {
            pane.classList.remove('hidden');
          } else {
            pane.classList.add('hidden');
          }
        }
      });

      // Update Stepper Progress Line
      if (stepLine) {
        const progressPercentages = { 1: '0%', 2: '50%', 3: '100%' };
        stepLine.style.width = progressPercentages[step] || '0%';
      }

      // Update Step Circles & Labels
      for (let i = 1; i <= 3; i++) {
        const circle = document.getElementById(`step-circle-${i}`);
        const label = document.getElementById(`step-label-${i}`);

        if (i < step) {
          // Completed step
          circle.className = 'w-10 h-10 sm:w-11 sm:h-11 rounded-full flex items-center justify-center font-bold text-sm sm:text-base bg-emerald-500 text-white shadow-sm transition-all duration-200';
          circle.innerHTML = '<i class="fa-solid fa-check text-sm"></i>';
          label.className = 'text-[11px] sm:text-xs font-semibold text-emerald-600 dark:text-emerald-400 mt-2 whitespace-nowrap font-khmer';
        } else if (i === step) {
          // Active step
          circle.className = 'w-10 h-10 sm:w-11 sm:h-11 rounded-full flex items-center justify-center font-bold text-sm sm:text-base bg-blue-600 text-white ring-4 ring-blue-500/15 shadow-sm transition-all duration-200';
          circle.innerHTML = `${i}`;
          label.className = 'text-[11px] sm:text-xs font-semibold text-blue-600 dark:text-blue-400 mt-2 whitespace-nowrap font-khmer';
        } else {
          // Inactive upcoming step
          circle.className = 'w-10 h-10 sm:w-11 sm:h-11 rounded-full flex items-center justify-center font-bold text-sm sm:text-base bg-zinc-100 dark:bg-white/[0.06] text-zinc-400 dark:text-zinc-500 border border-zinc-200/80 dark:border-white/[0.08] shadow-sm transition-all duration-200';
          circle.innerHTML = `${i}`;
          label.className = 'text-[11px] sm:text-xs font-medium text-zinc-400 dark:text-zinc-500 mt-2 whitespace-nowrap font-khmer';
        }
      }

      // Scroll smoothly to top of form
      window.scrollTo({ top: 120, behavior: 'smooth' });
    }

    // Update Step 3 Review Screen with filled values
    function updateReviewSummary() {
      const getVal = (id) => document.getElementById(id)?.value || '---';
      const gender = document.querySelector('input[name="gender"]:checked')?.value === 'female' ? 'ស្រី' : 'ប្រុស';

      const revNames = document.getElementById('review-names');
      if (revNames) revNames.textContent = `${getVal('name_khmer')} (${getVal('name_latin').toUpperCase()})`;

      const revGenderDob = document.getElementById('review-gender-dob');
      if (revGenderDob) revGenderDob.textContent = `${gender} • ${getVal('date_of_birth')}`;

      const revContact = document.getElementById('review-contact');
      if (revContact) revContact.textContent = `${getVal('phone')} • ${getVal('email')}`;

      const revGrade = document.getElementById('review-grade');
      if (revGrade) revGrade.textContent = `ថ្នាក់ទី ${getVal('grade')}`;

      const revAddress = document.getElementById('review-address');
      if (revAddress) revAddress.textContent = getVal('address');

      const revFatherName = document.getElementById('review-father-name');
      if (revFatherName) revFatherName.textContent = getVal('father_name');

      const revMotherName = document.getElementById('review-mother-name');
      if (revMotherName) revMotherName.textContent = getVal('mother_name');

      const revParentPhone = document.getElementById('review-parent-phone');
      if (revParentPhone) revParentPhone.textContent = getVal('parent_phone');

      const revParentOcc = document.getElementById('review-parent-occ');
      if (revParentOcc) revParentOcc.textContent = getVal('parent_occupation') || 'ទូទៅ';
    }

    // Form Submit Loading Feedback
    const regForm = document.getElementById('registration-form');
    const submitBtn = document.getElementById('submit-btn');
    if (regForm && submitBtn) {
      regForm.addEventListener('submit', function() {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-sm"></i><span>កំពុងបញ្ជូនទិន្នន័យ...</span>';
      });
    }
  </script>
</body>
</html>