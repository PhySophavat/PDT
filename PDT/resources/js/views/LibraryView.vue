<template>
  <div class="space-y-6 pb-24 md:pb-8">
    <!-- Header -->
    <PageHeader 
      title="បណ្ណាល័យឌីជីថល" 
      :breadcrumb="$t('nav.library')" 
      :actionLabel="canManageLibrary ? '+ បន្ថែម' : ''"
      @action="canManageLibrary ? openAddBookModal() : null"
    >
      <template #extraActions>
        <button 
          v-if="canManageLibrary"
          type="button" 
          @click="showManageSubjectsModal = true"
          class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 dark:hover:bg-white/[0.04] text-slate-700 dark:text-zinc-300 rounded-xl text-xs font-bold transition flex items-center gap-1.5 cursor-pointer shadow-2xs"
          title="គ្រប់គ្រងមុខវិជ្ជាសិក្សាជាតិ"
        >
          <i class="fa-solid fa-graduation-cap text-indigo-600"></i>
          <span class="hidden sm:inline">គ្រប់គ្រងមុខវិជ្ជា ({{ subjectsList.length }})</span>
        </button>
      </template>
    </PageHeader>

    <!-- Sub Tabs (Filtered by Role) -->
    <TabNav 
      v-if="availableTabs.length > 1"
      v-model="activeTab" 
      :tabs="availableTabs"
    />

    <!-- TAB 1: Digital E-Library (Grades 7–12) -->
    <div v-if="activeTab === 'elibrary'" class="space-y-3.5 sm:space-y-4">
      
      <!-- FILTER CARD: 4-Row Quick-Tap Layout -->
      <div 
        ref="headerRef"
        class="sticky top-0 z-30 bg-white/95 dark:bg-slate-900/95 backdrop-blur-md -mx-3 sm:mx-0 rounded-b-2xl sm:rounded-2xl border-b sm:border border-slate-200/70 dark:border-slate-800 shadow-xs sm:shadow-sm transition-transform duration-300 ease-in-out"
        :class="{ '-translate-y-full': isHeaderHidden }"
      >
        <div class="bg-white dark:bg-slate-800/90 rounded-2xl border border-slate-200/70 dark:border-slate-700/70 p-3.5 sm:p-4 shadow-2xs space-y-3">
          
          <!-- Row 1: Search Input + Level Dropdown -->
          <div class="flex items-center gap-2.5">
            <!-- Search Input (Left) -->
            <div class="relative flex-1 min-w-0">
              <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 dark:text-zinc-500 text-xs pointer-events-none"></i>
              <input 
                v-model="searchQuery" 
                type="text" 
                placeholder="ស្វែងរកចំណងជើង, អ្នកនិពន្ធ, មុខវិជ្ជា..." 
                class="w-full pl-9 pr-4 py-2 bg-slate-100/80 dark:bg-slate-800/80 hover:bg-slate-100 dark:hover:bg-slate-800 focus:bg-white dark:focus:bg-slate-800 border border-transparent focus:border-blue-500/40 rounded-full text-xs text-slate-700 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition"
              />
              <button 
                v-if="searchQuery" 
                @click="searchQuery = ''"
                type="button"
                class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 dark:text-zinc-500 hover:text-slate-600 dark:text-zinc-400 text-xs p-1 cursor-pointer"
              >
                <i class="fa-solid fa-xmark"></i>
              </button>
            </div>

            <!-- Level Dropdown (Right) -->
            <select 
              v-model="selectedLevel" 
              class="shrink-0 px-3.5 py-2 bg-slate-100/80 dark:bg-slate-800/80 hover:bg-slate-100 dark:hover:bg-slate-750 border border-transparent text-slate-700 dark:text-slate-200 rounded-full text-xs font-medium flex items-center gap-1.5 whitespace-nowrap cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition"
            >
              <option value="">គ្រប់កម្រិត</option>
              <option value="basic">មូលដ្ឋាន</option>
              <option value="advanced">កម្រិតខ្ពស់</option>
              <option value="អក្សរសិល្ប៍">អក្សរសិល្ប៍</option>
            </select>
          </div>

          <!-- Row 2: Quick Status Pills + Total Count -->
          <div class="flex items-center justify-between gap-2">
            <!-- Quick Status Pills (Left) -->
            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar py-0.5">
              <button 
                type="button"
                @click="subFilter = 'all'"
                :class="[
                  'px-3.5 py-1.5 rounded-full text-xs font-medium inline-flex items-center gap-1.5 whitespace-nowrap shrink-0 transition-all',
                  subFilter === 'all' 
                    ? 'bg-[#0071E3] text-white shadow-[#0071E3]/20' 
                    : 'bg-slate-100/80 dark:bg-slate-800/80 hover:bg-slate-200/70 dark:hover:bg-slate-700/70 text-slate-700 dark:text-slate-300'
                ]"
              >
                <span>ទាំងអស់</span>
                <span class="px-1.5 py-0.5 rounded-full text-[11px]" :class="subFilter === 'all' ? 'bg-white/20 text-white' : 'bg-white dark:bg-slate-200 text-slate-600 dark:text-slate-400'">
                  {{ stats.digital_books || eLibraryBooks.length }}
                </span>
              </button>

              <button 
                type="button"
                @click="subFilter = 'bookmarks'"
                :class="[
                  'px-3.5 py-1.5 rounded-full text-xs font-medium inline-flex items-center gap-1.5 whitespace-nowrap shrink-0 transition-all',
                  subFilter === 'bookmarks' 
                    ? 'bg-[#0071E3] text-white shadow-[#0071E3]/20' 
                    : 'bg-slate-100/80 dark:bg-slate-800/80 hover:bg-slate-200/70 dark:hover:bg-slate-700/70 text-slate-700 dark:text-slate-300'
                ]"
              >
                <i class="fa-solid fa-star text-[10px]" :class="subFilter === 'bookmarks' ? 'text-amber-100' : 'text-amber-500'"></i>
                <span>ពេញចិត្ត</span>
                <span class="px-1.5 py-0.5 rounded-full text-[11px]" :class="subFilter === 'bookmarks' ? 'bg-white/20 text-white' : 'bg-white dark:bg-slate-200 text-slate-600 dark:text-slate-400'">
                  {{ bookmarkedIds.length }}
                </span>
              </button>

              <button 
                type="button"
                @click="subFilter = 'recent'"
                :class="[
                  'px-3.5 py-1.5 rounded-full text-xs font-medium inline-flex items-center gap-1.5 whitespace-nowrap shrink-0 transition-all',
                  subFilter === 'recent' 
                    ? 'bg-[#0071E3] text-white shadow-[#0071E3]/20' 
                    : 'bg-slate-100/80 dark:bg-slate-800/80 hover:bg-slate-200/70 dark:hover:bg-slate-700/70 text-slate-700 dark:text-slate-300'
                ]"
              >
                <i class="fa-solid fa-clock-rotate-left text-[10px]"></i>
                <span>ទើបអាន</span>
                <span class="px-1.5 py-0.5 rounded-full text-[11px]" :class="subFilter === 'recent' ? 'bg-white/20 text-white' : 'bg-white dark:bg-slate-200 text-slate-600 dark:text-slate-400'">
                  {{ recentlyViewedIds.length }}
                </span>
              </button>
            </div>

            <!-- Total Count (Right) -->
            <span class="text-xs font-medium text-slate-400 dark:text-slate-500 whitespace-nowrap shrink-0">
              {{ paginationTotal }} ក្បាល
            </span>
          </div>

          <!-- Row 3: Grade Level Strip -->
          <div class="pt-2.5 border-t border-slate-100 dark:border-slate-700 flex items-center gap-2">
            <i class="fa-solid fa-graduation-cap text-blue-600 dark:text-blue-400 shrink-0 text-sm"></i>
            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar flex-1 py-0.5">
              <button 
                type="button"
                @click="selectGrade('')"
                :class="[
                  'px-3.5 py-1.5 rounded-full text-xs font-medium whitespace-nowrap shrink-0 transition-all',
                  selectedGrade === '' 
                    ? 'bg-[#0071E3] text-white shadow-[#0071E3]/20' 
                    : 'bg-slate-100/80 dark:bg-slate-800/80 hover:bg-slate-200/70 dark:hover:bg-slate-700/70 text-slate-700 dark:text-slate-300'
                ]"
              >
                <span>គ្រប់ថ្នាក់</span>
                <span v-if="countForGrade('') > 0" class="ml-1.5 px-1.5 py-0.5 rounded-full text-[10px] font-medium" :class="selectedGrade === '' ? 'bg-white/20 text-white' : 'bg-white dark:bg-slate-200 text-slate-600 dark:text-slate-400'">
                  {{ countForGrade('') }}
                </span>
              </button>

              <button 
                v-for="g in ['7', '8', '9', '10', '11', '12']" 
                :key="g"
                type="button"
                @click="selectGrade(g)"
                :class="[
                  'px-3.5 py-1.5 rounded-full text-xs font-medium whitespace-nowrap shrink-0 transition-all',
                  selectedGrade === g 
                    ? 'bg-[#0071E3] text-white shadow-[#0071E3]/20' 
                    : 'bg-slate-100/80 dark:bg-slate-800/80 hover:bg-slate-200/70 dark:hover:bg-slate-700/70 text-slate-700 dark:text-slate-300'
                ]"
              >
                <span>ថ្នាក់ទី {{ g }}</span>
                <span v-if="countForGrade(g) > 0" class="ml-1.5 px-1.5 py-0.5 rounded-full text-[10px] font-medium" :class="selectedGrade === g ? 'bg-white/20 text-white' : 'bg-white dark:bg-slate-200 text-slate-600 dark:text-slate-400'">
                  {{ countForGrade(g) }}
                </span>
              </button>

              <!-- BacII Science Pill -->
              <button 
                type="button"
                @click="selectGrade('bacii_science')"
                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full border text-sm font-medium whitespace-nowrap transition"
                :class="selectedGrade === 'bacii_science'
                  ? 'bg-amber-500 text-white border-amber-500 shadow-sm'
                  : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'"
              >
                <i class="fa-solid fa-flask text-[11px]" :class="selectedGrade === 'bacii_science' ? 'text-white' : 'text-amber-500'"></i>
                <span>វិទ្យាសាស្ត្រ</span>
                <span class="px-1.5 py-0.5 text-[11px] font-semibold rounded-full leading-none" :class="selectedGrade === 'bacii_science' ? 'bg-white/25 text-white' : 'bg-slate-100 text-slate-600'">{{ scienceExamCount }}</span>
              </button>

              <!-- BacII Social Pill -->
              <button 
                type="button"
                @click="selectGrade('bacii_social')"
                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full border text-sm font-medium whitespace-nowrap transition"
                :class="selectedGrade === 'bacii_social'
                  ? 'bg-blue-600 text-white border-blue-600 shadow-sm'
                  : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'"
              >
                <i class="fa-solid fa-book-open text-[11px]" :class="selectedGrade === 'bacii_social' ? 'text-white' : 'text-blue-500'"></i>
                <span>សង្គម</span>
                <span class="px-1.5 py-0.5 text-[11px] font-semibold rounded-full leading-none" :class="selectedGrade === 'bacii_social' ? 'bg-white/25 text-white' : 'bg-slate-100 text-slate-600'">{{ socialExamCount }}</span>
              </button>
            </div>
          </div>

          <!-- Row 4: Subject Strip -->
          <div class="pt-2.5 border-t border-slate-100 dark:border-slate-700 flex items-center gap-2">
            <i class="fa-solid fa-book-open text-slate-400 dark:text-slate-500 shrink-0 text-sm"></i>
            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar flex-1 py-0.5">
              <button 
                type="button"
                @click="selectSubject('')"
                :class="[
                  'px-3.5 py-1.5 rounded-full text-xs font-medium whitespace-nowrap shrink-0 transition-all',
                  selectedSubjectId === '' 
                    ? 'bg-[#0071E3] text-white shadow-[#0071E3]/20' 
                    : 'bg-slate-100/80 dark:bg-slate-800/80 hover:bg-slate-200/70 dark:hover:bg-slate-700/70 text-slate-700 dark:text-slate-300'
                ]"
              >
                ទាំងអស់
                <span v-if="countForGrade(selectedGrade.value) > 0" class="ml-1.5 px-1.5 py-0.5 rounded-full text-[10px] font-medium" :class="selectedSubjectId === '' ? 'bg-white/20 text-white' : 'bg-white dark:bg-slate-200 text-slate-600 dark:text-slate-400'">
                  {{ countForGrade(selectedGrade.value) }}
                </span>
              </button>

              <button 
                v-for="sub in sortedSubjectsList" 
                :key="sub.id"
                type="button"
                @click="selectSubject(sub.id)"
                :class="[
                  'px-3.5 py-1.5 rounded-full text-xs font-medium whitespace-nowrap shrink-0 transition-all',
                  selectedSubjectId === sub.id 
                    ? 'bg-[#0071E3] text-white shadow-[#0071E3]/20' 
                    : 'bg-slate-100/80 dark:bg-slate-800/80 hover:bg-slate-200/70 dark:hover:bg-slate-700/70 text-slate-700 dark:text-slate-300'
                ]"
              >
                <span>{{ sub.name }}</span>
                <span v-if="countForSubject(sub.id) > 0" class="ml-1.5 px-1.5 py-0.5 rounded-full text-[10px] font-medium" :class="selectedSubjectId === sub.id ? 'bg-white/20 text-white' : 'bg-white dark:bg-slate-200 text-slate-600 dark:text-slate-400'">
                  {{ countForSubject(sub.id) }}
                </span>
              </button>
            </div>
          </div>

        </div>
      </div>

      <!-- Empty State -->
      <div v-if="!isLoadingElibrary && !elibraryError && filteredELibraryBooks.length === 0" class="py-12 px-4 text-center bg-white dark:bg-slate-800/90 rounded-3xl border border-slate-200/80 dark:border-slate-700 shadow-xs">
        <div class="w-14 h-14 rounded-2xl bg-amber-50 dark:bg-amber-950/40 text-amber-500 dark:text-amber-400 border border-amber-100 dark:border-amber-800/50 flex items-center justify-center text-2xl mx-auto mb-3 shadow-inner">
          <i class="fa-solid fa-book-open-reader"></i>
        </div>
        <h4 class="font-bold text-slate-800 dark:text-slate-100 text-sm sm:text-base">
          <template v-if="selectedGrade && selectedSubjectId">
            មិនទាន់មានសៀវភៅមុខវិជ្ជា {{ currentSubjectName }} សម្រាប់{{ selectedGrade === 'bacii_science' ? 'វិទ្យាសាស្ត្រ (បាក់ឌុប)' : selectedGrade === 'bacii_social' ? 'សង្គម (បាក់ឌុប)' : selectedGrade === 'បាក់ឌុប' ? 'វិញ្ញាសាបាក់ឌុប' : 'ថ្នាក់ទី ' + selectedGrade }} នៅឡើយទេ
          </template>
          <template v-else-if="selectedGrade">
            មិនទាន់មានសៀវភៅសម្រាប់{{ selectedGrade === 'bacii_science' ? 'វិទ្យាសាស្ត្រ (បាក់ឌុប)' : selectedGrade === 'bacii_social' ? 'សង្គម (បាក់ឌុប)' : selectedGrade === 'បាក់ឌុប' ? 'វិញ្ញាសាបាក់ឌុប' : 'ថ្នាក់ទី ' + selectedGrade }} នៅឡើយទេ
          </template>
          <template v-else-if="selectedSubjectId">
            មិនទាន់មានសៀវភៅសម្រាប់មុខវិជ្ជា {{ currentSubjectName }} នៅឡើយទេ
          </template>
          <template v-else>
            រកមិនឃើញសៀវភៅដែលត្រូវនឹងការស្វែងរកទេ
          </template>
        </h4>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-md mx-auto leading-relaxed">
          <template v-if="selectedGrade && selectedSubjectId">
            បច្ចុប្បន្នមុខវិជ្ជានេះមិនទាន់មានឯកសារក្នុងថ្នាក់ទី {{ selectedGrade }} ទេ។ លោកអ្នកអាចចុចមើលមុខវិជ្ជានេះគ្រប់ថ្នាក់ ឬមើលមុខវិជ្ជាផ្សេងៗក្នុងថ្នាក់ទី {{ selectedGrade }}។
          </template>
          <template v-else>
            សូមសាកល្បងផ្លាស់ប្តូរការជ្រើសរើសកម្រិតថ្នាក់ មុខវិជ្ជា ឬពាក្យគន្លឹះស្វែងរក។
          </template>
        </p>

        <div class="mt-4 flex flex-wrap items-center justify-center gap-2">
          <button 
            v-if="selectedGrade && selectedSubjectId"
            type="button" 
            @click="selectedGrade = ''"
            class="px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-xl text-xs font-bold transition cursor-pointer flex items-center gap-1.5 shadow-2xs"
          >
            <i class="fa-solid fa-layer-group text-xs"></i>
            <span>មើល {{ currentSubjectName }} គ្រប់ថ្នាក់</span>
          </button>

          <button 
            type="button" 
            @click="resetFilters"
            class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 dark:hover:bg-white/[0.04] text-slate-600 dark:text-zinc-400 rounded-xl text-xs font-bold transition cursor-pointer flex items-center gap-1.5 shadow-2xs"
          >
            <i class="fa-solid fa-rotate-left text-xs"></i>
            <span>កំណត់ឡើងវិញ (Reset Filters)</span>
          </button>
        </div>
      </div>

      <!-- Skeleton while first page loads and nothing is cached -->
      <div v-if="isLoadingElibrary && filteredELibraryBooks.length === 0" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-4 xl:grid-cols-5 gap-3 sm:gap-4.5 pb-24 md:pb-8" aria-label="កំពុងទាញយកសៀវភៅ">
        <div v-for="n in 10" :key="n" class="bg-white dark:bg-slate-800/90 rounded-2xl border border-slate-200/60 dark:border-slate-700/60 overflow-hidden animate-pulse">
          <div class="aspect-[3/4] w-full bg-slate-200 dark:bg-slate-700/70"></div>
          <div class="p-3 space-y-2">
            <div class="h-3 w-1/3 rounded bg-slate-200 dark:bg-slate-700/70"></div>
            <div class="h-3.5 w-4/5 rounded bg-slate-200 dark:bg-slate-700/70"></div>
            <div class="h-3 w-1/2 rounded bg-slate-200 dark:bg-slate-700/70"></div>
          </div>
        </div>
      </div>

      <!-- Error state: first page failed and nothing cached -->
      <div v-if="!isLoadingElibrary && elibraryError && filteredELibraryBooks.length === 0" class="py-12 px-4 text-center bg-white dark:bg-slate-800/90 rounded-3xl border border-slate-200/80 dark:border-slate-700 shadow-xs">
        <div class="w-14 h-14 rounded-2xl bg-rose-50 dark:bg-rose-950/40 text-rose-500 dark:text-rose-400 border border-rose-100 dark:border-rose-800/50 flex items-center justify-center text-2xl mx-auto mb-3 shadow-inner">
          <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <h4 class="font-bold text-slate-800 dark:text-slate-100 text-sm sm:text-base">មិនអាចទាញយកសៀវភៅបានទេ</h4>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-md mx-auto leading-relaxed">សូមពិនិត្យការតភ្ជាប់អ៊ីនធឺណិត រួចព្យាយាមម្តងទៀត។</p>
        <button
          type="button"
          @click="retryElibraryFetch"
          class="mt-4 px-5 py-2 bg-[#0071E3] hover:bg-blue-600 active:scale-95 text-white rounded-full text-xs font-semibold transition cursor-pointer shadow-xs inline-flex items-center gap-1.5"
        >
          <i class="fa-solid fa-rotate-right text-[10px]"></i>
          <span>ព្យាយាមម្តងទៀត</span>
        </button>
      </div>

      <!-- APPLE BOOKS GRID: Edge-to-Edge Cover Cards -->
      <div v-if="filteredELibraryBooks.length > 0" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-4 xl:grid-cols-5 gap-3 sm:gap-4.5 pb-24 md:pb-8">
        <div 
          v-for="b in filteredELibraryBooks" 
          :key="b.id"
          @mouseenter="warmReaderHosts"
          @touchstart.passive="warmReaderHosts"
          @focusin="warmReaderHosts"
          class="bg-white dark:bg-slate-800/90 rounded-2xl border border-slate-200/60 dark:border-slate-700/60 hover:border-[#0071E3]/40 dark:hover:border-[#0071E3]/40 shadow-xs hover:shadow-md transition-all duration-200 flex flex-col group relative overflow-hidden"
        >
          <!-- 1. Book Cover - Edge-to-Edge, Aspect 3:4, Rounded Top -->
          <div 
            @click="openPdfReader(b)"
            class="relative aspect-[3/4] w-full rounded-t-2xl overflow-hidden bg-gradient-to-br from-indigo-950 via-slate-900 to-blue-900 shadow-inner cursor-pointer group/cover"
          >
            <!-- Cover Image -->
            <img 
              v-if="(b.cover_image && !failedCovers.has(b.id))" 
              :src="b.cover_image" 
              :alt="b.title" 
              @error="onCoverImageError(b.id, $event)"
              referrerpolicy="no-referrer"
              class="w-full h-full object-contain object-center group-hover/cover:scale-105 transition-transform duration-300"
              loading="lazy"
            />

            <!-- Stylized Fallback Cover -->
            <div 
              v-else 
              class="w-full h-full p-3 flex flex-col items-center justify-center border-l-[4px] border-white/20 shadow-inner relative overflow-hidden group-hover/cover:brightness-105 transition-all duration-300 text-center"
              :class="getFallbackCoverMeta(b).gradient"
            >
              <i 
                :class="'fa-solid ' + getFallbackCoverMeta(b).icon" 
                class="absolute -right-2 -bottom-2 text-white/[0.08] text-6xl sm:text-7xl pointer-events-none transform -rotate-12"
              ></i>

              <div class="relative z-10 flex flex-col items-center justify-center my-auto transition-transform duration-300 group-hover/cover:scale-105">
                <div 
                  class="w-11 h-11 sm:w-13 sm:h-13 rounded-2xl bg-white/15 backdrop-blur-md border border-white/20 flex items-center justify-center text-lg sm:text-xl shadow-inner mb-1.5"
                  :class="getFallbackCoverMeta(b).accent"
                >
                  <i :class="'fa-solid ' + getFallbackCoverMeta(b).icon"></i>
                </div>
                <span class="text-[10px] sm:text-xs font-bold text-white/85 tracking-wide px-2 py-0.5 rounded-full bg-black/20 border border-white/10 backdrop-blur-xs">
                  {{ b.subject_name || getFallbackCoverMeta(b).pattern }}
                </span>
              </div>

              <div class="absolute top-0 bottom-0 left-0 w-1 bg-white/15 pointer-events-none"></div>
            </div>

            <!-- Gradient overlay for text contrast -->
            <div v-if="(b.cover_image && !failedCovers.has(b.id))" class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-black/30 pointer-events-none"></div>

            <!-- Top-Left: Grade/Category Glass Pill -->
            <span 
              class="absolute top-2 left-2 z-10 px-2 py-0.5 rounded-full text-[10px] font-bold backdrop-blur-md border shadow-xs"
              :class="b.grade === 'បាក់ឌុប' ? 'bg-amber-600/90 text-amber-50 border-amber-300/40 shadow-amber-900/30' : 'bg-black/30 text-white border-white/15'"
            >
              {{ getGradePill(b) }}
            </span>

            <!-- Top-Right: Favorite Star -->
            <button 
              type="button"
              @click.stop="toggleBookmark(b.id)"
              class="absolute top-2 right-2 z-10 w-7 h-7 rounded-full bg-black/40 hover:bg-black/60 backdrop-blur-sm text-white flex items-center justify-center text-xs transition active:scale-90 cursor-pointer shadow-sm border border-white/10"
              :title="isBookmarked(b.id) ? 'ដកចេញពីសៀវភៅចំណាំ' : 'រក្សាទុកក្នុងសៀវភៅចំណាំ'"
            >
              <i :class="isBookmarked(b.id) ? 'fa-solid fa-star text-amber-400' : 'fa-regular fa-star text-white/80'"></i>
            </button>

            <!-- Bottom-Left: Reading Progress -->
            <span 
              v-if="getLastPage(b.id)" 
              class="absolute bottom-2 left-2 z-10 px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-emerald-600/90 backdrop-blur-md text-white shadow-xs flex items-center gap-1"
            >
              <i class="fa-solid fa-bookmark text-[8px]"></i>
              <span>ទំព័រទី {{ getLastPage(b.id) }}</span>
            </span>
          </div>

          <!-- 2. Book Info -->
          <div class="p-2.5 sm:p-3 flex-1 flex flex-col justify-between">
            <div>
              <!-- Subject Tag -->
              <span class="text-[11px] font-medium text-[#0071E3] dark:text-[#4DA3FF] truncate block">
                {{ b.subject_name || 'សៀវភៅពុម្ពជាតិ' }}
              </span>

              <!-- Book Title -->
              <h4 
                @click="openPdfReader(b)"
                class="font-semibold text-sm text-slate-900 dark:text-white line-clamp-1 leading-tight hover:text-[#0071E3] dark:hover:text-[#4DA3FF] transition-colors cursor-pointer mt-0.5" 
                :title="b.title"
              >
                {{ b.title }}
              </h4>

              <!-- Author -->
              <p class="text-xs text-slate-400 dark:text-slate-400 truncate flex items-center gap-1 mt-0.5">
                <i class="fa-solid fa-feather text-[9px] text-slate-400 dark:text-zinc-500 shrink-0"></i>
                <span class="truncate">{{ b.author || 'ក្រសួងអប់រំ យុវជន និងកីឡា' }}</span>
              </p>
            </div>

            <!-- 3. Primary Actions - Single Line, Never Wraps -->
            <div class="mt-2 pt-2 border-t border-slate-100 dark:border-slate-700/60 flex items-center gap-1.5 w-full">
              <!-- Read Button -->
              <button 
                type="button" 
                @click="openPdfReader(b)"
                class="flex-1 py-1.5 px-2 bg-[#0071E3] hover:bg-blue-700 active:scale-95 text-white rounded-lg text-xs font-medium whitespace-nowrap shadow-xs transition flex items-center justify-center gap-1 cursor-pointer"
                :title="getLastPage(b.id) ? 'បន្តអានពីទំព័រទី ' + getLastPage(b.id) : 'ចុចដើម្បីអានសៀវភៅ'"
              >
                <i class="fa-solid fa-book-open-reader text-[10px]"></i>
                <span class="hidden sm:inline">{{ getLastPage(b.id) ? 'បន្តអាន' : 'អានសៀវភៅ' }}</span>
                <span class="sm:hidden">{{ getLastPage(b.id) ? 'បន្ត' : 'អាន' }}</span>
              </button>

              <!-- Open in New Tab -->
              <a 
                :href="getPdfViewUrl(b.external_pdf_url)" 
                target="_blank"
                class="w-7 h-7 rounded-lg bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-500 dark:text-slate-300 hover:text-slate-800 dark:hover:text-white flex items-center justify-center text-[10px] transition shrink-0"
                title="បើកមើលក្នុង Tab ថ្មី (ពេញអេក្រង់)"
              >
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
              </a>

              <!-- Download Button -->
              <a 
                v-if="b.allow_download !== false || canManageLibrary"
                :href="getPdfDownloadUrl(b.external_pdf_url)" 
                target="_blank"
                download
                class="w-7 h-7 rounded-lg bg-emerald-50 dark:bg-emerald-950/40 hover:bg-emerald-100 dark:hover:bg-emerald-900/60 text-emerald-600 dark:text-emerald-400 hover:text-emerald-700 border border-emerald-100 dark:border-emerald-800/60 flex items-center justify-center text-[10px] transition shrink-0"
                title="ទាញយក PDF ទុកក្នុងទូរស័ព្ទ"
              >
                <i class="fa-solid fa-download"></i>
              </a>

              <!-- Admin Edit Button -->
              <button 
                v-if="canManageLibrary"
                type="button" 
                @click="openEditBookModal(b)" 
                class="w-7 h-7 rounded-lg bg-slate-50 dark:bg-slate-700 hover:bg-slate-100 dark:hover:bg-slate-600 text-slate-400 dark:text-slate-300 hover:text-slate-700 dark:hover:text-white border border-slate-200 dark:border-slate-600 flex items-center justify-center text-[10px] transition shrink-0 cursor-pointer"
                title="កែប្រែព័ត៌មាន"
              >
                <i class="fa-solid fa-pen"></i>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Infinite scroll sentinel + load-more / end states -->
      <div ref="elibrarySentinelRef" class="h-2"></div>
      <div v-if="isLoadingMore" class="flex items-center justify-center gap-2.5 py-4 text-slate-500 dark:text-zinc-400">
        <span class="w-5 h-5 rounded-full border-2 border-slate-300 dark:border-zinc-600 border-t-[#0071E3] animate-spin shrink-0"></span>
        <span class="text-xs font-medium">កំពុងទាញយកសៀវភៅបន្ថែម...</span>
      </div>
      <div v-else-if="elibraryError && filteredELibraryBooks.length > 0" class="flex justify-center py-4">
        <button
          type="button"
          @click="retryElibraryFetch"
          class="px-4 py-2 rounded-full bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 text-xs font-semibold transition active:scale-95 cursor-pointer inline-flex items-center gap-1.5"
        >
          <i class="fa-solid fa-rotate-right text-[10px]"></i>
          <span>ផ្ទុកបន្ថែមមិនបាន — ព្យាយាមម្តងទៀត</span>
        </button>
      </div>
      <p v-else-if="!hasMoreElibrary && filteredELibraryBooks.length > 0" class="text-center text-[11px] text-slate-400 dark:text-zinc-500 py-4">បានបង្ហាញសៀវភៅទាំងអស់ចំនួន {{ paginationTotal }} ក្បាល</p>
    </div>

    <!-- TAB 2: Analytics & Admin Dashboard -->
    <div v-else-if="activeTab === 'analytics'" class="space-y-6">
      <!-- 4 Stats Cards -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <StatCard title="សៀវភៅ PDF ឌីជីថល" :value="stats.digital_books || eLibraryBooks.length" />
        <StatCard title="មុខវិជ្ជាជាតិសរុគ" :value="subjectsList.length" />
        <StatCard title="សៀវភៅក្នុងស្តុកសរុគ" :value="stats.total || booksList.length" />
        <StatCard title="តំណភ្ជាប់មានបញ្ហា (Broken)" :value="stats.broken_links || brokenBooks.length" />
      </div>

      <!-- Textbooks Count by Grade (Grades 7–12 Distribution) -->
      <div class="bg-white dark:bg-slate-800/90 p-5 rounded-2xl border border-slate-200/60 dark:border-slate-700/60 shadow-xs space-y-4">
        <div class="flex items-center justify-between">
          <div>
            <h4 class="font-bold text-slate-800 dark:text-white text-sm">ការបែងចែកសៀវភៅតាមកម្រិតថ្នាក់ (Grades 7–12 Distribution)</h4>
            <p class="text-xs text-slate-400 dark:text-zinc-500">ចំនួនសៀវភៅពុម្ព និងឯកសារមេរៀននីមួយៗតាមថ្នាក់</p>
          </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
          <div 
            v-for="g in ['7', '8', '9', '10', '11', '12']" 
            :key="g"
            class="p-4 bg-gradient-to-b from-slate-50 to-blue-50/40 dark:from-slate-800/50 dark:to-blue-900/20 rounded-2xl border border-slate-200/60 dark:border-slate-700/60 text-center space-y-1 hover:border-blue-300 dark:hover:border-blue-600 transition"
          >
            <div class="w-10 h-10 rounded-xl bg-blue-600 text-white font-bold text-sm flex items-center justify-center mx-auto shadow-xs">
              {{ g }}
            </div>
            <div class="text-xs font-bold text-slate-700 dark:text-slate-300 mt-2">ថ្នាក់ទី {{ g }}</div>
            <div class="text-lg font-extrabold text-blue-700 dark:text-blue-400">{{ countForGrade(g) }} <span class="text-xs font-normal text-slate-400 dark:text-zinc-500">ក្បាល</span></div>
            <button 
              type="button" 
              @click="filterByGradeFromDashboard(g)"
              class="text-[11px] text-blue-600 dark:text-blue-400 hover:underline font-semibold block mx-auto cursor-pointer"
            >
              មើលសៀវភៅ &rarr;
            </button>
          </div>
        </div>
      </div>

      <!-- Two Column: Most Viewed & Broken Links -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <!-- Most Viewed Textbooks -->
        <div class="bg-white dark:bg-slate-800/90 p-5 rounded-2xl border border-slate-200/60 dark:border-slate-700/60 shadow-xs space-y-3">
          <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-700 pb-3">
            <h4 class="font-bold text-slate-800 dark:text-white text-sm flex items-center gap-2">
              <i class="fa-solid fa-fire text-amber-500"></i>
              <span>សៀវភៅដែលមានអ្នកអានច្រើនជាងគេ (Most Viewed)</span>
            </h4>
          </div>

          <div class="divide-y divide-slate-100 dark:divide-slate-700">
            <div 
              v-for="(b, idx) in mostViewedBooks" 
              :key="b.id"
              class="py-2.5 flex items-center justify-between gap-3 hover:bg-slate-50 dark:hover:bg-slate-800/50 rounded-xl px-2 transition"
            >
              <div class="flex items-center gap-2.5 min-w-0">
                <span class="w-6 h-6 rounded-full font-bold text-xs flex items-center justify-center" :class="idx < 3 ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300'">
                  {{ idx + 1 }}
                </span>
                <div class="min-w-0">
                  <h5 class="text-xs font-bold text-slate-800 dark:text-white truncate">{{ b.title }}</h5>
                  <p class="text-[11px] text-slate-400 dark:text-zinc-500">ថ្នាក់ទី {{ b.grade }} • {{ b.subject_name }}</p>
                </div>
              </div>
              <div class="flex items-center gap-2 flex-shrink-0">
                <span class="text-xs font-bold text-blue-700 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/40 px-2 py-0.5 rounded-md">
                  {{ b.views_count || 0 }} អាន
                </span>
                <button 
                  type="button" 
                  @click="openPdfReader(b)"
                  class="px-2 py-1 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 rounded-lg text-xs font-semibold cursor-pointer"
                >
                  អាន
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Broken Links Monitor -->
        <div class="bg-white dark:bg-slate-800/90 p-5 rounded-2xl border border-slate-200/60 dark:border-slate-700/60 shadow-xs space-y-3">
          <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-700 pb-3">
            <h4 class="font-bold text-slate-800 dark:text-white text-sm flex items-center gap-2">
              <i class="fa-solid fa-triangle-exclamation text-rose-500"></i>
              <span>ត្រួតពិនិត្យតំណភ្ជាប់ខូច (Broken Links Monitor)</span>
            </h4>
            <span class="text-xs px-2 py-0.5 rounded-full font-bold" :class="brokenBooks.length > 0 ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700'">
              {{ brokenBooks.length }} មានបញ្ហា
            </span>
          </div>

          <div v-if="brokenBooks.length === 0" class="py-8 text-center text-slate-400 dark:text-zinc-500 text-xs">
            <i class="fa-solid fa-circle-check text-emerald-500 text-2xl mb-1.5 block"></i>
            <span>គ្រប់តំណភ្ជាប់សៀវភៅទាំងអស់ដំណើរការល្អឥតខ្ចោះ គ្មានតំណខូចឡើយ!</span>
          </div>

          <div v-else class="divide-y divide-slate-100 dark:divide-slate-700">
            <div 
              v-for="b in brokenBooks" 
              :key="b.id"
              class="py-2.5 flex items-center justify-between gap-3"
            >
              <div class="min-w-0">
                <h5 class="text-xs font-bold text-slate-800 dark:text-white truncate">{{ b.title }}</h5>
                <p class="text-[10px] text-rose-500 font-mono truncate">{{ b.external_pdf_url || 'គ្មានតំណភ្ជាប់ URL' }}</p>
              </div>
              <div class="flex items-center gap-1.5 flex-shrink-0">
                <button 
                  type="button" 
                  @click="openEditBookModal(b)"
                  class="px-2.5 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-bold cursor-pointer"
                >
                  កែសម្រួល URL
                </button>
                <button 
                  type="button" 
                  @click="toggleBrokenLinkStatus(b)"
                  class="px-2 py-1 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-600 dark:text-slate-300 rounded-lg text-xs cursor-pointer"
                  title="សម្គាល់ថាបានជួសជុល"
                >
                  ✓ ជួសជុលរួច
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- TAB 3: Books Catalog (Physical / Table View) -->
    <div v-else-if="activeTab === 'books'" class="space-y-4">
      <FilterBar>
        <template #left>
          <input 
            v-model="searchQuery" 
            type="text" 
            :placeholder="`${$t('common.search')} ${$t('library.bookTitle')}, ISBN, ${$t('library.author')}...`" 
            class="px-3.5 py-1.5 bg-white dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 rounded-xl text-xs w-64 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
          />
        </template>

        <template #right>
          <button @click="openBorrowModal" class="px-4 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition shadow-sm flex items-center gap-1.5 cursor-pointer">
            <span>+ កត់ត្រាការខ្ចីសៀវភៅ</span>
          </button>
        </template>
      </FilterBar>

      <DataTable :loading="isLoading" :empty="filteredBooks.length === 0" :colSpan="9" loadingText="កំពុងទាញយកទិន្នន័យសៀវភៅ...">
        <template #header>
          <tr>
            <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300">{{ $t('library.isbn') }}</th>
            <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300">{{ $t('library.bookTitle') }}</th>
            <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300 text-center">ថ្នាក់</th>
            <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300">មុខវិជ្ជា</th>
            <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300 text-center">{{ $t('library.totalCopies') }}</th>
            <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300 text-center">{{ $t('library.availableCopies') }}</th>
            <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300 text-center">PDF E-Book</th>
            <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300 text-right">{{ $t('common.actions') }}</th>
          </tr>
        </template>

        <template #body>
          <tr v-if="filteredBooks.length === 0">
            <td colspan="9" class="py-10 text-center text-slate-400 dark:text-zinc-500">{{ $t('common.noData') }}</td>
          </tr>
          <tr v-for="b in filteredBooks" :key="b.id" class="hover:bg-slate-50/70 dark:hover:bg-white/[0.04] transition-colors">
            <td class="py-3 px-4 font-mono text-xs text-slate-500 dark:text-zinc-400">{{ b.isbn || '---' }}</td>
            <td class="py-3 px-4 font-bold text-slate-900 dark:text-zinc-50">
              <div class="flex items-center gap-2">
                <span>{{ b.title }}</span>
                <span v-if="b.level === 'advanced'" class="px-1.5 py-0.5 rounded text-[10px] bg-amber-100 text-amber-800 font-bold">កម្រិតខ្ពស់</span>
              </div>
              <div class="text-[11px] text-slate-400 dark:text-zinc-500 font-normal">{{ b.author }} • {{ b.edition }}</div>
            </td>
            <td class="py-3 px-4 text-center">
              <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">
                ថ្នាក់ទី {{ b.grade || '---' }}
              </span>
            </td>
            <td class="py-3 px-4 text-slate-600 dark:text-zinc-400 text-xs font-medium">{{ b.subject_name || 'ទូទៅ' }}</td>
            <td class="py-3 px-4 text-center font-semibold text-slate-700 dark:text-zinc-300">{{ b.quantity }}</td>
            <td class="py-3 px-4 text-center font-bold text-emerald-600">{{ b.available }}</td>
            <td class="py-3 px-4 text-center">
              <button 
                v-if="b.external_pdf_url" 
                type="button" 
                @click="openPdfReader(b)" 
                class="px-2.5 py-1 bg-gradient-to-r from-rose-600 to-red-600 hover:from-rose-700 hover:to-red-700 text-white rounded-lg text-xs font-bold shadow-xs transition inline-flex items-center gap-1.5 cursor-pointer"
                title="ចុចអាន PDF អនឡាញ"
              >
                <i class="fa-solid fa-book-open"></i>
                <span>អាន PDF</span>
              </button>
              <button 
                v-else
                type="button"
                @click="openAddPdfQuick(b)"
                class="px-2 py-1 bg-slate-100 hover:bg-slate-200 dark:hover:bg-white/[0.04] text-slate-600 dark:text-zinc-400 rounded-lg text-xs font-medium transition inline-flex items-center gap-1 cursor-pointer"
                title="ភ្ជាប់តំណ PDF ចូលសៀវភៅនេះ"
              >
                <i class="fa-solid fa-plus text-[10px]"></i>
                <span>ដាក់ PDF</span>
              </button>
            </td>
            <td class="py-3 px-4 text-right space-x-1.5 whitespace-nowrap">
              <button 
                type="button"
                @click="openEditBookModal(b)"
                class="px-2 py-1 bg-slate-100 hover:bg-slate-200 dark:hover:bg-white/[0.04] text-slate-700 dark:text-zinc-300 rounded-lg text-xs font-medium transition cursor-pointer"
                title="កែសម្រួល"
              >
                ✏️
              </button>
              <button 
                v-if="b.available > 0"
                @click="quickBorrowForBook(b)" 
                class="px-2.5 py-1 bg-blue-50 text-blue-600 rounded-lg text-xs font-semibold hover:bg-blue-100 transition cursor-pointer"
              >
                ឱ្យខ្ចី &rarr;
              </button>
              <span v-else class="text-xs text-rose-500 font-medium">អស់ស្តុក</span>
            </td>
          </tr>
        </template>
      </DataTable>
    </div>

    <!-- TAB 4: Borrows Records -->
    <div v-else-if="activeTab === 'borrows'" class="space-y-4">
      <DataTable :loading="isLoading" :empty="filteredBorrows.length === 0" :colSpan="6" loadingText="កំពុងទាញយកកំណត់ត្រាខ្ចីសៀវភៅ...">
        <template #header>
          <tr>
            <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300">{{ $t('library.bookTitle') }}</th>
            <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300">{{ $t('library.borrower') }}</th>
            <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300">{{ $t('library.borrowDate') }}</th>
            <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300">{{ $t('library.dueDate') }}</th>
            <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300 text-center">{{ $t('common.status') }}</th>
            <th class="py-3 px-4 font-bold text-slate-700 dark:text-zinc-300 text-right">{{ $t('common.actions') }}</th>
          </tr>
        </template>

        <template #body>
          <tr v-if="filteredBorrows.length === 0">
            <td colspan="6" class="py-10 text-center text-slate-400 dark:text-zinc-500">{{ $t('common.noData') }}</td>
          </tr>
          <tr v-for="br in filteredBorrows" :key="br.id" class="hover:bg-slate-50/70 dark:hover:bg-white/[0.04] transition-colors">
            <td class="py-3 px-4 font-bold text-slate-900 dark:text-zinc-50">{{ br.book }}</td>
            <td class="py-3 px-4 font-semibold text-slate-800 dark:text-zinc-100">{{ br.student }}</td>
            <td class="py-3 px-4 text-slate-600 dark:text-zinc-400">{{ br.borrow_date }}</td>
            <td class="py-3 px-4 text-slate-600 dark:text-zinc-400">{{ br.due_date }}</td>
            <td class="py-3 px-4 text-center">
              <span :class="[
                'px-2.5 py-1 rounded-full text-[11px] font-bold',
                br.status === 'Returned' ? 'bg-emerald-100 text-emerald-700' : 
                (br.status === 'Overdue' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700')
              ]">
                {{ br.status === 'Returned' ? 'បានសងរួច' : (br.status === 'Overdue' ? 'ហួសកំណត់' : 'កំពុងខ្ចី') }}
              </span>
            </td>
            <td class="py-3 px-4 text-right space-x-1.5 whitespace-nowrap">
              <button 
                @click="openEditBorrowModal(br)"
                class="px-2.5 py-1 bg-slate-100 text-slate-700 dark:text-zinc-300 rounded-lg text-xs font-semibold hover:bg-slate-200 dark:hover:bg-white/[0.04] transition cursor-pointer"
                title="កែសម្រួលព័ត៌មាន ឬពន្យារពេលសង"
              >
                ✏️ កែប្រែ
              </button>
              <button 
                v-if="br.status !== 'Returned'" 
                @click="handleReturn(br)" 
                class="px-2.5 py-1 bg-emerald-50 text-emerald-700 rounded-lg text-xs font-bold hover:bg-emerald-100 transition cursor-pointer"
              >
                ✓ ទទួលសៀវភៅសង
              </button>
              <span v-else class="text-xs text-slate-400 dark:text-zinc-500">បានសងរួចរាល់</span>
            </td>
          </tr>
        </template>
      </DataTable>
    </div>

    <!-- MODAL 1: Add / Edit Textbook Modal -->
    <div v-if="showAddBookModal" class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-slate-900/60 backdrop-blur-sm overflow-y-auto">
      <div class="bg-white dark:bg-zinc-900/80 rounded-3xl w-full max-w-xl shadow-2xl border border-slate-100 dark:border-white/10 overflow-hidden animate-in fade-in zoom-in-95 duration-150 my-auto">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/70 dark:bg-white/[0.03]">
          <h3 class="font-bold text-slate-800 dark:text-zinc-100 text-base flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
            {{ bookForm.id ? '✏️ កែសម្រួលព័ត៌មានសៀវភៅពុម្ព' : '+ បន្ថែមសៀវភៅពុម្ពថ្មីចូលបណ្ណាល័យ' }}
          </h3>
          <button @click="showAddBookModal = false" class="text-slate-400 dark:text-zinc-500 hover:text-slate-600 dark:text-zinc-400 text-xl cursor-pointer">&times;</button>
        </div>

        <form @submit.prevent="submitAddBook" class="p-6 space-y-4 max-h-[80vh] overflow-y-auto custom-scrollbar">
          <!-- Title -->
          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">ចំណងជើងសៀវភៅ *</label>
            <input v-model="bookForm.title" type="text" required placeholder="ឧ. គណិតវិទ្យា ថ្នាក់ទី១១ (កម្រិតខ្ពស់)" class="w-full px-3 py-2 bg-slate-50 dark:bg-white/[0.03] border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
          </div>

          <!-- Grade & Subject -->
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">កម្រិតថ្នាក់ (Grade) *</label>
              <select v-model="bookForm.grade" required class="w-full px-3 py-2 bg-slate-50 dark:bg-white/[0.03] border border-slate-200 rounded-xl text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                <option value="7">ថ្នាក់ទី ៧ (Grade 7)</option>
                <option value="8">ថ្នាក់ទី ៨ (Grade 8)</option>
                <option value="9">ថ្នាក់ទី ៩ (Grade 9)</option>
                <option value="10">ថ្នាក់ទី ១០ (Grade 10)</option>
                <option value="11">ថ្នាក់ទី ១១ (Grade 11)</option>
                <option value="12">ថ្នាក់ទី ១២ (Grade 12)</option>
                <option value="science">វិទ្យាសាស្ត្រ (Bac II Science)</option>
                <option value="social">សង្គម (Bac II Social)</option>
                <option value="បាក់ឌុប">បាក់ឌុប (ទូទៅ)</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">មុខវិជ្ជាជាតិ (Subject) *</label>
              <select v-model="bookForm.course_subject_id" class="w-full px-3 py-2 bg-slate-50 dark:bg-white/[0.03] border border-slate-200 rounded-xl text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                <option :value="null">-- ជ្រើសរើសមុខវិជ្ជា --</option>
                <option v-for="s in subjectsList" :key="s.id" :value="s.id">{{ s.name }} ({{ s.code }})</option>
              </select>
            </div>
          </div>

          <!-- Level & Edition -->
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">កម្រិតសិក្សា (Level)</label>
              <select v-model="bookForm.level" class="w-full px-3 py-2 bg-slate-50 dark:bg-white/[0.03] border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                <option value="basic">កម្រិតមូលដ្ឋាន (Basic)</option>
                <option value="advanced">កម្រិតខ្ពស់ (Advanced)</option>
                <option value="general">ទូទៅ / ឯកសារយោង</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">ការបោះពុម្ព (Edition)</label>
              <input v-model="bookForm.edition" type="text" placeholder="ឧ. កំណែទម្រង់ថ្មី ២០២៤" class="w-full px-3 py-2 bg-slate-50 dark:bg-white/[0.03] border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
          </div>

          <!-- Author & ISBN -->
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">អ្នកនិពន្ធ / ចងក្រង *</label>
              <input v-model="bookForm.author" type="text" required placeholder="ឧ. ក្រសួងអប់រំ យុវជន និងកីឡា" class="w-full px-3 py-2 bg-slate-50 dark:bg-white/[0.03] border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">កូដ ISBN</label>
              <input v-model="bookForm.isbn" type="text" class="w-full px-3 py-2 bg-slate-50 dark:bg-white/[0.03] border border-slate-200 rounded-xl text-sm font-mono focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
          </div>

          <!-- Year & Quantity -->
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">ឆ្នាំបោះពុម្ព</label>
              <input v-model.number="bookForm.publication_year" type="number" placeholder="2024" class="w-full px-3 py-2 bg-slate-50 dark:bg-white/[0.03] border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">ចំនួនក្នុងស្តុក (ក្បាល)</label>
              <input v-model.number="bookForm.quantity" type="number" min="1" class="w-full px-3 py-2 bg-slate-50 dark:bg-white/[0.03] border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
          </div>

          <!-- External PDF URL with Auto-Extract -->
          <div class="p-3.5 bg-blue-50/70 rounded-2xl border border-blue-200/80 space-y-2.5">
            <div class="flex items-center justify-between">
              <label class="block text-xs font-bold text-slate-800 dark:text-zinc-100 flex items-center gap-1.5">
                <i class="fa-solid fa-file-pdf text-rose-500 text-sm"></i>
                <span>តំណភ្ជាប់ PDF សៀវភៅ (Auto-Extract MoEYS / Google Drive)</span>
              </label>
              <span v-if="isExtractingPdf" class="text-[11px] text-blue-700 font-bold flex items-center gap-1">
                <i class="fa-solid fa-spinner fa-spin"></i>
                <span>កំពុងស្រង់យកតំណ...</span>
              </span>
            </div>

            <div class="relative">
              <input 
                v-model="bookForm.external_pdf_url" 
                type="text" 
                @paste="handlePdfUrlPaste"
                @blur="handlePdfUrlBlur"
                placeholder="បិទភ្ជាប់ (Paste) តំណ MoEYS Google Sites ឬ Google Drive..." 
                class="w-full pl-8 pr-24 py-2 bg-white dark:bg-zinc-800/80 border border-slate-300 dark:border-white/10 rounded-xl text-xs font-mono focus:outline-none focus:ring-2 focus:ring-blue-500/20"
              >
              <i class="fa-solid fa-link absolute left-2.5 top-2.5 text-slate-400 dark:text-zinc-500 text-xs"></i>
              <button 
                type="button" 
                @click="extractPdfFromUrl(bookForm.external_pdf_url)" 
                :disabled="isExtractingPdf || !bookForm.external_pdf_url"
                class="absolute right-1 top-1 px-3 py-1 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-lg text-[11px] font-bold shadow-xs transition disabled:opacity-40 cursor-pointer"
              >
                ស្រង់តំណ
              </button>
            </div>

            <p v-if="pdfExtractMessage" class="text-[11px]" :class="pdfExtractMessage.includes('✓') ? 'text-emerald-700 font-medium' : 'text-slate-600 dark:text-zinc-400'">
              {{ pdfExtractMessage }}
            </p>

            <div class="flex items-center gap-3 pt-1 text-xs">
              <label class="flex items-center gap-1.5 cursor-pointer">
                <input v-model="bookForm.allow_download" type="checkbox" class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500">
                <span class="text-slate-700 dark:text-zinc-300 font-medium">អនុញ្ញាតឱ្យសិស្សទាញយក (Download PDF)</span>
              </label>
            </div>
          </div>

          <!-- Cover Image URL with Live Preview -->
          <div class="p-3.5 bg-amber-50/70 rounded-2xl border border-amber-200/80 space-y-2.5">
            <div class="flex items-center justify-between">
              <label class="block text-xs font-bold text-slate-800 dark:text-zinc-100 flex items-center gap-1.5">
                <i class="fa-solid fa-image text-amber-600 text-sm"></i>
                <span>តំណភ្ជាប់រូបរូបភាពសៀវភៅ (Cover Image URL)</span>
              </label>
              <span v-if="bookForm.cover_image_url" class="text-[11px] text-amber-700 font-bold flex items-center gap-1">
                <i class="fa-solid fa-check"></i>
                <span>មានតំណភ្ជាប់</span>
              </span>
            </div>

            <div class="relative">
              <input 
                v-model="bookForm.cover_image_url" 
                type="text" 
                placeholder="https://example.com/cover.jpg ឬ បានដាក់ថវិលប្រើ default cover" 
                class="w-full pl-8 pr-24 py-2 bg-white dark:bg-zinc-800/80 border border-slate-300 dark:border-white/10 rounded-xl text-xs font-mono focus:outline-none focus:ring-2 focus:ring-amber-500/20"
              >
              <i class="fa-solid fa-link absolute left-2.5 top-2.5 text-slate-400 dark:text-zinc-500 text-xs"></i>
            </div>

            <div class="flex items-center gap-3 pt-2">
              <div class="w-24 h-32 bg-slate-100 dark:bg-slate-800/50 rounded-xl border border-slate-200 dark:border-slate-700 flex items-center justify-center overflow-hidden relative group">
                <img 
                  v-if="bookForm.cover_image_url" 
                  :src="getCoverPreviewUrl(bookForm.cover_image_url)" 
                  alt="Cover preview"
                  class="w-full h-full object-cover opacity-100 transition-opacity duration-300"
                  @error="coverPreviewError = true"
                  @load="coverPreviewError = false"
                >
                <div v-else class="w-full h-full flex flex-col items-center justify-center text-slate-400 text-xs">
                  <i class="fa-solid fa-image text-2xl mb-1"></i>
                  <span>No preview</span>
                </div>
                <div v-if="coverPreviewError" class="absolute inset-0 bg-slate-100 dark:bg-slate-800/80 flex items-center justify-center text-slate-500 text-xs">
                  <i class="fa-solid fa-triangle-exclamation"></i> Invalid URL
                </div>
              </div>
              <p v-if="bookForm.cover_image_url" class="text-[11px] text-slate-500 dark:text-zinc-400 flex-1">
                រូបភាពនេះនឹងត្រូវបានបង្ហាញនៅលើកណូតសៀវភៅ។
              </p>
            </div>
          </div>

          <!-- Action buttons -->
          <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-3">
            <button 
              v-if="bookForm.id" 
              type="button" 
              @click="deleteBookById(bookForm.id)" 
              class="px-4 py-2 bg-rose-50 text-rose-600 hover:bg-rose-100 rounded-xl text-xs font-bold transition cursor-pointer"
            >
              🗑️ លុបសៀវភៅនេះ
            </button>
            <div class="flex items-center gap-2 ml-auto">
              <button 
                type="button" 
                @click="showAddBookModal = false" 
                class="px-4 py-2 bg-slate-100 hover:bg-slate-200 dark:hover:bg-white/[0.04] text-slate-700 dark:text-zinc-300 rounded-xl text-xs font-bold transition cursor-pointer"
              >
                បោះបង់
              </button>
              <button 
                type="submit" 
                :disabled="isSubmitting"
                class="px-5 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl text-xs font-bold shadow-sm transition disabled:opacity-50 cursor-pointer"
              >
                {{ isSubmitting ? 'កំពុងរក្សាទុក...' : (bookForm.id ? 'រក្សាទុកការកែប្រែ' : 'បញ្ចូលសៀវភៅ') }}
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- MODAL 2: Manage Subjects Modal (Admin) -->
    <div v-if="showManageSubjectsModal" class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-slate-900/60 backdrop-blur-sm overflow-y-auto">
      <div class="bg-white dark:bg-zinc-900/80 rounded-3xl w-full max-w-2xl shadow-2xl border border-slate-100 dark:border-white/10 overflow-hidden animate-in fade-in zoom-in-95 duration-150 my-auto">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/70 dark:bg-white/[0.03]">
          <h3 class="font-bold text-slate-800 dark:text-zinc-100 text-base flex items-center gap-2">
            <i class="fa-solid fa-graduation-cap text-indigo-600"></i>
            <span>គ្រប់គ្រងមុខវិជ្ជាសិក្សាជាតិ (MoEYS Subjects Management)</span>
          </h3>
          <button @click="showManageSubjectsModal = false" class="text-slate-400 dark:text-zinc-500 hover:text-slate-600 dark:text-zinc-400 text-xl cursor-pointer">&times;</button>
        </div>

        <div class="p-6 space-y-4 max-h-[80vh] overflow-y-auto custom-scrollbar">
          <!-- Add Subject Form -->
          <form @submit.prevent="submitSaveSubject" class="p-4 bg-slate-50 dark:bg-white/[0.03] rounded-2xl border border-slate-200 space-y-3">
            <h4 class="text-xs font-bold text-slate-700 dark:text-zinc-300">
              {{ editingSubject.id ? '✏️ កែប្រែមុខវិជ្ជា៖ ' + editingSubject.name : '+ បន្ថែមមុខវិជ្ជាថ្មី' }}
            </h4>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
              <div>
                <label class="block text-[11px] font-bold text-slate-600 dark:text-zinc-400 mb-0.5">ឈ្មោះមុខវិជ្ជា *</label>
                <input v-model="subjectForm.name" type="text" required placeholder="ឧ. ផែនដីវិទ្យា" class="w-full px-3 py-1.5 bg-white dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 rounded-xl text-xs focus:ring-2 focus:ring-blue-500/20">
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-600 dark:text-zinc-400 mb-0.5">កូដមុខវិជ្ជា *</label>
                <input v-model="subjectForm.code" type="text" required placeholder="ឧ. EES-01" class="w-full px-3 py-1.5 bg-white dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 rounded-xl text-xs font-mono focus:ring-2 focus:ring-blue-500/20">
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-600 dark:text-zinc-400 mb-0.5">កម្រិតថ្នាក់</label>
                <input v-model="subjectForm.grade_level" type="text" placeholder="7-12" class="w-full px-3 py-1.5 bg-white dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 rounded-xl text-xs focus:ring-2 focus:ring-blue-500/20">
              </div>
            </div>
            <div class="flex items-center justify-end gap-2 pt-1">
              <button 
                v-if="editingSubject.id" 
                type="button" 
                @click="resetSubjectForm" 
                class="px-3 py-1 bg-slate-200 hover:bg-slate-300 dark:hover:bg-white/[0.04] text-slate-700 dark:text-zinc-300 rounded-lg text-xs font-semibold"
              >
                បោះបង់កែប្រែ
              </button>
              <button 
                type="submit" 
                class="px-4 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-bold shadow-xs cursor-pointer"
              >
                {{ editingSubject.id ? 'រក្សាទុកការកែប្រែ' : '+ បន្ថែមមុខវិជ្ជា' }}
              </button>
            </div>
          </form>

          <!-- Subjects List Table -->
          <div class="border border-slate-200 rounded-2xl overflow-hidden">
            <table class="w-full text-left text-xs">
              <thead class="bg-slate-100 dark:bg-white/[0.08] text-slate-700 dark:text-zinc-300 font-bold">
                <tr>
                  <th class="py-2.5 px-3">កូដ</th>
                  <th class="py-2.5 px-3">ឈ្មោះមុខវិជ្ជា</th>
                  <th class="py-2.5 px-3 text-center">កម្រិត</th>
                  <th class="py-2.5 px-3 text-center">សៀវភៅ</th>
                  <th class="py-2.5 px-3 text-right">សកម្មភាព</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-white/[0.06]">
                <tr v-for="sub in subjectsList" :key="sub.id" class="hover:bg-slate-50 dark:hover:bg-white/[0.04]">
                  <td class="py-2.5 px-3 font-mono text-blue-700 font-bold">{{ sub.code }}</td>
                  <td class="py-2.5 px-3 font-semibold text-slate-800 dark:text-zinc-100">{{ sub.name }}</td>
                  <td class="py-2.5 px-3 text-center text-slate-500 dark:text-zinc-400">{{ sub.grade_level || '7-12' }}</td>
                  <td class="py-2.5 px-3 text-center font-bold text-slate-700 dark:text-zinc-300">{{ countForSubject(sub.id) }}</td>
                  <td class="py-2.5 px-3 text-right space-x-1.5">
                    <button 
                      type="button" 
                      @click="editSubjectItem(sub)" 
                      class="px-2 py-0.5 bg-slate-100 hover:bg-slate-200 dark:hover:bg-white/[0.04] text-slate-700 dark:text-zinc-300 rounded text-[11px] font-semibold cursor-pointer"
                    >
                      កែប្រែ
                    </button>
                    <button 
                      type="button" 
                      @click="deleteSubjectItem(sub.id, sub.name)" 
                      class="px-2 py-0.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded text-[11px] font-semibold cursor-pointer"
                    >
                      លុប
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- MODAL 3: Borrow Book Modal -->
    <div v-if="showBorrowModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
      <div class="bg-white dark:bg-zinc-900/80 rounded-2xl w-full max-w-lg shadow-2xl border border-slate-100 dark:border-white/10 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50 dark:bg-white/[0.03]">
          <h3 class="font-bold text-slate-800 dark:text-zinc-100 text-base flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
            + កត់ត្រាការឱ្យខ្ចីសៀវភៅ
          </h3>
          <button @click="showBorrowModal = false" class="text-slate-400 dark:text-zinc-500 hover:text-slate-600 dark:text-zinc-400 text-lg cursor-pointer">&times;</button>
        </div>

        <form @submit.prevent="submitBorrowBook" class="p-6 space-y-4">
          <!-- Book Selector with Combobox -->
          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">ជ្រើសរើសសៀវភៅ *</label>
            <div class="relative">
              <input 
                v-model="bookSearchQuery" 
                type="text" 
                placeholder="ស្វែងរកតាមចំណងជើងសៀវភៅ, ISBN..." 
                @focus="showBookSuggestions = true"
                class="w-full px-3 py-2 bg-slate-50 dark:bg-white/[0.03] border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20"
              />
              <div v-if="showBookSuggestions" class="absolute left-0 right-0 top-11 bg-white dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 rounded-xl shadow-lg z-30 max-h-48 overflow-y-auto custom-scrollbar">
                <div 
                  v-for="b in filteredBooksForBorrow" 
                  :key="b.id"
                  @click="selectBook(b)"
                  class="px-3 py-2 hover:bg-blue-50 text-xs cursor-pointer flex items-center justify-between"
                >
                  <span class="font-semibold text-slate-800 dark:text-zinc-100">{{ b.title }} (ថ្នាក់ទី {{ b.grade || '---' }})</span>
                  <span class="text-emerald-600 font-bold">នៅសល់ {{ b.available }} ក្បាល</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Student Selector with Combobox -->
          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">ជ្រើសរើសសិស្សខ្ចី *</label>
            <div class="relative">
              <input 
                v-model="studentSearchQuery" 
                type="text" 
                placeholder="ស្វែងរកតាមឈ្មោះសិស្ស, អត្តលេខ..." 
                @focus="showStudentSuggestions = true"
                class="w-full px-3 py-2 bg-slate-50 dark:bg-white/[0.03] border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20"
              />
              <div v-if="showStudentSuggestions" class="absolute left-0 right-0 top-11 bg-white dark:bg-zinc-800/80 border border-slate-200 dark:border-white/10 rounded-xl shadow-lg z-30 max-h-48 overflow-y-auto custom-scrollbar">
                <div 
                  v-for="s in filteredStudentsForBorrow" 
                  :key="s.id"
                  @click="selectStudent(s)"
                  class="px-3 py-2 hover:bg-blue-50 text-xs cursor-pointer flex items-center justify-between"
                >
                  <span class="font-semibold text-slate-800 dark:text-zinc-100">{{ s.name }}</span>
                  <span class="text-slate-400 dark:text-zinc-500 font-mono">{{ s.student_id_card }} (ថ្នាក់ {{ s.grade }})</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Dates -->
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">កាលបរិច្ឆេទខ្ចី *</label>
              <input v-model="borrowForm.borrow_date" type="date" required class="w-full px-3 py-2 bg-slate-50 dark:bg-white/[0.03] border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 mb-1">ថ្ងៃកំណត់សង *</label>
              <input v-model="borrowForm.due_date" type="date" required class="w-full px-3 py-2 bg-slate-50 dark:bg-white/[0.03] border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
          </div>

          <div class="pt-2 flex items-center justify-end gap-2">
            <button type="button" @click="showBorrowModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 dark:hover:bg-white/[0.04] text-slate-700 dark:text-zinc-300 rounded-xl text-xs font-bold">បោះបង់</button>
            <button type="submit" :disabled="isSubmitting" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-sm">
              {{ isSubmitting ? 'កំពុងកត់ត្រា...' : 'កត់ត្រាការឱ្យខ្ចី' }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- MODAL 4: Apple Books-Style Full-Screen PDF Reader Modal -->
    <Teleport to="body">
      <Transition name="apple-sheet">
        <div 
          v-if="showPdfReaderModal" 
          class="fixed inset-0 z-[9999] w-screen h-[100dvh] overflow-hidden bg-[#F5F5F7] dark:bg-[#1C1C1E] flex flex-col select-none"
        >
        <!-- Unified reader loading overlay (PDF.js / Google Viewer) -->
        <div
          v-if="readerLoading || readerError"
          class="absolute inset-0 z-[25] flex flex-col items-center justify-center gap-3 bg-[#F5F5F7]/85 dark:bg-[#1C1C1E]/85 backdrop-blur-sm px-6 text-center"
        >
          <template v-if="!readerError">
            <div class="w-10 h-10 rounded-full border-[3px] border-slate-300 dark:border-zinc-700 border-t-[#0071E3] animate-spin"></div>
            <p class="font-semibold text-zinc-900 dark:text-white text-sm leading-relaxed">កំពុងទាញយកសៀវភៅ...</p>
            <p class="text-xs text-zinc-500 dark:text-zinc-400 leading-relaxed max-w-xs">សូមរង់ចាំបន្តិច សៀវភៅកំពុងរៀបចំសម្រាប់អ្នក<span v-if="pdfJsProgress > 0 && pdfJsProgress < 100"> ({{ pdfJsProgress }}%)</span></p>
          </template>
          <template v-else>
            <div class="w-14 h-14 rounded-2xl bg-rose-50 dark:bg-rose-950/40 text-rose-500 dark:text-rose-400 flex items-center justify-center text-2xl">
              <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <p class="font-semibold text-zinc-900 dark:text-white text-sm leading-relaxed">មិនអាចផ្ទុកសៀវភៅបានទេ</p>
            <p class="text-xs text-zinc-500 dark:text-zinc-400 leading-relaxed max-w-xs">សូមព្យាយាមម្តងទៀត ឬបើកសៀវភៅក្នុង Browser ថ្មី។</p>
            <div class="flex flex-wrap items-center justify-center gap-2 mt-1">
              <button
                type="button"
                @click.stop="retryReader"
                class="px-4 py-2 bg-[#0071E3] hover:bg-blue-600 active:scale-95 text-white rounded-full text-xs font-semibold transition cursor-pointer shadow-xs inline-flex items-center gap-1.5"
              >
                <i class="fa-solid fa-rotate-right text-[10px]"></i>
                <span>ព្យាយាមម្តងទៀត</span>
              </button>
              <a
                :href="currentPdfViewUrl"
                target="_blank"
                rel="noopener noreferrer"
                @click.stop
                class="px-4 py-2 bg-zinc-900 dark:bg-white hover:opacity-90 active:scale-95 text-white dark:text-zinc-900 rounded-full text-xs font-semibold transition cursor-pointer inline-flex items-center gap-1.5"
              >
                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                <span>បើកក្នុង Browser ថ្មី</span>
              </a>
            </div>
          </template>
        </div>

        <!-- Slow-load hint card (overlay hidden after timeout; reader may still appear) -->
        <div
          v-if="readerTimedOut && !readerLoading && !readerError"
          class="absolute left-1/2 -translate-x-1/2 bottom-[calc(env(safe-area-inset-bottom)+64px)] z-[26] w-[min(92vw,420px)] bg-white/95 dark:bg-zinc-900/95 backdrop-blur-xl border border-black/10 dark:border-white/10 rounded-2xl shadow-2xl px-4 py-3 flex items-start gap-3"
          @click.stop
        >
          <div class="flex-1 min-w-0">
            <p class="text-xs font-semibold text-zinc-900 dark:text-white leading-relaxed">កំពុងផ្ទុកយឺតជាងធម្មតា</p>
            <p class="text-[11px] text-zinc-500 dark:text-zinc-400 leading-relaxed mt-0.5">សៀវភៅអាចនឹងបង្ហាញបន្តិចទៀត។ បើនៅតែមិនបង្ហាញ សូមព្យាយាមម្តងទៀត ឬបើកក្នុង Browser ថ្មី។</p>
            <div class="flex flex-wrap items-center gap-2 mt-2">
              <button type="button" @click.stop="retryReader" class="px-3 py-1.5 bg-[#0071E3] hover:bg-blue-600 active:scale-95 text-white rounded-full text-[11px] font-semibold transition cursor-pointer">ព្យាយាមម្តងទៀត</button>
              <a :href="currentPdfViewUrl" target="_blank" rel="noopener noreferrer" @click.stop class="px-3 py-1.5 bg-zinc-100 dark:bg-zinc-800 hover:bg-zinc-200 dark:hover:bg-zinc-700 active:scale-95 text-zinc-800 dark:text-zinc-100 rounded-full text-[11px] font-semibold transition cursor-pointer">បើកក្នុង Browser ថ្មី</a>
            </div>
          </div>
          <button type="button" @click.stop="readerTimedOut = false" class="w-7 h-7 rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-300 flex items-center justify-center text-xs shrink-0 cursor-pointer" title="បិទ">✕</button>
        </div>
        <!-- Translucent Apple-Style Floating Header -->
        <Transition name="apple-controls">
          <header 
            v-show="showControls"
            class="absolute top-0 inset-x-0 z-30 backdrop-blur-xl bg-white/80 dark:bg-zinc-900/80 border-b border-black/10 dark:border-white/10 pt-[env(safe-area-inset-top)] transition-all"
          >
            <div class="h-14 px-3.5 sm:px-5 flex items-center justify-between gap-3 max-w-6xl mx-auto">
              <!-- Left: Book Icon + Title -->
              <div class="flex items-center gap-2.5 min-w-0 flex-1">
                <span class="w-8 h-8 rounded-full bg-zinc-100/90 dark:bg-zinc-800/90 text-zinc-700 dark:text-zinc-200 flex items-center justify-center text-xs shrink-0">
                  <i class="fa-solid fa-book-open"></i>
                </span>
                <div class="min-w-0 flex-1">
                  <h3 class="font-semibold text-zinc-900 dark:text-zinc-100 text-sm truncate font-khmer leading-snug">
                    {{ currentPdfTitle }}
                  </h3>
                  <p v-if="currentBook?.grade" class="text-[11px] text-zinc-500 dark:text-zinc-400 truncate font-khmer">
                    ថ្នាក់ទី {{ currentBook.grade }}
                  </p>
                </div>
              </div>

              <!-- Right: Circular iOS-Style Icon Buttons -->
              <div class="flex items-center gap-2 shrink-0">
                <!-- Favorite Toggle -->
                <button 
                  type="button" 
                  @click.stop="toggleBookmark(currentBook?.id)"
                  class="w-9 h-9 rounded-full bg-zinc-100/90 dark:bg-zinc-800/90 hover:bg-zinc-200/80 dark:hover:bg-zinc-700/80 active:scale-95 transition flex items-center justify-center cursor-pointer"
                  :title="isBookmarked(currentBook?.id) ? 'ដកចំណាំ' : 'ចំណាំសៀវភៅនេះ'"
                >
                  <i :class="isBookmarked(currentBook?.id) ? 'fa-solid fa-star text-amber-500 text-sm' : 'fa-regular fa-star text-zinc-600 dark:text-zinc-300 text-sm'"></i>
                </button>

                <!-- Download / Save to Device -->
                <a 
                  v-if="currentBook?.allow_download !== false && currentPdfDownloadUrl"
                  :href="currentPdfDownloadUrl" 
                  target="_blank" 
                  download
                  @click.stop
                  class="w-9 h-9 rounded-full bg-zinc-100/90 dark:bg-zinc-800/90 hover:bg-zinc-200/80 dark:hover:bg-zinc-700/80 active:scale-95 transition flex items-center justify-center text-zinc-700 dark:text-zinc-100 cursor-pointer"
                  title="ទាញយក PDF ទុកក្នុងឧបករណ៍"
                >
                  <i class="fa-solid fa-download text-sm text-zinc-700 dark:text-zinc-100"></i>
                </a>

                <!-- Close Modal -->
                <button 
                  type="button" 
                  @click.stop="showPdfReaderModal = false" 
                  class="w-9 h-9 rounded-full bg-zinc-100/90 dark:bg-zinc-800/90 hover:bg-zinc-200/80 dark:hover:bg-zinc-700/80 active:scale-95 transition flex items-center justify-center text-zinc-700 dark:text-zinc-200 text-base font-medium cursor-pointer"
                  title="បិទផ្ទាំងអាន"
                >
                  ✕
                </button>
              </div>
            </div>
          </header>
        </Transition>

        <!-- Full-Screen Reader Canvas (Tap to toggle controls) -->
        <div 
          class="flex-1 w-full h-full min-w-0 min-h-0 relative overflow-hidden bg-[#F5F5F7] dark:bg-[#1C1C1E] flex flex-col"
          @click="showControls = !showControls"
        >
          <!-- 1. Interactive 2026 New Curriculum Reader (for Seavphev Siksa Books) -->
          <div v-if="isSeavphevBook" class="w-full h-full flex flex-col bg-[#F5F5F7] dark:bg-[#1C1C1E]">
            <!-- Lesson & Zoom Bar (offset below floating header when visible) -->
            <div 
              class="px-3 sm:px-5 py-2 bg-white/85 dark:bg-zinc-900/85 backdrop-blur-md border-b border-black/10 dark:border-white/10 flex items-center justify-between gap-2 flex-wrap shrink-0 transition-all duration-200"
              :class="showControls ? 'mt-[calc(3.5rem+env(safe-area-inset-top))]' : 'mt-[env(safe-area-inset-top)]'"
              @click.stop
            >
              <div class="flex items-center gap-2 flex-1 min-w-[200px]">
                <button 
                  type="button" 
                  @click="prevLesson" 
                  :disabled="selectedLessonIndex === 0"
                  class="w-8 h-8 rounded-full bg-zinc-100 dark:bg-zinc-800 hover:bg-zinc-200 dark:hover:bg-zinc-700 disabled:opacity-30 disabled:cursor-not-allowed flex items-center justify-center text-xs text-zinc-700 dark:text-zinc-200 transition active:scale-95"
                  title="មេរៀនមុន"
                >
                  <i class="fa-solid fa-chevron-left"></i>
                </button>

                <select 
                  v-model.number="selectedLessonIndex" 
                  class="flex-1 max-w-sm sm:max-w-md px-3 py-1.5 bg-zinc-100 dark:bg-zinc-800 border border-black/10 dark:border-white/10 rounded-xl text-xs font-semibold text-zinc-900 dark:text-zinc-100 focus:outline-none truncate font-khmer"
                >
                  <option 
                    v-for="(les, idx) in math11Lessons" 
                    :key="idx" 
                    :value="idx"
                  >
                    {{ les.chapter }} » {{ les.title }} ({{ les.count }} ទំព័រ)
                  </option>
                </select>

                <button 
                  type="button" 
                  @click="nextLesson" 
                  :disabled="selectedLessonIndex >= math11Lessons.length - 1"
                  class="w-8 h-8 rounded-full bg-zinc-100 dark:bg-zinc-800 hover:bg-zinc-200 dark:hover:bg-zinc-700 disabled:opacity-30 disabled:cursor-not-allowed flex items-center justify-center text-xs text-zinc-700 dark:text-zinc-200 transition active:scale-95"
                  title="មេរៀនបន្ទាប់"
                >
                  <i class="fa-solid fa-chevron-right"></i>
                </button>
              </div>

              <div class="flex items-center bg-zinc-100 dark:bg-zinc-800 rounded-full p-0.5 border border-black/5 dark:border-white/10">
                <button 
                  type="button" 
                  @click="seavphevZoom = Math.max(50, seavphevZoom - 15)" 
                  class="w-7 h-7 rounded-full flex items-center justify-center text-xs text-zinc-700 dark:text-zinc-200 hover:bg-white dark:hover:bg-zinc-700 cursor-pointer transition"
                  title="Zoom Out"
                >
                  <i class="fa-solid fa-minus"></i>
                </button>
                <span class="px-2 text-[11px] font-mono text-zinc-600 dark:text-zinc-300">{{ seavphevZoom }}%</span>
                <button 
                  type="button" 
                  @click="seavphevZoom = Math.min(150, seavphevZoom + 15)" 
                  class="w-7 h-7 rounded-full flex items-center justify-center text-xs text-zinc-700 dark:text-zinc-200 hover:bg-white dark:hover:bg-zinc-700 cursor-pointer transition"
                  title="Zoom In"
                >
                  <i class="fa-solid fa-plus"></i>
                </button>
              </div>
            </div>

            <!-- Page Image List Scroll Area -->
            <div class="flex-1 overflow-y-auto overflow-x-hidden p-3 sm:p-6 pb-24 flex flex-col items-center gap-6" style="-webkit-overflow-scrolling: touch;">
              <div 
                v-for="page in currentLessonPages" 
                :key="page.num" 
                class="transition-all duration-150 flex flex-col items-center"
                :style="{ width: `${seavphevZoom}%`, maxWidth: '1000px' }"
              >
                <div class="w-full bg-white dark:bg-zinc-900/80 rounded-2xl shadow-xs overflow-hidden border border-black/5 dark:border-white/10">
                  <img 
                    :src="page.src" 
                    :alt="page.alt" 
                    class="w-full h-auto block" 
                    loading="lazy" 
                  />
                </div>
                <div class="text-[11px] text-zinc-500 dark:text-zinc-400 font-medium py-1.5 flex items-center gap-1.5">
                  <span>{{ currentLesson.title }} • ទំព័រ {{ page.num }} / {{ currentLesson.count }}</span>
                </div>
              </div>

              <!-- End of Lesson Action Bar -->
              <div class="w-full max-w-md py-6 text-center space-y-3" @click.stop>
                <p class="text-xs text-zinc-500 dark:text-zinc-400">បានបញ្ចប់ {{ currentLesson.title }}</p>
                <button 
                  v-if="selectedLessonIndex < math11Lessons.length - 1"
                  type="button" 
                  @click="nextLesson" 
                  class="w-full py-3 px-4 bg-zinc-900 dark:bg-white text-white dark:text-zinc-900 rounded-2xl text-xs font-semibold transition flex items-center justify-center gap-2 shadow-sm active:scale-95 cursor-pointer"
                >
                  <span>បន្តទៅមេរៀនបន្ទាប់ ({{ math11Lessons[selectedLessonIndex + 1].title }})</span>
                  <i class="fa-solid fa-arrow-right"></i>
                </button>
              </div>
            </div>
          </div>

          <!-- 2. PDF.js Viewer (Direct PDF / same-origin, progressive rendering) -->
          <div
            v-else-if="usePdfJsViewer"
            class="flex-1 w-full h-full relative overflow-hidden bg-[#F5F5F7] dark:bg-[#1C1C1E]"
            :class="showControls ? 'pt-[calc(60px+env(safe-area-inset-top))]' : 'pt-[env(safe-area-inset-top)]'"
            style="width: 100%; height: 100%;"
          >
            <div ref="pdfJsScrollRef" class="h-full w-full overflow-y-auto overflow-x-hidden py-4" style="-webkit-overflow-scrolling: touch;">
              <div class="flex flex-col items-center gap-4 px-2 sm:px-4">
                <div
                  v-for="pg in pdfJsPages"
                  :key="pg.num"
                  class="flex justify-center"
                  :style="{ width: pdfZoom + '%' }"
                >
                  <div
                    :ref="(el) => setPdfCanvasRef(pg.num, el)"
                    class="pdfjs-page relative w-full bg-white shadow-sm overflow-hidden"
                    :style="{ aspectRatio: pg.aspect || '1 / 1.414', maxWidth: pdfZoom > 100 ? 'none' : '920px' }"
                  >
                    <canvas class="absolute inset-0 block h-full w-full"></canvas>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- 3. Standard Embeddable PDF/Google Drive viewer (Full-bleed, explicit 100% viewport sizing) -->
          <div 
            v-else-if="readerIframeUrl && !pdfJsAttempting" 
            class="flex-1 w-full h-full relative overflow-hidden bg-[#F5F5F7] dark:bg-[#1C1C1E]"
            :class="showControls ? 'pt-[calc(60px+env(safe-area-inset-top))]' : 'pt-[env(safe-area-inset-top)]'"
            style="width: 100%; height: 100%;"
          >
            <iframe 
              :key="'reader-' + readerNonce"
              :src="readerIframeUrl" 
              @load="onReaderIframeLoad"
              class="w-full h-full flex-1 block border-0 bg-[#F5F5F7] dark:bg-[#1C1C1E]" 
              allow="autoplay; fullscreen"
              style="width: 100vw; height: 100%; max-width: 100%; border: none; display: block; -webkit-overflow-scrolling: touch; touch-action: auto;"
            ></iframe>
          </div>

          <!-- 4. External webpage / non-embeddable URL fallback -->
          <div 
            v-else-if="currentPdfUrl && !pdfJsAttempting"
            class="w-full h-full flex flex-col items-center justify-center gap-6 p-8 text-center bg-[#F5F5F7] dark:bg-[#1C1C1E]"
            @click.stop
          >
            <div class="w-20 h-20 bg-white dark:bg-zinc-800 rounded-3xl flex items-center justify-center shadow-sm border border-black/5 dark:border-white/10">
              <i class="fa-solid fa-book-open text-3xl text-zinc-700 dark:text-zinc-200"></i>
            </div>
            <div class="space-y-2">
              <h3 class="text-zinc-900 dark:text-white font-bold text-lg font-khmer">{{ currentPdfTitle }}</h3>
              <p class="text-zinc-500 dark:text-zinc-400 text-sm max-w-xs font-khmer">
                សៀវភៅនេះមានលក្ខណៈ Interactive Viewer។<br>ត្រូវបើកក្នុង Browser Tab ថ្មី ដើម្បីអាន។
              </p>
            </div>
            <a 
              :href="currentPdfUrl" 
              target="_blank" 
              rel="noopener noreferrer"
              class="inline-flex items-center gap-2.5 px-6 py-3 bg-zinc-900 dark:bg-white text-white dark:text-zinc-900 rounded-full font-semibold text-sm transition shadow-sm active:scale-95 cursor-pointer"
            >
              <i class="fa-solid fa-arrow-up-right-from-square"></i>
              បើកអានក្នុង Browser ថ្មី
            </a>
          </div>
        </div>

        <!-- Subtle Toggle Controls Button (Always reachable even over iframe) -->
        <button
          type="button"
          @click.stop="showControls = !showControls"
          class="fixed right-4 bottom-[calc(env(safe-area-inset-bottom)+16px)] z-30 w-9 h-9 rounded-full backdrop-blur-xl bg-zinc-900/65 text-white/90 hover:bg-zinc-900/85 dark:hover:bg-white/[0.04] active:scale-95 transition shadow-lg flex items-center justify-center cursor-pointer"
          :title="showControls ? 'លាក់របារឧបករណ៍' : 'បង្ហាញរបារឧបករណ៍'"
        >
          <i :class="showControls ? 'fa-solid fa-eye-slash text-xs' : 'fa-solid fa-eye text-xs'"></i>
        </button>

        <!-- Minimal Floating Bottom Pill (Only for non-Google-Drive readers where page count is known) -->
        <Transition name="apple-controls">
          <div 
            v-if="isSeavphevBook || usePdfJsViewer || currentBook?.total_pages"
            v-show="showControls"
            @click.stop
            class="fixed left-1/2 -translate-x-1/2 bottom-[calc(env(safe-area-inset-bottom)+16px)] z-30 backdrop-blur-xl bg-zinc-900/75 text-white rounded-full px-4 py-1.5 shadow-lg flex items-center gap-3 text-xs font-medium whitespace-nowrap"
          >
            <button 
              type="button" 
              @click="onReaderPrevPage"
              :disabled="isSeavphevBook ? selectedLessonIndex === 0 : currentPageInput <= 1"
              class="w-6 h-6 rounded-full hover:bg-white dark:hover:bg-white/[0.08]/15 disabled:opacity-35 flex items-center justify-center transition active:scale-90 cursor-pointer"
              title="មុន"
            >
              <i class="fa-solid fa-chevron-left text-[10px]"></i>
            </button>

            <span class="tabular-nums tracking-tight font-khmer">
              <template v-if="isSeavphevBook && currentLesson">
                មេរៀន {{ selectedLessonIndex + 1 }} / {{ math11Lessons.length }}
              </template>
              <template v-else>
                Page {{ currentPageInput }} / {{ usePdfJsViewer ? pdfJsNumPages : (currentBook?.total_pages || '—') }}
              </template>
            </span>

            <template v-if="usePdfJsViewer">
              <button
                type="button"
                @click.stop="pdfZoom = Math.max(60, pdfZoom - 15)"
                class="w-6 h-6 rounded-full hover:bg-white dark:hover:bg-white/[0.08]/15 flex items-center justify-center transition active:scale-90 cursor-pointer"
                title="បង្រួម"
              >
                <i class="fa-solid fa-minus text-[10px]"></i>
              </button>
              <span class="tabular-nums">{{ pdfZoom }}%</span>
              <button
                type="button"
                @click.stop="pdfZoom = Math.min(200, pdfZoom + 15)"
                class="w-6 h-6 rounded-full hover:bg-white dark:hover:bg-white/[0.08]/15 flex items-center justify-center transition active:scale-90 cursor-pointer"
                title="ពង្រីក"
              >
                <i class="fa-solid fa-plus text-[10px]"></i>
              </button>
            </template>

            <button 
              type="button" 
              @click="onReaderNextPage"
              :disabled="isSeavphevBook ? selectedLessonIndex >= math11Lessons.length - 1 : (usePdfJsViewer ? currentPageInput >= pdfJsNumPages : false)"
              class="w-6 h-6 rounded-full hover:bg-white dark:hover:bg-white/[0.08]/15 disabled:opacity-35 flex items-center justify-center transition active:scale-90 cursor-pointer"
              title="បន្ទាប់"
            >
              <i class="fa-solid fa-chevron-right text-[10px]"></i>
            </button>
          </div>
        </Transition>
        </div>
      </Transition>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onActivated, onUnmounted, nextTick, watch } from 'vue';
