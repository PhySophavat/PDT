<template>
  <div class="bg-white dark:bg-zinc-900/80 rounded-2xl border border-black/5 dark:border-white/10 shadow-xs overflow-hidden relative font-khmer">
    <!-- Top Progress Bar (Visible whenever loading is true) -->
    <div v-if="loading" class="absolute top-0 left-0 right-0 h-1 bg-blue-100/70 dark:bg-blue-900/30 z-20 overflow-hidden">
      <div class="pdt-indeterminate-bar h-full bg-gradient-to-r from-blue-500 via-indigo-600 to-blue-500 rounded-full"></div>
    </div>

    <div class="overflow-x-auto [scrollbar-width:thin]">
      <table class="w-full min-w-[680px] text-left border-collapse text-xs">
        <thead class="bg-zinc-50/80 dark:bg-white/[0.03] border-b border-black/5 dark:border-white/[0.08] text-zinc-500 dark:text-zinc-400 text-xs font-semibold tracking-wide">
          <slot name="header" />
        </thead>
        <tbody class="divide-y divide-black/5 dark:divide-white/[0.06] text-zinc-700 dark:text-zinc-300">
          <!-- State 1: When actively loading and data is empty -->
          <tr v-if="loading && empty">
            <td :colspan="colSpan" class="py-14 text-center font-khmer bg-slate-50/30 dark:bg-white/[0.02]">
              <div class="flex flex-col items-center justify-center gap-3">
                <div class="relative w-9 h-9">
                  <div class="w-9 h-9 rounded-full border-3 border-blue-100 dark:border-blue-900/30"></div>
                  <div class="absolute inset-0 w-9 h-9 rounded-full border-3 border-blue-600 border-t-transparent animate-spin"></div>
                </div>
                <div class="space-y-1">
                  <p class="text-xs font-bold text-slate-700 dark:text-slate-300">{{ loadingText }}</p>
                  <p class="text-[11px] text-slate-400 dark:text-slate-500">សូមរង់ចាំបន្តិច ប្រព័ន្ធកំពុងទាញយកទិន្នន័យពី Server...</p>
                </div>
              </div>
            </td>
          </tr>

          <!-- State 2: Slot body rendered when not in initial empty loading state -->
          <slot v-else name="body" />
        </tbody>
      </table>
    </div>
    
    <div v-if="$slots.footer" class="p-4 border-t border-black/5 dark:border-white/[0.08] bg-zinc-50/80 dark:bg-white/[0.03] flex items-center justify-between">
      <slot name="footer" />
    </div>
  </div>
</template>

<script setup>
defineProps({
  loading: {
    type: Boolean,
    default: false
  },
  loadingText: {
    type: String,
    default: 'កំពុងទាញយកទិន្នន័យ...'
  },
  empty: {
    type: Boolean,
    default: false
  },
  colSpan: {
    type: [Number, String],
    default: 8
  }
});
</script>

<style scoped>
.pdt-indeterminate-bar {
  position: absolute;
  width: 45%;
  animation: pdt-indeterminate 1.2s infinite ease-in-out;
}
@keyframes pdt-indeterminate {
  0% {
    left: -45%;
  }
  100% {
    left: 100%;
  }
}
</style>
