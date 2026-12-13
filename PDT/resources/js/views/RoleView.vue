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
          class="h-10 px-5 rounded-full bg-blue-600 hover:bg-blue-500 active:scale-[0.98] text-white font-semibold shadow-sm shadow-blue-600/20 flex items-center gap-2 transition-all cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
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
    <div class="flex items-center gap-1 bg-zinc-200/80 dark:bg-white/[0.06] p-1 rounded-2xl border border-zinc-300/50 dark:border-white/[0.08] w-fit mx-auto mb-5">
      <button
        v-for="tab in tabs"
        :key="tab.id"
        @click="activeTab = tab.id"
        :class="[
          'px-4 py-2 rounded-xl text-xs font-medium transition-all flex items-center gap-1.5 whitespace-nowrap',
          activeTab === tab.id 
            ? 'bg-white text-zinc-900 dark:bg-zinc-800 dark:text-white shadow-sm' 
            : 'text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white'
        ]"
        class="relative"
      >
        <span>{{ tab.icon }}</span>
        <span>{{ tab.label }}</span>
      </button>
    </div>

    <!-- KPI Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-5">
      <!-- Total Roles -->
      <div class="bg-white dark:bg-[#16181D] border border-zinc-200/80 dark:border-white/[0.08] rounded-2xl p-4 relative overflow-hidden">
        <div class="absolute top-4 right-4 w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/15 text-blue-600 dark:text-blue-400 flex items-center justify-center">
          <Users class="w-5 h-5" />
        </div>
        <div class="relative z-10">
          <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1">{{ $t('roles.totalRoles', 'តួនាទីសរុប') }}</p>
          <p class="text-2xl font-bold text-zinc-900 dark:text-white tabular-nums">{{ rolesList.length }}</p>
        </div>
      </div>

      <!-- System Modules -->
      <div class="bg-white dark:bg-[#16181D] border border-zinc-200/80 dark:border-white/[0.08] rounded-2xl p-4 relative overflow-hidden">
        <div class="absolute top-4 right-4 w-10 h-10 rounded-xl bg-indigo-500/10 dark:bg-indigo-500/15 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
          <LayoutGrid class="w-5 h-5" />
        </div>
        <div class="relative z-10">
          <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1">{{ $t('roles.systemModules', 'មុខងារប្រព័ន្ធ') }}</p>
          <p class="text-2xl font-bold text-zinc-900 dark:text-white tabular-nums">{{ systemModules.length }}</p>
        </div>
      </div>

      <!-- Active Users -->
      <div class="bg-white dark:bg-[#16181D] border border-zinc-200/80 dark:border-white/[0.08] rounded-2xl p-4 relative overflow-hidden">
        <div class="absolute top-4 right-4 w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
          <UserCheck class="w-5 h-5" />
        </div>
        <div class="relative z-10">
          <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1">{{ $t('roles.activeUsers', 'អ្នកប្រើប្រាស់សកម្ម') }}</p>
          <p class="text-2xl font-bold text-zinc-900 dark:text-white tabular-nums">{{ totalActiveUsers }}</p>
        </div>
      </div>

      <!-- Security Level -->
      <div class="bg-white dark:bg-[#16181D] border border-zinc-200/80 dark:border-white/[0.08] rounded-2xl p-4 relative overflow-hidden">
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
      <div class="bg-white dark:bg-[#16181D] border border-zinc-200/80 dark:border-white/[0.08] rounded-3xl overflow-hidden shadow-sm">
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
              class="h-9 px-3.5 rounded-full bg-zinc-100 hover:bg-zinc-200 text-zinc-700 dark:bg-white/[0.08] dark:hover:bg-white/[0.12] dark:text-zinc-200 text-xs font-medium transition-colors active:scale-[0.98] cursor-pointer flex items-center gap-1.5"
            >
              <RotateCcw class="w-3.5 h-3.5" />
              <span>{{ $t('roles.resetToDefaults', 'កំណត់ឡើងវិញ') }}</span>
            </button>
            <button 
              type="button" 
              @click="handleSave"
              :disabled="isSaving"
              class="h-9 px-4 rounded-full bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold shadow-sm shadow-blue-600/20 transition-all active:scale-[0.98] flex items-center gap-1.5 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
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
                <th class="py-3.5 px-4 font-bold text-zinc-900 dark:text-white min-w-[180px] sticky left-0 z-10 bg-white dark:bg-[#16181D] border-r border-zinc-200/60 dark:border-white/[0.06]">{{ $t('roles.systemModule', 'មុខងារប្រព័ន្ធ') }}</th>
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
                <td class="py-3.5 px-4 font-medium text-zinc-900 dark:text-white sticky left-0 z-10 bg-white dark:bg-[#16181D] border-r border-zinc-200/60 dark:border-white/[0.06]">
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
                  <input 
                    type="checkbox" 
                    checked 
                    disabled 
                    class="w-5 h-5 rounded-md border-zinc-300 dark:border-white/20 text-blue-600 dark:text-blue-400 focus:ring-blue-500/25 cursor-not-allowed opacity-70"
                    :title="$t('roles.masterAccess', 'អ្នកគ្រប់គ្រងមានសិទ្ធិពេញលេញគ្រប់មុខងារទាំងអស់')"
                  />
                </td>

                <!-- Teacher -->
                <td class="py-3.5 px-3 text-center">
                  <input 
                    type="checkbox" 
                    :checked="hasPermission('teacher', mod.key)" 
                    @change="togglePermission('teacher', mod.key)"
                    class="w-5 h-5 rounded-md border-zinc-300 dark:border-white/20 text-indigo-600 dark:text-indigo-400 focus:ring-indigo-500/25 cursor-pointer transition-transform active:scale-90"
                  />
                </td>

                <!-- Accountant -->
                <td class="py-3.5 px-3 text-center">
                  <input 
                    type="checkbox" 
                    :checked="hasPermission('accountant', mod.key)" 
                    @change="togglePermission('accountant', mod.key)"
                    class="w-5 h-5 rounded-md border-zinc-300 dark:border-white/20 text-emerald-600 dark:text-emerald-400 focus:ring-emerald-500/25 cursor-pointer transition-transform active:scale-90"
                  />
                </td>

                <!-- Student / Parent -->
                <td class="py-3.5 px-3 text-center">
                  <input 
                    type="checkbox" 
                    :checked="hasPermission('student_parent', mod.key)" 
                    @change="togglePermission('student_parent', mod.key)"
                    class="w-5 h-5 rounded-md border-zinc-300 dark:border-white/20 text-amber-600 dark:text-amber-400 focus:ring-amber-500/25 cursor-pointer transition-transform active:scale-90"
                  />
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
            class="h-9 px-5 rounded-full bg-blue-600 hover:bg-blue-500 disabled:opacity-50 text-white text-xs font-semibold shadow-sm shadow-blue-600/20 flex items-center justify-center gap-1.5 transition-all active:scale-[0.98] cursor-pointer disabled:cursor-not-allowed whitespace-nowrap"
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
      <div class="bg-white dark:bg-[#16181D] border border-zinc-200/80 dark:border-white/[0.08] rounded-3xl overflow-hidden shadow-sm p-5 space-y-5">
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
                <span :class="controls.enable_public_registration === '1' ? 'text-emerald-600 dark:text-emerald-400' : 'text-zinc-400 dark:text-zinc-500'">
                  ● {{ controls.enable_public_registration === '1' ? $t('common.active', 'បើកដំណើរការ') : $t('common.inactive', 'បានបិទ') }}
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
                <span :class="controls.enable_teacher_score_edit === '1' ? 'text-blue-600 dark:text-blue-400' : 'text-zinc-400 dark:text-zinc-500'">
                  ● {{ controls.enable_teacher_score_edit === '1' ? $t('common.allowed', 'អនុញ្ញាត') : $t('common.blocked', 'ចាក់សោ') }}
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
                <span :class="controls.enable_public_teacher_registration === '1' ? 'text-emerald-600 dark:text-emerald-400' : 'text-zinc-400 dark:text-zinc-500'">
                  ● {{ controls.enable_public_teacher_registration === '1' ? $t('common.active', 'បើកដំណើរការ') : $t('common.inactive', 'បានបិទ') }}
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
                <span :class="controls.enable_public_leave_request === '1' ? 'text-emerald-600 dark:text-emerald-400' : 'text-zinc-400 dark:text-zinc-500'">
                  ● {{ controls.enable_public_leave_request === '1' ? $t('common.active', 'បើកដំណើរការ') : $t('common.inactive', 'បានបិទ') }}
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
            class="h-10 px-5 rounded-full bg-blue-600 hover:bg-blue-500 disabled:opacity-50 text-white text-xs font-semibold shadow-sm shadow-blue-600/20 flex items-center justify-center gap-2 transition-all active:scale-[0.98] cursor-pointer disabled:cursor-not-allowed"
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
      <div class="bg-white dark:bg-[#16181D] border border-zinc-200/80 dark:border-white/[0.08] rounded-3xl overflow-hidden shadow-sm">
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

        <!-- Roles Table -->
        <div class="overflow-x-auto">
          <table class="w-full min-w-[680px] text-left text-sm border-collapse">
            <thead class="bg-zinc-50/80 dark:bg-white/[0.03] border-b border-zinc-200/70 dark:border-white/[0.06] sticky top-0 z-10">
              <tr>
                <th class="py-3.5 px-4 font-bold text-zinc-900 dark:text-white sticky left-0 z-10 bg-white dark:bg-[#16181D] border-r border-zinc-200/60 dark:border-white/[0.06]">{{ $t('roles.roleId', 'Role ID') }}</th>
                <th class="py-3.5 px-4 font-bold text-zinc-900 dark:text-white">{{ $t('roles.roleName', 'ឈ្មោះតួនាទី') }}</th>
                <th class="py-3.5 px-4 font-bold text-zinc-900 dark:text-white">{{ $t('roles.displayName', 'ឈ្មោះសម្គាល់') }}</th>
                <th class="py-3.5 px-4 font-bold text-zinc-900 dark:text-white text-center">{{ $t('roles.userCount', 'អ្នកប្រើប្រាស់') }}</th>
                <th class="py-3.5 px-4 font-bold text-zinc-900 dark:text-white">{{ $t('roles.keyPermissions', 'សិទ្ធិសំខាន់ៗ') }}</th>
                <th class="py-3.5 px-4 font-bold text-zinc-900 dark:text-white text-center">{{ $t('common.status') }}</th>
                <th class="py-3.5 px-4 font-bold text-zinc-900 dark:text-white text-right">{{ $t('common.actions') }}</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200/70 dark:divide-white/[0.06]">
              <tr v-for="role in filteredRoles" :key="role.id" class="hover:bg-zinc-50/80 dark:hover:bg-white/[0.02] transition-colors">
                <td class="py-3.5 px-4 font-mono font-semibold text-blue-600 dark:text-blue-400 sticky left-0 z-10 bg-white dark:bg-[#16181D] border-r border-zinc-200/60 dark:border-white/[0.06]">ROL-00{{ role.id }}</td>
                <td class="py-3.5 px-4 font-semibold text-zinc-900 dark:text-white capitalize">{{ role.name }}</td>
                <td class="py-3.5 px-4 text-zinc-700 dark:text-zinc-300 font-medium">{{ role.displayName }}</td>
                <td class="py-3.5 px-4 text-center font-semibold text-zinc-900 dark:text-white">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-zinc-100/80 dark:bg-white/[0.05] text-zinc-700 dark:text-zinc-300 border border-zinc-200/60 dark:border-white/[0.08]">
                    {{ role.userCount }} {{ $t('common.persons', 'នាក់') }}
                  </span>
                </td>
                <td class="py-3.5 px-4 text-zinc-500 dark:text-zinc-400 text-xs">
                  <div class="flex flex-wrap gap-1 max-w-xs">
                    <span 
                      v-for="p in getRoleSummaryPermissions(role.name)" 
                      :key="p"
                      class="px-2 py-0.5 bg-blue-50/80 dark:bg-blue-500/15 text-blue-700 dark:text-blue-300 rounded-md font-medium text-[10px] border border-blue-100/80 dark:border-blue-500/20"
                    >
                      {{ p }}
                    </span>
                  </div>
                </td>
                <td class="py-3.5 px-4 text-center">
                  <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50/80 dark:bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border border-emerald-100/80 dark:border-emerald-500/20">
                    {{ $t('common.active', 'Active') }}
                  </span>
                </td>
                <td class="py-3.5 px-4 text-right">
                  <button 
                    @click="activeTab = 'matrix'" 
                    class="h-9 px-4 rounded-full bg-blue-50/80 dark:bg-blue-500/15 text-blue-600 dark:text-blue-400 text-xs font-semibold hover:bg-blue-100/80 dark:hover:bg-blue-500/25 transition-colors active:scale-[0.98] cursor-pointer flex items-center justify-center gap-1.5"
                  >
                    <Key class="w-3.5 h-3.5" />
                    <span>{{ $t('roles.editPermissions', 'កែប្រែសិទ្ធិ') }}</span>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Empty State -->
        <div v-if="filteredRoles.length === 0" class="p-12 text-center">
          <Users class="w-12 h-12 text-zinc-300 dark:text-zinc-600 mx-auto mb-3" />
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
import StatCard from '../components/StatCard.vue';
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
  X
} from 'lucide-vue-next';