import { useRoute } from 'vue-router';
import { useI18n } from 'vue-i18n';
import axios from 'axios';
import PageHeader from '../components/PageHeader.vue';
import TabNav from '../components/TabNav.vue';
import StatCard from '../components/StatCard.vue';
import FilterBar from '../components/FilterBar.vue';
import DataTable from '../components/DataTable.vue';

const { t } = useI18n();
const route = useRoute();

// Current User & Role Permissions
const currentUser = ref(window.__INITIAL_USER__ || {});
const userRole = computed(() => {
  const r = (currentUser.value?.role || '').toLowerCase();
  if (r.includes('admin')) return 'admin';
  if (r.includes('teacher') || r.includes('គ្រូ')) return 'teacher';
  return 'student';
});

const isAdmin = computed(() => userRole.value === 'admin');
const isTeacher = computed(() => userRole.value === 'teacher');
const isStudent = computed(() => userRole.value === 'student');
const canManageLibrary = computed(() => isAdmin.value);
const canBorrow = computed(() => isAdmin.value || isTeacher.value);

const activeTab = ref('elibrary');

const availableTabs = computed(() => {
  const tabs = [
    { id: 'elibrary', label: `📖 បណ្ណាល័យឌីជីថល ថ្នាក់ទី៧-១២ (${stats.value.digital_books || eLibraryBooks.value.length})` }
  ];
  if (isAdmin.value) {
    tabs.push({ id: 'analytics', label: `📊 ស្ថិតិ & ផ្ទាំងគ្រប់គ្រង (${stats.value.digital_books || eLibraryBooks.value.length})` });
  }
  if (canBorrow.value) {
    tabs.push({ id: 'books', label: `កាតាឡុកសៀវភៅក្នុងស្តុក (${booksList.value.length})` });
    tabs.push({ id: 'borrows', label: `កំណត់ត្រាខ្ចី-សង (${borrowsList.value.length})` });
  }
  return tabs;
});

