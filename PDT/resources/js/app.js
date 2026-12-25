import './bootstrap';
import './composables/useToast';
import './composables/useTheme';
import { createApp } from 'vue';
import { createPinia } from 'pinia';
import router from './router';
import i18n from './i18n';
import App from './App.vue';
import { initAutoUpdater } from './services/autoUpdater';
import { useAuthStore } from './stores/auth';
import HomepageVatVat from './components/HomepageVatVat.vue';

try {
  const appMount = document.getElementById('app');
  if (appMount) {
    const app = createApp(App);
    const pinia = createPinia();
    app.use(pinia);
    app.use(router);
    app.use(i18n);
    app.mount('#app');

    // Initialize authentication state from server-rendered data or API
    const authStore = useAuthStore(pinia);
    authStore.init().catch(() => {
      // Network failure during init - do not log out user, keep app usable
    });

    // Start background Auto-Updater for Production deployments
    initAutoUpdater(router);
  }

  const homepageChatMount = document.getElementById('vat-vat-homepage-chat');
  if (homepageChatMount) {
    const homepageApp = createApp(HomepageVatVat);
    const homepagePinia = createPinia();
    homepageApp.use(homepagePinia);
    homepageApp.use(i18n);
    homepageApp.mount('#vat-vat-homepage-chat');

    const authStore = useAuthStore(homepagePinia);
    authStore.init().catch(() => {});
  }
} catch (err) {
  console.error('Fatal Vue App mount error:', err);
}