const { t } = useI18n();

const activeTab = ref('matrix');
const searchQuery = ref('');
const isSaving = ref(false);
const successMessage = ref('');

const tabs = [
  { id: 'matrix', label: $t('roles.permissionsMatrix', 'តារាងបែងចែកសិទ្ធិ'), icon: '🛡️' },
  { id: 'controls', label: $t('roles.securityControls', 'ការគ្រប់គ្រងសុវត្ថិភាព'), icon: '🔧' },
  { id: 'roles', label: $t('roles.rolesDirectory', 'បញ្ជីតួនាទី'), icon: '👥' }
];

// 9 System Modules Definition
const systemModules = [
  { key: 'students', name: $t('roles.modules.students', 'គ្រប់គ្រងសិស្សានុសិស្ស'), desc: $t('roles.modules.studentsDesc', 'មើល បន្ថែម កែប្រែសិស្ស & OCR'), iconComponent: GraduationCap },
  { key: 'attendance', name: $t('roles.modules.attendance', 'កត់ត្រា និងគ្រប់គ្រងវត្តមាន'), desc: $t('roles.modules.attendanceDesc', 'កត់ត្រាវត្តមានសិស្ស និងលោកគ្រូអ្នកគ្រូ'), iconComponent: CalendarCheck },
  { key: 'examinations', name: $t('roles.modules.examinations', 'បញ្ចូលពិន្ទុ និងការប្រឡង'), desc: $t('roles.modules.examinationsDesc', 'បញ្ចូលពិន្ទុ តារាងពិន្ទុរួម និងសៀវភៅតាមដាន'), iconComponent: ClipboardCheck },
  { key: 'classes_timetable', name: $t('roles.modules.classesTimetable', 'ថ្នាក់រៀន និងកាលវិភាគបង្រៀន'), desc: $t('roles.modules.classesTimetableDesc', 'គ្រប់គ្រងថ្នាក់រៀន បន្ទប់ និងកាលវិភាគប្រចាំសប្តាហ៍'), iconComponent: School },
  { key: 'finance', name: $t('roles.modules.finance', 'ហិរញ្ញវត្ថុ វិក្កយបត្រ និងការបង់ប្រាក់'), desc: $t('roles.modules.financeDesc', 'បង្កើតវិក្កយបត្រ បង់ថ្លៃសិក្សា និងចំណាយសាលា'), iconComponent: FileInvoiceDollar },
  { key: 'library', name: $t('roles.modules.library', 'គ្រប់គ្រងបណ្ណាល័យ'), desc: $t('roles.modules.libraryDesc', 'កាតាឡុកសៀវភៅ និងការខ្ចី-សងសៀវភៅ'), iconComponent: BookOpen },
  { key: 'announcements', name: $t('roles.modules.announcements', 'ដំណឹង និងសេចក្ដីជូនដំណឹង'), desc: $t('roles.modules.announcementsDesc', 'ផ្សាយដំណឹងទូទាំងសាលា និងផ្ញើសារ'), iconComponent: Bullhorn },
  { key: 'reports', name: $t('roles.modules.reports', 'ទាញយករបាយការណ៍ និងស្ថិតិ'), desc: $t('roles.modules.reportsDesc', 'របាយការណ៍លទ្ធផលសិក្សា វត្តមាន និងហិរញ្ញវត្ថុ'), iconComponent: ChartPie },
  { key: 'settings', name: $t('roles.modules.settings', 'ការកំណត់ប្រព័ន្ធ និងគេហទំព័រ'), desc: $t('roles.modules.settingsDesc', 'ព័ត៌មានសាលា រូបិយប័ណ្ណ និងទិន្នន័យបម្រុង'), iconComponent: Gear },
];

