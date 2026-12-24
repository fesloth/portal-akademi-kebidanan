# Prompt dan Hasil Pengerjaan — Autentikasi Administrator AKBIS

## 1. Prompt Pengguna

```text
Lanjutkan pengembangan website Akademi Kebidanan Bina Sehat (AKBIS) menggunakan Laravel 13, Blade, Tailwind CSS 4, Alpine.js, dan MySQL.

Baca terlebih dahulu:
- AGENTS.md
- docs/PRD.md
- docs/database.md
- docs/prompt-database.md
- docs/prompt-blade-admin.md
- Struktur migration, model, controller, routes, dan Blade yang sudah tersedia.

Tujuan:
Mengimplementasikan autentikasi administrator yang benar-benar berfungsi menggunakan Laravel Authentication dan database MySQL db_akbis.

Fitur yang harus dibuat:
1. Login administrator menggunakan email dan password.
2. Validasi input email dan password.
3. Password disimpan menggunakan Laravel Hash.
4. Pesan error apabila email atau password salah.
5. Redirect ke dashboard setelah login berhasil.
6. Logout menggunakan metode POST.
7. Middleware untuk melindungi seluruh halaman admin.
8. Redirect ke halaman login apabila pengguna belum terautentikasi.
9. Mencegah pengguna biasa mengakses halaman administrator.
10. Menampilkan nama administrator yang sedang login pada topbar.

Ketentuan teknis:
- Gunakan model User dan tabel users yang sudah tersedia.
- Gunakan Auth::attempt() untuk autentikasi.
- Regenerasi session setelah login berhasil.
- Invalidasi session dan regenerasi CSRF token setelah logout.
- Gunakan @csrf pada seluruh form POST.
- Terapkan rate limiting pada percobaan login.
- Gunakan middleware auth dan pemeriksaan hak akses administrator.
- Gunakan named routes.
- Sediakan Artisan command interaktif untuk membuat akun administrator dengan password tersembunyi saat diketik.
- Jangan menyimpan password asli atau kredensial di source code dan repository.
- Pertahankan desain halaman login dan dashboard yang sudah dibuat.

Pengujian:
- Login dengan akun yang valid.
- Login dengan password salah.
- Login dengan input kosong.
- Akses dashboard tanpa login.
- Akses admin menggunakan akun non-admin.
- Logout dan akses kembali dashboard.
- Jalankan php artisan route:list.
- Jalankan php artisan test.
- Jalankan npm run build.

Dokumentasi:
Simpan prompt dan hasil pengerjaan ke docs/prompt-autentikasi.md.

Jangan mengubah APP_KEY, menghapus database, menjalankan migrate:fresh, menghapus prototype, atau melakukan git push.

Jangan mengimplementasikan CRUD modul lainnya terlebih dahulu.

Tampilkan ringkasan perubahan, perintah pembuatan akun administrator, URL login, dan hasil pengujian.
```

## 2. Ringkasan Perubahan

### Database

- Migration baru `database/migrations/2026_12_23_000009_add_is_admin_to_users_table.php` menambahkan kolom `is_admin` (`BOOLEAN`, default `false`, index) pada tabel `users`. Tabel `users` bawaan Laravel tetap dipakai; tidak ada tabel yang dihapus.
- `database/seeders/AdminUserSeeder.php` diperbarui: tetap membuat akun `admin@akbisbinasehat.ac.id` dengan password acak (hash bcrypt), dan memastikan `is_admin = true`. Password tidak ditulis di source code.
- `docs/database.md` diperbarui (kolom `is_admin` dan catatan tahap autentikasi).

### Model, Middleware, Controller, Command

- `app/Models/User.php` — `is_admin` ditambahkan ke `fillable` dan cast `boolean`; method `isAdmin(): bool` dan `initials(): string` (untuk avatar inisial pada topbar).
- `app/Http/Middleware/EnsureUserIsAdmin.php` — menolak pengguna yang bukan administrator dengan HTTP 403. Didaftarkan sebagai alias middleware `admin` di `bootstrap/app.php`.
- `app/Http/Controllers/Auth/AdminAuthController.php`
  - `showLogin()` menampilkan halaman login.
  - `login()` memvalidasi `email` (wajib, format email, maks 255) dan `password` (wajib); memakai `Auth::attempt(['email', 'password', 'is_admin' => true], $remember)`; menerapkan rate limit 5 percobaan gagal per kombinasi email + IP dengan penguncian 60 detik (`RateLimiter`); menampilkan pesan `Email atau kata sandi salah.` bila gagal; memanggil `$request->session()->regenerate()` setelah berhasil; redirect ke `route('admin.dashboard')` atau halaman `intended`.
  - `logout()` memanggil `Auth::logout()`, `$request->session()->invalidate()`, dan `$request->session()->regenerateToken()`; hanya menerima metode POST.
