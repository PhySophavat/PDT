<template>
  <div class="space-y-6 pt-6">
    <!-- Header -->
    <PageHeader 
      :title="$t('classes.title')" 
      :breadcrumb="$t('classes.classList')" 
      :actionLabel="$t('classes.addClass')"
      @action="openCreateModal"
    />

    <!-- Sub Tabs -->
    <TabNav 
      v-model="activeTab" 
      :tabs="[
        { id: 'all', label: $t('classes.classList'), icon: 'fa-solid fa-chalkboard' },
        { id: 'grades', label: `${$t('classes.gradeLevel')} (7-12)`, icon: 'fa-solid fa-layer-group' },
        { id: 'promote', label: $t('classes.promoteStudents'), icon: 'fa-solid fa-graduation-cap' },
        { id: 'transfers', label: $t('classes.transferStudent'), icon: 'fa-solid fa-arrows-rotate' }
      ]"
    />

    <!-- 4 Statistics Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <StatCard :title="$t('classes.totalClasses')" :value="classesList.length" icon="graduation" bgColor="bg-blue-500/10 dark:bg-blue-400/15" iconColor="text-blue-600 dark:text-blue-400" borderColor="border-transparent" />
      <StatCard :title="$t('classes.totalCapacity')" :value="totalCapacity" icon="document" bgColor="bg-blue-500/10 dark:bg-blue-400/15" iconColor="text-blue-600 dark:text-blue-400" borderColor="border-transparent" />
      <StatCard :title="$t('classes.enrolled')" :value="totalEnrolled" icon="users" bgColor="bg-blue-500/10 dark:bg-blue-400/15" iconColor="text-blue-600 dark:text-blue-400" borderColor="border-transparent" />
      <StatCard :title="$t('classes.activeRooms')" :value="activeRoomsCount" icon="server" bgColor="bg-blue-500/10 dark:bg-blue-400/15" iconColor="text-blue-600 dark:text-blue-400" borderColor="border-transparent" />
    </div>

    <!-- Filter Bar (For Tab 'all') -->
    <FilterBar v-if="activeTab === 'all' || activeTab === 'grades'">
      <template #left>
        <div class="flex items-center gap-2">
          <input 
            v-model="searchQuery"
            type="text" 
            :placeholder="`${$t('common.search')} ${$t('classes.className')} (7A, 8B, 12C)...`" 
            class="px-3.5 py-1.5 bg-white dark:bg-white/[0.06] border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-xs w-60 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
          />
        </div>
      </template>

      <template #right>
        <div class="inline-flex items-center gap-1 p-1 rounded-xl bg-black/5 dark:bg-white/[0.06] border border-black/5 dark:border-white/10">
          <button
            type="button"
            @click="gradeFilter = 'all'"
            :class="[
              'px-3 py-1.5 rounded-lg text-xs font-medium whitespace-nowrap transition cursor-pointer',
              gradeFilter === 'all' ? 'bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white shadow-xs' : 'text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-white'
            ]"
          >
            {{ $t('common.all') }}
          </button>
          <button
            v-for="g in [7, 8, 9, 10, 11, 12]"
            :key="g"
            type="button"
            @click="gradeFilter = g.toString()"
            :class="[
              'px-3 py-1.5 rounded-lg text-xs font-medium whitespace-nowrap transition cursor-pointer',
              gradeFilter === g.toString() ? 'bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white shadow-xs' : 'text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-white'
            ]"
          >
            ថ្នាក់ទី{{ g }}
          </button>
        </div>

        <select v-model="yearFilter" class="px-3.5 py-1.5 bg-white dark:bg-white/[0.06] border border-slate-200 dark:border-white/10 text-slate-700 dark:text-zinc-200 rounded-xl text-xs font-medium focus:outline-none">
          <option value="">{{ $t('common.all') }} ឆ្នាំសិក្សា</option>
          <option v-for="y in academicYearsList" :key="y.id" :value="y.id">{{ y.name }}</option>
        </select>
      </template>
    </FilterBar>

    <!-- Tab 1: All Classes Table View -->
    <DataTable v-if="activeTab === 'all'" :loading="isLoading" :empty="filteredClasses.length === 0" :colSpan="7" loadingText="កំពុងទាញយកទិន្នន័យថ្នាក់រៀន...">
      <template #header>
        <tr>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-400">{{ $t('classes.className') }}</th>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-400">{{ $t('classes.gradeLevel') }}</th>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-400">{{ $t('classes.classTeacher') }}</th>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-400">{{ $t('classes.roomNumber') }}</th>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-400 text-center">{{ $t('classes.capacity') }}</th>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-400 text-center">{{ $t('classes.enrolled') }}</th>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-400 text-right">{{ $t('common.actions') }}</th>
        </tr>
      </template>

      <template #body>
        <tr v-if="filteredClasses.length === 0">
          <td colspan="7" class="py-10 text-center text-slate-400 dark:text-zinc-500">{{ $t('common.noData') }}</td>
        </tr>
        <tr v-for="c in filteredClasses" :key="c.id || c.name" class="hover:bg-black/[0.02] dark:hover:bg-white/[0.03] transition-colors">
          <td class="py-3 px-4 font-bold text-blue-600 dark:text-blue-400">
            <span class="inline-flex items-center gap-1.5">
              <span class="w-2 h-2 rounded-full bg-blue-500"></span>
              ថ្នាក់ {{ c.name }}
            </span>
          </td>
          <td class="py-3 px-4 font-medium text-slate-700 dark:text-zinc-300">{{ $t('classes.gradeLevel') }} {{ c.grade }}</td>
          <td class="py-3 px-4 text-slate-600 dark:text-zinc-400 font-medium">
            <span v-if="c.teacher" class="text-zinc-900 dark:text-zinc-100 font-medium">{{ c.teacher }}</span>
            <span v-else class="text-zinc-500 dark:text-zinc-400 italic text-xs">មិនទាន់ចាត់តាំង</span>
          </td>
          <td class="py-3 px-4 font-mono text-slate-600 dark:text-zinc-400">{{ c.room || 'បន្ទប់ ' + c.name }}</td>
          <td class="py-3 px-4 text-center font-semibold tabular-nums text-slate-600 dark:text-zinc-300">{{ c.capacity }} នាក់</td>
          <td class="py-3 px-4 text-center">
            <span :class="[
              'px-2.5 py-0.5 rounded-full text-xs font-semibold whitespace-nowrap',
              c.enrolled === 0 ? 'bg-zinc-500/10 text-zinc-500 dark:bg-white/[0.06] dark:text-zinc-400' : (c.enrolled >= c.capacity ? 'bg-red-500/10 text-red-600 dark:bg-red-400/15 dark:text-red-400' : 'bg-emerald-500/10 text-emerald-600 dark:bg-emerald-400/15 dark:text-emerald-400')
            ]">
              {{ c.enrolled }} នាក់
            </span>
          </td>
          <td class="py-3 px-4 text-right space-x-1.5 whitespace-nowrap">
            <button @click="router.push(`/students?grade=${c.name}`)" class="bg-blue-500/10 text-blue-600 hover:bg-blue-500/20 dark:bg-blue-400/15 dark:text-blue-400 dark:hover:bg-blue-400/25 rounded-lg px-2.5 py-1.5 text-xs font-medium whitespace-nowrap transition">
              {{ $t('students.title') }}
            </button>
            <button @click="openEditModal(c)" class="bg-zinc-500/10 text-zinc-700 hover:bg-zinc-500/20 dark:bg-white/10 dark:text-zinc-200 dark:hover:bg-white/15 rounded-lg px-2.5 py-1.5 text-xs font-medium whitespace-nowrap transition">
              {{ $t('common.edit') }}
            </button>
            <button @click="handleDelete(c)" class="bg-red-500/10 text-red-600 hover:bg-red-500/20 dark:bg-red-400/15 dark:text-red-400 dark:hover:bg-red-400/25 rounded-lg px-2.5 py-1.5 text-xs font-medium whitespace-nowrap transition">
              {{ $t('common.delete') }}
            </button>
          </td>
        </tr>
      </template>
    </DataTable>

    <!-- Tab 2: Grouped by Grade Levels (7 to 12) -->
    <div v-else-if="activeTab === 'grades'" class="space-y-6">
      <div v-for="g in [7, 8, 9, 10, 11, 12]" :key="g" class="bg-white dark:bg-zinc-900/70 border border-black/5 dark:border-white/10 rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100 dark:border-white/10">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-600 dark:bg-blue-400/15 dark:text-blue-400 flex items-center justify-center font-black text-lg">
              {{ g }}
            </div>
            <div>
              <h3 class="font-bold text-slate-800 dark:text-zinc-100 text-base">កម្រិតថ្នាក់ទី {{ g }}</h3>
              <p class="text-xs text-slate-500 dark:text-zinc-400">មានចំនួន {{ classesByGrade(g).length }} ថ្នាក់សរុប</p>
            </div>
          </div>
          <button @click="openCreateForGrade(g)" class="px-3 py-1.5 bg-blue-500/10 text-blue-600 hover:bg-blue-500/20 dark:bg-blue-400/15 dark:text-blue-400 dark:hover:bg-blue-400/25 rounded-xl text-xs font-semibold whitespace-nowrap transition">
            + បន្ថែមថ្នាក់ទី {{ g }}
          </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
          <div 
            v-for="c in classesByGrade(g)" 
            :key="c.id || c.name"
            class="p-4 rounded-xl border border-slate-100 dark:border-white/10 bg-slate-50/50 dark:bg-white/[0.04] hover:bg-blue-50/40 dark:hover:bg-white/[0.06] hover:border-blue-200 dark:hover:border-white/20 transition-all flex flex-col justify-between"
          >
            <div>
              <div class="flex items-center justify-between mb-2">
                <span class="font-bold text-blue-700 dark:text-blue-400 text-lg">ថ្នាក់ {{ c.name }}</span>
                <span class="text-xs font-semibold px-2 py-0.5 rounded-md bg-white dark:bg-white/[0.06] border border-slate-200 dark:border-white/10 text-slate-600 dark:text-zinc-300">
                  {{ c.enrolled }}/{{ c.capacity }} នាក់
                </span>
              </div>
              <p class="text-xs text-slate-600 dark:text-zinc-400 mb-1">
                <strong>គ្រូបន្ទុក:</strong> {{ c.teacher || 'មិនទាន់ចាត់តាំង' }}
              </p>
              <p class="text-xs text-slate-500 dark:text-zinc-500 font-mono">
                {{ c.room || 'បន្ទប់ ' + c.name }}
              </p>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-200/60 dark:border-white/10 flex items-center justify-between text-xs">
              <button @click="openEditModal(c)" class="text-blue-600 dark:text-blue-400 font-medium hover:underline">
                {{ $t('common.edit') }}
              </button>
              <button @click="router.push(`/students?grade=${c.name}`)" class="text-slate-600 dark:text-zinc-400 font-medium hover:text-slate-900 dark:hover:text-white">
                មើលសិស្ស &rarr;
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Tab 3: Promote Students Form -->
    <div v-else-if="activeTab === 'promote'" class="space-y-4">
      <div class="flex items-center gap-3">
        <div class="w-11 h-11 rounded-2xl bg-emerald-500/10 text-emerald-600 dark:bg-emerald-400/15 dark:text-emerald-400 flex items-center justify-center text-lg shrink-0">
          <i class="fa-solid fa-graduation-cap"></i>
        </div>
        <div>
          <h3 class="font-bold text-slate-800 dark:text-zinc-100 text-lg">ឡើងថ្នាក់សិស្សស្វ័យប្រវត្តិ</h3>
          <p class="text-xs text-slate-500 dark:text-zinc-400">ផ្ទេរសិស្សពីថ្នាក់ចាស់ ទៅថ្នាក់ថ្មីក្នុងឆ្នាំសិក្សាថ្មី</p>
        </div>
      </div>

      <form @submit.prevent="submitPromote" class="space-y-4">
        <div class="grid grid-cols-1 lg:grid-cols-[1fr_auto_1fr] gap-4 items-center">
          <!-- Source Card -->
          <div class="bg-white dark:bg-zinc-900/80 border border-black/5 dark:border-white/10 rounded-2xl p-5 shadow-xs space-y-4">
            <div>
              <h4 class="font-bold text-slate-800 dark:text-zinc-100 text-sm">ថ្នាក់ដើម</h4>
              <p class="text-xs text-slate-500 dark:text-zinc-400 mt-0.5">ឆ្នាំសិក្សាចាស់ និងថ្នាក់បច្ចុប្បន្នរបស់សិស្ស</p>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-200 mb-1.5">ឆ្នាំសិក្សាដើម</label>
              <select v-model="promoteForm.source_year_id" class="w-full px-3.5 py-2.5 bg-white dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                <option value="">-- ឆ្នាំសិក្សាបច្ចុប្បន្ន --</option>
                <option v-for="y in academicYearsList" :key="y.id" :value="y.id">{{ y.name }}</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-200 mb-1.5">ថ្នាក់បច្ចុប្បន្ន *</label>
              <select v-model="promoteForm.current_class" required class="w-full px-3.5 py-2.5 bg-white dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                <option value="">-- សូមជ្រើសរើសថ្នាក់បច្ចុប្បន្ន --</option>
                <option v-for="c in classesList" :key="c.id" :value="c.name">
                  ថ្នាក់ {{ c.name }} (មានសិស្ស {{ c.enrolled }} នាក់)
                </option>
              </select>
            </div>
          </div>

          <!-- Arrow indicator -->
          <div class="flex items-center justify-center">
            <div class="w-10 h-10 rounded-full bg-blue-500/10 text-blue-600 dark:bg-blue-400/15 dark:text-blue-400 flex items-center justify-center shadow-xs">
              <i class="fa-solid fa-arrow-right rotate-90 lg:rotate-0 text-sm"></i>
            </div>
          </div>

          <!-- Target Card -->
          <div class="bg-white dark:bg-zinc-900/80 border border-black/5 dark:border-white/10 rounded-2xl p-5 shadow-xs space-y-4">
            <div>
              <h4 class="font-bold text-slate-800 dark:text-zinc-100 text-sm">ថ្នាក់គោលដៅ</h4>
              <p class="text-xs text-slate-500 dark:text-zinc-400 mt-0.5">ឆ្នាំសិក្សាថ្មី និងថ្នាក់ដែលត្រូវឡើងទៅ</p>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-200 mb-1.5">ឆ្នាំសិក្សាថ្មី</label>
              <select v-model="promoteForm.target_year_id" class="w-full px-3.5 py-2.5 bg-white dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                <option value="">-- ឆ្នាំសិក្សាបន្ទាប់ --</option>
                <option v-for="y in academicYearsList" :key="y.id" :value="y.id">{{ y.name }}</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-200 mb-1.5">ថ្នាក់បន្ទាប់ដែលត្រូវឡើង *</label>
              <select v-model="promoteForm.next_class" required class="w-full px-3.5 py-2.5 bg-white dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                <option value="">-- សូមជ្រើសរើសថ្នាក់គោលដៅ --</option>
                <option v-for="c in classesList" :key="c.id" :value="c.name">
                  ថ្នាក់ {{ c.name }}
                </option>
              </select>
            </div>
            <div v-if="promoteTargetClass" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium bg-black/5 dark:bg-white/[0.06] text-zinc-600 dark:text-zinc-300 tabular-nums whitespace-nowrap">
              <i class="fa-solid fa-users text-[9px]"></i>
              <span>ចំណុះបន្ទប់: {{ promoteTargetClass.enrolled }} / {{ promoteTargetClass.capacity }} នាក់</span>
            </div>
          </div>
        </div>

        <!-- Student Selection Checklist -->
        <div class="bg-white dark:bg-zinc-900/80 border border-black/5 dark:border-white/10 rounded-2xl p-5 shadow-xs space-y-4">
          <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
              <h4 class="font-bold text-slate-800 dark:text-zinc-100 text-sm">ជ្រើសរើសសិស្សដែលត្រូវឡើងថ្នាក់</h4>
              <p class="text-xs text-slate-500 dark:text-zinc-400 mt-0.5">សិស្សទាំងអស់ក្នុងថ្នាក់ដើមត្រូវបានជ្រើសរើសជាមុន — ដកសញ្ញា ចំពោះសិស្សដែលមិនឡើងថ្នាក់</p>
            </div>
            <span class="px-2.5 py-1 rounded-full text-[11px] font-medium bg-blue-500/10 text-blue-600 dark:bg-blue-400/15 dark:text-blue-400 tabular-nums whitespace-nowrap">
              បានជ្រើសរើស: {{ promoteSelectedCount }} នាក់
            </span>
          </div>

          <div class="flex flex-col sm:flex-row gap-2">
            <div class="relative flex-1">
              <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 dark:text-zinc-500 pointer-events-none">
                <i class="fa-solid fa-magnifying-glass text-[11px]"></i>
              </span>
              <input
                v-model="promoteSearch"
                type="text"
                placeholder="ស្វែងរកតាមឈ្មោះសិស្ស ឬអត្តលេខ..."
                class="w-full pl-8 pr-3 py-2 bg-white dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-500/20"
              />
            </div>
            <button
              type="button"
              @click="toggleSelectAllPromote"
              class="px-3.5 py-2 bg-zinc-500/10 text-zinc-700 hover:bg-zinc-500/20 dark:bg-white/10 dark:text-zinc-200 dark:hover:bg-white/15 rounded-xl text-xs font-medium whitespace-nowrap transition-colors cursor-pointer"
            >
              {{ allPromoteSelected ? 'ដកការជ្រើសរើស' : 'ជ្រើសរើសទាំងអស់' }}
            </button>
          </div>

          <div v-if="!promoteForm.current_class" class="py-8 text-center text-xs text-slate-400 dark:text-zinc-500">
            សូមជ្រើសរើសថ្នាក់ដើមជាមុនសិន ដើម្បីបង្ហាញបញ្ជីសិស្ស
          </div>
          <div v-else-if="promoteSourceStudents.length === 0" class="py-8 text-center text-xs text-slate-400 dark:text-zinc-500">
            ថ្នាក់ {{ promoteForm.current_class }} មិនទាន់មានសិស្សឡើយ
          </div>
          <div v-else-if="filteredPromoteStudents.length === 0" class="py-8 text-center text-xs text-slate-400 dark:text-zinc-500">
            រកមិនឃើញសិស្សដែលស្វែងរក
          </div>
          <div v-else class="overflow-x-auto">
            <table class="w-full text-left text-xs whitespace-nowrap">
              <thead>
                <tr class="bg-slate-50 dark:bg-white/[0.03] text-slate-600 dark:text-zinc-400 font-semibold border-b border-slate-200 dark:border-white/10">
                  <th class="py-2.5 px-3 w-10"></th>
                  <th class="py-2.5 px-3">សិស្ស</th>
                  <th class="py-2.5 px-3">អត្តលេខ</th>
                  <th class="py-2.5 px-3">ភេទ</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-white/[0.06]">
                <tr v-for="st in filteredPromoteStudents" :key="st.id" class="hover:bg-black/[0.02] dark:hover:bg-white/[0.03] transition-colors">
                  <td class="py-2.5 px-3">
                    <input type="checkbox" :value="st.id" v-model="selectedPromotionIds" class="w-4 h-4 accent-blue-600 cursor-pointer" />
                  </td>
                  <td class="py-2.5 px-3">
                    <span class="inline-flex items-center gap-2.5">
                      <span class="w-8 h-8 rounded-full bg-blue-500/10 text-blue-600 dark:bg-blue-400/15 dark:text-blue-400 flex items-center justify-center text-[11px] font-bold shrink-0">{{ studentInitials(st.name) }}</span>
                      <span class="font-bold text-slate-800 dark:text-zinc-100">{{ st.name }}</span>
                    </span>
                  </td>
                  <td class="py-2.5 px-3 font-mono tabular-nums text-slate-600 dark:text-zinc-400">{{ st.student_id_card || '-' }}</td>
                  <td class="py-2.5 px-3">
                    <span :class="[
                      'px-2 py-0.5 rounded-full text-[11px] font-medium whitespace-nowrap',
                      (st.gender === 'female' || st.gender === 'ស្រី') ? 'bg-rose-500/10 text-rose-600 dark:bg-rose-400/15 dark:text-rose-400' : 'bg-blue-500/10 text-blue-600 dark:bg-blue-400/15 dark:text-blue-400'
                    ]">{{ genderLabel(st.gender) }}</span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="p-3.5 bg-amber-50 dark:bg-amber-400/10 border border-amber-200/80 dark:border-amber-400/20 rounded-xl text-xs text-amber-800 dark:text-amber-300 leading-relaxed">
            ⚠️ <strong>ចំណាំ:</strong> សិស្សដែលបានជ្រើសរើសខាងលើនឹងត្រូវផ្លាស់ប្តូរទៅកាន់ថ្នាក់ថ្មីដោយស្វ័យប្រវត្តិក្នុងមូលដ្ឋានទិន្នន័យ។
          </div>
        </div>

        <!-- Sticky confirmation bar -->
        <div class="sticky bottom-4 z-10 bg-white/80 dark:bg-zinc-900/80 backdrop-blur-xl border border-black/5 dark:border-white/10 rounded-2xl p-4 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <p class="text-xs text-slate-600 dark:text-zinc-300 leading-relaxed">
            ផ្ទេរសិស្ស <strong class="tabular-nums">{{ promoteSelectedCount }}</strong> នាក់ ពីថ្នាក់ <strong>{{ promoteForm.current_class || '—' }}</strong> ទៅ <strong>{{ promoteForm.next_class || '—' }}</strong>
          </p>
          <button type="submit" :disabled="isPromoting" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white font-medium rounded-xl shadow-sm transition whitespace-nowrap disabled:opacity-50 flex items-center justify-center gap-2">
            <span v-if="isPromoting">កំពុងដំណើរការឡើងថ្នាក់...</span>
            <span v-else>អនុវត្តការឡើងថ្នាក់ &rarr;</span>
          </button>
        </div>
      </form>
    </div>

    <!-- Tab 4: Transfer Single Student -->
    <div v-else-if="activeTab === 'transfers'" class="space-y-4">
      <div class="flex items-center gap-3">
        <div class="w-11 h-11 rounded-2xl bg-blue-500/10 text-blue-600 dark:bg-blue-400/15 dark:text-blue-400 flex items-center justify-center text-lg shrink-0">
          <i class="fa-solid fa-arrows-rotate"></i>
        </div>
        <div>
          <h3 class="font-bold text-slate-800 dark:text-zinc-100 text-lg">ផ្ទេរថ្នាក់សិស្សបុគ្គល</h3>
          <p class="text-xs text-slate-500 dark:text-zinc-400">ប្តូរថ្នាក់រៀនសម្រាប់សិស្សម្នាក់ៗយ៉ាងឆាប់រហ័ស</p>
        </div>
      </div>

      <form @submit.prevent="submitTransfer" class="space-y-4">
        <div class="grid grid-cols-1 lg:grid-cols-[1fr_auto_1fr] gap-4 items-center">
          <!-- Step 1: Select student -->
          <div class="bg-white dark:bg-zinc-900/80 border border-black/5 dark:border-white/10 rounded-2xl p-5 shadow-xs space-y-4">
            <div class="flex items-center gap-2.5">
              <span class="w-6 h-6 rounded-full bg-blue-500/10 text-blue-600 dark:bg-blue-400/15 dark:text-blue-400 flex items-center justify-center text-[11px] font-bold shrink-0">១</span>
              <h4 class="font-bold text-slate-800 dark:text-zinc-100 text-sm">ស្វែងរក និងជ្រើសរើសសិស្ស</h4>
            </div>
            <div class="relative">
              <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 dark:text-zinc-500 pointer-events-none">
                <i class="fa-solid fa-magnifying-glass text-[11px]"></i>
              </span>
              <input
                v-model="transferSearch"
                type="text"
                placeholder="ស្វែងរកតាមឈ្មោះសិស្ស អត្តលេខ ឬថ្នាក់..."
                class="w-full pl-8 pr-3 py-2.5 bg-white dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20"
              />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-200 mb-1.5">ជ្រើសរើសសិស្សដែលត្រូវផ្ទេរ *</label>
              <select v-model="transferForm.student_id" required class="w-full px-3.5 py-2.5 bg-white dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                <option value="">-- សូមជ្រើសរើសសិស្ស --</option>
                <option v-for="s in transferStudentOptions" :key="s.id" :value="s.id">
                  {{ s.name }} ({{ s.student_id_card || 'អត្តលេខ' }}) - ថ្នាក់បច្ចុប្បន្ន: {{ s.grade || 'គ្មាន' }}
                </option>
              </select>
            </div>
            <div v-if="selectedTransferStudent" class="flex items-center gap-2.5 p-3 rounded-xl bg-black/[0.03] dark:bg-white/[0.04] border border-black/5 dark:border-white/10">
              <span class="w-8 h-8 rounded-full bg-blue-500/10 text-blue-600 dark:bg-blue-400/15 dark:text-blue-400 flex items-center justify-center text-[11px] font-bold shrink-0">{{ studentInitials(selectedTransferStudent.name) }}</span>
              <div class="min-w-0 text-xs">
                <p class="font-bold text-slate-800 dark:text-zinc-100 truncate">{{ selectedTransferStudent.name }}</p>
                <p class="text-slate-500 dark:text-zinc-400 tabular-nums mt-0.5">{{ selectedTransferStudent.student_id_card || '-' }} · ថ្នាក់បច្ចុប្បន្ន: {{ selectedTransferStudent.grade || 'គ្មាន' }}</p>
              </div>
            </div>
          </div>

          <!-- Arrow indicator -->
          <div class="flex items-center justify-center">
            <div class="w-10 h-10 rounded-full bg-blue-500/10 text-blue-600 dark:bg-blue-400/15 dark:text-blue-400 flex items-center justify-center shadow-xs">
              <i class="fa-solid fa-arrow-right rotate-90 lg:rotate-0 text-sm"></i>
            </div>
          </div>

          <!-- Step 2: Target class -->
          <div class="bg-white dark:bg-zinc-900/80 border border-black/5 dark:border-white/10 rounded-2xl p-5 shadow-xs space-y-4">
            <div class="flex items-center gap-2.5">
              <span class="w-6 h-6 rounded-full bg-emerald-500/10 text-emerald-600 dark:bg-emerald-400/15 dark:text-emerald-400 flex items-center justify-center text-[11px] font-bold shrink-0">២</span>
              <h4 class="font-bold text-slate-800 dark:text-zinc-100 text-sm">ជ្រើសរើសថ្នាក់គោលដៅ</h4>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-200 mb-1.5">ថ្នាក់ថ្មីដែលត្រូវចូលរៀន *</label>
              <select v-model="transferForm.target_class" required class="w-full px-3.5 py-2.5 bg-white dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                <option value="">-- សូមជ្រើសរើសថ្នាក់គោលដៅ --</option>
                <option v-for="c in classesList" :key="c.id" :value="c.name">
                  ថ្នាក់ {{ c.name }} (បន្ទប់: {{ c.room }})
                </option>
              </select>
            </div>
            <div v-if="transferTargetClass" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium bg-black/5 dark:bg-white/[0.06] text-zinc-600 dark:text-zinc-300 tabular-nums whitespace-nowrap">
              <i class="fa-solid fa-users text-[9px]"></i>
              <span>ចំណុះបន្ទប់: {{ transferTargetClass.enrolled }} / {{ transferTargetClass.capacity }} នាក់</span>
            </div>
          </div>
        </div>

        <!-- Sticky confirmation bar -->
        <div class="sticky bottom-4 z-10 bg-white/80 dark:bg-zinc-900/80 backdrop-blur-xl border border-black/5 dark:border-white/10 rounded-2xl p-4 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <p class="text-xs text-slate-600 dark:text-zinc-300 leading-relaxed">
            ផ្ទេរសិស្ស <strong>{{ selectedTransferStudent?.name || '—' }}</strong> ពីថ្នាក់ <strong>{{ selectedTransferStudent?.grade || '—' }}</strong> ទៅ <strong>{{ transferForm.target_class || '—' }}</strong>
          </p>
          <button type="submit" :disabled="isTransferring" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white font-medium rounded-xl shadow-sm transition whitespace-nowrap disabled:opacity-50 flex items-center justify-center gap-2">
            <span v-if="isTransferring">កំពុងផ្ទេរថ្នាក់...</span>
            <span v-else>រក្សាទុកការផ្ទេរថ្នាក់ &rarr;</span>
          </button>
        </div>
      </form>
    </div>

    <!-- Modal 1: Create Class Modal -->
    <div v-if="showCreateModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
      <div class="bg-white dark:bg-zinc-900/80 rounded-2xl w-full max-w-lg shadow-2xl border border-slate-100 dark:border-white/10 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-white/10 flex items-center justify-between bg-slate-50/50 dark:bg-white/[0.03]">
          <h3 class="font-bold text-slate-800 dark:text-zinc-100 text-base flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
            + បង្កើតថ្នាក់រៀនថ្មី
          </h3>
          <button @click="showCreateModal = false" class="text-slate-400 dark:text-zinc-500 hover:text-slate-600 dark:text-zinc-400 text-lg">&times;</button>
        </div>

        <form @submit.prevent="submitCreateClass" class="p-6 space-y-4">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">កម្រិតថ្នាក់ *</label>
              <select v-model="createForm.grade" required class="w-full px-3 py-2 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                <option v-for="g in [7, 8, 9, 10, 11, 12]" :key="g" :value="g.toString()">ថ្នាក់ទី {{ g }}</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">បន្ទប់/ផ្នែក *</label>
              <select v-model="createForm.section" required class="w-full px-3 py-2 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                <option v-for="sec in ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H']" :key="sec" :value="sec">បន្ទប់ {{ sec }}</option>
              </select>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">ឈ្មោះបន្ទប់សិក្សា</label>
              <input v-model="createForm.room_number" type="text" placeholder="ឧ. Building A - Room 101" class="w-full px-3 py-2 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">ចំណុះសិស្សអតិបរមា</label>
              <input v-model.number="createForm.capacity" type="number" min="1" max="100" class="w-full px-3 py-2 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">គ្រូបន្ទុកថ្នាក់</label>
            <select v-model="createForm.teacher_id" class="w-full px-3 py-2 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
              <option :value="null">-- មិនទាន់ចាត់តាំង --</option>
              <option v-for="t in teachersList" :key="t.id" :value="t.id">{{ t.name }}</option>
            </select>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">ឆ្នាំសិក្សា</label>
            <select v-model="createForm.academic_year_id" class="w-full px-3 py-2 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
              <option :value="null">-- ឆ្នាំសិក្សាបច្ចុប្បន្ន --</option>
              <option v-for="y in academicYearsList" :key="y.id" :value="y.id">{{ y.name }}</option>
            </select>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">ការពិពណ៌នាបន្ថែម</label>
            <textarea v-model="createForm.description" rows="2" placeholder="ព័ត៌មានបន្ថែមអំពីថ្នាក់រៀន..." class="w-full px-3 py-2 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20"></textarea>
          </div>

          <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-white/10">
            <button type="button" @click="showCreateModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 dark:text-zinc-300 dark:bg-white/10 rounded-xl text-xs font-semibold hover:bg-slate-200 dark:hover:bg-white/15">
              បោះបង់
            </button>
            <button type="submit" :disabled="isSubmitting" class="px-5 py-2 bg-blue-600 text-white rounded-xl text-xs font-bold hover:bg-blue-700 transition disabled:opacity-50">
              <span v-if="isSubmitting">កំពុងរក្សាទុក...</span>
              <span v-else>រក្សាទុកថ្នាក់រៀន</span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal 2: Edit Class Modal -->
    <div v-if="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
      <div class="bg-white dark:bg-zinc-900/80 rounded-2xl w-full max-w-lg shadow-2xl border border-slate-100 dark:border-white/10 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-white/10 flex items-center justify-between bg-slate-50/50 dark:bg-white/[0.03]">
          <h3 class="font-bold text-slate-800 dark:text-zinc-100 text-base flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
            កែប្រែព័ត៌មានថ្នាក់ {{ selectedClass?.name }}
          </h3>
          <button @click="showEditModal = false" class="text-slate-400 dark:text-zinc-500 hover:text-slate-600 dark:text-zinc-400 text-lg">&times;</button>
        </div>

        <form @submit.prevent="submitUpdateClass" class="p-6 space-y-4">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">បន្ទប់សិក្សា</label>
              <input v-model="editForm.room_number" type="text" class="w-full px-3 py-2 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">ចំណុះសិស្ស</label>
              <input v-model.number="editForm.capacity" type="number" min="1" max="100" class="w-full px-3 py-2 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">គ្រូបន្ទុកថ្នាក់</label>
            <select v-model="editForm.teacher_id" class="w-full px-3 py-2 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
              <option :value="null">-- មិនទាន់ចាត់តាំង --</option>
              <option v-for="t in teachersList" :key="t.id" :value="t.id">{{ t.name }}</option>
            </select>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">ឆ្នាំសិក្សា</label>
            <select v-model="editForm.academic_year_id" class="w-full px-3 py-2 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
              <option :value="null">-- ឆ្នាំសិក្សាបច្ចុប្បន្ន --</option>
              <option v-for="y in academicYearsList" :key="y.id" :value="y.id">{{ y.name }}</option>
            </select>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">ការពិពណ៌នា</label>
            <textarea v-model="editForm.description" rows="2" class="w-full px-3 py-2 bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 dark:text-zinc-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20"></textarea>
          </div>

          <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-white/10">
            <button type="button" @click="showEditModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 dark:text-zinc-300 dark:bg-white/10 rounded-xl text-xs font-semibold hover:bg-slate-200 dark:hover:bg-white/15">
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
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted, onActivated } from 'vue';
import { useI18n } from 'vue-i18n';
import { useRouter } from 'vue-router';
import axios from 'axios';
import PageHeader from '../components/PageHeader.vue';
import TabNav from '../components/TabNav.vue';
import StatCard from '../components/StatCard.vue';
import FilterBar from '../components/FilterBar.vue';
import DataTable from '../components/DataTable.vue';
import { sortClassesNaturally } from '../utils/classSort';

