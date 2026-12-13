<template>
  <div class="min-h-screen bg-[#F5F5F7] dark:bg-[#0D0F12] font-khmer pb-24 max-w-7xl mx-auto px-4 sm:px-6">
    <!-- Compact Page Header -->
    <PageHeader 
      :title="t('accountSettings.personalInfo', 'ព័ត៌មានផ្ទាល់ខ្លួន')" 
      :breadcrumb="t('accountSettings.personalInfo', 'ព័ត៌មានផ្ទាល់ខ្លួន')"
    >
      <template #extraActions>
        <button 
          v-if="profile?.student?.student_id_card"
          @click="showIdCardModal = true"
          type="button"
          class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#0071E3] hover:bg-[#0060C7] dark:bg-[#0A84FF] dark:hover:bg-[#0077ED] text-white text-xs font-semibold rounded-xl shadow-xs transition-all active:scale-95 cursor-pointer"
        >
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
          </svg>
          <span>កាតសិស្ស (ID Card)</span>
        </button>

        <!-- Apple-style Refresh Button -->
        <button 
          @click="fetchProfile"
          type="button"
          :disabled="loading"
          class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-zinc-100 hover:bg-zinc-200 text-zinc-700 dark:bg-white/[0.08] dark:hover:bg-white/[0.12] dark:text-zinc-200 border border-zinc-200/60 dark:border-white/[0.08] transition-all active:scale-95 cursor-pointer"
          title="ផ្ទុកទិន្នន័យឡើងវិញ"
        >
          <svg class="w-4.5 h-4.5" :class="{ 'animate-spin': loading }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
          </svg>
        </button>
      </template>
    </PageHeader>

    <!-- Loading State Skeleton -->
    <div v-if="loading && !profile" class="animate-pulse space-y-4">
      <div class="h-28 bg-zinc-200/50 dark:bg-white/[0.05] rounded-3xl"></div>
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="h-64 bg-zinc-200/50 dark:bg-white/[0.05] rounded-3xl"></div>
        <div class="h-64 bg-zinc-200/50 dark:bg-white/[0.05] rounded-3xl"></div>
      </div>
    </div>

    <!-- Error State -->
    <div v-else-if="errorMsg" class="p-5 bg-rose-50/80 dark:bg-rose-900/20 border border-rose-200/60 dark:border-rose-900/50 rounded-3xl text-rose-800 dark:text-rose-200 text-center space-y-2.5">
      <p class="font-medium text-xs sm:text-sm">{{ errorMsg }}</p>
      <button @click="fetchProfile" class="px-3.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-semibold">ព្យាយាមម្តងទៀត</button>
    </div>

    <!-- Profile Content -->
    <div v-else class="space-y-5">
      <!-- Apple ID-Style Avatar Hero Section -->
      <div class="py-4 sm:py-6 flex flex-col items-center justify-center text-center">
        <!-- Hidden File Input for Avatar Upload -->
        <input 
          type="file" 
          ref="avatarFileInput" 
          accept="image/png,image/jpeg,image/webp,image/jpg" 
          class="hidden" 
          @change="onAvatarFileChange"
        />

        <!-- Centered Circular Avatar with Camera Action -->
        <div class="relative group">
          <div 
            @click="triggerAvatarUpload"
            class="w-28 h-28 sm:w-32 sm:h-32 rounded-full overflow-hidden ring-4 ring-white dark:ring-[#16181D] shadow-lg bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center relative cursor-pointer transition-all duration-300 hover:scale-[1.02] active:scale-95 mx-auto"
            title="ចុចដើម្បីប្តូររូបភាព Profile"
          >
            <!-- Avatar Image -->
            <img 
              v-if="displayAvatar"
              :src="displayAvatar" 
              alt="Profile Avatar" 
              class="w-full h-full object-cover"
              @error="onAvatarError"
            />
            <div v-else class="w-full h-full flex items-center justify-center bg-[#0071E3] text-white text-3xl font-black">
              {{ (displayName || 'U').charAt(0) }}
            </div>

            <!-- Uploading Spinner -->
            <div v-if="uploadingAvatar" class="absolute inset-0 bg-slate-950/70 backdrop-blur-xs flex flex-col items-center justify-center text-white z-20 rounded-full">
              <svg class="w-7 h-7 animate-spin text-white mb-1" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
              </svg>
              <span class="text-[9px] font-bold text-blue-200">កំពុងរក្សាទុក...</span>
            </div>
          </div>

          <!-- Quick Action Camera Button at Bottom-Right of Avatar (Apple-style floating badge) -->
          <button 
            type="button" 
            @click.stop="triggerAvatarUpload"
            class="absolute bottom-1 right-1 w-9 h-9 rounded-full bg-[#0071E3] hover:bg-[#0060C7] dark:bg-[#0A84FF] dark:hover:bg-[#0077ED] text-white shadow-md ring-4 ring-[#F5F5F7] dark:ring-[#0D0F12] flex items-center justify-center transition-transform active:scale-90 cursor-pointer"
            title="ចុចដើម្បីប្តូររូបភាព Profile"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
          </button>
        </div>

        <!-- User Name & Email/Role Summary (Apple ID header style) -->
        <div class="mt-4 text-center">
          <h2 class="text-xl sm:text-2xl font-bold text-zinc-900 dark:text-white tracking-tight">{{ displayName }}</h2>
          <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">
            <span v-if="isStudent">សិស្ស</span>
            <span v-else-if="isTeacher">គ្រូបង្រៀន</span>
            <span v-else>អ្នកគ្រប់គ្រង</span>
            <span class="mx-2">•</span>
            {{ profile?.user?.email }}
          </p>
        </div>
      </div>

      <!-- MAIN BENTO GRID (Clean Modern 2-Column Responsive Layout) -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <!-- COLUMN 1: OFFICIAL IDENTITY & ACADEMIC DETAILS -->
        <div>
          
          <!-- Card A: Account Information (ព័ត៌មានគណនីគ្រប់គ្រង) -->
          <div class="bg-white dark:bg-[#16181D] border border-zinc-200/80 dark:border-white/[0.08] rounded-3xl overflow-hidden shadow-sm">
            <!-- Card Header -->
            <div class="px-5 py-4 border-b border-zinc-200/60 dark:border-white/[0.06] flex items-center gap-3">
              <div class="w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/15 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
              </div>
              <div class="flex-1 min-w-0">
                <h3 class="text-xs sm:text-sm font-bold text-zinc-900 dark:text-white leading-tight">
                  {{ isStudent ? 'ព័ត៌មានអត្តសញ្ញាណសិស្ស' : isTeacher ? 'ព័ត៌មានគ្រូបង្រៀន' : 'ព័ត៌មានគណនីគ្រប់គ្រង' }}
                </h3>
                <p class="text-[10px] text-zinc-500 dark:text-zinc-400">ទិន្នន័យផ្លូវការក្នុងប្រព័ន្ធសាលា</p>
              </div>
              <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold bg-emerald-500/10 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-400 border border-emerald-500/20 flex items-center gap-1">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                {{ formatStatus(profile?.student?.status) }}
              </span>
            </div>

            <!-- iOS Grouped Inset List Rows -->
            <div class="divide-y divide-zinc-200/70 dark:divide-white/[0.06] text-sm">
              
              <!-- Student Detail Rows -->
              <template v-if="isStudent && profile?.student">
                <div class="px-5 py-3.5 flex items-center justify-between">
                  <span class="text-zinc-500 dark:text-zinc-400 shrink-0">ឈ្មោះជាភាសាខ្មែរ</span>
                  <span class="font-semibold text-zinc-900 dark:text-zinc-100 text-right truncate pl-3">{{ profile.student.name_khmer || '-' }}</span>
                </div>
                <div class="px-5 py-3.5 flex items-center justify-between">
                  <span class="text-zinc-500 dark:text-zinc-400 shrink-0">ឈ្មោះជាអក្សរឡាតាំង</span>
                  <span class="font-semibold text-zinc-900 dark:text-zinc-100 font-sans text-right truncate pl-3">{{ profile.student.name_latin || '-' }}</span>
                </div>
                <div class="px-5 py-3.5 flex items-center justify-between">
                  <span class="text-zinc-500 dark:text-zinc-400 shrink-0">អត្តលេខសិស្ស (ID)</span>
                  <div class="flex items-center gap-2 pl-3">
                    <span class="font-mono font-semibold text-blue-600 dark:text-blue-400 tabular-nums">{{ profile.student.student_id_card || '-' }}</span>
                    <button 
                      v-if="profile.student.student_id_card" 
                      @click="copyText(profile.student.student_id_card, 'អត្តលេខ')"
                      class="p-1.5 text-zinc-400 hover:text-blue-600 dark:hover:text-blue-400 transition cursor-pointer rounded-lg hover:bg-zinc-100/50 dark:hover:bg-white/[0.05]"
                      title="ចម្លងអត្តលេខ"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    </button>
                  </div>
                </div>
                <div class="px-5 py-3.5 flex items-center justify-between">
                  <span class="text-zinc-500 dark:text-zinc-400 shrink-0">ភេទ</span>
                  <span class="font-semibold text-zinc-900 dark:text-zinc-100">{{ formatGender(profile.student.gender) }}</span>
                </div>
                <div class="px-5 py-3.5 flex items-center justify-between">
                  <span class="text-zinc-500 dark:text-zinc-400 shrink-0">ថ្ងៃខែឆ្នាំកំណើត</span>
                  <span class="font-semibold text-zinc-900 dark:text-zinc-100 tabular-nums">{{ formatDate(profile.student.date_of_birth) }}</span>
                </div>
                <div class="px-5 py-3.5 flex items-center justify-between">
                  <span class="text-zinc-500 dark:text-zinc-400 shrink-0">ថ្នាក់រៀន</span>
                  <span class="font-semibold text-indigo-600 dark:text-indigo-400">ថ្នាក់ទី {{ profile.student.grade || '-' }}</span>
                </div>
                <div class="px-5 py-3.5 flex items-center justify-between">
                  <span class="text-zinc-500 dark:text-zinc-400 shrink-0">គ្រូបន្ទុកថ្នាក់</span>
                  <span class="font-semibold text-zinc-900 dark:text-zinc-100 text-right truncate pl-3">{{ profile.student.homeroom_teacher || '-' }}</span>
                </div>
                <div class="px-5 py-3.5 flex items-center justify-between">
                  <span class="text-zinc-500 dark:text-zinc-400 shrink-0">កាលបរិច្ឆេទចុះឈ្មោះ</span>
                  <span class="font-semibold text-zinc-900 dark:text-zinc-100 tabular-nums">{{ formatDate(profile.student.enrollment_date) }}</span>
                </div>
              </template>

              <!-- Teacher Detail Rows -->
              <template v-else-if="isTeacher && profile?.teacher">
                <div class="px-5 py-3.5 flex items-center justify-between">
                  <span class="text-zinc-500 dark:text-zinc-400 shrink-0">ឈ្មោះគ្រូបង្រៀន</span>
                  <span class="font-semibold text-zinc-900 dark:text-zinc-100 text-right truncate pl-3">{{ profile.teacher.name_khmer || profile.teacher.name_latin }}</span>
                </div>
                <div class="px-5 py-3.5 flex items-center justify-between">
                  <span class="text-zinc-500 dark:text-zinc-400 shrink-0">កូដសម្គាល់គ្រូ (Teacher Code)</span>
                  <span class="font-mono font-semibold text-blue-600 dark:text-blue-400 tabular-nums">{{ profile.teacher.teacher_id_card || '-' }}</span>
                </div>
                <div class="px-5 py-3.5 flex items-center justify-between">
                  <span class="text-zinc-500 dark:text-zinc-400 shrink-0">មុខវិជ្ជាបង្រៀន</span>
                  <span class="font-semibold text-indigo-600 dark:text-indigo-400">{{ profile.teacher.subject || '-' }}</span>
                </div>
                <div class="px-5 py-3.5 flex items-center justify-between">
                  <span class="text-zinc-500 dark:text-zinc-400 shrink-0">ឯកទេស</span>
                  <span class="font-semibold text-zinc-900 dark:text-zinc-100">{{ profile.teacher.specialization || '-' }}</span>
                </div>
                <div class="px-5 py-3.5 flex items-center justify-between">
                  <span class="text-zinc-500 dark:text-zinc-400 shrink-0">កម្រិតវប្បធម៌ / សញ្ញាបត្រ</span>
                  <span class="font-semibold text-zinc-900 dark:text-zinc-100 text-right truncate pl-3">{{ profile.teacher.qualification || '-' }}</span>
                </div>
                <div class="px-5 py-3.5 flex items-center justify-between">
                  <span class="text-zinc-500 dark:text-zinc-400 shrink-0">ថ្នាក់ទទួលបន្ទុក</span>
                  <span class="font-semibold text-zinc-900 dark:text-zinc-100">{{ profile.teacher.class_assigned || '-' }}</span>
                </div>
              </template>

              <!-- Admin Detail Rows -->
              <template v-else>
                <div class="px-5 py-3.5 flex items-center justify-between">
                  <span class="text-zinc-500 dark:text-zinc-400 shrink-0">ឈ្មោះអ្នកគ្រប់គ្រង</span>
                  <span class="font-semibold text-zinc-900 dark:text-zinc-100 text-right truncate pl-3">{{ profile?.user?.name }}</span>
                </div>
                <div class="px-5 py-3.5 flex items-center justify-between">
                  <span class="text-zinc-500 dark:text-zinc-400 shrink-0">តួនាទីក្នុងប្រព័ន្ធ</span>
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-500/10 text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                    {{ profile?.user?.role_khmer || profile?.user?.role }}
                  </span>
                </div>
                <div class="px-5 py-3.5 flex items-center justify-between">
                  <span class="text-zinc-500 dark:text-zinc-400 shrink-0">គណនីអ៊ីមែល</span>
                  <span class="font-semibold text-zinc-900 dark:text-zinc-100 font-sans text-right truncate pl-3">{{ profile?.user?.email }}</span>
                </div>
                <div class="px-5 py-3.5 flex items-center justify-between">
                  <span class="text-zinc-500 dark:text-zinc-400 shrink-0">កាលបរិច្ឆេទបង្កើត</span>
                  <span class="font-semibold text-zinc-900 dark:text-zinc-100 tabular-nums">{{ profile?.user?.created_at || '-' }}</span>
                </div>
              </template>
            </div>
          </div>
        </div>

        <!-- COLUMN 2: CONTACT, ADDRESS & FAMILY INFORMATION -->
        <div class="space-y-4">
          <!-- Card B: Contact & Address Information -->
          <div class="bg-white dark:bg-[#16181D] border border-zinc-200/80 dark:border-white/[0.08] rounded-3xl overflow-hidden shadow-sm">
            <!-- Card Header -->
            <div class="px-5 py-4 border-b border-zinc-200/60 dark:border-white/[0.06] flex items-center gap-3">
              <div class="w-10 h-10 rounded-xl bg-indigo-500/10 dark:bg-indigo-500/15 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
              </div>
              <div>
                <h3 class="text-xs sm:text-sm font-bold text-zinc-900 dark:text-white leading-tight">ព័ត៌មានទំនាក់ទំនង & អាសយដ្ឋាន</h3>
                <p class="text-[10px] text-zinc-500 dark:text-zinc-400">លេខទូរស័ព្ទ អ៊ីមែល និងទីលំនៅបច្ចុប្បន្ន</p>
              </div>
            </div>

            <!-- iOS Grouped Inset List Rows -->
            <div class="divide-y divide-zinc-200/70 dark:divide-white/[0.06] text-sm">
              <div class="px-5 py-3.5 flex items-center justify-between">
                <span class="text-zinc-500 dark:text-zinc-400 shrink-0">លេខទូរស័ព្ទ</span>
                <div class="flex items-center gap-2 pl-3">
                  <span class="font-mono font-semibold text-zinc-900 dark:text-zinc-100 tabular-nums">{{ displayPhone || '-' }}</span>
                  <a 
                    v-if="displayPhone" 
                    :href="`tel:${displayPhone}`" 
                    class="px-2.5 py-1 text-[10px] font-semibold text-blue-600 dark:text-blue-400 bg-blue-50/80 dark:bg-blue-900/30 hover:bg-blue-100/80 dark:hover:bg-blue-900/50 rounded-lg transition"
                  >
                    ហៅចេញ
                  </a>
                </div>
              </div>

              <div class="px-5 py-3.5 flex items-center justify-between">
                <span class="text-zinc-500 dark:text-zinc-400 shrink-0">អ៊ីមែល</span>
                <span class="font-semibold text-zinc-900 dark:text-zinc-100 font-sans text-right truncate pl-3">{{ profile?.user?.email || '-' }}</span>
              </div>

              <div class="px-5 py-3.5 flex items-start justify-between">
                <span class="text-zinc-500 dark:text-zinc-400 shrink-0 pt-0.5">អាសយដ្ឋានបច្ចុប្បន្ន</span>
                <span class="font-medium text-zinc-900 dark:text-zinc-100 text-right leading-relaxed pl-3 max-w-[65%]">
                  {{ displayAddress || 'មិនទាន់បញ្ចូលអាសយដ្ឋាន' }}
                </span>
              </div>
            </div>
          </div>

          <!-- Card C: Parent & Family Information (For Students Only) -->
          <div v-if="isStudent && profile?.student" class="bg-white dark:bg-[#16181D] border border-zinc-200/80 dark:border-white/[0.08] rounded-3xl overflow-hidden shadow-sm">
            <!-- Card Header -->
            <div class="px-5 py-4 border-b border-zinc-200/60 dark:border-white/[0.06] flex items-center gap-3">
              <div class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/15 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
              </div>
              <div>
                <h3 class="text-xs sm:text-sm font-bold text-zinc-900 dark:text-white leading-tight">ព័ត៌មានអាណាព្យាបាល & គ្រួសារ</h3>
                <p class="text-[10px] text-zinc-500 dark:text-zinc-400">ព័ត៌មានឪពុកម្តាយ ឬអាណាព្យាបាល</p>
              </div>
            </div>

            <!-- iOS Grouped Inset List Rows -->
            <div class="divide-y divide-zinc-200/70 dark:divide-white/[0.06] text-sm">
              <div class="px-5 py-3.5 flex items-center justify-between">
                <span class="text-zinc-500 dark:text-zinc-400 shrink-0">អាណាព្យាបាលចម្បង</span>
                <span class="font-semibold text-zinc-900 dark:text-zinc-100 text-right truncate pl-3">
                  {{ profile.student.parent_name || '-' }}
                  <span v-if="profile.student.parent_relationship" class="text-xs font-normal text-zinc-500 dark:text-zinc-400 ml-1.5">
                    ({{ profile.student.parent_relationship }})
                  </span>
                </span>
              </div>

              <div class="px-5 py-3.5 flex items-center justify-between">
                <span class="text-zinc-500 dark:text-zinc-400 shrink-0">ទូរស័ព្ទអាណាព្យាបាល</span>
                <div class="flex items-center gap-2 pl-3">
                  <span class="font-mono font-semibold text-zinc-900 dark:text-zinc-100 tabular-nums">{{ profile.student.parent_phone || '-' }}</span>
                  <a 
                    v-if="profile.student.parent_phone" 
                    :href="`tel:${profile.student.parent_phone}`" 
                    class="px-2.5 py-1 text-[10px] font-semibold text-blue-600 dark:text-blue-400 bg-blue-50/80 dark:bg-blue-900/30 hover:bg-blue-100/80 dark:hover:bg-blue-900/50 rounded-lg transition"
                  >
                    ហៅ
                  </a>
                </div>
              </div>

              <!-- Telegram Notification Status -->
              <div class="px-5 py-3.5 flex items-center justify-between">
                <span class="text-zinc-500 dark:text-zinc-400 shrink-0 flex items-center gap-1.5">
                  <i class="fa-brands fa-telegram text-sky-500"></i>
                  <span>ដំណឹង Telegram</span>
                </span>
                <div class="flex items-center gap-2 pl-3">
                  <span 
                    v-if="profile.student.telegram_chat_id" 
                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-semibold bg-emerald-500/10 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-400 border border-emerald-500/20"
                  >
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>បានភ្ជាប់រួចរាល់</span>
                  </span>
                  <a 
                    v-else
                    :href="profile.student.telegram_deep_link || 'https://t.me/SalaParentAlertBot'" 
                    target="_blank"
                    class="inline-flex items-center gap-1 px-2.5 py-1.5 text-[10px] font-semibold text-white bg-sky-500 hover:bg-sky-600 rounded-lg shadow-xs transition"
                  >
                    <i class="fa-brands fa-telegram"></i>
                    <span>ភ្ជាប់ Telegram</span>
                  </a>
                </div>
              </div>

              <div v-if="profile.student.father_name" class="px-5 py-3.5 flex items-center justify-between">
                <span class="text-zinc-500 dark:text-zinc-400 shrink-0">ឈ្មោះឪពុក</span>
                <div class="text-right pl-3">
                  <span class="font-semibold text-zinc-900 dark:text-zinc-100">{{ profile.student.father_name }}</span>
                  <span v-if="profile.student.father_phone" class="block text-[11px] text-zinc-500 dark:text-zinc-400 font-mono">{{ profile.student.father_phone }}</span>
                </div>
              </div>

              <div v-if="profile.student.mother_name" class="px-5 py-3.5 flex items-center justify-between">
                <span class="text-zinc-500 dark:text-zinc-400 shrink-0">ឈ្មោះម្តាយ</span>
                <div class="text-right pl-3">
                  <span class="font-semibold text-zinc-900 dark:text-zinc-100">{{ profile.student.mother_name }}</span>
                  <span v-if="profile.student.mother_phone" class="block text-[11px] text-zinc-500 dark:text-zinc-400 font-mono">{{ profile.student.mother_phone }}</span>
                </div>
              </div>

              <div v-if="profile.student.emergency_contact" class="px-5 py-3.5 flex items-center justify-between text-rose-700 dark:text-rose-300 bg-rose-50/80 dark:bg-rose-900/20">
                <span class="font-semibold flex items-center gap-1.5 shrink-0">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                  ទំនាក់ទំនងបន្ទាន់
                </span>
                <span class="font-mono font-semibold">{{ profile.student.emergency_contact }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ID CARD MODAL / PREVIEW FOR STUDENTS (Unchanged - Keep existing modal) -->
    <div 
      v-if="showIdCardModal && profile?.student"
      class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-xs p-2 sm:p-4 animate-fadeIn"
      @click.self="showIdCardModal = false"
    >
      <div class="bg-white dark:bg-[#16181D] rounded-3xl max-w-lg w-full overflow-hidden shadow-2xl border border-zinc-200/60 dark:border-white/[0.08] flex flex-col">
        <!-- Modal Header -->
        <div class="px-4 sm:px-5 py-2.5 sm:py-3 bg-zinc-50/80 dark:bg-white/[0.03] border-b border-zinc-200/60 dark:border-white/[0.06] flex items-center justify-between">
          <h3 class="text-xs sm:text-sm font-bold text-zinc-900 dark:text-white flex items-center gap-2">
            <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
            ប័ណ្ណសម្គាល់ខ្លួនសិស្ស (Digital ID Card)
          </h3>
          <button @click="showIdCardModal = false" class="text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-300 text-sm p-1 rounded-lg">✕</button>
        </div>

        <!-- ID Card Body (Official MoEYS Vertical Style strictly matching reference) -->
        <div class="p-2 sm:p-5 flex justify-center bg-zinc-100/80 dark:bg-white/[0.03] overflow-y-auto overflow-x-auto max-h-[85vh]">
          <div 
            id="student-id-card-element" 
            class="relative w-full max-w-[390px] min-w-[315px] sm:min-w-[360px] bg-white dark:bg-zinc-900 border-[3px] border-[#1f4e79] text-black dark:text-white shadow-xl select-none print:shadow-none print:m-0 font-battambang overflow-hidden mx-auto"
          >
            <!-- Top Header (with bottom border connecting edge-to-edge) -->
            <div class="px-3 sm:px-4 pt-2.5 sm:pt-3.5 pb-2 sm:pb-2.5 border-b-[3px] border-[#1f4e79] relative z-10 bg-white dark:bg-zinc-900">
              <!-- Top-left Logo + Top-center Kingdom Heading -->
              <div class="flex items-start justify-between gap-1.5 sm:gap-2">
                <!-- MoEYS Logo cleanly placed without square border box -->
                <div class="w-13 h-13 sm:w-16 sm:h-16 shrink-0 flex items-center justify-center">
                  <img :src="'/images/moeys-logo.png'" alt="MoEYS Logo" class="w-12 h-12 sm:w-15 sm:h-15 object-contain" />
                </div>

                <!-- Top-center Kingdom Header -->
                <div class="text-center flex-1 pr-1">
                  <h4 class="font-moul text-[12.5px] sm:text-[14px] text-black dark:text-white tracking-wide leading-tight whitespace-nowrap">ព្រះរាជាណាចក្រកម្ពុជា</h4>
                  <h5 class="font-moul text-[10.5px] sm:text-[12px] text-black dark:text-white tracking-wide leading-tight mt-0.5 sm:mt-1 whitespace-nowrap">ជាតិ សាសនា ព្រះមហាក្សត្រ</h5>
                  <!-- Decorative Khmer Divider (៚ / ༺༻) -->
                  <div class="flex items-center justify-center gap-1.5 my-0.5 sm:my-1">
                    <span class="h-[1px] w-7 sm:w-9 bg-[#1f4e79]"></span>
                    <span class="text-[9px] sm:text-[10px] text-[#1f4e79] leading-none">༺ ៚ ༻</span>
                    <span class="h-[1px] w-7 sm:w-9 bg-[#1f4e79]"></span>
                  </div>
                </div>
              </div>

              <!-- Bottom of Header: Centered in blue Moul font -->
              <div class="mt-1 sm:mt-1.5 text-center">
                <p class="font-moul text-[11px] sm:text-[12.5px] text-[#1f4e79] leading-snug tracking-tight whitespace-nowrap">
                  មន្ទីរអប់រំ យុវជន និង កីឡា រាជធានីភ្នំពេញ
                </p>
              </div>
            </div>

            <!-- Main Card Body Section -->
            <div class="px-3.5 sm:px-4.5 pt-2.5 sm:pt-3 pb-3.5 sm:pb-4 relative z-10">
              <!-- Center Background Watermark (MoEYS emblem at subtle ~8% opacity) -->
              <div class="absolute inset-0 flex items-center justify-center pointer-events-none opacity-[0.08] z-0 overflow-hidden">
                <img :src="'/images/moeys-logo.png'" alt="MoEYS Watermark" class="w-68 h-68 object-contain" />
              </div>

              <!-- Title Block -->
              <div class="relative z-10 text-center my-1 sm:my-1.5">
                <h2 class="card-main-title text-lg sm:text-[23px] tracking-wide leading-tight">
                  ប័ណ្ណសម្គាល់ខ្លួនសិស្ស
                </h2>
                <p class="font-bold text-[11.5px] sm:text-[13px] text-black dark:text-white mt-1 sm:mt-1.5 font-battambang">
                  ឆ្នាំសិក្សា {{ formatAcademicYear(profile.student.academic_year) }}
                </p>
                <p class="font-moul text-[11.5px] sm:text-[13.5px] text-black dark:text-white mt-0.5">
                  ថ្នាក់ទី {{ toKhmerNum(profile.student.grade || '៧A') }}
                </p>
              </div>

              <!-- Student Details: Sized large, bold and clearly legible matching reference -->
              <div class="relative z-10 mt-2 sm:mt-3 text-[12px] sm:text-[13.5px] space-y-1.5 sm:space-y-2 leading-relaxed text-black dark:text-white font-battambang">
                <!-- Name & Gender (Two Columns balanced) -->
                <div class="flex items-center justify-between gap-2 sm:gap-4">
                  <div class="flex items-center gap-1 sm:gap-1.5 min-w-0">
                    <span class="font-bold text-black dark:text-white shrink-0 whitespace-nowrap">គោត្តនាម នាម :</span>
                    <span class="font-bold text-[#154689] dark:text-blue-400 text-[13px] sm:text-[14.5px] truncate">{{ profile.student.name_khmer || displayName }}</span>
                  </div>
                  <div class="flex items-center gap-1 sm:gap-1.5 shrink-0 pr-0.5">
                    <span class="font-bold text-black dark:text-white shrink-0 whitespace-nowrap">ភេទ :</span>
                    <span class="font-bold text-[#154689] dark:text-blue-400 text-[12.5px] sm:text-[14px] whitespace-nowrap">{{ formatGender(profile.student.gender) }}</span>
                  </div>
                </div>

                <!-- Date of Birth (Single Line) -->
                <div class="flex items-center gap-1 sm:gap-1.5">
                  <span class="font-bold text-black dark:text-white shrink-0 whitespace-nowrap">ថ្ងៃខែឆ្នាំកំណើត :</span>
                  <span class="font-bold text-[#154689] dark:text-blue-400 text-[12.5px] sm:text-[14px] whitespace-nowrap">{{ toKhmerDate(profile.student.date_of_birth) }}</span>
                </div>

                <!-- Place of Birth (Single Line) -->
                <div class="flex items-start gap-1 sm:gap-1.5">
                  <span class="font-bold text-black dark:text-white shrink-0 whitespace-nowrap">ទីកន្លែងកំណើត :</span>
                  <span class="font-bold text-[#154689] dark:text-blue-400 text-[12.5px] sm:text-[14px] truncate">{{ studentPlaceOfBirth }}</span>
                </div>

                <!-- Father & Mother Names (Two Columns balanced) -->
                <div class="flex items-center justify-between gap-2 sm:gap-4">
                  <div class="flex items-center gap-1 sm:gap-1.5 min-w-0">
                    <span class="font-bold text-black dark:text-white shrink-0 whitespace-nowrap">ឪពុកឈ្មោះ :</span>
                    <span class="font-bold text-[#154689] dark:text-blue-400 text-[12.5px] sm:text-[14px] truncate">{{ profile.student.father_name || 'គ្មានទិន្នន័យ' }}</span>
                  </div>
                  <div class="flex items-center gap-1 sm:gap-1.5 shrink-0 pr-0.5">
                    <span class="font-bold text-black dark:text-white shrink-0 whitespace-nowrap">ម្ដាយឈ្មោះ :</span>
                    <span class="font-bold text-[#154689] dark:text-blue-400 text-[12.5px] sm:text-[14px] truncate">{{ profile.student.mother_name || 'គ្មានទិន្នន័យ' }}</span>
                  </div>
                </div>
              </div>

              <!-- Bottom Section (Left: Photo Container | Right: School Affiliation, Dates, Principal & Stamp) -->
              <div class="relative z-10 mt-3 sm:mt-3.5 flex items-end justify-between gap-2 sm:gap-3">
                <!-- Left Side: Rectangular Photo Container with thin 1px black border -->
                <div class="border border-black dark:border-white bg-white dark:bg-zinc-900 shrink-0 w-[102px] sm:w-[112px] shadow-2xs">
                  <!-- Top Header Bar with ID in blue separated by 1px solid black line -->
                  <div class="border-b border-black dark:border-white bg-white dark:bg-zinc-900 text-center py-0.5 sm:py-1 px-0.5 text-[8.5px] sm:text-[9.5px] font-mono font-bold text-[#154689] dark:text-blue-400 tracking-tight whitespace-nowrap overflow-hidden">
                    ID: {{ profile.student.student_id_card || '0011001' }}
                  </div>
                  <!-- Photo Area: Empty clean framed box with subtle 3x4 indicator -->
                  <div class="w-full h-32 sm:h-36 bg-[#f4f7fb] dark:bg-zinc-800 flex items-center justify-center text-[11px] text-slate-400 dark:text-slate-500 font-sans tracking-widest font-semibold select-none">
                    3 x 4
                  </div>
                </div>

                <!-- Right Side: Affiliation, Dates, Director, Stamp & Signature -->
                <div class="flex-1 flex flex-col items-center text-center text-black dark:text-white pb-0.5 min-w-0">
                  <!-- Top Line: 'ជាសិស្ស' (black) followed by School Name in green Moul font (#008000) -->
                  <div class="text-center mb-1 w-full flex items-center justify-center gap-1 sm:gap-1.5 whitespace-nowrap">
                    <span class="font-bold text-black dark:text-white text-[11px] sm:text-[12.5px] shrink-0 whitespace-nowrap">ជាសិស្ស</span>
                    <span class="font-moul text-[#008000] text-[10.5px] sm:text-[12.5px] tracking-tight shrink-0 whitespace-nowrap">សាលារៀន ជំនាន់ថ្មី PDT</span>
                  </div>

                  <!-- Lunar Date & Gregorian Date in clear text -->
                  <p class="text-[8.5px] sm:text-[9.5px] leading-tight text-slate-900 dark:text-slate-200 font-battambang whitespace-nowrap">
                    ថ្ងៃសុក្រ ១០រោច ខែចេត្រ ឆ្នាំរោង ឆស័ក ព.ស.២៥៦៨
                  </p>
                  <p class="font-bold text-[9px] sm:text-[10.5px] leading-tight text-slate-900 dark:text-slate-200 mt-0.5 font-battambang whitespace-nowrap">
                    រាជធានីភ្នំពេញ ថ្ងៃទី {{ toKhmerNum(currentDay) }} ខែ {{ currentMonthName }} ឆ្នាំ {{ toKhmerNum(currentYear) }}
                  </p>

                  <!-- Director Title in Moul font -->
                  <p class="font-moul text-[11px] sm:text-[12.5px] text-slate-900 dark:text-slate-200 mt-0.5 sm:mt-1 whitespace-nowrap">
                    នាយកសាលា
                  </p>

                  <!-- Circular Red School Stamp and Blue Signature (Authentic Official Circular Seal) -->
                  <div class="relative w-26 h-17 sm:w-30 sm:h-20 my-0.5 flex items-center justify-center">
                    <!-- Red Official Circular Stamp -->
                    <svg class="absolute inset-0 w-22 h-22 sm:w-26 sm:h-26 text-red-600/90 pointer-events-none transform -rotate-6 mx-auto -top-2.5 sm:-top-3" viewBox="0 0 100 100">
                      <circle cx="50" cy="50" r="46" fill="none" stroke="currentColor" stroke-width="1.8" />
                      <circle cx="50" cy="50" r="42" fill="none" stroke="currentColor" stroke-width="1" />
                      <path id="curve-top-modal" d="M 16,50 A 34,34 0 0,1 84,50" fill="none" />
                      <path id="curve-bottom-modal" d="M 84,50 A 34,34 0 0,1 16,50" fill="none" />
                      <text font-size="5.8" font-family="'Battambang', sans-serif" font-weight="bold" fill="currentColor">
                        <textPath href="#curve-top-modal" startOffset="50%" text-anchor="middle">
                          ★ សាលារៀន ជំនាន់ថ្មី PDT ★
                        </textPath>
                      </text>
                      <text font-size="5.2" font-family="'Battambang', sans-serif" font-weight="bold" fill="currentColor">
                        <textPath href="#curve-bottom-modal" startOffset="50%" text-anchor="middle">
                          ★ ក្រសួងអប់រំ យុវជន និងកីឡា ★
                        </textPath>
                      </text>
                      <circle cx="50" cy="50" r="21" fill="none" stroke="currentColor" stroke-width="0.8" />
                      <!-- Center Seal Emblem -->
                      <polygon points="50,35 53,43 61,43 55,49 57,57 50,52 43,57 45,49 39,43 47,43" fill="currentColor" opacity="0.85" />
                    </svg>
                    
                    <!-- Blue Ink Cursive Signature (smooth realistic pen stroke) -->
                    <svg class="absolute inset-0 w-24 h-15 sm:w-28 sm:h-18 text-[#002b80] pointer-events-none transform rotate-2 mx-auto -top-1" viewBox="0 0 100 60">
                      <path d="M 16,36 C 24,18 34,44 42,26 C 48,16 54,36 62,22 C 70,16 80,32 86,20 M 22,33 L 84,29" fill="none" stroke="#002b80" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </div>

                  <!-- Director's Name in Red Moul font #d92626 -->
                  <p class="font-moul text-[11px] sm:text-[12.5px] text-[#d92626] font-bold tracking-tight mt-0.5 whitespace-nowrap">
                    សុខ ប៊ុនហុង
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal Footer -->
        <div class="px-5 py-2.5 bg-zinc-50/80 dark:bg-white/[0.03] border-t border-zinc-200/60 dark:border-white/[0.06] flex items-center justify-end gap-2">
          <button 
            @click="printCard" 
            class="px-3.5 py-1.5 bg-[#0071E3] hover:bg-[#0060C7] dark:bg-[#0A84FF] dark:hover:bg-[#0077ED] text-white text-xs font-bold rounded-xl transition flex items-center gap-1.5 cursor-pointer shadow-xs"
          >
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            <span>បោះពុម្ព (Print)</span>
          </button>
          <button 
            @click="saveCard" 
            :disabled="isSavingCard"
            class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 disabled:opacity-60 text-white text-xs font-bold rounded-xl transition flex items-center gap-1.5 cursor-pointer shadow-xs"
          >
            <svg v-if="isSavingCard" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
            </svg>
            <svg v-else class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
            <span>{{ isSavingCard ? 'កំពុងរក្សាទុក...' : 'រក្សាទុក (Save)' }}</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useI18n } from 'vue-i18n';
import axios from 'axios';
import PageHeader from '../components/PageHeader.vue';
import { useToast } from '../composables/useToast';

const { t } = useI18n();
const { success, error, info } = useToast();

const loading = ref(true);
const errorMsg = ref('');
const profile = ref(null);
const showIdCardModal = ref(false);

const isStudent = computed(() => {
  const role = (profile.value?.user?.role || '').toLowerCase();
  return role.includes('student') || Boolean(profile.value?.student);
});

const isTeacher = computed(() => {
  const role = (profile.value?.user?.role || '').toLowerCase();
  return role.includes('teacher') || Boolean(profile.value?.teacher);
});

const displayName = computed(() => {
  if (profile.value?.student?.name_khmer) return profile.value.student.name_khmer;
  if (profile.value?.student?.name_latin) return profile.value.student.name_latin;
  if (profile.value?.teacher?.name_khmer) return profile.value.teacher.name_khmer;
  if (profile.value?.teacher?.name_latin) return profile.value.teacher.name_latin;
  return profile.value?.user?.name || 'អ្នកប្រើប្រាស់';
});

const displayAvatar = computed(() => {
  return profile.value?.student?.photo || 
         profile.value?.teacher?.photo || 
         profile.value?.user?.avatar || 
         'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=200&h=200&fit=crop&crop=faces';
});

const displayPhone = computed(() => {
  return profile.value?.student?.phone || 
         profile.value?.teacher?.phone || 
         profile.value?.user?.phone || 
         '';
});

const displayAddress = computed(() => {
  if (profile.value?.student?.address) return profile.value.student.address;
  if (profile.value?.teacher?.address) return profile.value.teacher.address;
  const p = profile.value?.student;
  if (p && (p.village || p.commune || p.district || p.province)) {
    return [p.village, p.commune, p.district, p.province].filter(Boolean).join(' ');
  }
  return '';
});


const avatarFileInput = ref(null);
const uploadingAvatar = ref(false);

const triggerAvatarUpload = () => {
  if (avatarFileInput.value) {
    avatarFileInput.value.click();
  }
};

const onAvatarFileChange = async (event) => {
  const file = event.target?.files?.[0];
  if (!file) return;

  if (file.size > 10 * 1024 * 1024) {
    error('ទំហំរូបភាពធំពេក! សូមជ្រើសរើសរូបភាពក្រោម 10MB');
    return;
  }

  uploadingAvatar.value = true;
  try {
    const formData = new FormData();
    formData.append('avatar', file);

    const res = await axios.post('/api/user/avatar', formData, {
      headers: { 'Content-Type': 'multipart/form-data' }
    });

    if (res.data?.success) {
      success(res.data.message || 'បានប្តូររូបភាព Profile ដោយជោគជ័យ!');
      if (res.data.avatar) {
        if (!profile.value.user) profile.value.user = {};
        profile.value.user.avatar = res.data.avatar;
        if (profile.value.student) profile.value.student.photo = res.data.avatar;
        if (profile.value.teacher) profile.value.teacher.photo = res.data.avatar;

        // Broadcast to navbar and dashboard
        window.dispatchEvent(new CustomEvent('pdt-user-avatar-updated', {
          detail: { avatar: res.data.avatar }
        }));
      }
    }
  } catch (err) {
    console.error('Avatar upload failed:', err);
    error(err.response?.data?.message || 'មិនអាចប្តូររូបភាព Profile បានទេ');
  } finally {
    uploadingAvatar.value = false;
    if (event.target) event.target.value = '';
  }
};

const onAvatarError = (e) => {
  e.target.src = 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=200&h=200&fit=crop&crop=faces';
};

const toKhmerNum = (num) => {
  if (num === null || num === undefined) return '';
  const khmerDigits = ['០', '១', '២', '៣', '៤', '៥', '៦', '៧', '៨', '៩'];
  return String(num).replace(/[0-9]/g, d => khmerDigits[d]);
};

const toKhmerDate = (dateStr) => {
  if (!dateStr) return '១២ ឧសភា ២០០៨';
  try {
    const d = new Date(dateStr);
    if (isNaN(d.getTime())) return dateStr;
    const day = toKhmerNum(String(d.getDate()).padStart(2, '0'));
    const months = ['មករា', 'កុម្ភៈ', 'មីនា', 'មេសា', 'ឧសភា', 'មិថុនា', 'កក្កដា', 'សីហា', 'កញ្ញា', 'តុលា', 'វិច្ឆិកា', 'ធ្នូ'];
    const month = months[d.getMonth()];
    const year = toKhmerNum(d.getFullYear());
    return `${day} ${month} ${year}`;
  } catch {
    return dateStr;
  }
};

const studentPlaceOfBirth = computed(() => {
  const p = profile.value?.student;
  if (!p) return 'សំរោងពូន កោះធំ កណ្ដាល';
  if (p.address && p.address !== '-') return p.address;
  const parts = [p.village, p.commune, p.district, p.province].filter(Boolean);
  if (parts.length > 0) return parts.join(' ');
  return 'សំរោងពូន កោះធំ កណ្ដាល';
});

const formatAcademicYear = (year) => {
  if (!year) return '២០២៥ ~ ២០២៦';
  return toKhmerNum(year).replace(/[-–]/g, ' ~ ');
};

const today = new Date();
const currentDay = today.getDate();
const currentMonthName = ['មករា', 'កុម្ភៈ', 'មីនា', 'មេសា', 'ឧសភា', 'មិថុនា', 'កក្កដា', 'សីហា', 'កញ្ញា', 'តុលា', 'វិច្ឆិកា', 'ធ្នូ'][today.getMonth()];
const currentYear = today.getFullYear();

const formatDate = (dateStr) => {
  if (!dateStr) return '-';
  try {
    const d = new Date(dateStr);
    if (isNaN(d.getTime())) return dateStr;
    const day = String(d.getDate()).padStart(2, '0');
    const months = ['មករា', 'កុម្ភៈ', 'មីនា', 'មេសា', 'ឧសភា', 'មិថុនា', 'កក្កដា', 'សីហា', 'កញ្ញា', 'តុលា', 'វិច្ឆិកា', 'ធ្នូ'];
    const month = months[d.getMonth()];
    const year = d.getFullYear();
    return `${day} ${month} ${year}`;
  } catch {
    return dateStr;
  }
};

const formatGender = (gender) => {
  if (!gender) return '-';
  const g = String(gender).toLowerCase();
  if (g === 'male' || g === 'm' || g === 'ប្រុស') return 'ប្រុស';
  if (g === 'female' || g === 'f' || g === 'ស្រី') return 'ស្រី';
  return gender;
};

const formatStatus = (status) => {
  if (!status) return 'សកម្ម';
  const s = String(status).toLowerCase();
  if (s === 'enrolled' || s === 'active' || s === 'កំពុងសិក្សា') return 'មានសុពលភាព';
  if (s === 'graduated') return 'បានបញ្ចប់ការសិក្សា';
  if (s === 'suspended') return 'ផ្អាកការសិក្សា';
  return status;
};

const copyText = async (text, label) => {
  if (!text) return;
  try {
    await navigator.clipboard.writeText(text);
    success(`បានចម្លង${label}៖ ${text}`);
  } catch {
    info(`អត្តលេខ៖ ${text}`);
  }
};

const isSavingCard = ref(false);

const printCard = () => {
  window.print();
};

const saveCard = async () => {
  if (isSavingCard.value) return;
  isSavingCard.value = true;
  
  try {
    if (document.fonts?.ready) {
      await document.fonts.ready;
    }

    const scale = 2;
    const width = 390;
    const height = 528;

    const canvas = document.createElement('canvas');
    canvas.width = width * scale;
    canvas.height = height * scale;
    const ctx = canvas.getContext('2d');
    ctx.scale(scale, scale);

    // 1. Crisp White Background
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, width, height);

    // 2. Outer Border (3px solid #1f4e79)
    ctx.strokeStyle = '#1f4e79';
    ctx.lineWidth = 3;
    ctx.strokeRect(1.5, 1.5, width - 3, height - 3);

    // 3. Header bottom border line (edge-to-edge)
    ctx.beginPath();
    ctx.moveTo(0, 98);
    ctx.lineTo(width, 98);
    ctx.stroke();

    // 4. Load MoEYS Logo
    const loadImg = (src) => new Promise((resolve) => {
      const img = new Image();
      img.crossOrigin = 'anonymous';
      img.onload = () => resolve(img);
      img.onerror = () => resolve(null);
      img.src = src;
    });

    const logo = await loadImg('/images/moeys-logo.png');
    if (logo) {
      // Top-left logo in header
      ctx.drawImage(logo, 16, 14, 56, 56);

      // Center background watermark in body
      ctx.save();
      ctx.globalAlpha = 0.08;
      ctx.drawImage(logo, (width - 230) / 2, 160, 230, 230);
      ctx.restore();
    }

    // 5. Top Header Text
    ctx.fillStyle = '#000000';
    ctx.textAlign = 'center';
    ctx.font = "bold 13.5px 'Moul', cursive";
    ctx.fillText('ព្រះរាជាណាចក្រកម្ពុជា', 234, 32);

    ctx.font = "bold 11px 'Moul', cursive";
    ctx.fillText('ជាតិ សាសនា ព្រះមហាក្សត្រ', 234, 52);

    // Decorative flourish & line
    ctx.strokeStyle = '#1f4e79';
    ctx.lineWidth = 1;
    ctx.beginPath();
    ctx.moveTo(170, 65);
    ctx.lineTo(202, 65);
    ctx.moveTo(266, 65);
    ctx.lineTo(298, 65);
    ctx.stroke();

    ctx.font = "10px 'Battambang', sans-serif";
    ctx.fillStyle = '#1f4e79';
    ctx.fillText('༺ ៚ ༻', 234, 68);

    ctx.font = "bold 11.5px 'Moul', cursive";
    ctx.fillText('មន្ទីរអប់រំ យុវជន និង កីឡា រាជធានីភ្នំពេញ', 195, 90);

    // 6. Title Block
    ctx.textAlign = 'center';
    ctx.font = "bold 23px 'Moul', cursive";
    ctx.strokeStyle = '#1f4e79';
    ctx.lineWidth = 1;
    ctx.strokeText('ប័ណ្ណសម្គាល់ខ្លួនសិស្ស', 195, 136);
    ctx.fillStyle = '#5b9bd5';
    ctx.fillText('ប័ណ្ណសម្គាល់ខ្លួនសិស្ស', 195, 136);

    ctx.font = "bold 13px 'Battambang', sans-serif";
    ctx.fillStyle = '#000000';
    ctx.fillText('ឆ្នាំសិក្សា ' + formatAcademicYear(profile.value?.student?.academic_year), 195, 158);

    ctx.font = "bold 13.5px 'Moul', cursive";
    ctx.fillText('ថ្នាក់ទី ' + toKhmerNum(profile.value?.student?.grade || '៧A'), 195, 178);

    // 7. Student Details
    ctx.textAlign = 'left';
    ctx.font = "bold 13.5px 'Battambang', sans-serif";
    ctx.fillStyle = '#000000';
    ctx.fillText('គោត្តនាម នាម :', 40, 205);

    ctx.font = "bold 14.5px 'Battambang', sans-serif";
    ctx.fillStyle = '#154689';
    ctx.fillText(profile.value?.student?.name_khmer || displayName.value, 170, 205);

    ctx.font = "bold 13.5px 'Battambang', sans-serif";
    ctx.fillStyle = '#000000';
    ctx.fillText('ភេទ :', 300, 205);

    ctx.font = "bold 14px 'Battambang', sans-serif";
    ctx.fillStyle = '#154689';
    ctx.fillText(formatGender(profile.value?.student?.gender), 340, 205);

    ctx.font = "bold 13.5px 'Battambang', sans-serif";
    ctx.fillStyle = '#000000';
    ctx.fillText('ថ្ងៃខែឆ្នាំកំណើត :', 40, 228);

    ctx.font = "bold 14px 'Battambang', sans-serif";
    ctx.fillStyle = '#154689';
    ctx.fillText(toKhmerDate(profile.value?.student?.date_of_birth), 210, 228);

    ctx.font = "bold 13.5px 'Battambang', sans-serif";
    ctx.fillStyle = '#000000';
    ctx.fillText('ទីកន្លែងកំណើត :', 40, 251);

    ctx.font = "bold 14px 'Battambang', sans-serif";
    ctx.fillStyle = '#154689';
    ctx.fillText(studentPlaceOfBirth.value, 210, 251);

    ctx.font = "bold 13.5px 'Battambang', sans-serif";
    ctx.fillStyle = '#000000';
    ctx.fillText('ឪពុកឈ្មោះ :', 40, 274);

    ctx.font = "bold 14px 'Battambang', sans-serif";
    ctx.fillStyle = '#154689';
    ctx.fillText(profile.value?.student?.father_name || 'គ្មានទិន្នន័យ', 170, 274);

    ctx.font = "bold 13.5px 'Battambang', sans-serif";
    ctx.fillStyle = '#000000';
    ctx.fillText('ម្ដាយឈ្មោះ :', 300, 274);

    ctx.font = "bold 14px 'Battambang', sans-serif";
    ctx.fillStyle = '#154689';
    ctx.fillText(profile.value?.student?.mother_name || 'គ្មានទិន្នន័យ', 410, 274);

    // 8. Bottom Section
    // Left: Photo Container
    ctx.strokeStyle = '#000000';
    ctx.lineWidth = 1;
    ctx.strokeRect(40, 300, 102, 130);

    ctx.fillStyle = '#000000';
    ctx.font = "bold 9.5px monospace";
    ctx.textAlign = 'center';
    ctx.fillText('ID: ' + (profile.value?.student?.student_id_card || '0011001'), 91, 315);

    ctx.fillStyle = '#f4f7fb';
    ctx.fillRect(41, 317, 100, 112);

    ctx.font = "bold 11px sans-serif";
    ctx.fillStyle = '#9ca3af';
    ctx.fillText('3 x 4', 91, 375);

    // Right: Affiliation, Dates, Director, Stamp & Signature
    ctx.textAlign = 'center';
    ctx.font = "bold 12.5px 'Battambang', sans-serif";
    ctx.fillStyle = '#000000';
    ctx.fillText('ជាសិស្ស', 260, 320);

    ctx.font = "bold 12.5px 'Moul', cursive";
    ctx.fillStyle = '#008000';
    ctx.fillText('សាលារៀន ជំនាន់ថ្មី PDT', 360, 320);

    ctx.font = "9.5px 'Battambang', sans-serif";
    ctx.fillStyle = '#1a1a1a';
    ctx.fillText('ថ្ងៃសុក្រ ១០រោច ខែចេត្រ ឆ្នាំរោង ឆស័ក ព.ស.២៥៦៨', 300, 342);

    ctx.font = "bold 10.5px 'Battambang', sans-serif";
    ctx.fillText('រាជធានីភ្នំពេញ ថ្ងៃទី ' + toKhmerNum(currentDay) + ' ខែ ' + currentMonthName + ' ឆ្នាំ ' + toKhmerNum(currentYear), 300, 358);

    ctx.font = "bold 12.5px 'Moul', cursive";
    ctx.fillStyle = '#1a1a1a';
    ctx.fillText('នាយកសាលា', 300, 378);

    // Stamp & Signature - simplified for canvas
    ctx.strokeStyle = '#dc2626';
    ctx.lineWidth = 1.8;
    ctx.beginPath();
    ctx.arc(300, 415, 28, 0, 2 * Math.PI);
    ctx.stroke();

    ctx.strokeStyle = '#dc2626';
    ctx.lineWidth = 1;
    ctx.beginPath();
    ctx.arc(300, 415, 24, 0, 2 * Math.PI);
    ctx.stroke();

    ctx.fillStyle = '#dc2626';
    ctx.font = "bold 5.8px 'Battambang', sans-serif";
    ctx.textAlign = 'center';
    ctx.fillText('★ សាលារៀន ជំនាន់ថ្មី PDT ★', 300, 405);
    ctx.fillText('★ ក្រសួងអប់រំ យុវជន និងកីឡា ★', 300, 425);

    // Signature stroke
    ctx.strokeStyle = '#002b80';
    ctx.lineWidth = 2.2;
    ctx.lineCap = 'round';
    ctx.lineJoin = 'round';
    ctx.beginPath();
    ctx.moveTo(275, 435);
    ctx.bezierCurveTo(280, 410, 295, 440, 305, 420);
    ctx.bezierCurveTo(315, 410, 325, 435, 335, 425);
    ctx.stroke();

    // Director's Name
    ctx.font = "bold 12.5px 'Moul', cursive";
    ctx.fillStyle = '#d92626';
    ctx.fillText('សុខ ប៊ុនហុង', 300, 460);

    // Convert to blob and download
    canvas.toBlob((blob) => {
      if (blob) {
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `ID_Card_${profile.value?.student?.student_id_card || 'Student'}_${new Date().toISOString().split('T')[0]}.png`;
        a.click();
        URL.revokeObjectURL(url);
        success('បានទាញយករូបភាព ID Card ដោយជោគជ័យ!');
      }
    }, 'image/png');

  } catch (err) {
    console.error('Save card error:', err);
    error('មិនអាចរក្សាទុកប័ណ្ណបានទេ');
  } finally {
    isSavingCard.value = false;
  }
};

// Fetch profile data
const fetchProfile = async () => {
  loading.value = true;
  errorMsg.value = '';
  try {
    const res = await axios.get('/api/user/profile');
    if (res.data) {
      profile.value = res.data;
    } else {
      throw new Error('Failed to load profile');
    }
  } catch (err) {
    console.error('Failed to load profile:', err);
    errorMsg.value = err.response?.data?.message || 'មិនអាចទាញយកព័ត៌មានបានទេ';
  } finally {
    loading.value = false;
  }
};

onMounted(() => {
  fetchProfile();
});
</script>