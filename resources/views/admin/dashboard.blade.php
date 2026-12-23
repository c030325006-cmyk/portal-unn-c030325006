@extends('layouts.admin')

@section('title', 'Dashboard Pengelolaan')
@section('page_title', 'Dashboard Portal Universitas Negeri Nusantara')
@section('page_subtitle', 'Ringkasan data akademik, publikasi berita, dan status modul portal')

@section('content')
    <!-- Kartu Metrik Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Agenda Akademik</p>
                <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-amber-100 text-amber-800">Modul Khusus</span>
            </div>
            <p class="text-3xl font-extrabold text-[#0B2D5C] mt-2">{{ $metrics['events_total'] }}</p>
            <p class="text-xs text-slate-500 mt-1">
                Ganjil: <strong>{{ $metrics['events_ganjil'] }}</strong> &bull;
                Genap: <strong>{{ $metrics['events_genap'] }}</strong> &bull;
                Antara: <strong>{{ $metrics['events_antara'] }}</strong>
            </p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Berita &amp; Pengumuman Terbit</p>
            <p class="text-3xl font-extrabold text-[#1D4ED8] mt-2">{{ $metrics['news_published'] + $metrics['announcements_published'] }}</p>
            <p class="text-xs text-slate-500 mt-1">
                {{ $metrics['news_published'] }} Berita &bull; {{ $metrics['announcements_published'] }} Pengumuman
            </p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Program Studi &amp; Fasilitas</p>
            <p class="text-3xl font-extrabold text-emerald-700 mt-2">{{ $metrics['programs_active'] }}</p>
            <p class="text-xs text-slate-500 mt-1">
                Program Studi Aktif &bull; {{ $metrics['facilities_active'] }} Fasilitas Kampus
            </p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Hak Akses Aktif</p>
            @if ($user->isAdmin())
                <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $metrics['users_total'] }}</p>
                <p class="text-xs text-slate-500 mt-1">Total akun internal terdaftar</p>
            @else
                <p class="text-xl font-extrabold text-[#0B2D5C] mt-3">{{ $user->roleLabel() }}</p>
                <p class="text-xs text-slate-500 mt-1">Kelola Kalender Akademik &amp; Berita</p>
            @endif
        </div>
    </div>

    <!-- Pintasan Cepat -->
    <div class="bg-white rounded-xl border border-slate-200 p-5 mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-sm font-bold text-slate-900">Pintasan Pengelolaan Cepat</h2>
            <p class="text-xs text-slate-500">Tambahkan pembaruan jadwal akademik atau publikasikan berita terbaru kampus.</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('admin.academic-events.create') }}" class="px-4 py-2 rounded-lg bg-[#0B2D5C] text-white text-xs font-bold hover:bg-[#071E3D] transition">
                + Tambah Agenda Akademik
            </a>
            <a href="{{ route('admin.posts.create', ['type' => 'berita']) }}" class="px-4 py-2 rounded-lg bg-[#1D4ED8] text-white text-xs font-bold hover:bg-blue-800 transition">
                + Tulis Berita Baru
            </a>
            <a href="{{ route('admin.posts.create', ['type' => 'pengumuman']) }}" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 text-xs font-bold hover:bg-slate-50 transition">
                + Buat Pengumuman
            </a>
            @if ($user->isAdmin())
                <a href="{{ route('admin.users.index') }}" class="px-4 py-2 rounded-lg bg-amber-50 text-amber-900 ring-1 ring-amber-300 text-xs font-bold hover:bg-amber-100 transition">
                    Kelola Pengguna
                </a>
            @endif
        </div>
    </div>

    <!-- Dua Tabel Ringkas: Agenda Kalender Akademik & Publikasi Terbaru -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="font-bold text-sm text-[#0B2D5C]">Jadwal Kalender Akademik</h3>
                <a href="{{ route('admin.academic-events.index') }}" class="text-xs font-semibold text-[#1D4ED8] hover:underline">Kelola Semua &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($upcomingEvents as $ev)
                    <div class="px-5 py-3.5 flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-900 truncate">{{ $ev->title }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $ev->formattedDateRange() }} &bull; TA {{ $ev->academic_year }}</p>
                        </div>
                        <span class="shrink-0 px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $ev->semesterBadgeClass() }}">
                            {{ $ev->semester }}
                        </span>
                    </div>
                @empty
                    <p class="p-5 text-sm text-slate-500">Belum ada agenda akademik.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="font-bold text-sm text-[#0B2D5C]">Berita &amp; Pengumuman Terbaru</h3>
                <a href="{{ route('admin.posts.index') }}" class="text-xs font-semibold text-[#1D4ED8] hover:underline">Kelola Semua &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($recentPosts as $post)
                    <div class="px-5 py-3.5 flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-900 truncate">{{ $post->title }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">
                                {{ $post->typeLabel() }} &bull; {{ $post->author?->name ?? 'Sistem' }}
                            </p>
                        </div>
                        <span class="shrink-0 px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $post->is_published ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-slate-100 text-slate-600' }}">
                            {{ $post->is_published ? 'Terbit' : 'Draf' }}
                        </span>
                    </div>
                @empty
                    <p class="p-5 text-sm text-slate-500">Belum ada konten publikasi.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
