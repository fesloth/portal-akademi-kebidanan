# Panduan Deployment — Vercel + Supabase

> **Pembaruan:** Metode deployment resmi kini memakai **Container Runtime
> (Docker + FrankenPHP)**, bukan runtime `vercel-php` yang sudah diarsipkan.
> Panduan lengkap ada di `docs/deployment-vercel.md`, daftar environment di
> `docs/environment-production.md`, dan checklist di `docs/deployment-checklist.md`.

## 1. Arsitektur Produksi

| Komponen | Layanan |
|---|---|
| Hosting aplikasi | Vercel Container Runtime (Docker + FrankenPHP, PHP 8.4) |
| Database | PostgreSQL melalui Supabase |
| Penyimpanan gambar unggahan | Supabase Storage REST API (bucket `akbis-images`) |
| Session & cache | Tabel database (`sessions`, `cache`, `cache_locks`) |
| Build aset | Multi-stage Docker: Node 24 `npm run build` Vite |

Berkas pendukung di repo:

- `Dockerfile` — image multi-stage PHP 8.4/FrankenPHP + Composer + Vite.
- `Caddyfile` — hanya menyajikan `/app/public`.
- `.dockerignore` — mengecualikan `.env`, vendor, node_modules, dan berkas lokal.
- `vercel.json` — service Container Runtime dan rewrite semua path ke aplikasi.
- `config/supabase.php` dan `app/Services/Storage/*` — penyimpanan gambar
  lokal/Supabase (lihat `docs/supabase-storage.md`).
- `.env.example` — contoh variabel lokal dan produksi tanpa kredensial asli.
- `api/index.php` — berkas lama dari runtime `vercel-php`; tidak dipakai lagi.

## 2. Persiapan Database Supabase

1. Buat proyek di Supabase, buka **Project Settings → Database**.
2. Salin host, port (`5432`, atau `6543` untuk pooler), database (`postgres`),
   username, dan password.
3. Gunakan `DB_SSLMODE=require`.
4. Jalankan migrasi manual dari komputer lokal dengan berkas env yang mengarah
   ke Supabase (contoh: `php artisan migrate --force --env=supabase`), bukan
   otomatis dari container atau setiap request.
5. `db:seed` membuat akun administrator `admin@akbisbinasehat.ac.id` dengan
   password acak yang tidak dicetak; atur password administrator melalui cara
   aman sebelum dipakai di produksi.

Jangan menjalankan `migrate:fresh` atau menghapus database/data Supabase.

## 3. Persiapan Supabase Storage

1. Bucket publik `akbis-images` (public read, tanpa policy tulis untuk umum).
2. Isi variabel di Vercel:
   - `FILESYSTEM_DISK=supabase`
   - `SUPABASE_URL=https://<project-ref>.supabase.co`
   - `SUPABASE_SECRET_KEY` (rahasia, hanya di dashboard Vercel)
   - `SUPABASE_BUCKET=akbis-images`

Detail folder dan pengujian ada di `docs/supabase-storage.md`.

## 4. Konfigurasi Vercel

Ikuti langkah rinci di `docs/deployment-vercel.md` dan daftar variabel di
`docs/environment-production.md`. Ringkasnya:

1. Hubungkan repositori GitHub ke Vercel dan pastikan preset **Container**
   terdeteksi dari `Dockerfile`.
2. Isi Environment Variables Production & Preview (tanpa menuliskan nilai
   rahasia ke repo).
3. Deploy, lalu periksa `/up`, halaman publik, login admin, cookie `Secure`,
   dan unggah gambar ke Supabase Storage.

## 5. Keterbatasan `vercel-php` (Tidak Dipakai)

Runtime `vercel-php@0.7.2` yang sebelumnya direferensikan di `vercel.json`
sudah diarsipkan/deprecated: tidak ada pembaruan PHP/ekstensi, ekstensi
PostgreSQL tidak terjamin, dan filesystem serverless sementara. Karena itu
konfigurasi diganti ke Container Runtime resmi Vercel yang tersedia di semua
paket termasuk Hobby (beta).

## 6. Daftar Periksa Keamanan

- [ ] `.env`, `.env.supabase`, `.env.production`, `.env.backup` tidak di-commit.
- [ ] `APP_DEBUG=false` dan `APP_ENV=production`.
- [ ] `APP_KEY` produksi unik dan tidak dibagikan.
- [ ] Password administrator awal sudah diganti (hash).
- [ ] Rate limit login aktif (5 percobaan per email + IP per 60 detik).
- [ ] Route admin dilindungi middleware `auth` + `admin`.
- [ ] Form POST/PUT/DELETE memakai `@csrf`; hapus memakai DELETE.
- [ ] Validasi unggahan JPG/JPEG/PNG/WebP maksimal 2 MB.
- [ ] Hanya konten `published` tampil di publik; draft 404 pada detail.
- [ ] `SESSION_SECURE_COOKIE=true` dan `trustProxies` aktif di produksi.
- [ ] Kredensial Supabase/Vercel tidak ditulis di dokumentasi/kode.
