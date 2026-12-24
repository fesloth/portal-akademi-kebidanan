# Prompt dan Hasil Pengerjaan — CRUD Kegiatan Pengabdian Masyarakat AKBIS

## 1. Prompt Pengguna

Implementasikan CRUD penuh modul khusus **Kegiatan Pengabdian Masyarakat** (`community_services`)
yang terintegrasi antara panel admin dan halaman publik, dengan ketentuan:

1. Gunakan model `CommunityService`, resource controller untuk admin, dan controller publik untuk daftar/detail.
2. Validasi memakai Form Request (`StoreCommunityServiceRequest`, `UpdateCommunityServiceRequest`).
3. Slug unik dibuat otomatis dari judul saat tambah dan **dipertahankan** saat edit.
4. Gunakan named route + middleware `auth` dan `admin`, CSRF, serta method spoofing (`PUT`/`DELETE`).
5. Validasi gambar: JPG, JPEG, PNG, WebP, maksimal 2 MB.
6. Simpan gambar dengan Laravel Storage (disk `uploads`, bawaan lokal `storage/app/public`),
   siap diarahkan ke penyimpanan persisten seperti Supabase Storage di Vercel.
7. Saat gambar diganti atau data dihapus, hapus gambar lama yang dikelola aplikasi,
   tetapi **jangan pernah** menghapus aset bawaan `public/assets/images/*`.
8. Pagination mempertahankan parameter pencarian/filter (`withQueryString`).
9. Modul pengabdian tidak lagi memakai data dummy; halaman publik hanya menampilkan status `published`,
   draft mengembalikan 404 termasuk saat membuka URL detail secara langsung.
10. Jangan mengubah desain Warm Terracotta dan tampilan Blade yang sudah ada.
11. Dokumentasi dan bukti pengujian; pengujian memakai database testing terpisah dari `db_akbis`.

## 2. Ringkasan Perubahan

### Model — `app/Models/CommunityService.php`
- Konstanta `CATEGORIES` (4 kategori), `STATUSES` (`draft`, `published`), `IMAGE_DISK = 'uploads'`,
  `IMAGE_DIRECTORY = 'community-services'`.
- `getRouteKeyName()` = `slug`, sehingga route binding admin dan URL publik berbasis slug.
- Scope `published()` untuk menyaring kegiatan yang tayang.
- Helper tampilan:
  - `imageUrl()`: mendukung aset bawaan (`assets/...` → `asset()`), URL penuh, dan file unggahan
    (driver lokal → `asset('storage/...')`, driver remote → `Storage::disk('uploads')->url()`).
  - `hasManagedImage()`: menandai gambar milik aplikasi (bukan aset bawaan/URL eksternal).
  - `formattedEventDate()`, `excerpt()`, `statusLabel()`, `descriptionParagraphs()`.

### Validasi — `app/Http/Requests/Admin/`
- `StoreCommunityServiceRequest`:
  - `title`: wajib, string, 5–255 karakter
  - `category`: wajib, salah satu `CommunityService::CATEGORIES`
  - `description`: wajib, minimal 20 karakter
  - `location`, `organizer`: wajib, maksimal 255 karakter
  - `event_date`: wajib, format tanggal valid
  - `image`: wajib, file, gambar, `mimes:jpg,jpeg,png,webp`, `max:2048` (KB = 2 MB)
  - `status`: wajib, `draft` atau `published`
  - Pesan kesalahan berbahasa Indonesia dan `authorize()` memeriksa `isAdmin()`.
- `UpdateCommunityServiceRequest`: mewarisi aturan tambah, tetapi `image` bersifat `nullable`
  (foto lama dipertahankan bila tidak ada unggahan baru).

### Controller Admin — `app/Http/Controllers/Admin/CommunityServiceController.php`
| Method | Fungsi |
|---|---|
| `index` | Daftar kegiatan (6 per halaman), pencarian judul (`whereLike`, kompatibel MySQL & PostgreSQL), filter kategori, filter status, pagination `withQueryString()`, statistik total/published/draft. |
| `create` | Form tambah (kategori & status dari konstanta model). |
| `store` | Validasi Form Request, slug unik otomatis (`judul`, `judul-2`, dst.), simpan gambar ke disk `uploads` folder `community-services`, simpan data; bila DB gagal, file yang sudah terunggah dibersihkan. |
| `edit` | Form edit berdasarkan slug. |
| `update` | Slug tidak diubah. Bila ada gambar baru: unggah, perbarui data, lalu hapus gambar lama **hanya jika** berada di folder `community-services/` (gambar bawaan `assets/...` tidak pernah dihapus). Bila DB gagal, gambar baru dibersihkan. |
| `destroy` | Hapus data (konfirmasi di UI), lalu hapus file gambar hanya jika berada di folder `community-services/`. |

