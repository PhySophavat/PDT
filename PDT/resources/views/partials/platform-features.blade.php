@php
// Genuine Lucide icon inner markup (stroke-based, 24x24), rendered via lucide-vue-next.
$salaFeatureIcons = [
    'Smartphone' => '<rect width="14" height="20" x="5" y="2" rx="2" ry="2"></rect><path d="M12 18h.01"></path>',
    'Library' => '<path d="m16 6 4 14"></path><path d="M12 6v14"></path><path d="M8 8v12"></path><path d="M4 4v16"></path>',
    'School' => '<path d="M14 21v-3a2 2 0 0 0-4 0v3"></path><path d="M18 4.933V21"></path><path d="m4 6 7.106-3.79a2 2 0 0 1 1.788 0L20 6"></path><path d="m6 11-3.52 2.147a1 1 0 0 0-.48.854V19a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-5a1 1 0 0 0-.48-.853L18 11"></path><path d="M6 4.933V21"></path><circle cx="12" cy="9" r="2"></circle>',
    'CalendarClock' => '<path d="M16 14v2.2l1.6 1"></path><path d="M16 2v4"></path><path d="M21 7.5V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h3.5"></path><path d="M3 10h5"></path><path d="M8 2v4"></path><circle cx="16" cy="16" r="6"></circle>',
    'CalendarDays' => '<path d="M8 2v4"></path><path d="M16 2v4"></path><rect width="18" height="18" x="3" y="4" rx="2"></rect><path d="M3 10h18"></path><path d="M8 14h.01"></path><path d="M12 14h.01"></path><path d="M16 14h.01"></path><path d="M8 18h.01"></path><path d="M12 18h.01"></path><path d="M16 18h.01"></path>',
    'UserRound' => '<circle cx="12" cy="8" r="5"></circle><path d="M20 21a8 8 0 0 0-16 0"></path>',
    'Presentation' => '<path d="M2 3h20"></path><path d="M21 3v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V3"></path><path d="m7 21 5-5 5 5"></path>',
    'Fingerprint' => '<path d="M12 10a2 2 0 0 0-2 2c0 1.02-.1 2.51-.26 4"></path><path d="M14 13.12c0 2.38 0 6.38-1 8.88"></path><path d="M17.29 21.02c.12-.6.43-2.3.5-3.02"></path><path d="M2 12a10 10 0 0 1 18-6"></path><path d="M2 16h.01"></path><path d="M21.8 16c.2-2 .131-5.354 0-6"></path><path d="M5 19.5C5.5 18 6 15 6 12a6 6 0 0 1 .34-2"></path><path d="M8.65 22c.21-.66.45-1.32.57-2"></path><path d="M9 6.8a6 6 0 0 1 9 5.2v2"></path>',
    'GraduationCap' => '<path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"></path><path d="M22 10v6"></path><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"></path>',
    'Bell' => '<path d="M10.268 21a2 2 0 0 0 3.464 0"></path><path d="M3.262 15.326A1 1 0 0 0 4 17h16a1 1 0 0 0 .74-1.673C19.41 13.956 18 12.499 18 8A6 6 0 0 0 6 8c0 4.499-1.411 5.956-2.738 7.326"></path>',
    'Send' => '<path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"></path><path d="m21.854 2.147-10.94 10.939"></path>',
    'MessageSquareText' => '<path d="M22 17a2 2 0 0 1-2 2H6.828a2 2 0 0 0-1.414.586l-2.202 2.202A.71.71 0 0 1 2 21.286V5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2z"></path><path d="M7 11h10"></path><path d="M7 15h6"></path><path d="M7 7h8"></path>',
    'Languages' => '<path d="m5 8 6 6"></path><path d="m4 14 6-6 2-3"></path><path d="M2 5h12"></path><path d="M7 2h1"></path><path d="m22 22-5-10-5 10"></path><path d="M14 18h6"></path>',
    'Monitor' => '<rect width="20" height="14" x="2" y="3" rx="2"></rect><line x1="8" x2="16" y1="21" y2="21"></line><line x1="12" x2="12" y1="17" y2="21"></line>',
    'Accessibility' => '<circle cx="16" cy="4" r="1"></circle><path d="m18 19 1-7-6 1"></path><path d="m5 8 3-3 5.5 3-2.36 3.5"></path><path d="M4.24 14.5a5 5 0 0 0 6.88 6"></path><path d="M13.76 17.5a5 5 0 0 0-6.88-6"></path>',
    'BarChart3' => '<path d="M3 3v16a2 2 0 0 0 2 2h16"></path><path d="M18 17V9"></path><path d="M13 17V5"></path><path d="M8 17v-3"></path>',
    'ShieldCheck' => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path><path d="m9 12 2 2 4-4"></path>',
    'MessageSquare' => '<path d="M22 17a2 2 0 0 1-2 2H6.828a2 2 0 0 0-1.414.586l-2.202 2.202A.71.71 0 0 1 2 21.286V5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2z"></path>',
    'ShieldUser' => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path><path d="M6.376 18.91a6 6 0 0 1 11.249.003"></path><circle cx="12" cy="11" r="4"></circle>',
];

