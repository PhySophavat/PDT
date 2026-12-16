<template>
  <div class="min-h-screen bg-[#F5F5F7] dark:bg-[#0D0F12] font-khmer pb-24 max-w-7xl mx-auto px-4 sm:px-6">
    <!-- Page Header -->
    <PageHeader 
      :title="$t('roles.title', 'តួនាទី និងសិទ្ធិប្រើប្រាស់ប្រព័ន្ធ')" 
      :breadcrumb="$t('roles.breadcrumb', 'សន្តិសុខ និងការកំណត់សិទ្ធិ')"
    >
      <template #extraActions>
        <button 
          @click="handleSave" 
          :disabled="isSaving"
          type="button"
          class="px-4 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-sm font-medium shadow-xs flex items-center gap-2 transition-all active:scale-[0.98] cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
        >
          <span v-if="isSaving" class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
          <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
          </svg>
          <span>{{ isSaving ? 'កំពុងរក្សាទុក...' : $t('roles.saveChanges', 'រក្សាទុកការផ្លាស់ប្តូរ') }}</span>
        </button>
      </template>
    </PageHeader>

    <!-- Alert Success / Info Message -->
    <transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="opacity-0 -translate-y-2"
      enter-to-class="opacity-100 translate-y-0"
      leave-active-class="transition duration-150 ease-in"
      leave-from-class="opacity-100 translate-y-0"
      leave-to-class="opacity-0 -translate-y-2"
    >
      <div 
        v-if="successMessage" 
        class="p-4 bg-emerald-50/80 dark:bg-emerald-500/15 border border-emerald-200/80 dark:border-emerald-500/30 text-emerald-800 dark:text-emerald-200 rounded-2xl text-xs font-medium flex items-center justify-between animate-fade-in shadow-sm"
      >
        <div class="flex items-center gap-2">
          <Check class="w-4 h-4 text-emerald-600 dark:text-emerald-400 shrink-0" />
          <span>{{ successMessage }}</span>
        </div>
        <button @click="successMessage = ''" class="text-emerald-400 hover:text-emerald-600 dark:hover:text-emerald-300 p-0.5">
          <X class="w-4 h-4" />
        </button>
      </div>
    </transition>

    <!-- Sub Navigation Tabs - Apple Segmented Control -->
    <div class="inline-flex items-center bg-black/5 dark:bg-white/[0.06] border border-black/5 dark:border-white/10 p-1 rounded-xl gap-1 w-fit mx-auto mb-5 max-w-full overflow-x-auto no-scrollbar">
      <button
        v-for="tab in tabs"
        :key="tab.id"
        @click="activeTab = tab.id"
        :class="[
          'px-4 py-2 text-xs transition-all flex items-center gap-1.5 whitespace-nowrap',
          activeTab === tab.id 
            ? 'bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white shadow-xs rounded-lg font-medium' 
            : 'text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-white rounded-lg transition-colors font-medium'
        ]"
        class="relative"
      >
        <component :is="tab.iconComponent" class="w-3.5 h-3.5" />
        <span>{{ tab.label }}</span>
      </button>
    </div>

    <!-- KPI Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-5">
      <!-- Total Roles -->
      <div class="bg-white dark:bg-zinc-900/80 border border-black/5 dark:border-white/10 rounded-2xl p-4 shadow-xs relative overflow-hidden">
        <div class="absolute top-4 right-4 w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/15 text-blue-600 dark:text-blue-400 flex items-center justify-center">
          <Users class="w-5 h-5" />
        </div>
        <div class="relative z-10">
          <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1">{{ $t('roles.totalRoles', 'តួនាទីសរុប') }}</p>
          <p class="text-2xl font-bold text-zinc-900 dark:text-white tabular-nums">{{ rolesList?.length ?? 0 }}</p>
        </div>
      </div>

      <!-- System Modules -->
      <div class="bg-white dark:bg-zinc-900/80 border border-black/5 dark:border-white/10 rounded-2xl p-4 shadow-xs relative overflow-hidden">
        <div class="absolute top-4 right-4 w-10 h-10 rounded-xl bg-indigo-500/10 dark:bg-indigo-500/15 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
          <LayoutGrid class="w-5 h-5" />
        </div>
        <div class="relative z-10">
          <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1">{{ $t('roles.systemModules', 'មុខងារប្រព័ន្ធ') }}</p>
          <p class="text-2xl font-bold text-zinc-900 dark:text-white tabular-nums">{{ systemModules?.length ?? 0 }}</p>
        </div>
      </div>

      <!-- Active Users -->
      <div class="bg-white dark:bg-zinc-900/80 border border-black/5 dark:border-white/10 rounded-2xl p-4 shadow-xs relative overflow-hidden">
        <div class="absolute top-4 right-4 w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
          <UserCheck class="w-5 h-5" />
        </div>
        <div class="relative z-10">
          <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1">{{ $t('roles.activeUsers', 'អ្នកប្រើប្រាស់សកម្ម') }}</p>
          <p class="text-2xl font-bold text-zinc-900 dark:text-white tabular-nums">{{ totalActiveUsers }}</p>
        </div>
      </div>

      <!-- Security Level -->
      <div class="bg-white dark:bg-zinc-900/80 border border-black/5 dark:border-white/10 rounded-2xl p-4 shadow-xs relative overflow-hidden">
        <div class="absolute top-4 right-4 w-10 h-10 rounded-xl bg-purple-500/10 dark:bg-purple-500/15 text-purple-600 dark:text-purple-400 flex items-center justify-center">
          <ShieldCheck class="w-5 h-5" />
        </div>
        <div class="relative z-10">
          <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1">{{ $t('roles.securityLevel', 'កម្រិតសុវត្ថិភាព') }}</p>
          <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
            {{ $t('roles.rbacProtected', 'RBAC Protected') }}
          </span>
        </div>
      </div>
    </div>

    <!-- TAB 1: Permissions Matrix -->
    <div v-show="activeTab === 'matrix'" class="space-y-4 animate-fade-in">
      <!-- Card Container -->
      <div class="bg-white dark:bg-zinc-900/80 border border-black/5 dark:border-white/10 rounded-2xl overflow-hidden shadow-xs">
        <!-- Table Header & Toolbar -->
        <div class="p-4 sm:p-5 border-b border-zinc-200/70 dark:border-white/[0.06] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div class="flex items-center gap-3 min-w-0">
            <div class="w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/15 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
              <Shield class="w-5 h-5" />
            </div>
            <div class="min-w-0">
              <h2 class="text-sm sm:text-base font-bold text-zinc-900 dark:text-white leading-snug">{{ $t('roles.permissionsMatrix', 'តារាងបែងចែកសិទ្ធិប្រើប្រាស់តាមតួនាទី') }}</h2>
              <p class="text-[11px] text-zinc-500 dark:text-zinc-400 mt-0.5">{{ $t('roles.matrixDesc', 'កំណត់សិទ្ធិមើល បន្ថែម និងកែប្រែទិន្នន័យសម្រាប់គ្រូបង្រៀន គណនេយ្យករ និងសិស្ស/អាណាព្យាបាល') }}</p>
            </div>
          </div>

          <div class="flex items-center gap-2 w-full sm:w-auto">
            <button 
              type="button" 
              @click="resetToDefaults"
              class="px-3.5 py-2 rounded-xl bg-zinc-100 hover:bg-zinc-200 text-zinc-700 dark:bg-white/[0.08] dark:hover:bg-white/[0.12] dark:text-zinc-200 text-xs font-medium transition-colors active:scale-[0.98] cursor-pointer flex items-center gap-1.5 whitespace-nowrap"
            >
              <RotateCcw class="w-3.5 h-3.5" />
              <span>{{ $t('roles.resetToDefaults', 'កំណត់ឡើងវិញ') }}</span>
            </button>
            <button 
              type="button" 
              @click="handleSave"
              :disabled="isSaving"
              class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-medium shadow-xs transition-all active:scale-[0.98] flex items-center gap-1.5 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed whitespace-nowrap"
            >
              <span v-if="isSaving" class="w-3.5 h-3.5 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
              <Save class="w-3.5 h-3.5" v-else />
              <span>{{ isSaving ? $t('common.saving', 'កំពុងរក្សាទុក...') : $t('roles.savePermissions', 'រក្សាទុកសិទ្ធិ') }}</span>
            </button>
          </div>
        </div>

        <!-- Matrix Table -->
        <div class="overflow-x-auto">
          <table class="w-full min-w-[720px] text-left text-sm border-collapse">
            <thead class="bg-zinc-50/80 dark:bg-white/[0.03] border-b border-zinc-200/70 dark:border-white/[0.06] sticky top-0 z-20">
              <tr>
                <th class="py-3.5 px-4 font-bold text-zinc-900 dark:text-white min-w-[180px] sticky left-0 z-10 bg-white dark:bg-zinc-900 border-r border-zinc-200/60 dark:border-white/[0.06]">{{ $t('roles.systemModule', 'មុខងារប្រព័ន្ធ') }}</th>
                <th class="py-3.5 px-3 text-center w-28 font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">
                  <div class="inline-flex items-center justify-center gap-1 px-2 py-0.5 rounded-lg bg-blue-100/80 dark:bg-blue-500/15 text-blue-800 dark:text-blue-300 font-bold text-xs">
                    <UserCog class="w-3 h-3" />
                    {{ $t('roles.admin', 'អ្នកគ្រប់គ្រង') }}
                  </div>
                </th>
                <th class="py-3.5 px-3 text-center w-28 font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">
                  <div class="inline-flex items-center justify-center gap-1 px-2 py-0.5 rounded-lg bg-indigo-100/80 dark:bg-indigo-500/15 text-indigo-800 dark:text-indigo-300 font-bold text-xs">
                    <GraduationCap class="w-3 h-3" />
                    {{ $t('roles.teacher', 'គ្រូបង្រៀន') }}
                  </div>
                </th>
                <th class="py-3.5 px-3 text-center w-28 font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">
                  <div class="inline-flex items-center justify-center gap-1 px-2 py-0.5 rounded-lg bg-emerald-100/80 dark:bg-emerald-500/15 text-emerald-800 dark:text-emerald-300 font-bold text-xs">
                    <Calculator class="w-3 h-3" />
                    {{ $t('roles.accountant', 'គណនេយ្យករ') }}
                  </div>
                </th>
                <th class="py-3.5 px-3 text-center w-28 font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">
                  <div class="inline-flex items-center justify-center gap-1 px-2 py-0.5 rounded-lg bg-amber-100/80 dark:bg-amber-500/15 text-amber-800 dark:text-amber-300 font-bold text-xs">
                    <Users2 class="w-3 h-3" />
                    {{ $t('roles.studentParent', 'សិស្ស/អាណាព្យាបាល') }}
                  </div>
                </th>
              </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200/70 dark:divide-white/[0.06]">
              <tr v-for="mod in systemModules" :key="mod.key" class="hover:bg-zinc-50/80 dark:hover:bg-white/[0.02] transition-colors">
                <!-- Sticky First Column -->
                <td class="py-3.5 px-4 font-medium text-zinc-900 dark:text-white sticky left-0 z-10 bg-white dark:bg-zinc-900 border-r border-zinc-200/60 dark:border-white/[0.06]">
                  <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-blue-500/10 dark:bg-blue-500/15 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                      <component :is="mod.iconComponent" class="w-5 h-5" />
                    </div>
                    <div class="min-w-0">
                      <span class="font-semibold text-zinc-900 dark:text-white block truncate">{{ mod.name }}</span>
                      <span class="text-[10px] text-zinc-500 dark:text-zinc-400 block truncate">{{ mod.desc }}</span>
                    </div>
                  </div>
                </td>

                <!-- Admin: Always checked and disabled (Master Access) -->
                <td class="py-3.5 px-3 text-center">
                  <label class="relative inline-flex items-center cursor-not-allowed opacity-60">
                    <input 
                      type="checkbox" 
                      checked
                      disabled
                    :title="$t('roles.masterAccess', 'អ្នកគ្រប់គ្រងមានសិទ្ធិពេញលេញគ្រប់មុខងារទាំងអស់')"
                      class="sr-only peer"
                    cursor-not-allowed opacity-60 />
                    <div class="w-10 h-6 bg-zinc-300/70 dark:bg-white/20 rounded-full peer-checked:bg-blue-600 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-500/30 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-4"></div>
                  </label>
                </td>

                <!-- Teacher -->
                <td class="py-3.5 px-3 text-center">
                  <label class="relative inline-flex items-center cursor-pointer">
                    <input 
                      type="checkbox" 
                      :checked="hasPermission('teacher', mod.key)"
                      @change="togglePermission('teacher', mod.key)"
                      class="sr-only peer"
                    cursor-pointer />
                    <div class="w-10 h-6 bg-zinc-300/70 dark:bg-white/20 rounded-full peer-checked:bg-indigo-600 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-500/30 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-4"></div>
                  </label>
                </td>

                <!-- Accountant -->
                <td class="py-3.5 px-3 text-center">
                  <label class="relative inline-flex items-center cursor-pointer">
                    <input 
                      type="checkbox" 
                      :checked="hasPermission('accountant', mod.key)"
                      @change="togglePermission('accountant', mod.key)"
                      class="sr-only peer"
                    cursor-pointer />
                    <div class="w-10 h-6 bg-zinc-300/70 dark:bg-white/20 rounded-full peer-checked:bg-emerald-600 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-500/30 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-4"></div>
                  </label>
                </td>

                <!-- Student / Parent -->
                <td class="py-3.5 px-3 text-center">
                  <label class="relative inline-flex items-center cursor-pointer">
                    <input 
                      type="checkbox" 
                      :checked="hasPermission('student_parent', mod.key)"
                      @change="togglePermission('student_parent', mod.key)"
                      class="sr-only peer"
                    cursor-pointer />
                    <div class="w-10 h-6 bg-zinc-300/70 dark:bg-white/20 rounded-full peer-checked:bg-amber-600 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-500/30 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-4"></div>
                  </label>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Bottom Helper Callout -->
        <div class="bg-blue-50/70 dark:bg-blue-500/[0.06] border-t border-zinc-200/70 dark:border-white/[0.06] px-5 py-3.5 flex flex-wrap items-center justify-between gap-3">
          <div class="flex items-center gap-2 text-xs text-blue-800 dark:text-blue-200">
            <Info class="w-4 h-4 shrink-0 flex-shrink-0" />
            <span>{{ $t('roles.changesTakeEffect', 'រាល់ការកែប្រែសិទ្ធិនឹងមានប្រសិទ្ធភាពភ្លាមៗបន្ទាប់ពីចុច') }} <strong>{{ $t('roles.savePermissions', 'រក្សាទុកសិទ្ធិ') }}</strong></span>
          </div>
          <button 
            @click="handleSave" 
            :disabled="isSaving" 
            type="button" 
            class="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 disabled:opacity-50 text-white text-xs font-medium shadow-xs flex items-center justify-center gap-1.5 transition-all active:scale-[0.98] cursor-pointer disabled:cursor-not-allowed whitespace-nowrap"
          >
            <span v-if="isSaving" class="w-3.5 h-3.5 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
            <Save class="w-3.5 h-3.5" v-else />
            <span>{{ isSaving ? $t('common.saving', 'កំពុងរក្សាទុក...') : $t('roles.savePermissions', 'រក្សាទុកសិទ្ធិ') }}</span>
          </button>
        </div>
      </div>
    </div>

    <!-- TAB 2: System Security Controls -->
    <div v-show="activeTab === 'controls'" class="space-y-4 animate-fade-in">
      <div class="bg-white dark:bg-zinc-900/80 border border-black/5 dark:border-white/10 rounded-2xl overflow-hidden shadow-xs p-5 space-y-5">
        <div class="flex items-center gap-3 pb-3 border-b border-zinc-200/70 dark:border-white/[0.06]">
          <div class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
            <SlidersHorizontal class="w-5 h-5" />
          </div>
          <div class="min-w-0">
            <h2 class="text-sm font-bold text-zinc-900 dark:text-white leading-snug">{{ $t('roles.securityControls', 'ការគ្រប់គ្រងសុវត្ថិភាព និងការអនុញ្ញាតប្រព័ន្ធ') }}</h2>
            <p class="text-[11px] text-zinc-500 dark:text-zinc-400 mt-0.5">{{ $t('roles.controlsDesc', 'បើក ឬបិទមុខងារចុះឈ្មោះសាធារណៈ សិទ្ធិកែប្រែពិន្ទុ និងការស្នើសុំច្បាប់') }}</p>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <!-- 1. Public Student Registration -->
          <div class="p-4 bg-zinc-50/80 dark:bg-white/[0.03] rounded-2xl border border-zinc-200/60 dark:border-white/[0.06] flex items-center justify-between gap-4">
            <div class="min-w-0 flex-1">
              <h4 class="text-xs font-bold text-zinc-900 dark:text-white flex flex-wrap items-center gap-1.5">
                <span>{{ $t('roles.publicStudentReg', 'ការចុះឈ្មោះសិស្សថ្មីតាម Link / QR Code') }}</span>
                <span :class="controls?.enable_public_registration === '1' ? 'text-emerald-600 dark:text-emerald-400' : 'text-zinc-400 dark:text-zinc-500'">
                  ● {{ controls?.enable_public_registration === '1' ? $t('common.active', 'បើកដំណើរការ') : $t('common.inactive', 'បានបិទ') }}
                </span>
              </h4>
              <p class="text-[11px] text-zinc-500 dark:text-zinc-400 mt-1">{{ $t('roles.publicStudentRegDesc', 'អនុញ្ញាតឱ្យសិស្ស និងអាណាព្យាបាលចុះឈ្មោះចូលរៀនតាមរយៈតំណភ្ជាប់សាធារណៈ') }}</p>
            </div>
            <label class="relative inline-flex items-center cursor-pointer flex-shrink-0">
              <input 
                type="checkbox" 
                v-model="controls.enable_public_registration" 
                true-value="1" 
                false-value="0" 
                class="sr-only peer"
              >
              <div class="w-11 h-6 bg-zinc-300/60 dark:bg-white/20 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-500/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border after:border-zinc-300/60 dark:after:border-white/20 after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
            </label>
          </div>

          <!-- 2. Teacher Score Editing Permission -->
          <div class="p-4 bg-zinc-50/80 dark:bg-white/[0.03] rounded-2xl border border-zinc-200/60 dark:border-white/[0.06] flex items-center justify-between gap-4">
            <div class="min-w-0 flex-1">
              <h4 class="text-xs font-bold text-zinc-900 dark:text-white flex flex-wrap items-center gap-1.5">
                <span>{{ $t('roles.teacherScoreEdit', 'អនុញ្ញាតឱ្យគ្រូបង្រៀនកែប្រែពិន្ទុប្រឡង') }}</span>
                <span :class="controls?.enable_teacher_score_edit === '1' ? 'text-blue-600 dark:text-blue-400' : 'text-zinc-400 dark:text-zinc-500'">
                  ● {{ controls?.enable_teacher_score_edit === '1' ? $t('common.allowed', 'អនុញ្ញាត') : $t('common.blocked', 'ចាក់សោ') }}
                </span>
              </h4>
              <p class="text-[11px] text-zinc-500 dark:text-zinc-400 mt-1">{{ $t('roles.teacherScoreEditDesc', 'បើក ឬបិទសិទ្ធិរបស់លោកគ្រូអ្នកគ្រូក្នុងការកែប្រែពិន្ទុបន្ទាប់ពីបាន Submit រួច') }}</p>
            </div>
            <label class="relative inline-flex items-center cursor-pointer flex-shrink-0">
              <input 
                type="checkbox" 
                v-model="controls.enable_teacher_score_edit" 
                true-value="1" 
                false-value="0" 
                class="sr-only peer"
              >
              <div class="w-11 h-6 bg-zinc-300/60 dark:bg-white/20 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-500/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border after:border-zinc-300/60 dark:after:border-white/20 after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
            </label>
          </div>

          <!-- 3. Public Teacher Registration -->
          <div class="p-4 bg-zinc-50/80 dark:bg-white/[0.03] rounded-2xl border border-zinc-200/60 dark:border-white/[0.06] flex items-center justify-between gap-4">
            <div class="min-w-0 flex-1">
              <h4 class="text-xs font-bold text-zinc-900 dark:text-white flex flex-wrap items-center gap-1.5">
                <span>{{ $t('roles.publicTeacherReg', 'ការចុះឈ្មោះគ្រូបង្រៀនជាសាធារណៈ') }}</span>
                <span :class="controls?.enable_public_teacher_registration === '1' ? 'text-emerald-600 dark:text-emerald-400' : 'text-zinc-400 dark:text-zinc-500'">
                  ● {{ controls?.enable_public_teacher_registration === '1' ? $t('common.active', 'បើកដំណើរការ') : $t('common.inactive', 'បានបិទ') }}
                </span>
              </h4>
              <p class="text-[11px] text-zinc-500 dark:text-zinc-400 mt-1">{{ $t('roles.publicTeacherRegDesc', 'អនុញ្ញាតឱ្យគ្រូបង្រៀនថ្មីបំពេញពាក្យសុំបង្រៀនតាម Link / QR Code ដោយស្វ័យប្រវត្តិ') }}</p>
            </div>
            <label class="relative inline-flex items-center cursor-pointer flex-shrink-0">
              <input 
                type="checkbox" 
                v-model="controls.enable_public_teacher_registration" 
                true-value="1" 
                false-value="0" 
                class="sr-only peer"
              >
              <div class="w-11 h-6 bg-zinc-300/60 dark:bg-white/20 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-500/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border after:border-zinc-300/60 dark:after:border-white/20 after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
            </label>
          </div>

          <!-- 4. Public Leave Request -->
          <div class="p-4 bg-zinc-50/80 dark:bg-white/[0.03] rounded-2xl border border-zinc-200/60 dark:border-white/[0.06] flex items-center justify-between gap-4">
            <div class="min-w-0 flex-1">
              <h4 class="text-xs font-bold text-zinc-900 dark:text-white flex flex-wrap items-center gap-1.5">
                <span>{{ $t('roles.publicLeaveRequest', 'ការស្នើសុំច្បាប់សិស្សជាសាធារណៈ') }}</span>
                <span :class="controls?.enable_public_leave_request === '1' ? 'text-emerald-600 dark:text-emerald-400' : 'text-zinc-400 dark:text-zinc-500'">
                  ● {{ controls?.enable_public_leave_request === '1' ? $t('common.active', 'បើកដំណើរការ') : $t('common.inactive', 'បានបិទ') }}
                </span>
              </h4>
              <p class="text-[11px] text-zinc-500 dark:text-zinc-400 mt-1">{{ $t('roles.publicLeaveRequestDesc', 'អនុញ្ញាតឱ្យអាណាព្យាបាលសុំច្បាប់ឱ្យសិស្សតាម Online Form ដោយមិនបាច់ Login') }}</p>
            </div>
            <label class="relative inline-flex items-center cursor-pointer flex-shrink-0">
              <input 
                type="checkbox" 
                v-model="controls.enable_public_leave_request" 
                true-value="1" 
                false-value="0" 
                class="sr-only peer"
              >
              <div class="w-11 h-6 bg-zinc-300/60 dark:bg-white/20 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-500/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border after:border-zinc-300/60 dark:after:border-white/20 after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
            </label>
          </div>
        </div>

        <!-- Save Button -->
        <div class="pt-2 flex justify-end">
          <button 
            @click="handleSave" 
            :disabled="isSaving" 
            type="button" 
            class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 disabled:opacity-50 text-white text-sm font-medium shadow-xs flex items-center justify-center gap-2 transition-all active:scale-[0.98] cursor-pointer disabled:cursor-not-allowed whitespace-nowrap"
          >
            <span v-if="isSaving" class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
            <Save class="w-4 h-4" v-else />
            <span>{{ isSaving ? $t('common.saving', 'កំពុងរក្សាទុក...') : $t('roles.saveSecuritySettings', 'រក្សាទុកការកំណត់សុវត្ថិភាព') }}</span>
          </button>
        </div>
      </div>
    </div>

    <!-- TAB 3: Roles Directory -->
    <div v-show="activeTab === 'roles'" class="space-y-4 animate-fade-in">
      <div class="bg-white dark:bg-zinc-900/80 border border-black/5 dark:border-white/10 rounded-2xl overflow-hidden shadow-xs">
        <!-- Filter Bar -->
        <div class="p-4 sm:p-5 border-b border-zinc-200/70 dark:border-white/[0.06] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div class="flex items-center gap-3 flex-wrap text-xs">
            <span class="font-medium text-zinc-600 dark:text-zinc-400">{{ $t('roles.accessPolicy', 'Access Policy:') }} <span class="font-bold text-blue-600 dark:text-blue-400">{{ $t('roles.rbac', 'Role-Based (RBAC)') }}</span></span>
            <span class="font-medium text-zinc-600 dark:text-zinc-400">{{ $t('roles.guard', 'Guard:') }} <span class="font-bold text-emerald-600 dark:text-emerald-400">{{ $t('roles.webSession', 'Web Session') }}</span></span>
          </div>

          <div class="relative w-full sm:w-64">
            <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-400 dark:text-zinc-500" />
            <input 
              type="text" 
              v-model="searchQuery" 
              :placeholder="$t('common.searchPlaceholder')" 
              class="w-full h-10 pl-10 pr-4 bg-zinc-100/80 dark:bg-white/[0.05] border border-zinc-200/80 dark:border-white/[0.08] text-zinc-900 dark:text-zinc-100 rounded-xl text-xs placeholder:text-zinc-400 dark:placeholder:text-zinc-500 focus:bg-white dark:focus:bg-zinc-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15 outline-none transition-all font-sans"
            />
          </div>
        </div>

        <!-- Roles Cards -->
        <div v-if="(filteredRoles?.length ?? 0) > 0" class="p-4 sm:p-5 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
          <div
            v-for="role in filteredRoles"
            :key="role.id"
            class="bg-zinc-50/60 dark:bg-white/[0.03] border border-black/5 dark:border-white/10 rounded-2xl p-5 shadow-xs flex flex-col space-y-4 hover:border-black/10 dark:hover:border-white/20 transition-colors"
          >
            <div class="flex items-start justify-between gap-3">
              <div class="flex items-center gap-3 min-w-0">
                <div :class="['w-10 h-10 rounded-xl flex items-center justify-center shrink-0', roleAccentClass(role.name)]">
                  <Users class="w-5 h-5" />
                </div>
                <div class="min-w-0">
                  <h3 class="font-bold text-zinc-900 dark:text-white text-sm capitalize truncate">{{ role.name }}</h3>
                  <p class="text-[11px] text-zinc-500 dark:text-zinc-400 truncate mt-0.5">{{ role.displayName }}</p>
                </div>
              </div>
              <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-medium whitespace-nowrap bg-emerald-500/10 text-emerald-600 dark:bg-emerald-400/15 dark:text-emerald-400 border border-emerald-500/20 dark:border-emerald-400/20">
                {{ $t('common.active', 'Active') }}
              </span>
            </div>

            <div class="flex flex-wrap items-center gap-2">
              <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium tabular-nums whitespace-nowrap bg-black/5 dark:bg-white/[0.06] text-zinc-600 dark:text-zinc-300">
                <Users class="w-3 h-3" />
                {{ role.userCount ?? 0 }} {{ $t('common.persons', 'នាក់') }}
              </span>
              <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium tabular-nums whitespace-nowrap bg-blue-500/10 text-blue-600 dark:bg-blue-400/15 dark:text-blue-400">
                <Key class="w-3 h-3" />
                {{ rolePermissionCount(role.name) }} {{ $t('roles.permissions', 'សិទ្ធិ') }}
              </span>
            </div>

            <div class="flex flex-wrap gap-1.5 min-h-6">
              <span
                v-for="p in getRoleSummaryPermissions(role.name).slice(0, 3)"
                :key="p"
                class="px-2 py-0.5 bg-blue-500/10 dark:bg-blue-400/15 text-blue-700 dark:text-blue-300 rounded-md text-[10px] font-medium border border-blue-500/20 dark:border-blue-400/20 whitespace-nowrap"
              >
                {{ p }}
              </span>
              <span
                v-if="getRoleSummaryPermissions(role.name).length > 3"
                class="px-2 py-0.5 rounded-md text-[10px] font-medium whitespace-nowrap bg-black/5 dark:bg-white/[0.06] text-zinc-500 dark:text-zinc-400"
              >
                +{{ getRoleSummaryPermissions(role.name).length - 3 }}
              </span>
            </div>

            <div class="mt-auto pt-3 border-t border-zinc-200/70 dark:border-white/[0.06] flex items-center justify-end gap-2">
              <button
                type="button"
                disabled
                title="តួនាទីប្រព័ន្ធមិនអាចលុបបាន"
                class="px-3 py-1.5 rounded-lg text-xs font-medium whitespace-nowrap transition-colors bg-zinc-500/10 text-zinc-500 dark:bg-white/[0.06] dark:text-zinc-500 cursor-not-allowed opacity-60 inline-flex items-center gap-1.5"
              >
                <Trash2 class="w-3.5 h-3.5" />
                <span>{{ $t('common.delete', 'លុប') }}</span>
              </button>
              <button
                type="button"
                @click="activeTab = 'matrix'"
                class="px-3 py-1.5 rounded-lg text-xs font-medium whitespace-nowrap transition-colors bg-blue-500/10 text-blue-600 hover:bg-blue-500/20 dark:bg-blue-400/15 dark:text-blue-400 dark:hover:bg-blue-400/25 inline-flex items-center gap-1.5 cursor-pointer"
              >
                <Pencil class="w-3.5 h-3.5" />
                <span>{{ $t('roles.editPermissions', 'កែប្រែសិទ្ធិ') }}</span>
              </button>
            </div>
          </div>
        </div>

        <!-- Empty State -->
        <div v-if="(filteredRoles?.length ?? 0) === 0" class="py-12 px-4 text-center">
          <div class="w-12 h-12 mx-auto rounded-2xl bg-black/[0.04] dark:bg-white/[0.05] text-zinc-400 dark:text-zinc-500 flex items-center justify-center mb-3">
            <Users class="w-5 h-5" />
          </div>
          <p class="text-zinc-500 dark:text-zinc-400 text-sm">{{ $t('common.noData', 'គ្មានទិន្នន័យតួនាទី') }}</p>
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
import {
  Users,
  LayoutGrid,
  UserCheck,
  ShieldCheck,
  Shield,
  RotateCcw,
  Save,
  Info,
  Search,
  Key,
  SlidersHorizontal,
  GraduationCap,
  Calculator,
  Users2,
  UserCog,
  Check,
  X,
  CalendarCheck,
  ClipboardCheck,
  School,
  Wallet,
  BookOpen,
  Megaphone,
  ChartPie,
  Settings,
  Trash2,
  Pencil
} from 'lucide-vue-next';

