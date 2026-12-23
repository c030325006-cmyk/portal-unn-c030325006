@extends('layouts.public')

@section('title', $facility->name)

@section('content')
    <section class="bg-[#F8FAFC] border-b border-slate-200 py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="text-xs font-semibold text-slate-500 mb-3">
                <a href="{{ route('home') }}" class="hover:text-[#0B2D5C]">Beranda</a>
                <span class="mx-1.5">/</span>
                <a href="{{ route('facilities.index') }}" class="hover:text-[#0B2D5C]">Fasilitas Kampus</a>
                <span class="mx-1.5">/</span>
                <span class="text-slate-800">{{ $facility->name }}</span>
            </nav>

            <span class="inline-block px-3 py-1 rounded-full bg-amber-100 text-amber-900 text-xs font-bold mb-2">
                {{ $facility->category }}
            </span>
            <h1 class="text-2xl sm:text-4xl font-extrabold text-[#0B2D5C]">{{ $facility->name }}</h1>
        </div>
    </section>

    <section class="py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 space-y-6">
                <img src="{{ $facility->imageUrl('/images/facility-campus.svg') }}" alt="{{ $facility->name }}" class="w-full h-72 object-cover rounded-2xl border border-slate-200">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 space-y-3">
                    <h2 class="text-lg font-extrabold text-[#0B2D5C]">Deskripsi &amp; Layanan Fasilitas</h2>
                    <p class="text-sm sm:text-base text-slate-700 leading-relaxed">{{ $facility->description }}</p>
                </div>
            </div>

            <aside class="lg:col-span-4 space-y-5">
                <div class="bg-[#F8FAFC] rounded-2xl border border-slate-200 p-6 space-y-3 text-sm">
                    <h3 class="text-sm font-extrabold uppercase tracking-wider text-[#0B2D5C]">Spesifikasi Lokasi</h3>
                    <div>
                        <p class="text-xs text-slate-500">Lokasi Gedung</p>
                        <p class="font-bold text-slate-900">{{ $facility->location ?: 'Kampus Utama UNN' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Kapasitas Layanan</p>
                        <p class="font-bold text-slate-900">{{ $facility->capacity ?: '-' }}</p>
                    </div>
                    <a href="{{ route('facilities.index') }}" class="mt-3 block w-full text-center px-4 py-2.5 rounded-lg bg-[#0B2D5C] text-white text-xs font-bold">
                        &larr; Kembali ke Semua Fasilitas
                    </a>
                </div>
            </aside>
        </div>
    </section>
@endsection
