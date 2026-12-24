<p align="center">
  <strong>Portal Akademi Kebidanan Bina Sehat (AKBIS)</strong><br>
  <em>Mewujudkan Bidan Profesional, Peduli, dan Berintegritas.</em>
</p>

<p align="center">
  <a href="https://portal-akademi-kebidanan.vercel.app">Website Production</a> ·
  <a href="docs/PRD.md">PRD</a> ·
  <a href="docs/final-checklist.md">Checklist Final</a> ·
  <a href="docs/prompt-finalisasi.md">Prompt Finalisasi</a>
</p>

---

## Deskripsi Proyek

Portal Akademi Kebidanan Bina Sehat (AKBIS) adalah website institusi berbasis Laravel yang menyediakan informasi kampus secara terpusat: profil institusi, sambutan direktur, visi dan misi, program studi, fasilitas, berita, pengumuman, kontak, serta modul khusus **Kegiatan Pengabdian Masyarakat**.

Proyek ini merupakan tugas UAS mata kuliah **Interaksi Manusia dan Komputer (IMK)** dengan tema desain **Warm Terracotta** yang modern, hangat, humanis, dan responsif pada lebar 360 px (mobile) serta 1366 px (desktop).

## Identitas Mahasiswa

| Keterangan | Data |
|---|---|
| Nama | Syahla Nur Azizah |
| NIM | C030325053 |
| Kelas | TI-3B |
| Nomor Absen | 12 |
| Program Studi | D3 Teknik Informatika |
| Perguruan Tinggi | Politeknik Negeri Banjarmasin |
| Mata Kuliah | Interaksi Manusia dan Komputer |
| Nomor Proyek | 12 |

## Link Deployment

- **Production:** <https://portal-akademi-kebidanan.vercel.app>
- **Repository:** <https://github.com/fesloth/portal-akademi-kebidanan>

## Fitur Utama

### Halaman Publik
- Hero, sambutan direktur, profil institusi, visi dan misi.
- Program studi, fasilitas, berita (daftar dan detail), pengumuman.
- Kontak dan footer informatif.
- Navigasi responsif dengan hamburger menu pada perangkat mobile.
- Seluruh halaman publik dapat diakses tanpa login.

### Modul Khusus: Kegiatan Pengabdian Masyarakat
- Daftar kegiatan yang telah dipublikasikan (foto, judul, kategori, lokasi, tanggal, penyelenggara).
- Pencarian berdasarkan judul dan filter berdasarkan kategori.
- Halaman detail kegiatan berdasarkan slug unik.
- Hanya kegiatan berstatus `published` yang tampil di publik; data `draft` mengembalikan 404.
- Admin dapat menambah, melihat, mengubah, menghapus kegiatan, mengunggah foto, dan mengatur status publikasi.

### Panel Administrator
- Login, logout, dan proteksi middleware `auth` + `admin`.
- Dashboard statistik.
- Pengelolaan profil institusi, sambutan direktur, dan visi-misi.
- CRUD berita, pengumuman, program studi, fasilitas, dan pengabdian masyarakat.
- Validasi formulir dan unggahan gambar (JPG/JPEG/PNG/WebP, maksimal 2 MB).
- Konfirmasi sebelum menghapus data.

## Tech Stack

| Komponen | Teknologi |
|---|---|
| Backend | Laravel 13 (PHP ^8.3) |
| Template | Blade |
| Styling | Tailwind CSS 4 |
| Interaksi | Alpine.js, Lucide Icons |
| Build Tool | Vite 8 |
| Database Lokal | MySQL (`db_akbis`) |
| Database Online | PostgreSQL melalui Supabase |
| Penyimpanan Gambar | Disk lokal (`public`) / Supabase Storage |
| Deployment | Vercel Container Runtime (Docker + FrankenPHP) |
| Version Control | Git dan GitHub |

## Arsitektur Sistem

### Lingkungan Lokal
```text
Browser → Laravel (public/index.php) → Controller → Eloquent → MySQL
                                          ↓
                                   Blade + Vite Assets
                                          ↓
                              storage/app/public (gambar lokal)
```

### Lingkungan Production (Vercel)
```text
Browser → Vercel Container Runtime (Docker + FrankenPHP + Caddy)
              ↓
        Laravel 13 (PHP 8.4)
              ├── PostgreSQL Supabase (data, session, cache)
              └── Supabase Storage REST API (bucket akbis-images)
```

