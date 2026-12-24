# Prompt Integrasi Supabase Storage

Prompt ini disimpan sebagai dokumentasi penggunaan AI saat menambahkan
penyimpanan gambar berbasis Supabase Storage pada Portal AKBIS.

## Prompt

```text
Integrasikan seluruh fitur unggah gambar pada Portal Akademi Kebidanan
Bina Sehat (Laravel 13, Blade, Tailwind CSS, Alpine.js) dengan Supabase Storage
untuk persiapan deployment ke Vercel.

Ketentuan:
1. Buat layanan penyimpanan gambar yang reusable (service/adapter) memakai
   Supabase Storage REST API melalui Laravel HTTP Client.
2. Dukung unggah, penggantian, penghapusan, dan pengambilan URL publik gambar.
3. Gunakan variabel lingkungan:
   FILESYSTEM_DISK, SUPABASE_URL, SUPABASE_SECRET_KEY, SUPABASE_BUCKET.
   Jangan pernah menampilkan, mencatat di log, atau mengirim secret key ke
   browser/frontend/dokumentasi.
4. Bucket publik `akbis-images` dengan folder:
   pengabdian/, berita/, program-studi/, fasilitas/, direktur/, profil/.
   Nama berkas harus unik.
5. Saat FILESYSTEM_DISK=public, gambar tetap disimpan lokal di
   storage/app/public. Saat FILESYSTEM_DISK=supabase, gambar disimpan di
   Supabase Storage.
6. Validasi gambar JPG, JPEG, PNG, WebP maksimal 2 MB.
7. Database hanya menyimpan path objek (mis. `berita/uuid.png`), bukan URL penuh.
   URL dihasilkan oleh service.
8. Gambar bawaan (`public/assets/images/...`) dan data lama harus tetap dapat
   ditampilkan. Jangan hapus aset bawaan saat gambar diganti/dihapus.
9. Jangan menghapus gambar lama sebelum unggah gambar baru dan perubahan
   database berhasil. Tangani kegagalan unggah/hapus dengan aman.
10. Jangan membuat policy Storage yang mengizinkan pengunjung umum melakukan
    unggah atau hapus.
11. Jangan mengubah desain Warm Terracotta dan jangan mengubah konfigurasi
    database yang sudah berfungsi.
12. Uji dengan Http::fake() dan Storage::fake('public') agar tidak menyentuh
    data Storage asli, jalankan `php artisan test` dan `npm run build`.
13. Buat dokumentasi docs/prompt-supabase-storage.md dan
    docs/supabase-storage.md, serta perbarui .env.example dengan placeholder
    tanpa nilai rahasia.
```