// Only link to routes that actually exist in routes/web.php.
// Features with no dedicated page (PWA, Telegram Bot, Appearance, Accessibility)
// are rendered as non-clickable capability cards rather than promising dead links.
$salaFeatures = [
    ['icon' => 'Smartphone', 'title' => 'កម្មវិធី PWA (ដំឡើងលើទូរស័ព្ទ)', 'desc' => 'ដំឡើងគេហទំព័រនេះនៅលើទូរស័ព្ទ ឬកុំព្យូទ័ររបស់អ្នក ហើយបើកប្រើដូចកម្មវិធីធម្មតាបានគ្រប់ពេលវេលា និងគ្រប់ទីកន្លែង។', 'link' => null, 'bg' => 'bg-indigo-50', 'fg' => 'text-indigo-600'],
    ['icon' => 'Library', 'title' => 'បណ្ណាល័យឌីជីថល', 'desc' => 'ស្វែងរក និងចូលអានសៀវភៅ ព្រមទាំងឯកសារអប់រំផ្សេងៗនៅក្នុងកន្លែងតែមួយ។', 'link' => route('library.index'), 'bg' => 'bg-amber-50', 'fg' => 'text-amber-600'],
    ['icon' => 'School', 'title' => 'ការគ្រប់គ្រងថ្នាក់រៀន', 'desc' => 'គ្រប់គ្រងបន្ទប់រៀន កម្រិតថ្នាក់ និងព័ត៌មានសិស្សប្រកបដោយប្រសិទ្ធភាព។', 'link' => route('classes.index'), 'bg' => 'bg-blue-50', 'fg' => 'text-blue-600'],
    ['icon' => 'CalendarClock', 'title' => 'កាលវិភាគសិក្សា', 'desc' => 'មើលកាលវិភាគ និងម៉ោងសិក្សា ដើម្បីរៀបចំផែនការប្រចាំថ្ងៃរបស់អ្នក។', 'link' => route('timetables.index'), 'bg' => 'bg-violet-50', 'fg' => 'text-violet-600'],
    ['icon' => 'CalendarDays', 'title' => 'ប្រតិទិន', 'desc' => 'មើលកាលបរិច្ឆេទទាំងសុរិយគតិ និងចន្ទគតិខ្មែរ រួមជាមួយថ្ងៃសីល ថ្ងៃឈប់សម្រាកផ្លូវការ និងព្រឹត្តិការណ៍សំខាន់ៗរបស់សាលា។', 'link' => route('calendar.index'), 'bg' => 'bg-emerald-50', 'fg' => 'text-emerald-600'],
    ['icon' => 'UserRound', 'title' => 'ការគ្រប់គ្រងសិស្ស', 'desc' => 'គ្រប់គ្រងប្រវត្តិរូប ព័ត៌មានលម្អិត និងកំណត់ត្រារបស់សិស្សបានយ៉ាងងាយស្រួល។', 'link' => route('students.index'), 'bg' => 'bg-rose-50', 'fg' => 'text-rose-600'],
    ['icon' => 'Presentation', 'title' => 'ការគ្រប់គ្រងគ្រូបង្រៀន', 'desc' => 'គ្រប់គ្រងព័ត៌មានផ្ទាល់ខ្លួន និងការបែងចែកភារកិច្ចរបស់លោកគ្រូអ្នកគ្រូ។', 'link' => route('teachers.index'), 'bg' => 'bg-teal-50', 'fg' => 'text-teal-600'],
    ['icon' => 'Fingerprint', 'title' => 'ការគ្រប់គ្រងវត្តមាន', 'desc' => 'តាមដាន និងត្រួតពិនិត្យវត្តមានសិស្សបានយ៉ាងរហ័ស និងច្បាស់លាស់។', 'link' => route('attendance.index'), 'bg' => 'bg-orange-50', 'fg' => 'text-orange-600'],
    ['icon' => 'GraduationCap', 'title' => 'ការប្រឡង និងលទ្ធផល', 'desc' => 'ពិនិត្យមើលពិន្ទុប្រឡង លទ្ធផល និងវឌ្ឍនភាពនៃការសិក្សារបស់សិស្ស។', 'link' => route('examinations.index'), 'bg' => 'bg-yellow-50', 'fg' => 'text-yellow-600'],
    ['icon' => 'Bell', 'title' => 'ការជូនដំណឹង', 'desc' => 'ទទួលបានសេចក្តីប្រកាស និងដំណឹងថ្មីៗសំខាន់ៗពីប្រព័ន្ធសាលារៀន។', 'link' => route('announcements.index'), 'bg' => 'bg-sky-50', 'fg' => 'text-sky-600'],
    ['icon' => 'Send', 'title' => 'ការជូនដំណឹងតាម Telegram', 'desc' => 'ទទួលបានការជូនដំណឹង និងព័ត៌មានថ្មីៗផ្ញើដោយផ្ទាល់ចូលទៅក្នុងគណនី Telegram របស់អ្នក។', 'link' => null, 'bg' => 'bg-cyan-50', 'fg' => 'text-cyan-600'],
    ['icon' => 'MessageSquare', 'title' => 'សារពីអាណាព្យាបាល', 'desc' => 'អនុញ្ញាតឱ្យអាណាព្យាបាលផ្ញើសារ សំណួរ ឬសំណើសុំច្បាប់ឈប់សម្រាករបស់សិស្សដោយផ្ទាល់មកកាន់គ្រូបន្ទុកថ្នាក់ និងគណៈគ្រប់គ្រងសាលា។', 'link' => route('requests.index'), 'bg' => 'bg-lime-50', 'fg' => 'text-lime-600'],
    ['icon' => 'Languages', 'title' => 'ការកំណត់ភាសា', 'desc' => 'ផ្លាស់ប្តូរភាសានៅក្នុងប្រព័ន្ធទៅតាមតម្រូវការប្រើប្រាស់របស់អ្នក។', 'link' => route('auth.language'), 'bg' => 'bg-fuchsia-50', 'fg' => 'text-fuchsia-600'],
    ['icon' => 'Monitor', 'title' => 'ការកំណត់ផ្ទៃបង្ហាញ', 'desc' => 'ប្តូររវាងទម្រង់ពន្លឺ (Light Mode) និងទម្រង់ងងឹត (Dark Mode) ព្រមទាំងកែតម្រូវរូបរាងបង្ហាញ។', 'link' => null, 'bg' => 'bg-slate-100', 'fg' => 'text-slate-600'],
    ['icon' => 'Accessibility', 'title' => 'ភាពងាយស្រួលប្រើប្រាស់', 'desc' => 'ផ្តល់បទពិសោធន៍ប្រើប្រាស់កាន់តែងាយស្រួល និងបើកទូលាយសម្រាប់អ្នកប្រើប្រាស់គ្រប់តម្រូវការ។', 'link' => null, 'bg' => 'bg-purple-50', 'fg' => 'text-purple-600'],
    ['icon' => 'BarChart3', 'title' => 'របាយការណ៍ និងស្ថិតិ', 'desc' => 'មើលទិន្នន័យសាលារៀន និងការវិភាគសង្ខេបតាមរយៈរបាយការណ៍ដែលច្បាស់លាស់។', 'link' => route('reports.index'), 'bg' => 'bg-red-50', 'fg' => 'text-red-600'],
    ['icon' => 'ShieldCheck', 'title' => 'សុវត្ថិភាពគណនី', 'desc' => 'គ្រប់គ្រងសុវត្ថិភាពគណនី ពាក្យសម្ងាត់ និងសិទ្ធិចូលប្រើប្រាស់ប្រព័ន្ធរបស់អ្នក។', 'link' => route('auth.security'), 'bg' => 'bg-green-50', 'fg' => 'text-green-600'],
    ['icon' => 'ShieldUser', 'title' => 'ការគ្រប់គ្រងសិទ្ធិ និងតួនាទី', 'desc' => 'កំណត់តួនាទី និងសិទ្ធិចូលប្រាស់ប្រាស់ប្រព័ន្ធសម្រាប់អ្នកគ្រប់គ្រង គ្រូបង្រៀន និងសិស្សឱ្យបានច្បាស់លាស់ និងមានសុវត្ថិភាព។', 'link' => route('roles.index'), 'bg' => 'bg-emerald-50', 'fg' => 'text-emerald-700'],
];
@endphp

