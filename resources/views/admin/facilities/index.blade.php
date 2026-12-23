@extends('layouts.admin')

@section('title', 'Kelola Fasilitas Kampus')
@section('page_title', 'Kelola Fasilitas Kampus (facilities)')
@section('page_subtitle', 'Daftar sarana penunjang pendidikan, riset, dan kemahasiswaan UNN')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 p-4 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.facilities.index') }}" class="flex gap-2">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau lokasi fasilitas..." class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs min-w-[220px]">
            <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-slate-800 text-white text-xs font-semibold cursor-pointer">Cari</button>
        </form>
        <a href="{{ route('admin.facilities.create') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#0B2D5C] text-white text-xs font-bold hover:bg-[#071E3D]">
            + Tambah Fasilitas
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500 font-bold">
                    <tr>
                        <th class="px-4 py-3.5">Nama Fasilitas</th>
                        <th class="px-4 py-3.5">Kategori</th>
                        <th class="px-4 py-3.5">Lokasi</th>
                        <th class="px-4 py-3.5">Kapasitas</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($facilities as $item)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3.5">
                                <p class="font-bold text-slate-900">{{ $item->name }}</p>
                                <p class="text-xs text-slate-500">/{{ $item->slug }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-xs font-semibold text-[#0B2D5C]">{{ $item->category }}</td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">{{ $item->location ?? '-' }}</td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">{{ $item->capacity ?? '-' }}</td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $item->is_active ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.facilities.edit', $item) }}" class="px-2.5 py-1 rounded border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100">Ubah</a>
                                    <form method="POST" action="{{ route('admin.facilities.destroy', $item) }}" onsubmit="return confirm('Hapus fasilitas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded border border-red-200 bg-red-50 text-xs font-semibold text-red-700 hover:bg-red-100 cursor-pointer">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">Belum ada data fasilitas kampus.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($facilities->hasPages())
            <div class="px-4 py-3 border-t border-slate-200 bg-slate-50">{{ $facilities->links() }}</div>
        @endif
    </div>
@endsection