const { t } = useI18n();
const router = useRouter();

const activeTab = ref('all');
const searchQuery = ref('');
const gradeFilter = ref('all');
const yearFilter = ref('');

const classesList = ref([]);
const teachersList = ref([]);
const academicYearsList = ref([]);
const studentsList = ref([]);
const isLoading = ref(true);

// Hydrate from cache immediately
try {
  const cached = localStorage.getItem('pdt_cached_classes');
  if (cached) {
    const d = JSON.parse(cached);
    if (d.classes && d.classes.length) {
      classesList.value = sortClassesNaturally(d.classes);
      isLoading.value = false;
    }
    if (d.teachers) teachersList.value = d.teachers;
    if (d.academicYears) academicYearsList.value = d.academicYears;
    if (d.students) studentsList.value = d.students;
  }
} catch (e) {}

const showCreateModal = ref(false);
const showEditModal = ref(false);
const selectedClass = ref(null);
const isSubmitting = ref(false);
const isPromoting = ref(false);
const isTransferring = ref(false);

const createForm = ref({
  grade: '7',
  section: 'A',
  room_number: '',
  capacity: 40,
  teacher_id: null,
  academic_year_id: null,
  description: '',
});

const editForm = ref({
  room_number: '',
  capacity: 40,
  teacher_id: null,
  academic_year_id: null,
  description: '',
});

