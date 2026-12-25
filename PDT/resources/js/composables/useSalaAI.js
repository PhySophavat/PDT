import { ref, watch } from 'vue';
import axios from 'axios';
import { useAuthStore } from '../stores/auth';

const API = '/api/ai';
const INTERACTION_STORAGE_KEY = 'sala_ai_interaction_id';
const MESSAGES_STORAGE_KEY = 'sala_ai_messages';

const loadMessages = () => {
  try {
    const stored = sessionStorage.getItem(MESSAGES_STORAGE_KEY);
    const parsed = stored ? JSON.parse(stored) : [];
    return Array.isArray(parsed) ? parsed : [];
  } catch (_) {
    return [];
  }
};

const messages = ref(loadMessages());
const interactionId = ref(localStorage.getItem(INTERACTION_STORAGE_KEY) || null);
const loading = ref(false);
const error = ref(null);
const configError = ref(false);
const references = ref([]);
const guestRemaining = ref(null);
const guestLimitReached = ref(false);

const csrfToken = () =>
  document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

const headers = () => ({
  'X-Requested-With': 'XMLHttpRequest',
  Accept: 'application/json',
  'X-CSRF-TOKEN': csrfToken(),
});

watch(messages, (value) => {
  try {
    sessionStorage.setItem(MESSAGES_STORAGE_KEY, JSON.stringify(value));
  } catch (_) {}
}, { deep: true });

async function ensureAuthReady(authStore) {
  if (!authStore.initDone) {
    await authStore.init();
  }
}

async function sendMessage(text, language = 'auto', authStore = null) {
  if (authStore) {
    await ensureAuthReady(authStore);
  }

  const isGuest = authStore ? !authStore.isAuthenticated : false;
  const endpoint = isGuest ? API + '/guest/chat' : API + '/chat';
  loading.value = true;
  error.value = null;
  configError.value = false;

  const pendingId = Date.now().toString();
  messages.value.push({
    id: pendingId,
    role: 'user',
    content: text,
    created_at: new Date().toISOString(),
  });

  try {
    const res = await axios.post(endpoint, {
      message: text,
      interaction_id: interactionId.value || null,
      language,
    }, { headers: headers() });

    const data = res.data || {};
    if (isGuest && typeof data.remaining === 'number') {
      guestRemaining.value = data.remaining;
      guestLimitReached.value = data.remaining <= 0;
    }
    if (data.interaction_id) {
      interactionId.value = data.interaction_id;
      try { localStorage.setItem(INTERACTION_STORAGE_KEY, data.interaction_id); } catch (e) {}
    }

    messages.value.push({
      id: (Date.now() + 1).toString(),
      role: 'assistant',
      content: data.reply || '',
      created_at: new Date().toISOString(),
      references: data.references || [],
    });
    references.value = data.references || [];

    return data;
  } catch (e) {
    messages.value = messages.value.filter((message) => message.id !== pendingId);
    const err = e.response?.data || {};
    if (e.response?.status === 429 && err.error === 'guest_limit') {
      guestRemaining.value = 0;
      guestLimitReached.value = true;
      error.value = err.message || 'Guest message limit reached.';
    } else if (e.response?.status === 401) {
      error.value = 'Authentication is required. Please sign in and try again.';
    } else if (e.response?.status === 429) {
      error.value = 'Too many requests. Please wait a moment and try again.';
    } else {
      error.value = err.message || 'Failed to get a response from the AI assistant.';
    }
    configError.value = err.error === 'missing_key';
    throw e;
  } finally {
    loading.value = false;
  }
}

async function refreshGuestUsage(authStore) {
  await ensureAuthReady(authStore);
  if (authStore.isAuthenticated) {
    guestRemaining.value = null;
    guestLimitReached.value = false;
    return;
  }

  try {
    const response = await axios.get(API + '/guest/usage', { headers: headers() });
    const remaining = Number(response.data?.remaining);
    guestRemaining.value = Number.isFinite(remaining) ? remaining : null;
    guestLimitReached.value = guestRemaining.value !== null && guestRemaining.value <= 0;
  } catch (e) {
    error.value = 'Unable to check the guest message allowance.';
  }
}

async function newChat() {
  interactionId.value = null;
  try { localStorage.removeItem(INTERACTION_STORAGE_KEY); } catch (e) {}
  messages.value = [];
  try { sessionStorage.removeItem(MESSAGES_STORAGE_KEY); } catch (_) {}
  error.value = null;
  configError.value = false;
  references.value = [];
  try {
    await axios.post(API + '/new-chat', {}, { headers: headers() });
  } catch (e) {}
}

async function endChat() {
  const id = interactionId.value;
  interactionId.value = null;
  try { localStorage.removeItem(INTERACTION_STORAGE_KEY); } catch (e) {}
  messages.value = [];
  try { sessionStorage.removeItem(MESSAGES_STORAGE_KEY); } catch (_) {}
  error.value = null;
  configError.value = false;
  references.value = [];
  if (id) {
    try {
      await axios.delete(API + '/chat', {
        headers: headers(),
        data: { interaction_id: id },
      });
    } catch (e) {}
  }
}

export function useSalaAI() {
  const authStore = useAuthStore();

  return {
    messages,
    interactionId,
    loading,
    error,
    configError,
    references,
    guestRemaining,
    guestLimitReached,
    sendMessage: (text, language = 'auto') => sendMessage(text, language, authStore),
    refreshGuestUsage: () => refreshGuestUsage(authStore),
    newChat,
    endChat,
  };
}
