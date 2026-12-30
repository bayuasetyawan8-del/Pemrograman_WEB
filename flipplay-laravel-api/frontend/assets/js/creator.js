import { apiFetch, clearSession, getToken, normalizeApiUser, saveSession } from './api.js';
import { escapeHtml, clearFieldErrors, initHeader, setFormLoading, setStatus, showFieldErrors, showToast } from './ui.js';

const form = document.getElementById('media-form');
const mediaList = document.getElementById('creator-media-list');
const statusElement = document.getElementById('creator-status');
const formMessage = document.getElementById('form-message');
const videoFields = document.getElementById('video-fields');
const readingFields = document.getElementById('reading-fields');
const typeSelect = document.getElementById('media-type');
const submitButton = document.getElementById('submit-media');
const cancelButton = document.getElementById('cancel-edit');
let editingId = null;
let currentItems = [];

function setMessage(message = '', type = 'error') {
  formMessage.textContent = message;
  formMessage.className = `form-message ${message ? `form-message-${type}` : ''}`;
}

function setTypeFields() {
  const isVideo = typeSelect.value === 'video';
  videoFields.classList.toggle('hidden', !isVideo);
  readingFields.classList.toggle('hidden', isVideo);
  ['category', 'duration'].forEach((name) => { form.elements[name].required = isVideo; });
  ['reading_type', 'total_pages', 'volume'].forEach((name) => { form.elements[name].required = !isVideo; });
}

typeSelect.addEventListener('change', setTypeFields);

function getMediaDetails(media) {
  if (media.type === 'video') return [media.category, media.duration, media.resolution].filter(Boolean).join(' · ');
  return [media.reading_type?.replace('_', ' '), media.total_pages ? `${media.total_pages} halaman` : null, media.volume ? `Volume ${media.volume}` : null].filter(Boolean).join(' · ');
}

function renderCreatorItems(items) {
  currentItems = items;
  document.getElementById('creator-total').textContent = String(items.length).padStart(2, '0');
  if (!items.length) {
    mediaList.innerHTML = '<div class="empty-state compact-empty"><span class="empty-icon">✦</span><h3>Belum ada konten</h3><p>Tambahkan konten pertama melalui form di sebelah kiri.</p></div>';
    return;
  }

  mediaList.innerHTML = items.map((media) => {
    const image = media.thumbnail_url
      ? `<img src="${escapeHtml(media.thumbnail_url)}" alt="Cover ${escapeHtml(media.title)}" loading="lazy">`
      : `<div class="creator-thumb-placeholder">${media.type === 'video' ? '▶' : '▤'}</div>`;
    return `<article class="creator-media-item" data-media-id="${Number(media.id)}">
      <div class="creator-thumb">${image}</div>
      <div class="creator-media-info"><div class="media-card-meta"><span>${escapeHtml(media.code)}</span><span>${media.type === 'video' ? 'Video' : 'Digital reading'}</span></div><h3>${escapeHtml(media.title)}</h3><p>${escapeHtml(getMediaDetails(media) || media.genre || '')}</p></div>
      <div class="creator-item-actions"><button class="button button-outline button-small" type="button" data-action="edit" data-id="${Number(media.id)}">Edit</button><button class="button button-danger button-small" type="button" data-action="delete" data-id="${Number(media.id)}">Hapus</button></div>
    </article>`;
  }).join('');

  mediaList.querySelectorAll('.creator-thumb img').forEach((image) => image.addEventListener('error', () => {
    image.replaceWith(Object.assign(document.createElement('div'), { className: 'creator-thumb-placeholder', textContent: '✦' }));
  }, { once: true }));
}

async function loadCreatorMedia() {
  setStatus(statusElement, 'Memuat konten dari Creator API…', 'info');
  mediaList.innerHTML = '<div class="loading-grid"><span class="loading-spinner"></span> Memuat konten…</div>';
  try {
    const response = await apiFetch('/creator/media?per_page=100');
    const items = Array.isArray(response?.data) ? response.data : [];
    renderCreatorItems(items);
    setStatus(statusElement, '', 'info');
  } catch (error) {
    mediaList.innerHTML = '';
    if (error.status === 403) {
      setStatus(statusElement, 'Akun ini tidak memiliki role creator. Halaman Creator Studio tidak dapat diakses.', 'error');
    } else {
      setStatus(statusElement, error.message, 'error');
    }
  }
}

function resetForm() {
  form.reset();
  editingId = null;
  document.getElementById('form-title').textContent = 'Tambah konten';
  submitButton.querySelector('.button-label').textContent = 'Simpan konten';
  submitButton.dataset.previousLabel = 'Simpan konten';
  cancelButton.classList.add('hidden');
  setMessage('');
  clearFieldErrors(form);
  setTypeFields();
}

