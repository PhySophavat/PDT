<template>
  <div class="space-y-4 sm:space-y-6 font-khmer max-w-full min-w-0 pb-24">
    <!-- Header with Action Bar: Primary + Secondary hierarchy -->
    <PageHeader 
      :title="t('students.title')" 
      :breadcrumb="t('nav.hostel')" 
      :actionLabel="t('students.addStudent')"
      :stackOnMobile="true"
      @action="openCreateModal"
    >
      <template #extraActions>
        <div class="flex items-center gap-2 shrink-0 flex-wrap">
          <!-- Secondary: Refresh -->
          <button 
            @click="fetchStudents(true)" 
            type="button"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm hover:bg-slate-50/80 dark:hover:bg-white/[0.06] text-slate-700 dark:text-slate-300 text-xs font-semibold rounded-full border border-slate-200/90 dark:border-white/[0.08] shadow-xs transition-all active:scale-95 cursor-pointer shrink-0"
            title="ផ្ទុកទិន្នន័យឡើងវិញ"
          >
            <i class="fa-solid fa-arrows-rotate text-xs text-blue-600 dark:text-blue-400" :class="{ 'fa-spin': isFetchingStudents }"></i>
            <span class="hidden sm:inline">ផ្ទុកឡើងវិញ</span>
          </button>

          <!-- Secondary: Bulk Import -->
          <button 
            @click="openBulkScanModal" 
            type="button"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm hover:bg-slate-50/80 dark:hover:bg-white/[0.06] text-slate-700 dark:text-slate-300 text-xs font-semibold rounded-full border border-slate-200/90 dark:border-white/[0.08] shadow-xs transition-all active:scale-95 cursor-pointer shrink-0"
          >
            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <span class="hidden sm:inline">បញ្ចូលជាក្រុម</span>
          </button>

          <!-- Secondary: QR / Link -->
          <button 
            @click="openQrModal" 
            type="button"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm hover:bg-slate-50/80 dark:hover:bg-white/[0.06] text-slate-700 dark:text-slate-300 text-xs font-semibold rounded-full border border-slate-200/90 dark:border-white/[0.08] shadow-xs transition-all active:scale-95 cursor-pointer shrink-0"
          >
            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
            </svg>
            <span class="hidden sm:inline">Link / QR</span>
          </button>
        </div>
      </template>
    </PageHeader>

    <!-- Sub Tabs including Pending Status with Badge -->
    <TabNav 
      v-model="activeTab" 
      :tabs="[
        { id: 'all', label: t('common.all') },
        { id: 'pending', label: 'រង់ចាំអនុម័ត', badge: pendingCount, badgeColor: 'bg-amber-100 text-amber-800' },
        { id: 'active', label: t('students.enrolled') },
        { id: 'graduated', label: t('students.graduated') },
        { id: 'transferred', label: t('students.transferred') },
        { id: 'rejected', label: 'បានបដិសេធ' }
      ]"
    />

    <!-- 4 Statistics Summary Cards with Semantic Icons -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
      <StatCard :title="t('students.totalStudents')" :value="students.length" icon="graduation" iconColor="text-blue-600 dark:text-blue-400" bgColor="bg-blue-50/80 dark:bg-blue-900/30" borderColor="border-blue-200/80 dark:border-blue-900/50" />
      <StatCard :title="t('students.activeStudents')" :value="activeCount" icon="check" iconColor="text-emerald-600 dark:text-emerald-400" bgColor="bg-emerald-50/80 dark:bg-emerald-900/30" borderColor="border-emerald-200/80 dark:border-emerald-900/50" />
      <StatCard title="រង់ចាំអនុម័ត" :value="pendingCount" icon="clock" iconColor="text-amber-600 dark:text-amber-400" bgColor="bg-amber-50/80 dark:bg-amber-900/30" borderColor="border-amber-200/80 dark:border-amber-900/50" />
      <StatCard :title="t('students.graduated')" :value="graduatedCount" icon="book" iconColor="text-indigo-600 dark:text-indigo-400" bgColor="bg-indigo-50/80 dark:bg-indigo-900/30" borderColor="border-indigo-200/80 dark:border-indigo-900/50" />
    </div>

    <!-- Unified Search & Filter Bar (iOS-style) -->
    <FilterBar>
      <template #left>
        <div class="relative w-full sm:w-96">
          <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 dark:text-zinc-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
          <input 
            v-model="searchQuery"
            type="text" 
            :placeholder="t('common.searchPlaceholder')" 
            class="w-full pl-10 pr-4 py-2.5 bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/90 dark:border-white/[0.08] rounded-2xl text-xs font-khmer text-slate-700 dark:text-slate-300 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-[#0071E3]/20 dark:focus:ring-[#0A84FF]/20 transition-shadow hover:border-slate-300/90 dark:hover:border-white/[0.12]"
          />
        </div>
      </template>

      <template #right>
        <div class="flex items-center gap-2 flex-wrap sm:flex-nowrap">
          <!-- Gender Filter: Apple-style segmented pills -->
          <div class="inline-flex items-center gap-1 bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/90 dark:border-white/[0.08] rounded-2xl p-0.5">
            <label class="flex items-center gap-1.5 cursor-pointer px-3 py-1.5 rounded-xl text-xs font-medium transition-colors" :class="genderFilter === 'all' ? 'bg-[#0071E3] dark:bg-[#0A84FF] text-white shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'">
              <input type="radio" v-model="genderFilter" value="all" class="sr-only">
              <span>{{ t('common.all') }}</span>
            </label>
            <label class="flex items-center gap-1.5 cursor-pointer px-3 py-1.5 rounded-xl text-xs font-medium transition-colors" :class="genderFilter === 'male' ? 'bg-[#0071E3] dark:bg-[#0A84FF] text-white shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'">
              <input type="radio" v-model="genderFilter" value="male" class="sr-only">
              <span>{{ t('students.male') }}</span>
            </label>
            <label class="flex items-center gap-1.5 cursor-pointer px-3 py-1.5 rounded-xl text-xs font-medium transition-colors" :class="genderFilter === 'female' ? 'bg-[#0071E3] dark:bg-[#0A84FF] text-white shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'">
              <input type="radio" v-model="genderFilter" value="female" class="sr-only">
              <span>{{ t('students.female') }}</span>
            </label>
          </div>

          <!-- Class Filter: Select with Apple styling -->
          <select 
            v-model="gradeFilter" 
            class="px-3.5 py-2.5 bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/90 dark:border-white/[0.08] text-slate-700 dark:text-slate-300 rounded-2xl text-xs font-medium focus:outline-none focus:ring-2 focus:ring-[#0071E3]/20 dark:focus:ring-[#0A84FF]/20 shadow-2xs font-khmer flex-1 sm:flex-none appearance-none cursor-pointer"
          >
            <option value="">{{ t('common.all') }} {{ t('classes.className') }}</option>
            <option v-for="cl in availableClasses" :key="cl" :value="cl">
              ថ្នាក់ {{ cl }}
            </option>
          </select>
        </div>
      </template>
    </FilterBar>

    <!-- Data Table: Apple-style with hairline dividers, sticky header, horizontal scroll -->
    <DataTable :loading="isLoading" :empty="filteredStudents.length === 0" :colSpan="9" loadingText="កំពុងទាញយកទិន្នន័យសិស្សពី Server...">
      <template #header>
        <tr class="bg-slate-50/90 dark:bg-[#1C1C1E]/95 backdrop-blur-md sticky top-0 z-10 border-b border-slate-200/80 dark:border-white/[0.08]">
          <th class="py-3 px-3 text-center w-10">
            <input 
              type="checkbox" 
              :checked="isAllSelected" 
              @change="toggleSelectAll"
              class="w-4 h-4 rounded border-slate-300 dark:border-white/[0.12] text-[#0071E3] dark:text-[#0A84FF] focus:ring-[#0071E3]/20 dark:focus:ring-[#0A84FF]/20 cursor-pointer"
              title="ជ្រើសរើសទាំងអស់"
            >
          </th>
          <th class="py-3 px-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 whitespace-nowrap">{{ t('students.studentId') }}</th>
          <th class="py-3 px-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ t('students.studentName') }}</th>
          <th class="py-3 px-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 whitespace-nowrap">{{ t('students.gender') }}</th>
          <th class="py-3 px-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 whitespace-nowrap">{{ t('students.class') }}</th>
          <th class="py-3 px-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 whitespace-nowrap">{{ t('students.phone') }}</th>
          <th class="py-3 px-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">អ៊ីមែល (Email)</th>
          <th class="py-3 px-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 text-center whitespace-nowrap">{{ t('common.status') }}</th>
          <th class="py-3 px-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 text-right whitespace-nowrap">{{ t('common.actions') }}</th>
        </tr>
      </template>

      <template #body>
        <!-- Loading Spinner State while fetching -->
        <tr v-if="isLoading && filteredStudents.length === 0">
          <td colspan="9" class="py-14 text-center text-slate-500 dark:text-zinc-400 font-khmer">
            <div class="flex flex-col items-center justify-center gap-2.5">
              <div class="w-7 h-7 rounded-full border-3 border-blue-600 border-t-transparent animate-spin"></div>
              <span class="text-xs font-semibold text-slate-600 dark:text-zinc-400">កំពុងទាញយកទិន្នន័យសិស្សពី Server...</span>
            </div>
          </td>
        </tr>
        <!-- Real Empty State only when NOT loading -->
        <tr v-else-if="filteredStudents.length === 0">
          <td colspan="9" class="py-12 text-center text-slate-400 dark:text-zinc-500 font-khmer">
            <div class="flex flex-col items-center justify-center gap-2">
              <i class="fa-solid fa-user-graduate text-3xl text-slate-300"></i>
              <span>{{ t('common.noData') }}</span>
            </div>
          </td>
        </tr>
        <tr 
          v-for="st in filteredStudents" 
          :key="st.id" 
          class="divide-y divide-slate-100/80 dark:divide-white/[0.06] hover:bg-slate-50/50 dark:hover:bg-white/[0.02] transition-colors"
          :class="selectedStudentIds.includes(st.id) ? 'bg-blue-50/30 dark:bg-blue-900/10' : ''"
        >
          <td class="py-3 px-3 text-center">
            <input 
              type="checkbox" 
              :value="st.id" 
              v-model="selectedStudentIds"
              class="w-4 h-4 rounded border-slate-300 dark:border-white/[0.12] text-[#0071E3] dark:text-[#0A84FF] focus:ring-[#0071E3]/20 dark:focus:ring-[#0A84FF]/20 cursor-pointer"
            >
          </td>
          <td class="py-3 px-4 font-mono text-xs text-slate-500 dark:text-slate-400 tabular-nums whitespace-nowrap">
            {{ st.student_id_card }}
          </td>
          <td class="py-3 px-4">
            <div class="flex items-center gap-3 min-w-[200px]">
              <!-- Monogram Avatar -->
              <div v-if="st.photo" class="h-9 w-9 rounded-full overflow-hidden bg-slate-100 dark:bg-slate-800 border border-slate-200/80 dark:border-white/[0.08] flex-shrink-0">
                <img :src="st.photo" alt="" class="w-full h-full object-cover">
              </div>
              <div v-else class="h-9 w-9 rounded-full bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center text-xs sm:text-sm font-semibold flex-shrink-0 border border-blue-200/80 dark:border-blue-900/50">
                {{ st.name ? st.name.charAt(0) : 'S' }}
              </div>
              <div class="min-w-0">
                <div class="text-sm font-medium text-slate-900 dark:text-white leading-tight truncate">{{ st.name }}</div>
                <div v-if="st.name_latin" class="text-[11px] uppercase tracking-wider text-slate-400 dark:text-slate-500 mt-0.5 truncate">{{ st.name_latin }}</div>
              </div>
            </div>
          </td>
          <td class="py-3 px-4 whitespace-nowrap">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium" :class="st.gender === 'male' || st.gender === 'ប្រុស' ? 'bg-sky-50 dark:bg-sky-900/30 text-sky-700 dark:text-sky-300 border border-sky-200/80 dark:border-sky-900/50' : 'bg-pink-50 dark:bg-pink-900/30 text-pink-700 dark:text-pink-300 border border-pink-200/80 dark:border-pink-900/50'">
              {{ st.gender === 'male' || st.gender === 'ប្រុស' ? t('students.male') : t('students.female') }}
            </span>
          </td>
          <td class="py-3 px-4 whitespace-nowrap">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-100/80 dark:bg-white/[0.06] text-slate-700 dark:text-slate-300 border border-slate-200/80 dark:border-white/[0.08]">
              {{ st.grade || 'មិនទាន់ចាត់តាំង' }}
            </span>
          </td>
          <td class="py-3 px-4 font-mono text-xs text-slate-600 dark:text-slate-400 tabular-nums whitespace-nowrap">
            {{ st.phone || '—' }}
          </td>
          <td class="py-3 px-4">
            <span v-if="st.email" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 font-medium inline-flex items-center gap-1.5 transition text-xs">
              <i class="fa-regular fa-envelope text-slate-400 dark:text-slate-500 text-[11px]"></i>
              <a :href="'mailto:' + st.email" class="hover:underline">{{ st.email }}</a>
            </span>
            <span v-else class="text-slate-300 dark:text-slate-600 text-xs">—</span>
          </td>
          <td class="py-3 px-4 text-center whitespace-nowrap">
            <!-- Pending Status Badge -->
            <span 
              v-if="st.status === 'pending'"
              class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium bg-amber-50/80 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 border border-amber-200/80 dark:border-amber-900/50"
            >
              <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
              រង់ចាំអនុម័ត
            </span>
            <!-- Active / Enrolled Status Badge -->
            <span 
              v-else-if="st.status === 'active' || st.status === 'enrolled'"
              class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium bg-emerald-50/80 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 border border-emerald-200/80 dark:border-emerald-900/50"
            >
              <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
              {{ t('students.enrolled') }}
            </span>
            <!-- Rejected Status Badge -->
            <span 
              v-else-if="st.status === 'rejected'"
              class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium bg-rose-50/80 dark:bg-rose-900/30 text-rose-700 dark:text-rose-300 border border-rose-200/80 dark:border-rose-900/50"
            >
              <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
              បានបដិសេធ
            </span>
            <!-- Graduated Status Badge -->
            <span 
              v-else-if="st.status === 'graduated'"
              class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium bg-indigo-50/80 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 border border-indigo-200/80 dark:border-indigo-900/50"
            >
              <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
              {{ t('students.graduated') }}
            </span>
            <!-- Transferred Status Badge -->
            <span 
              v-else-if="st.status === 'transferred'"
              class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium bg-slate-100/80 dark:bg-white/[0.06] text-slate-700 dark:text-slate-300 border border-slate-200/80 dark:border-white/[0.08]"
            >
              <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
              {{ t('students.transferred') }}
            </span>
            <!-- Other Status Badges -->
            <span 
              v-else
              class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium bg-slate-100/80 dark:bg-white/[0.06] text-slate-700 dark:text-slate-300 border border-slate-200/80 dark:border-white/[0.08]"
            >
              <span class="w-1.5 h-1.5 rounded-full bg-slate-400 dark:bg-slate-500"></span>
              {{ st.status }}
            </span>
          </td>
          <td class="py-3 px-4 text-right whitespace-nowrap">
            <div class="inline-flex items-center justify-end gap-1.5">
              <!-- Action buttons for Pending Students -->
              <template v-if="st.status === 'pending'">
                <button 
                  @click="openApproveModal(st)"
                  class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 text-xs font-medium transition-colors shadow-sm shadow-emerald-600/20"
                >
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                  </svg>
                  <span>អនុម័ត</span>
                </button>
                <button 
                  @click="rejectStudent(st)"
                  class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 dark:text-slate-500 hover:bg-rose-50 dark:hover:bg-rose-900/30 hover:text-rose-600 dark:hover:text-rose-400 transition-colors cursor-pointer"
                  title="បដិសេធ"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                  </svg>
                </button>
              </template>
              <!-- Action button for Rejected Students: Restore -->
              <template v-else-if="st.status === 'rejected'">
                <button 
                  @click="restoreStudent(st)"
                  class="inline-flex items-center gap-1 rounded-lg bg-amber-50 dark:bg-amber-900/30 hover:bg-amber-100 dark:hover:bg-amber-900/50 text-amber-700 dark:text-amber-300 border border-amber-300 dark:border-amber-900/50 px-3 py-1.5 text-xs font-bold transition shadow-2xs cursor-pointer"
                  title="ស្ដារមកវិញ"
                >
                  <span>⟲ យកមកវិញ</span>
                </button>
                <button @click="confirmDeleteStudent(st)" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 dark:text-slate-500 hover:bg-rose-50 dark:hover:bg-rose-900/30 hover:text-rose-600 dark:hover:text-rose-400 transition-colors cursor-pointer" title="លុបជាអចិន្ត្រៃយ៍">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                </button>
              </template>
              <!-- Normal Active Students Action buttons (icon-only with tooltips) -->
              <template v-else>
                <button @click="openProfileModal(st)" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-400 dark:text-slate-500 hover:bg-slate-100/80 dark:hover:bg-white/[0.06] hover:text-slate-700 dark:hover:text-slate-300 transition-colors cursor-pointer" title="ប្រវត្តិរូប">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                  </svg>
                </button>
                <button @click="openEditModal(st)" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-400 dark:text-slate-500 hover:bg-slate-100/80 dark:hover:bg-white/[0.06] hover:text-slate-700 dark:hover:text-slate-300 transition-colors cursor-pointer" title="កែប្រែ">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                  </svg>
                </button>
                <button @click="confirmDeleteStudent(st)" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-400 dark:text-slate-500 hover:bg-rose-50 dark:hover:bg-rose-900/30 hover:text-rose-600 dark:hover:text-rose-400 transition-colors cursor-pointer" title="លុប">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                </button>
              </template>
            </div>
          </td>
        </tr>
      </template>
    </DataTable>

    <!-- Modal 1: Shareable Link & QR Code Modal -->
    <div 
      v-if="showQrModal" 
      class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs font-khmer transition-opacity"
      @click.self="showQrModal = false"
    >
      <div class="bg-white dark:bg-[#1C1C1E] w-full max-w-lg rounded-3xl shadow-2xl border border-slate-200/60 dark:border-white/[0.08] overflow-hidden transform transition-all">
        
        <!-- Modal Header -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-6 text-white flex items-center justify-between">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-white/10 flex items-center justify-center text-xl">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1z"/>
              </svg>
            </div>
            <div>
              <h3 class="font-bold text-base">Link / QR Code ចុះឈ្មោះសិស្សថ្មី</h3>
              <p class="text-xs text-blue-100">សម្រាប់ចែករំលែកទៅកាន់មាតាបិតា និងសិស្ស</p>
            </div>
          </div>
          <button 
            @click="showQrModal = false" 
            class="w-8 h-8 rounded-full bg-white/10 hover:bg-white dark:hover:bg-white/[0.08]/20 flex items-center justify-center text-white transition"
          >
            ✕
          </button>
        </div>

        <!-- Modal Body -->
        <div class="p-6 text-center space-y-6">
          
          <!-- QR Code Display Box -->
          <div class="p-6 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200/80 dark:border-white/[0.08] rounded-2xl inline-block mx-auto shadow-inner text-center">
            <div class="text-xs font-bold text-slate-800 dark:text-slate-200 mb-2 uppercase tracking-wide">
              ស្កេនដើម្បីចុះឈ្មោះ
            </div>
            <div class="w-48 h-48 mx-auto bg-white dark:bg-[#1C1C1E] p-2 rounded-xl border border-slate-200 dark:border-white/[0.08] shadow-xs flex items-center justify-center">
              <img v-if="qrDataUrl" :src="qrDataUrl" alt="QR Code Registration" class="w-full h-full object-contain" />
              <div v-else class="text-slate-400 dark:text-slate-500 text-xs">កំពុងបង្កើត QR Code...</div>
            </div>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-2">ប្រើទូរស័ព្ទដៃដើម្បីស្កេនបំពេញទម្រង់ចុះឈ្មោះ</p>
          </div>

          <!-- Shareable URL Input with Copy Button -->
          <div class="text-left space-y-1.5">
            <label class="text-xs font-semibold text-slate-700 dark:text-slate-300">តំណភ្ជាប់ទម្រង់ចុះឈ្មោះ</label>
            <div class="flex items-center gap-2">
              <input 
                type="text" 
                readonly 
                :value="publicRegistrationUrl" 
                class="flex-1 px-3.5 py-2.5 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl text-xs font-mono text-blue-700 dark:text-blue-400 select-all focus:outline-none"
              />
              <button 
                @click="copyLink"
                type="button"
                :class="[
                  'px-4 py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5',
                  isCopied 
                    ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' 
                    : 'bg-blue-600 hover:bg-blue-700 text-white shadow-md shadow-blue-600/20'
                ]"
              >
                <svg v-if="!isCopied" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10a2 2 0 00-2 2v3a2 2 0 002 2h8a2 2 0 002-2v-3a2 2 0 00-2-2z"/>
                </svg>
                <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
                <span>{{ isCopied ? 'បានចម្លង!' : 'ចម្លង Link' }}</span>
              </button>
            </div>
            <p class="text-[11px] text-slate-400 dark:text-slate-500">អ្នកអាចផ្ញើតំណភ្ជាប់នេះតាមរយៈ Telegram, Messenger ឬ Facebook។</p>
          </div>

          <!-- Action Buttons -->
          <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-200/60 dark:border-white/[0.08]">
            <button 
              @click="printQrSheet" 
              type="button"
                :class="[
                  'px-4 py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5',
                  isCopied 
                    ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' 
                    : 'bg-blue-600 hover:bg-blue-700 text-white shadow-md shadow-blue-600/20'
                ]"
              >
                <svg v-if="!isCopied" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10a2 2 0 00-2 2v3a2 2 0 002 2h8a2 2 0 002-2v-3a2 2 0 00-2-2z"/>
                </svg>
                <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
                <span>{{ isCopied ? 'បានចម្លង!' : 'ចម្លង Link' }}</span>
              </button>
            </div>
            <p class="text-[11px] text-slate-400 dark:text-zinc-500">អ្នកអាចផ្ញើតំណភ្ជាប់នេះតាមរយៈ Telegram, Messenger ឬ Facebook។</p>
          </div>

          <!-- Action Buttons -->
          <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-200/60 dark:border-white/[0.08]">
            <button 
              @click="printQrSheet" 
              type="button"
              class="px-5 py-2.5 bg-slate-100/80 dark:bg-white/[0.06] hover:bg-slate-200/80 dark:hover:bg-white/[0.12] text-slate-700 dark:text-slate-300 text-xs font-semibold rounded-xl transition flex items-center gap-2"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
              </svg>
              <span>បោះពុម្ព QR (Print QR)</span>
            </button>
            <button 
              @click="showQrModal = false" 
              type="button"
              class="px-5 py-2.5 bg-slate-800 hover:bg-slate-900 dark:hover:bg-white/[0.04] text-white text-xs font-semibold rounded-xl transition"
            >
              បិទផ្ទាំង
            </button>
          </div>

        </div>

      </div>
    </div>

    <!-- Modal 2: Admin Quick Create Student Modal -->
    <div 
      v-if="showCreateModal" 
      class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs font-khmer transition-opacity"
      @click.self="showCreateModal = false"
    >
      <div class="bg-white dark:bg-[#1C1C1E] w-full max-w-xl rounded-3xl shadow-2xl border border-slate-200/60 dark:border-white/[0.08] overflow-hidden transform transition-all">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-5 text-white flex items-center justify-between">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-white/10 flex items-center justify-center text-xl">
              <i class="fa-solid fa-user-plus"></i>
            </div>
            <div>
              <h3 class="font-bold text-base">បន្ថែមសិស្សថ្មី</h3>
              <p class="text-xs text-blue-100">បញ្ចូលព័ត៌មានផ្ទាល់ និងបង្កើតគណនីស្វ័យប្រវត្តិ</p>
            </div>
          </div>
          <button @click="showCreateModal = false" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white dark:hover:bg-white/[0.08]/20 flex items-center justify-center text-white transition">✕</button>
        </div>

        <form @submit.prevent="submitCreateStudent" class="p-6 space-y-4 text-xs text-slate-700 dark:text-slate-300">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block font-semibold mb-1">ឈ្មោះពេញជាភាសាខ្មែរ <span class="text-red-500">*</span></label>
              <input type="text" v-model="createForm.name_khmer" required placeholder="ឧ. សុខ សុភក្ត្រ" class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
            </div>
            <div>
              <label class="block font-semibold mb-1">ឈ្មោះជាអក្សរឡាតាំង</label>
              <input type="text" v-model="createForm.name_latin" placeholder="e.g. SOK SOPHAK" class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl uppercase focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
            </div>
            <div>
              <label class="block font-semibold mb-1">ភេទ <span class="text-red-500">*</span></label>
              <select v-model="createForm.gender" required class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
                <option value="male">ប្រុស</option>
                <option value="female">ស្រី</option>
              </select>
            </div>
            <div>
              <label class="block font-semibold mb-1">ថ្នាក់រៀន <span class="text-red-500">*</span></label>
              <select v-model="createForm.grade" required class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-blue-500/20 font-bold text-slate-800 dark:text-white text-slate-700 dark:text-slate-300">
                <option v-for="cl in availableClasses" :key="cl" :value="cl">{{ cl }}</option>
              </select>
            </div>
            <div>
              <label class="block font-semibold mb-1">ថ្ងៃខែឆ្នាំកំណើត <span class="text-xs text-slate-400 dark:text-zinc-500 font-normal">(យ៉ាងតិច ១០ ឆ្នាំ)</span></label>
              <input type="date" v-model="createForm.date_of_birth" :max="maxStudentDob" class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
            </div>
            <div>
              <label class="block font-semibold mb-1">លេខទូរស័ព្ទសិស្ស</label>
              <input type="tel" v-model="createForm.phone" placeholder="012 111 222" class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
            </div>
            <div>
              <label class="block font-semibold mb-1">អ៊ីមែលសិស្ស (Email)</label>
              <input type="email" v-model="createForm.email" placeholder="student@example.com" class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
            </div>
            <div>
              <label class="block font-semibold mb-1">ឈ្មោះឪពុក</label>
              <input type="text" v-model="createForm.father_name" placeholder="ឧ. សុខ វិបុល" class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
            </div>
            <div>
              <label class="block font-semibold mb-1">ឈ្មោះម្តាយ</label>
              <input type="text" v-model="createForm.mother_name" placeholder="ឧ. គឹម សុផល" class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
            </div>
            <div class="sm:col-span-2">
              <label class="block font-semibold mb-1">លេខទូរស័ព្ទអាណាព្យាបាល (ឪពុក ឬម្តាយ)</label>
              <input type="tel" v-model="createForm.parent_phone" placeholder="012 345 678" class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
            </div>
            <div class="sm:col-span-2">
              <label class="block font-semibold mb-1">អាសយដ្ឋានបច្ចុប្បន្ន</label>
              <input type="text" v-model="createForm.address" placeholder="ភូមិ/ឃុំ/ស្រុក/ខេត្ត..." class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
            </div>
          </div>

          <div class="p-5 bg-slate-50/80 dark:bg-white/[0.03] border-t border-slate-200/60 dark:border-white/[0.08] -mx-6 -mb-6 mt-4 flex items-center justify-end gap-3">
            <button @click="showCreateModal = false" type="button" class="px-5 py-2.5 bg-white/80 dark:bg-[#1C1C1E]/80 border border-slate-300 dark:border-white/[0.12] hover:bg-slate-100/80 dark:hover:bg-white/[0.12] text-slate-700 dark:text-slate-300 rounded-xl font-semibold transition">បោះបង់</button>
            <button :disabled="isSubmittingCreate" type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 dark:hover:bg-[#0A84FF] text-white rounded-xl font-bold shadow-md shadow-blue-600/30 transition flex items-center gap-2 disabled:opacity-50">
              <i v-if="!isSubmittingCreate" class="fa-solid fa-check"></i>
              <span>{{ isSubmittingCreate ? 'កំពុងបន្ថែម...' : 'បន្ថែមសិស្ស' }}</span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal 3: Approve & Enroll Student Modal -->
    <div 
      v-if="showApproveModal && selectedStudent" 
      class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs font-khmer transition-opacity"
      @click.self="showApproveModal = false"
    >
      <div class="bg-white dark:bg-[#1C1C1E] w-full max-w-xl rounded-3xl shadow-2xl border border-slate-200/60 dark:border-white/[0.08] overflow-hidden transform transition-all">
        <!-- Approve Header -->
        <div class="bg-emerald-600 p-5 text-white flex items-center justify-between">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-white/10 flex items-center justify-center text-xl">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
            <div>
              <h3 class="font-bold text-base">ត្រួតពិនិត្យ និងអនុម័តសិស្ស</h3>
              <p class="text-xs text-emerald-100">ពិនិត្យព័ត៌មាន ចាត់ថ្នាក់ និងផ្ដល់អត្តលេខផ្លូវការ</p>
            </div>
          </div>
          <button @click="showApproveModal = false" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white dark:hover:bg-white/[0.08]/20 flex items-center justify-center text-white transition">✕</button>
        </div>

        <!-- Approve Body -->
        <div class="p-6 space-y-4 text-xs text-slate-700 dark:text-slate-300">
          <div class="p-4 bg-slate-50/80 dark:bg-white/[0.03] border border-slate-200/80 dark:border-white/[0.08] rounded-2xl flex items-center gap-4">
            <div class="w-14 h-14 rounded-xl bg-white dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] flex items-center justify-center text-slate-400 dark:text-slate-500 overflow-hidden shadow-xs flex-shrink-0">
              <img v-if="selectedStudent.photo" :src="selectedStudent.photo" class="w-full h-full object-cover">
              <i v-else class="fa-solid fa-graduation-cap text-2xl text-slate-400 dark:text-slate-500"></i>
            </div>
            <div class="flex-1">
              <h4 class="font-bold text-sm text-slate-900 dark:text-white">{{ selectedStudent.name }}</h4>
              <p v-if="selectedStudent.name_latin" class="text-[11px] text-slate-500 dark:text-slate-400 font-mono">{{ selectedStudent.name_latin }}</p>
              <div class="flex flex-wrap items-center gap-3 text-slate-500 dark:text-slate-400 mt-1">
                <span>ភេទ: {{ selectedStudent.gender === 'male' ? 'ប្រុស' : 'ស្រី' }}</span>
                <span>ទូរស័ព្ទ: {{ selectedStudent.phone || '-' }}</span>
                <span v-if="selectedStudent.email" class="text-blue-600 dark:text-blue-400 font-medium">✉ {{ selectedStudent.email }}</span>
              </div>
            </div>
          </div>

          <!-- Email Dispatch Status Banner -->
          <div v-if="selectedStudent.email" class="p-3.5 bg-blue-50/90 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-900/50 rounded-2xl text-xs text-blue-900 dark:text-blue-100 flex items-start gap-3">
            <div class="w-8 h-8 rounded-xl bg-blue-100 dark:bg-blue-900/50 flex items-center justify-center text-blue-600 dark:text-blue-400 text-sm flex-shrink-0 font-bold">
              ✉
            </div>
            <div class="flex-1">
              <div class="font-bold flex items-center gap-1.5 text-blue-950 dark:text-blue-50">
                <span>ផ្ញើអ៊ីមែលស្វ័យប្រវត្តិ (Auto-Send Credentials)</span>
                <span class="px-2 py-0.5 rounded-full bg-blue-200/80 dark:bg-blue-900/50 text-[10px] text-blue-800 dark:text-blue-300 font-semibold">1-Click Login</span>
              </div>
              <p class="text-[11px] text-blue-700 dark:text-blue-300 mt-0.5 leading-relaxed">
                ប្រព័ន្ធនឹងផ្ញើ Student ID, ពាក្យសម្ងាត់បណ្តោះអាសន្ន និងតំណភ្ជាប់ចូលប្រព័ន្ធស្វ័យប្រវត្តិទៅកាន់ <strong>{{ selectedStudent.email }}</strong> ភ្លាមៗ។
              </p>
            </div>
          </div>
          <div v-else class="p-3.5 bg-amber-50 dark:bg-amber-900/30 border border-amber-200 dark:border-amber-900/50 rounded-2xl text-xs text-amber-900 dark:text-amber-100 flex items-start gap-3">
            <div class="w-8 h-8 rounded-xl bg-amber-100 dark:bg-amber-900/50 flex items-center justify-center text-amber-600 dark:text-amber-400 text-sm flex-shrink-0 font-bold">
              ⚠️
            </div>
            <div class="flex-1">
              <div class="font-bold text-amber-950 dark:text-amber-50">សិស្សមិនមានអ៊ីមែល (No Email)</div>
              <p class="text-[11px] text-amber-800 dark:text-amber-300 mt-0.5 leading-relaxed">
                គណនីនឹងត្រូវបានបង្កើត ប៉ុន្តែមិនអាចផ្ញើអ៊ីមែលបានទេ។ សូមកត់ត្រាពាក្យសម្ងាត់បណ្តោះអាសន្នដើម្បីប្រគល់ជូនសិស្សដោយផ្ទាល់។
              </p>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-3 pt-1">
            <div>
              <label class="block font-semibold mb-1 text-slate-800 dark:text-zinc-100">អត្តលេខសិស្សផ្លូវការ <span class="text-red-500">*</span></label>
              <input type="text" v-model="approveForm.student_id_card" class="w-full px-3.5 py-2.5 bg-emerald-50/50 border border-emerald-300 rounded-xl font-mono font-bold text-emerald-800 focus:ring-2 focus:ring-emerald-400 focus:outline-none">
            </div>
            <div>
              <label class="block font-semibold mb-1 text-slate-800 dark:text-zinc-100">ថ្នាក់រៀនដែលត្រូវចាត់តាំង <span class="text-red-500">*</span></label>
              <select v-model="approveForm.grade" class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-white/[0.03] border border-slate-200 rounded-xl font-bold focus:ring-2 focus:ring-blue-400 focus:outline-none">
                <option v-for="cl in availableClasses" :key="cl" :value="cl">{{ cl }}</option>
              </select>
            </div>
          </div>

          <!-- Password format hint -->
          <div class="px-3 py-2 bg-slate-50 dark:bg-white/[0.03] border border-slate-200/80 rounded-xl flex items-center justify-between text-[11px] text-slate-600 dark:text-zinc-400">
            <span>🔑 ពាក្យសម្ងាត់បណ្តោះអាសន្ន៖</span>
            <span class="font-mono font-bold text-slate-800 dark:text-zinc-100 bg-white dark:bg-zinc-800/80 px-2 py-0.5 rounded border border-slate-200 dark:border-white/10">Pdt@ + លេខទូរស័ព្ទ ៤ ខ្ទង់ចុងក្រោយ</span>
          </div>

          <div class="p-5 bg-slate-50 dark:bg-white/[0.03] border-t border-slate-200 -mx-6 -mb-6 mt-4 flex items-center justify-end gap-3">
            <button @click="showApproveModal = false" type="button" class="px-5 py-2.5 bg-white dark:bg-zinc-800/80 border border-slate-300 dark:border-white/10 hover:bg-slate-100 dark:hover:bg-white/[0.04] text-slate-700 dark:text-zinc-300 rounded-xl font-semibold transition">បោះបង់</button>
            <button :disabled="isSubmittingApproval" @click="submitApproval" type="button" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold shadow-md shadow-emerald-600/30 transition flex items-center gap-2 disabled:opacity-50">
              <svg v-if="isSubmittingApproval" class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
              </svg>
              <i v-else class="fa-solid fa-check"></i>
              <span>{{ isSubmittingApproval ? 'កំពុងអនុម័ត និងផ្ញើអ៊ីមែល...' : 'យល់ព្រមអនុម័ត' }}</span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal 4: Student Profile Modal -->
    <div 
      v-if="showProfileModal && selectedStudent" 
      class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs font-khmer transition-opacity"
      @click.self="showProfileModal = false"
    >
      <div class="bg-white dark:bg-[#1C1C1E] w-full max-w-xl rounded-3xl shadow-2xl border border-slate-200/60 dark:border-white/[0.08] overflow-hidden transform transition-all">
        <div class="bg-gradient-to-r from-blue-700 to-indigo-700 p-6 text-white flex items-center justify-between">
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-white/10 flex items-center justify-center text-2xl">
              <i class="fa-solid fa-id-card"></i>
            </div>
            <div>
              <h3 class="font-bold text-base">ប្រវត្តិរូបសិស្ស</h3>
              <p class="text-xs text-blue-100">ព័ត៌មានលម្អិត និងកាតសម្គាល់ខ្លួនសិស្ស</p>
            </div>
          </div>
          <button @click="showProfileModal = false" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white dark:hover:bg-white/[0.08]/20 flex items-center justify-center text-white transition">✕</button>
        </div>

        <div class="p-6 space-y-5 text-xs text-slate-700 dark:text-slate-300">
          <!-- Top Profile Banner -->
          <div class="flex items-center gap-4 p-4 bg-slate-50/80 dark:bg-white/[0.03] border border-slate-200/80 dark:border-white/[0.08] rounded-2xl">
            <div class="w-16 h-16 rounded-2xl bg-white dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] flex items-center justify-center text-slate-400 dark:text-slate-500 overflow-hidden shadow-xs flex-shrink-0">
              <img v-if="selectedStudent.photo" :src="selectedStudent.photo" class="w-full h-full object-cover">
              <i v-else class="fa-solid fa-user-graduate text-3xl text-blue-500"></i>
            </div>
            <div class="flex-1">
              <div class="flex items-center gap-2">
                <h4 class="font-bold text-base text-slate-900 dark:text-white">{{ selectedStudent.name }}</h4>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-100/80 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300">
                  ថ្នាក់ {{ selectedStudent.grade || '-' }}
                </span>
              </div>
              <p v-if="selectedStudent.name_latin" class="text-xs text-slate-500 dark:text-slate-400 font-mono uppercase">{{ selectedStudent.name_latin }}</p>
              <div class="mt-1 font-mono text-xs font-bold text-blue-600 dark:text-blue-400">{{ selectedStudent.student_id_card }}</div>
            </div>
          </div>

          <!-- Info Details Grid -->
          <div class="grid grid-cols-2 gap-3 bg-slate-50/50 dark:bg-white/[0.03] p-4 rounded-2xl border border-slate-200/80 dark:border-white/[0.08]">
            <div>
              <span class="text-slate-400 dark:text-slate-500 block text-[11px]">ភេទ:</span>
              <span class="font-semibold text-slate-800 dark:text-white">{{ selectedStudent.gender === 'male' || selectedStudent.gender === 'ប្រុស' ? 'ប្រុស' : 'ស្រី' }}</span>
            </div>
            <div>
              <span class="text-slate-400 dark:text-slate-500 block text-[11px]">ថ្ងៃខែឆ្នាំកំណើត:</span>
              <span class="font-semibold text-slate-800 dark:text-white">{{ selectedStudent.date_of_birth || '-' }}</span>
            </div>
            <div>
              <span class="text-slate-400 dark:text-slate-500 block text-[11px]">លេខទូរស័ព្ទ:</span>
              <span class="font-semibold text-slate-800 dark:text-white font-mono">{{ selectedStudent.phone || '-' }}</span>
            </div>
            <div>
              <span class="text-slate-400 dark:text-slate-500 block text-[11px]">អ៊ីមែល (Email):</span>
              <span class="font-semibold text-blue-600 dark:text-blue-400 font-mono text-[11px] break-all">{{ selectedStudent.email || '-' }}</span>
            </div>
            <div>
              <span class="text-slate-400 dark:text-slate-500 block text-[11px]">ស្ថានភាព:</span>
              <span class="font-bold text-emerald-600 dark:text-emerald-400">{{ selectedStudent.status }}</span>
            </div>
            <div class="col-span-2">
              <span class="text-slate-400 dark:text-slate-500 block text-[11px]">អាសយដ្ឋាន:</span>
              <span class="font-semibold text-slate-800 dark:text-white">{{ selectedStudent.address || '-' }}</span>
            </div>
            <div>
              <span class="text-slate-400 dark:text-slate-500 block text-[11px]">ឪពុក / ម្តាយ:</span>
              <span class="font-semibold text-slate-800 dark:text-white">{{ selectedStudent.father_name || selectedStudent.parent_name || '-' }} / {{ selectedStudent.mother_name || '-' }}</span>
            </div>
            <div>
              <span class="text-slate-400 dark:text-slate-500 block text-[11px]">ទូរស័ព្ទអាណាព្យាបាល:</span>
              <span class="font-semibold text-slate-800 dark:text-white font-mono">{{ selectedStudent.parent_phone || selectedStudent.father_phone || selectedStudent.mother_phone || '-' }}</span>
            </div>
          </div>

          <!-- Bottom Profile Actions -->
          <div class="flex items-center justify-between pt-3 border-t border-slate-200/60 dark:border-white/[0.08]">
            <a 
              :href="`/students/${selectedStudent.id}/id-card`" 
              target="_blank"
              class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 dark:hover:bg-[#0A84FF] text-white rounded-xl font-bold shadow-md shadow-blue-600/20 transition inline-flex items-center gap-2"
            >
              <i class="fa-solid fa-print"></i>
              <span>បោះពុម្ពកាតសិស្ស</span>
            </a>
            <div class="flex items-center gap-2">
              <button 
                @click="showProfileModal = false; openEditModal(selectedStudent)" 
                type="button" 
                class="px-4 py-2.5 bg-slate-100/80 dark:bg-white/[0.06] hover:bg-slate-200/80 dark:hover:bg-white/[0.12] text-slate-700 dark:text-slate-300 rounded-xl font-semibold transition"
              >
                កែប្រែ
              </button>
              <button 
                @click="showProfileModal = false" 
                type="button" 
                class="px-4 py-2.5 bg-slate-800 hover:bg-slate-900 dark:bg-white/[0.06] dark:hover:bg-white/[0.12] text-white dark:text-slate-300 rounded-xl font-semibold transition"
              >
                បិទ
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal 5: Edit Student Modal -->
    <div 
      v-if="showEditModal && selectedStudent" 
      class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs font-khmer transition-opacity"
      @click.self="showEditModal = false"
    >
      <div class="bg-white dark:bg-[#1C1C1E] w-full max-w-xl rounded-3xl shadow-2xl border border-slate-200/60 dark:border-white/[0.08] overflow-hidden transform transition-all">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-5 text-white flex items-center justify-between">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-white/10 flex items-center justify-center text-xl">
              <i class="fa-solid fa-user-pen"></i>
            </div>
            <div>
              <h3 class="font-bold text-base">កែប្រែព័ត៌មានសិស្ស</h3>
              <p class="text-xs text-blue-100">{{ selectedStudent.name }} ({{ selectedStudent.student_id_card }})</p>
            </div>
          </div>
          <button @click="showEditModal = false" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white dark:hover:bg-white/[0.08]/20 flex items-center justify-center text-white transition">✕</button>
        </div>

        <form @submit.prevent="submitEditStudent" class="p-6 space-y-4 text-xs text-slate-700 dark:text-slate-300">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block font-semibold mb-1">ឈ្មោះពេញជាភាសាខ្មែរ <span class="text-red-500">*</span></label>
              <input type="text" v-model="editForm.name_khmer" required class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
            </div>
            <div>
              <label class="block font-semibold mb-1">ឈ្មោះជាអក្សរឡាតាំង</label>
              <input type="text" v-model="editForm.name_latin" class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl uppercase focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
            </div>
            <div>
              <label class="block font-semibold mb-1">ភេទ <span class="text-red-500">*</span></label>
              <select v-model="editForm.gender" required class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
                <option value="male">ប្រុស</option>
                <option value="female">ស្រី</option>
              </select>
            </div>
            <div>
              <label class="block font-semibold mb-1">ថ្នាក់រៀន <span class="text-red-500">*</span></label>
              <select v-model="editForm.grade" required class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-blue-500/20 font-bold text-slate-800 dark:text-white text-slate-700 dark:text-slate-300">
                <option v-for="cl in availableClasses" :key="cl" :value="cl">{{ cl }}</option>
              </select>
            </div>
            <div>
              <label class="block font-semibold mb-1">ថ្ងៃខែឆ្នាំកំណើត <span class="text-xs text-slate-400 dark:text-zinc-500 font-normal">(យ៉ាងតិច ១០ ឆ្នាំ)</span></label>
              <input type="date" v-model="editForm.date_of_birth" :max="maxStudentDob" class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
            </div>
            <div>
              <label class="block font-semibold mb-1">លេខទូរស័ព្ទសិស្ស</label>
              <input type="tel" v-model="editForm.phone" class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
            </div>
            <div>
              <label class="block font-semibold mb-1">អ៊ីមែលសិស្ស (Email)</label>
              <input type="email" v-model="editForm.email" placeholder="student@example.com" class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
            </div>
            <div>
              <label class="block font-semibold mb-1">ស្ថានភាព</label>
              <select v-model="editForm.status" class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
                <option value="enrolled">កំពុងរៀន</option>
                <option value="active">សកម្ម</option>
                <option value="graduated">បានបញ្ចប់ការសិក្សា</option>
                <option value="transferred">ផ្ទេរការសិក្សា</option>
              </select>
            </div>
            <div>
              <label class="block font-semibold mb-1">ឈ្មោះឪពុក</label>
              <input type="text" v-model="editForm.father_name" placeholder="ឈ្មោះឪពុក" class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
            </div>
            <div>
              <label class="block font-semibold mb-1">ឈ្មោះម្តាយ</label>
              <input type="text" v-model="editForm.mother_name" placeholder="ឈ្មោះម្តាយ" class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
            </div>
            <div>
              <label class="block font-semibold mb-1">លេខទូរស័ព្ទអាណាព្យាបាល</label>
              <input type="tel" v-model="editForm.parent_phone" placeholder="012 345 678" class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
            </div>
            <div class="sm:col-span-2">
              <label class="block font-semibold mb-1">អាសយដ្ឋានបច្ចុប្បន្ន</label>
              <input type="text" v-model="editForm.address" class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
            </div>
          </div>

          <div class="p-5 bg-slate-50/80 dark:bg-white/[0.03] border-t border-slate-200/60 dark:border-white/[0.08] -mx-6 -mb-6 mt-4 flex items-center justify-end gap-3">
            <button @click="showEditModal = false" type="button" class="px-5 py-2.5 bg-white/80 dark:bg-[#1C1C1E]/80 border border-slate-300 dark:border-white/[0.12] hover:bg-slate-100/80 dark:hover:bg-white/[0.12] text-slate-700 dark:text-slate-300 rounded-xl font-semibold transition">បោះបង់</button>
            <button :disabled="isSubmittingEdit" type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 dark:hover:bg-[#0A84FF] text-white rounded-xl font-bold shadow-md shadow-blue-600/30 transition flex items-center gap-2 disabled:opacity-50">
              <i v-if="!isSubmittingEdit" class="fa-solid fa-check"></i>
              <span>{{ isSubmittingEdit ? 'កំពុងរក្សាទុក...' : 'រក្សាទុកការកែប្រែ' }}</span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal 6: Bulk Import Students Modal (Redesigned) -->
    <div 
      v-if="showBulkModal" 
      class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 bg-slate-900/60 backdrop-blur-xs font-khmer transition-opacity"
      @click.self="showBulkModal = false"
    >
      <div class="bg-white dark:bg-[#1C1C1E] w-full max-w-5xl max-h-[92vh] flex flex-col rounded-3xl shadow-2xl border border-slate-200/60 dark:border-white/[0.08] overflow-hidden transform transition-all">
        
        <!-- Modal Header -->
        <div class="bg-gradient-to-r from-indigo-700 via-indigo-600 to-blue-600 px-6 py-4.5 text-white flex items-center justify-between flex-shrink-0">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-white/10 flex items-center justify-center text-xl shadow-inner">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
              </svg>
            </div>
            <div>
              <h3 class="font-bold text-base leading-tight">បញ្ចូលសិស្សជាក្រុម</h3>
              <p class="text-xs text-indigo-100">Excel/CSV ឬវាយបញ្ចូលឈ្មោះសិស្សច្រើននាក់ក្នុងពេលតែមួយ</p>
            </div>
          </div>
          <button 
            @click="showBulkModal = false" 
            type="button"
            class="w-8 h-8 rounded-full bg-white/10 hover:bg-white dark:hover:bg-white/[0.08]/20 flex items-center justify-center text-white transition cursor-pointer"
          >
            ✕
          </button>
        </div>

        <!-- Modal Body (Scrollable) -->
        <div class="p-6 overflow-y-auto space-y-5 flex-1">
          
          <!-- Top Configuration Bar: Target Class Selector & Import Modes -->
          <div class="grid grid-cols-1 md:grid-cols-12 gap-4 bg-slate-50/80 dark:bg-white/[0.03] p-4.5 rounded-2xl border border-slate-200/80 dark:border-white/[0.08] items-center">
            
            <!-- Target Class Selector -->
            <div class="md:col-span-4 flex items-center gap-3">
              <label class="text-xs font-bold text-slate-700 dark:text-slate-300 whitespace-nowrap">
                ថ្នាក់គោលដៅ <span class="text-rose-500">*</span>:
              </label>
              <div class="flex items-center gap-2 flex-1">
                <select 
                  v-model="bulkTargetClass" 
                  class="flex-1 px-3 py-2 bg-white dark:bg-[#1C1C1E] border border-slate-300 dark:border-white/[0.08] rounded-xl text-xs font-bold text-indigo-700 dark:text-indigo-300 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 shadow-2xs font-khmer text-slate-700 dark:text-slate-300"
                >
                  <option v-for="cl in availableClasses" :key="cl" :value="cl">ថ្នាក់ {{ cl }}</option>
                </select>
                <button 
                  v-if="bulkStudents.length > 0"
                  @click="applyClassToAll" 
                  type="button" 
                  class="px-2.5 py-2 bg-indigo-50/80 dark:bg-indigo-900/30 hover:bg-indigo-100/80 dark:hover:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 text-[11px] font-bold rounded-xl transition cursor-pointer whitespace-nowrap"
                  title="កំណត់ថ្នាក់នេះទៅគ្រប់ជួរក្នុងតារាង"
                >
                  កំណត់គ្រប់ជួរ
                </button>
              </div>
            </div>

            <!-- Import Source Tabs (3 tabs) -->
            <div class="md:col-span-8 flex items-center justify-end gap-2 flex-wrap">
              <button 
                type="button"
                @click="bulkImportTab = 'file'" 
                :class="[
                  'px-3 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 cursor-pointer',
                  bulkImportTab === 'file' 
                    ? 'bg-indigo-600 text-white shadow-sm' 
                    : 'bg-white/80 dark:bg-[#1C1C1E]/80 text-slate-600 dark:text-slate-400 hover:bg-slate-100/80 dark:hover:bg-white/[0.06] border border-slate-200/80 dark:border-white/[0.08]'
                ]"
              >
                📊 Excel / CSV
              </button>

              <button 
                type="button"
                @click="bulkImportTab = 'quick'" 
                :class="[
                  'px-3 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 cursor-pointer',
                  bulkImportTab === 'quick' 
                    ? 'bg-emerald-600 text-white shadow-sm' 
                    : 'bg-white/80 dark:bg-[#1C1C1E]/80 text-slate-600 dark:text-slate-400 hover:bg-slate-100/80 dark:hover:bg-white/[0.06] border border-slate-200/80 dark:border-white/[0.08]'
                ]"
              >
                ⚡ វាយបញ្ចូលរហ័ស
              </button>

              <button 
                type="button"
                @click="bulkImportTab = 'paste'" 
                :class="[
                  'px-3 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 cursor-pointer',
                  bulkImportTab === 'paste' 
                    ? 'bg-indigo-600 text-white shadow-sm' 
                    : 'bg-white/80 dark:bg-[#1C1C1E]/80 text-slate-600 dark:text-slate-400 hover:bg-slate-100/80 dark:hover:bg-white/[0.06] border border-slate-200/80 dark:border-white/[0.08]'
                ]"
              >
                📋 បិទភ្ជាប់អត្ថបទ
              </button>

              <button 
                type="button"
                @click="bulkImportTab = 'image'" 
                :class="[
                  'px-3 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 cursor-pointer',
                  bulkImportTab === 'image' 
                    ? 'bg-amber-600 text-white shadow-sm' 
                    : 'bg-white/80 dark:bg-[#1C1C1E]/80 text-slate-600 dark:text-slate-400 hover:bg-slate-100/80 dark:hover:bg-white/[0.06] border border-slate-200/80 dark:border-white/[0.08]'
                ]"
              >
                📷 មើលរូប + វាយ
              </button>
            </div>

          </div>

          <!-- Tab 1: Excel/CSV File Upload -->
          <div v-if="bulkImportTab === 'file'" class="space-y-3">
            <div 
              @dragover.prevent="isDragging = true"
              @dragleave.prevent="isDragging = false"
              @drop.prevent="handleDrop"
              :class="[
                'border-2 border-dashed rounded-2xl p-6 text-center transition-all relative',
                isDragging ? 'border-indigo-500 bg-indigo-50/50 dark:bg-indigo-900/30' : 'border-slate-300 dark:border-white/[0.08] hover:border-indigo-400 bg-slate-50/60 dark:bg-white/[0.03]'
              ]"
            >
              <input 
                ref="fileInputRef"
                type="file" 
                accept=".xlsx,.xls,.csv" 
                @change="handleFileUpload" 
                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                :disabled="isScanning"
              />

              <div v-if="isScanning" class="py-5 flex flex-col items-center justify-center gap-2.5">
                <div class="w-9 h-9 border-3 border-indigo-600 border-t-transparent rounded-full animate-spin"></div>
                <div class="text-xs font-bold text-indigo-700 dark:text-indigo-300">
                  {{ ocrStatusText || 'កំពុងអានទិន្នន័យពីឯកសារ...' }}
                </div>
              </div>

              <div v-else class="flex flex-col items-center justify-center gap-2">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-2xl shadow-2xs">
                  📊
                </div>
                <div>
                  <span class="text-xs font-bold text-indigo-700 dark:text-indigo-300 hover:underline">ចុចដើម្បីជ្រើសរើសឯកសារ Excel / CSV</span>
                  <span class="text-xs text-slate-500 dark:text-slate-400"> ឬទម្លាក់ឯកសារមកទីនេះ</span>
                </div>
                <div class="flex items-center flex-wrap justify-center gap-2 text-[11px] text-slate-500 dark:text-slate-400 mt-1">
                  <span class="px-2 py-0.5 bg-emerald-50/80 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 font-semibold rounded-md border border-emerald-200 dark:border-emerald-900/50">📊 Excel (.xlsx, .xls)</span>
                  <span class="px-2 py-0.5 bg-emerald-50/80 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 font-semibold rounded-md border border-emerald-200 dark:border-emerald-900/50">📑 CSV (.csv)</span>
                </div>
                <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-1">✅ របៀបល្អបំផុតសម្រាប់បញ្ចូលសិស្សច្រើននាក់ (30+ នាក់)</p>
              </div>
            </div>
          </div>

          <!-- Tab 2: Quick Entry (Fast typing mode) -->
          <div v-if="bulkImportTab === 'quick'" class="space-y-3">
            <div class="bg-emerald-50/80 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-900/50 rounded-2xl p-4">
              <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-xl bg-emerald-100/80 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-300 flex items-center justify-center flex-shrink-0 text-lg">⚡</div>
                <div class="space-y-1.5 flex-1">
                  <h4 class="text-xs font-bold text-emerald-800 dark:text-emerald-300">របៀបវាយបញ្ចូលរហ័ស — មួយបន្ទាត់ = សិស្សម្នាក់</h4>
                  <p class="text-[11px] text-emerald-700 dark:text-emerald-300 leading-relaxed">
                    វាយឈ្មោះសិស្សម្នាក់ក្នុងមួយបន្ទាត់។ សម្រាប់ភេទ សូមដាក់ <strong>ស្រី</strong> ឬ <strong>ស</strong> បន្ទាប់ពីឈ្មោះ (ចន្លោះឃ្លា)។ បើមិនដាក់ នឹងកំណត់ជា <strong>ប្រុស</strong> ដោយស្វ័យប្រវត្តិ។
                  </p>
                  <div class="bg-white/80 dark:bg-[#1C1C1E]/80 rounded-xl p-2.5 border border-emerald-200 dark:border-emerald-900/50 text-[11px] font-mono text-slate-600 dark:text-slate-400 space-y-0.5">
                    <div>គង់ សុភ័ក្រ្ត</div>
                    <div>ចាន់ សុជាតា <span class="text-rose-600 dark:text-rose-400 font-bold">ស្រី</span></div>
                    <div>ឡុង វិបុល</div>
                    <div>សុខ ចន្ទា <span class="text-rose-600 dark:text-rose-400 font-bold">ស</span></div>
                  </div>
                </div>
              </div>
            </div>
            <div class="space-y-1.5">
              <div class="flex items-center justify-between">
                <label class="text-xs font-bold text-slate-700 dark:text-slate-300">វាយបញ្ចូលឈ្មោះសិស្ស (មួយបន្ទាត់ = សិស្សម្នាក់):</label>
              </div>
              <textarea 
                v-model="quickEntryText"
                rows="8" 
                placeholder="គង់ សុភ័ក្រ្ត&#10;ចាន់ សុជាតា ស្រី&#10;ឡុង វិបុល&#10;សុខ ចន្ទា ស&#10;ហុង សុគន្ធា ស្រី" 
                class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-300 dark:border-white/[0.08] rounded-xl text-sm font-khmer focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-emerald-500/20 leading-relaxed text-slate-700 dark:text-slate-300"
                @keydown.ctrl.enter="parseQuickEntry"
              ></textarea>
            </div>
            <div class="flex items-center justify-between">
              <p class="text-[11px] text-slate-400 dark:text-slate-500">💡 Ctrl+Enter ដើម្បីទាញយកឈ្មោះរហ័ស</p>
              <button 
                @click="parseQuickEntry" 
                type="button" 
                :disabled="!quickEntryText.trim()"
                class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 dark:hover:bg-emerald-600 text-white rounded-xl text-xs font-bold shadow-sm transition flex items-center gap-1.5 disabled:opacity-50 cursor-pointer"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
                <span>⚡ ទាញយកបញ្ជីឈ្មោះ</span>
              </button>
            </div>
          </div>

          <!-- Tab 3: Paste Text Zone -->
          <div v-if="bulkImportTab === 'paste'" class="space-y-3">
            <div class="space-y-1.5">
              <div class="flex items-center justify-between">
                <label class="text-xs font-bold text-slate-700 dark:text-slate-300">បិទភ្ជាប់បញ្ជីឈ្មោះសិស្ស (មួយជួរ = សិស្សម្នាក់):</label>
                <span class="text-[11px] text-slate-400 dark:text-slate-500">គំរូ: ១. គង់ សុភ័ក្រ្ត ប្រុស 012345678</span>
              </div>
              <textarea 
                v-model="pasteTextContent"
                rows="5" 
                placeholder="១. គង់ សុភ័ក្រ្ត ប្រុស 012345678&#10;២. ចាន់ សុជាតា ស្រី 098765432&#10;៣. ឡុង វិបុល ប្រុស 011223344" 
                class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-300 dark:border-white/[0.08] rounded-xl text-xs font-khmer focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-indigo-500/20 text-slate-700 dark:text-slate-300"
              ></textarea>
            </div>
            <div class="flex justify-end">
              <button 
                @click="parsePastedText" 
                type="button" 
                :disabled="!pasteTextContent.trim()"
                class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 dark:hover:bg-indigo-600 text-white rounded-xl text-xs font-bold shadow-sm transition flex items-center gap-1.5 disabled:opacity-50 cursor-pointer"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
                <span>ទាញយកបញ្ជីឈ្មោះ</span>
              </button>
            </div>
          </div>

          <!-- Tab 4: Reference Image + Quick Entry (Side by Side) -->
          <div v-if="bulkImportTab === 'image'" class="space-y-3">
            <!-- Upload Image Area (if no image yet) -->
            <div v-if="!referenceImageUrl" class="space-y-3">
              <div 
                @dragover.prevent="isDragging = true"
                @dragleave.prevent="isDragging = false"
                @drop.prevent="handleImageDrop"
                :class="[
                  'border-2 border-dashed rounded-2xl p-6 text-center transition-all relative',
                  isDragging ? 'border-amber-500 bg-amber-50/50 dark:bg-amber-900/30' : 'border-slate-300 dark:border-white/[0.08] hover:border-amber-400 bg-slate-50/60 dark:bg-white/[0.03]'
                ]"
              >
                <input 
                  type="file" 
                  accept=".jpg,.jpeg,.png,.pdf,.webp,.bmp" 
                  @change="handleImageUpload" 
                  class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                />
                <div class="flex flex-col items-center justify-center gap-2">
                  <div class="w-12 h-12 rounded-2xl bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 flex items-center justify-center text-2xl shadow-2xs">
                    📷
                  </div>
                  <div>
                    <span class="text-xs font-bold text-amber-700 dark:text-amber-300 hover:underline">ផ្ទុករូបភាពបញ្ជីឈ្មោះសិស្ស</span>
                    <span class="text-xs text-slate-500 dark:text-slate-400"> ដើម្បីមើលជាឯកសារយោង</span>
                  </div>
                  <div class="flex items-center flex-wrap justify-center gap-2 text-[11px] text-slate-500 dark:text-slate-400 mt-1">
                    <span class="px-2 py-0.5 bg-blue-50/80 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 font-semibold rounded-md border border-blue-200 dark:border-blue-900/50">📷 JPG, PNG</span>
                    <span class="px-2 py-0.5 bg-rose-50/80 dark:bg-rose-900/30 text-rose-700 dark:text-rose-300 font-semibold rounded-md border border-rose-200 dark:border-rose-900/50">📕 PDF</span>
                  </div>
                  <p class="text-[11px] text-amber-600 dark:text-amber-400 mt-1 font-semibold">💡 រូបភាពនឹងបង្ហាញជាឯកសារយោង ហើយអ្នកអាចវាយឈ្មោះសិស្សនៅខាងក្រោម</p>
                </div>
              </div>
            </div>
            
            <!-- Side-by-side: Image Reference + Quick Entry -->
            <div v-else class="space-y-3">
              <!-- Image Header -->
              <div class="flex items-center justify-between bg-amber-50/80 dark:bg-amber-900/30 p-3 rounded-xl border border-amber-200 dark:border-amber-900/50">
                <div class="flex items-center gap-2">
                  <span class="text-lg">📷</span>
                  <span class="text-xs font-bold text-amber-800 dark:text-amber-300">ឯកសារយោង</span>
                </div>
                <div class="flex items-center gap-2">
                  <button 
                    @click="toggleImageExpand" 
                    type="button" 
                    class="px-2.5 py-1.5 bg-white/80 dark:bg-[#1C1C1E]/80 hover:bg-amber-100/80 dark:hover:bg-amber-900/30 text-amber-700 dark:text-amber-300 text-[11px] font-bold rounded-lg transition cursor-pointer border border-amber-200 dark:border-amber-900/50"
                  >
                    {{ imageExpanded ? '🔽 បង្រួម' : '🔼 ពង្រីក' }}
                  </button>
                  <button 
                    @click="referenceImageUrl = ''" 
                    type="button" 
                    class="px-2.5 py-1.5 bg-white/80 dark:bg-[#1C1C1E]/80 hover:bg-rose-100/80 dark:hover:bg-rose-900/30 text-rose-600 dark:text-rose-400 text-[11px] font-bold rounded-lg transition cursor-pointer border border-rose-200 dark:border-rose-900/50"
                  >
                    ✕ ដកចេញ
                  </button>
                </div>
              </div>
              
              <!-- Reference Image Display -->
              <div :class="['border border-slate-200 dark:border-white/[0.08] rounded-2xl overflow-hidden bg-slate-100/80 dark:bg-white/[0.03]', imageExpanded ? 'max-h-[500px]' : 'max-h-64']" class="transition-all duration-300">
                <img 
                  :src="referenceImageUrl" 
                  alt="Student list reference" 
                  class="w-full h-full object-contain"
                />
              </div>

              <!-- Quick Entry below the image -->
              <div class="bg-emerald-50/80 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-900/50 rounded-xl p-3">
                <p class="text-[11px] text-emerald-700 dark:text-emerald-300 font-semibold">
                  ⬇️ សូមវាយឈ្មោះសិស្សខាងក្រោមដោយមើលរូបភាពខាងលើជាឯកសារយោង (មួយបន្ទាត់ = សិស្សម្នាក់ | ដាក់ <strong>ស្រី</strong> ឬ <strong>ស</strong> បន្ទាប់ពីឈ្មោះ សម្រាប់ភេទស្រី)
                </p>
              </div>
              <textarea 
                v-model="quickEntryText"
                rows="8" 
                placeholder="គង់ សុភ័ក្រ្ត&#10;ចាន់ សុជាតា ស្រី&#10;ឡុង វិបុល&#10;សុខ ចន្ទា ស" 
                class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-300 dark:border-white/[0.08] rounded-xl text-sm font-khmer focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-emerald-500/20 leading-relaxed text-slate-700 dark:text-slate-300"
                @keydown.ctrl.enter="parseQuickEntry"
              ></textarea>
              <div class="flex items-center justify-between">
                <p class="text-[11px] text-slate-400 dark:text-slate-500">💡 Ctrl+Enter ដើម្បីទាញយកឈ្មោះ</p>
                <button 
                  @click="parseQuickEntry" 
                  type="button" 
                  :disabled="!quickEntryText.trim()"
                  class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 dark:hover:bg-emerald-600 text-white rounded-xl text-xs font-bold shadow-sm transition flex items-center gap-1.5 disabled:opacity-50 cursor-pointer"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                  </svg>
                  <span>⚡ ទាញយកបញ្ជីឈ្មោះ</span>
                </button>
              </div>
            </div>
          </div>

          <!-- Error Alert Banner if any -->
          <div v-if="scanError" class="p-3.5 bg-rose-50/80 dark:bg-rose-900/30 border border-rose-200 dark:border-rose-900/50 rounded-2xl flex items-start gap-2.5 text-xs text-rose-700 dark:text-rose-300">
            <svg class="w-4 h-4 text-rose-500 dark:text-rose-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div class="flex-1">{{ scanError }}</div>
            <button @click="scanError = ''" class="text-rose-400 dark:text-rose-500 hover:text-rose-600 dark:hover:text-rose-300 font-bold cursor-pointer">✕</button>
          </div>

          <!-- Interactive Preview & Edit Table Section -->
          <div class="space-y-3">
            <div class="flex items-center justify-between flex-wrap gap-2">
              <div class="flex items-center gap-2">
                <h4 class="font-bold text-xs text-slate-800 dark:text-white uppercase tracking-wide">តារាងត្រួតពិនិត្យ និងកែសម្រួលទិន្នន័យ:</h4>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-100/80 dark:bg-indigo-900/30 text-indigo-800 dark:text-indigo-300">
                  {{ bulkStudents.length }} នាក់
                </span>
              </div>
              <div class="flex items-center gap-2">
                <button 
                  @click="addBulkRow" 
                  type="button" 
                  class="px-3 py-1.5 bg-indigo-50/80 dark:bg-indigo-900/30 hover:bg-indigo-100/80 dark:hover:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 text-xs font-bold rounded-xl transition flex items-center gap-1 cursor-pointer"
                >
                  <span>+ បន្ថែមជួរថ្មី</span>
                </button>
                <button 
                  v-if="bulkStudents.length > 0"
                  @click="clearBulkRows" 
                  type="button" 
                  class="px-3 py-1.5 bg-rose-50/80 dark:bg-rose-900/30 hover:bg-rose-100/80 dark:hover:bg-rose-900/50 text-rose-600 dark:text-rose-400 text-xs font-semibold rounded-xl transition cursor-pointer"
                >
                  <span>🗑️ សម្អាតទាំងអស់</span>
                </button>
              </div>
            </div>

            <!-- Table Container -->
            <div class="border border-slate-200/60 dark:border-white/[0.08] rounded-2xl overflow-hidden shadow-2xs">
              <div class="max-h-72 overflow-y-auto">
                <table class="w-full text-left text-xs text-slate-700 dark:text-slate-300 border-collapse">
                  <thead class="bg-slate-100/80 dark:bg-white/[0.03] text-slate-700 dark:text-slate-300 font-bold sticky top-0 z-10 border-b border-slate-200/60 dark:border-white/[0.08]">
                    <tr>
                      <th class="py-2.5 px-3 w-10 text-center">#</th>
                      <th class="py-2.5 px-3 min-w-[180px]">ឈ្មោះសិស្ស <span class="text-rose-500">*</span></th>
                      <th class="py-2.5 px-3 w-28">ភេទ</th>
                      <th class="py-2.5 px-3 w-28">ថ្នាក់</th>
                      <th class="py-2.5 px-3 w-14 text-center">លុប</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-slate-200/60 dark:divide-white/[0.08] bg-white dark:bg-[#1C1C1E]">
                    <tr v-if="bulkStudents.length === 0">
                      <td colspan="5" class="py-10 text-center text-slate-400 dark:text-slate-500 font-khmer">
                        <div class="flex flex-col items-center justify-center gap-1">
                          <span class="text-2xl">📋</span>
                          <span>មិនទាន់មានទិន្នន័យសិស្សនៅឡើយទេ។</span>
                          <span class="text-[11px]">សូមប្រើ "⚡ វាយបញ្ចូលរហ័ស" ឬ "📊 Excel/CSV" ដើម្បីបន្ថែមសិស្ស</span>
                        </div>
                      </td>
                    </tr>
                    <tr v-for="(row, idx) in bulkStudents" :key="idx" class="hover:bg-slate-50/70 dark:hover:bg-white/[0.02] transition-colors">
                      <td class="py-2 px-3 text-center font-mono font-bold text-slate-400 dark:text-slate-500">
                        {{ idx + 1 }}
                      </td>
                      <td class="py-1.5 px-2">
                        <input 
                          type="text" 
                          v-model="row.name" 
                          required 
                          placeholder="ឧ. គង់ សុភ័ក្រ្ត"
                          class="w-full px-2.5 py-1.5 bg-slate-50 dark:bg-[#1C1C1E] focus:bg-white dark:focus:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] focus:border-indigo-500 rounded-lg text-xs font-semibold text-slate-800 dark:text-white focus:outline-none focus:ring-1 focus:ring-indigo-500"
                        />
                      </td>
                      <td class="py-1.5 px-2">
                        <select 
                          v-model="row.gender" 
                          class="w-full px-2 py-1.5 bg-slate-50 dark:bg-[#1C1C1E] focus:bg-white dark:focus:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-lg text-xs font-semibold focus:outline-none text-slate-700 dark:text-slate-300"
                        >
                          <option value="ប្រុស">ប្រុស</option>
                          <option value="ស្រី">ស្រី</option>
                        </select>
                      </td>
                      <td class="py-1.5 px-2">
                        <select 
                          v-model="row.grade" 
                          class="w-full px-2 py-1.5 bg-slate-50 dark:bg-[#1C1C1E] focus:bg-white dark:focus:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-lg text-xs font-bold text-indigo-700 dark:text-indigo-300 focus:outline-none text-slate-700 dark:text-slate-300"
                        >
                          <option v-for="cl in availableClasses" :key="cl" :value="cl">{{ cl }}</option>
                        </select>
                      </td>
                      <td class="py-1.5 px-2 text-center">
                        <button 
                          @click="removeBulkRow(idx)" 
                          type="button" 
                          class="w-7 h-7 inline-flex items-center justify-center text-rose-500 hover:text-rose-700 dark:hover:text-rose-400 hover:bg-rose-50/80 dark:hover:bg-rose-900/30 rounded-lg transition cursor-pointer"
                          title="លុបជួរនេះ"
                        >
                          <i class="fa-solid fa-trash-can text-xs"></i>
                        </button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>

        <!-- Modal Footer -->
        <div class="px-6 py-4 bg-slate-50/80 dark:bg-white/[0.03] border-t border-slate-200/60 dark:border-white/[0.08] flex items-center justify-between flex-shrink-0">
          <div class="text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
            <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
            <span>អត្តលេខសិស្ស (STU-2026-{ថ្នាក់}-{លេខ}) នឹងត្រូវបង្កើតដោយស្វ័យប្រវត្តិ</span>
          </div>

          <div class="flex items-center gap-3">
            <button 
              @click="showBulkModal = false" 
              type="button" 
              class="px-5 py-2.5 bg-white/80 dark:bg-[#1C1C1E]/80 border border-slate-300 dark:border-white/[0.12] hover:bg-slate-100/80 dark:hover:bg-white/[0.12] text-slate-700 dark:text-slate-300 rounded-xl text-xs font-semibold transition cursor-pointer"
            >
              បោះបង់
            </button>
            <button 
              @click="submitBulkStudents" 
              :disabled="pendingBulkCount === 0 || isSubmittingBulk" 
              type="button" 
              class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 dark:hover:bg-indigo-600 text-white rounded-xl text-xs font-bold shadow-md shadow-indigo-600/30 transition flex items-center gap-2 disabled:opacity-50 cursor-pointer"
            >
              <svg v-if="!isSubmittingBulk" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
              </svg>
              <div v-else class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
              <span>{{ isSubmittingBulk ? 'កំពុងរក្សាទុក...' : `✅ រក្សាទុកសិស្សទាំងអស់ (${pendingBulkCount} នាក់)` }}</span>
            </button>
          </div>
        </div>

      </div>
    </div>

    <!-- Modal 7: Confirmation to Delete All / Selected Students -->
    <div 
      v-if="showDeleteModal" 
      class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs font-khmer transition-opacity"
      @click.self="showDeleteModal = false"
    >
      <div class="bg-white dark:bg-[#1C1C1E] w-full max-w-md rounded-3xl shadow-2xl border border-slate-200/60 dark:border-white/[0.08] overflow-hidden animate-in fade-in zoom-in-95 duration-150">
        <div class="p-6 text-center">
          <div class="w-14 h-14 rounded-2xl bg-rose-50/80 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 mx-auto flex items-center justify-center text-2xl mb-4 border border-rose-100/80 dark:border-rose-900/50 shadow-sm">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
          </div>
          
          <h3 class="text-base font-bold text-slate-800 dark:text-white mb-1">
            {{ deleteModalScope === 'selected' ? 'លុបសិស្សដែលបានជ្រើសរើស' : (deleteModalScope === 'class' ? 'លុបសិស្សក្នុងថ្នាក់ ' + gradeFilter : 'លុបទិន្នន័យសិស្សទាំងអស់') }}
          </h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 mb-4 leading-relaxed">
            តើអ្នកពិតជាចង់លុបទិន្នន័យសិស្សចំនួន <span class="font-bold text-rose-600 dark:text-rose-400">{{ targetDeleteCount }} នាក់</span> នេះមែនទេ? រាល់ព័ត៌មានសិស្ស រួមទាំងពិន្ទុ និងវត្តមានដែលពាក់ព័ន្ធនឹងត្រូវលុបចេញទាំងអស់ ហើយមិនអាចត្រឡប់ក្រោយបានឡើយ!
          </p>

          <!-- Scope selector if calling from "Delete All" button -->
          <div v-if="deleteModalScope !== 'selected'" class="bg-slate-50/80 dark:bg-white/[0.03] p-3.5 rounded-2xl border border-slate-200/80 dark:border-white/[0.08] mb-5 text-left text-xs space-y-2.5">
            <label class="flex items-center gap-2 cursor-pointer font-medium text-slate-700 dark:text-slate-300">
              <input type="radio" v-model="deleteModalScope" value="all" class="text-rose-600 focus:ring-0">
              <span>លុបសិស្សទាំងអស់ក្នុងប្រព័ន្ធទាំងមូល ({{ students.length }} នាក់)</span>
            </label>
            <label v-if="gradeFilter" class="flex items-center gap-2 cursor-pointer font-medium text-slate-700 dark:text-slate-300">
              <input type="radio" v-model="deleteModalScope" value="class" class="text-rose-600 focus:ring-0">
              <span>លុបតែសិស្សក្នុងថ្នាក់ {{ gradeFilter }} ({{ filteredStudents.length }} នាក់)</span>
            </label>
          </div>

          <div class="flex items-center justify-center gap-2.5">
            <button 
              type="button" 
              @click="showDeleteModal = false"
              :disabled="isDeleting"
              class="px-4 py-2.5 bg-slate-100/80 dark:bg-white/[0.06] hover:bg-slate-200/80 dark:hover:bg-white/[0.12] text-slate-700 dark:text-slate-300 text-xs font-semibold rounded-xl transition cursor-pointer"
            >
              បោះបង់
            </button>
            <button 
              type="button" 
              @click="executeBulkDelete"
              :disabled="isDeleting"
              class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 dark:hover:bg-rose-600 text-white text-xs font-bold rounded-xl shadow-md shadow-rose-600/20 hover:shadow-lg hover:shadow-rose-600/30 transition flex items-center gap-1.5 cursor-pointer disabled:opacity-50"
            >
              <div v-if="isDeleting" class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
              <span>{{ isDeleting ? 'កំពុងលុប...' : `យល់ព្រមលុប (${targetDeleteCount} នាក់)` }}</span>
            </button>
          </div>
        </div>
    </div>

  </div>
</template>

<script setup>
import { ref, computed, onMounted, onActivated, onUnmounted, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import { useRouter, useRoute } from 'vue-router';
import axios from 'axios';
import QRCode from 'qrcode';
import * as XLSX from 'xlsx';
// Note: Tesseract.js removed — Khmer OCR is unreliable. Using Reference Image + Quick Entry instead.
import PageHeader from '../components/PageHeader.vue';
import TabNav from '../components/TabNav.vue';
import StatCard from '../components/StatCard.vue';
import FilterBar from '../components/FilterBar.vue';
import DataTable from '../components/DataTable.vue';
import { sortClassesNaturally } from '../utils/classSort';

const { t } = useI18n();
const router = useRouter();
const route = useRoute();

const activeTab = ref(route.query?.tab || 'all');
watch(() => route.query?.tab, (tab) => {
  if (tab) {
    activeTab.value = tab;
    fetchStudents(true);
  }
});
watch(activeTab, () => {
  fetchStudents(true);
});
const searchQuery = ref('');
const genderFilter = ref('all');
const gradeFilter = ref('');

const students = ref([]);
const pendingCount = ref(0);
const activeCount = ref(0);
const graduatedCount = ref(0);
const transferredCount = ref(0);
const isLoading = ref(true);

// Instantly hydrate from local storage cache so there is NEVER a 0 or empty flash on page refresh
try {
  const cachedStudents = localStorage.getItem('pdt_cached_students');
  if (cachedStudents) {
    const parsed = JSON.parse(cachedStudents);
    if (Array.isArray(parsed) && parsed.length > 0) {
      students.value = parsed;
      activeCount.value = parsed.filter(st => st.status === 'active' || st.status === 'enrolled').length;
      pendingCount.value = parsed.filter(st => st.status === 'pending').length;
      graduatedCount.value = parsed.filter(st => st.status === 'graduated').length;
      transferredCount.value = parsed.filter(st => st.status === 'transferred').length;
      isLoading.value = false;
    }
  }
} catch (e) {}

const availableClasses = ref([
  '7A', '7B', '7C', '7D', '7E', '7F', '7G', '7H',
  '8A', '8B', '8C', '8D', '8E', '8F', '8G', '8H',
  '9A', '9B', '9C', '9D', '9E', '9F', '9G', '9H',
  '10A', '10B', '10C', '10D', '10E', '10F', '10G', '10H',
  '11A', '11B', '11C', '11D', '11E', '11F', '11G', '11H',
  '12A', '12B', '12C', '12D', '12E', '12F', '12G', '12H'
]);

// Modal States
const showQrModal = ref(false);
const qrDataUrl = ref('');
const isCopied = ref(false);
const publicRegistrationUrl = ref('');

// Bulk Scan & Import Modal States
const showBulkModal = ref(false);
const bulkTargetClass = ref('10A');
const bulkImportTab = ref('file'); // 'file', 'paste', or 'quick'
const isScanning = ref(false);
const isDragging = ref(false);
const scanError = ref('');
const pasteTextContent = ref('');
const bulkStudents = ref([]);
const isSubmittingBulk = ref(false);
const fileInputRef = ref(null);
const scanProgress = ref(0);
const ocrStatusText = ref('');
// Reference Image + Quick Entry states
const referenceImageUrl = ref('');
const imageExpanded = ref(false);
const quickEntryText = ref('');
const quickEntryNameRefs = ref([]);

const pendingBulkCount = computed(() => {
  if (bulkStudents.value.length > 0) return bulkStudents.value.length;
  if (quickEntryText.value && quickEntryText.value.trim()) {
    return quickEntryText.value.split('\n').filter(l => l.trim().length >= 2).length;
  }
  if (pasteTextContent.value && pasteTextContent.value.trim()) {
    return pasteTextContent.value.split('\n').filter(l => l.trim().length >= 2).length;
  }
  return 0;
});

const showCreateModal = ref(false);
const isSubmittingCreate = ref(false);
const createForm = ref({
  name_khmer: '',
  name_latin: '',
  gender: 'male',
  grade: '7A',
  email: '',
  date_of_birth: '',
  phone: '',
  address: '',
  father_name: '',
  mother_name: '',
  parent_name: '',
  parent_phone: '',
  parent_relationship: 'ឪពុក',
});

const showApproveModal = ref(false);
const selectedStudent = ref(null);
const approveForm = ref({
  grade: '',
  student_id_card: ''
});
const isSubmittingApproval = ref(false);

const showProfileModal = ref(false);

const showEditModal = ref(false);
const isSubmittingEdit = ref(false);
const editForm = ref({
  name_khmer: '',
  name_latin: '',
  gender: 'male',
  grade: '',
  email: '',
  date_of_birth: '',
  phone: '',
  address: '',
  father_name: '',
  mother_name: '',
  parent_name: '',
  parent_phone: '',
  parent_relationship: 'ឪពុក',
  status: 'enrolled',
});

const isFetchingStudents = ref(false);
let lastStudentFetchTime = 0;

const fetchStudents = async (force = false) => {
  const now = Date.now();
  if (isFetchingStudents.value || (!force && now - lastStudentFetchTime < 1500 && students.value.length > 0)) {
    return;
  }
  isFetchingStudents.value = true;
  lastStudentFetchTime = now;
  if (students.value.length === 0) {
    isLoading.value = true;
  }
  const currentMode = localStorage.getItem('pdt_demo_mode') || '0';
  try {
    const res = await axios.get('/api/students', {
      params: { demo_mode: currentMode }
    });
    if (res.data) {
      if (res.data.students) {
        students.value = res.data.students;
        try {
          localStorage.setItem('pdt_cached_students', JSON.stringify(res.data.students));
        } catch (e) {}
      }
      if (res.data.classes && res.data.classes.length) {
        availableClasses.value = sortClassesNaturally(res.data.classes);
      }
      if (res.data.counts) {
        pendingCount.value = res.data.counts.pending || 0;
        activeCount.value = res.data.counts.active || 0;
        graduatedCount.value = res.data.counts.graduated || 0;
        transferredCount.value = res.data.counts.transferred || 0;
      } else {
        pendingCount.value = students.value.filter(st => st.status === 'pending').length;
        activeCount.value = students.value.filter(st => st.status === 'active' || st.status === 'enrolled').length;
        graduatedCount.value = students.value.filter(st => st.status === 'graduated').length;
        transferredCount.value = students.value.filter(st => st.status === 'transferred').length;
      }
    }
  } catch (e) {
    console.error('Failed to load students:', e);
  } finally {
    isFetchingStudents.value = false;
    isLoading.value = false;
  }
};

const notifyDataChanged = () => {
  try {
    localStorage.removeItem('pdt_cached_dashboard');
    localStorage.removeItem('pdt_cached_students');
    window.dispatchEvent(new CustomEvent('pdt-data-updated'));
  } catch (e) {}
};

let pollTimer = null;

const onDataUpdated = () => {
  fetchStudents(true);
};

const onVisibilityChange = () => {
  if (document.visibilityState === 'visible') {
    fetchStudents(true);
  }
};

onMounted(() => {
  fetchStudents(true);
  publicRegistrationUrl.value = window.location.origin + '/register-student';
  window.addEventListener('pdt-data-updated', onDataUpdated);
  document.addEventListener('visibilitychange', onVisibilityChange);

  // Auto-poll every 12 seconds in background so newly registered students pop up automatically!
  pollTimer = setInterval(() => {
    if (document.visibilityState === 'visible') {
      fetchStudents(true);
    }
  }, 12000);
});

onUnmounted(() => {
  window.removeEventListener('pdt-data-updated', onDataUpdated);
  document.removeEventListener('visibilitychange', onVisibilityChange);
  if (pollTimer) clearInterval(pollTimer);
});

onActivated(() => {
  fetchStudents(true);
});

const filteredStudents = computed(() => {
  const result = students.value.filter(st => {
    let matchesTab = true;
    if (activeTab.value === 'all') {
      matchesTab = true;
    } else if (activeTab.value === 'pending') {
      matchesTab = st.status === 'pending';
    } else if (activeTab.value === 'active') {
      matchesTab = st.status === 'active' || st.status === 'enrolled';
    } else if (activeTab.value === 'graduated') {
      matchesTab = st.status === 'graduated';
    } else if (activeTab.value === 'transferred') {
      matchesTab = st.status === 'transferred';
    } else if (activeTab.value === 'rejected') {
      matchesTab = st.status === 'rejected';
    }

    const s = searchQuery.value.toLowerCase().trim();
    const matchesSearch = !s || 
      (st.name && st.name.toLowerCase().includes(s)) ||
      (st.name_latin && st.name_latin.toLowerCase().includes(s)) ||
      (st.student_id_card && st.student_id_card.toLowerCase().includes(s)) ||
      (st.phone && st.phone.includes(s));

    const matchesGender = genderFilter.value === 'all' || 
      (genderFilter.value === 'male' && (st.gender === 'male' || st.gender === 'ប្រុស')) ||
      (genderFilter.value === 'female' && (st.gender === 'female' || st.gender === 'ស្រី'));

    const matchesGrade = !gradeFilter.value || st.grade === gradeFilter.value;

    return matchesTab && matchesSearch && matchesGender && matchesGrade;
  });

  // Sort strictly by Khmer Alphabetical Order (អក្ខរក្រមខ្មែរ)
  return result.sort((a, b) => {
    const nameA = a.name_khmer || a.name || '';
    const nameB = b.name_khmer || b.name || '';
    return nameA.localeCompare(nameB, 'km');
  });
});

// Bulk Selection & Delete Modal States
const selectedStudentIds = ref([]);
const showDeleteModal = ref(false);
const deleteModalScope = ref('all'); // 'all', 'class', or 'selected'
const isDeleting = ref(false);

const isAllSelected = computed(() => {
  if (filteredStudents.value.length === 0) return false;
  return filteredStudents.value.every(st => selectedStudentIds.value.includes(st.id));
});

const toggleSelectAll = () => {
  if (isAllSelected.value) {
    selectedStudentIds.value = [];
  } else {
    selectedStudentIds.value = filteredStudents.value.map(st => st.id);
  }
};

const targetDeleteCount = computed(() => {
  if (deleteModalScope.value === 'selected') {
    return selectedStudentIds.value.length;
  } else if (deleteModalScope.value === 'class') {
    return filteredStudents.value.length;
  }
  return students.value.length;
});

const openDeleteAllModal = () => {
  if (gradeFilter.value) {
    deleteModalScope.value = 'class';
  } else {
    deleteModalScope.value = 'all';
  }
  showDeleteModal.value = true;
};

const openDeleteSelectedModal = () => {
  if (selectedStudentIds.value.length === 0) return;
  deleteModalScope.value = 'selected';
  showDeleteModal.value = true;
};

const executeBulkDelete = async () => {
  if (targetDeleteCount.value === 0) return;
  isDeleting.value = true;

  try {
    const payload = {};
    if (deleteModalScope.value === 'all') {
      payload.all = true;
    } else if (deleteModalScope.value === 'class') {
      payload.grade = gradeFilter.value;
    } else if (deleteModalScope.value === 'selected') {
      payload.ids = selectedStudentIds.value;
    }

    const res = await axios.post('/api/students/bulk-delete', payload);
    if (res.data && res.data.success) {
      showDeleteModal.value = false;
      selectedStudentIds.value = [];
      localStorage.removeItem('pdt_cached_students');
      notifyDataChanged();
      await fetchStudents(true);
      alert(res.data.message);
    } else {
      alert(res.data.message || 'មិនអាចលុបទិន្នន័យបានទេ។');
    }
  } catch (err) {
    console.error('Bulk delete failed:', err);
    alert(err.response?.data?.message || 'កំហុសក្នុងការលុបទិន្នន័យសិស្ស។');
  } finally {
    isDeleting.value = false;
  }
};

// QR Code Operations
const openQrModal = async () => {
  publicRegistrationUrl.value = window.location.origin + '/register-student';
  showQrModal.value = true;
  isCopied.value = false;
  try {
    qrDataUrl.value = await QRCode.toDataURL(publicRegistrationUrl.value, {
      width: 280,
      margin: 2,
      color: {
        dark: '#1e40af',
        light: '#ffffff'
      }
    });
  } catch (err) {
    console.error('Failed to generate QR code:', err);
  }
};

const copyLink = async () => {
  try {
    await navigator.clipboard.writeText(publicRegistrationUrl.value);
    isCopied.value = true;
    setTimeout(() => { isCopied.value = false; }, 3000);
  } catch (err) {
    const input = document.createElement('input');
    input.value = publicRegistrationUrl.value;
    document.body.appendChild(input);
    input.select();
    document.execCommand('copy');
    document.body.removeChild(input);
    isCopied.value = true;
    setTimeout(() => { isCopied.value = false; }, 3000);
  }
};

const printQrSheet = () => {
  const printWindow = window.open('', '_blank');
  if (!printWindow) return;

  printWindow.document.write(`
    <!DOCTYPE html>
    <html lang="km">
    <head>
      <meta charset="UTF-8">
      <title>បោះពុម្ព QR Code ចុះឈ្មោះសិស្ស</title>
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;600;700&display=swap" rel="stylesheet">
      <style>
        body { font-family: 'Kantumruy Pro', sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; background: #f8fafc; }
        .card { border: 2px dashed #2563eb; padding: 40px; text-align: center; border-radius: 24px; background: white; max-width: 420px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        h2 { margin: 0 0 8px 0; color: #0f172a; font-size: 20px; }
        p { color: #64748b; font-size: 13px; margin: 0 0 24px 0; }
        img { width: 220px; height: 220px; border-radius: 12px; }
        .url { margin-top: 20px; padding: 10px 14px; background: #eff6ff; border-radius: 10px; font-size: 11px; font-family: monospace; color: #1d4ed8; word-break: break-all; }
      </style>
    </head>
    <body>
      <div class="card">
        <h2>ទម្រង់ចុះឈ្មោះសិស្សថ្មីតាមអនឡាញ</h2>
        <p>ស្កេន QR Code ខាងក្រោម ដើម្បីបំពេញព័ត៌មានចុះឈ្មោះចូលរៀន</p>
        <img src="${qrDataUrl.value}" alt="QR Code" />
        <div class="url">${publicRegistrationUrl.value}</div>
      </div>
      <script>window.onload = function() { window.print(); };<\/script>
    </body>
    </html>
  `);
  printWindow.document.close();
};

// Create Student
const openCreateModal = () => {
  createForm.value = {
    name_khmer: '',
    name_latin: '',
    gender: 'male',
    grade: availableClasses.value[0] || '7A',
    email: '',
    date_of_birth: '',
    phone: '',
    address: '',
    parent_name: '',
    parent_phone: '',
    parent_relationship: 'ឪពុក',
  };
  showCreateModal.value = true;
};

const maxStudentDob = computed(() => {
  const d = new Date();
  d.setFullYear(d.getFullYear() - 10);
  return d.toISOString().split('T')[0];
});

const isStudentUnder10 = (dobStr) => {
  if (!dobStr) return false;
  const dob = new Date(dobStr);
  if (isNaN(dob.getTime())) return false;
  const today = new Date();
  let age = today.getFullYear() - dob.getFullYear();
  const m = today.getMonth() - dob.getMonth();
  if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
    age--;
  }
  return age < 10;
};

const submitCreateStudent = async () => {
  if (createForm.value.date_of_birth && isStudentUnder10(createForm.value.date_of_birth)) {
    alert('សិស្សត្រូវមានអាយុយ៉ាងតិច ១០ ឆ្នាំឡើងទៅ');
    return;
  }
  isSubmittingCreate.value = true;
  try {
    const res = await axios.post('/api/students', createForm.value);
    if (res.data && res.data.success) {
      alert(res.data.message);
      showCreateModal.value = false;
      notifyDataChanged();
      await fetchStudents();
    }
  } catch (err) {
    console.error('Error creating student:', err);
    alert('មានបញ្ហាក្នុងការបន្ថែមសិស្ស សូមពិនិត្យព័ត៌មានឡើងវិញ។');
  } finally {
    isSubmittingCreate.value = false;
  }
};

// Approve Student
const openApproveModal = (student) => {
  selectedStudent.value = student;
  const year = new Date().getFullYear();
  const nextNum = String(students.value.length + 1).padStart(3, '0');
  const generatedId = `STU-${year}-${nextNum}`;

  approveForm.value = {
    grade: student.grade || '7A',
    student_id_card: student.student_id_card && student.student_id_card !== 'STU-រង់ចាំ' ? student.student_id_card : generatedId
  };
  showApproveModal.value = true;
};

const submitApproval = async () => {
  if (!selectedStudent.value) return;
  const targetStudent = selectedStudent.value;
  const targetId = targetStudent.id;
  const originalStatus = targetStudent.status;

  // 1. Optimistic UI: Close modal immediately and update state in 0 seconds
  showApproveModal.value = false;

  const idx = students.value.findIndex(s => s.id === targetId);
  if (idx !== -1) {
    students.value[idx].status = 'active';
    students.value[idx].grade = approveForm.value.grade;
    students.value[idx].student_id_card = approveForm.value.student_id_card;
  }
  pendingCount.value = Math.max(0, pendingCount.value - 1);
  activeCount.value += 1;

  isSubmittingApproval.value = true;
  try {
    const res = await axios.post(`/api/students/${targetId}/approve`, approveForm.value);
    if (res.data && res.data.success) {
      notifyDataChanged();
      // Silently refresh in background
      fetchStudents(true);
    } else {
      // Revert if backend failed
      if (idx !== -1) students.value[idx].status = originalStatus;
      pendingCount.value += 1;
      activeCount.value = Math.max(0, activeCount.value - 1);
      alert(res.data?.message || 'ការអនុម័តបានបរាជ័យ។');
    }
  } catch (err) {
    console.error('Approval failed:', err);
    // Revert optimistic update
    if (idx !== -1) students.value[idx].status = originalStatus;
    pendingCount.value += 1;
    activeCount.value = Math.max(0, activeCount.value - 1);
    alert(err.response?.data?.message || 'ការអនុម័តបានបរាជ័យ សូមព្យាយាមម្តងទៀត។');
  } finally {
    isSubmittingApproval.value = false;
  }
};

const rejectStudent = async (st) => {
  if (!confirm(`តើអ្នកពិតជាចង់បដិសេធពាក្យសុំចុះឈ្មោះរបស់សិស្ស ${st.name} មែនទេ?`)) return;
  const targetId = st.id;
  const originalStatus = st.status;

  // Optimistic UI: Mark rejected instantly
  const idx = students.value.findIndex(s => s.id === targetId);
  if (idx !== -1) {
    students.value[idx].status = 'rejected';
  }
  pendingCount.value = Math.max(0, pendingCount.value - 1);

  try {
    const res = await axios.post(`/api/students/${targetId}/reject`);
    if (res.data && res.data.success) {
      notifyDataChanged();
      fetchStudents(true);
    } else {
      if (idx !== -1) students.value[idx].status = originalStatus;
      pendingCount.value += 1;
      alert(res.data?.message || 'មិនអាចបដិសេធបានទេ។');
    }
  } catch (err) {
    if (idx !== -1) students.value[idx].status = originalStatus;
    pendingCount.value += 1;
    alert(err.response?.data?.message || 'មិនអាចបដិសេធបានទេ សូមព្យាយាមម្តងទៀត!');
  }
};

const restoreStudent = async (st) => {
  if (!confirm(`តើអ្នកចង់ស្ដារសិស្ស ${st.name} មកកាន់បញ្ជី «រង់ចាំអនុម័ត» វិញមែនទេ?`)) return;
  const targetId = st.id;
  const originalStatus = st.status;

  // Optimistic UI: Mark pending instantly
  const idx = students.value.findIndex(s => s.id === targetId);
  if (idx !== -1) {
    students.value[idx].status = 'pending';
  }
  pendingCount.value += 1;

  try {
    const res = await axios.post(`/api/students/${targetId}/restore`);
    if (res.data && res.data.success) {
      notifyDataChanged();
      fetchStudents(true);
    } else {
      if (idx !== -1) students.value[idx].status = originalStatus;
      pendingCount.value = Math.max(0, pendingCount.value - 1);
      alert(res.data?.message || 'មិនអាចស្ដារសិស្សបានទេ។');
    }
  } catch (err) {
    if (idx !== -1) students.value[idx].status = originalStatus;
    pendingCount.value = Math.max(0, pendingCount.value - 1);
    alert(err.response?.data?.message || 'មិនអាចស្ដារសិស្សបានទេ សូមព្យាយាមម្តងទៀត!');
  }
};

// Profile Modal
const openProfileModal = (st) => {
  selectedStudent.value = st;
  showProfileModal.value = true;
};

// Edit Student
const openEditModal = (st) => {
  selectedStudent.value = st;
  editForm.value = {
    name_khmer: st.name_khmer || st.name,
    name_latin: st.name_latin || '',
    gender: st.gender === 'female' || st.gender === 'ស្រី' ? 'female' : 'male',
    grade: st.grade || '7A',
    email: st.email || '',
    date_of_birth: st.date_of_birth || '',
    phone: st.phone !== '-' ? st.phone : '',
    address: st.address !== '-' ? st.address : '',
    father_name: st.father_name || '',
    mother_name: st.mother_name || '',
    parent_name: st.parent_name || st.father_name || st.mother_name || '',
    parent_phone: st.parent_phone || st.father_phone || st.mother_phone || '',
    parent_relationship: st.parent_relationship || 'ឪពុក',
    status: st.status || 'enrolled',
  };
  showEditModal.value = true;
};

const submitEditStudent = async () => {
  if (!selectedStudent.value) return;
  if (editForm.value.date_of_birth && isStudentUnder10(editForm.value.date_of_birth)) {
    alert('សិស្សត្រូវមានអាយុយ៉ាងតិច ១០ ឆ្នាំឡើងទៅ');
    return;
  }
  isSubmittingEdit.value = true;
  try {
    const res = await axios.put(`/api/students/${selectedStudent.value.id}`, editForm.value);
    if (res.data && res.data.success) {
      alert(res.data.message);
      showEditModal.value = false;
      notifyDataChanged();
      await fetchStudents();
    }
  } catch (err) {
    console.error('Error editing student:', err);
    alert('មានបញ្ហាក្នុងការកែប្រែព័ត៌មានសិស្ស។');
  } finally {
    isSubmittingEdit.value = false;
  }
};

// Delete Student
const confirmDeleteStudent = async (st) => {
  if (!confirm(`តើអ្នកពិតជាចង់លុបសិស្ស "${st.name}" (អត្តលេខ: ${st.student_id_card}) មែនទេ?`)) return;

  // 1. Optimistic removal: Remove immediately so the row disappears in 0s
  const targetId = st.id;
  const originalIndex = students.value.findIndex(s => s.id === targetId);
  const deletedStudent = originalIndex !== -1 ? students.value[originalIndex] : null;

  if (originalIndex !== -1) {
    students.value.splice(originalIndex, 1);
  }

  try {
    const res = await axios.delete(`/api/students/${targetId}`);
    if (res.data && res.data.success) {
      notifyDataChanged();
      // Silently refresh in background to sync counts
      fetchStudents(true);
    } else {
      // Revert if backend didn't succeed
      if (deletedStudent && originalIndex !== -1) {
        students.value.splice(originalIndex, 0, deletedStudent);
      }
      alert(res.data?.message || 'មិនអាចលុបទិន្នន័យបានទេ។');
    }
  } catch (err) {
    console.error('Delete failed:', err);
    // Revert optimistic removal on error
    if (deletedStudent && originalIndex !== -1) {
      students.value.splice(originalIndex, 0, deletedStudent);
    }
    alert(err.response?.data?.message || 'មិនអាចលុបទិន្នន័យបានទេ។');
  }
};

// Bulk Scan & Import Methods
const openBulkScanModal = () => {
  bulkTargetClass.value = gradeFilter.value || availableClasses.value[0] || '10A';
  bulkImportTab.value = 'file';
  scanError.value = '';
  pasteTextContent.value = '';
  showBulkModal.value = true;
};

const addBulkRow = () => {
  bulkStudents.value.push({
    name: '',
    english_name: '',
    gender: 'ប្រុស',
    grade: bulkTargetClass.value,
    phone: '',
  });
};

const removeBulkRow = (index) => {
  bulkStudents.value.splice(index, 1);
};

const clearBulkRows = () => {
  if (confirm('តើអ្នកពិតជាចង់សម្អាតតារាងបញ្ជីឈ្មោះនេះមែនទេ?')) {
    bulkStudents.value = [];
    scanError.value = '';
  }
};

const applyClassToAll = () => {
  bulkStudents.value.forEach(s => {
    s.grade = bulkTargetClass.value;
  });
};

const handleDrop = (e) => {
  isDragging.value = false;
  const file = e.dataTransfer?.files?.[0];
  if (file) {
    processFile(file);
  }
};

const handleFileUpload = (event) => {
  const file = event.target.files?.[0];
  if (!file) return;
  processFile(file);
  event.target.value = '';
};

const processFile = (file) => {
  const ext = file.name.split('.').pop().toLowerCase();
  if (['xlsx', 'xls', 'csv'].includes(ext)) {
    parseExcelOrCsv(file);
  } else if (['jpg', 'jpeg', 'png', 'webp', 'bmp', 'pdf'].includes(ext)) {
    handleImageFileOcr(file);
  } else {
    scanError.value = 'ប្រភេទឯកសារមិនត្រូវបានគាំទ្រ។ សូមប្រើប្រាស់ .xlsx, .csv, .jpg, .png ឬ .pdf';
  }
};

const parseExcelOrCsv = async (file) => {
  try {
    isScanning.value = true;
    scanError.value = '';
    const buffer = await file.arrayBuffer();
    const workbook = XLSX.read(buffer, { type: 'array' });
    const sheetName = workbook.SheetNames[0];
    const sheet = workbook.Sheets[sheetName];
    const rows = XLSX.utils.sheet_to_json(sheet, { header: 1, defval: '' });

    if (!rows || rows.length === 0) {
      scanError.value = 'ឯកសារគ្មានទិន្នន័យទេ។';
      return;
    }

    // Try finding header row
    let headerRowIdx = -1;
    let nameIdx = -1;
    let enNameIdx = -1;
    let genderIdx = -1;
    let gradeIdx = -1;
    let phoneIdx = -1;

    for (let i = 0; i < Math.min(rows.length, 10); i++) {
      const r = rows[i].map(c => String(c).trim().toLowerCase());
      const hasName = r.some(c => c.includes('ឈ្មោះ') || c.includes('name'));
      if (hasName) {
        headerRowIdx = i;
        r.forEach((col, idx) => {
          if (col.includes('ឈ្មោះ') || col.includes('name') || col.includes('khmer')) {
            if (col.includes('អង់គ្លេស') || col.includes('english') || col.includes('latin') || col.includes('សម្គាល់')) {
              enNameIdx = idx;
            } else if (nameIdx === -1) {
              nameIdx = idx;
            }
          }
          if (col.includes('ភេទ') || col.includes('gender') || col.includes('sex')) {
            genderIdx = idx;
          }
          if (col.includes('ថ្នាក់') || col.includes('class') || col.includes('grade')) {
            gradeIdx = idx;
          }
          if (col.includes('ទូរស័ព្ទ') || col.includes('phone') || col.includes('tel')) {
            phoneIdx = idx;
          }
        });
        break;
      }
    }

    const startRow = headerRowIdx >= 0 ? headerRowIdx + 1 : 0;
    const extracted = [];

    for (let i = startRow; i < rows.length; i++) {
      const row = rows[i];
      if (!row || row.length === 0 || !row.some(cell => String(cell).trim() !== '')) {
        continue;
      }

      let name = '';
      let enName = '';
      let gender = 'ប្រុស';
      let grade = bulkTargetClass.value;
      let phone = '';

      if (headerRowIdx >= 0 && nameIdx >= 0) {
        name = String(row[nameIdx] || '').trim();
        enName = enNameIdx >= 0 ? String(row[enNameIdx] || '').trim() : '';
        const gRaw = genderIdx >= 0 ? String(row[genderIdx] || '').trim() : '';
        if (gRaw) {
          gender = (gRaw.includes('ស្រី') || gRaw.includes('ស') || gRaw.toLowerCase() === 'female' || gRaw.toLowerCase() === 'f') ? 'ស្រី' : 'ប្រុស';
        }
        if (gradeIdx >= 0 && row[gradeIdx]) {
          const matchedClass = availableClasses.value.find(c => c.toLowerCase() === String(row[gradeIdx]).trim().toLowerCase());
          if (matchedClass) grade = matchedClass;
        }
        if (phoneIdx >= 0) {
          phone = String(row[phoneIdx] || '').trim();
        }
      } else {
        const nonBlank = row.filter(c => String(c).trim() !== '');
        if (nonBlank.length >= 1) {
          const firstIsNum = /^\d+$/.test(String(row[0]).trim());
          if (firstIsNum && row[1]) {
            name = String(row[1]).trim();
            const gRaw = String(row[2] || '');
            gender = (gRaw.includes('ស្រី') || gRaw.includes('ស') || gRaw.toLowerCase() === 'f') ? 'ស្រី' : 'ប្រុស';
            phone = String(row[3] || '').trim();
          } else {
            name = String(row[0]).trim();
            const gRaw = String(row[1] || '');
            gender = (gRaw.includes('ស្រី') || gRaw.includes('ស') || gRaw.toLowerCase() === 'f') ? 'ស្រី' : 'ប្រុស';
            phone = String(row[2] || '').trim();
          }
        }
      }

      if (name && !name.toLowerCase().includes('ឈ្មោះ') && !name.toLowerCase().includes('name')) {
        extracted.push({
          name,
          english_name: enName,
          gender,
          grade,
          phone
        });
      }
    }

    if (extracted.length > 0) {
      bulkStudents.value = [...bulkStudents.value, ...extracted];
    } else {
      scanError.value = 'មិនអាចទាញយកឈ្មោះសិស្សពីឯកសារនេះបានទេ។ សូមពិនិត្យទម្រង់តារាង ឬប្រើជម្រើសបិទភ្ជាប់អត្ថបទ។';
    }
  } catch (err) {
    console.error('Error parsing Excel:', err);
    scanError.value = 'មានបញ្ហាក្នុងការអានឯកសារ Excel/CSV: ' + (err.message || 'សូមពិនិត្យឯកសារឡើងវិញ');
  } finally {
    isScanning.value = false;
  }
};

const toggleImageExpand = () => {
  imageExpanded.value = !imageExpanded.value;
};

const handleImageUpload = (event) => {
  const file = event.target.files?.[0];
  if (!file) return;
  loadImageFile(file);
  event.target.value = '';
};

const handleImageDrop = (e) => {
  isDragging.value = false;
  const file = e.dataTransfer?.files?.[0];
  if (file) {
    loadImageFile(file);
  }
};

const loadImageFile = (file) => {
  const reader = new FileReader();
  reader.onload = (e) => {
    referenceImageUrl.value = e.target?.result || '';
    bulkImportTab.value = 'image';
  };
  reader.readAsDataURL(file);
};

const handleImageFileOcr = async (file) => {
  // Load image as reference image for easy typing / review
  loadImageFile(file);
};

const parseQuickEntry = () => {
  if (!quickEntryText.value.trim()) return;
  scanError.value = '';

  const lines = quickEntryText.value.split('\n');
  const extracted = [];

  for (let rawLine of lines) {
    let line = rawLine.trim();
    if (!line) continue;

    // Strip numbering like "1. ", "១. ", "1) ", "#1 "
    line = line.replace(/^[\d១-៩\.\-\)\s№#]+/, '').trim();
    if (!line) continue;

    // Check for female indicator: ស្រី, ស, F, female
    let gender = 'ប្រុស';
    if (/(^|\s)(ស្រី|ស|female|f)($|\s)/i.test(line)) {
      gender = 'ស្រី';
      line = line.replace(/(^|\s)(ស្រី|ស|female|f)($|\s)/gi, ' ').trim();
    } else if (/(^|\s)(ប្រុស|ប|male|m)($|\s)/i.test(line)) {
      gender = 'ប្រុស';
      line = line.replace(/(^|\s)(ប្រុស|ប|male|m)($|\s)/gi, ' ').trim();
    }

    let name = line.replace(/\s+/g, ' ').trim();

    if (name && name.length >= 2) {
      extracted.push({
        name,
        english_name: '',
        gender,
        grade: bulkTargetClass.value,
        phone: ''
      });
    }
  }

  if (extracted.length > 0) {
    bulkStudents.value = [...bulkStudents.value, ...extracted];
    quickEntryText.value = '';
    scanError.value = '';
  } else {
    scanError.value = 'មិនអាចទាញយកឈ្មោះសិស្សបានទេ។ សូមពិនិត្យមើលទម្រង់ឈ្មោះដែលបានវាយ។';
  }
};

const parsePastedText = () => {
  if (!pasteTextContent.value.trim()) return;
  scanError.value = '';
  
  const lines = pasteTextContent.value.split('\n');
  const extracted = [];

  for (let rawLine of lines) {
    let line = rawLine.trim();
    if (!line) continue;

    line = line.replace(/^[\d១-៩\.\-\)\s]+/, '').trim();
    if (!line) continue;

    let phone = '';
    const phoneMatch = line.match(/(0\d{8,9})/);
    if (phoneMatch) {
      phone = phoneMatch[1];
      line = line.replace(phoneMatch[0], '').trim();
    }

    let gender = 'ប្រុស';
    // School Convention: Trailing 'ស' or 'ស្រី' denotes Female; no marker or 'ប'/'ប្រុស' denotes Male
    if (/[\s,\t]+(ស|ស្រី|female|f)$/i.test(line)) {
      gender = 'ស្រី';
      line = line.replace(/[\s,\t]+(ស|ស្រី|female|f)$/i, '').trim();
    } else if (/[\s,\t]+(ប|ប្រុស|male|m)$/i.test(line)) {
      gender = 'ប្រុស';
      line = line.replace(/[\s,\t]+(ប|ប្រុស|male|m)$/i, '').trim();
    } else if (/[\s,\t]+(ស្រី|female)[\s,\t]+/i.test(line)) {
      gender = 'ស្រី';
      line = line.replace(/[\s,\t]+(ស្រី|female)[\s,\t]+/i, ' ').trim();
    } else if (/[\s,\t]+(ប្រុស|male)[\s,\t]+/i.test(line)) {
      gender = 'ប្រុស';
      line = line.replace(/[\s,\t]+(ប្រុស|male)[\s,\t]+/i, ' ').trim();
    }

    let name = line;
    let enName = '';
    const parenMatch = line.match(/^([^(]+)\s*\(([^)]+)\)$/);
    if (parenMatch) {
      name = parenMatch[1].trim();
      enName = parenMatch[2].trim();
    } else {
      const parts = line.split(/[,\t]+/).map(p => p.trim()).filter(Boolean);
      if (parts.length >= 2) {
        name = parts[0];
        enName = parts[1];
      }
    }

    name = name.replace(/^[-,]+|[-,]+$/g, '').trim();

    if (name) {
      extracted.push({
        name,
        english_name: enName,
        gender,
        grade: bulkTargetClass.value,
        phone
      });
    }
  }

  if (extracted.length > 0) {
    bulkStudents.value = [...bulkStudents.value, ...extracted];
    pasteTextContent.value = '';
  } else {
    scanError.value = 'មិនអាចទាញយកឈ្មោះសិស្សពីអត្ថបទដែលបានបិទភ្ជាប់ទេ។';
  }
};

const submitBulkStudents = async () => {
  // If bulkStudents is empty, automatically parse quickEntryText or pasteTextContent
  if (bulkStudents.value.length === 0) {
    if (quickEntryText.value && quickEntryText.value.trim()) {
      parseQuickEntry();
    } else if (pasteTextContent.value && pasteTextContent.value.trim()) {
      parsePastedText();
    }
  }

  if (bulkStudents.value.length === 0) return;

  const invalid = bulkStudents.value.some(s => !s.name || !s.name.trim());
  if (invalid) {
    alert('សូមបំពេញឈ្មោះសិស្សឱ្យបានគ្រប់ជ្រុងជ្រោយសម្រាប់គ្រប់ជួរទាំងអស់!');
    return;
  }

  isSubmittingBulk.value = true;
  scanError.value = '';

  try {
    const payload = {
      target_class: bulkTargetClass.value,
      students: bulkStudents.value.map(s => ({
        name: s.name.trim(),
        english_name: (s.english_name || '').trim(),
        gender: s.gender,
        grade: s.grade || bulkTargetClass.value,
        phone: (s.phone || '').trim()
      }))
    };

    const res = await axios.post('/api/students/bulk-store', payload, { timeout: 180000 });
    if (res.data && res.data.success) {
      alert(res.data.message || `បានបញ្ចូលសិស្សចំនួន ${res.data.count} នាក់ដោយជោគជ័យ!`);
      showBulkModal.value = false;
      bulkStudents.value = [];
      notifyDataChanged();
      await fetchStudents();
    } else {
      alert(res.data?.message || 'មានបញ្ហាក្នុងការរក្សាទុកទិន្នន័យ។');
    }
  } catch (err) {
    console.error('Bulk store error:', err);
    const msg = err.response?.data?.message || err.message || 'មានបញ្ហាក្នុងការរក្សាទុកសិស្សជាក្រុម!';
    alert(msg);
  } finally {
    isSubmittingBulk.value = false;
  }
};

const handlePrint = () => window.print();
const handleDownload = () => window.location.href = '/students/export';
</script>
