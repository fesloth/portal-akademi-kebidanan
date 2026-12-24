# Prompt Persiapan Deployment Vercel

Prompt ini disimpan sebagai dokumentasi penggunaan AI saat menyiapkan
deployment Portal Akademi Kebidanan Bina Sehat (AKBIS) ke Vercel.

## Prompt

```text
Persiapkan deployment website Akademi Kebidanan Bina Sehat (AKBIS) ke Vercel
menggunakan Laravel 13, PHP 8.3+, Blade, Tailwind CSS 4, Alpine.js,
PostgreSQL Supabase, Supabase Storage, dan Vite.

A. Konfigurasi deployment
1. Periksa dokumentasi terbaru Vercel tentang deploy PHP/Laravel dengan Docker.
2. Prioritaskan metode Docker yang masih didukung (Container Runtime /
   FrankenPHP). Jangan memakai runtime vercel-php yang sudah diarsipkan.
3. Pastikan metode tersebut kompatibel dengan akun Vercel Hobby.
4. Pastikan ekstensi pdo_pgsql, pgsql, curl, mbstring, fileinfo, dan ekstensi
   Laravel lain tersedia di image.
5. Pastikan Composer dependencies produksi dan hasil build Vite tersedia.
6. Pastikan hanya direktori public yang dapat diakses pengunjung.

B. Konfigurasi production
Gunakan APP_ENV=production, APP_DEBUG=false, APP_URL, APP_KEY,
LOG_CHANNEL=stderr, DB_CONNECTION=pgsql, DB_HOST/PORT/DATABASE/USERNAME/PASSWORD,
DB_SSLMODE=require, SESSION_DRIVER=database, SESSION_SECURE_COOKIE=true,
CACHE_STORE=database, QUEUE_CONNECTION=sync, FILESYSTEM_DISK=supabase,
SUPABASE_URL, SUPABASE_SECRET_KEY, SUPABASE_BUCKET=akbis-images.
Pastikan tabel sessions dan cache tersedia pada PostgreSQL.

C. Keamanan
Jangan memasukkan .env/.env.supabase ke GitHub; jangan menampilkan password,
APP_KEY, atau secret key; pastikan autentikasi, CSRF, session, middleware admin,
dan HTTPS berfungsi; jangan menjalankan migration/seeder otomatis setiap request;
jangan menghapus database atau data Supabase.

D. Pengujian
Periksa kompatibilitas Laravel dengan metode deployment, routing publik/admin,
koneksi PostgreSQL, upload Supabase Storage, jalankan npm run build dan
automated test dengan database testing terpisah. Pertahankan kompatibilitas
Laragon untuk pengembangan lokal.

E. Dokumentasi
Buat docs/prompt-deployment.md, docs/deployment-vercel.md, dan
docs/environment-production.md. Dokumentasikan file yang dibuat, langkah
deployment, environment variables tanpa nilai rahasia, keterbatasan platform,
dan hasil pengujian sebenarnya.

Jangan melakukan deployment atau git push otomatis. Jika metode tidak tersedia
di akun Hobby, laporkan sebelum mengubah arsitektur proyek.
```
