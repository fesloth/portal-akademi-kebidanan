# Prompt dan Hasil Pengerjaan — Konversi Halaman Admin ke Blade

## 1. Prompt Pengguna

```text
Konversi 12 halaman prototipe panel administrator AKBIS di folder
prototype/admin/ menjadi template Blade Laravel 13 tanpa mengubah desain
yang sudah disetujui.

Ketentuan:
- Layout admin terpisah dari halaman publik.
- Komponen Blade reusable: sidebar, topbar, breadcrumb, badge, table,
  modal, confirm modal, toast, dan field formulir.
- Named route dengan prefix admin dan controller admin tersendiri.
- Halaman: Login Admin, Dashboard Admin, Kelola Profil Akademi,
  Kelola Sambutan Direktur, Kelola Visi dan Misi, Kelola Program Studi,
  Kelola Fasilitas, Kelola Berita, Kelola Pengumuman, Kelola Pengabdian
  Masyarakat (daftar), Tambah Pengabdian Masyarakat, Edit Pengabdian Masyarakat.
- Modul pengabdian masyarakat: tabel, formulir (Judul, Slug, Kategori,
  Deskripsi, Lokasi, Tanggal kegiatan, Penyelenggara, Gambar, Status
  publikasi), pencarian, filter kategori, filter status, tombol tambah,
  edit, dan modal konfirmasi hapus.
- Gunakan Vite, Tailwind CSS, Alpine.js, dan Lucide dengan ikon konsisten.
- Data dummy saja. Jangan membuat autentikasi palsu atau menyimpan password
  di JavaScript. Tandai login/simpan/edit/hapus sebagai simulasi sampai
  backend tersedia.
- Responsif 1366 px dan 360 px, palet Warm Terracotta, font Lora + Poppins.
- Simpan prompt dan ringkasan ke docs/prompt-blade-admin.md.
- Jangan menghapus prototype, design, screenshots, atau dokumentasi sebelumnya.
- Jangan mengubah .env/APP_KEY, tidak membuat backend CRUD/database,
  dan tidak melakukan git push.
```

## 2. Ringkasan Pengerjaan

### Data dan backend

- `resources/data/admin.json` — data dummy panel admin hasil ekstraksi `prototype/admin/assets/admin-data.js` (user, statistik, pengabdian, berita, pengumuman, program studi, fasilitas, profil, sambutan, visi & misi).
- `app/Support/AdminData.php` — pembaca `resources/data/admin.json` dan pencarian kegiatan pengabdian berdasarkan slug.
- `app/Http/Controllers/AdminPageController.php` — 12 method halaman admin.
- `routes/web.php` — route dengan prefix `/admin` dan nama `admin.*`: `admin.login`, `admin.dashboard`, `admin.profil`, `admin.sambutan`, `admin.visi-misi`, `admin.program-studi`, `admin.fasilitas`, `admin.berita`, `admin.pengumuman`, `admin.pengabdian.index`, `admin.pengabdian.create`, `admin.pengabdian.edit`; `/admin` diarahkan ke `/admin/dashboard`.
- `admin.pengabdian.edit` menerima parameter `{slug}` dan mengembalikan 404 bila slug tidak ditemukan.

### Layout dan komponen Blade

- `resources/views/layouts/admin.blade.php` — layout panel admin (skip link, sidebar, topbar, main, modal logout, kontainer toast, `@vite`).
- `resources/views/layouts/admin-guest.blade.php` — layout halaman login (tanpa sidebar).
- `resources/views/components/admin/sidebar.blade.php`
- `resources/views/components/admin/topbar.blade.php`
- `resources/views/components/admin/breadcrumb.blade.php`
- `resources/views/components/admin/badge.blade.php`
- `resources/views/components/admin/table.blade.php`
- `resources/views/components/admin/modal.blade.php`
- `resources/views/components/admin/confirm-modal.blade.php`
- `resources/views/components/admin/logout-modal.blade.php`
- `resources/views/components/admin/form/field.blade.php`

### Halaman admin

- `resources/views/admin/login.blade.php`
- `resources/views/admin/dashboard.blade.php`
- `resources/views/admin/profil.blade.php`
- `resources/views/admin/sambutan.blade.php`
- `resources/views/admin/visi-misi.blade.php`
- `resources/views/admin/program-studi.blade.php`
- `resources/views/admin/fasilitas.blade.php`
- `resources/views/admin/berita.blade.php`
- `resources/views/admin/pengumuman.blade.php`
- `resources/views/admin/pengabdian/index.blade.php`
- `resources/views/admin/pengabdian/create.blade.php`
- `resources/views/admin/pengabdian/edit.blade.php`

