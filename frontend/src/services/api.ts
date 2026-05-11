import axios, { AxiosError } from 'axios';

const api = axios.create({
  baseURL: '/api',
  headers: {
    'Content-Type': 'application/json',
  },
});

api.interceptors.request.use((config) => {
  const token = localStorage.getItem('token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

api.interceptors.response.use(
  (response) => {
    const res = response.data;
    return res.data ?? res;
  },
  (error: AxiosError) => {
    const errorData = error.response?.data as any;
    const errorMsg = errorData?.message || errorData?.error || '请求失败，请重试';
    (error as any).friendlyMessage = errorMsg;
    return Promise.reject(error);
  }
);

export default api;
