# Prompt Frontend Publik — Portal Universitas Negeri Nusantara
## Berdasarkan `docs/PRD.md` dan Hasil Ekspor Desain Stitch (`design/`)

Dokumen ini merupakan berkas bukti **Tugas 8** (prompt pembangunan frontend publik dari PRD dan desain Stitch).

---

## Prompt Frontend (Blade + Tailwind CSS 4 + Alpine.js)

> Baca dokumen `docs/PRD.md`, aturan pada `AGENTS.md`, serta berkas referensi desain HTML dan tangkapan layar hasil ekspor Google Stitch di dalam folder `design/`.
>
> Bangun seluruh antarmuka **Halaman Publik Portal Universitas Negeri Nusantara (UNN)** menggunakan Laravel 13 Blade Component/Layout, Tailwind CSS 4 (melalui Vite), dan Alpine.js tanpa teks statis *Lorem ipsum* (seluruh data diambil secara dinamis dari model Eloquent).
>
> ### 1. Sistem Desain & Tata Letak Utama (`resources/views/layouts/public.blade.php`)
> - Gunakan palet warna resmi hasil desain Stitch: Deep Academic Navy (`#0B2D5C`), Nusantara Royal Blue (`#1D4ED8`), Cendekia Gold (`#D97706` / `#F59E0B`), latar `#FFFFFF` & `#F8FAFC`, dan teks `#0F172A`.
> - **Topbar informasi:** alamat singkat kampus, telepon, email resmi, dan pintasan cepat menuju SIAKAD/PMB.
> - **Sticky Navbar responsif:** emblem logo SVG resmi UNN, menu aktif (*Beranda*, *Profil*, *Program Studi*, *Kalender Akademik*, *Berita*, *Pengumuman*, *Fasilitas*), tombol *Portal Admin* (atau *Dashboard* saat sudah login), serta drawer menu mobile *hamburger* interaktif dengan `x-data` Alpine.js.
> - **Footer 4 Kolom:** identitas kampus & motto UNN, navigasi halaman utama, daftar tautan Sistem Informasi Kampus dinamis dari tabel `campus_profiles` (`section = system_link`), dan informasi kontak resmi.
>
> ### 2. Halaman Beranda (`/` — `HomeController@index`)
> Susun seksi berurutan secara proporsional:
> 1. **Hero Slider Interaktif (Alpine.js):** mendukung multi-slide dari `campus_profiles` (`section = hero`), navigasi slide otomatis & manual, statistik kampus, serta CTA menuju `/program-studi` dan `/kalender-akademik`.
> 2. **Sambutan Rektor:** menampilkan foto, nama, jabatan, dan kutipan sambutan Rektor dari `campus_profiles` (`section = rector_welcome`).
> 3. **Modul Khusus — Highlight Kalender Akademik dengan Filter Semester Cepat:** menampilkan tab interaktif Alpine.js (*Semua*, *Ganjil*, *Genap*, *Antara*) untuk memfilter agenda unggulan dari tabel `academic_events`, lengkap dengan blok tanggal, badge semester, kategori, status kegiatan, dan tautan ke `/kalender-akademik`.
> 4. **Ringkasan Visi & Misi Kampus** dari `campus_profiles` (`vision` & `mission`).
> 5. **Program Studi Unggulan:** kartu grid dari `study_programs` menampilkan jenjang, fakultas, dan badge akreditasi.
> 6. **Berita Terbaru & Pengumuman Aktif:** layout dua kolom yang menampilkan berita bergambar sampul (`posts` tipe `berita`) di sisi kiri dan daftar pengumuman resmi yang belum kedaluwarsa (`posts` tipe `pengumuman`) di sisi kanan.
> 7. **Galeri Fasilitas Kampus:** kartu visual dari tabel `facilities`.
>
> ### 3. Halaman Modul Khusus Kalender Akademik (`/kalender-akademik` & `/kalender-akademik/{slug}`)
> - Sediakan form filter server-side (`GET`) untuk:
>   - **Filter Semester:** `Semua Semester`, `Ganjil`, `Genap`, `Antara`.
>   - **Filter Tahun Akademik:** daftar tahun akademik unik dari database (mis. `2026/2027`).
>   - **Filter Kategori Kegiatan:** `Registrasi & KRS`, `Perkuliahan`, `Ujian`, `Wisuda & Yudisium`, `Libur Akademik`, `Kemahasiswaan`.
>   - **Pencarian Kata Kunci:** menggunakan `whereLike()` agar kompatibel dengan MySQL dan PostgreSQL.
> - Tampilkan kartu ringkasan jumlah kegiatan per semester, daftar agenda berpaginasi (`paginate(8)->withQueryString()`), badge status waktu otomatis (*Sedang Berlangsung*, *Akan Datang*, *Selesai*), tombol reset filter, dan halaman detail agenda berdasarkan `slug` unik.
>
> ### 4. Halaman Publik Lainnya (Lengkap dengan Paginasi & Detail Slug Unik)
> - **Profil & Visi-Misi (`/profil`):** tentang UNN, sambutan lengkap Rektor, Visi, dan butir-butir Misi.
> - **Program Studi (`/program-studi` & `/program-studi/{slug}`):** filter jenjang, fakultas, pencarian `whereLike()`, paginasi, dan halaman detail prodi.
> - **Berita (`/berita` & `/berita/{slug}`):** pencarian `whereLike()`, filter kategori, paginasi, dan halaman detail berita beserta berita terkait.
> - **Pengumuman (`/pengumuman` & `/pengumuman/{slug}`):** pencarian `whereLike()`, penanda masa berlaku, paginasi, dan halaman detail pengumuman.
> - **Fasilitas (`/fasilitas` & `/fasilitas/{slug}`):** filter kategori fasilitas, paginasi, dan halaman detail fasilitas.
>
> ### 5. Kualitas & Verifikasi
> - Pastikan seluruh halaman responsif sempurna tanpa *horizontal scroll* pada lebar **`360 px`** dan **`1366 px`**.
> - Sertakan atribut `alt` bermakna pada seluruh gambar, fallback gambar SVG lokal bila konten belum memiliki unggahan foto, dan jalankan `npm run build` hingga sukses tanpa peringatan/error.
