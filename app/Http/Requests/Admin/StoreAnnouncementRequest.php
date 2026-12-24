<?php

namespace App\Http\Requests\Admin;

use App\Models\Announcement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi penambahan pengumuman.
 */
class StoreAnnouncementRequest extends FormRequest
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
            'category' => ['required', 'string', Rule::in(Announcement::CATEGORIES)],
            'excerpt' => ['required', 'string', 'max:1000'],
            'content' => ['required', 'string', 'min:20'],
            'is_priority' => ['nullable', 'boolean'],
            'status' => ['required', 'string', Rule::in(Announcement::STATUSES)],
            'published_at' => ['required', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'title.min' => 'Judul pengumuman minimal 5 karakter.',
            'title.max' => 'Judul pengumuman maksimal 255 karakter.',
            'category.required' => 'Kategori pengumuman wajib dipilih.',
            'category.in' => 'Kategori pengumuman tidak valid.',
            'excerpt.required' => 'Ringkasan pengumuman wajib diisi.',
            'excerpt.max' => 'Ringkasan pengumuman maksimal 1000 karakter.',
            'content.required' => 'Isi pengumuman wajib diisi.',
            'content.min' => 'Isi pengumuman minimal 20 karakter.',
            'status.required' => 'Status publikasi wajib dipilih.',
            'status.in' => 'Status publikasi tidak valid.',
            'published_at.required' => 'Tanggal publikasi wajib diisi.',
            'published_at.date' => 'Tanggal publikasi tidak valid.',
        ];
    }
}