// Helper to extract grade number (7 to 12) from student's grade/class (e.g., '7A' -> '7')
const extractStudentGradeNumber = (str) => {
  if (!str) return '';
  const match = String(str).match(/\d+/);
  if (match) {
    const num = match[0];
    if (['7', '8', '9', '10', '11', '12'].includes(num)) {
      return num;
    }
  }
  const khmerMap = { '៧': '7', '៨': '8', '៩': '9', '១០': '10', '១១': '11', '១២': '12' };
  for (const [k, v] of Object.entries(khmerMap)) {
    if (String(str).includes(k)) return v;
  }
  return '';
};

// Automatically pre-select the student's grade level (e.g. '7' for Grade 7 student)
const getDefaultStudentGrade = () => {
  if (!isStudent.value) return '';
  const gStr = currentUser.value?.student_grade || currentUser.value?.grade || currentUser.value?.class_name;
  const num = extractStudentGradeNumber(gStr);
  return num || '7';
};

const searchQuery = ref('');
// Default to all grades ('') so that the user sees all books initially unless a query param is explicitly passed
const selectedGrade = ref(route?.query?.grade ? String(route.query.grade) : '');
const selectedSubjectId = ref('');
const selectedLevel = ref('');
const subFilter = ref('all'); // all, bookmarks, recent
const showFilterDrawer = ref(false);