- `app/Console/Commands/CreateAdminCommand.php` — perintah `php artisan admin:create` interaktif memakai Laravel Prompts (`text`, `password` tersembunyi, `confirm` bila email sudah terdaftar). Memvalidasi nama minimal 2 karakter, format email, dan password minimal 8 karakter beserta konfirmasi. Menyimpan pengguna dengan `is_admin = true` dan password ter-hash melalui cast `hashed`. Password tidak pernah ditampilkan atau dicatat.
- `bootstrap/app.php` — alias middleware `admin`, `redirectGuestsTo(route('admin.login'))`, `redirectUsersTo(route('admin.dashboard'))`.
- `routes/web.php` — route bernama:
  - `admin.login` (GET `/admin/login`) dan `admin.login.submit` (POST `/admin/login`) di dalam middleware `guest`.
  - `admin.logout` (POST `/admin/logout`) di dalam middleware `auth`.
  - Seluruh halaman panel admin (termasuk redirect `/admin`) di dalam middleware `auth` + `admin`.
- `app/Http/Controllers/AdminPageController.php` — method `login()` simulasi dihapus karena login ditangani `AdminAuthController`.
- Halaman publik tidak berubah.

### Tampilan dan Interaksi

- `resources/views/admin/login.blade.php` — desain login dipertahankan; form nyata `method="POST" action="{{ route('admin.login.submit') }}"` dengan `@csrf`, input `email` + `password` + `remember`, tampilan galat validasi server (`$errors`), pesan status setelah logout, tombol tampilkan/sembunyikan sandi (Alpine), tanpa kredensial hardcoded.
- `resources/views/components/admin/logout-modal.blade.php` — tombol "Ya, Keluar" kini berada dalam `<form method="POST" action="{{ route('admin.logout') }}">` dengan `@csrf`.
- `resources/views/components/admin/topbar.blade.php` — nama, email, dan inisial diambil dari `auth()->user()` (sesi login aktif), bukan data dummy.
- `resources/views/components/admin/sidebar.blade.php` — variabel dummy `$user` dihapus.
- `resources/views/layouts/admin.blade.php` — `adminShell()` dipanggil tanpa URL simulasi.
- `resources/js/admin.js` — komponen simulasi `loginForm` dihapus; `adminShell` tidak lagi melakukan redirect logout palsu (logout diproses server melalui form POST). Komponen simulasi CRUD konten lainnya tidak diubah.

### Pengujian otomatis

- `tests/Feature/AdminAuthenticationTest.php` — 13 test: halaman login, login valid + nama tampil di topbar, password salah, input kosong, format email tidak valid, seluruh 12 halaman admin dilindungi untuk tamu, akun non-admin ditolak login dan 403 di halaman admin, pengguna login diarahkan dari halaman login, logout hanya POST (GET 405) dan session dihapus, rate limiting setelah 5 percobaan gagal, redirect `intended`.
- `tests/Feature/CreateAdminCommandTest.php` — 2 test: `admin:create` membuat admin baru dengan password ter-hash dan memperbarui akun lama setelah konfirmasi.

## 3. Perintah Pembuatan Akun Administrator

Jalankan dari folder proyek:

```bash
php artisan admin:create
```

Lalu isi nama, email, kata sandi (minimal 8 karakter, diketik tersembunyi), dan konfirmasi kata sandi. Bila email sudah terdaftar, command akan meminta konfirmasi sebelum memperbarui akun menjadi administrator dan mengatur ulang kata sandinya.

Catatan: command interaktif membutuhkan terminal (TTY). Menjalankan dengan pipa input non-interaktif tidak disarankan.

Akun hasil seeder (`admin@akbisbinasehat.ac.id`) memiliki password acak yang dibuat saat seeding dan tidak ditampilkan; gunakan `php artisan admin:create` untuk menetapkan password yang diketahui.

## 4. URL Login

- Login: `/admin/login` (nama route `admin.login`)
- Proses login: `POST /admin/login` (`admin.login.submit`)
- Logout: `POST /admin/logout` (`admin.logout`)
- Dashboard: `/admin/dashboard` (`admin.dashboard`)

