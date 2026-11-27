# Tugas13
Nama Mahasiswa: Nazwa Salwa Adellia
NPM : 2440304021
Lokal : A1
Angkatan : 2024

# Pemrograman Web
Praktikum Pemrograman Web (OBE)

# AbsensiQR - Sistem Absensi Digital Modern

AbsensiQR adalah platform web sistem absensi modern yang aman, praktis, dan responsif. Platform ini dibangun menggunakan struktur semantik HTML5, CSS3 kustom, JavaScript ES6 Modular, serta terintegrasi dengan REST API.

---

## 📌 Identitas & Lingkungan Pengembangan

* **Mata Kuliah:** Pemrograman Web (OBE)
* **Studi Kasus Proyek:** Platform Absensi QR Code untuk Sekolah/Perguruan Tinggi
* **Teknologi:** HTML5 (Semantik), CSS3 (Flexbox & Grid), JavaScript ES6 (Fetch API, Async/Await, ES Modules)
* **Server Lokal:** Laragon (Apache & PHP)
* **URL Lokal:** `http://localhost/pemweb-proyek-semester/`
* **Repository GitHub:** `nazwasalwa595-art/pemweb-proyek-semester`

---

## Tugas 14 — Kualitas, Pengujian, dan Deployment

### Fitur Akhir
- Autentikasi (register/login/logout) dengan peran Guru/Dosen dan Siswa/Mahasiswa
- Guru: CRUD sesi, QR Code otomatis, search real-time, rekap kehadiran per sesi
- Siswa: scan QR via kamera (`html5-qrcode`) atau input manual, statistik, riwayat terbarui otomatis

### Audit Lighthouse (Before–After)
Diukur di Chrome DevTools (Lighthouse), halaman diakses lewat localhost.

| Halaman | Performance (After) | Accessibility (After) |
|---|:-:|:-:|
| index.html | 100 | 100 |
| login.html | 100 | 100 |
| dashboard-guru.html | 100 | 100 |
| dashboard-siswa.html | 100 | 100 |

**Catatan Before:** skor versi sebelum perbaikan tidak diukur ulang, sehingga
perbandingan angka tidak disertakan. Perbaikan yang diterapkan dan dampaknya
pada aksesibilitas/performa dicatat di `docs/CATATAN_PERBAIKAN.md`
(atribut alt, label input, kontras warna, width/height gambar, meta description,
skrip module/defer, dan perbaikan layout 320px).

### Pengujian
Lihat [TEST_PLAN.md](TEST_PLAN.md) (positive, negative, keamanan, dan regression 320px).

### Continuous Integration
Workflow `.github/workflows/php-lint.yml` menjalankan `php -l` pada seluruh file PHP, `composer validate`, dan `composer audit` pada setiap push/PR ke `main`.

### URL Deployment
- **Production/Staging:** https://absensiqr-pemweb-nazwa.fwh.is/
- **Hosting:** InfinityFree (PHP 8.4, MySQL), upload lewat FTP (FileZilla)
- **Health check:** https://absensiqr-pemweb-nazwa.fwh.is/api/health.php
- **Tanggal deploy:** 27 November 2026

### Catatan Hosting
Hosting gratis InfinityFree memiliki batas 50.000 hit per hari dan menangguhkan akun
yang tidak dikunjungi dalam jangka tertentu. Bukti pengujian tersimpan di `docs/bukti/`
agar penilaian tidak bergantung pada situs yang sedang aktif.

### Residual Risk
Belum ada rate limiting pada login (brute force), dan token CSRF/sesi bergantung pada HTTPS di produksi.
## 💻 Cara Menjalankan Proyek di Server Lokal (Laragon)

1. Pastikan aplikasi **Laragon** sudah berjalan (`Start All`)[cite: 36, 41].
2. Letakkan folder proyek ini di dalam direktori `C:\laragon\www\pemweb-proyek-semester`[cite: 36, 41].
3. Buka peramban (*browser*) dan akses URL berikut[cite: 36, 41]:
   ```text
   http://localhost/pemweb-proyek-semester/
   