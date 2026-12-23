<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 Halaman Tidak Ditemukan — Universitas Negeri Nusantara</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 flex items-center justify-center p-4">
    <div class="max-w-lg w-full bg-white rounded-2xl border border-slate-200 shadow-lg p-8 text-center">
        <img src="/images/logo-unn.svg" alt="Logo UNN" class="w-14 h-14 mx-auto mb-4 rounded-xl">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 mb-3">
            HTTP 404 — TIDAK DITEMUKAN
        </span>
        <h1 class="text-2xl font-extrabold text-[#0B2D5C] mb-2">Halaman Tidak Ditemukan</h1>
        <p class="text-slate-600 text-sm mb-6">
            Halaman atau konten yang Anda cari tidak tersedia atau telah dipindahkan pada portal Universitas Negeri Nusantara.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-3">
            <a href="{{ route('home') }}" class="px-5 py-2.5 rounded-lg bg-[#0B2D5C] text-white text-sm font-semibold hover:bg-[#071E3D]">
                Kembali ke Beranda
            </a>
            <a href="{{ route('academic-calendar.index') }}" class="px-5 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50">
                Lihat Kalender Akademik
            </a>
        </div>
    </div>
</body>
</html>
