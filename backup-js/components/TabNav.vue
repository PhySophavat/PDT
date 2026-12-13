<template>
  <div class="mt-5 mb-6 inline-flex items-center gap-1 rounded-xl bg-slate-200/70 p-1 overflow-x-auto max-w-full [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
    <button 
      v-for="tab in tabs" 
      :key="tab.id"
      @click="$emit('update:modelValue', tab.id)"
      :class="[
        'px-3.5 py-1.5 rounded-lg text-xs font-medium transition-all inline-flex items-center gap-1.5 whitespace-nowrap flex-shrink-0 cursor-pointer',
        modelValue === tab.id 
          ? 'bg-white text-slate-900 font-medium shadow-xs' 
          : 'text-slate-500 hover:text-slate-800'
      ]"
    >
      <span>{{ tab.label }}</span>
      <span 
        v-if="tab.badge !== undefined && tab.badge !== null && tab.badge > 0" 
        :class="[
          'px-2 py-0.5 rounded-full text-[10px] font-bold',
          modelValue === tab.id 
            ? 'bg-slate-200 text-slate-700' 
            : (tab.badgeColor || 'bg-amber-100 text-amber-800')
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
