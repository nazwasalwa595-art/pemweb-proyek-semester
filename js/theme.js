/* js/theme.js - Dark / Light mode (html[data-theme]) */
const KEY = 'absensi_theme';

function apply(theme, persist = false) {
  document.documentElement.dataset.theme = theme;
  const btn = document.querySelector('#theme-toggle');
  if (btn) {
    btn.textContent = theme === 'dark' ? '☀️' : '🌙';
    btn.setAttribute('aria-pressed', String(theme === 'dark'));
  }
  if (persist) {
    try { localStorage.setItem(KEY, theme); } catch { /* storage dimatikan */ }
  }
}

export function initTheme() {
  let saved = null;
  try { saved = localStorage.getItem(KEY); } catch { /* abaikan */ }
  const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
  apply(saved ?? (prefersDark ? 'dark' : 'light'));

  document.querySelector('#theme-toggle')?.addEventListener('click', () => {
    apply(document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark', true);
  });
}