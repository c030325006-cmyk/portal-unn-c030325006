@extends('layouts.admin')

@section('title', $event->exists ? 'Ubah Agenda Akademik' : 'Tambah Agenda Akademik')
@section('page_title', $event->exists ? 'Ubah Agenda Kalender Akademik' : 'Tambah Agenda Kalender Akademik')
@section('page_subtitle', 'Formulir pengelolaan jadwal akademik per semester dengan validasi rentang tanggal dan unggah poster')

@section('content')
    <div class="max-w-4xl">
        <form
            method="POST"
            action="{{ $event->exists ? route('admin.academic-events.update', $event) : route('admin.academic-events.store') }}"
            enctype="multipart/form-data"
            class="bg-white rounded-xl border border-slate-200 p-6 space-y-5 shadow-xs"
        >
            @csrf
            @if ($event->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label for="title" class="block text-sm font-semibold text-slate-700 mb-1">Judul Kegiatan Akademik <span class="text-red-600">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title', $event->title) }}" required placeholder="Contoh: Pengisian & Persetujuan KRS Semester Ganjil" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label for="academic_year" class="block text-sm font-semibold text-slate-700 mb-1">Tahun Akademik <span class="text-red-600">*</span></label>
                    <input type="text" id="academic_year" name="academic_year" value="{{ old('academic_year', $event->academic_year) }}" required placeholder="2026/2027" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label for="semester" class="block text-sm font-semibold text-slate-700 mb-1">Semester <span class="text-red-600">*</span></label>
                    <select id="semester" name="semester" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm bg-white">
                        @foreach ($semesters as $sem)
                            <option value="{{ $sem }}" @selected(old('semester', $event->semester) === $sem)>Semester {{ $sem }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="category" class="block text-sm font-semibold text-slate-700 mb-1">Kategori Kegiatan <span class="text-red-600">*</span></label>
                    <select id="category" name="category" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm bg-white">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}" @selected(old('category', $event->category) === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="slug" class="block text-sm font-semibold text-slate-700 mb-1">Slug URL (Opsional — Otomatis bila kosong)</label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug', $event->slug) }}" placeholder="dibuat-otomatis-dari-judul" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label for="start_date" class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Mulai <span class="text-red-600">*</span></label>
                    <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $event->start_date?->format('Y-m-d')) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label for="end_date" class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Selesai <span class="text-red-600">*</span></label>
                    <input type="date" id="end_date" name="end_date" value="{{ old('end_date', $event->end_date?->format('Y-m-d')) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label for="location" class="block text-sm font-semibold text-slate-700 mb-1">Lokasi Pelaksanaan</label>
                    <input type="text" id="location" name="location" value="{{ old('location', $event->location) }}" placeholder="Portal SIAKAD / Auditorium UNN" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label for="organizer" class="block text-sm font-semibold text-slate-700 mb-1">Unit Penyelenggara</label>
                    <input type="text" id="organizer" name="organizer" value="{{ old('organizer', $event->organizer) }}" placeholder="Biro Administrasi Akademik (BAAK)" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi Lengkap Kegiatan <span class="text-red-600">*</span></label>
                    <textarea id="description" name="description" rows="4" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('description', $event->description) }}</textarea>
                </div>

                <div>
                    <label for="image" class="block text-sm font-semibold text-slate-700 mb-1">Unggah Poster / Gambar (JPG, PNG, WEBP — Maks. 2 MB)</label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs bg-slate-50">
                    @if ($event->image_path)
                        <p class="text-xs text-slate-500 mt-1.5">Gambar saat ini: <span class="font-mono">{{ $event->image_path }}</span></p>
                    @endif
                </div>

                <div>
                    <label for="sort_order" class="block text-sm font-semibold text-slate-700 mb-1">Urutan Tampil</label>
                    <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $event->sort_order ?? 0) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div class="md:col-span-2 flex flex-wrap gap-6 pt-2">
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $event->is_published)) class="rounded border-slate-300 text-[#0B2D5C]">
                        <span>Publikasikan di Kalender Akademik Publik</span>
                    </label>

                    <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                        <input type="checkbox" name="is_highlight" value="1" @checked(old('is_highlight', $event->is_highlight)) class="rounded border-slate-300 text-[#D97706]">
                        <span>Tampilkan sebagai Agenda Unggulan di Beranda</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                <a href="{{ route('admin.academic-events.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-[#0B2D5C] hover:bg-[#071E3D] text-white text-sm font-bold cursor-pointer">
                    {{ $event->exists ? 'Simpan Perubahan' : 'Simpan Agenda Akademik' }}
                </button>
            </div>
        </form>
    </div>
@endsection