// Filter drawer state helpers
const hasActiveFilters = computed(() => {
  return selectedGrade.value !== '' || 
         selectedSubjectId.value !== '' || 
         selectedLevel.value !== '' ||
         subFilter.value !== 'all';
});

const activeFilterCount = computed(() => {
  let count = 0;
  if (selectedGrade.value !== '') count++;
  if (selectedSubjectId.value !== '') count++;
  if (selectedLevel.value !== '') count++;
  if (subFilter.value !== 'all') count++;
  return count;
});

// Instant SWR Cache Hydration: Render books and subjects immediately on page visit with 0.00s delay!
let initialCachedLib = null;
try {
  const raw = localStorage.getItem('pdt_library_cache_v5');
  if (raw) initialCachedLib = JSON.parse(raw);
} catch (e) {}

const hasInstantCache = Boolean(initialCachedLib?.books && initialCachedLib.books.length > 0);
const isLoading = ref(false); // manage-data (physical books / borrows tabs) loading flag

const stats = ref(initialCachedLib?.stats || {
  total: 0,
  available: 0,
  borrows: 0,
  overdue: 0,
  digital_books: 0,
  total_subjects: 0,
  broken_links: 0,
  books_by_grade: {},
});

const booksList = ref(hasInstantCache ? initialCachedLib.books : []);
const subjectsList = ref(initialCachedLib?.subjects || []);
const borrowsList = ref([]);
const categoriesList = ref(initialCachedLib?.categories || []);
const studentsList = ref([]);

