import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
window.axios.defaults.withCredentials = true;
window.axios.defaults.timeout = 30000;

window.axios.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response && (error.response.status === 401 || error.response.status === 403)) {
      // Clear client-side cached data on session expiry
      try {
        localStorage.removeItem('pdt_cached_dashboard');
        localStorage.removeItem('pdt_cached_teachers');
        localStorage.removeItem('locale');
        sessionStorage.removeItem('chunk_retry_' + window.location.pathname);
      } catch (e) {}

      // Dispatch event so auth store can react if already initialized
      if (typeof window !== 'undefined') {
        window.dispatchEvent(new CustomEvent('pdt-auth-expired'));
      }

      // Only redirect if we're not already on a public page
      const publicPaths = ['/', '/login', '/register', '/forgot-password', '/verify-otp', '/reset-password', '/ai'];
      if (!publicPaths.includes(window.location.pathname)) {
        window.location.href = '/login';
      }
    }
    return Promise.reject(error);
  }
);
