<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard Admin') — Portal Internal UNN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F8FAFC] font-sans text-slate-900" x-data="{ sidebarOpen: false }">
    <!-- Overlay Mobile Drawer -->
    <div
        x-cloak
        x-show="sidebarOpen"
        @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-slate-950/60 lg:hidden"
    ></div>

    <!-- Sidebar Kiri (Deep Academic Navy #0B2D5C + Aksen Emas #D97706 sesuai Revisi 2 Stitch) -->
    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="fixed inset-y-0 left-0 z-50 w-64 bg-[#0B2D5C] text-white flex flex-col transition-transform duration-200 ease-in-out shadow-xl"
    >
        <!-- Header Emblem UNN dengan Aksen Garis Emas #D97706 -->
        <div class="px-5 py-4 border-b-2 border-[#D97706] flex items-center justify-between bg-[#082246]">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0">
                <img src="/images/logo-unn.svg" alt="Logo UNN" class="w-10 h-10 rounded-lg shrink-0 ring-1 ring-amber-400/50">
                <div class="truncate">
                    <p class="text-sm font-extrabold tracking-tight text-white leading-tight">UNN Portal Admin</p>
                    <p class="text-[11px] text-amber-300 font-semibold truncate">Universitas Negeri Nusantara</p>
                </div>
            </a>
            <button type="button" @click="sidebarOpen = false" class="lg:hidden text-blue-200 hover:text-white p-1" aria-label="Tutup Menu">
                &times;
            </button>
        </div>

        <!-- Kartu Pengguna Login -->
        <div class="px-5 py-4 border-b border-white/10 bg-white/5">
            <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name }}</p>
            <div class="mt-1 flex items-center gap-2">
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold {{ auth()->user()->isAdmin() ? 'bg-amber-400/20 text-amber-300 ring-1 ring-amber-400/40' : 'bg-sky-400/20 text-sky-200 ring-1 ring-sky-400/40' }}">
                    {{ auth()->user()->roleLabel() }}
                </span>
            </div>
        </div>

        <!-- Menu Navigasi Berbasis Peran -->
        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5 text-sm">
            <div>
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#1D4ED8] text-white shadow-sm' : 'text-blue-100 hover:bg-white/10' }}"
                >
                    <span>Ringkasan Dashboard</span>
                </a>
            </div>

            <!-- Grup 1: Konten Akademik (Admin & Editor) -->
            <div>
                <div class="px-3 mb-2 flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-blue-200/80">Konten Akademik</span>
                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-blue-500/25 text-blue-200 font-semibold">Admin &amp; Editor</span>
                </div>
                <div class="space-y-1">
                    <a
                        href="{{ route('admin.academic-events.index') }}"
                        class="flex items-center justify-between px-3 py-2.5 rounded-lg font-semibold transition {{ request()->routeIs('admin.academic-events.*') ? 'bg-[#1D4ED8] text-white shadow-sm' : 'text-blue-100 hover:bg-white/10' }}"
                    >
                        <span>Kalender Akademik</span>
                        <span class="text-[10px] px-1.5 py-0.5 rounded bg-amber-400/20 text-amber-300 font-bold">Utama</span>
                    </a>
                    <a
                        href="{{ route('admin.posts.index') }}"
                        class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg font-semibold transition {{ request()->routeIs('admin.posts.*') ? 'bg-[#1D4ED8] text-white shadow-sm' : 'text-blue-100 hover:bg-white/10' }}"
                    >
                        <span>Berita &amp; Pengumuman</span>
                    </a>
                </div>
            </div>

            <!-- Grup 2: Administrasi Sistem (Khusus Admin) -->
            @if (auth()->user()->isAdmin())
                <div>
                    <div class="px-3 mb-2 flex items-center justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-amber-200/90">Administrasi Sistem</span>
                        <span class="text-[10px] px-1.5 py-0.5 rounded bg-amber-500/25 text-amber-300 font-semibold">Khusus Admin</span>
                    </div>
                    <div class="space-y-1">
                        <a
                            href="{{ route('admin.study-programs.index') }}"
                            class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg font-semibold transition {{ request()->routeIs('admin.study-programs.*') ? 'bg-[#1D4ED8] text-white shadow-sm' : 'text-blue-100 hover:bg-white/10' }}"
                        >
                            <span>Program Studi</span>
                        </a>
                        <a
                            href="{{ route('admin.facilities.index') }}"
                            class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg font-semibold transition {{ request()->routeIs('admin.facilities.*') ? 'bg-[#1D4ED8] text-white shadow-sm' : 'text-blue-100 hover:bg-white/10' }}"
                        >
                            <span>Fasilitas Kampus</span>
                        </a>
                        <a
                            href="{{ route('admin.campus-profiles.index') }}"
                            class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg font-semibold transition {{ request()->routeIs('admin.campus-profiles.*') ? 'bg-[#1D4ED8] text-white shadow-sm' : 'text-blue-100 hover:bg-white/10' }}"
                        >
                            <span>Profil &amp; Beranda</span>
                        </a>
                        <a
                            href="{{ route('admin.users.index') }}"
                            class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg font-semibold transition {{ request()->routeIs('admin.users.*') ? 'bg-[#1D4ED8] text-white shadow-sm' : 'text-blue-100 hover:bg-white/10' }}"
                        >
                            <span>Manajemen Pengguna</span>
                        </a>
                    </div>
                </div>
            @else
                <div class="mx-3 rounded-lg bg-white/5 border border-white/10 p-3 text-xs text-blue-200 leading-relaxed">
                    Anda masuk sebagai <strong class="text-white">Editor</strong>. Akses pengelolaan pengguna dan data master institusi dibatasi khusus Administrator.
                </div>
            @endif
        </nav>

        <!-- Footer Sidebar -->
        <div class="p-3 border-t border-white/10 space-y-2 bg-[#082246]">
            <a href="{{ route('home') }}" target="_blank" class="block w-full text-center px-3 py-2 rounded-lg bg-white/10 hover:bg-white/15 text-xs font-semibold text-blue-100 transition">
                Lihat Portal Publik &nearr;
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full px-3 py-2 rounded-lg bg-red-600/90 hover:bg-red-600 text-xs font-bold text-white transition cursor-pointer">
                    Keluar Sesi
                </button>
            </form>
        </div>
    </aside>

    <!-- Konten Utama dengan lg:pl-64 (Bebas tumpang tindih dengan sidebar) -->
    <div class="lg:pl-64 min-h-screen flex flex-col">
        <!-- Topbar Admin -->
        <header class="sticky top-0 z-30 bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button
                    type="button"
                    @click="sidebarOpen = true"
                    class="lg:hidden inline-flex items-center justify-center rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                    aria-label="Buka Navigasi"
                >
                    &#9776;
                </button>
                <div class="truncate">
                    <h1 class="text-lg sm:text-xl font-extrabold text-[#0B2D5C] truncate">@yield('page_title', 'Dashboard Pengelolaan')</h1>
                    <p class="text-xs text-slate-500 truncate">@yield('page_subtitle', 'Sistem Informasi Portal Resmi Universitas Negeri Nusantara')</p>
                </div>
            </div>

            <div class="hidden sm:flex items-center gap-2.5 shrink-0">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-[#0B2D5C] ring-1 ring-blue-200">
                    TA 2026/2027 Aktif
                </span>
            </div>
        </header>

        <!-- Isi Halaman -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            @if (session('success'))
                <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm font-medium text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    <p class="font-bold mb-1">Periksa kembali isian formulir Anda:</p>
                    <ul class="list-disc list-inside space-y-0.5 text-xs">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
