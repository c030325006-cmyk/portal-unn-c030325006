@extends('layouts.public')

@section('title', 'Pengumuman Resmi')

@section('content')
    <section class="bg-[#0B2D5C] text-white py-12 border-b-4 border-[#D97706]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-widest text-amber-300">Edaran &amp; Informasi</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold mt-1">Pengumuman Resmi Universitas</h1>
            <p class="text-sm text-blue-100 mt-2 max-w-2xl">
                Surat edaran akademik, jadwal registrasi, informasi beasiswa, serta pengumuman resmi bagi sivitas akademika UNN.
            </p>
        </div>
    </section>

    <section class="py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('announcements.index') }}" class="bg-[#F8FAFC] rounded-2xl border border-slate-200 p-4 mb-8 flex flex-col sm:flex-row gap-3">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari pengumuman resmi..." class="flex-1 rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#0B2D5C] hover:bg-[#071E3D] text-white text-sm font-bold cursor-pointer">
                    Cari Pengumuman
                </button>
                @if ($q !== '')
                    <a href="{{ route('announcements.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-semibold text-slate-700 text-center">Reset</a>
                @endif
            </form>

            <div class="space-y-4">
                @forelse ($posts as $item)
                    <article class="bg-white rounded-xl border border-slate-200 border-l-4 border-l-[#D97706] p-6 shadow-2xs hover:shadow-md transition">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500 mb-2">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 ring-1 ring-amber-300 font-bold">{{ $item->category ?: 'Pengumuman' }}</span>
                                <span>Diterbitkan {{ ($item->published_at ?? $item->created_at)->translatedFormat('d F Y') }}</span>
                            </div>
                            @if ($item->expires_at)
                                <span class="font-semibold text-slate-500">Berlaku s/d {{ $item->expires_at->translatedFormat('d M Y') }}</span>
                            @endif
                        </div>
                        <h2 class="text-lg font-extrabold text-slate-900 mb-2">
                            <a href="{{ route('announcements.show', $item->slug) }}" class="hover:text-[#1D4ED8]">{{ $item->title }}</a>
                        </h2>
                        <p class="text-sm text-slate-600 leading-relaxed mb-3">
                            {{ $item->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($item->content), 170) }}
                        </p>
                        <a href="{{ route('announcements.show', $item->slug) }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#0B2D5C] hover:text-[#1D4ED8]">
                            <span>Baca Pengumuman Lengkap</span>
                            <span>&rarr;</span>
                        </a>
                    </article>
                @empty
                    <div class="bg-slate-50 rounded-2xl border border-slate-200 p-10 text-center">
                        <p class="font-bold text-slate-800">Belum ada pengumuman yang sesuai pencarian.</p>
                    </div>
                @endforelse
            </div>

            @if ($posts->hasPages())
                <div class="mt-8">{{ $posts->links() }}</div>
            @endif
        </div>
    </section>
@endsection