const promoteForm = ref({
  current_class: '',
  next_class: '',
  source_year_id: '',
  target_year_id: '',
});

const transferForm = ref({
  student_id: '',
  target_class: '',
});

const promoteSearch = ref('');
const selectedPromotionIds = ref([]);
const transferSearch = ref('');

const promoteSourceStudents = computed(() =>
  studentsList.value.filter(s => s.grade === promoteForm.value.current_class)
);
const filteredPromoteStudents = computed(() => {
  const q = promoteSearch.value.trim().toLowerCase();
  if (!q) return promoteSourceStudents.value;
  return promoteSourceStudents.value.filter(s =>
    (s.name || '').toLowerCase().includes(q) ||
    (s.student_id_card || '').toLowerCase().includes(q)
  );
});
const promoteTargetClass = computed(() =>
  classesList.value.find(c => c.name === promoteForm.value.next_class) || null
);
const promoteSelectedCount = computed(() =>
  selectedPromotionIds.value.filter(id => promoteSourceStudents.value.some(s => s.id === id)).length
);
const allPromoteSelected = computed(() =>
  filteredPromoteStudents.value.length > 0 &&
  filteredPromoteStudents.value.every(s => selectedPromotionIds.value.includes(s.id))
);
const toggleSelectAllPromote = () => {
  const filteredIds = filteredPromoteStudents.value.map(s => s.id);
  if (allPromoteSelected.value) {
    selectedPromotionIds.value = selectedPromotionIds.value.filter(id => !filteredIds.includes(id));
  } else {
    selectedPromotionIds.value = Array.from(new Set([...selectedPromotionIds.value, ...filteredIds]));
  }
};
watch(() => promoteForm.value.current_class, () => {
  selectedPromotionIds.value = promoteSourceStudents.value.map(s => s.id);
});

