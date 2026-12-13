<template>
  <div 
    class="justify-between gap-2.5 sm:gap-4 max-w-full"
    :class="stackOnMobile ? 'flex flex-col sm:flex-row sm:items-center' : 'flex items-center'"
  >
    <div class="min-w-0 flex-1">
      <h1 class="text-base sm:text-2xl font-bold text-slate-900 dark:text-white tracking-tight leading-snug truncate">{{ title }}</h1>
      <nav class="flex items-center gap-1.5 text-[11px] sm:text-xs text-slate-500 dark:text-slate-400 mt-0.5 truncate">
        <span>{{ $t('common.home') }}</span>
        <span>&raquo;</span>
        <span class="text-[#0071E3] dark:text-[#0A84FF] font-medium truncate">{{ breadcrumb || title }}</span>
      </nav>
    </div>

    <div 
      v-if="actionLabel || $slots.extraActions" 
      class="flex items-center gap-1.5 sm:gap-2 max-w-full overflow-x-auto py-0.5 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden shrink-0 sm:shrink" 
      :class="{ 'w-full sm:w-auto self-start sm:self-center': stackOnMobile }"
    >
      <slot name="extraActions"></slot>
      <button 
        v-if="actionLabel"
        @click="$emit('action')" 
        class="inline-flex items-center gap-1.5 sm:gap-2 px-3 sm:px-5 py-1.5 sm:py-2.5 bg-[#0071E3] hover:bg-blue-700 dark:hover:bg-[#0A84FF] text-white text-xs font-semibold rounded-full shadow-xs shadow-[#0071E3]/20 dark:shadow-[#0A84FF]/20 transition-all hover:shadow-sm hover:shadow-[#0071E3]/30 dark:hover:shadow-[#0A84FF]/30 active:scale-95 cursor-pointer shrink-0 whitespace-nowrap"
      >
        <!-- Plus SVG icon -->
        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
        </svg>
        <span>{{ actionLabel }}</span>
      </button>
    </div>
  </div>
</template>

<script setup>
defineProps({
  title: {
    type: String,
    required: true
  },
  breadcrumb: {
    type: String,
    default: ''
  },
  actionLabel: {
    type: String,
    default: ''
  },
  stackOnMobile: {
    type: Boolean,
    default: false
  }
});

defineEmits(['action']);
</script>
