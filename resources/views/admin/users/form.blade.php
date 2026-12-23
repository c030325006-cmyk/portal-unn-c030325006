@extends('layouts.admin')

@section('title', $user->exists ? 'Ubah Pengguna' : 'Tambah Pengguna')
@section('page_title', $user->exists ? 'Ubah Pengguna Internal' : 'Tambah Pengguna Internal')
@section('page_subtitle', 'Pengaturan kredensial dan hak akses peran Administrator / Editor')

@section('content')
    <div class="max-w-2xl">
        <form
            method="POST"
            action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}"
            class="bg-white rounded-xl border border-slate-200 p-6 space-y-5 shadow-xs"
        >
            @csrf
            @if ($user->exists)
                @method('PUT')
            @endif

            <div>
                <label for="name" class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap <span class="text-red-600">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Email Institusi <span class="text-red-600">*</span></label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required placeholder="nama@unn.ac.id" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <div>
                <label for="role" class="block text-sm font-semibold text-slate-700 mb-1">Peran (Role) <span class="text-red-600">*</span></label>
                <select id="role" name="role" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm bg-white">
                    <option value="editor" @selected(old('role', $user->role) === 'editor')>Editor Konten (Kalender Akademik, Berita &amp; Pengumuman)</option>
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>Administrator (Akses Penuh Seluruh Modul &amp; Pengguna)</option>
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">
                        Kata Sandi @if (! $user->exists)<span class="text-red-600">*</span>@endif
                    </label>
                    <input type="password" id="password" name="password" {{ $user->exists ? '' : 'required' }} autocomplete="new-password" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                    @if ($user->exists)
                        <p class="text-xs text-slate-500 mt-1">Kosongkan bila tidak ingin mengganti kata sandi.</p>
                    @endif
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1">Ulangi Kata Sandi</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            </div>

            <div>
                <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active ?? true)) class="rounded border-slate-300 text-[#0B2D5C]">
                    <span>Akun Aktif (Diizinkan Masuk ke Panel Internal)</span>
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                <a href="{{ route('admin.users.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-[#0B2D5C] hover:bg-[#071E3D] text-white text-sm font-bold cursor-pointer">Simpan Pengguna</button>
            </div>
        </form>
    </div>
@endsection
