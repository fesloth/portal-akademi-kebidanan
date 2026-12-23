# Dokumentasi Prompt Frontend

## 1. Tujuan Pengembangan Frontend

Membangun prototipe antarmuka Portal Akademi Kebidanan Bina Sehat (AKBIS)
menggunakan HTML5, Tailwind CSS, Alpine.js, dan Lucide Icons sesuai pedoman
`AGENTS.md` dan `docs/PRD.md`. Prototipe mencakup:

- 10 halaman publik: beranda, profil, program studi, fasilitas, berita,
  detail berita, pengumuman, pengabdian masyarakat, detail pengabdian
  masyarakat, dan kontak.
- 12 halaman administrator: login, dashboard, profil institusi, sambutan
  direktur, visi dan misi, program studi, fasilitas, berita, pengumuman,
  daftar pengabdian masyarakat, tambah pengabdian, dan edit pengabdian.
- Modul khusus `community_services` (pengabdian masyarakat) pada sisi publik
  dan administrator.
- Tema Warm Terracotta, tipografi Lora (heading) dan Poppins (body),
  responsif pada lebar 1366 px dan 360 px.

Prototipe ini bersifat statis (frontend saja). Laravel, database, autentikasi
nyata, dan deployment belum dibuat.

## 2. Prompt Pembuatan Prototipe HTML

Pengembangan diminta secara bertahap melalui prompt berikut (ringkasan):

1. Membuat prototipe halaman publik sesuai desain Google Stitch di folder
   `design/` dengan Tailwind CSS dan Alpine.js, tanpa React/Vue/Bootstrap.
2. Menyesuaikan seluruh halaman publik dengan tema Warm Terracotta:
   - Primary `#B85C4B`, Secondary `#70483D`, Accent `#F3C6B8`
   - Background `#FFF5EB`, Surface `#FFFFFF`, Text `#302520`
   - Heading Lora, body Poppins.
3. Menambahkan modul pengabdian masyarakat: daftar kegiatan dengan pencarian
   judul, filter kategori, pagination, dan halaman detail.
4. Mengganti seluruh ikon Material Symbols menjadi Lucide Icons dengan ukuran
   konsisten (topbar 16 px, navigasi/tombol 18 px, kartu 24 px, ikon unggulan
   32 px).
5. Memastikan tidak ada horizontal scroll pada 1366 px dan 360 px, serta
   navigasi mobile menggunakan menu hamburger.
6. Membuat prototipe panel administrator di `prototype/admin/` sesuai desain
   Stitch (`06-login-admin`, `07-dashboard-admin`,
   `08-kelola-pengabdian`, `09-tambah-pengabdian`, `10-edit-pengabdian`),
   dengan halaman lain dikembangkan secara konsisten.
7. Mensimulasikan login/logout, CRUD, pencarian, filter, pagination, unggah
   gambar (pratinjau), notifikasi sukses/error, dan konfirmasi hapus tanpa
   backend nyata.
8. Melakukan audit keseluruhan frontend (publik dan admin) tanpa mengubah
   `design/`, tanpa instalasi Laravel, dan tanpa membuat database.

## 3. Hasil Generate OpenCode

Struktur utama yang dihasilkan:

- `prototype/assets/css/style.css`: gaya publik, token warna, dan kelas
  `.icon-*` untuk Lucide.
- `prototype/assets/js/tailwind-config.js`: konfigurasi token Tailwind.
- `prototype/assets/js/data.js`: data dummy halaman publik.
- `prototype/assets/js/main.js`: komponen Alpine halaman publik
  (navigasi, filter, pencarian, detail, formulir kontak).
- `prototype/assets/images/`: foto-foto kegiatan dan fasilitas.
- `prototype/*.html`: 10 halaman publik.
- `prototype/admin/assets/admin.css`: gaya khusus panel administrator.
- `prototype/admin/assets/admin-data.js`: data dummy admin (6 kegiatan
  pengabdian, 6 berita, 6 pengumuman, 1 program studi, 4 fasilitas, profil,
  sambutan, visi & misi).
- `prototype/admin/assets/admin.js`: komponen Alpine `adminShell`,
  `loginForm`, `newsManager`, `announcementManager`, `facilityManager`,
  `programManager`, `serviceManager`, `serviceForm`, `profileForm`,
  `greetingForm`, `visionMissionForm`, serta `showToast()`.
- `prototype/admin/assets/images/login-campus.png`: foto halaman login.
- `prototype/admin/*.html`: 12 halaman administrator.
- Ikon Lucide disematkan langsung sebagai SVG inline (tanpa dependensi ikon
  eksternal saat runtime).