const transferStudentOptions = computed(() => {
  const q = transferSearch.value.trim().toLowerCase();
  if (!q) return studentsList.value;
  return studentsList.value.filter(s =>
    (s.name || '').toLowerCase().includes(q) ||
    (s.student_id_card || '').toLowerCase().includes(q) ||
    (s.grade || '').toLowerCase().includes(q)
  );
});
const selectedTransferStudent = computed(() =>
  studentsList.value.find(s => s.id == transferForm.value.student_id) || null
);
const transferTargetClass = computed(() =>
  classesList.value.find(c => c.name === transferForm.value.target_class) || null
);

const studentInitials = (name) => {
  const parts = (name || '?').trim().split(/\s+/).filter(Boolean);
  return parts.slice(0, 2).map(w => w.charAt(0)).join('').toUpperCase() || '?';
};
const genderLabel = (g) => ((g === 'female' || g === 'ស្រី') ? 'ស្រី' : ((g === 'male' || g === 'ប្រុស') ? 'ប្រុស' : (g || '-')));

const fetchClassesData = async () => {
  if (classesList.value.length === 0) {
    isLoading.value = true;
  }
  try {
    const res = await axios.get('/api/classes', { params: { _t: Date.now() } });
    classesList.value = sortClassesNaturally(res.data.classes || []);
    teachersList.value = [...(res.data.teachers || [])].sort((a, b) => (a.name || '').localeCompare(b.name || '', 'km'));
    academicYearsList.value = res.data.academicYears || [];
    studentsList.value = [...(res.data.students || [])].sort((a, b) => (a.name || '').localeCompare(b.name || '', 'km'));
    try {
      localStorage.setItem('pdt_cached_classes', JSON.stringify(res.data));
    } catch (e) {}
  } catch (err) {
    console.error('Failed to fetch classes:', err);
  } finally {
    isLoading.value = false;
  }
};

