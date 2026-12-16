<template>
  <div class="space-y-6 leading-relaxed">
    <!-- Header -->
    <PageHeader 
      :title="$t('examinations.title')" 
      :breadcrumb="$t('nav.exam')" 
      :actionLabel="canManageExams ? $t('examinations.addExam') : ''"
      @action="openCreateModal"
    />

    <!-- Sub Tabs (Filtered by Role) -->
    <TabNav 
      v-model="activeTab" 
      :tabs="availableTabs"
    />

    <!-- 4 Statistics Summary Cards (Compact 2-col on mobile, refined badges) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
      <!-- 1. Exam List -->
      <div class="bg-white dark:bg-zinc-900/80 rounded-2xl py-3 px-3.5 sm:px-4 border border-black/5 dark:border-white/10 shadow-xs flex items-center justify-between hover:border-black/10 dark:hover:border-white/20 transition-all">
        <div class="min-w-0 pr-2">
          <p class="text-[11px] sm:text-xs font-medium text-slate-500 dark:text-zinc-400 truncate">{{ $t('examinations.examList') }}</p>
          <h3 class="text-xl sm:text-2xl font-bold tabular-nums text-slate-900 dark:text-zinc-50 mt-0.5 tracking-tight">{{ examsList.length }}</h3>
        </div>
        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-blue-500/10 text-blue-600 dark:bg-blue-400/15 dark:text-blue-400 flex items-center justify-center shrink-0">
          <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
          </svg>
        </div>
      </div>

      <!-- 2. Exam Scores -->
      <div class="bg-white dark:bg-zinc-900/80 rounded-2xl py-3 px-3.5 sm:px-4 border border-black/5 dark:border-white/10 shadow-xs flex items-center justify-between hover:border-black/10 dark:hover:border-white/20 transition-all">
        <div class="min-w-0 pr-2">
          <p class="text-[11px] sm:text-xs font-medium text-slate-500 dark:text-zinc-400 truncate">{{ $t('examinations.scores') }}</p>
          <h3 class="text-xl sm:text-2xl font-bold tabular-nums text-slate-900 dark:text-zinc-50 mt-0.5 tracking-tight">{{ totalScoresCount }}</h3>
        </div>
        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-amber-500/10 text-amber-600 dark:bg-amber-400/15 dark:text-amber-400 flex items-center justify-center shrink-0">
          <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
          </svg>
        </div>
      </div>

      <!-- 3. Pass Rate -->
      <div class="bg-white dark:bg-zinc-900/80 rounded-2xl py-3 px-3.5 sm:px-4 border border-black/5 dark:border-white/10 shadow-xs flex items-center justify-between hover:border-black/10 dark:hover:border-white/20 transition-all">
        <div class="min-w-0 pr-2">
          <p class="text-[11px] sm:text-xs font-medium text-slate-500 dark:text-zinc-400 truncate">{{ $t('examinations.passRate') }}</p>
          <h3 class="text-xl sm:text-2xl font-bold tabular-nums text-slate-900 dark:text-zinc-50 mt-0.5 tracking-tight">{{ computedPassRate }}</h3>
        </div>
        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-emerald-500/10 text-emerald-600 dark:bg-emerald-400/15 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
          </svg>
        </div>
      </div>

      <!-- 4. Total Classes -->
      <div class="bg-white dark:bg-zinc-900/80 rounded-2xl py-3 px-3.5 sm:px-4 border border-black/5 dark:border-white/10 shadow-xs flex items-center justify-between hover:border-black/10 dark:hover:border-white/20 transition-all">
        <div class="min-w-0 pr-2">
          <p class="text-[11px] sm:text-xs font-medium text-slate-500 dark:text-zinc-400 truncate">{{ $t('classes.totalClasses') }}</p>
          <h3 class="text-xl sm:text-2xl font-bold tabular-nums text-slate-900 dark:text-zinc-50 mt-0.5 tracking-tight">{{ classesList.length }}</h3>
        </div>
        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-indigo-500/10 text-indigo-600 dark:bg-indigo-400/15 dark:text-indigo-400 flex items-center justify-center shrink-0">
          <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5"/>
          </svg>
        </div>
      </div>
    </div>

    <!-- TAB 1: Examination List View -->
    <div v-if="activeTab === 'exams'" class="space-y-4">
      <!-- Filter Bar -->
      <FilterBar>
        <template #left>
          <div class="flex items-center gap-2 text-xs">
            <span class="font-medium text-slate-700 dark:text-zinc-200">កម្រិតនិទ្ទេស:</span>
            <span class="whitespace-nowrap text-xs font-medium px-2.5 py-1 rounded-lg border bg-emerald-500/10 text-emerald-700 border-emerald-500/20 dark:bg-emerald-400/15 dark:text-emerald-400 dark:border-emerald-400/20">A: 90-100</span>
            <span class="whitespace-nowrap text-xs font-medium px-2.5 py-1 rounded-lg border bg-blue-500/10 text-blue-700 border-blue-500/20 dark:bg-blue-400/15 dark:text-blue-400 dark:border-blue-400/20">B: 80-89</span>
            <span class="whitespace-nowrap text-xs font-medium px-2.5 py-1 rounded-lg border bg-cyan-500/10 text-cyan-700 border-cyan-500/20 dark:bg-cyan-400/15 dark:text-cyan-400 dark:border-cyan-400/20">C: 70-79</span>
            <span class="whitespace-nowrap text-xs font-medium px-2.5 py-1 rounded-lg border bg-amber-500/10 text-amber-700 border-amber-500/20 dark:bg-amber-400/15 dark:text-amber-400 dark:border-amber-400/20">D: 60-69</span>
            <span class="whitespace-nowrap text-xs font-medium px-2.5 py-1 rounded-lg border bg-rose-500/10 text-rose-700 border-rose-500/20 dark:bg-rose-400/15 dark:text-rose-400 dark:border-rose-400/20">F: &lt;50</span>
          </div>
        </template>

        <template #right>
          <select v-model="examTypeFilter" class="px-3.5 py-1.5 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-white/10 text-slate-700 dark:text-zinc-200 rounded-xl text-xs font-medium focus:outline-none">
            <option value="">{{ $t('common.all') }} ប្រភេទប្រឡង</option>
            <option value="ឆមាស">ប្រឡងឆមាស</option>
            <option value="ប្រចាំខែ">ប្រឡងប្រចាំខែ</option>
            <option value="ប្រចាំឆ្នាំ">ប្រឡងប្រចាំឆ្នាំ</option>
          </select>
        </template>
      </FilterBar>

      <!-- Data Table -->
      <DataTable :loading="isLoadingExams" :empty="filteredExams.length === 0" :colSpan="7" loadingText="កំពុងទាញយកទិន្នន័យការប្រឡង...">
        <template #header>
          <tr>
            <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300">{{ $t('examinations.examName') }}</th>
            <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300">{{ $t('examinations.examType') }}</th>
            <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300">{{ $t('students.academicYear') }}</th>
            <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300">{{ $t('examinations.examDate') }}</th>
            <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300 text-center">{{ $t('examinations.semester') }}</th>
            <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300 text-center">{{ $t('common.status') }}</th>
            <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300 text-right">{{ $t('common.actions') }}</th>
          </tr>
        </template>

        <template #body>
          <tr v-if="filteredExams.length === 0">
            <td colspan="7" class="py-10 text-center text-slate-400 dark:text-zinc-500">{{ $t('common.noData') }}</td>
          </tr>
          <tr v-for="ex in filteredExams" :key="ex.id" class="hover:bg-slate-50/70 dark:hover:bg-white/[0.03] transition-colors">
            <td class="py-3 px-4 font-bold text-slate-800 dark:text-zinc-100">
              <span class="text-blue-600 dark:text-blue-400 block">{{ ex.title }}</span>
              <span class="text-xs text-slate-400 dark:text-zinc-500 font-normal">បញ្ចូលពិន្ទុបាន: {{ ex.scores_count || 0 }} កំណត់ត្រា</span>
            </td>
            <td class="py-3 px-4"><span :class="examTypeClass(ex.exam_type)">{{ examTypeLabel(ex.exam_type) }}</span></td>
            <td class="py-3 px-4 font-mono text-slate-600 dark:text-zinc-400 text-xs whitespace-nowrap">{{ ex.academic_year }}</td>
            <td class="py-3 px-4 text-slate-600 dark:text-zinc-400 text-xs">{{ ex.start_date || 'N/A' }} ដល់ {{ ex.end_date || 'N/A' }}</td>
            <td class="py-3 px-4 text-center font-semibold text-slate-700 dark:text-zinc-200 whitespace-nowrap">{{ ex.term || `ឆមាសទី ${ex.semester}` }}</td>
            <td class="py-3 px-4 text-center">
              <span :class="[
                'px-3 py-1 rounded-full text-xs font-medium whitespace-nowrap',
                ex.status === 'active' || ex.status === 'published' || ex.is_published ? 'bg-emerald-500/10 text-emerald-600 dark:bg-emerald-400/15 dark:text-emerald-400' : 'bg-amber-500/10 text-amber-600 dark:bg-amber-400/15 dark:text-amber-400'
              ]">
                {{ ex.status === 'active' || ex.is_published ? 'ផ្សាយជាផ្លូវការ' : 'សេចក្តីព្រាង' }}
              </span>
            </td>
            <td class="py-3 px-4 text-right space-x-1.5 whitespace-nowrap">
              <button v-if="canEnterScores" @click="openScoresForExam(ex)" class="px-2.5 py-1 bg-blue-50 text-blue-600 dark:bg-blue-400/10 dark:text-blue-400 rounded-lg text-xs font-semibold hover:bg-blue-100 dark:hover:bg-blue-400/20 transition whitespace-nowrap">
                បញ្ចូលពិន្ទុ &rarr;
              </button>
              <button v-if="canManageExams" @click="openEditModal(ex)" class="px-2 py-1 bg-slate-100 text-slate-700 dark:bg-white/10 dark:text-zinc-200 rounded-lg text-xs font-semibold hover:bg-slate-200 dark:hover:bg-white/15 transition whitespace-nowrap">
                {{ $t('common.edit') }}
              </button>
              <button v-if="canManageExams" @click="handleDelete(ex)" class="px-2 py-1 bg-rose-50 text-rose-600 dark:bg-rose-400/10 dark:text-rose-400 rounded-lg text-xs font-semibold hover:bg-rose-100 dark:hover:bg-rose-400/20 transition whitespace-nowrap">
                {{ $t('common.delete') }}
              </button>
            </td>
          </tr>
        </template>
      </DataTable>
    </div>

    <!-- TAB 2: Enter Scores Interactive Workspace (Teachers & Admins Only) -->
    <div v-else-if="activeTab === 'scores' && canEnterScores" class="bg-white dark:bg-zinc-900/80 border border-slate-200/80 dark:border-white/10 rounded-2xl p-6 shadow-xs space-y-6">
      <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-slate-100 dark:border-white/10">
        <div>
          <h3 class="font-bold text-slate-800 dark:text-zinc-100 text-base">បញ្ចូលពិន្ទុប្រឡងសិស្ស</h3>
          <p class="text-xs text-slate-500 dark:text-zinc-400">ជ្រើសរើសសម័យប្រឡង ថ្នាក់រៀន និងមុខវិជ្ជាដើម្បីកត់ត្រាពិន្ទុ</p>
        </div>
        <div v-if="scoreSheetStudents.length > 0" class="flex items-center gap-2">
          <button 
            type="button"
            @click="exportSingleSubjectExcel" 
            class="px-4 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 dark:bg-emerald-400/10 dark:text-emerald-400 dark:hover:bg-emerald-400/20 rounded-xl text-xs font-bold transition shadow-xs flex items-center gap-1.5 cursor-pointer"
            title="ទាញយកពិន្ទុមុខវិជ្ជានេះជា Excel"
          >
            <span>📊 ទាញយក Excel</span>
          </button>
          <button 
            @click="submitSaveScores" 
            :disabled="isSavingScores"
            class="px-5 py-2 bg-emerald-600 text-white rounded-xl text-xs font-bold hover:bg-emerald-700 transition shadow-sm disabled:opacity-50"
          >
            <span v-if="isSavingScores">កំពុងរក្សាទុក...</span>
            <span v-else>💾 រក្សាទុកពិន្ទុទាំងអស់</span>
          </button>
        </div>
      </div>

      <!-- Selectors Bar -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-slate-50 dark:bg-white/[0.03] p-4 rounded-xl border border-slate-200/70 dark:border-white/10">
        <div>
          <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">១. សម័យប្រឡង *</label>
          <select v-model="selectedExamId" @change="loadScoreSheet" class="w-full px-3 py-2 bg-white dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            <option value="">-- ជ្រើសរើសការប្រឡង --</option>
            <option v-for="ex in examsList" :key="ex.id" :value="ex.id">{{ ex.title }}</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">២. ថ្នាក់រៀន *</label>
          <select v-model="selectedClassForScores" @change="loadScoreSheet" class="w-full px-3 py-2 bg-white dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            <option value="">-- ជ្រើសរើសថ្នាក់ --</option>
            <optgroup v-for="(gClasses, gKey) in groupedClasses" :key="gKey" :label="`-- កម្រិតថ្នាក់ទី ${gKey} --`">
              <option v-for="c in gClasses" :key="c" :value="c">ថ្នាក់ {{ c }}</option>
            </optgroup>
          </select>
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">៣. មុខវិជ្ជាប្រឡង *</label>
          <select v-model="selectedSubjectForScores" @change="loadScoreSheet" class="w-full px-3 py-2 bg-white dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            <option value="">-- ជ្រើសរើសមុខវិជ្ជា --</option>
            <option v-for="s in subjectsList" :key="s.id" :value="s.id">{{ s.name }} ({{ s.code }})</option>
          </select>
        </div>
      </div>

      <!-- Student Scores Input Sheet -->
      <div v-if="isLoadingScores" class="py-12 text-center text-slate-400 dark:text-zinc-500">
        កំពុងផ្ទុកបញ្ជីសិស្ស...
      </div>
      <div v-else-if="scoreSheetStudents.length === 0" class="py-12 text-center text-slate-400 dark:text-zinc-500">
        សូមជ្រើសរើស សម័យប្រឡង ថ្នាក់រៀន និងមុខវិជ្ជា ដើម្បីបង្ហាញបញ្ជីសិស្សសម្រាប់បញ្ចូលពិន្ទុ។
      </div>
      <div v-else class="overflow-x-auto">
        <table class="w-full text-left text-xs">
          <thead>
            <tr class="bg-slate-100/80 dark:bg-zinc-800/80 text-slate-700 dark:text-zinc-300 uppercase font-bold border-b border-slate-200 dark:border-white/10">
              <th class="py-3 px-3 text-center w-12">ល.រ</th>
              <th class="py-3 px-4">អត្តលេខ</th>
              <th class="py-3 px-4">ឈ្មោះសិស្ស</th>
              <th class="py-3 px-4">ភេទ</th>
              <th class="py-3 px-4 w-36">ពិន្ទុទទួលបាន (Max: {{ currentSubjectMaxScore }})</th>
              <th class="py-3 px-4 text-center">និទ្ទេស</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-white/[0.06]">
            <tr v-for="(st, idx) in scoreSheetStudents" :key="st.student_id" class="hover:bg-slate-50 dark:hover:bg-white/[0.03]">
              <td class="py-3 px-3 text-center font-bold text-slate-500 dark:text-zinc-400">{{ idx + 1 }}</td>
              <td class="py-3 px-4 font-mono font-bold text-slate-600 dark:text-zinc-400">{{ st.student_id_card || 'STU-00' }}</td>
              <td class="py-3 px-4 font-bold text-slate-800 dark:text-zinc-100">{{ st.name }}</td>
              <td class="py-3 px-4 text-slate-600 dark:text-zinc-400">{{ st.gender === 'female' ? 'ស្រី' : 'ប្រុស' }}</td>
              <td class="py-3 px-4">
                <input 
                  type="number" 
                  min="0" 
                  :max="currentSubjectMaxScore" 
                  step="0.5"
                  v-model="scoresMap[st.student_id]"
                  :placeholder="'0 - ' + currentSubjectMaxScore" 
                  class="w-full px-3 py-1.5 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 rounded-lg text-xs font-bold text-blue-600 dark:text-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                />
              </td>
              <td class="py-3 px-4 text-center">
                <span :class="[
                  'px-2 py-0.5 rounded-lg border font-bold text-xs whitespace-nowrap',
                  gradeLetterForSubject(scoresMap[st.student_id]) === 'A' ? 'bg-emerald-500/10 text-emerald-700 border-emerald-500/20 dark:bg-emerald-400/15 dark:text-emerald-400 dark:border-emerald-400/20' :
                  gradeLetterForSubject(scoresMap[st.student_id]) === 'B' ? 'bg-blue-500/10 text-blue-700 border-blue-500/20 dark:bg-blue-400/15 dark:text-blue-400 dark:border-blue-400/20' :
                  gradeLetterForSubject(scoresMap[st.student_id]) === 'C' ? 'bg-cyan-500/10 text-cyan-700 border-cyan-500/20 dark:bg-cyan-400/15 dark:text-cyan-400 dark:border-cyan-400/20' :
                  gradeLetterForSubject(scoresMap[st.student_id]) === 'D' ? 'bg-amber-500/10 text-amber-700 border-amber-500/20 dark:bg-amber-400/15 dark:text-amber-400 dark:border-amber-400/20' :
                  gradeLetterForSubject(scoresMap[st.student_id]) === 'E' ? 'bg-orange-500/10 text-orange-700 border-orange-500/20 dark:bg-orange-400/15 dark:text-orange-400 dark:border-orange-400/20' :
                  gradeLetterForSubject(scoresMap[st.student_id]) === 'F' ? 'bg-rose-500/10 text-rose-700 border-rose-500/20 dark:bg-rose-400/15 dark:text-rose-400 dark:border-rose-400/20' :
                  'text-slate-400 dark:text-zinc-500'
                ]">
                  {{ gradeLetterForSubject(scoresMap[st.student_id]) }}
                </span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- TAB 3: Matrix Master Sheet for Homeroom Teachers & Admins -->
    <div v-else-if="activeTab === 'matrix'" class="bg-white dark:bg-zinc-900/80 border border-slate-200/80 dark:border-white/10 rounded-2xl p-6 shadow-xs space-y-6">
      <!-- Matrix Top Bar -->
      <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-slate-100 dark:border-white/10">
        <div>
          <h3 class="font-bold text-slate-800 dark:text-zinc-100 text-base flex items-center gap-2">
            <span>📊</span>
            តារាងពិន្ទុរួមប្រចាំថ្នាក់
          </h3>
          <p class="text-xs text-slate-500 dark:text-zinc-400">
            សម្រាប់គ្រូបន្ទុកថ្នាក់ និងរដ្ឋបាល - បង្ហាញគ្រប់មុខវិជ្ជា សរុប មធ្យមភាគ និទ្ទេស និងចំណាត់ថ្នាក់
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
          <!-- Template Download (Teachers/Admins Only) -->
          <button 
            v-if="canEnterScores"
            type="button"
            @click="downloadMatrixTemplate"
            :disabled="!selectedMatrixClass"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 dark:bg-white/10 dark:text-zinc-200 dark:hover:bg-white/15 rounded-xl text-xs font-bold transition disabled:opacity-50"
            title="ទាញយកទម្រង់គំរូ Excel សម្រាប់វាយពិន្ទុក្រៅបណ្តាញ"
          >
            📥 គំរូ Excel
          </button>

          <!-- Import Excel/CSV (Teachers/Admins Only) -->
          <button 
            v-if="canEnterScores"
            type="button"
            @click="openImportModal"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 dark:bg-blue-400/10 dark:text-blue-400 dark:hover:bg-blue-400/20 rounded-xl text-xs font-bold transition"
            title="បញ្ចូលទិន្នន័យពី File Excel ឬ CSV"
          >
            📤 បញ្ចូល Excel/CSV
          </button>

          <!-- Export Current Sheet -->
          <button 
            type="button"
            @click="exportMatrixToExcel"
            :disabled="matrixStudents.length === 0"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 dark:bg-emerald-400/10 dark:text-emerald-400 dark:hover:bg-emerald-400/20 rounded-xl text-xs font-bold transition disabled:opacity-50"
            title="ទាញយកតារាងពិន្ទុបច្ចុប្បន្នជា Excel/CSV"
          >
            📊 ទាញយក Excel
          </button>

          <!-- Official Ranking Sheet Button -->
          <a 
            :href="`/examinations/${selectedMatrixExamId || (examsList[0]?.id || 1)}/ranking-sheet?class=${selectedMatrixClass || '7A'}`" 
            target="_blank"
            :class="[
              'inline-flex items-center gap-1.5 px-3.5 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 dark:bg-indigo-400/10 dark:text-indigo-400 dark:hover:bg-indigo-400/20 rounded-xl text-xs font-bold transition shadow-sm',
              matrixStudents.length === 0 ? 'pointer-events-none opacity-50' : ''
            ]"
            title="មើល និងបោះពុម្ពតារាងចំណាត់ថ្នាក់ប្រចាំខែផ្លូវការ (ទម្រង់ក្រសួង A4)"
          >
            📜 តារាងចំណាត់ថ្នាក់ផ្លូវការ
          </a>

          <!-- Print Matrix Sheet -->
          <button 
            type="button"
            @click="printMatrixSheet"
            :disabled="matrixStudents.length === 0"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-purple-50 hover:bg-purple-100 text-purple-700 dark:bg-purple-400/10 dark:text-purple-400 dark:hover:bg-purple-400/20 rounded-xl text-xs font-bold transition disabled:opacity-50"
          >
            🖨️ បោះពុម្ព
          </button>

          <!-- Save Matrix (Teachers/Admins Only) -->
          <button 
            v-if="canEnterScores"
            type="button"
            @click="submitSaveMatrix" 
            :disabled="isSavingMatrix || matrixStudents.length === 0"
            class="inline-flex items-center gap-1.5 px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition shadow-sm disabled:opacity-50"
          >
            <span v-if="isSavingMatrix">កំពុងរក្សាទុក...</span>
            <span v-else>💾 រក្សាទុកតារាងពិន្ទុ</span>
          </button>
        </div>
      </div>

      <!-- Selectors & Filter Bar -->
      <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 bg-slate-50 dark:bg-white/[0.03] p-4 rounded-xl border border-slate-200/70 dark:border-white/10 items-end">
        <div>
          <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">១. សម័យប្រឡង *</label>
          <select 
            v-model="selectedMatrixExamId" 
            @change="loadMatrixSheet" 
            class="w-full px-3 py-2 bg-white dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20"
          >
            <option value="">-- ជ្រើសរើសការប្រឡង --</option>
            <option v-for="ex in examsList" :key="ex.id" :value="ex.id">{{ ex.title }}</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">២. ថ្នាក់រៀន *</label>
          <select 
            v-model="selectedMatrixClass" 
            @change="loadMatrixSheet" 
            :disabled="isStudent"
            class="w-full px-3 py-2 bg-white dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20 disabled:bg-slate-100 dark:disabled:bg-white/10 disabled:cursor-not-allowed"
          >
            <option value="">-- ជ្រើសរើសថ្នាក់ --</option>
            <optgroup v-for="(gClasses, gKey) in groupedClasses" :key="gKey" :label="`-- កម្រិតថ្នាក់ទី ${gKey} --`">
              <option v-for="c in gClasses" :key="c" :value="c">ថ្នាក់ {{ c }}</option>
            </optgroup>
          </select>
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">ស្វែងរកសិស្ស</label>
          <input 
            v-model="matrixSearch" 
            type="text" 
            placeholder="ស្វែងរកតាមឈ្មោះសិស្ស..." 
            class="w-full px-3 py-2 bg-white dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 rounded-xl text-xs font-medium focus:outline-none focus:ring-2 focus:ring-blue-500/20"
          />
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">ជួរឈរអត្តលេខ</label>
          <button 
            type="button"
            @click="showStudentIdInMatrix = !showStudentIdInMatrix"
            :class="[
              'w-full px-3 py-2 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 border',
              showStudentIdInMatrix 
                ? 'bg-blue-50 text-blue-700 border-blue-200' 
                : 'bg-white dark:bg-zinc-800/80 text-slate-600 dark:text-zinc-300 border-slate-200 dark:border-white/10 hover:bg-slate-100 dark:hover:bg-white/10'
            ]"
            title="ចុចដើម្បីបិទ/បើកជួរឈរអត្តលេខ"
          >
            <span>{{ showStudentIdInMatrix ? '👁️ កំពុងបង្ហាញអត្តលេខ' : '🙈 លាក់អត្តលេខ (ស្តង់ដារ)' }}</span>
          </button>
        </div>
      </div>

      <!-- Summary Statistics for Class -->
      <div v-if="matrixStats && matrixStudents.length > 0" class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <div class="p-3 bg-blue-50/60 dark:bg-blue-400/10 border border-blue-100 dark:border-blue-400/20 rounded-xl">
          <span class="text-[11px] font-bold text-blue-700 dark:text-blue-400">ចំនួនសិស្សបានវាយពិន្ទុ</span>
          <div class="text-base font-extrabold text-blue-900 dark:text-blue-300 mt-0.5">
            {{ matrixStats.evaluated_count }} / {{ matrixStats.total_students }} នាក់
          </div>
        </div>
        <div class="p-3 bg-purple-50/60 dark:bg-purple-400/10 border border-purple-100 dark:border-purple-400/20 rounded-xl">
          <span class="text-[11px] font-bold text-purple-700 dark:text-purple-400">មធ្យមភាគប្រចាំថ្នាក់</span>
          <div class="text-base font-extrabold text-purple-900 dark:text-purple-300 mt-0.5">
            {{ matrixStats.class_average }} / {{ matrixStats.scale_max || 50 }}
          </div>
        </div>
        <div class="p-3 bg-emerald-50/60 dark:bg-emerald-400/10 border border-emerald-100 dark:border-emerald-400/20 rounded-xl">
          <span class="text-[11px] font-bold text-emerald-700 dark:text-emerald-400">អត្រាជាប់</span>
          <div class="text-base font-extrabold text-emerald-900 dark:text-emerald-300 mt-0.5">
            {{ matrixStats.pass_rate }}% ({{ matrixStats.passed_count }} នាក់)
          </div>
        </div>
        <div class="p-3 bg-amber-50/60 dark:bg-amber-400/10 border border-amber-100 dark:border-amber-400/20 rounded-xl">
          <span class="text-[11px] font-bold text-amber-700 dark:text-amber-400">ពិន្ទុខ្ពស់បំផុត / ទាបបំផុត</span>
          <div class="text-base font-extrabold text-amber-900 dark:text-amber-300 mt-0.5">
            {{ matrixStats.highest_average }} / {{ matrixStats.lowest_average }}
          </div>
        </div>
      </div>

      <!-- Interactive Matrix Table -->
      <div v-if="isLoadingMatrix" class="py-12 text-center text-slate-400 dark:text-zinc-500">
        កំពុងផ្ទុកតារាងពិន្ទុរួម...
      </div>
      <div v-else-if="matrixStudents.length === 0" class="py-10 text-center space-y-3 bg-slate-50/50 dark:bg-white/[0.03] rounded-2xl border border-dashed border-slate-200 dark:border-white/10">
        <div class="w-12 h-12 mx-auto rounded-full bg-blue-500/10 text-blue-600 dark:bg-blue-400/15 dark:text-blue-400 flex items-center justify-center text-xl">👥</div>
        <div>
          <p class="font-bold text-slate-800 dark:text-zinc-100 text-sm">មិនទាន់មានទិន្នន័យសិស្សនៅក្នុងថ្នាក់ {{ selectedMatrixClass }} នៅឡើយទេ</p>
          <p class="text-xs text-slate-500 dark:text-zinc-400 mt-1">សូមជ្រើសរើសថ្នាក់ដែលមានទិន្នន័យស្រាប់ ឬចុចប៊ូតុងខាងក្រោមដើម្បីបង្ហាញតារាងពិន្ទុពេញ៖</p>
        </div>
       
      </div>
      <div v-else class="overflow-x-auto border border-slate-200 dark:border-white/10 rounded-xl shadow-inner max-h-[calc(100vh-280px)] min-h-[400px] overflow-y-auto">
        <table class="w-full text-left text-xs whitespace-nowrap">
          <thead class="sticky top-0 bg-slate-100 dark:bg-zinc-800/90 z-20 shadow-sm">
            <tr class="bg-slate-100 dark:bg-zinc-800/90 text-slate-700 dark:text-zinc-300 font-bold border-b border-slate-200 dark:border-white/10 text-center">
              <th class="py-3 px-3 text-left w-12 sticky left-0 bg-slate-100 dark:bg-zinc-800/90 z-30">ល.រ</th>
              <th v-if="showStudentIdInMatrix" class="py-3 px-3 text-left sticky left-12 bg-slate-100 dark:bg-zinc-800/90 z-30">អត្តលេខ</th>
              <th class="py-3 px-4 text-left bg-slate-100 dark:bg-zinc-800/90 z-30 min-w-36" :class="showStudentIdInMatrix ? 'sticky left-32' : 'sticky left-12'">ឈ្មោះសិស្ស</th>
              <th class="py-3 px-2 w-12">ភេទ</th>
              
              <!-- Dynamic Subjects Header -->
              <th 
                v-for="sub in matrixSubjects" 
                :key="sub.id" 
                class="py-3 px-2 text-center border-l border-slate-200 dark:border-white/10 min-w-24 bg-blue-50/40 dark:bg-blue-400/[0.07]"
              >
                <div class="font-bold text-slate-800 dark:text-zinc-100">{{ sub.name }}</div>
                <div class="flex items-center justify-center gap-1 mt-0.5">
                  <span class="text-[10px] text-slate-500 dark:text-zinc-400 font-mono font-normal">{{ sub.code }}</span>
                  <span v-if="sub.max_score" class="px-1 py-0.2 rounded text-[9px] font-bold bg-blue-100 text-blue-700" title="ពិន្ទុអតិប្បរមា និងក្រេឌីតសម្រាប់ចែក">
                    {{ sub.max_score }}pt ({{ sub.credit }}cr)
                  </span>
                </div>
              </th>

              <!-- Total, Average, Grade, Rank -->
              <th class="py-3 px-3 text-center bg-emerald-50 dark:bg-emerald-400/10 text-emerald-800 dark:text-emerald-300 border-l border-slate-200 dark:border-white/10 min-w-20">សរុប</th>
              <th class="py-3 px-3 text-center bg-blue-50 dark:bg-blue-400/10 text-blue-800 dark:text-blue-300 border-l border-slate-200 dark:border-white/10 min-w-20">មធ្យមភាគ</th>
              <th class="py-3 px-3 text-center bg-purple-50 dark:bg-purple-400/10 text-purple-800 dark:text-purple-300 border-l border-slate-200 dark:border-white/10 min-w-16">និទ្ទេស</th>
              <th class="py-3 px-3 text-center bg-amber-50 dark:bg-amber-400/10 text-amber-800 dark:text-amber-300 border-l border-slate-200 dark:border-white/10 min-w-24">ចំណាត់ថ្នាក់</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-white/[0.06]">
            <tr 
              v-for="(st, idx) in filteredMatrixStudents" 
              :key="st.student_id" 
              class="hover:bg-slate-50/80 dark:hover:bg-white/[0.03] transition-colors"
            >
              <td class="py-2 px-3 font-semibold text-slate-500 dark:text-zinc-400 text-center sticky left-0 bg-white dark:bg-zinc-900 z-10">{{ idx + 1 }}</td>
              <td v-if="showStudentIdInMatrix" class="py-2 px-3 font-mono font-bold text-slate-600 dark:text-zinc-400 sticky left-12 bg-white dark:bg-zinc-900 z-10">{{ st.student_id_card }}</td>
              <td class="py-2 px-4 font-bold text-slate-800 dark:text-zinc-100 bg-white dark:bg-zinc-900 z-10" :class="showStudentIdInMatrix ? 'sticky left-32' : 'sticky left-12'">{{ st.name }}</td>
              <td class="py-2 px-2 text-center text-slate-600 dark:text-zinc-400">{{ st.gender }}</td>

              <!-- Subject Input Cells -->
              <td 
                v-for="sub in matrixSubjects" 
                :key="sub.id" 
                class="py-1.5 px-2 text-center border-l border-slate-100 dark:border-white/[0.06]"
              >
                <input 
                  v-if="canEnterScores"
                  type="number"
                  min="0"
                  :max="sub.max_score || (sub.credit * 50) || 50"
                  step="0.5"
                  v-model.number="matrixData[st.student_id][sub.id]"
                  placeholder="-"
                  :class="[
                    'w-16 px-1.5 py-1 text-center font-bold text-xs rounded-lg border transition focus:outline-none focus:ring-2 focus:ring-blue-500/20',
                    (matrixData[st.student_id]?.[sub.id] / (sub.max_score || 50)) >= 0.8 ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-400/10 dark:text-emerald-400 dark:border-emerald-400/20' :
                    (matrixData[st.student_id]?.[sub.id] / (sub.max_score || 50)) >= 0.65 ? 'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-400/15 dark:text-blue-400 dark:border-blue-400/20' :
                    (matrixData[st.student_id]?.[sub.id] / (sub.max_score || 50)) >= 0.5 ? 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-400/10 dark:text-amber-400 dark:border-amber-400/20' :
                    matrixData[st.student_id]?.[sub.id] !== undefined && matrixData[st.student_id]?.[sub.id] !== null && matrixData[st.student_id]?.[sub.id] !== '' ? 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-400/10 dark:text-rose-400 dark:border-rose-400/20' :
                    'bg-slate-50 text-slate-500 dark:text-zinc-400 border-slate-200 dark:bg-white/5 dark:text-zinc-400 dark:border-white/10'
                  ]"
                />
                <span 
                  v-else 
                  :class="[
                    'font-bold text-xs block py-1 font-mono',
                    (matrixData[st.student_id]?.[sub.id] / (sub.max_score || 50)) >= 0.8 ? 'text-emerald-700 dark:text-emerald-400 font-extrabold' :
                    (matrixData[st.student_id]?.[sub.id] / (sub.max_score || 50)) >= 0.65 ? 'text-blue-700 dark:text-blue-400' :
                    (matrixData[st.student_id]?.[sub.id] / (sub.max_score || 50)) >= 0.5 ? 'text-amber-700 dark:text-amber-400' :
                    matrixData[st.student_id]?.[sub.id] !== undefined && matrixData[st.student_id]?.[sub.id] !== null && matrixData[st.student_id]?.[sub.id] !== '' ? 'text-rose-700 dark:text-rose-400' :
                    'text-slate-400 dark:text-zinc-500'
                  ]"
                >
                  {{ matrixData[st.student_id]?.[sub.id] !== undefined && matrixData[st.student_id]?.[sub.id] !== null && matrixData[st.student_id]?.[sub.id] !== '' ? matrixData[st.student_id]?.[sub.id] : '-' }}
                </span>
              </td>

              <!-- Total -->
              <td class="py-2 px-3 text-center font-bold text-emerald-700 dark:text-emerald-400 border-l border-slate-100 dark:border-white/[0.06] bg-emerald-50/20 dark:bg-emerald-400/[0.07] font-mono">
                {{ calculateStudentTotal(st.student_id) }}
              </td>

              <!-- Average -->
              <td class="py-2 px-3 text-center font-extrabold text-blue-700 dark:text-blue-400 border-l border-slate-100 dark:border-white/[0.06] bg-blue-50/20 dark:bg-blue-400/[0.07] font-mono">
                {{ calculateStudentAverage(st.student_id) }}
              </td>

              <!-- Grade for Average (out of 50) -->
              <td class="py-2 px-3 text-center border-l border-slate-100 dark:border-white/[0.06] bg-purple-50/20 dark:bg-purple-400/[0.07]">
                <span :class="[
                  'px-2 py-0.5 rounded-lg border font-bold text-xs whitespace-nowrap inline-block',
                  gradeLetterForAverage(calculateStudentAverage(st.student_id)) === 'A' ? 'bg-emerald-500/10 text-emerald-800 border-emerald-500/20 dark:bg-emerald-400/15 dark:text-emerald-400 dark:border-emerald-400/20' :
                  gradeLetterForAverage(calculateStudentAverage(st.student_id)) === 'B' ? 'bg-blue-500/10 text-blue-800 border-blue-500/20 dark:bg-blue-400/15 dark:text-blue-400 dark:border-blue-400/20' :
                  gradeLetterForAverage(calculateStudentAverage(st.student_id)) === 'C' ? 'bg-cyan-500/10 text-cyan-800 border-cyan-500/20 dark:bg-cyan-400/15 dark:text-cyan-400 dark:border-cyan-400/20' :
                  gradeLetterForAverage(calculateStudentAverage(st.student_id)) === 'D' ? 'bg-amber-500/10 text-amber-800 border-amber-500/20 dark:bg-amber-400/15 dark:text-amber-400 dark:border-amber-400/20' :
                  gradeLetterForAverage(calculateStudentAverage(st.student_id)) === 'E' ? 'bg-orange-500/10 text-orange-800 border-orange-500/20 dark:bg-orange-400/15 dark:text-orange-400 dark:border-orange-400/20' :
                  calculateStudentAverage(st.student_id) === '-' ? 'text-slate-400 dark:text-zinc-500' :
                  'bg-rose-500/10 text-rose-800 border-rose-500/20 dark:bg-rose-400/15 dark:text-rose-400 dark:border-rose-400/20'
                ]">
                  {{ gradeLetterForAverage(calculateStudentAverage(st.student_id)) }}
                </span>
              </td>

              <!-- Rank -->
              <td class="py-2 px-3 text-center font-bold border-l border-slate-100 dark:border-white/[0.06] bg-amber-50/20 dark:bg-amber-400/[0.07]">
                <span v-if="calculateStudentRank(st.student_id) === 1" class="text-amber-600 dark:text-amber-400 font-extrabold">🥇 លេខ ១</span>
                <span v-else-if="calculateStudentRank(st.student_id) === 2" class="text-slate-600 dark:text-zinc-400 font-extrabold">🥈 លេខ ២</span>
                <span v-else-if="calculateStudentRank(st.student_id) === 3" class="text-amber-800 dark:text-amber-300 font-extrabold">🥉 លេខ ៣</span>
                <span v-else-if="calculateStudentRank(st.student_id) !== '-'" class="text-slate-700 dark:text-zinc-300 font-bold">លេខ {{ calculateStudentRank(st.student_id) }}</span>
                <span v-else class="text-slate-400 dark:text-zinc-500 font-normal">-</span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <div v-else-if="activeTab === 'report_cards'" class="bg-white dark:bg-zinc-900/80 border border-slate-200/80 dark:border-white/10 rounded-2xl p-4 sm:p-6 shadow-xs space-y-4 font-sans">
      <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-white/10">
        <div>
          <h3 class="font-bold text-slate-900 dark:text-zinc-50 text-sm sm:text-base">ព្រឹត្តិបត្រពិន្ទុ និងចំណាត់ថ្នាក់សិស្ស</h3>
          <p class="text-xs text-slate-500 dark:text-zinc-400 font-medium mt-0.5">បោះពុម្ពសៀវភៅតាមដានការសិក្សា និងព្រឹត្តិបត្រពិន្ទុផ្លូវការ</p>
        </div>
      </div>

      <!-- Exam Selector (Full Width, Class dropdown removed) -->
      <div>
        <label class="block text-xs font-semibold text-slate-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">
          ជ្រើសរើសការប្រឡង
        </label>
        <div class="relative">
          <select 
            v-model="selectedExamId" 
            @change="loadScoreSheet"
            class="w-full px-3.5 py-2.5 bg-white dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 rounded-xl text-xs sm:text-sm font-medium text-slate-800 dark:text-zinc-100 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 shadow-2xs transition-all appearance-none pr-10 cursor-pointer"
          >
            <option value="" disabled>-- ជ្រើសរើសសម័យប្រឡង --</option>
            <option v-for="ex in examsList" :key="ex.id" :value="ex.id">{{ ex.title }}</option>
          </select>
          <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 dark:text-zinc-500">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
        </div>
      </div>

      <!-- Quick Action: Official Class Ranking Sheet (Clean Responsive Callout Card) -->
      <div v-if="selectedExamId && selectedClassForScores" class="p-3.5 sm:p-4 bg-gradient-to-r from-blue-50/70 to-indigo-50/40 dark:from-blue-400/10 dark:to-indigo-400/10 border border-blue-100/80 dark:border-blue-400/20 rounded-2xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3.5 sm:gap-4 transition-all shadow-2xs">
        <div class="flex items-start sm:items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-blue-100/80 dark:bg-blue-400/15 text-blue-700 dark:text-blue-400 flex items-center justify-center shrink-0 shadow-2xs">
            <span class="text-lg">📜</span>
          </div>
          <div>
            <h4 class="font-bold text-xs sm:text-sm text-slate-900 dark:text-zinc-50 flex items-center gap-2">
              តារាងចំណាត់ថ្នាក់ប្រចាំខែផ្លូវការ
              <span class="px-2 py-0.5 rounded-full bg-blue-100/80 dark:bg-blue-400/15 text-blue-700 dark:text-blue-400 text-[10px] font-bold">
                ថ្នាក់ {{ selectedClassForScores }}
              </span>
            </h4>
            <p class="text-xs text-slate-600 dark:text-zinc-400 font-medium leading-relaxed mt-0.5">
              បោះពុម្ពតារាងចំណាត់ថ្នាក់សិស្សទាំងអស់ក្នុងថ្នាក់ {{ selectedClassForScores }} ជាទម្រង់ ២ ជួរឈរ (A4 Portrait ដូចទម្រង់ក្រសួង)
            </p>
          </div>
        </div>
        <a 
          :href="`/examinations/${selectedExamId || (examsList[0]?.id || 1)}/ranking-sheet?class=${selectedClassForScores || '7A'}`" 
          target="_blank"
          class="w-full sm:w-auto px-4 py-2.5 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-bold text-xs rounded-xl shadow-xs transition-colors inline-flex items-center justify-center gap-1.5 shrink-0"
        >
          <span>📜 បើកតារាងចំណាត់ថ្នាក់</span>
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
          </svg>
        </a>
      </div>

      <div v-if="scoreSheetStudents.length > 0" class="overflow-x-auto pt-1">
        <table class="w-full text-left text-xs">
          <thead>
            <tr class="bg-slate-50 dark:bg-white/[0.03] text-slate-600 dark:text-zinc-400 uppercase font-semibold text-[11px] tracking-wider border-b border-slate-200 dark:border-white/10">
              <th class="py-3 px-3.5 sm:px-4">អត្តលេខ</th>
              <th class="py-3 px-3.5 sm:px-4">ឈ្មោះសិស្ស</th>
              <th class="py-3 px-3.5 sm:px-4">ថ្នាក់</th>
              <th class="py-3 px-3.5 sm:px-4 text-right">សកម្មភាព</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-white/[0.06]">
            <tr v-for="st in displayedReportCardStudents" :key="st.student_id" class="hover:bg-slate-50/70 dark:hover:bg-white/[0.03] transition-colors">
              <td class="py-3 px-3.5 sm:px-4 font-mono font-bold text-slate-600 dark:text-zinc-400">{{ st.student_id_card }}</td>
              <td class="py-3 px-3.5 sm:px-4 font-bold text-slate-800 dark:text-zinc-100">{{ st.name }}</td>
              <td class="py-3 px-3.5 sm:px-4 font-bold text-blue-600 dark:text-blue-400">ថ្នាក់ {{ selectedClassForScores }}</td>
              <td class="py-3 px-3.5 sm:px-4 text-right">
                <a 
                  :href="`/examinations/${selectedExamId}/report-card/${st.student_id}`" 
                  target="_blank" 
                  class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-50 text-blue-600 dark:bg-blue-400/10 dark:text-blue-400 rounded-lg text-xs font-bold hover:bg-blue-100 dark:hover:bg-blue-400/20 transition whitespace-nowrap"
                >
                  🖨️ បោះពុម្ពព្រឹត្តិបត្រពិន្ទុ
                </a>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      <div v-else class="py-8 text-center text-slate-400 dark:text-zinc-500">
        សូមជ្រើសរើសការប្រឡង ដើម្បីបោះពុម្ពព្រឹត្តិបត្រពិន្ទុ។
      </div>
    </div>

    <!-- Modal: Create Exam Modal -->
    <div v-if="showCreateModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
      <div class="bg-white dark:bg-zinc-900 rounded-2xl w-full max-w-lg shadow-2xl border border-slate-100 dark:border-white/10 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-white/10 flex items-center justify-between bg-slate-50/50 dark:bg-white/[0.03]">
          <h3 class="font-bold text-slate-800 dark:text-zinc-100 text-base flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
            + បង្កើតសម័យប្រឡងថ្មី
          </h3>
          <button @click="showCreateModal = false" class="text-slate-400 dark:text-zinc-500 hover:text-slate-600 dark:text-zinc-400 text-lg">&times;</button>
        </div>

        <form @submit.prevent="submitCreateExam" class="p-6 space-y-4">
          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">ចំណងជើងការប្រឡង *</label>
            <input v-model="createForm.title" type="text" required placeholder="ឧ. ការប្រឡងឆមាសទី ១ ឆ្នាំ២០២៥-២០២៦" class="w-full px-3 py-2 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">ប្រភេទប្រឡង *</label>
              <select v-model="createForm.exam_type" required class="w-full px-3 py-2 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                <option value="ឆមាស">ប្រឡងឆមាស</option>
                <option value="ប្រចាំខែ">ប្រឡងប្រចាំខែ</option>
                <option value="ប្រចាំឆ្នាំ">ប្រឡងប្រចាំឆ្នាំ</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">ឆមាស *</label>
              <select v-model.number="createForm.semester" required class="w-full px-3 py-2 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                <option :value="1">ឆមាសទី ១</option>
                <option :value="2">ឆមាសទី ២</option>
              </select>
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">ឆ្នាំសិក្សា</label>
            <select v-model="createForm.academic_year_id" class="w-full px-3 py-2 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
              <option :value="null">-- ជ្រើសរើសឆ្នាំសិក្សា --</option>
              <option v-for="y in academicYearsList" :key="y.id" :value="y.id">{{ y.name }}</option>
            </select>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">កាលបរិច្ឆេទចាប់ផ្តើម</label>
              <input v-model="createForm.start_date" type="date" class="w-full px-3 py-2 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">កាលបរិច្ឆេទបញ្ចប់</label>
              <input v-model="createForm.end_date" type="date" class="w-full px-3 py-2 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
          </div>

          <div class="pt-2">
            <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-slate-700 dark:text-zinc-300">
              <input type="checkbox" v-model="createForm.is_published" class="w-4 h-4 text-blue-600 rounded">
              <span>ផ្សាយលទ្ធផលជាសាធារណៈ</span>
            </label>
          </div>

          <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-white/10">
            <button type="button" @click="showCreateModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 dark:bg-white/10 dark:text-zinc-300 rounded-xl text-xs font-semibold hover:bg-slate-200 dark:hover:bg-white/15">
              បោះបង់
            </button>
            <button type="submit" :disabled="isSubmitting" class="px-5 py-2 bg-blue-600 text-white rounded-xl text-xs font-bold hover:bg-blue-700 transition disabled:opacity-50">
              <span v-if="isSubmitting">កំពុងរក្សាទុក...</span>
              <span v-else>រក្សាទុកការប្រឡង</span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal: Edit Exam Modal -->
    <div v-if="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
      <div class="bg-white dark:bg-zinc-900 rounded-2xl w-full max-w-lg shadow-2xl border border-slate-100 dark:border-white/10 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-white/10 flex items-center justify-between bg-slate-50/50 dark:bg-white/[0.03]">
          <h3 class="font-bold text-slate-800 dark:text-zinc-100 text-base flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
            កែប្រែសម័យប្រឡង
          </h3>
          <button @click="showEditModal = false" class="text-slate-400 dark:text-zinc-500 hover:text-slate-600 dark:text-zinc-400 text-lg">&times;</button>
        </div>

        <form @submit.prevent="submitUpdateExam" class="p-6 space-y-4">
          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">ចំណងជើងការប្រឡង *</label>
            <input v-model="editForm.title" type="text" required class="w-full px-3 py-2 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">ប្រភេទប្រឡង *</label>
              <select v-model="editForm.exam_type" required class="w-full px-3 py-2 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                <option value="ឆមាស">ប្រឡងឆមាស</option>
                <option value="ប្រចាំខែ">ប្រឡងប្រចាំខែ</option>
                <option value="ប្រចាំឆ្នាំ">ប្រឡងប្រចាំឆ្នាំ</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">ឆមាស *</label>
              <select v-model.number="editForm.semester" required class="w-full px-3 py-2 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                <option :value="1">ឆមាសទី ១</option>
                <option :value="2">ឆមាសទី ២</option>
              </select>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">កាលបរិច្ឆេទចាប់ផ្តើម</label>
              <input v-model="editForm.start_date" type="date" class="w-full px-3 py-2 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">កាលបរិច្ឆេទបញ្ចប់</label>
              <input v-model="editForm.end_date" type="date" class="w-full px-3 py-2 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
          </div>

          <div class="pt-2">
            <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-slate-700 dark:text-zinc-300">
              <input type="checkbox" v-model="editForm.is_published" class="w-4 h-4 text-blue-600 rounded">
              <span>ផ្សាយលទ្ធផលជាសាធារណៈ</span>
            </label>
          </div>

          <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-white/10">
            <button type="button" @click="showEditModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 dark:bg-white/10 dark:text-zinc-300 rounded-xl text-xs font-semibold hover:bg-slate-200 dark:hover:bg-white/15">
              បោះបង់
            </button>
            <button type="submit" :disabled="isSubmitting" class="px-5 py-2 bg-blue-600 text-white rounded-xl text-xs font-bold hover:bg-blue-700 transition disabled:opacity-50">
              <span v-if="isSubmitting">កំពុងរក្សាទុក...</span>
              <span v-else>រក្សាទុកការកែប្រែ</span>
            </button>
          </div>
        </form>
      </div>
    </div>
    <!-- Modal: Import Excel / CSV Modal -->
    <div v-if="showImportModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
      <div class="bg-white dark:bg-zinc-900 rounded-2xl w-full max-w-2xl shadow-2xl border border-slate-100 dark:border-white/10 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-white/10 flex items-center justify-between bg-slate-50/50 dark:bg-white/[0.03]">
          <h3 class="font-bold text-slate-800 dark:text-zinc-100 text-base flex items-center gap-2">
            <span>📤</span>
            បញ្ចូលពិន្ទុតាម File (Import Scores from Excel / CSV)
          </h3>
          <button @click="showImportModal = false" class="text-slate-400 dark:text-zinc-500 hover:text-slate-600 dark:text-zinc-400 text-lg">&times;</button>
        </div>

        <div class="p-6 space-y-4">
          <div class="p-3 bg-blue-50 dark:bg-blue-400/10 border border-blue-200/60 dark:border-blue-400/20 rounded-xl text-xs text-blue-800 dark:text-blue-300 space-y-1">
            <p class="font-bold">💡 របៀបប្រើប្រាស់៖</p>
            <p>១. ទាញយក <strong>«គំរូ Excel»</strong> ដោយចុចប៊ូតុង "📥 គំរូ Excel" ជាមុនសិន។</p>
            <p>២. បំពេញពិន្ទុតាមមុខវិជ្ជានីមួយៗក្នុងកុំព្យូទ័ររបស់អ្នក រួចរក្សាទុកជា File CSV ឬ Excel។</p>
            <p>៣. ជ្រើសរើស File នោះមកបញ្ចូលទីនេះ ប្រព័ន្ធនឹងពិនិត្យផ្ទៀងផ្ទាត់ដោយស្វ័យប្រវត្តិ។</p>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">ជ្រើសរើស File CSV / Text</label>
            <input 
              type="file" 
              accept=".csv, .txt" 
              @change="handleFileUpload" 
              class="w-full px-3 py-2 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-xs focus:outline-none"
            />
          </div>

          <!-- Preview of parsed records -->
          <div v-if="importPreviewRows.length > 0" class="space-y-2">
            <div class="flex items-center justify-between text-xs">
              <span class="font-bold text-emerald-700 dark:text-emerald-400">✓ បានរកឃើញ {{ importPreviewRows.length }} ជួរសិស្ស</span>
              <span class="text-slate-500 dark:text-zinc-400 font-mono text-[11px]">{{ importPreviewColumns.length }} ជួរឈរមុខវិជ្ជា</span>
            </div>

            <div class="max-h-56 overflow-y-auto border border-slate-200 dark:border-white/10 rounded-xl">
              <table class="w-full text-left text-xs whitespace-nowrap">
                <thead class="bg-slate-50 dark:bg-zinc-800/90 text-slate-600 dark:text-zinc-400 sticky top-0">
                  <tr>
                    <th class="py-2 px-3">អត្តលេខ</th>
                    <th class="py-2 px-3">ឈ្មោះ</th>
                    <th v-for="col in importPreviewColumns.slice(0, 4)" :key="col" class="py-2 px-2 text-center">{{ col }}</th>
                    <th v-if="importPreviewColumns.length > 4" class="py-2 px-2 text-center text-slate-400 dark:text-zinc-500">...</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-white/[0.06]">
                  <tr v-for="(row, idx) in importPreviewRows.slice(0, 10)" :key="idx" class="hover:bg-slate-50 dark:hover:bg-white/[0.03]">
                    <td class="py-1.5 px-3 font-mono font-bold text-slate-700 dark:text-zinc-300">{{ row.student_id_card }}</td>
                    <td class="py-1.5 px-3 text-slate-800 dark:text-zinc-100">{{ row.name || '-' }}</td>
                    <td v-for="col in importPreviewColumns.slice(0, 4)" :key="col" class="py-1.5 px-2 text-center font-mono font-bold text-blue-600 dark:text-blue-400">
                      {{ row.scores[col] !== undefined ? row.scores[col] : '-' }}
                    </td>
                    <td v-if="importPreviewColumns.length > 4" class="py-1.5 px-2 text-center text-slate-400 dark:text-zinc-500">...</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <p v-if="importPreviewRows.length > 10" class="text-[11px] text-slate-400 dark:text-zinc-500 text-center italic">
              បង្ហាញតែ ១០ ជួរគំរូប៉ុណ្ណោះ (សរុប {{ importPreviewRows.length }} ជួរ)
            </p>
          </div>

          <div v-if="importError" class="p-3 bg-rose-50 dark:bg-rose-400/10 border border-rose-200 dark:border-rose-400/20 text-rose-700 dark:text-rose-300 text-xs rounded-xl font-medium">
            {{ importError }}
          </div>

          <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-white/10">
            <button 
              type="button" 
              @click="showImportModal = false" 
              class="px-4 py-2 bg-slate-100 text-slate-600 dark:bg-white/10 dark:text-zinc-300 rounded-xl text-xs font-semibold hover:bg-slate-200 dark:hover:bg-white/15"
            >
              បោះបង់
            </button>
            <button 
              type="button" 
              @click="submitImport" 
              :disabled="isImporting || importPreviewRows.length === 0" 
              class="px-5 py-2 bg-blue-600 text-white rounded-xl text-xs font-bold hover:bg-blue-700 transition disabled:opacity-50"
            >
              <span v-if="isImporting">កំពុងបញ្ចូល...</span>
              <span v-else>អនុវត្ត & រក្សាទុក</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted, onActivated } from 'vue';
