<template>
  <div class="space-y-4 sm:space-y-6 font-khmer max-w-full min-w-0 pb-24">
    <!-- Header with Action Bar: Primary + Secondary hierarchy -->
    <PageHeader 
      :title="t('parents.title')" 
      :breadcrumb="t('nav.messaging')" 
      :actionLabel="t('parents.registerParent')"
      :stackOnMobile="true"
      @action="openCreateModal"
    >
      <template #extraActions>
        <div class="flex items-center gap-2 shrink-0 flex-wrap">
          <!-- Secondary: Link / QR -->
          <button 
            @click="openQrModal" 
            type="button"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-zinc-100 hover:bg-zinc-200 text-zinc-900 dark:bg-white/[0.08] dark:hover:bg-white/[0.12] dark:text-zinc-100 border border-zinc-200/80 dark:border-white/[0.1] text-xs font-semibold rounded-full shadow-xs transition-all active:scale-95 cursor-pointer shrink-0 whitespace-nowrap"
          >
            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
            </svg>
            <span class="hidden sm:inline">Link / QR ចុះឈ្មោះអាណាព្យាបាល</span>
          </button>
        </div>
      </template>
    </PageHeader>

    <!-- Status Filter Tabs: Apple-style Pill Bar -->
    <div class="overflow-x-auto no-scrollbar pb-1">
      <div class="flex items-center gap-1.5 min-w-max">
        <button 
          @click="activeTab = 'all'" 
          :class="[
            'rounded-full px-3.5 py-1.5 text-sm font-medium transition-colors whitespace-nowrap',
            activeTab === 'all' 
              ? 'bg-zinc-900 text-white dark:bg-white dark:text-zinc-950 font-semibold shadow-sm' 
              : 'text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-zinc-100 hover:bg-zinc-100 dark:hover:bg-white/[0.05]'
          ]"
        >
          {{ t('common.all') }}
        </button>
        <button 
          @click="activeTab = 'pending'" 
          :class="[
            'rounded-full px-3.5 py-1.5 text-sm font-medium transition-colors whitespace-nowrap',
            activeTab === 'pending' 
              ? 'bg-zinc-900 text-white dark:bg-white dark:text-zinc-950 font-semibold shadow-sm' 
              : 'text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-zinc-100 hover:bg-zinc-100 dark:hover:bg-white/[0.05]'
          ]"
        >
          រង់ចាំអនុម័ត
          <span v-if="pendingCount > 0" class="ml-1.5 px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-300">
            {{ pendingCount }}
          </span>
        </button>
        <button 
          @click="activeTab = 'active'" 
          :class="[
            'rounded-full px-3.5 py-1.5 text-sm font-medium transition-colors whitespace-nowrap',
            activeTab === 'active' 
              ? 'bg-zinc-900 text-white dark:bg-white dark:text-zinc-950 font-semibold shadow-sm' 
              : 'text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-zinc-100 hover:bg-zinc-100 dark:hover:bg-white/[0.05]'
          ]"
        >
          {{ t('common.active') }}
        </button>
      </div>
    </div>

    <!-- 4 Statistics Summary Cards with Semantic Icons -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
      <StatCard :title="t('parents.registeredParents')" :value="parents.length" icon="shield" iconColor="text-blue-600 dark:text-blue-400" bgColor="bg-blue-50/80 dark:bg-blue-900/30" borderColor="border-blue-200/80 dark:border-blue-900/50" />
      <StatCard :title="t('common.active')" :value="activeCount" icon="check" iconColor="text-emerald-600 dark:text-emerald-400" bgColor="bg-emerald-50/80 dark:bg-emerald-900/30" borderColor="border-emerald-200/80 dark:border-emerald-900/50" />
      <StatCard title="រង់ចាំអនុម័ត" :value="pendingCount" icon="clock" iconColor="text-amber-600 dark:text-amber-400" bgColor="bg-amber-50/80 dark:bg-amber-900/30" borderColor="border-amber-200/80 dark:border-amber-900/50" />
      <StatCard :title="t('parents.linkedChildren')" :value="totalChildrenCount" icon="user-check" iconColor="text-indigo-600 dark:text-indigo-400" bgColor="bg-indigo-50/80 dark:bg-indigo-900/30" borderColor="border-indigo-200/80 dark:border-indigo-900/50" />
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
            class="w-full pl-10 pr-4 py-2.5 bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm border border-slate-200/90 dark:border-white/[0.08] rounded-2xl text-xs font-khmer text-slate-700 dark:text-slate-300 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:focus:ring-blue-400/20 transition-shadow hover:border-slate-300/90 dark:hover:border-white/[0.12]"
          />
        </div>
      </template>

      <template #right>
        <div class="flex items-center gap-2 flex-wrap sm:flex-nowrap">
          <!-- Relationship Filter: Apple-style segmented pills -->
          <div class="inline-flex items-center gap-1 bg-white/80 dark:bg-white/[0.06] border border-slate-200/90 dark:border-white/[0.08] rounded-xl p-0.5">
            <label class="flex items-center gap-1.5 cursor-pointer px-3 py-1.5 rounded-lg text-xs font-medium transition-colors" :class="relationFilter === 'all' ? 'bg-zinc-900 text-white dark:bg-zinc-800 dark:text-white shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'">
              <input type="radio" v-model="relationFilter" value="all" class="sr-only">
              <span>{{ t('common.all') }}</span>
            </label>
            <label class="flex items-center gap-1.5 cursor-pointer px-3 py-1.5 rounded-lg text-xs font-medium transition-colors" :class="relationFilter === 'father' ? 'bg-zinc-900 text-white dark:bg-zinc-800 dark:text-white shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'">
              <input type="radio" v-model="relationFilter" value="father" class="sr-only">
              <span>ឪពុក</span>
            </label>
            <label class="flex items-center gap-1.5 cursor-pointer px-3 py-1.5 rounded-lg text-xs font-medium transition-colors" :class="relationFilter === 'mother' ? 'bg-zinc-900 text-white dark:bg-zinc-800 dark:text-white shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'">
              <input type="radio" v-model="relationFilter" value="mother" class="sr-only">
              <span>ម្តាយ</span>
            </label>
            <label class="flex items-center gap-1.5 cursor-pointer px-3 py-1.5 rounded-lg text-xs font-medium transition-colors" :class="relationFilter === 'guardian' ? 'bg-zinc-900 text-white dark:bg-zinc-800 dark:text-white shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'">
              <input type="radio" v-model="relationFilter" value="guardian" class="sr-only">
              <span>អាណាព្យាបាល</span>
            </label>
          </div>
        </div>
      </template>
    </FilterBar>

    <!-- Data Table: Apple-style with hairline dividers, sticky header, horizontal scroll -->
    <DataTable :loading="isLoading" :empty="filteredParents.length === 0" :colSpan="7" loadingText="កំពុងទាញយកទិន្នន័យមាតាបិតា...">
      <template #header>
        <tr class="bg-slate-50/90 dark:bg-[#1C1C1E]/95 backdrop-blur-md sticky top-0 z-10 border-b border-slate-200/80 dark:border-white/[0.08]">
          <th class="py-3 px-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 whitespace-nowrap">{{ t('parents.father') }}</th>
          <th class="py-3 px-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 whitespace-nowrap">{{ t('parents.mother') }}</th>
          <th class="py-3 px-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 whitespace-nowrap">{{ t('parents.guardian') }}</th>
          <th class="py-3 px-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ t('students.student') }}</th>
          <th class="py-3 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 whitespace-nowrap w-[75px]">{{ t('students.class') }}</th>
          <th class="py-3 px-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 whitespace-nowrap max-w-[210px]">{{ t('parents.contactAddress') }}</th>
          <th class="py-3 px-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 text-right whitespace-nowrap w-[100px]">{{ t('common.actions') }}</th>
        </tr>
      </template>

      <template #body>
        <tr v-if="filteredParents.length === 0">
          <td colspan="7" class="py-10 text-center text-slate-400 dark:text-zinc-500 font-khmer">{{ t('common.noData') }}</td>
        </tr>
        <tr v-for="p in filteredParents" :key="p.id" class="hover:bg-slate-50/60 dark:hover:bg-white/[0.02] transition-colors border-b border-slate-200/60 dark:border-white/[0.06] last:border-b-0">
          <!-- 1. Father -->
          <td class="py-3 px-4 align-top">
            <div class="space-y-0.5">
              <div class="flex items-center gap-1.5 whitespace-nowrap">
                <!-- Status dot -->
                <span 
                  class="inline-block w-2 h-2 rounded-full shrink-0"
                  :class="p.status === 'pending' ? 'bg-amber-400 ring-4 ring-amber-100 dark:ring-amber-900/30 animate-pulse' : 'bg-emerald-500'"
                  :title="p.status === 'pending' ? 'រង់ចាំអនុម័ត' : 'សកម្ម'"
                ></span>
                <span v-if="getFatherName(p)" class="font-semibold text-slate-800 dark:text-slate-200 text-sm whitespace-nowrap">
                  {{ getFatherName(p) }}
                </span>
                <span v-else class="text-slate-300 dark:text-slate-600 text-sm font-normal">-</span>
              </div>
              <!-- Guardian ID -->
              <div class="text-[11px] font-mono text-slate-400 dark:text-slate-500 pl-3.5">
                {{ p.idCard }}
              </div>
            </div>
          </td>

          <!-- 2. Mother -->
          <td class="py-3 px-4 align-top whitespace-nowrap">
            <div class="h-7 flex items-center">
              <span v-if="getMotherName(p)" class="font-medium text-slate-700 dark:text-slate-300 text-sm whitespace-nowrap">
                {{ getMotherName(p) }}
              </span>
              <span v-else class="text-slate-300 dark:text-slate-600 text-sm font-normal">-</span>
            </div>
          </td>

          <!-- 3. Other Guardian -->
          <td class="py-3 px-4 align-top whitespace-nowrap">
            <div class="h-7 flex items-center">
              <span v-if="getOtherGuardianName(p)" class="font-medium text-slate-700 dark:text-slate-300 text-sm whitespace-nowrap">
                {{ getOtherGuardianName(p) }}
              </span>
              <span v-else class="text-slate-300 dark:text-slate-600 text-sm font-normal">-</span>
            </div>
          </td>

          <!-- 4. Students (Strict Khmer-Only) -->
          <td class="py-3 px-4 align-top">
            <div v-if="p.children_list && p.children_list.length > 0" class="space-y-1.5">
              <div 
                v-for="c in p.children_list" 
                :key="c.id" 
                class="h-7 flex items-center font-medium text-slate-800 dark:text-slate-200 text-xs whitespace-nowrap"
                :title="c.id_card ? `អត្តលេខសិស្ស: #${c.id_card}` : ''"
              >
                {{ getStudentKhmerName(c) }}
              </div>
            </div>
            <div v-else-if="getChildFallback(p)" class="h-7 flex items-center font-medium text-slate-800 dark:text-slate-200 text-xs whitespace-nowrap">
              {{ getChildFallback(p) }}
            </div>
            <div v-else class="h-7 flex items-center gap-1.5 whitespace-nowrap">
              <span class="text-xs text-slate-400 dark:text-slate-500 italic">មិនទាន់ភ្ជាប់សិស្ស</span>
              <button 
                @click="openEditModal(p)" 
                class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 hover:text-emerald-700 dark:hover:text-emerald-300 hover:underline transition"
              >
                + ភ្ជាប់
              </button>
            </div>
          </td>

          <!-- 5. Class (Matched 1-to-1 height h-7) -->
          <td class="py-3 px-3 align-top w-[75px]">
            <div v-if="p.children_list && p.children_list.length > 0" class="space-y-1.5">
              <div 
                v-for="c in p.children_list" 
                :key="c.id" 
                class="h-7 flex items-center"
              >
                <span 
                  v-if="c.grade" 
                  class="inline-block whitespace-nowrap bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 px-2.5 py-0.5 rounded-md text-xs font-medium border border-indigo-100/60 dark:border-indigo-900/50 leading-none"
                >
                  {{ c.grade }}
                </span>
                <span v-else class="text-xs text-slate-300 dark:text-slate-600">-</span>
              </div>
            </div>
            <div v-else-if="getChildFallback(p)" class="h-7 flex items-center">
              <span v-if="p.child_grade" class="inline-block whitespace-nowrap bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 px-2.5 py-0.5 rounded-md text-xs font-medium border border-indigo-100/60 dark:border-indigo-900/50 leading-none">
                {{ p.child_grade }}
              </span>
              <span v-else class="text-xs text-slate-300 dark:text-slate-600">-</span>
            </div>
            <div v-else class="h-7 flex items-center text-xs text-slate-300 dark:text-slate-600">
              -
            </div>
          </td>

          <!-- 6. Contact & Address (max-w-[210px]) -->
          <td class="py-3 px-4 align-top max-w-[210px]">
            <div class="space-y-0.5 max-w-[210px]">
              <!-- Phone + inline Telegram -->
              <div class="flex items-center gap-1.5 whitespace-nowrap">
                <a 
                  v-if="p.phone && p.phone !== '-'" 
                  :href="'tel:' + p.phone" 
                  class="font-mono text-xs font-medium text-slate-800 dark:text-slate-200 hover:text-emerald-600 dark:hover:text-emerald-400 transition"
                  title="ចុចដើម្បីហៅចេញ"
                >
                  {{ formatPhone(p.phone) }}
                </a>
                <span v-else class="text-xs text-slate-400 dark:text-slate-500 font-mono">-</span>

                <!-- Inline Telegram Indicator -->
                <span 
                  v-if="p.has_telegram" 
                  class="inline-flex items-center text-sky-500" 
                  title="បានភ្ជាប់ Telegram"
                >
                  <i class="fa-brands fa-telegram text-[13px]"></i>
                  <svg class="w-3 h-3 text-sky-500 -ml-0.5 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                  </svg>
                </span>
                <a 
                  v-else-if="p.telegram_link" 
                  :href="p.telegram_link" 
                  target="_blank" 
                  class="text-[10px] text-slate-400 dark:text-slate-500 hover:text-sky-600 dark:hover:text-sky-400 inline-flex items-center gap-1 transition whitespace-nowrap"
                  title="ផ្ញើតំណភ្ជាប់ Telegram"
                >
                  <i class="fa-brands fa-telegram text-[11px]"></i>
                  <span>ភ្ជាប់ Telegram</span>
                </a>
              </div>

              <!-- Truncated Address with full-address title tooltip -->
              <div 
                v-if="p.address && p.address !== '-'" 
                class="text-[11px] text-slate-500 dark:text-slate-400 truncate"
                :title="p.address"
              >
                <i class="fa-solid fa-location-dot text-[9px] text-slate-400 dark:text-slate-500 mr-1"></i>{{ p.address }}
              </div>
              
              <!-- Occupation (if present) -->
              <div 
                v-if="p.occupation && p.occupation !== '-'" 
                class="text-[11px] text-slate-400 dark:text-slate-500 truncate" 
                :title="p.occupation"
              >
                {{ p.occupation }}
              </div>
            </div>
          </td>

          <!-- 7. Actions (w-[100px]) -->
          <td class="py-3 px-4 align-top text-right w-[100px] whitespace-nowrap">
            <div class="inline-flex items-center gap-0.5 justify-end">
              <!-- Quick Review & Approve button if pending -->
              <button 
                v-if="p.status === 'pending'" 
                @click="openApproveModal(p)"
                type="button"
                class="w-7 h-7 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg flex items-center justify-center transition shadow-2xs mr-0.5"
                title="អនុម័តសំណើ"
              >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
              </button>

              <!-- Sleek icon buttons with tooltips -->
              <button 
                @click="openProfileModal(p)" 
                class="w-7 h-7 rounded-lg text-slate-400 dark:text-slate-500 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-white/[0.08] flex items-center justify-center transition"
                title="មើលប្រវត្តិរូប"
              >
                <i class="fa-regular fa-id-card text-xs"></i>
              </button>
              <button 
                @click="openEditModal(p)" 
                class="w-7 h-7 rounded-lg text-slate-400 dark:text-slate-500 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/30 flex items-center justify-center transition"
                title="កែប្រែ"
              >
                <i class="fa-regular fa-pen-to-square text-xs"></i>
              </button>
              <button 
                @click="confirmDeleteParent(p)" 
                class="w-7 h-7 rounded-lg text-slate-400 dark:text-slate-500 hover:text-rose-600 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-900/30 flex items-center justify-center transition" 
                title="លុប"
              >
                <i class="fa-regular fa-trash-can text-xs"></i>
              </button>
            </div>
          </td>
        </tr>
      </template>

      <!-- Mobile Cards View -->
      <template #mobile>
        <div class="space-y-2.5 p-2 sm:p-4">
          <div v-for="p in filteredParents" :key="p.id" class="bg-white dark:bg-[#1C1C1E] rounded-2xl border border-slate-200/60 dark:border-white/[0.08] p-3 sm:p-4 shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none">
            <div class="flex items-start gap-3">
              <!-- Avatar / Status -->
              <div class="relative shrink-0">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-blue-100 dark:bg-blue-900/40 flex items-center justify-center text-blue-700 dark:text-blue-300 font-bold text-sm sm:text-base">
                  {{ p.name ? getInitials(p.name) : '?' }}
                </div>
                <!-- Status dot -->
                <span 
                  class="absolute bottom-0 right-0 w-3 h-3 rounded-full border-2 border-white dark:border-[#1C1C1E]"
                  :class="p.status === 'pending' ? 'bg-amber-400 ring-2 ring-amber-100 animate-pulse' : 'bg-emerald-500'"
                  :title="p.status === 'pending' ? 'រង់ចាំអនុម័ត' : 'សកម្ម'"
                ></span>
              </div>
              
              <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 flex-wrap">
                  <h4 class="font-semibold text-slate-800 dark:text-slate-200 text-sm truncate">{{ p.name || 'មិនមានឈ្មោះ' }}</h4>
                  <span 
                    v-if="p.status === 'pending'" 
                    class="inline-block px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-amber-50 dark:bg-amber-900/30 text-amber-800 dark:text-amber-300 border border-amber-100/80 dark:border-amber-900/50"
                  >
                    រង់ចាំ
                  </span>
                  <span 
                    v-else 
                    class="inline-block px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-emerald-50 dark:bg-emerald-900/30 text-emerald-800 dark:text-emerald-300 border border-emerald-100/80 dark:border-emerald-900/50"
                  >
                    សកម្ម
                  </span>
                </div>
                
                <div class="mt-1.5 text-[11px] font-mono text-slate-400 dark:text-slate-500">{{ p.idCard }}</div>
                
                <!-- Father -->
                <div v-if="getFatherName(p)" class="mt-1.5 flex items-center gap-1.5 text-sm text-slate-700 dark:text-slate-300">
                  <svg class="w-3.5 h-3.5 text-slate-400 dark:text-zinc-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                  <span class="font-medium">{{ getFatherName(p) }}</span>
                </div>
                
                <!-- Mother -->
                <div v-if="getMotherName(p)" class="mt-1 flex items-center gap-1.5 text-sm text-slate-700 dark:text-slate-300">
                  <svg class="w-3.5 h-3.5 text-slate-400 dark:text-zinc-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                  <span class="font-medium">{{ getMotherName(p) }}</span>
                </div>
                
                <!-- Children -->
                <div v-if="p.children_list && p.children_list.length > 0" class="mt-1.5">
                  <div v-for="c in p.children_list" :key="c.id" class="flex items-center gap-1.5 text-xs text-slate-600 dark:text-slate-400">
                    <svg class="w-3 h-3 text-slate-400 dark:text-zinc-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span class="font-medium">{{ getStudentKhmerName(c) }}</span>
                    <span v-if="c.grade" class="bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 px-1.5 py-0.5 rounded text-[10px] font-medium border border-indigo-100/60 dark:border-indigo-900/50">{{ c.grade }}</span>
                  </div>
                </div>
                
                <!-- Phone -->
                <div v-if="p.phone && p.phone !== '-'" class="mt-1.5 flex items-center gap-1.5 text-xs text-slate-600 dark:text-slate-400">
                  <svg class="w-3.5 h-3.5 text-slate-400 dark:text-zinc-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                  <a :href="'tel:' + p.phone" class="font-mono hover:text-emerald-600 dark:hover:text-emerald-400 transition">{{ formatPhone(p.phone) }}</a>
                  <span v-if="p.has_telegram" class="inline-flex items-center text-sky-500" title="បានភ្ជាប់ Telegram">
                    <i class="fa-brands fa-telegram text-[11px]"></i>
                    <svg class="w-2.5 h-2.5 text-sky-500 -ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                  </span>
                </div>
              </div>
              
              <!-- Actions -->
              <div class="shrink-0 flex items-center gap-1">
                <button 
                  v-if="p.status === 'pending'" 
                  @click="openApproveModal(p)"
                  class="w-8 h-8 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white flex items-center justify-center transition shadow-2xs"
                  title="អនុម័តសំណើ"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                </button>
                <button @click="openProfileModal(p)" class="w-8 h-8 rounded-lg text-slate-400 dark:text-zinc-500 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-white/[0.08] flex items-center justify-center transition" title="មើលប្រវត្តិរូប"><i class="fa-regular fa-id-card text-xs"></i></button>
                <button @click="openEditModal(p)" class="w-8 h-8 rounded-lg text-slate-400 dark:text-zinc-500 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/30 flex items-center justify-center transition" title="កែប្រែ"><i class="fa-regular fa-pen-to-square text-xs"></i></button>
                <button @click="confirmDeleteParent(p)" class="w-8 h-8 rounded-lg text-slate-400 dark:text-zinc-500 hover:text-rose-600 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-900/30 flex items-center justify-center transition" title="លុប"><i class="fa-regular fa-trash-can text-xs"></i></button>
              </div>
            </div>
          </div>
        </div>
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
        <div class="bg-gradient-to-r from-emerald-600 to-teal-700 p-6 text-white flex items-center justify-between">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-white/10 flex items-center justify-center text-xl">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
              </svg>
            </div>
            <div>
              <h3 class="font-bold text-base">Link / QR Code ចុះឈ្មោះអាណាព្យាបាល</h3>
              <p class="text-xs text-emerald-100">សម្រាប់ចែករំលែកទៅកាន់មាតាបិតា ឬអាណាព្យាបាលសិស្ស</p>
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
          
          <!-- QR Code Display -->
          <div class="p-6 bg-slate-50 dark:bg-slate-800/50 border border-slate-200/80 dark:border-white/[0.08] rounded-2xl inline-block mx-auto shadow-inner text-center">
            <div class="text-xs font-bold text-slate-800 dark:text-slate-200 mb-2 uppercase tracking-wide">
              សាលារៀន ជំនាន់ថ្មី - ស្កេនដើម្បីចុះឈ្មោះ
            </div>
            <div class="w-48 h-48 mx-auto bg-white p-2 rounded-xl border border-slate-200 dark:border-white/[0.08] shadow-xs flex items-center justify-center">
              <img v-if="qrDataUrl" :src="qrDataUrl" alt="QR Code Parent Registration" class="w-full h-full object-contain" />
              <div v-else class="text-slate-400 dark:text-slate-500 text-xs">កំពុងបង្កើត QR Code...</div>
            </div>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-2">ប្រើទូរស័ព្ទដៃដើម្បីស្កេនបំពេញទម្រង់ចុះឈ្មោះ</p>
          </div>

          <!-- Shareable URL Input with Copy Button -->
          <div class="text-left space-y-1.5">
            <label class="text-xs font-semibold text-slate-700 dark:text-slate-300">តំណភ្ជាប់ទម្រង់ចុះឈ្មោះ:</label>
            <div class="flex items-center gap-2">
              <input 
                type="text" 
                readonly 
                :value="publicRegistrationUrl" 
                class="flex-1 px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-white/[0.08] rounded-xl text-xs font-mono text-emerald-700 dark:text-emerald-300 select-all focus:outline-none"
              />
              <button 
                @click="copyLink"
                type="button"
                :class="[
                  'px-4 py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5',
                  isCopied 
                    ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' 
                    : 'bg-emerald-700 hover:bg-emerald-800 text-white shadow-md shadow-emerald-700/20'
                ]"
              >
                <svg v-if="!isCopied" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10a2 2 0 00-2 2v3a2 2 0 002 2h8a2 2 0 002-2v-3a2 2 0 00-2-2z"/>
                </svg>
                <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
                <span>{{ isCopied ? 'បានចម្លង! (Copied)' : 'ចម្លង Link' }}</span>
              </button>
            </div>
            <p class="text-[11px] text-slate-400 dark:text-slate-500">អ្នកអាចផ្ញើតំណភ្ជាប់នេះតាមរយៈ Telegram, Messenger ឬបណ្តាញសង្គមផ្សេងៗ។</p>
          </div>

          <!-- Action Buttons -->
          <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-200/60 dark:border-white/[0.08]">
            <button 
              @click="printQrSheet" 
              type="button"
              class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800/50 dark:hover:bg-slate-700/50 text-slate-700 dark:text-slate-200 text-xs font-semibold rounded-xl transition flex items-center gap-2"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
              </svg>
              <span>បោះពុម្ព QR (Print QR)</span>
            </button>
            <button 
              @click="showQrModal = false" 
              type="button"
              class="px-5 py-2.5 bg-slate-800 hover:bg-slate-900 dark:bg-slate-100 dark:hover:bg-slate-200 text-white dark:text-slate-900 text-xs font-semibold rounded-xl transition"
            >
              បិទផ្ទាំង
            </button>
          </div>

        </div>

      </div>
    </div>

    <!-- Modal 2: Admin Quick Create Parent Modal -->
    <div 
      v-if="showCreateModal" 
      class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs font-khmer transition-opacity"
      @click.self="showCreateModal = false"
    >
      <div class="bg-white dark:bg-[#1C1C1E] w-full max-w-xl rounded-3xl shadow-2xl border border-slate-200/60 dark:border-white/[0.08] overflow-hidden transform transition-all">
        <div class="bg-gradient-to-r from-emerald-600 to-teal-700 p-5 text-white flex items-center justify-between">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-white/10 flex items-center justify-center text-xl">
              <i class="fa-solid fa-user-plus"></i>
            </div>
            <div>
              <h3 class="font-bold text-base">បន្ថែមអាណាព្យាបាលថ្មី</h3>
              <p class="text-xs text-emerald-100">បញ្ចូលព័ត៌មានមាតាបិតាផ្ទាល់ និងភ្ជាប់ជាមួយសិស្ស</p>
            </div>
          </div>
          <button @click="showCreateModal = false" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white dark:hover:bg-white/[0.08]/20 flex items-center justify-center text-white transition">✕</button>
        </div>

        <form @submit.prevent="submitCreateParent" class="p-6 space-y-4 text-xs text-slate-700 dark:text-slate-300">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block font-semibold mb-1">ឈ្មោះពេញជាភាសាខ្មែរ <span class="text-red-500">*</span></label>
              <input type="text" v-model="createForm.name_khmer" required placeholder="ឧ. សុខ វិបុល" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
            </div>
            <div>
              <label class="block font-semibold mb-1">ឈ្មោះជាអក្សរឡាតាំង</label>
              <input type="text" v-model="createForm.name_latin" placeholder="e.g. SOK VIBOL" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-white/[0.08] rounded-xl uppercase focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
            </div>
            <div>
              <label class="block font-semibold mb-1">ភេទ <span class="text-red-500">*</span></label>
              <select v-model="createForm.gender" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                <option value="male">ប្រុស</option>
                <option value="female">ស្រី</option>
              </select>
            </div>
            <div>
              <label class="block font-semibold mb-1">ទំនាក់ទំនងត្រូវជា <span class="text-red-500">*</span></label>
              <select v-model="createForm.relationship" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-emerald-500/20 font-medium">
                <option value="ឪពុក">ឪពុក</option>
                <option value="ម្តាយ">ម្តាយ</option>
                <option value="អាណាព្យាបាល">អាណាព្យាបាល</option>
                <option value="បងប្អូនបង្កើត">បងប្អូនបង្កើត</option>
              </select>
            </div>
            <div>
              <label class="block font-semibold mb-1">លេខទូរស័ព្ទ <span class="text-red-500">*</span></label>
              <input type="tel" v-model="createForm.phone" required placeholder="012 345 678" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
            </div>
            <div>
              <label class="block font-semibold mb-1">អ៊ីមែល</label>
              <input type="email" v-model="createForm.email" placeholder="parent@example.com" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
            </div>
            <div>
              <label class="block font-semibold mb-1">មុខរបរ</label>
              <input type="text" v-model="createForm.occupation" placeholder="ឧ. អាជីវករ, មន្ត្រីរាជការ..." class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
            </div>
            <div>
              <label class="block font-semibold mb-1">ឈ្មោះសិស្ស (កូន) <span class="text-red-500">*</span></label>
              <input type="text" v-model="createForm.child_name" required placeholder="ឧ. សុខ សុភក្ត្រ" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-emerald-500/20 font-bold text-slate-800 dark:text-slate-200">
            </div>
            <div class="sm:col-span-2">
              <label class="block font-semibold mb-1">ថ្នាក់រៀនរបស់សិស្ស (ឧ. 7A, 8B)</label>
              <input type="text" v-model="createForm.child_grade" placeholder="ឧ. 7A, 8B" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
            </div>
            <div class="sm:col-span-2">
              <label class="block font-semibold mb-1">អាសយដ្ឋានបច្ចុប្បន្ន</label>
              <textarea v-model="createForm.address" rows="2" placeholder="ភូមិ/ឃុំ/ស្រុក/ខេត្ត..." class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-emerald-500/20"></textarea>
            </div>
          </div>

          <div class="p-5 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-200/60 dark:border-white/[0.08] -mx-6 -mb-6 mt-4 flex items-center justify-end gap-3">
            <button @click="showCreateModal = false" type="button" class="px-5 py-2.5 bg-white dark:bg-slate-800 border border-slate-300 dark:border-white/[0.12] hover:bg-slate-100 dark:hover:bg-slate-700/50 text-slate-700 dark:text-slate-200 rounded-xl font-semibold transition">បោះបង់</button>
            <button :disabled="isSubmittingCreate" type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold shadow-md shadow-emerald-600/30 transition flex items-center gap-2 disabled:opacity-50">
              <i v-if="!isSubmittingCreate" class="fa-solid fa-check"></i>
              <span>{{ isSubmittingCreate ? 'កំពុងបន្ថែម...' : 'បន្ថែមអាណាព្យាបាល' }}</span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal 3: Admin Review & Approve Parent Modal -->
    <div 
      v-if="showApproveModal && selectedParent" 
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
              <h3 class="font-bold text-base">ត្រួតពិនិត្យ និងអនុម័តអាណាព្យាបាល</h3>
              <p class="text-xs text-emerald-100">ពិនិត្យព័ត៌មាន បញ្ជាក់ការភ្ជាប់កូន និងផ្ដល់អត្តលេខផ្លូវការ</p>
            </div>
          </div>
          <button @click="showApproveModal = false" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white dark:hover:bg-white/[0.08]/20 flex items-center justify-center text-white transition">✕</button>
        </div>

        <!-- Approve Body -->
        <div class="p-6 space-y-5 text-xs text-slate-700 dark:text-slate-300">
          
          <!-- Parent Profile Summary -->
          <div class="p-4 bg-slate-50 dark:bg-slate-800/50 border border-slate-200/80 dark:border-white/[0.08] rounded-2xl flex items-center gap-4">
            <div class="w-14 h-14 rounded-xl bg-white dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] flex items-center justify-center text-slate-400 dark:text-zinc-500 overflow-hidden shadow-xs flex-shrink-0">
              <img v-if="selectedParent.photo" :src="selectedParent.photo" class="w-full h-full object-cover">
              <i v-else class="fa-solid fa-user-tie text-2xl text-slate-400 dark:text-zinc-500"></i>
            </div>
            <div class="flex-1">
              <div class="flex items-center gap-2">
                <h4 class="font-bold text-sm text-slate-900 dark:text-white">{{ selectedParent.name }}</h4>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-100 dark:bg-emerald-900/30 text-emerald-800 dark:text-emerald-300">
                  {{ selectedParent.relationship || 'អាណាព្យាបាល' }}
                </span>
              </div>
              <p v-if="selectedParent.name_latin" class="text-[11px] text-slate-500 dark:text-slate-400 font-mono">{{ selectedParent.name_latin }}</p>
              <div class="flex items-center gap-3 text-slate-500 dark:text-slate-400 mt-1">
                <span><i class="fa-solid fa-phone text-[10px] mr-1"></i> {{ selectedParent.phone }}</span>
                <span><i class="fa-solid fa-briefcase text-[10px] mr-1"></i> {{ selectedParent.occupation }}</span>
              </div>
            </div>
          </div>

          <!-- Child Info Note -->
          <div class="p-3.5 bg-blue-50/80 dark:bg-blue-900/30 border border-blue-200/80 dark:border-blue-900/50 rounded-xl text-blue-800 dark:text-blue-200">
            <div class="font-bold flex items-center gap-1.5 mb-1">
              <i class="fa-solid fa-child text-blue-600"></i>
              <span>ព័ត៌មានសិស្សស្នើសុំភ្ជាប់៖</span>
            </div>
            <p class="text-slate-600 dark:text-slate-400">
              ឈ្មោះសិស្ស: <strong class="text-blue-900 dark:text-blue-100">{{ selectedParent.child_name || 'មិនបានបញ្ជាក់' }}</strong> 
              <span v-if="selectedParent.child_grade"> (ថ្នាក់: <strong>{{ selectedParent.child_grade }}</strong>)</span>
            </p>
          </div>

          <!-- Official Assignment Form -->
          <div class="space-y-3 pt-2">
            <div>
              <label class="block font-semibold mb-1 text-slate-800 dark:text-white">
                អត្តលេខអាណាព្យាបាលផ្លូវការ <span class="text-red-500">*</span>
              </label>
              <input 
                type="text" 
                v-model="approveForm.parent_id_card" 
                placeholder="ឧ. PAR-2026-001" 
                class="w-full px-3.5 py-2.5 bg-emerald-50/50 dark:bg-emerald-900/30 border border-emerald-300 dark:border-emerald-900/50 rounded-xl font-mono font-bold text-emerald-800 dark:text-emerald-200 focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
              >
              <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-1">ប្រព័ន្ធបានបង្កើតអត្តលេខស្វ័យប្រវត្តិតាមលំដាប់លំដោយ។ អ្នកអាចកែប្រែបាន។</p>
            </div>

            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block font-semibold mb-1">ទំនាក់ទំនងផ្លូវការ</label>
                <select v-model="approveForm.relationship" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                  <option value="ឪពុក">ឪពុក</option>
                  <option value="ម្តាយ">ម្តាយ</option>
                  <option value="អាណាព្យាបាល">អាណាព្យាបាល</option>
                  <option value="បងប្អូនបង្កើត">បងប្អូនបង្កើត</option>
                </select>
              </div>
              <div>
                <label class="block font-semibold mb-1">បញ្ជាក់ថ្នាក់រៀនរបស់កូន</label>
                <input type="text" v-model="approveForm.child_grade" placeholder="ឧ. 7A" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
              </div>
            </div>
          </div>

          <!-- Approve Buttons -->
          <div class="p-5 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-200/60 dark:border-white/[0.08] -mx-6 -mb-6 mt-4 flex items-center justify-end gap-3">
            <button @click="showApproveModal = false" type="button" class="px-5 py-2.5 bg-white dark:bg-slate-800 border border-slate-300 dark:border-white/[0.12] hover:bg-slate-100 dark:hover:bg-slate-700/50 text-slate-700 dark:text-slate-200 rounded-xl font-semibold transition">បោះបង់</button>
            <button 
              :disabled="isSubmittingApproval" 
              @click="submitApproveParent" 
              type="button" 
              class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold shadow-md shadow-emerald-600/30 transition flex items-center gap-2 disabled:opacity-50"
            >
              <svg v-if="!isSubmittingApproval" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
              </svg>
              <span>{{ isSubmittingApproval ? 'កំពុងអនុម័ត...' : 'បញ្ជាក់ការអនុម័ត' }}</span>
            </button>
          </div>

        </div>
      </div>
    </div>

    <!-- Modal 4: Parent Profile Modal -->
    <div 
      v-if="showProfileModal && selectedParent" 
      class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs font-khmer transition-opacity"
      @click.self="showProfileModal = false"
    >
      <div class="bg-white dark:bg-[#1C1C1E] w-full max-w-xl rounded-3xl shadow-2xl border border-slate-200/60 dark:border-white/[0.08] overflow-hidden transform transition-all">
        <div class="bg-gradient-to-r from-emerald-700 to-teal-800 p-6 text-white flex items-center justify-between">
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-white/10 flex items-center justify-center text-2xl">
              <i class="fa-solid fa-user-shield"></i>
            </div>
            <div>
              <h3 class="font-bold text-base">ប្រវត្តិរូបអាណាព្យាបាល</h3>
              <p class="text-xs text-emerald-100">ព័ត៌មានលម្អិត និងកូនៗដែលបានភ្ជាប់</p>
            </div>
          </div>
          <button @click="showProfileModal = false" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white dark:hover:bg-white/[0.08]/20 flex items-center justify-center text-white transition">✕</button>
        </div>

        <div class="p-6 space-y-5 text-xs text-slate-700 dark:text-slate-300">
          <div class="flex items-center gap-4 p-4 bg-slate-50 dark:bg-slate-800/50 border border-slate-200/80 dark:border-white/[0.08] rounded-2xl">
            <div class="w-16 h-16 rounded-2xl bg-white dark:bg-[#1C1C1E] border border-slate-200 dark:border-white/[0.08] flex items-center justify-center text-slate-400 dark:text-zinc-500 overflow-hidden shadow-xs flex-shrink-0">
              <img v-if="selectedParent.photo" :src="selectedParent.photo" class="w-full h-full object-cover">
              <i v-else class="fa-solid fa-user-tie text-3xl text-emerald-600"></i>
            </div>
            <div class="flex-1">
              <div class="flex items-center gap-2">
                <h4 class="font-bold text-base text-slate-900 dark:text-white">{{ selectedParent.name }}</h4>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 dark:bg-emerald-900/30 text-emerald-800 dark:text-emerald-300">
                  {{ selectedParent.relationship || 'អាណាព្យាបាល' }}
                </span>
              </div>
              <p v-if="selectedParent.name_latin" class="text-xs text-slate-500 dark:text-slate-400 font-mono uppercase">{{ selectedParent.name_latin }}</p>
              <div class="mt-1 font-mono text-xs font-bold text-emerald-600 dark:text-emerald-400">{{ selectedParent.idCard }}</div>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-3 bg-slate-50/50 dark:bg-slate-800/50 p-4 rounded-2xl border border-slate-200/60 dark:border-white/[0.08]">
            <div>
              <span class="text-slate-400 dark:text-slate-500 block text-[11px]">ភេទ:</span>
              <span class="font-semibold text-slate-800 dark:text-slate-200">{{ selectedParent.gender === 'male' || selectedParent.gender === 'ប្រុស' ? 'ប្រុស' : 'ស្រី' }}</span>
            </div>
            <div>
              <span class="text-slate-400 dark:text-slate-500 block text-[11px]">លេខទូរស័ព្ទ:</span>
              <span class="font-semibold text-slate-800 dark:text-slate-200 font-mono">{{ selectedParent.phone || '-' }}</span>
            </div>
            <div>
              <span class="text-slate-400 dark:text-slate-500 block text-[11px]">ឪពុក៖</span>
              <span class="font-semibold text-blue-800 dark:text-blue-300">{{ selectedParent.father_name || '-' }}</span>
            </div>
            <div>
              <span class="text-slate-400 dark:text-slate-500 block text-[11px]">ម្តាយ៖</span>
              <span class="font-semibold text-pink-800 dark:text-pink-300">{{ selectedParent.mother_name || '-' }}</span>
            </div>
            <div>
              <span class="text-slate-400 dark:text-slate-500 block text-[11px]">ស្ថានភាព Telegram:</span>
              <span v-if="selectedParent.has_telegram" class="inline-flex items-center gap-1 text-sky-700 dark:text-sky-300 font-bold text-xs">
                <i class="fa-brands fa-telegram text-sky-500"></i> បានភ្ជាប់ Telegram ✓
              </span>
              <a v-else-if="selectedParent.telegram_link" :href="selectedParent.telegram_link" target="_blank" class="inline-flex items-center gap-1 text-slate-600 dark:text-slate-400 hover:text-sky-600 dark:hover:text-sky-400 text-xs">
                <i class="fa-brands fa-telegram text-slate-400 dark:text-slate-500"></i> មិនទាន់ភ្ជាប់ (ផ្ញើតំណភ្ជាប់)
              </a>
              <span v-else class="text-slate-400 dark:text-slate-500 text-xs">-</span>
            </div>
            <div>
              <span class="text-slate-400 dark:text-slate-500 block text-[11px]">មុខរបរ:</span>
              <span class="font-semibold text-slate-800 dark:text-slate-200">{{ selectedParent.occupation || '-' }}</span>
            </div>
            <div class="col-span-2">
              <span class="text-slate-400 dark:text-slate-500 block text-[11px] mb-1">កូន/សិស្សក្នុងបន្ទុក:</span>
              <div v-if="selectedParent.children_list && selectedParent.children_list.length > 0" class="space-y-1.5">
                <div v-for="c in selectedParent.children_list" :key="c.id" class="flex items-center justify-between p-2.5 bg-white dark:bg-[#1C1C1E] rounded-xl border border-slate-200/60 dark:border-white/[0.08] text-xs">
                  <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 flex items-center justify-center font-bold text-xs">🎓</span>
                    <div>
                      <div class="font-bold text-slate-800 dark:text-slate-200">{{ c.name }}</div>
                      <div v-if="c.name_latin" class="text-[10px] text-slate-400 dark:text-slate-500">{{ c.name_latin }}</div>
                    </div>
                  </div>
                  <div class="flex items-center gap-2">
                    <span v-if="c.grade" class="px-2 py-0.5 rounded-md bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 font-bold text-[10px] border border-blue-100/60 dark:border-blue-900/50">ថ្នាក់ {{ c.grade }}</span>
                    <span v-if="c.id_card" class="font-mono text-[10px] text-slate-500 dark:text-slate-400">ID: {{ c.id_card }}</span>
                    <span v-if="c.has_telegram" class="text-sky-600 dark:text-sky-400 text-xs" title="Telegram Active"><i class="fa-brands fa-telegram"></i></span>
                  </div>
                </div>
              </div>
              <div v-else class="font-semibold text-slate-700 dark:text-slate-300 text-xs">
                {{ selectedParent.children || '-' }}
              </div>
            </div>
            <div class="col-span-2">
              <span class="text-slate-400 dark:text-slate-500 block text-[11px]">អាសយដ្ឋានបច្ចុប្បន្ន:</span>
              <span class="font-semibold text-slate-800 dark:text-slate-200">{{ selectedParent.address || '-' }}</span>
            </div>
          </div>

          <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-200/60 dark:border-white/[0.08]">
            <button 
              @click="showProfileModal = false; openEditModal(selectedParent)" 
              type="button" 
              class="px-4 py-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800/50 dark:hover:bg-slate-700/50 text-slate-700 dark:text-slate-200 rounded-xl font-semibold transition"
            >
              កែប្រែ
            </button>
            <button 
              @click="showProfileModal = false" 
              type="button" 
              class="px-5 py-2 bg-slate-800 hover:bg-slate-900 dark:bg-slate-100 dark:hover:bg-slate-200 text-white dark:text-slate-900 rounded-xl font-semibold transition"
            >
              បិទ
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal 5: Edit Parent Modal -->
    <div 
      v-if="showEditModal && selectedParent" 
      class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs font-khmer transition-opacity"
      @click.self="showEditModal = false"
    >
      <div class="bg-white dark:bg-[#1C1C1E] w-full max-w-xl rounded-3xl shadow-2xl border border-slate-200/60 dark:border-white/[0.08] overflow-hidden transform transition-all">
        <div class="bg-gradient-to-r from-emerald-600 to-teal-700 p-5 text-white flex items-center justify-between">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-white/10 flex items-center justify-center text-xl">
              <i class="fa-solid fa-user-pen"></i>
            </div>
            <div>
              <h3 class="font-bold text-base">កែប្រែព័ត៌មានអាណាព្យាបាល</h3>
              <p class="text-xs text-emerald-100">{{ selectedParent.name }} ({{ selectedParent.idCard }})</p>
            </div>
          </div>
          <button @click="showEditModal = false" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white dark:hover:bg-white/[0.08]/20 flex items-center justify-center text-white transition">✕</button>
        </div>

        <form @submit.prevent="submitEditParent" class="p-6 space-y-4 text-xs text-slate-700 dark:text-slate-300">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block font-semibold mb-1">ឈ្មោះពេញជាភាសាខ្មែរ <span class="text-red-500">*</span></label>
              <input type="text" v-model="editForm.name_khmer" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
            </div>
            <div>
              <label class="block font-semibold mb-1">ឈ្មោះជាអក្សរឡាតាំង</label>
              <input type="text" v-model="editForm.name_latin" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-white/[0.08] rounded-xl uppercase focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
            </div>
            <div>
              <label class="block font-semibold mb-1">ភេទ <span class="text-red-500">*</span></label>
              <select v-model="editForm.gender" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                <option value="male">ប្រុស</option>
                <option value="female">ស្រី</option>
              </select>
            </div>
            <div>
              <label class="block font-semibold mb-1">ទំនាក់ទំនងត្រូវជា <span class="text-red-500">*</span></label>
              <select v-model="editForm.relationship" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                <option value="ឪពុក">ឪពុក</option>
                <option value="ម្តាយ">ម្តាយ</option>
                <option value="អាណាព្យាបាល">អាណាព្យាបាល</option>
                <option value="បងប្អូនបង្កើត">បងប្អូនបង្កើត</option>
              </select>
            </div>
            <div>
              <label class="block font-semibold mb-1">លេខទូរស័ព្ទ <span class="text-red-500">*</span></label>
              <input type="tel" v-model="editForm.phone" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
            </div>
            <div>
              <label class="block font-semibold mb-1">អ៊ីមែល</label>
              <input type="email" v-model="editForm.email" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
            </div>
            <div>
              <label class="block font-semibold mb-1">មុខរបរ</label>
              <input type="text" v-model="editForm.occupation" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
            </div>
            <div>
              <label class="block font-semibold mb-1">ស្ថានភាព</label>
              <select v-model="editForm.status" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                <option value="active">សកម្ម</option>
                <option value="pending">រង់ចាំអនុម័ត</option>
                <option value="inactive">អសកម្ម</option>
              </select>
            </div>
            <div>
              <label class="block font-semibold mb-1">ឈ្មោះកូន/សិស្ស</label>
              <input type="text" v-model="editForm.child_name" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-emerald-500/20 font-bold text-slate-800 dark:text-slate-200">
            </div>
            <div>
              <label class="block font-semibold mb-1">ថ្នាក់រៀនរបស់កូន</label>
              <input type="text" v-model="editForm.child_grade" placeholder="ឧ. 7A" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
            </div>
            <div class="sm:col-span-2">
              <label class="block font-semibold mb-1">អាសយដ្ឋានបច្ចុប្បន្ន</label>
              <input type="text" v-model="editForm.address" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-white/[0.08] rounded-xl focus:bg-white dark:focus:bg-[#1C1C1E] focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
            </div>
          </div>

          <div class="p-5 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-200/60 dark:border-white/[0.08] -mx-6 -mb-6 mt-4 flex items-center justify-end gap-3">
            <button @click="showEditModal = false" type="button" class="px-5 py-2.5 bg-white dark:bg-slate-800 border border-slate-300 dark:border-white/[0.12] hover:bg-slate-100 dark:hover:bg-slate-700/50 text-slate-700 dark:text-slate-200 rounded-xl font-semibold transition">បោះបង់</button>
            <button :disabled="isSubmittingEdit" type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold shadow-md shadow-emerald-600/30 transition flex items-center gap-2 disabled:opacity-50">
              <i v-if="!isSubmittingEdit" class="fa-solid fa-check"></i>
              <span>{{ isSubmittingEdit ? 'កំពុងរក្សាទុក...' : 'រក្សាទុកការកែប្រែ' }}</span>
            </button>
          </div>
        </form>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, computed, onMounted, onActivated } from 'vue';
