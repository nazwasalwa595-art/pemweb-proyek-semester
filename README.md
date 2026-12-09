# AbsensiQR — Sistem Absensi Digital Berbasis QR Code

[![PHP Lint](https://github.com/nazwasalwa595-art/pemweb-proyek-semester/actions/workflows/php-lint.yml/badge.svg)](https://github.com/nazwasalwa595-art/pemweb-proyek-semester/actions/workflows/php-lint.yml)
![Release](https://img.shields.io/badge/release-v1.0.0--rc1-blue)
![PHP](https://img.shields.io/badge/PHP-8.4-777bb4)

AbsensiQR memudahkan guru/dosen membuat sesi presensi berupa QR Code, dan siswa/mahasiswa
mencatat kehadiran dengan memindai QR (kamera) atau mengetik kode sesi secara manual.

| | |
|---|---|
| **Mahasiswa** | Nazwa Salwa Adellia — NPM 2440304021 — Lokal A1 (Angkatan 2024) |
| **Mata kuliah** | Pemrograman Web (OBE) |
| **Versi** | `v1.0.0-rc1` (Release Candidate, Tugas 15) |
| **Demo (staging)** | https://absensiqr-pemweb-nazwa.fwh.is/ |
| **Health check** | https://absensiqr-pemweb-nazwa.fwh.is/api/health.php |
| **Repository** | `nazwasalwa595-art/pemweb-proyek-semester` |

## Fitur

**Guru/Dosen:** buat/ubah/hapus sesi, QR Code otomatis (unduh PNG), pencarian real-time, rekap kehadiran per sesi.
**Siswa/Mahasiswa:** scan QR via kamera (`html5-qrcode`) atau input manual, status Hadir/Izin/Sakit, statistik, riwayat otomatis terbarui.
**Publik:** landing page informasi dan form kirim saran.
**Umum:** Dark/Light mode, responsif hingga 320px, HTML5 semantik tanpa `<div>`.

## Teknologi

HTML5 semantik · CSS3 (Flexbox/Grid) · JavaScript ES Modules (Fetch API) · PHP 8.4 (PDO) · MySQL ·
`vlucas/phpdotenv` · GitHub Actions · Laragon (lokal) · InfinityFree (staging).

## Struktur Proyek

```text
pemweb-proyek-semester/
├── api/            # endpoint REST (auth, me, sesi, presensi, saran, health)
├── config/         # database.php (koneksi PDO, display_errors dimatikan)
├── helpers/        # auth.php (sesi aman + CSRF), response.php (respond JSON)
├── models/         # User.php
├── data/           # users.json (penyimpanan saran; dilindungi .htaccess)
├── css/            # base, components, layout, dark-mode, dashboard
├── js/             # app, api, auth, guru, siswa, saran, theme, utils
├── docs/           # API, panduan pengguna, release notes, bukti, review, demo
├── .github/workflows/php-lint.yml
├── schema.sql      # skema database bersih
├── TEST_PLAN.md
└── AI_USAGE_LOG.md
```

## Menjalankan Secara Lokal (Laragon)

1. Jalankan Laragon (`Start All`), letakkan proyek di `C:\laragon\www\pemweb-proyek-semester`.
2. Install dependensi: `composer install`
3. Salin konfigurasi: `copy .env.example .env` lalu sesuaikan `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.
4. Impor `schema.sql` lewat HeidiSQL/phpMyAdmin (membuat database `absensiqr_db`).
5. Buka `http://localhost/pemweb-proyek-semester/`.

> Kamera hanya bisa diakses lewat `localhost` atau HTTPS.

## Dokumentasi

- [API Docs](docs/API.md)
- [Panduan Pengguna](docs/USER_GUIDE.md)
- [Release Notes](docs/RELEASE_NOTES.md)
- [Test Plan & Hasil](TEST_PLAN.md)
- [Bukti Keamanan & Pengujian (Before–After)](docs/SECURITY_TESTING_EVIDENCE.md)
- [Code Review & Refactor](docs/CODE_REVIEW.md)
- [Skenario Rehearsal Demo](docs/DEMO_SCRIPT.md)
- [AI Usage Log](AI_USAGE_LOG.md)

## Keamanan Ringkas

Sesi PHP (cookie `HttpOnly`, `SameSite=Lax`, `use_strict_mode`, regenerasi ID saat login) · token CSRF
untuk semua mutasi · otorisasi peran server-side (`401`/`403`) · validasi input (`422`) · prepared statement PDO ·
password bcrypt · rendering DOM lewat `textContent` (anti-XSS) · `display_errors=0` dengan pesan JSON generik ·
`.env` di `.gitignore`.

## Audit Lighthouse

| Halaman | Performance | Accessibility |
|---|:-:|:-:|
| index.html | 100 | 100 |
| login.html | 100 | 100 |
| dashboard-guru.html | 100 | 100 |
| dashboard-siswa.html | 100 | 100 |

Skor *before* tidak terukur pada versi awal; perbaikan aksesibilitas/performa tercatat di `docs/CATATAN_PERBAIKAN.md`.

## Continuous Integration

`php-lint.yml` (setiap push ke `main` dan pull request): `php -l` semua file PHP, `composer validate`, `composer install`, `composer audit`.

## Deployment Checklist

- [ ] `composer install --no-dev` dan unggah folder `vendor/`
- [ ] `.env` produksi dibuat manual di server (tidak di-commit)
- [ ] Impor `schema.sql` ke MySQL hosting
- [ ] Folder `config/`, `helpers/`, `models/`, `data/` berisi `.htaccess` (`Require all denied`)
- [ ] `https://.../api/health.php` mengembalikan `status: ok`
- [ ] Uji alur: register → login → buat sesi → presensi → rekap
- [ ] Uji ulang di HTTPS (kamera + cookie sesi)

## Batasan Diketahui (Residual Risk)

1. Belum ada *rate limiting* pada login (rentan brute force).
2. Pendaftaran terbuka untuk peran Guru/Dosen (belum ada verifikasi/kode undangan).
3. Keamanan cookie sesi & CSRF bergantung pada HTTPS di produksi.
4. Endpoint `saran.php` publik tanpa CAPTCHA/pembatasan frekuensi.
5. Hosting gratis: batas 50.000 hit/hari dan dapat ditangguhkan bila tidak aktif; bukti uji disimpan di `docs/bukti/`.

## Lisensi

Proyek akademik individu — hak cipta © 2026 Nazwa Salwa Adellia.