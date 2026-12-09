# Code Review Evidence

## A. Review file teman (Latihan E.1)
Isi dengan review nyata atas satu file proyek teman. Format yang disarankan:

| Repo / File | Baris | Observasi | Saran actionable | Tingkat |
|---|---|---|---|---|
| `<repo>/<file>` | `L..` | … | … | High/Med/Low |
| | | | | |
| | | | | |

Tips: tiap komentar harus menyebut *lokasi, dampak, dan perbaikan konkret* (bukan "kodenya kurang rapi").
Contoh: "api/x.php L40: query memakai konkatenasi `$_GET['id']` → rawan SQL injection; ganti dengan `prepare()` + parameter terikat."
Sertakan tautan komentar PR/issue GitHub atau tangkapan layar sebagai bukti.

## B. Refactor duplikasi (Latihan E.2)
**Temuan:** fungsi `respond(int $status, array $body): never` ditulis identik di `api/sesi.php` dan `api/presensi.php`.
**Refactor:** dipindah ke `helpers/response.php`; kedua file memakai `require_once dirname(__DIR__) . '/helpers/response.php';`.
**Perilaku tidak berubah:** status code, header, dan body JSON identik. Verifikasi dengan menjalankan ulang TC-07 s.d. TC-13 (semua Pass).
Commit: `refactor: pusatkan respond() ke helpers/response.php`

## C. Self-review (temuan lanjutan)
| File | Temuan | Saran | Status |
|---|---|---|---|
| `api/sesi.php`, `presensi.php`, `auth.php` | Ekstraksi token CSRF (`HTTP_X_CSRF_TOKEN` / body) berulang | Buat `requireCsrf(array $input)` di `helpers/auth.php` | Backlog |
| `api/saran.php` | Tidak memuat `config/database.php`, sehingga `display_errors` tidak dimatikan; baca-tulis JSON tidak dikunci utuh | `ini_set('display_errors','0')`; kunci seluruh siklus baca-tulis atau pindah ke tabel MySQL | Backlog |
| `api/auth.php` | Siapa pun dapat mendaftar sebagai Guru/Dosen; tanpa rate limit login | Kode undangan/persetujuan admin; pembatas percobaan login | Residual risk |
| `api/presensi.php` | Zona waktu PHP `Asia/Makassar`, `waktu_absen` memakai waktu server MySQL | Samakan zona waktu koneksi DB atau simpan UTC | Backlog |
| `database.sql` | Berisi data uji (payload XSS) dan hash/email akun nyata | Gunakan `schema.sql` bersih untuk rilis; hapus/anonimkan dump | Perlu dibereskan |
