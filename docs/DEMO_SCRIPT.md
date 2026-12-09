# Skenario Rehearsal Demo Individual (±6 menit)

**Persiapan:** dua jendela browser (Guru & Siswa/mode incognito), kamera aktif, DevTools siap, data uji bersih, internet stabil (QR dimuat dari CDN).

| Menit | Langkah | Yang ditunjukkan |
|---|---|---|
| 0:00 | Landing page | Tujuan aplikasi, dark mode, kirim saran |
| 0:45 | Register & login | Validasi username angka, redirect per peran |
| 1:30 | Guru: buat sesi | QR muncul di `<dialog>`, kartu sesi, search real-time, edit |
| 2:45 | Siswa: scan QR | Kamera → presensi tercatat, statistik & riwayat langsung naik |
| 3:30 | Presensi ganda | Respons 409 |
| 3:50 | Guru: rekap | Siswa muncul di tabel |
| 4:20 | Keamanan | Siswa memanggil API guru → 403; DELETE tanpa CSRF → 403; XSS tampil sebagai teks |
| 5:00 | Kualitas | Lighthouse 100, 320px, GitHub Actions hijau, `/api/health.php` |
| 5:30 | Penutup | Residual risk, rilis `v1.0.0-rc1`, riwayat commit |

**Rencana cadangan:** kamera gagal → input manual; internet putus → tunjukkan rekaman/tangkapan layar di `docs/bukti/`.
**Catatan latihan:** ☐ latihan 1 (durasi …) ☐ latihan 2 (durasi …) — tulis perbaikan yang dilakukan.