import { useI18n } from 'vue-i18n';
import axios from 'axios';
import * as XLSX from 'xlsx';
import PageHeader from '../components/PageHeader.vue';
import TabNav from '../components/TabNav.vue';
import StatCard from '../components/StatCard.vue';
import FilterBar from '../components/FilterBar.vue';
import DataTable from '../components/DataTable.vue';
import { sortClassesNaturally } from '../utils/classSort';

const { t } = useI18n();

// User Role Resolution
const currentUser = ref(window.__INITIAL_USER__ || {});
const userRole = computed(() => {
  if (currentUser.value?.is_super_admin) return 'admin';
  const r = (currentUser.value?.role || '').toLowerCase();
  if (r.includes('admin')) return 'admin';
  if (r.includes('teacher') || r.includes('គ្រូ')) return 'teacher';
  return 'student';
});

const isAdmin = computed(() => userRole.value === 'admin');
const isTeacher = computed(() => userRole.value === 'teacher');
const isStudent = computed(() => userRole.value === 'student');

const canManageExams = computed(() => isAdmin.value);
const canEnterScores = computed(() => isAdmin.value || isTeacher.value);

const availableTabs = computed(() => {
  if (isStudent.value) {
    return [
      { id: 'report_cards', label: 'បណ្ណសម្គាល់លទ្ធផលសិក្សា (Report Card)', icon: 'fa-solid fa-id-card' },
      { id: 'exams', label: 'កាលវិភាគសម័យប្រឡង', icon: 'fa-solid fa-clipboard-list' },
      { id: 'matrix', label: 'តារាងចំណាត់ថ្នាក់រួម', icon: 'fa-solid fa-table-cells-large' }
    ];
  }
  if (isTeacher.value) {
    return [
      { id: 'scores', label: t('examinations.enterScores'), icon: 'fa-solid fa-pen-to-square' },
      { id: 'exams', label: t('examinations.examList'), icon: 'fa-solid fa-clipboard-list' },
      { id: 'matrix', label: 'តារាងពិន្ទុរួម', icon: 'fa-solid fa-table-cells-large' },
      { id: 'report_cards', label: t('examinations.reportCard'), icon: 'fa-solid fa-id-card' }
    ];
  }
  return [
    { id: 'exams', label: t('examinations.examList'), icon: 'fa-solid fa-clipboard-list' },
    { id: 'scores', label: t('examinations.enterScores'), icon: 'fa-solid fa-pen-to-square' },
    { id: 'matrix', label: 'តារាងពិន្ទុរួម', icon: 'fa-solid fa-table-cells-large' },
    { id: 'report_cards', label: t('examinations.reportCard'), icon: 'fa-solid fa-id-card' }
  ];
});