- `Dockerfile` membangun aset Vite dengan Node 24 lalu menjalankan aplikasi pada FrankenPHP PHP 8.4 dengan ekstensi `pdo_pgsql`.
- `Caddyfile` hanya menyajikan direktori `/app/public`.
- `vercel.json` memakai Container Runtime dan mengarahkan seluruh path ke service `app`.
- `bootstrap/app.php` mengaktifkan `trustProxies` agar HTTPS dan IP klien terbaca benar di balik proxy Vercel.

## Struktur Folder

```text
portal-akademi-kebidanan/
├── app/
│   ├── Http/Controllers/          # Controller publik, admin, autentikasi
│   ├── Http/Middleware/           # Middleware admin
│   ├── Http/Requests/             # Validasi formulir
│   ├── Models/                    # Model Eloquent
│   ├── Services/Storage/          # Layanan penyimpanan gambar (lokal/Supabase)
│   └── Support/                   # Helper data portal dan admin
├── config/                        # Konfigurasi Laravel termasuk supabase.php
├── database/
│   ├── migrations/                # Migration kompatibel MySQL & PostgreSQL
│   └── seeders/                   # Seeder data awal
├── design/                        # Hasil ekspor desain Google Stitch (10 screen)
├── docs/                          # PRD, prompt AI, dokumentasi teknis
├── prototype/                     # Prototipe HTML + Tailwind + Alpine.js
├── public/                        # Aset publik dan entry point
├── resources/
│   ├── css/                       # Design system Warm Terracotta
│   ├── js/                        # Alpine.js, ikon, interaksi admin
│   └── views/                     # Layout, komponen, halaman Blade
├── routes/web.php                 # Routing publik dan admin
├── screenshots/                   # Bukti pengerjaan dan pengujian
├── tests/                         # Pengujian otomatis PHPUnit
├── Dockerfile                     # Image produksi Vercel
├── Caddyfile                      # Konfigurasi web server produksi
├── vercel.json                    # Konfigurasi Container Runtime
└── .env.example                   # Contoh variabel lingkungan tanpa rahasia
```

## Instalasi Lokal

Prasyarat: PHP 8.3+, Composer, Node.js 24, MySQL (Laragon/XAMPP), dan Git.

```bash
git clone https://github.com/fesloth/portal-akademi-kebidanan.git
cd portal-akademi-kebidanan

composer install
npm install

cp .env.example .env
php artisan key:generate

# Buat database MySQL bernama db_akbis, sesuaikan kredensial di .env
php artisan migrate --seed
php artisan storage:link

npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`.

Membuat atau mengatur ulang akun administrator secara aman:

```bash
php artisan admin:create
```

Seeder membuat akun `admin@akbisbinasehat.ac.id` dengan kata sandi acak yang tidak dicetak. Gunakan `admin:create` untuk menentukan kata sandi administrator.

## Konfigurasi Database

### Lokal (MySQL)
```text
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_akbis
DB_USERNAME=root
DB_PASSWORD=
```

### Online (PostgreSQL Supabase)
```text
DB_CONNECTION=pgsql
DB_HOST=<host-postgres-supabase>
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=<username>
DB_PASSWORD=<password>
DB_SSLMODE=require
```

Jalankan migrasi ke Supabase secara manual dari komputer lokal:

```bash
php artisan migrate --force --env=supabase
```

Jangan menjalankan `migrate:fresh` pada database produksi. Seluruh migration memakai Laravel Schema Builder tanpa raw SQL dan tanpa `ENUM` agar kompatibel dengan MySQL dan PostgreSQL.

### Penyimpanan Gambar
- Lokal: `FILESYSTEM_DISK=public` → `storage/app/public`.
- Produksi: `FILESYSTEM_DISK=supabase`, `SUPABASE_URL`, `SUPABASE_SECRET_KEY`, `SUPABASE_BUCKET=akbis-images`.
- Detail: [docs/supabase-storage.md](docs/supabase-storage.md).

## Penggunaan AI dalam Pengembangan

### Google Stitch
Desain antarmuka dibuat menggunakan **Google Stitch** dengan prompt pada `docs/prompt-desain.md` dan revisi pada `docs/revisi-desain.md`. Hasil ekspor berupa file HTML, screenshot, dan aset gambar tersimpan di folder `design/` (10 screen lengkap).