### CSS dan JavaScript

- `resources/css/app.css` — gaya admin dari `prototype/admin/assets/admin.css` digabungkan (`.admin-nav-link`, `.admin-card`, `.admin-table`, `.admin-badge`, `.badge-*`, `.form-label`, `.form-input`, `.form-error`, `.btn*`, `.table-scroll`, `.admin-toast`, `.upload-zone`, `.admin-modal-backdrop`, dll).
- `resources/js/admin.js` — entry Vite terpisah; komponen Alpine: `adminShell`, `loginForm`, `newsManager`, `announcementManager`, `facilityManager`, `programManager`, `serviceManager`, `serviceForm`, `profileForm`, `greetingForm`, `visionMissionForm`; notifikasi toast, render ulang ikon Lucide melalui `MutationObserver` untuk konten dinamis Alpine.
- Ikon SVG inline prototipe dikonversi menjadi `<i data-lucide="...">` dan dirender oleh registry Lucide; logo/brand tetap SVG inline.
- Login admin hanya simulasi frontend: tidak memeriksa kredensial, tidak memuat kata sandi di HTML/JS, dan menampilkan pemberitahuan "Mode simulasi".
- Semua aksi simpan/edit/hapus menampilkan label "Simulasi:" pada toast dan hanya mengubah data di memori browser (belum ada database/backend CRUD).

## 3. Hasil Pengujian

| Pengujian | Hasil |
|---|---|
| Build aset (`npm run build`) | Berhasil, exit 0; `admin-*.js`, `app-*.css`, dan `icons-*.js` terbentuk di `public/build/assets/`. |
| `php artisan route:list --except-vendor` | 12 route admin + redirect `/admin` terdaftar dengan nama yang benar. |
| Akses 12 halaman admin via HTTP lokal | Semua status 200; `/admin` redirect 302; `/admin/pengabdian/{slug-tidak-ada}/edit` mengembalikan 404. |
| Chrome headless (Playwright) — 12 halaman | Tidak ada error console/page error; tidak ada horizontal overflow pada 1366 px dan 360 px; font Lora dan Poppins termuat; ikon Lucide terender semua; sidebar tampil di desktop dan off-screen di mobile; tombol hamburger tampil di mobile. |
| Login simulasi | Validasi field kosong tampil; pengisian email + kata sandi sembarang mengarahkan ke `/admin/dashboard`; tidak ada kata sandi hardcoded di HTML. |
| Logout | Modal konfirmasi tampil; "Ya, Keluar" mengarahkan ke `/admin/login`. |
| Kelola Profil | Validasi error tampil saat nama institusi dikosongkan; simpan menampilkan toast sukses; "Batalkan Perubahan" mengembalikan pratinjau ke nilai awal. |
| Kelola Sambutan | Form terisi data awal; simpan menampilkan toast sukses. |
| Kelola Visi & Misi | Tambah misi (4 → 5), tambah nilai institusi (3 → 4), simpan menampilkan toast sukses. |
| CRUD modal Berita, Pengumuman, Fasilitas, Program Studi | Modal tambah terbuka; validasi field wajib tampil; tambah data menutup modal dan menampilkan toast; pencarian menyaring baris; edit terisi data baris; hapus melalui modal konfirmasi (batal lalu konfirmasi) mengurangi baris dan menampilkan toast. |
| Kelola Pengabdian (daftar) | Pencarian "ASI" menyaring menjadi 1 baris; reset mengembalikan 6 baris; hapus melalui modal konfirmasi mengurangi jumlah baris; alert sukses tampil. |
| Tambah Pengabdian | Validasi menampilkan 7 error; file non-gambar ditolak dengan pesan format; unggah PNG menampilkan pratinjau data URL dan nama file; submit valid mengarahkan ke daftar dengan pesan berhasil. |
| Edit Pengabdian | Judul terisi dari slug; foto tersimpan tampil sebagai pratinjau; submit valid mengarahkan kembali ke daftar dengan pesan diperbarui. |
| Sidebar mobile | Sidebar awal pada posisi -264 px, tombol hamburger membuka sidebar ke 0 px, klik menu Berita menavigasi ke `/admin/berita`. |
| Regresi halaman publik | 10 halaman publik tetap status 200 setelah penambahan panel admin (diperiksa ulang dengan curl). |

## 4. Catatan

- Data dan aksi admin masih berupa simulasi frontend. Integrasi database, autentikasi, dan backend CRUD dikerjakan pada tahap berikutnya.
- Tidak ada `git push` yang dilakukan.
- `docs/prompt-blade-publik.md` dan `docs/prompt-blade-admin.md` disimpan sebagai bukti pengerjaan tahap konversi Blade.