const activeTab = ref(isStudent.value ? 'report_cards' : (isTeacher.value ? 'scores' : 'exams'));
const examTypeFilter = ref('');

const examsList = ref([]);
const classesList = ref([]);
const subjectsList = ref([]);
const academicYearsList = ref([]);
const isLoadingExams = ref(true);

// Hydrate from localStorage cache
try {
  const cached = localStorage.getItem('pdt_cached_exams');
  if (cached) {
    const d = JSON.parse(cached);
    if (d.examinations && d.examinations.length) {
      examsList.value = d.examinations;
      isLoadingExams.value = false;
    }
    if (d.classes) classesList.value = sortClassesNaturally(d.classes);
    if (d.subjects) subjectsList.value = d.subjects;
    if (d.academicYears) academicYearsList.value = d.academicYears;
  }
} catch (e) {}

const showCreateModal = ref(false);
const showEditModal = ref(false);
const selectedExam = ref(null);
const isSubmitting = ref(false);

const selectedExamId = ref('');
const selectedClassForScores = ref(currentUser.value?.student_grade || '7A');
const selectedSubjectForScores = ref('');
const scoreSheetStudents = ref([]);
const scoresMap = ref({});
const isLoadingScores = ref(false);
const isSavingScores = ref(false);

const displayedReportCardStudents = computed(() => {
  if (isStudent.value) {
    const studentId = currentUser.value?.student_id;
    if (studentId) {
      const match = scoreSheetStudents.value.filter(st => st.student_id === studentId);
      if (match.length > 0) return match;
    }
  }
  return scoreSheetStudents.value;
});

