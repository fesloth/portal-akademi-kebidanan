# Dokumentasi Prompt Antigravity IDE

## Identitas
- **Nama:** Syahla Nur Azizah
- **NIM:** C030325053
- **Kelas:** TI-3B
- **Mata Kuliah:** Interaksi Manusia dan Komputer
- **Proyek:** 12 - Akademi Kebidanan
- **Institusi:** Akademi Kebidanan Bina Sehat (AKBIS)
- **Tanggal Dokumentasi:** 23 Desember 2026

> **Catatan Keamanan:** Seluruh nilai API key asli tidak dicantumkan dalam dokumen ini. Referensi konfigurasi hanya menggunakan placeholder.

---

## 1. Pengujian Koneksi MCP Stitch

### 1.1 Prompt Awal yang Digunakan
```text
List my Stitch projects.
```

### 1.2 Kendala Autentikasi Awal dan Perbaikan
Pada pengujian awal, server `StitchMCP` gagal menjalankan `list_projects` dengan pesan kesalahan berikut:
```text
Encountered error in tool execution: calling "tools/call": mcp-remote: Incompatible auth server: does not support dynamic client registration
```
**Penyebab:** Koneksi `StitchMCP` sebelumnya menggunakan `mcp-remote` yang mencoba mekanisme OAuth *Dynamic Client Registration* (DCR), sedangkan server autentikasi Google Stitch tidak mendukung mekanisme tersebut.

**Tindakan Perbaikan:**
1. Membuat Stitch API Key melalui menu **Stitch Settings → API Keys → Create Key** pada Google Stitch.
2. Memperbarui konfigurasi `StitchMCP` pada file `C:\Users\lenov\.gemini\config\mcp_config.json` (melalui **Manage MCP Servers → View raw config**) agar menggunakan `serverUrl` dan header `X-Goog-Api-Key`:
   ```json
   {
     "mcpServers": {
       "StitchMCP": {
         "serverUrl": "https://stitch.googleapis.com/mcp",
         "headers": {
           "X-Goog-Api-Key": "YOUR_STITCH_API_KEY"
         }
       }
     }
   }
   ```
3. Selama proses pembaruan konfigurasi, sempat terjadi dua percobaan antara:
   - Percobaan ulang gagal sementara karena tool MCP tidak tersedia pada sesi sebelum dimuat ulang (`unknown tool: "call_mcp_tool" — check spelling`).
   - Percobaan setelah server dimulai ulang (sebelum konfigurasi final aktif) masih mengembalikan error `mcp-remote: Incompatible auth server: does not support dynamic client registration`.
4. Setelah konfigurasi final tersimpan dan dimuat ulang, koneksi `StitchMCP` berhasil aktif.

---

## 2. Prompt Menampilkan Daftar Proyek

### 2.1 Prompt yang Digunakan
```text
Use the available StitchMCP tools to list all
my Google Stitch projects.

Display the project names and project IDs.
Execute the MCP tool directly instead of
providing instructions.
```

### 2.2 Tool yang Dijalankan
- `StitchMCP:list_projects` (tanpa filter / default `view=owned`)
- `StitchMCP:list_projects` (`filter: "view=shared"`)

### 2.3 Hasil Aktual
Koneksi berhasil mengambil **4 proyek milik pengguna** dan **1 proyek yang dibagikan**:

**Proyek Milik Pengguna (`view=owned`)**

| Nama Proyek | Project ID | Resource Name |
| --- | --- | --- |
| Akademi Kebidanan Bina Sehat Homepage | `15262789061565848037` | `projects/15262789061565848037` |
| portal-kampus-C030325053 | `1049782061284258722` | `projects/1049782061284258722` |
| LaporWarga Public Complaint Portal | `10678559334817783820` | `projects/10678559334817783820` |
| LaporWarga | `3481124535294368603` | `projects/3481124535294368603` |

**Proyek yang Dibagikan (`view=shared`)**

