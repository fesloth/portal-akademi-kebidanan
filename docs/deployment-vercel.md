# Deployment AKBIS ke Vercel (Container Runtime + Docker)

Panduan ini menjelaskan konfigurasi deployment Portal Akademi Kebidanan Bina
Sehat (AKBIS) memakai metode PHP resmi Vercel yang masih didukung, yaitu
**Container Runtime (FrankenPHP + Docker)**.

Referensi resmi (diakses Desember 2026):

- https://vercel.com/kb/guide/deploy-php-on-vercel-with-docker
- https://vercel.com/kb/guide/laravel-php-with-docker
- https://vercel.com/docs/functions/runtimes/container

## 1. Metode yang Dipilih dan Keterbatasan Runtime Lama

- **Dipilih:** Docker image berbasis `dunglas/frankenphp:1-php8.4-bookworm`
  (PHP 8.4, memenuhi syarat `php: ^8.3` di `composer.json`) yang dijalankan
  sebagai Vercel Function melalui Container Runtime. FrankenPHP berisi PHP +
  Caddy dan hanya menyajikan direktori `/app/public`.
- **Container Runtime berstatus Beta tetapi tersedia di semua paket Vercel,
  termasuk Hobby**, sehingga tidak memerlukan upgrade paket. Penggunaan CPU
  mengikuti model Active CPU/Fluid Compute dan tunduk pada limit Vercel Functions.
- **Runtime lama `vercel-php` tidak dipakai lagi.** Runtime komunitas tersebut
  sudah diarsipkan/deprecated, tidak menerima pembaruan PHP/ekstensi, dan
  keterbatasannya (ekstensi PHP terbatas, filesystem serverless sementara,
  ketergantungan pada wrapper komunitas) tidak cocok untuk Laravel 13 dengan
  PostgreSQL. `vercel.json` kini tidak lagi mereferensikan runtime tersebut.
- Berkas `api/index.php` dari konfigurasi lama masih ada di repo tetapi **tidak
  dipakai** oleh konfigurasi baru (boleh dihapus nanti bila disetujui).

## 2. File Deployment yang Dibuat/Disesuaikan

| File | Fungsi |
|---|---|
| `Dockerfile` | Multi-stage build: (1) `node:24-alpine` menjalankan `npm ci` + `npm run build` Vite, (2) base FrankenPHP PHP 8.4 + ekstensi `pdo_pgsql`, `pgsql`, `intl`, `zip`, `bcmath` serta verifikasi `curl`, `mbstring`, `fileinfo`, `openssl`, (3) `composer install --no-dev` + kode aplikasi, (4) runtime `www-data` dengan hasil `public/build`, Caddyfile, dan `CMD frankenphp`. |
| `Caddyfile` | Listen `:{$PORT:80}`, root `/app/public`, `php_server` dengan `try_files {path} index.php`. Direktori source, `.env`, dan `vendor` tidak dapat diakses dari web. |
| `.dockerignore` | Mengecualikan `.git`, `.env`, `.env.*` (kecuali `.env.example`), `node_modules`, `vendor`, `public/build` (dibangun ulang di image), `tests`, dan berkas pengembangan lain agar tidak masuk image. |
| `vercel.json` | Mendefinisikan service `app` dengan `entrypoint: Dockerfile`, `runtime: container`, dan rewrite semua path ke service tersebut. |
| `bootstrap/app.php` | Menambahkan `trustProxies(at: '*')` agar Laravel mendeteksi HTTPS dan IP klien di balik reverse proxy Vercel. |
| `.env.example` | Contoh variabel lokal dan produksi tanpa nilai rahasia. |

Catatan build image:

- Config cache Laravel **tidak** dibuat saat build karena `APP_KEY`, kredensial
  database, dan secret Supabase baru tersedia saat container dijalankan.
- `LOG_CHANNEL=stderr` mengirim log ke Vercel Runtime Logs.
- Direktori `storage/*` dan `bootstrap/cache` dimiliki `www-data`; tetap
  dianggap sementara karena filesystem container tidak persisten.
- Upload gambar memakai Supabase Storage (`FILESYSTEM_DISK=supabase`) sehingga
  tidak bergantung pada filesystem container.
- Session dan cache memakai tabel database (`sessions`, `cache`, `cache_locks`)
  yang sudah tersedia di PostgreSQL Supabase.

## 3. Environment Variables Vercel

Isi melalui **Project Settings → Environment Variables** (Production & Preview).
Daftar lengkap ada di `docs/environment-production.md`. Ringkasan:

```text
APP_ENV=production
APP_DEBUG=false
APP_URL=https://<domain-vercel-anda>
APP_KEY=<base64:... hasil php artisan key:generate --show>
LOG_CHANNEL=stderr
DB_CONNECTION=pgsql
DB_HOST=<host-postgres>
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=<username>
DB_PASSWORD=<password>
DB_SSLMODE=require
SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=supabase
SUPABASE_URL=https://<project-ref>.supabase.co
SUPABASE_SECRET_KEY=<secret-key>
SUPABASE_BUCKET=akbis-images
```

