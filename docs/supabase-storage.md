# Supabase Storage untuk Gambar Konten AKBIS

Dokumen ini menjelaskan integrasi penyimpanan gambar konten Portal Akademi
Kebidanan Bina Sehat (AKBIS) dengan Supabase Storage agar gambar tetap
persisten saat website dijalankan di Vercel (filesystem serverless bersifat
sementara).

## 1. Variabel Lingkungan

Isi nilai berikut di `.env` lokal atau di Environment Variables Vercel.
Jangan menuliskan secret key asli ke berkas yang masuk ke Git.

```text
FILESYSTEM_DISK=supabase          # atau `public` untuk penyimpanan lokal
SUPABASE_URL=https://<project-ref>.supabase.co
SUPABASE_SECRET_KEY=              # isi di server/Vercel, jangan di-commit
SUPABASE_BUCKET=akbis-images
SUPABASE_STORAGE_TIMEOUT=30       # opsional, detik (minimal 5)
```

- `FILESYSTEM_DISK=public` (atau nilai lokal lain seperti `local`): gambar
  disimpan di `storage/app/public` dan diakses melalui `/storage/...`.
- `FILESYSTEM_DISK=supabase`: gambar disimpan melalui Supabase Storage REST API
  dan diakses melalui URL publik bucket.
- Jika `FILESYSTEM_DISK=supabase` tetapi konfigurasi Supabase belum lengkap,
  unggahan ditolak dengan pesan kesalahan yang aman (tidak ada secret yang
  ditampilkan).

Konfigurasi dibaca melalui `config/supabase.php`. Nilai `config/filesystems.php`
bagian disk `uploads` lama tetap dipertahankan agar konfigurasi lama tidak
rusak, tetapi modul gambar tidak lagi memakainya.

## 2. Struktur Bucket

Bucket `akbis-images` dibuat dengan akses **public read** (siapa pun boleh
melihat gambar, tetapi tidak boleh mengunggah/menghapus). Anda tidak perlu
membuat policy Storage untuk operasi tulis karena unggah/hapus hanya dilakukan
server memakai secret key.

| Modul | Folder | Contoh path di database |
|---|---|---|
| Pengabdian Masyarakat | `pengabdian/` | `pengabdian/<uuid>.png` |
| Berita | `berita/` | `berita/<uuid>.jpg` |
| Program Studi | `program-studi/` | `program-studi/<uuid>.webp` |
| Fasilitas | `fasilitas/` | `fasilitas/<uuid>.png` |
| Sambutan/Foto Direktur | `direktur/` | `direktur/<uuid>.jpg` |
| Profil institusi | `profil/` | disiapkan; tabel `institution_profiles` saat ini belum memiliki kolom gambar |

Nama berkas memakai UUID agar unik. Hanya folder di atas yang diizinkan.
Folder lama (`community-services/`, `news/`, `study-programs/`, `facilities/`,
`director/`) tetap dikenali sebagai gambar terkelola agar data lama dapat
ditampilkan dan dihapus dengan aman saat diganti.

## 3. Implementasi

- `config/supabase.php` — konfigurasi URL, secret key, bucket, timeout.
- `app/Services/Storage/ImageStorage.php` — kontrak `store`, `delete`, `url`,
  `isManaged`.
- `app/Services/Storage/ImageStorageService.php` — memilih penyimpanan lokal
  (`Storage::disk('public')`) atau Supabase, membuat nama unik, membatasi folder,
  memvalidasi ekstensi, dan melindungi aset bawaan (`assets/...`, URL penuh).
- `app/Services/Storage/SupabaseStorageAdapter.php` — adapter REST API memakai
  Laravel HTTP Client:
  - Unggah: `POST {SUPABASE_URL}/storage/v1/object/{bucket}/{path}` dengan body
    biner dan header `x-upsert: true`.
  - Hapus: `DELETE {SUPABASE_URL}/storage/v1/object/{bucket}` dengan body
    `{"prefixes": ["<path>"]}`.
  - URL publik: `{SUPABASE_URL}/storage/v1/object/public/{bucket}/{path}`.
  - Autentikasi server-side: header `apikey: <SUPABASE_SECRET_KEY>` dan
    `Authorization: Bearer <SUPABASE_SECRET_KEY>` (kompatibel untuk secret key
    baru `sb_secret_...` maupun legacy `service_role`). Key tidak pernah dikirim
    ke frontend; yang tampil di halaman hanya URL publik.
  - Kegagalan jaringan/HTTP dicatat ke log tanpa menyertakan secret key.
