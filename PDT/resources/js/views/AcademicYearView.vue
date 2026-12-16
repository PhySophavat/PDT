<template>
  <div class="space-y-6 font-khmer">
    <!-- Header -->
    <PageHeader 
      :title="$t('academicYears.title')" 
      :breadcrumb="$t('nav.academics')" 
      :actionLabel="$t('academicYears.addYear')"
      @action="openCreateModal"
    />

    <!-- Sub Tabs -->
    <TabNav 
      v-model="activeTab" 
      :tabs="[
        { id: 'all', label: $t('academicYears.title'), icon: 'fa-solid fa-calendar-days' },
        { id: 'semesters', label: $t('academicYears.semester1') + ' & ' + $t('academicYears.semester2'), icon: 'fa-solid fa-layer-group' }
      ]"
    />

    <!-- 4 Statistics Summary Cards (Dynamic from Database) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="bg-white dark:bg-zinc-900/80 rounded-2xl p-4 xl:p-5 border border-black/5 dark:border-white/10 shadow-xs flex items-center justify-between gap-3 hover:border-black/10 dark:hover:border-white/20 transition-all min-w-0">
        <div class="min-w-0">
          <p class="text-xs font-medium text-slate-500 dark:text-zinc-400 truncate">{{ $t('academicYears.title') }}</p>
          <h3 class="text-xl xl:text-2xl font-bold tabular-nums text-slate-900 dark:text-zinc-50 mt-0.5 tracking-tight leading-tight xl:whitespace-nowrap">{{ stats.total || years.length }}</h3>
        </div>
        <div class="w-9 h-9 rounded-xl bg-blue-500/10 text-blue-600 dark:bg-blue-400/15 dark:text-blue-400 flex items-center justify-center shrink-0">
          <CalendarDays class="w-[18px] h-[18px]" />
        </div>
      </div>
      <div class="bg-white dark:bg-zinc-900/80 rounded-2xl p-4 xl:p-5 border border-black/5 dark:border-white/10 shadow-xs flex items-center justify-between gap-3 hover:border-black/10 dark:hover:border-white/20 transition-all min-w-0">
        <div class="min-w-0">
          <p class="text-xs font-medium text-slate-500 dark:text-zinc-400 truncate">{{ $t('academicYears.currentYear') }}</p>
          <h3 class="text-xl xl:text-2xl font-bold tabular-nums text-slate-900 dark:text-zinc-50 mt-0.5 tracking-tight leading-tight xl:whitespace-nowrap">{{ stats.currentYear || '2026-2027' }}</h3>
        </div>
        <div class="w-9 h-9 rounded-xl bg-indigo-500/10 text-indigo-600 dark:bg-indigo-400/15 dark:text-indigo-400 flex items-center justify-center shrink-0">
          <CalendarCheck class="w-[18px] h-[18px]" />
        </div>
      </div>
      <div class="bg-white dark:bg-zinc-900/80 rounded-2xl p-4 xl:p-5 border border-black/5 dark:border-white/10 shadow-xs flex items-center justify-between gap-3 hover:border-black/10 dark:hover:border-white/20 transition-all min-w-0">
        <div class="min-w-0">
          <p class="text-xs font-medium text-slate-500 dark:text-zinc-400 truncate">{{ $t('settings.currentSemester') }}</p>
          <h3 class="text-xl xl:text-2xl font-bold text-slate-900 dark:text-zinc-50 mt-0.5 tracking-tight leading-tight xl:whitespace-nowrap">{{ stats.currentSemester || $t('academicYears.semester1') }}</h3>
        </div>
        <div class="w-9 h-9 rounded-xl bg-amber-500/10 text-amber-600 dark:bg-amber-400/15 dark:text-amber-400 flex items-center justify-center shrink-0">
          <Layers class="w-[18px] h-[18px]" />
        </div>
      </div>
      <div class="bg-white dark:bg-zinc-900/80 rounded-2xl p-4 xl:p-5 border border-black/5 dark:border-white/10 shadow-xs flex items-center justify-between gap-3 hover:border-black/10 dark:hover:border-white/20 transition-all min-w-0">
        <div class="min-w-0">
          <p class="text-xs font-medium text-slate-500 dark:text-zinc-400 truncate">{{ $t('common.status') }}</p>
          <h3 class="text-xl xl:text-2xl font-bold text-slate-900 dark:text-zinc-50 mt-0.5 tracking-tight leading-tight xl:whitespace-nowrap">{{ stats.status || $t('common.active') }}</h3>
        </div>
        <div class="w-9 h-9 rounded-xl bg-emerald-500/10 text-emerald-600 dark:bg-emerald-400/15 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <BadgeCheck class="w-[18px] h-[18px]" />
        </div>
      </div>
    </div>

    <!-- Data Table -->
    <DataTable v-if="activeTab === 'all'" :loading="isLoading" :empty="years.length === 0" :colSpan="7" loadingText="កំពុងទាញយកឆ្នាំសិក្សា...">
      <template #header>
        <tr>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300">{{ $t('academicYears.yearName') }}</th>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300">{{ $t('academicYears.startDate') }}</th>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300">{{ $t('academicYears.endDate') }}</th>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300 text-center">{{ $t('academicYears.semester1') }}</th>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300 text-center">{{ $t('academicYears.semester2') }}</th>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300 text-center">{{ $t('common.status') }}</th>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300 text-right">{{ $t('common.actions') }}</th>
        </tr>
      </template>

      <template #body>
        <tr v-if="years.length === 0">
          <td colspan="7" class="py-10 text-center text-slate-400 dark:text-zinc-500 font-khmer">មិនមានទិន្នន័យឆ្នាំសិក្សានៅឡើយទេ</td>
        </tr>
        <tr v-for="y in years" :key="y.id" class="hover:bg-slate-50/70 dark:hover:bg-white/[0.03] transition-colors">
          <td class="py-3 px-4 font-mono font-bold text-blue-600 dark:text-blue-400 whitespace-nowrap">{{ y.name }}</td>
          <td class="py-3 px-4 text-slate-600 dark:text-zinc-400 whitespace-nowrap">{{ y.start }}</td>
          <td class="py-3 px-4 text-slate-600 dark:text-zinc-400 whitespace-nowrap">{{ y.end }}</td>
          <td class="py-3 px-4 text-center"><span class="bg-black/5 dark:bg-white/[0.05] px-2.5 py-1 rounded-md text-zinc-700 dark:text-zinc-300 font-medium tabular-nums whitespace-nowrap inline-block">{{ y.sem1 || '-' }}</span></td>
          <td class="py-3 px-4 text-center"><span class="bg-black/5 dark:bg-white/[0.05] px-2.5 py-1 rounded-md text-zinc-700 dark:text-zinc-300 font-medium tabular-nums whitespace-nowrap inline-block">{{ y.sem2 || '-' }}</span></td>
          <td class="py-3 px-4 text-center">
            <span :class="[
              (y.is_current || y.isCurrent) ? 'bg-emerald-500/10 text-emerald-600 border border-emerald-500/20 dark:bg-emerald-400/15 dark:text-emerald-400 rounded-full px-3 py-1 text-xs font-medium whitespace-nowrap' : 'bg-zinc-500/10 text-zinc-600 border border-zinc-500/20 dark:bg-white/[0.07] dark:text-zinc-400 rounded-full px-3 py-1 text-xs font-medium whitespace-nowrap'
            ]">
              {{ (y.is_current || y.isCurrent) ? $t('academicYears.current') : $t('academicYears.history') }}
            </span>
          </td>
          <td class="py-3 px-4 text-right space-x-1.5 whitespace-nowrap">
            <button 
              @click="openEditModal(y)" 
              type="button"
              class="whitespace-nowrap text-xs font-medium rounded-lg px-3 py-1.5 transition-colors bg-zinc-500/10 text-zinc-700 hover:bg-zinc-500/20 dark:bg-white/10 dark:text-zinc-200 dark:hover:bg-white/15"
            >
              {{ $t('common.edit') }}
            </button>
            <button 
              v-if="!(y.is_current || y.isCurrent)" 
              @click="setAsCurrent(y.id)" 
              type="button"
              class="whitespace-nowrap text-xs font-medium rounded-lg px-3 py-1.5 transition-colors bg-blue-500/10 text-blue-600 hover:bg-blue-500/20 dark:bg-blue-400/15 dark:text-blue-400 dark:hover:bg-blue-400/25 inline-flex items-center gap-1"
            >
              <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
              </svg>
              <span>{{ $t('academicYears.setAsCurrent') }}</span>
            </button>
            <span v-else class="whitespace-nowrap text-xs font-medium rounded-lg px-3 py-1.5 inline-flex items-center gap-1 bg-emerald-500/10 text-emerald-600 dark:bg-emerald-400/15 dark:text-emerald-400 cursor-default">
              ✓ {{ $t('common.active') }}
            </span>
          </td>
        </tr>
      </template>
    </DataTable>

    <!-- TAB 2: Semester Configuration -->
    <div v-else-if="activeTab === 'semesters'" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div v-if="years.length === 0" class="sm:col-span-2 py-10 px-4 text-center text-slate-400 dark:text-zinc-500 bg-white dark:bg-zinc-900/80 border border-dashed border-slate-200 dark:border-white/10 rounded-2xl">
        មិនមានទិន្នន័យឆមាសនៅឡើយទេ
      </div>
      <div v-for="y in years" :key="y.id" class="bg-white dark:bg-zinc-900/80 border border-black/5 dark:border-white/10 rounded-2xl p-4 sm:p-5 shadow-xs">
        <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100 dark:border-white/10">
          <h3 class="font-bold text-blue-600 dark:text-blue-400 whitespace-nowrap">{{ y.name }}</h3>
          <span :class="[
            (y.is_current || y.isCurrent) ? 'bg-emerald-500/10 text-emerald-600 border border-emerald-500/20 dark:bg-emerald-400/15 dark:text-emerald-400 rounded-full px-3 py-1 text-xs font-medium whitespace-nowrap' : 'bg-zinc-500/10 text-zinc-600 border border-zinc-500/20 dark:bg-white/[0.07] dark:text-zinc-400 rounded-full px-3 py-1 text-xs font-medium whitespace-nowrap'
          ]">
            {{ (y.is_current || y.isCurrent) ? $t('academicYears.current') : $t('academicYears.history') }}
          </span>
        </div>
        <div class="mt-3 space-y-2.5 text-xs">
          <div class="flex items-center justify-between gap-2">
            <span class="font-medium text-slate-500 dark:text-zinc-400">{{ $t('academicYears.semester1') }}</span>
            <span class="bg-black/5 dark:bg-white/[0.05] px-2.5 py-1 rounded-md text-zinc-700 dark:text-zinc-300 font-medium tabular-nums whitespace-nowrap inline-block">{{ y.sem1 || '-' }}</span>
          </div>
          <div class="flex items-center justify-between gap-2">
            <span class="font-medium text-slate-500 dark:text-zinc-400">{{ $t('academicYears.semester2') }}</span>
            <span class="bg-black/5 dark:bg-white/[0.05] px-2.5 py-1 rounded-md text-zinc-700 dark:text-zinc-300 font-medium tabular-nums whitespace-nowrap inline-block">{{ y.sem2 || '-' }}</span>
          </div>
          <div class="flex items-center justify-between gap-2 pt-1">
            <span class="font-medium text-slate-500 dark:text-zinc-400">{{ $t('academicYears.startDate') }} &rarr; {{ $t('academicYears.endDate') }}</span>
            <span class="text-slate-500 dark:text-zinc-400 tabular-nums whitespace-nowrap">{{ y.start || '-' }} &rarr; {{ y.end || '-' }}</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal: Add / Edit Academic Year -->
    <div 
      v-if="showModal" 
      class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs font-khmer transition-opacity"
      @click.self="showModal = false"
    >
      <div class="bg-white dark:bg-zinc-900/80 w-full max-w-lg rounded-3xl shadow-2xl border border-slate-100 dark:border-white/10 overflow-hidden transform transition-all">
        
        <!-- Modal Header -->
        <div class="bg-slate-50 dark:bg-white/[0.03] p-5 border-b border-slate-100 dark:border-white/10 flex items-center justify-between">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-blue-500/10 text-blue-600 dark:bg-blue-400/15 dark:text-blue-400 flex items-center justify-center text-xl">
              <i class="fa-solid fa-calendar-plus"></i>
            </div>
            <div>
              <h3 class="font-bold text-base text-slate-900 dark:text-zinc-50">
                {{ isEditMode ? 'កែប្រែឆ្នាំសិក្សា' : 'បន្ថែមឆ្នាំសិក្សាថ្មី' }}
              </h3>
              <p class="text-xs text-slate-500 dark:text-zinc-400">កំណត់ឈ្មោះឆ្នាំសិក្សា កាលបរិច្ឆេទ និងឆមាស</p>
            </div>
          </div>
          <button 
            @click="showModal = false" 
            class="w-8 h-8 rounded-full bg-black/5 hover:bg-black/10 dark:bg-white/10 dark:hover:bg-white/15 flex items-center justify-center text-slate-500 dark:text-zinc-400 transition"
          >
            ✕
          </button>
        </div>

        <!-- Modal Form Body -->
        <form @submit.prevent="submitForm" class="p-6 space-y-4 text-xs text-slate-700 dark:text-zinc-300">
          
          <!-- Year Name -->
          <div>
            <label class="block font-semibold text-slate-800 dark:text-zinc-100 mb-1.5">
              ឈ្មោះឆ្នាំសិក្សា <span class="text-red-500">*</span>
            </label>
            <div class="relative">
              <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 dark:text-zinc-500">
                <i class="fa-regular fa-calendar-days text-xs"></i>
              </span>
              <input 
                type="text" 
                v-model="form.name" 
                required 
                placeholder="ឧ. 2026-2027" 
                class="w-full pl-9 pr-3.5 py-2.5 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 rounded-xl font-bold text-slate-800 dark:text-zinc-100 focus:bg-white dark:focus:bg-zinc-800/80 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
              />
            </div>
            <p class="text-[10px] text-slate-400 dark:text-zinc-500 mt-1">ទម្រង់ឆ្នាំ៖ YYYY-YYYY (ឧ. 2025-2026, 2026-2027)</p>
          </div>

          <!-- Start & End Date -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block font-semibold text-slate-800 dark:text-zinc-100 mb-1.5">
                កាលបរិច្ឆេទចាប់ផ្តើម <span class="text-red-500">*</span>
              </label>
              <input 
                type="date" 
                v-model="form.start_date" 
                required 
                class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl font-medium focus:bg-white dark:focus:bg-zinc-800/80 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
              />
            </div>
            <div>
              <label class="block font-semibold text-slate-800 dark:text-zinc-100 mb-1.5">
                កាលបរិច្ឆេទបញ្ចប់ <span class="text-red-500">*</span>
              </label>
              <input 
                type="date" 
                v-model="form.end_date" 
                required 
                class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl font-medium focus:bg-white dark:focus:bg-zinc-800/80 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
              />
            </div>
          </div>

          <!-- Semesters -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block font-semibold text-slate-800 dark:text-zinc-100 mb-1.5">
                ឆមាសទី ១
              </label>
              <input 
                type="text" 
                v-model="form.semester_1" 
                placeholder="Oct-Feb" 
                class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl font-medium focus:bg-white dark:focus:bg-zinc-800/80 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
              />
            </div>
            <div>
              <label class="block font-semibold text-slate-800 dark:text-zinc-100 mb-1.5">
                ឆមាសទី ២
              </label>
              <input 
                type="text" 
                v-model="form.semester_2" 
                placeholder="Mar-Jul" 
                class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl font-medium focus:bg-white dark:focus:bg-zinc-800/80 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
              />
            </div>
          </div>

          <!-- Current Year / Active Checkbox -->
          <div class="p-3.5 bg-blue-50/70 dark:bg-blue-400/10 border border-blue-200/80 dark:border-blue-400/20 rounded-2xl space-y-2">
            <label class="flex items-center gap-2.5 cursor-pointer">
              <input 
                type="checkbox" 
                v-model="form.is_current" 
                class="w-4 h-4 text-blue-600 rounded-md focus:ring-0 cursor-pointer"
              />
              <span class="font-bold text-slate-900 dark:text-zinc-50">កំណត់ជាឆ្នាំសិក្សាបច្ចុប្បន្ន (សកម្ម)</span>
            </label>
            <p class="text-[11px] text-slate-500 dark:text-zinc-400 pl-6.5">
              ប្រសិនបើបើក ឆ្នាំសិក្សានេះនឹងក្លាយជាឆ្នាំសិក្សាគោលសម្រាប់កត់ត្រាវត្តមាន ពិន្ទុ និងការចុះឈ្មោះសិស្ស។
            </p>
          </div>

          <!-- Modal Action Buttons -->
          <div class="p-5 bg-slate-50 dark:bg-white/[0.03] border-t border-slate-200 dark:border-white/10 -mx-6 -mb-6 mt-4 flex items-center justify-end gap-3">
            <button 
              @click="showModal = false" 
              type="button" 
              class="px-5 py-2.5 bg-white dark:bg-white/10 border border-slate-300 dark:border-white/10 hover:bg-slate-100 dark:hover:bg-white/15 text-slate-700 dark:text-zinc-200 rounded-xl font-semibold transition"
            >
              បោះបង់
            </button>
            <button 
              :disabled="isSubmitting" 
              type="submit" 
              class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold shadow-md shadow-blue-600/30 dark:shadow-none transition flex items-center gap-2 disabled:opacity-50"
            >
              <svg v-if="isSubmitting" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
              </svg>
              <i v-else class="fa-solid fa-floppy-disk"></i>
              <span>{{ isSubmitting ? 'កំពុងរក្សាទុក...' : (isEditMode ? 'រក្សាទុកការកែប្រែ' : 'បង្កើតឆ្នាំសិក្សា') }}</span>
            </button>
          </div>

        </form>

      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, onMounted, onActivated } from 'vue';