const { t } = useI18n();

const activeTab = ref('matrix');
const searchQuery = ref('');
const isSaving = ref(false);
const successMessage = ref('');

const tabs = [
  { id: 'matrix', label: $t('roles.permissionsMatrix', 'តារាងបែងចែកសិទ្ធិ'), iconComponent: Shield },
  { id: 'controls', label: $t('roles.securityControls', 'ការគ្រប់គ្រងសុវត្ថិភាព'), iconComponent: SlidersHorizontal },
  { id: 'roles', label: $t('roles.rolesDirectory', 'បញ្ជីតួនាទី'), iconComponent: Users }
];

// 9 System Modules Definition
const systemModules = [
  { key: 'students', name: $t('roles.modules.students', 'គ្រប់គ្រងសិស្សានុសិស្ស'), desc: $t('roles.modules.studentsDesc', 'មើល បន្ថែម កែប្រែសិស្ស & OCR'), iconComponent: GraduationCap },
  { key: 'attendance', name: $t('roles.modules.attendance', 'កត់ត្រា និងគ្រប់គ្រងវត្តមាន'), desc: $t('roles.modules.attendanceDesc', 'កត់ត្រាវត្តមានសិស្ស និងលោកគ្រូអ្នកគ្រូ'), iconComponent: CalendarCheck },
  { key: 'examinations', name: $t('roles.modules.examinations', 'បញ្ចូលពិន្ទុ និងការប្រឡង'), desc: $t('roles.modules.examinationsDesc', 'បញ្ចូលពិន្ទុ តារាងពិន្ទុរួម និងសៀវភៅតាមដាន'), iconComponent: ClipboardCheck },
  { key: 'classes_timetable', name: $t('roles.modules.classesTimetable', 'ថ្នាក់រៀន និងកាលវិភាគបង្រៀន'), desc: $t('roles.modules.classesTimetableDesc', 'គ្រប់គ្រងថ្នាក់រៀន បន្ទប់ និងកាលវិភាគប្រចាំសប្តាហ៍'), iconComponent: School },
  { key: 'finance', name: $t('roles.modules.finance', 'ហិរញ្ញវត្ថុ វិក្កយបត្រ និងការបង់ប្រាក់'), desc: $t('roles.modules.financeDesc', 'បង្កើតវិក្កយបត្រ បង់ថ្លៃសិក្សា និងចំណាយសាលា'), iconComponent: Wallet },
  { key: 'library', name: $t('roles.modules.library', 'គ្រប់គ្រងបណ្ណាល័យ'), desc: $t('roles.modules.libraryDesc', 'កាតាឡុកសៀវភៅ និងការខ្ចី-សងសៀវភៅ'), iconComponent: BookOpen },
  { key: 'announcements', name: $t('roles.modules.announcements', 'ដំណឹង និងសេចក្ដីជូនដំណឹង'), desc: $t('roles.modules.announcementsDesc', 'ផ្សាយដំណឹងទូទាំងសាលា និងផ្ញើសារ'), iconComponent: Megaphone },
  { key: 'reports', name: $t('roles.modules.reports', 'ទាញយករបាយការណ៍ និងស្ថិតិ'), desc: $t('roles.modules.reportsDesc', 'របាយការណ៍លទ្ធផលសិក្សា វត្តមាន និងហិរញ្ញវត្ថុ'), iconComponent: ChartPie },
  { key: 'settings', name: $t('roles.modules.settings', 'ការកំណត់ប្រព័ន្ធ និងគេហទំព័រ'), desc: $t('roles.modules.settingsDesc', 'ព័ត៌មានសាលា រូបិយប័ណ្ណ និងទិន្នន័យបម្រុង'), iconComponent: Settings },
];

