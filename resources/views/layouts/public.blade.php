<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Portal Resmi Universitas Negeri Nusantara (UNN) — Informasi Akademik, Kalender Akademik, Program Studi, Berita, Pengumuman, dan Fasilitas Kampus.')">
    <title>@yield('title', 'Beranda') — Universitas Negeri Nusantara (UNN)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-white font-sans text-slate-900 antialiased overflow-x-hidden" x-data="{ mobileMenuOpen: false }">
    @php
        $emailContact = $globalContacts['contact-email']->content ?? 'akademik@unn.ac.id';
        $phoneContact = $globalContacts['contact-phone']->content ?? '(0511) 4780-100';
        $addressContact = $globalContacts['contact-address']->content ?? 'Jl. Lingkar Akademik Nusantara No. 1, Kampus Terpadu UNN';
    @endphp

    <!-- Topbar Kontak Institusi -->
    <div class="bg-[#071E3D] text-blue-100 text-xs border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-2">
            <div class="flex flex-wrap items-center gap-x-5 gap-y-1">
                <span>&#9993; {{ $emailContact }}</span>
                <span class="hidden sm:inline">&#9742; {{ $phoneContact }}</span>
                <span class="hidden md:inline truncate max-w-md">{{ $addressContact }}</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-1.5 text-amber-300 font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                    Terakreditasi Unggul BAN-PT
                </span>
            </div>
        </div>
    </div>

    <!-- Sticky Navbar Resmi UNN -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-18 flex items-center justify-between gap-4 py-3">
                <!-- Logo & Nama Kampus -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 min-w-0">
                    <img src="/images/logo-unn.svg" alt="Emblem Universitas Negeri Nusantara" class="w-11 h-11 rounded-xl shrink-0 shadow-xs">
                    <div class="min-w-0">
                        <span class="block text-sm sm:text-base font-extrabold text-[#0B2D5C] leading-tight truncate">
                            Universitas Negeri Nusantara
                        </span>
                        <span class="block text-[11px] font-semibold text-[#D97706] tracking-wide truncate">
                            Unggul dalam Ilmu, Luhur dalam Budi
                        </span>
                    </div>
                </a>

                <!-- Menu Desktop -->
                <nav class="hidden xl:flex items-center gap-1 text-sm font-semibold">
                    @php
                        $navItems = [
                            ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
                            ['label' => 'Profil', 'route' => 'profile', 'active' => request()->routeIs('profile')],
                            ['label' => 'Program Studi', 'route' => 'study-programs.index', 'active' => request()->routeIs('study-programs.*')],
                            ['label' => 'Kalender Akademik', 'route' => 'academic-calendar.index', 'active' => request()->routeIs('academic-calendar.*')],
                            ['label' => 'Berita', 'route' => 'news.index', 'active' => request()->routeIs('news.*')],
                            ['label' => 'Pengumuman', 'route' => 'announcements.index', 'active' => request()->routeIs('announcements.*')],
                            ['label' => 'Fasilitas', 'route' => 'facilities.index', 'active' => request()->routeIs('facilities.*')],
                        ];
                    @endphp
                    @foreach ($navItems as $nav)
                        <a
                            href="{{ route($nav['route']) }}"
                            class="px-3 py-2 rounded-lg transition {{ $nav['active'] ? 'bg-[#0B2D5C]/8 text-[#0B2D5C] font-bold ring-1 ring-[#0B2D5C]/15' : 'text-slate-700 hover:text-[#0B2D5C] hover:bg-slate-50' }}"
                        >
                            {{ $nav['label'] }}
                        </a>
                    @endforeach
                </nav>

                <!-- Tombol Portal Admin & Hamburger Mobile -->
                <div class="flex items-center gap-2.5 shrink-0">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex items-center px-4 py-2 rounded-lg bg-[#0B2D5C] hover:bg-[#071E3D] text-white text-xs font-bold shadow-xs transition">
                            Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center px-4 py-2 rounded-lg bg-[#0B2D5C] hover:bg-[#071E3D] text-white text-xs font-bold shadow-xs transition">
                            Portal Admin
                        </a>
                    @endauth

                    <button
                        type="button"
                        @click="mobileMenuOpen = !mobileMenuOpen"
                        class="xl:hidden inline-flex items-center justify-center rounded-lg border border-slate-300 p-2 text-slate-700 hover:bg-slate-100"
                        aria-label="Toggle Menu Navigasi"
                    >
                        <span x-show="!mobileMenuOpen" class="text-lg leading-none">&#9776;</span>
                        <span x-cloak x-show="mobileMenuOpen" class="text-lg leading-none">&times;</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Menu Mobile Responsif (360px) -->
        <div x-cloak x-show="mobileMenuOpen" x-transition class="xl:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-5 space-y-1.5 shadow-lg">
            @foreach ($navItems as $nav)
                <a
                    href="{{ route($nav['route']) }}"
                    class="block px-3.5 py-2.5 rounded-lg text-sm font-semibold {{ $nav['active'] ? 'bg-[#0B2D5C] text-white' : 'text-slate-700 hover:bg-slate-100' }}"
                >
                    {{ $nav['label'] }}
                </a>
            @endforeach
            <div class="pt-3 border-t border-slate-200">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="block w-full text-center px-4 py-2.5 rounded-lg bg-[#D97706] text-white text-sm font-bold">
                        Buka Dashboard Admin
                    </a>
                @else
                    <a href="{{ route('login') }}" class="block w-full text-center px-4 py-2.5 rounded-lg bg-[#0B2D5C] text-white text-sm font-bold">
                        Masuk Portal Admin
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer 4 Kolom Deep Academic Navy -->
    <footer class="bg-[#0B2D5C] text-blue-100 border-t-4 border-[#D97706] mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Kolom 1: Identitas UNN -->
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <img src="/images/logo-unn.svg" alt="Logo UNN" class="w-11 h-11 rounded-xl ring-1 ring-amber-400/50">
                        <div>
                            <p class="font-extrabold text-white text-base leading-tight">Universitas Negeri Nusantara</p>
                            <p class="text-xs text-amber-300 font-semibold">Perguruan Tinggi Negeri</p>
                        </div>
                    </div>
                    <p class="text-xs text-blue-100/85 leading-relaxed mb-4">
                        Pusat keunggulan pendidikan tinggi, riset inovatif, dan pengabdian masyarakat yang menjunjung nilai keilmuan serta karakter budaya Nusantara.
                    </p>
                    <p class="text-xs text-blue-200/80">{{ $addressContact }}</p>
                </div>

                <!-- Kolom 2: Navigasi Cepat -->
                <div>
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-amber-300 mb-4">Navigasi Portal</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('profile') }}" class="hover:text-white transition">Profil &amp; Visi-Misi</a></li>
                        <li><a href="{{ route('study-programs.index') }}" class="hover:text-white transition">Program Studi</a></li>
                        <li><a href="{{ route('academic-calendar.index') }}" class="hover:text-white transition font-semibold text-amber-200">Kalender Akademik</a></li>
                        <li><a href="{{ route('news.index') }}" class="hover:text-white transition">Berita Kampus</a></li>
                        <li><a href="{{ route('announcements.index') }}" class="hover:text-white transition">Pengumuman Resmi</a></li>
                        <li><a href="{{ route('facilities.index') }}" class="hover:text-white transition">Fasilitas Terpadu</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Sistem Informasi Kampus -->
                <div>
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-amber-300 mb-4">Sistem Informasi</h3>
                    <ul class="space-y-2.5 text-sm">
                        @forelse ($globalSystemLinks as $sys)
                            <li>
                                <a href="{{ $sys->button_url ?: '#' }}" class="hover:text-white transition block">
                                    <span class="font-semibold">{{ $sys->title }}</span>
                                    @if ($sys->subtitle)
                                        <span class="block text-[11px] text-blue-200/75">{{ $sys->subtitle }}</span>
                                    @endif
                                </a>
                            </li>
                        @empty
                            <li><a href="{{ route('academic-calendar.index') }}" class="hover:text-white">Portal SIAKAD Terpadu</a></li>
                            <li><a href="{{ route('study-programs.index') }}" class="hover:text-white">LMS E-Learning Nusantara</a></li>
                        @endforelse
                    </ul>
                </div>

                <!-- Kolom 4: Kontak & Akses Internal -->
                <div>
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-amber-300 mb-4">Layanan &amp; Kontak</h3>
                    <ul class="space-y-2.5 text-xs text-blue-100/90">
                        <li><strong>Email:</strong> {{ $emailContact }}</li>
                        <li><strong>Telepon:</strong> {{ $phoneContact }}</li>
                        <li><strong>Jam Layanan:</strong> Senin – Jumat, 08.00 – 16.00 WITA</li>
                    </ul>
                    <div class="mt-5">
                        <a href="{{ route('login') }}" class="inline-flex items-center px-3.5 py-2 rounded-lg bg-white/10 hover:bg-white/15 border border-white/15 text-xs font-bold text-white transition">
                            Login Pengelola Portal &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-blue-200/75">
                <p>&copy; {{ date('Y') }} Universitas Negeri Nusantara (UNN). Hak Cipta Dilindungi.</p>
                <p>Project 1 UAS Praktik Web &mdash; Ahmad Nabil (C030325006)</p>
            </div>
        </div>
    </footer>
</body>
</html>
