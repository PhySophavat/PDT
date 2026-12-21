import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
window.axios.defaults.withCredentials = true;
window.axios.defaults.timeout = 30000;

window.axios.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response && (error.response.status === 401 || error.response.status === 403)) {
      localStorage.removeItem('pdt_cached_dashboard');
      localStorage.removeItem('pdt_cached_teachers');
      window.location.href = '/login';
    }
    return Promise.reject(error);
  }
);
