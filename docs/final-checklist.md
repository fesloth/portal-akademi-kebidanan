# Checklist Final Proyek — Portal Akademi Kebidanan Bina Sehat (AKBIS)

Diperiksa pada: 24 Desember 2026
Website production: <https://portal-akademi-kebidanan.vercel.app>

## 1. Identitas Proyek

| Keterangan | Data |
|---|---|
| Nama Mahasiswa | Syahla Nur Azizah |
| NIM | C030325053 |
| Kelas | TI-3B |
| Nomor Absen | 12 |
| Program Studi | D3 Teknik Informatika |
| Perguruan Tinggi | Politeknik Negeri Banjarmasin |
| Mata Kuliah | Interaksi Manusia dan Komputer |
| Nomor Proyek | 12 |
| Modul Khusus | Kegiatan Pengabdian Masyarakat |

## 2. Hasil Pemeriksaan Struktur dan Fitur

| Pemeriksaan | Status | Keterangan |
|---|---|---|
| Struktur Laravel MVC | Sesuai | Controller, Model, Request, Migration, Seeder, Blade, route tersedia. |
| Halaman publik tanpa login | Sesuai | `/`, `/profil`, `/program-studi`, `/fasilitas`, `/berita`, `/berita/{slug}`, `/pengumuman`, `/pengabdian`, `/pengabdian/{slug}`, `/kontak`. |
| Modul pengabdian publik | Sesuai | Daftar, detail, pencarian judul, filter kategori, pagination, hanya status `published`. |
| CRUD admin pengabdian | Sesuai | Tambah, lihat, ubah, hapus, unggah foto, status publikasi. |
| CRUD modul lain | Sesuai | Berita, pengumuman, program studi, fasilitas. |
| Pengelolaan profil, sambutan, visi-misi | Sesuai | Route dan controller tersedia. |
| Autentikasi & hak akses | Sesuai | Middleware `auth` + `admin`; tamu diarahkan ke login admin; hapus memakai metode DELETE. |
| Responsivitas | Terverifikasi tidak langsung | Implementasi Tailwind mobile-first dan uji layout terdokumentasi; screenshot final publik belum lengkap di `screenshots/`. |
| Pengujian otomatis | Lulus | `php artisan test`: 63 tes lulus, 496 assertion. |
| Build frontend | Berhasil | `npm run build` sukses dengan Vite 8 dan Node v24.19.0. |
| Website production | Online | `/`, `/profil`, `/program-studi`, `/fasilitas`, `/berita`, `/pengumuman`, `/pengabdian`, `/kontak`, `/admin/login`, `/up` mengembalikan HTTP 200. |

## 3. Kelengkapan Dokumentasi `docs/`

Tersedia 22 dokumen:

- `PRD.md`
- `database.md`
- `deployment.md`
- `deployment-vercel.md`
- `deployment-checklist.md`
- `environment-production.md`
- `supabase-storage.md`
- `prompt-desain.md`
- `prompt-antigravity.md`
- `prompt-opencode.md`
- `prompt-frontend.md`
- `prompt-konfigurasi-frontend.md`
- `prompt-blade-publik.md`
- `prompt-blade-admin.md`
- `prompt-database.md`
- `prompt-autentikasi.md`
- `prompt-crud-pengabdian.md`
- `prompt-deployment.md`
- `prompt-supabase-storage.md`
- `revisi-desain.md`
- `final-checklist.md` (baru)
- `prompt-finalisasi.md` (baru)

### Kekurangan dokumentasi
- `docs/prompt-opencode.md` masih memiliki beberapa bagian kosong (bagian 2–8 belum diisi).
- `docs/revisi-desain.md` masih berisi placeholder untuk tanggal/prompt/hasil revisi, dan merujuk `screenshots/stitch/04-revisi-pertama.png` serta `screenshots/stitch/05-revisi-kedua.png` yang belum tersedia.
- `docs/database.md` masih menyebut backend CRUD belum diimplementasikan (informasi sudah usang).
- `docs/deployment-checklist.md` masih menyebut deployment belum dilakukan dan repo belum di-push, padahal website production sudah online.

## 4. Kelengkapan Desain `design/`

Status: **lengkap**.

- 10 folder screen Google Stitch: beranda desktop, beranda revisi desktop, beranda mobile, pengabdian masyarakat, detail pengabdian, login admin, dashboard admin, kelola pengabdian, tambah pengabdian, edit pengabdian.
- Setiap folder memiliki `code.html` dan `screen.png`; folder yang membutuhkan gambar memiliki `images/*.png`.
- Ringkasan verifikasi tersedia di `design/README.md` (HTML 10/10, screenshot 10/10, 64 aset gambar, tidak ada referensi gambar hilang).
- Ekspor dilakukan manual melalui Export ZIP Google Stitch Web UI karena kendala MCP (lihat bagian 8).

## 5. Kelengkapan Prototype `prototype/`

Status: **lengkap**.

