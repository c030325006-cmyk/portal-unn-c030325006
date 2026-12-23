@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Pengguna & Hak Akses (users)')
@section('page_subtitle', 'Modul Khusus Administrator — Pengelolaan akun Admin dan Editor (Editor ditolak 403)')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 p-4 mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex flex-wrap gap-1.5">
            @foreach (['' => 'Semua Peran', 'admin' => 'Administrator', 'editor' => 'Editor Konten'] as $val => $label)
                <a
                    href="{{ route('admin.users.index', array_filter(['role' => $val, 'q' => $q])) }}"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition {{ $role === $val ? 'bg-[#0B2D5C] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex gap-2">
                @if ($role !== '')
                    <input type="hidden" name="role" value="{{ $role }}">
                @endif
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau email..." class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs min-w-[200px]">
                <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-slate-800 text-white text-xs font-semibold cursor-pointer">Cari</button>
            </form>

            <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#0B2D5C] text-white text-xs font-bold hover:bg-[#071E3D]">
                + Tambah Pengguna
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500 font-bold">
                    <tr>
                        <th class="px-4 py-3.5">Nama Pengguna</th>
                        <th class="px-4 py-3.5">Email Institusi</th>
                        <th class="px-4 py-3.5">Role / Peran</th>
                        <th class="px-4 py-3.5">Status Akun</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $u)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3.5 font-bold text-slate-900">
                                {{ $u->name }}
                                @if ($u->is(auth()->user()))
                                    <span class="ml-1.5 text-[10px] px-1.5 py-0.5 rounded bg-blue-100 text-blue-800 font-bold">Anda</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-700 font-mono">{{ $u->email }}</td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $u->isAdmin() ? 'bg-amber-50 text-amber-800 ring-1 ring-amber-300' : 'bg-blue-50 text-blue-700 ring-1 ring-blue-200' }}">
                                    {{ $u->roleLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $u->is_active ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-red-50 text-red-700' }}">
                                    {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.users.edit', $u) }}" class="px-2.5 py-1 rounded border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100">Ubah</a>
                                    @if (! $u->is(auth()->user()))
                                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded border border-red-200 bg-red-50 text-xs font-semibold text-red-700 hover:bg-red-100 cursor-pointer">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">Belum ada pengguna terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="px-4 py-3 border-t border-slate-200 bg-slate-50">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
