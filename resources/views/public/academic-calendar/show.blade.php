@extends('layouts.public')

@section('title', $event->title)

@section('content')
    <section class="bg-[#F8FAFC] border-b border-slate-200 py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="text-xs font-semibold text-slate-500 mb-3">
                <a href="{{ route('home') }}" class="hover:text-[#0B2D5C]">Beranda</a>
                <span class="mx-1.5">/</span>
                <a href="{{ route('academic-calendar.index', ['semester' => $event->semester]) }}" class="hover:text-[#0B2D5C]">Kalender Akademik ({{ $event->semester }})</a>
                <span class="mx-1.5">/</span>
                <span class="text-slate-800">Detail Agenda</span>
            </nav>

            <div class="flex flex-wrap items-center gap-2 mb-3">
                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $event->semesterBadgeClass() }}">
                    Semester {{ $event->semester }} &bull; TA {{ $event->academic_year }}
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-200/80 text-slate-800">
                    {{ $event->category }}
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $event->statusBadgeClass() }}">
                    {{ $event->statusLabel() }}
                </span>
            </div>

            <h1 class="text-2xl sm:text-4xl font-extrabold text-[#0B2D5C] leading-tight">
                {{ $event->title }}
            </h1>
        </div>
    </section>

    <section class="py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 space-y-6">
                @if ($event->image_path)
                    <div class="rounded-2xl overflow-hidden border border-slate-200 bg-slate-50">
                        <img src="{{ $event->imageUrl('/images/calendar-event.svg') }}" alt="{{ $event->title }}" class="w-full max-h-80 object-cover">
                    </div>
                @endif

                <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 space-y-4">
                    <h2 class="text-lg font-extrabold text-[#0B2D5C]">Uraian &amp; Ketentuan Kegiatan</h2>
                    <div class="text-sm sm:text-base text-slate-700 leading-relaxed space-y-3">
                        @foreach (array_filter(explode("\n", $event->description)) as $para)
                            <p>{{ $para }}</p>
                        @endforeach
                    </div>
                </div>
            </div>

            <aside class="lg:col-span-4 space-y-5">
                <div class="bg-[#F8FAFC] rounded-2xl border border-slate-200 p-6 space-y-4">
                    <h3 class="text-sm font-extrabold uppercase tracking-wider text-[#0B2D5C]">Informasi Jadwal</h3>
                    <dl class="space-y-3 text-sm">
                        <div>
                            <dt class="text-xs text-slate-500 font-semibold">Rentang Waktu</dt>
                            <dd class="font-bold text-slate-900">{{ $event->formattedDateRange() }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500 font-semibold">Periode Akademik</dt>
                            <dd class="font-bold text-slate-900">Semester {{ $event->semester }} ({{ $event->academic_year }})</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500 font-semibold">Lokasi</dt>
                            <dd class="font-medium text-slate-800">{{ $event->location ?: 'Kampus Terpadu UNN' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500 font-semibold">Penyelenggara</dt>
                            <dd class="font-medium text-slate-800">{{ $event->organizer ?: 'Biro Administrasi Akademik UNN' }}</dd>
                        </div>
                    </dl>
                    <a href="{{ route('academic-calendar.index', ['semester' => $event->semester]) }}" class="block w-full text-center px-4 py-2.5 rounded-lg bg-[#0B2D5C] text-white text-xs font-bold hover:bg-[#071E3D]">
                        &larr; Lihat Semua Agenda Semester {{ $event->semester }}
                    </a>
                </div>

                @if ($relatedEvents->isNotEmpty())
                    <div class="bg-white rounded-2xl border border-slate-200 p-5">
                        <h3 class="text-sm font-extrabold text-[#0B2D5C] mb-3">Agenda Lain Semester {{ $event->semester }}</h3>
                        <div class="space-y-3">
                            @foreach ($relatedEvents as $rel)
                                <a href="{{ route('academic-calendar.show', $rel->slug) }}" class="block p-3 rounded-lg bg-slate-50 hover:bg-blue-50 transition">
                                    <p class="text-xs font-bold text-[#D97706]">{{ $rel->formattedDateRange() }}</p>
                                    <p class="text-xs font-bold text-slate-900 mt-0.5">{{ $rel->title }}</p>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>
        </div>
    </section>
@endsection