import { useI18n } from 'vue-i18n';
import axios from 'axios';
import PageHeader from '../components/PageHeader.vue';
import TabNav from '../components/TabNav.vue';
import { CalendarDays, CalendarCheck, Layers, BadgeCheck } from 'lucide-vue-next';
import DataTable from '../components/DataTable.vue';

const { t } = useI18n();
const activeTab = ref('all');

const years = ref([]);
const isLoading = ref(true);
const stats = ref({
  total: 0,
  currentYear: localStorage.getItem('pdt_current_academic_year') || window.__INITIAL_SETTINGS__?.current_academic_year || '2026-2027',
  currentSemester: 'ឆមាសទី ១',
  status: 'សកម្ម'
});

// Hydrate from localStorage
try {
  const cached = localStorage.getItem('pdt_cached_academic_years');
  if (cached) {
    const d = JSON.parse(cached);
    if (d.years && d.years.length) {
      years.value = d.years;
      isLoading.value = false;
    }
    if (d.stats) stats.value = { ...stats.value, ...d.stats };
  }
} catch (e) {}

// Modal State
const showModal = ref(false);
const isEditMode = ref(false);
const editingId = ref(null);
const isSubmitting = ref(false);

const form = ref({
  name: '',
  start_date: '',
  end_date: '',
  semester_1: 'Oct-Feb',
  semester_2: 'Mar-Jul',
  is_current: false,
});

