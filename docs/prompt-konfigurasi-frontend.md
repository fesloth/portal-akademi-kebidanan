# Dokumentasi Konfigurasi Frontend Laravel AKBIS

## 1. Tujuan

Mengonfigurasi pipeline frontend Laravel 13 proyek Portal Akademi Kebidanan
Bina Sehat (AKBIS) menggunakan Tailwind CSS 4, Alpine.js, Lucide Icons, dan
Vite, serta menerapkan design system Warm Terracotta pada aset Laravel.
Tahap ini hanya konfigurasi frontend: belum mengubah prototipe, belum
mengonversi HTML ke Blade, belum membuat database, dan belum melakukan push.

## 2. Prompt yang Digunakan

> Lanjutkan pengembangan proyek Akademi Kebidanan Bina Sehat (AKBIS).
> Baca `AGENTS.md`, `docs/PRD.md`, dan `docs/prompt-frontend.md` sebagai acuan.
> Gunakan Laravel 13, Tailwind CSS 4, Alpine.js, Vite, dan Node.js 24.19.0.
> Periksa `package.json` dan `vite.config.js`; pastikan Tailwind CSS
> terintegrasi dengan Laravel Vite; konfigurasikan Alpine.js pada
> `resources/js/app.js`; terapkan design system Warm Terracotta pada
> `resources/css/app.css` (Primary `#B85C4B`, Secondary `#70483D`, Accent
> `#F3C6B8`, Background `#FFF5EB`, White `#FFFFFF`, Text `#302520`, heading
> Lora, body Poppins); siapkan Lucide Icons secara konsisten; siapkan
> konfigurasi responsif untuk mobile 360px dan desktop 1366px; jalankan
> `npm run build` dan perbaiki error; simpan prompt dan hasil konfigurasi ke
> `docs/prompt-konfigurasi-frontend.md`. Jangan menghapus folder `prototype`,
> `design`, `docs`, dan `screenshots`. Jangan mengonversi HTML ke Blade,
> membuat database, atau melakukan git push terlebih dahulu.

## 3. Pemeriksaan Awal

- `package.json` sudah memuat `@tailwindcss/vite`, `tailwindcss` 4.x,
  `laravel-vite-plugin`, `vite`, `alpinejs`, dan `concurrently`.
- `vite.config.js` sebelumnya menggunakan plugin Laravel, Tailwind Vite, dan
  font Bunny `Instrument Sans`.
- `resources/css/app.css` hanya berisi impor Tailwind dan font Instrument Sans.
- `resources/js/app.js` masih kosong (hanya komentar `//`).
- Node.js `v24.19.0`, npm `8.19.4`, `node_modules`, dan `package-lock.json`
  tersedia.
- `resources/js/bootstrap.js` tidak ada pada skeleton Laravel 13 ini.

## 4. Perubahan File

### 4.1 `vite.config.js`

- Mempertahankan plugin `laravel-vite-plugin` dengan input
  `resources/css/app.css` dan `resources/js/app.js`, `refresh: true`, serta
  plugin `@tailwindcss/vite`.
- Mengganti konfigurasi font dari `Instrument Sans` menjadi:
  - `bunny('Lora', { weights: [500, 600, 700] })` untuk heading.
  - `bunny('Poppins', { weights: [400, 500, 600, 700] })` untuk body.
- Font diunduh oleh plugin font Laravel saat build dan disajikan dari
  `public/build/assets`, sehingga tidak bergantung pada Google Fonts CDN saat
  runtime.
- Konfigurasi `server.watch.ignored` untuk `storage/framework/views/**`
  dipertahankan.

### 4.2 `resources/css/app.css`

- `@import 'tailwindcss';` dan `@source` untuk view Blade, aset JS, serta view
  pagination Laravel.
