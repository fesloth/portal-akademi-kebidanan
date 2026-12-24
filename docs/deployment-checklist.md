# Checklist Deployment Vercel AKBIS

Berkas ini sebelumnya belum tersedia di `docs/`; checklist ini dibuat sebagai
ringkasan pemeriksaan sebelum dan sesudah deployment.

## Sebelum Deploy

- [x] `Dockerfile`, `Caddyfile`, `.dockerignore`, `vercel.json` memakai metode
      Container Runtime + FrankenPHP (bukan runtime `vercel-php` yang diarsipkan).
- [x] PHP 8.4 + ekstensi `pdo_pgsql`, `pgsql`, `curl`, `mbstring`, `fileinfo`,
      `openssl`, `intl`, `zip`, `bcmath` di image.
- [x] Dependensi Composer produksi (`--no-dev`) dan build Vite tersedia.
- [x] Hanya `/app/public` yang disajikan Caddy.
- [x] `.env`, `.env.supabase`, `.env.production` masuk `.gitignore` dan `.dockerignore`.
- [x] `bootstrap/app.php` memakai `trustProxies` untuk HTTPS di balik proxy Vercel.
- [x] Tabel `sessions`, `cache`, `cache_locks` ada di PostgreSQL Supabase.
- [x] `php artisan test` lulus 63 tes / 496 assertion.
- [x] `npm run build` berhasil.
- [ ] `docker build` diuji di mesin dengan Docker (belum tersedia di lingkungan agen).
- [ ] Environment Variables Vercel diisi lengkap (lihat `docs/environment-production.md`).
- [ ] Repo di-push ke GitHub dan di-import ke Vercel oleh pemilik proyek.

## Setelah Deploy

- [ ] `/up` mengembalikan 200.
- [ ] Halaman publik dan admin berfungsi, tidak ada horizontal scroll 360/1366 px.
- [ ] Login/logout admin, rate limit login, dan middleware admin berfungsi.
- [ ] Cookie session memiliki flag `Secure` dan `HttpOnly`.
- [ ] `APP_DEBUG=false`; error tidak menampilkan stack trace.
- [ ] Unggah/ganti/hapus gambar tersimpan di bucket `akbis-images`.
- [ ] Migrasi dijalankan manual (bukan otomatis tiap request/startup).
