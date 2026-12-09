# Release Notes — Minggu 9–15 (menuju v1.0.0-rc1)

> Draf ini disusun dari isi repositori. **Cocokkan dengan `git log`** (lihat perintah di bawah)
> dan isi kolom hash commit sebelum dikumpulkan.

## v1.0.0-rc1

### Added
- Autentikasi register/login/logout berbasis database dengan peran Guru/Dosen dan Siswa/Mahasiswa
- CRUD sesi absensi (`api/sesi.php`), QR Code otomatis dan unduh PNG, pencarian real-time
- Presensi siswa (scan kamera `html5-qrcode` / input manual), statistik, riwayat, rekap per sesi untuk guru
- Endpoint `health.php`, dokumentasi API, panduan pengguna, TEST_PLAN, workflow CI `php-lint.yml`
- Deployment staging di InfinityFree (27 November 2026)

### Security
- Sesi aman (`HttpOnly`, `SameSite=Lax`, strict mode, regenerasi ID), CSRF token untuk mutasi
- Otorisasi peran server-side (401/403), validasi 422, prepared statement, bcrypt
- Anti-XSS lewat `textContent`; `display_errors=0` dan pesan error generik; `.env` di `.gitignore`

### Changed
- Penyimpanan data berpindah dari JSON file ke MySQL/PDO (kecuali modul saran)
- CSS dipecah modular (`base`, `components`, `layout`, `dark-mode`, `dashboard`)
- Refactor: `respond()` dipusatkan di `helpers/response.php` (tanpa perubahan perilaku)

### Fixed
- Layout 320px tanpa horizontal scroll; kontras dark mode; atribut `alt`/`label` untuk aksesibilitas

### Known Issues
Tanpa rate limiting login; pendaftaran Guru/Dosen terbuka; saran.php publik tanpa pembatasan; zona waktu `waktu_absen` mengikuti server MySQL.

## Ringkasan per Minggu (lengkapi)

| Minggu | Fokus | Commit utama |
|---|---|---|
| 9 | … | `<hash>` |
| 10 | … | `<hash>` |
| 11 | … | `<hash>` |
| 12 | … | `<hash>` |
| 13 | … | `<hash>` |
| 14 | Kualitas, pengujian, deployment | `<hash>` |
| 15 | Release candidate, dokumentasi final | `<hash>` |

```bash
git log --since="<tanggal awal minggu 9>" --pretty=format:"%h %ad %s" --date=short
```