| Nama Proyek | Project ID | Resource Name | Peran |
| --- | --- | --- | --- |
| Main Dashboard | `10100603439629535839` | `projects/10100603439629535839` | `READER` |

---

## 3. Prompt Menampilkan Daftar Screen Stitch

### 3.1 Prompt yang Digunakan
```text
Use StitchMCP to list all screens from the following
Google Stitch project:

Project name: Akademi Kebidanan Bina Sehat Homepage
Project ID: 15262789061565848037

Display:
- Screen name
- Screen ID
- Screen dimensions
- Available HTML and screenshot assets

Execute the MCP tools directly.
Do not modify any existing designs.
Do not generate new screens.
```

### 3.2 Tool yang Dijalankan
- `StitchMCP:list_screens` (`projectId: "15262789061565848037"`)
- `StitchMCP:get_screen` (dipanggil pada seluruh 10 screen untuk memastikan ketersediaan aset HTML dan screenshot)

### 3.3 Hasil Aktual
Ditemukan **10 screen (`DESIGN`)**. Seluruh screen memiliki aset HTML (`text/html`), namun seluruhnya mengembalikan `screenshot: {}` (aset screenshot PNG per screen tidak tersedia melalui respons API). Tidak ada desain yang diubah dan tidak ada screen baru yang dibuat.

| # | Nama Screen | Screen ID | Dimensi (W × H) | Device | HTML Asset (`text/html`) | Screenshot Asset |
| --- | --- | --- | --- | --- | --- | --- |
| 1 | Beranda — AKBIS (1366px) | `node_6211307251273057870` | 1366 × 5822 | `DESKTOP` | `projects/15262789061565848037/files/node_6211307251273057870` | Tidak tersedia (`{}`) |
| 2 | Beranda — AKBIS (Revisi 1366px) | `node_7314843336337765939` | 1366 × 6142 | `DESKTOP` | `projects/15262789061565848037/files/node_7314843336337765939` | Tidak tersedia (`{}`) |
| 3 | Beranda — AKBIS Mobile (360px) | `node_6566317650394302277` | 390 × 10391 | `MOBILE` | `projects/15262789061565848037/files/node_6566317650394302277` | Tidak tersedia (`{}`) |
| 4 | Pengabdian Masyarakat — AKBIS | `node_175227270807329936` | 1366 × 2607 | `DESKTOP` | `projects/15262789061565848037/files/node_175227270807329936` | Tidak tersedia (`{}`) |
| 5 | Detail Pengabdian — AKBIS | `node_8870436831830911091` | 1366 × 2935 | `DESKTOP` | `projects/15262789061565848037/files/node_8870436831830911091` | Tidak tersedia (`{}`) |
| 6 | Login Admin — AKBIS | `node_1531076238057894427` | 1366 × 1024 | `DESKTOP` | `projects/15262789061565848037/files/node_1531076238057894427` | Tidak tersedia (`{}`) |
| 7 | Dashboard Admin — AKBIS | `node_3017379803923624597` | 1366 × 1412 | `DESKTOP` | `projects/15262789061565848037/files/node_3017379803923624597` | Tidak tersedia (`{}`) |
| 8 | Kelola Pengabdian — AKBIS | `node_16879084472999757919` | 1366 × 1535 | `DESKTOP` | `projects/15262789061565848037/files/node_16879084472999757919` | Tidak tersedia (`{}`) |
| 9 | Tambah Pengabdian — AKBIS | `node_17948344602018643514` | 1366 × 1119 | `DESKTOP` | `projects/15262789061565848037/files/node_17948344602018643514` | Tidak tersedia (`{}`) |
| 10 | Edit Pengabdian — AKBIS | `node_3387260200392173822` | 1366 × 1034 | `DESKTOP` | `projects/15262789061565848037/files/node_3387260200392173822` | Tidak tersedia (`{}`) |

---

## 4. Prompt Export Desain melalui MCP

