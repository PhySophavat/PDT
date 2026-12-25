<template>
  <Teleport to="body">
    <section
      class="vat-vat-mini-chat hidden lg:flex fixed z-[1000] flex-col overflow-hidden rounded-[20px] border border-black/[0.08] dark:border-white/[0.10] bg-white dark:bg-[#1C1C1E] shadow-[0_12px_40px_rgba(15,23,42,0.16)] dark:shadow-[0_12px_40px_rgba(0,0,0,0.45)]"
      :class="placement === 'top-right' ? 'vat-vat-mini-chat--top-right' : ''"
      aria-label="VAT VAT chat"
    >
      <header class="flex items-center gap-3 px-4 py-3 border-b border-black/[0.06] dark:border-white/[0.08] flex-shrink-0">
        <div class="w-9 h-9 rounded-full bg-[#F3F4F6] dark:bg-[#2C2C2E] flex items-center justify-center text-xl">
          🤖
        </div>
        <div class="min-w-0 flex-1">
          <h2 class="text-sm font-semibold text-[#111827] dark:text-[#F5F5F7]">VAT VAT</h2>
          <p class="text-[11px] text-[#6B7280] dark:text-[#A1A1AA] truncate">{{ $t('salaAI.tagline') }}</p>
        </div>
        <button
          type="button"
          @click="$emit('expand')"
          :title="$t('salaAI.expandChat', 'Expand chat')"
          :aria-label="$t('salaAI.expandChat', 'Expand chat')"
          class="w-9 h-9 rounded-full flex items-center justify-center text-[#6B7280] dark:text-[#A1A1AA] hover:bg-[#F3F4F6] dark:hover:bg-[#2C2C2E] transition-colors"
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
          class="w-9 h-9 rounded-full flex items-center justify-center text-[#6B7280] dark:text-[#A1A1AA] hover:bg-[#F3F4F6] dark:hover:bg-[#2C2C2E] transition-colors"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 6l12 12M18 6L6 18"></path>
          </svg>
        </button>
      </header>

      <div
        ref="messagesRef"
        class="mini-messages flex-1 min-h-0 overflow-y-auto px-4 py-4"
        :class="messages.length === 0 && !loading ? 'empty-chat-flow' : ''"
      >
        <div v-if="messages.length > 0" class="welcome-history mb-4">
          <p class="welcome-message whitespace-pre-line">{{ welcomeMessage }}</p>
        </div>

        <transition-group name="mini-list" tag="div" class="space-y-4">
          <div
            v-for="m in messages"
            :key="m.id"
            class="message-row"
            :class="m.role === 'user'
              ? 'user-message ml-auto max-w-[85%] bg-[#0071E3] dark:bg-[#0A84FF] text-white'
              : 'assistant-message mr-auto w-full text-[#111827] dark:text-[#F5F5F7]'"
          >
            <div v-if="m.role === 'assistant'" class="mb-1 text-[11px] font-semibold text-[#6B7280] dark:text-[#A1A1AA]">
              VAT VAT
            </div>
            <div v-html="renderMessage(m.content)" class="mini-message" dir="auto"></div>
          </div>
        </transition-group>

        <div v-if="loading" class="assistant-message w-full">
          <div class="mb-1 text-[11px] font-semibold text-[#6B7280] dark:text-[#A1A1AA]">VAT VAT</div>
          <div class="flex items-center gap-2 text-xs text-[#6B7280] dark:text-[#A1A1AA]">
            <span class="typing-dot"></span>
            <span class="typing-dot"></span>
            <span class="typing-dot"></span>
            <span>{{ $t('salaAI.typing') }}</span>
          </div>
        </div>

        <div v-if="messages.length === 0 && !loading" class="welcome-empty w-full">
          <p class="welcome-message whitespace-pre-line">{{ welcomeMessage }}</p>
        </div>
      </div>

      <div v-if="guestLimitReached" class="mx-4 mb-3 px-3 py-2 rounded-xl bg-white dark:bg-[#1C1C1E] border border-[#E5E7EB]/80 dark:border-white/[0.08] text-[#111827] dark:text-[#F5F5F7] text-xs">
        <p>{{ $t('salaAI.guestLimitMessage') }}</p>
        <button
          type="button"
          @click="goToLogin"
          class="mt-2 rounded-lg bg-[#0071E3] dark:bg-[#0A84FF] px-3 py-1.5 text-xs font-semibold text-white"
        >
          {{ $t('salaAI.loginButton') }}
        </button>
      </div>
      <div v-else-if="error && !configError" class="mx-4 mb-3 px-3 py-2 rounded-xl bg-rose-50 dark:bg-rose-900/20 text-rose-700 dark:text-rose-200 text-xs">
        {{ error }}
      </div>

      <form @submit.prevent="handleSubmit" class="p-3 border-t border-black/[0.06] dark:border-white/[0.08] flex-shrink-0">
        <div class="flex items-center gap-2 rounded-full border border-[#D1D5DB]/80 dark:border-white/[0.12] bg-[#F5F5F7] dark:bg-[#2C2C2E] p-1.5">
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
            class="flex-1 min-w-0 min-h-10 max-h-24 px-3 py-2 resize-none bg-transparent text-[15px] text-[#111827] dark:text-[#F5F5F7] placeholder:text-[#9CA3AF] dark:placeholder:text-[#A1A1AA] focus:outline-none"
          ></textarea>
          <button
            type="submit"
            :disabled="loading || guestLimitReached || !draft.trim()"
            :title="$t('salaAI.send')"
            :aria-label="$t('salaAI.send')"
            class="w-10 h-10 shrink-0 rounded-full bg-[#0071E3] dark:bg-[#0A84FF] disabled:opacity-40 text-white flex items-center justify-center"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19V5m-6 6 6-6 6 6"></path>
            </svg>
          </button>
        </div>
        <div v-if="isGuest && guestRemaining !== null" class="mt-2 text-center text-[10px] text-[#6B7280] dark:text-[#A1A1AA]">
          {{ $t('salaAI.guestRemaining', { count: guestRemaining }) }}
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
  right: 24px;
  bottom: 96px;
  width: 380px;
  height: min(520px, calc(100dvh - 120px));
  max-width: calc(100vw - 48px);
  font-family: 'Noto Sans Khmer', 'Kantumruy Pro', system-ui, sans-serif;
  letter-spacing: normal;
}

.vat-vat-mini-chat--top-right {
  top: 96px;
  bottom: auto;
}

.mini-messages {
  overscroll-behavior: contain;
}

.empty-chat-flow {
  display: flex;
  align-items: flex-end;
}

.welcome-empty,
.welcome-history {
  width: 100%;
}

.welcome-message {
  font-size: 15px;
  line-height: 1.85;
  font-weight: 400;
  padding: 12px 14px;
  border-radius: 16px;
  background: #F3F4F6;
  color: #111827;
}

.dark .welcome-message {
  background: #2C2C2E;
  color: #F5F5F7;
}

.user-message,
.assistant-message {
  padding: 10px 14px;
}

.assistant-message {
  padding-inline: 0;
}

.user-message {
  border-radius: 16px 16px 5px 16px;
}

.mini-message {
  font-size: 15px;
  line-height: 1.85;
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

.typing-dot {
  width: 5px;
  height: 5px;
  border-radius: 9999px;
  background: #0071E3;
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