- 10 halaman publik HTML: `index.html`, `profil.html`, `program-studi.html`, `fasilitas.html`, `berita.html`, `berita-detail.html`, `pengumuman.html`, `pengabdian.html`, `pengabdian-detail.html`, `kontak.html`.
- 12 halaman admin HTML di `prototype/admin/`: `login.html`, `index.html`, `berita.html`, `pengumuman.html`, `program-studi.html`, `fasilitas.html`, `pengabdian.html`, `pengabdian-tambah.html`, `pengabdian-edit.html`, `profil.html`, `sambutan.html`, `visi-misi.html`.
- Aset pendukung: `prototype/assets/` (CSS, JS, gambar) dan `prototype/admin/assets/` (CSS, JS, data, gambar).

## 6. Daftar Screenshot

### Screenshot yang tersedia (36 file di `screenshots/`)

| Folder | Jumlah | File |
|---|---:|---|
| `screenshots/stitch/` | 2 | `01-halaman-proyek.png`, `02-prompt-awal.png` |
| `screenshots/frontend/` | 8 | `admin-berita-1366.png`, `admin-dashboard-1366.png`, `admin-dashboard-360.png`, `admin-login-1366.png`, `admin-pengabdian-1366.png`, `admin-pengabdian-360.png`, `admin-tambah-1366.png`, `admin-tambah-360.png` |
| `screenshots/supabase/` | 17 | `01-create-project.png` s.d. `13-opencode-storage.png` (termasuk `10b-website-supabase.png`, `10b-website-supabase.png.png`, `10c-crud-supabase.png`, `12a-storage-bucket.png`) |
| `screenshots/vercel/` | 9 | `01-prompt-deployment.png` s.d. `09-login-online.png` |
| `screenshots/blade/` | 0 | Kosong |
| `screenshots/database/` | 0 | Kosong |

Catatan:
- Lima screenshot Vercel (`05-environment-variables.png`, `06-deployment-ready.png`, `07-website-online.png`, `08-mobile-online.png`, `09-login-online.png`) berstatus **untracked** dan belum masuk Git.
- Terdapat nama file ganda `10b-website-supabase.png.png`; tidak dihapus sesuai instruksi.
- Screenshot desain per screen juga tersedia di `design/*/screen.png` (10 file).

### Screenshot yang masih kurang

- Bukti revisi desain: `screenshots/stitch/04-revisi-pertama.png` dan `screenshots/stitch/05-revisi-kedua.png`.
- Halaman publik final Blade pada desktop 1366 px dan mobile 360 px: beranda, profil, program studi, fasilitas, berita (daftar & detail), pengumuman, pengabdian (daftar & detail), kontak.
- Halaman admin yang belum terdokumentasi: pengumuman, program studi, fasilitas, profil institusi, sambutan direktur, visi-misi, edit pengabdian, modal konfirmasi hapus, validasi formulir, dan pesan sukses/gagal.
- Bukti database lokal MySQL (tabel, data seeder, migration) untuk folder `screenshots/database/`.
- Bukti pengujian otomatis (`php artisan test`) dan build (`npm run build`).
- Bukti halaman error/404 untuk konten draft dan akses admin tanpa login.
- Bukti unggah gambar nyata ke Supabase Storage (dokumentasi menyebut pengujian otomatis memakai `Http::fake()`).

## 7. Keamanan Kredensial dan Riwayat Git

| Pemeriksaan | Hasil |
|---|---|
| `.env`, `.env.supabase`, `.env.production`, `.env.backup` di `.gitignore` | Ya |
| File env yang terlacak Git | Hanya `.env.example` (berisi placeholder) |
| Riwayat seluruh commit untuk file `.env*` | Hanya `.env.example`; tidak ada `.env`/`.env.supabase` yang pernah di-commit |
| Pola rahasia pada file terlacak (password, APP_KEY, service_role, token) | Tidak ditemukan nilai rahasia asli; hanya placeholder dan komentar dokumentasi |
| Pola rahasia pada riwayat Git | Tidak ditemukan kredensial asli; hasil pencocokan hanya placeholder `.env.example` dan dokumentasi |
| `.dockerignore` | Mengecualikan `.env`, `.env.*` (kecuali `.env.example`), `.env.supabase` |
| Password administrator | Di-hash melalui cast `hashed`; seeder memakai kata sandi acak; `admin:create` meminta input tersembunyi |
| Status Git | 5 screenshot Vercel belum di-commit; tidak ada perubahan kode/desain/config yang dibuat saat finalisasi |

Kesimpulan: tidak ditemukan indikasi kebocoran kredensial pada repository maupun riwayat Git. Nilai rahasia tidak ditampilkan dalam laporan ini.

## 8. Kendala dan Solusi Pengembangan

