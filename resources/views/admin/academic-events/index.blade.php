@extends('layouts.admin')

@section('title', 'Kelola Kalender Akademik')
@section('page_title', 'Kelola Kalender Akademik (academic_events)')
@section('page_subtitle', 'Modul Khusus Project 1 — Pengelolaan jadwal akademik per semester Universitas Negeri Nusantara')

@section('content')
    <!-- Kartu Statistik Per Semester -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <p class="text-xs font-semibold text-slate-500">Total Semua Agenda</p>
            <p class="text-2xl font-extrabold text-[#0B2D5C] mt-1">{{ $semesterCounts['Semua'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <p class="text-xs font-semibold text-slate-500">Semester Ganjil</p>
            <p class="text-2xl font-extrabold text-[#1D4ED8] mt-1">{{ $semesterCounts['Ganjil'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <p class="text-xs font-semibold text-slate-500">Semester Genap</p>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $semesterCounts['Genap'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <p class="text-xs font-semibold text-slate-500">Semester Antara</p>
            <p class="text-2xl font-extrabold text-[#D97706] mt-1">{{ $semesterCounts['Antara'] }}</p>
        </div>
    </div>

    <!-- Bar Filter Semester, Pencarian & Tombol Tambah -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-1.5">
                @foreach (['' => 'Semua', 'Ganjil' => 'Ganjil', 'Genap' => 'Genap', 'Antara' => 'Antara'] as $val => $label)
                    <a
                        href="{{ route('admin.academic-events.index', array_filter(['semester' => $val, 'tahun_akademik' => $academicYear, 'q' => $q])) }}"
                        class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition {{ $semester === $val ? 'bg-[#0B2D5C] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                <form method="GET" action="{{ route('admin.academic-events.index') }}" class="flex flex-wrap sm:flex-nowrap gap-2">
                    @if ($semester !== '')
                        <input type="hidden" name="semester" value="{{ $semester }}">
                    @endif
                    <select name="tahun_akademik" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs bg-white">
                        <option value="">Semua TA</option>
                        @foreach ($availableYears as $yr)
                            <option value="{{ $yr }}" @selected($academicYear === $yr)>{{ $yr }}</option>
                        @endforeach
                    </select>
                    <input
                        type="text"
                        name="q"
                        value="{{ $q }}"
                        placeholder="Cari judul atau kategori..."
                        class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs min-w-[180px]"
                    >
                    <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-slate-800 text-white text-xs font-semibold hover:bg-slate-900 cursor-pointer">
                        Cari
                    </button>
                </form>

                <a href="{{ route('admin.academic-events.create') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#0B2D5C] hover:bg-[#071E3D] text-white text-xs font-bold shadow-xs shrink-0">
                    + Tambah Agenda Akademik
                </a>
            </div>
        </div>
    </div>

    <!-- Tabel Data CRUD academic_events -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-[11px] uppercase text-slate-500 font-bold">
                    <tr>
                        <th class="px-3 py-3">Judul Kegiatan</th>
                        <th class="px-3 py-3">Semester</th>
                        <th class="px-3 py-3">TA</th>
                        <th class="px-3 py-3">Rentang Tanggal</th>
                        <th class="px-3 py-3">Kategori</th>
                        <th class="px-3 py-3">Status</th>
                        <th class="px-3 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($events as $item)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-3 py-3 max-w-[250px]">
                                <p class="font-bold text-slate-900 leading-snug">{{ $item->title }}</p>
                                <p class="text-xs text-slate-500 truncate">/{{ $item->slug }}</p>
                            </td>
                            <td class="px-3 py-3 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $item->semesterBadgeClass() }}">
                                    {{ $item->semester }}
                                </span>
                            </td>
                            <td class="px-3 py-3 whitespace-nowrap text-xs font-semibold text-slate-700">
                                {{ $item->academic_year }}
                            </td>
                            <td class="px-3 py-3 whitespace-nowrap text-xs text-slate-600">
                                {{ $item->formattedDateRange() }}
                            </td>
                            <td class="px-3 py-3 whitespace-nowrap text-xs text-slate-700">
                                {{ $item->category }}
                            </td>
                            <td class="px-3 py-3 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $item->is_published ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $item->is_published ? 'Terbit' : 'Draf' }}
                                </span>
                            </td>
                            <td class="px-3 py-3 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.academic-events.edit', $item) }}" class="px-2.5 py-1 rounded border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                        Ubah
                                    </a>
                                    <form method="POST" action="{{ route('admin.academic-events.destroy', $item) }}" onsubmit="return confirm('Hapus agenda akademik ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded border border-red-200 bg-red-50 text-xs font-semibold text-red-700 hover:bg-red-100 cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-sm text-slate-500">
                                Tidak ada data agenda Kalender Akademik yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($events->hasPages())
            <div class="px-4 py-3 border-t border-slate-200 bg-slate-50">
                {{ $events->links() }}
            </div>
        @endif
    </div>
@endsection
