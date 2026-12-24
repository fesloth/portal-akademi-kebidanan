# Environment Variables Produksi AKBIS

Dokumen ini mendaftar variabel lingkungan yang dibutuhkan di Vercel
(Production & Preview). Isi nilai rahasia hanya di dashboard Vercel atau
`.env` lokal yang tidak di-commit.

## 1. Aplikasi

| Variabel | Contoh / Nilai | Keterangan |
|---|---|---|
| `APP_NAME` | `Portal Akademi Kebidanan Bina Sehat` | Nama aplikasi |
| `APP_ENV` | `production` | Wajib produksi |
| `APP_KEY` | `base64:<rahasia>` | Buat sekali dengan `php artisan key:generate --show`; jangan tampilkan |
| `APP_DEBUG` | `false` | Wajib `false` di produksi |
| `APP_URL` | `https://<domain-vercel-anda>` | URL publik Vercel |
| `APP_LOCALE` | `id` | Bahasa Indonesia |
| `APP_FALLBACK_LOCALE` | `id` | Bahasa cadangan |
| `LOG_CHANNEL` | `stderr` | Log ke Vercel Runtime Logs |
| `LOG_LEVEL` | `info` (opsional) | Tingkat log |

## 2. Database PostgreSQL Supabase

| Variabel | Contoh / Nilai | Keterangan |
|---|---|---|
| `DB_CONNECTION` | `pgsql` | Driver PostgreSQL |
| `DB_HOST` | `<host-postgres-supabase>` | Mis. host pooler Supabase |
| `DB_PORT` | `5432` (atau `6543` untuk pooler) | Port PostgreSQL |
| `DB_DATABASE` | `postgres` | Nama database |
| `DB_USERNAME` | `<username>` | Rahasia |
| `DB_PASSWORD` | `<password>` | Rahasia |
| `DB_SSLMODE` | `require` | Wajib SSL |

Jangan menjalankan `php artisan migrate`/`db:seed` di startup container atau
setiap request. Jalankan migrasi manual dari lokal bila ada migration baru.

## 3. Session, Cache, dan Queue

| Variabel | Nilai | Keterangan |
|---|---|---|
| `SESSION_DRIVER` | `database` | Memakai tabel `sessions` agar persisten antar instance |
| `SESSION_SECURE_COOKIE` | `true` | Cookie hanya dikirim lewat HTTPS |
| `SESSION_LIFETIME` | `120` (opsional) | Menit |
| `SESSION_SAME_SITE` | `lax` (default) | Perlindungan CSRF tambahan |
| `CACHE_STORE` | `database` | Memakai tabel `cache` & `cache_locks` |
| `QUEUE_CONNECTION` | `sync` | Tidak ada worker terpisah di Vercel |

Tabel `sessions`, `cache`, dan `cache_locks` sudah dibuat oleh migration
bawaan Laravel dan sudah diverifikasi ada di PostgreSQL Supabase.

## 4. Supabase Storage

| Variabel | Contoh / Nilai | Keterangan |
|---|---|---|
| `FILESYSTEM_DISK` | `supabase` | Upload gambar ke Supabase Storage |
| `SUPABASE_URL` | `https://<project-ref>.supabase.co` | URL proyek Supabase |
| `SUPABASE_SECRET_KEY` | `sb_secret_...` atau JWT `service_role` | Rahasia server-side; harus API key valid (bukan URL/publishable key); jangan pernah dikirim ke browser |
| `SUPABASE_BUCKET` | `akbis-images` | Bucket public read |
| `SUPABASE_STORAGE_TIMEOUT` | `30` (opsional) | Timeout HTTP dalam detik |

## 5. Variabel Lama yang Tidak Dipakai

`UPLOADS_DISK`, `UPLOADS_URL`, dan `SUPABASE_STORAGE_*` (disk S3 lama) tidak
dipakai oleh modul gambar saat ini. Tidak perlu diisi di Vercel.

## 6. Keamanan

- `.env`, `.env.supabase`, `.env.production`, dan `.env.backup` ada di
  `.gitignore` dan tidak boleh di-commit.
- Jangan menampilkan `APP_KEY`, `DB_PASSWORD`, atau `SUPABASE_SECRET_KEY` di
  screenshot, log, dokumentasi, atau chat.
- `SESSION_SECURE_COOKIE=true` dikombinasikan dengan `trustProxies` di
  `bootstrap/app.php` agar cookie dan URL tetap HTTPS di balik proxy Vercel.
- Untuk pengembangan lokal Laragon, tetap gunakan `.env` lokal (MySQL lokal,
  `FILESYSTEM_DISK=public`, `SESSION_SECURE_COOKIE` tidak diaktifkan pada HTTP).
