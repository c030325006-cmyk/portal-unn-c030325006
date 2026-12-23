@extends('layouts.public')

@section('title', 'Beranda Resmi')

@section('content')
    <!-- 1. Hero Banner Slider Interaktif -->
    <section
        class="relative bg-[#0B2D5C] text-white overflow-hidden"
        x-data="{ activeSlide: 0, totalSlides: {{ max($heroes->count(), 1) }} }"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20">
            @forelse ($heroes as $idx => $hero)
                <div x-show="activeSlide === {{ $idx }}" x-transition.opacity class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                    <div class="lg:col-span-7 space-y-5">
                        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold bg-[#D97706] text-white shadow-xs">
                            <span>&bull;</span>
                            <span>{{ $hero->content ?: 'Tahun Akademik 2026/2027' }}</span>
                        </span>
                        <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                            {{ $hero->title }}
                        </h1>
                        @if ($hero->subtitle)
                            <p class="text-sm sm:text-base text-blue-100/90 leading-relaxed max-w-2xl">
                                {{ $hero->subtitle }}
                            </p>
                        @endif
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-2">
                            <a href="{{ $hero->button_url ?: route('study-programs.index') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-lg bg-[#D97706] hover:bg-amber-600 text-white text-sm font-bold shadow-sm transition">
                                {{ $hero->button_text ?: 'Jelajahi Program Studi' }} &rarr;
                            </a>
                            <a href="{{ route('academic-calendar.index') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-lg bg-white/10 hover:bg-white/15 border border-white/25 text-white text-sm font-bold transition">
                                Lihat Kalender Akademik
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-5">
                        <div class="rounded-2xl overflow-hidden border-2 border-white/15 shadow-2xl bg-[#082246]">
                            <img
                                src="{{ $hero->imageUrl('/images/hero-rektorat.svg') }}"
                                alt="{{ $hero->title }}"
                                class="w-full h-56 sm:h-72 object-cover"
                            >
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-8">
                    <h1 class="text-3xl sm:text-5xl font-extrabold">Universitas Negeri Nusantara</h1>
                    <p class="mt-3 text-blue-100">Membangun Generasi Unggul, Riset Inovatif, dan Berdaya Saing Global.</p>
                </div>
            @endforelse

            @if ($heroes->count() > 1)
                <div class="mt-8 flex items-center gap-2">
                    @foreach ($heroes as $idx => $hero)
                        <button
                            type="button"
                            @click="activeSlide = {{ $idx }}"
                            :class="activeSlide === {{ $idx }} ? 'w-8 bg-[#F59E0B]' : 'w-2.5 bg-white/35 hover:bg-white/60'"
                            class="h-2.5 rounded-full transition-all cursor-pointer"
                            aria-label="Slide {{ $idx + 1 }}"
                        ></button>
                    @endforeach
                </div>
            @endif

            <!-- 4 Statistik Utama Kampus -->
            <div class="mt-10 pt-8 border-t border-white/15 grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="rounded-xl bg-white/8 border border-white/10 p-4">
                    <p class="text-2xl sm:text-3xl font-extrabold text-white">{{ $stats['students'] }}</p>
                    <p class="text-xs text-blue-200 mt-0.5">Mahasiswa Aktif</p>
                </div>
                <div class="rounded-xl bg-white/8 border border-white/10 p-4">
                    <p class="text-2xl sm:text-3xl font-extrabold text-amber-300">{{ $stats['programs'] }}</p>
                    <p class="text-xs text-blue-200 mt-0.5">Program Studi Unggulan</p>
                </div>
                <div class="rounded-xl bg-white/8 border border-white/10 p-4">
                    <p class="text-2xl sm:text-3xl font-extrabold text-white">{{ $stats['events'] }}</p>
                    <p class="text-xs text-blue-200 mt-0.5">Agenda Kalender Akademik</p>
                </div>
                <div class="rounded-xl bg-white/8 border border-white/10 p-4">
                    <p class="text-2xl sm:text-3xl font-extrabold text-amber-300">Unggul</p>
                    <p class="text-xs text-blue-200 mt-0.5">Akreditasi Institusi BAN-PT</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Sambutan Rektor -->
    @if ($rector)
        <section class="py-14 sm:py-18 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center bg-[#F8FAFC] rounded-2xl border border-slate-200 p-6 sm:p-10">
                    <div class="lg:col-span-4">
                        <img
                            src="{{ $rector->imageUrl('/images/rektor-portrait.svg') }}"
                            alt="{{ $rector->person_name ?: 'Rektor Universitas Negeri Nusantara' }}"
                            class="w-full max-w-xs mx-auto rounded-2xl shadow-md border border-slate-200 object-cover"
                            loading="lazy"
                        >
                    </div>
                    <div class="lg:col-span-8 space-y-4">
                        <span class="inline-block text-xs font-extrabold uppercase tracking-widest text-[#D97706]">
                            {{ $rector->subtitle ?: 'Sambutan Rektor' }}
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B2D5C] leading-snug">
                            {{ $rector->title }}
                        </h2>
                        <div class="text-sm sm:text-base text-slate-600 leading-relaxed space-y-3">
                            @foreach (array_filter(explode("\n", (string) $rector->content)) as $para)
                                <p>{{ $para }}</p>
                            @endforeach
                        </div>
                        <div class="pt-3 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-t border-slate-200">
                            <div>
                                <p class="font-extrabold text-slate-900 text-sm">{{ $rector->person_name }}</p>
                                <p class="text-xs text-slate-500 font-medium">{{ $rector->person_role }}</p>
                            </div>
                            <a href="{{ route('profile') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-[#1D4ED8] hover:text-[#0B2D5C]">
                                <span>Baca Profil &amp; Visi-Misi</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- 3. Seksi Unggulan: Kalender Akademik dengan Filter Semester (Modul Khusus Project 1) -->
    <section class="py-14 sm:py-18 bg-[#F8FAFC] border-y border-slate-200" x-data="{ selectedSem: 'Semua' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-8">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 mb-2">
                        Agenda Resmi Akademik TA 2026/2027
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B2D5C]">Kalender Akademik Universitas</h2>
                    <p class="text-sm text-slate-600 mt-1">
                        Filter jadwal registrasi KRS, perkuliahan, ujian, hingga wisuda berdasarkan periode semester.
                    </p>
                </div>

                <!-- Tab Filter Semester Cepat (Alpine.js) -->
                <div class="flex flex-wrap gap-1.5 bg-white p-1.5 rounded-xl border border-slate-200 shadow-2xs">
                    @foreach (['Semua' => 'Semua Semester', 'Ganjil' => 'Semester Ganjil', 'Genap' => 'Semester Genap', 'Antara' => 'Semester Antara'] as $key => $label)
                        <button
                            type="button"
                            @click="selectedSem = '{{ $key }}'"
                            :class="selectedSem === '{{ $key }}' ? 'bg-[#0B2D5C] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100'"
                            class="px-3.5 py-2 rounded-lg text-xs font-bold transition cursor-pointer"
                        >
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @forelse ($academicEvents as $event)
                    <article
                        x-show="selectedSem === 'Semua' || selectedSem === '{{ $event->semester }}'"
                        x-transition.opacity
                        class="bg-white rounded-xl border border-slate-200 p-5 shadow-2xs hover:shadow-md hover:border-[#1D4ED8]/40 transition flex flex-col justify-between"
                    >
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $event->semesterBadgeClass() }}">
                                    Semester {{ $event->semester }}
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $event->statusBadgeClass() }}">
                                    {{ $event->statusLabel() }}
                                </span>
                            </div>

                            <p class="text-xs font-bold text-[#D97706] mb-1">
                                {{ $event->formattedDateRange() }}
                            </p>
                            <h3 class="text-base font-extrabold text-slate-900 leading-snug mb-2">
                                <a href="{{ route('academic-calendar.show', $event->slug) }}" class="hover:text-[#1D4ED8]">
                                    {{ $event->title }}
                                </a>
                            </h3>
                            <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                                {{ $event->description }}
                            </p>
                        </div>

                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="font-semibold text-slate-500">{{ $event->category }}</span>
                            <a href="{{ route('academic-calendar.show', $event->slug) }}" class="font-bold text-[#1D4ED8] hover:text-[#0B2D5C]">
                                Detail &rarr;
                            </a>
                        </div>
                    </article>
                @empty
                    <p class="text-sm text-slate-500 col-span-3">Belum ada agenda akademik yang dipublikasikan.</p>
                @endforelse
            </div>

            <div class="mt-8 text-center">
                <a href="{{ route('academic-calendar.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-[#0B2D5C] hover:bg-[#071E3D] text-white text-sm font-bold shadow-xs transition">
                    <span>Buka Halaman Kalender Akademik &amp; Filter Semester Lengkap</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>
    </section>

    <!-- 4. Ringkasan Visi-Misi & Program Studi Unggulan -->
    <section class="py-14 sm:py-18 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($vision || $missions->isNotEmpty())
                <div class="mb-14 grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <div class="lg:col-span-5 rounded-2xl bg-[#0B2D5C] text-white p-7 flex flex-col justify-between border-b-4 border-[#D97706]">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-widest text-amber-300">Visi Institusi</span>
                            <h2 class="text-xl sm:text-2xl font-extrabold mt-2 mb-3">{{ $vision?->title ?? 'Visi Universitas Negeri Nusantara' }}</h2>
                            <p class="text-sm text-blue-100 leading-relaxed">
                                {{ $vision?->content }}
                            </p>
                        </div>
                        <a href="{{ route('profile') }}" class="mt-6 inline-flex items-center text-xs font-bold text-amber-300 hover:text-amber-200">
                            Pelajari Sejarah &amp; Tujuan Strategis UNN &rarr;
                        </a>
                    </div>

                    <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach ($missions->take(4) as $idx => $misi)
                            <div class="rounded-xl bg-[#F8FAFC] border border-slate-200 p-5">
                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-[#0B2D5C] text-amber-300 text-xs font-extrabold mb-3">
                                    0{{ $idx + 1 }}
                                </span>
                                <h3 class="text-sm font-extrabold text-slate-900 mb-1.5">{{ $misi->title }}</h3>
                                <p class="text-xs text-slate-600 leading-relaxed">{{ $misi->content }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Program Studi Unggulan -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-wider text-[#D97706]">Pendidikan Akademik &amp; Vokasi</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B2D5C] mt-1">Program Studi Terakreditasi</h2>
                </div>
                <a href="{{ route('study-programs.index') }}" class="text-sm font-bold text-[#1D4ED8] hover:text-[#0B2D5C]">
                    Lihat Seluruh Program Studi &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($studyPrograms as $prodi)
                    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-2xs hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="px-2.5 py-0.5 rounded-md bg-[#0B2D5C] text-white text-xs font-extrabold">
                                    {{ $prodi->degree_level }}
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 ring-1 ring-amber-300 text-xs font-bold">
                                    Akreditasi {{ $prodi->accreditation }}
                                </span>
                            </div>
                            <h3 class="text-lg font-extrabold text-slate-900 mb-1">
                                <a href="{{ route('study-programs.show', $prodi->slug) }}" class="hover:text-[#1D4ED8]">
                                    {{ $prodi->name }}
                                </a>
                            </h3>
                            <p class="text-xs font-semibold text-[#1D4ED8] mb-3">{{ $prodi->faculty }}</p>
                            <p class="text-xs text-slate-600 leading-relaxed line-clamp-3">{{ $prodi->description }}</p>
                        </div>
                        <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-500">Kuota: <strong>{{ $prodi->quota ?? '-' }}</strong></span>
                            <a href="{{ route('study-programs.show', $prodi->slug) }}" class="font-bold text-[#0B2D5C] hover:text-[#1D4ED8]">
                                Profil Prodi &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 5. Dua Kolom: Berita Kampus Terbaru & Pengumuman Resmi -->
    <section class="py-14 sm:py-18 bg-[#F8FAFC] border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                <!-- Kolom Kiri (7 col): Berita Terbaru -->
                <div class="lg:col-span-7">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <span class="text-xs font-extrabold uppercase tracking-wider text-[#1D4ED8]">Kabar Kampus</span>
                            <h2 class="text-2xl font-extrabold text-[#0B2D5C]">Berita Terbaru</h2>
                        </div>
                        <a href="{{ route('news.index') }}" class="text-xs sm:text-sm font-bold text-[#1D4ED8] hover:underline">
                            Semua Berita &rarr;
                        </a>
                    </div>

                    <div class="space-y-4">
                        @forelse ($latestNews as $news)
                            <article class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-2xs hover:shadow-md transition flex flex-col sm:flex-row">
                                <img
                                    src="{{ $news->imageUrl('/images/news-riset.svg') }}"
                                    alt="{{ $news->title }}"
                                    class="w-full sm:w-48 h-44 sm:h-auto object-cover shrink-0"
                                    loading="lazy"
                                >
                                <div class="p-5 flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center gap-2 text-xs text-slate-500 mb-1.5">
                                            <span class="font-bold text-[#1D4ED8]">{{ $news->category ?: 'Kampus' }}</span>
                                            <span>&bull;</span>
                                            <span>{{ ($news->published_at ?? $news->created_at)->translatedFormat('d M Y') }}</span>
                                        </div>
                                        <h3 class="text-base font-extrabold text-slate-900 leading-snug mb-2">
                                            <a href="{{ route('news.show', $news->slug) }}" class="hover:text-[#1D4ED8]">
                                                {{ $news->title }}
                                            </a>
                                        </h3>
                                        <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                                            {{ $news->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($news->content), 130) }}
                                        </p>
                                    </div>
                                    <a href="{{ route('news.show', $news->slug) }}" class="mt-3 inline-block text-xs font-bold text-[#0B2D5C] hover:text-[#1D4ED8]">
                                        Baca Selengkapnya &rarr;
                                    </a>
                                </div>
                            </article>
                        @empty
                            <p class="text-sm text-slate-500">Belum ada berita terbaru.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Kolom Kanan (5 col): Pengumuman Resmi -->
                <div class="lg:col-span-5">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <span class="text-xs font-extrabold uppercase tracking-wider text-[#D97706]">Edaran Akademik</span>
                            <h2 class="text-2xl font-extrabold text-[#0B2D5C]">Pengumuman Resmi</h2>
                        </div>
                        <a href="{{ route('announcements.index') }}" class="text-xs sm:text-sm font-bold text-[#1D4ED8] hover:underline">
                            Semua &rarr;
                        </a>
                    </div>

                    <div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100 shadow-2xs">
                        @forelse ($announcements as $ann)
                            <div class="p-5 hover:bg-slate-50/80 transition border-l-4 border-l-[#D97706]">
                                <div class="flex items-center justify-between gap-2 text-xs text-slate-500 mb-1">
                                    <span class="font-bold text-amber-800">{{ $ann->category ?: 'Pengumuman' }}</span>
                                    <span>{{ ($ann->published_at ?? $ann->created_at)->translatedFormat('d M Y') }}</span>
                                </div>
                                <h3 class="text-sm font-extrabold text-slate-900 leading-snug mb-1.5">
                                    <a href="{{ route('announcements.show', $ann->slug) }}" class="hover:text-[#1D4ED8]">
                                        {{ $ann->title }}
                                    </a>
                                </h3>
                                <p class="text-xs text-slate-600 line-clamp-2">{{ $ann->excerpt }}</p>
                            </div>
                        @empty
                            <p class="p-5 text-sm text-slate-500">Belum ada pengumuman aktif.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Galeri Fasilitas Kampus -->
    <section class="py-14 sm:py-18 bg-white border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-wider text-[#1D4ED8]">Infrastruktur Kampus</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B2D5C] mt-1">Fasilitas Pendukung Akademik</h2>
                </div>
                <a href="{{ route('facilities.index') }}" class="text-sm font-bold text-[#1D4ED8] hover:text-[#0B2D5C]">
                    Jelajahi Semua Fasilitas &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($facilities as $fac)
                    <a href="{{ route('facilities.show', $fac->slug) }}" class="group rounded-xl border border-slate-200 overflow-hidden bg-white shadow-2xs hover:shadow-md transition flex flex-col">
                        <img
                            src="{{ $fac->imageUrl('/images/facility-campus.svg') }}"
                            alt="{{ $fac->name }}"
                            class="w-full h-40 object-cover group-hover:scale-102 transition"
                            loading="lazy"
                        >
                        <div class="p-4 flex-1 flex flex-col justify-between">
                            <div>
                                <span class="text-[11px] font-bold text-[#D97706]">{{ $fac->category }}</span>
                                <h3 class="text-sm font-extrabold text-slate-900 mt-0.5 group-hover:text-[#1D4ED8]">{{ $fac->name }}</h3>
                            </div>
                            <p class="text-xs text-slate-500 mt-2 truncate">{{ $fac->location }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
