<template>
  <div class="space-y-4 sm:space-y-6 font-khmer max-w-full min-w-0 pb-24">
    <!-- Page Header -->
    <PageHeader 
      title="សំណើ និងមតិយោបល់" 
      breadcrumb="សំណើ & មតិយោបល់" 
    />

    <!-- 1. Apple-Style Info Banner (Refined Callout) -->
    <div class="bg-blue-500/[0.06] dark:bg-blue-400/[0.08] border border-blue-500/15 dark:border-blue-400/15 rounded-2xl px-4 py-3.5">
      <div class="flex items-start gap-3">
        <div class="w-8 h-8 rounded-lg bg-blue-500/10 text-blue-600 dark:bg-blue-400/15 dark:text-blue-400 flex items-center justify-center shrink-0">
          <Info class="w-4 h-4" />
        </div>
        <div class="flex-1 min-w-0">
          <h3 class="text-sm font-semibold text-slate-900 dark:text-white mb-1">សេចក្តីណែនាំអំពីប្រអប់ «សំណើ និងមតិយោបល់»</h3>
          <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
            លោកគ្រូ អ្នកគ្រូ និងប្អូនៗសិស្សានុសិស្ស អាចចែករំលែកមតិយោបល់ សំណូមពរសៀវភៅ និងតំណភ្ជាប់ឯកសារសិក្សាមានប្រយោជន៍ ដើម្បីរួមគ្នាអភិវឌ្ឍបណ្ណាល័យឌីជីថលឱ្យកាន់តែប្រសើរឡើង។
          </p>
          <p class="text-xs font-medium text-blue-600 dark:text-blue-400 mt-2 flex items-center gap-1">
            <CircleCheck class="w-3.5 h-3.5" />
            <span>រាល់ការចូលរួមរបស់លោកអ្នក គឺមានតម្លៃសម្រាប់យើងទាំងអស់គ្នា!</span>
          </p>
        </div>
      </div>
    </div>

    <!-- 2. Form សរសេរសំណើ និងមតិយោបល់ -->
    <div class="bg-white dark:bg-zinc-900/80 border border-black/5 dark:border-white/10 rounded-2xl p-6 shadow-xs space-y-5">
      <div class="flex items-center gap-3 border-b border-zinc-200/60 dark:border-white/[0.08] pb-3">
        <div class="w-9 h-9 rounded-xl bg-blue-500/10 text-blue-600 dark:bg-blue-400/15 dark:text-blue-400 flex items-center justify-center shrink-0">
          <Pencil class="w-[18px] h-[18px]" />
        </div>
        <div>
          <h3 class="font-bold text-slate-900 dark:text-white text-sm sm:text-base">ទម្រង់ផ្ញើសំណើ ឬមតិយោបល់</h3>
          <p class="text-[11px] text-slate-500 dark:text-slate-400">សូមបំពេញព័ត៌មានខាងក្រោមដើម្បីផ្ញើផ្ទាល់ជូនគណៈគ្រប់គ្រងសាលា</p>
        </div>
      </div>

      <!-- Success Alert Banner if just submitted -->
      <div v-if="submitSuccessMessage" class="p-3.5 bg-emerald-50/80 dark:bg-emerald-900/30 border border-emerald-200/80 dark:border-emerald-900/50 rounded-2xl flex items-center justify-between text-xs text-emerald-800 dark:text-emerald-200 animate-fadeIn">
        <div class="flex items-center gap-2">
          <CircleCheck class="w-4 h-4 text-emerald-600 dark:text-emerald-400 shrink-0" />
          <span class="font-bold">{{ submitSuccessMessage }}</span>
        </div>
        <button type="button" @click="submitSuccessMessage = ''" class="text-emerald-500 dark:text-emerald-400 hover:text-emerald-700 dark:hover:text-emerald-300 cursor-pointer">
          <X class="w-4 h-4" />
        </button>
      </div>

      <form @submit.prevent="submitFeedbackRequest" class="space-y-5">
        <!-- Topic / Title -->
        <div>
          <label class="flex items-center gap-1.5 text-xs font-bold text-slate-700 dark:text-zinc-200 mb-1.5">
            <Type class="w-3.5 h-3.5 text-blue-600 dark:text-blue-400" />
            <span>ចំណងជើង ឬប្រធានបទសំណើ *</span>
          </label>
          <input 
            v-model="form.title" 
            type="text" 
            required 
            placeholder="ឧ. សៀវភៅលំហាត់គណិតវិទ្យាត្រៀមបាក់ឌុប ឬ សំណើបន្ថែមម៉ោងពិសោធន៍ STEM..."
            class="w-full px-3.5 py-2.5 bg-zinc-50/70 dark:bg-zinc-800/70 border border-black/10 dark:border-white/10 focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 rounded-xl text-sm font-medium text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-500 transition-all"
          />
        </div>

        <!-- Message / Note -->
        <div>
          <label class="flex items-center gap-1.5 text-xs font-bold text-slate-700 dark:text-zinc-200 mb-1.5">
            <AlignLeft class="w-3.5 h-3.5 text-blue-600 dark:text-blue-400" />
            <span>ខ្លឹមសារសំណើ ឬមតិយោបល់ *</span>
          </label>
          <textarea 
            v-model="form.note" 
            rows="5"
            required
            placeholder="សូមសរសេរខ្លឹមសារលម្អិតនៃសំណើ ឬមតិយោបល់របស់អ្នកនៅទីនេះ..."
            class="w-full px-3.5 py-2.5 bg-zinc-50/70 dark:bg-zinc-800/70 border border-black/10 dark:border-white/10 focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 rounded-xl text-sm transition-all leading-relaxed resize-y text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-500"
          ></textarea>
        </div>

        <!-- Link input (NO file upload as requested) -->
        <div>
          <label class="text-xs font-bold text-slate-700 dark:text-zinc-200 mb-1.5 flex items-center gap-1.5">
            <Link2 class="w-3.5 h-3.5 text-blue-600 dark:text-blue-400" />
            <span>តំណភ្ជាប់ឯកសារ (Link: Google Drive, Telegram, Website, YouTube)</span>
            <span class="ml-auto bg-zinc-100 dark:bg-white/[0.06] text-zinc-500 dark:text-zinc-400 text-xs px-2 py-0.5 rounded-full shrink-0">ស្រេចចិត្ត (បើមាន)</span>
          </label>
          <div class="relative">
            <Globe class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-zinc-400 dark:text-zinc-500 pointer-events-none" />
            <input 
              v-model="form.file_url" 
              type="url" 
              placeholder="https://drive.google.com/... ឬ https://t.me/..."
              class="w-full pl-10 pr-4 py-2.5 bg-zinc-50/70 dark:bg-zinc-800/70 border border-black/10 dark:border-white/10 focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 rounded-xl text-sm font-mono text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-500 transition-all"
            />
          </div>
          <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1.5 flex items-center gap-1">
            <Info class="w-3.5 h-3.5 text-blue-600 dark:text-blue-400 shrink-0" />
            <span>សូមបិទភ្ជាប់តំណភ្ជាប់ (Link) Google Drive ឬ Telegram ដែលបើកសិទ្ធិមើលជាសាធារណៈ</span>
          </p>
        </div>

        <!-- Action button: Full-width on mobile, Apple Blue -->
        <div class="pt-1 flex justify-end">
          <button 
            type="submit" 
            :disabled="isSubmitting"
            class="w-full sm:w-auto sm:min-w-[220px] px-6 py-2.5 bg-blue-600 hover:bg-blue-500 active:scale-[0.99] text-white font-medium rounded-xl shadow-xs transition-all flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <LoaderCircle v-if="isSubmitting" class="w-4 h-4 animate-spin" />
            <Send v-else class="w-4 h-4" />
            <span>{{ isSubmitting ? 'កំពុងផ្ញើ...' : 'ផ្ញើសំណើ ឬមតិយោបល់' }}</span>
          </button>
        </div>
      </form>
    </div>

    <!-- 3. Admin Only Section: Incoming Requests Inbox -->
    <div v-if="isAdmin" class="space-y-4 pt-2">
      <div class="bg-white dark:bg-zinc-900/80 border border-black/5 dark:border-white/10 rounded-2xl p-4 sm:p-5 shadow-xs space-y-5">
        <div class="border-b border-zinc-200/60 dark:border-white/[0.08] pb-4">
          <h3 class="font-bold text-slate-900 dark:text-white text-base sm:text-lg flex items-center gap-2">
            <Inbox class="w-5 h-5 text-blue-600 dark:text-blue-400" />
            <span>ប្រអប់ទទួលសំណើ និងមតិយោបល់</span>
          </h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">សំណើ និងមតិយោបល់ដែលបានផ្ញើមកពីលោកគ្រូ អ្នកគ្រូ និងសិស្សានុសិស្ស</p>
        </div>

        <!-- Metrics & Search Controls -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
          <!-- Segmented Filter Control -->
          <div class="inline-flex items-center bg-black/5 dark:bg-white/[0.06] border border-black/5 dark:border-white/10 p-1 rounded-xl overflow-x-auto no-scrollbar whitespace-nowrap max-w-full">
            <button
              type="button"
              @click="roleFilter = 'all'"
              :class="[
                'px-3 py-1.5 rounded-lg text-xs whitespace-nowrap transition-colors cursor-pointer flex items-center gap-1.5',
                roleFilter === 'all' 
                  ? 'bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white shadow-xs rounded-lg font-medium' 
                  : 'text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-white rounded-lg transition-colors font-medium'
              ]"
            >
              <span>ទាំងអស់</span>
              <span class="px-1.5 py-0.5 rounded-md text-[10px] font-semibold tabular-nums" :class="roleFilter === 'all' ? 'bg-black/[0.08] dark:bg-white/15' : 'bg-black/[0.06] dark:bg-white/[0.08] text-zinc-500 dark:text-zinc-400'">{{ counts.all }}</span>
            </button>

            <button
              type="button"
              @click="roleFilter = 'student'"
              :class="[
                'px-3 py-1.5 rounded-lg text-xs whitespace-nowrap transition-colors cursor-pointer flex items-center gap-1.5',
                roleFilter === 'student' 
                  ? 'bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white shadow-xs rounded-lg font-medium' 
                  : 'text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-white rounded-lg transition-colors font-medium'
              ]"
            >
              <span>ពីសិស្សានុសិស្ស</span>
              <span class="px-1.5 py-0.5 rounded-md text-[10px] font-semibold tabular-nums" :class="roleFilter === 'student' ? 'bg-black/[0.08] dark:bg-white/15' : 'bg-black/[0.06] dark:bg-white/[0.08] text-zinc-500 dark:text-zinc-400'">{{ counts.students }}</span>
            </button>

            <button
              type="button"
              @click="roleFilter = 'teacher'"
              :class="[
                'px-3 py-1.5 rounded-lg text-xs whitespace-nowrap transition-colors cursor-pointer flex items-center gap-1.5',
                roleFilter === 'teacher' 
                  ? 'bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white shadow-xs rounded-lg font-medium' 
                  : 'text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-white rounded-lg transition-colors font-medium'
              ]"
            >
              <span>ពីលោកគ្រូ/អ្នកគ្រូ</span>
              <span class="px-1.5 py-0.5 rounded-md text-[10px] font-semibold tabular-nums" :class="roleFilter === 'teacher' ? 'bg-black/[0.08] dark:bg-white/15' : 'bg-black/[0.06] dark:bg-white/[0.08] text-zinc-500 dark:text-zinc-400'">{{ counts.teachers }}</span>
            </button>

            <button
              type="button"
              @click="roleFilter = 'link'"
              :class="[
                'px-3 py-1.5 rounded-lg text-xs whitespace-nowrap transition-colors cursor-pointer flex items-center gap-1.5',
                roleFilter === 'link' 
                  ? 'bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white shadow-xs rounded-lg font-medium' 
                  : 'text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-white rounded-lg transition-colors font-medium'
              ]"
            >
              <span>មានតំណភ្ជាប់ Link</span>
              <span class="px-1.5 py-0.5 rounded-md text-[10px] font-semibold tabular-nums" :class="roleFilter === 'link' ? 'bg-black/[0.08] dark:bg-white/15' : 'bg-black/[0.06] dark:bg-white/[0.08] text-zinc-500 dark:text-zinc-400'">{{ counts.links }}</span>
            </button>
          </div>

          <!-- Search Input -->
          <div class="relative w-full lg:w-72 shrink-0">
            <Search class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-zinc-400 dark:text-zinc-500 pointer-events-none" />
            <input 
              v-model="searchQuery"
              type="text"
              placeholder="ស្វែងរកតាមចំណងជើង, ឈ្មោះ..."
              class="w-full pl-10 pr-4 h-10 bg-black/[0.03] dark:bg-white/[0.05] border border-black/10 dark:border-white/10 rounded-xl text-sm text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-500 focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 outline-none transition-all"
            />
          </div>
        </div>

        <!-- Feed List -->
        <div v-if="isLoading" class="py-12 text-center text-slate-500 dark:text-zinc-400 text-sm">
          <LoaderCircle class="w-8 h-8 animate-spin text-blue-600 dark:text-blue-400 mx-auto mb-2" />
          <p>កំពុងផ្ទុកបញ្ជីសំណើ និងមតិយោបល់...</p>
        </div>

        <div v-else-if="filteredRequests.length === 0" class="py-12 px-4 text-center bg-zinc-50/50 dark:bg-white/[0.03] rounded-2xl border border-zinc-200/60 dark:border-white/[0.08] space-y-3">
          <div class="w-12 h-12 mx-auto rounded-2xl bg-black/[0.04] dark:bg-white/[0.05] text-zinc-400 dark:text-zinc-500 flex items-center justify-center">
            <Inbox class="w-5 h-5" />
          </div>
          <div class="space-y-1">
            <p class="font-bold text-slate-900 dark:text-white text-sm">មិនទាន់មានសំណើ ឬមតិយោបល់ផ្ញើមកនៅឡើយទេ</p>
            <p class="text-xs text-slate-500 dark:text-slate-400">សំណើ និងមតិយោបល់ថ្មីៗពីសិស្ស និងគ្រូនឹងបង្ហាញនៅទីនេះ</p>
          </div>
        </div>

        <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div 
            v-for="req in filteredRequests" 
            :key="req.id"
            class="bg-white dark:bg-zinc-900/80 border border-black/5 dark:border-white/10 rounded-2xl p-5 shadow-xs hover:border-black/10 dark:hover:border-white/20 transition space-y-4 flex flex-col justify-between"
          >
            <div class="space-y-4">
              <!-- Post Header: Requester avatar, name, role badge, grade, time -->
              <div class="flex items-start justify-between gap-2">
                <div class="flex items-center gap-3 min-w-0">
                  <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-600 dark:bg-blue-400/15 dark:text-blue-400 flex items-center justify-center text-sm font-bold shrink-0">
                    {{ req.requested_by_name?.charAt(0) || 'ស' }}
                  </div>
                  <div class="min-w-0">
                    <div class="flex items-center gap-1.5 flex-wrap">
                      <span class="font-bold text-slate-900 dark:text-white text-sm truncate">{{ req.requested_by_name }}</span>
                      <span 
                        :class="[
                          'px-2.5 py-0.5 rounded-lg text-[10px] font-semibold border whitespace-nowrap',
                          req.requested_by_role === 'teacher' ? 'bg-emerald-500/10 text-emerald-600 dark:bg-emerald-400/15 dark:text-emerald-400 border-emerald-500/20 dark:border-emerald-400/20' :
                          req.requested_by_role === 'admin' ? 'bg-violet-500/10 text-violet-600 dark:bg-violet-400/15 dark:text-violet-400 border-violet-500/20 dark:border-violet-400/20' :
                          'bg-blue-500/10 text-blue-600 dark:bg-blue-400/15 dark:text-blue-400 border-blue-500/20 dark:border-blue-400/20'
                        ]"
                      >
                        {{ req.requested_by_role === 'teacher' ? 'លោកគ្រូ/អ្នកគ្រូ' : req.requested_by_role === 'admin' ? 'រដ្ឋបាល' : 'សិស្ស' }}
                      </span>
                      <span v-if="req.grade && req.grade !== 'ទូទៅ'" class="px-2.5 py-0.5 rounded-lg text-[10px] bg-zinc-100 dark:bg-white/[0.06] text-zinc-600 dark:text-zinc-300 font-semibold">
                        {{ req.grade.includes('ថ្នាក់') ? req.grade : 'ថ្នាក់ទី ' + req.grade }}
                      </span>
                    </div>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 flex items-center gap-1.5">
                      <Clock class="w-3 h-3" />
                      <span>{{ req.time_ago }} ({{ req.created_at }})</span>
                    </p>
                  </div>
                </div>
              </div>

              <!-- Title & Note -->
              <div>
                <h4 class="font-bold text-slate-900 dark:text-white text-sm leading-snug">{{ req.title }}</h4>
                <p class="text-xs text-slate-600 dark:text-slate-400 mt-2 leading-relaxed whitespace-pre-line bg-zinc-50/50 dark:bg-white/[0.03] p-3 rounded-xl border border-zinc-200/50 dark:border-white/[0.08]">
                  {{ req.note }}
                </p>
              </div>

              <!-- Attached External Link (Google Drive / Telegram / etc.) -->
              <div v-if="req.file_url" class="p-3 bg-blue-50/70 dark:bg-blue-500/[0.08] border border-blue-200/50 dark:border-blue-400/20 rounded-xl flex items-center justify-between gap-3 text-xs">
                <div class="flex items-center gap-2 overflow-hidden">
                  <div class="w-7 h-7 rounded-lg bg-blue-600 text-white flex items-center justify-center shrink-0">
                    <Link2 class="w-3.5 h-3.5" />
                  </div>
                  <div class="truncate">
                    <p class="text-[10px] text-blue-600 dark:text-blue-400 font-semibold">{{ linkHostLabel(req.file_url) }}</p>
                    <a 
                      :href="req.file_url" 
                      target="_blank" 
                      rel="noopener noreferrer"
                      class="font-mono text-blue-700 dark:text-blue-300 hover:text-blue-900 dark:hover:text-blue-200 hover:underline truncate block"
                    >
                      {{ req.file_url }}
                    </a>
                  </div>
                </div>
                <a 
                  :href="req.file_url" 
                  target="_blank" 
                  rel="noopener noreferrer" 
                  class="px-3 py-1.5 bg-blue-600 hover:bg-blue-500 text-white rounded-lg text-[11px] font-bold shrink-0 transition flex items-center gap-1 shadow-xs"
                >
                  <span>បើកមើល</span>
                  <ArrowUpRight class="w-3 h-3" />
                </a>
              </div>

              <!-- Admin Feedback / Official Reply (if any) -->
              <div v-if="req.admin_feedback" class="p-3 bg-emerald-50/70 dark:bg-emerald-500/[0.08] border border-emerald-200/50 dark:border-emerald-400/20 rounded-xl space-y-1">
                <div class="flex items-center gap-1.5 text-emerald-800 dark:text-emerald-200 text-xs font-bold">
                  <CircleCheck class="w-4 h-4 text-emerald-600 dark:text-emerald-400 shrink-0" />
                  <span>ការឆ្លើយតបផ្លូវការពីរដ្ឋបាលសាលា</span>
                  <span v-if="req.reviewed_by" class="text-[10px] text-emerald-600 dark:text-emerald-400 font-normal">({{ req.reviewed_by }})</span>
                </div>
                <p class="text-xs text-emerald-900/90 dark:text-emerald-100 whitespace-pre-line pl-4 border-l-2 border-emerald-400">
                  {{ req.admin_feedback }}
                </p>
              </div>
            </div>

            <!-- Post Footer: Action Buttons (Delete & Official Reply) -->
            <div class="pt-3 border-t border-zinc-200/60 dark:border-white/[0.08] flex items-center justify-between gap-3 flex-wrap">
              <!-- Delete Button -->
              <button 
                type="button" 
                @click="deleteRequest(req)" 
                title="លុបសំណើនេះ"
                class="px-3.5 py-2 text-rose-600 dark:text-rose-400 hover:text-rose-700 dark:hover:text-rose-300 bg-rose-50 dark:bg-rose-900/30 hover:bg-rose-100/80 dark:hover:bg-rose-900/50 border border-rose-200/60 dark:border-rose-900/50 rounded-xl text-xs font-semibold flex items-center gap-1.5 transition active:scale-95 cursor-pointer shadow-2xs"
              >
                <Trash2 class="w-3.5 h-3.5" />
                <span>លុប</span>
              </button>

              <!-- Official Reply Button -->
              <button
                type="button"
                @click="openReplyModal(req)"
                class="px-4 py-2 bg-blue-600 hover:bg-blue-500 active:scale-[0.99] text-white rounded-xl text-xs font-semibold transition flex items-center gap-1.5 cursor-pointer shadow-sm shadow-blue-500/20"
              >
                <Reply class="w-3.5 h-3.5" />
                <span>{{ req.admin_feedback ? 'កែសម្រួលការឆ្លើយតប' : 'ឆ្លើយតបផ្លូវការ' }}</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Admin Official Reply Modal -->
    <div 
      v-if="showReplyModal" 
      class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 animate-fadeIn font-khmer"
    >
      <div class="bg-white dark:bg-zinc-900/80 rounded-3xl max-w-lg w-full p-5 sm:p-6 shadow-2xl border border-black/5 dark:border-white/10 space-y-4">
        <div class="flex items-center justify-between border-b border-zinc-200/60 dark:border-white/[0.08] pb-3">
          <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-xl bg-blue-500/10 text-blue-600 dark:bg-blue-400/15 dark:text-blue-400 flex items-center justify-center shrink-0">
              <Reply class="w-4 h-4" />
            </div>
            <h3 class="font-bold text-slate-900 dark:text-white text-sm">ឆ្លើយតបផ្លូវការទៅកាន់សំណើ</h3>
          </div>
          <button 
            type="button" 
            @click="showReplyModal = false" 
            class="w-8 h-8 rounded-full text-slate-400 dark:text-slate-500 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-zinc-100/80 dark:hover:bg-white/[0.08] flex items-center justify-center text-xl cursor-pointer transition"
          >
            ✕
          </button>
        </div>

        <form @submit.prevent="submitReply" class="space-y-4">
          <div class="p-3 bg-zinc-50/50 dark:bg-white/[0.03] rounded-xl border border-zinc-200/50 dark:border-white/[0.08]">
            <p class="text-xs text-slate-500 dark:text-slate-400 font-semibold">ប្រធានបទ៖</p>
            <p class="text-xs font-bold text-slate-900 dark:text-white">{{ replyTargetRequest?.title }}</p>
            <p class="text-[11px] text-slate-500 dark:text-slate-400">ពី៖ {{ replyTargetRequest?.requested_by_name }} ({{ replyTargetRequest?.requested_by_role === 'teacher' ? 'គ្រូបង្រៀន' : 'សិស្ស' }})</p>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">ខ្លឹមសារឆ្លើយតបពីរដ្ឋបាលសាលា *</label>
            <textarea 
              v-model="replyMessage" 
              rows="5" 
              required
              placeholder="សរសេរការឆ្លើយតប ឬដំណោះស្រាយពីរដ្ឋបាល..."
              class="w-full px-3.5 py-2.5 bg-zinc-50/70 dark:bg-zinc-800/70 border border-black/10 dark:border-white/10 focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 rounded-xl text-sm transition-all leading-relaxed resize-y text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-500"
            ></textarea>
          </div>

          <div class="pt-1 flex items-center justify-end gap-2">
            <button 
              type="button" 
              @click="showReplyModal = false" 
              class="px-4 py-2.5 bg-white dark:bg-zinc-800 border border-zinc-300/80 dark:border-white/[0.12] text-slate-700 dark:text-slate-200 rounded-xl text-xs font-semibold hover:bg-zinc-100 dark:hover:bg-zinc-700/50 transition cursor-pointer"
            >
              បោះបង់
            </button>
            <button 
              type="submit" 
              :disabled="isSubmittingReply"
              class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-semibold transition flex items-center gap-1.5 shadow-sm shadow-blue-500/20 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
            >
              <LoaderCircle v-if="isSubmittingReply" class="w-4 h-4 animate-spin" />
              <span>{{ isSubmittingReply ? 'កំពុងរក្សាទុក...' : 'រក្សាទុកការឆ្លើយតប' }}</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';