| Kendala | Penyebab | Solusi |
|---|---|---|
| MCP Stitch gagal terhubung | `mcp-remote` mencoba OAuth Dynamic Client Registration yang tidak didukung server Google Stitch | Membuat API Key Stitch dan mengatur `serverUrl` `https://stitch.googleapis.com/mcp` dengan header `X-Goog-Api-Key`. |
| Pengunduhan file desain via MCP gagal | Error batas panjang frame JSON-RPC (`inbound JSON-RPC frame exceeded the configured maximum line length`), timeout `context canceled`, dan objek `screenshot` kosong | Ekspor ZIP manual dari Google Stitch Web UI, lalu verifikasi file di folder `design/`. |
| Kompatibilitas PHP | Laravel 13 membutuhkan PHP ^8.3; lokal Laragon memakai PHP 8.3.14, produksi memakai container PHP 8.4 | Dockerfile memakai FrankenPHP PHP 8.4 dan memasang ekstensi `pdo_pgsql`, `pgsql`, `intl`, `zip`, `bcmath`. |
| Kompatibilitas Node.js | Vite 8 dan Tailwind CSS 4 membutuhkan Node modern | Build diuji dengan Node v24.19.0; Dockerfile memakai `node:24-alpine`. |
| `APP_KEY` di Vercel | Nilai rahasia tidak boleh masuk image/repo dan config cache dibangun sebelum runtime | `APP_KEY` dibuat dengan `php artisan key:generate --show`, diisi di Environment Variables Vercel, dan config cache tidak dibuat saat build. |
| Koneksi PostgreSQL Supabase | Produksi membutuhkan driver PostgreSQL dan SSL | `DB_CONNECTION=pgsql`, `DB_SSLMODE=require`, port 5432/6543; migrasi dijalankan manual `php artisan migrate --force --env=supabase`; tabel `sessions`/`cache` diverifikasi. |
| File upload hilang di Vercel | Filesystem container tidak persisten | Gambar disimpan ke Supabase Storage; session/cache memakai database. |
| Runtime `vercel-php` tidak didukung | Runtime komunitas sudah diarsipkan | Migrasi ke Vercel Container Runtime resmi (Docker + FrankenPHP). |
| Deployment awal belum berjalan | Proyek belum di-push/import ke Vercel pada tahap sebelumnya | Proyek dideploy manual oleh pemilik; hasilnya terverifikasi online dan halaman utama merespons HTTP 200. |

## 9. Checklist Kriteria PRD

| Kriteria | Status | Catatan |
|---|---|---|
| PRD dan AGENTS.md tersedia | Selesai | Keduanya ada di root/docs. |
| Prompt desain tersedia | Selesai | `docs/prompt-desain.md`. |
| Desain dibuat menggunakan Google Stitch | Selesai | 10 screen di `design/`. |
| Desain direvisi minimal dua kali | Perlu bukti | `revisi-desain.md` memuat catatan revisi 1 dan 2, tetapi hasil/prompt/screenshot belum lengkap. |
| MCP Stitch terhubung ke Antigravity IDE | Selesai (dengan catatan) | Koneksi berhasil; ekspor file dilakukan manual karena error MCP. |
| Hasil desain tersedia di `design/` | Selesai | 10 folder lengkap. |
| OpenCode berhasil diinstal | Selesai | Dibuktikan dokumentasi prompt dan riwayat pengembangan. |
| Seluruh fitur dasar portal tersedia | Selesai | Route publik dan admin lengkap. |
| Modul pengabdian tersedia di publik | Selesai | Daftar, detail, pencarian, filter. |
| CRUD pengabdian berfungsi | Selesai | Diuji otomatis (63 tes lulus). |
| Login dan logout admin berfungsi | Selesai | Middleware dan tes autentikasi lulus. |
| Pencarian dan filter kegiatan berfungsi | Selesai | Terdokumentasi dan diuji. |
| Website responsif pada 360 px dan 1366 px | Sebagian terverifikasi | Implementasi mobile-first; bukti screenshot final publik belum lengkap. |
| Database lokal MySQL berfungsi | Selesai | Digunakan untuk pengembangan dan tes. |
| Database PostgreSQL Supabase berfungsi | Selesai (terdokumentasi) | Migrasi dan koneksi tercatat berhasil; tidak diuji ulang langsung saat finalisasi. |
| Website online dapat diakses tanpa login | Selesai | Diverifikasi HTTP 200 pada seluruh halaman publik. |
| Repositori GitHub tersedia | Selesai | Remote origin terpasang. |
| Screenshot dan prompt terdokumentasi | Sebagian | Prompt lengkap; sebagian screenshot final dan bagian prompt-opencode belum lengkap. |
| Laporan akhir dan video demo tersedia | Belum ada di repo | Tidak ditemukan file laporan akhir/video demo pada struktur proyek. |

## 10. Rekomendasi Tindak Lanjut (Manual)

1. Lengkapi `docs/prompt-opencode.md` dan `docs/revisi-desain.md` sesuai hasil nyata.
2. Ambil screenshot final halaman publik dan admin pada 360 px dan 1366 px, lalu simpan di `screenshots/blade/`.
3. Tambahkan bukti database lokal di `screenshots/database/` dan screenshot revisi desain di `screenshots/stitch/`.
4. Perbarui informasi usang di `docs/database.md` dan `docs/deployment-checklist.md`.
5. Commit screenshot Vercel yang masih untracked, lalu push secara manual (jangan otomatis dari agen).
6. Siapkan laporan akhir dan video demo sesuai kriteria PRD.
