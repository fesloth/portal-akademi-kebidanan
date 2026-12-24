# Prompt dan Hasil Pengerjaan — Struktur Database AKBIS

## 1. Prompt Pengguna

```text
Lanjutkan pengembangan website Akademi Kebidanan Bina Sehat (AKBIS) menggunakan Laravel 13.

Baca terlebih dahulu:
- AGENTS.md
- docs/PRD.md
- docs/prompt-blade-publik.md
- docs/prompt-blade-admin.md
- Struktur controller, model, migration, dan Blade yang sudah tersedia.

Tujuan:
Membuat struktur database, migration, model Eloquent, dan seeder untuk website AKBIS.

Database lokal menggunakan MySQL dengan nama db_akbis. Database production nantinya menggunakan PostgreSQL Supabase.

Buat atau sesuaikan tabel berikut:
1. users
2. institution_profiles
3. director_messages
4. vision_missions
5. study_programs
6. facilities
7. news
8. announcements
9. community_services

Pertahankan migration bawaan Laravel yang masih diperlukan dan hindari pembuatan tabel duplikat.

Modul khusus community_services wajib memiliki kolom:
- id
- title
- slug (unique)
- category
- description
- location
- event_date
- organizer
- image (nullable)
- status (draft atau published)
- created_at
- updated_at

Ketentuan teknis:
- Gunakan Laravel Schema Builder.
- Buat migration yang kompatibel dengan MySQL dan PostgreSQL.
- Hindari raw SQL yang hanya berjalan pada MySQL.
- Gunakan primary key, unique constraint, index, nullable, dan default value sesuai kebutuhan.
- Buat model Eloquent untuk setiap entitas.
- Tentukan fillable dan casts yang sesuai.
- Buat scope published untuk konten yang memiliki status publikasi.
- Tambahkan index pada kolom pencarian dan filter yang diperlukan.
- Buat seeder berdasarkan data dummy pada prototype sebelumnya.
- Gunakan data institusi Akademi Kebidanan Bina Sehat.
- Jangan membuat password admin hardcoded atau menyimpan informasi rahasia ke repository.

Data awal pengabdian masyarakat:
1. Edukasi Kesehatan Ibu Hamil
2. Pelayanan Posyandu Balita
3. Sosialisasi ASI Eksklusif
4. Pemeriksaan Kesehatan Gratis

Pengujian:
- Periksa koneksi database.
- Jalankan php artisan migrate.
- Jalankan php artisan db:seed.
- Jalankan php artisan migrate:status.
- Pastikan tabel dan data awal berhasil dibuat.
- Jangan menjalankan migrate:fresh atau menghapus database tanpa konfirmasi.

Dokumentasi:
- Simpan prompt dan hasil pengerjaan ke docs/prompt-database.md.
- Buat docs/database.md yang berisi daftar tabel, atribut, tipe data, kunci, relasi jika ada, dan ERD menggunakan Mermaid.

Jangan mengubah desain halaman publik maupun admin. Jangan menghapus dokumentasi dan prototype sebelumnya. Jangan mengubah APP_KEY atau mengunggah file .env.

Untuk tahap ini, jangan mengimplementasikan autentikasi, backend CRUD, atau melakukan git push.

Tampilkan ringkasan migration, model, seeder, dan hasil pengujian database.
```

## 2. Ringkasan Pengerjaan

### Migration yang dibuat

| File | Tabel |
|---|---|
| `2026_12_23_000001_create_institution_profiles_table.php` | `institution_profiles` |
| `2026_12_23_000002_create_director_messages_table.php` | `director_messages` |
| `2026_12_23_000003_create_vision_missions_table.php` | `vision_missions` |
| `2026_12_23_000004_create_study_programs_table.php` | `study_programs` |
| `2026_12_23_000005_create_facilities_table.php` | `facilities` |
| `2026_12_23_000006_create_news_table.php` | `news` |
| `2026_12_23_000007_create_announcements_table.php` | `announcements` |
| `2026_12_23_000008_create_community_services_table.php` | `community_services` |

Migration bawaan Laravel (`users`, `cache`, `jobs`) dipertahankan tanpa diubah dan tanpa membuat tabel duplikat. Semua migration memakai Schema Builder dan tidak memakai raw SQL, `ENUM`, maupun fitur khusus MySQL sehingga portabel untuk PostgreSQL.

### Model Eloquent yang dibuat

