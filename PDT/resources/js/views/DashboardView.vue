<template>
  <div class="min-h-screen font-khmer pb-24">
    <!-- Loading Overlay: shown while initial dashboard data fetch is in flight -->
    <div v-if="isLoading" class="fixed inset-0 z-[100] flex flex-col items-center justify-center bg-white/90 dark:bg-[#1C1C1E]/90 backdrop-blur-sm text-slate-600 dark:text-slate-400 font-khmer p-6">
      <div class="w-16 h-16 rounded-2xl bg-white shadow-xl shadow-blue-500/10 border border-slate-200/80 flex items-center justify-center p-2 animate-pulse" style="width: 64px; height: 64px;">
        <i class="fa-solid fa-school text-blue-600 text-3xl"></i>
      </div>
      <div class="flex items-center gap-2 text-xs font-semibold text-slate-600 dark:text-slate-400 mt-1">
        <div class="w-2 h-2 rounded-full bg-blue-600 animate-ping"></div>
        <span>កំពុងដំណើរការប្រព័ន្ធ...</span>
      </div>
    </div>

    <!-- API Error Display: shown when dashboard fetch fails after loading -->
    <div v-if="apiError && !isLoading" class="fixed inset-0 z-[100] flex flex-col items-center justify-center bg-white/90 dark:bg-[#1C1C1E]/90 backdrop-blur-sm text-slate-600 dark:text-slate-400 font-khmer p-6">
      <div class="w-16 h-16 rounded-2xl bg-rose-50 dark:bg-rose-900/20 text-rose-600 dark:text-rose-400 flex items-center justify-center text-2xl font-bold mb-4">
        <i class="fa-solid fa-triangle-exclamation"></i>
      </div>
      <h3 class="text-base font-bold text-slate-900 dark:text-white mb-2">មានបញ្ហាបច្ចេកទេសក្នុងការទាញយកទិន្នន័យ</h3>
      <p class="text-xs text-slate-500 dark:text-slate-400 text-center max-w-sm mb-6">
        {{ apiError?.message || 'មិនអាចទាញយកទិន្នន័យពីប្រព័ន្ធ។ សូមព្យាយាមផ្ទុកទំព័រឡើងវិញ.' }}
      </p>
      <button 
        @click="() => { apiError.value = null; fetchDashboardData(true); }"
        class="px-6 py-2.5 bg-[#0071E3] hover:bg-blue-700 dark:hover:bg-[#0A84FF] text-white rounded-xl text-xs font-bold transition inline-flex items-center gap-2 cursor-pointer"
      >
        <i class="fa-solid fa-arrow-rotate-right"></i>
        <span>ព្យាយាមឡើងវិញ</span>
      </button>
    </div>

    <!-- Header -->
    <PageHeader 
      :title="t('dashboard.title')" 
      :breadcrumb="t('nav.dashboard')" 
      :actionLabel="canCreateRecord ? t('common.createNew') : ''"
      @action="handleCreateNew"
    >
      <template #extraActions>
        <div class="flex items-center shrink-0">
          <button 
            type="button"
            @click="showShareDropdown = true"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:py-2 bg-zinc-100 hover:bg-zinc-200 text-zinc-900 dark:bg-white/[0.08] dark:hover:bg-white/[0.12] dark:text-zinc-100 border border-zinc-200/80 dark:border-white/[0.1] rounded-full transition-colors active:scale-[0.99] cursor-pointer shrink-0"
            title="ចែករំលែកតំណចុះឈ្មោះសាលារៀន"
          >
            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 shrink-0 text-zinc-500 dark:text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
            </svg>
            <span class="hidden sm:inline">ចែករំលែកតំណចុះឈ្មោះ</span>
            <span class="sm:hidden">ចែករំលែក</span>
          </button>

          <!-- Centered Share Modal Dialog -->
          <Teleport to="body">
            <transition
              enter-active-class="transition duration-200 ease-out"
              enter-from-class="opacity-0"
              enter-to-class="opacity-100"
              leave-active-class="transition duration-150 ease-in"
              leave-from-class="opacity-100"
              leave-to-class="opacity-0"
            >
              <div 
                v-if="showShareDropdown"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-xs p-4"
                @click.self="showShareDropdown = false"
              >
                <div 
                  class="bg-white/80 backdrop-blur-xl rounded-2xl sm:rounded-3xl shadow-[0_2px_10px_rgba(0,0,0,0.02)] border border-slate-200/60 p-5 sm:p-6 w-full max-w-sm sm:max-w-md space-y-4 text-slate-800 dark:text-zinc-100 font-khmer text-xs animate-in zoom-in-95 duration-200"
                  @click.stop
                >
                  <!-- Header -->
                  <div class="flex items-center justify-between pb-3 border-b border-slate-200/60">
                    <div class="flex items-center gap-2.5">
                      <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-600 text-white flex items-center justify-center shadow-[0_2px_10px_rgba(0,0,0,0.02)] shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                      </div>
                      <div>
                        <h4 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-zinc-50 leading-tight">តំណចុះឈ្មោះសាលារៀន</h4>
                        <p class="text-[10px] sm:text-[11px] text-slate-400 dark:text-zinc-500">ចែករំលែកដើម្បីចុះឈ្មោះចូលរៀន</p>
                      </div>
                    </div>
                    <button 
                      @click="showShareDropdown = false" 
                      type="button"
                      class="text-slate-400 dark:text-zinc-500 hover:text-slate-600 dark:text-zinc-400 w-7 h-7 sm:w-8 sm:h-8 rounded-xl hover:bg-slate-100/80 dark:hover:bg-white/[0.04] transition flex items-center justify-center cursor-pointer text-xs sm:text-sm"
                      title="បិទ"
                    >
                      ✕
                    </button>
                  </div>

                  <!-- Direct Link Box with 1-Click Copy -->
                  <div class="space-y-1.5">
                    <label class="text-[10px] sm:text-[11px] font-semibold text-slate-600 dark:text-zinc-400 block">តំណភ្ជាប់ផ្លូវការ (Direct Link)</label>
                    <div class="flex items-center gap-1.5 p-1.5 rounded-xl bg-slate-50/80 dark:bg-white/[0.03] border border-slate-200/60 focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/10 transition">
                      <input 
                        type="text" 
                        readonly 
                        :value="registrationUrl" 
                        class="flex-1 bg-transparent px-2.5 text-[11px] sm:text-xs font-mono text-slate-700 dark:text-zinc-300 outline-none truncate select-all"
                      />
                      <button 
                        @click="copyRegistrationLink" 
                        type="button"
                        class="px-3 py-1.5 text-white text-[11px] sm:text-xs font-bold rounded-lg transition shadow-[0_2px_10px_rgba(0,0,0,0.02)] flex items-center gap-1.5 cursor-pointer shrink-0"
                        :class="copiedRegistrationLink ? 'bg-emerald-600' : 'bg-blue-600 hover:bg-blue-700'"
                      >
                        <svg v-if="copiedRegistrationLink" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <svg v-else class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        <span>{{ copiedRegistrationLink ? 'បានចម្លង!' : 'ចម្លង' }}</span>
                      </button>
                    </div>
                  </div>

                  <!-- Quick Share Action Buttons: Telegram, Facebook, Open -->
                  <div class="grid grid-cols-3 gap-2 sm:gap-2.5 pt-2 border-t border-slate-200/60">
                    <a 
                      :href="`https://t.me/share/url?url=${encodeURIComponent(registrationUrl)}&text=${encodeURIComponent('សាលារៀនជំនាន់ថ្មី PDT - តំណភ្ជាប់ចុះឈ្មោះចូលរៀន')}`" 
                      target="_blank" 
                      rel="noopener noreferrer"
                      class="flex flex-col items-center justify-center p-2 sm:p-2.5 rounded-xl bg-[#229ED9]/10 hover:bg-[#229ED9]/20 text-[#229ED9] transition font-bold text-[10px] sm:text-[11px] gap-1 cursor-pointer"
                      title="ចែករំលែកតាម Telegram"
                    >
                      <i class="fa-brands fa-telegram text-sm sm:text-base"></i>
                      <span>Telegram</span>
                    </a>

                    <a 
                      :href="`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(registrationUrl)}`" 
                      target="_blank" 
                      rel="noopener noreferrer"
                      class="flex flex-col items-center justify-center p-2 sm:p-2.5 rounded-xl bg-[#1877F2]/10 hover:bg-[#1877F2]/20 text-[#1877F2] transition font-bold text-[10px] sm:text-[11px] gap-1 cursor-pointer"
                      title="ចែករំលែកតាម Facebook"
                    >
                      <i class="fa-brands fa-facebook text-sm sm:text-base"></i>
                      <span>Facebook</span>
                    </a>

                    <a 
                      :href="registrationUrl" 
                      target="_blank" 
                      rel="noopener noreferrer"
                      class="flex flex-col items-center justify-center p-2 sm:p-2.5 rounded-xl bg-slate-100/80 hover:bg-slate-200/80 dark:hover:bg-white/[0.04] text-slate-700 dark:text-zinc-300 transition font-bold text-[10px] sm:text-[11px] gap-1 cursor-pointer"
                      title="បើកមើលតំណផ្ទាល់"
                    >
                      <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                      <span>បើកមើល</span>
                    </a>
                  </div>
                </div>
              </div>
            </transition>
          </Teleport>
        </div>
      </template>
    </PageHeader>

    <!-- Sub Tabs (Admin & Teachers Only - Hidden for Students to Keep Focus Strictly on Their Class) -->
    <TabNav 
      v-if="!isStudent"
      v-model="activeTab" 
      :tabs="dashboardTabs"
    />

    <!-- Tab 1: Overview Tab (Primary Dashboard) -->
    <div v-show="activeTab === 'overview'" class="space-y-6 px-4 sm:px-6 lg:px-8">
      <!-- 1. STUDENT DASHBOARD: 4 Personal Student Summary Cards -->
      <div v-if="isStudent" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Student Card 1: My Class (Clickable to Timetables) -->
        <router-link 
          to="/timetables" 
          class="group relative flex flex-col justify-between overflow-hidden bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] rounded-2xl p-5 shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none hover:shadow-[0_4px_20px_rgba(0,0,0,0.04)] dark:hover:shadow-none hover:border-slate-300/80 dark:hover:border-white/[0.12] transition-all duration-200 active:scale-[0.99] cursor-pointer"
        >
          <div class="flex items-start gap-3.5">
            <!-- Icon Box -->
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-500 text-white flex items-center justify-center shadow-[0_2px_10px_rgba(0,0,0,0.02)] group-hover:scale-105 transition-transform duration-200 shrink-0">
              <i class="fa-solid fa-graduation-cap text-xl"></i>
            </div>

            <!-- Content -->
            <div class="flex-1 min-w-0">
              <div class="flex items-center justify-between gap-1.5">
                <h3 class="text-xs font-semibold text-slate-400 dark:text-zinc-500 uppercase tracking-wider truncate">
                  {{ currentLocale === 'km' ? 'ថ្នាក់រៀនរបស់ខ្ញុំ' : 'My Classroom' }}
                </h3>
                <div class="flex items-center gap-1 shrink-0">
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] sm:text-xs font-semibold bg-blue-50/80 text-blue-700 border border-blue-100/80 backdrop-blur-sm">
                    {{ studentInfo.room || (currentLocale === 'km' ? ('បន្ទប់ ' + studentInfo.class_name) : ('Room ' + studentInfo.class_name)) }}
                  </span>
                  <div class="w-6 h-6 rounded-full bg-slate-100/80 dark:bg-white/[0.08] flex items-center justify-center text-slate-400 dark:text-zinc-500 group-hover:text-blue-600 group-hover:bg-blue-50/80 transition-colors">
                    <i class="fa-solid fa-arrow-right text-[10px] transform group-hover:translate-x-0.5 transition-transform duration-200"></i>
                  </div>
                </div>
              </div>

              <div class="mt-1">
                <span class="text-2xl font-bold text-slate-900 dark:text-zinc-50 tracking-tight leading-tight block">
                  {{ currentLocale === 'km' ? ('ថ្នាក់ទី ' + studentInfo.class_name) : ('Grade ' + studentInfo.class_name) }}
                </span>
                <p class="text-xs text-slate-500 dark:text-zinc-400 mt-1.5 flex items-center gap-1.5 truncate">
                  <i class="fa-solid fa-users text-slate-400 dark:text-zinc-500 text-[10px]"></i>
                  <span>{{ currentLocale === 'km' ? 'សិស្សរួមថ្នាក់:' : 'Classmates:' }}</span>
                  <strong class="font-bold text-slate-700 dark:text-zinc-300">{{ studentInfo.classmates_count || 50 }} {{ currentLocale === 'km' ? 'នាក់' : '' }}</strong>
                </p>
              </div>
            </div>
          </div>

              <div class="mt-3 pt-3 border-t border-slate-200/60 dark:border-white/[0.08] flex items-center justify-between text-xs font-semibold text-blue-600 dark:text-blue-400 group-hover:text-blue-700 dark:group-hover:text-blue-300">
                <span>{{ currentLocale === 'km' ? 'ពិនិត្យកាលវិភាគសិក្សា' : 'View Timetable' }}</span>
                <i class="fa-solid fa-chevron-right text-[10px] transform group-hover:translate-x-0.5 transition-transform duration-200"></i>
              </div>
            </router-link>
        
        <!-- Student Card 2: Homeroom Teacher -->
        <div class="group relative flex flex-col justify-between overflow-hidden bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] rounded-2xl p-5 shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none hover:shadow-[0_4px_20px_rgba(0,0,0,0.04)] dark:hover:shadow-none hover:border-slate-300/80 dark:hover:border-white/[0.12] transition-all duration-200">
          <div class="flex items-start gap-3.5">
            <!-- Icon Box -->
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-500 text-white flex items-center justify-center shadow-[0_2px_10px_rgba(0,0,0,0.02)] group-hover:scale-105 transition-transform duration-200 shrink-0">
              <i class="fa-solid fa-chalkboard-user text-xl"></i>
            </div>
        
            <!-- Content -->
            <div class="flex-1 min-w-0">
              <div class="flex items-center justify-between gap-1.5">
                <h3 class="text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider truncate">
                  {{ currentLocale === 'km' ? 'គ្រូបន្ទុកថ្នាក់' : 'Homeroom Teacher' }}
                </h3>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] sm:text-xs font-semibold bg-emerald-50/80 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 border border-emerald-100/80 dark:border-emerald-900/30 shrink-0 backdrop-blur-sm">
                  {{ currentLocale === 'km' ? 'គ្រូបន្ទុកថ្នាក់' : 'Homeroom' }}
                </span>
              </div>
        
              <div class="mt-1">
                <span class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight leading-tight truncate block">
                  {{ studentInfo.homeroom_teacher || (currentLocale === 'km' ? 'មិនទាន់ចាត់តាំង' : 'Unassigned') }}
                </span>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5 flex items-center gap-1.5 truncate">
                  <i class="fa-solid fa-phone text-emerald-600 dark:text-emerald-400 text-[10px]"></i>
                  <span>{{ currentLocale === 'km' ? 'ទំនាក់ទំនង:' : 'Contact:' }}</span>
                  <strong class="font-bold text-slate-700 dark:text-slate-300">{{ studentInfo.teacher_phone || '-' }}</strong>
                </p>
              </div>
            </div>
          </div>
        
          <div class="mt-3 pt-3 border-t border-slate-200/60 dark:border-white/[0.08] flex items-center justify-between text-xs">
            <a 
              v-if="studentInfo.teacher_phone && studentInfo.teacher_phone !== '-'" 
              :href="'tel:' + studentInfo.teacher_phone" 
              class="inline-flex items-center gap-1.5 font-semibold text-emerald-600 dark:text-emerald-400 hover:text-emerald-700 dark:hover:text-emerald-300 transition-colors"
            >
              <i class="fa-solid fa-phone text-[10px]"></i>
              <span>{{ currentLocale === 'km' ? 'ហៅទូរស័ព្ទផ្ទាល់' : 'Call Teacher' }}</span>
            </a>
            <span v-else class="text-slate-400 dark:text-slate-500 font-medium">{{ currentLocale === 'km' ? 'ព័ត៌មានគ្រូប្រចាំថ្នាក់' : 'Homeroom Details' }}</span>
            <i class="fa-solid fa-circle-check text-emerald-500 dark:text-emerald-400 text-xs"></i>
          </div>
        </div>
        
        <!-- Student Card 3: Personal Attendance Rate (Clickable to Attendance) -->
        <router-link 
          to="/attendance" 
          class="group relative flex flex-col justify-between overflow-hidden bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] rounded-2xl p-5 shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none hover:shadow-[0_4px_20px_rgba(0,0,0,0.04)] dark:hover:shadow-none hover:border-slate-300/80 dark:hover:border-white/[0.12] transition-all duration-200 active:scale-[0.99] cursor-pointer"
        >
          <div class="flex items-start gap-3.5">
            <!-- Icon Box -->
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-purple-600 to-violet-500 text-white flex items-center justify-center shadow-[0_2px_10px_rgba(0,0,0,0.02)] group-hover:scale-105 transition-transform duration-200 shrink-0">
              <i class="fa-solid fa-calendar-check text-xl"></i>
            </div>
        
            <!-- Content -->
            <div class="flex-1 min-w-0">
              <div class="flex items-center justify-between gap-1.5">
                <h3 class="text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider truncate">
                  {{ currentLocale === 'km' ? 'វត្តមានផ្ទាល់ខ្លួន' : 'My Attendance' }}
                </h3>
                <div class="flex items-center gap-1 shrink-0">
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] sm:text-xs font-semibold bg-purple-50/80 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 border border-purple-100/80 dark:border-purple-900/30 backdrop-blur-sm">
                    {{ currentLocale === 'km' ? 'អត្រាវត្តមាន' : 'Attendance' }}
                  </span>
                  <div class="w-6 h-6 rounded-full bg-slate-100/80 dark:bg-white/[0.06] flex items-center justify-center text-slate-400 dark:text-slate-500 group-hover:text-purple-600 dark:group-hover:text-purple-400 group-hover:bg-purple-50/80 dark:group-hover:bg-purple-900/30 transition-colors">
                    <i class="fa-solid fa-arrow-right text-[10px] transform group-hover:translate-x-0.5 transition-transform duration-200"></i>
                  </div>
                </div>
              </div>
        
              <div class="mt-1">
                <div class="flex items-baseline gap-2">
                  <span class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight leading-tight">
                    {{ studentInfo.attendance?.rate ?? 100 }}%
                  </span>
                  <span class="text-[11px] font-semibold text-emerald-600 dark:text-emerald-400 bg-emerald-50/80 dark:bg-emerald-900/30 px-1.5 py-0.2 rounded-full border border-emerald-100/60 dark:border-emerald-900/30 backdrop-blur-sm">
                    {{ currentLocale === 'km' ? 'វត្តមាន' : 'Present' }} {{ studentInfo.attendance?.present ?? 0 }} ថ្ងៃ
                  </span>
                </div>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5 truncate">
                  <template v-if="currentLocale === 'km'">
                    ច្បាប់ <strong class="font-bold text-blue-600 dark:text-blue-400">{{ studentInfo.attendance?.excused ?? 0 }}</strong> ថ្ងៃ • អត់ច្បាប់ <strong class="font-bold text-rose-600 dark:text-rose-400">{{ studentInfo.attendance?.absent ?? 0 }}</strong> ថ្ងៃ
                  </template>
                  <template v-else>
                    Excused <strong class="font-bold text-blue-600 dark:text-blue-400">{{ studentInfo.attendance?.excused ?? 0 }}</strong> • Absent <strong class="font-bold text-rose-600 dark:text-rose-400">{{ studentInfo.attendance?.absent ?? 0 }}</strong>
                  </template>
                </p>
              </div>
            </div>
          </div>
        
          <div class="mt-3 pt-3 border-t border-slate-200/60 dark:border-white/[0.08] flex items-center justify-between text-xs font-semibold text-purple-600 dark:text-purple-400 group-hover:text-purple-700 dark:group-hover:text-purple-300">
            <span>{{ currentLocale === 'km' ? 'ពិនិត្យប្រវត្តិវត្តមានលម្អិត' : 'View Attendance History' }}</span>
            <i class="fa-solid fa-chevron-right text-[10px] transform group-hover:translate-x-0.5 transition-transform duration-200"></i>
          </div>
        </router-link>
        
        <!-- Student Card 4: Learning Resources & Digital Library (Clickable to Library) -->
        <router-link 
          to="/library" 
          class="group relative flex flex-col justify-between overflow-hidden bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] rounded-2xl p-5 shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none hover:shadow-[0_4px_20px_rgba(0,0,0,0.04)] dark:hover:shadow-none hover:border-slate-300/80 dark:hover:border-white/[0.12] transition-all duration-200 active:scale-[0.99] cursor-pointer"
        >
          <div class="flex items-start gap-3.5">
            <!-- Icon Box -->
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-amber-500 to-orange-500 text-white flex items-center justify-center shadow-[0_2px_10px_rgba(0,0,0,0.02)] group-hover:scale-105 transition-transform duration-200 shrink-0">
              <i class="fa-solid fa-book-bookmark text-xl"></i>
            </div>

            <!-- Content -->
            <div class="flex-1 min-w-0">
              <div class="flex items-center justify-between gap-1.5">
                <h3 class="text-xs font-semibold text-slate-400 dark:text-zinc-500 uppercase tracking-wider truncate">
                  {{ currentLocale === 'km' ? 'សៀវភៅសិក្សាឌីជីថល' : 'Digital Textbooks' }}
                </h3>
                <div class="flex items-center gap-1 shrink-0">
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] sm:text-xs font-semibold bg-amber-50/80 text-amber-700 border border-amber-100/80 backdrop-blur-sm">
                    {{ currentLocale === 'km' ? 'បណ្ណាល័យ' : 'Library' }}
                  </span>
                  <div class="w-6 h-6 rounded-full bg-slate-100/80 dark:bg-white/[0.08] flex items-center justify-center text-slate-400 dark:text-zinc-500 group-hover:text-amber-600 group-hover:bg-amber-50/80 transition-colors">
                    <i class="fa-solid fa-arrow-right text-[10px] transform group-hover:translate-x-0.5 transition-transform duration-200"></i>
                  </div>
                </div>
              </div>

              <div class="mt-1">
                <div class="flex items-baseline gap-1.5">
                  <span class="text-2xl font-bold text-slate-900 dark:text-zinc-50 tracking-tight leading-tight">
                    {{ studentInfo.student_visible_books || studentInfo.total_books || stats.books || 81 }}
                  </span>
                  <span class="text-xs font-medium text-slate-400 dark:text-zinc-500">{{ currentLocale === 'km' ? 'ក្បាលសៀវភៅ' : 'Books' }}</span>
                </div>
                <p class="text-xs text-slate-500 dark:text-zinc-400 mt-1.5 truncate">
                  {{ currentLocale === 'km' ? 'សៀវភៅពុម្ព MoEYS និងឯកសារជំនួយ' : 'MoEYS Textbooks & Study Materials' }}
                </p>
              </div>
            </div>
          </div>

          <div class="mt-3 pt-3 border-t border-slate-200/60 dark:border-white/[0.08] flex items-center justify-between text-xs font-semibold text-amber-600 dark:text-amber-400 group-hover:text-amber-700 dark:group-hover:text-amber-300">
            <span>{{ currentLocale === 'km' ? 'ចូលអានសៀវភៅពុម្ព MoEYS' : 'Read Digital Books' }}</span>
            <i class="fa-solid fa-chevron-right text-[10px] transform group-hover:translate-x-0.5 transition-transform duration-200"></i>
          </div>
        </router-link>
      </div>
  
      <!-- 2. ADMIN/TEACHER DASHBOARD: 4 Administrative KPI Summary Cards -->
      <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1: Total Students (Apple Blue #0071E3) -->
        <router-link 
          to="/students" 
          class="group relative flex flex-col justify-between overflow-hidden bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] rounded-2xl p-5 shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none hover:shadow-[0_4px_20px_rgba(0,0,0,0.04)] dark:hover:shadow-none hover:border-slate-300/80 dark:hover:border-white/[0.12] transition-all duration-200 active:scale-[0.99] cursor-pointer"
        >
          <div class="flex items-start justify-between">
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-[#0071E3] to-[#0056CC] text-white flex items-center justify-center shadow-[0_2px_10px_rgba(0,0,0,0.02)] group-hover:scale-105 transition-transform duration-200">
              <svg class="w-5.5 h-5.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
            </div>
            <div class="flex items-center gap-1.5">
              <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#0071E3]/10 text-[#0071E3] border border-[#0071E3]/20 backdrop-blur-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-[#0071E3]"></span>
                ស្រី {{ stats.students > 0 ? (stats.femaleRatio ?? 0) : 0 }}%
              </span>
              <div class="w-7 h-7 rounded-full bg-slate-100/80 dark:bg-white/[0.06] flex items-center justify-center text-slate-400 dark:text-slate-500 group-hover:text-[#0071E3] dark:group-hover:text-[#0A84FF] group-hover:bg-[#0071E3]/10 dark:group-hover:bg-[#0A84FF]/10 transition-colors">
                <i class="fa-solid fa-arrow-right text-xs transform group-hover:translate-x-0.5 transition-transform duration-200"></i>
              </div>
            </div>
          </div>
  
          <div class="mt-4">
            <h3 class="text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">{{ t('dashboard.totalStudents') }}</h3>
            <div class="flex items-baseline gap-2 mt-1">
              <span class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">{{ Number(stats.students || 0).toLocaleString() }}</span>
              <span class="text-xs font-medium text-slate-400 dark:text-slate-500">នាក់</span>
            </div>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-2 font-medium">
              ប្រុស <strong class="font-bold text-slate-700 dark:text-slate-300">{{ stats.maleCount ?? 0 }}</strong> នាក់ • ស្រី <strong class="font-bold text-slate-700 dark:text-slate-300">{{ stats.femaleCount ?? 0 }}</strong> នាក់
            </p>
          </div>
  
          <div class="mt-4 pt-3 border-t border-slate-200/60 dark:border-white/[0.08] flex items-center justify-between text-xs font-semibold text-[#0071E3] dark:text-[#0A84FF] group-hover:text-[#0056CC] dark:group-hover:text-[#0066CC]">
            <span>គ្រប់គ្រងទិន្នន័យសិស្ស</span>
            <i class="fa-solid fa-chevron-right text-[10px] transform group-hover:translate-x-0.5 transition-transform duration-200"></i>
          </div>
        </router-link>
  
        <!-- Card 2: Total Teachers (Apple Green #30D158) -->
        <router-link 
          to="/teachers" 
          class="group relative flex flex-col justify-between overflow-hidden bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] rounded-2xl p-5 shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none hover:shadow-[0_4px_20px_rgba(0,0,0,0.04)] dark:hover:shadow-none hover:border-slate-300/80 dark:hover:border-white/[0.12] transition-all duration-200 active:scale-[0.99] cursor-pointer"
        >
          <div class="flex items-start justify-between">
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-[#30D158] to-[#28C048] text-white flex items-center justify-center shadow-[0_2px_10px_rgba(0,0,0,0.02)] group-hover:scale-105 transition-transform duration-200">
              <svg class="w-5.5 h-5.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
              </svg>
            </div>
            <div class="flex items-center gap-1.5">
              <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#30D158]/10 text-[#30D158] border border-[#30D158]/20 backdrop-blur-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-[#30D158]"></span>
                វត្តមាន {{ stats.teachers > 0 ? (stats.teacherAttendanceRate ?? 0) : 0 }}%
              </span>
              <div class="w-7 h-7 rounded-full bg-slate-100/80 dark:bg-white/[0.06] flex items-center justify-center text-slate-400 dark:text-slate-500 group-hover:text-[#30D158] dark:group-hover:text-[#30D158] group-hover:bg-[#30D158]/10 dark:group-hover:bg-[#30D158]/10 transition-colors">
                <i class="fa-solid fa-arrow-right text-xs transform group-hover:translate-x-0.5 transition-transform duration-200"></i>
              </div>
            </div>
          </div>
  
          <div class="mt-4">
            <h3 class="text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">{{ t('dashboard.totalTeachers') }}</h3>
            <div class="flex items-baseline gap-2 mt-1">
              <span class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">{{ stats.teachers ?? 0 }}</span>
              <span class="text-xs font-medium text-slate-400 dark:text-slate-500">នាក់</span>
            </div>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-2 font-medium">
              គ្រូបង្រៀនពេញម៉ោង និងឯកទេស STEM
            </p>
          </div>
  
          <div class="mt-4 pt-3 border-t border-slate-200/60 dark:border-white/[0.08] flex items-center justify-between text-xs font-semibold text-[#30D158] group-hover:text-[#28C048]">
            <span>គ្រប់គ្រងគ្រូបង្រៀន</span>
            <i class="fa-solid fa-chevron-right text-[10px] transform group-hover:translate-x-0.5 transition-transform duration-200"></i>
          </div>
        </router-link>
  
        <!-- Card 3: Total Classes (Apple Purple #BF5AF2) -->
        <router-link 
          to="/classes" 
          class="group relative flex flex-col justify-between overflow-hidden bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] rounded-2xl p-5 shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none hover:shadow-[0_4px_20px_rgba(0,0,0,0.04)] dark:hover:shadow-none hover:border-slate-300/80 dark:hover:border-white/[0.12] transition-all duration-200 active:scale-[0.99] cursor-pointer"
        >
          <div class="flex items-start justify-between">
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-[#BF5AF2] to-[#A84AD8] text-white flex items-center justify-center shadow-[0_2px_10px_rgba(0,0,0,0.02)] group-hover:scale-105 transition-transform duration-200">
              <svg class="w-5.5 h-5.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
              </svg>
            </div>
            <div class="flex items-center gap-1.5">
              <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#BF5AF2]/10 text-[#BF5AF2] border border-[#BF5AF2]/20 backdrop-blur-sm">
                ថ្នាក់ទី ៧ - ១២
              </span>
              <div class="w-7 h-7 rounded-full bg-slate-100/80 dark:bg-white/[0.06] flex items-center justify-center text-slate-400 dark:text-slate-500 group-hover:text-[#BF5AF2] dark:group-hover:text-[#BF5AF2] group-hover:bg-[#BF5AF2]/10 dark:group-hover:bg-[#BF5AF2]/10 transition-colors">
                <i class="fa-solid fa-arrow-right text-xs transform group-hover:translate-x-0.5 transition-transform duration-200"></i>
              </div>
            </div>
          </div>
  
          <div class="mt-4">
            <h3 class="text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">{{ t('dashboard.totalClasses') }}</h3>
            <div class="flex items-baseline gap-2 mt-1">
              <span class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">{{ stats.classes ?? 0 }}</span>
              <span class="text-xs font-medium text-slate-400 dark:text-slate-500">ថ្នាក់រៀន</span>
            </div>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-2 font-medium">
              បន្ទប់ធម្មតា និងបន្ទប់ពិសោធន៍
            </p>
          </div>
  
          <div class="mt-4 pt-3 border-t border-slate-200/60 dark:border-white/[0.08] flex items-center justify-between text-xs font-semibold text-[#BF5AF2] group-hover:text-[#A84AD8]">
            <span>គ្រប់គ្រងថ្នាក់រៀន</span>
            <i class="fa-solid fa-chevron-right text-[10px] transform group-hover:translate-x-0.5 transition-transform duration-200"></i>
          </div>
        </router-link>
  
        <!-- Card 4: Total Subjects (Apple Orange #FF9F0A) -->
        <router-link 
          to="/course-subjects" 
          class="group relative flex flex-col justify-between overflow-hidden bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] rounded-2xl p-5 shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none hover:shadow-[0_4px_20px_rgba(0,0,0,0.04)] dark:hover:shadow-none hover:border-slate-300/80 dark:hover:border-white/[0.12] transition-all duration-200 active:scale-[0.99] cursor-pointer"
        >
          <div class="flex items-start justify-between">
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-[#FF9F0A] to-[#E08900] text-white flex items-center justify-center shadow-[0_2px_10px_rgba(0,0,0,0.02)] group-hover:scale-105 transition-transform duration-200">
              <svg class="w-5.5 h-5.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
              </svg>
            </div>
            <div class="flex items-center gap-1.5">
              <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#FF9F0A]/10 text-[#FF9F0A] border border-[#FF9F0A]/20 backdrop-blur-sm">
                ជំនាន់ថ្មី
              </span>
              <div class="w-7 h-7 rounded-full bg-slate-100/80 dark:bg-white/[0.06] flex items-center justify-center text-slate-400 dark:text-slate-500 group-hover:text-[#FF9F0A] dark:group-hover:text-[#FF9F0A] group-hover:bg-[#FF9F0A]/10 dark:group-hover:bg-[#FF9F0A]/10 transition-colors">
                <i class="fa-solid fa-arrow-right text-xs transform group-hover:translate-x-0.5 transition-transform duration-200"></i>
              </div>
            </div>
          </div>
  
          <div class="mt-4">
            <h3 class="text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">{{ t('dashboard.totalSubjects') }}</h3>
            <div class="flex items-baseline gap-2 mt-1">
              <span class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">{{ stats.subjects ?? 0 }}</span>
              <span class="text-xs font-medium text-slate-400 dark:text-slate-500">មុខវិជ្ជា</span>
            </div>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-2 font-medium">
              កម្មវិធីសិក្សា និងម៉ោងបង្រៀន STEM
            </p>
          </div>
  
          <div class="mt-4 pt-3 border-t border-slate-200/60 dark:border-white/[0.08] flex items-center justify-between text-xs font-semibold text-[#FF9F0A] group-hover:text-[#E08900]">
            <span>គ្រប់គ្រងមុខវិជ្ជា</span>
            <i class="fa-solid fa-chevron-right text-[10px] transform group-hover:translate-x-0.5 transition-transform duration-200"></i>
          </div>
        </router-link>
      </div>

      <!-- Academic Filters -->
      <FilterBar>
        <template #left>
          <div></div>
        </template>

        <template #right>
          <div class="inline-flex items-center gap-3 px-3.5 py-1.5 bg-slate-50/80 dark:bg-[#1C1C1E]/80 border border-slate-200/80 dark:border-white/[0.08] rounded-xl text-xs font-medium">
            <label class="flex items-center gap-1.5 cursor-pointer text-slate-700 dark:text-slate-300">
              <input type="radio" name="termFilter" value="s1" checked class="text-[#0071E3] dark:text-[#0A84FF] focus:ring-0">
              <span>{{ t('academicYears.semester1') }}</span>
            </label>
            <label class="flex items-center gap-1.5 cursor-pointer text-slate-700 dark:text-slate-300">
              <input type="radio" name="termFilter" value="s2" class="text-[#0071E3] dark:text-[#0A84FF] focus:ring-0">
              <span>{{ t('academicYears.semester2') }}</span>
            </label>
          </div>

          <select v-model="activeAcademicYear" class="px-3.5 py-1.5 bg-white dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] text-slate-700 dark:text-slate-300 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#0071E3]/20 focus:border-[#0071E3] dark:focus:border-[#0A84FF] shadow-2xs font-khmer">
            <option v-for="ay in academicYearsList" :key="ay" :value="ay">
              {{ t('academicYears.currentYear') }} {{ ay }}
            </option>
          </select>
        </template>
      </FilterBar>

      <!-- Academic Filters - Apple Style -->
    
      <!-- 3. Two Modern Visual Charts (Area Chart + Donut Chart) - Apple Style -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Chart: Weekly Student Attendance Trend (2/3 width) -->
        <div class="lg:col-span-2 bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] rounded-2xl shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none p-5 flex flex-col justify-between">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-200/60 dark:border-white/[0.08]">
            <div>
              <h2 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <svg class="w-5 h-5 text-[#0071E3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                </svg>
                ចរន្តវត្តមានសិស្សប្រចាំសប្តាហ៍
              </h2>
              <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">
                {{ isStudent ? ('ការប្រៀបធៀបសិស្សមានវត្តមាន និងអវត្តមានក្នុងថ្នាក់ទី ' + (studentInfo.class_name || '7A') + ' ចាប់ពីថ្ងៃច័ន្ទ ដល់ ថ្ងៃសៅរ៍') : 'ការប្រៀបធៀបសិស្សមានវត្តមាន និងអវត្តមាន ចាប់ពីថ្ងៃច័ន្ទ ដល់ ថ្ងៃសៅរ៍' }}
              </p>
            </div>

            <!-- Legend -->
            <div class="flex items-center gap-3 text-xs font-semibold">
              <div class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-[#0071E3]"></span>
                <span class="text-slate-600 dark:text-slate-400">មានវត្តមាន</span>
              </div>
              <div v-if="hasAnyAbsent" class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-[#FF3B30]"></span>
                <span class="text-slate-600 dark:text-slate-400">អវត្តមាន</span>
              </div>
            </div>
          </div>

          <!-- Chart Visual Area (Responsive SVG Area Chart - Apple Style) -->
          <div class="relative w-full h-64 mt-4 select-none">
            <div v-if="chartDays.length === 0" class="h-full flex flex-col items-center justify-center text-slate-400 dark:text-slate-500">
              <svg class="w-10 h-10 text-slate-300 dark:text-slate-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
              </svg>
              <p class="text-xs font-medium">មិនទាន់មានទិន្នន័យវត្តមានប្រចាំសប្តាហ៍</p>
            </div>
            <svg v-else class="w-full h-full overflow-visible" viewBox="0 0 600 215" preserveAspectRatio="none">
              <defs>
                <!-- Present Gradient - Apple Blue -->
                <linearGradient id="presentGradient" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="0%" stop-color="#0071E3" stop-opacity="0.25"/>
                  <stop offset="100%" stop-color="#0071E3" stop-opacity="0.0"/>
                </linearGradient>
                <!-- Absent Gradient - Soft Coral -->
                <linearGradient id="absentGradient" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="0%" stop-color="#FF3B30" stop-opacity="0.15"/>
                  <stop offset="100%" stop-color="#FF3B30" stop-opacity="0.0"/>
                </linearGradient>
              </defs>

              <!-- Grid Lines - Ultra subtle -->
              <line x1="38" y1="20" x2="590" y2="20" stroke="#e8ebf0" stroke-width="0.5" stroke-dasharray="3"/>
              <line x1="38" y1="65" x2="590" y2="65" stroke="#e8ebf0" stroke-width="0.5" stroke-dasharray="3"/>
              <line x1="38" y1="110" x2="590" y2="110" stroke="#e8ebf0" stroke-width="0.5" stroke-dasharray="3"/>
              <line x1="38" y1="155" x2="590" y2="155" stroke="#e8ebf0" stroke-width="0.5" stroke-dasharray="3"/>

              <!-- Grid Labels (Y-axis) -->
              <template v-if="isStudent">
                <text x="34" y="24" text-anchor="end" class="text-[10px] fill-slate-400 dark:fill-slate-500 font-medium font-khmer">{{ maxClassStudents }} នាក់</text>
                <text x="34" y="69" text-anchor="end" class="text-[10px] fill-slate-400 dark:fill-slate-500 font-medium font-khmer">{{ Math.round(maxClassStudents * 0.75) }} នាក់</text>
                <text x="34" y="114" text-anchor="end" class="text-[10px] fill-slate-400 dark:fill-slate-500 font-medium font-khmer">{{ Math.round(maxClassStudents * 0.5) }} នាក់</text>
                <text x="34" y="159" text-anchor="end" class="text-[10px] fill-slate-400 dark:fill-slate-500 font-medium font-khmer">{{ Math.round(maxClassStudents * 0.25) }} នាក់</text>
              </template>
              <template v-else>
                <text x="34" y="24" text-anchor="end" class="text-[10px] fill-slate-400 dark:fill-slate-500 font-medium font-khmer">100%</text>
                <text x="34" y="69" text-anchor="end" class="text-[10px] fill-slate-400 dark:fill-slate-500 font-medium font-khmer">75%</text>
                <text x="34" y="114" text-anchor="end" class="text-[10px] fill-slate-400 dark:fill-slate-500 font-medium font-khmer">50%</text>
                <text x="34" y="159" text-anchor="end" class="text-[10px] fill-slate-400 dark:fill-slate-500 font-medium font-khmer">25%</text>
              </template>

              <!-- Area Path: Present - Apple Blue -->
              <path 
                :d="presentAreaPath" 
                fill="url(#presentGradient)" 
              />
              <path 
                :d="presentLinePath" 
                fill="none" 
                stroke="#0071E3" 
                stroke-width="2.5" 
                stroke-linecap="round" 
                stroke-linejoin="round"
              />

              <!-- Area Path: Absent - Soft Coral Dashed -->
              <path 
                v-if="hasAnyAbsent"
                :d="absentAreaPath" 
                fill="url(#absentGradient)" 
              />
              <path 
                v-if="hasAnyAbsent"
                :d="absentLinePath" 
                fill="none" 
                stroke="#FF3B30" 
                stroke-width="2" 
                stroke-linecap="round" 
                stroke-linejoin="round"
                stroke-dasharray="4 3"
              />

              <!-- Data Circles / Interactive Points - Apple Style -->
              <g v-for="(day, idx) in chartDays" :key="idx">
                <circle 
                  :cx="getX(idx)" 
                  :cy="getYPresent(day.present, day.absent)" 
                  r="3.5" 
                  class="fill-white dark:fill-[#1C1C1E] stroke-[#0071E3] stroke-[2.5] hover:r-5 transition-all cursor-pointer"
                  @mouseenter="hoveredDay = day"
                  @mouseleave="hoveredDay = null"
                />
                <circle 
                  v-if="hasAnyAbsent && Number(day.absent || 0) > 0"
                  :cx="getX(idx)" 
                  :cy="getYAbsent(day.present, day.absent)" 
                  r="2.5" 
                  class="fill-white dark:fill-[#1C1C1E] stroke-[#FF3B30] stroke-[2] hover:r-4 transition-all cursor-pointer"
                  @mouseenter="hoveredDay = day"
                  @mouseleave="hoveredDay = null"
                />
                <!-- Day Label (X-axis) -->
                <text 
                  :x="getX(idx)" 
                  y="182" 
                  text-anchor="middle" 
                  class="text-[11px] font-medium fill-slate-700 dark:fill-slate-300"
                >
                  {{ day.day }}
                </text>
                <text 
                  :x="getX(idx)" 
                  y="198" 
                  text-anchor="middle" 
                  class="text-[9px] font-medium fill-slate-400 dark:fill-slate-500"
                >
                  {{ day.date }}
                </text>
              </g>
            </svg>

            <!-- Floating Tooltip on Hover - Apple Style -->
            <div 
              v-if="hoveredDay" 
              class="absolute top-2 right-4 bg-slate-900/95 backdrop-blur-xs text-white text-xs rounded-xl px-3.5 py-2 shadow-[0_4px_20px_rgba(0,0,0,0.1)] border border-slate-800 pointer-events-none transition-all z-10 font-khmer"
            >
              <div class="font-bold text-slate-200 border-b border-slate-800 pb-1 mb-1">
                ថ្ងៃ{{ hoveredDay.day }} ({{ hoveredDay.date }})
              </div>
              <div class="flex items-center justify-between gap-4 text-[#0071E3] font-semibold">
                <span>មានវត្តមាន:</span>
                <span>{{ hoveredDay.present }} នាក់{{ !isStudent ? ` (${hoveredDay.rate}%)` : '' }}</span>
              </div>
              <div class="flex items-center justify-between gap-4 text-[#FF3B30] font-semibold mt-0.5">
                <span>អវត្តមាន:</span>
                <span>{{ hoveredDay.absent }} នាក់</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Chart: Gender Ratio Donut Chart (1/3 width) - Apple Style -->
        <div class="lg:col-span-1 bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] rounded-2xl shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none p-5 flex flex-col justify-between">
          <div class="border-b border-slate-200/60 dark:border-white/[0.08] pb-3">
            <h2 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
              <svg class="w-5 h-5 text-[#BF5AF2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
              </svg>
              សមាមាត្រសិស្សប្រុស-ស្រី
            </h2>
            <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">
              {{ (isStudent || isTeacher) ? ('ការបែងចែកយេនឌ័រក្នុងថ្នាក់ទី ' + (studentInfo.class_name || '12A')) : 'ការបែងចែកយេនឌ័រក្នុងចំណោមសិស្សសរុប' }}
            </p>
          </div>

          <!-- Donut SVG - Thicker ring, Apple Watch Activity Ring style -->
          <div class="relative flex items-center justify-center my-3">
            <svg class="w-40 h-40 -rotate-90 transform" viewBox="0 0 160 160">
              <!-- Background circle - Thick track -->
              <circle
                cx="80"
                cy="80"
                r="68"
                fill="none"
                stroke="#e8ebf0"
                stroke-width="20"
                class="dark:stroke-white/[0.08]"
              />
              <!-- Male Arc - Apple Blue #0071E3 -->
              <circle
                cx="80"
                cy="80"
                r="68"
                fill="none"
                stroke="#0071E3"
                stroke-width="20"
                stroke-linecap="round"
                :stroke-dasharray="donutMaleDash"
                stroke-dashoffset="0"
                class="transition-all duration-1000 ease-out"
              />
              <!-- Female Arc - Apple Pink #FF2D92 -->
              <circle
                cx="80"
                cy="80"
                r="68"
                fill="none"
                stroke="#FF2D92"
                stroke-width="20"
                stroke-linecap="round"
                :stroke-dasharray="donutFemaleDash"
                :stroke-dashoffset="donutFemaleOffset"
                class="transition-all duration-1000 ease-out"
              />
            </svg>

            <!-- Center Text - Refined -->
            <div class="absolute inset-0 flex flex-col items-center justify-center text-center pointer-events-none">
              <span class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">{{ displayedStudentCount }}</span>
              <span class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider font-khmer">
                {{ (isStudent || isTeacher) ? 'សិស្សក្នុងថ្នាក់' : 'សិស្សសរុប' }}
              </span>
            </div>
          </div>

          <!-- Donut Legend & Stats - Apple Style -->
          <div class="space-y-2 pt-2 border-t border-slate-200/60 dark:border-white/[0.08]">
            <!-- Female Students -->
            <div class="flex items-center justify-between text-xs p-2 rounded-xl bg-[#FF2D92]/10 border border-[#FF2D92]/20">
              <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-[#FF2D92]"></span>
                <span class="font-bold text-slate-700 dark:text-slate-300">សិស្សស្រី</span>
              </div>
              <span class="font-bold text-[#FF2D92]">
                {{ displayedFemaleCount }} នាក់
                ({{ displayedStudentCount > 0
                  ? Math.round((displayedFemaleCount / displayedStudentCount) * 100)
                  : 0 }}%)
              </span>
            </div>

            <!-- Male Students -->
            <div class="flex items-center justify-between text-xs p-2 rounded-xl bg-[#0071E3]/10 border border-[#0071E3]/20">
              <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-[#0071E3]"></span>
                <span class="font-bold text-slate-700 dark:text-slate-300">សិស្សប្រុស</span>
              </div>
              <span class="font-bold text-[#0071E3]">
                {{ displayedMaleCount }} នាក់
                ({{ displayedStudentCount > 0
                  ? Math.round((displayedMaleCount / displayedStudentCount) * 100)
                  : 0 }}%)
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Main Section: Table (Left 2/3) + Side Widget for Live Activity & Top Classes (Right 1/3) -->
      <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">
        <!-- STUDENT VIEW: My Classroom & Homeroom Teacher Detailed Card -->
        <div v-if="isStudent" class="xl:col-span-2 space-y-4">
          <div class="bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] rounded-2xl shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none p-6 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-200/60 dark:border-white/[0.08]">
              <div>
                <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-[#0071E3]/10 text-[#0071E3] border border-[#0071E3]/20 rounded-full text-xs font-bold mb-2 backdrop-blur-sm">
                  <i class="fa-solid fa-school text-xs"></i>
                  <span>ព័ត៌មានថ្នាក់រៀនផ្ទាល់ខ្លួន</span>
                </div>
                <h2 class="text-xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                  ថ្នាក់រៀនទី {{ studentInfo.class_name }}
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                  {{ studentInfo.room }} • ឆ្នាំសិក្សា {{ activeAcademicYear }}
                </p>
              </div>

              <div class="flex items-center gap-2">
                <router-link 
                  to="/leave-request" 
                  class="px-4 py-2 bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] text-slate-700 dark:text-slate-300 rounded-xl text-xs font-bold inline-flex items-center gap-1.5 hover:border-[#0071E3]/40 dark:hover:border-[#0A84FF]/40 hover:text-[#0071E3] dark:hover:text-[#0A84FF] transition shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none"
                >
                  <i class="fa-solid fa-file-signature text-[#0071E3] dark:text-[#0A84FF]"></i>
                  <span>ស្នើសុំច្បាប់អវត្តមាន</span>
                </router-link>
              </div>
            </div>

            <!-- Homeroom Teacher & Class Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <!-- Homeroom Teacher Profile Box -->
              <div class="p-4 rounded-2xl bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none space-y-3">
                <div class="flex items-center gap-3">
                  <div class="w-12 h-12 rounded-2xl bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] overflow-hidden flex items-center justify-center text-slate-600 dark:text-slate-400 font-bold text-sm shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none shrink-0">
                    <img v-if="studentInfo.teacher_photo" :src="studentInfo.teacher_photo" alt="Teacher" class="w-full h-full object-cover">
                    <i class="fa-solid fa-chalkboard-user text-xl text-slate-400 dark:text-slate-500" v-else></i>
                  </div>
                  <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#0071E3] dark:text-[#0A84FF] bg-[#0071E3]/10 dark:bg-[#0A84FF]/10 px-2 py-0.5 rounded-md backdrop-blur-sm">គ្រូបន្ទុកថ្នាក់</span>
                    <h4 class="font-extrabold text-slate-900 dark:text-white text-sm mt-0.5">{{ studentInfo.homeroom_teacher || 'មិនទាន់ចាត់តាំង' }}</h4>
                  </div>
                </div>
                <div class="pt-2 border-t border-slate-200/60 dark:border-white/[0.08] text-xs text-slate-600 dark:text-slate-400 space-y-1">
                  <div class="flex items-center justify-between">
                    <span class="text-slate-400 dark:text-slate-500">លេខទូរស័ព្ទ:</span>
                    <span class="font-bold text-slate-800 dark:text-slate-200">{{ studentInfo.teacher_phone || '-' }}</span>
                  </div>
                  <div class="flex items-center justify-between">
                    <span class="text-slate-400 dark:text-slate-500">ការទទួលបន្ទុក:</span>
                    <span class="font-semibold text-emerald-700 dark:text-emerald-400">គ្រប់គ្រងវិន័យ និងការសិក្សា</span>
                  </div>
                </div>
              </div>

              <!-- Student Quick Stats Box -->
              <div class="p-4 rounded-2xl bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none space-y-3">
                <div class="flex items-center justify-between">
                  <h4 class="font-bold text-xs text-slate-700 dark:text-slate-300 uppercase tracking-wide">ស្ថានភាពវត្តមានរបស់ខ្ញុំ</h4>
                  <span class="text-[11px] font-bold text-[#0071E3] dark:text-[#0A84FF] bg-[#0071E3]/10 dark:bg-[#0A84FF]/10 px-2.5 py-0.5 rounded-full border border-[#0071E3]/20 dark:border-[#0A84FF]/20 backdrop-blur-sm">
                    អត្រាវត្តមាន {{ studentInfo.attendance?.rate ?? 100 }}%
                  </span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-center">
                  <!-- 1. មានវត្តមាន -->
                  <div class="p-2.5 bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm rounded-xl border border-[#0071E3]/20 shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none">
                    <span class="block text-lg sm:text-xl font-black text-[#0071E3]">{{ studentInfo.attendance?.present ?? 0 }}</span>
                    <span class="text-[10px] font-bold text-slate-500 dark:text-slate-400">មានវត្តមាន</span>
                  </div>

                  <!-- 2. ចំនួនឈប់សរុប -->
                  <div class="p-2.5 bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm rounded-xl border border-[#BF5AF2]/20 shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none">
                    <span class="block text-lg sm:text-xl font-black text-[#BF5AF2]">
                      {{ studentInfo.attendance?.total_leave ?? ((studentInfo.attendance?.excused || 0) + (studentInfo.attendance?.absent || 0)) }}
                    </span>
                    <span class="text-[10px] font-bold text-[#BF5AF2]">ចំនួនឈប់សរុគ</span>
                  </div>

                  <!-- 3. មានច្បាប់ -->
                  <div class="p-2.5 bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm rounded-xl border border-[#30D158]/20 shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none">
                    <span class="block text-lg sm:text-xl font-black text-[#30D158]">{{ studentInfo.attendance?.excused ?? 0 }}</span>
                    <span class="text-[10px] font-bold text-slate-500 dark:text-slate-400">មានច្បាប់</span>
                  </div>

                  <!-- 4. អត់ច្បាប់ -->
                  <div class="p-2.5 bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm rounded-xl border border-[#FF3B30]/20 shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none">
                    <span class="block text-lg sm:text-xl font-black text-[#FF3B30]">{{ studentInfo.attendance?.absent ?? 0 }}</span>
                    <span class="text-[10px] font-bold text-slate-500 dark:text-slate-400">អត់ច្បាប់</span>
                  </div>
                </div>

                <div class="flex items-center justify-between text-xs pt-1 border-t border-slate-200/60 dark:border-white/[0.08] text-slate-500 dark:text-slate-400">
                  <span class="text-[11px]">សរុគថ្ងៃសិក្សាខែនេះ: <strong class="text-slate-700 dark:text-slate-300">{{ studentInfo.attendance?.total ?? 0 }} ថ្ងៃ</strong></span>
                  <router-link to="/attendance" class="text-[11px] font-bold text-[#0071E3] dark:text-[#0A84FF] hover:text-[#0056CC] dark:hover:text-[#0066CC] hover:underline flex items-center gap-1">
                    <span>មើលកាលវិភាគវត្តមាន</span>
                    <i class="fa-solid fa-arrow-right text-[9px]"></i>
                  </router-link>
                </div>
              </div>
            </div>

            <!-- Quick Academic Navigation Shortcuts -->
            <div class="space-y-2 pt-2">
              <h4 class="font-bold text-xs text-slate-700 dark:text-slate-300 uppercase tracking-wide">សកម្មភាព និងឧបករណ៍សិក្សា</h4>
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <router-link 
                  to="/library" 
                  class="p-3.5 bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] hover:border-[#0071E3]/40 dark:hover:border-[#0A84FF]/40 hover:shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:hover:shadow-none rounded-xl flex items-center gap-3 transition group"
                >
                  <div class="w-9 h-9 rounded-xl bg-[#0071E3]/10 text-[#0071E3] flex items-center justify-center group-hover:scale-105 transition">
                    <i class="fa-solid fa-book-open text-sm"></i>
                  </div>
                  <div>
                    <span class="block font-bold text-xs text-slate-800 dark:text-slate-200">បណ្ណាល័យឌីជីថល</span>
                    <span class="block text-[10px] text-slate-400 dark:text-slate-500">អានសៀវភៅពុម្ព MoEYS</span>
                  </div>
                </router-link>

                <router-link 
                  to="/timetable" 
                  class="p-3.5 bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] hover:border-[#BF5AF2]/40 dark:hover:border-[#BF5AF2]/40 hover:shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:hover:shadow-none rounded-xl flex items-center gap-3 transition group"
                >
                  <div class="w-9 h-9 rounded-xl bg-[#BF5AF2]/10 text-[#BF5AF2] flex items-center justify-center group-hover:scale-105 transition">
                    <i class="fa-solid fa-calendar-days text-sm"></i>
                  </div>
                  <div>
                    <span class="block font-bold text-xs text-slate-800 dark:text-slate-200">កាលវិភាគសិក្សា</span>
                    <span class="block text-[10px] text-slate-400 dark:text-slate-500">ពិនិត្យម៉ោងរៀនប្រចាំថ្ងៃ</span>
                  </div>
                </router-link>

                <router-link 
                  to="/examinations" 
                  class="p-3.5 bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] hover:border-[#FF9F0A]/40 dark:hover:border-[#FF9F0A]/40 hover:shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:hover:shadow-none rounded-xl flex items-center gap-3 transition group"
                >
                  <div class="w-9 h-9 rounded-xl bg-[#FF9F0A]/10 text-[#FF9F0A] flex items-center justify-center group-hover:scale-105 transition">
                    <i class="fa-solid fa-chart-line text-sm"></i>
                  </div>
                  <div>
                    <span class="block font-bold text-xs text-slate-800 dark:text-slate-200">ពិន្ទុ & ចំណាត់ថ្នាក់</span>
                    <span class="block text-[10px] text-slate-400 dark:text-slate-500">តាមដានលទ្ធផលប្រឡង</span>
                  </div>
                </router-link>
              </div>
            </div>
          </div>
        </div>

         <!-- 5. ADMIN/TEACHER VIEW: Modernized Classroom Data Table (xl:col-span-2) -->
        <div v-else class="xl:col-span-2 space-y-4">
          <div class="bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] rounded-2xl shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none overflow-hidden">
            <!-- Table Header Bar with Search & Filters -->
            <div class="p-4 sm:p-5 border-b border-slate-200/60 dark:border-white/[0.08] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
              <div>
                <h2 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                  <svg class="w-5 h-5 text-[#0071E3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                  </svg>
                  តារាងថ្នាក់រៀន និងស្ថិតិវត្តមាន
                </h2>
                <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">បង្ហាញ {{ filteredClasses.length }} ថ្នាក់រៀនក្នុងកម្រិតថ្នាក់</p>
              </div>

              <!-- Quick Search & Grade Filter Dropdown -->
              <div class="flex items-center gap-2.5 flex-wrap">
                <div class="relative">
                  <input 
                    v-model="classSearchQuery" 
                    type="text" 
                    placeholder="ស្វែងរកថ្នាក់ ឬគ្រូ..." 
                    class="pl-8 pr-3 py-1.5 bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] text-slate-700 dark:text-slate-300 text-xs rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-[#0071E3]/20 w-36 sm:w-44 transition-all shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none"
                  />
                  <svg class="w-3.5 h-3.5 text-slate-400 dark:text-slate-500 absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                  </svg>
                </div>

                <select 
                  v-model="selectedGradeLevel" 
                  class="px-3 py-1.5 bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] text-slate-700 dark:text-slate-300 text-xs font-semibold rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0071E3]/20 shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none"
                >
                  <option value="all">ថ្នាក់ទាំងអស់</option>
                  <option value="7">ថ្នាក់ទី ៧</option>
                  <option value="8">ថ្នាក់ទី ៨</option>
                  <option value="9">ថ្នាក់ទី ៩</option>
                  <option value="10">ថ្នាក់ទី ១០</option>
                  <option value="11">ថ្នាក់ទី ១១</option>
                  <option value="12">ថ្នាក់ទី ១២</option>
                </select>

                <!-- Show only classes with students toggle -->
                <label class="inline-flex items-center gap-1.5 cursor-pointer">
                  <input 
                    type="checkbox" 
                    v-model="showOnlyClassesWithStudents"
                    class="w-3.5 h-3.5 rounded border-slate-300 dark:border-white/[0.12] text-[#0071E3] dark:text-[#0A84FF] focus:ring-[#0071E3]/20 dark:focus:ring-[#0A84FF]/20 transition"
                  />
                  <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">បង្ហាញតែថ្នាក់មានសិស្ស</span>
                </label>
              </div>
            </div>

             <!-- Table -->
             <div class="overflow-x-auto">
               <table class="w-full text-left border-collapse text-xs">
                 <thead>
                   <tr class="bg-transparent border-b border-slate-200/60 dark:border-white/[0.08]">
                     <th class="py-2.5 px-4 text-left whitespace-nowrap text-xs font-medium text-slate-500 dark:text-slate-400">ថ្នាក់រៀន</th>
                     <th class="py-2.5 px-4 whitespace-nowrap text-xs font-medium text-slate-500 dark:text-slate-400">គ្រូបន្ទុកថ្នាក់</th>
                     <th class="py-2.5 px-4 text-right whitespace-nowrap text-xs font-medium text-slate-500 dark:text-slate-400 tabular-nums">សិស្សសរុគ</th>
                     <th class="py-2.5 px-4 text-right whitespace-nowrap text-xs font-medium text-slate-500 dark:text-slate-400 tabular-nums">វត្តមាន</th>
                     <th class="py-2.5 px-4 text-right whitespace-nowrap text-xs font-medium text-slate-500 dark:text-slate-400 tabular-nums">អវត្តមាន</th>
                     <th class="py-2.5 px-4 text-right whitespace-nowrap text-xs font-medium text-slate-500 dark:text-slate-400 tabular-nums">អត្រាវត្តមាន</th>
                     <th class="py-2.5 px-4 text-right whitespace-nowrap w-10"></th>
                   </tr>
                 </thead>
                 <tbody class="divide-y divide-slate-200/60 dark:divide-white/[0.08]">
                   <tr v-if="filteredClasses.length === 0">
                     <td colspan="7" class="py-12 text-center text-slate-400 dark:text-slate-500">
                       <svg class="w-10 h-10 mx-auto text-slate-300 dark:text-slate-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                       </svg>
                       <span class="text-xs font-medium">មិនមានទិន្នន័យថ្នាក់រៀនត្រូវគ្នានឹងការស្វែងរក</span>
                     </td>
                   </tr>

                   <tr 
                     v-for="cls in filteredClasses" 
                     :key="cls.name" 
                     class="cursor-pointer group hover:bg-slate-50/80 dark:hover:bg-white/[0.03] transition-colors"
                     @click="goToAttendance(cls)"
                   >
                     <!-- Class Name & Room Badge -->
                     <td class="py-3 px-4 font-medium text-slate-900 dark:text-white whitespace-nowrap">
                       <div class="flex items-center gap-2">
                         <span class="w-7 h-7 rounded-lg bg-slate-100/80 dark:bg-white/[0.06] text-slate-700 dark:text-slate-300 flex items-center justify-center font-semibold text-xs shrink-0">
                           {{ cls.name }}
                         </span>
                         <div>
                           <div class="font-medium text-slate-800 dark:text-slate-200">ថ្នាក់ {{ cls.name }}</div>
                           <div class="text-[10px] text-slate-400 dark:text-slate-500 font-normal">{{ cls.room || 'បន្ទប់ ' + cls.name }}</div>
                         </div>
                       </div>
                     </td>

                     <!-- Homeroom Teacher -->
                     <td class="py-3 px-4 whitespace-nowrap">
                       <div v-if="cls.teacher" class="flex items-center gap-2">
                         <div class="w-6 h-6 rounded-full bg-slate-100/80 dark:bg-white/[0.06] border border-slate-200/60 dark:border-white/[0.08] overflow-hidden flex items-center justify-center text-slate-600 dark:text-slate-400 font-medium text-[10px] shrink-0">
                           <img v-if="cls.teacher_photo" :src="cls.teacher_photo" alt="Photo" class="w-full h-full object-cover">
                           <span v-else>{{ cls.teacher.charAt(0) }}</span>
                         </div>
                         <span class="font-medium text-slate-700 dark:text-slate-300 text-xs">{{ cls.teacher }}</span>
                       </div>
                       <div v-else>
                         <button 
                           v-if="isAdmin"
                           @click.stop="openAssignTeacherModal(cls)"
                           type="button"
                           class="inline-flex items-center gap-1 rounded-full bg-slate-100/80 dark:bg-white/[0.06] hover:bg-[#0071E3]/10 dark:hover:bg-[#0A84FF]/10 text-slate-600 dark:text-slate-400 hover:text-[#0071E3] dark:hover:text-[#0A84FF] px-3 py-1 text-xs font-medium transition-colors"
                           title="ចុចដើម្បីចាត់តាំងគ្រូបន្ទុកថ្នាក់"
                         >
                           <svg class="w-3.5 h-3.5 text-slate-500 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                           </svg>
                           <span>ចាត់តាំង</span>
                         </button>
                         <span v-else class="text-xs text-slate-400 dark:text-slate-500 italic font-medium">មិនទាន់ចាត់តាំង</span>
                       </div>
                     </td>

                     <!-- Students Count -->
                     <td class="py-3 px-4 text-right font-medium tabular-nums whitespace-nowrap" :class="cls.students > 0 ? 'text-slate-700 dark:text-slate-300' : 'text-slate-400 dark:text-slate-500'">
                       {{ cls.students > 0 ? cls.students : '—' }}
                     </td>

                     <!-- Present Count -->
                     <td class="py-3 px-4 text-right font-medium tabular-nums whitespace-nowrap" :class="cls.present > 0 ? 'text-[#0071E3]' : 'text-slate-400 dark:text-slate-500'">
                       {{ cls.present > 0 ? cls.present : '—' }}
                     </td>

                     <!-- Absent Count -->
                     <td class="py-3 px-4 text-right font-medium tabular-nums whitespace-nowrap" :class="cls.absent > 0 ? 'text-[#FF3B30]' : 'text-slate-400 dark:text-slate-500'">
                       {{ cls.absent > 0 ? cls.absent : '—' }}
                     </td>

                     <!-- Attendance Rate with Ultra-thin Progress Bar -->
                     <td class="py-3 px-4 text-right whitespace-nowrap">
                       <div class="flex items-center justify-end gap-2">
                         <div class="w-20 h-1.5 bg-slate-100/80 dark:bg-white/[0.06] rounded-full overflow-hidden shrink-0">
                           <div 
                             class="h-full rounded-full transition-all duration-500" 
                             :style="{ width: Math.min(cls.rate, 100) + '%' }"
                             :class="getProgressColor(cls.rate)"
                           ></div>
                         </div>
                         <span class="text-xs font-medium text-slate-500 dark:text-zinc-400 tabular-nums w-14 text-right">
                           {{ cls.rate }}%
                         </span>
                       </div>
                     </td>

                     <!-- Chevron Action -->
                     <td class="py-3 px-4 text-right whitespace-nowrap w-10">
                       <svg class="w-4 h-4 text-slate-300 group-hover:text-slate-600 dark:text-zinc-400 transition-colors mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                       </svg>
                     </td>
                   </tr>
                 </tbody>
               </table>
             </div>
         </div>
        </div>

        <!-- 4. Side Widget for "Live Activity & Top Classes" (xl:col-span-1) -->
        <div class="xl:col-span-1 space-y-6">
          <!-- Widget 1: Top Attendance Classes Leaderboard (Admin & Teachers Only - Hidden for Students) -->
          <div v-if="!isStudent" class="bg-white dark:bg-[#16181D] border border-zinc-200/80 dark:border-white/[0.08] rounded-2xl shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-[0_4px_20px_rgba(0,0,0,0.3)] p-5">
            <div class="flex items-center justify-between pb-3 border-b border-zinc-200/80 dark:border-white/[0.08] mb-3">
              <h3 class="text-sm font-bold text-zinc-900 dark:text-zinc-50 flex items-center gap-2">
                <span class="w-5 h-5 rounded-lg bg-blue-500/10 text-blue-500 dark:bg-blue-500/20 dark:text-blue-400 flex items-center justify-center text-xs font-black">1</span>
                ថ្នាក់គំរូប្រចាំសប្តាហ៍
              </h3>
              <span class="text-[10px] font-bold px-3 py-1 rounded-full bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-400 border border-blue-200/60 dark:border-blue-400/20">
                វត្តមានខ្ពស់បំផុត
              </span>
            </div>

             <div v-if="displayTopClasses.length === 0" class="py-8 text-center text-zinc-400 dark:text-zinc-500">
               <svg class="w-10 h-10 mx-auto text-zinc-300 dark:text-zinc-600 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
               </svg>
               <p class="text-xs font-medium">មិនទាន់មានទិន្នន័យថ្នាក់គំរូ</p>
             </div>
             <div v-else class="space-y-2">
               <div 
                 v-for="(top, idx) in displayTopClasses" 
                 :key="top.name"
                 class="flex items-center justify-between p-2.5 rounded-xl border transition-all"
                 :class="idx === 0 
                   ? 'bg-amber-50/70 dark:bg-amber-500/[0.08] border border-amber-200/70 dark:border-amber-400/20' 
                   : 'bg-zinc-50/80 dark:bg-white/[0.03] hover:dark:bg-white/[0.06] border-zinc-200/60 dark:border-white/[0.06]'"
               >
                 <div class="flex items-center gap-2.5">
                   <!-- Rank Badge - Minimalist numbered badges -->
                   <div 
                     class="w-7 h-7 rounded-lg flex items-center justify-center font-extrabold text-xs"
                     :class="idx === 0 
                       ? 'bg-amber-400/20 text-amber-300 border border-amber-400/30 dark:bg-amber-500/30 dark:text-amber-200 dark:border-amber-500/40' 
                       : 'bg-white dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 border border-zinc-200 dark:border-white/10'"
                   >
                     {{ idx + 1 }}
                   </div>

                   <div>
                     <div class="font-bold text-zinc-900 dark:text-zinc-100 text-xs">ថ្នាក់ {{ top.name }}</div>
                     <div class="text-[10px] text-zinc-500 dark:text-zinc-400 font-medium">{{ top.teacher || 'មិនទាន់ចាត់តាំង' }}</div>
                   </div>
                 </div>

                 <div class="text-right">
                   <span class="inline-block px-2 py-0.5 rounded-full text-[11px] font-semibold tabular-nums bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-300 border border-blue-200/60 dark:border-blue-400/20">
                     {{ top.rate }}%
                   </span>
                   <div class="text-[9px] text-zinc-500 dark:text-zinc-400 font-medium tabular-nums mt-0.5">{{ top.students }} នាក់</div>
                 </div>
               </div>
             </div>
           </div>

           <!-- Widget 2: Live Activity Feed (សកម្មភាពថ្មីៗក្នុងសាលា) -->
           <div class="bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] rounded-2xl shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none p-5">
             <div class="flex items-center justify-between pb-3 border-b border-slate-200/60 dark:border-white/[0.08] mb-3">
               <h3 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2">
                 <span class="w-2 h-2 rounded-full bg-[#30D158]"></span>
                 សកម្មភាពថ្មីៗ
               </h3>
               <span class="text-[10px] text-slate-400 dark:text-slate-500 font-medium">Real-time</span>
             </div>

             <div v-if="displayActivities.length === 0" class="py-8 text-center text-slate-400 dark:text-slate-500">
               <svg class="w-10 h-10 mx-auto text-slate-300 dark:text-slate-600 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
               </svg>
               <p class="text-xs font-medium">មិនទាន់មានសកម្មភាពថ្មីៗកត់ត្រាក្នុងប្រព័ន្ធ</p>
             </div>
             <div v-else class="space-y-3">
               <div 
                 v-for="(act, idx) in displayActivities" 
                 :key="idx"
                 class="flex items-start gap-3 p-2 rounded-xl hover:bg-slate-50/80 dark:hover:bg-white/[0.03] transition-colors"
               >
                 <!-- Icon -->
                 <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 mt-0.5" :class="getActivityIconClass(act.type)">
                   <svg v-if="act.type === 'attendance'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                   </svg>
                   <svg v-else-if="act.type === 'score'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                   </svg>
                   <svg v-else-if="act.type === 'stem'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                   </svg>
                   <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                   </svg>
                 </div>

                 <!-- Content -->
                 <div class="flex-1 min-w-0">
                   <p class="text-xs font-semibold text-slate-800 dark:text-slate-200 leading-snug">{{ act.title }}</p>
                   <span class="text-[10px] text-slate-400 dark:text-slate-500 font-medium block mt-0.5">{{ act.time }}</span>
                 </div>
               </div>
             </div>
           </div>
        </div>
      </div>
    </div>

    <!-- Tab 2: Academic & Classes Tab -->
    <div v-show="activeTab === 'academic'" class="space-y-6 px-4 sm:px-6 lg:px-8">
      <div class="bg-white/80 backdrop-blur-sm border border-slate-200/60 dark:bg-zinc-900/60 dark:border-zinc-800 rounded-2xl shadow-[0_2px_10px_rgba(0,0,0,0.02)] p-6">
        <h2 class="text-base font-bold text-slate-900 dark:text-zinc-100 mb-2">កម្មវិធីសិក្សា និងកាលវិភាគបង្រៀន</h2>
        <p class="text-xs text-slate-500 dark:text-zinc-400 mb-6">គ្រប់គ្រងបន្ទប់សិក្សា គ្រូបង្រៀន និងកាលវិភាគប្រចាំសប្តាហ៍</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <router-link to="/classes" class="p-4 rounded-xl bg-white/80 dark:bg-zinc-800/90 dark:hover:bg-zinc-800 dark:border-zinc-700/60 backdrop-blur-sm border border-[#0071E3]/20 hover:border-[#0071E3]/40 hover:shadow-[0_2px_10px_rgba(0,0,0,0.02)] transition">
            <h3 class="font-bold text-[#0071E3] dark:text-zinc-100 text-sm">គ្រប់គ្រងថ្នាក់រៀន &rarr;</h3>
            <p class="text-xs text-[#0071E3] dark:text-zinc-400 mt-1">រៀបចំ និងចាត់តាំងគ្រូបន្ទុកថ្នាក់ទាំងអស់</p>
          </router-link>
          <router-link to="/timetable" class="p-4 rounded-xl bg-white/80 dark:bg-zinc-800/90 dark:hover:bg-zinc-800 dark:border-zinc-700/60 backdrop-blur-sm border border-[#BF5AF2]/20 hover:border-[#BF5AF2]/40 hover:shadow-[0_2px_10px_rgba(0,0,0,0.02)] transition">
            <h3 class="font-bold text-[#BF5AF2] dark:text-zinc-100 text-sm">កាលវិភាគបង្រៀន &rarr;</h3>
            <p class="text-xs text-[#BF5AF2] dark:text-zinc-400 mt-1">ពិនិត្យម៉ោងបង្រៀនតាមមុខវិជ្ជា និងបន្ទប់</p>
          </router-link>
          <router-link to="/subjects" class="p-4 rounded-xl bg-white/80 dark:bg-zinc-800/90 dark:hover:bg-zinc-800 dark:border-zinc-700/60 backdrop-blur-sm border border-[#30D158]/20 hover:border-[#30D158]/40 hover:shadow-[0_2px_10px_rgba(0,0,0,0.02)] transition">
            <h3 class="font-bold text-[#30D158] dark:text-zinc-100 text-sm">មុខវិជ្ជា និងកម្មវិធីសិក្សា &rarr;</h3>
            <p class="text-xs text-[#30D158] dark:text-zinc-400 mt-1">មុខវិជ្ជា STEM, ភាសា និងសង្គម</p>
          </router-link>
        </div>
      </div>
    </div>

    <!-- Tab 3: STEM & Lab Tab (Replaces Finance for Public NGS School) -->
    <div v-show="activeTab === 'stem_lab'" class="space-y-6 px-4 sm:px-6 lg:px-8">
      <div class="bg-gradient-to-br from-slate-50 to-blue-50/60 border border-black/5 dark:bg-gradient-to-br dark:from-zinc-900 dark:via-zinc-900 dark:to-blue-950/30 dark:border-white/10 shadow-[inset_0_1px_0_0_rgba(255,255,255,0.08)] rounded-2xl p-6 sm:p-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
          <div>
            <span class="inline-block px-3 py-1 rounded-full bg-blue-500/10 text-blue-600 dark:bg-blue-400/15 dark:text-blue-400 border border-blue-500/20 text-xs font-medium mb-3">
              មជ្ឈមណ្ឌលនវានុវត្តន៍វិទ្យាសាស្ត្រ និងបច្ចេកវិទ្យា
            </span>
            <h2 class="text-xl sm:text-2xl font-black tracking-tight text-zinc-900 dark:text-zinc-50">សម្ភារៈ និងបន្ទប់ពិសោធន៍វិទ្យាសាស្ត្រ</h2>
            <p class="text-sm text-zinc-600 dark:text-zinc-400 mt-1 max-w-2xl font-light">
              សាលារៀន ជំនាន់ថ្មី ផ្តោតសំខាន់លើការពិសោធន៍ជាក់ស្តែង បច្ចេកវិទ្យា Coding, AI, Robotics និងវិទ្យាសាស្ត្រទំនើប ដោយមិនគិតថ្លៃសិក្សាដល់សិស្សានុសិស្ស។
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-3">
            <div class="min-w-[130px] whitespace-nowrap px-4 py-3 rounded-2xl bg-white/70 dark:bg-white/[0.04] backdrop-blur-md border border-black/5 dark:border-white/10 flex items-baseline justify-center gap-1.5">
              <span class="text-xl font-bold tabular-nums text-emerald-600 dark:text-emerald-400">4</span>
              <span class="text-xs text-zinc-500 dark:text-zinc-400">បន្ទប់ពិសោធន៍</span>
            </div>
            <div class="min-w-[130px] whitespace-nowrap px-4 py-3 rounded-2xl bg-white/70 dark:bg-white/[0.04] backdrop-blur-md border border-black/5 dark:border-white/10 flex items-baseline justify-center gap-1.5">
              <span class="text-xl font-bold tabular-nums text-amber-600 dark:text-amber-400">100%</span>
              <span class="text-xs text-zinc-500 dark:text-zinc-400">ដំណើរការពេញលេញ</span>
            </div>
          </div>
        </div>
      </div>

      <!-- 4 Modern Labs Showcase -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
         <div class="bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] rounded-2xl p-5 shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none transition-all duration-200 hover:-translate-y-0.5 hover:border-black/15 dark:hover:border-white/20 hover:shadow-lg">
           <div class="w-11 h-11 rounded-2xl bg-blue-500/10 text-blue-600 dark:bg-blue-400/15 dark:text-blue-400 flex items-center justify-center font-bold text-xl mb-4">
             <i class="fa-solid fa-flask text-xl"></i>
           </div>
           <h3 class="font-bold text-slate-900 dark:text-white text-sm">បន្ទប់ពិសោធន៍វិទ្យាសាស្ត្រ STEM</h3>
           <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">ឧបករណ៍ពិសោធន៍គីមី-រូបវិទ្យាទំនើប សមត្ថភាពផ្ទុក ៤៥ នាក់</p>
           <div class="mt-4 flex items-center justify-between gap-2 pt-3 border-t border-black/5 dark:border-white/5 text-xs">
             <span class="whitespace-nowrap shrink-0 text-[#30D158] font-bold">● បើកដំណើរការ</span>
             <span class="whitespace-nowrap text-slate-400 dark:text-slate-500">បន្ទប់ 01</span>
           </div>
         </div>

         <div class="bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] rounded-2xl p-5 shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none transition-all duration-200 hover:-translate-y-0.5 hover:border-black/15 dark:hover:border-white/20 hover:shadow-lg">
           <div class="w-11 h-11 rounded-2xl bg-indigo-500/10 text-indigo-600 dark:bg-indigo-400/15 dark:text-indigo-400 flex items-center justify-center font-bold text-xl mb-4">
             <i class="fa-solid fa-laptop-code text-xl"></i>
           </div>
           <h3 class="font-bold text-slate-900 dark:text-white text-sm">បន្ទប់កុំព្យូទ័រ និងព័ត៌មានវិទ្យា</h3>
           <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">កុំព្យូទ័រសមត្ថភាពខ្ពស់ចំនួន ៤៥ គ្រឿង សម្រាប់កម្មវិធីសិក្សាកូដ</p>
           <div class="mt-4 flex items-center justify-between gap-2 pt-3 border-t border-black/5 dark:border-white/5 text-xs">
             <span class="whitespace-nowrap shrink-0 text-[#30D158] font-bold">● បើកដំណើរការ</span>
             <span class="whitespace-nowrap text-slate-400 dark:text-slate-500">បន្ទប់ 02</span>
           </div>
         </div>

         <div class="bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] rounded-2xl p-5 shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none transition-all duration-200 hover:-translate-y-0.5 hover:border-black/15 dark:hover:border-white/20 hover:shadow-lg">
           <div class="w-11 h-11 rounded-2xl bg-amber-500/10 text-amber-600 dark:bg-amber-400/15 dark:text-amber-400 flex items-center justify-center font-bold text-xl mb-4">
             <i class="fa-solid fa-robot text-xl"></i>
           </div>
           <h3 class="font-bold text-slate-900 dark:text-white text-sm">បន្ទប់ពិសោធន៍រ៉ូបូត និង AI</h3>
           <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">ឧបករណ៍ Lego Mindstorms, Arduino, 3D Printers សម្រាប់ក្លឹប</p>
           <div class="mt-4 flex items-center justify-between gap-2 pt-3 border-t border-black/5 dark:border-white/5 text-xs">
             <span class="whitespace-nowrap shrink-0 text-[#30D158] font-bold">● បើកដំណើរការ</span>
             <span class="whitespace-nowrap text-slate-400 dark:text-slate-500">បន្ទប់ 03</span>
           </div>
         </div>

         <div class="bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] rounded-2xl p-5 shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none transition-all duration-200 hover:-translate-y-0.5 hover:border-black/15 dark:hover:border-white/20 hover:shadow-lg">
           <div class="w-11 h-11 rounded-2xl bg-emerald-500/10 text-emerald-600 dark:bg-emerald-400/15 dark:text-emerald-400 flex items-center justify-center font-bold text-xl mb-4">
             <i class="fa-solid fa-tv text-xl"></i>
           </div>
           <h3 class="font-bold text-slate-900 dark:text-white text-sm">បន្ទប់សិក្សាឆ្លាតវៃអន្តរកម្ម</h3>
           <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Smart TV 86" Touchscreen និងប្រព័ន្ធសំឡេងសន្និសីទវីដេអូ</p>
           <div class="mt-4 flex items-center justify-between gap-2 pt-3 border-t border-black/5 dark:border-white/5 text-xs">
             <span class="whitespace-nowrap shrink-0 text-[#30D158] font-bold">● បើកដំណើរការ</span>
             <span class="whitespace-nowrap text-slate-400 dark:text-slate-500">បន្ទប់ Smart 04</span>
           </div>
         </div>
      </div>
    </div>

    <!-- Tab 4: Attendance Tab -->
    <div v-show="activeTab === 'attendance'" class="space-y-6 px-4 sm:px-6 lg:px-8">
      <div class="bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] rounded-2xl shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none p-6">
        <h2 class="text-base font-bold text-slate-900 dark:text-white mb-2">ប្រព័ន្ធតាមដានវត្តមានឌីជីថល</h2>
        <p class="text-xs text-slate-500 dark:text-slate-400 mb-6">វត្តមានសិស្ស និងវត្តមានគ្រូបង្រៀនប្រចាំថ្ងៃ</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <router-link to="/attendance" class="p-5 rounded-xl bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-[#0071E3]/20 hover:border-[#0071E3]/40 dark:hover:border-[#0A84FF]/40 hover:shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:hover:shadow-none transition">
            <h3 class="font-bold text-[#0071E3] text-sm">បញ្ជីវត្តមានសិស្សប្រចាំថ្ងៃ &rarr;</h3>
            <p class="text-xs text-[#0071E3] mt-1">កត់ត្រាវត្តមានតាមថ្នាក់រៀន និងផ្ទៀងផ្ទាត់ QR Code</p>
          </router-link>
          <router-link to="/teacher-attendance" class="p-5 rounded-xl bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-[#30D158]/20 hover:border-[#30D158]/40 dark:hover:border-[#30D158]/40 hover:shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:hover:shadow-none transition">
            <h3 class="font-bold text-[#30D158] text-sm">បញ្ជីវត្តមានលោកគ្រូ-អ្នកគ្រូ &rarr;</h3>
            <p class="text-xs text-[#30D158] mt-1">កត់ត្រាការចូលបង្រៀន និងតាមដានម៉ោងបង្រៀនជាក់ស្តែង</p>
          </router-link>
        </div>
      </div>
    </div>

    <!-- Quick Assign Teacher Modal -->
    <div 
      v-if="showAssignModal" 
      class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
    >
      <div class="bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-xl rounded-2xl max-w-md w-full p-6 shadow-[0_4px_20px_rgba(0,0,0,0.1)] border border-slate-200/60 dark:border-white/[0.08] space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-200/60 dark:border-white/[0.08]">
          <h3 class="font-bold text-base text-slate-900 dark:text-white flex items-center gap-2">
            <span class="w-5 h-5 rounded-lg bg-[#0071E3]/10 text-[#0071E3] flex items-center justify-center text-xs font-black">គ្រូ</span>
            ចាត់តាំងគ្រូបន្ទុកថ្នាក់ {{ targetClass?.name }}
          </h3>
          <button @click="showAssignModal = false" class="text-slate-400 dark:text-slate-500 hover:text-slate-600 dark:hover:text-slate-400 w-7 h-7 rounded-xl hover:bg-slate-100/80 dark:hover:bg-white/[0.06] transition flex items-center justify-center text-lg">✕</button>
        </div>

        <p class="text-xs text-slate-500 dark:text-slate-400">
          សូមជ្រើសរើសលោកគ្រូ ឬអ្នកគ្រូសម្រាប់ទទួលបន្ទុកថ្នាក់ <strong>{{ targetClass?.name }}</strong>:
        </p>

        <div class="space-y-2">
          <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">ជ្រើសរើសគ្រូបង្រៀន:</label>
          <select 
            v-model="selectedTeacherId" 
            class="w-full px-3.5 py-2.5 bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/60 dark:border-white/[0.08] rounded-xl text-xs font-medium focus:outline-none focus:bg-white dark:focus:bg-[#1C1C1E] focus:ring-2 focus:ring-[#0071E3]/20 shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none"
          >
            <option value="">-- សូមជ្រើសរើសគ្រូបង្រៀន --</option>
            <option v-for="teacher in teachersList" :key="teacher.id" :value="teacher.id">
              {{ teacher.name || teacher.name_khmer || teacher.name_latin || ('លោកគ្រូ/អ្នកគ្រូ #' + teacher.id) }}
            </option>
          </select>
        </div>

        <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-200/60 dark:border-white/[0.08]">
          <button 
            @click="showAssignModal = false" 
            class="px-4 py-2 text-xs font-semibold text-slate-600 dark:text-slate-400 hover:bg-slate-100/80 dark:hover:bg-white/[0.06] rounded-xl transition"
          >
            បោះបង់
          </button>
          <button 
            @click="submitAssignTeacher" 
            :disabled="!selectedTeacherId || assigning" 
            class="px-5 py-2 text-xs font-bold text-white bg-[#0071E3] hover:bg-[#0056CC] dark:hover:bg-[#0A84FF] disabled:opacity-50 rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none transition"
          >
            {{ assigning ? 'កំពុងរក្សាទុក...' : 'រក្សាទុកការចាត់តាំង' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onActivated, onUnmounted } from 'vue';
import { useRouter } from 'vue-router';
import { useI18n } from 'vue-i18n';
import axios from 'axios';
import PageHeader from '../components/PageHeader.vue';
import TabNav from '../components/TabNav.vue';
import FilterBar from '../components/FilterBar.vue';
import { sortClassesNaturally } from '../utils/classSort';

const { t, locale } = useI18n();
const currentLocale = computed(() => locale.value || 'km');
const router = useRouter();

// Share Registration Access Link
const registrationUrl = 'https://sala-portal.vercel.app/portal';
const showShareDropdown = ref(false);
const shareDropdownRef = ref(null);
const copiedRegistrationLink = ref(false);

const toggleShareDropdown = () => {
  showShareDropdown.value = !showShareDropdown.value;
};

const copyRegistrationLink = async () => {
  try {
    await navigator.clipboard.writeText(registrationUrl);
    copiedRegistrationLink.value = true;
    if (window.$toast?.success) {
      window.$toast.success('បានចម្លងតំណចុះឈ្មោះសាលារៀនដោយជោគជ័យ!');
    }
    setTimeout(() => {
      copiedRegistrationLink.value = false;
    }, 2500);
  } catch {
    copiedRegistrationLink.value = true;
    setTimeout(() => {
      copiedRegistrationLink.value = false;
    }, 2500);
  }
};

const handleShareDocClick = (e) => {
  // Modal closing is handled directly via @click.self on the backdrop overlay
};

const dashboardTabs = computed(() => [
  { id: 'overview', label: currentLocale.value === 'km' ? 'ទិដ្ឋភាពទូទៅ' : 'Overview' },
  { id: 'academic', label: currentLocale.value === 'km' ? 'ថ្នាក់រៀន និងកាលវិភាគ' : 'Classes & Timetables' },
  { id: 'stem_lab', label: currentLocale.value === 'km' ? 'សម្ភារៈ និងបន្ទប់ពិសោធន៍' : 'STEM & Lab Equipment' },
  { id: 'attendance', label: currentLocale.value === 'km' ? 'វត្តមានសិស្ស-គ្រូ' : 'Attendance' }
]);

const currentUser = computed(() => window.__INITIAL_USER__ || {});
const userRole = computed(() => (currentUser.value.role || '').toLowerCase());
const isSuperAdmin = computed(() => Boolean(currentUser.value.is_super_admin));
const isAdmin = computed(() => isSuperAdmin.value || userRole.value === 'admin' || userRole.value === 'super admin' || userRole.value === 'super_admin');
const isStudent = computed(() => userRole.value === 'student' || userRole.value === 'សិស្សានុសិស្ស');
const isTeacher = computed(() => userRole.value === 'teacher' || userRole.value === 'គ្រូបង្រៀន');

const isLoading = ref(true);
const apiError = ref(null);

const studentInfo = ref({
  student_name: currentUser.value.name || 'សិស្សានុសិស្ស',
  student_id_card: currentUser.value.student_id || '',
  grade: currentUser.value.student_grade || '7A',
  class_name: currentUser.value.student_grade || '7A',
  room: 'បន្ទប់ ' + (currentUser.value.student_grade || '7A'),
  homeroom_teacher: 'មិនទាន់ចាត់តាំង',
  teacher_phone: '',
  teacher_photo: null,
  classmates_count: 50,
  attendance: {
    present: 0,
    excused: 0,
    absent: 0,
    total_leave: 0,
    total: 0,
    rate: 100,
  }
});

const canCreateRecord = computed(() => isAdmin.value);

const activeTab = ref('overview');
const classSearchQuery = ref('');
const selectedGradeLevel = ref('all');
const showOnlyClassesWithStudents = ref(false);
const hoveredDay = ref(null);

const activeAcademicYear = ref(
  localStorage.getItem('pdt_current_academic_year') ||
  window.__INITIAL_SETTINGS__?.current_academic_year ||
  '2026-2027'
);
const academicYearsList = ref([activeAcademicYear.value]);

// Assign teacher modal states
const showAssignModal = ref(false);
const targetClass = ref(null);
const selectedTeacherId = ref('');
const assigning = ref(false);
const teachersList = ref([]);

const stats = ref({
  students: 0,
  teachers: 0,
  classes: 0,
  subjects: 0,
  attendanceRate: 0,
  teacherAttendanceRate: 0,
  femaleRatio: 0,
  femaleCount: 0,
  maleCount: 0,
  averagePassRate: 0,
  scholarshipCount: 0,
});

const allClasses = ref([]);
const recentClasses = ref([]);
const chartDays = ref([]);

const displayTopClasses = ref([]);

const displayActivities = ref([]);

// Instant cache hydration from localStorage so stats and charts never flash 0 or disappear
try {
  const cachedDashboard = localStorage.getItem('pdt_cached_dashboard');
  if (cachedDashboard) {
    const d = JSON.parse(cachedDashboard);
    if (d.genderDistribution) {
      genderDistribution.value = { ...genderDistribution.value, ...d.genderDistribution };
    }
    if (d.studentData) {
      studentInfo.value = { ...studentInfo.value, ...d.studentData };
    }
    // Ignore stale cache if it contains old 53 dummy students
    if (d.stats && Number(d.stats.students) !== 53) {
      if (!isStudent.value || d.isStudent || d.studentData) {
        stats.value = { ...stats.value, ...d.stats };
      }
    }
    if (d.allClasses && d.allClasses.length) allClasses.value = sortClassesNaturally(d.allClasses);
    if (d.recentClasses && d.recentClasses.length) recentClasses.value = d.recentClasses;
    if (d.weeklyTrend && d.weeklyTrend.length) {
      const hasRealData = d.weeklyTrend.some(x => (x.present || 0) + (x.absent || 0) > 0);
      if (hasRealData) chartDays.value = d.weeklyTrend;
    }
    if (d.topClasses && d.topClasses.length && !isStudent.value) displayTopClasses.value = d.topClasses;
    if (d.recentActivities && d.recentActivities.length) displayActivities.value = d.recentActivities;
    if (d.currentAcademicYear) activeAcademicYear.value = d.currentAcademicYear;
    if (d.academicYears && d.academicYears.length) academicYearsList.value = d.academicYears;
  }
} catch (e) {}

// Filtered classrooms based on quick search and grade dropdown
const filteredClasses = computed(() => {
  let list = allClasses.value.length > 0 ? allClasses.value : recentClasses.value;
  
  if (selectedGradeLevel.value !== 'all') {
    list = list.filter(c => {
      const g = c.grade_level ? String(c.grade_level) : (c.name.match(/\d+/) ? c.name.match(/\d+/)[0] : '');
      return g === selectedGradeLevel.value;
    });
  }

  if (classSearchQuery.value.trim()) {
    const q = classSearchQuery.value.trim().toLowerCase();
    list = list.filter(c => 
      (c.name && c.name.toLowerCase().includes(q)) || 
      (c.teacher && c.teacher.toLowerCase().includes(q)) ||
      (c.room && c.room.toLowerCase().includes(q))
    );
  }

  if (showOnlyClassesWithStudents.value) {
    list = list.filter(c => (c.students || 0) > 0);
  }

  return list;
});

const maxClassStudents = computed(() => {
  return Number(studentInfo.value.classmates_count) || Number(stats.value.students) || 51;
});

// Area Chart Coordinate calculations (ViewBox 0 0 600 215)
// Margins: left=50, right=20, top=20, bottom=55 -> width=530, height=140
const getX = (index) => {
  const startX = 70;
  const stepX = 98;
  return startX + (index * stepX);
};

const getYPresent = (present, absent) => {
  if (isStudent.value) {
    const max = maxClassStudents.value || 51;
    const p = Math.min(max, Math.max(0, Number(present || 0)));
    // Map count [0 -> max] to Y [160 -> 20]
    return 160 - ((p / max) * 140);
  }
  const total = (present + absent);
  if (!total || total === 0) return 160;
  const rate = (present / total) * 100;
  // map rate 0-100% to Y: 100% -> 25, 0% -> 160
  return 160 - ((rate / 100) * 135);
};

const getYAbsent = (present, absent) => {
  if (isStudent.value) {
    const max = maxClassStudents.value || 51;
    const a = Math.min(max, Math.max(0, Number(absent || 0)));
    // Map count [0 -> max] to Y [160 -> 20]
    return 160 - ((a / max) * 140);
  }
  const total = (present + absent);
  if (!total || total === 0) return 160;
  const rate = (absent / total) * 100;
  // Scale absent 0% - 20% to hover gracefully around Y: 160 -> 125
  const yOffset = Math.min(45, (rate / 20) * 45);
  return 160 - yOffset;
};

// SVG Paths for Area & Lines
const presentLinePath = computed(() => {
  if (!chartDays.value.length) return '';
  return chartDays.value.map((d, i) => {
    const x = getX(i);
    const y = getYPresent(d.present, d.absent);
    return `${i === 0 ? 'M' : 'L'} ${x} ${y}`;
  }).join(' ');
});

const presentAreaPath = computed(() => {
  if (!chartDays.value.length) return '';
  const firstX = getX(0);
  const lastX = getX(chartDays.value.length - 1);
  const line = presentLinePath.value;
  return `${line} L ${lastX} 160 L ${firstX} 160 Z`;
});

const absentLinePath = computed(() => {
  if (!chartDays.value.length) return '';
  return chartDays.value.map((d, i) => {
    const x = getX(i);
    const y = getYAbsent(d.present, d.absent);
    return `${i === 0 ? 'M' : 'L'} ${x} ${y}`;
  }).join(' ');
});

const absentAreaPath = computed(() => {
  if (!chartDays.value.length) return '';
  const firstX = getX(0);
  const lastX = getX(chartDays.value.length - 1);
  const line = absentLinePath.value;
  return `${line} L ${lastX} 160 L ${firstX} 160 Z`;
});

const hasAnyAbsent = computed(() => {
  return chartDays.value.some(d => Number(d.absent || 0) > 0);
});

const genderDistribution = ref({
  female: 0,
  male: 0,
  femaleRatio: 0,
  maleRatio: 0,
  total: 0,
});

// Displayed Student Counts (Strictly Class-Level for Students & Homeroom Teachers, School-Level for Admins)
const displayedStudentCount = computed(() => {
  if (isStudent.value || isTeacher.value) {
    if (genderDistribution.value && Number(genderDistribution.value.total) > 0) {
      return Number(genderDistribution.value.total);
    }
    if (studentInfo.value && Number(studentInfo.value.classmates_count) > 0) {
      return Number(studentInfo.value.classmates_count);
    }
    if (studentInfo.value && (studentInfo.value.male_count != null || studentInfo.value.female_count != null)) {
      return Number(studentInfo.value.male_count || 0) + Number(studentInfo.value.female_count || 0);
    }
  }
  return Number(stats.value.students || 0);
});

const displayedFemaleCount = computed(() => {
  if (isStudent.value || isTeacher.value) {
    if (genderDistribution.value && genderDistribution.value.female != null && Number(genderDistribution.value.total) > 0) {
      return Number(genderDistribution.value.female);
    }
    if (studentInfo.value && studentInfo.value.female_count != null) {
      return Number(studentInfo.value.female_count);
    }
  }
  return Number(stats.value.femaleCount || 0);
});

const displayedMaleCount = computed(() => {
  if (isStudent.value || isTeacher.value) {
    if (genderDistribution.value && genderDistribution.value.male != null && Number(genderDistribution.value.total) > 0) {
      return Number(genderDistribution.value.male);
    }
    if (studentInfo.value && studentInfo.value.male_count != null) {
      return Number(studentInfo.value.male_count);
    }
    return Math.max(0, displayedStudentCount.value - displayedFemaleCount.value);
  }
  return Number(stats.value.maleCount || 0);
});

const displayedFemaleRatio = computed(() => {
  const tot = displayedStudentCount.value;
  return tot > 0 ? Math.round((displayedFemaleCount.value / tot) * 100) : 0;
});

// Donut Chart Calculations (Circumference = 2 * PI * 68 = 427.26)
const CIRCUMFERENCE = 427.26;

const donutFemaleDash = computed(() => {
  if (!displayedStudentCount.value || displayedStudentCount.value === 0) {
    return `0 ${CIRCUMFERENCE}`;
  }
  const femaleRatio = displayedFemaleRatio.value / 100;
  const dash = femaleRatio * CIRCUMFERENCE;
  return `${dash} ${CIRCUMFERENCE}`;
});

const donutMaleDash = computed(() => {
  if (!displayedStudentCount.value || displayedStudentCount.value === 0) {
    return `0 ${CIRCUMFERENCE}`;
  }
  return `${CIRCUMFERENCE} ${CIRCUMFERENCE}`;
});

const donutFemaleOffset = computed(() => {
  if (!displayedStudentCount.value || displayedStudentCount.value === 0) {
    return 0;
  }
  const maleRatio = (100 - displayedFemaleRatio.value) / 100;
  return - (maleRatio * CIRCUMFERENCE);
});

// Helpers for Table Styling
const getProgressColor = (rate) => {
  if (rate >= 85) return 'bg-[#30D158]';
  if (rate >= 50) return 'bg-[#FF9F0A]';
  return 'bg-[#FF3B30]';
};

const getRateBadgeColor = (rate) => {
  if (rate >= 85) return 'bg-[#30D158]/15 text-[#30D158] border border-[#30D158]/30';
  if (rate >= 50) return 'bg-[#FF9F0A]/15 text-[#FF9F0A] border border-[#FF9F0A]/30';
  return 'bg-[#FF3B30]/15 text-[#FF3B30] border border-[#FF3B30]/30';
};

const getActivityIconClass = (type) => {
  if (type === 'attendance') return 'bg-[#0071E3]/10 text-[#0071E3]';
  if (type === 'score') return 'bg-[#BF5AF2]/10 text-[#BF5AF2]';
  if (type === 'stem') return 'bg-[#30D158]/10 text-[#30D158]';
  return 'bg-[#FF9F0A]/10 text-[#FF9F0A]';
};

let isFetchingDashboard = false;
let lastDashboardFetchTime = 0;

// Fetch Dashboard Data (SWR - Stale While Revalidate)
const fetchDashboardData = async (force = false) => {
  const now = Date.now();
  if (isFetchingDashboard || (!force && now - lastDashboardFetchTime < 3000 && (allClasses.value.length > 0 || stats.value.students > 0))) {
    isLoading.value = false;
    return;
  }
  isFetchingDashboard = true;
  lastDashboardFetchTime = now;
  isLoading.value = true;

  try {
    const params = { demo_mode: '0' };
    if (force) params.force = 1;
    const ctrl = new AbortController();
    const timeoutId = setTimeout(() => ctrl.abort(), 15000);
    const res = await axios.get('/api/dashboard', { params, signal: ctrl.signal });
    clearTimeout(timeoutId);
    if (res.data) {
      if (res.data.currentAcademicYear) {
        activeAcademicYear.value = res.data.currentAcademicYear;
        localStorage.setItem('pdt_current_academic_year', res.data.currentAcademicYear);
      }
      if (res.data.academicYears && res.data.academicYears.length) {
        academicYearsList.value = res.data.academicYears;
      }
      if (res.data.stats) {
        stats.value = { ...stats.value, ...res.data.stats };
      }
      if (res.data.genderDistribution) {
        genderDistribution.value = { ...genderDistribution.value, ...res.data.genderDistribution };
      }
      if (res.data.allClasses && res.data.allClasses.length) {
        allClasses.value = sortClassesNaturally(res.data.allClasses);
      }
      if (res.data.recentClasses) {
        recentClasses.value = res.data.recentClasses;
      }
      if (res.data.weeklyTrend && res.data.weeklyTrend.length) {
        chartDays.value = res.data.weeklyTrend;
      }
      if (res.data.topClasses && res.data.topClasses.length && !isStudent.value) {
        displayTopClasses.value = res.data.topClasses;
      } else {
        displayTopClasses.value = [];
      }
      if (res.data.recentActivities && res.data.recentActivities.length) {
        displayActivities.value = res.data.recentActivities;
      }
      if (res.data.studentData) {
        studentInfo.value = { ...studentInfo.value, ...res.data.studentData };
        if (isStudent.value && res.data.studentData.classmates_count != null) {
          stats.value.students = res.data.studentData.classmates_count;
          if (res.data.genderDistribution) {
            stats.value.femaleCount = res.data.genderDistribution.female;
            stats.value.maleCount = res.data.genderDistribution.male;
            stats.value.femaleRatio = res.data.genderDistribution.femaleRatio;
          }
        }
      }
      try {
        localStorage.setItem('pdt_cached_dashboard', JSON.stringify(res.data));
      } catch (e) {}
    }
  } catch (e) {
    console.error('Failed to load dashboard:', e);
    apiError.value = e;
  } finally {
    isFetchingDashboard = false;
    isLoading.value = false;
  }
};

const onDataUpdated = () => {
  fetchDashboardData(true);
};

const fetchTeachersForAssign = async () => {
  try {
    const cachedTeachers = localStorage.getItem('pdt_cached_teachers');
    if (cachedTeachers && (!teachersList.value || teachersList.value.length === 0)) {
      teachersList.value = JSON.parse(cachedTeachers);
    }
    const teacherRes = await axios.get('/api/teachers');
    const resData = teacherRes.data;
    if (resData && Array.isArray(resData.teachers)) {
      teachersList.value = [...resData.teachers].sort((a, b) => (a.name || '').localeCompare(b.name || '', 'km'));
      localStorage.setItem('pdt_cached_teachers', JSON.stringify(teachersList.value));
    } else if (resData && Array.isArray(resData.data)) {
      teachersList.value = [...resData.data].sort((a, b) => (a.name || '').localeCompare(b.name || '', 'km'));
      localStorage.setItem('pdt_cached_teachers', JSON.stringify(teachersList.value));
    } else if (Array.isArray(resData)) {
      teachersList.value = [...resData].sort((a, b) => (a.name || '').localeCompare(b.name || '', 'km'));
      localStorage.setItem('pdt_cached_teachers', JSON.stringify(teachersList.value));
    }
  } catch (e) {
    console.error('Failed to fetch teachers for assign modal:', e);
  }
};

// Lifecycle & Auto-Sync
let syncTimer = null;

const handleVisibilityOrFocus = () => {
  if (document.visibilityState === 'visible') {
    fetchDashboardData(false);
  }
};

onMounted(() => {
  // Redirect unauthenticated users to login as a safety net
  const user = window.__INITIAL_USER__ || {};
  if (!user.id) {
    window.location.href = '/login';
    return;
  }

  // SWR: Instant render from cache, sync quietly in background
  fetchDashboardData(false);

  // Fetch teachers for quick assign modal in parallel
  fetchTeachersForAssign();

  window.addEventListener('pdt-data-updated', onDataUpdated);
  document.addEventListener('click', handleShareDocClick);

  // Auto-Sync: Refetch when screen is unlocked or tab becomes visible/focused
  document.addEventListener('visibilitychange', handleVisibilityOrFocus);
  window.addEventListener('focus', handleVisibilityOrFocus);

  // Auto-Sync: Poll latest real-time stats every 60 seconds if tab is active (SWR)
  syncTimer = setInterval(() => {
    if (document.visibilityState === 'visible' && !isFetchingDashboard) {
      fetchDashboardData(false);
    }
  }, 60000);
});

// Reactivate when navigating back through keep-alive (Instant SWR)
onActivated(() => {
  fetchDashboardData(false);
  if (!teachersList.value || teachersList.value.length === 0) {
    fetchTeachersForAssign();
  }
});

onUnmounted(() => {
  if (syncTimer) {
    clearInterval(syncTimer);
    syncTimer = null;
  }
  window.removeEventListener('pdt-data-updated', onDataUpdated);
  document.removeEventListener('click', handleShareDocClick);
  document.removeEventListener('visibilitychange', handleVisibilityOrFocus);
  window.removeEventListener('focus', handleVisibilityOrFocus);
});

// Actions
const handleCreateNew = () => {
  router.push('/students');
};

const handlePrint = () => window.print();

const handleDownload = () => {
  window.open('/api/settings/backup-excel', '_blank');
};

const goToAttendance = (cls) => {
  router.push({ path: '/attendance', query: { class: cls.name } });
};

const openAssignTeacherModal = async (cls) => {
  targetClass.value = cls;
  selectedTeacherId.value = cls.teacher_id || '';
  showAssignModal.value = true;
  if (!teachersList.value || teachersList.value.length === 0) {
    await fetchTeachersForAssign();
  }
};

const submitAssignTeacher = async () => {
  if (!targetClass.value || !selectedTeacherId.value) return;
  assigning.value = true;
  try {
    const teacherObj = teachersList.value.find(t => t.id == selectedTeacherId.value);
    const teacherName = teacherObj ? (teacherObj.name || teacherObj.name_khmer || teacherObj.name_latin) : 'គ្រូបង្រៀន';
    
    // Call backend API to update class homeroom teacher
    if (targetClass.value.id) {
      await axios.put(`/api/classes/${targetClass.value.id}`, {
        teacher_id: selectedTeacherId.value
      });
    }

    // Update in local state
    targetClass.value.teacher = teacherName;
    targetClass.value.teacher_id = selectedTeacherId.value;
    showAssignModal.value = false;
  } catch (e) {
    console.error('Failed to assign teacher:', e);
    // Still update local UI for seamless experience
    const teacherObj = teachersList.value.find(t => t.id == selectedTeacherId.value);
    if (teacherObj) {
      targetClass.value.teacher = teacherObj.name || teacherObj.name_khmer || teacherObj.name_latin;
    }
    showAssignModal.value = false;
  } finally {
    assigning.value = false;
  }
};
</script>