onMounted(() => {
  fetchClassesData();
});

onActivated(() => {
  fetchClassesData();
});

const filteredClasses = computed(() => {
  return classesList.value.filter(c => {
    const matchesSearch = !searchQuery.value || 
      c.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
      (c.teacher && c.teacher.toLowerCase().includes(searchQuery.value.toLowerCase())) ||
      (c.room && c.room.toLowerCase().includes(searchQuery.value.toLowerCase()));
    const matchesGrade = gradeFilter.value === 'all' || c.grade.toString() === gradeFilter.value;
    const matchesYear = !yearFilter.value || c.academic_year_id === yearFilter.value;
    return matchesSearch && matchesGrade && matchesYear;
  });
});

const classesByGrade = (grade) => {
  return classesList.value.filter(c => c.grade.toString() === grade.toString());
};

const totalCapacity = computed(() => classesList.value.reduce((a, c) => a + (Number(c.capacity) || 0), 0));
const totalEnrolled = computed(() => classesList.value.reduce((a, c) => a + (Number(c.enrolled) || 0), 0));
const activeRoomsCount = computed(() => classesList.value.filter(c => !!c.room).length || classesList.value.length);

const openCreateModal = () => {
  createForm.value = {
    grade: '7',
    section: 'A',
    room_number: 'Building A - Room 101',
    capacity: 40,
    teacher_id: null,
    academic_year_id: null,
    description: '',
  };
  showCreateModal.value = true;
};

