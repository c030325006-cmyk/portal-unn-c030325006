<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Portal Admin — Universitas Negeri Nusantara</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900">
    <div class="min-h-screen grid lg:grid-cols-2">
        <!-- Panel Kiri: Identitas Institusi & Informasi RBAC -->
        <div class="hidden lg:flex flex-col justify-between bg-[#0B2D5C] text-white p-12 relative overflow-hidden">
            <div class="absolute -right-24 -top-24 w-80 h-80 rounded-full bg-blue-600/20 blur-2xl"></div>
            <div class="absolute -left-20 -bottom-20 w-72 h-72 rounded-full bg-amber-500/15 blur-2xl"></div>

            <div class="relative z-10 flex items-center gap-3.5 pb-6 border-b border-white/15">
                <img src="/images/logo-unn.svg" alt="Emblem UNN" class="w-12 h-12 rounded-xl ring-2 ring-[#D97706]">
                <div>
                    <p class="text-xs uppercase tracking-widest text-amber-300 font-bold">Portal Internal Resmi</p>
                    <p class="text-lg font-extrabold tracking-tight">Universitas Negeri Nusantara</p>
                </div>
            </div>

            <div class="relative z-10 my-auto py-8">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-white/10 text-amber-300 ring-1 ring-amber-400/30 mb-4">
                    Sistem Terpadu UNN
                </span>
                <h1 class="text-3xl xl:text-4xl font-extrabold leading-tight mb-4">
                    Sistem Pengelolaan Portal &amp; Kalender Akademik
                </h1>
                <p class="text-blue-100/90 text-sm leading-relaxed mb-8 max-w-xl">
                    Panel kendali terotorisasi untuk mengelola publikasi informasi institusi, agenda Kalender Akademik lintas semester, berita kampus, program studi, serta konfigurasi layanan digital Universitas Negeri Nusantara.
                </p>

                <div class="grid grid-cols-2 gap-4">
                    <div class="rounded-xl bg-white/10 border border-white/15 p-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-amber-300 mb-1">Role: Administrator</p>
                        <p class="text-xs text-blue-100 leading-relaxed">
                            Akses penuh seluruh modul konten, Kalender Akademik, Program Studi, Fasilitas, Profil, dan Manajemen Pengguna.
                        </p>
                    </div>
                    <div class="rounded-xl bg-white/10 border border-white/15 p-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-sky-300 mb-1">Role: Editor</p>
                        <p class="text-xs text-blue-100 leading-relaxed">
                            Akses terfokus untuk pembaruan agenda Kalender Akademik serta publikasi Berita dan Pengumuman resmi.
                        </p>
                    </div>
                </div>
            </div>

            <div class="relative z-10 text-xs text-blue-200/80 flex items-center justify-between pt-4 border-t border-white/10">
                <span>&copy; {{ date('Y') }} Universitas Negeri Nusantara</span>
                <span>Unggul dalam Ilmu, Luhur dalam Budi</span>
            </div>
        </div>

        <!-- Panel Kanan: Form Masuk Akun Internal -->
        <div class="flex flex-col justify-center items-center p-6 sm:p-10 bg-white">
            <div class="w-full max-w-md">
                <div class="flex lg:hidden items-center gap-3 mb-8 pb-4 border-b border-slate-200">
                    <img src="/images/logo-unn.svg" alt="Logo UNN" class="w-11 h-11 rounded-xl">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-[#D97706]">Portal Internal</p>
                        <p class="text-base font-extrabold text-[#0B2D5C]">Universitas Negeri Nusantara</p>
                    </div>
                </div>

                <div class="mb-7">
                    <h2 class="text-2xl font-extrabold text-slate-900">Masuk Akun Internal</h2>
                    <p class="text-sm text-slate-600 mt-1">
                        Silakan masukkan kredensial institusi Anda untuk mengakses dasbor pengelolaan.
                    </p>
                </div>

                @if (session('success'))
                    <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5" x-data="{ showPassword: false }">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email Institusi</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="nama@unn.ac.id"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1D4ED8] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/20"
                        >
                        @error('email')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                        <div class="relative">
                            <input
                                :type="showPassword ? 'text' : 'password'"
                                id="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan kata sandi"
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 pr-16 text-sm text-slate-900 focus:border-[#1D4ED8] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/20"
                            >
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-2 my-auto px-2.5 text-xs font-semibold text-slate-500 hover:text-[#0B2D5C]"
                            >
                                <span x-text="showPassword ? 'Tutup' : 'Lihat'">Lihat</span>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                            <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-[#0B2D5C] focus:ring-[#1D4ED8]">
                            <span>Ingat sesi saya</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full rounded-lg bg-[#0B2D5C] hover:bg-[#071E3D] text-white font-semibold py-2.5 px-4 text-sm shadow-sm transition cursor-pointer">
                        Masuk ke Dashboard
                    </button>
                </form>

                <div class="mt-6 rounded-xl bg-slate-50 border border-slate-200 p-4 text-xs text-slate-600 leading-relaxed">
                    <strong class="text-slate-800">Catatan Keamanan:</strong> Portal ini tidak menyediakan pendaftaran akun publik mandiri. Pembuatan dan pengelolaan hak akses akun dilakukan secara terpusat oleh Administrator Sistem.
                </div>

                <div class="mt-6 text-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#1D4ED8] hover:text-[#0B2D5C]">
                        <span>&larr;</span>
                        <span>Kembali ke Beranda Publik</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