<section id="platform-features" class="relative overflow-hidden bg-gradient-to-b from-white via-[#f5f9ff] to-white py-16 sm:py-20">
    {{-- Decorative brand glow --}}
    <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
        <div class="absolute left-1/2 top-0 h-[380px] w-[720px] -translate-x-1/2 rounded-full bg-gradient-to-r from-[#0f2d59]/10 via-[#1e3a8a]/10 to-sky-400/10 blur-3xl"></div>
    </div>

    <div class="mx-auto max-w-7xl px-6">
        {{-- Section header --}}
        <div class="mx-auto mb-10 max-w-3xl text-center sm:mb-14">
            <span class="mb-4 inline-flex items-center gap-2 rounded-full border border-[#0f2d59]/15 bg-[#0f2d59]/5 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-[#0f2d59]">
                <i class="fa-solid fa-sparkles text-[10px]"></i> មុខងារពិសេស
            </span>
            <h2 class="mb-4 text-[22px] sm:text-[26px] md:text-[32px] font-bold text-[#0f172a] khmer-text leading-[1.6] md:leading-[1.5] px-4 max-w-full">
                មុខងារពិសេសរបស់ Sala Portal
            </h2>
            <p class="mx-auto max-w-2xl text-base font-medium leading-relaxed text-slate-600 khmer-text sm:text-lg">
                រួមបញ្ចូលមុខងារឌីជីថលដ៏សម្បូរបែប ដើម្បីសម្រួលការសិក្សា ការគ្រប់គ្រង និងការប្រើប្រាស់ប្រព័ន្ធសាលារៀនក្នុងកន្លែងតែមួយ។
            </p>
            <a href="{{ route('dashboard') }}" class="mt-6 inline-flex items-center gap-2 rounded-full bg-[#0f2d59] px-4 py-2 text-sm font-bold text-white shadow-md shadow-[#0f2d59]/25 transition-colors duration-200 hover:bg-[#163d75] active:scale-95">
                មើលមុខងារទាំងអស់
                <i class="fa-solid fa-arrow-right text-[11px]"></i>
            </a>
        </div>

        {{-- Features grid --}}
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-3 lg:grid-cols-3 lg:gap-4 xl:grid-cols-4 xl:gap-4">
            {{-- VAT VAT AI feature card --}}
            <div class="feature-card vat-vat-feature-card group relative flex h-full flex-col rounded-2xl bg-white border border-blue-200/70 p-4 sm:p-5 shadow-sm transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-lg hover:border-blue-300 dark:bg-[#1C1C1E] dark:border-blue-400/20 dark:hover:border-blue-400/40">
                <div class="feature-card-reveal">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-2xl dark:bg-blue-900/25" aria-hidden="true">
                        <img src="/images/robot.png" alt="VAT VAT" class="w-8 h-8 object-contain select-none" draggable="false" />
                    </div>
                    <h3 class="mb-1.5 text-base font-bold leading-snug text-slate-900 dark:text-[#F5F5F7]">
                        ស្គាល់ VAT VAT ហើយឬនៅ?
                    </h3>
                    <p class="text-sm leading-relaxed text-slate-500 dark:text-slate-300">
                        មិត្ត AI ថ្មីរបស់អ្នកនៅ Sala Portal!
                        សួរអ្វីក៏បាន ជជែកក៏បាន
                        ហើយរៀនអ្វីថ្មីៗជាមួយគ្នា។
                    </p>
                    <button
                        type="button"
                        data-vat-vat-open
                        style="font-family: 'Noto Sans Khmer', 'Kantumruy Pro', system-ui, sans-serif !important;"
                        class="mt-4 inline-flex items-center gap-2 rounded-xl bg-[#0071E3] px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-[#0060C7] dark:bg-[#0A84FF] dark:hover:bg-[#0077ED] active:scale-[0.98]"
                    >
                        សាកល្បង VAT VAT
                        <i class="fa-solid fa-arrow-right text-[11px]" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            @foreach ($salaFeatures as $i => $feature)
                <x-feature-card
                    :iconSvg="$salaFeatureIcons[$feature['icon']]"
                    :title="$feature['title']"
                    :desc="$feature['desc']"
                    :link="$feature['link']"
                    :bg="$feature['bg']"
                    :fg="$feature['fg']"
                    :delay="($i % 4) * 70"
                />
            @endforeach
        </div>
    </div>
