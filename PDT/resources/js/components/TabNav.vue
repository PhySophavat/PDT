<template>
  <div class="mt-5 mb-6 max-w-full overflow-x-auto [mask-image:linear-gradient(to_right,black_calc(100%-2rem),transparent)] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
    <div class="inline-flex items-center gap-1 rounded-xl bg-black/5 dark:bg-white/5 border border-black/5 dark:border-white/10 p-1">
      <button
        v-for="tab in tabs"
        :key="tab.id"
        @click="$emit('update:modelValue', tab.id)"
        :class="[
          'px-3.5 py-1.5 rounded-xl text-xs font-medium transition-all duration-200 [transition-timing-function:cubic-bezier(0.25,0.1,0.25,1)] inline-flex items-center gap-1.5 whitespace-nowrap flex-shrink-0 cursor-pointer',
          modelValue === tab.id
            ? 'bg-white dark:bg-zinc-800 shadow-xs text-zinc-900 dark:text-white font-semibold'
            : 'text-zinc-600 hover:text-zinc-900 dark:text-[#8E8E93] dark:hover:text-[#F5F5F7] font-medium'
        ]"
      >
        <span v-if="tab.icon" class="inline-flex items-center"><i :class="tab.icon"></i></span>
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