// Reactive Permissions Matrix State
const permissions = ref({
  admin: ['students', 'attendance', 'examinations', 'classes_timetable', 'finance', 'library', 'announcements', 'reports', 'settings'],
  teacher: ['attendance', 'examinations', 'library', 'reports'],
  accountant: ['finance', 'reports'],
  student_parent: ['attendance', 'examinations', 'library'],
});

// Reactive Security Controls State (always a defined object with safe defaults)
const defaultControls = {
  enable_public_registration: '1',
  enable_teacher_score_edit: '1',
  enable_public_teacher_registration: '1',
  enable_public_leave_request: '1',
};
const controls = ref({ ...defaultControls });

// Roles List
const rolesList = ref([
  { id: 1, name: 'admin', displayName: $t('roles.displayNames.admin', 'អ្នកគ្រប់គ្រងប្រព័ន្ធ'), userCount: 2 },
  { id: 2, name: 'teacher', displayName: $t('roles.displayNames.teacher', 'លោកគ្រូ-អ្នកគ្រូ'), userCount: 15 },
  { id: 3, name: 'accountant', displayName: $t('roles.displayNames.accountant', 'គណនេយ្យករ'), userCount: 2 },
  { id: 4, name: 'student', displayName: $t('roles.displayNames.student', 'សិស្សានុសិស្ស'), userCount: 87 },
  { id: 5, name: 'parent', displayName: $t('roles.displayNames.parent', 'មាតាបិតា-អាណាព្យាបាល'), userCount: 35 },
]);