// Matrix State
const selectedMatrixExamId = ref('');
const selectedMatrixClass = ref(currentUser.value?.student_grade || '7A');
const matrixSubjects = ref([]);
const matrixStudents = ref([]);
const matrixData = ref({});
const matrixStats = ref(null);
const isLoadingMatrix = ref(false);
const isSavingMatrix = ref(false);
const matrixSearch = ref('');
const showStudentIdInMatrix = ref(false);

// Import Modal State
const showImportModal = ref(false);
const isImporting = ref(false);
const importPreviewRows = ref([]);
const importPreviewColumns = ref([]);
const importError = ref('');

const createForm = ref({
  title: '',
  exam_type: 'ឆមាស',
  semester: 1,
  academic_year_id: null,
  start_date: '',
  end_date: '',
  is_published: false,
});

const editForm = ref({
  title: '',
  exam_type: 'ឆមាស',
  semester: 1,
  start_date: '',
  end_date: '',
  is_published: false,
});

const fetchExams = async () => {
  if (examsList.value.length === 0) {
    isLoadingExams.value = true;
  }
  try {
    const demoMode = localStorage.getItem('pdt_demo_mode') || '0';
    const res = await axios.get('/api/examinations', {
      params: { demo_mode: demoMode, _t: Date.now() }
    });
    examsList.value = res.data.examinations || [];
    classesList.value = sortClassesNaturally(res.data.classes || []);
    subjectsList.value = res.data.subjects || [];
    academicYearsList.value = res.data.academicYears || [];
    try {
      localStorage.setItem('pdt_cached_exams', JSON.stringify(res.data));
    } catch (e) {}
    if (!selectedExamId.value && examsList.value.length > 0) {
      selectedExamId.value = examsList.value[0].id;
    }
    if (!selectedMatrixExamId.value && examsList.value.length > 0) {
      selectedMatrixExamId.value = examsList.value[0].id;
    }
    if (!selectedClassForScores.value && classesList.value.length > 0) {
      selectedClassForScores.value = currentUser.value?.student_grade || (classesList.value.includes('7A') ? '7A' : classesList.value[0]);
    }
    if (!selectedMatrixClass.value && classesList.value.length > 0) {
      selectedMatrixClass.value = currentUser.value?.student_grade || (classesList.value.includes('7A') ? '7A' : classesList.value[0]);
    }
    if (!selectedSubjectForScores.value && subjectsList.value.length > 0) {
      selectedSubjectForScores.value = subjectsList.value[0].id;
    }
    if (activeTab.value === 'matrix') {
      await loadMatrixSheet();
    } else if (activeTab.value === 'scores' || activeTab.value === 'report_cards') {
      await loadScoreSheet();
    }
  } catch (err) {
    console.error('Failed to fetch exams:', err);
  } finally {
    isLoadingExams.value = false;
  }
};

