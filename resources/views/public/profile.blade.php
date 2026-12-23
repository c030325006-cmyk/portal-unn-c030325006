@extends('layouts.public')

@section('title', 'Profil & Visi-Misi')

@section('content')
    <section class="bg-[#0B2D5C] text-white py-12 border-b-4 border-[#D97706]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-widest text-amber-300">Identitas Institusi</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold mt-1">Profil, Sejarah, &amp; Visi-Misi UNN</h1>
            <p class="text-sm text-blue-100 mt-2 max-w-2xl">
                Mengenal landasan filosofis, arah strategis, dan komitmen akademik Universitas Negeri Nusantara.
            </p>
        </div>
    </section>

    <section class="py-12 space-y-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <!-- Tentang Kampus -->
            @foreach ($about as $item)
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center bg-white rounded-2xl border border-slate-200 p-6 sm:p-10 shadow-2xs">
                    <div class="lg:col-span-7 space-y-4">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-[#D97706]">{{ $item->subtitle ?: 'Profil Kampus' }}</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B2D5C]">{{ $item->title }}</h2>
                        <p class="text-sm sm:text-base text-slate-700 leading-relaxed">{{ $item->content }}</p>
                    </div>
                    <div class="lg:col-span-5">
                        <img src="{{ $item->imageUrl('/images/hero-rektorat.svg') }}" alt="{{ $item->title }}" class="w-full rounded-xl border border-slate-200">
                    </div>
                </div>
            @endforeach

            <!-- Visi & Misi -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                @if ($vision)
                    <div class="lg:col-span-5 bg-[#0B2D5C] text-white rounded-2xl p-8 border-b-4 border-[#D97706]">
                        <span class="text-xs font-bold uppercase tracking-widest text-amber-300">{{ $vision->subtitle ?: 'Visi Utama' }}</span>
                        <h2 class="text-2xl font-extrabold mt-2 mb-4">{{ $vision->title }}</h2>
                        <p class="text-base text-blue-100 leading-relaxed">{{ $vision->content }}</p>
                    </div>
                @endif

                <div class="lg:col-span-7 bg-[#F8FAFC] rounded-2xl border border-slate-200 p-6 sm:p-8">
                    <h2 class="text-xl font-extrabold text-[#0B2D5C] mb-5">Misi Strategis Universitas Negeri Nusantara</h2>
                    <div class="space-y-4">
                        @foreach ($missions as $idx => $misi)
                            <div class="flex items-start gap-4 bg-white rounded-xl border border-slate-200 p-4">
                                <span class="shrink-0 w-8 h-8 rounded-lg bg-[#0B2D5C] text-amber-300 font-extrabold text-xs flex items-center justify-center">
                                    0{{ $idx + 1 }}
                                </span>
                                <div>
                                    <h3 class="text-sm font-extrabold text-slate-900">{{ $misi->title }}</h3>
                                    <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">{{ $misi->content }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Sambutan Rektor Lengkap -->
            @if ($rector)
                <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-3">
                        <img src="{{ $rector->imageUrl('/images/rektor-portrait.svg') }}" alt="{{ $rector->person_name }}" class="w-48 sm:w-56 mx-auto rounded-2xl border border-slate-200">
                    </div>
                    <div class="lg:col-span-9 space-y-3">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-[#D97706]">Pimpinan Universitas</span>
                        <h2 class="text-2xl font-extrabold text-[#0B2D5C]">{{ $rector->title }}</h2>
                        @foreach (array_filter(explode("\n", (string) $rector->content)) as $para)
                            <p class="text-sm text-slate-700 leading-relaxed">{{ $para }}</p>
                        @endforeach
                        <div class="pt-3">
                            <p class="font-extrabold text-slate-900 text-sm">{{ $rector->person_name }}</p>
                            <p class="text-xs text-slate-500">{{ $rector->person_role }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
