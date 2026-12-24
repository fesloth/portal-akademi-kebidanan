# Prompt Finalisasi Proyek UAS IMK

Dokumen ini menyimpan prompt yang digunakan untuk finalisasi dokumentasi
Proyek 12 — Portal Akademi Kebidanan Bina Sehat (AKBIS).

## Identitas

- Nama: Syahla Nur Azizah
- NIM: C030325053
- Kelas: TI-3B
- Nomor Absen: 12
- Program Studi: D3 Teknik Informatika
- Perguruan Tinggi: Politeknik Negeri Banjarmasin
- Website production: https://portal-akademi-kebidanan.vercel.app

## Prompt

```text
Lakukan finalisasi proyek UAS Interaksi Manusia dan Komputer (IMK) dengan judul
Portal Akademi Kebidanan Bina Sehat (AKBIS).

Identitas mahasiswa:
- Nama: Syahla Nur Azizah
- NIM: C030325053
- Kelas: TI-3B
- Nomor Absen: 12
- Program Studi: D3 Teknik Informatika
- Perguruan Tinggi: Politeknik Negeri Banjarmasin

Website production: https://portal-akademi-kebidanan.vercel.app

Lakukan pekerjaan berikut:
1. Periksa seluruh struktur folder proyek.
2. Rapikan README.md menggunakan bahasa Indonesia dengan tampilan profesional
   dan minimalis.
3. Cantumkan deskripsi proyek, identitas mahasiswa, fitur utama, tech stack,
   arsitektur sistem, struktur folder, instalasi lokal, konfigurasi database,
   dan link deployment.
4. Jelaskan penggunaan Google Stitch, Antigravity IDE MCP, dan OpenCode dalam
   proses pengembangan.
5. Cantumkan modul khusus Kegiatan Pengabdian Masyarakat.
6. Periksa kelengkapan dokumentasi pada folder docs/.
7. Periksa kelengkapan desain pada folder design/.
8. Periksa kelengkapan prototype pada folder prototype/.
9. Periksa seluruh screenshot pada folder screenshots/.
10. Buat daftar screenshot yang tersedia dan yang masih kurang.
11. Pastikan .env, .env.supabase, password, API key, dan secret key tidak masuk
    repository GitHub.
12. Periksa riwayat Git terhadap kemungkinan kebocoran kredensial tanpa
    menampilkan nilai rahasianya.
13. Dokumentasikan kendala dan solusi selama pengembangan, termasuk error MCP
    Stitch, kompatibilitas PHP dan Node.js, APP_KEY Vercel, dan koneksi
    PostgreSQL Supabase.
14. Jelaskan bahwa ekspor desain dilakukan secara manual karena kendala MCP.
15. Buat docs/final-checklist.md.
16. Buat docs/prompt-finalisasi.md.
17. Periksa kembali kelengkapan proyek berdasarkan PRD.

Jangan mengubah desain, fitur, database, atau konfigurasi deployment yang sudah
berfungsi. Jangan menghapus screenshot dan dokumentasi yang sudah tersedia.
Jangan membuat bukti pengujian palsu. Jangan melakukan git push otomatis.
Laporkan hasil pemeriksaan dan daftar kekurangan proyek secara lengkap.
```

## Ringkasan Tindak Lanjut

- `README.md` dirapikan dengan bahasa Indonesia.
- `docs/final-checklist.md` dibuat berdasarkan hasil pemeriksaan nyata.
- `docs/prompt-finalisasi.md` ini dibuat sebagai dokumentasi prompt.
- Tidak ada perubahan pada desain, fitur, database, maupun konfigurasi
  deployment.
- Tidak ada screenshot atau dokumentasi yang dihapus.
- Tidak dilakukan `git push`.
- Pengujian yang dicatat adalah hasil nyata: `php artisan test` (63 tes,
  496 assertion), `npm run build`, pemeriksaan HTTP halaman production, serta
  pemeriksaan keamanan riwayat Git.
