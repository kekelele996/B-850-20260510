import axios, { AxiosError, AxiosRequestConfig, AxiosResponse } from 'axios';

export interface ApiError extends Error {
  status?: number;
  response?: unknown;
}

export interface ApiEnvelope<T> {
  success: boolean;
  message?: string;
  data?: T;
  error?: string;
  code?: number;
}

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

function extractData<T>(response: AxiosResponse<ApiEnvelope<T>>): T {
  const body = response.data;
  if (body && typeof body === 'object' && 'data' in body) {
    return body.data as T;
  }
  return body as unknown as T;
}

function extractErrorMessage(error: AxiosError<ApiEnvelope<unknown>>): string {
  const data = error.response?.data;
  if (data && typeof data === 'object') {
    if ('error' in data && typeof data.error === 'string' && data.error) return data.error;
    if ('message' in data && typeof data.message === 'string' && data.message) return data.message;
  }
  return error.message || '请求失败，请重试';
}

async function request<T>(config: AxiosRequestConfig, fallbackMessage = '请求失败，请重试'): Promise<T> {
  try {
    const response = await api.request<ApiEnvelope<T>>(config);
    return extractData<T>(response);
  } catch (error) {
    const axiosError = error as AxiosError<ApiEnvelope<unknown>>;
    const message = extractErrorMessage(axiosError) || fallbackMessage;
    const apiError: ApiError = new Error(message);
    apiError.status = axiosError.response?.status;
    apiError.response = axiosError.response?.data;
    apiError.name = 'ApiError';
    throw apiError;
  }
}

export const apiClient = {
  get: <T>(url: string, config?: AxiosRequestConfig, fallbackMessage?: string) =>
    request<T>({ ...config, method: 'GET', url }, fallbackMessage),
  post: <T>(url: string, data?: unknown, config?: AxiosRequestConfig, fallbackMessage?: string) =>
    request<T>({ ...config, method: 'POST', url, data }, fallbackMessage),
  put: <T>(url: string, data?: unknown, config?: AxiosRequestConfig, fallbackMessage?: string) =>
    request<T>({ ...config, method: 'PUT', url, data }, fallbackMessage),
  delete: <T>(url: string, config?: AxiosRequestConfig, fallbackMessage?: string) =>
    request<T>({ ...config, method: 'DELETE', url }, fallbackMessage),
};

export default api;