import { useI18n } from 'vue-i18n';
import { useRouter } from 'vue-router';
import axios from 'axios';
import QRCode from 'qrcode';
import PageHeader from '../components/PageHeader.vue';
import TabNav from '../components/TabNav.vue';
import StatCard from '../components/StatCard.vue';
import FilterBar from '../components/FilterBar.vue';
import DataTable from '../components/DataTable.vue';

const { t } = useI18n();
const router = useRouter();

const activeTab = ref('all');
const searchQuery = ref('');
const relationFilter = ref('all');

const parents = ref([]);
const pendingCount = ref(0);
const activeCount = ref(0);
const isLoading = ref(true);

// Hydrate from localStorage cache
try {
  const cached = localStorage.getItem('pdt_cached_parents');
  if (cached) {
    const d = JSON.parse(cached);
    if (d.parents && d.parents.length) {
      parents.value = d.parents;
      isLoading.value = false;
    }
    if (d.counts) {
      pendingCount.value = d.counts.pending || 0;
      activeCount.value = d.counts.active || 0;
    }
  }
} catch (e) {}

// Formatting & Display Helpers
const formatPhone = (phone) => {
  if (!phone || phone === '-') return '-';
  const clean = String(phone).replace(/[^\d+]/g, '');
  if (clean.length === 9) {
    return `${clean.slice(0, 3)} ${clean.slice(3, 6)} ${clean.slice(6)}`;
  } else if (clean.length === 10) {
    return `${clean.slice(0, 3)} ${clean.slice(3, 6)} ${clean.slice(6)}`;
  }
  return phone;
};