## 4. Pengujian Desktop 1366px

Pengujian otomatis dilakukan dengan Playwright (Chrome headless) melalui server
lokal `python -m http.server 8765` di folder `prototype/`.

- **Halaman publik**: seluruh 10 halaman dimuat pada 1366 px, tidak ada
  horizontal overflow, navigasi desktop dan tautan antarhalaman berfungsi,
  pencarian/filter/pagination berita dan pengabdian berjalan, detail berita
  dan detail pengabdian (termasuk 5 kartu informasi, galeri 3 foto, 3 kegiatan
  terkait) tampil, serta formulir kontak memvalidasi dan menampilkan pesan
  sukses.
- **Halaman admin**: seluruh 12 halaman dimuat pada 1366 px tanpa overflow,
  sidebar aktif sesuai halaman, dropdown profil dan modal berfungsi.
- **Hasil**: `verify.js` publik 190 cek, 0 gagal; `admin_verify.js` 170 cek,
  0 gagal (mencakup juga pengujian mobile dan interaksi).

## 5. Pengujian Mobile 360px

- **Halaman publik**: seluruh 10 halaman diuji pada 360 px; tidak ada
  horizontal overflow, menu hamburger membuka/menutup navigasi, kartu dan
  gambar menyesuaikan layar.
- **Halaman admin**: seluruh 12 halaman diuji pada 360 px; sidebar tersembunyi
  di luar layar dan dapat dibuka melalui tombol hamburger, tabel lebar
  menggulir di dalam kontainer `.table-scroll` sehingga halaman tidak melebar,
  daftar pengabdian menampilkan kartu mobile sebagai pengganti tabel desktop.
- **Hasil**: tidak ada horizontal overflow pada seluruh halaman; ukuran ikon
  konsisten; lolos audit ikon dan axe-core.

## 6. Revisi Frontend

Revisi yang dilakukan selama pengembangan dan audit:

1. Mengganti seluruh Material Symbols dengan Lucide Icons inline dan
   menyeragamkan ukuran ikon (16/18/24/32 px) serta `flex-shrink: 0`.
2. Memperbaiki masalah aksesibilitas halaman publik: elemen `<aside>` pada
   topbar, perubahan `<dl>/<dt>/<dd>` menjadi `<div>/<span>` pada halaman
   detail agar tidak melanggar aturan `definition-list`/`dlitem`.
3. Memperbaiki skrip pengujian publik yang masih mencari `main aside dl > div`
   setelah perubahan struktur detail pengabdian (bukan cacat halaman).
4. Menambahkan dokumentasi audit ini dan bukti tangkapan layar di
   `screenshots/frontend/`.

## 7. Hasil Akhir Frontend

- Seluruh halaman publik dan admin dapat dibuka tanpa login (publik) atau
  melalui simulasi login (admin).
- Desain konsisten dengan tema Warm Terracotta dan tipografi Lora/Poppins.
- Seluruh ikon menggunakan Lucide inline dengan ukuran konsisten.
- Responsif pada 1366 px dan 360 px tanpa horizontal scroll.
- Audit statis: 22 halaman, 618 tautan, 139 aset, 43 gambar, 628 ikon,
  **0 masalah** (tidak ada tautan rusak, aset hilang, id duplikat, atau sisa
  Material Symbols).
- Audit ikon dan aksesibilitas: 22 halaman × 2 viewport, 0 kegagalan ikon;
  axe-core 4.10.2 pada 22 halaman, 0 jenis pelanggaran.
- Sintaks JavaScript seluruh berkas (`admin.js`, `admin-data.js`,
  `main.js`, `data.js`, `tailwind-config.js`) valid.

## 8. Prompt Implementasi Halaman Administrator

Ringkasan prompt:

> Buat prototipe frontend halaman administrator AKBIS di `prototype/admin/`
> dengan HTML5, Tailwind CSS (Play CDN), Alpine.js, dan Lucide Icons inline.
> Wajib tersedia 12 halaman: Login Administrator, Dashboard, Kelola Profil
> Institusi, Kelola Sambutan Direktur, Kelola Visi dan Misi, Kelola Program
> Studi, Kelola Fasilitas, Kelola Berita, Kelola Pengumuman, Kelola Pengabdian
> Masyarakat, Tambah Pengabdian Masyarakat, dan Edit Pengabdian Masyarakat.
> Sertakan sidebar/topbar responsif, menu aktif, kartu statistik, tabel dummy,
> pencarian dan filter, pagination, form tambah/edit, modal konfirmasi hapus,
> notifikasi sukses/error, pratinjau unggah gambar, badge status, dan
> konfirmasi logout. Jangan mengubah halaman publik yang sudah ada, folder
> `design/`, `AGENTS.md`, maupun `docs/PRD.md`. Jangan menginstal Laravel atau
> membuat database.

