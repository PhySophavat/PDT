<template>
  <div class="sala-ai-page h-[100dvh] overflow-hidden flex flex-col bg-[#F5F5F7] dark:bg-[#0D0F12]">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Header -->
    <header class="compact-header grid grid-cols-[44px_1fr_auto] items-center gap-2 px-4 sm:px-6 py-3 pt-[calc(env(safe-area-inset-top)+12px)] max-w-[800px] w-full mx-auto flex-shrink-0">
      <button
        type="button"
        @click="goBack"
        :title="$t('common.back', 'Back')"
        :aria-label="$t('common.back', 'Back')"
        class="w-11 h-11 -ml-2 rounded-full flex items-center justify-center text-[#111827] dark:text-[#F5F5F7] hover:bg-[#E5E7EB]/70 dark:hover:bg-[#2C2C2E] transition-colors"
      >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 18l-6-6 6-6"></path>
        </svg>
      </button>
      <div class="text-center">
        <h1 class="text-xl font-semibold text-[#111827] dark:text-[#F5F5F7] tracking-normal">{{ $t('salaAI.title') }}</h1>
        <p class="text-xs font-normal text-[#6B7280] dark:text-[#A1A1AA] mt-0.5">
          {{ $t('salaAI.tagline') }}
        </p>
      </div>

      <div class="flex items-center justify-end gap-1">
        <button
          v-if="!configError && interactionId"
          @click="endChat"
          :title="$t('salaAI.endChat')"
          :aria-label="$t('salaAI.endChat')"
          class="inline-flex items-center justify-center w-9 h-9 rounded-full text-[#6B7280] dark:text-[#A1A1AA] hover:bg-[#E5E7EB]/70 dark:hover:bg-[#2C2C2E] transition-colors active:scale-95"
        >
          <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
          </svg>
        </button>
        <button
          @click="newChat"
          :title="$t('salaAI.newChat')"
          :aria-label="$t('salaAI.newChat')"
          class="inline-flex items-center justify-center w-9 h-9 rounded-full text-[#0071E3] dark:text-[#0A84FF] hover:bg-[#E5E7EB]/70 dark:hover:bg-[#2C2C2E] transition-all active:scale-95"
        >
          <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
          </svg>
        </button>
      </div>
      </header>

    <!-- AI not configured -->
    <div v-if="configError" class="mb-6 p-5 rounded-2xl border border-rose-200/60 dark:border-rose-900/50 bg-rose-50/80 dark:bg-rose-900/20">
      <div class="flex items-start gap-3">
        <div class="text-rose-600 dark:text-rose-400 mt-0.5">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
          </svg>
        </div>
        <div>
          <p class="font-medium text-rose-800 dark:text-rose-200 text-sm">{{ $t('salaAI.notConfigured') }}</p>
          <p class="text-rose-700 dark:text-rose-300 text-xs mt-1">{{ $t('salaAI.notConfiguredDetail') }}</p>
        </div>
      </div>
    </div>

    <!-- Chat -->
    <main v-if="!configError" class="chat-layout flex-1 min-h-0 max-w-[800px] w-full mx-auto flex flex-col">
      <div
        ref="messagesRef"
        class="messages-flow flex-1 min-h-0 overflow-y-auto px-4 sm:px-6 py-4"
        :class="messages.length === 0 && !loading ? 'empty-chat-flow' : ''"
      >
      <div v-if="messages.length > 0" class="chat-bubble--assistant welcome-history mb-6">
        <p class="welcome-message text-base font-normal max-w-[640px] px-4 py-3 rounded-2xl bg-white dark:bg-[#1C1C1E] border border-[#E5E7EB]/80 dark:border-white/[0.08] whitespace-pre-line">
          {{ welcomeMessage }}
        </p>
      </div>
      <transition-group name="list" tag="div" class="space-y-6">
        <div
          v-for="m in messages"
          :key="m.id"
          class="message-row animate-in fade-in slide-in-from-right-4 duration-200"
          :class="[
            m.role === 'user' ? 'chat-bubble--user ml-auto w-fit max-w-[85%] bg-[#0071E3] dark:bg-[#0A84FF] text-white rounded-2xl rounded-tr-md' :
                              'chat-bubble--assistant mr-auto w-full text-[#111827] dark:text-[#F5F5F7]',
          ]"
        >
          <div v-if="m.role === 'assistant'" class="ai-identity mb-1.5 text-xs font-semibold text-[#6B7280] dark:text-[#A1A1AA]">
            <span class="inline-block w-1.5 h-1.5 rounded-full bg-[#0071E3] dark:bg-[#0A84FF] mr-1.5 align-middle"></span>
            {{ $t('salaAI.salaAI') }}
          </div>
          <div v-html="renderMessage(m.content)" class="chat-message" dir="auto"></div>
        </div>
      </transition-group>

      <div v-if="loading" class="chat-bubble--assistant w-full">
        <div class="ai-identity mb-1.5 text-xs font-semibold text-[#6B7280] dark:text-[#A1A1AA]">
          <span class="inline-block w-1.5 h-1.5 rounded-full bg-[#0071E3] dark:bg-[#0A84FF] mr-1.5 align-middle"></span>
          {{ $t('salaAI.salaAI') }}
        </div>
        <div class="flex items-center gap-2 text-sm text-[#6B7280] dark:text-[#A1A1AA]">
          <div class="flex gap-1">
            <div class="w-1.5 h-1.5 rounded-full bg-[#0071E3] dark:bg-[#0A84FF] animate-bounce" style="animation-delay: 0ms"></div>
            <div class="w-1.5 h-1.5 rounded-full bg-[#0071E3] dark:bg-[#0A84FF] animate-bounce" style="animation-delay: 150ms"></div>
            <div class="w-1.5 h-1.5 rounded-full bg-[#0071E3] dark:bg-[#0A84FF] animate-bounce" style="animation-delay: 300ms"></div>
          </div>
          <span>{{ $t('salaAI.typing') }}</span>
        </div>
      </div>

      <div v-if="messages.length === 0 && !loading" class="chat-empty w-full text-left text-[#111827] dark:text-[#F5F5F7]">
        <p class="welcome-message text-base font-normal max-w-[640px] px-4 py-3 rounded-2xl bg-white dark:bg-[#1C1C1E] border border-[#E5E7EB]/80 dark:border-white/[0.08] whitespace-pre-line">
          {{ welcomeMessage }}
        </p>
      </div>
      </div>

      <div v-if="guestLimitReached" class="mx-4 sm:mx-6 mb-4 px-4 py-3 rounded-xl bg-white dark:bg-[#1C1C1E] border border-[#E5E7EB]/80 dark:border-white/[0.08] text-[#111827] dark:text-[#F5F5F7] text-sm">
        <p>{{ $t('salaAI.guestLimitMessage') }}</p>
        <button
          type="button"
          @click="goToLogin"
          class="mt-3 rounded-xl bg-[#0071E3] dark:bg-[#0A84FF] px-4 py-2 text-sm font-semibold text-white"
        >
          {{ $t('salaAI.loginButton') }}
        </button>
      </div>
      <div v-else-if="error && !configError" class="mx-4 sm:mx-6 mb-4 px-4 py-3 rounded-xl bg-rose-50 dark:bg-rose-900/20 text-rose-700 dark:text-rose-200 text-sm">
        {{ error }}
      </div>

    <!-- Input -->
    <form @submit.prevent="handleSubmit" class="composer-area flex-shrink-0 px-4 sm:px-6 py-3 pb-[calc(env(safe-area-inset-bottom)+12px)] bg-[#F5F5F7]/95 dark:bg-[#0D0F12]/95 backdrop-blur-md">
      <div class="composer-shell flex items-center gap-2 rounded-full border border-[#D1D5DB]/80 dark:border-white/[0.12] bg-white dark:bg-[#1C1C1E] p-1.5">
        <textarea
          v-model="draft"
          ref="inputRef"
          :placeholder="$t('salaAI.placeholder')"
          :disabled="loading || guestLimitReached"
          :lang="$i18n.locale"
          dir="auto"
          inputmode="text"
          enterkeyhint="send"
          autocomplete="off"
          spellcheck="true"
          rows="1"
          @keydown.enter.exact.prevent="handleSubmit"
          class="composer-input flex-1 min-h-11 max-h-32 px-3 py-2.5 resize-none bg-transparent text-base font-normal text-[#111827] dark:text-[#F5F5F7] placeholder:text-[#9CA3AF] dark:placeholder:text-[#A1A1AA] focus:outline-none"
        ></textarea>
        <button
          type="submit"
          :disabled="loading || guestLimitReached || !draft.trim()"
          :title="$t('salaAI.send')"
          :aria-label="$t('salaAI.send')"
          class="composer-send w-11 h-11 shrink-0 rounded-full bg-[#0071E3] hover:bg-[#0060C7] dark:bg-[#0A84FF] dark:hover:bg-[#0077ED] disabled:opacity-40 disabled:cursor-not-allowed text-white transition-all active:scale-95"
        >
          <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19V5m-6 6 6-6 6 6"></path>
          </svg>
        </button>
      </div>
      <div v-if="isGuest && guestRemaining !== null" class="mt-2 text-center text-[11px] text-[#6B7280] dark:text-[#A1A1AA]">
        {{ $t('salaAI.guestRemaining', { count: guestRemaining }) }}
      </div>
    </form>
    </main>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, nextTick } from 'vue';
