@extends('layouts.admin')

@section('title', $post->exists ? 'Ubah Berita/Pengumuman' : 'Tambah Berita/Pengumuman')
@section('page_title', $post->exists ? 'Ubah Berita / Pengumuman' : 'Tambah Berita / Pengumuman')
@section('page_subtitle', 'Kelola publikasi informasi kampus beserta unggahan gambar sampul')

@section('content')
    <div class="max-w-4xl">
        <form
            method="POST"
            action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
            enctype="multipart/form-data"
            class="bg-white rounded-xl border border-slate-200 p-6 space-y-5 shadow-xs"
        >
            @csrf
            @if ($post->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="type" class="block text-sm font-semibold text-slate-700 mb-1">Jenis Konten <span class="text-red-600">*</span></label>
                    <select id="type" name="type" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm bg-white">
                        <option value="berita" @selected(old('type', $post->type) === 'berita')>Berita Kampus</option>
                        <option value="pengumuman" @selected(old('type', $post->type) === 'pengumuman')>Pengumuman Resmi</option>
                    </select>
                </div>

                <div>
                    <label for="category" class="block text-sm font-semibold text-slate-700 mb-1">Kategori</label>
                    <input type="text" id="category" name="category" value="{{ old('category', $post->category) }}" placeholder="Akademik / Riset & Inovasi / Kemahasiswaan" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div class="md:col-span-2">
                    <label for="title" class="block text-sm font-semibold text-slate-700 mb-1">Judul Konten <span class="text-red-600">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label for="slug" class="block text-sm font-semibold text-slate-700 mb-1">Slug URL (Opsional)</label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug', $post->slug) }}" placeholder="dibuat-otomatis-dari-judul" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label for="expires_at" class="block text-sm font-semibold text-slate-700 mb-1">Batas Masa Berlaku (Opsional — Pengumuman)</label>
                    <input type="date" id="expires_at" name="expires_at" value="{{ old('expires_at', $post->expires_at?->format('Y-m-d')) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div class="md:col-span-2">
                    <label for="excerpt" class="block text-sm font-semibold text-slate-700 mb-1">Ringkasan Singkat</label>
                    <textarea id="excerpt" name="excerpt" rows="2" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('excerpt', $post->excerpt) }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label for="content" class="block text-sm font-semibold text-slate-700 mb-1">Isi Lengkap <span class="text-red-600">*</span></label>
                    <textarea id="content" name="content" rows="6" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('content', $post->content) }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label for="image" class="block text-sm font-semibold text-slate-700 mb-1">Gambar Sampul (JPG, PNG, WEBP — Maks. 2 MB)</label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs bg-slate-50">
                    @if ($post->image_path)
                        <div class="mt-2 flex items-center gap-3">
                            <img src="{{ $post->imageUrl() }}" alt="Pratinjau gambar" class="h-14 w-24 object-cover rounded border border-slate-200">
                            <span class="text-xs text-slate-500 font-mono">{{ $post->image_path }}</span>
                        </div>
                    @endif
                </div>

                <div class="md:col-span-2 flex flex-wrap gap-6 pt-2">
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->is_published)) class="rounded border-slate-300 text-[#0B2D5C]">
                        <span>Terbitkan Sekarang</span>
                    </label>
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $post->is_featured)) class="rounded border-slate-300 text-[#D97706]">
                        <span>Sorot di Beranda Utama</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                <a href="{{ route('admin.posts.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-[#0B2D5C] hover:bg-[#071E3D] text-white text-sm font-bold cursor-pointer">
                    {{ $post->exists ? 'Simpan Perubahan' : 'Simpan Konten' }}
                </button>
            </div>
        </form>
    </div>
@endsection
