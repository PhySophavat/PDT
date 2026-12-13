<template>
  <div class="mt-5 mb-6 inline-flex items-center gap-1 rounded-2xl bg-zinc-200/80 dark:bg-white/[0.06] border border-zinc-300/50 dark:border-white/[0.08] p-1 overflow-x-auto max-w-full [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
    <button 
      v-for="tab in tabs" 
      :key="tab.id"
      @click="$emit('update:modelValue', tab.id)"
      :class="[
        'px-3.5 py-1.5 rounded-xl text-xs font-medium transition-all inline-flex items-center gap-1.5 whitespace-nowrap flex-shrink-0 cursor-pointer',
        modelValue === tab.id 
          ? 'bg-white text-zinc-900 font-semibold shadow-sm dark:bg-zinc-800 dark:text-white dark:ring-1 dark:ring-white/15' 
          : 'text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-zinc-200 font-medium transition-colors'
      ]"
    >
      <span>{{ tab.label }}</span>
      <span 
        v-if="tab.badge !== undefined && tab.badge !== null && tab.badge > 0" 
        :class="[
          'px-2 py-0.5 rounded-full text-[10px] font-bold',
          modelValue === tab.id 
            ? 'bg-zinc-200 text-zinc-700 dark:bg-zinc-700 dark:text-zinc-200' 
            : (tab.badgeColor || 'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300')
        ]"
      >
        {{ tab.badge }}
      </span>
    </button>
  </div>
</template>

<script setup>
defineProps({
  tabs: {
    type: Array,
    required: true
  },
  modelValue: {
    type: [String, Number],
    required: true
  }
});

defineEmits(['update:modelValue']);
</script>
