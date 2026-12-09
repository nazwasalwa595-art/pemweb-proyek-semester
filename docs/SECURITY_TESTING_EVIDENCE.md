# Bukti Keamanan & Pengujian (Before–After)

> Kolom **Tanpa kontrol** menjelaskan risiko jika kontrol tidak ada. Untuk bukti *before* yang nyata,
> jalankan skenario yang sama pada commit sebelum kontrol ditambahkan
> (`git checkout <hash-sebelum>`), ambil tangkapan layar, lalu kembali ke `main`.

| # | Kontrol | Tanpa kontrol (risiko) | Implementasi (After) | Test | Bukti |
|---|---|---|---|---|---|
| 1 | Otorisasi peran | Siswa bisa membuat/menghapus sesi lewat API | `requireRole(['guru'])` di `api/sesi.php` → 401/403 | TC-14 | `assets/screenshots/14-...png` |
| 2 | CSRF token | Situs lain memicu DELETE dengan cookie korban | `verifyCsrfToken()` + `hash_equals` untuk POST/PUT/DELETE | TC-15 | `15-...png` |
| 3 | Validasi input | Data tak valid/terlalu panjang masuk DB | `readSesiInput()` → 422 | TC-17, TC-02 | `17-...png` |
| 4 | Anti-XSS | Nama sesi berisi `<img onerror>` tereksekusi | DOM builder `el()` + `textContent` | TC-16 | `16-...png` |
| 5 | SQL injection | Query string disusun manual | PDO prepared statement, `EMULATE_PREPARES=false` | semua TC API | kode `api/*.php` |
| 6 | Password | Kata sandi terbaca bila DB bocor | `password_hash` bcrypt | TC-01 | `01-...png` |
| 7 | Mode produksi | Detail kredensial/stack trace bocor | `display_errors=0`, pesan generik, `error_log` | TC-20 | `20-...png` |
| 8 | Sesi aman | Session fixation / pencurian cookie via JS | strict mode, `session_regenerate_id`, `HttpOnly`, `SameSite` | TC-04, TC-05 | `04-,05-...png` |
| 9 | Presensi ganda | Satu siswa mencatat berkali-kali | `UNIQUE (sesi_id,user_id)` → 409 | TC-12 | `12-...png` |
| 10 | Rahasia | Kredensial DB ikut ter-commit | `.env` di `.gitignore`, `.env.example` | review repo | `git ls-files \| findstr .env` |

## Regression
TC-18 (320px) dan TC-19 (tema) dijalankan ulang pada `v1.0.0-rc1`: ☐ lulus ☐ gagal (centang setelah uji ulang).

## Lighthouse
Semua halaman 100/100 (Performance/Accessibility). Skor *before* tidak diukur; bila masih ingin, ukur pada commit lama dan tambahkan di sini.

## Temuan Terbuka
Lihat bagian *Residual Risk* pada README dan `docs/CODE_REVIEW.md`.