import PageHeader from '../components/PageHeader.vue';
import { Info, Pencil, Type, AlignLeft, Link2, Globe, Send, Search, Inbox, Clock, Trash2, Reply, CircleCheck, X, ArrowUpRight, LoaderCircle } from 'lucide-vue-next';

const currentUser = ref(window.__INITIAL_USER__ || {});
const userRole = computed(() => {
  const r = (currentUser.value?.role || '').toLowerCase();
  if (r.includes('admin')) return 'admin';
  if (r.includes('teacher') || r.includes('គ្រូ')) return 'teacher';
  return 'student';
});
const isAdmin = computed(() => 
  userRole.value === 'admin' || 
  Boolean(currentUser.value?.is_super_admin) || 
  currentUser.value?.role_khmer === 'អគ្គអ្នកគ្រប់គ្រង' || 
  currentUser.value?.role_khmer === 'អ្នកគ្រប់គ្រង'
);

const requestsList = ref([]);
const counts = ref({ all: 0, students: 0, teachers: 0, links: 0 });
const isLoading = ref(true);
const roleFilter = ref('all'); // all, student, teacher, link
const searchQuery = ref('');

// Collapsible Welcome Notice State (Compact on mobile)
const showWelcomeNotice = ref(false);

// Form State
const isSubmitting = ref(false);
const submitSuccessMessage = ref('');
const form = ref({
  title: '',
  file_url: '',
  note: '',
});