const openCreateForGrade = (grade) => {
  createForm.value = {
    grade: grade.toString(),
    section: 'A',
    room_number: `Building ${grade > 9 ? 'C' : 'A'} - Room ${grade}01`,
    capacity: 40,
    teacher_id: null,
    academic_year_id: null,
    description: '',
  };
  showCreateModal.value = true;
};

const openEditModal = (c) => {
  selectedClass.value = c;
  editForm.value = {
    room_number: c.room || '',
    capacity: c.capacity || 40,
    teacher_id: c.teacher_id || null,
    academic_year_id: c.academic_year_id || null,
    description: c.description || '',
  };
  showEditModal.value = true;
};

const submitCreateClass = async () => {
  isSubmitting.value = true;
  try {
    const res = await axios.post('/api/classes', createForm.value);
    showCreateModal.value = false;
    alert(res.data.message || 'បានបង្កើតថ្នាក់ជោគជ័យ!');
    await fetchClassesData();
  } catch (err) {
    alert(err.response?.data?.message || 'មានបញ្ហាក្នុងការបង្កើតថ្នាក់!');
  } finally {
    isSubmitting.value = false;
  }
};

const submitUpdateClass = async () => {
  if (!selectedClass.value) return;
  isSubmitting.value = true;
  try {
    const res = await axios.put(`/api/classes/${selectedClass.value.id}`, editForm.value);
    showEditModal.value = false;
    alert(res.data.message || 'បានកែប្រែព័ត៌មានថ្នាក់ជោគជ័យ!');
    await fetchClassesData();
  } catch (err) {
    alert(err.response?.data?.message || 'មានបញ្ហាក្នុងការកែប្រែថ្នាក់!');
  } finally {
    isSubmitting.value = false;
  }
};

