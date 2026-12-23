@extends('layouts.admin')

@section('title', 'Kelola Berita & Pengumuman')
@section('page_title', 'Kelola Berita & Pengumuman (posts)')
@section('page_subtitle', 'Publikasi berita kegiatan kampus dan edaran pengumuman resmi UNN')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 p-4 mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex flex-wrap gap-1.5">
            @foreach (['' => 'Semua Konten', 'berita' => 'Berita Kampus', 'pengumuman' => 'Pengumuman Resmi'] as $val => $label)
                <a
                    href="{{ route('admin.posts.index', array_filter(['type' => $val, 'q' => $q])) }}"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition {{ $type === $val ? 'bg-[#0B2D5C] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
            <form method="GET" action="{{ route('admin.posts.index') }}" class="flex gap-2">
                @if ($type !== '')
                    <input type="hidden" name="type" value="{{ $type }}">
                @endif
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari judul berita/pengumuman..." class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs min-w-[200px]">
                <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-slate-800 text-white text-xs font-semibold cursor-pointer">Cari</button>
            </form>

            <a href="{{ route('admin.posts.create', array_filter(['type' => $type ?: 'berita'])) }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#0B2D5C] text-white text-xs font-bold hover:bg-[#071E3D]">
                + Tambah Konten
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500 font-bold">
                    <tr>
                        <th class="px-4 py-3.5">Judul</th>
                        <th class="px-4 py-3.5">Jenis</th>
                        <th class="px-4 py-3.5">Kategori</th>
                        <th class="px-4 py-3.5">Penulis</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($posts as $item)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3.5 max-w-sm">
                                <p class="font-bold text-slate-900">{{ $item->title }}</p>
                                <p class="text-xs text-slate-500 truncate">/{{ $item->slug }}</p>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $item->type === 'pengumuman' ? 'bg-amber-50 text-amber-800 ring-1 ring-amber-300' : 'bg-blue-50 text-blue-700 ring-1 ring-blue-200' }}">
                                    {{ $item->typeLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-700">{{ $item->category ?? '-' }}</td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">{{ $item->author?->name ?? '-' }}</td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $item->is_published ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $item->is_published ? 'Terbit' : 'Draf' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.posts.edit', $item) }}" class="px-2.5 py-1 rounded border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100">Ubah</a>
                                    <form method="POST" action="{{ route('admin.posts.destroy', $item) }}" onsubmit="return confirm('Hapus konten ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded border border-red-200 bg-red-50 text-xs font-semibold text-red-700 hover:bg-red-100 cursor-pointer">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">Belum ada berita atau pengumuman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($posts->hasPages())
            <div class="px-4 py-3 border-t border-slate-200 bg-slate-50">{{ $posts->links() }}</div>
        @endif
    </div>
@endsection