// Admin Reply Modal State
const showReplyModal = ref(false);
const isSubmittingReply = ref(false);
const replyTargetRequest = ref(null);
const replyMessage = ref('');

const linkHostLabel = (url) => {
  try {
    const host = new URL(url).hostname.replace(/^www\./, '');
    if (host.includes('drive.google.com')) return 'Google Drive';
    if (host === 't.me' || host.includes('telegram')) return 'Telegram';
    if (host.includes('youtube.com') || host === 'youtu.be') return 'YouTube';
    return host || 'តំណភ្ជាប់ឯកសារ';
  } catch (e) {
    return 'តំណភ្ជាប់ឯកសារ';
  }
};

const filteredRequests = computed(() => {
  let list = requestsList.value;
  if (roleFilter.value === 'student') {
    list = list.filter(r => r.requested_by_role === 'student');
  } else if (roleFilter.value === 'teacher') {
    list = list.filter(r => r.requested_by_role === 'teacher');
  } else if (roleFilter.value === 'link') {
    list = list.filter(r => !!r.file_url);
  }

  if (searchQuery.value.trim()) {
    const q = searchQuery.value.toLowerCase().trim();
    list = list.filter(r => 
      (r.title && r.title.toLowerCase().includes(q)) ||
      (r.requested_by_name && r.requested_by_name.toLowerCase().includes(q)) ||
      (r.note && r.note.toLowerCase().includes(q))
    );
  }
  return list;
});

