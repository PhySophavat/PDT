<template>
  <div class="min-h-screen bg-[#F5F5F7] dark:bg-[#0B0D12]" :class="{ 'dark': isDark }">
    <AdminLayout>
      <div
        v-if="error"
        role="alert"
        aria-live="assertive"
        class="font-noto-khmer max-w-md mx-auto my-8 px-5 py-6 sm:p-7 bg-white dark:bg-[#1C1C1E] rounded-2xl border border-slate-200/70 dark:border-white/[0.08] text-center"
      >
        <div class="w-11 h-11 mx-auto rounded-full bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400 flex items-center justify-center text-lg">
          <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <h3 class="mt-4 text-base font-semibold text-slate-900 dark:text-[#F5F5F7]">មិនអាចផ្ទុកទំព័របានទេ</h3>
        <p class="mt-2 text-sm leading-[1.9] text-slate-600 dark:text-slate-300">
          {{ error.message || 'សូមព្យាយាមម្តងទៀត ឬផ្ទុកទំព័រឡើងវិញ។' }}
        </p>
        <button 
          type="button"
          @click="reloadPage" 
          class="mt-5 px-5 py-2.5 bg-[#0071E3] hover:bg-blue-700 dark:bg-[#0A84FF] dark:hover:bg-blue-600 text-white rounded-xl text-sm font-semibold transition inline-flex items-center justify-center gap-2 cursor-pointer"
        >
          <i class="fa-solid fa-arrow-rotate-right"></i>
          <span>ផ្ទុកទំព័រឡើងវិញ</span>
        </button>
      </div>
      <router-view v-else v-slot="{ Component }">
        <keep-alive>
          <component :is="Component" :key="`${route.fullPath}:${reloadNonce}`" />
        </keep-alive>
      </router-view>
    </AdminLayout>
    <!-- Global Modern Floating Toast Notifications (No more blocking browser alert dialogs!) -->
    <ToastContainer />

    <!-- Floating Live Update Banner when new version is ready -->
    <transition
      enter-active-class="transition duration-300 ease-out"
      enter-from-class="opacity-0 translate-y-6 scale-95"
      enter-to-class="opacity-100 translate-y-0 scale-100"
      leave-active-class="transition duration-200 ease-in"
      leave-from-class="opacity-100 translate-y-0 scale-100"
      leave-to-class="opacity-0 translate-y-6 scale-95"
    >
      <div 
        v-if="isUpdateAvailable"
        class="fixed bottom-6 left-1/2 -translate-x-1/2 z-[99999] bg-slate-900/95 dark:bg-slate-900/95 text-white backdrop-blur-md px-4 py-2.5 rounded-2xl shadow-2xl border border-indigo-500/40 flex items-center gap-3 font-khmer text-xs"
      >
        <div class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping shrink-0"></div>
        <div class="flex items-center gap-1.5">
          <span class="font-bold text-indigo-300">🎉 កំណែអាប់ដេតថ្មី!</span>
          <span class="text-slate-300 hidden sm:inline">ប្រព័ន្ធទើបតែទទួលបានមុខងារថ្មីៗ។</span>
        </div>
        <button 
          type="button" 
          @click="applyUpdateNow" 
          :disabled="isUpdatingNow"
          class="ml-2 px-3 py-1 bg-gradient-to-r from-indigo-500 to-blue-600 hover:from-indigo-600 hover:to-blue-700 active:scale-95 text-white rounded-xl font-bold transition flex items-center gap-1.5 shadow-md shadow-indigo-500/30 cursor-pointer text-xs"
        >
          <i class="fa-solid fa-arrows-rotate" :class="{ 'fa-spin': isUpdatingNow }"></i>
          <span>{{ isUpdatingNow ? 'កំពុងអាប់ដេត...' : 'អាប់ដេតឥឡូវនេះ' }}</span>
        </button>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { ref, onErrorCaptured, onMounted, watch } from 'vue';
import { useRoute } from 'vue-router';
import AdminLayout from './components/AdminLayout.vue';
import ToastContainer from './components/ToastContainer.vue';
import { isUpdateAvailable, isUpdatingNow, applyUpdateNow } from './services/autoUpdater';

const error = ref(null);
const isDark = ref(false);
const route = useRoute();
const reloadNonce = ref(0);
const reloadAttempts = ref(0);

// Reset the error boundary whenever the route changes so sidebar /
// in-app navigation immediately renders the new page instead of
// staying frozen on the error screen.
watch(
  () => route.fullPath,
  () => {
    if (error.value) {
      error.value = null;
    }
    reloadAttempts.value = 0;
  }
);

onMounted(() => {
  isDark.value = document.documentElement.classList.contains('dark');
  
  const observer = new MutationObserver(() => {
    isDark.value = document.documentElement.classList.contains('dark');
  });
  observer.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
});

onErrorCaptured((err) => {
  console.error('App caught runtime error:', err);
  error.value = err;
  return false;
});

const reloadPage = () => {
  // First attempt: reset error state and remount the current route
  // component so it re-fetches and re-renders cleanly.
  // If the same route crashes again, fall back to a hard reload.
  if (reloadAttempts.value >= 1) {
    window.location.reload();
    return;
  }
  reloadAttempts.value += 1;
  error.value = null;
  reloadNonce.value += 1;
};
</script>

<style scoped>
.font-noto-khmer {
  font-family: 'Noto Sans Khmer', 'Kantumruy Pro', system-ui, sans-serif;
  letter-spacing: normal;
  overflow-wrap: anywhere;
}

.font-noto-khmer h3,
.font-noto-khmer p,
.font-noto-khmer button {
  font-family: inherit;
  letter-spacing: normal;
}

.font-noto-khmer h3,
.font-noto-khmer p {
  line-height: 1.9;
  padding-block: 0.08em;
}
</style>
