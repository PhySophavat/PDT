<template>
  <div class="space-y-6 leading-relaxed">
    <div class="space-y-1">
      <PageHeader 
        :title="isStudent ? 'កាលវិភាគសិក្សាប្រចាំសប្តាហ៍' : $t('timetables.title')" 
        :breadcrumb="isStudent ? 'កាលវិភាគសិក្សា' : $t('nav.homework')" 
        :actionLabel="canManageTimetable ? $t('timetables.addSchedule') : ''"
        @action="openCreateModal"
      />
      <p class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-[12px] text-zinc-500 dark:text-zinc-400">
        <span class="font-medium text-zinc-700 dark:text-zinc-300">ថ្នាក់ {{ isStudent ? studentClass : (selectedClass || 'គ្រប់ថ្នាក់') }}</span>
        <span aria-hidden="true" class="text-zinc-300 dark:text-zinc-600">•</span>
        <span>{{ currentDateLabel }}</span>
        <span v-if="isStudent" class="inline-flex items-center gap-1.5 text-[#007AFF] dark:text-[#0A84FF] font-medium">
          <span class="w-1.5 h-1.5 rounded-full bg-[#007AFF] dark:bg-[#0A84FF]"></span>
          ថ្ងៃនេះ
        </span>
        <span v-if="isStudent && studentWeeklyHours" class="hidden sm:inline">• {{ studentWeeklyHours }} ម៉ោងសិក្សា / សប្តាហ៍</span>
      </p>
    </div>

    <!-- Sub Tabs: Day Selector -->
    <TabNav 
      v-if="!isStudent"
      v-model="selectedDay" 
      :tabs="[
        { id: 'all', label: $t('timetables.weekly') },
        { id: 'ច័ន្ទ', label: 'ថ្ងៃច័ន្ទ' },
        { id: 'អង្គារ', label: 'ថ្ងៃអង្គារ' },
        { id: 'ពុធ', label: 'ថ្ងៃពុធ' },
        { id: 'ព្រហស្បតិ៍', label: 'ថ្ងៃព្រហស្បតិ៍' },
        { id: 'សុក្រ', label: 'ថ្ងៃសុក្រ' },
        { id: 'សៅរ៍', label: 'ថ្ងៃសៅរ៍' }
      ]"
    />

    <!-- Control Bar: Today pill + iOS segmented view switcher; admin class picker tucked on the right (hidden for students) -->
    <div v-if="!isStudent" class="flex flex-wrap items-center justify-between gap-2">
      <div class="flex items-center gap-2 flex-wrap">
        <button
          type="button"
          @click="selectedDay = selectedDay === todayKhmerDay ? 'all' : todayKhmerDay"
          :class="[
            'px-3.5 py-[7px] rounded-full text-xs font-semibold transition cursor-pointer',
            selectedDay === todayKhmerDay
              ? 'bg-[#007AFF] text-white shadow-sm'
              : 'bg-zinc-100 dark:bg-zinc-800/80 text-zinc-600 dark:text-zinc-300 hover:text-[#007AFF] dark:hover:text-white'
          ]"
        >
          ថ្ងៃនេះ
        </button>

        <div class="inline-flex items-center rounded-full bg-zinc-100 dark:bg-zinc-800/80 p-1">
          <button 
            type="button" 
            @click="viewMode = 'cards'"
            :class="[
              'px-3.5 py-1.5 rounded-full text-xs font-semibold transition flex items-center gap-1.5 cursor-pointer',
              viewMode === 'cards' ? 'bg-white dark:bg-zinc-700 text-zinc-900 dark:text-white shadow-sm' : 'text-zinc-500 dark:text-zinc-400 hover:text-zinc-800 dark:hover:text-zinc-100'
            ]"
          >
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
            </svg>
            <span class="sm:hidden">ទម្រង់កាត</span>
            <span class="hidden sm:inline">ទម្រង់កាតម៉ោង</span>
          </button>

          <button 
            type="button" 
            @click="viewMode = 'grid'"
            :class="[
              'px-3.5 py-1.5 rounded-full text-xs font-semibold transition flex items-center gap-1.5 cursor-pointer',
              viewMode === 'grid' ? 'bg-white dark:bg-zinc-700 text-zinc-900 dark:text-white shadow-sm' : 'text-zinc-500 dark:text-zinc-400 hover:text-zinc-800 dark:hover:text-zinc-100'
            ]"
          >
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <span class="sm:hidden">តារាង</span>
            <span class="hidden sm:inline">តារាងសប្តាហ៍</span>
          </button>

          <button 
            type="button" 
            @click="viewMode = 'list'"
            :class="[
              'hidden sm:flex px-3.5 py-1.5 rounded-full text-xs font-semibold transition items-center gap-1.5 cursor-pointer',
              viewMode === 'list' ? 'bg-white dark:bg-zinc-700 text-zinc-900 dark:text-white shadow-sm' : 'text-zinc-500 dark:text-zinc-400 hover:text-zinc-800 dark:hover:text-zinc-100'
            ]"
          >
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
            </svg>
            <span>បញ្ជីតារាង</span>
          </button>
        </div>
      </div>

      <!-- Admin-only class picker + count (hidden for students) -->
      <div v-if="!isStudent" class="flex items-center gap-2.5">
        <label class="text-xs font-medium text-zinc-500 dark:text-zinc-400 hidden sm:inline">ជ្រើសរើសថ្នាក់រៀន:</label>
        <select 
          v-model="selectedClass" 
          class="px-4 py-[7px] bg-zinc-100 dark:bg-zinc-800/80 border border-transparent dark:border-white/[0.08] dark:text-zinc-100 rounded-full text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#007AFF]/30 cursor-pointer"
        >
          <option value="">-- បង្ហាញគ្រប់ថ្នាក់ --</option>
          <option v-for="c in classesList" :key="c" :value="c">ថ្នាក់ {{ c }}</option>
        </select>
        <span class="hidden md:inline text-xs text-zinc-500 dark:text-zinc-400 font-medium">
          សរុប៖ <strong class="text-zinc-700 dark:text-zinc-200">{{ filteredTimetables.length }}</strong> ម៉ោង
        </span>
      </div>
    </div>

    <!-- 1. TIMELINE CARDS VIEW (Apple Calendar-style soft tinted period cards) -->
    <div v-if="!isStudent && viewMode === 'cards'" class="space-y-6">
      <div v-if="groupedByDay.length === 0" class="px-6 py-10 text-center bg-white dark:bg-[#1C1C1E] border border-dashed border-black/[0.08] dark:border-white/[0.12] rounded-2xl shadow-sm text-zinc-400 dark:text-zinc-500 leading-relaxed">
        <svg class="w-9 h-9 mx-auto mb-3 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <span class="block text-sm font-medium">{{ $t('common.noData') }}</span>
      </div>

      <div 
        v-for="dayGroup in groupedByDay" 
        :key="dayGroup.day" 
        class="bg-white dark:bg-[#1C1C1E] rounded-2xl p-4 sm:p-5 shadow-sm border border-black/[0.06] dark:border-white/[0.08] space-y-4 transition-all duration-200 [transition-timing-function:cubic-bezier(0.25,0.1,0.25,1)]"
        :class="dayGroup.day === todayKhmerDay ? 'ring-1 ring-[#007AFF]/25' : ''"
      >
        <!-- Day Header -->
        <div class="flex items-center justify-between pb-3 border-b border-black/[0.05] dark:border-white/[0.07]">
          <div class="flex items-center gap-2.5 min-w-0">
            <span 
              class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0"
              :class="dayGroup.day === todayKhmerDay ? 'bg-[#007AFF] text-white' : 'bg-zinc-100 dark:bg-white/[0.07] text-zinc-500 dark:text-zinc-300'"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
              </svg>
            </span>
            <div class="min-w-0">
              <div class="flex items-center gap-2">
                <h3 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">ថ្ងៃ{{ dayGroup.day }}</h3>
                <span 
                  v-if="dayGroup.day === todayKhmerDay" 
                  class="bg-[#007AFF] text-white rounded-full px-2.5 py-0.5 text-xs font-medium"
                >
                  ថ្ងៃនេះ
                </span>
              </div>
              <p class="text-[11px] text-zinc-500 dark:text-zinc-400 mt-0.5">វេនព្រឹក ០៧:០០ - ១១:០០ ({{ dayGroup.slots.length }} ម៉ោងសិក្សា)</p>
            </div>
          </div>
          <span class="px-2.5 py-1 rounded-full text-[11px] font-medium bg-zinc-100 dark:bg-white/[0.07] text-zinc-600 dark:text-zinc-300 shrink-0">
            {{ dayGroup.slots.length }} ម៉ោងរៀន
          </span>
        </div>

        <!-- Periods Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
          <template v-for="(slot, idx) in dayGroup.slots" :key="slot.id">
            <!-- Period Card: soft tint + 3px left accent -->
            <div 
              class="relative p-3.5 rounded-xl border-l-[3px] transition-all hover:scale-[1.01] flex flex-col justify-between group"
              :class="getSubjectCardStyle(slot.subject)"
            >
              <div>
                <div class="flex items-center justify-between mb-2">
                  <span class="text-[10px] font-medium text-zinc-400 dark:text-zinc-500">{{ getPeriodLabel(slot.start_time, idx) }}</span>
                  <span class="tabular-nums text-[11px] font-medium text-zinc-500 dark:text-zinc-400">{{ slot.start_time }} - {{ slot.end_time }}</span>
                </div>

                <h4 class="font-semibold text-[13px] text-zinc-900 dark:text-zinc-100 truncate">{{ slot.subject }}</h4>
                <p class="text-[11px] text-zinc-500 dark:text-zinc-400 mt-0.5 truncate">{{ slot.teacher }}</p>
                <span class="inline-block mt-1.5 text-[10px] font-medium px-1.5 py-0.5 rounded-md bg-black/5 dark:bg-white/10 text-zinc-600 dark:text-zinc-300">{{ slot.room_number || slot.room || 'បន្ទប់ 101' }}<template v-if="!isStudent"> • ថ្នាក់ {{ slot.class || slot.class_name }}</template></span>
              </div>

              <div v-if="canManageTimetable" class="pt-2 mt-2 flex items-center justify-end">
                <button 
                  @click="handleDelete(slot)" 
                  class="opacity-0 group-hover:opacity-100 text-rose-500 hover:text-rose-600 dark:text-rose-400 transition p-1 cursor-pointer"
                  title="លុបម៉ោងនេះ"
                >
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                </button>
              </div>
            </div>

            <!-- Interleaved Recess Break (After period 2) -->
            <div 
              v-if="idx === 1 && dayGroup.slots.length > 2" 
              class="col-span-full py-2 px-4 rounded-xl bg-zinc-100/70 dark:bg-white/[0.03] text-zinc-500 dark:text-zinc-400 text-xs flex items-center justify-center gap-2"
            >
              <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
              <span>ម៉ោងចេញលេងសម្រាក៖ <strong class="font-semibold">០៨:៤៥ - ០៩:១៥ ព្រឹក</strong> (៣០ នាទី)</span>
            </div>
          </template>
        </div>
      </div>
    </div>

    <!-- 2. STUDENT WEEKLY TABLE (subject-only, ultra-clean) -->
    <div v-else-if="isStudent" class="rounded-2xl bg-white dark:bg-[#1C1C1E] border border-zinc-200/80 dark:border-white/10 overflow-hidden shadow-sm">
      <div class="overflow-x-auto">
        <table class="w-full border-collapse min-w-[680px]">
          <thead>
            <tr class="bg-zinc-50/80 dark:bg-white/[0.03] border-b border-zinc-200/80 dark:border-white/10 text-zinc-500 dark:text-zinc-400">
              <th class="sticky left-0 z-20 bg-white/95 dark:bg-[#1C1C1E]/95 backdrop-blur-md px-3 py-3 text-center text-[12px] font-medium w-24 border-r border-zinc-200/80 dark:border-white/10">ម៉ោងសិក្សា</th>
              <th
                v-for="d in ['ច័ន្ទ', 'អង្គារ', 'ពុធ', 'ព្រហស្បតិ៍', 'សុក្រ', 'សៅរ៍']"
                :key="d"
                class="px-3 py-3 text-center text-[12px] font-medium"
              >
                <span class="flex flex-col items-center gap-1">
                  <span>ថ្ងៃ{{ d }}</span>
                  <span v-if="d === todayKhmerDay" class="bg-[#007AFF] text-white rounded-full px-2.5 py-0.5 text-xs">ថ្ងៃនេះ</span>
                </span>
              </th>
            </tr>
          </thead>
          <tbody class="divide-y divide-zinc-100 dark:divide-white/[0.06]">
            <tr>
              <td class="sticky left-0 z-10 bg-white/95 dark:bg-[#1C1C1E]/95 backdrop-blur-md px-3 py-3.5 text-center border-r border-zinc-100 dark:border-white/[0.06]">
                <span class="text-xs tabular-nums text-zinc-500 dark:text-zinc-400">07:00 - 07:50</span>
              </td>
              <td v-for="d in ['ច័ន្ទ', 'អង្គារ', 'ពុធ', 'ព្រហស្បតិ៍', 'សុក្រ', 'សៅរ៍']" :key="d" class="px-3 py-3.5 text-center align-top">
                <span v-if="getSlotForPeriod(d, '07:00')" class="block font-medium text-[13px] text-zinc-900 dark:text-zinc-100 leading-snug">{{ getSlotForPeriod(d, '07:00').subject }}</span>
                <span v-else class="block text-zinc-300 dark:text-zinc-600">—</span>
              </td>
            </tr>
            <tr>
              <td class="sticky left-0 z-10 bg-white/95 dark:bg-[#1C1C1E]/95 backdrop-blur-md px-3 py-3.5 text-center border-r border-zinc-100 dark:border-white/[0.06]">
                <span class="text-xs tabular-nums text-zinc-500 dark:text-zinc-400">07:55 - 08:45</span>
              </td>
              <td v-for="d in ['ច័ន្ទ', 'អង្គារ', 'ពុធ', 'ព្រហស្បតិ៍', 'សុក្រ', 'សៅរ៍']" :key="d" class="px-3 py-3.5 text-center align-top">
                <span v-if="getSlotForPeriod(d, '07:55')" class="block font-medium text-[13px] text-zinc-900 dark:text-zinc-100 leading-snug">{{ getSlotForPeriod(d, '07:55').subject }}</span>
                <span v-else class="block text-zinc-300 dark:text-zinc-600">—</span>
              </td>
            </tr>
            <tr class="bg-zinc-50 dark:bg-white/[0.03]">
              <td colspan="7" class="py-2 px-3 text-center text-[11px] text-zinc-400 dark:text-zinc-500">ម៉ោងចេញលេង · ០៨:៤៥ - ០៩:១៥</td>
            </tr>
            <tr>
              <td class="sticky left-0 z-10 bg-white/95 dark:bg-[#1C1C1E]/95 backdrop-blur-md px-3 py-3.5 text-center border-r border-zinc-100 dark:border-white/[0.06]">
                <span class="text-xs tabular-nums text-zinc-500 dark:text-zinc-400">09:15 - 10:05</span>
              </td>
              <td v-for="d in ['ច័ន្ទ', 'អង្គារ', 'ពុធ', 'ព្រហស្បតិ៍', 'សុក្រ', 'សៅរ៍']" :key="d" class="px-3 py-3.5 text-center align-top">
                <span v-if="getSlotForPeriod(d, '09:15')" class="block font-medium text-[13px] text-zinc-900 dark:text-zinc-100 leading-snug">{{ getSlotForPeriod(d, '09:15').subject }}</span>
                <span v-else class="block text-zinc-300 dark:text-zinc-600">—</span>
              </td>
            </tr>
            <tr>
              <td class="sticky left-0 z-10 bg-white/95 dark:bg-[#1C1C1E]/95 backdrop-blur-md px-3 py-3.5 text-center border-r border-zinc-100 dark:border-white/[0.06]">
                <span class="text-xs tabular-nums text-zinc-500 dark:text-zinc-400">10:10 - 11:00</span>
              </td>
              <td v-for="d in ['ច័ន្ទ', 'អង្គារ', 'ពុធ', 'ព្រហស្បតិ៍', 'សុក្រ', 'សៅរ៍']" :key="d" class="px-3 py-3.5 text-center align-top">
                <span v-if="getSlotForPeriod(d, '10:10')" class="block font-medium text-[13px] text-zinc-900 dark:text-zinc-100 leading-snug">{{ getSlotForPeriod(d, '10:10').subject }}</span>
                <span v-else class="block text-zinc-300 dark:text-zinc-600">—</span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- 3. WEEKLY MATRIX GRID VIEW (admin/teacher: soft tinted subject cards) -->
    <div v-else-if="viewMode === 'grid'" class="rounded-2xl border border-black/[0.06] dark:border-white/[0.08] bg-white dark:bg-[#1C1C1E] shadow-sm overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-xs text-left border-collapse min-w-[760px]">
          <thead>
            <tr class="backdrop-blur-md bg-zinc-50/90 dark:bg-zinc-900/90 text-zinc-700 dark:text-zinc-200 border-b border-black/[0.06] dark:border-white/[0.08]">
              <th class="sticky left-0 z-20 bg-zinc-50/95 dark:bg-zinc-900/95 backdrop-blur-md py-3 px-3 font-semibold text-[12px] w-28 border-r border-black/[0.06] dark:border-white/[0.08] text-center">ម៉ោងសិក្សា</th>
              <th 
                v-for="d in ['ច័ន្ទ', 'អង្គារ', 'ពុធ', 'ព្រហស្បតិ៍', 'សុក្រ', 'សៅរ៍']" 
                :key="d" 
                class="py-3 px-3 font-semibold text-[12px] text-zinc-600 dark:text-zinc-300 text-center border-r border-black/[0.05] dark:border-white/[0.06] last:border-r-0"
              >
                <span class="flex flex-col items-center gap-1">
                  <span>ថ្ងៃ{{ d }}</span>
                  <span v-if="d === todayKhmerDay" class="bg-[#007AFF] text-white rounded-full px-2.5 py-0.5 text-xs font-medium">ថ្ងៃនេះ</span>
                </span>
              </th>
            </tr>
          </thead>
          <tbody class="divide-y divide-black/[0.05] dark:divide-white/[0.06]">
            <!-- Period 1: 07:00 - 07:50 -->
            <tr>
              <td class="sticky left-0 z-10 bg-white dark:bg-[#1C1C1E] py-3 px-3 border-r border-black/[0.06] dark:border-white/[0.08] text-center">
                <span class="block tabular-nums text-[11px] font-semibold text-zinc-800 dark:text-zinc-100">07:00 - 07:50</span>
                <span class="block text-[10px] text-zinc-400 dark:text-zinc-500 mt-0.5">ម៉ោងទី ១</span>
              </td>
              <td v-for="d in ['ច័ន្ទ', 'អង្គារ', 'ពុធ', 'ព្រហស្បតិ៍', 'សុក្រ', 'សៅរ៍']" :key="d" class="p-2 border-r border-black/[0.05] dark:border-white/[0.06] last:border-r-0 align-top">
                <div v-if="getSlotForPeriod(d, '07:00')" class="rounded-xl p-2.5 border-l-[3px] transition-all hover:scale-[1.01]" :class="getSubjectCardStyle(getSlotForPeriod(d, '07:00').subject)">
                  <span class="block font-semibold text-[13px] text-zinc-900 dark:text-zinc-100 truncate">{{ getSlotForPeriod(d, '07:00').subject }}</span>
                  <span class="block text-[11px] text-zinc-500 dark:text-zinc-400 mt-0.5 truncate">{{ getSlotForPeriod(d, '07:00').teacher }}</span>
                  <span class="inline-block mt-1.5 text-[10px] font-medium px-1.5 py-0.5 rounded-md bg-black/5 dark:bg-white/10 text-zinc-600 dark:text-zinc-300">{{ getSlotForPeriod(d, '07:00').room_number || getSlotForPeriod(d, '07:00').room || 'បន្ទប់ 101' }}</span>
                </div>
                <div v-else class="h-14 flex items-center justify-center text-zinc-300 dark:text-white/20">-</div>
              </td>
            </tr>

            <!-- Period 2: 07:55 - 08:45 -->
            <tr>
              <td class="sticky left-0 z-10 bg-white dark:bg-[#1C1C1E] py-3 px-3 border-r border-black/[0.06] dark:border-white/[0.08] text-center">
                <span class="block tabular-nums text-[11px] font-semibold text-zinc-800 dark:text-zinc-100">07:55 - 08:45</span>
                <span class="block text-[10px] text-zinc-400 dark:text-zinc-500 mt-0.5">ម៉ោងទី ២</span>
              </td>
              <td v-for="d in ['ច័ន្ទ', 'អង្គារ', 'ពុធ', 'ព្រហស្បតិ៍', 'សុក្រ', 'សៅរ៍']" :key="d" class="p-2 border-r border-black/[0.05] dark:border-white/[0.06] last:border-r-0 align-top">
                <div v-if="getSlotForPeriod(d, '07:55')" class="rounded-xl p-2.5 border-l-[3px] transition-all hover:scale-[1.01]" :class="getSubjectCardStyle(getSlotForPeriod(d, '07:55').subject)">
                  <span class="block font-semibold text-[13px] text-zinc-900 dark:text-zinc-100 truncate">{{ getSlotForPeriod(d, '07:55').subject }}</span>
                  <span class="block text-[11px] text-zinc-500 dark:text-zinc-400 mt-0.5 truncate">{{ getSlotForPeriod(d, '07:55').teacher }}</span>
                  <span class="inline-block mt-1.5 text-[10px] font-medium px-1.5 py-0.5 rounded-md bg-black/5 dark:bg-white/10 text-zinc-600 dark:text-zinc-300">{{ getSlotForPeriod(d, '07:55').room_number || getSlotForPeriod(d, '07:55').room || 'បន្ទប់ 101' }}</span>
                </div>
                <div v-else class="h-14 flex items-center justify-center text-zinc-300 dark:text-white/20">-</div>
              </td>
            </tr>

            <!-- Recess Break: 08:45 - 09:15 -->
            <tr class="bg-zinc-100/70 dark:bg-white/[0.03]">
              <td colspan="7" class="py-2 px-4 text-center text-zinc-500 dark:text-zinc-400 text-xs">
                <span class="inline-flex items-center justify-center gap-1.5">
                  <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                  </svg>
                  <span>ម៉ោងចេញលេងសម្រាក៖ ០៨:៤៥ ព្រឹក ដល់ ០៩:១៥ ព្រឹក (៣០ នាទី)</span>
                </span>
              </td>
            </tr>

            <!-- Period 3: 09:15 - 10:05 -->
            <tr>
              <td class="sticky left-0 z-10 bg-white dark:bg-[#1C1C1E] py-3 px-3 border-r border-black/[0.06] dark:border-white/[0.08] text-center">
                <span class="block tabular-nums text-[11px] font-semibold text-zinc-800 dark:text-zinc-100">09:15 - 10:05</span>
                <span class="block text-[10px] text-zinc-400 dark:text-zinc-500 mt-0.5">ម៉ោងទី ៣</span>
              </td>
              <td v-for="d in ['ច័ន្ទ', 'អង្គារ', 'ពុធ', 'ព្រហស្បតិ៍', 'សុក្រ', 'សៅរ៍']" :key="d" class="p-2 border-r border-black/[0.05] dark:border-white/[0.06] last:border-r-0 align-top">
                <div v-if="getSlotForPeriod(d, '09:15')" class="rounded-xl p-2.5 border-l-[3px] transition-all hover:scale-[1.01]" :class="getSubjectCardStyle(getSlotForPeriod(d, '09:15').subject)">
                  <span class="block font-semibold text-[13px] text-zinc-900 dark:text-zinc-100 truncate">{{ getSlotForPeriod(d, '09:15').subject }}</span>
                  <span class="block text-[11px] text-zinc-500 dark:text-zinc-400 mt-0.5 truncate">{{ getSlotForPeriod(d, '09:15').teacher }}</span>
                  <span class="inline-block mt-1.5 text-[10px] font-medium px-1.5 py-0.5 rounded-md bg-black/5 dark:bg-white/10 text-zinc-600 dark:text-zinc-300">{{ getSlotForPeriod(d, '09:15').room_number || getSlotForPeriod(d, '09:15').room || 'បន្ទប់ 101' }}</span>
                </div>
                <div v-else class="h-14 flex items-center justify-center text-zinc-300 dark:text-white/20">-</div>
              </td>
            </tr>

            <!-- Period 4: 10:10 - 11:00 -->
            <tr>
              <td class="sticky left-0 z-10 bg-white dark:bg-[#1C1C1E] py-3 px-3 border-r border-black/[0.06] dark:border-white/[0.08] text-center">
                <span class="block tabular-nums text-[11px] font-semibold text-zinc-800 dark:text-zinc-100">10:10 - 11:00</span>
                <span class="block text-[10px] text-zinc-400 dark:text-zinc-500 mt-0.5">ម៉ោងទី ៤</span>
              </td>
              <td v-for="d in ['ច័ន្ទ', 'អង្គារ', 'ពុធ', 'ព្រហស្បតិ៍', 'សុក្រ', 'សៅរ៍']" :key="d" class="p-2 border-r border-black/[0.05] dark:border-white/[0.06] last:border-r-0 align-top">
                <div v-if="getSlotForPeriod(d, '10:10')" class="rounded-xl p-2.5 border-l-[3px] transition-all hover:scale-[1.01]" :class="getSubjectCardStyle(getSlotForPeriod(d, '10:10').subject)">
                  <span class="block font-semibold text-[13px] text-zinc-900 dark:text-zinc-100 truncate">{{ getSlotForPeriod(d, '10:10').subject }}</span>
                  <span class="block text-[11px] text-zinc-500 dark:text-zinc-400 mt-0.5 truncate">{{ getSlotForPeriod(d, '10:10').teacher }}</span>
                  <span class="inline-block mt-1.5 text-[10px] font-medium px-1.5 py-0.5 rounded-md bg-black/5 dark:bg-white/10 text-zinc-600 dark:text-zinc-300">{{ getSlotForPeriod(d, '10:10').room_number || getSlotForPeriod(d, '10:10').room || 'បន្ទប់ 101' }}</span>
                </div>
                <div v-else class="h-14 flex items-center justify-center text-zinc-300 dark:text-white/20">-</div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- 3. DATA TABLE VIEW (Classic Full List) -->
    <DataTable v-else>
      <template #header>
        <tr>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-[#8E8E93] whitespace-nowrap">{{ $t('timetables.day') }}</th>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-[#8E8E93] whitespace-nowrap">ម៉ោងសិក្សា</th>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-[#8E8E93] whitespace-nowrap">{{ $t('timetables.subject') }}</th>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-[#8E8E93] whitespace-nowrap">{{ $t('timetables.class') }}</th>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-[#8E8E93] whitespace-nowrap">{{ $t('timetables.teacher') }}</th>
          <th class="py-3 px-4 font-bold text-slate-700 dark:text-[#8E8E93] whitespace-nowrap">{{ $t('timetables.room') }}</th>
          <th v-if="canManageTimetable" class="py-3 px-4 font-bold text-slate-700 dark:text-[#8E8E93] text-right whitespace-nowrap">{{ $t('common.actions') }}</th>
        </tr>
      </template>

      <template #body>
        <tr v-if="filteredTimetables.length === 0">
          <td :colspan="canManageTimetable ? 7 : 6" class="py-10 text-center text-slate-400 dark:text-[#8E8E93]">{{ $t('common.noData') }}</td>
        </tr>
        <tr v-for="(t, idx) in filteredTimetables" :key="t.id" class="hover:bg-slate-50/70 dark:hover:bg-white/[0.04] transition-colors">
          <td class="py-3 px-4 font-bold whitespace-nowrap">
            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-50 dark:bg-[rgba(10,132,255,0.15)] text-blue-700 dark:text-[#0A84FF] border border-blue-100 dark:border-transparent">
              ថ្ងៃ{{ t.day_of_week || t.day }}
            </span>
          </td>
          <td class="py-3 px-4 whitespace-nowrap">
            <div class="flex items-center gap-1.5">
              <span class="text-xs tabular-nums font-semibold bg-zinc-100 dark:bg-white/[0.06] px-2 py-0.5 rounded-lg text-zinc-700 dark:text-zinc-200">
                {{ t.time || `${t.start_time} - ${t.end_time}` }}
              </span>
              <span class="text-[11px] text-zinc-500 dark:text-zinc-400 font-medium font-khmer px-1.5 py-0.5 bg-zinc-50 dark:bg-white/[0.04] rounded-md">
                {{ getPeriodLabel(t.start_time, idx) }}
              </span>
            </div>
          </td>
          <td class="py-3 px-4 font-bold text-slate-900 dark:text-[#F5F5F7] whitespace-nowrap">
            <div class="flex items-center gap-2">
              <span class="w-2.5 h-2.5 rounded-full flex-shrink-0" :class="getSubjectDotColor(t.subject)"></span>
              <span class="text-xs sm:text-sm font-bold text-slate-900 dark:text-[#F5F5F7]">{{ t.subject }}</span>
            </div>
          </td>
          <td class="py-3 px-4 font-bold whitespace-nowrap">
            <span class="px-2.5 py-0.5 rounded-lg bg-indigo-50 dark:bg-indigo-500/[0.15] text-indigo-700 dark:text-indigo-300 border border-indigo-100 dark:border-transparent text-xs font-bold">
              ថ្នាក់ {{ t.class || t.class_name }}
            </span>
          </td>
          <td class="py-3 px-4 text-slate-700 dark:text-[#F5F5F7] font-medium whitespace-nowrap">
            <div class="flex items-center gap-1.5">
              <span class="w-6 h-6 rounded-full bg-slate-100 dark:bg-white/[0.06] text-slate-600 dark:text-[#8E8E93] flex items-center justify-center text-[10px]">
                <i class="fa-solid fa-chalkboard-user"></i>
              </span>
              <span class="text-xs font-semibold text-slate-800 dark:text-[#F5F5F7]">{{ t.teacher }}</span>
            </div>
          </td>
          <td class="py-3 px-4 text-slate-500 dark:text-[#8E8E93] font-mono text-xs whitespace-nowrap">
            <span class="px-2 py-0.5 rounded-md bg-slate-100 dark:bg-[#2C2C2E] text-slate-600 dark:text-[#8E8E93]">
              {{ t.room_number || t.room || 'បន្ទប់ 7A' }}
            </span>
          </td>
          <td v-if="canManageTimetable" class="py-3 px-4 text-right whitespace-nowrap">
            <button @click="handleDelete(t)" class="px-2.5 py-1 bg-rose-50 dark:bg-rose-500/[0.15] text-rose-600 dark:text-rose-400 rounded-lg text-xs font-semibold hover:bg-rose-100 dark:hover:bg-rose-500/25 transition cursor-pointer">
              {{ $t('common.delete') }}
            </button>
          </td>
        </tr>
      </template>
    </DataTable>

    <!-- Modal: Add Timetable Entry Modal -->
    <div v-if="showCreateModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
      <div class="bg-white dark:bg-[#1C1C1E] rounded-2xl w-full max-w-lg shadow-2xl border border-slate-100 dark:border-white/[0.09] overflow-hidden animate-in fade-in zoom-in-95 duration-150">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-white/[0.08] flex items-center justify-between bg-slate-50/50 dark:bg-white/[0.03]">
          <h3 class="font-bold text-slate-800 dark:text-[#F5F5F7] text-base flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
            + បញ្ចូលកាលវិភាគបង្រៀនថ្មី
          </h3>
          <button @click="showCreateModal = false" class="text-slate-400 dark:text-zinc-500 hover:text-slate-600 dark:hover:text-white text-lg cursor-pointer">&times;</button>
        </div>

        <form @submit.prevent="submitCreateTimetable" class="p-6 space-y-4">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-[#F5F5F7] mb-1">ថ្នាក់រៀន *</label>
              <select v-model="createForm.class_name" required class="w-full px-3 py-2 bg-slate-50 dark:bg-[#2C2C2E] border border-slate-200 dark:border-white/[0.09] dark:text-[#F5F5F7] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                <option value="">-- ជ្រើសរើសថ្នាក់ --</option>
                <option v-for="c in classesList" :key="c" :value="c">ថ្នាក់ {{ c }}</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-[#F5F5F7] mb-1">ថ្ងៃបង្រៀន *</label>
              <select v-model="createForm.day_of_week" required class="w-full px-3 py-2 bg-slate-50 dark:bg-[#2C2C2E] border border-slate-200 dark:border-white/[0.09] dark:text-[#F5F5F7] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                <option value="ច័ន្ទ">ថ្ងៃច័ន្ទ</option>
                <option value="អង្គារ">ថ្ងៃអង្គារ</option>
                <option value="ពុធ">ថ្ងៃពុធ</option>
                <option value="ព្រហស្បតិ៍">ថ្ងៃព្រហស្បតិ៍</option>
                <option value="សុក្រ">ថ្ងៃសុក្រ</option>
                <option value="សៅរ៍">ថ្ងៃសៅរ៍</option>
              </select>
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-[#F5F5F7] mb-1">មុខវិជ្ជា *</label>
            <select v-model="createForm.course_subject_id" required class="w-full px-3 py-2 bg-slate-50 dark:bg-[#2C2C2E] border border-slate-200 dark:border-white/[0.09] dark:text-[#F5F5F7] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
              <option value="">-- ជ្រើសរើសមុខវិជ្ជា --</option>
              <option v-for="s in subjectsList" :key="s.id" :value="s.id">{{ s.name }} ({{ s.code }})</option>
            </select>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-[#F5F5F7] mb-1">គ្រូបង្រៀន *</label>
            <select v-model="createForm.teacher_id" required class="w-full px-3 py-2 bg-slate-50 dark:bg-[#2C2C2E] border border-slate-200 dark:border-white/[0.09] dark:text-[#F5F5F7] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
              <option value="">-- ជ្រើសរើសគ្រូបង្រៀន --</option>
              <option v-for="t in teachersList" :key="t.id" :value="t.id">{{ t.name }}</option>
            </select>
          </div>

          <!-- Quick Period Presets for Morning Shift 07:00 - 11:00 -->
          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-[#F5F5F7] mb-1.5">ជ្រើសរើសចន្លោះម៉ោងរហ័ស (វេនព្រឹក ០៧:០០ - ១១:០០):</label>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
              <button 
                type="button" 
                @click="applyPeriodPreset('07:00', '07:50')"
                class="px-2.5 py-1.5 rounded-xl border text-xs font-semibold text-left transition hover:border-blue-500 hover:bg-blue-50/50 cursor-pointer"
                :class="createForm.start_time === '07:00' ? 'bg-blue-50 dark:bg-[rgba(10,132,255,0.15)] border-blue-500 dark:border-[#0A84FF] text-blue-700 dark:text-[#0A84FF]' : 'bg-slate-50 dark:bg-[#2C2C2E] border-slate-200 dark:border-white/[0.09] text-slate-700 dark:text-[#8E8E93]'"
              >
                <strong class="block">ម៉ោងទី ១</strong>
                <span class="font-mono text-[11px] text-slate-500 dark:text-[#8E8E93]">07:00 - 07:50</span>
              </button>

              <button 
                type="button" 
                @click="applyPeriodPreset('07:55', '08:45')"
                class="px-2.5 py-1.5 rounded-xl border text-xs font-semibold text-left transition hover:border-blue-500 hover:bg-blue-50/50 cursor-pointer"
                :class="createForm.start_time === '07:55' ? 'bg-blue-50 dark:bg-[rgba(10,132,255,0.15)] border-blue-500 dark:border-[#0A84FF] text-blue-700 dark:text-[#0A84FF]' : 'bg-slate-50 dark:bg-[#2C2C2E] border-slate-200 dark:border-white/[0.09] text-slate-700 dark:text-[#8E8E93]'"
              >
                <strong class="block">ម៉ោងទី ២</strong>
                <span class="font-mono text-[11px] text-slate-500 dark:text-[#8E8E93]">07:55 - 08:45</span>
              </button>

              <button 
                type="button" 
                @click="applyPeriodPreset('09:15', '10:05')"
                class="px-2.5 py-1.5 rounded-xl border text-xs font-semibold text-left transition hover:border-blue-500 hover:bg-blue-50/50 cursor-pointer"
                :class="createForm.start_time === '09:15' ? 'bg-blue-50 dark:bg-[rgba(10,132,255,0.15)] border-blue-500 dark:border-[#0A84FF] text-blue-700 dark:text-[#0A84FF]' : 'bg-slate-50 dark:bg-[#2C2C2E] border-slate-200 dark:border-white/[0.09] text-slate-700 dark:text-[#8E8E93]'"
              >
                <strong class="block">ម៉ោងទី ៣</strong>
                <span class="font-mono text-[11px] text-slate-500 dark:text-[#8E8E93]">09:15 - 10:05</span>
              </button>

              <button 
                type="button" 
                @click="applyPeriodPreset('10:10', '11:00')"
                class="px-2.5 py-1.5 rounded-xl border text-xs font-semibold text-left transition hover:border-blue-500 hover:bg-blue-50/50 cursor-pointer"
                :class="createForm.start_time === '10:10' ? 'bg-blue-50 dark:bg-[rgba(10,132,255,0.15)] border-blue-500 dark:border-[#0A84FF] text-blue-700 dark:text-[#0A84FF]' : 'bg-slate-50 dark:bg-[#2C2C2E] border-slate-200 dark:border-white/[0.09] text-slate-700 dark:text-[#8E8E93]'"
              >
                <strong class="block">ម៉ោងទី ៤</strong>
                <span class="font-mono text-[11px] text-slate-500 dark:text-[#8E8E93]">10:10 - 11:00</span>
              </button>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-[#F5F5F7] mb-1">ម៉ោងចាប់ផ្តើម *</label>
              <input v-model="createForm.start_time" type="time" required class="w-full px-3 py-2 bg-slate-50 dark:bg-[#2C2C2E] border border-slate-200 dark:border-white/[0.09] dark:text-[#F5F5F7] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-[#F5F5F7] mb-1">ម៉ោងបញ្ចប់ *</label>
              <input v-model="createForm.end_time" type="time" required class="w-full px-3 py-2 bg-slate-50 dark:bg-[#2C2C2E] border border-slate-200 dark:border-white/[0.09] dark:text-[#F5F5F7] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-[#F5F5F7] mb-1">បន្ទប់សិក្សា</label>
            <input v-model="createForm.room_number" type="text" placeholder="ឧ. បន្ទប់ 101" class="w-full px-3 py-2 bg-slate-50 dark:bg-[#2C2C2E] border border-slate-200 dark:border-white/[0.09] dark:text-[#F5F5F7] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
          </div>

          <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-white/[0.08]">
            <button type="button" @click="showCreateModal = false" class="px-4 py-2 bg-slate-100 dark:bg-[#2C2C2E] text-slate-600 dark:text-[#8E8E93] rounded-xl text-xs font-semibold hover:bg-slate-200 dark:hover:bg-[#3A3A3C] dark:hover:text-[#F5F5F7] cursor-pointer">
              បោះបង់
            </button>
            <button type="submit" :disabled="isSubmitting" class="px-5 py-2 bg-blue-600 text-white rounded-xl text-xs font-bold hover:bg-blue-700 transition disabled:opacity-50 cursor-pointer">
              <span v-if="isSubmitting">កំពុងរក្សាទុក...</span>
              <span v-else>រក្សាទុកកាលវិភាគ</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useI18n } from 'vue-i18n';
import axios from 'axios';
import PageHeader from '../components/PageHeader.vue';
import TabNav from '../components/TabNav.vue';
import DataTable from '../components/DataTable.vue';
import { sortClassesNaturally } from '../utils/classSort';

const { t } = useI18n();

const currentUser = ref(window.__INITIAL_USER__ || {});

const isStudent = computed(() => {
  if (currentUser.value?.is_super_admin) return false;
  const r = (currentUser.value?.role || '').toLowerCase();
  const rKh = (currentUser.value?.role_khmer || '').toLowerCase();
  if (r.includes('admin') || r.includes('teacher') || r.includes('គ្រូ') || rKh.includes('គ្រូ') || rKh.includes('អ្នកគ្រប់គ្រង')) {
    return false;
  }
  return true;
});

const canManageTimetable = computed(() => !isStudent.value);

const studentClass = computed(() => currentUser.value?.student_grade || '7A');

const viewMode = ref('cards'); // 'cards' | 'grid' | 'list'
const selectedDay = ref('all');
const selectedClass = ref(isStudent.value ? studentClass.value : '');

const timetablesList = ref([]);
const classesList = ref([]);
const subjectsList = ref([]);
const teachersList = ref([]);

// Khmer Days mapping for today's classes count
const khmerDaysMap = ['អាទិត្យ', 'ច័ន្ទ', 'អង្គារ', 'ពុធ', 'ព្រហស្បតិ៍', 'សុក្រ', 'សៅរ៍'];
const dayOrder = ['ច័ន្ទ', 'អង្គារ', 'ពុធ', 'ព្រហស្បតិ៍', 'សុក្រ', 'សៅរ៍'];

const todayKhmerDay = computed(() => {
  const dayIndex = new Date().getDay();
  return khmerDaysMap[dayIndex] || 'ច័ន្ទ';
});

const currentDateLabel = computed(() => {
  try {
    return new Intl.DateTimeFormat('km-KH', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }).format(new Date());
  } catch (e) {
    return new Date().toLocaleDateString();
  }
});

// All timetable slots for student's class (entire week)
const studentClassTimetables = computed(() => {
  const targetClass = studentClass.value;
  return timetablesList.value.filter(t => {
    const cName = t.class_name || t.class;
    return cName === targetClass;
  });
});

// 1) Total weekly hours for student's class
const studentWeeklyHours = computed(() => studentClassTimetables.value.length);

// 2) Total subjects in student's class
const studentTotalSubjects = computed(() => {
  const set = new Set(studentClassTimetables.value.map(t => t.subject).filter(Boolean));
  return set.size;
});

// 4) Today's classes count for student
const studentTodayHours = computed(() => {
  return studentClassTimetables.value.filter(t => {
    const day = t.day_of_week || t.day;
    return day === todayKhmerDay.value;
  }).length;
});

const showCreateModal = ref(false);
const isSubmitting = ref(false);

const createForm = ref({
  class_name: '',
  course_subject_id: '',
  teacher_id: '',
  day_of_week: 'ច័ន្ទ',
  start_time: '07:00',
  end_time: '07:50',
  room_number: 'បន្ទប់ 101',
});

const applyPeriodPreset = (startTime, endTime) => {
  createForm.value.start_time = startTime;
  createForm.value.end_time = endTime;
};

const fetchTimetables = async () => {
  try {
    const res = await axios.get('/api/timetables');
    timetablesList.value = res.data.timetables || [];
    classesList.value = sortClassesNaturally(res.data.classes || []);
    subjectsList.value = res.data.subjects || [];
    teachersList.value = [...(res.data.teachers || [])].sort((a, b) => (a.name || '').localeCompare(b.name || '', 'km'));
    if (isStudent.value) {
      selectedClass.value = studentClass.value;
    }
  } catch (err) {
    console.error('Failed to fetch timetables:', err);
  }
};

onMounted(() => {
  fetchTimetables();
});

const filteredTimetables = computed(() => {
  return timetablesList.value.filter(t => {
    const day = t.day_of_week || t.day;
    const matchesDay = selectedDay.value === 'all' || day === selectedDay.value;
    const cName = t.class_name || t.class;
    const targetClass = isStudent.value ? studentClass.value : selectedClass.value;
    const matchesClass = !targetClass || cName === targetClass;
    return matchesDay && matchesClass;
  });
});

// Group filtered timetables by day (ordered Monday to Saturday)
const groupedByDay = computed(() => {
  const groups = {};
  filteredTimetables.value.forEach(t => {
    const day = t.day_of_week || t.day;
    if (!groups[day]) groups[day] = [];
    groups[day].push(t);
  });

  // Sort slots inside each day by start_time
  Object.keys(groups).forEach(day => {
    groups[day].sort((a, b) => (a.start_time || '').localeCompare(b.start_time || ''));
  });

  if (selectedDay.value !== 'all') {
    return groups[selectedDay.value] ? [{ day: selectedDay.value, slots: groups[selectedDay.value] }] : [];
  }

  return dayOrder
    .filter(day => groups[day] && groups[day].length > 0)
    .map(day => ({
      day,
      slots: groups[day]
    }));
});

// Helper for Weekly Matrix Grid
const getSlotForPeriod = (day, startPrefix) => {
  const targetClass = isStudent.value ? studentClass.value : selectedClass.value;
  return timetablesList.value.find(t => {
    const d = t.day_of_week || t.day;
    const c = t.class_name || t.class;
    const matchesClass = !targetClass || c === targetClass;
    const matchesDay = d === day;
    const matchesTime = t.start_time && t.start_time.startsWith(startPrefix.slice(0, 4));
    return matchesDay && matchesClass && matchesTime;
  });
};

// Styling helper based on subject: soft Apple Calendar tint + 3px left accent (no full borders, no text color)
const getSubjectCardStyle = (subject) => {
  const s = (subject || '').toLowerCase();
  if (s.includes('គណិត') || s.includes('រូប')) return 'bg-blue-500/10 border-l-blue-500';
  if (s.includes('ខ្មែរ') || s.includes('ប្រវត្តិ') || s.includes('ភូមិ')) return 'bg-amber-500/10 border-l-amber-500';
  if (s.includes('ជីវ') || s.includes('គីមី')) return 'bg-emerald-500/10 border-l-emerald-500';
  if (s.includes('អង់គ្លេស') || s.includes('english')) return 'bg-purple-500/10 border-l-purple-500';
  if (s.includes('កីឡា')) return 'bg-lime-500/10 border-l-lime-500';
  return 'bg-zinc-500/10 border-l-zinc-400';
};

const getSubjectDotColor = (subject) => {
  const s = (subject || '').toLowerCase();
  if (s.includes('គណិត') || s.includes('រូប')) return 'bg-blue-500';
  if (s.includes('ខ្មែរ') || s.includes('ប្រវត្តិ') || s.includes('ភូមិ')) return 'bg-amber-500';
  if (s.includes('ជីវ') || s.includes('គីមី')) return 'bg-emerald-500';
  if (s.includes('អង់គ្លេស') || s.includes('english')) return 'bg-purple-500';
  if (s.includes('កីឡា')) return 'bg-lime-500';
  return 'bg-zinc-400';
};

const getPeriodLabel = (startTime, idx) => {
  if (startTime) {
    if (startTime.startsWith('07:0') || startTime === '07:00') return 'ម៉ោងទី ១';
    if (startTime.startsWith('07:5') || startTime === '07:50' || startTime === '07:55') return 'ម៉ោងទី ២';
    if (startTime.startsWith('09:1') || startTime === '09:10' || startTime === '09:15') return 'ម៉ោងទី ៣';
    if (startTime.startsWith('10:0') || startTime.startsWith('10:1') || startTime === '10:00' || startTime === '10:10') return 'ម៉ោងទី ៤';
  }
  return `ម៉ោងទី ${idx + 1}`;
};

const openCreateModal = () => {
  createForm.value = {
    class_name: selectedClass.value || (classesList.value[0] || '7A'),
    course_subject_id: subjectsList.value[0]?.id || '',
    teacher_id: teachersList.value[0]?.id || '',
    day_of_week: selectedDay.value !== 'all' ? selectedDay.value : 'ច័ន្ទ',
    start_time: '07:00',
    end_time: '07:50',
    room_number: 'បន្ទប់ 101',
  };
  showCreateModal.value = true;
};

const submitCreateTimetable = async () => {
  isSubmitting.value = true;
  try {
    const res = await axios.post('/api/timetables', createForm.value);
    showCreateModal.value = false;
    alert(res.data.message || 'បានបញ្ចូលកាលវិភាគជោគជ័យ!');
    await fetchTimetables();
  } catch (err) {
    alert(err.response?.data?.message || 'មានបញ្ហាក្នុងការបញ្ចូលកាលវិភាគ!');
  } finally {
    isSubmitting.value = false;
  }
};

const handleDelete = async (item) => {
  if (!confirm(`តើអ្នកប្រាកដជាចង់លុបម៉ោងបង្រៀន ${item.subject} នៅថ្នាក់ ${item.class || item.class_name} នេះមែនទេ?`)) return;
  try {
    const res = await axios.delete(`/api/timetables/${item.id}`);
    alert(res.data.message || 'បានលុបម៉ោងបង្រៀនដោយជោគជ័យ!');
    await fetchTimetables();
  } catch (err) {
    alert(err.response?.data?.message || 'មិនអាចលុបបានទេ!');
  }
};

const handlePrint = () => window.print();

const handleExport = () => {
  const csv = [
    ['ថ្ងៃ', 'ម៉ោង', 'មុខវិជ្ជា', 'ថ្នាក់', 'គ្រូបង្រៀន', 'បន្ទប់'].join(','),
    ...timetablesList.value.map(t => [
      `"${t.day_of_week || t.day}"`,
      `"${t.time || t.start_time + ' - ' + t.end_time}"`,
      `"${t.subject}"`,
      `"${t.class || t.class_name}"`,
      `"${t.teacher}"`,
      `"${t.room_number || t.room || ''}"`
    ].join(','))
  ].join('\n');

  const blob = new Blob(["\uFEFF" + csv], { type: 'text/csv;charset=utf-8;' });
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = `Timetable_${new Date().toISOString().slice(0, 10)}.csv`;
  a.click();
};
</script>
