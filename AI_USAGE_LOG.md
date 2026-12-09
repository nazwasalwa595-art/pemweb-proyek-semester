# AI Usage Log (Catatan Penggunaan AI)

**Nama Proyek:** AbsensiQR - Sistem Absensi Digital
**Repository:** `pemweb-proyek-semester`
**Asisten AI:** Gemini, Claude (Anthropic)

---

## Tabel Ringkasan Interaksi AI

| Tanggal | Alat AI | Prompt / Pertanyaan Utama | Hasil / Keputusan | Verifikasi mandiri |
| :---: | :---: | :--- | :--- | :--- |
| 03/10/2026 | Gemini | Memindahkan kotak hijau hasil submit saran ke sisi kiri di bawah gambar | `#preview-container` dipindah ke `<article class="saran-info">` | Dicek di browser |
| 03/10/2026 | Gemini | Menyamakan lebar `#kontak` dengan bagian lain | `max-width: 72rem; margin-inline: auto;` + media query desktop | Dicek di browser |
| 03/10/2026 | Gemini | Kata "QR Code" pindah ke baris bawah pada beranda | `<span>` pada `<h2>` + `display: block;` | Dicek di browser |
| 03/10/2026 | Gemini | Validasi nama: huruf, spasi, titik, petik | Regex `/^[a-zA-Z\s.']+$/` di `js/utils.js` | Diuji input valid/tidak valid |
| (isi) | Claude | Pemindaian proyek & penyempurnaan Tugas 14 (TEST_PLAN, CI, README) | (isi keputusan yang Anda ambil) | ( saya menjalankan TC-01..TC-20 dijalankan manual) |
| 08/12/2026 | Claude | Tugas 15: rencana release candidate, README/API docs/user guide, release notes, bukti keamanan, refactor `respond()` | Dokumen disusun; `respond()` dipindah ke `helpers/response.php` | Menjalankan ulang TC-07..TC-13 dan membaca diff sebelum commit |

---

## Refleksi Penggunaan AI
AI dipakai sebagai penasihat struktur HTML5 semantik tanpa `<div>`, perancangan validasi, troubleshooting CSS Grid,
serta penyusunan dokumentasi dan perencanaan rilis. Semua keluaran AI dibaca, diuji sendiri di browser/Thunder Client,
dan diubah bila tidak sesuai. Klaim pada dokumen (mis. status Pass) hanya saya tulis setelah menjalankan pengujiannya sendiri.
Bagian yang tidak diserahkan ke AI: pengujian akhir di situs live, review kode teman, dan verifikasi riwayat commit.