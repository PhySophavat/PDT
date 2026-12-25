<template>
  <div>
    <button
      type="button"
      @click="handleRobotClick"
      aria-label="Open VAT VAT"
      class="homepage-vat-vat-robot fixed right-4 bottom-6 lg:right-6 lg:bottom-6 z-[999] w-[60px] h-[60px] items-center justify-center rounded-full border bg-[#F3F4F6] dark:bg-[#111827] border-[#D1D5DB] dark:border-[#374151] shadow-[0_0_8px_rgba(0,207,200,0.18)] dark:shadow-[0_0_12px_rgba(0,255,240,0.25)] cursor-pointer"
      :class="isDesktop ? 'hidden lg:flex' : 'flex lg:hidden'"
    >
      <span class="robot-emoji select-none">
        <span class="robot-float">🤖</span>
      </span>
    </button>

    <VatVatMiniChat
      v-if="miniChatOpen"
      placement="top-right"
      @close="miniChatOpen = false"
      @expand="expandChat"
    />
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import VatVatMiniChat from './VatVatMiniChat.vue';

const miniChatOpen = ref(false);
const viewportWidth = ref(typeof window === 'undefined' ? 0 : window.innerWidth);
const isDesktop = computed(() => viewportWidth.value >= 1024);

const updateViewport = () => {
  viewportWidth.value = window.innerWidth;
  if (viewportWidth.value < 1024) {
    miniChatOpen.value = false;
  }
};

const handleRobotClick = () => {
  openVatVatChat();
};

const openVatVatChat = () => {
  if (window.innerWidth >= 1024) {
    miniChatOpen.value = !miniChatOpen.value;
    return;
  }

  window.location.assign('/ai');
};

const handleOpenChatEvent = () => {
  openVatVatChat();
};

const expandChat = () => {
  miniChatOpen.value = false;
  window.location.assign('/ai');
};

onMounted(() => {
  window.addEventListener('resize', updateViewport);
  window.addEventListener('vat-vat-open-chat', handleOpenChatEvent);
});

onUnmounted(() => {
  window.removeEventListener('resize', updateViewport);
  window.removeEventListener('vat-vat-open-chat', handleOpenChatEvent);
});
</script>

<style scoped>
.homepage-vat-vat-robot {
  font-family: 'Noto Sans Khmer', 'Kantumruy Pro', system-ui, sans-serif;
}

.robot-emoji {
  display: inline-block;
  font-size: 30px;
  line-height: 1;
  animation: robotIntro 1.2s ease-in-out 1;
}

.robot-float {
  display: inline-block;
  animation: robotFloat 3s ease-in-out infinite;
  animation-delay: 1.2s;
}

@media (min-width: 1024px) {
  .robot-emoji {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 40px;
    line-height: 1;
  }
}

@keyframes robotIntro {
  from { transform: rotateY(0deg); }
  to { transform: rotateY(360deg); }
}

@keyframes robotFloat {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-2px); }
}

@media (prefers-reduced-motion: reduce) {
  .robot-emoji,
  .robot-float {
    animation: none;
  }
}
</style>