const totalActiveUsers = computed(() => {
  const list = Array.isArray(rolesList.value) ? rolesList.value : [];
  return list.reduce((acc, r) => acc + (Number(r?.userCount) || 0), 0);
});

const filteredRoles = computed(() => {
  const list = Array.isArray(rolesList.value) ? rolesList.value : [];
  if (!searchQuery.value) return list;
  const q = searchQuery.value.toLowerCase().trim();
  return list.filter(r =>
    (r?.name || '').toLowerCase().includes(q) ||
    (r?.displayName || '').toLowerCase().includes(q)
  );
});

const rolePermissionKey = (roleName) =>
  (roleName === 'student' || roleName === 'parent') ? 'student_parent' : roleName;

const rolePermissionCount = (roleName) => {
  const perms = permissions.value?.[rolePermissionKey(roleName)];
  return Array.isArray(perms) ? perms.length : 0;
};

const roleAccentClass = (name) => {
  switch (name) {
    case 'admin': return 'bg-blue-500/10 text-blue-600 dark:bg-blue-400/15 dark:text-blue-400';
    case 'teacher': return 'bg-indigo-500/10 text-indigo-600 dark:bg-indigo-400/15 dark:text-indigo-400';
    case 'accountant': return 'bg-emerald-500/10 text-emerald-600 dark:bg-emerald-400/15 dark:text-emerald-400';
    case 'student': return 'bg-amber-500/10 text-amber-600 dark:bg-amber-400/15 dark:text-amber-400';
    case 'parent': return 'bg-rose-500/10 text-rose-600 dark:bg-rose-400/15 dark:text-rose-400';
    default: return 'bg-zinc-500/10 text-zinc-600 dark:bg-white/10 dark:text-zinc-300';
  }
};