### Controller Publik — `app/Http/Controllers/PublicPageController.php`
- `home()`: mengirim 4 kegiatan `published` terbaru ke beranda.
- `pengabdianIndex()`: hanya `published()`, pencarian `q`, filter `kategori`, 6 kartu per halaman,
  `withQueryString()`.
- `pengabdianShow()`: `published()->where('slug', ...)->firstOrFail()` → draft/slug tidak ada = 404;
  menampilkan 3 kegiatan published lain sebagai "Kegiatan Lainnya".

### Route — `routes/web.php`
```
GET    /pengabdian                              pengabdian.index
GET    /pengabdian/{slug}                       pengabdian.show
GET    /admin/pengabdian                        admin.pengabdian.index     (auth + admin)
POST   /admin/pengabdian                        admin.pengabdian.store     (auth + admin)
GET    /admin/pengabdian/tambah                 admin.pengabdian.create    (auth + admin)
GET    /admin/pengabdian/{communityService}/edit admin.pengabdian.edit     (auth + admin)
PUT    /admin/pengabdian/{communityService}     admin.pengabdian.update    (auth + admin)
DELETE /admin/pengabdian/{communityService}     admin.pengabdian.destroy   (auth + admin)
```
`AdminPageController` tidak lagi menangani pengabdian; dashboard admin kini menampilkan
jumlah dan 5 kegiatan terbaru dari database.

### Tampilan & Interaksi
- Admin:
  - `resources/views/admin/pengabdian/index.blade.php`: tabel server-side + kartu mobile, form GET
    pencarian/kategori/status, pagination, notifikasi flash `success`/`error`, tombol hapus membuka
    modal konfirmasi (`x-admin.confirm-modal`) lalu mengirim form POST + `@method('DELETE')` + `@csrf`.
  - `create.blade.php` & `edit.blade.php`: form `multipart/form-data` dengan `@csrf`
    (edit ditambah `@method('PUT')`), menampilkan error validasi server per kolom dan alert ringkas,
    nilai lama (`old()`) dipertahankan, pratinjau foto dan validasi tipe/ukuran di sisi klien.
  - `resources/js/admin.js`: `serviceManager` diganti `serviceIndex()` (state modal hapus);
    `serviceForm()` kini hanya mengelola pratinjau/batal pilihan foto, tanpa redirect atau toast simulasi.
- Publik:
  - `resources/views/public/pengabdian/index.blade.php`: kartu dari database, hero tetap,
    form GET pencarian + kategori, empty state, dan komponen pagination
    `resources/views/partials/pagination.blade.php`.
  - `resources/views/public/pengabdian/show.blade.php`: detail dari database, paragraf deskripsi,
    kartu informasi, dan daftar kegiatan lain.
  - `resources/views/public/home.blade.php`: bagian pengabdian menampilkan kegiatan published terbaru
    dari database (termasuk empty state).
  - `resources/js/app.js`: komponen simulasi `communityList` dihapus karena daftar kini server-side.
- `resources/views/admin/dashboard.blade.php`: statistik dan tabel kegiatan memakai database.

### Penyimpanan Gambar — `config/filesystems.php`
Ditambahkan disk `uploads`:
- Lokal (default `UPLOADS_DISK=local`): `storage/app/public`, URL `/storage`, dapat diakses setelah
  `php artisan storage:link` (sudah dijalankan di lingkungan lokal).
- Produksi (`UPLOADS_DISK=s3`): driver S3-compatible untuk Supabase Storage, memakai variabel
  `SUPABASE_STORAGE_*` (contoh tersedia di `.env.example` tanpa kredensial asli).
  Di Vercel filesystem bersifat sementara, sehingga unggahan produksi perlu disk S3/Supabase Storage.

Gambar bawaan hasil seeder (`assets/images/ks-*.png`) tetap aman di `public/assets/images`
dan tidak pernah dihapus oleh aksi edit/hapus.

### Pengujian
- `phpunit.xml`: database testing diarahkan ke MySQL `db_akbis_test` (terpisah dari `db_akbis`).
  Database testing dibuat dengan `CREATE DATABASE db_akbis_test ...` dan hanya database ini yang
  di-refresh oleh `RefreshDatabase` saat pengujian.
