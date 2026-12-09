# Release Notes — Perubahan Minggu 9–15 (menuju v1.0.0-rc1)

## v1.0.0-rc1

### Added
- Skema database dan koneksi PDO singleton dengan prepared statement dan konfigurasi `.env` (Modul 10)
- CRUD sesi mata kuliah full-stack, pencarian lewat API, dan respons 404 (Modul 11)
- Secure session, logout via POST, otorisasi peran guru/siswa, dan dokumentasi matriks akses (Tugas 12)
- Test plan, audit Lighthouse 100, regression check, dan hosting staging (Tugas 14)
- Dokumentasi final: README profesional, API docs, user guide, bukti keamanan, code review, skenario demo (Tugas 15)
- Workflow CI `php-lint.yml` di `.github/workflows/` (PHP lint, composer validate, composer audit)

### Changed
- Refactor: fungsi `respond()` yang ganda dipusatkan di `helpers/response.php`, tanpa perubahan perilaku
- `database/database.sql` (berisi data uji dan akun) dikeluarkan dari pelacakan Git; skema bersih ada di `schema.sql`
- `.htaccess` melindungi `data/`, `.env`, dan berkas composer dari akses langsung

### Security
- Sesi aman (`HttpOnly`, `SameSite=Lax`, strict mode, regenerasi ID), token CSRF untuk mutasi
- Otorisasi peran server-side (401/403), validasi input (422), prepared statement, bcrypt
- Anti-XSS lewat `textContent`; `display_errors=0` dengan pesan error JSON generik

### Known Issues
Tanpa rate limiting login; pendaftaran Guru/Dosen terbuka; `saran.php` publik tanpa pembatasan frekuensi; zona waktu `waktu_absen` mengikuti server MySQL.

## Riwayat Commit Utama

| Pertemuan | Fokus | Commit |
|---|---|---|
| 10 | Migrasi skema SQL, koneksi PDO, `.env` | `2f0e750` |
| 11 | CRUD sesi, pencarian API, respons 404 | `6c7a9c8` |
| 12 | Secure session, logout POST, otorisasi peran | `b04334e` |
| 14 | Test plan, Lighthouse 100, regression, hosting | `77f39ef` |
| 15 | Refactor `respond()` | `77dc57b` |
| 15 | Dokumentasi final, README, AI Usage Log | `0026158`, `1d67d87`, `c976cdb` |
| 15 | Workflow CI | `53f945b` |

Pertemuan 9 dan 13 tidak punya commit terpisah di tabel ini. Jika di repository ada, tambahkan dari:

```bash
git log --oneline --date=short --pretty=format:"%h %ad %s"
```