- `app/Models/InstitutionProfile.php`
- `app/Models/DirectorMessage.php`
- `app/Models/VisionMission.php` (cast `missions` dan `core_values` ke `array`)
- `app/Models/StudyProgram.php`
- `app/Models/Facility.php`
- `app/Models/News.php` (scope `published()`, cast `published_at` ke `date`)
- `app/Models/Announcement.php` (scope `published()`, cast `is_priority` ke `boolean`, `published_at` ke `date`)
- `app/Models/CommunityService.php` (scope `published()`, cast `event_date` ke `date`)
- `app/Models/User.php` (model bawaan Laravel dipertahankan, password memakai cast `hashed`)

Setiap model memiliki `$fillable` sesuai kolom tabel.

### Seeder yang dibuat

- `database/seeders/Support/PrototypeData.php` — pembaca `resources/data/portal.json` dan `resources/data/admin.json`, konversi tanggal Indonesia ke `Y-m-d`.
- `AdminUserSeeder.php` — membuat akun administrator dengan password acak (`Str::password(32)`) dan hash bcrypt, tanpa password hardcoded.
- `InstitutionProfileSeeder.php`
- `DirectorMessageSeeder.php`
- `VisionMissionSeeder.php`
- `StudyProgramSeeder.php`
- `FacilitySeeder.php`
- `NewsSeeder.php`
- `AnnouncementSeeder.php`
- `CommunityServiceSeeder.php` — mengisi 4 kegiatan pengabdian awal berstatus `published`.
- `DatabaseSeeder.php` — memanggil seluruh seeder di atas.

### Dokumentasi

- `docs/database.md` — daftar tabel, atribut, tipe data, kunci, index, relasi, ERD Mermaid, data awal, dan hasil pengujian.
- `docs/prompt-database.md` — prompt dan ringkasan pengerjaan ini.

## 3. Hasil Pengujian

| Pengujian | Hasil |
|---|---|
| Koneksi MySQL `db_akbis` | Berhasil, MySQL 8.0.30. Database dibuat dengan `CREATE DATABASE IF NOT EXISTS db_akbis` (sebelumnya kosong, 0 tabel). |
| `php artisan migrate --force` | Berhasil. 3 migration bawaan + 8 migration baru = 11 migration `DONE`. |
| `php artisan db:seed --force` | Berhasil. 9 seeder `DONE`. |
| `php artisan migrate:status` | Semua 11 migration berstatus `Ran` pada batch 1. |
| Jumlah data awal | `users` 1, `institution_profiles` 1, `director_messages` 1, `vision_missions` 1, `study_programs` 1, `facilities` 4, `news` 6, `announcements` 6, `community_services` 4. |
| Data awal pengabdian | 4 kegiatan sesuai daftar: Edukasi Kesehatan Ibu Hamil, Pelayanan Posyandu Balita, Sosialisasi ASI Eksklusif, Pemeriksaan Kesehatan Gratis; semuanya `published`. |
| Seeder ulang (idempoten) | `php artisan db:seed --force` dijalankan kedua kali, jumlah baris tetap sama (tidak ada duplikat). |
| Scope `published` | `News::published()` = 6, `Announcement::published()` = 6, `CommunityService::published()` = 4. |
| Cast model | `event_date` dikembalikan sebagai objek tanggal (`2026-11-14`); `missions` 4 item; `core_values` 3 item. |
| Password administrator | Tersimpan sebagai hash bcrypt (`$2y$`, panjang 60), bukan teks biasa. Password acak tidak ditampilkan. |
| `migrate:fresh` | Tidak dijalankan. Tidak ada database/tabel yang dihapus. |
| `.env` dan `APP_KEY` | Tidak diubah. `.env` tidak diunggah (tetap diabaikan `.gitignore`). |

Catatan: ekstensi `pdo_pgsql` tidak terpasang di PHP lokal, sehingga koneksi PostgreSQL/Supabase belum dapat diuji langsung. Migration menggunakan Schema Builder portabel agar dapat dijalankan pada PostgreSQL nanti.

## 4. Catatan Lanjutan

- Halaman publik dan admin masih memakai data dummy JSON (`resources/data/*.json`) dan belum diubah untuk membaca database, sesuai batasan tahap ini.
- Autentikasi, middleware admin, dan CRUD backend belum diimplementasikan.
- Tidak ada `git push` yang dilakukan.