- `tests/Feature/CommunityServiceAdminTest.php` (20 tes): akses tamu & non-admin, daftar, tambah valid,
  slug unik, validasi field, validasi format & ukuran gambar, CSRF/enctype/form edit,
  edit + slug tetap, ganti gambar menghapus gambar lama, aset bawaan tidak terhapus, hapus data + gambar,
  hapus dengan gambar bawaan, 404 slug tidak ada, pencarian/filter admin, pagination + query string,
  notifikasi gagal.
- `tests/Feature/CommunityServicePublicTest.php` (10 tes): hanya published tampil, empty state,
  detail + paragraf + kegiatan terkait, draft 404 via URL langsung, slug tidak ada 404,
  pencarian publik, filter kategori, pagination + query string, beranda dari DB,
  alur draft → published lewat admin baru tampil di publik.
- `tests/Feature/ExampleTest.php` memakai `RefreshDatabase` agar berjalan di database testing.

## 3. Hasil Pengujian Sebenarnya (24 Desember 2026)

| Pemeriksaan | Hasil |
|---|---|
| `php artisan test` (MySQL `db_akbis_test`) | **46 tes lulus, 327 assertion** |
| `php artisan route:list --path=pengabdian` | 8 route terdaftar sesuai tabel di atas |
| `npm run build` | Berhasil (Vite + Tailwind + Alpine) |
| Uji browser Playwright (Chrome) di `http://127.0.0.1:8003` | **39/39 pemeriksaan lulus** |
| Cek HTTP dasar | `/` 200, `/pengabdian` 200, `/pengabdian/edukasi-kesehatan-ibu-hamil` 200, `/pengabdian/tidak-ada` 404, `/admin/pengabdian` 302 ke login untuk tamu |

Rincian uji browser:
- Login admin, daftar seeded (4 kegiatan) dan statistik dari database.
- Submit form kosong → error validasi server tampil; tipe file tidak didukung ditolak di klien.
- Tambah kegiatan dengan unggah gambar (pratinjau tampil, file tersimpan di disk `uploads`,
  slug otomatis, notifikasi sukses, redirect ke daftar).
- Pencarian & filter kategori publik, pencarian/filter status admin, detail publik menampilkan
  gambar dari `/storage/community-services/...` dan paragraf deskripsi.
- Edit judul + ubah ke draft: slug tetap, draft 404 di URL langsung dan hilang dari daftar publik;
  dipublikasikan kembali → 200 dan tampil lagi.
- Hapus melalui modal konfirmasi: data, gambar di disk, dan halaman publik ikut terhapus.
- Tampilan 360 px tanpa horizontal scroll pada halaman admin (daftar, tambah) dan publik (daftar, detail).
- Tidak ada console error di browser.

Catatan: data uji browser sudah dibersihkan kembali (database `db_akbis` tetap 4 kegiatan seeded,
folder `storage/app/public/community-services` kosong), dan storage palsu dipakai saat PHPUnit
sehingga pengujian tidak menulis ke penyimpanan asli.

## 4. Instruksi Pengujian Manual

1. Jalankan server lokal dan pastikan `php artisan storage:link` sudah dijalankan.
2. Login sebagai admin di `/admin/login`.
3. Buka `/admin/pengabdian` → cek statistik, daftar, pencarian, filter kategori/status, pagination.
4. Klik **Tambah Kegiatan**, coba simpan kosong (lihat pesan error), lalu isi lengkap dengan foto
   JPG/PNG/WebP ≤ 2 MB dan simpan → cek notifikasi sukses dan baris baru.
5. Buka `/pengabdian` dan detail kegiatan baru; coba cari dan filter kategori.
6. Edit kegiatan: ubah judul/status tanpa mengganti foto (foto lama tetap), lalu ganti foto
   (foto lama di folder `community-services` terhapus), ubah ke draft → URL publik harus 404,
   publikasikan kembali → tampil lagi.
7. Klik **Hapus** → pastikan modal konfirmasi muncul, setujui → data dan file gambar terhapus;
   aset bawaan `public/assets/images/ks-*.png` tetap ada.
8. Coba akses langsung CRUD admin dari jendela penyamaran tanpa login → diarahkan ke `/admin/login`.
9. Periksa tampilan pada lebar 360 px dan 1366 px.