onMounted(() => {
  fetchExams();
});

onActivated(() => {
  fetchExams();
});

watch(activeTab, (tab) => {
  if (tab === 'matrix') {
    loadMatrixSheet();
  } else if (tab === 'scores' || tab === 'report_cards') {
    loadScoreSheet();
  }
});

watch([selectedMatrixExamId, selectedMatrixClass], () => {
  if (selectedMatrixExamId.value && selectedMatrixClass.value) {
    loadMatrixSheet();
  }
});

watch([selectedExamId, selectedClassForScores, selectedSubjectForScores], () => {
  if (selectedExamId.value && selectedClassForScores.value && selectedSubjectForScores.value) {
    loadScoreSheet();
  }
});

const groupedClasses = computed(() => {
  const groups = {};
  classesList.value.forEach(c => {
    const match = c.match(/^(\d+)/);
    const grade = match ? match[1] : 'ផ្សេងៗ';
    if (!groups[grade]) groups[grade] = [];
    groups[grade].push(c);
  });
  return groups;
});

const filteredExams = computed(() => {
  return examsList.value.filter(ex => {
    return !examTypeFilter.value || ex.exam_type === examTypeFilter.value;
  });
});

const totalScoresCount = computed(() => {
  return examsList.value.reduce((a, ex) => a + (Number(ex.scores_count) || 0), 0);
});