const handleDelete = async (c) => {
  if (!confirm(`តើអ្នកប្រាកដជាចង់លុបថ្នាក់ ${c.name} នេះមែនទេ?`)) return;
  try {
    const res = await axios.delete(`/api/classes/${c.id}`);
    alert(res.data.message || 'បានលុបថ្នាក់ដោយជោគជ័យ!');
    await fetchClassesData();
  } catch (err) {
    alert(err.response?.data?.message || 'មិនអាចលុបថ្នាក់នេះបានទេ!');
  }
};

const submitPromote = async () => {
  if (!promoteForm.value.current_class || !promoteForm.value.next_class) return;
  if (promoteForm.value.current_class === promoteForm.value.next_class) {
    alert('ថ្នាក់បច្ចុប្បន្ន និងថ្នាក់ថ្មីមិនអាចដូចគ្នាបានទេ!');
    return;
  }
  const isPartialSelection = promoteSelectedCount.value < promoteSourceStudents.value.length;
  if (isPartialSelection && promoteSelectedCount.value === 0) {
    alert('សូមជ្រើសរើសសិស្សយ៉ាងហោចណាស់ម្នាក់!');
    return;
  }
  isPromoting.value = true;
  try {
    const payload = { current_class: promoteForm.value.current_class, next_class: promoteForm.value.next_class };
    if (isPartialSelection) {
      payload.student_ids = selectedPromotionIds.value.filter(id => promoteSourceStudents.value.some(s => s.id === id));
    }
    const res = await axios.post('/api/classes/promote', payload);
    alert(res.data.message || 'បានឡើងថ្នាក់សិស្សដោយជោគជ័យ!');
    promoteForm.value.current_class = '';
    promoteForm.value.next_class = '';
    await fetchClassesData();
  } catch (err) {
    alert(err.response?.data?.message || 'មានបញ្ហាក្នុងការឡើងថ្នាក់!');
  } finally {
    isPromoting.value = false;
  }
};

