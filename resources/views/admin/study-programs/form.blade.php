@extends('layouts.admin')

@section('title', $program->exists ? 'Ubah Program Studi' : 'Tambah Program Studi')
@section('page_title', $program->exists ? 'Ubah Program Studi' : 'Tambah Program Studi')
@section('page_subtitle', 'Formulir pengelolaan data akademik program studi UNN')

@section('content')
    <div class="max-w-4xl">
        <form
            method="POST"
            action="{{ $program->exists ? route('admin.study-programs.update', $program) : route('admin.study-programs.store') }}"
            enctype="multipart/form-data"
            class="bg-white rounded-xl border border-slate-200 p-6 space-y-5 shadow-xs"
        >
            @csrf
            @if ($program->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-1">Nama Program Studi <span class="text-red-600">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $program->name) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label for="degree_level" class="block text-sm font-semibold text-slate-700 mb-1">Jenjang <span class="text-red-600">*</span></label>
                    <select id="degree_level" name="degree_level" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm bg-white">
                        @foreach ($degrees as $deg)
                            <option value="{{ $deg }}" @selected(old('degree_level', $program->degree_level) === $deg)>{{ $deg }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="accreditation" class="block text-sm font-semibold text-slate-700 mb-1">Peringkat Akreditasi <span class="text-red-600">*</span></label>
                    <select id="accreditation" name="accreditation" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm bg-white">
                        @foreach ($accreditations as $acc)
                            <option value="{{ $acc }}" @selected(old('accreditation', $program->accreditation) === $acc)>{{ $acc }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="faculty" class="block text-sm font-semibold text-slate-700 mb-1">Fakultas / Sekolah <span class="text-red-600">*</span></label>
                    <input type="text" id="faculty" name="faculty" value="{{ old('faculty', $program->faculty) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label for="head_of_program" class="block text-sm font-semibold text-slate-700 mb-1">Ketua Program Studi</label>
                    <input type="text" id="head_of_program" name="head_of_program" value="{{ old('head_of_program', $program->head_of_program) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label for="quota" class="block text-sm font-semibold text-slate-700 mb-1">Kuota Daya Tampung</label>
                    <input type="number" id="quota" name="quota" min="1" value="{{ old('quota', $program->quota) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label for="sort_order" class="block text-sm font-semibold text-slate-700 mb-1">Urutan Tampil</label>
                    <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $program->sort_order ?? 0) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi Program Studi <span class="text-red-600">*</span></label>
                    <textarea id="description" name="description" rows="4" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('description', $program->description) }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label for="career_prospects" class="block text-sm font-semibold text-slate-700 mb-1">Prospek Karier Lulusan</label>
                    <textarea id="career_prospects" name="career_prospects" rows="2" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('career_prospects', $program->career_prospects) }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label for="image" class="block text-sm font-semibold text-slate-700 mb-1">Gambar Sampul (Maks. 2 MB)</label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs bg-slate-50">
                </div>

                <div class="md:col-span-2">
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $program->is_active)) class="rounded border-slate-300 text-[#0B2D5C]">
                        <span>Aktifkan pada Katalog Publik Program Studi</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                <a href="{{ route('admin.study-programs.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-[#0B2D5C] hover:bg-[#071E3D] text-white text-sm font-bold cursor-pointer">Simpan Program Studi</button>
            </div>
        </form>
    </div>
@endsection
