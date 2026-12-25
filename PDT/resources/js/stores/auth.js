import { defineStore } from 'pinia';
import axios from 'axios';

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    isAuthenticated: false,
    isLoading: true,
    initError: null,
    initDone: false,
  }),

  getters: {
    userId: (state) => state.user?.id ?? null,
    userName: (state) => state.user?.name ?? null,
    userRole: (state) => state.user?.role ?? 'Guest',
    userEmail: (state) => state.user?.email ?? null,
    isSuperAdmin: (state) => state.user?.is_super_admin ?? false,
    isGuest: (state) => !state.isAuthenticated,
  },

  actions: {
    /**
     * Initialize authentication state.
     * 1. Try window.__INITIAL_USER__ (server-rendered on first page load)
     * 2. Call /api/auth/status to verify actual Laravel session
     * 3. Handle network failures separately from auth failures
     */
    async init() {
      if (this.initDone) return;
      this.initDone = true;

      // Step 1: Check server-rendered initial user data
      const initialUser = typeof window !== 'undefined' ? window.__INITIAL_USER__ : null;
      if (initialUser && initialUser.id) {
        this.user = initialUser;
        this.isAuthenticated = true;
        this.isLoading = false;
        return;
      }

      // Step 2: Verify with backend (handles session expiry after initial load)
      try {
        const response = await axios.get('/api/auth/status', {
          headers: {
            'Cache-Control': 'no-store, no-cache, must-revalidate',
            'Pragma': 'no-cache'
          }
        });

        if (response.data && response.data.authenticated) {
          this.user = response.data.user;
          this.isAuthenticated = true;
        } else {
          this.user = null;
          this.isAuthenticated = false;
        }
        this.isLoading = false;
      } catch (error) {
        // Network failure - do NOT log out the user. Keep isLoading false
        // so the app can render, and retry on next navigation.
        this.initError = error;
        this.isAuthenticated = false;
        this.user = null;
        this.isLoading = false;
      }
    },

    setUser(userData) {
      this.user = userData;
      this.isAuthenticated = !!userData;
      this.isLoading = false;
      this.initError = null;
    },

    clearUser() {
      this.user = null;
      this.isAuthenticated = false;
      this.isLoading = false;
      this.initError = null;
    },

    async logout() {
      try {
        await axios.post('/logout', {}, {
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
          }
        });
      } catch (e) {
        // Logout endpoint may return redirect; ignore errors, clear client state anyway
      }
      this.clearUser();
      // Clear Sala AI client state (interaction id kept in localStorage only)
      try {
        for (let i = 0; i < localStorage.length; i++) {
          const k = localStorage.key(i);
          if (k && k.startsWith('sala_ai_')) {
            localStorage.removeItem(k);
          }
        }
      } catch (e) {}
    },
  },
});