### 4.1 Prompt yang Digunakan
```text
Use StitchMCP to retrieve and export all existing
screens from Google Stitch project:

Project ID: 15262789061565848037

Save the exported files inside my current workspace:

D:\laragon\www\portal-akademi-kebidanan\design

Requirements:
1. Retrieve all existing screens using StitchMCP.
2. Download the original HTML code for each screen.
3. Download the original PNG screenshots when available.
4. Organize each screen into a separate folder.
5. Preserve the original design and assets.
6. Use descriptive folder names in lowercase.
7. Create a design/README.md containing the screen
   names, screen IDs, and exported file locations.
8. Report any files that could not be exported.
9. Do not modify PRD.md or AGENTS.md.
10. Do not install Laravel or implement the frontend yet.
11. Do not expose API keys in any exported files.

Execute the tasks directly using the available
MCP and workspace tools.
```

### 4.2 Tindakan yang Berhasil Dilakukan
- Memanggil `StitchMCP:get_project` dan memperoleh metadata lengkap proyek (`projectType: DESIGN_V2`), termasuk satu instance design system: `AKBIS — Design System` (`node_17161721636441969013`, 960 × 1440 px).
- Membuat 10 folder deskriptif berhuruf kecil (*lowercase*) di dalam `D:\laragon\www\portal-akademi-kebidanan\design\`:
  1. `01-beranda-desktop`
  2. `02-beranda-revisi-desktop`
  3. `03-beranda-mobile`
  4. `04-pengabdian-masyarakat`
  5. `05-detail-pengabdian`
  6. `06-login-admin`
  7. `07-dashboard-admin`
  8. `08-kelola-pengabdian`
  9. `09-tambah-pengabdian`
  10. `10-edit-pengabdian`
- Membuat `design/README.md` awal tanpa membuat file HTML dummy.

---

## 5. Kendala dan Pesan Error saat Export melalui MCP

Pengunduhan otomatis file HTML dan screenshot PNG melalui MCP tidak dapat diselesaikan karena kendala berikut:

1. **Error batas panjang baris JSON-RPC pada `StitchMCP:download_file`:**
   Saat mengunduh `projects/15262789061565848037/files/node_1531076238057894427`:
   ```text
   Encountered error in tool execution: server name StitchMCP failed to load: inbound JSON-RPC frame exceeded the configured maximum line length
   ```
   Respons HTML melebihi batas panjang baris frame JSON-RPC pada klien MCP.

2. **Error pemutusan koneksi/timeout pada server `stitch:download_file`:**
   Saat mencoba ulang file yang sama melalui server kedua `stitch` (setelah `stitch:list_screens` sebelumnya berhasil dengan beberapa perbedaan tinggi 1–4 px pada beberapa screen):
   ```text
   Encountered error in tool execution: server name stitch failed to load: sending "tools/call": failed to read body: context canceled
   ```

3. **Status server gagal ter-cache:**
   Setelah kedua error di atas, pemanggilan lanjutan `list_design_systems` pada `stitch` maupun `StitchMCP` tetap mengembalikan pesan error *failed to load* yang sama, sehingga pengunduhan 9 file HTML lainnya tidak dipaksa diulang pada sesi tersebut.

4. **Aset screenshot PNG per screen tidak tersedia di API:**
   Seluruh 10 screen mengembalikan objek `screenshot: {}` pada `list_screens` dan `get_screen`. Endpoint `get_project` hanya menyertakan satu `thumbnailScreenshot` tingkat proyek (`projects/15262789061565848037/files/1943052926130455677`), bukan PNG individual per screen.

**Ringkasan hasil export otomatis melalui MCP:**
- File HTML berhasil diunduh: **0 / 10**
- Screenshot PNG berhasil diunduh: **0 / 10**

---

## 6. Solusi Export ZIP secara Manual

Untuk memperoleh seluruh file desain asli tanpa mengubah rancangan, diterapkan solusi **Export ZIP manual** langsung dari Google Stitch Web UI (`https://stitch.withgoogle.com`):