const computedPassRate = computed(() => {
  if (matrixStats.value && matrixStats.value.pass_rate !== undefined) {
    return matrixStats.value.pass_rate + '% ជាប់';
  }
  return matrixStats.value ? '0% ជាប់' : '-';
});

const currentSubjectMaxScore = computed(() => {
  const sub = subjectsList.value.find(s => s.id == selectedSubjectForScores.value);
  if (!sub) return 100;
  // If class-specific override exists
  if (sub.class_configs && selectedClassForScores.value) {
    const cls = selectedClassForScores.value;
    const grade = cls.replace(/[A-Za-z]/g, '');
    if (sub.class_configs[cls]?.max_score) return Number(sub.class_configs[cls].max_score);
    if (sub.class_configs[cls]?.credit) return Number(sub.class_configs[cls].credit) * 50;
    if (sub.class_configs[grade]?.max_score) return Number(sub.class_configs[grade].max_score);
    if (sub.class_configs[grade]?.credit) return Number(sub.class_configs[grade].credit) * 50;
  }
  return sub.max_score ? Number(sub.max_score) : (sub.credit ? Number(sub.credit) * 50 : 50);
});

const examTypeLabel = (type) => {
  const v = String(type || '').trim();
  if (['monthly', 'ប្រចាំខែ'].includes(v)) return 'ប្រឡងប្រចាំខែ';
  if (['semester', 'ឆមាស'].includes(v)) return 'ប្រឡងឆមាស';
  if (['final', 'annual', 'ប្រចាំឆ្នាំ'].includes(v)) return 'ប្រឡងប្រចាំឆ្នាំ';
  return v || '-';
};

const examTypeClass = (type) => {
  const base = 'whitespace-nowrap text-xs font-medium px-2.5 py-1 rounded-lg border inline-block ';
  const v = String(type || '').trim();
  if (['monthly', 'ប្រចាំខែ'].includes(v)) return base + 'bg-blue-500/10 text-blue-700 border-blue-500/20 dark:bg-blue-400/15 dark:text-blue-400 dark:border-blue-400/20';
  if (['semester', 'ឆមាស'].includes(v)) return base + 'bg-indigo-500/10 text-indigo-700 border-indigo-500/20 dark:bg-indigo-400/15 dark:text-indigo-400 dark:border-indigo-400/20';
  if (['final', 'annual', 'ប្រចាំឆ្នាំ'].includes(v)) return base + 'bg-emerald-500/10 text-emerald-700 border-emerald-500/20 dark:bg-emerald-400/15 dark:text-emerald-400 dark:border-emerald-400/20';
  return base + 'bg-zinc-500/10 text-zinc-600 border-zinc-500/20 dark:bg-white/10 dark:text-zinc-300 dark:border-white/10';
};

// 1. និទ្ទេសតាមមុខវិជ្ជា (Subject Score Grade based on % of max_score)
// MoEYS Standard: A: 90-100%, B: 80-89.99%, C: 70-79.99%, D: 60-69.99%, E: 50-59.99%, F: <50%
const gradeLetterForSubject = (score, max = null) => {
  if (score === undefined || score === null || score === '' || isNaN(Number(score))) return '-';
  const num = Number(score);
  const scaleMax = (max !== null && Number(max) > 0) ? Number(max) : (currentSubjectMaxScore.value || 100);
  const pct = (num / scaleMax) * 100.0;
  if (pct >= 90.0) return 'A';
  if (pct >= 80.0) return 'B';
  if (pct >= 70.0) return 'C';
  if (pct >= 60.0) return 'D';
  if (pct >= 50.0) return 'E';
  return 'F';
};

// 2. និទ្ទេសតាមមធ្យមភាគសរុប (Overall Average Grade, Max: 50.0)
// មធ្យមភាគ = ពិន្ទុសរុប / ក្រេឌីតសរុប (កម្រិតអតិបរមា 50 ពិន្ទុ)
// 45.0 - 50.0 => A (ល្អប្រសើរ)
// 40.0 - 44.9 => B (ល្អណាស់)
// 35.0 - 39.9 => C (ល្អ)
// 30.0 - 34.9 => D (ល្អបង្គួរ)
// 25.0 - 29.9 => E (មធ្យម / ជាប់)
// < 25.0      => F (ធ្លាក់)
const gradeLetterForAverage = (avg) => {
  if (avg === undefined || avg === null || avg === '' || avg === '-' || isNaN(Number(avg))) return '-';
  const num = Number(avg);
  if (num >= 45.0) return 'A';
  if (num >= 40.0) return 'B';
  if (num >= 35.0) return 'C';
  if (num >= 30.0) return 'D';
  if (num >= 25.0) return 'E';
  return 'F';
};

// General helper
const gradeLetterFor = (score, max = null) => {
  if (activeTab.value === 'matrix') {
    return gradeLetterForAverage(score);
  }
  return gradeLetterForSubject(score, max);
};

const openScoresForExam = (ex) => {
  selectedExamId.value = ex.id;
  activeTab.value = 'scores';
  loadScoreSheet();
};

const loadScoreSheet = async () => {
  if (!selectedClassForScores.value) {
    selectedClassForScores.value = '7A';
  }
  if (!selectedExamId.value && examsList.value.length > 0) {
    selectedExamId.value = examsList.value[0].id;
  }
  if (!selectedSubjectForScores.value && subjectsList.value.length > 0) {
    selectedSubjectForScores.value = subjectsList.value[0].id;
  }
  const examId = selectedExamId.value || (examsList.value[0]?.id || 1);
  isLoadingScores.value = true;
  try {
    const demoMode = localStorage.getItem('pdt_demo_mode') || '0';
    const res = await axios.get(`/api/examinations/${examId}/scores`, {
      params: {
        class: selectedClassForScores.value,
        subject_id: selectedSubjectForScores.value,
        demo_mode: demoMode,
        _t: Date.now()
      }
    });
    const list = res.data.students || [];
    scoreSheetStudents.value = [...list].sort((a, b) => {
      const nameA = a.name || a.name_khmer || '';
      const nameB = b.name || b.name_khmer || '';
      const cmp = nameA.localeCompare(nameB, 'km');
      if (cmp !== 0) return cmp;
      return (a.student_id_card || '').localeCompare(b.student_id_card || '', undefined, { numeric: true, sensitivity: 'base' });
    });
    scoresMap.value = {};
    scoreSheetStudents.value.forEach(st => {
      scoresMap.value[st.student_id] = st.score !== null ? st.score : '';
    });
  } catch (err) {
    console.error('Failed to load scores:', err);
  } finally {
    isLoadingScores.value = false;
  }
};