// Reactive Permissions Matrix State
const permissions = ref({
  admin: ['students', 'attendance', 'examinations', 'classes_timetable', 'finance', 'library', 'announcements', 'reports', 'settings'],
  teacher: ['attendance', 'examinations', 'library', 'reports'],
  accountant: ['finance', 'reports'],
  student_parent: ['attendance', 'examinations', 'library'],
});

// Reactive Security Controls State
const controls = ref({
  enable_public_registration: '1',
  enable_teacher_score_edit: '1',
  enable_public_teacher_registration: '1',
  enable_public_leave_request: '1',
});

// Roles List
const rolesList = ref([
  { id: 1, name: 'admin', displayName: $t('roles.displayNames.admin', 'អ្នកគ្រប់គ្រងប្រព័ន្ធ'), userCount: 2 },
  { id: 2, name: 'teacher', displayName: $t('roles.displayNames.teacher', 'លោកគ្រូ-អ្នកគ្រូ'), userCount: 15 },
  { id: 3, name: 'accountant', displayName: $t('roles.displayNames.accountant', 'គណនេយ្យករ'), userCount: 2 },
  { id: 4, name: 'student', displayName: $t('roles.displayNames.student', 'សិស្សានុសិស្ស'), userCount: 87 },
  { id: 5, name: 'parent', displayName: $t('roles.displayNames.parent', 'មាតាបិតា-អាណាព្យាបាល'), userCount: 35 },
]);