const getRoleBadgeClass = (rel) => {
  if (!rel) return 'bg-slate-100 dark:bg-white/[0.08] text-slate-600 dark:text-zinc-400 border-slate-200/60';
  if (rel.includes('ឪពុក/ម្តាយ') || rel.includes('មាតាបិតា')) {
    return 'bg-indigo-50 text-indigo-600 border-indigo-100/80';
  }
  if (rel.includes('ឪពុក')) {
    return 'bg-blue-50 text-blue-600 border-blue-100/80';
  }
  if (rel.includes('ម្តាយ')) {
    return 'bg-pink-50 text-pink-600 border-pink-100/80';
  }
  return 'bg-slate-100 dark:bg-white/[0.08] text-slate-600 dark:text-zinc-400 border-slate-200/60';
};

const getFatherName = (p) => {
  if (p.father_name && p.father_name !== '-') return p.father_name;
  if (p.relationship === 'ឪពុក' && p.name && p.name !== '-') return p.name;
  return null;
};

const getMotherName = (p) => {
  if (p.mother_name && p.mother_name !== '-') return p.mother_name;
  if (p.relationship === 'ម្តាយ' && p.name && p.name !== '-') return p.name;
  return null;
};

const getOtherGuardianName = (p) => {
  const fName = getFatherName(p);
  const mName = getMotherName(p);
  if (p.relationship !== 'ឪពុក' && p.relationship !== 'ម្តាយ') {
    if (p.name && p.name !== fName && p.name !== mName && p.name !== '-') {
      return p.name;
    }
  }
  return null;
};