// --- Paginated E-Library: server-side search/filter + infinite scroll + SWR page cache ---
const ELIB_PER_PAGE = 30;
const elibraryBooks = ref([]);
const elibraryPagination = ref(null);
const elibraryFacets = ref(null);
const isLoadingElibrary = ref(false);
const isLoadingMore = ref(false);
const elibraryError = ref(false);
const manageLoaded = ref(false);
const debouncedSearch = ref('');
const elibrarySentinelRef = ref(null);
const paginationTotal = computed(() => elibraryPagination.value?.total ?? elibraryBooks.value.length);
const hasMoreElibrary = computed(() => !!elibraryPagination.value && elibraryPagination.value.current_page < elibraryPagination.value.last_page);
let elibrarySeq = 0;
const elibraryLoadedKey = ref('');
let elibraryErrorStage = '';
let elibraryAbortCtrl = null;
let searchDebounceTimer = null;
let sentinelObserver = null;

const PAGE_CACHE_KEY = 'pdt_library_pagecache_v6';
const PAGE_CACHE_MAX_AGE = 7 * 24 * 60 * 60 * 1000;

const elibraryFilterKey = () => JSON.stringify({
  g: normalizeGrade(selectedGrade.value),
  s: String(selectedSubjectId.value || ''),
  l: selectedLevel.value || '',
  sf: subFilter.value,
  q: debouncedSearch.value.trim(),
  ids: subFilter.value === 'bookmarks' ? bookmarkedIds.value.join(',')
    : (subFilter.value === 'recent' ? recentlyViewedIds.value.join(',') : ''),
});

const readElibraryPageCache = (key) => {
  try {
    const raw = localStorage.getItem(PAGE_CACHE_KEY);
    if (!raw) return null;
    const parsed = JSON.parse(raw);
    if (!parsed || parsed.key !== key || !Array.isArray(parsed.books)) return null;
    if (Date.now() - (Number(parsed.savedAt) || 0) > PAGE_CACHE_MAX_AGE) {
      localStorage.removeItem(PAGE_CACHE_KEY);
      return null;
    }
    return parsed;
  } catch (e) {
    try { localStorage.removeItem(PAGE_CACHE_KEY); } catch (_) {}
    return null;
  }
};

const writeElibraryPageCache = () => {
  try {
    localStorage.setItem(PAGE_CACHE_KEY, JSON.stringify({
      key: elibraryFilterKey(),
      books: elibraryBooks.value,
      pagination: elibraryPagination.value,
      facets: elibraryFacets.value,
      subjects: subjectsList.value,
      categories: categoriesList.value,
      stats: stats.value,
      savedAt: Date.now(),
    }));
  } catch (e) {
    try { localStorage.removeItem(PAGE_CACHE_KEY); } catch (_) {}
  }
};

// LocalStorage Reading Memory
const bookmarkedIds = ref([]);
const recentlyViewedIds = ref([]);
const readingPagesMap = ref({});

// Load user bookmarks & reading progress from localStorage + Instant SWR Cache
const loadLocalStorageData = () => {
  try {
    const savedBookmarks = localStorage.getItem('pdt_library_bookmarks');
    if (savedBookmarks) bookmarkedIds.value = JSON.parse(savedBookmarks);

    const savedRecent = localStorage.getItem('pdt_library_recent');
    if (savedRecent) recentlyViewedIds.value = JSON.parse(savedRecent);

    const savedPages = localStorage.getItem('pdt_library_pages');
    if (savedPages) readingPagesMap.value = JSON.parse(savedPages);

    // Instant paint: SWR page cache (v6) for current filters; background fetch revalidates.
    const cachedPage = readElibraryPageCache(elibraryFilterKey());
    if (cachedPage && cachedPage.books.length > 0) {
      elibraryBooks.value = cachedPage.books;
      elibraryPagination.value = cachedPage.pagination || null;
      elibraryFacets.value = cachedPage.facets || null;
      if (cachedPage.subjects && cachedPage.subjects.length > 0) subjectsList.value = cachedPage.subjects;
      if (cachedPage.categories && cachedPage.categories.length > 0) categoriesList.value = cachedPage.categories;
      if (cachedPage.stats) stats.value = { ...stats.value, ...cachedPage.stats };
    } else if (initialCachedLib && initialCachedLib.books && initialCachedLib.books.length > 0) {
      // Legacy v5 cache: seed subjects/categories/stats already done at ref init;
      // seed first page of digital books so first paint is instant, then revalidate.
      elibraryBooks.value = initialCachedLib.books
        .filter(b => b.external_pdf_url && String(b.external_pdf_url).trim() !== '')
        .slice(0, ELIB_PER_PAGE);
    }
  } catch (e) {
    console.error('Failed to load localStorage data:', e);
  }
};

const toggleBookmark = (bookId) => {
  if (!bookId) return;
  const idx = bookmarkedIds.value.indexOf(bookId);
  if (idx > -1) {
    bookmarkedIds.value.splice(idx, 1);
  } else {
    bookmarkedIds.value.push(bookId);
  }
  try {
    localStorage.setItem('pdt_library_bookmarks', JSON.stringify(bookmarkedIds.value));
  } catch (e) {}
};

const isBookmarked = (bookId) => bookmarkedIds.value.includes(bookId);

const recordRecentlyViewed = (bookId) => {
  if (!bookId) return;
  recentlyViewedIds.value = [bookId, ...recentlyViewedIds.value.filter(id => id !== bookId)].slice(0, 20);
  try {
    localStorage.setItem('pdt_library_recent', JSON.stringify(recentlyViewedIds.value));
  } catch (e) {}
};

const getLastPage = (bookId) => readingPagesMap.value[bookId] || null;

// Modal States
const showAddBookModal = ref(false);
const showManageSubjectsModal = ref(false);
const showBorrowModal = ref(false);
const showEditBorrowModal = ref(false);
const showPdfReaderModal = ref(false);
const readerLoading = ref(false);
const readerError = ref(false);
const readerTimedOut = ref(false);
const readerNonce = ref(0);
const pdfJsAttempting = ref(false);
const usePdfJsViewer = ref(false);
const pdfJsScrollRef = ref(null);
const pdfJsPages = ref([]);
const pdfJsNumPages = ref(0);
const pdfJsProgress = ref(0);
const pdfZoom = ref(100);
let readerOpenedAt = 0;
let readerTimeoutId = null;
let pdfJsLoadId = 0;
let pdfJsDoc = null;
let pdfJsLib = null;
let pdfJsObserver = null;
let pdfJsFailedForUrl = '';
const pdfCanvasEls = new Map();
const pdfRenderedPages = new Set();
let readerHostsWarmed = false;
const showControls = ref(true);
const currentBook = ref(null);
const currentPdfUrl = ref('');
const currentPdfTitle = ref('');
const currentPageInput = ref(1);
const pageSavedMessage = ref('');
const isExtractingPdf = ref(false);
const extractedPdfLinks = ref([]);
const pdfExtractMessage = ref('');
const isSubmitting = ref(false);

const bookForm = ref({
  id: null,
  title: '',
  author: '',
  isbn: '',
  grade: '11',
  course_subject_id: null,
  level: 'basic',
  edition: 'បោះពុម្ពលើកទី១',
  publication_year: 2024,
  book_category_id: null,
  quantity: 10,
  publisher: 'ក្រសួងអប់រំ យុវជន និងកីឡា',
  external_pdf_url: '',
  cover_image_url: '',
  allow_download: true,
  is_broken_link: false,
});

const coverPreviewError = ref(false);

watch(() => bookForm.value.cover_image_url, () => {
  coverPreviewError.value = false;
});

const subjectForm = ref({
  id: null,
  name: '',
  code: '',
  grade_level: '7-12',
  description: '',
});
const editingSubject = ref({ id: null });

const borrowForm = ref({
  book_id: '',
  student_id: '',
  borrow_date: new Date().toISOString().slice(0, 10),
  due_date: new Date(Date.now() + 14 * 86400000).toISOString().slice(0, 10),
});

// Searchable Comboboxes
const bookSearchQuery = ref('');
const showBookSuggestions = ref(false);
const studentSearchQuery = ref('');
const showStudentSuggestions = ref(false);

// Filter and Computed Logic
const normalizeGrade = (g) => {
  if (!g) return '';
  const s = String(g).trim();
  const map = { '៧': '7', '៨': '8', '៩': '9', '១០': '10', '១១': '11', '១២': '12' };
  return map[s] || s;
};

const isLitBook = (b) => {
  if (!b) return false;
  return b.grade === 'ទូទៅ' || b.level === 'អក្សរសិល្ប៍' || (b.subject_name && b.subject_name.includes('អក្សរសិល្ប៍')) || (b.subject_code && b.subject_code === 'LIT-01') || (b.name && b.name.includes('អក្សរសិល្ប៍')) || (b.code && b.code === 'LIT-01');
};

const isBaciiStream = (book, targetStream) => {
  if (!book) return false;
  const g = normalizeGrade(book.grade);
  // Direct science/social grade match
  if (g === 'science') return targetStream === 'science';
  if (g === 'social') return targetStream === 'social';
  // Only BacII exams
  if (g !== 'បាក់ឌុប') return false;

  // First priority: explicit stream field
  if (book.stream === 'science' || book.stream === 'social') {
    return book.stream === targetStream;
  }

  const title = book.title || '';
  const subject = book.subject_name || book.subject || '';

  // Second priority: title contains សង្គម → social; វិទ្យាសាស្ត្រ (without សង្គម) → science
  if (title.includes('សង្គម')) {
    return targetStream === 'social';
  }
  if (title.includes('វិទ្យាសាស្ត្រ') && !title.includes('សង្គម')) {
    return targetStream === 'science';
  }

  // Third priority: fallback by subject
  const scienceSubjects = ['រូបវិទ្យា', 'គីមីវិទ្យា', 'ជីវវិទ្យា', 'ផែនដី និងបរិស្ថានវិទ្យា'];
  const socialSubjects = ['ប្រវត្តិវិទ្យា', 'ភូមិវិទ្យា', 'សីលធម៌-ពលរដ្ឋវិជ្ជា'];

  if (scienceSubjects.includes(subject)) return targetStream === 'science';
  if (socialSubjects.includes(subject)) return targetStream === 'social';

  return false;
};

const CANONICAL_SUBJECT_ORDER = {
  'LIT-01': 1,
  'អក្សរសិល្ប៍': 1,
  'KHM-01': 2,
  'អក្សរសាស្ត្រខ្មែរ': 2,
  'MTH-01': 3,
  'គណិតវិទ្យា': 3,
  'PHY-01': 4,
  'រូបវិទ្យា': 4,
  'CHM-01': 5,
  'គីមីវិទ្យា': 5,
  'BIO-01': 6,
  'ជីវវិទ្យា': 6,
  'EES-01': 7,
  'ផែនដី និងបរិស្ថានវិទ្យា': 7,
  'HIS-01': 8,
  'ប្រវត្តិវិទ្យា': 8,
  'GEO-01': 9,
  'ភូមិវិទ្យា': 9,
  'ETH-01': 10,
  'សីលធម៌-ពលរដ្ឋវិជ្ជា': 10,
  'ENG-01': 11,
  'ភាសាអង់គ្លេស': 11,
  'ICT-01': 12,
  'ព័ត៌មានវិទ្យា (ICT & Coding)': 12,
  'SPO-01': 13,
  'អប់រំកាយ និងកីឡា': 13,
};

