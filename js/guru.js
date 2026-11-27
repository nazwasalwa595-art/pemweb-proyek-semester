/* js/guru.js - Dashboard Guru/Dosen: CRUD sesi, QR Code, search real-time, rekap */
import { request, requireSession, el, notify } from './api.js';

const $ = (sel) => document.querySelector(sel);
let qrLib = null;

async function drawQr(canvas, text) {
  qrLib ??= await import('https://cdn.jsdelivr.net/npm/qrcode@1.5.4/+esm');
  const QRCode = qrLib.default ?? qrLib;
  await QRCode.toCanvas(canvas, text, { width: 240, margin: 2 });
}

async function bukaQr(item) {
  const canvas = $('#qr-canvas');
  try {
    await drawQr(canvas, item.kode_qr);
  } catch {
    notify('Gagal membuat QR Code. Periksa koneksi internet (library QR dimuat dari CDN).', 'error');
    return;
  }
  $('#qr-judul').textContent = `QR Code: ${item.nama_sesi}`;
  $('#qr-kode').textContent = `Kode sesi: ${item.kode_qr}`;
  $('#btn-download-qr').onclick = () => {
    const a = document.createElement('a');
    a.href = canvas.toDataURL('image/png');
    a.download = `qr-${item.kode_qr}.png`;
    a.click();
  };
  $('#modal-qr').showModal();
}

function bukaEdit(item) {
  $('#edit-id').value = item.id;
  $('#edit-nama_sesi').value = item.nama_sesi;
  $('#edit-kode_qr').value = item.kode_qr;
  $('#edit-kategori').value = item.kategori;
  $('#edit-berlaku_sampai').value = String(item.berlaku_sampai).replace(' ', 'T').slice(0, 16);
  $('#modal-edit-sesi').showModal();
}

async function hapus(item) {
  if (!confirm(`Hapus sesi "${item.nama_sesi}"? Data presensinya ikut terhapus.`)) return;
  const r = await request('sesi.php', { method: 'DELETE', query: { id: item.id } });
  notify(r.data.message, r.ok ? 'success' : 'error');
  if (r.ok) refresh();
}

function kartu(item) {
  return el('article', { class: 'card-sesi' },
    el('h3', { text: item.nama_sesi }),
    el('p', { text: `Kode QR: ${item.kode_qr} | Kategori: ${item.kategori}` }),
    el('p', { text: `Berlaku sampai: ${item.berlaku_sampai}` }),
    el('p', { class: 'card-actions' },
      el('button', { type: 'button', class: 'btn-edit btn-qr', text: 'Lihat QR', onclick: () => bukaQr(item) }),
      el('button', { type: 'button', class: 'btn-edit', text: 'Edit', onclick: () => bukaEdit(item) }),
      el('button', { type: 'button', class: 'btn-delete', text: 'Hapus', onclick: () => hapus(item) })
    )
  );
}

async function ambilSesi(query = '') {
  const r = await request('sesi.php', { query: query ? { q: query } : undefined });
  return r.ok ? r.data.data : [];
}

function isiPilihanRekap(semua) {
  const select = $('#rekap-sesi');
  const terpilih = select.value;
  select.replaceChildren(el('option', { value: '', text: '-- Pilih sesi --' }));
  semua.forEach((s) => select.append(el('option', { value: String(s.id), text: `${s.nama_sesi} (${s.kode_qr})` })));
  if (semua.some((s) => String(s.id) === terpilih)) select.value = terpilih;
}

async function refresh() {
  const q = $('#input-search').value.trim();
  const list = await ambilSesi(q);
  const semua = q ? await ambilSesi() : list;

  const box = $('#daftar-sesi');
  box.replaceChildren();
  if (list.length === 0) {
    box.append(el('p', { class: 'empty-msg', text: 'Tidak ada sesi mata kuliah ditemukan.' }));
  } else {
    list.forEach((item) => box.append(kartu(item)));
  }
  isiPilihanRekap(semua);
}

async function muatRekap() {
  const id = $('#rekap-sesi').value;
  const body = $('#tabel-rekap');
  const info = $('#rekap-info');
  body.replaceChildren();

  if (!id) {
    info.textContent = 'Pilih sesi untuk melihat daftar kehadiran.';
    body.append(el('tr', {}, el('td', { colspan: '4', text: 'Belum ada sesi dipilih.' })));
    return;
  }

  const r = await request('presensi.php', { query: { sesi_id: id } });
  if (!r.ok) {
    info.textContent = r.data.message || 'Gagal memuat rekap.';
    return;
  }
  info.textContent = `${r.data.sesi.nama_sesi}: ${r.data.count} peserta tercatat.`;

  if (r.data.data.length === 0) {
    body.append(el('tr', {}, el('td', { colspan: '4', text: 'Belum ada yang presensi.' })));
    return;
  }
  r.data.data.forEach((row) => {
    body.append(el('tr', {},
      el('td', { text: row.username }),
      el('td', { text: row.nama }),
      el('td', {}, el('span', { class: `badge badge-${row.status.toLowerCase()}`, text: row.status })),
      el('td', { text: row.waktu_absen })
    ));
  });
}

function bacaForm(prefix = '') {
  return {
    nama_sesi: $(`#${prefix}nama_sesi`).value.trim(),
    kode_qr: $(`#${prefix}kode_qr`).value.trim(),
    kategori: $(`#${prefix}kategori`).value,
    berlaku_sampai: $(`#${prefix}berlaku_sampai`).value
  };
}

export async function initGuru() {
  if (!$('#form-buat-sesi')) return;

  const user = await requireSession('guru');
  if (!user) return;
  $('#profil-nama').textContent = user.nama;
  $('#profil-meta').textContent = `NIP/NIDN: ${user.username} | Email: ${user.email}`;

  // Tambah
  $('#form-buat-sesi').addEventListener('submit', async (e) => {
    e.preventDefault();
    const payload = bacaForm();
    const r = await request('sesi.php', { method: 'POST', body: payload });
    notify(r.data.message, r.ok ? 'success' : 'error');
    if (!r.ok) return;
    e.target.reset();
    await refresh();
    bukaQr({ ...payload }); // langsung tampilkan QR untuk di-scan siswa
  });

  // Edit
  $('#form-edit-sesi').addEventListener('submit', async (e) => {
    e.preventDefault();
    const r = await request('sesi.php', { method: 'PUT', query: { id: $('#edit-id').value }, body: bacaForm('edit-') });
    notify(r.data.message, r.ok ? 'success' : 'error');
    if (r.ok) {
      $('#modal-edit-sesi').close();
      refresh();
    }
  });
  $('#btn-cancel-edit').addEventListener('click', () => $('#modal-edit-sesi').close());
  $('#btn-close-qr').addEventListener('click', () => $('#modal-qr').close());

  // Search real-time (debounce 250 ms)
  let timer;
  $('#input-search').addEventListener('input', () => {
    clearTimeout(timer);
    timer = setTimeout(refresh, 250);
  });

  // Rekap
  $('#rekap-sesi').addEventListener('change', muatRekap);
  $('#btn-refresh-rekap').addEventListener('click', muatRekap);

  await refresh();
  muatRekap();
}