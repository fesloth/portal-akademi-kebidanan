<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Supabase Storage (REST API)
    |--------------------------------------------------------------------------
    |
    | Konfigurasi penyimpanan gambar konten AKBIS di Supabase Storage.
    | Berkas diunggah melalui Storage REST API memakai secret key server-side.
    | Secret key TIDAK boleh dikirim ke browser, log, atau dokumentasi.
    |
    | - FILESYSTEM_DISK=supabase  -> gunakan Supabase Storage
    | - FILESYSTEM_DISK=public    -> gunakan penyimpanan lokal (storage/app/public)
    |
    */

    'url' => env('SUPABASE_URL'),

    'secret_key' => env('SUPABASE_SECRET_KEY'),

    'bucket' => env('SUPABASE_BUCKET', 'akbis-images'),

    'timeout' => (int) env('SUPABASE_STORAGE_TIMEOUT', 30),

];