Jangan menuliskan nilai rahasia di repo, dokumentasi, atau log.

## 4. Langkah Deployment

1. **Pastikan database sudah dimigrasi** (manual, sekali, dari komputer lokal
   dengan koneksi ke PostgreSQL Supabase; jangan dijalankan di startup container):
   ```bash
   php artisan migrate --force --env=supabase
   ```
   Jangan menjalankan `migrate:fresh` atau menghapus data.
2. **Build aset lokal opsional** untuk verifikasi: `npm run build`.
3. **Push repo ke GitHub** (dilakukan manual oleh pemilik proyek; bukan oleh
   agen). Pastikan `.env` dan `.env.supabase` tidak ikut ter-commit.
4. **Import repo di Vercel** → pilih preset **Container** (Vercel mendeteksi
   `Dockerfile` di root; jika tidak, jalankan
   `vercel project update --framework container --yes`).
5. **Isi Environment Variables** di atas untuk Production dan Preview, lalu
   redeploy.
6. Alternatif CLI (dengan Docker daemon lokal + Vercel CLI):
   ```bash
   vercel link
   vercel env add APP_KEY
   vercel deploy --prod
   ```
7. **Smoke test** setelah deploy:
   - `GET /up` → status 200.
   - Halaman publik: `/`, `/profil`, `/program-studi`, `/fasilitas`, `/berita`,
     `/pengumuman`, `/pengabdian`, `/kontak`.
   - Login admin `/admin/login`, dashboard, dan CRUD.
   - Cek cookie session memiliki flag `Secure` dan URL aset memakai HTTPS.

## 5. Keterbatasan Platform

- Container Runtime masih **Beta** (tersedia untuk semua paket, termasuk Hobby).
- Filesystem container **tidak persisten** dan tidak dibagi antar instance;
  upload wajib ke Supabase Storage, session/cache ke database.
- Instance scale-to-zero setelah 5 menit tanpa trafik (produksi); saat mati
  menerima `SIGTERM` dengan grace period 30 detik.
- Tidak ada queue worker/scheduler jangka panjang; proyek memakai
  `QUEUE_CONNECTION=sync` dan tidak memiliki job antrean.
- Batas ukuran body request Vercel Functions (sekitar 4,5 MB) masih di atas
  batas validasi gambar aplikasi (2 MB).
- Container tidak dapat diuji build-nya di mesin ini karena Docker Desktop/daemon
  TIDAK tersedia di lingkungan pengembangan; build image akan diverifikasi
  pertama kali di Vercel atau mesin lain yang memiliki Docker.

## 6. Hasil Pengujian Sebenarnya

| Pemeriksaan | Hasil |
|---|---|
| `php artisan test` (database testing terpisah `db_akbis_test`) | **Lulus 63 tes, 496 assertion** |
| `npm run build` (Node v24) | **Berhasil**, aset `public/build` terbentuk |
| Koneksi PostgreSQL Supabase via `php artisan migrate:status --env=supabase` | **Berhasil**, 11 migration berstatus `Ran` |
| Tabel `sessions` dan `cache` pada PostgreSQL Supabase | **Ada** (`php artisan db:table sessions/cache --env=supabase`) |
| Routing halaman publik & admin | Dilindungi middleware `auth` + `admin`; seluruh route terdaftar (lihat `php artisan route:list`) |
| Upload Supabase Storage | Diuji dengan `Http::fake()` (6 tes pada `SupabaseStorageTest`); upload nyata ke bucket belum dilakukan dari agen agar data produksi tidak tersentuh |
| `docker build` lokal | **Belum diuji** — perintah `docker` tidak tersedia di lingkungan ini |
| Deployment ke Vercel | **Belum dilakukan** (sesuai instruksi tidak deploy otomatis) |
| Kompatibilitas Laragon | Tidak diubah; `.env` lokal tetap MySQL + disk `public` |

## 7. Uji Manual Setelah Deploy

1. Buka `/up`, pastikan 200.
2. Buka seluruh halaman publik pada 1366 px dan 360 px.
3. Login admin, uji CRUD berita/pengumuman/prodi/fasilitas/pengabdian.
4. Unggah gambar dan pastikan URL mengarah ke
   `https://<project-ref>.supabase.co/storage/v1/object/public/akbis-images/...`.
5. Logout, pastikan halaman admin tidak dapat diakses tanpa login; user biasa
   mendapat 403.
6. Periksa cookie session: `Secure`, `HttpOnly`, `SameSite=Lax`.
7. Pastikan `APP_DEBUG=false` sehingga error tidak menampilkan stack trace.
