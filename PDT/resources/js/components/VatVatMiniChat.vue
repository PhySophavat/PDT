<template>
  <Teleport to="body">
<section
      class="vat-vat-mini-chat hidden lg:flex fixed bottom-[88px] right-6 w-[380px] max-w-[calc(100vw-32px)] max-h-[540px] z-50 flex flex-col overflow-hidden bg-white/95 dark:bg-[#1C1C1E]/95 backdrop-blur-xl rounded-[20px] border border-slate-200/80 dark:border-white/10 shadow-[0_16px_48px_rgba(15,23,42,0.12)]"
      aria-label="VAT VAT chat"
    >
      <header class="vat-header flex items-center gap-3">
        <div class="relative w-9 h-9 rounded-full bg-black/5 dark:bg-white/10 p-1 flex items-center justify-center flex-shrink-0">
          <img :src="'/images/robot.png'" alt="VAT VAT" class="w-7 h-7 object-contain select-none" draggable="false" />
          <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full bg-[#22c55e] ring-2 ring-white dark:ring-[#1C1C1E]"></span>
        </div>
        <div class="min-w-0 flex-1">
          <h2 class="text-[15px] font-semibold text-[#1C1C1E] dark:text-[#F5F5F7] leading-tight">VAT VAT</h2>
          <p class="text-[12px] text-[#8E8E93] dark:text-[#98989D] leading-tight">ជំនួយការ AI របស់អ្នក</p>
        </div>
        <button
          type="button"
          @click="$emit('expand')"
          :title="$t('salaAI.expandChat', 'Expand chat')"
          :aria-label="$t('salaAI.expandChat', 'Expand chat')"
          class="w-8 h-8 rounded-full flex items-center justify-center text-[#8E8E93] dark:text-[#A1A1AA] hover:bg-black/5 dark:hover:bg-white/10 transition-colors"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 4h6v6M20 4l-7 7M10 20H4v-6M4 20l7-7"></path>
          </svg>
        </button>
        <button
          type="button"
          @click="$emit('close')"
          :title="$t('salaAI.closeChat', 'Close chat')"
          :aria-label="$t('salaAI.closeChat', 'Close chat')"
          class="w-8 h-8 rounded-full flex items-center justify-center text-[#8E8E93] dark:text-[#A1A1AA] hover:bg-black/5 dark:hover:bg-white/10 transition-colors"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 6l12 12M18 6L6 18"></path>
          </svg>
        </button>
      </header>

      <div
        ref="messagesRef"
        class="mini-messages flex-1 min-h-0 overflow-y-auto p-4 space-y-2 flex-col justify-start"
      >
        <!-- Greeting bubble -->
        <div v-if="messages.length === 0 && !loading" class="welcome-history mb-3">
          <p class="welcome-message whitespace-pre-line rounded-2xl rounded-bl-sm bg-[#F2F2F7] dark:bg-[#2C2C2E] text-[#1C1C1E] dark:text-[#F2F2F7] px-4 py-3 text-sm leading-relaxed w-fit max-w-[88%]">
            {{ welcomeMessage }}
          </p>
        </div>

        <!-- Quick reply chips below greeting -->
        <div v-if="messages.length === 0 && !loading" class="flex flex-wrap gap-2 mb-3">
          <button
            v-for="item in quickReplies"
            :key="item.label"
            type="button"
            @click="sendQuickReply(item.label)"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-white dark:bg-white/10 text-[#1C1C1E] dark:text-[#F5F5F7] hover:bg-slate-50 dark:hover:bg-white/15 border border-slate-200 dark:border-white/15 transition-colors leading-relaxed"
          >
            <svg v-if="item.icon === 'calendar'" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <rect x="3" y="5" width="18" height="16" rx="2"></rect>
              <path stroke-linecap="round" d="M8 3v4M16 3v4M3 10h18"></path>
            </svg>
            <svg v-else-if="item.icon === 'check'" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"></path>
              <circle cx="12" cy="12" r="9"></circle>
            </svg>
            <svg v-else class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.5C10.5 5.5 8.5 5 6 5v14c2.5 0 4.5.5 6 1.5 1.5-1 3.5-1.5 6-1.5v-14c-2.5 0-4.5.5-6 1.5z"></path>
              <path stroke-linecap="round" d="M12 6.5V20.5"></path>
            </svg>
            {{ item.label }}
          </button>
        </div>

        <div class="messages-list flex flex-col gap-2 mt-auto">
          <div
            v-for="m in messages"
            :key="m.id"
            class="message-row flex"
            :class="m.role === 'user' ? 'justify-end' : 'justify-start'"
          >
            <div
              :class="m.role === 'user'
                ? 'user-message'
                : 'bot-message'"
            >
              <div v-if="m.role === 'assistant'" class="mb-1 text-[11px] font-semibold text-[#8E8E93] dark:text-[#98989D]">
                VAT VAT
              </div>
              <div v-html="renderMessage(m.content)" class="mini-message" dir="auto"></div>
            </div>
          </div>
        </div>

        <div v-if="loading" class="message-row flex justify-start">
          <div class="bot-message">
            <div class="mb-1 text-[11px] font-semibold text-[#8E8E93] dark:text-[#98989D]">VAT VAT</div>
            <div class="flex items-center gap-2 text-xs text-[#8E8E93] dark:text-[#A1A1AA]">
              <span class="typing-dot"></span>
              <span class="typing-dot"></span>
              <span class="typing-dot"></span>
              <span>{{ $t('salaAI.typing') }}</span>
              </div>
            </div>
          </div>
        </div>

      <div v-if="guestLimitReached" class="mx-4 mb-2 px-4 py-4 rounded-2xl border border-black/5 dark:border-white/10 bg-[#F9F9FB] dark:bg-white/5 text-center text-sm text-[#1C1C1E] dark:text-[#F5F5F7] leading-relaxed">
        <p class="mb-3">{{ $t('salaAI.guestLimitMessage') }}</p>
        <button
          type="button"
          @click="goToLogin"
          class="mx-auto inline-block w-full max-w-xs rounded-full bg-[#007AFF] px-4 py-2 text-xs font-semibold text-white shadow-[0_4px_12px_rgba(0,122,255,0.30)] hover:bg-[#0066CC] transition-colors"
        >
          {{ $t('salaAI.loginButton') }}
        </button>
      </div>
      <div v-else-if="error && !configError" class="mx-4 mb-2 px-4 py-4 rounded-2xl border border-rose-200 dark:border-rose-900/20 bg-rose-50 dark:bg-rose-900/10 text-center text-sm text-rose-700 dark:text-rose-200 leading-relaxed">
        {{ error }}
      </div>

      <form @submit.prevent="handleSubmit" class="vat-input-bar">
        <div class="px-4 py-3 border-t border-slate-100 dark:border-white/10">
          <div class="input-pill flex items-center gap-2 rounded-full p-1 bg-white dark:bg-white/10 border border-slate-200/80 dark:border-white/10 transition-all duration-200 focus-within:border-slate-300 focus-within:ring-4 focus-within:ring-slate-900/10" :class="{'cursor-not-allowed opacity-60': guestLimitReached}">
            <textarea
              v-model="draft"
              ref="inputRef"
              :placeholder="$t('salaAI.placeholder')"
              :disabled="loading || guestLimitReached"
              dir="auto"
              inputmode="text"
              enterkeyhint="send"
              autocomplete="off"
              rows="1"
              @keydown.enter.exact.prevent="handleSubmit"
              class="flex-1 min-w-0 min-h-0 max-h-24 resize-none bg-transparent border-none outline-none ring-0 text-sm leading-relaxed text-[#1C1C1E] dark:text-[#F5F5F7] placeholder:text-slate-400 dark:placeholder:text-white/40 focus:outline-none px-2"
            ></textarea>
            <button
              type="submit"
              :disabled="loading || guestLimitReached || !draft.trim()"
              :title="$t('salaAI.send')"
              :aria-label="$t('salaAI.send')"
              class="send-btn w-9 h-9 shrink-0 rounded-full flex items-center justify-center"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19V5m-6 6 6-6 6 6"></path>
              </svg>
            </button>
          </div>
          <div v-if="isGuest && guestRemaining !== null" class="mt-1.5 pb-3 text-center text-xs text-slate-400 dark:text-white/40">
            {{ $t('salaAI.guestRemaining', { count: guestRemaining }) }}
          </div>
        </div>
      </form>
    </section>
  </Teleport>
</template>

<script setup>
import { ref, computed, nextTick, onMounted, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import { useAuthStore } from '../stores/auth';
import { useSalaAI } from '../composables/useSalaAI';
import { renderMarkdown } from '../utils/salaMarkdown';

defineEmits(['close', 'expand']);

defineProps({
  placement: {
    type: String,
    default: 'bottom-right',
  },
});

const { t } = useI18n();
const authStore = useAuthStore();
const {
  messages,
  loading,
  error,
  configError,
  guestRemaining,
  guestLimitReached,
  sendMessage,
  refreshGuestUsage,
} = useSalaAI();

const draft = ref('');
const messagesRef = ref(null);
const inputRef = ref(null);
const isGuest = computed(() => !authStore.isAuthenticated);

const quickReplies = [
  { label: 'កាលវិភាគថ្ងៃនេះ', icon: 'calendar' },
  { label: 'វត្តមានរបស់ខ្ញុំ', icon: 'check' },
  { label: 'ស្វែងរកសៀវភៅ', icon: 'book' },
];

const hasText = computed(() => draft.value.trim().length > 0);

const welcomeMessage = computed(() => {
  const name = typeof authStore.userName === 'string' ? authStore.userName.trim() : '';

  if (!authStore.isAuthenticated) {
    return t('salaAI.welcomeGuest');
  }

  return name
    ? t('salaAI.welcomeWithName', { userName: name })
    : t('salaAI.welcomeNoName');
});

const renderMessage = (text) => renderMarkdown(text || '');

const scrollToBottom = () => {
  if (messagesRef.value) {
    messagesRef.value.scrollTop = messagesRef.value.scrollHeight;
  }
};

const handleSubmit = async () => {
  const text = draft.value.trim();
  if (!text || loading.value) return;
  try {
    await sendMessage(text);
    draft.value = '';
  } catch (_) {
    // The composable restores the failed message and keeps draft text intact.
  } finally {
    await nextTick();
    scrollToBottom();
    inputRef.value?.focus();
  }
};

const sendQuickReply = async (text) => {
  if (loading.value || guestLimitReached.value) return;
  try {
    await sendMessage(text);
  } catch (_) {
    // composable restores failed message
  } finally {
    await nextTick();
    scrollToBottom();
    inputRef.value?.focus();
  }
};

const goToLogin = () => {
  window.location.assign('/login');
};

watch(() => messages.value.length, () => nextTick(scrollToBottom));
watch(loading, () => nextTick(scrollToBottom));

onMounted(() => {
  refreshGuestUsage();
  nextTick(() => {
    scrollToBottom();
    inputRef.value?.focus();
  });
});
</script>

<style scoped>
.vat-vat-mini-chat {
  right: 6px;
  bottom: 88px;
  width: 380px;
  max-height: 540px;
  height: 70vh;
  max-width: calc(100vw - 32px);
  font-family: 'Noto Sans Khmer', 'Kantumruy Pro', system-ui, sans-serif;
  letter-spacing: normal;
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  border: 1px solid rgba(203, 213, 225, 0.80);
  border-radius: 20px;
  box-shadow: 0 16px 48px rgba(15, 23, 42, 0.12);
}

.dark .vat-vat-mini-chat {
  background: rgba(28, 28, 30, 0.95);
  border: 1px solid rgba(255, 255, 255, 0.10);
  box-shadow: 0 16px 48px rgba(0, 0, 0, 0.45);
}

.vat-header {
  padding: 16px;
  border-bottom: 1px solid #f1f5f9;
  flex-shrink: 0;
  background: rgba(255, 255, 255, 0.4);
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(10px);
}

.dark .vat-header {
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  background: rgba(28, 28, 30, 0.4);
}

.mini-messages {
  overscroll-behavior: contain;
  scrollbar-width: thin;
  scrollbar-color: transparent transparent;
}

.mini-messages:hover {
  scrollbar-color: rgba(142, 142, 147, 0.4) transparent;
}

.mini-messages::-webkit-scrollbar {
  width: 6px;
}

.mini-messages::-webkit-scrollbar-thumb {
  background-color: transparent;
  border-radius: 9999px;
  transition: background-color 0.2s;
}

.mini-messages:hover::-webkit-scrollbar-thumb {
  background-color: rgba(142, 142, 147, 0.4);
}

.mini-messages::-webkit-scrollbar-track {
  background: transparent;
}

.welcome-empty,
.welcome-history {
  width: 100%;
}

.welcome-message {
  font-size: 14px;
  line-height: 1.7;
  font-weight: 400;
  padding: 12px 16px;
  border-radius: 24px;
  border-bottom-left-radius: 8px;
  background: #F2F2F7;
  color: #1C1C1E;
}

.dark .welcome-message {
  background: #2C2C2E;
  color: #F5F5F7;
}

.user-message {
  width: fit-content;
  max-width: 78%;
  padding: 10px 16px;
  white-space: normal;
  flex-shrink: 0;
  background: #007AFF;
  color: #FFFFFF;
  border-radius: 20px 20px 4px 20px;
  font-size: 15px;
  line-height: 1.7;
}

.dark .user-message {
  background: #0A84FF;
  color: #FFFFFF;
}

.bot-message {
  width: fit-content;
  max-width: 78%;
  padding: 10px 16px;
  white-space: normal;
  flex-shrink: 0;
  background: #F2F2F7;
  color: #1C1C1E;
  border-radius: 20px 20px 20px 4px;
  font-size: 15px;
  line-height: 1.7;
}

.dark .bot-message {
  background: #2C2C2E;
  color: #F5F5F7;
}

.mini-message {
  font-size: 15px;
  line-height: 1.7;
  font-weight: 400;
  letter-spacing: normal;
  overflow-wrap: anywhere;
  white-space: normal;
}

.mini-message :deep(p) {
  margin: 0 0 0.7em;
}

.mini-message :deep(p:last-child) {
  margin-bottom: 0;
}

.mini-message :deep(ul),
.mini-message :deep(ol) {
  margin: 0.5em 0;
  padding-inline-start: 1.25em;
}

.mini-message :deep(h1),
.mini-message :deep(h2),
.mini-message :deep(h3),
.mini-message :deep(h4),
.mini-message :deep(h5),
.mini-message :deep(h6) {
  font-weight: 600;
  line-height: 1.5;
  margin: 0.7em 0 0.35em;
}

.vat-input-bar {
  flex-shrink: 0;
}

.input-pill textarea {
  background: transparent !important;
  border: none;
  outline: none;
  box-shadow: none;
  line-height: 1.7;
}

/* Remove default scrollbar arrow buttons */
.mini-messages::-webkit-scrollbar-button {
  display: none;
  width: 0;
  height: 0;
}

.send-btn:disabled {
  opacity: 1;
  background: rgba(203, 213, 225, 0.80);
  color: rgba(100, 116, 139, 0.9);
}

.dark .send-btn:disabled {
  background: rgba(148, 163, 184, 0.25);
  color: rgba(203, 213, 225, 0.6);
}

.send-btn:not(:disabled) {
  background: #0f172a;
  color: #FFFFFF;
}

.dark .send-btn:not(:disabled) {
  background: #0f172a;
  color: #FFFFFF;
}

.send-btn:active:not(:disabled) {
  transform: scale(0.95);
}

.typing-dot {
  width: 5px;
  height: 5px;
  border-radius: 9999px;
  background: #007AFF;
  animation: mini-bounce 1s infinite ease-in-out;
}

.typing-dot:nth-child(2) {
  animation-delay: 150ms;
}

.typing-dot:nth-child(3) {
  animation-delay: 300ms;
}

@keyframes mini-bounce {
  0%, 100% { transform: translateY(0); opacity: 0.45; }
  50% { transform: translateY(-3px); opacity: 1; }
}

.mini-list-enter-from,
.mini-list-leave-to {
  opacity: 0;
  transform: translateY(4px);
}

.mini-list-enter-active,
.mini-list-leave-active {
  transition: all 0.2s ease;
}
</style>