</section>

<style>
    #platform-features .feature-card-reveal {
        transition: opacity 0.5s ease, transform 0.5s ease;
    }
    #platform-features.features-ready .feature-card-reveal {
        opacity: 0;
        transform: translateY(14px);
    }
    #platform-features.features-ready .feature-card-reveal.is-visible {
        opacity: 1;
        transform: translateY(0);
    }
    @media (prefers-reduced-motion: reduce) {
        #platform-features .feature-card-reveal {
            transition: none !important;
        }
        #platform-features.features-ready .feature-card-reveal {
            opacity: 1 !important;
            transform: none !important;
        }
    }
</style>

<script>
    (function () {
        var vatVatButton = document.querySelector('[data-vat-vat-open]');
        if (vatVatButton) {
            vatVatButton.addEventListener('click', function () {
                window.dispatchEvent(new CustomEvent('vat-vat-open-chat'));
            });
        }

        var section = document.getElementById('platform-features');
        if (!section) return;
        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reduce || !('IntersectionObserver' in window)) return;
        section.classList.add('features-ready');
        var cards = section.querySelectorAll('.feature-card');
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    var reveal = entry.target.querySelector('.feature-card-reveal');
                    if (reveal) reveal.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
        cards.forEach(function (card) { io.observe(card); });
    })();
</script>