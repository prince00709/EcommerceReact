import axios from 'axios';

const metaToken = document.head.querySelector('meta[name="csrf-token"]');
const appUrlMeta = document.head.querySelector('meta[name="app-url"]');
const basenameMeta = document.head.querySelector('meta[name="app-basename"]');

// XAMPP subdirectory installs need a prefix (e.g. /EcommerceReact), otherwise
// /api/... hits localhost root and 404s.
const appBasename = (() => {
    const fromMeta = (basenameMeta?.content || '').trim();
    if (fromMeta) return fromMeta.startsWith('/') ? fromMeta : `/${fromMeta}`;
    try {
        const path = appUrlMeta?.content ? new URL(appUrlMeta.content).pathname : '';
        return path && path !== '/' ? path.replace(/\/$/, '') : '';
    } catch {
        return '';
    }
})();

const axiosClient = axios.create({
    baseURL: appBasename || '/',
    withCredentials: true,
    headers: {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        ...(metaToken ? { 'X-CSRF-TOKEN': metaToken.content } : {}),
    },
});

axiosClient.interceptors.request.use((config) => {
    const token = localStorage.getItem('spa_access_token');
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }

    const match = document.cookie.match(/(?:^|; )XSRF-TOKEN=([^;]*)/);
    if (match) {
        config.headers['X-XSRF-TOKEN'] = decodeURIComponent(match[1]);
    }

    return config;
});

axiosClient.interceptors.response.use(
    (response) => response,
    (error) => {
        const message =
            error?.response?.data?.message ||
            error?.message ||
            'Request failed';
        return Promise.reject({
            ...error,
            normalizedMessage: Array.isArray(message) ? message.join(' ') : message,
            status: error?.response?.status,
            data: error?.response?.data,
        });
    }
);

export const appUrl = appUrlMeta?.content || window.location.origin;
export const appBasePath = appBasename || '';
export default axiosClient;
