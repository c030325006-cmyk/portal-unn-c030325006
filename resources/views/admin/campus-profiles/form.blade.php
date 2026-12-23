@extends('layouts.admin')

@section('title', $profile->exists ? 'Ubah Elemen Profil' : 'Tambah Elemen Profil')
@section('page_title', $profile->exists ? 'Ubah Elemen Profil & Beranda' : 'Tambah Elemen Profil & Beranda')
@section('page_subtitle', 'Pengaturan konten dinamis Beranda, Sambutan Rektor, Visi-Misi, dan Tautan Sistem')

@section('content')
    <div class="max-w-4xl">
        <form
            method="POST"
            action="{{ $profile->exists ? route('admin.campus-profiles.update', $profile) : route('admin.campus-profiles.store') }}"
            enctype="multipart/form-data"
            class="bg-white rounded-xl border border-slate-200 p-6 space-y-5 shadow-xs"
        >
            @csrf
            @if ($profile->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="section" class="block text-sm font-semibold text-slate-700 mb-1">Seksi Halaman <span class="text-red-600">*</span></label>
                    <select id="section" name="section" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm bg-white">
                        @foreach ($sections as $key => $label)
                            <option value="{{ $key }}" @selected(old('section', $profile->section) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="key_name" class="block text-sm font-semibold text-slate-700 mb-1">Kode Kunci Unik <span class="text-red-600">*</span></label>
                    <input type="text" id="key_name" name="key_name" value="{{ old('key_name', $profile->key_name) }}" required placeholder="hero-utama-2026" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm font-mono">
                </div>

                <div class="md:col-span-2">
                    <label for="title" class="block text-sm font-semibold text-slate-700 mb-1">Judul <span class="text-red-600">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title', $profile->title) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div class="md:col-span-2">
                    <label for="subtitle" class="block text-sm font-semibold text-slate-700 mb-1">Subjudul / Ringkasan</label>
                    <input type="text" id="subtitle" name="subtitle" value="{{ old('subtitle', $profile->subtitle) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label for="person_name" class="block text-sm font-semibold text-slate-700 mb-1">Nama Pejabat (Opsional — Sambutan)</label>
                    <input type="text" id="person_name" name="person_name" value="{{ old('person_name', $profile->person_name) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label for="person_role" class="block text-sm font-semibold text-slate-700 mb-1">Jabatan Pejabat (Opsional)</label>
                    <input type="text" id="person_role" name="person_role" value="{{ old('person_role', $profile->person_role) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label for="button_text" class="block text-sm font-semibold text-slate-700 mb-1">Teks Tombol CTA</label>
                    <input type="text" id="button_text" name="button_text" value="{{ old('button_text', $profile->button_text) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label for="button_url" class="block text-sm font-semibold text-slate-700 mb-1">URL Tombol / Tautan Sistem</label>
                    <input type="text" id="button_url" name="button_url" value="{{ old('button_url', $profile->button_url) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div class="md:col-span-2">
                    <label for="content" class="block text-sm font-semibold text-slate-700 mb-1">Isi Konten</label>
                    <textarea id="content" name="content" rows="4" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('content', $profile->content) }}</textarea>
                </div>

                <div>
                    <label for="image" class="block text-sm font-semibold text-slate-700 mb-1">Gambar / Foto (Maks. 2 MB)</label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs bg-slate-50">
                </div>

                <div>
                    <label for="sort_order" class="block text-sm font-semibold text-slate-700 mb-1">Urutan Tampil</label>
                    <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $profile->sort_order ?? 0) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div class="md:col-span-2">
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $profile->is_active)) class="rounded border-slate-300 text-[#0B2D5C]">
                        <span>Aktifkan Elemen Ini</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                <a href="{{ route('admin.campus-profiles.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-[#0B2D5C] hover:bg-[#071E3D] text-white text-sm font-bold cursor-pointer">Simpan Elemen Profil</button>
            </div>
        </form>
    </div>
@endsection