const getSubjectSortPriority = (item) => {
  if (!item) return 99;
  if (isLitBook(item)) return 1;
  const code = item.code || item.subject_code || '';
  const name = item.name || item.subject_name || '';
  if (CANONICAL_SUBJECT_ORDER[code]) return CANONICAL_SUBJECT_ORDER[code];
  if (CANONICAL_SUBJECT_ORDER[name]) return CANONICAL_SUBJECT_ORDER[name];
  if (name.includes('អក្សរសិល្ប៍') || name.includes('សិល្ប៍')) return 1;
  if (name.includes('ខ្មែរ') || name.includes('អក្សរសាស្ត្រ')) return 2;
  if (name.includes('គណិត')) return 3;
  if (name.includes('រូប')) return 4;
  if (name.includes('គីមី')) return 5;
  if (name.includes('ជីវ')) return 6;
  if (name.includes('ផែនដី')) return 7;
  if (name.includes('ប្រវត្តិ')) return 8;
  if (name.includes('ភូមិ')) return 9;
  if (name.includes('សីលធម៌') || name.includes('សេដ្ឋកិច្ច')) return 10;
  if (name.includes('អង់គ្លេស') || (typeof name === 'string' && name.toLowerCase().includes('english'))) return 11;
  if (name.includes('ព័ត៌មានវិទ្យា') || (typeof name === 'string' && name.toLowerCase().includes('ict'))) return 12;
  if (name.includes('អប់រំកាយ') || name.includes('កីឡា')) return 13;
  return 99;
};

const getGradeSortPriority = (grade) => {
  const g = normalizeBookGrade(grade);
  const map = { '7': 7, '8': 8, '9': 9, '10': 10, '11': 11, '12': 12, 'science': 13, 'social': 13, 'បាក់ឌុប': 13, 'ទូទៅ': 14 };
  return map[g] || 99;
};

const sortBooksCanonically = (books) => {
  return [...books].sort((a, b) => {
    // When a specific subject filter is selected, books share subject, so sort primarily by grade
    if (selectedSubjectId.value) {
      const gDiff = getGradeSortPriority(getBookGradeRaw(a)) - getGradeSortPriority(getBookGradeRaw(b));
      if (gDiff !== 0) return gDiff;
      return (a.title || '').localeCompare(b.title || '', 'km');
    }

    // Default & Grade view: group strictly by Subject first (MoEYS canonical priority)
    const sDiff = getSubjectSortPriority(a) - getSubjectSortPriority(b);
    if (sDiff !== 0) return sDiff;

    // Within same subject: sort by Grade (7 -> 12 -> BacII -> ទូទៅ) using raw grade
    const gDiff = getGradeSortPriority(getBookGradeRaw(a)) - getGradeSortPriority(getBookGradeRaw(b));
    if (gDiff !== 0) return gDiff;

    // Finally by Khmer title
    return (a.title || '').localeCompare(b.title || '', 'km');
  });
};

const eLibraryBooks = computed(() => elibraryBooks.value); // paginated (server-filtered) digital books

const brokenBooks = computed(() => {
  return booksList.value.filter(b => b.is_broken_link || !b.external_pdf_url);
});

const mostViewedBooks = computed(() => {
  return [...booksList.value]
    .filter(b => b.external_pdf_url)
    .sort((a, b) => (b.views_count || 0) - (a.views_count || 0))
    .slice(0, 8);
});

const getSubjectName = (subjectId) => {
  const s = subjectsList.value.find(sub => String(sub.id) === String(subjectId));
  return s ? s.name : '';
};

const isLiteratureSubject = (subjId) => {
  if (!subjId) return false;
  const s = subjectsList.value.find(sub => String(sub.id) === String(subjId));
  return s ? (s.name === 'អក្សរសិល្ប៍' || s.code === 'LIT-01') : false;
};

const gradeKeyFromSelected = (g) => {
  if (g === 'bacii_science') return 'science';
  if (g === 'bacii_social') return 'social';
  if (g === 'បាក់ឌុប') return 'បាក់ឌុប';
  if (!g) return '';
  return normalizeGrade(g);
};

// Canonicalize a book's raw grade identifier (science/bacii_science -> science,
// social/bacii_social -> social). Uses the persisted raw grade (grade_value),
// NOT the display-mapped grade (which renders BacII books as បាក់ឌុប/ទូទៅ).
const normalizeBookGrade = (g) => {
  const v = String(g ?? '').trim();
  if (v === 'bacii_science') return 'science';
  if (v === 'bacii_social') return 'social';
  if (!v) return '';
  return normalizeGrade(v);
};

const getBookGradeRaw = (b) => b.grade_value ?? b.grade;

const getGradePill = (b) => {
  const raw = getBookGradeRaw(b);
  const canon = normalizeBookGrade(raw);
  if (isLitBook(b) || canon === 'ទូទៅ') return 'ទូទៅ';
  if (canon === 'science' || canon === 'social' || raw === 'បាក់ឌុប' || canon === 'bacii_science' || canon === 'bacii_social') return '★ បាក់ឌុប';
  return 'ថ្នាក់ ' + (raw || '11');
};

const scienceExamCount = computed(() => {
  const f = elibraryFacets.value;
  if (f && f.by_grade) return f.by_grade['science'] ?? 0;
  return eLibraryBooks.value.filter(b => normalizeBookGrade(getBookGradeRaw(b)) === 'science').length;
});

const socialExamCount = computed(() => {
  const f = elibraryFacets.value;
  if (f && f.by_grade) return f.by_grade['social'] ?? 0;
  return eLibraryBooks.value.filter(b => normalizeBookGrade(getBookGradeRaw(b)) === 'social').length;
});

const countForGrade = (grade) => {
  if (grade === 'bacii_science') return scienceExamCount.value;
  if (grade === 'bacii_social') return socialExamCount.value;
  const f = elibraryFacets.value;
  if (f && f.by_grade) {
    if (!grade) return f.total ?? 0;
    return f.by_grade[normalizeGrade(grade)] ?? 0;
  }
  const target = normalizeGrade(grade);
  if (!grade) return eLibraryBooks.value.length;
  return eLibraryBooks.value.filter(b => normalizeGrade(b.grade) === target).length;
};

const countForSubject = (subjectId) => {
  const f = elibraryFacets.value;
  const effectiveGrade = gradeKeyFromSelected(selectedGrade.value);
  if (f && f.by_subject) {
    if (effectiveGrade === '') {
      return f.by_subject?.[subjectId] ?? 0;
    }
    return f.by_grade_subject?.[`${effectiveGrade}|${subjectId}`] ?? 0;
  }
  const subName = getSubjectName(subjectId);
  const matchesSub = (b) => (
    String(b.course_subject_id) === String(subjectId) ||
    (subName && b.subject_name === subName) ||
    (b.id === 997 && (subName.includes('ជីវ') || subName.includes('រូប') || subName.includes('ប្រវត្តិ')))
  );
  if (effectiveGrade === '') {
    return eLibraryBooks.value.filter(matchesSub).length;
  }
  return eLibraryBooks.value.filter(b => normalizeGrade(b.grade) === effectiveGrade && matchesSub(b)).length;
};


// Sort subjects according to MoEYS national curriculum canonical order
const sortedSubjectsList = computed(() => {
  return [...subjectsList.value].sort((a, b) => {
    return getSubjectSortPriority(a) - getSubjectSortPriority(b);
  });
});

const getCoverPreviewUrl = (url) => {
  if (!url) return '';
  const u = String(url).trim();
  // Google Drive sharing link → convert to thumbnail URL
  if (u.includes('drive.google.com')) {
    let fileId = null;
    const m1 = u.match(/drive\.google\.com.*\/d\/([a-zA-Z0-9_-]{20,})/);
    if (m1) fileId = m1[1];
    else {
      const m2 = u.match(/id=([a-zA-Z0-9_-]{20,})/);
      if (m2) fileId = m2[1];
    }
    if (fileId) {
      return `https://drive.google.com/thumbnail?id=${fileId}&sz=w1000`;
    }
  }
  // Direct image URL
  return u;
};

const failedCovers = ref(new Set());
const coverErrors = ref({});
const onCoverImageError = (bookId, event) => {
  failedCovers.value.add(bookId);
  const img = event.target;
  coverErrors.value[bookId] = {
    src: img ? img.src : '',
    status: img ? (img.naturalWidth === 0 ? 'load-error' : 'unknown') : 'unknown',
    timestamp: Date.now(),
  };
  console.warn('[Library] Cover image failed for book #' + bookId + ':', coverErrors.value[bookId]);
};

const getFallbackCoverMeta = (b) => {
  const title = (b.title || '').toLowerCase();
  const subj = (b.subject_name || '').toLowerCase();

  if (title.includes('គណិត') || subj.includes('គណិត')) {
    return {
      gradient: 'from-blue-700 via-indigo-900 to-slate-950',
      accent: 'text-blue-300',
      badgeBg: 'bg-blue-500/20 text-blue-200 border-blue-400/30',
      icon: 'fa-calculator',
      pattern: 'គណិតវិទ្យា'
    };
  }
  if (title.includes('រូបវិទ្យា') || subj.includes('រូប')) {
    return {
      gradient: 'from-purple-700 via-violet-900 to-slate-950',
      accent: 'text-purple-300',
      badgeBg: 'bg-purple-500/20 text-purple-200 border-purple-400/30',
      icon: 'fa-atom',
      pattern: 'រូបវិទ្យា'
    };
  }
  if (title.includes('គីមី') || subj.includes('គីមី')) {
    return {
      gradient: 'from-teal-600 via-cyan-900 to-slate-950',
      accent: 'text-teal-300',
      badgeBg: 'bg-teal-500/20 text-teal-200 border-teal-400/30',
      icon: 'fa-flask-vial',
      pattern: 'គីមីវិទ្យា'
    };
  }
  if (title.includes('ជីវវិទ្យា') || subj.includes('ជីវ')) {
    return {
      gradient: 'from-emerald-700 via-green-950 to-slate-950',
      accent: 'text-emerald-300',
      badgeBg: 'bg-emerald-500/20 text-emerald-200 border-emerald-400/30',
      icon: 'fa-dna',
      pattern: 'ជីវវិទ្យា'
    };
  }
  if (title.includes('ផែនដី') || subj.includes('ផែនដី')) {
    return {
      gradient: 'from-amber-700 via-stone-900 to-slate-950',
      accent: 'text-amber-300',
      badgeBg: 'bg-amber-500/20 text-amber-200 border-amber-400/30',
      icon: 'fa-earth-asia',
      pattern: 'ផែនដីវិទ្យា'
    };
  }
  if (title.includes('ប្រវត្តិ') || subj.includes('ប្រវត្តិ')) {
    return {
      gradient: 'from-orange-800 via-amber-950 to-stone-950',
      accent: 'text-amber-300',
      badgeBg: 'bg-orange-500/20 text-orange-200 border-orange-400/30',
      icon: 'fa-landmark',
      pattern: 'ប្រវត្តិវិទ្យា'
    };
  }
  if (title.includes('ភូមិ') || subj.includes('ភូមិ')) {
    return {
      gradient: 'from-cyan-700 via-teal-950 to-slate-950',
      accent: 'text-cyan-300',
      badgeBg: 'bg-cyan-500/20 text-cyan-200 border-cyan-400/30',
      icon: 'fa-map-location-dot',
      pattern: 'ភូមិវិទ្យា'
    };
  }
  if (title.includes('ខ្មែរ') || title.includes('រឿង') || subj.includes('ខ្មែរ') || subj.includes('អក្សរសិល្ប៍')) {
    return {
      gradient: 'from-rose-700 via-pink-950 to-slate-950',
      accent: 'text-rose-300',
      badgeBg: 'bg-rose-500/20 text-rose-200 border-rose-400/30',
      icon: 'fa-feather-pointed',
      pattern: 'អក្សរសាស្ត្រ'
    };
  }
  if (title.includes('អង់គ្លេស') || title.includes('english') || subj.includes('អង់គ្លេស')) {
    return {
      gradient: 'from-sky-600 via-blue-950 to-slate-950',
      accent: 'text-sky-300',
      badgeBg: 'bg-sky-500/20 text-sky-200 border-sky-400/30',
      icon: 'fa-language',
      pattern: 'ភាសាអង់គ្លេស'
    };
  }
  return {
    gradient: 'from-indigo-800 via-slate-900 to-slate-950',
    accent: 'text-indigo-300',
    badgeBg: 'bg-indigo-500/20 text-indigo-200 border-indigo-400/30',
    icon: 'fa-book-open',
    pattern: 'សៀវភៅពុម្ព'
  };
};

const currentSubjectName = computed(() => {
  if (!selectedSubjectId.value) return '';
  return getSubjectName(selectedSubjectId.value);
});

const selectSubject = (subId) => {
  selectedSubjectId.value = subId;
  if (!subId) return;

  // Grade-independent: when user clicks literature [អក្សរសិល្ប៍], display literature books by clearing grade filter
  if (isLiteratureSubject(subId)) {
    selectedGrade.value = '';
    return;
  }
};

const selectGrade = (grade) => {
  selectedGrade.value = grade;
  // Reset subject whenever switching grade/stream chips
  selectedSubjectId.value = '';
  if (!grade) return;
};

const filterByGradeFromDashboard = (grade) => {
  selectedGrade.value = normalizeGrade(grade);
  activeTab.value = 'elibrary';
  showFilterDrawer.value = false;
};

const resetFilters = () => {
  selectedGrade.value = '';
  selectedSubjectId.value = '';
  selectedLevel.value = '';
  searchQuery.value = '';
  subFilter.value = 'all';
  showFilterDrawer.value = false;
};

const filteredELibraryBooks = computed(() => {
  // Server already filters (grade/subject/level/search/ids) and orders canonically.
  // Client applies a strict grade check for the Science/Social chips using the
  // RAW persisted grade (grade_value), so books whose display grade is mapped to
  // បាក់ឌុប/ទូទៅ are not dropped (this was the empty-state bug).
  let books = elibraryBooks.value;
  const strictGrade = gradeKeyFromSelected(selectedGrade.value);
  if (selectedGrade.value === 'bacii_science' || selectedGrade.value === 'bacii_social') {
    books = books.filter(b => normalizeBookGrade(getBookGradeRaw(b)) === strictGrade);
  }

  if (subFilter.value === 'recent') {
    const order = recentlyViewedIds.value;
    return [...books].sort((a, b) => order.indexOf(a.id) - order.indexOf(b.id));
  }
  return books;
});

const filteredBooks = computed(() => {
  const sorted = [...booksList.value].sort((a, b) => (Number(b.id) || 0) - (Number(a.id) || 0));
  if (!searchQuery.value) return sorted;
  const q = searchQuery.value.toLowerCase().trim();
  return sorted.filter(b => 
    b.title.toLowerCase().includes(q) || 
    b.author.toLowerCase().includes(q) || 
    (b.subject_name && b.subject_name.toLowerCase().includes(q)) ||
    (b.isbn && b.isbn.toLowerCase().includes(q))
  );
});

const filteredBorrows = computed(() => {
  if (!searchQuery.value) return borrowsList.value;
  const q = searchQuery.value.toLowerCase().trim();
  return borrowsList.value.filter(br => 
    br.book.toLowerCase().includes(q) || 
    br.student.toLowerCase().includes(q)
  );
});

const filteredBooksForBorrow = computed(() => {
  const q = bookSearchQuery.value.trim().toLowerCase();
  return booksList.value.filter(b => {
    if (b.available < 1) return false;
    if (!q) return true;
    return b.title.toLowerCase().includes(q) || (b.isbn && b.isbn.toLowerCase().includes(q));
  }).slice(0, 10);
});

const filteredStudentsForBorrow = computed(() => {
  const q = studentSearchQuery.value.trim().toLowerCase();
  return studentsList.value.filter(s => {
    if (!q) return true;
    return s.name.toLowerCase().includes(q) || (s.student_id_card && s.student_id_card.toLowerCase().includes(q));
  }).slice(0, 15);
});

const selectBook = (book) => {
  borrowForm.value.book_id = book.id;
  bookSearchQuery.value = book.title;
  showBookSuggestions.value = false;
};

const selectStudent = (student) => {
  borrowForm.value.student_id = student.id;
  studentSearchQuery.value = student.name;
  showStudentSuggestions.value = false;
};