const submitTransfer = async () => {
  if (!transferForm.value.student_id || !transferForm.value.target_class) return;
  isTransferring.value = true;
  try {
    const res = await axios.post('/api/classes/transfer', transferForm.value);
    alert(res.data.message || 'បានផ្ទេរថ្នាក់សិស្សដោយជោគជ័យ!');
    transferForm.value.student_id = '';
    transferForm.value.target_class = '';
    await fetchClassesData();
  } catch (err) {
    alert(err.response?.data?.message || 'មានបញ្ហាក្នុងការផ្ទេរថ្នាក់!');
  } finally {
    isTransferring.value = false;
  }
};

const handlePrint = () => window.print();

const handleExport = () => {
  const csv = [
    ['ឈ្មោះថ្នាក់', 'កម្រិត', 'គ្រូបន្ទុក', 'បន្ទប់', 'ចំណុះ', 'សិស្សកំពុងរៀន'].join(','),
    ...classesList.value.map(c => [
      `"${c.name}"`,
      `"${c.grade}"`,
      `"${c.teacher || ''}"`,
      `"${c.room || ''}"`,
      `"${c.capacity}"`,
      `"${c.enrolled}"`
    ].join(','))
  ].join('\n');

  const blob = new Blob(["\uFEFF" + csv], { type: 'text/csv;charset=utf-8;' });
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = `Classes_${new Date().toISOString().slice(0, 10)}.csv`;
  a.click();
};
</script>
