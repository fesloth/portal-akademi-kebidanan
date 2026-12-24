# Dokumentasi Database — Portal Akademi Kebidanan Bina Sehat (AKBIS)

## 1. Ringkasan

- **Database lokal:** MySQL 8.0.30, nama database `db_akbis`.
- **Database produksi (rencana):** PostgreSQL melalui Supabase.
- **Akses data:** Laravel Eloquent ORM (Model + Migration + Seeder).
- **Migration bawaan Laravel dipertahankan:** `users` (beserta `password_reset_tokens` dan `sessions`), `cache`, dan `jobs`/`failed_jobs`.
- **Kompatibilitas MySQL & PostgreSQL:** seluruh migration memakai Laravel Schema Builder, tanpa raw SQL, tanpa `ENUM`, status publikasi disimpan sebagai `VARCHAR(20)` (`draft` / `published`), dan data daftar (misi, nilai institusi) memakai kolom `JSON`.
- **Autentikasi administrator** sudah diimplementasikan pada tahap berikutnya (lihat `docs/prompt-autentikasi.md`) menggunakan tabel `users` dengan kolom penanda `is_admin`. Backend CRUD konten belum diimplementasikan.

## 2. Daftar Tabel

| No | Tabel | Model | Fungsi |
|---|---|---|---|
| 1 | `users` | `App\Models\User` | Akun administrator |
| 2 | `institution_profiles` | `App\Models\InstitutionProfile` | Profil institusi AKBIS |
| 3 | `director_messages` | `App\Models\DirectorMessage` | Sambutan direktur |
| 4 | `vision_missions` | `App\Models\VisionMission` | Visi, misi, dan nilai institusi |
| 5 | `study_programs` | `App\Models\StudyProgram` | Program studi |
| 6 | `facilities` | `App\Models\Facility` | Fasilitas kampus |
| 7 | `news` | `App\Models\News` | Berita kampus |
| 8 | `announcements` | `App\Models\Announcement` | Pengumuman |
| 9 | `community_services` | `App\Models\CommunityService` | Kegiatan pengabdian masyarakat (modul khusus) |