// Check if a role has permission for a module
const hasPermission = (roleKey, moduleKey) => {
  const rolePerms = permissions.value?.[roleKey];
  return Array.isArray(rolePerms) ? rolePerms.includes(moduleKey) : false;
};

// Toggle permission for a role
const togglePermission = (roleKey, moduleKey) => {
  if (!permissions.value || typeof permissions.value !== 'object') {
    permissions.value = {};
  }
  if (!Array.isArray(permissions.value[roleKey])) {
    permissions.value[roleKey] = [];
  }
  const idx = permissions.value[roleKey].indexOf(moduleKey);
  if (idx > -1) {
    permissions.value[roleKey].splice(idx, 1);
  } else {
    permissions.value[roleKey].push(moduleKey);
  }
};

const getRoleSummaryPermissions = (roleName) => {
  const perms = permissions.value?.[rolePermissionKey(roleName)];
  if (!Array.isArray(perms)) return [];
  const modules = Array.isArray(systemModules) ? systemModules : [];
  return perms.map(k => {
    const mod = modules.find(m => m.key === k);
    return mod?.name || k;
  });
};

const resetToDefaults = () => {
  permissions.value = {
    admin: ['students', 'attendance', 'examinations', 'classes_timetable', 'finance', 'library', 'announcements', 'reports', 'settings'],
    teacher: ['attendance', 'examinations', 'library', 'reports'],
    accountant: ['finance', 'reports'],
    student_parent: ['attendance', 'examinations', 'library'],
  };
  controls.value = { ...defaultControls };
  successMessage.value = $t('roles.resetSuccess', 'បានកំណត់សិទ្ធិ និងសុវត្ថិភាពឡើងវិញតាមលំនាំដើម!');
};