- `@theme static` berisi token design system Warm Terracotta:
  - Warna utama: `--color-primary: #B85C4B`,
    `--color-secondary: #70483D`, `--color-accent: #F3C6B8`,
    `--color-background: #FFF5EB`, `--color-surface: #FFFFFF`,
    `--color-text: #302520`.
  - Warna turunan: terracotta-deep, terracotta-soft, peach-soft,
    warm-border, muted-brown.
  - Token kompatibel prototipe (`primary-terracotta`, `secondary-warm-brown`,
    `accent-peach`, `background-cream`, `surface-white`, `text-dark-brown`,
    dan seluruh token `light-*`) agar kelas prototipe dapat dipakai ulang
    saat konversi Blade.
  - Tipografi: `--font-headline`, `--font-display`, `--font-title` (Lora);
    `--font-body`, `--font-label`, `--font-sans` (Poppins); ukuran teks
    `display-lg` hingga `label-sm` beserta line-height dan font-weight.
  - Spacing: `gutter-xs` s.d. `gutter-xl`, `section-sm` s.d. `section-lg`,
    `page-margin`, `target` (44px).
  - Radius (`sm` 6px, `DEFAULT` 8px, `md` 12px, `lg` 16px, `xl` 24px),
    bayangan kartu, dan easing transisi.
  - Breakpoint responsif: `--breakpoint-mobile: 360px` dan
    `--breakpoint-desktop: 1366px`, serta `--container-page: 1240px`.
  - `@theme static` dipakai agar seluruh variabel tema selalu dihasilkan di
    CSS hasil build meskipun belum ada view Blade yang memakai kelasnya.
- `@layer base`: body memakai background cream, teks cokelat gelap, dan font
  Poppins; heading memakai Lora; `[x-cloak]` disembunyikan; fokus keyboard
  memakai outline terracotta.
- `@layer components`:
  - `.container-page`: lebar maksimal 1240px, padding 24px pada mobile dan
    64px pada desktop (≥1024px), mengikuti kontainer prototipe.
  - Kelas ikon Lucide konsisten: `.icon` (inline-block, tidak menyusut),
    `.icon-topbar` 16px, `.icon-nav`/`.icon-button` 18px, `.icon-card` 24px,
    `.icon-feature` 32px.

### 4.3 `resources/js/icons.js` (baru)

- Mengimpor 58 ikon Lucide yang dipakai prototipe AKBIS secara selektif
  (tree-shakeable) dan mengekspor `icons`, `initLucideIcons()`, serta
  `refreshLucideIcons()`.
- `initLucideIcons(root)` memanggil `createIcons()` dari paket `lucide`
  sehingga elemen `[data-lucide]` diganti SVG dengan atribut aksesibilitas
  `aria-hidden="true"`, `focusable="false"`, dan `stroke-width="2"`.
- Contoh penggunaan:
  ```html
  <i data-lucide="megaphone" class="icon icon-card"></i>
  <i data-lucide="plus" class="icon icon-button"></i>
  ```
- Setelah konten dinamis (Alpine `x-for`/`x-show` atau AJAX) ditambahkan,
  panggil `window.refreshLucideIcons()`.

### 4.4 `resources/js/app.js`

- Mengimpor Alpine.js dan mendaftarkan `window.Alpine = Alpine`.
- Menjalankan `Alpine.start()`.
- Merender ikon Lucide setelah event `alpine:initialized` agar ikon yang
  dirender Alpine ikut terganti.
- Mengekspos `window.refreshLucideIcons` untuk konten dinamis berikutnya.

### 4.5 `package.json` dan `package-lock.json`

- Menambahkan dependensi `lucide` (`^1.96.0`) melalui
  `npm install lucide --save`.
- Dependensi yang sudah ada tidak dihapus.

### 4.6 `public/build/`

- Hasil build Vite diperbarui: CSS aplikasi, JS aplikasi, CSS font, dan berkas
  font Lora/Poppins (14 berkas font). Folder ini diabaikan Git melalui
  `.gitignore` (`/public/build`).