Tabel bawaan Laravel yang tetap dipertahankan: `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, dan `migrations`.

## 3. Rincian Atribut dan Kunci

Semua tabel memiliki primary key `id` (`BIGINT UNSIGNED`, auto increment) serta `created_at` dan `updated_at` (`TIMESTAMP NULL`), kecuali disebutkan lain.

### 3.1 `users`

| Kolom | Tipe | Kunci / Ketentuan |
|---|---|---|
| id | BIGINT UNSIGNED | Primary key |
| name | VARCHAR(255) | Wajib |
| email | VARCHAR(255) | Wajib, UNIQUE |
| email_verified_at | TIMESTAMP | Nullable |
| password | VARCHAR(255) | Wajib, disimpan dalam bentuk hash (cast `hashed`) |
| is_admin | BOOLEAN | Default `false`, INDEX `users_is_admin_index`; penanda hak administrator (migration `2026_12_23_000009_add_is_admin_to_users_table`) |
| remember_token | VARCHAR(100) | Nullable |
| created_at, updated_at | TIMESTAMP | Nullable |

### 3.2 `institution_profiles`

| Kolom | Tipe | Kunci / Ketentuan |
|---|---|---|
| id | BIGINT UNSIGNED | Primary key |
| name | VARCHAR(255) | Wajib |
| short_name | VARCHAR(100) | Nullable |
| tagline | VARCHAR(255) | Nullable |
| founded_year | VARCHAR(4) | Nullable (contoh: `2004`) |
| accreditation | VARCHAR(100) | Nullable |
| address | TEXT | Nullable |
| phone | VARCHAR(50) | Nullable |
| email | VARCHAR(255) | Nullable |
| operational_hours | VARCHAR(100) | Nullable |
| website | VARCHAR(255) | Nullable |
| history | TEXT | Nullable |

### 3.3 `director_messages`

| Kolom | Tipe | Kunci / Ketentuan |
|---|---|---|
| id | BIGINT UNSIGNED | Primary key |
| name | VARCHAR(255) | Wajib, nama direktur |
| position | VARCHAR(255) | Wajib, jabatan |
| title | VARCHAR(255) | Wajib, judul sambutan |
| body | LONGTEXT | Wajib, isi sambutan |
| image | VARCHAR(255) | Nullable, path foto direktur |

### 3.4 `vision_missions`

| Kolom | Tipe | Kunci / Ketentuan |
|---|---|---|
| id | BIGINT UNSIGNED | Primary key |
| vision | TEXT | Wajib |
| missions | JSON | Nullable, array teks misi; cast `array` |
| core_values | JSON | Nullable, array `{title, description}`; cast `array` |

### 3.5 `study_programs`

| Kolom | Tipe | Kunci / Ketentuan |
|---|---|---|
| id | BIGINT UNSIGNED | Primary key |
| name | VARCHAR(255) | Wajib, INDEX `study_programs_name_index` |
| level | VARCHAR(50) | Wajib, INDEX `study_programs_level_index` |
| degree | VARCHAR(50) | Wajib, gelar lulusan |
| duration | VARCHAR(100) | Wajib, masa studi |
| accreditation | VARCHAR(100) | Nullable |
| description | TEXT | Nullable |
| image | VARCHAR(255) | Nullable |

### 3.6 `facilities`

| Kolom | Tipe | Kunci / Ketentuan |
|---|---|---|
| id | BIGINT UNSIGNED | Primary key |
| name | VARCHAR(255) | Wajib, INDEX `facilities_name_index` |
| category | VARCHAR(100) | Wajib, INDEX `facilities_category_index` |
| description | TEXT | Nullable |
| image | VARCHAR(255) | Nullable |

### 3.7 `news`

| Kolom | Tipe | Kunci / Ketentuan |
|---|---|---|
| id | BIGINT UNSIGNED | Primary key |
| title | VARCHAR(255) | Wajib, INDEX `news_title_index` |
| slug | VARCHAR(255) | Wajib, UNIQUE `news_slug_unique` |
| category | VARCHAR(100) | Wajib, INDEX `news_category_index` |
| excerpt | TEXT | Nullable |
| content | LONGTEXT | Nullable |
| image | VARCHAR(255) | Nullable |
| image_alt | VARCHAR(255) | Nullable |
| status | VARCHAR(20) | Wajib, default `draft`; nilai: `draft` / `published` |
| published_at | DATE | Nullable, INDEX `news_published_at_index` |

Index gabungan: `news_status_published_at_index` (`status`, `published_at`).
Scope: `News::published()` → `where('status', 'published')`.

### 3.8 `announcements`

| Kolom | Tipe | Kunci / Ketentuan |
|---|---|---|
| id | BIGINT UNSIGNED | Primary key |
| title | VARCHAR(255) | Wajib, INDEX `announcements_title_index` |
| slug | VARCHAR(255) | Wajib, UNIQUE `announcements_slug_unique` |
| category | VARCHAR(100) | Wajib, INDEX `announcements_category_index` |
| excerpt | TEXT | Nullable |
| content | LONGTEXT | Nullable |
| image | VARCHAR(255) | Nullable |
| is_priority | BOOLEAN | Default `false`, INDEX `announcements_is_priority_index` |
| status | VARCHAR(20) | Wajib, default `draft`; nilai: `draft` / `published` |
| published_at | DATE | Nullable, INDEX `announcements_published_at_index` |

Index gabungan: `announcements_status_published_at_index` (`status`, `published_at`).
Scope: `Announcement::published()` → `where('status', 'published')`.

### 3.9 `community_services` (modul khusus)

| Kolom | Tipe | Kunci / Ketentuan |
|---|---|---|
| id | BIGINT UNSIGNED | Primary key |
| title | VARCHAR(255) | Wajib, INDEX `community_services_title_index` |
| slug | VARCHAR(255) | Wajib, UNIQUE `community_services_slug_unique` |
| category | VARCHAR(100) | Wajib, INDEX `community_services_category_index` |
| description | TEXT | Wajib |
| location | VARCHAR(255) | Wajib |
| event_date | DATE | Wajib, INDEX `community_services_event_date_index` |
| organizer | VARCHAR(255) | Wajib |
| image | VARCHAR(255) | Nullable, path file foto |
| status | VARCHAR(20) | Wajib, default `draft`; nilai: `draft` / `published`, INDEX `community_services_status_index` |

Index gabungan: `community_services_status_event_date_index` (`status`, `event_date`).
Scope: `CommunityService::published()` → `where('status', 'published')`.

## 4. Relasi Antar Tabel

Pada tahap ini **belum ada foreign key antar tabel konten**. Setiap tabel konten berdiri sendiri karena belum ada fitur relasi (misalnya penulis berita atau galeri kegiatan) yang diimplementasikan. Tabel `users` disiapkan untuk autentikasi administrator pada tahap berikutnya.

Jika nanti diperlukan, relasi yang wajar ditambahkan melalui migration baru, misalnya `news.created_by` → `users.id` dan `community_services.created_by` → `users.id` dengan `nullOnDelete()`.

## 5. ERD (Mermaid)

```mermaid
erDiagram
    USERS {
        bigint id PK
        varchar name
        varchar email UK
        timestamp email_verified_at
        varchar password
        boolean is_admin
        varchar remember_token
        timestamp created_at
        timestamp updated_at
    }

    INSTITUTION_PROFILES {
        bigint id PK
        varchar name
        varchar short_name
        varchar tagline
        varchar founded_year
        varchar accreditation
        text address
        varchar phone
        varchar email
        varchar operational_hours
        varchar website
        text history
    }

    DIRECTOR_MESSAGES {
        bigint id PK
        varchar name
        varchar position
        varchar title
        longtext body
        varchar image
    }

    VISION_MISSIONS {
        bigint id PK
        text vision
        json missions
        json core_values
    }

    STUDY_PROGRAMS {
        bigint id PK
        varchar name
        varchar level
        varchar degree
        varchar duration
        varchar accreditation
        text description
        varchar image
    }

    FACILITIES {
        bigint id PK
        varchar name
        varchar category
        text description
        varchar image
    }

    NEWS {
        bigint id PK
        varchar title
        varchar slug UK
        varchar category
        text excerpt
        longtext content
        varchar image
        varchar image_alt
        varchar status
        date published_at
    }

    ANNOUNCEMENTS {
        bigint id PK
        varchar title
        varchar slug UK
        varchar category
        text excerpt
        longtext content
        varchar image
        boolean is_priority
        varchar status
        date published_at
    }

    COMMUNITY_SERVICES {
        bigint id PK
        varchar title
        varchar slug UK
        varchar category
        text description
        varchar location
        date event_date
        varchar organizer
        varchar image
        varchar status
    }
