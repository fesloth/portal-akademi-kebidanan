<?php

namespace App\Http\Requests\Admin;

use App\Models\News;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi penambahan berita kampus.
 */
class StoreNewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'category' => ['required', 'string', Rule::in(News::CATEGORIES)],
            'excerpt' => ['required', 'string', 'max:1000'],
            'content' => ['required', 'string', 'min:20'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'string', Rule::in(News::STATUSES)],
            'published_at' => ['required', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul berita wajib diisi.',
            'title.min' => 'Judul berita minimal 5 karakter.',
            'title.max' => 'Judul berita maksimal 255 karakter.',
            'category.required' => 'Kategori berita wajib dipilih.',
            'category.in' => 'Kategori berita tidak valid.',
            'excerpt.required' => 'Ringkasan berita wajib diisi.',
            'excerpt.max' => 'Ringkasan berita maksimal 1000 karakter.',
            'content.required' => 'Isi berita wajib diisi.',
            'content.min' => 'Isi berita minimal 20 karakter.',
            'image.file' => 'Foto berita tidak valid.',
            'image.image' => 'Foto berita harus berupa gambar.',
            'image.mimes' => 'Format foto tidak didukung. Gunakan JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto melebihi batas maksimal 2 MB.',
            'image_alt.max' => 'Teks alternatif foto maksimal 255 karakter.',
            'status.required' => 'Status publikasi wajib dipilih.',
            'status.in' => 'Status publikasi tidak valid.',
            'published_at.required' => 'Tanggal publikasi wajib diisi.',
            'published_at.date' => 'Tanggal publikasi tidak valid.',
        ];
    }
}