const getStudentKhmerName = (c) => {
  if (!c) return 'មិនមានឈ្មោះខ្មែរ';
  const name = (c.name_khmer || c.khmer_name || c.name_km || '').trim();
  if (/[\u1780-\u17FF]/.test(name)) {
    return name;
  }
  if (c.name && /[\u1780-\u17FF]/.test(c.name)) {
    return c.name.trim();
  }
  return 'មិនមានឈ្មោះខ្មែរ';
};

const getChildFallback = (p) => {
  if (p.child_name && /[\u1780-\u17FF]/.test(p.child_name)) {
    return p.child_name.trim();
  }
  return null;
};

const getInitials = (name) => {
  if (!name) return '?';
  const words = name.trim().split(/\s+/);
  if (words.length === 1) return words[0].slice(0, 2).toUpperCase();
  return (words[0][0] + words[words.length - 1][0]).toUpperCase();
};

// QR Code Modal State
const showQrModal = ref(false);
const qrDataUrl = ref('');
const isCopied = ref(false);
const publicRegistrationUrl = ref('');

// Create Parent Modal State
const showCreateModal = ref(false);
const isSubmittingCreate = ref(false);
const createForm = ref({
  name_khmer: '',
  name_latin: '',
  gender: 'male',
  relationship: 'ឪពុក',
  phone: '',
  email: '',
  occupation: '',
  address: '',
  child_name: '',
  child_grade: '',
});