## 5. Hasil Pengujian

### 5.1 Build Vite

Perintah:

```bash
npm run build
```

Hasil: **berhasil (exit code 0)** tanpa error.

Ringkasan keluaran build:

- `public/build/assets/app-*.css` ± 86 kB (gzip ± 16,7 kB)
- `public/build/assets/app-*.js` ± 66,8 kB (gzip ± 23,9 kB)
- `public/build/assets/fonts-*.css` ± 3,1 kB
- Berkas font Lora (500, 600, 700) dan Poppins (400, 500, 600, 700) dalam
  format `.woff` dan `.woff2`
- `public/build/manifest.json` dan `public/build/fonts-manifest.json`
  diperbarui.

Catatan: build pertama mengunduh font Bunny (11 detik), build berikutnya
2,16 detik karena cache font sudah tersedia.

### 5.2 Pemeriksaan CSS Hasil Build

- Token `--color-primary` (`#b85c4b`), `--color-secondary` (`#70483d`),
  `--color-accent` (`#f3c6b8`), `--color-background` (`#fff5eb`),
  `--color-surface`, `--color-text` (`#302520`) ada di CSS hasil build.
- Token font `--font-headline` memuat `"Lora"` dan `--font-body` memuat
  `"Poppins"`.
- Token breakpoint `--breakpoint-mobile: 360px` dan
  `--breakpoint-desktop: 1366px` tersedia.
- Aturan `.container-page`, `.icon-card` (24px), dan base body
  (`background-color: var(--color-background); color: var(--color-text);
  font-family: var(--font-body)`) ada di CSS hasil build.

### 5.3 Pengujian Runtime (Chrome Headless via Playwright)

Pengujian dilakukan pada server PHP 8.3.14 lokal dengan `APP_KEY` sementara
melalui variabel lingkungan (tanpa membuat `.env`) dan halaman default
Laravel `/`:

| Pemeriksaan | Hasil |
|---|---|
| HTTP halaman `/` | 200 |
| Error konsol / pageerror / request gagal | 0 |
| `window.Alpine` tersedia | Ya, versi 3.17.6 |
| Reaktivitas Alpine (`x-data` + `x-text` pada elemen uji) | Menampilkan teks `ok` |
| Ikon Lucide `data-lucide="megaphone"` dengan `class="icon icon-card"` | Diganti `<svg class="lucide lucide-megaphone icon icon-card">`, ukuran 24 × 24 px |
| `window.refreshLucideIcons()` | Berfungsi |
| Font Poppins dan Lora terdeteksi (`document.fonts.check`) | Keduanya `true` |
| Font body terhitung | Poppins |
| Token warna dan breakpoint pada `:root` | Terbaca sesuai nilai |
| `.container-page` padding pada 1366px | 64px |
| `.container-page` padding pada 360px | 24px |
| Horizontal overflow pada 360px | 0 |

Catatan: halaman `welcome.blade.php` bawaan Laravel masih memakai kelas
latarnya sendiri (`bg-[#FDFDFC]`, `text-[#1b1b18]`), sehingga warna latar dan
teks body pada halaman tersebut masih mengikuti kelas bawaan itu. Aturan base
design system AKBIS sudah benar di CSS hasil build dan akan berlaku pada
layout Blade AKBIS berikutnya. Halaman `welcome.blade.php` tidak diubah pada
tahap ini karena konversi HTML ke Blade belum dilakukan.

## 6. Yang Belum Dilakukan

- Konversi halaman HTML prototipe ke Blade/Laravel.
- Pembuatan database, migrasi, model, controller, dan autentikasi.
- Pembuatan file `.env` lokal (hanya pengujian dengan variabel lingkungan
  sementara; `.env.example` tetap tersedia tanpa rahasia).
- Pengujian di peramban selain Chrome headless.
- Commit dan push ke GitHub.
