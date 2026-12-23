# Dokumentasi Aset Desain Google Stitch — AKBIS

## Informasi Proyek
- **Nama Proyek:** Akademi Kebidanan Bina Sehat Homepage
- **Project ID:** `15262789061565848037`
- **Resource Name:** `projects/15262789061565848037`
- **Tipe Proyek:** `DESIGN_V2`
- **Design System Instance:** `AKBIS — Design System` (`node_17161721636441969013`, 960 × 1440 px)
- **Lokasi Folder Desain:** `D:\laragon\www\portal-akademi-kebidanan\design`

## Riwayat Pengambilan Aset (MCP & Export ZIP Manual)
1. **Koneksi MCP berhasil:** Server `StitchMCP` berhasil terhubung ke proyek Google Stitch dan mengambil seluruh daftar proyek, daftar 10 screen, detail dimensi, serta metadata `get_project`.
2. **Kendala pengunduhan melalui MCP:** Saat mencoba mengunduh aset langsung melalui tool `download_file`:
   - `StitchMCP` mengembalikan error:
     ```text
     server name StitchMCP failed to load: inbound JSON-RPC frame exceeded the configured maximum line length
     ```
   - Server `stitch` mengembalikan error:
     ```text
     server name stitch failed to load: sending "tools/call": failed to read body: context canceled
     ```
   - Selain itu, seluruh screen pada respons `list_screens` dan `get_screen` mengembalikan `screenshot: {}` sehingga file PNG per screen tidak tersedia lewat endpoint MCP tersebut.
