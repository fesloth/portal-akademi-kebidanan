<!-- ctrl + shift + v buat liat markdown -->
# PRODUCT REQUIREMENTS DOCUMENT (PRD)
## Portal Akademi Kebidanan Bina Sehat

## 1. Identitas Proyek
- Nama Mahasiswa: Syahla Nur Azizah
- NIM: C030325053
- Kelas: TI-3B
- Mata Kuliah: Interaksi Manusia dan Komputer
- Nomor Proyek: 12
- Institusi: Akademi Kebidanan Bina Sehat (AKBIS)
- Modul Khusus: Kegiatan Pengabdian Masyarakat
- Jenis Proyek: Individu

## 2. Latar Belakang
Akademi Kebidanan Bina Sehat membutuhkan portal institusi
yang dapat menyediakan informasi akademik, profil kampus,
program studi, fasilitas, berita, pengumuman, dan kegiatan
pengabdian masyarakat secara terpusat.

Portal dirancang dengan tampilan modern, responsif, dan
mudah digunakan oleh calon mahasiswa, mahasiswa aktif,
serta masyarakat umum.

## 3. Tujuan Proyek
- Menyediakan informasi institusi secara terpusat.
- Mempermudah pengguna memperoleh informasi akademik.
- Mempublikasikan kegiatan pengabdian masyarakat.
- Mempermudah admin dalam mengelola konten website.
- Menghasilkan website yang responsif dan user-centered.

## 4. Target Pengguna
### 4.1 Calon Mahasiswa
Mencari informasi profil kampus, program studi,
fasilitas, dan informasi akademik.

### 4.2 Mahasiswa Aktif
Mengakses berita, pengumuman, dan kegiatan kampus.

### 4.3 Masyarakat Umum
Melihat informasi kegiatan pengabdian masyarakat
dan informasi institusi.

### 4.4 Administrator
Mengelola data dan konten yang ditampilkan pada portal.

## 5. Fitur Halaman Publik
| No | Fitur | Deskripsi |
|---|---|---|
| 1 | Hero | Banner utama dan identitas institusi |
| 2 | Sambutan | Sambutan direktur akademi |
| 3 | Profil | Informasi dan sejarah institusi |
| 4 | Visi dan Misi | Tujuan dan arah institusi |
| 5 | Program Studi | Informasi program studi kebidanan |
| 6 | Fasilitas | Informasi fasilitas kampus |
| 7 | Berita | Daftar dan detail berita |
| 8 | Pengumuman | Informasi akademik dan nonakademik |
| 9 | Pengabdian Masyarakat | Daftar kegiatan pengabdian |
| 10 | Detail Pengabdian | Informasi lengkap kegiatan |
| 11 | Kontak | Informasi kontak institusi |
| 12 | Footer | Navigasi tambahan dan media sosial |

## 6. Modul Khusus Pengabdian Masyarakat
Modul pengabdian masyarakat digunakan untuk
mempublikasikan kegiatan sosial dan pelayanan
kesehatan yang dilaksanakan oleh institusi.

### 6.1 Fitur Publik
- Menampilkan daftar kegiatan pengabdian masyarakat.
- Menampilkan foto dan judul kegiatan.
- Menampilkan tanggal dan lokasi kegiatan.
- Menampilkan kategori dan status kegiatan.
- Menyediakan pencarian berdasarkan judul.
- Menyediakan filter berdasarkan kategori.
- Menampilkan halaman detail kegiatan.

### 6.2 Fitur Admin
- Menambahkan kegiatan baru.
- Melihat daftar kegiatan.
- Mengubah informasi kegiatan.
- Menghapus kegiatan.
- Mengunggah foto kegiatan.
- Mengatur status publikasi kegiatan.

### 6.3 Contoh Kegiatan
- Edukasi Kesehatan Ibu Hamil.
- Pelayanan Posyandu Balita.
- Sosialisasi ASI Eksklusif.
- Pemeriksaan Kesehatan Gratis.

## 7. Fitur Halaman Admin
- Login dan logout administrator.
- Dashboard administrator.
- CRUD berita.
- CRUD pengumuman.
- CRUD program studi.
- CRUD fasilitas.
- CRUD pengabdian masyarakat.
- Pengelolaan profil institusi.
- Pengelolaan visi dan misi.
- Pengelolaan sambutan direktur.

## 8. Hak Akses Pengguna
| Fitur | Publik | Admin |
|---|---|---|
| Melihat halaman publik | Ya | Ya |
| Melihat berita dan pengumuman | Ya | Ya |
| Melihat pengabdian masyarakat | Ya | Ya |
| Login admin | Tidak | Ya |
| Mengakses dashboard admin | Tidak | Ya |
| Menambahkan data | Tidak | Ya |
| Mengubah data | Tidak | Ya |
| Menghapus data | Tidak | Ya |

