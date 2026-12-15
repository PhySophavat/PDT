<!DOCTYPE html>
<html lang="km">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @php
    $cachedSettings = \Illuminate\Support\Facades\Cache::remember('portal_app_layout_settings', 300, function () {
        $sysSettings = \App\Models\SystemSetting::allSettings();
        $logoPath = $sysSettings['school_logo'] ?? '';
        $logoUrl = $logoPath ? (str_starts_with($logoPath, 'http') || str_starts_with($logoPath, 'data:') ? $logoPath : (str_starts_with($logoPath, 'images/') ? asset($logoPath) : asset('storage/' . ltrim($logoPath, '/')))) : asset('images/logo.png');
        $activeYear = $sysSettings['current_academic_year'] ?? (\App\Models\AcademicYear::where('is_current', true)->value('name') ?: '2025-2026');
        return [
            'logoUrl' => $logoUrl,
            'school_name' => $sysSettings['school_name'] ?? 'សាលារៀន ជំនាន់ថ្មី',
            'school_name_en' => $sysSettings['school_name_en'] ?? 'New Generation School',
            'activeYear' => $activeYear,
        ];
    });
    $logoUrl = $cachedSettings['logoUrl'];
    $schoolName = $cachedSettings['school_name'];
    $schoolNameEn = $cachedSettings['school_name_en'];
    $ogImage = asset('images/og-preview-1200.jpg');
    $currentUrl = url()->current();
    $defaultDesc = 'ប្រព័ន្ធគ្រប់គ្រងសាលារៀន និងបណ្ណាល័យឌីជីថល ' . $schoolName . ' - វត្តមាន ពិន្ទុ កាលវិភាគ និងបណ្ណាល័យអេឡិចត្រូនិច។';
  @endphp
  <title>@yield('title', $schoolName . ' | ប្រព័ន្ធគ្រប់គ្រងសាលារៀន និងបណ្ណាល័យឌីជីថល')</title>
  <link rel="icon" type="image/png" href="{{ $logoUrl }}">
  <link rel="canonical" href="{{ $currentUrl }}">

  <!-- SEO Meta Tags -->
  <meta name="description" content="@yield('meta_description', $defaultDesc)">
  <meta name="keywords" content="@yield('meta_keywords', 'សាលារៀនជំនាន់ថ្មី, ប្រព័ន្ធគ្រប់គ្រងសាលារៀន, បណ្ណាល័យឌីជីថល, New Generation School')">
  <meta name="author" content="{{ $schoolName }}">
  <meta name="robots" content="index, follow">

  <!-- Open Graph / Telegram / Facebook -->
  <meta property="og:locale" content="km_KH">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="{{ $schoolName }}">
  <meta property="og:title" content="@yield('og_title', View::getSection('title', $schoolName . ' | ប្រព័ន្ធគ្រប់គ្រងសាលារៀន'))">
  <meta property="og:description" content="@yield('og_description', View::getSection('meta_description', $defaultDesc))">
  <meta property="og:url" content="{{ $currentUrl }}">
  <meta property="og:image" content="@yield('og_image', $ogImage)">
  <meta property="og:image:secure_url" content="@yield('og_image', $ogImage)">
  <meta property="og:image:type" content="image/jpeg">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="fb:app_id" content="966242223397117">
  <meta property="og:image:alt" content="{{ $schoolName }}">

  <!-- Twitter / X Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="@yield('og_title', View::getSection('title', $schoolName))">
  <meta name="twitter:description" content="@yield('og_description', View::getSection('meta_description', $defaultDesc))">
  <meta name="twitter:image" content="@yield('og_image', $ogImage)">
  
  <!-- Typography matching Attendance Reference -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Battambang:wght@400;700;900&family=Kantumruy+Pro:wght@400;500;600;700&family=Moul&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  
  @php
    $authUser = Auth::user();
    $roleName = 'Guest';
    $roleKhmer = 'ភ្ញៀវ';
    $isSuperAdmin = false;
    $studentGrade = null;
    $studentId = null;
    $studentProfile = null;
    $teacherProfile = null;
    $studentName = null;
    $studentIdCard = '';
    $studentPhone = '';

    if ($authUser) {
        $isSuperAdmin = $authUser->isSuperAdmin();
        if ($isSuperAdmin) {
            $roleName = 'Super Admin';
            $roleKhmer = 'អគ្គអ្នកគ្រប់គ្រង';
        } elseif ($authUser->hasRole('admin') || strtolower($authUser->role ?? '') === 'admin') {
            $roleName = 'Admin';
            $roleKhmer = 'អ្នកគ្រប់គ្រង';
        } elseif ($authUser->hasRole('teacher') || strtolower($authUser->role ?? '') === 'teacher') {
            $roleName = 'Teacher';
            $roleKhmer = 'គ្រូបង្រៀន';
            $teacherProfile = $authUser->teacher ?? \App\Models\Teacher::where('user_id', $authUser->id)->first();
        } else {
            $roleName = 'Student';
            $roleKhmer = 'សិស្សានុសិស្ស';
            $studentProfile = $authUser->student ?? \App\Models\Student::where('email', $authUser->email)->first();
            $studentGrade = $studentProfile?->grade ?? '7A';
            $studentId = $studentProfile?->id;
            $studentName = $studentProfile?->name_khmer ?: ($studentProfile?->name_latin ?: $authUser->name);
            $studentIdCard = $studentProfile?->student_id_card ?? '';
            $studentPhone = $studentProfile?->phone ?? '';
            $parentPhone = $studentProfile?->parent_phone ?: ($studentProfile?->father_phone ?: ($studentProfile?->mother_phone ?: ''));
        }
    }
    $initialUserJson = json_encode([
        'id' => $authUser?->id,
        'name' => ($roleName === 'Student' && !empty($studentName) && $studentName !== 'Student') ? $studentName : ($authUser?->name ?? 'portal sala'),
        'role' => $roleName,
        'role_khmer' => $roleKhmer,
        'is_super_admin' => $isSuperAdmin,
        'email' => $authUser?->email ?? 'admin@school.edu.kh',
        'avatar' => $authUser?->avatar ?: ($studentProfile?->photo ?: ($teacherProfile?->photo ?? '')),
        'student_grade' => $studentGrade,
        'student_id' => $studentId,
        'student_name' => $studentName ?? $authUser?->name,
        'student_id_card' => $studentIdCard ?? '',
        'student_phone' => $studentPhone ?? '',
        'parent_phone' => $parentPhone ?? '',
    ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    $initialSettingsJson = json_encode([
        'school_logo_url' => $cachedSettings['logoUrl'],
        'school_name' => $cachedSettings['school_name'],
        'school_name_en' => $cachedSettings['school_name_en'],
        'current_academic_year' => $cachedSettings['activeYear']
    ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    $currentBuildVersion = \App\Services\AppVersion::get();
  @endphp
  <meta name="app-version" content="{{ $currentBuildVersion }}">
  <link id="app-favicon" rel="icon" type="image/png" href="{{ $logoUrl }}">
  
  <!-- Progressive Web App (PWA) Meta & Links -->
  <link rel="manifest" href="/manifest.json">
  <meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: light)">
  <meta name="theme-color" content="#0f1115" media="(prefers-color-scheme: dark)">
  <meta name="application-name" content="{{ $cachedSettings['school_name'] }}">
  <meta name="apple-mobile-web-app-title" content="{{ $cachedSettings['school_name'] }}">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <meta name="mobile-web-app-capable" content="yes">
  <link rel="apple-touch-icon" href="/images/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="192x192" href="/images/icon-192.png">
  <link rel="icon" type="image/png" sizes="512x512" href="/images/icon-512.png">
  
  <!-- Zero-latency Dark / Light Theme Initializer to prevent white flash -->
  <script>
    (function() {
      try {
        var saved = localStorage.getItem('pdt_theme') || 'system';
        var isDark = false;
        if (saved === 'dark') {
          isDark = true;
        } else if (saved === 'light') {
          isDark = false;
        } else {
          isDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        }
        var themeColor = isDark ? '#0f1115' : '#ffffff';
        document.documentElement.style.backgroundColor = themeColor;
        document.querySelectorAll('meta[name="theme-color"]').forEach(function(meta) {
          meta.setAttribute('content', themeColor);
        });
        if (isDark) {
          document.documentElement.classList.add('dark');
          document.documentElement.setAttribute('data-theme', 'dark');
        } else {
          document.documentElement.classList.remove('dark');
          document.documentElement.setAttribute('data-theme', 'light');
        }
      } catch(e) {}
    })();
  </script>

  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <script>
    window.__APP_VERSION__ = "{{ $currentBuildVersion }}";
    window.__INITIAL_USER__ = {!! $initialUserJson !!};
    window.__INITIAL_SETTINGS__ = {!! $initialSettingsJson !!};
  </script>
</head>
<body class="bg-white sm:bg-[#dce4f7] dark:bg-neutral-950 min-h-screen p-0 sm:p-3 lg:p-6 flex items-center justify-center antialiased text-slate-800 dark:text-neutral-100">
  <!-- Vue.js 3 Master Single Page Application Mount Point -->
  <div id="app" class="w-full h-full min-h-screen flex items-center justify-center">
    <!-- Instant Loading Indicator while JS Chunks Mount -->
    <div class="flex flex-col items-center justify-center min-h-[50vh] gap-3 text-slate-500 font-khmer p-6">
      <div class="w-16 h-16 rounded-2xl bg-white shadow-xl shadow-blue-500/10 border border-slate-200/80 flex items-center justify-center p-2 animate-pulse" style="width: 64px; height: 64px;">
        <img src="/images/logo.png" alt="MoEYS Logo" width="64" height="64" style="width: 100%; height: 100%; max-width: 64px; max-height: 64px; object-fit: contain;">
      </div>
      <div class="flex items-center gap-2 text-xs font-semibold text-slate-600 mt-1">
        <div class="w-2 h-2 rounded-full bg-blue-600 animate-ping"></div>
        <span>កំពុងដំណើរការប្រព័ន្ធ...</span>
      </div>
    </div>
  </div>

  @include('partials.pwa-prompt')
  @stack('scripts')
</body>
</html>