import { useRouter } from 'vue-router';
import { useI18n } from 'vue-i18n';
import { useAuthStore } from '../stores/auth';
import { useSalaAI } from '../composables/useSalaAI';
import { renderMarkdown } from '../utils/salaMarkdown';

const {
  messages,
  interactionId,
  loading,
  error,
  configError,
  references,
  guestRemaining,
  guestLimitReached,
  sendMessage,
  refreshGuestUsage,
  newChat,
  endChat,
} = useSalaAI();

const draft = ref('');
const messagesRef = ref(null);
const inputRef = ref(null);
const router = useRouter();
const authStore = useAuthStore();
const { t } = useI18n();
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
    if (inputRef.value) inputRef.value.focus();
  }
};

const scrollToBottom = () => {
  if (messagesRef.value) {
    messagesRef.value.scrollTop = messagesRef.value.scrollHeight;
  }
};

const goBack = () => {
  router.back();
};

const goToLogin = () => {
  window.location.assign('/login');
};

onMounted(() => {
  refreshGuestUsage();
  nextTick(() => {
    scrollToBottom();
    if (inputRef.value) inputRef.value.focus();
  });
});
</script>

<style scoped>
.sala-ai-page {
  font-family: 'Noto Sans Khmer', 'Kantumruy Pro', system-ui, sans-serif;
  letter-spacing: normal;
}