3. **Sumber file desain saat ini (Export ZIP Manual):** Seluruh file HTML (`code.html`), screenshot PNG (`screen.png`), dan gambar aset pendukung (`images/*.png`) diperoleh melalui **export ZIP manual dari Google Stitch Web UI** ([stitch.withgoogle.com](https://stitch.withgoogle.com)) lalu ditempatkan ke masing-masing folder di dalam `design/`.

## Ringkasan Verifikasi File
- **Total folder desain diperiksa:** 10 / 10 folder lengkap
- **File HTML (`code.html`):** 10 / 10 lengkap, valid, terbaca UTF-8 (total **524.48 KB**)
- **File Screenshot (`screen.png`):** 10 / 10 lengkap, header PNG valid (total **11.75 MB**)
- **Aset gambar (`images/*.png`):** **64 file PNG** valid pada 8 folder (total **103.48 MB**)
- **Total seluruh file aset (di luar `README.md`):** **84 file** (**115.75 MB**)
- **File HTML / PNG yang kurang:** **0**
- **Referensi `<img src="...">` lokal yang hilang:** **0**
- **Referensi gambar eksternal (`http/https`) atau `data:image/`:** **0**
- **Deteksi API key di dalam HTML:** Tidak ditemukan (`0` peringatan)

## Daftar Screen, Pencocokan Stitch, dan Lokasi File

| # | Nama Screen (Stitch) | Screen ID | Dimensi Stitch (W × H) | Folder | HTML (`code.html`) | Tag `<title>` HTML | Screenshot (`screen.png`) | Folder `images/` | Status |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| 1 | Beranda — AKBIS (1366px) | `node_6211307251273057870` | 1366 × 5822 (`DESKTOP`) | `design/01-beranda-desktop/` | 60.11 KB (785 baris) | `Beranda — Akademi Kebidanan Bina Sehat (AKBIS)` | 2,811.33 KB (1366 × 5828 px) | 14 PNG (22.19 MB) | Lengkap |
| 2 | Beranda — AKBIS (Revisi 1366px) | `node_7314843336337765939` | 1366 × 6142 (`DESKTOP`) | `design/02-beranda-revisi-desktop/` | 68.80 KB (984 baris) | `Beranda — Akademi Kebidanan Bina Sehat (AKBIS)` | 2,857.05 KB (1366 × 6125 px) | 14 PNG (22.19 MB) | Lengkap |
| 3 | Beranda — AKBIS Mobile (360px) | `node_6566317650394302277` | 390 × 10391 (`MOBILE`) | `design/03-beranda-mobile/` | 62.96 KB (924 baris) | `Beranda — AKBIS Mobile (360px)` | 2,417.33 KB (376 × 10000 px) | 14 PNG (22.19 MB) | Lengkap |
| 4 | Pengabdian Masyarakat — AKBIS | `node_175227270807329936` | 1366 × 2607 (`DESKTOP`) | `design/04-pengabdian-masyarakat/` | 57.86 KB (780 baris) | `Pengabdian Masyarakat — Akademi Kebidanan Bina Sehat (AKBIS)` | 1,403.12 KB (1366 × 2610 px) | 7 PNG (11.81 MB) | Lengkap |
| 5 | Detail Pengabdian — AKBIS | `node_8870436831830911091` | 1366 × 2935 (`DESKTOP`) | `design/05-detail-pengabdian/` | 46.51 KB (651 baris) | `Detail Pengabdian — Edukasi Kesehatan Ibu Hamil \| AKBIS` | 1,379.93 KB (1366 × 2938 px) | 7 PNG (11.82 MB) | Lengkap |
| 6 | Login Admin — AKBIS | `node_1531076238057894427` | 1366 × 1024 (`DESKTOP`) | `design/06-login-admin/` | 17.12 KB (308 baris) | `Login Admin — Akademi Kebidanan Bina Sehat (AKBIS)` | 336.54 KB (1366 × 1024 px) | 1 PNG (1.48 MB) | Lengkap |
| 7 | Dashboard Admin — AKBIS | `node_3017379803923624597` | 1366 × 1412 (`DESKTOP`) | `design/07-dashboard-admin/` | 45.99 KB (698 baris) | `Dashboard Admin — Akademi Kebidanan Bina Sehat (AKBIS)` | 195.75 KB (1366 × 1429 px) | Tidak ada (0 gambar) | Lengkap |
| 8 | Kelola Pengabdian — AKBIS | `node_16879084472999757919` | 1366 × 1535 (`DESKTOP`) | `design/08-kelola-pengabdian/` | 89.82 KB (1170 baris) | `Kelola Pengabdian — Akademi Kebidanan Bina Sehat (AKBIS)` | 217.92 KB (1366 × 1539 px) | 6 PNG (10.17 MB) | Lengkap |
| 9 | Tambah Pengabdian — AKBIS | `node_17948344602018643514` | 1366 × 1119 (`DESKTOP`) | `design/09-tambah-pengabdian/` | 38.49 KB (582 baris) | `Tambah Pengabdian — Akademi Kebidanan Bina Sehat (AKBIS)` | 138.18 KB (1366 × 1121 px) | Tidak ada (0 gambar) | Lengkap |
| 10 | Edit Pengabdian — AKBIS | `node_3387260200392173822` | 1366 × 1034 (`DESKTOP`) | `design/10-edit-pengabdian/` | 36.81 KB (560 baris) | `Edit Pengabdian — Akademi Kebidanan Bina Sehat (AKBIS)` | 276.16 KB (1366 × 1035 px) | 1 PNG (1.64 MB) | Lengkap |

## Catatan Teknis
- **Folder tanpa `images/` (`07-dashboard-admin` dan `09-tambah-pengabdian`):** Normal karena kedua halaman tersebut tidak memuat foto (`0` referensi gambar lokal yang hilang).
- **Kecocokan versi `Beranda`:** `01-beranda-desktop` dan `02-beranda-revisi-desktop` memiliki tag `<title>` yang sama, tetapi dibedakan oleh ukuran file dan dimensi screenshot (`1366 × 5828` untuk versi awal vs `1366 × 6125` untuk versi revisi), sesuai dengan data Stitch (`1366 × 5822` vs `1366 × 6142`).
- **Dimensi mobile:** `03-beranda-mobile/screen.png` berukuran **376 × 10000 px** (terpotong pada batas tinggi 10.000 px saat ekspor gambar; di Stitch tercatat `390 × 10391 px` dengan judul `360px`). Saat implementasi frontend nanti, tampilan tetap wajib dipastikan rapi pada lebar **360 px** sesuai `docs/PRD.md`.
- **Variasi minor tinggi Stitch:** Pada respons `stitch:list_screens`, tinggi beberapa screen berbeda 1–4 px (`Dashboard Admin`: 1416 px, `Tambah Pengabdian`: 1121 px, `Edit Pengabdian`: 1035 px) dan selaras dengan `screen.png` hasil ekspor ZIP.
- **Ukuran repositori Git:** Total folder `design/` mencapai **115.75 MB** (didominasi 64 gambar PNG di dalam `images/`, sebagian duplikat antar screen Beranda). Pertimbangkan optimasi atau kebijakan penyimpanan saat mendorong perubahan ke GitHub agar tidak melewati batas ukuran file/repositori.
- **Integritas file asli:** Seluruh file `code.html`, `screen.png`, dan `images/*.png` hasil export ZIP manual **tidak diubah** selama proses verifikasi ini.
