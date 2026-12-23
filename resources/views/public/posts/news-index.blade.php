@extends('layouts.public')

@section('title', 'Berita Kampus')

@section('content')
    <section class="bg-[#0B2D5C] text-white py-12 border-b-4 border-[#D97706]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-widest text-amber-300">Kabar &amp; Liputan</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold mt-1">Berita Universitas Negeri Nusantara</h1>
            <p class="text-sm text-blue-100 mt-2 max-w-2xl">
                Perkembangan terbaru seputar prestasi mahasiswa, inovasi riset dosen, kerja sama global, dan kegiatan akademik UNN.
            </p>
        </div>
    </section>

    <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('news.index') }}" class="bg-[#F8FAFC] rounded-2xl border border-slate-200 p-4 mb-8 flex flex-col sm:flex-row gap-3">
                <select name="kategori" class="rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white sm:w-56">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari judul atau topik berita..." class="flex-1 rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#0B2D5C] hover:bg-[#071E3D] text-white text-sm font-bold cursor-pointer">
                    Cari Berita
                </button>
                @if ($q !== '' || $category !== '')
                    <a href="{{ route('news.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-semibold text-slate-700 text-center">Reset</a>
                @endif
            </form>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($posts as $post)
                    <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs hover:shadow-md transition flex flex-col">
                        <img src="{{ $post->imageUrl('/images/news-riset.svg') }}" alt="{{ $post->title }}" class="w-full h-48 object-cover" loading="lazy">
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between text-xs text-slate-500 mb-2">
                                    <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-[#1D4ED8] font-bold">{{ $post->category ?: 'Kampus' }}</span>
                                    <span>{{ ($post->published_at ?? $post->created_at)->translatedFormat('d M Y') }}</span>
                                </div>
                                <h2 class="text-lg font-extrabold text-slate-900 leading-snug mb-2">
                                    <a href="{{ route('news.show', $post->slug) }}" class="hover:text-[#1D4ED8]">{{ $post->title }}</a>
                                </h2>
                                <p class="text-xs sm:text-sm text-slate-600 line-clamp-3 leading-relaxed">
                                    {{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 140) }}
                                </p>
                            </div>
                            <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                                <span class="text-slate-500">{{ $post->author?->name ?? 'Humas UNN' }}</span>
                                <a href="{{ route('news.show', $post->slug) }}" class="font-bold text-[#0B2D5C] hover:text-[#1D4ED8]">Baca &rarr;</a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-3 bg-slate-50 rounded-2xl border border-slate-200 p-10 text-center">
                        <p class="font-bold text-slate-800">Tidak ada berita yang ditemukan.</p>
                    </div>
                @endforelse
            </div>

            @if ($posts->hasPages())
                <div class="mt-8">{{ $posts->links() }}</div>
            @endif
        </div>
    </section>
@endsection
