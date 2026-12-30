import { apiFetch, getToken, getStoredRole, getStoredUser, normalizeApiUser, saveSession, logout } from './api.js';

export function escapeHtml(value = '') {
  return String(value).replace(/[&<>"']/g, (char) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[char]);
}

export function showToast(message, type = 'success') {
  const region = document.getElementById('toast-region');
  if (!region) return;
  const toast = document.createElement('div');
  toast.className = `toast toast-${type}`;
  toast.textContent = message;
  region.appendChild(toast);
  window.setTimeout(() => toast.classList.add('toast-visible'), 10);
  window.setTimeout(() => {
    toast.classList.remove('toast-visible');
    window.setTimeout(() => toast.remove(), 250);
  }, 3800);
}

export function setStatus(element, message = '', type = 'info') {
  if (!element) return;
  element.textContent = message;
  element.className = `status-message ${message ? `status-${type}` : ''}`;
}

export function clearFieldErrors(form) {
  form.querySelectorAll('[data-error-for]').forEach((element) => { element.textContent = ''; });
  form.querySelectorAll('.field-invalid').forEach((element) => element.classList.remove('field-invalid'));
}

export function showFieldErrors(form, errors = {}) {
  clearFieldErrors(form);
  Object.entries(errors || {}).forEach(([field, messages]) => {
    const message = Array.isArray(messages) ? messages[0] : String(messages);
    const errorElement = form.querySelector(`[data-error-for="${CSS.escape(field)}"]`);
    const fieldElement = form.elements.namedItem(field);
    if (errorElement) errorElement.textContent = message;
    if (fieldElement && 'classList' in fieldElement) fieldElement.classList.add('field-invalid');
  });
}

export function setFormLoading(form, isLoading, loadingText = 'Memproses…') {
  const button = form.querySelector('button[type="submit"]');
  if (!button) return;
  const label = button.querySelector('.button-label');
  const spinner = button.querySelector('.button-spinner');
  if (isLoading) {
    button.disabled = true;
    if (label) {
      button.dataset.previousLabel = label.textContent;
      label.textContent = loadingText;
    }
    spinner?.classList.remove('hidden');
  } else {
    button.disabled = false;
    if (label && button.dataset.previousLabel) label.textContent = button.dataset.previousLabel;
    spinner?.classList.add('hidden');
  }
}

function renderHeaderState(user = null) {
  const token = getToken();
  const role = user?.role || getStoredRole();
  const loginLink = document.getElementById('login-link');
  const registerLink = document.getElementById('register-link');
  const creatorLink = document.getElementById('creator-nav');
  const accountName = document.getElementById('account-name');
  const logoutButton = document.getElementById('logout-button');

  loginLink?.classList.toggle('hidden', Boolean(token));
  registerLink?.classList.toggle('hidden', Boolean(token));
  creatorLink?.classList.toggle('hidden', !(token && role === 'creator'));
  accountName?.classList.toggle('hidden', !token);
  logoutButton?.classList.toggle('hidden', !token);
  if (accountName && token) accountName.textContent = user?.name || getStoredUser()?.name || 'Akun FlipPlay';
}

export async function initHeader({ validateSession = true } = {}) {
  renderHeaderState();
  if (validateSession && getToken()) {
    // Jangan tampilkan menu creator berdasarkan nilai localStorage sebelum role server terverifikasi.
    document.getElementById('creator-nav')?.classList.add('hidden');
  }
  const logoutButton = document.getElementById('logout-button');
  if (logoutButton) logoutButton.addEventListener('click', () => logout().catch((error) => showToast(error.message, 'error')));

  if (validateSession && getToken()) {
    try {
      const payload = await apiFetch('/auth/me');
      const user = normalizeApiUser(payload);
      if (user?.id) {
        saveSession(getToken(), user);
        renderHeaderState(user);
      }
    } catch (error) {
      if (error.status === 403) showToast('Akun tidak memiliki izin untuk tindakan tersebut.', 'error');
    }
  }
}

export function consumeSessionNotice() {
  const notice = sessionStorage.getItem('flipplay_notice');
  if (notice) {
    sessionStorage.removeItem('flipplay_notice');
    showToast(notice, 'warning');
  }
  const params = new URLSearchParams(window.location.search);
  if (params.has('loggedout')) showToast('Kamu berhasil logout.', 'success');
  if (params.has('registered')) showToast('Registrasi berhasil. Silakan login.', 'success');
}

export function updateStoredUser(user) {
  if (!user) return;
  localStorage.setItem('userRole', user.role || 'user');
  localStorage.setItem('flipplayUser', JSON.stringify(user));
}
