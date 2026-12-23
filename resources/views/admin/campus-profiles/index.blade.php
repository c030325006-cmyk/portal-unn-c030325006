@extends('layouts.admin')

@section('title', 'Profil & Beranda Kampus')
@section('page_title', 'Kelola Profil & Beranda (campus_profiles)')
@section('page_subtitle', 'Hero slider, sambutan Rektor, visi-misi, kontak resmi, dan tautan sistem informasi')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 p-4 mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex flex-wrap gap-1.5">
            <a href="{{ route('admin.campus-profiles.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-bold {{ $section === '' ? 'bg-[#0B2D5C] text-white' : 'bg-slate-100 text-slate-700' }}">Semua</a>
            @foreach ($sections as $key => $label)
                <a href="{{ route('admin.campus-profiles.index', ['section' => $key]) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold {{ $section === $key ? 'bg-[#0B2D5C] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">{{ $label }}</a>
            @endforeach
        </div>
        <a href="{{ route('admin.campus-profiles.create') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#0B2D5C] text-white text-xs font-bold hover:bg-[#071E3D] shrink-0">
            + Tambah Elemen Profil
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500 font-bold">
                    <tr>
                        <th class="px-4 py-3.5">Seksi</th>
                        <th class="px-4 py-3.5">Judul</th>
                        <th class="px-4 py-3.5">Kode Kunci</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($profiles as $item)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-[#0B2D5C] ring-1 ring-blue-200">{{ $item->sectionLabel() }}</span>
                            </td>
                            <td class="px-4 py-3.5 font-bold text-slate-900">{{ $item->title }}</td>
                            <td class="px-4 py-3.5 text-xs font-mono text-slate-500">{{ $item->key_name }}</td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $item->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.campus-profiles.edit', $item) }}" class="px-2.5 py-1 rounded border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100">Ubah</a>
                                    <form method="POST" action="{{ route('admin.campus-profiles.destroy', $item) }}" onsubmit="return confirm('Hapus elemen profil ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded border border-red-200 bg-red-50 text-xs font-semibold text-red-700 cursor-pointer">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">Belum ada data profil.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($profiles->hasPages())
            <div class="px-4 py-3 border-t border-slate-200 bg-slate-50">{{ $profiles->links() }}</div>
        @endif
    </div>
@endsection