Ketentuan simulasi:

- Login dummy: email `admin@akbisbinasehat.ac.id`, kata sandi `admin123`.
  Kredensial salah menampilkan pesan kesalahan; kredensial benar diarahkan ke
  `index.html`.
- Data disimpan di memori browser melalui `admin-data.js` sehingga perubahan
  kembali ke data awal setelah halaman dimuat ulang.
- Field formulir pengabdian: judul kegiatan, kategori, deskripsi, lokasi,
  tanggal pelaksanaan, penyelenggara, foto kegiatan, dan status publikasi.

## 9. Hasil Implementasi Administrator

- **Halaman**: `login.html`, `index.html`, `profil.html`, `sambutan.html`,
  `visi-misi.html`, `program-studi.html`, `fasilitas.html`, `berita.html`,
  `pengumuman.html`, `pengabdian.html`, `pengabdian-tambah.html`, dan
  `pengabdian-edit.html`.
- **Shell admin**: sidebar tetap pada desktop, overlay + hamburger pada mobile,
  topbar dengan breadcrumb dan dropdown profil, konfirmasi logout.
- **Dashboard**: 5 kartu statistik (berita, pengumuman, program studi,
  fasilitas, pengabdian), aksi cepat tambah berita/pengumuman/pengabdian,
  daftar pengabdian terbaru, berita terbaru, dan pengumuman terbaru.
- **CRUD berbasis modal** untuk program studi, fasilitas, berita, dan
  pengumuman: validasi field, pencarian, filter kategori/status, reset filter,
  pagination, badge status, notifikasi, dan modal konfirmasi hapus.
- **Pengabdian masyarakat**: 3 kartu statistik (total, dipublikasikan, draft),
  pencarian judul/lokasi, filter kategori dan status, tabel desktop + kartu
  mobile, notifikasi sukses/error yang dapat ditutup, modal hapus, serta
  redirect dengan pesan setelah tambah/edit.
- **Form pengabdian**: dua kolom, validasi 7 field, validasi tipe file
  JPG/PNG/WEBP maksimal 2 MB, pratinjau gambar dan nama berkas, mode edit
  memuat data sesuai parameter `?slug=`.
- **Pengaturan**: profil institusi (dengan pratinjau reaktif), sambutan
  direktur (unggah/hapus foto), visi & misi (tambah/hapus misi dan nilai).

## 10. Pengujian Halaman Administrator

Hasil pengujian otomatis terbaru (Playwright Chrome headless, viewport 1366 px
dan 360 px):

| Lingkup | Jumlah cek | Gagal |
|---|---:|---:|
| Halaman publik (`verify.js`) | 190 | 0 |
| Halaman administrator (`admin_verify.js`) | 170 | 0 |
| Audit ikon & aksesibilitas (`audit_icons_a11y.js`) | 0 kegagalan ikon, 22/22 halaman axe 0 pelanggaran | 0 |
| Audit statis HTML/CSS/JS (`static_audit.py`) | 22 halaman, 618 tautan, 139 aset, 43 gambar, 628 ikon | 0 |

Rincian cakupan `admin_verify.js`:

1. Semua 12 halaman pada 1366 px dan 360 px: tidak ada overflow horizontal,
   ikon sesuai token ukuran, gambar tampil, tepat satu `h1`, sidebar aktif
   tunggal, tidak ada error konsol/pageerror/request gagal (peringatan
   produksi Tailwind Play CDN diabaikan sesuai rencana).
2. Login: error awal tersembunyi, kredensial salah menampilkan pesan, kredensial
   benar mengarah ke `index.html`, tombol tampilkan kata sandi berfungsi.
3. Dashboard: 5 kartu statistik, judul sambutan, tautan tambah pengabdian.
4. CRUD Berita: modal `?tambah=1`, validasi, tambah, toast, pencarian, reset,
   pagination ke halaman 2, filter Draft, edit, batal hapus, konfirmasi hapus,
   empty state.
5. CRUD Program Studi, Fasilitas, Pengumuman: tambah, cari, edit, hapus.
6. Kelola Pengabdian: 6 baris awal dan statistik 6/4/2, pencarian, filter
   kategori dan status, empty state, reset, tutup notifikasi, hapus dan
   statistik turun, notifikasi terbarui.
