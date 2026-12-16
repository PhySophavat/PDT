<template>
  <div class="space-y-6">
    <!-- Header -->
    <PageHeader 
      :title="$t('subjects.title')" 
      :breadcrumb="$t('nav.inventory')" 
      :actionLabel="$t('subjects.addSubject')"
      @action="openCreateModal"
    />

    <!-- Apple-Style Category Filter Bar (Replaces TabNav) -->
    <div class="inline-flex items-center gap-2 overflow-x-auto pb-1 -mx-1 px-1" role="group" aria-label="ជ្រើសរើសប្រភេទមុខវិជ្ជា">
      <button
        type="button"
        @click="activeTab = 'all'"
        :class="[
          'inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs whitespace-nowrap font-medium transition-colors',
          activeTab === 'all'
            ? 'bg-slate-900 dark:bg-white text-white dark:text-slate-900 shadow-2xs'
            : 'bg-white/80 dark:bg-[#1C1C1E]/80 border border-slate-200/80 dark:border-white/[0.08] text-slate-600 dark:text-slate-400 hover:bg-slate-50/80 dark:hover:bg-white/[0.06] hover:text-slate-900 dark:hover:text-white'
        ]"
      >
        ទាំងអស់ <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold" :class="activeTab === 'all' ? 'bg-white/20 text-white dark:bg-slate-900/30 dark:text-white' : 'bg-slate-100/80 dark:bg-white/[0.06] text-slate-600 dark:text-slate-400'">{{ filteredSubjects.length }}</span>
      </button>
      <button
        type="button"
        @click="activeTab = 'core'"
        :class="[
          'inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs whitespace-nowrap font-medium transition-colors',
          activeTab === 'core'
            ? 'bg-slate-900 dark:bg-white text-white dark:text-slate-900 shadow-2xs'
            : 'bg-white/80 dark:bg-[#1C1C1E]/80 border border-slate-200/80 dark:border-white/[0.08] text-slate-600 dark:text-slate-400 hover:bg-slate-50/80 dark:hover:bg-white/[0.06] hover:text-slate-900 dark:hover:text-white'
        ]"
      >
        មុខវិជ្ជាគោល
      </button>
      <button
        type="button"
        @click="activeTab = 'science'"
        :class="[
          'inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs whitespace-nowrap font-medium transition-colors',
          activeTab === 'science'
            ? 'bg-slate-900 dark:bg-white text-white dark:text-slate-900 shadow-2xs'
            : 'bg-white/80 dark:bg-[#1C1C1E]/80 border border-slate-200/80 dark:border-white/[0.08] text-slate-600 dark:text-slate-400 hover:bg-slate-50/80 dark:hover:bg-white/[0.06] hover:text-slate-900 dark:hover:text-white'
        ]"
      >
        វិទ្យាសាស្ត្រពិត
      </button>
      <button
        type="button"
        @click="activeTab = 'social'"
        :class="[
          'inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs whitespace-nowrap font-medium transition-colors',
          activeTab === 'social'
            ? 'bg-slate-900 dark:bg-white text-white dark:text-slate-900 shadow-2xs'
            : 'bg-white/80 dark:bg-[#1C1C1E]/80 border border-slate-200/80 dark:border-white/[0.08] text-slate-600 dark:text-slate-400 hover:bg-slate-50/80 dark:hover:bg-white/[0.06] hover:text-slate-900 dark:hover:text-white'
        ]"
      >
        វិទ្យាសាស្ត្រសង្គម
      </button>
      <button
        type="button"
        @click="activeTab = 'languages'"
        :class="[
          'inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs whitespace-nowrap font-medium transition-colors',
          activeTab === 'languages'
            ? 'bg-slate-900 dark:bg-white text-white dark:text-slate-900 shadow-2xs'
            : 'bg-white/80 dark:bg-[#1C1C1E]/80 border border-slate-200/80 dark:border-white/[0.08] text-slate-600 dark:text-slate-400 hover:bg-slate-50/80 dark:hover:bg-white/[0.06] hover:text-slate-900 dark:hover:text-white'
        ]"
      >
        ភាសា
      </button>
      <button
        type="button"
        @click="activeTab = 'elective'"
        :class="[
          'inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs whitespace-nowrap font-medium transition-colors',
          activeTab === 'elective'
            ? 'bg-slate-900 dark:bg-white text-white dark:text-slate-900 shadow-2xs'
            : 'bg-white/80 dark:bg-[#1C1C1E]/80 border border-slate-200/80 dark:border-white/[0.08] text-slate-600 dark:text-slate-400 hover:bg-slate-50/80 dark:hover:bg-white/[0.06] hover:text-slate-900 dark:hover:text-white'
        ]"
      >
        មុខវិជ្ជាជ្រើសរើស
      </button>
    </div>

    <!-- 4 Statistics Summary Cards (Apple-style, no clock icons) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm rounded-2xl border border-slate-200/60 dark:border-white/[0.08] p-5 shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none">
        <p class="text-xs font-medium text-slate-500 dark:text-slate-400 whitespace-nowrap">{{ $t('subjects.totalSubjects') }}</p>
        <p class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white tabular-nums mt-1.5">{{ subjectsList.length }}</p>
      </div>
      <div class="bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm rounded-2xl border border-slate-200/60 dark:border-white/[0.08] p-5 shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none">
        <p class="text-xs font-medium text-slate-500 dark:text-slate-400 whitespace-nowrap">ក្រេឌីតសម្រាប់ចែកសរុគ</p>
        <p class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white tabular-nums mt-1.5">{{ totalCreditsDivisor }}</p>
      </div>
      <div class="bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm rounded-2xl border border-slate-200/60 dark:border-white/[0.08] p-5 shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none">
        <p class="text-xs font-medium text-slate-500 dark:text-slate-400 whitespace-nowrap">ម៉ោងបង្រៀនសរុគ/សប្តាហ៍</p>
        <p class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white tabular-nums mt-1.5">{{ totalHours }}</p>
      </div>
      <div class="bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm rounded-2xl border border-slate-200/60 dark:border-white/[0.08] p-5 shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none">
        <p class="text-xs font-medium text-slate-500 dark:text-slate-400 whitespace-nowrap">{{ $t('classes.gradeLevel') }}</p>
        <p class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white tabular-nums mt-1.5">៧ ដល់ ១២</p>
      </div>
    </div>

    <!-- Filter Bar -->
    <FilterBar>
      <template #left>
        <input 
          v-model="searchQuery"
          type="text"
          :placeholder="`${$t('common.search')} ${$t('subjects.title')} (ឈ្មោះ, កូដ)...`"
          class="px-3.5 py-1.5 bg-white dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl text-xs w-64 focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300"
        />
      </template>
      <template #right>
        <span class="text-xs text-slate-500 dark:text-slate-400">{{ $t('subjects.totalSubjects') }}: <strong>{{ filteredSubjects.length }}</strong></span>
      </template>
    </FilterBar>

    <!-- Data Table with Horizontal Scroll + Sticky Actions -->
    <DataTable :loading="isLoading" :empty="filteredSubjects.length === 0" :colSpan="9" loadingText="កំពុងទាញយកទិន្នន័យមុខវិជ្ជា...">
      <template #header>
        <tr>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-slate-300 whitespace-nowrap">{{ $t('subjects.subjectCode') }}</th>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-slate-300">{{ $t('subjects.khmerTitle') }}</th>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-slate-300 whitespace-nowrap">ប្រភេទមុខវិជ្ជា</th>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-slate-300 text-center whitespace-nowrap">ពិន្ទុអតិប្បរមា</th>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-slate-300 text-center whitespace-nowrap">ក្រេឌីត (ចែក)</th>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-slate-300 text-center whitespace-nowrap">ម៉ោងបង្រៀន</th>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-slate-300 text-center whitespace-nowrap">ការកំណត់តាមថ្នាក់</th>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-slate-300 text-center whitespace-nowrap">{{ $t('common.status') }}</th>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-slate-300 text-right whitespace-nowrap">{{ $t('common.actions') }}</th>
        </tr>
      </template>
      <template #right>
        <span class="text-xs text-slate-500 dark:text-slate-400">{{ $t('subjects.totalSubjects') }}: <strong>{{ filteredSubjects.length }}</strong></span>
      </template>

          <template #body>
        <tr v-if="filteredSubjects.length === 0">
          <td colspan="9" class="py-10 text-center text-slate-400 dark:text-slate-500">{{ $t('common.noData') }}</td>
        </tr>
        <tr v-for="s in filteredSubjects" :key="s.id || s.code" class="hover:bg-slate-50/70 dark:hover:bg-white/[0.03] transition-colors">
          <!-- Subject Code -->
          <td class="py-3 px-4 font-mono text-xs font-semibold text-[#0071E3] dark:text-[#0A84FF] bg-[#0071E3]/10 dark:bg-[#0A84FF]/10 px-2.5 py-1 rounded-md whitespace-nowrap">{{ s.code }}</td>
          
          <!-- Khmer Title + English/Description -->
          <td class="py-3 px-4">
            <div class="font-bold text-slate-900 dark:text-white whitespace-nowrap">{{ s.nameKh || s.name }}</div>
            <div class="text-[11px] text-slate-400 dark:text-slate-500 font-normal truncate max-w-[200px] whitespace-nowrap" :title="s.nameEn || s.description || ''">
              {{ s.nameEn || s.description || '-' }}
            </div>
          </td>

          <!-- Category Pill (clean, single-line) -->
          <td class="py-3 px-4">
            <span :class="[
              'px-2.5 py-1 rounded-full text-xs font-medium inline-flex items-center gap-1.5 whitespace-nowrap',
              getCategoryPillClass(s.type || s.subject_type)
            ]">
              {{ getCategoryLabel(s.type || s.subject_type) }}
            </span>
          </td>

          <!-- Max Score -->
          <td class="py-3 px-4 text-center whitespace-nowrap">
            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-900/50 shadow-xs whitespace-nowrap tabular-nums">
              {{ s.max_score || 50 }} ពិន្ទុ
            </span>
          </td>

          <!-- Credit / Divisor -->
          <td class="py-3 px-4 text-center whitespace-nowrap">
            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-purple-50 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-900/50 shadow-xs whitespace-nowrap tabular-nums" title="ក្រេឌីត / មេគុណសម្រាប់ចែកមធ្យមភាគ">
              {{ s.credit || 1 }} ក្រេឌីត
            </span>
          </td>

          <!-- Teaching Hours -->
          <td class="py-3 px-4 text-center font-medium text-slate-700 dark:text-slate-300 text-xs whitespace-nowrap tabular-nums">
            {{ s.credit_hours || 3 }} ម៉ោង/សប្តាហ៍
          </td>

          <!-- Class Config Button (single-line pill) -->
          <td class="py-3 px-4 text-center whitespace-nowrap">
            <button 
              type="button" 
              @click="openClassConfigModal(s)"
              class="inline-flex items-center gap-1.5 rounded-full bg-slate-100/80 dark:bg-white/[0.06] hover:bg-amber-50 dark:hover:bg-amber-900/30 text-slate-700 dark:text-slate-300 hover:text-amber-800 dark:hover:text-amber-300 px-3 py-1 text-xs font-medium whitespace-nowrap transition-colors"
              title="ចុចដើម្បីកំណត់ពិន្ទុអតិប្បរមា និងក្រេឌីតតាមថ្នាក់នីមួយៗ"
            >
              <i class="fa-solid fa-gear text-[10px]"></i>
              <span>កំណត់តាមថ្នាក់</span>
              <span class="px-1.5 py-0.2 rounded-full bg-slate-200/80 dark:bg-white/[0.06] text-[10px] text-slate-700 dark:text-slate-400 font-extrabold group-hover:bg-amber-200 dark:group-hover:bg-amber-900/50">
                {{ Object.keys(s.class_configs || {}).length || 6 }}
              </span>
            </button>
          </td>

          <!-- Status -->
          <td class="py-3 px-4 text-center whitespace-nowrap">
            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50/80 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 border border-emerald-100/80 dark:border-emerald-900/50">
              {{ $t('common.active') }}
            </span>
          </td>

          <!-- Actions (Sticky Right Column) -->
          <td class="py-3 px-4 text-right whitespace-nowrap sticky right-0 bg-white/80 dark:bg-[#1C1C1E]/80 group-hover:bg-slate-50/70 dark:group-hover:bg-white/[0.03] z-10 shadow-[-6px_0_12px_-6px_rgba(0,0,0,0.06)] dark:shadow-none backdrop-blur-sm">
            <div class="inline-flex items-center gap-1 whitespace-nowrap">
              <button @click="openEditModal(s)" class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-[#0071E3]/10 text-[#0071E3] rounded-xl text-xs font-semibold hover:bg-[#0071E3]/20 dark:hover:bg-[#0A84FF]/20 transition-colors" title="{{ $t('common.edit') }}">
                <i class="fa-solid fa-pencil text-[10px]"></i>
              </button>
              <button @click="handleDelete(s)" class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-rose-50/80 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 rounded-xl text-xs font-semibold hover:bg-rose-100/80 dark:hover:bg-rose-900/50 transition-colors" title="{{ $t('common.delete') }}">
                <i class="fa-solid fa-trash text-[10px]"></i>
              </button>
            </div>
          </td>
        </tr>
      </template>
    </DataTable>

    <!-- Modal 1: Create Subject Modal -->
    <div v-if="showCreateModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
      <div class="bg-white dark:bg-[#1C1C1E] rounded-2xl w-full max-w-lg shadow-2xl border border-slate-200/60 dark:border-white/[0.08] overflow-hidden animate-in fade-in zoom-in-95 duration-150">
        <div class="px-6 py-4 border-b border-slate-200/60 dark:border-white/[0.08] flex items-center justify-between bg-slate-50/50 dark:bg-white/[0.03]">
           <h3 class="font-bold text-slate-800 dark:text-white text-base flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-[#0071E3]"></span>
            + បន្ថែមមុខវិជ្ជាថ្មី
          </h3>
          <button @click="showCreateModal = false" class="text-slate-400 dark:text-slate-500 hover:text-slate-600 dark:hover:text-slate-400 text-lg">&times;</button>
        </div>

        <form @submit.prevent="submitCreateSubject" class="p-6 space-y-4">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">កូដមុខវិជ្ជា *</label>
              <input v-model="createForm.code" type="text" required placeholder="ឧ. MTH-01" class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl text-sm font-mono focus:outline-none focus:ring-2 focus:ring-blue-500/20 uppercase text-slate-700 dark:text-slate-300">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">ម៉ោងសិក្សា/សប្តាហ៍ *</label>
              <input v-model.number="createForm.credit_hours" type="number" min="1" max="15" required class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">ឈ្មោះមុខវិជ្ជា (ភាសាខ្មែរ) *</label>
            <input v-model="createForm.name" type="text" required placeholder="ឧ. គណិតវិទ្យា" class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">ឈ្មោះមុខវិជ្ជា (អង់គ្លេស / ការពិពណ៌នា)</label>
            <input v-model="createForm.description" type="text" placeholder="ឧ. Mathematics" class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
          </div>

          <!-- Max Score and Credit Divisor (New) -->
          <div class="p-3.5 bg-[#0071E3]/5 border border-[#0071E3]/20 rounded-xl space-y-3">
            <div class="text-xs font-bold text-[#0071E3] flex items-center justify-between">
              <span>ពិន្ទុអតិប្បរមា និងក្រេឌីត (ស្តង់ដារក្រសួង MoEYS)</span>
              <span class="text-[11px] font-semibold text-[#0071E3] bg-[#0071E3]/10 px-2 py-0.5 rounded-md">១ ក្រេឌីត = ៥០ ពិន្ទុ</span>
            </div>
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 mb-1">ពិន្ទុអតិប្បរមាទូទៅ (Max Score) *</label>
                <div class="flex items-center gap-1">
                  <input 
                    v-model.number="createForm.max_score" 
                    @input="onMaxScoreChange(createForm)"
                    type="number" 
                    min="1" 
                    max="1000" 
                    step="1" 
                    required 
                    placeholder="50, 75 ឬ 100" 
                    class="w-full px-3 py-2 bg-white dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl text-sm font-bold text-indigo-700 dark:text-indigo-300 focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300"
                  >
                  <span class="text-xs text-slate-500 dark:text-slate-400 font-bold">pt</span>
                </div>
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 mb-1">ក្រេឌីត / មេគុណ (Credit) *</label>
                <div class="flex items-center gap-1">
                  <input 
                    v-model.number="createForm.credit" 
                    @input="onCreditChange(createForm)"
                    type="number" 
                    min="0.1" 
                    max="20" 
                    step="0.5" 
                    required 
                    placeholder="1, 1.5 ឬ 2" 
                    class="w-full px-3 py-2 bg-white dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl text-sm font-bold text-purple-700 dark:text-purple-300 focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300"
                  >
                  <span class="text-xs text-slate-500 dark:text-slate-400 font-bold">cr</span>
                </div>
              </div>
            </div>
            <!-- Quick Presets -->
            <div class="flex items-center gap-2 pt-1 border-t border-[#0071E3]/20">
              <span class="text-[10px] font-bold text-slate-500 dark:text-slate-400">គំរូស្តង់ដារក្រសួង:</span>
              <button 
                type="button" 
                @click="createForm.credit = 1; createForm.max_score = 50"
                class="px-2 py-0.5 rounded text-[11px] font-semibold bg-white/80 dark:bg-[#1C1C1E]/80 border border-slate-200 dark:border-white/[0.08] hover:bg-slate-50/80 dark:hover:bg-white/[0.06] text-slate-700 dark:text-slate-300 transition"
              >១ ក្រេឌីត (៥០ pt)</button>
              <button 
                type="button" 
                @click="createForm.credit = 1.5; createForm.max_score = 75"
                class="px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-50/80 dark:bg-amber-900/30 border border-amber-200 dark:border-amber-900/50 hover:bg-amber-100/80 dark:hover:bg-amber-900/50 text-amber-800 dark:text-amber-300 transition"
              >១.៥ ក្រេឌីត (៧៥ pt)</button>
              <button 
                type="button" 
                @click="createForm.credit = 2; createForm.max_score = 100"
                class="px-2 py-0.5 rounded text-[11px] font-semibold bg-[#0071E3]/10 border border-[#0071E3]/20 hover:bg-[#0071E3]/20 dark:hover:bg-[#0A84FF]/20 text-[#0071E3] dark:text-[#0A84FF] transition"
              >២ ក្រេឌីត (១០០ pt)</button>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">ប្រភេទមុខវិជ្ជា *</label>
              <select v-model="createForm.subject_type" required class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
                <option value="core">មុខវិជ្ជាគោល / ស្នូល</option>
                <option value="science">វិទ្យាសាស្ត្រពិត</option>
                <option value="social">វិទ្យាសាស្ត្រសង្គម</option>
                <option value="languages">ភាសា</option>
                <option value="elective">មុខវិជ្ជាជ្រើសរើស</option>
                <option value="general">ទូទៅ</option>
              </select>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">កម្រិតថ្នាក់ដែលត្រូវរៀន</label>
              <select v-model="createForm.grade_level" class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
                <option value="7-12">ថ្នាក់ទី ៧ ដល់ ១២ (ទូទៅ)</option>
                <option value="7-9">អនុវិទ្យាល័យ (៧ - ៩)</option>
                <option value="10-12">វិទ្យាល័យ (១០ - ១២)</option>
              </select>
            </div>
          </div>

           <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-200/60 dark:border-white/[0.08]">
            <button type="button" @click="showCreateModal = false" class="px-4 py-2 bg-slate-100/80 dark:bg-white/[0.06] text-slate-600 dark:text-slate-400 rounded-xl text-xs font-semibold hover:bg-slate-200/80 dark:hover:bg-white/[0.12]">
              បោះបង់
            </button>
            <button type="submit" :disabled="isSubmitting" class="px-5 py-2 bg-[#0071E3] text-white rounded-xl text-xs font-bold hover:bg-[#0066CC] dark:hover:bg-[#0A84FF] transition disabled:opacity-50">
              <span v-if="isSubmitting">កំពុងរក្សាទុក...</span>
              <span v-else>រក្សាទុកមុខវិជ្ជា</span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal 2: Edit Subject Modal -->
    <div v-if="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
      <div class="bg-white dark:bg-[#1C1C1E] rounded-2xl w-full max-w-lg shadow-2xl border border-slate-200/60 dark:border-white/[0.08] overflow-hidden animate-in fade-in zoom-in-95 duration-150">
        <div class="px-6 py-4 border-b border-slate-200/60 dark:border-white/[0.08] flex items-center justify-between bg-slate-50/50 dark:bg-white/[0.03]">
          <h3 class="font-bold text-slate-800 dark:text-white text-base flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
            កែប្រែមុខវិជ្ជា {{ selectedSubject?.name }}
          </h3>
          <button @click="showEditModal = false" class="text-slate-400 dark:text-slate-500 hover:text-slate-600 dark:hover:text-slate-400 text-lg">&times;</button>
        </div>

        <form @submit.prevent="submitUpdateSubject" class="p-6 space-y-4">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">កូដមុខវិជ្ជា *</label>
              <input v-model="editForm.code" type="text" required class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl text-sm font-mono focus:outline-none focus:ring-2 focus:ring-blue-500/20 uppercase text-slate-700 dark:text-slate-300">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">ម៉ោងសិក្សា/សប្តាហ៍ *</label>
              <input v-model.number="editForm.credit_hours" type="number" min="1" max="15" required class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">ឈ្មោះមុខវិជ្ជា (ភាសាខ្មែរ) *</label>
            <input v-model="editForm.name" type="text" required class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">ឈ្មោះមុខវិជ្ជា (អង់គ្លេស / ការពិពណ៌នា)</label>
            <input v-model="editForm.description" type="text" class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
          </div>

          <!-- Max Score and Credit Divisor (New) -->
          <div class="p-3.5 bg-amber-50/50 dark:bg-amber-900/30 border border-amber-100 dark:border-amber-900/50 rounded-xl space-y-3">
            <div class="text-xs font-bold text-amber-900 dark:text-amber-100 flex items-center justify-between">
              <span>ពិន្ទុអតិប្បរមា និងក្រេឌីត (ទូទៅ)</span>
              <button 
                type="button" 
                @click="showEditModal = false; openClassConfigModal(selectedSubject)"
                class="text-[11px] text-[#0071E3] dark:text-[#0A84FF] hover:text-[#0066CC] dark:hover:text-[#0A84FF] underline font-bold"
              >
                <i class="fa-solid fa-gear text-[9px] mr-0.5"></i> កំណត់តាមថ្នាក់ដោយឡែក
              </button>
            </div>
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 mb-1">ពិន្ទុអតិប្បរមាទូទៅ (Max Score) *</label>
                <div class="flex items-center gap-1">
                  <input 
                    v-model.number="editForm.max_score" 
                    @input="onMaxScoreChange(editForm)"
                    type="number" 
                    min="1" 
                    max="1000" 
                    step="1" 
                    required 
                    class="w-full px-3 py-2 bg-white dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl text-sm font-bold text-indigo-700 dark:text-indigo-300 focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300"
                  >
                  <span class="text-xs text-slate-500 dark:text-slate-400 font-bold">pt</span>
                </div>
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 mb-1">ក្រេឌីត / មេគុណ (Credit) *</label>
                <div class="flex items-center gap-1">
                  <input 
                    v-model.number="editForm.credit" 
                    @input="onCreditChange(editForm)"
                    type="number" 
                    min="0.1" 
                    max="20" 
                    step="0.5" 
                    required 
                    class="w-full px-3 py-2 bg-white dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl text-sm font-bold text-purple-700 dark:text-purple-300 focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300"
                  >
                  <span class="text-xs text-slate-500 dark:text-slate-400 font-bold">cr</span>
                </div>
              </div>
            </div>
            <!-- Quick Presets -->
            <div class="flex items-center gap-2 pt-1 border-t border-amber-100/60 dark:border-amber-900/50">
              <span class="text-[10px] font-bold text-slate-500 dark:text-slate-400">គំរូស្តង់ដារក្រសួង:</span>
              <button 
                type="button" 
                @click="editForm.credit = 1; editForm.max_score = 50"
                class="px-2 py-0.5 rounded text-[11px] font-semibold bg-white/80 dark:bg-[#1C1C1E]/80 border border-slate-200 dark:border-white/[0.08] hover:bg-slate-50/80 dark:hover:bg-white/[0.06] text-slate-700 dark:text-slate-300 transition"
              >១ ក្រេឌីត (៥០ pt)</button>
              <button 
                type="button" 
                @click="editForm.credit = 1.5; editForm.max_score = 75"
                class="px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-100/80 dark:bg-amber-900/30 border border-amber-200 dark:border-amber-900/50 hover:bg-amber-200/80 dark:hover:bg-amber-900/50 text-amber-800 dark:text-amber-300 transition"
              >១.៥ ក្រេឌីត (៧៥ pt)</button>
              <button 
                type="button" 
                @click="editForm.credit = 2; editForm.max_score = 100"
                class="px-2 py-0.5 rounded text-[11px] font-semibold bg-[#0071E3]/10 border border-[#0071E3]/20 hover:bg-[#0071E3]/20 dark:hover:bg-[#0A84FF]/20 text-[#0071E3] dark:text-[#0A84FF] transition"
              >២ ក្រេឌីត (១០០ pt)</button>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">ប្រភេទមុខវិជ្ជា *</label>
              <select v-model="editForm.subject_type" required class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
                <option value="core">មុខវិជ្ជាគោល / ស្នូល</option>
                <option value="science">វិទ្យាសាស្ត្រពិត</option>
                <option value="social">វិទ្យាសាស្ត្រសង្គម</option>
                <option value="languages">ភាសា</option>
                <option value="elective">មុខវិជ្ជាជ្រើសរើស</option>
                <option value="general">ទូទៅ</option>
              </select>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">កម្រិតថ្នាក់ដែលត្រូវរៀន</label>
              <select v-model="editForm.grade_level" class="w-full px-3 py-2 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20 text-slate-700 dark:text-slate-300">
                <option value="7-12">ថ្នាក់ទី ៧ ដល់ ១២ (ទូទៅ)</option>
                <option value="7-9">អនុវិទ្យាល័យ (៧ - ៩)</option>
                <option value="10-12">វិទ្យាល័យ (១០ - ១២)</option>
              </select>
            </div>
          </div>

           <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-200/60 dark:border-white/[0.08]">
            <button type="button" @click="showEditModal = false" class="px-4 py-2 bg-slate-100/80 dark:bg-white/[0.06] text-slate-600 dark:text-slate-400 rounded-xl text-xs font-semibold hover:bg-slate-200/80 dark:hover:bg-white/[0.12]">
              បោះបង់
            </button>
            <button type="submit" :disabled="isSubmitting" class="px-5 py-2 bg-[#0071E3] text-white rounded-xl text-xs font-bold hover:bg-[#0066CC] dark:hover:bg-[#0A84FF] transition disabled:opacity-50">
              <span v-if="isSubmitting">កំពុងរក្សាទុក...</span>
              <span v-else>រក្សាទុកការកែប្រែ</span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal 3: Class-Specific Max Score & Credit Configuration Modal -->
    <div v-if="showClassConfigModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
      <div class="bg-white dark:bg-[#1C1C1E] rounded-2xl w-full max-w-2xl max-h-[90vh] shadow-2xl border border-slate-200/60 dark:border-white/[0.08] flex flex-col overflow-hidden animate-in fade-in zoom-in-95 duration-150">
        <!-- Modal Header -->
        <div class="px-6 py-4 border-b border-slate-200/60 dark:border-white/[0.08] flex items-center justify-between bg-slate-50/50 dark:bg-white/[0.03] flex-shrink-0">
          <div>
            <h3 class="font-bold text-slate-800 dark:text-white text-base flex items-center gap-2">
              <span class="w-3 h-3 rounded-full bg-amber-500"></span>
              កំណត់ពិន្ទុអតិប្បរមា និងក្រេឌីតតាមថ្នាក់៖ <span class="text-[#0071E3] font-extrabold">{{ selectedSubjectForConfig?.name }}</span> ({{ selectedSubjectForConfig?.code }})
            </h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
              ពិន្ទុអតិប្បរមា និងក្រេឌីត (មេគុណសម្រាប់ចែកមធ្យមភាគ) អាចកំណត់ខុសៗគ្នាទៅតាមកម្រិតថ្នាក់នីមួយៗ
            </p>
          </div>
          <button @click="showClassConfigModal = false" class="text-slate-400 dark:text-slate-500 hover:text-slate-600 dark:hover:text-slate-400 text-xl font-bold">&times;</button>
        </div>

        <!-- Presets Bar -->
        <div class="px-6 py-3 bg-amber-50/50 dark:bg-amber-900/30 border-b border-amber-100 dark:border-amber-900/50 flex flex-wrap items-center justify-between gap-2 flex-shrink-0">
          <div class="text-xs font-bold text-amber-900 dark:text-amber-100 flex items-center gap-1.5">
            <span>កំណត់រហ័សលើគ្រប់ថ្នាក់:</span>
          </div>
          <div class="flex flex-wrap items-center gap-1.5">
            <button 
              type="button" 
              @click="applyPreset(50, 1)"
              class="px-2.5 py-1 bg-white/80 dark:bg-[#1C1C1E]/80 hover:bg-slate-100/80 dark:hover:bg-white/[0.06] text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-white/[0.08] rounded-lg text-xs font-semibold shadow-xs"
            >
              50pt (1cr)
            </button>
            <button 
              type="button" 
              @click="applyPreset(75, 1.5)"
              class="px-2.5 py-1 bg-white/80 dark:bg-[#1C1C1E]/80 hover:bg-slate-100/80 dark:hover:bg-white/[0.06] text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-white/[0.08] rounded-lg text-xs font-semibold shadow-xs"
            >
              75pt (1.5cr)
            </button>
            <button 
              type="button" 
              @click="applyPreset(100, 2)"
              class="px-2.5 py-1 bg-white/80 dark:bg-[#1C1C1E]/80 hover:bg-slate-100/80 dark:hover:bg-white/[0.06] text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-white/[0.08] rounded-lg text-xs font-semibold shadow-xs"
            >
              100pt (2cr)
            </button>
            <button 
              type="button" 
              @click="applySciencePreset"
              class="px-2.5 py-1 bg-[#0071E3]/10 hover:bg-[#0071E3]/20 text-[#0071E3] dark:text-[#0A84FF] dark:hover:bg-[#0A84FF]/20 rounded-lg text-xs font-bold shadow-xs"
              title="កំណត់តាមស្តង់ដារវិទ្យាសាស្ត្រពិត (ថ្នាក់ 11-12 ឡើង 75-100)"
            >
              <i class="fa-solid fa-flask text-[10px] mr-0.5"></i> វិទ្យាសាស្ត្រពិត
            </button>
            <button 
              type="button" 
              @click="applySocialPreset"
              class="px-2.5 py-1 bg-amber-100/80 dark:bg-amber-900/30 hover:bg-amber-200/80 dark:hover:bg-amber-900/50 text-amber-900 dark:text-amber-300 rounded-lg text-xs font-bold shadow-xs"
              title="កំណត់តាមស្តង់ដារវិទ្យាសាស្ត្រសង្គម"
            >
              <i class="fa-solid fa-globe text-[10px] mr-0.5"></i> វិទ្យាសាស្ត្រសង្គម
            </button>
          </div>
        </div>

        <!-- Grade / Class Table -->
        <div class="p-6 overflow-y-auto space-y-3 flex-1">
          <div class="text-xs font-bold text-slate-700 dark:text-slate-300 mb-1 flex items-center justify-between">
            <span>តារាងកំណត់តាមកម្រិតថ្នាក់ (ថ្នាក់ទី ៧ ដល់ ១២) និងបន្ទប់ជាក់ស្តែង</span>
            <span class="text-slate-400 dark:text-slate-500 font-normal">គោល: {{ selectedSubjectForConfig?.max_score || 50 }} pt | {{ selectedSubjectForConfig?.credit || 1 }} cr</span>
          </div>

          <div class="border border-slate-200/60 dark:border-white/[0.08] rounded-xl overflow-hidden shadow-xs">
            <div class="w-full overflow-x-auto">
              <table class="w-full text-left text-xs border-collapse min-w-max">
                <thead class="bg-slate-50/90 dark:bg-white/[0.03] text-slate-700 dark:text-slate-300 font-bold border-b border-slate-200/60 dark:border-white/[0.08] sticky top-0 z-10 backdrop-blur-md">
                  <tr>
                    <th class="py-2.5 px-4 w-44 whitespace-nowrap">កម្រិតថ្នាក់ / បន្ទប់រៀន</th>
                    <th class="py-2.5 px-4 whitespace-nowrap">ពិន្ទុអតិប្បរមា</th>
                    <th class="py-2.5 px-4 whitespace-nowrap">ក្រេឌីតចែក</th>
                    <th class="py-2.5 px-4 text-center whitespace-nowrap">ជ្រើសរើសរហ័ស</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/60 dark:divide-white/[0.08] bg-white dark:bg-[#1C1C1E]">
                <tr v-for="item in availableGrades" :key="item.key" class="hover:bg-slate-50/50 dark:hover:bg-white/[0.02]">
                  <td class="py-2.5 px-4 font-bold text-slate-800 dark:text-white">
                    <div class="flex items-center gap-2">
                      <span class="w-2 h-2 rounded-full" :class="item.key >= 10 || item.key.startsWith('10') || item.key.startsWith('11') || item.key.startsWith('12') ? 'bg-indigo-500' : 'bg-emerald-500'"></span>
                      <span>{{ item.label }}</span>
                    </div>
                  </td>
                  <td class="py-2.5 px-4">
                    <div class="flex items-center gap-1.5">
                      <input 
                        v-model.number="classConfigForm[item.key].max_score" 
                        @input="onMaxScoreChange(classConfigForm[item.key])"
                        type="number" 
                        min="1" 
                        max="1000" 
                        step="1"
                        required
                        class="w-24 px-2.5 py-1.5 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-lg text-xs font-bold text-indigo-700 dark:text-indigo-300 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 text-slate-700 dark:text-slate-300"
                      />
                      <span class="text-slate-400 dark:text-slate-500 font-medium">ពិន្ទុ</span>
                    </div>
                  </td>
                  <td class="py-2.5 px-4">
                    <div class="flex items-center gap-1.5">
                      <input 
                        v-model.number="classConfigForm[item.key].credit" 
                        @input="onCreditChange(classConfigForm[item.key])"
                        type="number" 
                        min="0.1" 
                        max="20" 
                        step="0.5"
                        required
                        class="w-24 px-2.5 py-1.5 bg-slate-50 dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] rounded-lg text-xs font-bold text-purple-700 dark:text-purple-300 focus:outline-none focus:ring-2 focus:ring-purple-500/20 text-slate-700 dark:text-slate-300"
                      />
                      <span class="text-slate-400 dark:text-slate-500 font-medium">ក្រេឌីត</span>
                    </div>
                  </td>
                  <td class="py-2.5 px-4 text-center">
                    <div class="flex items-center justify-center gap-1">
                      <button 
                        type="button" 
                        @click="classConfigForm[item.key].max_score = 50; classConfigForm[item.key].credit = 1"
                        class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-100/80 dark:bg-white/[0.06] hover:bg-slate-200/80 dark:hover:bg-white/[0.12] text-slate-700 dark:text-slate-300"
                        title="50 ពិន្ទុ / 1 ក្រេឌីត"
                      >50</button>
                      <button 
                        type="button" 
                        @click="classConfigForm[item.key].max_score = 75; classConfigForm[item.key].credit = 1.5"
                        class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-amber-100/80 dark:bg-amber-900/30 hover:bg-amber-200/80 dark:hover:bg-amber-900/50 text-amber-800 dark:text-amber-300"
                        title="75 ពិន្ទុ / 1.5 ក្រេឌីត"
                      >75</button>
                      <button 
                        type="button" 
                        @click="classConfigForm[item.key].max_score = 100; classConfigForm[item.key].credit = 2"
                        class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-blue-100/80 dark:bg-blue-900/30 hover:bg-blue-200/80 dark:hover:bg-blue-900/50 text-blue-800 dark:text-blue-300"
                        title="100 ពិន្ទុ / 2 ក្រេឌីត"
                      >100</button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="px-6 py-3.5 border-t border-slate-200/60 dark:border-white/[0.08] flex items-center justify-between bg-slate-50/50 dark:bg-white/[0.03] flex-shrink-0">
          <button type="button" @click="showClassConfigModal = false" class="px-4 py-2 bg-slate-100/80 dark:bg-white/[0.06] text-slate-600 dark:text-slate-400 rounded-xl text-xs font-semibold hover:bg-slate-200/80 dark:hover:bg-white/[0.12]">
            បោះបង់
          </button>
          <button 
            type="button" 
            @click="submitSaveClassConfigs" 
            :disabled="isSavingConfigs" 
            class="px-5 py-2 bg-[#0071E3] text-white rounded-xl text-xs font-bold hover:bg-[#0066CC] dark:hover:bg-[#0A84FF] transition disabled:opacity-50 flex items-center gap-1.5 shadow-sm"
          >
            <span v-if="isSavingConfigs">កំពុងរក្សាទុក...</span>
            <span v-else><i class="fa-solid fa-floppy-disk text-[10px]"></i> រក្សាទុកការកំណត់</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onActivated } from 'vue';
import { useI18n } from 'vue-i18n';
import axios from 'axios';
import PageHeader from '../components/PageHeader.vue';
import FilterBar from '../components/FilterBar.vue';
import DataTable from '../components/DataTable.vue';

const { t } = useI18n();

const activeTab = ref('all');
const searchQuery = ref('');
const subjectsList = ref([]);
const isLoading = ref(true);

// Helper: Category pill styling
const getCategoryPillClass = (type) => {
  switch (type) {
    case 'science': return 'bg-[#0071E3]/10 text-[#0071E3] border border-[#0071E3]/20';
    case 'languages': return 'bg-purple-50 text-purple-700 border border-purple-200';
    case 'social': return 'bg-amber-50 text-amber-700 border border-amber-200';
    case 'core': return 'bg-emerald-50 text-emerald-700 border border-emerald-200';
    case 'elective': return 'bg-teal-50 text-teal-700 border border-teal-200';
    default: return 'bg-slate-100 dark:bg-white/[0.08] text-slate-700 dark:text-zinc-300 border border-slate-200';
  }
};

const getCategoryLabel = (type) => {
  switch (type) {
    case 'science': return 'វិទ្យាសាស្ត្រពិត';
    case 'languages': return 'ភាសា';
    case 'social': return 'វិទ្យាសាស្ត្រសង្គម';
    case 'core': return 'មុខវិជ្ជាគោល';
    case 'elective': return 'មុខវិជ្ជាជ្រើសរើស';
    default: return 'ទូទៅ';
  }
};

// Hydrate from cache
try {
  const cached = localStorage.getItem('pdt_cached_subjects');
  if (cached) {
    const d = JSON.parse(cached);
    if (d.subjects && d.subjects.length) {
      subjectsList.value = d.subjects;
      isLoading.value = false;
    }
  }
} catch (e) {}

const showCreateModal = ref(false);
const showEditModal = ref(false);
const showClassConfigModal = ref(false);
const selectedSubject = ref(null);
const selectedSubjectForConfig = ref(null);
const isSubmitting = ref(false);
const isSavingConfigs = ref(false);

const classConfigForm = ref({});

const availableGrades = [
  { key: '7', label: 'ថ្នាក់ទី ៧ (អនុវិទ្យាល័យ)' },
  { key: '8', label: 'ថ្នាក់ទី ៨ (អនុវិទ្យាល័យ)' },
  { key: '9', label: 'ថ្នាក់ទី ៩ (អនុវិទ្យាល័យ)' },
  { key: '10', label: 'ថ្នាក់ទី ១០ (វិទ្យាល័យ)' },
  { key: '11', label: 'ថ្នាក់ទី ១១ (វិទ្យាល័យ)' },
  { key: '12', label: 'ថ្នាក់ទី ១២ (វិទ្យាល័យ)' },
  { key: '11D', label: 'បន្ទប់ 11D (ជាក់ស្តែង)' },
  { key: '10A', label: 'បន្ទប់ 10A (ជាក់ស្តែង)' },
];

const createForm = ref({
  code: '',
  name: '',
  subject_type: 'core',
  description: '',
  max_score: 50,
  credit: 1,
  credit_hours: 3,
  grade_level: '7-12',
});

const editForm = ref({
  code: '',
  name: '',
  subject_type: 'core',
  description: '',
  max_score: 50,
  credit: 1,
  credit_hours: 3,
  grade_level: '7-12',
});

// Cambodian MoEYS Standard: 1 Credit = 50 Maximum Points
const onCreditChange = (targetObj) => {
  if (!targetObj) return;
  const cr = Number(targetObj.credit);
  if (!isNaN(cr) && cr > 0) {
    targetObj.max_score = Math.round(cr * 50 * 100) / 100;
  }
};

const onMaxScoreChange = (targetObj) => {
  if (!targetObj) return;
  const max = Number(targetObj.max_score);
  if (!isNaN(max) && max > 0) {
    targetObj.credit = Math.round((max / 50) * 100) / 100;
  }
};

const fetchSubjects = async () => {
  if (subjectsList.value.length === 0) {
    isLoading.value = true;
  }
  try {
    const res = await axios.get('/api/course-subjects', { params: { _t: Date.now() } });
    subjectsList.value = res.data.subjects || [];
    try {
      localStorage.setItem('pdt_cached_subjects', JSON.stringify(res.data));
    } catch (e) {}
  } catch (err) {
    console.error('Failed to fetch subjects:', err);
  } finally {
    isLoading.value = false;
  }
};

onMounted(() => {
  fetchSubjects();
});

onActivated(() => {
  fetchSubjects();
});

const filteredSubjects = computed(() => {
  return subjectsList.value.filter(s => {
    const matchesTab = activeTab.value === 'all' || s.type === activeTab.value || s.subject_type === activeTab.value;
    const q = searchQuery.value.toLowerCase();
    const matchesSearch = !q || 
      (s.nameKh && s.nameKh.toLowerCase().includes(q)) || 
      (s.name && s.name.toLowerCase().includes(q)) || 
      (s.nameEn && s.nameEn.toLowerCase().includes(q)) || 
      s.code.toLowerCase().includes(q);
    return matchesTab && matchesSearch;
  });
});

const totalHours = computed(() => subjectsList.value.reduce((a, s) => a + (Number(s.credit_hours) || 0), 0));
const totalCreditsDivisor = computed(() => subjectsList.value.reduce((a, s) => a + (Number(s.credit) || 1), 0));

const openCreateModal = () => {
  createForm.value = {
    code: '',
    name: '',
    subject_type: 'core',
    description: '',
    max_score: 50,
    credit: 1,
    credit_hours: 3,
    grade_level: '7-12',
  };
  showCreateModal.value = true;
};

const openEditModal = (s) => {
  selectedSubject.value = s;
  editForm.value = {
    code: s.code,
    name: s.nameKh || s.name,
    subject_type: s.subject_type || s.type || 'core',
    description: s.nameEn || s.description || '',
    max_score: Number(s.max_score) || 50,
    credit: Number(s.credit) || 1,
    credit_hours: Number(s.credit_hours) || 3,
    grade_level: s.grade_level || '7-12',
  };
  showEditModal.value = true;
};

const openClassConfigModal = (s) => {
  selectedSubjectForConfig.value = s;
  const existing = s.class_configs || {};
  const form = {};

  availableGrades.forEach(g => {
    if (existing[g.key]) {
      form[g.key] = {
        max_score: Number(existing[g.key].max_score) || (Number(s.max_score) || 50),
        credit: Number(existing[g.key].credit) || (Number(s.credit) || 1)
      };
    } else {
      // Default to subject's general max_score and credit
      form[g.key] = {
        max_score: Number(s.max_score) || 50,
        credit: Number(s.credit) || 1
      };
    }
  });

  classConfigForm.value = form;
  showClassConfigModal.value = true;
};

const applyPreset = (maxScore, credit) => {
  availableGrades.forEach(g => {
    if (classConfigForm.value[g.key]) {
      classConfigForm.value[g.key].max_score = maxScore;
      classConfigForm.value[g.key].credit = credit;
    }
  });
};

const applySciencePreset = () => {
  const code = (selectedSubjectForConfig.value?.code || '').toUpperCase();
  const isMajorScience = code.includes('MTH') || code.includes('PHY') || code.includes('CHM') || code.includes('BIO');
  
  availableGrades.forEach(g => {
    if (classConfigForm.value[g.key]) {
      if (['11', '12', '11D'].includes(g.key)) {
        // High School Science Track: Science subjects 75-100pt, others 50pt
        classConfigForm.value[g.key].max_score = isMajorScience ? (code.includes('MTH') ? 100 : 75) : 50;
        classConfigForm.value[g.key].credit = isMajorScience ? (code.includes('MTH') ? 2 : 1.5) : 1;
      } else {
        // Grades 7-10
        classConfigForm.value[g.key].max_score = code.includes('MTH') || code.includes('KHM') ? 100 : 50;
        classConfigForm.value[g.key].credit = code.includes('MTH') || code.includes('KHM') ? 2 : 1;
      }
    }
  });
};

const applySocialPreset = () => {
  const code = (selectedSubjectForConfig.value?.code || '').toUpperCase();
  const isMajorSocial = code.includes('KHM') || code.includes('HIS') || code.includes('GEO') || code.includes('ETH');
  
  availableGrades.forEach(g => {
    if (classConfigForm.value[g.key]) {
      if (['11', '12', '11D'].includes(g.key)) {
        // High School Social Science Track: Khmer 100, Social 75, Sciences 50
        classConfigForm.value[g.key].max_score = code.includes('KHM') ? 100 : (isMajorSocial ? 75 : 50);
        classConfigForm.value[g.key].credit = code.includes('KHM') ? 2 : (isMajorSocial ? 1.5 : 1);
      } else {
        // Grades 7-10
        classConfigForm.value[g.key].max_score = code.includes('MTH') || code.includes('KHM') ? 100 : 50;
        classConfigForm.value[g.key].credit = code.includes('MTH') || code.includes('KHM') ? 2 : 1;
      }
    }
  });
};

const submitSaveClassConfigs = async () => {
  if (!selectedSubjectForConfig.value) return;
  isSavingConfigs.value = true;
  try {
    const res = await axios.post(`/api/course-subjects/${selectedSubjectForConfig.value.id}/class-configs`, {
      class_configs: classConfigForm.value
    });
    showClassConfigModal.value = false;
    alert(res.data.message || 'បានរក្សាទុកការកំណត់ពិន្ទុ និងក្រេឌីតតាមថ្នាក់ដោយជោគជ័យ!');
    await fetchSubjects();
  } catch (err) {
    alert(err.response?.data?.message || 'មានបញ្ហាក្នុងការរក្សាទុកការកំណត់!');
  } finally {
    isSavingConfigs.value = false;
  }
};

const submitCreateSubject = async () => {
  isSubmitting.value = true;
  try {
    const res = await axios.post('/api/course-subjects', createForm.value);
    showCreateModal.value = false;
    alert(res.data.message || 'បានបង្កើតមុខវិជ្ជាថ្មីជោគជ័យ!');
    await fetchSubjects();
  } catch (err) {
    alert(err.response?.data?.message || 'មានបញ្ហាក្នុងការបង្កើតមុខវិជ្ជា!');
  } finally {
    isSubmitting.value = false;
  }
};

const submitUpdateSubject = async () => {
  if (!selectedSubject.value) return;
  isSubmitting.value = true;
  try {
    const res = await axios.put(`/api/course-subjects/${selectedSubject.value.id}`, editForm.value);
    showEditModal.value = false;
    alert(res.data.message || 'បានកែប្រែព័ត៌មានមុខវិជ្ជាជោគជ័យ!');
    await fetchSubjects();
  } catch (err) {
    alert(err.response?.data?.message || 'មានបញ្ហាក្នុងការកែប្រែមុខវិជ្ជា!');
  } finally {
    isSubmitting.value = false;
  }
};

const handleDelete = async (s) => {
  if (!confirm(`តើអ្នកពិតជាចង់លុបមុខវិជ្ជា "${s.nameKh || s.name}" នេះមែនទេ?`)) return;
  try {
    const res = await axios.delete(`/api/course-subjects/${s.id}`);
    alert(res.data.message || 'បានលុបមុខវិជ្ជាដោយជោគជ័យ!');
    await fetchSubjects();
  } catch (err) {
    alert(err.response?.data?.message || 'មិនអាចលុបមុខវិជ្ជានេះបានទេ!');
  }
};

const handlePrint = () => window.print();

const handleExport = () => {
  const csv = [
    ['កូដ', 'ឈ្មោះខ្មែរ', 'ឈ្មោះអង់គ្លេស', 'ប្រភេទមុខវិជ្ជា', 'ពិន្ទុអតិប្បរមា', 'ក្រេឌីតចែក', 'ម៉ោងសិក្សា/សប្តាហ៍', 'កម្រិតថ្នាក់'].join(','),
    ...subjectsList.value.map(s => [
      `"${s.code}"`,
      `"${s.nameKh || s.name}"`,
      `"${s.nameEn || s.description || ''}"`,
      `"${s.typeLabel || s.type || ''}"`,
      `"${s.max_score || 50}"`,
      `"${s.credit || 1}"`,
      `"${s.credit_hours || 3}"`,
      `"${s.grade_level || ''}"`
    ].join(','))
  ].join('\n');

  const blob = new Blob(["\uFEFF" + csv], { type: 'text/csv;charset=utf-8;' });
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = `Subjects_${new Date().toISOString().slice(0, 10)}.csv`;
  a.click();
};
</script>
