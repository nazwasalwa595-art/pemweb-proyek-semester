/* js/siswa.js - Dashboard Siswa/Mahasiswa: scan QR (html5-qrcode), input manual, riwayat */
import { request, requireSession, el, notify } from './api.js';

const $ = (sel) => document.querySelector(sel);
const SCANNER_SRC = 'https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js';

let scanner = null;

function muatSkrip(src) {
  return new Promise((resolve, reject) => {
    if (window.Html5Qrcode) return resolve();
    const s = document.createElement('script');
    s.src = src;
    s.onload = resolve;
    s.onerror = () => reject(new Error('Pemindai QR gagal dimuat'));
    document.head.append(s);
  });
}

async function muatRiwayat() {
  const r = await request('presensi.php');
  const body = $('#tabel-riwayat');
  body.replaceChildren();
  if (!r.ok) {
    body.append(el('tr', {}, el('td', { colspan: '4', text: r.data.message || 'Gagal memuat riwayat.' })));
    return;
  }

  const { Hadir, Izin, Sakit } = r.data.ringkasan;
  $('#stat-hadir').textContent = Hadir;
  $('#stat-izin').textContent = Izin;
  $('#stat-sakit').textContent = Sakit;
  $('#stat-total').textContent = Hadir + Izin + Sakit;

  if (r.data.data.length === 0) {
    body.append(el('tr', {}, el('td', { colspan: '4', text: 'Belum ada riwayat presensi.' })));
    return;
  }
  r.data.data.forEach((row) => {
    body.append(el('tr', {},
      el('td', { text: row.waktu_absen }),
      el('td', { text: row.nama_sesi }),
      el('td', { text: row.kategori }),
      el('td', {}, el('span', { class: `badge badge-${row.status.toLowerCase()}`, text: row.status }))
    ));
  });
}

async function kirimPresensi() {
  const kode = $('#kode_qr').value.trim();
  const status = $('#status_hadir').value;
  if (!kode) {
    notify('Kode sesi QR wajib diisi.', 'error');
    return;
  }
  const r = await request('presensi.php', { method: 'POST', body: { kode_qr: kode, status } });
  notify(r.data.message, r.ok ? 'success' : 'error');
  if (r.ok) {
    $('#kode_qr').value = '';
    await muatRiwayat();
  }
}

async function hentikanKamera() {
  if (scanner) {
    try { await scanner.stop(); scanner.clear(); } catch { /* sudah berhenti */ }
    scanner = null;
  }
  $('#btn-kamera').disabled = false;
  $('#btn-stop-kamera').disabled = true;
}

async function mulaiKamera() {
  const info = $('#scan-info');
  try {
    await muatSkrip(SCANNER_SRC);
    scanner = new window.Html5Qrcode('qr-reader');
    let sedangKirim = false;

    await scanner.start(
      { facingMode: 'environment' },
      {
        fps: 10,
        qrbox: (w, h) => {
          const s = Math.floor(Math.min(w, h) * 0.8);
          return { width: s, height: s };
        }
      },
      async (teks) => {
        if (sedangKirim) return;
        sedangKirim = true;
        await hentikanKamera();
        $('#kode_qr').value = teks.trim();
        info.textContent = 'QR terbaca, mengirim presensi...';
        await kirimPresensi();
        info.textContent = '';
      },
      () => { /* frame tanpa QR: abaikan */ }
    );
    $('#btn-kamera').disabled = true;
    $('#btn-stop-kamera').disabled = false;
    info.textContent = 'Arahkan kamera ke QR Code dosen/guru.';
  } catch {
    info.textContent = 'Kamera tidak dapat diakses. Izinkan akses kamera (butuh HTTPS atau localhost) atau gunakan input manual.';
    await hentikanKamera();
  }
}

export async function initSiswa() {
  if (!$('#form-scan-absensi')) return;

  const user = await requireSession('siswa');
  if (!user) return;
  $('#profil-nama').textContent = user.nama;
  $('#profil-meta').textContent = `NIM/NIS: ${user.username} | Email: ${user.email}`;

  $('#form-scan-absensi').addEventListener('submit', (e) => {
    e.preventDefault();
    kirimPresensi();
  });
  $('#btn-kamera').addEventListener('click', mulaiKamera);
  $('#btn-stop-kamera').addEventListener('click', hentikanKamera);
  window.addEventListener('pagehide', hentikanKamera);

  muatRiwayat();
}