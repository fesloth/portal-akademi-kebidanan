# Prompt dan Hasil Pengerjaan — Konversi Halaman Publik ke Blade

## 1. Prompt Pengguna

```text
Konversi 10 halaman prototipe publik AKBIS di folder prototype/ menjadi
template Blade Laravel 13 tanpa mengubah desain yang sudah disetujui.

Ketentuan:
- Baca AGENTS.md, docs/PRD.md, dan dokumentasi prompt yang tersedia.
- Gunakan layout publik terpisah, komponen Blade yang dapat digunakan ulang
  (topbar, navbar, footer), controller khusus, dan named route.
- Pertahankan tema Warm Terracotta, font Lora + Poppins, ikon Lucide,
  Alpine.js, dan Tailwind CSS melalui Vite.
- Halaman publik dapat diakses tanpa login.
- Modul pengabdian masyarakat: daftar kegiatan dengan pencarian judul,
  filter kategori, dan halaman detail berdasarkan slug.
- Hanya data yang dipublikasikan yang tampil di halaman publik (data dummy).
- Responsif pada lebar 360 px dan 1366 px.
- Simpan prompt dan ringkasan pengerjaan ke docs/prompt-blade-publik.md.
- Jangan menghapus prototype, design, screenshots, atau dokumentasi sebelumnya.
- Jangan mengubah .env/APP_KEY dan jangan melakukan git push.
```

## 2. Ringkasan Pengerjaan

### Konfigurasi frontend

- `vite.config.js` — input Vite untuk `resources/css/app.css`, `resources/js/app.js`, dan `resources/js/admin.js`; font Lora & Poppins.
- `resources/css/app.css` — token Warm Terracotta (`#B85C4B`, `#70483D`, `#F3C6B8`, `#FFF5EB`, `#FFFFFF`, `#302520`), font, spacing, radius, breakpoint, utilitas `.icon-*`, `.container-page`, `.nav-link`, `.article-body`, dll.
- `resources/js/icons.js` — registry ikon Lucide, `initLucideIcons()` dan `refreshLucideIcons()`.
- `resources/js/app.js` — komponen Alpine halaman publik: `communityList`, `newsList`, `announcementList`, `contactForm`, scrollspy, inisialisasi ikon.

### Backend data dummy dan routing

- `app/Support/PortalData.php` — membaca `resources/data/portal.json`, menormalkan path gambar, mencari berita/kegiatan berdasarkan slug.
- `app/Http/Controllers/PublicPageController.php` — 10 method halaman publik.
- `routes/web.php` — named route publik: `home`, `profil`, `program-studi`, `fasilitas`, `berita.index`, `berita.show`, `pengumuman`, `pengabdian.index`, `pengabdian.show`, `kontak`.
- `resources/data/portal.json` — data dummy hasil ekstraksi prototipe.
- `public/assets/images/` — aset gambar prototipe yang dipakai halaman publik dan admin.

### Tampilan Blade

- `resources/views/layouts/public.blade.php`
- `resources/views/partials/topbar.blade.php`, `navbar.blade.php`, `footer.blade.php`
- `resources/views/public/home.blade.php`
- `resources/views/public/profil.blade.php`
- `resources/views/public/program-studi.blade.php`
- `resources/views/public/fasilitas.blade.php`
- `resources/views/public/berita/index.blade.php`, `berita/show.blade.php`
- `resources/views/public/pengumuman.blade.php`
- `resources/views/public/pengabdian/index.blade.php`, `pengabdian/show.blade.php`
- `resources/views/public/kontak.blade.php`

## 3. Hasil Pengujian

| Pengujian | Hasil |
|---|---|
| Build aset (`npm run build`) | Berhasil, exit 0; CSS dan JS publik terkompilasi ke `public/build/assets/`. |
| `php artisan route:list --except-vendor` | 10 route publik terdaftar dengan named route yang benar. |
| Akses 10 halaman publik via HTTP lokal | Semua mengembalikan status 200: `/`, `/profil`, `/program-studi`, `/fasilitas`, `/berita`, `/pengumuman`, `/pengabdian`, `/kontak`, `/berita/{slug}`, `/pengabdian/{slug}`. |
| Slug tidak ditemukan | `/berita/{slug-tidak-ada}` dan `/pengabdian/{slug-tidak-ada}` mengembalikan 404 (diuji sebelumnya dengan curl). |
| Regresi setelah penambahan panel admin | 10 halaman publik tetap status 200 (diperiksa ulang dengan curl). |
| Tampilan desktop 1366 px dan mobile 360 px | Diuji dengan Chrome headless (Playwright) pada tahap sebelumnya: navigasi, hamburger menu, pencarian/filter, dan tanpa horizontal scroll. |
| Dokumentasi | `docs/prompt-blade-publik.md` (dokumen ini) dan `docs/prompt-konfigurasi-frontend.md`. |

Catatan: halaman publik masih membaca data dummy JSON (`resources/data/portal.json`); integrasi database dan autentikasi belum diimplementasikan pada tahap ini. Setelah tahap database, data dummy tersebut tetap dipertahankan agar desain dan tampilan tidak berubah sampai tahap integrasi backend.