// Interactive Digital Textbook (New 2026 Curriculum for Grade 11 Math Science)
const math11Lessons = [
  // ភាគ ១
  { title: "១. ស្វ៊ីតចំនួនពិត", chapter: "ភាគ ១ - ជំពូកទី ១: ស្វ៊ីតចំនួនពិត", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p1/11sc_p1_ch1_les1", count: 7, ext: "avif" },
  { title: "២. ស្វ៊ីតនព្វន្ត", chapter: "ភាគ ១ - ជំពូកទី ១: ស្វ៊ីតចំនួនពិត", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p1/11sc_p1_ch1_les2", count: 6, ext: "avif" },
  { title: "៣. ស្វ៊ីតធរណីមាត្រ", chapter: "ភាគ ១ - ជំពូកទី ១: ស្វ៊ីតចំនួនពិត", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p1/11sc_p1_ch1_les3", count: 10, ext: "avif" },
  { title: "៤. ផលបូកតួនៃស្វ៊ីតផ្សេងៗ", chapter: "ភាគ ១ - ជំពូកទី ១: ស្វ៊ីតចំនួនពិត", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p1/11sc_p1_ch1_les4", count: 12, ext: "avif" },
  { title: "៥. ទំនាក់ទំនងតួនៃស្វ៊ីត", chapter: "ភាគ ១ - ជំពូកទី ១: ស្វ៊ីតចំនួនពិត", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p1/11sc_p1_ch1_les5", count: 8, ext: "avif" },
  { title: "៦. វិធានអនុមានរួមគណិតវិទ្យា", chapter: "ភាគ ១ - ជំពូកទី ១: ស្វ៊ីតចំនួនពិត", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p1/11sc_p1_ch1_les6", count: 13, ext: "avif" },
  { title: "១. អនុគមន៍អិចស្ប៉ូណង់ស្យែល", chapter: "ភាគ ១ - ជំពូកទី ២: អនុគមន៍អិចស្ប៉ូណង់ស្យែល និងឡូការីត", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p1/11sc_p1_ch2_les1", count: 15, ext: "avif" },
  { title: "២. អនុគមន៍ឡូការីត", chapter: "ភាគ ១ - ជំពូកទី ២: អនុគមន៍អិចស្ប៉ូណង់ស្យែល និងឡូការីត", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p1/11sc_p1_ch2_les2", count: 17, ext: "avif" },
  { title: "១. អនុគមន៍ត្រីកោណមាត្រ", chapter: "ភាគ ១ - ជំពូកទី ៣: អនុគមន៍ត្រីកោណមាត្រ", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p1/11sc_p1_ch3_les1", count: 21, ext: "avif" },
  { title: "២. រូបមន្តត្រីកោណមាត្រ", chapter: "ភាគ ១ - ជំពូកទី ៣: អនុគមន៍ត្រីកោណមាត្រ", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p1/11sc_p1_ch3_les2", count: 10, ext: "avif" },
  { title: "៣. អនុគមន៍ច្រាសនៃអនុគមន៍ត្រីកោណមាត្រ", chapter: "ភាគ ១ - ជំពូកទី ៣: អនុគមន៍ត្រីកោណមាត្រ", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p1/11sc_p1_ch3_les3", count: 8, ext: "avif" },
  { title: "៤. សមីការនិងវិសមីការត្រីកោណមាត្រ", chapter: "ភាគ ១ - ជំពូកទី ៣: អនុគមន៍ត្រីកោណមាត្រ", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p1/11sc_p1_ch3_les4", count: 14, ext: "avif" },
  { title: "៥. សមីការនិងវិសមីការត្រីកោណមាត្រផ្សេងទៀត", chapter: "ភាគ ១ - ជំពូកទី ៣: អនុគមន៍ត្រីកោណមាត្រ", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p1/11sc_p1_ch3_les5", count: 19, ext: "avif" },
  { title: "១. ម៉ាទ្រីស", chapter: "ភាគ ១ - ជំពូកទី ៤: ម៉ាទ្រីស និងដេតែរមីណង់", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p1/11sc_p1_ch4_les1", count: 19, ext: "avif" },
  { title: "២. ដេតែរមីណង់", chapter: "ភាគ ១ - ជំពូកទី ៤: ម៉ាទ្រីស និងដេតែរមីណង់", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p1/11sc_p1_ch4_les2", count: 8, ext: "avif" },
  { title: "៣. មេរៀនបន្ថែម (ភាគ១ បញ្ចប់)", chapter: "ភាគ ១ - ជំពូកទី ៤: ម៉ាទ្រីស និងដេតែរមីណង់", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p1/11sc_p1_ending", count: 30, ext: "avif" },
  // ភាគ ២
  { title: "១. លីមីតនិងដេរីវេ", chapter: "ភាគ ២ - ជំពូកទី ៥: លីមីត និងដេរីវេ", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p2/11sc_p2_ch5_les1", count: 21, ext: "avif" },
  { title: "២. អនុវត្តនៃដេរីវេ", chapter: "ភាគ ២ - ជំពូកទី ៥: លីមីត និងដេរីវេ", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p2/11sc_p2_ch5_les2", count: 14, ext: "avif" },
  { title: "៣. អថេរភាពនិងក្រាបនៃអនុគមន៍", chapter: "ភាគ ២ - ជំពូកទី ៥: លីមីត និងដេរីវេ", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p2/11sc_p2_ch5_les3", count: 18, ext: "avif" },
  { title: "៤. អនុវត្តន៍ដេរីវេចំពោះសមីការនិងវិសមីការ", chapter: "ភាគ ២ - ជំពូកទី ៥: លីមីត និងដេរីវេ", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p2/11sc_p2_ch5_les4", count: 23, ext: "avif" },
  { title: "១. ចម្លាស់", chapter: "ភាគ ២ - ជំពូកទី ៦: ចម្លាស់ បន្សំ និងប្រូបាប", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p2/11sc_p2_ch6_les1", count: 15, ext: "avif" },
  { title: "២. បន្សំ", chapter: "ភាគ ២ - ជំពូកទី ៦: ចម្លាស់ បន្សំ និងប្រូបាប", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p2/11sc_p2_ch6_les2", count: 10, ext: "avif" },
  { title: "៣. ប្រូបាប", chapter: "ភាគ ២ - ជំពូកទី ៦: ចម្លាស់ បន្សំ និងប្រូបាប", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p2/11sc_p2_ch6_les3", count: 33, ext: "avif" },
  { title: "១. រង្វាស់ទីតាំងនៃទិន្នន័យ", chapter: "ភាគ ២ - ជំពូកទី ៧: ស្ថិតិវិភាគ", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p2/11sc_p2_ch7_les1", count: 9, ext: "avif" },
  { title: "២. រង្វាស់នៃការភាយ", chapter: "ភាគ ២ - ជំពូកទី ៧: ស្ថិតិវិភាគ", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p2/11sc_p2_ch7_les2", count: 15, ext: "avif" },
  { title: "១. រូបធរណីមាត្រក្នុងលំហ", chapter: "ភាគ ២ - ជំពូកទី ៨: ធរណីមាត្រក្នុងលំហ", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p2/11sc_p2_ch8_les1", count: 11, ext: "avif" },
  { title: "២. បន្ទាត់និងប្លង់នៅក្នុងលំហ", chapter: "ភាគ ២ - ជំពូកទី ៨: ធរណីមាត្រក្នុងលំហ", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p2/11sc_p2_ch8_les2", count: 8, ext: "avif" },
  { title: "៣. ភាពអរតូកូណាល់ក្នុងលំហ", chapter: "ភាគ ២ - ជំពូកទី ៨: ធរណីមាត្រក្នុងលំហ", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p2/11sc_p2_ch8_les3", count: 23, ext: "avif" },
  { title: "៤. វចនានុក្រម (Glossary)", chapter: "ភាគ ២ - ជំពូកទី ៨: ធរណីមាត្រក្នុងលំហ", folder: "https://cdn.seavphevsiksa.com/textbook/new2026/math11_sc_p2/11sc_p2_glossary", count: 4, ext: "avif" }
];

const selectedLessonIndex = ref(0);
const seavphevZoom = ref(90); // percentage

const isSeavphevBook = computed(() => {
  if (!currentPdfUrl.value) return false;
  return currentPdfUrl.value.includes('seavphevsiksa.com/grade-11/math-sc-new-textbook');
});

const currentLesson = computed(() => {
  return math11Lessons[selectedLessonIndex.value] || math11Lessons[0];
});

const currentLessonPages = computed(() => {
  const les = currentLesson.value;
  if (!les) return [];
  const pages = [];
  const padLen = les.count >= 100 ? 3 : 2;
  for (let i = 1; i <= les.count; i++) {
    const pageNum = String(i).padStart(padLen, '0');
    pages.push({
      num: i,
      src: `${les.folder}/temp_page-${pageNum}.${les.ext}`,
      alt: `${les.title} - ទំព័រ ${i}`
    });
  }
  return pages;
});

const nextLesson = () => {
  if (selectedLessonIndex.value < math11Lessons.length - 1) {
    selectedLessonIndex.value++;
  }
};

const prevLesson = () => {
  if (selectedLessonIndex.value > 0) {
    selectedLessonIndex.value--;
  }
};

// URL Helpers for Google Drive Preview & Download
const isEmbeddableUrl = (url) => {
  if (!url) return false;
  // Google Drive links are always embeddable
  if (url.includes('drive.google.com')) return true;
  // Direct PDF files are embeddable
  if (url.match(/\.pdf(\?.*)?$/i)) return true;
  // Known embeddable PDF hosts
  if (url.includes('saladigital') || url.includes('archive.org') || url.includes('scribd.com')) return true;
  // Anything else (webpages, SPAs, etc.) — not embeddable
  return false;
};

const isDirectPdf = (url) => {
  if (!url) return false;
  return url.includes('saladigital.org') || url.includes('weteka.org') || !!url.match(/\.pdf(\?.*)?$/i);
};

const readerIframeUrl = computed(() => {
  if (!currentPdfUrl.value || !showPdfReaderModal.value) return '';
  const url = currentPdfUrl.value;
  if (url.includes('drive.google.com')) {
    const isMobile = typeof window !== 'undefined' && window.innerWidth < 768;
    const fileIdMatch = url.match(/\/file\/d\/([a-zA-Z0-9_-]{20,})/i) || url.match(/id=([a-zA-Z0-9_-]{20,})/i);
    if (isMobile && fileIdMatch) {
      const directDownload = `https://drive.google.com/uc?export=download&id=${fileIdMatch[1]}`;
      return `https://docs.google.com/gview?embedded=true&url=${encodeURIComponent(directDownload)}`;
    }
    if (url.includes('/view')) return url.replace('/view', '/preview');
    if (url.includes('/edit')) return url.replace(/\/edit.*$/, '/preview');
    if (!url.includes('/preview')) return `${url.replace(/\/+$/, '')}/preview`;
    return url;
  }
  if (url.startsWith('/') || url.startsWith('http://localhost') || url.startsWith('http://127.0.0.1')) {
    return url;
  }
  // Direct PDF files: embed via Google Docs Viewer
  // Bypasses Vercel Serverless 4.5MB payload limit (FUNCTION_RESPONSE_PAYLOAD_TOO_LARGE)
  // and renders any size PDF smoothly on both mobile & desktop.
  if (isDirectPdf(url)) {
    return `https://docs.google.com/viewer?url=${encodeURIComponent(url)}&embedded=true`;
  }
  // Scribd Embed Player
  if (url.includes('scribd.com')) {
    const m = url.match(/\/document\/(\d+)/i) || url.match(/\/embeds\/(\d+)/i);
    if (m) {
      return `https://www.scribd.com/embeds/${m[1]}/content?start_page=1&view_mode=scroll`;
    }
    return url;
  }
  // Embeddable HTML5 Flipbooks (FlipHTML5, eLibrary Cambodia)
  if (url.includes('fliphtml5.com') || url.includes('elibraryofcambodia.org')) {
    return url;
  }
  // Non-embeddable URLs (webpages, SPAs) — return empty so we show external link UI
  return '';
});

const currentPdfFileId = computed(() => {
  if (!currentPdfUrl.value) return '';
  const m = currentPdfUrl.value.match(/\/file\/d\/([a-zA-Z0-9_-]{20,})/i) || currentPdfUrl.value.match(/id=([a-zA-Z0-9_-]{20,})/i);
  return m ? m[1] : '';
});

const currentPdfViewUrl = computed(() => {
  if (!currentPdfUrl.value) return '#';
  if (currentPdfUrl.value.startsWith('/') || currentPdfUrl.value.startsWith('http://localhost') || currentPdfUrl.value.startsWith('http://127.0.0.1')) {
    return currentPdfUrl.value;
  }
  if (currentPdfFileId.value) {
    return `https://drive.google.com/file/d/${currentPdfFileId.value}/view`;
  }
  if (isDirectPdf(currentPdfUrl.value)) {
    return `https://docs.google.com/viewer?url=${encodeURIComponent(currentPdfUrl.value)}`;
  }
  return currentPdfUrl.value;
});

const currentPdfDownloadUrl = computed(() => {
  if (!currentPdfUrl.value) return '';
  if (currentPdfFileId.value) {
    return `https://drive.google.com/uc?export=download&id=${currentPdfFileId.value}`;
  }
  return currentPdfUrl.value;
});

const getPdfDownloadUrl = (url) => {
  if (!url) return '#';
  if (url.startsWith('/') || url.startsWith('http://localhost') || url.startsWith('http://127.0.0.1')) {
    return url;
  }
  const m = url.match(/\/file\/d\/([a-zA-Z0-9_-]{20,})/i) || url.match(/id=([a-zA-Z0-9_-]{20,})/i);
  if (m) return `https://drive.google.com/uc?export=download&id=${m[1]}`;
  return url;
};

const getPdfViewUrl = (url) => {
  if (!url) return '#';
  if (url.startsWith('/') || url.startsWith('http://localhost') || url.startsWith('http://127.0.0.1')) {
    return url;
  }
  const m = url.match(/\/file\/d\/([a-zA-Z0-9_-]{20,})/i) || url.match(/id=([a-zA-Z0-9_-]{20,})/i);
  if (m) return `https://drive.google.com/file/d/${m[1]}/view`;
  if (url.includes('scribd.com')) {
    const sm = url.match(/\/embeds\/(\d+)/i) || url.match(/\/document\/(\d+)/i);
    if (sm) return `https://www.scribd.com/document/${sm[1]}`;
    return url;
  }
  if (isDirectPdf(url)) return `https://docs.google.com/viewer?url=${encodeURIComponent(url)}`;
  return url;
};

const subjectScrollRef = ref(null);

const scrollSubjects = (direction) => {
  if (subjectScrollRef.value) {
    const amount = direction === 'left' ? -220 : 220;
    subjectScrollRef.value.scrollBy({ left: amount, behavior: 'smooth' });
  }
};

const onSubjectWheel = (e) => {
  if (subjectScrollRef.value && Math.abs(e.deltaY) > Math.abs(e.deltaX)) {
    e.preventDefault();
    subjectScrollRef.value.scrollLeft += e.deltaY;
  }
};

const buildElibraryParams = (pageNum) => {
  const params = { paginate: 1, per_page: ELIB_PER_PAGE, page: pageNum, digital_only: 1 };
  const q = debouncedSearch.value.trim();
  if (q) params.search = q;
  if (selectedGrade.value) {
    const g = selectedGrade.value === 'bacii_science' ? 'science'
      : selectedGrade.value === 'bacii_social' ? 'social'
      : selectedGrade.value;
    params.grade = normalizeGrade(g);
  }
  if (selectedSubjectId.value) params.subject_id = selectedSubjectId.value;
  if (selectedLevel.value) params.level = selectedLevel.value;
  if (subFilter.value === 'bookmarks' && bookmarkedIds.value.length > 0) params.ids = bookmarkedIds.value.join(',');
  if (subFilter.value === 'recent' && recentlyViewedIds.value.length > 0) params.ids = recentlyViewedIds.value.join(',');
  return params;
};

const applyLibraryMeta = (data) => {
  if (!data) return;
  if (data.user) {
    currentUser.value = { ...currentUser.value, ...data.user };
  }
  if (Array.isArray(data.subjects) && data.subjects.length > 0) subjectsList.value = data.subjects;
  if (Array.isArray(data.categories) && data.categories.length > 0) categoriesList.value = data.categories;
  if (data.stats) stats.value = { ...stats.value, ...data.stats };
  if (!availableTabs.value.some(t => t.id === activeTab.value)) {
    activeTab.value = 'elibrary';
  }
};

const fetchElibraryPage = async (pageNum, { reset = false } = {}) => {
  if (!reset && (isLoadingElibrary.value || isLoadingMore.value)) return;
  const seq = ++elibrarySeq;
  if (elibraryAbortCtrl) { try { elibraryAbortCtrl.abort(); } catch (_) {} }
  const ctrl = (typeof AbortController !== 'undefined') ? new AbortController() : null;
  elibraryAbortCtrl = ctrl;
  if (reset) isLoadingElibrary.value = true;
  else isLoadingMore.value = true;
  const requestKey = elibraryFilterKey();
  if (reset && elibraryLoadedKey.value && elibraryLoadedKey.value !== requestKey) {
    // Filter changed: drop previous filter's books so stale results never mix with new ones.
    elibraryBooks.value = [];
    elibraryPagination.value = null;
  }
  try {
    const res = await axios.get('/api/library', {
      params: buildElibraryParams(pageNum),
      signal: ctrl ? ctrl.signal : undefined,
    });
    if (seq !== elibrarySeq) return; // stale response (filters changed) — ignore
    const items = res.data.books || res.data.data || [];
    elibraryError.value = false;
    elibraryErrorStage = '';
    elibraryLoadedKey.value = requestKey;
    if (reset) {
      const prevBooks = elibraryBooks.value;
      const prevPagination = elibraryPagination.value;
      const samePrefix = prevBooks.length > items.length
        && prevPagination && prevPagination.current_page > 1
        && prevPagination.total === res.data.pagination?.total
        && items.every((b, i) => prevBooks[i]?.id === b.id);
      if (samePrefix) {
        // Cached deeper pages still valid — keep scroll depth, refresh page-1 objects.
        elibraryBooks.value = [...items, ...prevBooks.slice(items.length)];
        elibraryPagination.value = { ...res.data.pagination, current_page: prevPagination.current_page };
      } else {
        elibraryBooks.value = items;
        elibraryPagination.value = res.data.pagination || null;
      }
    } else {
      const seen = new Set(elibraryBooks.value.map(b => b.id));
      const fresh = items.filter(b => !seen.has(b.id));
      if (fresh.length > 0) elibraryBooks.value = [...elibraryBooks.value, ...fresh];
      elibraryPagination.value = res.data.pagination || elibraryPagination.value;
    }
    if (res.data.facets) elibraryFacets.value = res.data.facets;
    applyLibraryMeta(res.data);
    writeElibraryPageCache();
  } catch (err) {
    if (seq !== elibrarySeq || err?.code === 'ERR_CANCELED' || err?.name === 'CanceledError') return;
    console.error('Failed to fetch library page:', err);
    elibraryError.value = true;
    elibraryErrorStage = reset ? 'reset' : 'more';
  } finally {
    if (seq === elibrarySeq) {
      isLoadingElibrary.value = false;
      isLoadingMore.value = false;
    }
  }
};

const resetElibrary = () => fetchElibraryPage(1, { reset: true });

const loadMoreElibrary = () => {
  if (!hasMoreElibrary.value || isLoadingElibrary.value || isLoadingMore.value) return;
  fetchElibraryPage((elibraryPagination.value?.current_page || 1) + 1);
};

const retryElibraryFetch = () => {
  elibraryError.value = false;
  if (elibraryErrorStage === 'reset' || elibraryBooks.value.length === 0) resetElibrary();
  else loadMoreElibrary();
};

const fetchManageData = async (force = false) => {
  if (manageLoaded.value && !force) return;
  isLoading.value = true;
  try {
    const res = await axios.get('/api/library', { params: { _t: Date.now() } });
    if (res.data) {
      booksList.value = res.data.books || [];
      borrowsList.value = res.data.borrows || [];
      studentsList.value = [...(res.data.students || [])].sort((a, b) => (a.name || '').localeCompare(b.name || '', 'km'));
      try {
        localStorage.removeItem('pdt_library_cache_v4');
        localStorage.removeItem('pdt_library_cache_v3');
      } catch (e) {}
      manageLoaded.value = true;
      applyLibraryMeta(res.data);
    }
  } catch (err) {
    console.error('Failed to fetch manage library data:', err);
  } finally {
    isLoading.value = false;
  }
};

// Orchestrator kept for existing call sites (mutations / activation):
// always revalidate e-library page 1; refresh manage data only if already loaded.
const fetchLibraryData = async () => {
  const tasks = [resetElibrary()];
  if (manageLoaded.value) tasks.push(fetchManageData(true));
  await Promise.allSettled(tasks);
};

const setupElibrarySentinel = () => {
  if (sentinelObserver) { sentinelObserver.disconnect(); sentinelObserver = null; }
  if (!elibrarySentinelRef.value) return;
  sentinelObserver = new IntersectionObserver((entries) => {
    if (entries.some(e => e.isIntersecting)) loadMoreElibrary();
  }, { rootMargin: '600px 0px 600px 0px', threshold: 0 });
  sentinelObserver.observe(elibrarySentinelRef.value);
};

watch([selectedGrade, selectedSubjectId, selectedLevel], () => {
  if (activeTab.value === 'elibrary') resetElibrary();
});

watch(subFilter, () => {
  if (activeTab.value === 'elibrary') resetElibrary();
});

watch(bookmarkedIds, () => {
  if (activeTab.value === 'elibrary' && subFilter.value === 'bookmarks') resetElibrary();
}, { deep: true });

watch(recentlyViewedIds, () => {
  if (activeTab.value === 'elibrary' && subFilter.value === 'recent') resetElibrary();
}, { deep: true });

watch(searchQuery, (q) => {
  if (searchDebounceTimer) clearTimeout(searchDebounceTimer);
  searchDebounceTimer = setTimeout(() => {
    debouncedSearch.value = q.trim();
    if (activeTab.value === 'elibrary') resetElibrary();
  }, 400);
});

watch(activeTab, (tab) => {
  if (tab === 'books' || tab === 'borrows' || tab === 'analytics') {
    fetchManageData();
  } else if (tab === 'elibrary') {
    if (searchQuery.value.trim() !== debouncedSearch.value) {
      debouncedSearch.value = searchQuery.value.trim();
      resetElibrary();
    } else if (elibraryBooks.value.length === 0 && !isLoadingElibrary.value) resetElibrary();
    nextTick(() => setupElibrarySentinel());
  }
});

// Auto-hide Header on Scroll (Mobile-First Scroll Direction Detection)
const headerRef = ref(null);
const isHeaderHidden = ref(false);
let lastScrollY = 0;
let ticking = false;
const SCROLL_THRESHOLD = 80;
const MIN_DELTA = 8;
let scrollContainer = null;

const handleScroll = (e) => {
  const target = (e?.target && e.target !== document) ? e.target : window;
  const currentScrollY = target === window 
    ? (window.pageYOffset || document.documentElement.scrollTop || 0)
    : (target.scrollTop || 0);

  // 1. Prevent negative scroll on iOS rubber-band bounce
  if (currentScrollY < 0) return;

  // 2. Always show header at top
  if (currentScrollY <= SCROLL_THRESHOLD) {
    isHeaderHidden.value = false;
    lastScrollY = currentScrollY;
    return;
  }

  // 3. Smooth delta check via requestAnimationFrame
  if (!ticking) {
    window.requestAnimationFrame(() => {
      const delta = currentScrollY - lastScrollY;
      if (Math.abs(delta) >= MIN_DELTA) {
        if (delta > 0 && currentScrollY > SCROLL_THRESHOLD) {
          // Scrolling Down -> Hide
          isHeaderHidden.value = true;
        } else if (delta < 0) {
          // Scrolling Up -> Show Immediately
          isHeaderHidden.value = false;
        }
      }
      lastScrollY = currentScrollY;
      ticking = false;
    });
    ticking = true;
  }
};

const setupScrollListeners = () => {
  window.addEventListener('scroll', handleScroll, { passive: true });
  if (headerRef.value) {
    scrollContainer = headerRef.value.closest('.overflow-y-auto') || document.querySelector('.overflow-y-auto');
    if (scrollContainer) {
      scrollContainer.addEventListener('scroll', handleScroll, { passive: true });
    }
  }
};

const cleanupScrollListeners = () => {
  window.removeEventListener('scroll', handleScroll);
  if (scrollContainer) {
    scrollContainer.removeEventListener('scroll', handleScroll);
  }
};

onMounted(() => {
  if (route?.query?.grade) {
    selectedGrade.value = String(route.query.grade);
  }
  loadLocalStorageData();
  resetElibrary();
  nextTick(() => {
    setupScrollListeners();
    setupElibrarySentinel();
  });
});

onUnmounted(() => {
  cleanupScrollListeners();
  if (sentinelObserver) { sentinelObserver.disconnect(); sentinelObserver = null; }
  if (searchDebounceTimer) clearTimeout(searchDebounceTimer);
  teardownPdfJs();
  clearReaderTimeout();
});

onActivated(() => {
  fetchLibraryData();
  isHeaderHidden.value = false;
});

// --- Smart PDF Reader: PDF.js for direct PDFs (with Google Viewer fallback) + unified loading overlay ---
const warmReaderHosts = () => {
  if (readerHostsWarmed || typeof document === 'undefined') return;
  readerHostsWarmed = true;
  ['https://docs.google.com', 'https://drive.google.com'].forEach((href) => {
    const link = document.createElement('link');
    link.rel = 'preconnect';
    link.href = href;
    link.crossOrigin = 'anonymous';
    document.head.appendChild(link);
  });
};

const shouldTryPdfJs = (url) => {
  if (!url) return false;
  if (url.includes('drive.google.com')) return false;
  if (url.startsWith('/') || url.includes('localhost') || url.includes('127.0.0.1')) return true;
  return isDirectPdf(url);
};

const clearReaderTimeout = () => {
  if (readerTimeoutId) { clearTimeout(readerTimeoutId); readerTimeoutId = null; }
};

const hideReaderLoading = () => {
  readerLoading.value = false;
  readerTimedOut.value = false;
  clearReaderTimeout();
};

const startReaderTimeout = () => {
  clearReaderTimeout();
  readerTimeoutId = setTimeout(() => {
    if (readerLoading.value) {
      readerLoading.value = false;
      readerTimedOut.value = true;
    }
  }, 15000);
};

const onReaderIframeLoad = () => {
  // NOTE: iframe load only means the viewer shell loaded — not that PDF pages are ready.
  // We use it with a minimum display time as a reasonable readiness signal, plus the timeout fallback.
  if (!readerLoading.value || usePdfJsViewer.value) return;
  const token = readerOpenedAt;
  const wait = Math.max(0, 900 - (Date.now() - token));
  setTimeout(() => {
    if (readerOpenedAt === token && readerLoading.value) hideReaderLoading();
  }, wait);
};

const setPdfCanvasRef = (num, el) => {
  if (el) {
    pdfCanvasEls.set(num, el);
    el.dataset.pdfPage = String(num);
  } else {
    pdfCanvasEls.delete(num);
  }
};

const renderPdfPage = async (num) => {
  const doc = pdfJsDoc;
  if (!doc || pdfRenderedPages.has(num)) return;
  const wrap = pdfCanvasEls.get(num);
  if (!wrap) return;
  const canvas = wrap.querySelector('canvas');
  if (!canvas) return;
  pdfRenderedPages.add(num);
  try {
    const page = await doc.getPage(num);
    const baseVp = page.getViewport({ scale: 1 });
    const cssW = wrap.clientWidth || 800;
    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    const vp = page.getViewport({ scale: (cssW * dpr) / baseVp.width });
    canvas.width = Math.floor(vp.width);
    canvas.height = Math.floor(vp.height);
    await page.render({ canvasContext: canvas.getContext('2d'), viewport: vp }).promise;
  } catch (e) {
    pdfRenderedPages.delete(num);
    console.warn('PDF.js page render failed:', num, e);
  }
};

const setupPdfJsObserver = () => {
  if (pdfJsObserver) { pdfJsObserver.disconnect(); pdfJsObserver = null; }
  const rootEl = pdfJsScrollRef.value;
  if (!rootEl) return;
  pdfJsObserver = new IntersectionObserver((entries) => {
    entries.forEach((en) => {
      const num = Number(en.target.dataset?.pdfPage || 0);
      if (!num) return;
      if (en.isIntersecting) {
        currentPageInput.value = num;
        renderPdfPage(num);
      }
    });
  }, { root: rootEl, rootMargin: '800px 0px 800px 0px', threshold: 0 });
  pdfCanvasEls.forEach((el) => pdfJsObserver.observe(el));
};

const scrollPdfToPage = (num) => {
  const el = pdfCanvasEls.get(num);
  const container = pdfJsScrollRef.value;
  if (!el || !container) return;
  const r = el.getBoundingClientRect();
  const cr = container.getBoundingClientRect();
  const top = container.scrollTop + (r.top - cr.top) - (showControls.value ? 76 : 12);
  container.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
  currentPageInput.value = num;
};

const teardownPdfJs = () => {
  pdfJsLoadId++;
  pdfJsAttempting.value = false;
  usePdfJsViewer.value = false;
  pdfJsPages.value = [];
  pdfRenderedPages.clear();
  pdfCanvasEls.clear();
  if (pdfJsObserver) { pdfJsObserver.disconnect(); pdfJsObserver = null; }
  if (pdfJsDoc) {
    try { pdfJsDoc.destroy(); } catch (_) {}
    pdfJsDoc = null;
  }
  pdfJsNumPages.value = 0;
  pdfJsProgress.value = 0;
};

const loadPdfJsViewer = async (url) => {
  const loadId = ++pdfJsLoadId;
  startReaderTimeout(); // hang guard: getDocument must never leave infinite loading
  pdfJsAttempting.value = true;
  usePdfJsViewer.value = false;
  pdfJsPages.value = [];
  pdfRenderedPages.clear();
  pdfCanvasEls.clear();
  pdfJsProgress.value = 0;
  try {
    if (!pdfJsLib) {
      pdfJsLib = await import('pdfjs-dist');
      const worker = await import('pdfjs-dist/build/pdf.worker.min.mjs?url');
      pdfJsLib.GlobalWorkerOptions.workerSrc = worker.default;
    }
    if (loadId !== pdfJsLoadId) return;
    const task = pdfJsLib.getDocument({ url, disableStream: false, disableRange: false });
    task.onProgress = ({ loaded, total }) => {
      if (loadId === pdfJsLoadId && total > 0) pdfJsProgress.value = Math.round((loaded / total) * 100);
    };
    const doc = await task.promise;
    if (loadId !== pdfJsLoadId) { try { doc.destroy(); } catch (_) {} return; }
    pdfJsDoc = doc;
    pdfJsNumPages.value = doc.numPages;
    const firstPage = await doc.getPage(1);
    const vp1 = firstPage.getViewport({ scale: 1 });
    pdfJsPages.value = Array.from({ length: doc.numPages }, (_, i) => ({
      num: i + 1,
      aspect: `${Math.round(vp1.width)} / ${Math.round(vp1.height)}`,
    }));
    usePdfJsViewer.value = true;
    pdfJsAttempting.value = false;
    await nextTick();
    setupPdfJsObserver();
    await renderPdfPage(1);
    pdfJsProgress.value = 100;
    hideReaderLoading();
    const lastPage = getLastPage(currentBook.value?.id);
    if (lastPage && lastPage > 1) setTimeout(() => scrollPdfToPage(lastPage), 60);
  } catch (e) {
    if (loadId !== pdfJsLoadId) return;
    console.warn('PDF.js failed — falling back to Google Viewer:', e);
    pdfJsFailedForUrl = url;
    pdfJsAttempting.value = false;
    usePdfJsViewer.value = false;
    startReaderTimeout();
  }
};

const retryReader = () => {
  readerError.value = false;
  readerTimedOut.value = false;
  readerLoading.value = true;
  readerOpenedAt = Date.now();
  readerNonce.value++;
  if (isSeavphevBook.value) { readerLoading.value = false; return; }
  if (usePdfJsViewer.value || (shouldTryPdfJs(currentPdfUrl.value) && pdfJsFailedForUrl !== currentPdfUrl.value)) {
    loadPdfJsViewer(currentPdfUrl.value);
  } else {
    startReaderTimeout();
  }
};

const onReaderPrevPage = () => {
  if (isSeavphevBook.value) { prevLesson(); return; }
  if (usePdfJsViewer.value) {
    const t = Math.max(1, (currentPageInput.value || 1) - 1);
    scrollPdfToPage(t);
    return;
  }
  currentPageInput.value = Math.max(1, currentPageInput.value - 1);
};

const onReaderNextPage = () => {
  if (isSeavphevBook.value) { nextLesson(); return; }
  if (usePdfJsViewer.value) {
    const t = Math.min(pdfJsNumPages.value || 1, (currentPageInput.value || 1) + 1);
    scrollPdfToPage(t);
    return;
  }
  currentPageInput.value = currentPageInput.value + 1;
};

watch(pdfZoom, async () => {
  if (!usePdfJsViewer.value) return;
  const rendered = [...pdfRenderedPages];
  pdfRenderedPages.clear();
  await nextTick();
  rendered.forEach((n) => renderPdfPage(n));
});

watch(showPdfReaderModal, (open) => {
  if (!open) {
    teardownPdfJs();
    readerLoading.value = false;
    readerError.value = false;
    readerTimedOut.value = false;
    clearReaderTimeout();
  }
});

// PDF Reader Actions
const openPdfReader = async (book) => {
  if (!book?.external_pdf_url) return;
  teardownPdfJs();
  currentBook.value = book;
  currentPdfUrl.value = book.external_pdf_url;
  currentPdfTitle.value = book.title;
  currentPageInput.value = getLastPage(book.id) || 1;
  pageSavedMessage.value = '';
  showControls.value = true;
  readerError.value = false;
  readerTimedOut.value = false;
  readerLoading.value = true;
  pdfJsProgress.value = 0;
  pdfZoom.value = 100;
  readerOpenedAt = Date.now();
  showPdfReaderModal.value = true;
  warmReaderHosts();
  if (isSeavphevBook.value) {
    readerLoading.value = false;
  } else if (shouldTryPdfJs(currentPdfUrl.value)) {
    loadPdfJsViewer(currentPdfUrl.value);
  } else {
    startReaderTimeout();
  }

  recordRecentlyViewed(book.id);

  // Increment backend views count
  try {
    await axios.post(`/api/library/books/${book.id}/view`);
    book.views_count = (book.views_count || 0) + 1;
  } catch (e) {}
};

const saveCurrentPageBookmark = () => {
  if (!currentBook.value?.id || !currentPageInput.value) return;
  readingPagesMap.value[currentBook.value.id] = currentPageInput.value;
  try {
    localStorage.setItem('pdt_library_pages', JSON.stringify(readingPagesMap.value));
    pageSavedMessage.value = `✓ បានចំណាំទំព័រទី ${currentPageInput.value} រួចរាល់!`;
    setTimeout(() => { pageSavedMessage.value = ''; }, 3000);
  } catch (e) {}
};

const toggleReportBrokenLink = async () => {
  if (!currentBook.value?.id) return;
  if (!confirm('តើលោកអ្នកពិតជាចង់រាយការណ៍ថាតំណភ្ជាប់ PDF នេះខូច ឬមើលមិនចេញមែនទេ?')) return;
  try {
    const res = await axios.post(`/api/library/books/${currentBook.value.id}/broken-link`, { is_broken: true });
    alert(res.data.message || 'បានរាយការណ៍ដោយជោគជ័យ!');
    currentBook.value.is_broken_link = true;
    await fetchLibraryData();
  } catch (e) {
    alert('មានបញ្ហាក្នុងការរាយការណ៍');
  }
};

const toggleBrokenLinkStatus = async (book) => {
  try {
    const res = await axios.post(`/api/library/books/${book.id}/broken-link`, { is_broken: !book.is_broken_link });
    book.is_broken_link = res.data.is_broken_link;
    await fetchLibraryData();
  } catch (e) {}
};

// Book Form Actions
const openAddBookModal = () => {
  bookForm.value = {
    id: null,
    title: '',
    author: 'ក្រសួងអប់រំ យុវជន និងកីឡា',
    isbn: `978-99950-${Math.floor(10 + Math.random() * 90)}-${Math.floor(10 + Math.random() * 90)}`,
    grade: selectedGrade.value || '11',
    course_subject_id: selectedSubjectId.value || subjectsList.value[0]?.id || null,
    level: 'basic',
    edition: 'បោះពុម្ពលើកទី១',
    publication_year: 2024,
    book_category_id: categoriesList.value[0]?.id || null,
    quantity: 10,
    publisher: 'ក្រសួងអប់រំ យុវជន និងកីឡា',
    external_pdf_url: '',
    cover_image_url: '',
    allow_download: true,
    is_broken_link: false,
  };
  extractedPdfLinks.value = [];
  pdfExtractMessage.value = '';
  showAddBookModal.value = true;
};

const openEditBookModal = (b) => {
  bookForm.value = {
    id: b.id,
    title: b.title,
    author: b.author,
    isbn: b.isbn || '',
    grade: String(b.grade_value || b.grade || '11'),
    course_subject_id: b.course_subject_id,
    level: b.level || 'basic',
    edition: b.edition || '',
    publication_year: b.publication_year || 2024,
    book_category_id: b.category_id || categoriesList.value[0]?.id || null,
    quantity: b.quantity || 10,
    publisher: b.publisher || 'ក្រសួងអប់រំ យុវជន និងកីឡា',
    external_pdf_url: b.external_pdf_url || '',
    cover_image_url: b.cover_image_url || '',
    allow_download: b.allow_download !== false,
    is_broken_link: Boolean(b.is_broken_link),
  };
  extractedPdfLinks.value = [];
  pdfExtractMessage.value = '';
  showAddBookModal.value = true;
};

const openAddPdfQuick = (b) => {
  openEditBookModal(b);
};

const handlePdfUrlPaste = (event) => {
  const clipboardData = event.clipboardData || window.clipboardData;
  const pastedText = clipboardData ? clipboardData.getData('text') : '';
  if (pastedText && pastedText.trim().startsWith('http')) {
    setTimeout(() => {
      extractPdfFromUrl(bookForm.value.external_pdf_url || pastedText.trim());
    }, 50);
  }
};

const handlePdfUrlBlur = () => {
  if (bookForm.value.external_pdf_url && bookForm.value.external_pdf_url.trim().startsWith('http')) {
    extractPdfFromUrl(bookForm.value.external_pdf_url.trim());
  }
};

const extractPdfFromUrl = async (url) => {
  if (!url || !url.trim().startsWith('http')) return;
  isExtractingPdf.value = true;
  pdfExtractMessage.value = 'កំពុងទាញយក និងស្រង់តំណភ្ជាប់ PDF ស្វ័យប្រវត្តិ...';

  try {
    const res = await axios.post('/api/library/extract-pdf', { url: url.trim() });
    if (res.data.success) {
      bookForm.value.external_pdf_url = res.data.preview_url;
      extractedPdfLinks.value = res.data.all_links || [];
      pdfExtractMessage.value = '✓ បានស្រង់យកតំណភ្ជាប់ Google Drive Preview ដោយជោគជ័យ!';
    } else {
      pdfExtractMessage.value = res.data.message || 'រកមិនឃើញឯកសារ PDF ទេ';
    }
  } catch (err) {
    const driveMatch = url.match(/drive\.google\.com\/(?:file\/d\/|open\?id=)([a-zA-Z0-9_-]{25,})/i);
    if (driveMatch) {
      bookForm.value.external_pdf_url = `https://drive.google.com/file/d/${driveMatch[1]}/preview`;
      pdfExtractMessage.value = '✓ បានបំលែងទៅជា Google Drive Preview ដោយជោគជ័យ!';
    } else {
      pdfExtractMessage.value = 'មិនអាចស្រង់តំណភ្ជាប់ PDF បានទេ សូមពិនិត្យមើល URL';
    }
  } finally {
    isExtractingPdf.value = false;
  }
};

const submitAddBook = async () => {
  isSubmitting.value = true;
  try {
    const res = await axios.post('/api/library/books', bookForm.value);
    showAddBookModal.value = false;
    alert(res.data.message || 'បានរក្សាទុកសៀវភៅដោយជោគជ័យ!');
    await fetchLibraryData();
  } catch (err) {
    alert(err.response?.data?.message || 'មានបញ្ហាក្នុងការរក្សាទុកសៀវភៅ!');
  } finally {
    isSubmitting.value = false;
  }
};

const deleteBookById = async (bookId) => {
  if (!confirm('តើលោកអ្នកពិតជាចង់លុបសៀវភៅនេះចេញពីបណ្ណាល័យមែនទេ?')) return;
  try {
    const res = await axios.delete(`/api/library/books/${bookId}`);
    showAddBookModal.value = false;
    alert(res.data.message || 'បានលុបសៀវភៅដោយជោគជ័យ!');
    await fetchLibraryData();
  } catch (err) {
    alert('មិនអាចលុបសៀវភៅបានទេ');
  }
};

// Subject Management Actions
const editSubjectItem = (sub) => {
  editingSubject.value = { ...sub };
  subjectForm.value = {
    id: sub.id,
    name: sub.name,
    code: sub.code,
    grade_level: sub.grade_level || '7-12',
    description: sub.description || '',
  };
};

const resetSubjectForm = () => {
  editingSubject.value = { id: null };
  subjectForm.value = { id: null, name: '', code: '', grade_level: '7-12', description: '' };
};

const submitSaveSubject = async () => {
  try {
    if (editingSubject.value.id) {
      const res = await axios.put(`/api/library/subjects/${editingSubject.value.id}`, subjectForm.value);
      alert(res.data.message || 'បានកែប្រែមុខវិជ្ជាដោយជោគជ័យ!');
    } else {
      const res = await axios.post('/api/library/subjects', subjectForm.value);
      alert(res.data.message || 'បានបន្ថែមមុខវិជ្ជាដោយជោគជ័យ!');
    }
    resetSubjectForm();
    await fetchLibraryData();
  } catch (err) {
    alert(err.response?.data?.message || 'មានបញ្ហាក្នុងការរក្សាទុកមុខវិជ្ជា!');
  }
};

const deleteSubjectItem = async (id, name) => {
  if (!confirm(`តើលោកអ្នកពិតជាចង់លុបមុខវិជ្ជា "${name}" មែនទេ?`)) return;
  try {
    const res = await axios.delete(`/api/library/subjects/${id}`);
    alert(res.data.message || 'បានលុបមុខវិជ្ជាដោយជោគជ័យ!');
    await fetchLibraryData();
  } catch (err) {
    alert('មិនអាចលុបមុខវិជ្ជានេះបានទេ');
  }
};

// Borrow Actions
const openBorrowModal = () => {
  const firstAvailBook = booksList.value.find(b => b.available > 0) || booksList.value[0];
  borrowForm.value = {
    book_id: firstAvailBook?.id || '',
    student_id: studentsList.value[0]?.id || '',
    borrow_date: new Date().toISOString().slice(0, 10),
    due_date: new Date(Date.now() + 14 * 86400000).toISOString().slice(0, 10),
  };
  bookSearchQuery.value = firstAvailBook?.title || '';
  studentSearchQuery.value = studentsList.value[0]?.name || '';
  showBookSuggestions.value = false;
  showStudentSuggestions.value = false;
  showBorrowModal.value = true;
};

const quickBorrowForBook = (book) => {
  borrowForm.value = {
    book_id: book.id,
    student_id: studentsList.value[0]?.id || '',
    borrow_date: new Date().toISOString().slice(0, 10),
    due_date: new Date(Date.now() + 14 * 86400000).toISOString().slice(0, 10),
  };
  bookSearchQuery.value = book.title;
  studentSearchQuery.value = studentsList.value[0]?.name || '';
  showBookSuggestions.value = false;
  showStudentSuggestions.value = false;
  showBorrowModal.value = true;
};

const submitBorrowBook = async () => {
  isSubmitting.value = true;
  try {
    const res = await axios.post('/api/library/borrow', borrowForm.value);
    showBorrowModal.value = false;
    alert(res.data.message || 'បានកត់ត្រាការខ្ចីសៀវភៅដោយជោគជ័យ!');
    await fetchLibraryData();
  } catch (err) {
    alert(err.response?.data?.message || 'មានបញ្ហាក្នុងការកត់ត្រាការខ្ចី!');
  } finally {
    isSubmitting.value = false;
  }
};

const handleReturn = async (borrow) => {
  if (!confirm(`តើអ្នកពិតជាបានទទួលសៀវភៅ "${borrow.book}" ត្រឡប់មកវិញហើយមែនទេ?`)) return;
  try {
    const res = await axios.post(`/api/library/return/${borrow.id}`);
    alert(res.data.message || 'បានកត់ត្រាការសងសៀវភៅដោយជោគជ័យ!');
    await fetchLibraryData();
  } catch (err) {
    alert('មិនអាចកត់ត្រាការសងសៀវភៅបានទេ!');
  }
};
</script>

<style scoped>
.apple-sheet-enter-active,
.apple-sheet-leave-active {
  transition: opacity 0.28s cubic-bezier(0.32, 0.72, 0, 1),
    transform 0.32s cubic-bezier(0.32, 0.72, 0, 1);
}
.apple-sheet-enter-from,
.apple-sheet-leave-to {
  opacity: 0;
  transform: scale(0.97) translateY(12px);
}

.apple-controls-enter-active,
.apple-controls-leave-active {
  transition: opacity 0.22s ease, transform 0.22s cubic-bezier(0.32, 0.72, 0, 1);
}
.apple-controls-enter-from,
.apple-controls-leave-to {
  opacity: 0;
  transform: translateY(-6px);
}
</style>