## 9. Kebutuhan Data
| Tabel | Fungsi |
|---|---|
| users | Menyimpan akun administrator |
| institution_profiles | Menyimpan profil institusi |
| news | Menyimpan berita |
| announcements | Menyimpan pengumuman |
| study_programs | Menyimpan program studi |
| facilities | Menyimpan fasilitas |
| community_services | Menyimpan kegiatan pengabdian |

### 9.1 Struktur Data Community Services
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| id | BIGINT | Primary key |
| title | VARCHAR(255) | Judul kegiatan |
| slug | VARCHAR(255) | URL unik kegiatan |
| category | VARCHAR(100) | Kategori kegiatan |
| description | TEXT | Deskripsi kegiatan |
| location | VARCHAR(255) | Lokasi kegiatan |
| event_date | DATE | Tanggal pelaksanaan |
| organizer | VARCHAR(255) | Penyelenggara |
| image | VARCHAR(255) | Lokasi file foto |
| status | VARCHAR(30) | Status publikasi |
| created_at | TIMESTAMP | Waktu pembuatan |
| updated_at | TIMESTAMP | Waktu perubahan |

## 10. Sitemap
- Beranda
- Profil
  - Sambutan Direktur
  - Visi dan Misi
- Program Studi
- Fasilitas
- Berita
  - Detail Berita
- Pengumuman
- Pengabdian Masyarakat
  - Detail Kegiatan
- Kontak
- Admin
  - Login
  - Dashboard
  - Kelola Profil
  - Kelola Berita
  - Kelola Pengumuman
  - Kelola Program Studi
  - Kelola Fasilitas
  - Kelola Pengabdian Masyarakat

## 11. Konsep UI/UX

### 11.1 Identitas Visual
- Nama: Akademi Kebidanan Bina Sehat (AKBIS).
- Tagline: Mewujudkan Bidan Profesional, Peduli,
  dan Berintegritas.
- Tema desain: Warm Terracotta.
- Gaya desain: Modern, elegan, hangat, natural,
  humanis, dan profesional.
- Font: Plus Jakarta Sans.
- Komponen: Rounded card, ikon minimalis, foto
  kegiatan, dan navigasi yang sederhana.

### 11.2 Palet Warna
- Terracotta: #B85C4B
- Warm Brown: #70483D
- Peach: #F3C6B8
- Cream: #FFF5EB
- White: #FFFFFF
- Dark Brown: #302520

### 11.3 Responsivitas
- Desktop: 1366 px.
- Mobile: 360 px.
- Navigasi mobile menggunakan hamburger menu.
- Tidak terdapat horizontal scroll.
- Teks mudah dibaca dan tombol mudah digunakan.

## 12. Teknologi
- Laravel 13.
- Blade Template Engine.
- Tailwind CSS.
- Alpine.js.
- MySQL untuk database lokal.
- PostgreSQL untuk database online.
- Supabase untuk database online.
- Vercel untuk deployment.
- Git dan GitHub untuk version control.

## 13. Alat Bantu Pengembangan
- Google Stitch.
- Antigravity IDE.
- MCP Stitch.
- OpenCode.
- Visual Studio Code.

Seluruh prompt penggunaan AI disimpan sebagai
bukti pengerjaan di dalam folder docs/.

## 14. Kebutuhan Nonfungsional
- Website responsif pada desktop dan mobile.
- Navigasi mudah dipahami.
- Form memiliki validasi input.
- Halaman admin dilindungi autentikasi.
- Password disimpan dalam bentuk hash.
- API key dan file .env tidak diunggah ke GitHub.
- Database kompatibel dengan MySQL dan PostgreSQL.

## 15. Kriteria Selesai
- [ ] PRD dan AGENTS.md tersedia.
- [ ] Prompt desain tersedia.
- [ ] Desain dibuat menggunakan Google Stitch.
- [ ] Desain direvisi minimal dua kali.
- [ ] MCP Stitch terhubung ke Antigravity IDE.
- [ ] Hasil desain tersedia dalam folder design/.
- [ ] OpenCode berhasil diinstal.
- [ ] Seluruh fitur dasar portal tersedia.
- [ ] Modul pengabdian masyarakat tersedia di publik.
- [ ] CRUD pengabdian masyarakat berfungsi.
- [ ] Login dan logout admin berfungsi.
- [ ] Pencarian dan filter kegiatan berfungsi.
- [ ] Website responsif pada lebar 360 px dan 1366 px.
- [ ] Database lokal MySQL berfungsi.
- [ ] Database PostgreSQL Supabase berfungsi.
- [ ] Website online dapat diakses tanpa login.
- [ ] Repositori GitHub tersedia.
- [ ] Screenshot dan prompt terdokumentasi.
- [ ] Laporan akhir dan video demo tersedia.