7. Tambah Pengabdian: validasi 7 field, penolakan file `.txt`, pratinjau foto,
   simpan dan redirect `?pesan=ditambah`, notifikasi sukses.
8. Edit Pengabdian: pemuatan data sesuai `?slug=`, pratinjau foto tersimpan,
   simpan dan redirect `?pesan=diperbarui`.
9. Profil, Sambutan, Visi & Misi: validasi, simpan, pratinjau reaktif, tambah
   misi dan nilai.
10. Logout: dropdown profil, modal konfirmasi, redirect ke `login.html`.
11. Mobile 360 px: sidebar tersembunyi, hamburger membuka/menutup, kartu
    mobile tampil, tabel desktop tersembunyi.

Bukti tangkapan layar tersimpan di `screenshots/frontend/`:
`admin-login-1366.png`, `admin-dashboard-1366.png`,
`admin-dashboard-360.png`, `admin-pengabdian-1366.png`,
`admin-pengabdian-360.png`, `admin-tambah-1366.png`,
`admin-tambah-360.png`, dan `admin-berita-1366.png`.

## 11. Revisi Halaman Administrator

Temuan dan perbaikan selama audit frontend:

1. **Kesalahan sintaks `admin.js`**: getter objek ditulis `get filtered: function ()`
   sehingga berkas gagal di-parse dan seluruh komponen Alpine tidak terdaftar.
   Diperbaiki menjadi `get filtered() { ... }` (9 getter) lalu diverifikasi
   dengan `node --check`.
2. **Filter tidak mereset halaman**: saat berada di halaman 2 lalu memilih
   filter status/kategori, hasil bisa kosong. Ditambahkan `$watch` untuk
   `search`, `category`, dan `status` agar `page` kembali ke 1 pada `makeCrud`
   dan `serviceManager`.
3. **Konteks `this` hilang** di `serviceManager.get filtered` karena memakai
   `function ()` di dalam `.filter()`; diperbaiki dengan menyimpan `self = this`.
4. **Fungsi `removePhoto` tidak tersedia** pada `greetingForm` padahal dipakai
   tombol hapus foto di `sambutan.html`; fungsi ditambahkan.
5. **Salah ketik nama ikon** `megapahone` pada halaman pengumuman diperbaiki
   menjadi `megaphone`; judul modal tambah/edit yang sebelumnya rusak akibat
   penggabungan string diperbaiki di generator.
6. **Ukuran ikon pesan error** pada halaman pengaturan memakai token topbar
   (16 px); diseragamkan menjadi token tombol (18 px).
7. **Ikon info login tidak rata tengah** karena kelas `mt-0.5`; margin dihapus
   sehingga selisih perataan 3,5 px hilang.
8. **Pelanggaran axe-core di halaman profil admin**: `<dl>/<dt>/<dd>` tidak
   valid secara struktur; diganti `<div>/<span>` sehingga axe-core melaporkan
   0 pelanggaran.
9. **Entitas HTML tampil literal**: data dummy di `admin-data.js` berisi
   `&amp;` yang dirender melalui `x-text` sehingga tampil sebagai teks
   "&amp;". Diganti menjadi `&` (4 lokasi) dan dipindai ulang pada 22 halaman
   dengan hasil 0 artefak entitas.

## 12. Audit Menyeluruh Frontend (Publik dan Admin)

**Tanggal audit**: 23 Desember 2026
**Lingkungan**: Windows, Python 3 (server statis `http.server` port 8765),
Node.js v24.19.0, Playwright dengan Chrome headless, axe-core 4.10.2.

### 12.1 Ringkasan Hasil per Aspek