const submitSaveScores = async () => {
  if (!selectedExamId.value || !selectedClassForScores.value || !selectedSubjectForScores.value) {
    alert('សូមជ្រើសរើស សម័យប្រឡង ថ្នាក់រៀន និងមុខវិជ្ជាជាមុនសិន!');
    return;
  }
  isSavingScores.value = true;
  try {
    const res = await axios.post(`/api/examinations/${selectedExamId.value}/scores`, {
      class_name: selectedClassForScores.value,
      course_subject_id: selectedSubjectForScores.value,
      scores: scoresMap.value,
      max_score: 100,
    });
    alert(res.data.message || 'បានរក្សាទុកពិន្ទុដោយជោគជ័យ!');
    await fetchExams();
  } catch (err) {
    alert(err.response?.data?.message || 'មានបញ្ហាក្នុងការរក្សាទុកពិន្ទុ!');
  } finally {
    isSavingScores.value = false;
  }
};

const exportSingleSubjectExcel = () => {
  if (scoreSheetStudents.value.length === 0) return;
  const exam = examsList.value.find(e => e.id == selectedExamId.value);
  const examTitle = exam ? exam.title : 'Exam';
  const sub = subjectsList.value.find(s => s.id == selectedSubjectForScores.value);
  const subName = sub ? sub.name : 'Subject';
  const maxScore = sub?.max_score || 100;

  const headers = ['ល.រ', 'អត្តលេខ', 'ឈ្មោះសិស្ស', 'ភេទ', 'ថ្នាក់រៀន', 'មុខវិជ្ជា', 'ពិន្ទុទទួលបាន', 'ពិន្ទុពេញ', 'និទ្ទេស', 'លទ្ធផល'];
  const rows = scoreSheetStudents.value.map((st, idx) => {
    const scoreVal = scoresMap.value[st.student_id];
    let grade = '-';
    let result = '-';
    if (scoreVal !== undefined && scoreVal !== null && scoreVal !== '') {
      const num = Number(scoreVal);
      grade = gradeLetterForSubject(num, maxScore);
      result = (num >= (maxScore * 0.5)) ? 'ជាប់' : 'ធ្លាក់';
    }
    return [
      idx + 1,
      st.id_card || st.student_id,
      st.name,
      st.gender,
      selectedClassForScores.value,
      subName,
      (scoreVal !== undefined && scoreVal !== null && scoreVal !== '') ? Number(scoreVal) : '-',
      maxScore,
      grade,
      result
    ];
  });

  const wb = XLSX.utils.book_new();
  const ws = XLSX.utils.aoa_to_sheet([headers, ...rows]);
  ws['!cols'] = [
    { wch: 6 },
    { wch: 14 },
    { wch: 25 },
    { wch: 8 },
    { wch: 10 },
    { wch: 22 },
    { wch: 14 },
    { wch: 10 },
    { wch: 10 },
    { wch: 12 }
  ];
  XLSX.utils.book_append_sheet(wb, ws, 'ពិន្ទុប្រឡង');
  const filename = `ពិន្ទុ_${subName}_ថ្នាក់${selectedClassForScores.value}_${examTitle}.xlsx`;
  XLSX.writeFile(wb, filename);
  alert(`បានទាញយកឯកសារ Excel (${filename}) ដោយជោគជ័យ!`);
};

// --- MATRIX SHEET OPERATIONS ---
const loadMatrixSheet = async () => {
  if (!selectedMatrixClass.value) {
    selectedMatrixClass.value = '7A';
  }
  if (!selectedMatrixExamId.value && examsList.value.length > 0) {
    selectedMatrixExamId.value = examsList.value[0].id;
  }
  const examId = selectedMatrixExamId.value || (examsList.value[0]?.id || 1);
  isLoadingMatrix.value = true;
  try {
    const demoMode = localStorage.getItem('pdt_demo_mode') || '0';
    const res = await axios.get(`/api/examinations/${examId}/matrix-scores`, {
      params: { 
        class: selectedMatrixClass.value,
        demo_mode: demoMode,
        _t: Date.now()
      }
    });
    matrixSubjects.value = res.data.subjects || [];
    const rawList = res.data.students || [];
    matrixStudents.value = [...rawList].sort((a, b) => {
      const nameA = a.name || a.name_khmer || '';
      const nameB = b.name || b.name_khmer || '';
      const cmp = nameA.localeCompare(nameB, 'km');
      if (cmp !== 0) return cmp;
      return (a.student_id_card || '').localeCompare(b.student_id_card || '', undefined, { numeric: true, sensitivity: 'base' });
    });
    matrixStats.value = res.data.stats || null;

    const dataObj = {};
    matrixStudents.value.forEach(st => {
      dataObj[st.student_id] = {};
      matrixSubjects.value.forEach(sub => {
        dataObj[st.student_id][sub.id] = st.scores[sub.id] !== null && st.scores[sub.id] !== undefined ? st.scores[sub.id] : '';
      });
    });
    matrixData.value = dataObj;
  } catch (err) {
    console.error('Failed to load matrix scores:', err);
  } finally {
    isLoadingMatrix.value = false;
  }
};

// MoEYS Standard: 1 Credit = 50 Max Points.
// Total score is the direct sum of raw scores (Max: 750 points for 15 total credits)
const calculateStudentTotal = (studentId) => {
  const scoresObj = matrixData.value[studentId];
  if (!scoresObj) return '-';
  let totalScore = 0;
  let count = 0;
  matrixSubjects.value.forEach(sub => {
    const val = scoresObj[sub.id];
    if (val !== undefined && val !== null && val !== '') {
      totalScore += Number(val);
      count++;
    }
  });
  return count > 0 ? Number(totalScore.toFixed(2)) : '-';
};

// MoEYS Standard: average_score = total_score / total_credits (Max: 50.00 scale)
const calculateStudentAverage = (studentId) => {
  const scoresObj = matrixData.value[studentId];
  if (!scoresObj) return '-';
  let totalScore = 0;
  let totalCredits = 0;
  let count = 0;
  matrixSubjects.value.forEach(sub => {
    const val = scoresObj[sub.id];
    if (val !== undefined && val !== null && val !== '') {
      const raw = Number(val);
      const cr = Number(sub.credit || 1);
      totalScore += raw;
      totalCredits += cr;
      count++;
    }
  });
  if (count === 0 || totalCredits === 0) return '-';
  const avg = totalScore / totalCredits;
  return Number(avg.toFixed(2));
};

const liveRankMap = computed(() => {
  const list = matrixStudents.value.map(st => {
    const avg = calculateStudentAverage(st.student_id);
    return {
      student_id: st.student_id,
      average: avg === '-' ? -1 : Number(avg),
    };
  });
  list.sort((a, b) => b.average - a.average);

  const ranks = {};
  let currentRank = 1;
  list.forEach((item, index) => {
    if (item.average < 0) {
      ranks[item.student_id] = '-';
      return;
    }
    if (index > 0 && item.average < list[index - 1].average) {
      currentRank = index + 1;
    }
    ranks[item.student_id] = currentRank;
  });
  return ranks;
});

const calculateStudentRank = (studentId) => {
  return liveRankMap.value[studentId] ?? '-';
};

const filteredMatrixStudents = computed(() => {
  let list = matrixStudents.value || [];
  if (matrixSearch.value) {
    const s = matrixSearch.value.toLowerCase().trim();
    list = list.filter(st => {
      return (st.name && st.name.toLowerCase().includes(s)) ||
             (st.student_id_card && st.student_id_card.toLowerCase().includes(s));
    });
  }
  return [...list].sort((a, b) => {
    const nameA = a.name || a.name_khmer || '';
    const nameB = b.name || b.name_khmer || '';
    const cmp = nameA.localeCompare(nameB, 'km');
    if (cmp !== 0) return cmp;
    return (a.student_id_card || '').localeCompare(b.student_id_card || '', undefined, { numeric: true, sensitivity: 'base' });
  });
});

const submitSaveMatrix = async () => {
  if (!selectedMatrixExamId.value || !selectedMatrixClass.value) {
    alert('សូមជ្រើសរើស សម័យប្រឡង និងថ្នាក់រៀនជាមុនសិន!');
    return;
  }
  isSavingMatrix.value = true;
  try {
    const res = await axios.post(`/api/examinations/${selectedMatrixExamId.value}/matrix-scores`, {
      class_name: selectedMatrixClass.value,
      matrix: matrixData.value
    });
    alert(res.data.message || 'បានរក្សាទុកតារាងពិន្ទុរួមដោយជោគជ័យ!');
    await loadMatrixSheet();
    await fetchExams();
  } catch (err) {
    alert(err.response?.data?.message || 'មានបញ្ហាក្នុងការរក្សាទុកតារាងពិន្ទុ!');
  } finally {
    isSavingMatrix.value = false;
  }
};

