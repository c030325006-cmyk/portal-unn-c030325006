@extends('layouts.public')

@section('title', 'Fasilitas Kampus')

@section('content')
    <section class="bg-[#0B2D5C] text-white py-12 border-b-4 border-[#D97706]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-widest text-amber-300">Sarana &amp; Prasarana</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold mt-1">Fasilitas Universitas Negeri Nusantara</h1>
            <p class="text-sm text-blue-100 mt-2 max-w-2xl">
                Ekosistem sarana belajar, laboratorium riset terpadu, perpustakaan digital, auditorium, dan fasilitas kemahasiswaan modern.
            </p>
        </div>
    </section>

    <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('facilities.index') }}" class="bg-[#F8FAFC] rounded-2xl border border-slate-200 p-4 mb-8 flex flex-col sm:flex-row gap-3">
                <select name="kategori" class="rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white sm:w-60">
                    <option value="">Semua Kategori Fasilitas</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau gedung fasilitas..." class="flex-1 rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#0B2D5C] text-white text-sm font-bold cursor-pointer">Cari</button>
                @if ($category !== '' || $q !== '')
                    <a href="{{ route('facilities.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-semibold text-slate-700 text-center">Reset</a>
                @endif
            </form>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($facilities as $fac)
                    <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <img src="{{ $fac->imageUrl('/images/facility-campus.svg') }}" alt="{{ $fac->name }}" class="w-full h-48 object-cover" loading="lazy">
                            <div class="p-6">
                                <span class="text-xs font-bold text-[#D97706]">{{ $fac->category }}</span>
                                <h2 class="text-lg font-extrabold text-slate-900 mt-1 mb-2">
                                    <a href="{{ route('facilities.show', $fac->slug) }}" class="hover:text-[#1D4ED8]">{{ $fac->name }}</a>
                                </h2>
                                <p class="text-xs sm:text-sm text-slate-600 line-clamp-3 leading-relaxed">{{ $fac->description }}</p>
                            </div>
                        </div>
                        <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-500 truncate max-w-[180px]">{{ $fac->location ?: 'Kampus Utama' }}</span>
                            <a href="{{ route('facilities.show', $fac->slug) }}" class="font-bold text-[#0B2D5C] hover:text-[#1D4ED8]">Detail &rarr;</a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-3 bg-slate-50 rounded-2xl border border-slate-200 p-10 text-center">
                        <p class="font-bold text-slate-800">Tidak ada fasilitas yang sesuai filter.</p>
                    </div>
                @endforelse
            </div>

            @if ($facilities->hasPages())
                <div class="mt-8">{{ $facilities->links() }}</div>
            @endif
        </div>
    </section>
@endsection