.sala-ai-page button,
.sala-ai-page input {
  font-family: inherit;
  letter-spacing: normal;
}

.compact-header {
  border-bottom: 1px solid rgba(229, 231, 235, 0.7);
}

.dark .compact-header {
  border-bottom-color: rgba(255, 255, 255, 0.08);
}

.messages-flow {
  overscroll-behavior: contain;
}

.empty-chat-flow {
  display: flex;
  align-items: flex-end;
  justify-content: flex-start;
}

.chat-empty {
  margin-bottom: 8px;
}

.welcome-history {
  width: 100%;
}

.welcome-message {
  line-height: 1.85;
  letter-spacing: normal;
}

.composer-shell {
  transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.composer-shell:focus-within {
  border-color: rgba(0, 113, 227, 0.55);
  box-shadow: 0 0 0 3px rgba(0, 113, 227, 0.12);
}

.dark .composer-shell:focus-within {
  border-color: rgba(10, 132, 255, 0.65);
  box-shadow: 0 0 0 3px rgba(10, 132, 255, 0.16);
}

.chat-bubble--user {
  padding: 12px 16px;
}

.chat-bubble--user {
  text-align: right;
}

.chat-bubble--assistant {
  text-align: left;
}

.chat-message {
  font-size: 16px;
  line-height: 1.85;
  font-weight: 400;
  letter-spacing: normal;
  overflow-wrap: anywhere;
  word-break: normal;
  white-space: normal;
}

.chat-message :deep(p) {
  margin: 0 0 0.8em;
}

.chat-message :deep(p:last-child) {
  margin-bottom: 0;
}

.chat-message :deep(ul),
.chat-message :deep(ol) {
  margin: 0.5em 0;
  padding-inline-start: 1.25em;
}

.chat-message :deep(li) {
  margin: 0.25em 0;
}

.chat-message :deep(pre) {
  overflow-x: auto;
  padding: 0.75em;
  border-radius: 0.75em;
  background: rgba(15, 23, 42, 0.08);
  white-space: pre-wrap;
}

.chat-message :deep(h1),
.chat-message :deep(h2),
.chat-message :deep(h3),
.chat-message :deep(h4),
.chat-message :deep(h5),
.chat-message :deep(h6) {
  font-weight: 600;
  line-height: 1.5;
  margin: 0.75em 0 0.35em;
}

.chat-bubble--assistant {
  padding: 0 0;
}

.chat-message :deep(code) {
  font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
}

.chat-message :deep(a) {
  text-decoration: underline;
  text-underline-offset: 2px;
}

.custom-scrollbar::-webkit-scrollbar {
  width: 5px;
}
.custom-scrollbar::-webkit-scrollbar-track {
  background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 4px;
}
.dark .custom-scrollbar::-webkit-scrollbar-thumb {
  background: #374151;
}
.list-enter-from, .list-leave-to {
  opacity: 0;
  transform: translateX(10px);
}
.list-enter-to, .list-leave-from {
  opacity: 1;
  transform: translateX(0);
}
.list-enter-active, .list-leave-active {
  transition: all 0.2s ease;
}
</style>
