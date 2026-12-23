@extends('layouts.admin')

@section('title', $facility->exists ? 'Ubah Fasilitas' : 'Tambah Fasilitas')
@section('page_title', $facility->exists ? 'Ubah Fasilitas Kampus' : 'Tambah Fasilitas Kampus')
@section('page_subtitle', 'Formulir pengelolaan sarana dan prasarana kampus UNN')

@section('content')
    <div class="max-w-4xl">
        <form
            method="POST"
            action="{{ $facility->exists ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}"
            enctype="multipart/form-data"
            class="bg-white rounded-xl border border-slate-200 p-6 space-y-5 shadow-xs"
        >
            @csrf
            @if ($facility->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-1">Nama Fasilitas <span class="text-red-600">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $facility->name) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label for="category" class="block text-sm font-semibold text-slate-700 mb-1">Kategori <span class="text-red-600">*</span></label>
                    <input type="text" id="category" name="category" value="{{ old('category', $facility->category) }}" required placeholder="Laboratorium & Riset / Akademik" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label for="location" class="block text-sm font-semibold text-slate-700 mb-1">Lokasi Gedung</label>
                    <input type="text" id="location" name="location" value="{{ old('location', $facility->location) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label for="capacity" class="block text-sm font-semibold text-slate-700 mb-1">Kapasitas</label>
                    <input type="text" id="capacity" name="capacity" value="{{ old('capacity', $facility->capacity) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label for="sort_order" class="block text-sm font-semibold text-slate-700 mb-1">Urutan Tampil</label>
                    <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $facility->sort_order ?? 0) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi Fasilitas <span class="text-red-600">*</span></label>
                    <textarea id="description" name="description" rows="4" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('description', $facility->description) }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label for="image" class="block text-sm font-semibold text-slate-700 mb-1">Foto Fasilitas (Maks. 2 MB)</label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs bg-slate-50">
                </div>

                <div class="md:col-span-2">
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $facility->is_active)) class="rounded border-slate-300 text-[#0B2D5C]">
                        <span>Tampilkan di Halaman Fasilitas Publik</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                <a href="{{ route('admin.facilities.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-[#0B2D5C] hover:bg-[#071E3D] text-white text-sm font-bold cursor-pointer">Simpan Fasilitas</button>
            </div>
        </form>
    </div>
@endsection
