@extends('layouts.public')

@section('title', $post->title)

@section('content')
    <section class="bg-[#F8FAFC] border-b border-slate-200 py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="text-xs font-semibold text-slate-500 mb-3">
                <a href="{{ route('home') }}" class="hover:text-[#0B2D5C]">Beranda</a>
                <span class="mx-1.5">/</span>
                <a href="{{ $backRoute }}" class="hover:text-[#0B2D5C]">{{ $backLabel }}</a>
                <span class="mx-1.5">/</span>
                <span class="text-slate-800">Detail</span>
            </nav>

            <div class="flex flex-wrap items-center gap-2 mb-3 text-xs">
                <span class="px-3 py-1 rounded-full font-bold {{ $post->type === 'pengumuman' ? 'bg-amber-100 text-amber-900' : 'bg-blue-100 text-[#0B2D5C]' }}">
                    {{ $post->category ?: $post->typeLabel() }}
                </span>
                <span class="text-slate-500">{{ ($post->published_at ?? $post->created_at)->translatedFormat('d F Y') }}</span>
                <span class="text-slate-400">&bull;</span>
                <span class="text-slate-600 font-medium">{{ $post->author?->name ?? 'Humas UNN' }}</span>
            </div>

            <h1 class="text-2xl sm:text-4xl font-extrabold text-[#0B2D5C] leading-tight">
                {{ $post->title }}
            </h1>
        </div>
    </section>

    <section class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            @if ($post->image_path)
                <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-xs bg-slate-50">
                    <img src="{{ $post->imageUrl('/images/news-riset.svg') }}" alt="{{ $post->title }}" class="w-full max-h-96 object-cover">
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-10 space-y-4 text-slate-700 leading-relaxed text-sm sm:text-base">
                @if ($post->excerpt)
                    <p class="font-semibold text-slate-900 border-l-4 border-[#D97706] pl-4 py-1 bg-amber-50/50 rounded-r-lg">
                        {{ $post->excerpt }}
                    </p>
                @endif

                @foreach (array_filter(explode("\n", $post->content)) as $para)
                    <p>{{ $para }}</p>
                @endforeach
            </div>

            @if ($relatedPosts->isNotEmpty())
                <div class="pt-6 border-t border-slate-200">
                    <h2 class="text-lg font-extrabold text-[#0B2D5C] mb-4">{{ $backLabel }} Lainnya</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach ($relatedPosts as $rel)
                            <a
                                href="{{ $rel->type === 'pengumuman' ? route('announcements.show', $rel->slug) : route('news.show', $rel->slug) }}"
                                class="block rounded-xl border border-slate-200 p-4 bg-white hover:border-[#1D4ED8] transition"
                            >
                                <p class="text-xs text-slate-500 mb-1">{{ ($rel->published_at ?? $rel->created_at)->translatedFormat('d M Y') }}</p>
                                <p class="text-sm font-bold text-slate-900 line-clamp-2">{{ $rel->title }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
