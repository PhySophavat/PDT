import { ref, computed } from 'vue';

// Theme modes: 'light' | 'dark' (system mode removed)
const STORAGE_KEY = 'pdt_theme';

const getInitialTheme = () => {
  if (typeof window === 'undefined') return 'light';
  try {
    const saved = localStorage.getItem(STORAGE_KEY);
    return saved === 'dark' ? 'dark' : 'light';
  } catch (e) {
    return 'light';
  }
};

const themeMode = ref(getInitialTheme());
const isDark = ref(false);

function applyHtmlClass(dark) {
  isDark.value = dark;
  if (typeof document === 'undefined') return;

  const root = document.documentElement;
  if (dark) {
    root.classList.add('dark');
    root.setAttribute('data-theme', 'dark');
  } else {
    root.classList.remove('dark');
    root.setAttribute('data-theme', 'light');
  }

  const themeColor = dark ? '#18181B' : '#FDFDFD';
  root.style.backgroundColor = themeColor;
  const themeColorMeta = document.getElementById('theme-color-meta');
  if (themeColorMeta) {
    themeColorMeta.setAttribute('content', themeColor);
  }
}

export function setThemeMode(mode) {
  if (mode !== 'light' && mode !== 'dark') {
    mode = 'light';
  }
  themeMode.value = mode;
  try {
    localStorage.setItem(STORAGE_KEY, mode);
  } catch (e) {
    console.error('Failed to save theme in localStorage:', e);
  }
  applyHtmlClass(mode === 'dark');
}

// Initial theme application
if (typeof window !== 'undefined') {
  applyHtmlClass(themeMode.value === 'dark');
}

export function useTheme() {
  const activeSelection = computed(() => (isDark.value ? 'dark' : 'light'));

  return {
    themeMode,
    isDark,
    activeSelection,
    setThemeMode
  };
}
