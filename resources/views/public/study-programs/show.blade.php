@extends('layouts.public')

@section('title', $program->degree_level . ' ' . $program->name)

@section('content')
    <section class="bg-[#F8FAFC] border-b border-slate-200 py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="text-xs font-semibold text-slate-500 mb-3">
                <a href="{{ route('home') }}" class="hover:text-[#0B2D5C]">Beranda</a>
                <span class="mx-1.5">/</span>
                <a href="{{ route('study-programs.index') }}" class="hover:text-[#0B2D5C]">Program Studi</a>
                <span class="mx-1.5">/</span>
                <span class="text-slate-800">{{ $program->name }}</span>
            </nav>

            <div class="flex flex-wrap items-center gap-2 mb-3">
                <span class="px-3 py-1 rounded-md bg-[#0B2D5C] text-white text-xs font-extrabold">Jenjang {{ $program->degree_level }}</span>
                <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-900 text-xs font-bold">Akreditasi {{ $program->accreditation }}</span>
                <span class="text-xs font-bold text-[#1D4ED8]">{{ $program->faculty }}</span>
            </div>

            <h1 class="text-2xl sm:text-4xl font-extrabold text-[#0B2D5C]">{{ $program->name }}</h1>
        </div>
    </section>

    <section class="py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 space-y-6">
                <img src="{{ $program->imageUrl('/images/prodi-banner.svg') }}" alt="{{ $program->name }}" class="w-full h-64 object-cover rounded-2xl border border-slate-200">

                <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 space-y-4">
                    <h2 class="text-lg font-extrabold text-[#0B2D5C]">Profil &amp; Fokus Keilmuan</h2>
                    <p class="text-sm sm:text-base text-slate-700 leading-relaxed">{{ $program->description }}</p>

                    @if ($program->career_prospects)
                        <div class="pt-4 border-t border-slate-100">
                            <h3 class="text-base font-extrabold text-[#0B2D5C] mb-2">Prospek Karier Lulusan</h3>
                            <p class="text-sm text-slate-700 leading-relaxed">{{ $program->career_prospects }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <aside class="lg:col-span-4 space-y-5">
                <div class="bg-[#F8FAFC] rounded-2xl border border-slate-200 p-6 space-y-3 text-sm">
                    <h3 class="text-sm font-extrabold uppercase tracking-wider text-[#0B2D5C]">Informasi Akademik</h3>
                    <div>
                        <p class="text-xs text-slate-500">Fakultas / Sekolah</p>
                        <p class="font-bold text-slate-900">{{ $program->faculty }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Ketua Program Studi</p>
                        <p class="font-bold text-slate-900">{{ $program->head_of_program ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Kuota Mahasiswa Baru</p>
                        <p class="font-bold text-slate-900">{{ $program->quota ? $program->quota . ' Mahasiswa / Tahun' : '-' }}</p>
                    </div>
                    <a href="{{ route('academic-calendar.index') }}" class="mt-3 block w-full text-center px-4 py-2.5 rounded-lg bg-[#0B2D5C] text-white text-xs font-bold">
                        Lihat Jadwal Kalender Akademik &rarr;
                    </a>
                </div>
            </aside>
        </div>
    </section>
@endsection
