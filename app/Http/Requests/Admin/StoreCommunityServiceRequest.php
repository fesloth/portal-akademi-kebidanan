<?php

namespace App\Http\Requests\Admin;

use App\Models\CommunityService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi penambahan kegiatan pengabdian masyarakat.
 */
class StoreCommunityServiceRequest extends FormRequest
{
    /**
     * Hanya administrator yang boleh menyimpan data.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /**
     * Aturan validasi tambah kegiatan.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'category' => ['required', 'string', Rule::in(CommunityService::CATEGORIES)],
            'description' => ['required', 'string', 'min:20'],
            'location' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'organizer' => ['required', 'string', 'max:255'],
            'image' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'string', Rule::in(CommunityService::STATUSES)],
        ];
    }

    /**
     * Pesan kesalahan berbahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul kegiatan wajib diisi.',
            'title.min' => 'Judul kegiatan minimal 5 karakter.',
            'title.max' => 'Judul kegiatan maksimal 255 karakter.',
            'category.required' => 'Kategori kegiatan wajib dipilih.',
            'category.in' => 'Kategori kegiatan tidak valid.',
            'description.required' => 'Deskripsi kegiatan wajib diisi.',
            'description.min' => 'Deskripsi kegiatan minimal 20 karakter.',
            'location.required' => 'Lokasi kegiatan wajib diisi.',
            'location.max' => 'Lokasi kegiatan maksimal 255 karakter.',
            'event_date.required' => 'Tanggal pelaksanaan wajib diisi.',
            'event_date.date' => 'Tanggal pelaksanaan tidak valid.',
            'organizer.required' => 'Penyelenggara wajib diisi.',
            'organizer.max' => 'Nama penyelenggara maksimal 255 karakter.',
            'image.required' => 'Foto kegiatan wajib diunggah.',
            'image.file' => 'Foto kegiatan tidak valid.',
            'image.image' => 'Foto kegiatan harus berupa gambar. Gunakan JPG, JPEG, PNG, atau WEBP.',
            'image.mimes' => 'Format foto tidak didukung. Gunakan JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto melebihi batas maksimal 2 MB.',
            'image.uploaded' => 'Foto kegiatan gagal diunggah. Ukuran berkas mungkin melebihi batas server.',
            'status.required' => 'Status publikasi wajib dipilih.',
            'status.in' => 'Status publikasi tidak valid.',
        ];
    }

    /**
     * Nama atribut yang mudah dibaca pada pesan kesalahan.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul kegiatan',
            'category' => 'kategori',
            'description' => 'deskripsi',
            'location' => 'lokasi',
            'event_date' => 'tanggal pelaksanaan',
            'organizer' => 'penyelenggara',
            'image' => 'foto kegiatan',
            'status' => 'status publikasi',
        ];
    }
}
