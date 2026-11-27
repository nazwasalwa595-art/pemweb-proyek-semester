/* js/saran.js - Form Kirim Saran di landing page */
import { request } from './api.js';
import { validateSaranForm } from './utils.js';

export function initSaran() {
  const form = document.querySelector('#form-saran');
  if (!form) return;

  const summary = document.querySelector('#form-summary');
  const preview = document.querySelector('#preview-container');
  const previewText = document.querySelector('#preview-content');
  const button = document.querySelector('#btn-submit-saran');

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const data = {
      nama: document.querySelector('#nama').value.trim(),
      email: document.querySelector('#email').value.trim(),
      saran: document.querySelector('#saran').value.trim()
    };

    const errors = validateSaranForm(data);
    for (const key of ['nama', 'email', 'saran']) {
      document.querySelector(`#err-${key}`).textContent = errors[key] || '';
      document.querySelector(`#${key}`).setAttribute('aria-invalid', errors[key] ? 'true' : 'false');
    }
    if (Object.keys(errors).length) return;

    button.disabled = true;
    const r = await request('saran.php', { method: 'POST', body: data });
    button.disabled = false;

    if (!r.ok) {
      summary.textContent = r.data.error || r.data.message || 'Gagal mengirim saran.';
      return;
    }

    summary.textContent = '';
    previewText.textContent = `${r.data.data.nama}: "${r.data.data.saran}"`;
    preview.hidden = false;
    form.reset();
  });
}