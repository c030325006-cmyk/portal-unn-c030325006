# AGENTS.md — Panduan Kerja Agen AI
## Portal Resmi Universitas Negeri Nusantara (UNN)

## 1. Konteks Proyek
- **Institusi:** Universitas Negeri Nusantara (UNN) — Project 1 (Universitas Negeri).
- **Pemilik Proyek:** Ahmad Nabil (NIM `C030325006`, Nomor Absen `1`).
- **Sumber Kebutuhan Utama:** `docs/PRD.md`.
- **Modul Khusus Pembeda:** **Kalender Akademik dengan Filter Semester** pada tabel `academic_events` (wajib tersedia di halaman publik dengan filter semester `Ganjil`, `Genap`, `Antara` serta di panel CRUD Admin).
- **Tech Stack Wajib:** Laravel 13 (PHP 8.3/8.4), Blade Templating, Tailwind CSS 4, Alpine.js, Vite, MySQL (pengembangan lokal), SQLite (pengujian otomatis PHPUnit), PostgreSQL + Supabase Storage S3 (cloud), dan Vercel Container Runtime (FrankenPHP).

## 2. Aturan Wajib (Guardrails)
1. **Bahasa Antarmuka:** Gunakan Bahasa Indonesia yang baku, jelas, dan akademis pada seluruh tampilan publik, panel admin, pesan validasi, pesan flash, serta halaman error (`403` dan `404`).
2. **Kerahasiaan & Keamanan Git:**
   - **Dilarang keras** menulis API key, password database, kredensial S3, atau token rahasia ke dalam kode sumber, seeder, maupun dokumen laporan.
   - Pastikan `.env`, `.env.*` (kecuali `.env.example`), dan berkas kredensial selalu diabaikan oleh `.gitignore` dan `.dockerignore`.
3. **Arsitektur Database & Portabilitas (MySQL + PostgreSQL):**
   - Pertahankan minimal **5 tabel utama selain `users`**: `academic_events`, `posts`, `study_programs`, `facilities`, dan `campus_profiles`.
   - Jangan gunakan operator SQL mentah yang spesifik satu mesin database. Gunakan `whereLike()` bawaan Laravel untuk seluruh fitur pencarian agar *case-insensitive* di MySQL, SQLite, dan PostgreSQL.
   - Semua konten publik (`academic_events`, `posts`, `study_programs`, `facilities`) wajib memiliki kolom `slug` unik dengan generator slug otomatis anti-bentrok.
4. **Otorisasi & RBAC Dua Peran (`admin` dan `editor`):**
   - Tidak ada halaman registrasi publik; akun hanya dikelola oleh `admin`.
   - Role `admin` dapat mengakses seluruh modul termasuk Manajemen Pengguna (`/admin/users`).
   - Role `editor` **hanya** boleh mengelola modul `posts` (Berita & Pengumuman) dan `academic_events` (Kalender Akademik).
   - Lindungi seluruh route `/admin/users` serta modul khusus admin menggunakan middleware `role:admin` dan `UserPolicy` sehingga role `editor` selalu menerima respons **HTTP `403 Forbidden`**.
5. **Validasi Server & Penyimpanan Gambar:**
   - Gunakan kelas `FormRequest` terpisah untuk validasi setiap form CRUD, sertakan `@csrf` dan pertahankan input lama dengan `old()`.
   - Simpan seluruh unggahan gambar menggunakan disk dinamis `Storage::disk(config('filesystems.default'))` (maksimal `2 MB`, format `jpg,jpeg,png,webp`) agar mendukung disk `public` secara lokal dan disk `s3` (Supabase Storage) di produksi Vercel.
   - Sediakan gambar placeholder SVG lokal di `public/images/` untuk data seeder agar portal tetap tampil utuh tanpa ketergantungan URL eksternal.
6. **Standar Responsivitas UI/UX:**
   - Ikuti sistem desain hasil ekspor Google Stitch pada folder `design/` (palet Navy Nusantara `#0B2D5C`, Royal Blue `#1D4ED8`, dan Gold Cendekia `#D97706`).
   - Pastikan seluruh halaman publik dan panel admin rapi tanpa *horizontal overflow* pada lebar layar **`360 px` (mobile)** dan **`1366 px` (desktop)**.
7. **Verifikasi Wajib Setiap Tahap:**
   - Setelah melakukan perubahan kode PHP/Blade, selalu jalankan:
     - `php artisan test` (pastikan minimal 5+ feature test lulus 100%, termasuk skenario `editor` ditolak `403` pada `/admin/users`).
     - `npm run build` (pastikan kompilasi aset Vite + Tailwind CSS 4 bebas error).