const exportMatrixToExcel = () => {
  if (matrixStudents.value.length === 0) {
    alert('សូមជ្រើសរើស សម័យប្រឡង និងថ្នាក់រៀនដែលមានសិស្សដើម្បីទាញយកពិន្ទុ!');
    return;
  }
  const exam = examsList.value.find(e => e.id == selectedMatrixExamId.value);
  const examTitle = exam ? exam.title.replace(/[\/\\?%*:|"<>]/g, '_') : 'Exam';

  const wb = XLSX.utils.book_new();

  // --- SHEET 1: Master Score Sheet (តារាងពិន្ទុរួម) ---
  const matrixHeaders = [
    'ល.រ',
    'ឈ្មោះសិស្ស',
    'ភេទ',
    'ថ្នាក់រៀន',
    ...matrixSubjects.value.map(s => `${s.name} (${s.code}${s.max_score ? ` [${s.max_score}pt]` : ''})`),
    'ពិន្ទុសរុប',
    'មធ្យមភាគ',
    'និទ្ទេស',
    'ចំណាត់ថ្នាក់'
  ];

  const matrixRows = matrixStudents.value.map((st, idx) => {
    const scores = matrixSubjects.value.map(s => {
      const val = matrixData.value[st.student_id]?.[s.id];
      return val !== undefined && val !== null && val !== '' ? Number(val) : '-';
    });
    const total = calculateStudentTotal(st.student_id);
    const avg = calculateStudentAverage(st.student_id);
    const grade = gradeLetterForAverage(avg);
    const rank = calculateStudentRank(st.student_id);

    return [
      idx + 1,
      st.name,
      st.gender,
      selectedMatrixClass.value,
      ...scores,
      total,
      avg,
      grade,
      rank
    ];
  });

  const wsMatrix = XLSX.utils.aoa_to_sheet([matrixHeaders, ...matrixRows]);
  
  // Set clean column widths for Matrix Sheet
  const matrixCols = [
    { wch: 6 },   // No
    { wch: 25 },  // Student Name
    { wch: 8 },   // Gender
    { wch: 10 },  // Class
    ...matrixSubjects.value.map(s => ({ wch: Math.max(s.name.length + 4, 16) })),
    { wch: 12 },  // Total
    { wch: 12 },  // Avg
    { wch: 10 },  // Grade
    { wch: 14 }   // Rank
  ];
  wsMatrix['!cols'] = matrixCols;
  XLSX.utils.book_append_sheet(wb, wsMatrix, 'តារាងពិន្ទុរួមប្រចាំថ្នាក់');

  // --- SHEET 2: Individual Student Scores List (ពិន្ទុសិស្សលម្អិតតាមមុខវិជ្ជា) ---
  // Specially designed for students/parents to lookup: Student Name, Subject Name, Score, Max, Grade, Result
  const detailHeaders = [
    'ល.រ',
    'ឈ្មោះសិស្ស',
    'ភេទ',
    'ថ្នាក់រៀន',
    'ឈ្មោះមុខវិជ្ជា',
    'កូដមុខវិជ្ជា',
    'ពិន្ទុទទួលបាន',
    'ពិន្ទុពេញ',
    'និទ្ទេស',
    'លទ្ធផល'
  ];

  const detailRows = [];
  let counter = 1;
  matrixStudents.value.forEach(st => {
    matrixSubjects.value.forEach(s => {
      const scoreVal = matrixData.value[st.student_id]?.[s.id];
      const maxScore = s.max_score || 100;
      let grade = '-';
      let result = '-';
      if (scoreVal !== undefined && scoreVal !== null && scoreVal !== '') {
        const num = Number(scoreVal);
        grade = gradeLetterForSubject(num, maxScore);
        result = (num >= (maxScore * 0.5)) ? 'ជាប់' : 'ធ្លាក់';
      }

      detailRows.push([
        counter++,
        st.name,
        st.gender,
        selectedMatrixClass.value,
        s.name,
        s.code || '',
        (scoreVal !== undefined && scoreVal !== null && scoreVal !== '') ? Number(scoreVal) : '-',
        maxScore,
        grade,
        result
      ]);
    });
  });

  const wsDetail = XLSX.utils.aoa_to_sheet([detailHeaders, ...detailRows]);
  wsDetail['!cols'] = [
    { wch: 6 },   // No
    { wch: 25 },  // Student Name
    { wch: 8 },   // Gender
    { wch: 10 },  // Class
    { wch: 22 },  // Subject Name
    { wch: 12 },  // Code
    { wch: 14 },  // Score
    { wch: 10 },  // Max Score
    { wch: 10 },  // Grade
    { wch: 12 }   // Result (ជាប់/ធ្លាក់)
  ];
  XLSX.utils.book_append_sheet(wb, wsDetail, 'ពិន្ទុសិស្សលម្អិតតាមមុខវិជ្ជា');

  // Save as modern .xlsx workbook
  const filename = `តារាងពិន្ទុ_ថ្នាក់${selectedMatrixClass.value}_${examTitle}.xlsx`;
  XLSX.writeFile(wb, filename);
  alert(`បានទាញយកឯកសារ Excel (${filename}) ដោយជោគជ័យ!`);
};

const downloadMatrixTemplate = () => {
  if (matrixStudents.value.length === 0) {
    alert('សូមជ្រើសរើស សម័យប្រឡង និងថ្នាក់រៀនជាមុនសិន!');
    return;
  }
  const headers = [
    'ល.រ',
    'ឈ្មោះសិស្ស',
    'ភេទ',
    'ថ្នាក់',
    ...matrixSubjects.value.map(s => s.code || s.id)
  ];

  const rows = matrixStudents.value.map((st, idx) => {
    const emptyScores = matrixSubjects.value.map(() => '');
    return [
      idx + 1,
      st.name,
      st.gender,
      selectedMatrixClass.value,
      ...emptyScores
    ];
  });

  const wb = XLSX.utils.book_new();
  const ws = XLSX.utils.aoa_to_sheet([headers, ...rows]);
  ws['!cols'] = [
    { wch: 6 },
    { wch: 25 },
    { wch: 8 },
    { wch: 10 },
    ...matrixSubjects.value.map(() => ({ wch: 12 }))
  ];
  XLSX.utils.book_append_sheet(wb, ws, 'គំរូបញ្ចូលពិន្ទុ');
  XLSX.writeFile(wb, `គំរូបញ្ចូលពិន្ទុ_ថ្នាក់${selectedMatrixClass.value}.xlsx`);
};

const openImportModal = () => {
  importPreviewRows.value = [];
  importPreviewColumns.value = [];
  importError.value = '';
  showImportModal.value = true;
};

const handleFileUpload = (e) => {
  const file = e.target.files[0];
  if (!file) return;
  importError.value = '';
  importPreviewRows.value = [];
  importPreviewColumns.value = [];

  const reader = new FileReader();
  reader.onload = (evt) => {
    try {
      const text = evt.target.result;
      const lines = text.split(/\r\n|\n/).filter(line => line.trim().length > 0);
      if (lines.length < 2) {
        importError.value = 'File គ្មានទិន្នន័យ ឬខ្វះជួរ Header!';
        return;
      }

      const headerLine = lines[0].replace(/^\uFEFF/, '');
      const rawHeaders = headerLine.split(',').map(h => h.trim().replace(/^["']|["']$/g, ''));
      
      const standardCols = ['ល.រ', 'no', 'student_id_card', 'អត្តលេខ', 'name', 'ឈ្មោះ', 'ឈ្មោះសិស្ស', 'gender', 'ភេទ', 'grade', 'class', 'ថ្នាក់', 'ពិន្ទុសរុប', 'total', 'មធ្យមភាគ', 'average', 'avg', 'និទ្ទេស', 'grade_letter', 'ចំណាត់ថ្នាក់', 'rank'];
      
      const subjectCols = [];
      const colIndexMap = {};

      rawHeaders.forEach((col, idx) => {
        const cleanCol = col.toLowerCase();
        if (!standardCols.includes(cleanCol)) {
          let codeOrId = col;
          const matchCode = col.match(/\(([^)]+)\)/);
          if (matchCode) {
            codeOrId = matchCode[1].trim();
          }
          subjectCols.push(codeOrId);
          colIndexMap[idx] = codeOrId;
        }
      });

      importPreviewColumns.value = subjectCols;

      const parsedRows = [];
      for (let i = 1; i < lines.length; i++) {
        const parts = lines[i].split(',').map(p => p.trim().replace(/^["']|["']$/g, ''));
        if (parts.length < 2) continue;

        let idCard = '';
        let name = '';
        if (parts[0] && parts[0].startsWith('STU-')) {
          idCard = parts[0];
          name = parts[1] || '';
        } else if (parts[1] && parts[1].startsWith('STU-')) {
          idCard = parts[1];
          name = parts[2] || '';
        } else if (isNaN(parts[1]) && parts[1] && parts[1].length > 0) {
          idCard = '';
          name = parts[1];
        } else {
          name = parts[0] || '';
        }

        const scores = {};
        Object.keys(colIndexMap).forEach(colIdx => {
          const subKey = colIndexMap[colIdx];
          const val = parts[colIdx];
          if (val !== undefined && val !== '' && !isNaN(val)) {
            scores[subKey] = Number(val);
          }
        });

        parsedRows.push({
          student_id_card: idCard,
          name: name,
          scores: scores
        });
      }

      importPreviewRows.value = parsedRows;
    } catch (err) {
      console.error(err);
      importError.value = 'មានបញ្ហាក្នុងការអាន File សូមពិនិត្យទម្រង់ CSV ឡើងវិញ!';
    }
  };
  reader.readAsText(file);
};

const submitImport = async () => {
  if (importPreviewRows.value.length === 0 || !selectedMatrixExamId.value || !selectedMatrixClass.value) {
    alert('គ្មានទិន្នន័យសម្រាប់បញ្ចូល!');
    return;
  }
  isImporting.value = true;
  try {
    const res = await axios.post(`/api/examinations/${selectedMatrixExamId.value}/import-scores`, {
      class_name: selectedMatrixClass.value,
      rows: importPreviewRows.value
    });
    alert(res.data.message || 'បានបញ្ចូលទិន្នន័យដោយជោគជ័យ!');
    showImportModal.value = false;
    await loadMatrixSheet();
  } catch (err) {
    alert(err.response?.data?.message || 'មានបញ្ហាក្នុងការបញ្ចូលទិន្នន័យ!');
  } finally {
    isImporting.value = false;
  }
};

const printMatrixSheet = () => window.print();

const openCreateModal = () => {
  createForm.value = {
    title: '',
    exam_type: 'ឆមាស',
    semester: 1,
    academic_year_id: academicYearsList.value[0]?.id || null,
    start_date: new Date().toISOString().slice(0, 10),
    end_date: new Date(Date.now() + 7 * 86400000).toISOString().slice(0, 10),
    is_published: false,
  };
  showCreateModal.value = true;
};

const openEditModal = (ex) => {
  selectedExam.value = ex;
  editForm.value = {
    title: ex.title,
    exam_type: ex.exam_type || 'ឆមាស',
    semester: ex.semester || 1,
    start_date: ex.start_date || '',
    end_date: ex.end_date || '',
    is_published: ex.is_published,
  };
  showEditModal.value = true;
};

const submitCreateExam = async () => {
  isSubmitting.value = true;
  try {
    const res = await axios.post('/api/examinations', createForm.value);
    showCreateModal.value = false;
    alert(res.data.message || 'បានបង្កើតសម័យប្រឡងជោគជ័យ!');
    await fetchExams();
  } catch (err) {
    alert(err.response?.data?.message || 'មានបញ្ហាក្នុងការបង្កើតសម័យប្រឡង!');
  } finally {
    isSubmitting.value = false;
  }
};

const submitUpdateExam = async () => {
  if (!selectedExam.value) return;
  isSubmitting.value = true;
  try {
    const res = await axios.put(`/api/examinations/${selectedExam.value.id}`, editForm.value);
    showEditModal.value = false;
    alert(res.data.message || 'បានកែប្រែសម័យប្រឡងជោគជ័យ!');
    await fetchExams();
  } catch (err) {
    alert(err.response?.data?.message || 'មានបញ្ហាក្នុងការកែប្រែសម័យប្រឡង!');
  } finally {
    isSubmitting.value = false;
  }
};

const handleDelete = async (ex) => {
  if (!confirm(`តើអ្នកពិតជាចង់លុបសម័យប្រឡង "${ex.title}" និងពិន្ទុដែលពាក់ព័ន្ធទាំងអស់មែនទេ?`)) return;
  try {
    const res = await axios.delete(`/api/examinations/${ex.id}`);
    alert(res.data.message || 'បានលុបសម័យប្រឡងដោយជោគជ័យ!');
    await fetchExams();
  } catch (err) {
    alert(err.response?.data?.message || 'មិនអាចលុបសម័យប្រឡងបានទេ!');
  }
};

const handlePrint = () => window.print();

const handleExport = () => {
  if (examsList.value.length === 0) {
    alert('មិនទាន់មានបញ្ជីការប្រឡងសម្រាប់ទាញយកទេ!');
    return;
  }
  const headers = ['ល.រ', 'ឈ្មោះការប្រឡង', 'ប្រភេទ', 'ឆ្នាំសិក្សា', 'កាលបរិច្ឆេទចាប់ផ្តើម', 'កាលបរិច្ឆេទបញ្ចប់', 'ឆមាស', 'ស្ថានភាព'];
  const rows = examsList.value.map((ex, idx) => [
    idx + 1,
    ex.title,
    ex.exam_type,
    ex.academic_year,
    ex.start_date || '',
    ex.end_date || '',
    ex.semester,
    ex.status
  ]);

  const wb = XLSX.utils.book_new();
  const ws = XLSX.utils.aoa_to_sheet([headers, ...rows]);
  ws['!cols'] = [
    { wch: 6 },
    { wch: 30 },
    { wch: 14 },
    { wch: 14 },
    { wch: 18 },
    { wch: 18 },
    { wch: 10 },
    { wch: 12 }
  ];
  XLSX.utils.book_append_sheet(wb, ws, 'បញ្ជីសម័យប្រឡង');
  const today = new Date().toISOString().slice(0, 10);
  XLSX.writeFile(wb, `Exams_${today}.xlsx`);
};
</script>