const fetchAcademicYears = async () => {
  if (years.value.length === 0) {
    isLoading.value = true;
  }
  try {
    const res = await axios.get('/api/academic-years', { params: { _t: Date.now() } });
    if (res.data) {
      if (res.data.years) {
        years.value = res.data.years;
        try {
          localStorage.setItem('pdt_cached_academic_years', JSON.stringify(res.data));
        } catch (e) {}
      }
      if (res.data.stats) {
        stats.value = res.data.stats;
        if (res.data.stats.currentYear) {
          localStorage.setItem('pdt_current_academic_year', res.data.stats.currentYear);
        }
      }
    }
  } catch (err) {
    console.error('Failed to load academic years:', err);
  } finally {
    isLoading.value = false;
  }
};

onMounted(() => {
  fetchAcademicYears();
});

onActivated(() => {
  fetchAcademicYears();
});

// Open Create Modal
const openCreateModal = () => {
  isEditMode.value = false;
  editingId.value = null;

  const currentYr = new Date().getFullYear();
  form.value = {
    name: `${currentYr}-${currentYr + 1}`,
    start_date: `${currentYr}-10-01`,
    end_date: `${currentYr + 1}-07-31`,
    semester_1: 'Oct-Feb',
    semester_2: 'Mar-Jul',
    is_current: false,
  };
  showModal.value = true;
};

