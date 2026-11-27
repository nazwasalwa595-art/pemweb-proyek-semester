/* js/api.js - Helper fetch, CSRF, guard sesi, dan DOM builder (tanpa innerHTML) */

// URL relatif terhadap lokasi js/ → tidak perlu hardcode http://localhost
export const API_BASE = new URL('../api/', import.meta.url).href;

const CSRF_KEY = 'absensi_csrf_token';

export function setCsrf(token) {
  if (token) sessionStorage.setItem(CSRF_KEY, token);
}

export function clearSession() {
  sessionStorage.clear();
}

export async function request(path, { method = 'GET', body, query } = {}) {
  const url = new URL(path, API_BASE);
  if (query) Object.entries(query).forEach(([k, v]) => url.searchParams.set(k, String(v)));

  const headers = {};
  if (body !== undefined) headers['Content-Type'] = 'application/json';
  if (method !== 'GET') headers['X-CSRF-Token'] = sessionStorage.getItem(CSRF_KEY) || '';

  let res;
  try {
    res = await fetch(url, {
      method,
      credentials: 'same-origin',
      headers,
      body: body !== undefined ? JSON.stringify(body) : undefined
    });
  } catch {
    return { ok: false, status: 0, data: { success: false, message: 'Koneksi ke server gagal.' } };
  }

  let data;
  try {
    data = await res.json();
  } catch {
    data = { success: false, message: 'Respons server tidak valid.' };
  }
  return { ok: res.ok && data.success !== false, status: res.status, data };
}

/** Guard halaman: cek sesi server-side, ambil profil + CSRF token. */
export async function requireSession(role) {
  const r = await request('me.php');
  if (!r.ok) {
    location.replace('login.html');
    return null;
  }
  setCsrf(r.data.csrf_token);
  const user = r.data.data;
  if (role && user.role !== role) {
    location.replace(user.role === 'guru' ? 'dashboard-guru.html' : 'dashboard-siswa.html');
    return null;
  }
  return user;
}

/** Pembuat elemen aman: teks selalu lewat textContent (anti-XSS). */
export function el(tag, attrs = {}, ...children) {
  const node = document.createElement(tag);
  for (const [key, value] of Object.entries(attrs)) {
    if (key === 'class') node.className = value;
    else if (key === 'text') node.textContent = value;
    else if (key.startsWith('on')) node.addEventListener(key.slice(2), value);
    else node.setAttribute(key, value);
  }
  node.append(...children);
  return node;
}

/** Pesan status aksesibel (#status-msg, role="status"); fallback alert. */
export function notify(message, type = 'success') {
  const box = document.querySelector('#status-msg');
  if (!box) {
    alert(message);
    return;
  }
  box.textContent = message;
  box.dataset.type = type;
  box.hidden = false;
  clearTimeout(notify.timer);
  notify.timer = setTimeout(() => { box.hidden = true; }, 6000);
}