const fetchRequests = async () => {
  // Only Admin needs to fetch the list of submitted requests
  if (!isAdmin.value) {
    isLoading.value = false;
    return;
  }
  isLoading.value = true;
  try {
    const res = await axios.get('/api/library/requests', { params: { _t: Date.now() } });
    if (res.data) {
      requestsList.value = res.data.requests || [];
      counts.value = res.data.counts || { all: 0, students: 0, teachers: 0, links: 0 };
    }
  } catch (err) {
    console.error('Failed to fetch requests:', err);
  } finally {
    isLoading.value = false;
  }
};

const resetForm = () => {
  form.value = {
    title: '',
    file_url: '',
    note: '',
  };
};

const submitFeedbackRequest = async () => {
  if (!form.value.title?.trim() || !form.value.note?.trim()) {
    alert('សូមបញ្ចូលចំណងជើង និងខ្លឹមសារសំណើ ឬមតិយោបល់');
    return;
  }
  isSubmitting.value = true;
  submitSuccessMessage.value = '';
  try {
    const senderRealName = currentUser.value?.student_name || currentUser.value?.name || '';
    const payload = {
      title: form.value.title.trim(),
      note: form.value.note.trim(),
      file_url: form.value.file_url?.trim() || null,
      requested_by_name: senderRealName !== 'Student' ? senderRealName : '',
      grade: currentUser.value?.student_grade || currentUser.value?.student?.grade || currentUser.value?.grade || (userRole.value === 'teacher' ? 'គ្រូបង្រៀន' : (userRole.value === 'admin' ? 'រដ្ឋបាល' : 'ទូទៅ')),
    };
    const res = await axios.post('/api/library/requests', payload);
    if (res.data?.success) {
      resetForm();
      submitSuccessMessage.value = 'សំណើ ឬមតិយោបល់របស់អ្នកត្រូវបានផ្ញើជូនគណៈគ្រប់គ្រងសាលាដោយជោគជ័យ!';
      if (isAdmin.value) {
        await fetchRequests();
      }
      window.dispatchEvent(new CustomEvent('pdt-data-updated'));
    }
  } catch (err) {
    console.error('Error submitting feedback:', err);
    alert(err.response?.data?.message || 'មានបញ្ហាក្នុងការផ្ញើសំណើ');
  } finally {
    isSubmitting.value = false;
  }
};

