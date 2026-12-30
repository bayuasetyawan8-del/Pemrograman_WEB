import { API_BASE_URL } from './config.js';

export class ApiError extends Error {
  constructor(message, status = 0, body = null) {
    super(message);
    this.name = 'ApiError';
    this.status = status;
    this.body = body;
    this.errors = body?.errors ?? {};
  }
}

export const getToken = () => localStorage.getItem('token');
export const getStoredRole = () => localStorage.getItem('userRole');
export const getStoredUser = () => {
  try { return JSON.parse(localStorage.getItem('flipplayUser') || 'null'); }
  catch { return null; }
};

export function saveSession(token, user) {
  if (!token) throw new ApiError('Token tidak ditemukan pada respons login.');
  localStorage.setItem('token', token);
  localStorage.setItem('userRole', user?.role || 'user');
  localStorage.setItem('flipplayUser', JSON.stringify(user || {}));
}

export function clearSession() {
  localStorage.removeItem('token');
  localStorage.removeItem('userRole');
  localStorage.removeItem('flipplayUser');
}

function expireSession() {
  clearSession();
  sessionStorage.setItem('flipplay_notice', 'Sesi berakhir atau token tidak valid. Silakan login kembali.');
  const page = window.location.pathname.split('/').pop();
  if (page !== 'login.html' && page !== 'register.html') {
    window.location.replace('login.html?expired=1');
  }
}

function normalizeApiUser(payload) {
  let value = payload;
  // Login dan register menggunakan properti data; /auth/me memakai JsonResource.
  // Loop ini juga aman terhadap satu lapis pembungkus resource tambahan.
  for (let i = 0; i < 3; i += 1) {
    if (value && typeof value === 'object' && !Array.isArray(value) && value.data && typeof value.data === 'object') {
      value = value.data;
    } else break;
  }
  return value?.user ?? value;
}

export { normalizeApiUser };

export async function apiFetch(endpoint, options = {}) {
  const {
    skipAuth = false,
    skipSessionHandling = false,
    ...fetchOptions
  } = options;

  const headers = new Headers(fetchOptions.headers || {});
  headers.set('Accept', 'application/json');

  const bodyIsFormData = typeof FormData !== 'undefined' && fetchOptions.body instanceof FormData;
  if (fetchOptions.body && !bodyIsFormData && !headers.has('Content-Type')) {
    headers.set('Content-Type', 'application/json');
  }

  const token = getToken();
  if (token && !skipAuth) headers.set('Authorization', `Bearer ${token}`);

  let response;
  try {
    response = await fetch(`${API_BASE_URL}${endpoint}`, { ...fetchOptions, headers });
  } catch (error) {
    throw new ApiError('Tidak dapat menghubungi server API. Pastikan backend Laravel aktif dan alamat API benar.', 0, { cause: error?.message });
  }

  if (response.status === 204) return null;

  const contentType = response.headers.get('content-type') || '';
  let payload = null;
  if (contentType.includes('application/json')) {
    payload = await response.json().catch(() => null);
  } else {
    const rawText = await response.text().catch(() => '');
    payload = rawText ? { message: rawText } : null;
  }

  if (!response.ok) {
    const message = payload?.message || `Permintaan gagal (HTTP ${response.status}).`;
    if (response.status === 401 && !skipSessionHandling) expireSession();
    throw new ApiError(message, response.status, payload);
  }

  return payload;
}

export async function logout() {
  try {
    if (getToken()) await apiFetch('/auth/logout', { method: 'POST' });
  } finally {
    clearSession();
    window.location.replace('login.html?loggedout=1');
  }
}