1. Seluruh 10 screen pada proyek **Akademi Kebidanan Bina Sehat Homepage** diekspor melalui fitur **Export ZIP** di Google Stitch.
2. Isi setiap hasil ekstraksi ditempatkan secara manual ke dalam 10 folder *lowercase* yang telah disiapkan pada `D:\laragon\www\portal-akademi-kebidanan\design\`.
3. Struktur aset yang diterima pada masing-masing folder terdiri atas `code.html`, `screen.png`, dan subfolder `images/` (berisi file PNG pendukung bagi halaman yang menggunakan foto).

---

## 7. Prompt Verifikasi Kelengkapan File Desain

### 7.1 Prompt yang Digunakan
```text
Periksa seluruh folder design/ pada workspace
portal-akademi-kebidanan.

Seluruh file desain Google Stitch telah saya
unduh dan masukkan secara manual melalui Export ZIP.

Lakukan tugas berikut:
1. Periksa seluruh 10 folder desain.
2. Pastikan setiap folder memiliki file HTML dan PNG.
3. Periksa ukuran dan keterbacaan setiap file.
4. Cocokkan nama desain dengan daftar screen Stitch.
5. Perbarui design/README.md berdasarkan file
   yang benar-benar tersedia.
6. Dokumentasikan bahwa koneksi MCP berhasil,
   tetapi pengunduhan aset melalui MCP sebelumnya
   mengalami error.
7. Dokumentasikan bahwa file desain diperoleh
   melalui export ZIP manual.
8. Laporkan jumlah file yang lengkap dan kurang.