const openReplyModal = (req) => {
  replyTargetRequest.value = req;
  replyMessage.value = req.admin_feedback || '';
  showReplyModal.value = true;
};

const submitReply = async () => {
  if (!replyTargetRequest.value) return;
  isSubmittingReply.value = true;
  try {
    const res = await axios.put(`/api/library/requests/${replyTargetRequest.value.id}/status`, {
      status: 'published',
      admin_feedback: replyMessage.value
    });
    if (res.data?.success) {
      window.dispatchEvent(new CustomEvent('pdt-notif-remove', { detail: { id: `book-request-${replyTargetRequest.value.id}` } }));
      try { localStorage.setItem('pdt_sync_ts', String(Date.now())); } catch (e) {}
      showReplyModal.value = false;
      alert('បានកត់ត្រាការឆ្លើយតបដោយជោគជ័យ!');
      await fetchRequests();
      window.dispatchEvent(new CustomEvent('pdt-data-updated'));
    }
  } catch (err) {
    console.error('Failed to reply:', err);
    alert('មានបញ្ហាក្នុងការឆ្លើយតប');
  } finally {
    isSubmittingReply.value = false;
  }
};

const deleteRequest = async (req) => {
  if (!confirm(`តើអ្នកពិតជាចង់លុបសំណើ «${req.title}» នេះមែនទេ?`)) return;
  try {
    const res = await axios.delete(`/api/library/requests/${req.id}`);
    if (res.data?.success) {
      window.dispatchEvent(new CustomEvent('pdt-notif-remove', { detail: { id: `book-request-${req.id}` } }));
      try { localStorage.setItem('pdt_sync_ts', String(Date.now())); } catch (e) {}
      await fetchRequests();
      window.dispatchEvent(new CustomEvent('pdt-data-updated'));
    }
  } catch (err) {
    console.error('Failed to delete:', err);
    alert('មិនអាចលុបបានទេ');
  }
};

onMounted(() => {
  resetForm();
  fetchRequests();
});
</script>
