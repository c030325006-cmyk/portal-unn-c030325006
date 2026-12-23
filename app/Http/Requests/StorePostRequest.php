<?php

namespace App\Http\Requests;

use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && $user->is_active && in_array($user->role, ['admin', 'editor'], true);
    }

    public function rules(): array
    {
        $postId = $this->route('post')?->id;

        return [
            'type' => ['required', Rule::in(Post::TYPES)],
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('posts', 'slug')->ignore($postId),
            ],
            'category' => ['nullable', 'string', 'max:80'],
            'excerpt' => ['nullable', 'string', 'max:600'],
            'content' => ['required', 'string', 'min:20'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
            'expires_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'type.required' => 'Jenis konten (Berita atau Pengumuman) wajib dipilih.',
            'title.required' => 'Judul konten wajib diisi.',
            'title.min' => 'Judul konten minimal 5 karakter.',
            'content.required' => 'Isi berita atau pengumuman wajib diisi.',
            'content.min' => 'Isi berita atau pengumuman minimal 20 karakter.',
            'image.image' => 'Berkas sampul harus berupa gambar.',
            'image.max' => 'Ukuran gambar sampul maksimal 2 MB.',
        ];
    }
}