- `app/Providers/AppServiceProvider.php` — binding singleton `ImageStorage` dan
  `SupabaseStorageAdapter`.
- `app/Http/Controllers/Concerns/ManagesUploads.php` — helper controller
  `storeUploadedImage` / `deleteUploadedImage`.
- `app/Models/Concerns/HasContentImage.php` — `imageUrlFor`, `imageUrl`,
  `imageAlt`, `hasManagedImage`; memakai URL dari `ImageStorage` dan tetap
  mendukung aset bawaan serta URL eksternal/absolut.
- Seluruh controller admin yang memiliki gambar memakai helper tersebut:
  `CommunityServiceController`, `NewsController`, `StudyProgramController`,
  `FacilityController`, `DirectorMessageController`.

Alur penggantian gambar di controller:

1. Validasi Form Request (JPG/JPEG/PNG/WebP, maksimal 2 MB).
2. Unggah gambar baru ke folder modul.
3. Bila unggah gagal, data tidak diubah dan gambar lama tetap utuh.
4. Simpan perubahan database. Bila gagal, gambar baru dihapus kembali.
5. Setelah database berhasil, gambar lama dihapus hanya jika merupakan gambar
   terkelola di folder modul yang sama; aset bawaan tidak pernah dihapus.

Database hanya menyimpan path objek (contoh `berita/uuid.png`). URL dihasilkan
saat ditampilkan sehingga perubahan konfigurasi storage tidak memerlukan migrasi
data.

## 4. Penyimpanan Lokal dan Data Lama

- Pada `FILESYSTEM_DISK=public`, gambar disimpan di `storage/app/public` dan
  URL-nya `{APP_URL}/storage/{path}`. Jalankan `php artisan storage:link` di
  lingkungan lokal.
- Gambar bawaan (`assets/images/...`) tetap memakai `public/assets/images`.
- Gambar lama yang disimpan sebagai path di disk `public` tetap dapat dibaca;
  bila ingin dipindahkan ke Supabase, unggah ulang melalui form admin.

## 5. Hasil Pengujian

Pengujian otomatis tidak menggunakan kredensial atau bucket asli:

- `tests/Feature/SupabaseStorageTest.php` memakai `Http::fake()` untuk menguji:
  unggah ke Supabase (URL, header `apikey`/`Authorization`, body, path unik),
  URL publik di halaman publik dan admin, secret key tidak muncul di halaman,
  penggantian gambar (POST baru lalu DELETE objek lama), kegagalan unggah
  (data dan gambar lama tetap, tidak ada DELETE), penghapusan data (DELETE
  objek terkelola, aset bawaan tidak dihapus), konfigurasi kosong, serta
  validasi tipe dan ukuran berkas.
- `tests/Feature/CommunityServiceAdminTest.php`,
  `tests/Feature/CommunityServicePublicTest.php`, dan
  `tests/Feature/PortalContentTest.php` memakai `Storage::fake('public')` untuk
  menguji penyimpanan lokal pada modul pengabdian, berita, program studi,
  fasilitas, dan sambutan direktur.
- Hasil terakhir: `php artisan test` lulus **63 tes, 496 assertion**.
- `npm run build` sukses dengan Node v24 (tidak ada perubahan aset frontend
  pada integrasi ini).

Pengujian manual yang disarankan setelah mengisi kredensial asli:

1. Set `FILESYSTEM_DISK=supabase`, `SUPABASE_URL`, `SUPABASE_SECRET_KEY`,
   `SUPABASE_BUCKET=akbis-images` di `.env`/Vercel.
2. Login admin, unggah gambar baru di tiap modul, pastikan objek muncul di
   bucket pada folder yang sesuai dan gambar tampil di halaman admin/publik.
3. Ganti gambar, pastikan gambar lama terhapus dari bucket dan gambar baru tampil.
4. Hapus data, pastikan objek gambar ikut terhapus.
5. Uji unggah berkas bukan gambar dan berkas > 2 MB, pastikan ditolak.

## 6. Persiapan Deployment Vercel

Tambahkan Environment Variables berikut di Vercel (Production & Preview):

```text
FILESYSTEM_DISK=supabase
SUPABASE_URL=https://<project-ref>.supabase.co
SUPABASE_SECRET_KEY=<secret key Supabase, hanya di dashboard Vercel>
SUPABASE_BUCKET=akbis-images
```

Pastikan `.env`, `.env.backup`, `.env.production`, dan `.env.supabase` ada di
`.gitignore` dan tidak pernah di-commit. Lihat juga `docs/deployment.md`.
