# Perbaikan Upload Gambar Supabase Storage

Dokumen ini mencatat prompt, diagnosis, perubahan kode, dan hasil pengujian
perbaikan modul unggah gambar Portal Akademi Kebidanan Bina Sehat (AKBIS).
Tidak ada nilai secret key, token, atau password yang disimpan di dokumen ini.

## 1. Prompt Perbaikan

> Debug dan perbaiki upload gambar Supabase Storage. Gejala: upload JPG/PNG
> gagal, Supabase Logs menampilkan HTTP 400 pada
> `POST /storage/v1/object/akbis-images/...`, bucket tetap dapat diakses dengan
> GET 200, dan data kegiatan baru tidak tersimpan. Jangan menonaktifkan RLS,
> jangan membuat policy upload publik, jangan menghapus data, dan jangan mengubah
> desain UI. Periksa service upload, controller, konfigurasi filesystem, response
> body Supabase, header `Authorization`/`apikey`/`Content-Type`, format request
> REST API Supabase, MIME `image/jpeg`/`image/png`/`image/webp`, batas 2 MB, dan
> konfigurasi `SUPABASE_URL`/`SUPABASE_SECRET_KEY`/`SUPABASE_BUCKET`/
> `FILESYSTEM_DISK`. Terapkan perbaikan pada seluruh modul upload gambar,
> tambahkan pesan error jelas dan log tersanitasi, lalu uji secara aktual. Jangan
> commit atau push otomatis.

## 2. Diagnosis

1. **Penyebab langsung HTTP 400:** nilai `SUPABASE_SECRET_KEY` pada
   `.env.supabase` lokal bukan API key Supabase, melainkan URL endpoint proyek
   (berbentuk `https://<project-ref>.supabase.co/rest/v1/`). Nilai tersebut
   dikirim sebagai Bearer token sehingga gateway Supabase membalas HTTP 400.
2. **Bukti respons tersanitasi** dari uji aman `GET /storage/v1/bucket/<bucket>`
   memakai konfigurasi lokal saat itu (tanpa menampilkan nilai key):
   - Dengan `apikey` + `Authorization: Bearer` → HTTP 400,
     `statusCode: 403`, `error: Unauthorized`,
     `message: JWS Protected Header is invalid`.
   - Dengan hanya `apikey` (tanpa `Authorization`) → HTTP 400,
     `error: Error`, `message: headers must have required property 'authorization'`.
   - Sebagai pembanding, key palsu berformat `sb_secret_...` dengan Bearer
     menghasilkan `Invalid Compact JWS`, sedangkan JWT palsu menghasilkan
     `Failed to base64url decode the signature`. Ini menegaskan masalah berasal
     dari format nilai key, bukan dari bucket atau policy RLS.
3. **Header autentikasi:** dokumentasi resmi Supabase menegaskan API key format
   baru (`sb_secret_...`/`sb_publishable_...`) bukan JWT. `sb_secret_...`
   dikirim lewat `apikey`; untuk kompatibilitas, klien resmi juga memakai Bearer
   dan dapat mencoba ulang tanpa Bearer bila ditolak. Legacy `service_role`
   berupa JWT (`eyJ...`) dikirim pada `apikey` dan `Authorization: Bearer`.
4. **Validasi di service:** `ImageStorageService` sebelumnya memakai
   `getMimeType() ?: application/octet-stream` tanpa whitelist MIME dan tanpa
   validasi ukuran 2 MB di lapisan service, sehingga hanya bergantung pada
   Form Request. Ekstensi WebP juga belum diuji.
5. **Logging error:** respons error Supabase sebelumnya tidak dicatat ke Laravel
   Logs, sehingga penyebab HTTP 400 sulit diketahui dari sisi aplikasi. Pesan
   error ke admin juga generik ("Gagal mengunggah foto ... Silakan coba lagi").
6. **Konfigurasi:** `FILESYSTEM_DISK` muncul dua kali di `.env.supabase`
   (nilai terakhir `supabase` dipakai Laravel). `.env.supabase` sudah masuk
   `.gitignore`. `.env` lokal berisi `FILESYSTEM_DISK=local` (MySQL lokal) dan
   tidak memuat key Supabase aktif.

## 3. Perubahan Kode