// Approve Modal State
const showApproveModal = ref(false);
const selectedParent = ref(null);
const approveForm = ref({
  parent_id_card: '',
  relationship: '',
  child_grade: '',
});
const isSubmittingApproval = ref(false);

const fetchParents = async () => {
  if (parents.value.length === 0) {
    isLoading.value = true;
  }
  try {
    const res = await axios.get('/api/parents', { params: { _t: Date.now() } });
    if (res.data) {
      if (res.data.parents) {
        parents.value = res.data.parents;
        try {
          localStorage.setItem('pdt_cached_parents', JSON.stringify(res.data));
        } catch (e) {}
      }
      if (res.data.counts) {
        pendingCount.value = res.data.counts.pending || 0;
        activeCount.value = res.data.counts.active || 0;
      } else {
        pendingCount.value = parents.value.filter(p => p.status === 'pending').length;
        activeCount.value = parents.value.filter(p => p.status === 'active').length;
      }
    }
  } catch (e) {
    console.error('Failed to load parents:', e);
  } finally {
    isLoading.value = false;
  }
};

onMounted(() => {
  fetchParents();
  publicRegistrationUrl.value = window.location.origin + '/register-parent';
});

onActivated(() => {
  fetchParents();
});

const totalChildrenCount = computed(() => {
  return parents.value.reduce((acc, p) => acc + (p.children_count || 1), 0);
});