Jangan mengubah file HTML dan PNG asli.
Jangan membuat ulang desain.
Jangan menginstal Laravel.
Jangan memulai implementasi frontend.
```

### 7.2 Pemeriksaan yang Dijalankan
- Inventarisasi rekursif seluruh file di dalam `design/`.
- Pengukuran ukuran file dalam byte/KB/MB serta total keseluruhan.
- Validasi header file PNG (magic bytes & pembacaan dimensi `IHDR` untuk `screen.png` dan `images/*.png`).
- Pemeriksaan keterbacaan UTF-8, jumlah baris, dan ekstraksi tag `<title>` pada setiap `code.html`.
- Pemeriksaan referensi `<img src="...">` lokal, referensi eksternal (`http/https`), `data:image/`, serta pemeriksaan pola API key pada seluruh file HTML.
- Pembaruan `design/README.md` (sebelumnya berukuran 0 byte saat diperiksa menjadi 6,826 byte) berdasarkan data aktual di disk.

---

## 8. Hasil Akhir Integrasi MCP dan Verifikasi File

### 8.1 Status Integrasi MCP
- **Koneksi MCP:** **Berhasil** (`StitchMCP` berhasil mengambil daftar proyek, daftar 10 screen, detail dimensi, dan metadata proyek).
- **Pengunduhan aset lewat MCP:** **Gagal** karena keterbatasan panjang baris frame JSON-RPC (`StitchMCP`), pemutusan/timeout pembacaan respons (`stitch`), serta tidak tersedianya objek `screenshot` per screen pada respons API.

### 8.2 Hasil Verifikasi Kelengkapan File (`design/`)
- **Total folder lengkap:** **10 / 10 folder** (**0 kurang**).
- **File HTML (`code.html`):** **10 / 10 lengkap**, terbaca UTF-8, total **524.48 KB**.
- **File Screenshot (`screen.png`):** **10 / 10 lengkap**, header PNG valid, total **11.75 MB**.
- **File aset gambar (`images/*.png`):** **64 PNG valid** pada 8 folder, total **103.48 MB** (`07-dashboard-admin` dan `09-tambah-pengabdian` tanpa folder `images/` karena tidak memuat foto).
- **Total keseluruhan file aset (di luar `README.md`):** **84 file** (**115.75 MB**).
- **File yang kurang:** **0**.
- **Referensi gambar lokal hilang:** **0**.
- **Referensi gambar eksternal (`http/https`) atau `data:image/`:** **0**.
- **Peringatan API key di dalam HTML:** **0**.

| # | Folder | Screen Stitch | Screen ID | `code.html` | `screen.png` | `images/` | Status |
| --- | --- | --- | --- | --- | --- | --- | --- |
| 1 | `01-beranda-desktop` | Beranda — AKBIS (1366px) | `node_6211307251273057870` | 60.11 KB (785 baris) | 2,811.33 KB (1366 × 5828 px) | 14 PNG (22.19 MB) | Lengkap |
| 2 | `02-beranda-revisi-desktop` | Beranda — AKBIS (Revisi 1366px) | `node_7314843336337765939` | 68.80 KB (984 baris) | 2,857.05 KB (1366 × 6125 px) | 14 PNG (22.19 MB) | Lengkap |
| 3 | `03-beranda-mobile` | Beranda — AKBIS Mobile (360px) | `node_6566317650394302277` | 62.96 KB (924 baris) | 2,417.33 KB (376 × 10000 px) | 14 PNG (22.19 MB) | Lengkap |
| 4 | `04-pengabdian-masyarakat` | Pengabdian Masyarakat — AKBIS | `node_175227270807329936` | 57.86 KB (780 baris) | 1,403.12 KB (1366 × 2610 px) | 7 PNG (11.81 MB) | Lengkap |
| 5 | `05-detail-pengabdian` | Detail Pengabdian — AKBIS | `node_8870436831830911091` | 46.51 KB (651 baris) | 1,379.93 KB (1366 × 2938 px) | 7 PNG (11.82 MB) | Lengkap |
| 6 | `06-login-admin` | Login Admin — AKBIS | `node_1531076238057894427` | 17.12 KB (308 baris) | 336.54 KB (1366 × 1024 px) | 1 PNG (1.48 MB) | Lengkap |
| 7 | `07-dashboard-admin` | Dashboard Admin — AKBIS | `node_3017379803923624597` | 45.99 KB (698 baris) | 195.75 KB (1366 × 1429 px) | 0 PNG | Lengkap |
| 8 | `08-kelola-pengabdian` | Kelola Pengabdian — AKBIS | `node_16879084472999757919` | 89.82 KB (1170 baris) | 217.92 KB (1366 × 1539 px) | 6 PNG (10.17 MB) | Lengkap |
| 9 | `09-tambah-pengabdian` | Tambah Pengabdian — AKBIS | `node_17948344602018643514` | 38.49 KB (582 baris) | 138.18 KB (1366 × 1121 px) | 0 PNG | Lengkap |
| 10 | `10-edit-pengabdian` | Edit Pengabdian — AKBIS | `node_3387260200392173822` | 36.81 KB (560 baris) | 276.16 KB (1366 × 1035 px) | 1 PNG (1.64 MB) | Lengkap |

### 8.3 Catatan Teknis Tambahan
- **Kesamaan `<title>` Beranda:** `01-beranda-desktop` dan `02-beranda-revisi-desktop` sama-sama bertajuk `Beranda — Akademi Kebidanan Bina Sehat (AKBIS)`, tetapi terkonfirmasi berbeda berdasarkan ukuran HTML dan dimensi `screen.png` yang cocok dengan metadata Stitch (`1366 × 5822` vs `1366 × 6142`).
- **Dimensi mobile:** `03-beranda-mobile/screen.png` memiliki dimensi **376 × 10000 px** (terpotong pada batas tinggi 10.000 px saat ekspor; di Stitch tercatat `390 × 10391 px` dengan judul `360px`). Responsivitas tetap wajib dipastikan rapi pada lebar **360 px** pada tahap implementasi frontend.
- **Ukuran repositori:** Folder `design/` berukuran total **115.75 MB** (sebagian file PNG pada `images/` berulang antar screen Beranda), sehingga perlu diperhatikan saat pengelolaan repositori GitHub.
- **Kepatuhan:** Seluruh file HTML dan PNG asli tidak dimodifikasi, desain tidak dibuat ulang, Laravel belum diinstal, dan implementasi frontend belum dimulai.
