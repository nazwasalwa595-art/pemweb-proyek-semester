# Code Review Evidence

## A. Review proyek teman (Latihan E.1)

**Proyek yang direview:** Kost Pak Sapriadi — repository `nanamazdiana-ship-it/proyek-pemweb`
**Halaman yang direview:** `index.html` (diperiksa dari halaman live: https://resilient-khaki-crab-22.hostingersite.com/index.html)
**Catatan metode:** review dilakukan pada halaman yang tampil di browser, bukan pada file sumber, sehingga komentar menunjuk elemen halaman dan bukan nomor baris.

| # | Elemen | Observasi | Saran actionable | Tingkat |
|---|---|---|---|---|
| 1 | Hero dan daftar unit | Harga, ketersediaan, dan daftar unit tampil sebagai "Harga sewa dimuat…", "Ketersediaan dimuat…", dan "Memuat informasi unit…". Jika pemuatan data gagal (JS error atau API mati), pengunjung tetap melihat teks itu selamanya. | Tambahkan `catch` yang mengganti teks dengan pesan jelas ("Gagal memuat data, coba lagi") plus tombol muat ulang. Beri `aria-live="polite"` pada wadahnya agar perubahan status terbaca pembaca layar. | Medium |
| 2 | Ikon fasilitas dan layanan | Ikon berupa karakter teks (⌂ ▤ ♨ ▣ ✓ ⌕). Pembaca layar ikut membacanya, dan ⌂ dipakai untuk dua makna berbeda ("Ruang tengah" dan "Akun penghuni"). | Beri `aria-hidden="true"` pada elemen ikon dan gunakan ikon berbeda untuk makna berbeda. | Low |
| 3 | Formulir minat sewa, kolom "Website" | Kolom "Website" tidak relevan bagi calon penyewa dan kemungkinan honeypot anti-spam. Jika hanya disembunyikan dengan label, kolom itu bisa tampil atau terbaca pembaca layar sebagai kolom nyata. | Sembunyikan dengan CSS di luar layar, lalu tambahkan `aria-hidden="true"`, `tabindex="-1"`, dan `autocomplete="off"`. Validasi kolom ini juga di server. | Medium |
| 4 | Dokumentasi vs. formulir | README Milestone 6 hanya menjelaskan validasi nama, nomor WhatsApp, unit, dan pesan, sedangkan formulir live punya kolom Email dan Tanggal survei yang tidak tercantum. | Perbarui README dan skenario uji dengan aturan validasi dua kolom tambahan itu agar dokumentasi sesuai aplikasi. | Low |


## B. Refactor duplikasi (Latihan E.2)

**Temuan:** fungsi `respond(int $status, array $body): never` ditulis identik di `api/sesi.php` dan `api/presensi.php`.
**Refactor:** dipindah ke `helpers/response.php`; kedua file memakai `require_once dirname(__DIR__) . '/helpers/response.php';`.
**Perilaku tidak berubah:** status code, header, dan body JSON identik. `php -l` lolos untuk seluruh berkas PHP, dan alur sesi/presensi diuji ulang.
**Commit:** `77dc57b refactor: pusatkan respond() ke helpers/response.php`

## C. Self-review (temuan lanjutan)

| File | Temuan | Saran | Status |
|---|---|---|---|
| `api/sesi.php`, `presensi.php`, `auth.php` | Ekstraksi token CSRF (`HTTP_X_CSRF_TOKEN` / body) berulang | Buat `requireCsrf(array $input)` di `helpers/auth.php` | Backlog |
| `api/saran.php` | Tidak memuat `config/database.php`, sehingga `display_errors` tidak dimatikan; baca-tulis JSON tidak dikunci utuh | `ini_set('display_errors','0')`; kunci seluruh siklus baca-tulis atau pindah ke tabel MySQL | Backlog |
| `api/auth.php` | Siapa pun dapat mendaftar sebagai Guru/Dosen; tanpa rate limit login | Kode undangan atau persetujuan admin; pembatas percobaan login | Residual risk |
| `api/presensi.php` | Zona waktu PHP `Asia/Makassar`, `waktu_absen` memakai waktu server MySQL | Samakan zona waktu koneksi DB atau simpan UTC | Backlog |
| `database/database.sql` | Berisi data uji (payload XSS) dan hash/email akun nyata | Sudah dikeluarkan dari pelacakan Git dan ditambahkan ke `.gitignore`; rilis memakai `schema.sql` | Selesai |