## 5. Hasil Pengujian (23 Desember 2026)

| Pengujian | Metode | Hasil |
|---|---|---|
| Lint PHP file baru/berubah | `php -l` | Semua file lolos tanpa error sintaks |
| Migration `is_admin` | `php artisan migrate --force` | Berhasil, `2026_12_23_000009_add_is_admin_to_users_table` DONE; tidak ada `migrate:fresh`/penghapusan database |
| Seeder admin | `php artisan db:seed --class=AdminUserSeeder --force` | Berhasil, idempoten; akun `admin@akbisbinasehat.ac.id` memiliki `is_admin = 1` |
| `php artisan route:list --except-vendor` | Output tersimpan `D:/laragon/tmp/routes_auth.txt` | Exit 0, 25 route terdaftar, termasuk `admin.login`, `admin.login.submit`, `admin.logout`, dan seluruh route admin dengan prefix middleware |
| `php artisan test` | PHPUnit (lihat catatan di bawah) | **16 test lulus, 115 assertion**, exit 0 |
| `npm run build` | Vite | Berhasil, exit 0; CSS/JS publik, admin, dan ikon terkompilasi |
| Login akun valid (browser) | Chrome headless (Playwright) ke `http://127.0.0.1:8003/admin/login` | Diarahkan ke `/admin/dashboard`; topbar menampilkan nama `QA Admin`, email, dan inisial `QA` |
| Login password salah (browser) | Playwright | Tetap di `/admin/login`, pesan `Email atau kata sandi salah.` |
| Login input kosong (browser) | Playwright | Tetap di `/admin/login`, pesan `Email administrator wajib diisi.` |
| Login akun non-admin (browser) | Playwright | Tetap di `/admin/login`, pesan `Email atau kata sandi salah.`; akses halaman admin dengan akun non-admin mendapat 403 (diuji PHPUnit) |
| Akses dashboard tanpa login | `curl -I /admin/dashboard` | Redirect 302 ke `/admin/login` |
| Akses halaman admin saat login | Playwright | `/admin` → `/admin/dashboard`; `/admin/berita`, `/admin/pengabdian`, `/admin/profil` status 200 |
| Logout | Playwright | Modal konfirmasi tampil, form POST logout berisi 1 input CSRF, redirect ke `/admin/login` dengan pesan `Anda telah keluar dari panel administrator.` |
| Akses dashboard setelah logout | Playwright | Dialihkan kembali ke `/admin/login` |
| POST tanpa token CSRF | `curl -X POST /admin/login` | HTTP 419 |
| GET `/admin/logout` | `curl` | HTTP 405 (hanya POST) |
| Tampilan mobile login 360 px | Playwright | Tidak ada horizontal scroll (`scrollWidth` 360 = `innerWidth`) |
| Error konsol browser | Playwright | Tidak ada error konsol/halaman pada alur yang diuji |
| Akun uji | — | Akun uji `qa.admin@example.test` dan `qa.user@example.test` dihapus setelah pengujian; database lokal kembali berisi 1 pengguna (akun admin hasil seeder) |

Catatan pengujian `php artisan test`:
- `phpunit.xml` memakai SQLite in-memory. Di lingkungan lokal ini ekstensi `pdo_sqlite` dan `sqlite3` sudah ada di folder `ext` tetapi baris `extension=pdo_sqlite` / `extension=sqlite3` di `php.ini` masih dikomentari. Pengujian dijalankan dengan konfigurasi PHP sementara (`PHPRC=D:/laragon/tmp/php-test`) yang mengaktifkan kedua ekstensi tersebut tanpa mengubah `php.ini` utama.
- Agar `php artisan test` dapat dijalankan langsung di komputer ini, aktifkan ekstensi berikut di `php.ini` Laragon lalu restart terminal:
  ```ini
  extension=pdo_sqlite
  extension=sqlite3
  ```
- Pengujian tidak menyentuh database MySQL `db_akbis` karena memakai SQLite in-memory.

## 6. Catatan

- Tidak ada password asli, kredensial, atau API key yang disimpan di source code maupun dokumentasi.
- `.env` dan `APP_KEY` tidak diubah; `.env` tetap diabaikan `.gitignore`.
- Prototype, design, screenshots, dan dokumentasi sebelumnya tidak dihapus.
- CRUD backend modul konten belum diimplementasikan; halaman admin masih memakai data dummy JSON untuk konten, sedangkan autentikasi dan logout sudah nyata ke database MySQL.
- Tidak ada `git push` yang dilakukan.
