<!-- tekan ctrl + shift + v -->
# AGENTS.md
## Portal Akademi Kebidanan Bina Sehat (AKBIS)

## 1. Identitas Proyek
- Nama Mahasiswa: Syahla Nur Azizah
- NIM: C030325053
- Kelas: TI-3B
- Mata Kuliah: Interaksi Manusia dan Komputer
- Nomor Proyek: 12
- Modul Khusus: Kegiatan Pengabdian Masyarakat

## 2. Peran Agen AI
Bertindak sebagai asisten pengembangan website,
UI/UX designer, dan full-stack developer.

Bantu mahasiswa membangun portal institusi yang
modern, responsif, aman, dan mudah dipahami.

Seluruh pengembangan harus mengacu pada docs/PRD.md.

## 3. Aturan Umum
- Baca AGENTS.md dan docs/PRD.md sebelum bekerja.
- Gunakan PRD sebagai acuan utama pengembangan.
- Jangan mengubah kebutuhan proyek tanpa persetujuan.
- Jangan menambahkan fitur yang tidak diperlukan.
- Kerjakan proyek secara bertahap.
- Jelaskan fungsi kode yang dibuat.
- Gunakan bahasa Indonesia dalam penjelasan.
- Jangan menghapus file tanpa persetujuan.
- Laporkan kesalahan dan solusi perbaikannya.
- Jangan mengklaim pengujian berhasil jika belum diuji.

## 4. Stack Teknologi Wajib
- Laravel 13 sebagai framework backend.
- Blade sebagai template engine.
- Tailwind CSS sebagai framework styling.
- Alpine.js untuk interaksi antarmuka.
- MySQL sebagai database lokal.
- PostgreSQL sebagai database online.
- Supabase sebagai layanan database online.
- Vercel sebagai platform deployment.
- Git dan GitHub sebagai version control.

Jangan mengganti stack dengan React, Vue, Bootstrap,
Next.js, atau framework lain tanpa persetujuan.

Prototipe awal boleh menggunakan HTML, Tailwind CSS,
dan Alpine.js sebelum dikonversi menjadi Blade.

## 5. Pedoman Desain UI/UX

### 5.1 Identitas Visual
- Institusi: Akademi Kebidanan Bina Sehat (AKBIS).
- Tema: Warm Terracotta.
- Gaya: Modern, elegan, hangat, natural, humanis,
  dan profesional.
- Tagline: Mewujudkan Bidan Profesional, Peduli,
  dan Berintegritas.

### 5.2 Palet Warna
- Primary / Terracotta: #B85C4B
- Secondary / Warm Brown: #70483D
- Accent / Peach: #F3C6B8
- Background / Cream: #FFF5EB
- Surface / White: #FFFFFF
- Text / Dark Brown: #302520

Gunakan palet warna secara konsisten pada halaman
publik dan halaman admin.

Pastikan kontras teks dan latar belakang mudah dibaca.

### 5.3 Tipografi
- Heading: Lora.
- Body: Poppins.
- Gunakan Lora untuk judul utama dan judul section.
- Gunakan Poppins untuk navigasi, paragraf, tombol,
  formulir, tabel, dan informasi lainnya.
- Sediakan fallback font serif dan sans-serif.

### 5.4 Komponen Antarmuka
- Navbar yang konsisten.
- Hero section dengan foto relevan.
- Card dengan sudut membulat.
- Tombol dengan hover dan focus state.
- Ikon minimalis dan konsisten.
- Spacing yang teratur.
- Footer informatif.
- Form dengan label yang jelas.
- Pesan sukses dan pesan kesalahan.
- Empty state ketika data tidak tersedia.

### 5.5 Responsivitas
- Gunakan pendekatan mobile-first.
- Pastikan tampilan rapi pada lebar 360 px.
- Pastikan tampilan rapi pada lebar 1366 px.
- Gunakan hamburger menu pada perangkat mobile.
- Hindari horizontal scroll pada halaman.
- Pastikan gambar menyesuaikan ukuran layar.
- Pastikan tombol mudah digunakan pada layar sentuh.

## 6. Fitur Halaman Publik
Seluruh halaman publik dapat diakses tanpa login.

Fitur yang wajib tersedia:
- Hero.
- Sambutan direktur.
- Profil institusi.
- Visi dan misi.
- Program studi.
- Fasilitas.
- Berita.
- Pengumuman.
- Pengabdian masyarakat.
- Detail pengabdian masyarakat.
- Kontak.
- Footer.

## 7. Modul Khusus Pengabdian Masyarakat
Modul utama proyek adalah community_services.

### 7.1 Halaman Publik
- Daftar kegiatan pengabdian masyarakat.
- Foto kegiatan.
- Judul kegiatan.
- Kategori kegiatan.
- Lokasi kegiatan.
- Tanggal pelaksanaan.
- Penyelenggara.
- Deskripsi kegiatan.
- Pencarian berdasarkan judul.
- Filter berdasarkan kategori.
- Halaman detail kegiatan.

Hanya kegiatan yang telah dipublikasikan
yang boleh ditampilkan pada halaman publik.