function beginEdit(mediaId) {
  const media = currentItems.find((item) => Number(item.id) === Number(mediaId));
  if (!media) return;
  editingId = media.id;
  form.elements.code.value = media.code || '';
  form.elements.title.value = media.title || '';
  form.elements.type.value = media.type || 'video';
  form.elements.genre.value = media.genre || '';
  form.elements.category.value = media.category || 'anime';
  form.elements.duration.value = media.duration || '';
  form.elements.resolution.value = media.resolution || '';
  form.elements.reading_type.value = media.reading_type || 'manga';
  form.elements.total_pages.value = media.total_pages ?? '';
  form.elements.volume.value = media.volume ?? '';
  form.elements.description.value = media.description || '';
  form.elements.thumbnail.value = '';
  setTypeFields();
  clearFieldErrors(form);
  setMessage('File thumbnail tidak perlu dipilih ulang jika ingin mempertahankan cover lama.', 'info');
  document.getElementById('form-title').textContent = 'Edit konten';
  submitButton.querySelector('.button-label').textContent = 'Simpan perubahan';
  cancelButton.classList.remove('hidden');
  form.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

form.addEventListener('submit', async (event) => {
  event.preventDefault();
  clearFieldErrors(form);
  setMessage('');
  const formData = new FormData(form);
  if (!form.elements.thumbnail.files.length) formData.delete('thumbnail');
  // Jangan mengirim field milik jenis media yang sedang tidak dipilih.
  if (form.elements.type.value === 'video') {
    ['reading_type', 'total_pages', 'volume'].forEach((field) => formData.delete(field));
  } else {
    ['category', 'duration', 'resolution'].forEach((field) => formData.delete(field));
  }
  if (editingId) formData.append('_method', 'PATCH');

  setFormLoading(form, true, editingId ? 'Memperbarui…' : 'Menyimpan…');
  try {
    const endpoint = editingId ? `/creator/media/${editingId}` : '/creator/media';
    await apiFetch(endpoint, { method: 'POST', body: formData });
    showToast(editingId ? 'Konten berhasil diperbarui.' : 'Konten baru berhasil ditambahkan.', 'success');
    resetForm();
    await loadCreatorMedia();
  } catch (error) {
    if (error.status === 422) {
      showFieldErrors(form, error.errors);
      setMessage('Periksa kembali data yang ditandai.');
    } else if (error.status === 403) {
      setMessage('Akses ditolak. Hanya creator yang dapat mengelola konten.');
    } else {
      setMessage(error.message || 'Terjadi kesalahan saat menyimpan konten.');
    }
  } finally {
    setFormLoading(form, false);
  }
});

mediaList.addEventListener('click', async (event) => {
  const button = event.target.closest('[data-action]');
  if (!button) return;
  const mediaId = Number(button.dataset.id);
  if (button.dataset.action === 'edit') {
    beginEdit(mediaId);
    return;
  }
  if (button.dataset.action === 'delete') {
    const media = currentItems.find((item) => Number(item.id) === mediaId);
    if (!window.confirm(`Hapus konten "${media?.title || 'ini'}"? Tindakan ini tidak dapat dibatalkan.`)) return;
    button.disabled = true;
    try {
      await apiFetch(`/creator/media/${mediaId}`, { method: 'DELETE' });
      showToast('Konten berhasil dihapus.', 'success');
      if (editingId === mediaId) resetForm();
      await loadCreatorMedia();
    } catch (error) {
      showToast(error.status === 403 ? 'Akses ditolak. Hanya creator yang dapat menghapus konten.' : error.message, 'error');
      button.disabled = false;
    }
  }
});

cancelButton.addEventListener('click', resetForm);
document.getElementById('refresh-media').addEventListener('click', loadCreatorMedia);

async function guardCreatorPage() {
  if (!getToken()) {
    sessionStorage.setItem('flipplay_notice', 'Silakan login menggunakan akun creator untuk membuka Creator Studio.');
    window.location.replace('login.html');
    return false;
  }
  try {
    const currentUser = normalizeApiUser(await apiFetch('/auth/me'));
    if (currentUser?.role !== 'creator') {
      clearSession();
      sessionStorage.setItem('flipplay_notice', 'Akun dengan role user tidak dapat membuka Creator Studio. Silakan login menggunakan akun creator.');
      window.location.replace('login.html?denied=creator');
      return false;
    }
    saveSession(getToken(), currentUser);
    document.getElementById('account-name').textContent = currentUser.name || 'Creator';
    return true;
  } catch (error) {
    if (error.status === 403) {
      clearSession();
      sessionStorage.setItem('flipplay_notice', 'Akun tidak memiliki izin mengakses Creator Studio. Silakan login menggunakan akun creator.');
      window.location.replace('login.html?denied=creator');
    }
    return false;
  }
}

setTypeFields();
if (await guardCreatorPage()) {
  document.getElementById('creator-content').classList.remove('hidden');
  await initHeader({ validateSession: false });
  await loadCreatorMedia();
}
