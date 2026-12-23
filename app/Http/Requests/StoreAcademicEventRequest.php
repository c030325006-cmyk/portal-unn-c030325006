<?php

namespace App\Http\Requests;

use App\Models\AcademicEvent;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAcademicEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && $user->is_active && in_array($user->role, ['admin', 'editor'], true);
    }

    public function rules(): array
    {
        $eventId = $this->route('academic_event')?->id;

        return [
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('academic_events', 'slug')->ignore($eventId),
            ],
            'academic_year' => ['required', 'string', 'regex:/^\d{4}\/\d{4}$/'],
            'semester' => ['required', Rule::in(AcademicEvent::SEMESTERS)],
            'category' => ['required', Rule::in(AcademicEvent::CATEGORIES)],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'location' => ['nullable', 'string', 'max:150'],
            'organizer' => ['nullable', 'string', 'max:150'],
            'description' => ['required', 'string', 'min:15'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_highlight' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul agenda akademik wajib diisi.',
            'title.min' => 'Judul agenda akademik minimal 5 karakter.',
            'academic_year.required' => 'Tahun akademik wajib diisi (contoh: 2026/2027).',
            'academic_year.regex' => 'Format tahun akademik harus YYYY/YYYY (contoh: 2026/2027).',
            'semester.required' => 'Semester wajib dipilih.',
            'semester.in' => 'Semester harus bernilai Ganjil, Genap, atau Antara.',
            'category.required' => 'Kategori kegiatan wajib dipilih.',
            'start_date.required' => 'Tanggal mulai kegiatan wajib diisi.',
            'end_date.required' => 'Tanggal selesai kegiatan wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
            'description.required' => 'Deskripsi agenda akademik wajib diisi.',
            'description.min' => 'Deskripsi agenda akademik minimal 15 karakter.',
            'image.image' => 'Berkas yang diunggah harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
