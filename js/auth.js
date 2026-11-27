/* js/auth.js - Login, Register, Logout */
import { request, setCsrf, clearSession } from './api.js';
import { validateLoginForm, validateRegisterForm } from './utils.js';

// kunci error → id input; <span> error selalu "err-<id input>"
const REGISTER_FIELDS = {
  peran: 'peran', username: 'username', nama: 'nama',
  email: 'email', password: 'password', confirmPassword: 'confirm-password'
};
const LOGIN_FIELDS = { username: 'login-username', password: 'login-password' };

function showErrors(fields, errors) {
  for (const [key, inputId] of Object.entries(fields)) {
    const span = document.querySelector(`#err-${inputId}`);
    const input = document.querySelector(`#${inputId}`);
    if (span) span.textContent = errors[key] || '';
    if (input) input.setAttribute('aria-invalid', errors[key] ? 'true' : 'false');
  }
}

function showSummary(box, message, ok = false) {
  if (!box) return;
  box.textContent = message;
  box.style.display = message ? 'block' : 'none';
  box.style.backgroundColor = ok ? '#f0fdf4' : '';
  box.style.color = ok ? '#166534' : '';
  box.style.borderColor = ok ? '#bbf7d0' : '';
}

export function initLogin() {
  const form = document.querySelector('#form-login');
  if (!form) return;
  const summary = document.querySelector('#login-summary');
  const button = document.querySelector('#btn-submit-login');

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const data = {
      username: document.querySelector('#login-username').value.trim(),
      password: document.querySelector('#login-password').value
    };

    const errors = validateLoginForm(data);
    showErrors(LOGIN_FIELDS, errors);
    if (Object.keys(errors).length) {
      showSummary(summary, 'Periksa kembali isian yang ditandai.');
      return;
    }

    button.disabled = true;
    const r = await request('auth.php?action=login', { method: 'POST', body: data });
    button.disabled = false;

    if (!r.ok) {
      showSummary(summary, r.data.message || 'Login gagal.');
      return;
    }

    setCsrf(r.data.csrf_token);
    location.href = r.data.data.role === 'guru' ? 'dashboard-guru.html' : 'dashboard-siswa.html';
  });
}

export function initRegister() {
  const form = document.querySelector('#form-register');
  if (!form) return;
  const summary = document.querySelector('#form-summary');
  const button = document.querySelector('#btn-submit-register');

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const data = {
      peran: document.querySelector('#peran').value,
      username: document.querySelector('#username').value.trim(),
      nama: document.querySelector('#nama').value.trim(),
      email: document.querySelector('#email').value.trim(),
      password: document.querySelector('#password').value,
      confirmPassword: document.querySelector('#confirm-password').value
    };

    const errors = validateRegisterForm(data);
    showErrors(REGISTER_FIELDS, errors);
    if (Object.keys(errors).length) {
      showSummary(summary, 'Periksa kembali isian yang ditandai.');
      return;
    }

    button.disabled = true;
    const { confirmPassword, ...payload } = data;
    const r = await request('auth.php?action=register', { method: 'POST', body: payload });
    button.disabled = false;

    if (!r.ok) {
      showSummary(summary, r.data.message || 'Pendaftaran gagal.');
      return;
    }

    showSummary(summary, r.data.message, true);
    form.reset();
    setTimeout(() => location.replace('login.html'), 1200);
  });
}

export function initLogout() {
  document.querySelector('#btn-logout')?.addEventListener('click', async (e) => {
    e.preventDefault();
    await request('auth.php?action=logout', { method: 'POST', body: {} });
    clearSession();
    location.replace('login.html');
  });
}