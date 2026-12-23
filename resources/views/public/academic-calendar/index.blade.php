@extends('layouts.public')

@section('title', 'Kalender Akademik & Filter Semester')

@section('content')
    <!-- Header & Breadcrumb (Sesuai Desain Revisi 1 Google Stitch) -->
    <section class="bg-[#F8FAFC] border-b border-slate-200 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="text-xs font-semibold text-slate-500 mb-3" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-[#0B2D5C]">Beranda</a>
                <span class="mx-1.5">/</span>
                <span class="text-[#D97706] font-bold">Kalender Akademik</span>
            </nav>

            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 mb-3">
                        <span>&bull;</span>
                        <span>Agenda Resmi Akademik UNN</span>
                    </span>
                    <h1 class="text-2xl sm:text-4xl font-extrabold text-[#0B2D5C] tracking-tight">
                        Kalender Akademik {{ $academicYear ?: 'Tahun Ajaran 2026/2027' }}
                    </h1>
                    <p class="text-sm text-slate-600 mt-2 max-w-3xl leading-relaxed">
                        Jadwal resmi seluruh kegiatan akademik Universitas Negeri Nusantara meliputi masa registrasi KRS, perkuliahan efektif, ujian tengah dan akhir semester, yudisium, wisuda, serta libur akademik untuk seluruh fakultas.
                    </p>
                </div>
            </div>

            <!-- 3 Kartu Ringkasan Jumlah Agenda Per Semester (Hasil Revisi 1 Stitch) -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-8">
                <a
                    href="{{ route('academic-calendar.index', array_filter(['semester' => 'Ganjil', 'tahun_akademik' => $academicYear])) }}"
                    class="rounded-xl bg-white border {{ $semester === 'Ganjil' ? 'border-[#0B2D5C] ring-2 ring-[#0B2D5C]/15' : 'border-slate-200' }} p-5 shadow-2xs hover:border-[#0B2D5C] transition"
                >
                    <p class="text-xs font-bold text-slate-500">Semester Ganjil</p>
                    <p class="text-2xl font-extrabold text-[#0B2D5C] mt-1">{{ $semesterCounts['Ganjil'] }} Agenda</p>
                    <p class="text-xs text-slate-400 mt-1">Periode Agustus &ndash; Januari</p>
                </a>

                <a
                    href="{{ route('academic-calendar.index', array_filter(['semester' => 'Genap', 'tahun_akademik' => $academicYear])) }}"
                    class="rounded-xl bg-white border {{ $semester === 'Genap' ? 'border-emerald-600 ring-2 ring-emerald-600/15' : 'border-slate-200' }} p-5 shadow-2xs hover:border-emerald-600 transition"
                >
                    <p class="text-xs font-bold text-slate-500">Semester Genap</p>
                    <p class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $semesterCounts['Genap'] }} Agenda</p>
                    <p class="text-xs text-slate-400 mt-1">Periode Februari &ndash; Juni</p>
                </a>

                <a
                    href="{{ route('academic-calendar.index', array_filter(['semester' => 'Antara', 'tahun_akademik' => $academicYear])) }}"
                    class="rounded-xl bg-white border {{ $semester === 'Antara' ? 'border-[#D97706] ring-2 ring-[#D97706]/15' : 'border-slate-200' }} p-5 shadow-2xs hover:border-[#D97706] transition"
                >
                    <p class="text-xs font-bold text-slate-500">Semester Antara</p>
                    <p class="text-2xl font-extrabold text-[#D97706] mt-1">{{ $semesterCounts['Antara'] }} Agenda</p>
                    <p class="text-xs text-slate-400 mt-1">Periode Juni &ndash; Agustus</p>
                </a>
            </div>
        </div>
    </section>

    <!-- Panel Kontrol Filter Semester & Pencarian -->
    <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs mb-8 space-y-4">
                <!-- Tab Pill Filter Semester -->
                <div class="flex flex-wrap items-center gap-2">
                    @foreach (['' => 'Semua Semester ('.$semesterCounts['Semua'].')', 'Ganjil' => 'Semester Ganjil', 'Genap' => 'Semester Genap', 'Antara' => 'Semester Antara'] as $val => $label)
                        <a
                            href="{{ route('academic-calendar.index', array_filter(['semester' => $val, 'tahun_akademik' => $academicYear, 'kategori' => $category, 'q' => $q])) }}"
                            class="px-4 py-2 rounded-lg text-xs sm:text-sm font-bold transition {{ $semester === $val ? 'bg-[#0B2D5C] text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
                        >
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <!-- Dropdown Tahun Akademik, Kategori, Pencarian & Reset Filter -->
                <form method="GET" action="{{ route('academic-calendar.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 pt-2 border-t border-slate-100">
                    @if ($semester !== '')
                        <input type="hidden" name="semester" value="{{ $semester }}">
                    @endif

                    <div class="lg:col-span-3">
                        <label for="tahun_akademik" class="block text-xs font-bold text-slate-600 mb-1">Tahun Akademik</label>
                        <select id="tahun_akademik" name="tahun_akademik" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                            <option value="">Semua Tahun Akademik</option>
                            @foreach ($availableYears as $yr)
                                <option value="{{ $yr }}" @selected($academicYear === $yr)>TA {{ $yr }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-3">
                        <label for="kategori" class="block text-xs font-bold text-slate-600 mb-1">Kategori Kegiatan</label>
                        <select id="kategori" name="kategori" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-4">
                        <label for="q" class="block text-xs font-bold text-slate-600 mb-1">Cari Agenda</label>
                        <input
                            type="text"
                            id="q"
                            name="q"
                            value="{{ $q }}"
                            placeholder="Cari nama kegiatan, lokasi, atau kategori..."
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm"
                        >
                    </div>

                    <div class="lg:col-span-2 flex items-end gap-2">
                        <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-[#1D4ED8] hover:bg-blue-800 text-white text-sm font-bold transition cursor-pointer">
                            Terapkan
                        </button>
                        @if ($semester !== '' || $academicYear !== '' || $category !== '' || $q !== '')
                            <a href="{{ route('academic-calendar.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Daftar Kartu Timeline Kronologis Agenda Akademik -->
            <div class="space-y-4">
                @forelse ($events as $item)
                    <article class="bg-white rounded-xl border border-slate-200 border-l-4 {{ $item->semester === 'Ganjil' ? 'border-l-[#0B2D5C]' : ($item->semester === 'Genap' ? 'border-l-emerald-600' : 'border-l-[#D97706]') }} p-5 sm:p-6 shadow-2xs hover:shadow-md transition">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-center">
                            <!-- Blok Tanggal -->
                            <div class="lg:col-span-3 bg-[#F8FAFC] rounded-xl border border-slate-200/80 px-4 py-3">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    TA {{ $item->academic_year }}
                                </p>
                                <p class="text-sm sm:text-base font-extrabold text-[#0B2D5C] mt-0.5">
                                    {{ $item->formattedDateRange() }}
                                </p>
                            </div>

                            <!-- Informasi Kegiatan -->
                            <div class="lg:col-span-7 space-y-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $item->semesterBadgeClass() }}">
                                        Semester {{ $item->semester }}
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                        {{ $item->category }}
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $item->statusBadgeClass() }}">
                                        {{ $item->statusLabel() }}
                                    </span>
                                    @if ($item->location)
                                        <span class="text-xs text-slate-500">&bull; {{ $item->location }}</span>
                                    @endif
                                </div>

                                <h2 class="text-lg font-extrabold text-slate-900">
                                    <a href="{{ route('academic-calendar.show', $item->slug) }}" class="hover:text-[#1D4ED8]">
                                        {{ $item->title }}
                                    </a>
                                </h2>
                                <p class="text-sm text-slate-600 leading-relaxed">
                                    {{ $item->description }}
                                </p>
                            </div>

                            <!-- Tautan Detail -->
                            <div class="lg:col-span-2 lg:text-right">
                                <a
                                    href="{{ route('academic-calendar.show', $item->slug) }}"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-slate-50 hover:bg-[#0B2D5C] text-[#0B2D5C] hover:text-white border border-slate-200 text-xs font-bold transition"
                                >
                                    <span>Detail Agenda</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="bg-slate-50 rounded-2xl border border-slate-200 p-10 text-center">
                        <p class="text-base font-bold text-slate-800">Tidak ada agenda akademik yang cocok dengan filter terpilih.</p>
                        <p class="text-sm text-slate-500 mt-1">Silakan ubah pilihan semester atau tekan tombol Reset untuk menampilkan seluruh jadwal.</p>
                        <a href="{{ route('academic-calendar.index') }}" class="mt-4 inline-block px-5 py-2.5 rounded-lg bg-[#0B2D5C] text-white text-xs font-bold">
                            Tampilkan Semua Jadwal
                        </a>
                    </div>
                @endforelse
            </div>

            @if ($events->hasPages())
                <div class="mt-8">
                    {{ $events->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
