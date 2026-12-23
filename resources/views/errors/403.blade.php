<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 Akses Ditolak — Universitas Negeri Nusantara</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 flex items-center justify-center p-4">
    <div class="max-w-lg w-full bg-white rounded-2xl border border-slate-200 shadow-lg overflow-hidden">
        <div class="bg-[#0B2D5C] px-6 py-5 border-b-4 border-[#D97706] flex items-center gap-3">
            <img src="/images/logo-unn.svg" alt="Logo UNN" class="w-10 h-10 rounded-lg">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-amber-300">Keamanan Sistem RBAC</p>
                <p class="text-white font-bold text-base">Universitas Negeri Nusantara</p>
            </div>
        </div>
        <div class="p-8 text-center">
            <span class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 ring-1 ring-red-200 mb-4">
                HTTP 403 — FORBIDDEN
            </span>
            <h1 class="text-2xl font-extrabold text-slate-900 mb-2">Akses Ditolak</h1>
            <p class="text-slate-600 text-sm leading-relaxed mb-6">
                {{ $exception->getMessage() ?: 'Maaf, akun Anda tidak memiliki hak akses (peran tidak diizinkan) untuk membuka halaman atau modul administrasi ini.' }}
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="w-full sm:w-auto px-5 py-2.5 rounded-lg bg-[#0B2D5C] text-white text-sm font-semibold hover:bg-[#071E3D] transition">
                        Kembali ke Dashboard
                    </a>
                @endauth
                <a href="{{ route('home') }}" class="w-full sm:w-auto px-5 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50 transition">
                    Ke Beranda Publik
                </a>
            </div>
        </div>
    </div>
</body>
</html>
