import { apiFetch } from './api.js';
import { escapeHtml, initHeader, setStatus, consumeSessionNotice } from './ui.js';

const grid = document.getElementById('media-grid');
const statusElement = document.getElementById('catalog-status');
const pagination = document.getElementById('pagination');
const countElement = document.getElementById('catalog-count');
const filterForm = document.getElementById('filter-form');
let currentPage = 1;
let searchTimer = null;

function mediaTypeLabel(type) {
  return type === 'video' ? 'Video' : 'Digital reading';
}

function mediaDetails(media) {
  if (media.type === 'video') return [media.category, media.duration, media.resolution].filter(Boolean).join(' · ');
  return [media.reading_type?.replace('_', ' '), media.total_pages ? `${media.total_pages} halaman` : null, media.volume ? `Volume ${media.volume}` : null].filter(Boolean).join(' · ');
}

function renderMedia(items) {
  if (!items.length) {
    grid.innerHTML = '<div class="empty-state"><span class="empty-icon">⌕</span><h3>Belum ada konten yang cocok</h3><p>Coba ubah kata kunci atau filter pencarianmu.</p></div>';
    return;
  }

  grid.innerHTML = items.map((media) => {
    const thumb = media.thumbnail_url
      ? `<img class="media-cover-image" src="${escapeHtml(media.thumbnail_url)}" alt="Cover ${escapeHtml(media.title)}" loading="lazy">`
      : `<div class="media-cover-placeholder"><span>${media.type === 'video' ? '▶' : '▤'}</span><small>${escapeHtml(mediaTypeLabel(media))}</small></div>`;
    return `<article class="media-card">
      <div class="media-cover">${thumb}<span class="media-type-pill">${escapeHtml(mediaTypeLabel(media))}</span></div>
      <div class="media-card-body"><div class="media-card-meta"><span>${escapeHtml(media.genre || 'Tanpa genre')}</span><span>${Number.isFinite(media.users_count) ? `${media.users_count} koleksi` : 'FlipPlay pick'}</span></div>
      <h3>${escapeHtml(media.title)}</h3><p class="media-details">${escapeHtml(mediaDetails(media) || 'Detail belum tersedia')}</p>
      <p class="media-description">${escapeHtml(media.description || 'Belum ada deskripsi untuk konten ini.')}</p></div>
    </article>`;
  }).join('');

  grid.querySelectorAll('.media-cover-image').forEach((image) => {
    image.addEventListener('error', () => {
      const cover = image.closest('.media-cover');
      if (cover) cover.innerHTML = '<div class="media-cover-placeholder"><span>✦</span><small>FlipPlay</small></div>';
    }, { once: true });
  });
}

function renderPagination(meta) {
  const page = Number(meta?.current_page || 1);
  const lastPage = Number(meta?.last_page || 1);
  pagination.classList.toggle('hidden', lastPage <= 1);
  if (lastPage <= 1) { pagination.innerHTML = ''; return; }
  pagination.innerHTML = `<button class="button button-outline button-small" data-page="${page - 1}" ${page <= 1 ? 'disabled' : ''}>← Sebelumnya</button><span>Halaman <strong>${page}</strong> dari ${lastPage}</span><button class="button button-outline button-small" data-page="${page + 1}" ${page >= lastPage ? 'disabled' : ''}>Berikutnya →</button>`;
}

async function loadMedia(page = 1) {
  currentPage = page;
  setStatus(statusElement, 'Memuat katalog FlipPlay…', 'info');
  grid.innerHTML = '<div class="loading-grid"><span class="loading-spinner"></span> Mengambil data dari API…</div>';
  pagination.classList.add('hidden');

  const params = new URLSearchParams({ page: String(page), per_page: '8' });
  const search = document.getElementById('search-input').value.trim();
  const type = document.getElementById('type-filter').value;
  const genre = document.getElementById('genre-filter').value.trim();
  if (search) params.set('search', search);
  if (type) params.set('type', type);
  if (genre) params.set('genre', genre);

  try {
    const response = await apiFetch(`/media?${params.toString()}`, { skipSessionHandling: true });
    const items = Array.isArray(response?.data) ? response.data : [];
    renderMedia(items);
    renderPagination(response?.meta || {});
    countElement.textContent = `${response?.meta?.total ?? items.length} konten tersedia`;
    setStatus(statusElement, '', 'info');
  } catch (error) {
    grid.innerHTML = '';
    setStatus(statusElement, `${error.message}${error.status === 0 ? ' Periksa server Laravel dan konfigurasi API.' : ''}`, 'error');
    countElement.textContent = 'Katalog belum tersedia';
  }
}

filterForm.addEventListener('submit', (event) => { event.preventDefault(); loadMedia(1); });
document.getElementById('reset-filter').addEventListener('click', () => {
  filterForm.reset();
  loadMedia(1);
});
document.getElementById('search-input').addEventListener('input', () => {
  window.clearTimeout(searchTimer);
  searchTimer = window.setTimeout(() => loadMedia(1), 350);
});
pagination.addEventListener('click', (event) => {
  const button = event.target.closest('[data-page]');
  if (button && !button.disabled) loadMedia(Number(button.dataset.page));
});

await initHeader();
consumeSessionNotice();
await loadMedia(currentPage);