| No | Aspek yang diaudit | Metode | Hasil aktual |
|---|---|---|---|
| 1 | Seluruh halaman dan navigasi | Playwright memuat 22 halaman (10 publik + 12 admin), statis tautan | 22 halaman dimuat; 618 tautan lokal valid; navigasi/breadcrumb/sidebar berfungsi; 0 tautan rusak |
| 2 | Konsistensi desain Warm Terracotta | Pemeriksaan kelas warna Tailwind kustom, pemindaian warna default Tailwind di HTML/CSS/JS, inspeksi tangkapan layar | Tidak ada warna default Tailwind di luar palet; palet dan font konsisten di halaman publik dan admin |
| 3 | Posisi dan ukuran Lucide Icons | Skrip audit ikon pada 22 halaman × 2 viewport (ukuran token, perataan, `flex-shrink`) | 0 kegagalan ikon; 628 ikon inline; tidak ada Material Symbols tersisa |
| 4 | Responsivitas 1366 px dan 360 px | Pengukuran `scrollWidth - innerWidth`, tangkapan layar, uji sidebar mobile | 0 overflow horizontal pada seluruh halaman di kedua viewport |
| 5 | Sidebar, navbar, dropdown, modal | Playwright: hamburger mobile, dropdown profil, modal tambah/edit/hapus/logout | Semua buka/tutup sesuai harapan; modal hapus dapat dibatalkan |
| 6 | Simulasi login dan logout | Playwright: kredensial salah/benar, toggle sandi, dropdown, konfirmasi logout | Validasi salah tampil, login benar redirect ke dashboard, logout redirect ke login |
| 7 | Simulasi tambah, edit, hapus | Playwright untuk berita, program studi, fasilitas, pengumuman, pengabdian | Semua alur berhasil dengan toast/notifikasi dan statistik terbarui |
| 8 | Pencarian, filter, pagination | Playwright: pencarian, filter kategori/status, reset, halaman 2 | Semua berfungsi; filter mereset halaman ke 1; empty state tampil saat tidak ada hasil |
| 9 | Pratinjau unggah gambar | Playwright: unggah PNG valid, tolak `.txt`, unggah foto sambutan | Pratinjau dan nama berkas tampil; format salah ditolak dengan pesan |
| 10 | Broken links dan missing assets | Audit statis 22 halaman, tautan, `src`, `href`, anchor | 0 masalah: tidak ada tautan/aset/anchor rusak |
| 11 | Error HTML, CSS, JavaScript | Audit statis struktur HTML, `node --check` 5 berkas JS, pemantauan konsol/request Playwright | 0 kesalahan sintaks JS; 0 error konsol/pageerror/request gagal (kecuali peringatan produksi Tailwind CDN); axe-core 0 pelanggaran pada 22 halaman |
| 12 | Aksesibilitas otomatis | axe-core 4.10.2 pada 22 halaman | 22/22 halaman: 0 jenis pelanggaran |

### 12.2 Ringkasan Perbaikan

Seluruh temuan pada bagian 11 telah diperbaiki dan diuji ulang. Setelah
perbaikan terakhir, hasil pengujian adalah:

- `verify.js` (publik): **190 cek, 0 gagal**
- `admin_verify.js` (admin): **170 cek, 0 gagal**
- `audit_icons_a11y.js`: **0 kegagalan ikon, 22/22 halaman axe 0 pelanggaran**
- `static_audit.py`: **22 halaman, 0 masalah**
- `check_entities.js`: **0 artefak entitas HTML**

### 12.3 Pengujian yang Belum Dapat Dilakukan

Hal-hal berikut belum diuji dan tidak diklaim berhasil:

1. **Backend Laravel, database MySQL/PostgreSQL, Supabase, autentikasi nyata,
   dan penyimpanan unggahan permanen** — belum dibuat karena proyek masih
   berupa prototipe frontend statis; data hanya tersimpan di memori browser
   dan hilang saat halaman dimuat ulang.
2. **Deployment Vercel dan koneksi database online** — belum dilakukan.
3. **Peramban lain dan perangkat fisik** — pengujian hanya pada Chrome
   headless (mesin Playwright); Firefox, Safari, Edge, serta perangkat
   sentuh nyata belum diuji.
4. **Pembaca layar nyata (NVDA/VoiceOver) dan pengujian keyboard manual
   menyeluruh** — baru dilakukan audit otomatis axe-core.
5. **Mode offline / kegagalan CDN** — halaman membutuhkan internet untuk
   Tailwind Play CDN, Alpine.js, dan Google Fonts; perilaku tanpa internet
   belum diuji.
6. **Peringatan Tailwind Play CDN** — peringatan "should not be used in
   production" masih muncul di konsol karena memang menggunakan CDN sesuai
   ketentuan prototipe; belum ada build CSS produksi.
7. **Pengujian beban, keamanan aplikasi nyata (CSRF, hashing, validasi
   server), dan kompatibilitas data lintas database** — belum relevan pada
   prototipe statis.

### 12.4 Cara Menjalankan Ulang Pratinjau

1. Jalankan server statis dari folder `prototype/`:
   `python -m http.server 8765 --bind 127.0.0.1`
2. Buka halaman publik: `http://127.0.0.1:8765/index.html`
3. Buka panel admin: `http://127.0.0.1:8765/admin/login.html`
4. Login simulasi: `admin@akbisbinasehat.ac.id` / `admin123`
