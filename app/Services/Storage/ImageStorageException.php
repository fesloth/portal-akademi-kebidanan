<?php

namespace App\Services\Storage;

use RuntimeException;

/**
 * Kesalahan penyimpanan gambar dengan pesan yang aman ditampilkan ke admin.
 * Pesan tidak boleh memuat secret key, token, atau kredensial apa pun.
 */
class ImageStorageException extends RuntimeException
{
    public function __construct(string $userMessage)
    {
        parent::__construct($userMessage);
    }
}
