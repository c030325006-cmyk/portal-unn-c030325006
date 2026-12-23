@extends('layouts.public')

@section('title', 'Program Studi')

@section('content')
    <section class="bg-[#0B2D5C] text-white py-12 border-b-4 border-[#D97706]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-widest text-amber-300">Akademik &amp; Vokasi</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold mt-1">Katalog Program Studi UNN</h1>
            <p class="text-sm text-blue-100 mt-2 max-w-2xl">
                Temukan program pendidikan Diploma Terapan, Sarjana, hingga Pascasarjana terakreditasi di Universitas Negeri Nusantara.
            </p>
        </div>
    </section>

    <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('study-programs.index') }}" class="bg-[#F8FAFC] rounded-2xl border border-slate-200 p-4 mb-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
                <div class="lg:col-span-2">
                    <select name="jenjang" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm bg-white">
                        <option value="">Semua Jenjang</option>
                        @foreach ($degrees as $deg)
                            <option value="{{ $deg }}" @selected($degree === $deg)>Jenjang {{ $deg }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-4">
                    <select name="fakultas" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm bg-white">
                        <option value="">Semua Fakultas</option>
                        @foreach ($faculties as $fac)
                            <option value="{{ $fac }}" @selected($faculty === $fac)>{{ $fac }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-4">
                    <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama program studi..." class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                </div>
                <div class="lg:col-span-2 flex gap-2">
                    <button type="submit" class="flex-1 px-4 py-2.5 rounded-lg bg-[#0B2D5C] text-white text-sm font-bold cursor-pointer">Filter</button>
                    @if ($degree !== '' || $faculty !== '' || $q !== '')
                        <a href="{{ route('study-programs.index') }}" class="px-3 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-semibold text-slate-700">Reset</a>
                    @endif
                </div>
            </form>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($programs as $prodi)
                    <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <img src="{{ $prodi->imageUrl('/images/prodi-banner.svg') }}" alt="{{ $prodi->name }}" class="w-full h-40 object-cover" loading="lazy">
                            <div class="p-6">
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <span class="px-2.5 py-0.5 rounded-md bg-[#0B2D5C] text-white text-xs font-extrabold">{{ $prodi->degree_level }}</span>
                                    <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 ring-1 ring-amber-300 text-xs font-bold">Akreditasi {{ $prodi->accreditation }}</span>
                                </div>
                                <h2 class="text-lg font-extrabold text-slate-900 mb-1">
                                    <a href="{{ route('study-programs.show', $prodi->slug) }}" class="hover:text-[#1D4ED8]">{{ $prodi->name }}</a>
                                </h2>
                                <p class="text-xs font-semibold text-[#1D4ED8] mb-3">{{ $prodi->faculty }}</p>
                                <p class="text-xs sm:text-sm text-slate-600 line-clamp-3 leading-relaxed">{{ $prodi->description }}</p>
                            </div>
                        </div>
                        <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-600">Daya Tampung: <strong>{{ $prodi->quota ?? '-' }}</strong></span>
                            <a href="{{ route('study-programs.show', $prodi->slug) }}" class="font-bold text-[#0B2D5C] hover:text-[#1D4ED8]">Detail Prodi &rarr;</a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-3 bg-slate-50 rounded-2xl border border-slate-200 p-10 text-center">
                        <p class="font-bold text-slate-800">Tidak ada program studi yang sesuai filter.</p>
                    </div>
                @endforelse
            </div>

            @if ($programs->hasPages())
                <div class="mt-8">{{ $programs->links() }}</div>
            @endif
        </div>
    </section>
@endsection
