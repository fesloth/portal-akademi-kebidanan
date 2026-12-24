# Dokumentasi Penggunaan OpenCode

Nama: Syahla Nur Azizah
NIM: C030325053
Kelas: TI-3B
Proyek: 12 - Akademi Kebidanan Bina Sehat

## 1. Model AI

- **Provider:** OpenCode API
- **Model:** DeepSeek V4.1 Flash 1214 Free
- **Proyek:** Portal Akademi Kebidanan Bina Sehat (AKBIS)
- **Tujuan:** Membantu analisis workspace, verifikasi desain, implementasi frontend, pengujian, dan revisi website.

## 2. Prompt Analisis Workspace Awal

Lakukan analisis terhadap workspace proyek `portal-akademi-kebidanan`. Baca dokumen `AGENTS.md`, `docs/PRD.md`, `docs/prompt-desain.md`, dan `docs/revisi-desain.md` sebagai acuan pengembangan.

Periksa struktur folder, kelengkapan dokumentasi, serta file HTML dan PNG hasil ekspor desain Google Stitch pada folder `design`. Identifikasi file yang belum tersedia dan berikan rekomendasi tahapan implementasi frontend. Jangan mengubah atau menghapus file sebelum proses analisis selesai.

## 3. Hasil Analisis Workspace Awal

OpenCode melakukan pemeriksaan terhadap struktur workspace dan dokumen perencanaan proyek. Hasil analisis awal menunjukkan bahwa folder dokumentasi dan folder desain telah tersedia, tetapi file HTML dan PNG hasil ekspor Google Stitch belum tersedia secara lengkap.

Kendala tersebut terjadi karena proses ekspor melalui MCP Stitch pada Antigravity mengalami kegagalan. Sebagai solusi, desain diunduh secara manual dari Google Stitch dan dimasukkan ke folder `design` sesuai dengan struktur yang telah ditentukan.

## 4. Prompt Verifikasi Ulang Desain

Lakukan verifikasi ulang terhadap seluruh file desain pada folder `design`. Pastikan setiap folder desain memiliki file HTML dan PNG yang dapat digunakan sebagai referensi implementasi frontend.

Periksa kelengkapan desain berikut:

1. Beranda desktop.
2. Beranda revisi desktop.
3. Beranda mobile.
4. Daftar pengabdian masyarakat.
5. Detail pengabdian masyarakat.
6. Login administrator.
7. Dashboard administrator.
8. Kelola pengabdian masyarakat.
9. Tambah kegiatan pengabdian.
10. Edit kegiatan pengabdian.

Pastikan desain menggunakan tema Warm Terracotta, tipografi Lora dan Poppins, serta komponen antarmuka yang konsisten. Laporkan hasil pemeriksaan sebelum melanjutkan implementasi.

## 5. Hasil Verifikasi Ulang Desain

Setelah proses pengunduhan manual dilakukan, sepuluh folder desain telah dilengkapi dengan file HTML dan PNG berdasarkan hasil ekspor Google Stitch.

Desain tersebut digunakan sebagai referensi visual untuk pengembangan halaman publik dan administrator. Elemen utama yang dijadikan acuan meliputi palet warna, tipografi, navigasi, tombol, kartu informasi, formulir, dan tata letak responsif.

## 6. Prompt Implementasi Frontend

Implementasikan frontend Portal Akademi Kebidanan Bina Sehat berdasarkan dokumen PRD, AGENTS.md, dan hasil desain Google Stitch yang tersedia pada folder `design`.

Gunakan ketentuan berikut:

- Gunakan HTML, Tailwind CSS, dan JavaScript untuk tahap prototype.
- Terapkan tema Warm Terracotta secara konsisten.
- Gunakan font Lora untuk judul dan Poppins untuk teks antarmuka.
- Buat tampilan responsif untuk desktop dan mobile.
- Gunakan Lucide Icons secara konsisten.
- Buat navigasi yang mudah dipahami pengguna.
- Sediakan halaman beranda, profil, program studi, fasilitas, berita, pengumuman, pengabdian masyarakat, dan kontak.
- Buat halaman detail berita dan detail pengabdian masyarakat.
- Buat halaman login, dashboard, dan pengelolaan konten administrator.
- Sediakan fitur pencarian dan filter pada halaman pengabdian masyarakat.
- Simpan hasil implementasi awal pada folder `prototype`.
- Pertahankan file desain asli dan dokumentasi proyek.

Setelah prototype selesai, integrasikan frontend ke Laravel menggunakan Blade, Tailwind CSS, Alpine.js, dan Vite. Gunakan layout, partial, dan komponen yang dapat digunakan kembali.

## 7. Hasil Implementasi Frontend

OpenCode menghasilkan prototype frontend halaman publik dan administrator berdasarkan desain Google Stitch. Halaman publik yang dikembangkan meliputi:

| No. | Halaman | Nama file prototype |
|---|---|---|
| 1 | Beranda | index.html |
| 2 | Profil institusi | profil.html |
| 3 | Program studi | program-studi.html |
| 4 | Fasilitas | fasilitas.html |
| 5 | Berita | berita.html |
| 6 | Detail berita | berita-detail.html |
| 7 | Pengumuman | pengumuman.html |
| 8 | Pengabdian masyarakat | pengabdian.html |
| 9 | Detail pengabdian | pengabdian-detail.html |
| 10 | Kontak | kontak.html |

Selain halaman publik, dikembangkan halaman login, dashboard administrator, pengelolaan profil, sambutan direktur, visi dan misi, program studi, fasilitas, berita, pengumuman, serta pengabdian masyarakat.

Prototype kemudian diintegrasikan ke dalam Laravel menggunakan Blade, Tailwind CSS, Alpine.js, dan Vite. Implementasi dilanjutkan dengan pengembangan autentikasi, database, dan fitur CRUD.

## 8. Pengujian dan Revisi

Pengujian dan revisi dilakukan secara bertahap untuk meningkatkan kualitas antarmuka dan memastikan kesesuaian implementasi dengan kebutuhan sistem.

| No. | Aspek | Pengujian dan revisi |
|---|---|---|
| 1 | Navigasi | Memeriksa fungsi tautan antarhalaman. |
| 2 | Responsivitas | Memeriksa tampilan desktop dan mobile. |
| 3 | Ikon | Memperbaiki ukuran, posisi, dan kesejajaran ikon menggunakan Lucide Icons. |
| 4 | Konsistensi desain | Menyesuaikan warna, tipografi, tombol, dan komponen antarmuka. |
| 5 | Integrasi Laravel | Mengintegrasikan prototype HTML ke dalam Blade. |
| 6 | Autentikasi | Memeriksa proses login dan akses administrator. |
| 7 | Database | Mengintegrasikan MySQL lokal dan PostgreSQL Supabase. |
| 8 | Storage | Melakukan debugging terhadap kegagalan upload gambar dengan HTTP 400. |
| 9 | Deployment | Melakukan konfigurasi dan publikasi website melalui Vercel. |

Hasil revisi digunakan untuk meningkatkan konsistensi tampilan, kemudahan penggunaan, dan kualitas implementasi website. Kendala pada integrasi Supabase Storage masih memerlukan perbaikan dan pengujian ulang agar seluruh fitur dapat berjalan secara optimal.