### 7.2 Halaman Admin
- Menambahkan kegiatan.
- Melihat daftar kegiatan.
- Mengubah kegiatan.
- Menghapus kegiatan.
- Mengunggah foto kegiatan.
- Mengatur status publikasi.

Gunakan konfirmasi sebelum menghapus data.

## 8. Halaman Administrator
Administrator wajib login sebelum mengakses dashboard.

Fitur admin:
- Login dan logout.
- Dashboard statistik.
- Pengelolaan profil institusi.
- Pengelolaan sambutan direktur.
- Pengelolaan visi dan misi.
- CRUD berita.
- CRUD pengumuman.
- CRUD program studi.
- CRUD fasilitas.
- CRUD pengabdian masyarakat.

Gunakan middleware autentikasi untuk melindungi
seluruh halaman dan aksi administrator.

## 9. Aturan Penulisan Kode
- Gunakan struktur MVC Laravel.
- Gunakan nama variabel yang jelas dan konsisten.
- Gunakan nama tabel dalam bahasa Inggris.
- Gunakan tag HTML lowercase.
- Hindari baris kosong yang berlebihan.
- Hindari duplikasi kode.
- Gunakan Blade layout dan component.
- Gunakan Tailwind CSS untuk styling.
- Gunakan Alpine.js untuk interaksi sederhana.
- Pisahkan logika backend dari tampilan.
- Gunakan komentar pada bagian penting.
- Hindari kode yang terlalu kompleks.
- Pastikan mahasiswa dapat menjelaskan kode.

## 10. Aturan Database
Gunakan Laravel Migration, Model, dan Seeder.

Tabel utama:
- users
- institution_profiles
- news
- announcements
- study_programs
- facilities
- community_services

Ketentuan:
- Gunakan primary key pada setiap tabel.
- Gunakan foreign key jika terdapat relasi.
- Gunakan timestamps jika diperlukan.
- Gunakan slug unik untuk URL halaman detail.
- Gunakan validasi sebelum menyimpan data.
- Gunakan data dummy untuk pengujian.
- Pastikan kompatibel dengan MySQL dan PostgreSQL.
- Hindari query khusus database jika tidak diperlukan.

## 11. Aturan Keamanan
- Jangan mengunggah file .env ke GitHub.
- Jangan menampilkan API key atau password.
- Gunakan hashing untuk password.
- Gunakan CSRF protection pada form.
- Validasi seluruh input dari pengguna.
- Validasi tipe dan ukuran file yang diunggah.
- Gunakan Eloquent atau query parameter binding.
- Batasi akses CRUD hanya untuk administrator.
- Gunakan metode HTTP yang sesuai.
- Jangan menggunakan GET untuk menghapus data.

## 12. Struktur Folder
- docs/ untuk PRD dan dokumentasi prompt.
- design/ untuk hasil ekspor Google Stitch.
- screenshots/ untuk bukti pengerjaan.
- prototype/ untuk prototipe HTML.
- app/Models/ untuk model Laravel.
- app/Http/Controllers/ untuk controller.
- resources/views/ untuk template Blade.
- resources/css/ untuk stylesheet.
- resources/js/ untuk JavaScript.
- database/migrations/ untuk migration.
- database/seeders/ untuk data awal.
- routes/web.php untuk routing website.

## 13. Dokumentasi Penggunaan AI
Simpan seluruh prompt yang digunakan.

Dokumentasi minimal:
- docs/PRD.md
- docs/prompt-desain.md
- docs/prompt-frontend.md
- docs/prompt-antigravity.md
- docs/prompt-opencode.md
- docs/revisi-desain.md

Simpan bukti penggunaan Stitch, Antigravity IDE,
OpenCode, dan hasil pengujian pada folder screenshots/.

Jangan menyimpan API key asli dalam dokumentasi.

## 14. Pengujian
Lakukan pengujian terhadap:
- Tampilan desktop 1366 px.
- Tampilan mobile 360 px.
- Navigasi halaman publik.
- Login dan logout admin.
- CRUD setiap modul.
- Validasi formulir.
- Pencarian kegiatan.
- Filter kategori kegiatan.
- Upload gambar.
- Pembatasan hak akses.
- Koneksi database lokal.
- Koneksi database online.
- Website hasil deployment.

## 15. Alur Kerja Agen
1. Baca PRD dan AGENTS.md.
2. Periksa struktur dan kondisi proyek.
3. Jelaskan rencana pengerjaan.
4. Buat atau ubah file sesuai kebutuhan.
5. Jelaskan fungsi kode yang dibuat.
6. Lakukan pengujian jika memungkinkan.
7. Laporkan hasil dan kesalahan yang ditemukan.
8. Berikan instruksi untuk pengujian manual.

## 16. Kriteria Penyelesaian
Proyek dianggap selesai apabila:
- Seluruh fitur dasar portal tersedia.
- Modul pengabdian masyarakat berfungsi.
- CRUD administrator berjalan dengan baik.
- Desain sesuai hasil Google Stitch.
- Website responsif pada 360 px dan 1366 px.
- Database lokal dan online berfungsi.
- Website publik dapat diakses secara online.
- Dokumentasi dan bukti pengerjaan lengkap.
- Mahasiswa memahami kode yang digunakan.
