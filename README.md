# Portal Resmi Universitas Negeri Nusantara (UNN)
### Proyek Ujian Akhir Semester (UAS) Praktik Web — Project 1

| Identitas | Keterangan |
|---|---|
| **Nama Mahasiswa** | Ahmad Nabil |
| **NIM** | `C030325006` |
| **Nomor Urut Absen / Project** | `1` / **Project 1 — Universitas Negeri** |
| **Modul Khusus (Pembeda)** | **Kalender Akademik dengan Filter Semester (`academic_events`)** |
| **Dosen Pengampu** | Bapak Arifin Noor Asyikin |
| **Tech Stack** | Laravel 13, PHP 8.4, Blade, Tailwind CSS 4, Alpine.js, MySQL (Lokal), PostgreSQL & Storage di Supabase, FrankenPHP Container di Vercel |
| **URL Produksi Online (Vercel)** | [https://portal-unn-c030325006.vercel.app](https://portal-unn-c030325006.vercel.app) |
| **Repositori GitHub** | [https://github.com/c030325006-cmyk/portal-unn-c030325006](https://github.com/c030325006-cmyk/portal-unn-c030325006) |

---

## 1. Fitur Utama Aplikasi

### A. Halaman Publik (Responsif `360 px` & `1366 px`)
- **Beranda (`/`):** Topbar kontak, Sticky Navbar + menu mobile Alpine.js, Hero Slider, Sambutan Rektor, Highlight Kalender Akademik berfilter semester cepat, Visi-Misi, Program Studi Unggulan, Berita Terbaru, Pengumuman Resmi, Galeri Fasilitas, dan Footer 4 kolom (termasuk tautan Sistem Informasi).
- **Modul Khusus — Kalender Akademik (`/kalender-akademik` & `/kalender-akademik/{slug}`):**
  - Filter berdasarkan **Semester** (`Semua`, `Ganjil`, `Genap`, `Antara`), **Tahun Akademik**, **Kategori Kegiatan**, dan **Pencarian Kata Kunci** (`whereLike` portabel MySQL/PostgreSQL).
  - Kartu statistik jumlah agenda tiap semester, penanda status waktu otomatis (*Sedang Berlangsung*, *Akan Datang*, *Selesai*), paginasi, serta halaman detail berbasis `slug` unik.
- **Profil & Visi-Misi (`/profil`)**, **Program Studi (`/program-studi` & `/program-studi/{slug}`)**, **Berita (`/berita` & `/berita/{slug}`)**, **Pengumuman (`/pengumuman` & `/pengumuman/{slug}`)**, dan **Fasilitas (`/fasilitas` & `/fasilitas/{slug}`)**.

### B. Panel Internal & RBAC (`admin` vs `editor`)
- **Autentikasi (`/login` & `/logout`):** Berbasis session tanpa registrasi publik, dilengkapi `throttle:5,1` dan validasi status akun aktif.
- **Role `admin`:** Mengakses seluruh modul CRUD (`academic_events`, `posts`, `study_programs`, `facilities`, `campus_profiles`) + **Manajemen Pengguna (`/admin/users`)**.
- **Role `editor`:** Hanya mengelola **Kalender Akademik (`/admin/academic-events`)** dan **Berita & Pengumuman (`/admin/posts`)**; akses ke `/admin/users` dan modul master lainnya otomatis ditolak dengan **HTTP `403 Forbidden`**.

---

## 2. Struktur Dokumentasi & Bukti Tugas (Bagian A: Tugas 1–12)

- [`AGENTS.md`](AGENTS.md) — Aturan kerja agen AI (*guardrails*) pada repositori.
- [`docs/PRD.md`](docs/PRD.md) — Product Requirements Document lengkap Portal UNN.
- [`docs/prompt-desain.md`](docs/prompt-desain.md) — Prompt awal & daftar revisi desain Google Stitch.
- [`docs/prompt-frontend.md`](docs/prompt-frontend.md) — Prompt pembangunan frontend publik dari PRD.
- [`docs/prompt-backend.md`](docs/prompt-backend.md) — Prompt pembangunan backend, RBAC, CRUD, & pengujian.
- [`docs/DEPLOYMENT.md`](docs/DEPLOYMENT.md) — Panduan migrasi PostgreSQL + Storage Supabase & deploy container Vercel.
- [`docs/PANDUAN-DEMO-TANYA-JAWAB.md`](docs/PANDUAN-DEMO-TANYA-JAWAB.md) — Panduan skenario video YouTube & tanya jawab penguji.
- `design/stitch/` — Hasil ekspor HTML, gambar layar, dan Design System dari MCP Google Stitch.
- `supabase/rls_and_lockdown.sql` — Skrip SQL pengaktifan Row Level Security (RLS) seluruh tabel publik Supabase.

---

## 3. Cara Menjalankan Secara Lokal (MySQL)

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link

# Pastikan database MySQL `unn_portal` sudah dibuat, lalu jalankan:
php artisan migrate:fresh --seed

# Kompilasi aset Tailwind CSS 4 + Alpine.js & jalankan server
npm install
npm run build
php artisan serve
```

> **Catatan Keamanan:** Kredensial akun uji lokal dikonfigurasi melalui variabel `ADMIN_EMAIL`, `ADMIN_PASSWORD`, `EDITOR_EMAIL`, dan `EDITOR_PASSWORD` di dalam berkas `.env` (tidak diunggah ke GitHub). Untuk pengujian penilaian online, kredensial akun admin uji dikirimkan secara terpisah sesuai ketentuan soal.

---

## 4. Menjalankan Pengujian Otomatis (`php artisan test`)

```bash
php artisan test
```

Seluruh **10 pengujian otomatis (98 assertions)** memeriksa halaman publik, filter semester Kalender Akademik, autentikasi, penolakan `403 Forbidden` pada role `editor` di Manajemen Pengguna, CRUD Admin & Editor, validasi server, generator `slug` unik, paginasi, dan unggah gambar Laravel Storage.
