# API Docs — AbsensiQR v1.0.0-rc1

**Base URL lokal:** `http://localhost/pemweb-proyek-semester/api/`
**Base URL staging:** `https://absensiqr-pemweb-nazwa.fwh.is/api/`
**Format:** JSON UTF-8. Autentikasi memakai cookie sesi PHP (`credentials: same-origin`).

## Konvensi

- Request `POST`/`PUT`/`DELETE` ke endpoint terproteksi wajib menyertakan header `X-CSRF-Token`
  (nilai didapat dari `login` atau `me.php`). Alternatif: field `csrf_token` pada body JSON.
- Respons sukses: `{ "success": true, ... }`. Respons gagal: `{ "success": false, "message": "..." }`
  (khusus `saran.php` memakai kunci `error`).
- Peran: `guru` (Guru/Dosen) dan `siswa` (Siswa/Mahasiswa).

## Kode Status

| Kode | Arti |
|---|---|
| 200 / 201 | Berhasil / berhasil dibuat |
| 400 | Permintaan salah (aksi tidak valid, ID hilang, username duplikat, JSON rusak) |
| 401 | Belum login |
| 403 | Peran tidak berhak atau CSRF token salah/hilang |
| 404 | Data tidak ditemukan / bukan milik Anda |
| 405 | Method tidak diizinkan (header `Allow` disertakan) |
| 409 | Konflik (kode QR sudah dipakai, presensi ganda) |
| 410 | Sesi presensi sudah berakhir |
| 422 | Validasi input gagal |
| 500 | Kesalahan server (pesan generik, detail hanya di log) |

## Endpoint

### GET `health.php`
Cek layanan. **200** `{ "status":"ok", "app":"AbsensiQR REST API Service", "version":"1.0.0", "timestamp":"..." }`

### POST `auth.php?action=register`
Body: `{ "username":"2440304021", "nama":"Nama", "email":"a@b.com", "password":"min6", "peran":"Siswa/Mahasiswa" }`
- username: 8–18 digit angka · nama: 3–100 (huruf, spasi, `.`, `'`) · email valid ≤100 · password 6–72
- **201** berhasil · **422** validasi · **400** username sudah terdaftar

### POST `auth.php?action=login`
Body: `{ "username":"...", "password":"..." }`
**200** `{ "success":true, "csrf_token":"...", "data":{ "id","username","nama","peran","role" } }` · **422** · **401** `Username atau kata sandi salah!`

### POST `auth.php?action=logout`
Header `X-CSRF-Token`. **200** · **403** token salah · **405** bukan POST.

### GET `me.php` (login)
**200** `{ "success":true, "csrf_token":"...", "data":{ "id","username","nama","email","peran","role" } }` · **401**

### Sesi — `sesi.php` (khusus `guru`, semua method)
| Method | Parameter | Hasil |
|---|---|---|
| GET | `?q=kata` (opsional) | **200** `{ count, data:[sesi] }` — hanya sesi milik sendiri |
| POST | body sesi | **201** `{ message, id }` · **422** · **409** kode QR duplikat |
| PUT | `?id=` + body sesi | **200** · **400** ID hilang · **404** bukan milik · **409** · **422** |
| DELETE | `?id=` | **200** · **400** · **404** |

Body sesi: `{ "nama_sesi":"≤100", "kode_qr":"≤50, [A-Za-z0-9_-]", "kategori":"≤50", "berlaku_sampai":"2026-12-31T23:59" }`

### Presensi — `presensi.php`
- **GET (siswa):** **200** `{ ringkasan:{Hadir,Izin,Sakit}, data:[{id,status,waktu_absen,nama_sesi,kategori}] }` (maks. 100 terbaru)
- **GET (guru) `?sesi_id=`:** **200** `{ sesi, count, data:[{username,nama,status,waktu_absen}] }` · **400** · **404**
- **POST (siswa):** body `{ "kode_qr":"...", "status":"Hadir|Izin|Sakit" }`
  **201** tercatat · **404** kode tidak ada · **410** sesi berakhir · **409** sudah presensi · **422** input tidak valid

### Saran — `saran.php` (publik)
- **GET:** **200** `{ total, data:[{id,nama,saran,created_at}] }` (email tidak ditampilkan)
- **POST:** body `{ "nama":"3–100", "email":"valid", "saran":"10–1000" }` → **201** · **400** JSON rusak · **422**

## Contoh (fetch)

```js
const res = await fetch('api/sesi.php', {
  method: 'POST',
  credentials: 'same-origin',
  headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': token },
  body: JSON.stringify({ nama_sesi: 'Pemrograman Web A', kode_qr: 'QR-PEMWEB-01',
                         kategori: 'Perkuliahan', berlaku_sampai: '2026-12-31T23:59' })
});
```