- `app/Services/Storage/SupabaseStorageAdapter.php`
  - Deteksi jenis key tanpa mengembalikan nilai: `new_secret` (`sb_secret_...`),
    `legacy_jwt` (`eyJ...`), `publishable`, `url_like`, `missing`, atau format
    tidak valid.
  - Menolak key kosong, publishable, URL-like, atau format tidak valid sebelum
    request dikirim, dengan pesan jelas ke admin dan log `key_type` saja.
  - Header `apikey` selalu dikirim; `Authorization: Bearer` untuk key valid;
    secret key baru otomatis mencoba ulang hanya dengan `apikey` bila Bearer
    ditolak gateway.
  - `Content-Type` eksplisit (`image/jpeg`, `image/png`, `image/webp`), body
    biner, dan `x-upsert: true`.
  - Mencatat kegagalan upload/hapus ke Laravel Logs berisi status, jenis
    konten, ukuran byte, jenis key, dan respons tersanitasi (`statusCode`,
    `code`, `error`, `message`, dipotong maksimal 500 karakter, key/JWT/Bearer/
    query token/URL berkredensial diredaksi).
  - Menerjemahkan HTTP error menjadi pesan admin spesifik: autentikasi (400/
    401/403), MIME, konflik 409, ukuran 413, gangguan 5xx, dan detail umum.
  - `delete()` juga memakai validasi konfigurasi dan log tersanitasi.
- `app/Services/Storage/ImageStorageException.php` (baru)
  - Exception dengan pesan aman yang dapat ditampilkan ke admin.
- `app/Services/Storage/ImageStorageService.php`
  - Validasi folder, ukuran maksimal 2 MB, dan MIME hanya untuk JPG/JPEG, PNG,
    WebP sebelum upload; melempar `ImageStorageException` bila gagal.
  - Mapping MIME eksplisit dan pesan kesalahan spesifik.
- `app/Http/Controllers/Concerns/ManagesUploads.php`
  - Menangkap `ImageStorageException`, menyimpan pesan aman terakhir, dan
    menyediakan `uploadErrorMessage()` untuk digabungkan dengan pesan modul.
- `app/Http/Controllers/Admin/CommunityServiceController.php`,
  `NewsController.php`, `StudyProgramController.php`, `FacilityController.php`,
  `DirectorMessageController.php`
  - Seluruh flash error upload memakai `uploadErrorMessage(...)` sehingga
    penyebab kegagalan tampil jelas. Alur simpan data tidak berubah: data hanya
    disimpan setelah upload sukses; bila penyimpanan database gagal, gambar baru
    dibersihkan; gambar lama hanya dihapus setelah pembaruan berhasil. UI tidak
    diubah.
- `tests/Feature/SupabaseStorageTest.php`
  - Tes baru: Content-Type JPEG dan WebP, HTTP 400 Supabase tercatat tersanitasi
    tanpa secret dan kegiatan tidak tersimpan, key berbentuk URL ditolak sebelum
    request, fallback `apikey` saja untuk `sb_secret_...`, kegiatan pengabdian
    tersimpan setelah upload sukses, serta validasi MIME/ukuran di service.
- `docs/supabase-storage.md`, `docs/environment-production.md`
  - Diperbarui sesuai perilaku autentikasi, validasi, logging, dan panduan
    pemecahan masalah upload HTTP 400.

## 4. Hasil Pengujian Aktual

- `php artisan test tests/Feature/SupabaseStorageTest.php`:
  **13 tes lulus, 85 assertion**.
- `php artisan test` (seluruh suite): **70 tes lulus, 536 assertion**.
- `npm run build`: **sukses** (Vite 8, aset frontend terbangun tanpa error;
  tidak ada perubahan desain UI).
- Pengujian memakai `Http::fake()` dan data uji; tidak ada request ke bucket asli
  dan tidak ada data database proyek yang dihapus/diubah.

## 5. Belum Diuji / Perlu Tindakan Manual

- Uji unggah nyata ke Supabase dan penyimpanan data kegiatan ke PostgreSQL
  produksi belum dapat dilakukan karena `SUPABASE_SECRET_KEY` lokal berisi URL
  (bukan key valid) dan Environment Variables Vercel tidak dapat dibaca/diubah
  dari agen.
- Langkah manual:
  1. Buka Supabase Dashboard → Project Settings → API Keys.
  2. Salin secret key server-side (`sb_secret_...`) atau legacy `service_role`
     JWT yang masih aktif.
  3. Ganti `SUPABASE_SECRET_KEY` di `.env.supabase` lokal (jangan ditampilkan
     atau di-commit) dan di Environment Variables Vercel (Production & Preview),
     lalu redeploy.
  4. Pastikan `SUPABASE_URL` hanya URL proyek
     (`https://<project-ref>.supabase.co`) dan `SUPABASE_BUCKET=akbis-images`.
  5. Uji manual: login admin, tambah kegiatan pengabdian dengan foto JPG/PNG/
     WebP ≤ 2 MB, pastikan objek muncul di bucket folder `pengabdian/`, data
     tersimpan di PostgreSQL, dan gambar tampil di halaman publik/admin.
  6. Uji juga edit gambar, hapus data, berkas bukan gambar, dan berkas > 2 MB.
  7. Bila masih gagal, periksa Laravel Logs entri
     `Supabase Storage gagal mengunggah gambar` (sudah tersanitasi).
- RLS tidak dinonaktifkan dan tidak ada policy upload publik yang dibuat. Upload/
  hapus tetap hanya melalui server memakai secret key.
- Tidak ada commit atau push yang dilakukan otomatis.
