<template>
  <div class="bg-white/80 dark:bg-[#1C1C1E]/80 backdrop-blur-sm rounded-2xl p-3 sm:p-5 border border-slate-200/60 dark:border-white/[0.08] shadow-[0_2px_10px_rgba(0,0,0,0.02)] dark:shadow-none hover:border-slate-300/60 dark:hover:border-white/[0.12] transition-colors min-w-0">
    <div class="min-w-0 flex-1 pr-1.5 sm:pr-2">
      <p class="text-xs font-medium text-slate-500 dark:text-slate-400 truncate">{{ title }}</p>
      <h3 class="text-sm sm:text-xl lg:text-2xl font-bold text-slate-900 dark:text-white mt-0.5 sm:mt-1 tracking-tight truncate">{{ value }}</h3>
      <p v-if="subtitle" class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5 font-medium truncate">{{ subtitle }}</p>
    </div>
    
    <div 
      :class="[
        'w-10 h-10 sm:w-11 sm:h-11 rounded-2xl flex items-center justify-center border text-base shadow-xs transition-colors shrink-0',
        bgColor || 'bg-slate-100/80 dark:bg-white/[0.06]',
        borderColor || 'border-slate-200/80 dark:border-white/[0.08]',
        iconColor || 'text-slate-700 dark:text-slate-300'
      ]"
    >
      <!-- Green Check Icon -->
      <svg v-if="icon === 'check'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
      </svg>
      <!-- Amber Clock Icon (Late) -->
      <svg v-else-if="icon === 'clock'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
      </svg>
      <!-- Rose X-Circle Icon (Absent) -->
      <svg v-else-if="icon === 'x-circle'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
      </svg>
      <!-- Indigo Document/Calendar Icon (Leave) -->
      <svg v-else-if="icon === 'document'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
      </svg>
      <!-- Book Icon (Subjects) -->
      <svg v-else-if="icon === 'book'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477 4.5 1.253"/>
      </svg>
      <!-- Users Icon (Total Teachers/Students) -->
      <svg v-else-if="icon === 'users'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
      </svg>
      <!-- Graduation Icon (Class) -->
      <svg v-else-if="icon === 'graduation'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5"/>
      </svg>
      <!-- Calendar Icon (Today's hours) -->
      <svg v-else-if="icon === 'calendar'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
      </svg>
      <!-- Shield Icon (Total Parents/Guardians) -->
      <svg v-else-if="icon === 'shield'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
      </svg>
      <!-- Server Icon (Database/System Status) -->
      <svg v-else-if="icon === 'server'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/>
      </svg>
      <!-- User Check Icon (Linked Children) -->
      <svg v-else-if="icon === 'user-check'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0zM13 16h5a2 2 0 002-2V7a2 2 0 00-2-2h-5m0 0a2 2 0 010-4h5a2 2 0 012 2v9M13 16H8a2 2 0 01-2-2V7a2 2 0 012-2h5M13 16v0"/>
      </svg>
      <!-- Default fallback -->
      <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
      </svg>
    </div>
  </div>
</template>

<script setup>
defineProps({
  title: {
    type: String,
    required: true
  },
  value: {
    type: [Number, String],
    required: true
  },
  subtitle: {
    type: String,
    default: ''
  },
  icon: {
    type: String,
    default: ''
  },
  iconColor: {
    type: String,
    default: ''
  },
  bgColor: {
    type: String,
    default: ''
  },
  borderColor: {
    type: String,
    default: ''
  }
});
</script>