```

Catatan: tidak ada garis relasi karena belum ada foreign key yang dibuat (lihat bagian 4).

## 6. Seeder dan Data Awal

Seeder utama: `Database\Seeders\DatabaseSeeder`, memanggil seeder berikut secara berurutan:

| Seeder | Tabel | Jumlah data | Sumber data dummy |
|---|---|---|---|
| `AdminUserSeeder` | `users` | 1 | Akun `admin@akbisbinasehat.ac.id` dengan password acak (hash bcrypt) |
| `InstitutionProfileSeeder` | `institution_profiles` | 1 | `resources/data/admin.json` bagian `profile` |
| `DirectorMessageSeeder` | `director_messages` | 1 | `resources/data/admin.json` bagian `greeting` |
| `VisionMissionSeeder` | `vision_missions` | 1 | `resources/data/admin.json` bagian `visionMission` |
| `StudyProgramSeeder` | `study_programs` | 1 | `resources/data/admin.json` bagian `programs` |
| `FacilitySeeder` | `facilities` | 4 | `resources/data/admin.json` bagian `facilities` |
| `NewsSeeder` | `news` | 6 | `resources/data/portal.json` bagian `news`, status `published` |
| `AnnouncementSeeder` | `announcements` | 6 | `resources/data/portal.json` bagian `announcements`, status `published` |
| `CommunityServiceSeeder` | `community_services` | 4 | `resources/data/portal.json` + tanggal ISO dari `admin.json` |

Data awal `community_services` (semua `published`):

| No | Judul | Slug | Kategori | Tanggal | Lokasi | Penyelenggara |
|---|---|---|---|---|---|---|
| 1 | Edukasi Kesehatan Ibu Hamil | `edukasi-kesehatan-ibu-hamil` | Kesehatan Ibu dan Anak | 2026-11-14 | Balai Desa Sukamaju, Sleman | Prodi D3 Kebidanan AKBIS Bina Sehat |
| 2 | Pelayanan Posyandu Balita | `pelayanan-posyandu-balita` | Pelayanan Kesehatan | 2026-11-22 | Posyandu Melati III, Bantul | Prodi D3 Kebidanan AKBIS Bina Sehat |
| 3 | Sosialisasi ASI Eksklusif | `sosialisasi-asi-eksklusif` | Edukasi Kesehatan | 2026-12-05 | Puskesmas Pembantu Condongcatur | Prodi D3 Kebidanan AKBIS Bina Sehat |
| 4 | Pemeriksaan Kesehatan Gratis | `pemeriksaan-kesehatan-gratis` | Pelayanan Kesehatan | 2026-12-12 | Halaman Kampus AKBIS Bina Sehat | Prodi D3 Kebidanan AKBIS Bina Sehat |

Catatan:

- Seeder bersifat idempoten (memakai `updateOrCreate`/`firstOrCreate`), sehingga `php artisan db:seed` dapat dijalankan ulang tanpa menggandakan data.
- Nilai `image` disimpan relatif terhadap folder `public`, contoh `assets/images/ks-edukasi-ibu-hamil.png`.
- Password akun administrator dibuat acak dengan `Str::password(32)` saat seeding pertama dan tidak dicatat di repository. Autentikasi belum aktif pada tahap ini.
- Dua kegiatan berstatus draft pada prototipe admin tidak di-seed karena data awal yang diminta berjumlah 4 kegiatan.

## 7. Cara Menjalankan

Prasyarat: database MySQL `db_akbis` sudah dibuat dan konfigurasi koneksi ada di `.env` lokal (tidak diunggah ke repository).

```bash
php artisan migrate
php artisan db:seed
php artisan migrate:status
```

Untuk production PostgreSQL/Supabase, gunakan migration yang sama dengan mengatur koneksi `pgsql` melalui environment variables hosting. Jangan menjalankan `migrate:fresh` pada database yang sudah berisi data tanpa konfirmasi.

## 8. Hasil Pengujian Lokal (23 Desember 2026)

| Pengujian | Perintah | Hasil |
|---|---|---|
| Koneksi database | `mysql -u root -p db_akbis` dan `php artisan db:show` | Berhasil, MySQL 8.0.30, database `db_akbis` |
| Migrasi | `php artisan migrate --force` | Berhasil, 11 migration `DONE` |
| Status migrasi | `php artisan migrate:status` | Semua 11 migration berstatus `Ran` (batch 1) |
| Seeder | `php artisan db:seed --force` | Berhasil, 9 seeder `DONE` |
| Jumlah data | Query `COUNT(*)` tiap tabel | users 1, institution_profiles 1, director_messages 1, vision_missions 1, study_programs 1, facilities 4, news 6, announcements 6, community_services 4 |
| Idempoten | `php artisan db:seed --force` dijalankan ulang | Jumlah baris tetap sama |
| Scope published | `php artisan tinker` | `News::published()` 6, `Announcement::published()` 6, `CommunityService::published()` 4 |
| Cast & JSON | `php artisan tinker` | `event_date` terbaca `2026-11-14`; `missions` 4 item; `core_values` 3 item |
| Keamanan password | Query `users` | Password tersimpan sebagai hash bcrypt (`$2y$`, panjang 60), bukan teks biasa |

Catatan pengujian: ekstensi `pdo_pgsql` tidak tersedia di lingkungan lokal (hanya `pdo_mysql`), sehingga koneksi PostgreSQL/Supabase belum diuji langsung. Migration dirancang portabel untuk PostgreSQL.
