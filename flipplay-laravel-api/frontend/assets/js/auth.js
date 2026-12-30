import { apiFetch, saveSession, normalizeApiUser, getToken } from './api.js';
import { clearFieldErrors, setFormLoading, showFieldErrors, showToast, consumeSessionNotice } from './ui.js';

consumeSessionNotice();
const loginForm = document.getElementById('login-form');
const registerForm = document.getElementById('register-form');
const formMessage = document.getElementById('form-message');

function displayFormMessage(message, type = 'error') {
  formMessage.textContent = message || '';
  formMessage.className = `form-message ${message ? `form-message-${type}` : ''}`;
}

if (loginForm) {
  const params = new URLSearchParams(window.location.search);
  if (params.has('expired')) displayFormMessage('Sesi berakhir atau token tidak valid. Silakan login kembali.', 'warning');
  if (params.has('denied')) displayFormMessage('Creator Studio hanya dapat diakses dengan akun role creator. Silakan masuk menggunakan akun creator.', 'warning');

  loginForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    clearFieldErrors(loginForm);
    displayFormMessage('');
    const formData = new FormData(loginForm);
    setFormLoading(loginForm, true, 'Memeriksa akun…');
    try {
      const result = await apiFetch('/auth/login', {
        method: 'POST',
        body: JSON.stringify({ email: formData.get('email'), password: formData.get('password') }),
        skipAuth: true,
        skipSessionHandling: true,
      });
      const user = normalizeApiUser(result);
      saveSession(result?.token, user);
      showToast(`Selamat datang, ${user?.name || 'pengguna FlipPlay'}!`, 'success');
      window.location.replace(user?.role === 'creator' ? 'creator.html' : 'index.html');
    } catch (error) {
      if (error.status === 422) showFieldErrors(loginForm, error.errors);
      displayFormMessage(error.message || 'Login gagal. Periksa kembali data akunmu.');
    } finally {
      setFormLoading(loginForm, false);
    }
  });
}

if (registerForm) {
  registerForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    clearFieldErrors(registerForm);
    displayFormMessage('');
    const formData = new FormData(registerForm);
    const password = formData.get('password');
    const confirmation = formData.get('password_confirmation');
    if (password !== confirmation) {
      showFieldErrors(registerForm, { password_confirmation: ['Konfirmasi kata sandi tidak sama.'] });
      displayFormMessage('Periksa kembali konfirmasi kata sandi.');
      return;
    }
    setFormLoading(registerForm, true, 'Mendaftarkan…');
    try {
      await apiFetch('/auth/register', {
        method: 'POST',
        body: JSON.stringify({ name: formData.get('name'), email: formData.get('email'), password }),
        skipAuth: true,
        skipSessionHandling: true,
      });
      window.location.replace('login.html?registered=1');
    } catch (error) {
      if (error.status === 422) showFieldErrors(registerForm, error.errors);
      displayFormMessage(error.message || 'Registrasi belum berhasil.');
    } finally {
      setFormLoading(registerForm, false);
    }
  });
}

// Pengguna yang sudah memiliki sesi valid tidak perlu mengisi form login/registrasi lagi.
if (getToken() && !new URLSearchParams(window.location.search).has('denied')) {
  try {
    const { apiFetch: fetchApi } = await import('./api.js');
    const current = normalizeApiUser(await fetchApi('/auth/me'));
    window.location.replace(current?.role === 'creator' ? 'creator.html' : 'index.html');
  } catch (error) {
    // apiFetch akan menghapus token dan mengarahkan ke login ketika menerima 401.
  }
}