// Open Edit Modal
const openEditModal = (year) => {
  isEditMode.value = true;
  editingId.value = year.id;

  form.value = {
    name: year.name,
    start_date: year.start_date || '',
    end_date: year.end_date || '',
    semester_1: year.sem1 || 'Oct-Feb',
    semester_2: year.sem2 || 'Mar-Jul',
    is_current: Boolean(year.is_current || year.isCurrent),
  };
  showModal.value = true;
};

// Submit Create or Update
const submitForm = async () => {
  isSubmitting.value = true;
  try {
    let res;
    if (isEditMode.value && editingId.value) {
      res = await axios.put(`/api/academic-years/${editingId.value}`, form.value);
    } else {
      res = await axios.post('/api/academic-years', form.value);
    }

    if (res.data && res.data.success) {
      alert(res.data.message || 'បានរក្សាទុកឆ្នាំសិក្សាដោយជោគជ័យ!');
      showModal.value = false;
      await fetchAcademicYears();
    }
  } catch (err) {
    console.error('Failed to save academic year:', err);
    alert(err.response?.data?.message || 'ការរក្សាទុកឆ្នាំសិក្សាបានបរាជ័យ សូមពិនិត្យព័ត៌មានម្តងទៀត។');
  } finally {
    isSubmitting.value = false;
  }
};

// Set as Current Academic Year
const setAsCurrent = async (id) => {
  try {
    const res = await axios.post(`/api/academic-years/${id}/set-current`);
    if (res.data && res.data.success) {
      if (res.data.year?.name) {
        localStorage.setItem('pdt_current_academic_year', res.data.year.name);
        window.dispatchEvent(new CustomEvent('pdt-settings-saved', {
          detail: {
            current_academic_year: res.data.year.name
          }
        }));
      }
      alert(res.data.message || 'បានកំណត់ជាឆ្នាំសិក្សាបច្ចុប្បន្នដោយជោគជ័យ!');
      await fetchAcademicYears();
    }
  } catch (err) {
    console.error('Failed to set current academic year:', err);
    alert('ការកំណត់ឆ្នាំសិក្សាបច្ចុប្បន្នបានបរាជ័យ');
  }
};

const handlePrint = () => window.print();
const handleDownload = () => window.location.href = '/api/settings/backup';
</script>
