<!DOCTYPE html>
<html lang="km">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: light)">
  <meta name="theme-color" content="#18181B" media="(prefers-color-scheme: dark)">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <style>html{background-color:#f8fafc}@media (prefers-color-scheme:dark){html{background-color:#0D0F12}}body{padding-top:env(safe-area-inset-top)}</style>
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
      outline: 2px solid #3b82f6;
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

    /* Radio card selection (JS references .radio-card) */
    .radio-card input[type="radio"] { display: none; }
    .radio-card { transition: all 0.2s ease; }
    .radio-card.selected {
      background-color: #ffffff;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
      color: #2563eb;
    }

    /* Photo upload zone (JS references .photo-dropzone, .drag-over) */
    .photo-dropzone { transition: all 0.2s ease; }
    .photo-dropzone.drag-over {
      border-color: #60a5fa;
      background-color: #eff6ff;
    }

    /* Input error states */
    .input-error {
      border-color: #ef4444 !important;
      box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15) !important;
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
<body class="bg-slate-50 text-slate-900 antialiased min-h-screen flex items-center justify-center p-3 sm:p-4">

  <div class="w-full max-w-3xl bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden flex flex-col">

    @if (session('registration_success'))
      <!-- Success Confirmation Screen -->
      <div class="p-6 sm:p-8 text-center animate-fade-up">
        <div class="relative w-16 h-16 mx-auto mb-4 flex items-center justify-center">
          <div class="absolute inset-0 rounded-full bg-emerald-100/30 animate-ping opacity-60"></div>
          <div class="w-12 h-12 rounded-full bg-emerald-500 text-white flex items-center justify-center text-3xl shadow-lg shadow-emerald-500/30 relative z-10">
            <i class="fa-solid fa-check"></i>
          </div>
        </div>

        <div class="inline-flex items-center gap-1.5 px-3.5 py-1 bg-emerald-50 border border-emerald-200/60 text-emerald-700 text-xs font-bold rounded-full uppercase tracking-wider mb-3">
          <i class="fa-solid fa-circle-check text-emerald-600"></i>
          <span>បញ្ជូនពាក្យស្នើសុំជោគជ័យ</span>
        </div>

        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight mb-2 font-khmer">
          ការចុះឈ្មោះត្រូវបានបញ្ជូនដោយជោគជ័យ!
        </h2>
        <p class="text-slate-600 text-sm max-w-lg mx-auto mb-6 leading-relaxed font-khmer">
          សូមអរគុណ! ព័ត៌មានរបស់សិស្ស <strong>{{ session('registered_name') }}</strong> ត្រូវបានរក្សាទុកក្នុងប្រព័ន្ធរួចរាល់។
        </p>

        <!-- Summary Receipt Card -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 sm:p-5 max-w-xl mx-auto text-left mb-6 space-y-3">
          <div class="flex items-center justify-between pb-2.5 border-b border-slate-200 text-[11px]">
            <span class="text-slate-500 font-medium">លេខកូដពាក្យស្នើសុំ៖</span>
            <span class="font-bold text-blue-600 font-mono text-sm">#REG-{{ session('registered_id') ?? date('Ymd') . '-01' }}</span>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
            <div>
              <span class="text-slate-500 text-[11px] block">ឈ្មោះសិស្ស៖</span>
              <span class="font-bold text-slate-900 text-xs block">{{ session('registered_name') ?? '---' }}</span>
            </div>
            <div>
              <span class="text-slate-500 text-[11px] block">ថ្នាក់ដែលស្នើសុំ៖</span>
              <span class="font-bold text-blue-600 text-xs block">ថ្នាក់ទី {{ session('registered_grade') ?? '---' }}</span>
            </div>
            <div>
              <span class="text-slate-500 text-[11px] block">លេខទូរស័ព្ទ៖</span>
              <span class="font-bold text-slate-900 text-xs block font-mono">{{ session('registered_phone') ?? '---' }}</span>
            </div>
            <div>
              <span class="text-slate-500 text-[11px] block">អ៊ីមែលទំនាក់ទំនង៖</span>
              <span class="font-bold text-slate-900 text-xs block font-mono break-all">{{ session('registered_email') ?? '---' }}</span>
            </div>
          </div>
        </div>

        @if (session('telegram_deep_link'))
        <!-- Telegram 1-Click Auto Connect Banner -->
        <div class="max-w-xl mx-auto mb-6 p-4 sm:p-5 bg-slate-50 border border-slate-200 rounded-xl text-left shadow-sm">
          <div class="flex items-start gap-3 sm:gap-4">
            <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center text-2xl shadow-md shrink-0">
              <i class="fa-brands fa-telegram"></i>
            </div>
            <div class="flex-1">
              <h4 class="font-bold text-slate-900 text-sm mb-1 font-khmer">ភ្ជាប់ Telegram ទទួលដំណឹងវត្តមាន</h4>
              <p class="text-slate-600 text-[12px] font-khmer">បើក Telegram ដើម្បីទទួលការអាវុគ្រប់ជាសុខភាពនិងការកំណត់អ្នកនិងមេឃរុញ្ញ</p>
            </div>
            <a
              href="{{ session('telegram_deep_link') }}"
              target="_blank"
              class="mt-3 sm:mt-0 w-full sm:w-auto px-6 py-2.5 bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium rounded-full transition flex items-center justify-center gap-2"
            >
              <i class="fa-brands fa-telegram text-sm"></i>
              <span>បើក Telegram</span>
            </a>
          </div>
        </div>
        @endif

        <!-- Action Buttons -->
        <div class="flex flex-wrap items-center justify-center gap-3 pt-4">
          <a
            href="{{ route('login') }}"
            class="px-6 py-2.5 bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold rounded-full transition flex items-center gap-2 whitespace-nowrap"
          >
            <span>ត្រឡប់ទៅទំព័រចូលប្រព័ន្នះ</span>
          </a>
          <a
            href="{{ route('public.register-student') }}"
            class="px-6 py-2.5 text-slate-600 hover:text-slate-900 text-sm font-medium rounded-full transition flex items-center gap-2 whitespace-nowrap"
          >
            <span>ចុះឈ្មោះសិស្សថ្មីម្នាក់ទៀត</span>
          </a>
        </div>
      </div>
    @else
      <!-- Multi-step Registration Card -->
      <div class="bg-white p-5 sm:p-7 overflow-hidden animate-fade-up flex flex-col">

        <!-- Header -->
        <div class="text-center mb-4 sm:mb-6">
          <h1 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight font-khmer mb-1">ចុះឈ្មោះសិស្សថ្មី</h1>
          <p class="text-slate-500 text-xs sm:text-sm font-khmer">ឆ្នាំសិក្សា ២០២៦</p>
        </div>

        <!-- STEPPER -->
        <div class="relative px-3 sm:px-4 pt-2 sm:pt-4 pb-4 sm:pb-6 border-b border-slate-200 flex items-center justify-between max-w-md mx-auto">
          <!-- Background connecting line -->
          <div class="absolute top-1/2 left-0 right-0 h-0.5 bg-slate-200 -translate-y-1/2 -z-10"></div>
          <!-- Dynamic filled progress line -->
          <div id="step-progress-line" class="absolute top-1/2 left-0 h-0.5 bg-blue-600 -translate-y-1/2 -z-10 transition-all duration-500 ease-out" style="width: 0%;"></div>

          <!-- Step 1 -->
          <div class="step-nav-item relative z-10 flex flex-col items-center cursor-pointer" onclick="goToStep(1)" role="button" tabindex="0" aria-label="ជំហាន ១ សិស្ស">
            <div id="step-circle-1" class="w-9 h-9 sm:w-10 sm:h-10 rounded-full flex items-center justify-center font-bold text-xs sm:text-sm bg-blue-600 text-white shadow-sm ring-4 ring-blue-100 scale-105 transition-all duration-300 ease-out">1</div>
            <span id="step-label-1" class="text-xs sm:text-sm font-bold text-blue-600 mt-2 whitespace-nowrap font-khmer">សិស្ស</span>
          </div>

          <!-- Step 2 -->
          <div class="step-nav-item relative z-10 flex flex-col items-center cursor-pointer" onclick="goToStep(2)" role="button" tabindex="0" aria-label="ជំហាន ២ អាណាព្យាបាល">
            <div id="step-circle-2" class="w-9 h-9 sm:w-10 sm:h-10 rounded-full flex items-center justify-center font-bold text-xs sm:text-sm bg-white text-slate-400 border-2 border-slate-200 shadow-sm transition-all duration-300 ease-out">2</div>
            <span id="step-label-2" class="text-xs sm:text-sm font-medium text-slate-500 mt-2 whitespace-nowrap font-khmer">អាណាព្យាបាល</span>
          </div>

          <!-- Step 3 -->
          <div class="step-nav-item relative z-10 flex flex-col items-center cursor-pointer" onclick="goToStep(3)" role="button" tabindex="0" aria-label="ជំហាន ៣ ផ្ទៀងផ្ទាត់">
            <div id="step-circle-3" class="w-9 h-9 sm:w-10 sm:h-10 rounded-full flex items-center justify-center font-bold text-xs sm:text-sm bg-white text-slate-400 border-2 border-slate-200 shadow-sm transition-all duration-300 ease-out">3</div>
            <span id="step-label-3" class="text-xs sm:text-sm font-medium text-slate-500 mt-2 whitespace-nowrap font-khmer">ផ្ទៀងផ្ទាត់</span>
          </div>
        </div>

        @if ($errors->any())
          <div class="p-4 mx-4 sm:mx-6 mt-4 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 text-xs">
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

        <form id="registration-form" action="{{ route('public.register-student.post') }}" method="POST" enctype="multipart/form-data" class="flex-1 p-4 sm:p-6">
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
            <div class="flex items-center justify-between pb-2 sm:pb-3 border-b border-slate-100 mb-3">
              <div class="flex items-center gap-2">
                <span class="w-6 h-6 sm:w-7 sm:h-7 rounded-lg bg-blue-600/10 text-blue-600 flex items-center justify-center font-bold text-[10px] sm:text-xs font-khmer">១</span>
                <h2 class="text-sm sm:text-base font-bold text-slate-900 font-khmer">ព័ត៌មានផ្ទាល់ខ្លួនសិស្ស</h2>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-5">
              <!-- Khmer Name -->
              <div class="md:col-span-1">
                <label for="name_khmer" class="block text-[11px] sm:text-xs font-semibold text-slate-600 tracking-wide mb-1 font-khmer">
                  ឈ្មោះពេញ (ខ្មែរ) <span class="text-rose-500">*</span>
                </label>
                <input
                  type="text"
                  id="name_khmer"
                  name="name_khmer"
                  value="{{ old('name_khmer') }}"
                  placeholder="សុខ សុភក្ត្រ"
                  class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none transition placeholder:text-slate-400"
                />
                <p id="error-name_khmer" class="hidden text-[10px] sm:text-xs text-rose-500 mt-1 font-medium font-khmer">
                  សូមបញ្ចូលឈ្មោះពេញជាភាសាខ្មែរ
                </p>
              </div>

              <!-- Latin Name -->
              <div class="md:col-span-1">
                <label for="name_latin" class="block text-[11px] sm:text-xs font-semibold text-slate-600 tracking-wide mb-1 font-khmer">
                  ឈ្មោះជាអក្សរឡាតាំង <span class="text-rose-500">*</span>
                </label>
                <input
                  type="text"
                  id="name_latin"
                  name="name_latin"
                  value="{{ old('name_latin') }}"
                  placeholder="SOK SOPHEAK"
                  class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 uppercase focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none transition placeholder:text-slate-400"
                />
                <p id="error-name_latin" class="hidden text-[10px] sm:text-xs text-rose-500 mt-1 font-medium font-khmer">
                  សូមបញ្ចូលឈ្មោះជាអក្សរឡាតាំង (A-Z)
                </p>
              </div>

              <!-- Gender: Modern Segmented Control -->
              <div class="md:col-span-1">
                <label class="block text-[11px] sm:text-xs font-semibold text-slate-600 tracking-wide mb-1 font-khmer">
                  ភេទ <span class="text-rose-500">*</span>
                </label>
                <div class="grid grid-cols-2 gap-1.5 p-1 bg-slate-100 rounded-xl border border-slate-200/70">
                  <label class="radio-card py-2 rounded-lg text-slate-500 hover:text-slate-700 text-sm font-medium flex items-center justify-center gap-1 transition-all duration-200 ease-out active:scale-[0.97] cursor-pointer"
                    onclick="selectGender('male')"
                  >
                    <input type="radio" name="gender" value="male" {{ old('gender', 'male') === 'male' ? 'checked' : '' }} class="sr-only" id="gender-male" onchange="selectGender('male')">
                    <i class="fa-solid fa-mars text-xs sm:text-sm"></i>
                    <span>ប្រុស</span>
                  </label>
                  <label class="radio-card py-2 rounded-lg text-slate-500 hover:text-slate-700 text-sm font-medium flex items-center justify-center gap-1 transition-all duration-200 ease-out active:scale-[0.97] cursor-pointer"
                    onclick="selectGender('female')"
                  >
                    <input type="radio" name="gender" value="female" {{ old('gender') === 'female' ? 'checked' : '' }} class="sr-only" id="gender-female" onchange="selectGender('female')">
                    <i class="fa-solid fa-venus text-xs sm:text-sm"></i>
                    <span>ស្រី</span>
                  </label>
                </div>
              </div>

              <!-- Date of Birth -->
              <div class="md:col-span-1">
                <label for="date_of_birth" class="block text-[11px] sm:text-xs font-semibold text-slate-600 tracking-wide mb-1 font-khmer">
                  ថ្ងៃខែឆ្នាំកំណើត <span class="text-rose-500">*</span>
                </label>
                <input
                  type="date"
                  id="date_of_birth"
                  name="date_of_birth"
                  max="{{ \Carbon\Carbon::now()->subYears(10)->format('Y-m-d') }}"
                  value="{{ old('date_of_birth') }}"
                  class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none transition cursor-pointer"
                />
                <p id="error-date_of_birth" class="hidden text-[10px] sm:text-xs text-rose-500 mt-1 font-medium font-khmer">
                  <span id="error-date_of_birth-text">សូមជ្រើសរើសថ្ងៃខែឆ្នាំកំណើត</span>
                </p>
                <p id="dob-age-badge" class="hidden text-[10px] font-bold px-2 py-0.5 rounded-full"></p>
              </div>

              <!-- Student Phone -->
              <div class="md:col-span-1">
                <label for="phone" class="block text-[11px] sm:text-xs font-semibold text-slate-600 tracking-wide mb-1 font-khmer">
                  លេខទូរស័ព្ទសិស្ស <span class="text-rose-500">*</span>
                </label>
                <input
                  type="tel"
                  id="phone"
                  name="phone"
                  value="{{ old('phone') }}"
                  placeholder="012 345 678"
                  class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 font-mono focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none transition"
                />
                <p id="error-phone" class="hidden text-[10px] sm:text-xs text-rose-500 mt-1 font-medium font-khmer">
                  លេខទូរស័ព្ទមិនត្រឹមត្រូវ (ឧ. 012345678)
                </p>
              </div>

              <!-- Student Email -->
              <div class="md:col-span-1">
                <label for="email" class="block text-[11px] sm:text-xs font-semibold text-slate-600 tracking-wide mb-1 font-khmer">
                  អ៊ីមែល <span class="text-rose-500">*</span>
                </label>
                <input
                  type="email"
                  id="email"
                  name="email"
                  value="{{ old('email') }}"
                  placeholder="student@example.com"
                  class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none transition"
                />
                <p id="error-email" class="hidden text-[10px] sm:text-xs text-rose-500 mt-1 font-medium font-khmer">
                  សូមបញ្ចូលអ៊ីមែលត្រឹមត្រូវ (ឧ. name@gmail.com)
                </p>
              </div>

              <!-- Student ID Card (optional) -->
              <div class="md:col-span-1">
                <label for="student_id_card" class="block text-[11px] sm:text-xs font-semibold text-slate-600 tracking-wide mb-1 font-khmer">
                  អត្តលេខសិស្ស
                </label>
                <input
                  type="text"
                  id="student_id_card"
                  name="student_id_card"
                  value="{{ old('student_id_card') }}"
                  placeholder="ស្រេចចិត្ត"
                  class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 uppercase focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none transition font-mono"
                />
              </div>

              <!-- Requested Grade -->
              <div class="md:col-span-1">
                <label for="grade" class="block text-[11px] sm:text-xs font-semibold text-slate-600 tracking-wide mb-1 font-khmer">
                  កម្រិតថ្នាក់ <span class="text-rose-500">*</span>
                </label>
                <select
                  id="grade"
                  name="grade"
                  class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm font-semibold text-slate-900 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none transition appearance-none cursor-pointer"
                >
                  <option value="">-- ជ្រើសរើសថ្នាក់រៀន --</option>
                  <optgroup label="ថ្នាក់ទី 7">
                    @foreach (['7A','7B','7C','7D','7E','7F','7G','7H'] as $cl)
                      <option value="{{ $cl }}" {{ old('grade') === $cl ? 'selected' : '' }}>
                        {{ $cl }}
                      </option>
                    @endforeach
                  </optgroup>
                  <optgroup label="ថ្នាក់ទី 8">
                    @foreach (['8A','8B','8C','8D','8E','8F','8G','8H'] as $cl)
                      <option value="{{ $cl }}" {{ old('grade') === $cl ? 'selected' : '' }}>
                        {{ $cl }}
                      </option>
                    @endforeach
                  </optgroup>
                  <optgroup label="ថ្នាក់ទី 9">
                    @foreach (['9A','9B','9C','9D','9E','9F','9G','9H'] as $cl)
                      <option value="{{ $cl }}" {{ old('grade') === $cl ? 'selected' : '' }}>
                        {{ $cl }}
                      </option>
                    @endforeach
                  </optgroup>
                  <optgroup label="ថ្នាក់ទី 10">
                    @foreach (['10A','10B','10C','10D','10E','10F','10G','10H'] as $cl)
                      <option value="{{ $cl }}" {{ old('grade') === $cl ? 'selected' : '' }}>
                        {{ $cl }}
                      </option>
                    @endforeach
                  </optgroup>
                  <optgroup label="ថ្នាក់ទី 11">
                    @foreach (['11A','11B','11C','11D','11E','11F','11G','11H'] as $cl)
                      <option value="{{ $cl }}" {{ old('grade') === $cl ? 'selected' : '' }}>
                        {{ $cl }}
                      </option>
                    @endforeach
                  </optgroup>
                  <optgroup label="ថ្នាក់ទី 12">
                    @foreach (['12A','12B','12C','12D','12E','12F','12G','12H'] as $cl)
                      <option value="{{ $cl }}" {{ old('grade') === $cl ? 'selected' : '' }}>
                        {{ $cl }}
                      </option>
                    @endforeach
                  </optgroup>
                </select>
                <p id="error-grade" class="hidden text-[10px] sm:text-xs text-rose-500 mt-1 font-medium font-khmer">
                  សូមជ្រើសរើសកម្រិតថ្នាក់ដែលចង់ចូលរៀន
                </p>
              </div>

              <!-- Current Address -->
              <div class="md:col-span-2">
                <label for="address" class="block text-[11px] sm:text-xs font-semibold text-slate-600 tracking-wide mb-1 font-khmer">
                  អាសយដ្ឋានបច្ចុប្បន្ន <span class="text-rose-500">*</span>
                </label>
                <textarea
                  id="address"
                  name="address"
                  rows="2"
                  placeholder="ផ្ទះលេខ, ផ្លូវ, ភូមិ, ឃុំ/សង្កាត់, ខេត្ត"
                  class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none transition resize-none"
                >{{ old('address') }}</textarea>
                <p id="error-address" class="hidden text-[10px] sm:text-xs text-rose-500 mt-1 font-medium font-khmer">
                  សូមបញ្ចូលអាសយដ្ឋានបច្ចុប្បន្ន
                </p>
              </div>

              <!-- Photo Upload -->
              <div class="md:col-span-2">
                <label class="block text-[11px] sm:text-xs font-semibold text-slate-600 tracking-wide mb-1 font-khmer">
                  រូបថតសិស្ស
                </label>
                <div
                  id="photo-dropzone"
                  class="border-2 border-dashed border-slate-200 rounded-xl hover:border-blue-400 transition flex items-center gap-3 p-3 bg-slate-50 cursor-pointer"
                  role="button"
                  tabindex="0"
                  aria-label="ជ្រើសរើសរូបថតសិស្ស"
                >
                  <div id="photo-preview-box" class="w-10 h-10 rounded-lg bg-slate-200/30 flex items-center justify-center text-slate-400 overflow-hidden flex-shrink-0 border border-transparent relative">
                    <i class="fa-regular fa-image text-lg" id="photo-placeholder-icon"></i>
                    <img id="photo-preview-img" src="" alt="រូបថតសិស្ស" class="w-full h-full object-cover hidden" />
                  </div>
                  <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-2">
                      <button
                        type="button"
                        id="photo-select-btn"
                        class="inline-flex items-center gap-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-500 active:scale-[0.98] text-white text-[11px] sm:text-xs font-bold rounded-full shadow-sm transition flex-shrink-0"
                      >
                        <i class="fa-solid fa-upload text-[10px]"></i>
                        <span>ជ្រើសរើសរូបថត</span>
                      </button>
                      <button
                        type="button"
                        id="photo-clear-btn"
                        class="hidden inline-flex items-center gap-1 px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] sm:text-xs font-bold rounded-full transition border border-transparent flex-shrink-0"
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
                    <p class="text-[10px] sm:text-xs text-slate-500 font-khmer">PNG, JPG (មិនលើស 3MB)</p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Step 1 Navigation -->
            <div class="pt-3 sm:pt-4 border-t border-slate-100 mt-4 sm:mt-5 flex items-center justify-end">
              <button
                type="button"
                onclick="validateAndGoNext(1)"
                class="w-full sm:w-auto sm:ml-auto rounded-full px-6 sm:px-8 py-2.5 text-sm text-white bg-blue-600 hover:bg-blue-500 active:scale-[0.98] transition flex items-center justify-center gap-2 cursor-pointer whitespace-nowrap"
              >
                <span>បន្ត៖ អាណាព្យាបាល</span>
                <i class="fa-solid fa-arrow-right text-[11px] sm:text-sm"></i>
              </button>
            </div>
          </div>

          <!-- ============================================== -->
          <!-- STEP 2: GUARDIAN INFORMATION                  -->
          <!-- ============================================== -->
          <div id="step-pane-2" class="space-y-5 hidden animate-fade-in">
            <!-- Section Header -->
            <div class="flex items-center justify-between pb-2 sm:pb-3 border-b border-slate-100 mb-3">
              <div class="flex items-center gap-2">
                <span class="w-6 h-6 sm:w-7 sm:h-7 rounded-lg bg-blue-600/10 text-blue-600 flex items-center justify-center font-bold text-[10px] sm:text-xs font-khmer">២</span>
                <h2 class="text-sm sm:text-base font-bold text-slate-900 font-khmer">ព័ត៌មានអាណាព្យាបាល</h2>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
              <!-- Father Name -->
              <div class="md:col-span-1">
                <label for="father_name" class="block text-[11px] sm:text-xs font-semibold text-slate-600 tracking-wide mb-1 font-khmer">
                  ឈ្មោះឪពុក <span class="text-rose-500">*</span>
                </label>
                <input
                  type="text"
                  id="father_name"
                  name="father_name"
                  value="{{ old('father_name') }}"
                  placeholder="ឈ្មោះពេញរបស់ឪពុក"
                  class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none transition"
                />
                <p id="error-father_name" class="hidden text-[10px] sm:text-xs text-rose-500 mt-1 font-medium font-khmer">
                  សូមបញ្ចូលឈ្មោះឪពុក
                </p>
              </div>

              <!-- Mother Name -->
              <div class="md:col-span-1">
                <label for="mother_name" class="block text-[11px] sm:text-xs font-semibold text-slate-600 tracking-wide mb-1 font-khmer">
                  ឈ្មោះម្តាយ <span class="text-rose-500">*</span>
                </label>
                <input
                  type="text"
                  id="mother_name"
                  name="mother_name"
                  value="{{ old('mother_name') }}"
                  placeholder="ឈ្មោះពេញរបស់ម្តាយ"
                  class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none transition"
                />
                <p id="error-mother_name" class="hidden text-[10px] sm:text-xs text-rose-500 mt-1 font-medium font-khmer">
                  សូមបញ្ចូលឈ្មោះម្តាយ
                </p>
              </div>

              <!-- Guardian Phone -->
              <div class="md:col-span-1">
                <label for="parent_phone" class="block text-[11px] sm:text-xs font-semibold text-slate-600 tracking-wide mb-1 font-khmer">
                  លេខទូរស័ព្ទអាណាព្យាបាល <span class="text-rose-500">*</span>
                </label>
                <input
                  type="tel"
                  id="parent_phone"
                  name="parent_phone"
                  value="{{ old('parent_phone') }}"
                  placeholder="012 888 999"
                  class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 font-mono focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none transition"
                />
                <p id="error-parent_phone" class="hidden text-[10px] sm:text-xs text-rose-500 mt-1 font-medium font-khmer">
                  លេខទូរស័ព្ទមិនត្រឹមត្រូវ (ឧ. 012345678)
                </p>
              </div>

              <!-- Guardian Occupation -->
              <div class="md:col-span-1">
                <label for="parent_occupation" class="block text-[11px] sm:text-xs font-semibold text-slate-600 tracking-wide mb-1 font-khmer">
                  មុខរបរអាណាព្យាបាល
                </label>
                <input
                  type="text"
                  id="parent_occupation"
                  name="parent_occupation"
                  value="{{ old('parent_occupation') }}"
                  placeholder="ឧ. មន្ត្រីរាជការ, អាជីវករ, កសិករ"
                  class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none transition"
                />
              </div>
            </div>

            <!-- Step 2 Navigation -->
            <div class="pt-3 sm:pt-4 border-t border-slate-100 mt-4 sm:mt-5 flex items-center justify-between gap-2 sm:gap-3">
              <button
                type="button"
                onclick="goToStep(1)"
                class="w-full sm:w-auto text-sm font-medium text-slate-600 hover:text-slate-900 transition flex items-center justify-center gap-2 cursor-pointer whitespace-nowrap"
              >
                <i class="fa-solid fa-arrow-left text-[11px] sm:text-sm"></i>
                <span>ត្រឡប់ក្រោយ</span>
              </button>
              <button
                type="button"
                onclick="validateAndGoNext(2)"
                class="w-full sm:w-auto rounded-full px-6 sm:px-8 py-2.5 text-sm text-white bg-blue-600 hover:bg-blue-500 active:scale-[0.98] transition flex items-center justify-center gap-2 cursor-pointer whitespace-nowrap"
              >
                <span>បន្ត៖ ផ្ទៀងផ្ទាត់ & បញ្ជូន</span>
                <i class="fa-solid fa-arrow-right text-[11px] sm:text-sm"></i>
              </button>
            </div>
          </div>

          <!-- ============================================== -->
          <!-- STEP 3: REVIEW & SUBMIT                       -->
          <!-- ============================================== -->
          <div id="step-pane-3" class="space-y-5 hidden animate-fade-in">
            <!-- Section Header -->
            <div class="flex items-center justify-between pb-2 sm:pb-3 border-b border-slate-100 mb-3">
              <div class="flex items-center gap-2">
                <span class="w-6 h-6 sm:w-7 sm:h-7 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center font-bold text-[10px] sm:text-xs font-khmer">៣</span>
                <h2 class="text-sm sm:text-base font-bold text-slate-900 font-khmer">ផ្ទៀងផ្ទាត់ព័ត៌មាន និងបញ្ជូនពាក្យ</h2>
              </div>
            </div>

            <!-- Review Summary Cards -->
            <div class="space-y-3 sm:space-y-4">
              <!-- Student Review Card -->
              <div class="bg-slate-50 border border-slate-200 rounded-xl overflow-hidden divide-y divide-slate-200">
                <!-- Section Header -->
                <div class="px-3 sm:px-4 py-2 sm:py-2.5 border-b border-slate-200 flex items-center justify-between">
                  <h3 class="text-[10px] sm:text-xs font-semibold text-blue-600 uppercase tracking-wide flex items-center gap-1 font-khmer">
                    <i class="fa-solid fa-user-graduate text-[10px]"></i>
                    <span>ព័ត៌មានសិស្ស</span>
                  </h3>
                  <button type="button" onclick="goToStep(1)" class="text-blue-600 text-[10px] sm:text-xs font-semibold px-2 sm:px-3 py-1 rounded-full hover:bg-blue-600/10 transition-colors flex items-center gap-1 whitespace-nowrap">
                    <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                    <span>កែសម្រួល</span>
                  </button>
                </div>
                <!-- Data Rows -->
                <div class="p-3 sm:p-4 space-y-2 sm:space-y-3">
                  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 sm:gap-1.5 py-1.5 sm:py-2">
                    <span class="text-[10px] sm:text-xs font-normal text-slate-500 font-sans">ឈ្មោះពេញ (ខ្មែរ / Latin)</span>
                    <span id="review-names" class="text-sm font-medium text-slate-900 tabular-nums font-sans text-right sm:text-left leading-relaxed">---</span>
                  </div>
                  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 sm:gap-1.5 py-1.5 sm:py-2 border-t border-slate-200">
                    <span class="text-[10px] sm:text-xs font-normal text-slate-500 font-sans">ភេទ / ថ្ងៃខែឆ្នាំកំណើត</span>
                    <span id="review-gender-dob" class="text-sm font-medium text-slate-900 tabular-nums font-sans text-right sm:text-left leading-relaxed">---</span>
                  </div>
                  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 sm:gap-1.5 py-1.5 sm:py-2 border-t border-slate-200">
                    <span class="text-[10px] sm:text-xs font-normal text-slate-500 font-sans">លេខទូរស័ព្ទ / អ៊ីមែល</span>
                    <span id="review-contact" class="text-sm font-medium text-slate-900 tabular-nums font-sans text-right sm:text-left leading-relaxed">---</span>
                  </div>
                  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 sm:gap-1.5 py-1.5 sm:py-2 border-t border-slate-200">
                    <span class="text-[10px] sm:text-xs font-normal text-slate-500 font-sans">ថ្នាក់ដែលស្នើសុំចូលរៀន</span>
                    <span id="review-grade" class="inline-flex px-2 py-0.5 bg-blue-600/10 text-blue-600 rounded-full text-[10px] sm:text-xs font-sans font-semibold text-right sm:text-left leading-relaxed">---</span>
                  </div>
                  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 sm:gap-1.5 py-1.5 sm:py-2 border-t border-slate-200">
                    <span class="text-[10px] sm:text-xs font-normal text-slate-500 font-sans">អាសយដ្ឋានបច្ចុប្បន្ន</span>
                    <span id="review-address" class="text-sm font-medium text-slate-900 tabular-nums font-sans text-right sm:text-left leading-relaxed">---</span>
                  </div>
                </div>
              </div>

              <!-- Guardian Review Card -->
              <div class="bg-slate-50 border border-slate-200 rounded-xl overflow-hidden divide-y divide-slate-200">
                <!-- Section Header -->
                <div class="px-3 sm:px-4 py-2 sm:py-2.5 border-b border-slate-200 flex items-center justify-between">
                  <h3 class="text-[10px] sm:text-xs font-semibold text-emerald-600 uppercase tracking-wide flex items-center gap-1 font-khmer">
                    <i class="fa-solid fa-people-roof text-[10px]"></i>
                    <span>ព័ត៌មានអាណាព្យាបាល</span>
                  </h3>
                  <button type="button" onclick="goToStep(2)" class="text-emerald-600 text-[10px] sm:text-xs font-semibold px-2 sm:px-3 py-1 rounded-full hover:bg-emerald-600/10 transition-colors flex items-center gap-1 whitespace-nowrap">
                    <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                    <span>កែសម្រួល</span>
                  </button>
                </div>
                <!-- Data Rows -->
                <div class="p-3 sm:p-4 space-y-2 sm:space-y-3">
                  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 sm:gap-1.5 py-1.5 sm:py-2">
                    <span class="text-[10px] sm:text-xs font-normal text-slate-500 font-sans">ឈ្មោះឪពុក</span>
                    <span id="review-father-name" class="text-sm font-medium text-slate-900 tabular-nums font-sans text-right sm:text-left leading-relaxed">---</span>
                  </div>
                  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 sm:gap-1.5 py-1.5 sm:py-2 border-t border-slate-200">
                    <span class="text-[10px] sm:text-xs font-normal text-slate-500 font-sans">ឈ្មោះម្តាយ</span>
                    <span id="review-mother-name" class="text-sm font-medium text-slate-900 tabular-nums font-sans text-right sm:text-left leading-relaxed">---</span>
                  </div>
                  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 sm:gap-1.5 py-1.5 sm:py-2 border-t border-slate-200">
                    <span class="text-[10px] sm:text-xs font-normal text-slate-500 font-sans">លេខទូរស័ព្ទអាណាព្យាបាល</span>
                    <span id="review-parent-phone" class="text-sm font-medium text-slate-900 tabular-nums font-sans text-right sm:text-left leading-relaxed">---</span>
                  </div>
                  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 sm:gap-1.5 py-1.5 sm:py-2 border-t border-slate-200">
                    <span class="text-[10px] sm:text-xs font-normal text-slate-500 font-sans">មុខរបរ</span>
                    <span id="review-parent-occ" class="text-sm font-medium text-slate-900 tabular-nums font-sans text-right sm:text-left leading-relaxed">---</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Agreement Checkbox -->
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3 sm:p-4 flex items-start gap-3 hover:border-blue-200 transition-colors">
              <input type="checkbox" id="terms_agree" required class="w-5 h-5 mt-0.5 rounded-md border-slate-300 text-blue-600 focus:ring-2 focus:ring-blue-500/25 cursor-pointer">
              <label for="terms_agree" class="flex-1 leading-relaxed text-sm text-slate-900 font-khmer cursor-pointer">
                ខ្ញុំសូមបញ្ជាក់ថាព័ត៌មានដែលបានបំពេញខាងលើទាំងអស់ពិតជាត្រឹមត្រូវពិតប្រាកដមែន ហើយយល់ព្រមគោរពតាមបទបញ្ជាផ្ទៃក្នុងរបស់សាលារៀន។
              </label>
            </div>

            <!-- Step 3 Navigation -->
            <div class="pt-3 sm:pt-4 border-t border-slate-100 mt-4 sm:mt-5 flex flex-col-reverse sm:flex-row gap-2 sm:gap-3">
              <button
                type="button"
                onclick="goToStep(2)"
                class="w-full sm:w-auto text-sm font-medium text-slate-600 hover:text-slate-900 transition flex items-center justify-center gap-2 cursor-pointer whitespace-nowrap"
              >
                <i class="fa-solid fa-arrow-left text-[11px] sm:text-sm"></i>
                <span>ត្រឡប់ក្រោយ</span>
              </button>
              <button
                type="submit"
                id="submit-btn"
                class="w-full sm:flex-1 rounded-full px-6 sm:px-8 py-2.5 text-sm text-white bg-blue-600 hover:bg-blue-500 active:scale-[0.98] transition flex items-center justify-center gap-2 whitespace-nowrap"
              >
                <i class="fa-solid fa-paper-plane text-[11px] sm:text-sm"></i>
                <span>បញ្ជូនពាក្យចុះឈ្មោះ</span>
              </button>
            </div>
          </div>

        </form>

      </div>
    @endif

    <!-- Footer -->
    <div class="bg-white border-t border-slate-100 p-3 sm:p-4 text-center">
      <p class="text-[10px] sm:text-xs text-slate-500">&copy; {{ date('Y') }} {{ $schoolName }}. រក្សាសិទ្ធិគ្រប់យ៉ាង។</p>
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
          circle.className = 'w-9 h-9 sm:w-10 sm:h-10 rounded-full flex items-center justify-center font-bold text-xs sm:text-sm bg-blue-600 text-white shadow-sm ring-4 ring-blue-100 transition-all duration-300 ease-out';
          circle.innerHTML = '<i class="fa-solid fa-check text-xs sm:text-sm"></i>';
          label.className = 'text-xs sm:text-sm font-bold text-blue-600 mt-2 whitespace-nowrap font-khmer';
        } else if (i === step) {
          // Active step
          circle.className = 'w-9 h-9 sm:w-10 sm:h-10 rounded-full flex items-center justify-center font-bold text-xs sm:text-sm bg-blue-600 text-white shadow-sm ring-4 ring-blue-100 scale-105 transition-all duration-300 ease-out';
          circle.innerHTML = `${i}`;
          label.className = 'text-xs sm:text-sm font-bold text-blue-600 mt-2 whitespace-nowrap font-khmer';
        } else {
          // Inactive upcoming step
          circle.className = 'w-9 h-9 sm:w-10 sm:h-10 rounded-full flex items-center justify-center font-bold text-xs sm:text-sm bg-white text-slate-400 border-2 border-slate-200 shadow-sm transition-all duration-300 ease-out';
          circle.innerHTML = `${i}`;
          label.className = 'text-xs sm:text-sm font-medium text-slate-500 mt-2 whitespace-nowrap font-khmer';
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
      if (revGenderDob) revGenderDob.innerHTML = `${gender} <span class="text-slate-300 mx-1.5">•</span> ${getVal('date_of_birth')}`;

      const revContact = document.getElementById('review-contact');
      if (revContact) revContact.innerHTML = `${getVal('phone')} <span class="text-slate-300 mx-1.5">•</span> ${getVal('email')}`;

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