const filteredParents = computed(() => {
  return parents.value.filter(p => {
    let matchesTab = true;
    if (activeTab.value === 'all') {
      matchesTab = true;
    } else if (activeTab.value === 'pending') {
      matchesTab = p.status === 'pending';
    } else if (activeTab.value === 'active') {
      matchesTab = p.status === 'active';
    }

    const q = searchQuery.value.toLowerCase().trim();
    const matchesSearch = !q || 
      (p.name && p.name.toLowerCase().includes(q)) ||
      (p.name_latin && p.name_latin.toLowerCase().includes(q)) ||
      (p.father_name && p.father_name.toLowerCase().includes(q)) ||
      (p.mother_name && p.mother_name.toLowerCase().includes(q)) ||
      (p.idCard && p.idCard.toLowerCase().includes(q)) ||
      (p.phone && p.phone.includes(q)) ||
      (p.email && p.email.toLowerCase().includes(q)) ||
      (p.occupation && p.occupation.toLowerCase().includes(q)) ||
      (p.children && p.children.toLowerCase().includes(q)) ||
      (p.child_name && p.child_name.toLowerCase().includes(q)) ||
      (p.children_list && p.children_list.some(c => 
        (c.name && c.name.toLowerCase().includes(q)) ||
        (c.name_latin && c.name_latin.toLowerCase().includes(q)) ||
        (c.id_card && String(c.id_card).toLowerCase().includes(q)) ||
        (c.grade && String(c.grade).toLowerCase().includes(q))
      ));

    let matchesRelation = true;
    if (relationFilter.value === 'father') {
      matchesRelation = (p.relationship && p.relationship.includes('ឪពុក')) || !!p.father_name;
    } else if (relationFilter.value === 'mother') {
      matchesRelation = (p.relationship && p.relationship.includes('ម្តាយ')) || !!p.mother_name;
    } else if (relationFilter.value === 'guardian') {
      matchesRelation = p.relationship && (p.relationship.includes('អាណាព្យាបាល') || p.relationship.includes('បងប្អូន'));
    }

    return matchesTab && matchesSearch && matchesRelation;
  });
});