const totalActiveUsers = computed(() => {
  return rolesList.value.reduce((acc, r) => acc + (r.userCount || 0), 0);
});

const filteredRoles = computed(() => {
  if (!searchQuery.value) return rolesList.value;
  const q = searchQuery.value.toLowerCase().trim();
  return rolesList.value.filter(r => 
    r.name.toLowerCase().includes(q) || 
    r.displayName.toLowerCase().includes(q)
  );
});

// Check if a role has permission for a module
const hasPermission = (roleKey, moduleKey) => {
  const rolePerms = permissions.value[roleKey] || [];
  return rolePerms.includes(moduleKey);
};

// Toggle permission for a role
const togglePermission = (roleKey, moduleKey) => {
  if (!permissions.value[roleKey]) {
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
  let key = roleName;
  if (roleName === 'student' || roleName === 'parent') key = 'student_parent';
  const perms = permissions.value[key] || [];
  return perms.map(k => {
    const mod = systemModules.find(m => m.key === k);
    return mod ? mod.name : k;
  });
};

const resetToDefaults = () => {
  permissions.value = {
    admin: ['students', 'attendance', 'examinations', 'classes_timetable', 'finance', 'library', 'announcements', 'reports', 'settings'],
    teacher: ['attendance', 'examinations', 'library', 'reports'],
    accountant: ['finance', 'reports'],
    student_parent: ['attendance', 'examinations', 'library'],
  };
  controls.value = {
    enable_public_registration: '1',
    enable_teacher_score_edit: '1',
    enable_public_teacher_registration: '1',
    enable_public_leave_request: '1',
  };
  successMessage.value = $t('roles.resetSuccess', 'បានកំណត់សិទ្ធិ និងសុវត្ថិភាពឡើងវិញតាមលំនាំដើម!');
};

// Fetch Roles & Saved Permissions
const fetchRolesData = async () => {
  try {
    const res = await axios.get('/api/roles');
    if (res.data) {
      if (res.data.roles && res.data.roles.length > 0) {
        rolesList.value = res.data.roles;
      }
      if (res.data.permissions) {
        permissions.value = res.data.permissions;
      }
      if (res.data.controls) {
        Object.assign(controls.value, res.data.controls);
      }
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