// Fetch Roles & Saved Permissions
const fetchRolesData = async () => {
  try {
    const res = await axios.get('/api/roles');
    const data = (res.data && typeof res.data === 'object') ? res.data : {};

    const rawRoles = Array.isArray(data.roles)
      ? data.roles
      : (Array.isArray(data.roles?.data) ? data.roles.data : []);
    if (rawRoles.length > 0) {
      rolesList.value = rawRoles.map((r, i) => ({
        id: r?.id ?? i + 1,
        name: typeof r?.name === 'string' ? r.name : '',
        displayName: r?.displayName || r?.display_name || r?.name || '',
        userCount: Number(r?.userCount ?? r?.user_count ?? 0) || 0,
      }));
    }

    if (data.permissions && typeof data.permissions === 'object' && !Array.isArray(data.permissions)) {
      const normalized = { ...permissions.value };
      Object.keys(normalized).forEach((key) => {
        if (Array.isArray(data.permissions[key])) {
          normalized[key] = data.permissions[key].filter(v => typeof v === 'string');
        }
      });
      permissions.value = normalized;
    }

    if (data.controls && typeof data.controls === 'object' && !Array.isArray(data.controls)) {
      const normalizedControls = { ...defaultControls };
      Object.keys(defaultControls).forEach((key) => {
        const v = data.controls[key];
        if (v === '1' || v === 1 || v === true) normalizedControls[key] = '1';
        else if (v === '0' || v === 0 || v === false) normalizedControls[key] = '0';
      });
      controls.value = normalizedControls;
    }
  } catch (err) {
    console.error('Failed to load roles data:', err);
  }
};

// Save Permissions & Controls to Backend
const handleSave = async () => {
  isSaving.value = true;
  successMessage.value = '';
  try {
    const res = await axios.post('/api/roles/permissions', {
      permissions: permissions.value,
      controls: controls.value,
    });
    successMessage.value = res.data?.message || $t('roles.saveSuccess', 'បានរក្សាទុកសិទ្ធិ និងការគ្រប់គ្រងប្រព័ន្ធដោយជោគជ័យ!');
    setTimeout(() => {
      successMessage.value = '';
    }, 4000);
  } catch (err) {
    console.error('Save permissions error:', err);
    alert($t('roles.saveError', 'ការរក្សាទុកបានបរាជ័យ៖ ') + (err.response?.data?.message || err.message));
  } finally {
    isSaving.value = false;
  }
};

onMounted(() => {
  fetchRolesData();
});
</script>