// QR Code Operations
const openQrModal = async () => {
  publicRegistrationUrl.value = window.location.origin + '/register-parent';
  showQrModal.value = true;
  isCopied.value = false;
  try {
    qrDataUrl.value = await QRCode.toDataURL(publicRegistrationUrl.value, {
      width: 280,
      margin: 2,
      color: {
        dark: '#059669', // Emerald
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
      <title>បោះពុម្ព QR Code ចុះឈ្មោះអាណាព្យាបាល</title>
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;600;700&display=swap" rel="stylesheet">
      <style>
        body {
          font-family: 'Kantumruy Pro', sans-serif;
          display: flex;
          align-items: center;
          justify-content: center;
          min-height: 100vh;
          margin: 0;
          background: #f8fafc;
        }
        .card {
          border: 2px dashed #059669;
          padding: 40px;
          text-align: center;
          border-radius: 24px;
          background: white;
          max-width: 420px;
          box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }
        h2 { margin: 0 0 8px 0; color: #0f172a; font-size: 20px; }
        p { color: #64748b; font-size: 13px; margin: 0 0 24px 0; }
        img { width: 220px; height: 220px; border-radius: 12px; }
        .url {
          margin-top: 20px;
          padding: 10px 14px;
          background: #ecfdf5;
          border-radius: 10px;
          font-size: 11px;
          font-family: monospace;
          color: #047857;
          word-break: break-all;
        }
      </style>
    </head>
    <body>
      <div class="card">
        <h2>ទម្រង់ចុះឈ្មោះអាណាព្យាបាលតាមអនឡាញ</h2>
        <p>ស្កេន QR Code ខាងក្រោម ដើម្បីបំពេញព័ត៌មានភ្ជាប់គណនី</p>
        <img src="${qrDataUrl.value}" alt="QR Code" />
        <div class="url">${publicRegistrationUrl.value}</div>
      </div>
      <script>
        window.onload = function() {
          window.print();
        };
      <\/script>
    </body>
    </html>
  `);
  printWindow.document.close();
};

// Create Parent Operations
const openCreateModal = () => {
  createForm.value = {
    name_khmer: '',
    name_latin: '',
    gender: 'male',
    relationship: 'ឪពុក',
    phone: '',
    email: '',
    occupation: '',
    address: '',
    child_name: '',
    child_grade: '',
  };
  showCreateModal.value = true;
};

const submitCreateParent = async () => {
  isSubmittingCreate.value = true;
  try {
    const res = await axios.post('/api/parents', createForm.value);
    if (res.data && res.data.success) {
      alert(res.data.message);
      showCreateModal.value = false;
      await fetchParents();
    }
  } catch (err) {
    console.error('Error creating parent:', err);
    alert('មានបញ្ហាក្នុងការបង្កើតអាណាព្យាបាល សូមពិនិត្យព័ត៌មានឡើងវិញ។');
  } finally {
    isSubmittingCreate.value = false;
  }
};

// Approve Parent Operations
const openApproveModal = (p) => {
  selectedParent.value = p;
  const year = new Date().getFullYear();
  let nextId = `PAR-${year}-${String(parents.value.length + 1).padStart(3, '0')}`;
  
  approveForm.value = {
    parent_id_card: p.idCard && p.idCard !== 'PAR-រង់ចាំ' ? p.idCard : nextId,
    relationship: p.relationship || 'អាណាព្យាបាល',
    child_grade: p.child_grade || '',
  };
  showApproveModal.value = true;
};

const submitApproveParent = async () => {
  if (!selectedParent.value) return;
  isSubmittingApproval.value = true;
  try {
    const res = await axios.post(`/api/parents/${selectedParent.value.id}/approve`, approveForm.value);
    if (res.data && res.data.success) {
      alert(res.data.message);
      showApproveModal.value = false;
      await fetchParents();
    }
  } catch (err) {
    console.error('Approval failed:', err);
    const msg = err.response?.data?.message || 'ការអនុម័តមិនជោគជ័យ សូមព្យាយាមម្តងទៀត។';
    alert(msg);
  } finally {
    isSubmittingApproval.value = false;
  }
};

const handlePrint = () => window.print();
const handleDownload = () => alert(t('common.download'));

// Profile Modal
const showProfileModal = ref(false);
const openProfileModal = (p) => {
  selectedParent.value = p;
  showProfileModal.value = true;
};

// Edit Parent
const showEditModal = ref(false);
const isSubmittingEdit = ref(false);
const editForm = ref({
  name_khmer: '',
  name_latin: '',
  gender: 'male',
  relationship: 'ឪពុក',
  phone: '',
  email: '',
  occupation: '',
  address: '',
  child_name: '',
  child_grade: '',
  status: 'active',
});

const openEditModal = (p) => {
  selectedParent.value = p;
  editForm.value = {
    name_khmer: p.name_khmer || p.name,
    name_latin: p.name_latin || '',
    gender: p.gender === 'female' || p.gender === 'ស្រី' ? 'female' : 'male',
    relationship: p.relationship || 'អាណាព្យាបាល',
    phone: p.phone !== '-' ? p.phone : '',
    email: p.email !== '-' ? p.email : '',
    occupation: p.occupation || '',
    address: p.address !== '-' ? p.address : '',
    child_name: p.child_name || '',
    child_grade: p.child_grade || '',
    status: p.status || 'active',
  };
  showEditModal.value = true;
};

const submitEditParent = async () => {
  if (!selectedParent.value) return;
  isSubmittingEdit.value = true;
  try {
    const res = await axios.put(`/api/parents/${selectedParent.value.id}`, editForm.value);
    if (res.data && res.data.success) {
      alert(res.data.message);
      showEditModal.value = false;
      await fetchParents();
    }
  } catch (err) {
    console.error('Error editing parent:', err);
    alert('មានបញ្ហាក្នុងការកែប្រែព័ត៌មានអាណាព្យាបាល។');
  } finally {
    isSubmittingEdit.value = false;
  }
};

// Delete Parent
const confirmDeleteParent = async (p) => {
  if (!confirm(`តើអ្នកពិតជាចង់លុបអាណាព្យាបាល "${p.name}" (អត្តលេខ: ${p.idCard}) មែនទេ?`)) return;
  try {
    const res = await axios.delete(`/api/parents/${p.id}`);
    if (res.data && res.data.success) {
      alert(res.data.message);
      await fetchParents();
    }
  } catch (err) {
    console.error('Delete parent failed:', err);
    alert('មិនអាចលុបទិន្នន័យបានទេ។');
  }
};
</script>