### Antigravity IDE + MCP Stitch
Koneksi MCP Stitch ke Antigravity IDE awalnya gagal karena autentikasi OAuth `mcp-remote` tidak mendukung *Dynamic Client Registration*. Masalah diatasi dengan membuat API Key Stitch dan mengatur `serverUrl` `https://stitch.googleapis.com/mcp` dengan header `X-Goog-Api-Key` pada konfigurasi MCP.

Setelah terhubung, MCP berhasil mengambil daftar proyek dan metadata 10 screen. Namun pengunduhan file melalui MCP gagal karena error batas panjang frame JSON-RPC (`inbound JSON-RPC frame exceeded the configured maximum line length`) dan timeout (`context canceled`), serta objek `screenshot` tidak tersedia pada respons API. Karena itu seluruh desain diekspor **secara manual** melalui fitur **Export ZIP** Google Stitch Web UI, lalu diverifikasi dan ditempatkan di `design/`. Dokumentasi lengkap: `docs/prompt-antigravity.md` dan `design/README.md`.

### OpenCode
OpenCode digunakan sebagai asisten pengembangan untuk analisis workspace, konversi prototipe ke Blade, pembuatan backend Laravel, autentikasi, CRUD, pengujian, integrasi Supabase Storage, dan persiapan deployment. Model yang digunakan: `DeepSeek V4.1 Flash 1214 Free` melalui OpenCode API. Prompt dan catatan tahapan tersimpan di folder `docs/`.

## Kendala dan Solusi

| Kendala | Solusi |
|---|---|
| Error MCP Stitch (OAuth `mcp-remote` tidak mendukung DCR) | Menggunakan API Key Stitch dan konfigurasi header `X-Goog-Api-Key`. |
| Pengunduhan desain via MCP gagal (batas frame JSON-RPC dan `context canceled`) | Ekspor ZIP manual dari Google Stitch Web UI ke folder `design/`. |
| Kompatibilitas PHP | Proyek membutuhkan PHP ^8.3. Lokal memakai PHP 8.3.14 (Laragon), image Vercel memakai FrankenPHP PHP 8.4 dengan ekstensi `pdo_pgsql`. |
| Kompatibilitas Node.js | Frontend memakai Vite 8 dan Tailwind CSS 4; build diuji dengan Node v24.19.0 dan image Docker memakai `node:24-alpine`. |
| `APP_KEY` pada Vercel | `APP_KEY` dibuat dengan `php artisan key:generate --show` lalu disimpan di Environment Variables Vercel. Config cache tidak dibuat saat build image agar nilai runtime dapat dibaca. |
| Koneksi PostgreSQL Supabase | Menggunakan `DB_CONNECTION=pgsql` dan `DB_SSLMODE=require`, migrasi dijalankan manual dengan `--env=supabase`, serta tabel `sessions` dan `cache` diverifikasi tersedia. |
| Filesystem Vercel sementara | Gambar disimpan di Supabase Storage (bucket `akbis-images`); session dan cache memakai tabel database. |
| Runtime `vercel-php` sudah diarsipkan | Deployment dipindahkan ke Container Runtime resmi Vercel dengan Docker + FrankenPHP. |

## Dokumentasi dan Aset

- [PRD](docs/PRD.md)
- [Checklist Final](docs/final-checklist.md)
- [Prompt Finalisasi](docs/prompt-finalisasi.md)
- [Dokumentasi Database](docs/database.md)
- [Deployment Vercel](docs/deployment-vercel.md)
- [Environment Production](docs/environment-production.md)
- [Supabase Storage](docs/supabase-storage.md)
- [Dokumentasi Desain](design/README.md)
- Prompt penggunaan AI: `docs/prompt-*.md`

## Pengujian

Hasil pemeriksaan terakhir (24 Desember 2026):

- `php artisan test`: **63 tes lulus, 496 assertion**.
- `npm run build`: **berhasil** dengan Vite 8 dan Node v24.19.0.
- Seluruh halaman publik, halaman login admin, dan `/up` pada production mengembalikan HTTP **200**.
- Detail kelengkapan dan daftar kekurangan: [docs/final-checklist.md](docs/final-checklist.md).
