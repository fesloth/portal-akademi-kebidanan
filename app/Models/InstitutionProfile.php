<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Profil institusi Akademi Kebidanan Bina Sehat (AKBIS).
 */
class InstitutionProfile extends Model
{
    protected $fillable = [
        'name',
        'short_name',
        'tagline',
        'founded_year',
        'accreditation',
        'address',
        'phone',
        'email',
        'operational_hours',
        'website',
        'history',
    ];

    /**
     * Data profil utama; bila tabel belum berisi data, gunakan nilai bawaan
     * agar halaman tetap tampil tanpa error.
     */
    public static function current(): self
    {
        return static::query()->orderBy('id')->first() ?? new static([
            'name' => 'Akademi Kebidanan Bina Sehat',
            'short_name' => 'AKBIS Bina Sehat',
            'tagline' => 'Mewujudkan Bidan Profesional, Peduli, dan Berintegritas.',
            'founded_year' => '2004',
            'accreditation' => 'Baik Sekali (LAM-PTKes)',
            'address' => 'Jl. Kesehatan No. 48, Sinduadi, Mlati, Sleman, DI Yogyakarta 55284',
            'phone' => '(0274) 552-819',
            'email' => 'info@akbisbinasehat.ac.id',
            'operational_hours' => 'Senin–Jumat, 08.00–16.00 WIB',
            'website' => 'https://akbisbinasehat.ac.id',
            'history' => '',
        ]);
    }

    /**
     * Nomor telepon dalam format tautan tel: (hanya angka dan tanda plus).
     */
    public function phoneHref(): string
    {
        $digits = preg_replace('/[^0-9+]/', '', (string) $this->phone);

        if (str_starts_with($digits, '0')) {
            $digits = '+62'.substr($digits, 1);
        }

        return 'tel:'.$digits;
    }
}
