# Product Requirements Document (PRD)
## Portal Resmi Universitas Negeri Nusantara (UNN)

| Informasi Dokumen | Keterangan |
|---|---|
| **Nama Mahasiswa** | Ahmad Nabil |
| **NIM** | C030325006 |
| **Nomor Absen / Nomor Project** | 1 / Project 1 |
| **Jenis Institusi** | Universitas Negeri (`Universitas Negeri Nusantara`) |
| **Modul Khusus (Pembeda)** | Kalender Akademik dengan Filter Semester (`academic_events`) |
| **Mata Kuliah** | Praktik Web (Ujian Akhir Semester Berbasis Project) |
| **Dosen Pengampu** | Arifin Noor Asyikin |
| **Tech Stack Utama** | Laravel 13, Blade, Tailwind CSS 4, Alpine.js, MySQL (Lokal), PostgreSQL & Storage di Supabase, FrankenPHP Container di Vercel |

---

## 1. Latar Belakang dan Tujuan
**Universitas Negeri Nusantara (UNN)** membutuhkan portal web institusi resmi yang modern, cepat, aksesibel, dan responsif untuk menyajikan informasi akademik serta profil kampus kepada calon mahasiswa, mahasiswa aktif, dosen, alumni, dan masyarakat umum. Selain memuat fitur dasar portal perguruan tinggi, portal ini memiliki **modul khusus Kalender Akademik interaktif dengan filter semester** agar sivitas akademika dapat memantau jadwal kegiatan akademik per semester secara akurat. Seluruh konten publik dikelola secara terpusat melalui panel internal berbasis peran (*Role-Based Access Control*).

---

## 2. Pengguna dan Peran (Actors)
1. **Pengunjung Publik (Tamu / Sivitas Akademika):** Mengakses seluruh halaman informasi publik tanpa perlu login, termasuk memfilter jadwal pada Kalender Akademik berdasarkan semester, mencari berita/pengumuman, serta melihat detail program studi dan fasilitas.
2. **Editor (`editor`):** Staf humas/akademik yang memiliki akses login ke panel admin untuk mengelola konten pembaruan berkala, yaitu **Berita & Pengumuman (`posts`)** serta **Kalender Akademik (`academic_events`)**.
3. **Administrator (`admin`):** Pengelola utama sistem yang memiliki hak akses penuh terhadap seluruh modul konten portal, pengaturan profil kampus, program studi, fasilitas, serta **Manajemen Pengguna (`users`)**.

---

## 3. Fitur Publik
1. **Beranda (Landing Page):**
   - **Topbar & Navbar Sticky Responsif:** Logo monogram resmi UNN, navigasi utama (*Beranda, Profil, Program Studi, Kalender Akademik, Berita, Pengumuman, Fasilitas*), tombol akses panel *Masuk / Dashboard*, dan menu *hamburger* berbasis Alpine.js pada layar seluler (`360 px`).
   - **Hero Slider Interaktif:** Banner utama kampus dengan judul, subjudul, gambar latar, dan tombol *Call-to-Action* (CTA) menuju Program Studi serta Kalender Akademik.
   - **Sambutan Rektor:** Foto resmi Rektor UNN, nama lengkap beserta gelar, jabatan, kutipan sambutan strategis, dan tautan menuju halaman Profil lengkap.
   - **Highlight Kalender Akademik (Modul Khusus):** Ringkasan agenda akademik semester aktif dilengkapi tab filter cepat (*Ganjil / Genap / Antara*) dan tombol menuju halaman Kalender Akademik penuh.
   - **Berita Terbaru & Pengumuman Resmi:** Kartu berita terkini dengan gambar sampul berdampingan dengan daftar pengumuman akademik aktif.
   - **Ringkasan Visi-Misi, Program Studi Unggulan, dan Galeri Fasilitas Kampus.**
   - **Footer 4 Kolom:** Identitas & alamat kampus UNN, navigasi cepat, tautan Sistem Informasi Kampus (*SIAKAD, E-Learning, PMB, Repository, Jurnal*), kontak resmi, serta hak cipta.
2. **Halaman Profil & Visi-Misi (`/profil`):** Sejarah singkat Universitas Negeri Nusantara, sambutan lengkap Rektor, Visi, daftar butir Misi, dan Tujuan Strategis institusi.
3. **Halaman Program Studi (`/program-studi` & `/program-studi/{slug}`):**
   - Daftar program studi dengan filter jenjang (`D3`, `D4`, `S1`, `S2`) dan pencarian kata kunci (`whereLike`), disertai paginasi.
   - Halaman detail program studi berbasis `slug` unik yang menampilkan akreditasi, fakultas, ketua prodi, kuota daya tampung, deskripsi kurikulum, dan prospek karier.
4. **Halaman Modul Khusus — Kalender Akademik (`/kalender-akademik` & `/kalender-akademik/{slug}`):**
   - **Filter Semester Wajib:** Filter berdasarkan semester (`Ganjil`, `Genap`, `Antara`), filter Tahun Akademik (mis. `2026/2027`), filter kategori kegiatan (*Registrasi & KRS, Perkuliahan, Ujian, Wisuda & Yudisium, Libur Akademik, Kemahasiswaan*), serta pencarian nama agenda.
   - **Ringkasan Statistik Semester:** Menampilkan jumlah kegiatan pada semester terpilih beserta penanda status waktu otomatis (*Sedang Berlangsung*, *Akan Datang*, *Selesai*).
   - **Paginasi & Detail Kegiatan:** Daftar agenda terurut kronologis (`start_date`) dengan paginasi dan halaman detail agenda berbasis `slug` unik.
5. **Halaman Berita (`/berita` & `/berita/{slug}`):** Pencarian judul/ringkasan, filter kategori, daftar berita terbit dengan paginasi, dan halaman baca berita lengkap berbasis `slug` unik beserta rekomendasi berita terkait.
6. **Halaman Pengumuman (`/pengumuman` & `/pengumuman/{slug}`):** Daftar pengumuman resmi dengan penanda masa berlaku, pencarian, paginasi, dan halaman detail pengumuman berbasis `slug` unik.
7. **Halaman Fasilitas Kampus (`/fasilitas` & `/fasilitas/{slug}`):** Katalog fasilitas penunjang akademik dan kemahasiswaan (laboratorium, perpustakaan pusat, auditorium, asrama, pusat olahraga) dengan paginasi dan halaman detail berbasis `slug` unik.

---

## 4. Fitur Panel Admin
1. **Autentikasi Aman (`/login` & `/logout`):**
   - Login berbasis session tanpa halaman registrasi publik.
   - Pembatasan percobaan login (*rate limiting* `throttle:5,1`), regenerasi session ID pasca-login, dan penolakan login bagi akun berstatus nonaktif (`is_active = false`).
2. **Dashboard Ringkas (`/admin`):**
   - Kartu metrik jumlah agenda Kalender Akademik per semester, Berita, Pengumuman, Program Studi, Fasilitas, dan Pengguna (khusus Admin), disertai daftar agenda akademik terdekat dan pintasan aksi cepat sesuai peran pengguna.
3. **CRUD Modul Khusus — Kalender Akademik (`/admin/academic-events`):**
   - Tabel daftar agenda dengan filter semester (`Ganjil`, `Genap`, `Antara`), filter tahun akademik, pencarian kata kunci, dan paginasi.
   - Form tambah, ubah, dan hapus agenda lengkap dengan validasi rentang tanggal (`end_date >= start_date`), generasi `slug` unik otomatis, unggah poster/gambar kegiatan opsional, penanda agenda unggulan (`is_highlight`), dan status publikasi (`is_published`).
4. **CRUD Berita & Pengumuman (`/admin/posts`):**
   - Pengelolaan konten bertipe `berita` dan `pengumuman` dengan filter tipe, pencarian, paginasi, `slug` unik otomatis, unggah gambar sampul, tanggal terbit, dan tanggal kedaluwarsa pengumuman.
5. **CRUD Program Studi (`/admin/study-programs`):**
   - Pengelolaan data prodi, fakultas, jenjang, peringkat akreditasi, kaprodi, prospek karier, gambar sampul, urutan tampil, dan status aktif.
6. **CRUD Fasilitas Kampus (`/admin/facilities`):**
   - Pengelolaan fasilitas kampus, kategori, lokasi gedung, kapasitas, deskripsi, foto fasilitas, urutan tampil, dan status aktif.
7. **CRUD Profil & Beranda Kampus (`/admin/campus-profiles`):**
   - Pengelolaan konten Hero Slider, Sambutan Rektor, Sejarah/Tentang Kampus, Visi, Misi, Kontak, dan Tautan Sistem Informasi Footer.
8. **CRUD Manajemen Pengguna (`/admin/users` — Khusus Role `admin`):**
   - Tambah, ubah, filter peran, aktif/nonaktifkan akun, serta hapus pengguna dengan proteksi pencegahan penghapusan atau penurunan peran akun sendiri.

---

## 5. Matriks Hak Akses (RBAC)

| Modul / Fitur | Publik (Tamu) | Editor (`editor`) | Admin (`admin`) |
|---|:---:|:---:|:---:|
| Seluruh Halaman Publik & Filter Kalender Akademik | Ya | Ya | Ya |
| Login, Logout & Dashboard Internal (`/admin`) | Dialihkan ke `/login` | Ya | Ya |
| CRUD Berita & Pengumuman (`/admin/posts`) | Tidak | **Ya** | **Ya** |
| CRUD Kalender Akademik (`/admin/academic-events`) | Tidak | **Ya** | **Ya** |
| CRUD Program Studi (`/admin/study-programs`) | Tidak | **Ditolak (403)** | **Ya** |
| CRUD Fasilitas Kampus (`/admin/facilities`) | Tidak | **Ditolak (403)** | **Ya** |
| CRUD Profil & Beranda (`/admin/campus-profiles`) | Tidak | **Ditolak (403)** | **Ya** |
| Manajemen Pengguna (`/admin/users`) | Tidak | **Ditolak (403)** | **Ya** |

---

## 6. Rancangan Skema Data (Database Schema)
Proyek ini memiliki **1 tabel autentikasi (`users`) + 5 tabel konten utama** (memenuhi dan melampaui syarat teknis minimal 4 tabel utama selain `users`):

1. **`users`**
   - `id` (PK), `name` (string), `email` (string, unique), `password` (hashed), `role` (string: `admin` | `editor`, default `editor`), `is_active` (boolean, default `true`), `remember_token`, `timestamps`.
2. **`academic_events` *(Tabel Modul Khusus Wajib)***
   - `id` (PK), `created_by` (FK nullable -> `users.id`, `nullOnDelete`), `title` (string), `slug` (string, unique), `academic_year` (string, mis. `2026/2027`), `semester` (string: `Ganjil` | `Genap` | `Antara`), `category` (string), `start_date` (date), `end_date` (date), `location` (string, nullable), `organizer` (string, nullable), `description` (text), `image_path` (string, nullable), `is_highlight` (boolean, default `false`), `is_published` (boolean, default `true`), `sort_order` (integer, default `0`), `timestamps`.
3. **`posts` *(Berita & Pengumuman)***
   - `id` (PK), `user_id` (FK nullable -> `users.id`, `nullOnDelete`), `type` (string: `berita` | `pengumuman`), `title` (string), `slug` (string, unique), `category` (string, nullable), `excerpt` (text, nullable), `content` (longText), `image_path` (string, nullable), `is_featured` (boolean, default `false`), `is_published` (boolean, default `true`), `published_at` (timestamp, nullable), `expires_at` (date, nullable), `timestamps`.
4. **`study_programs` *(Program Studi)***
   - `id` (PK), `name` (string), `slug` (string, unique), `degree_level` (string: `D3` | `D4` | `S1` | `S2` | `S3`), `faculty` (string), `accreditation` (string), `head_of_program` (string, nullable), `quota` (unsignedInteger, nullable), `description` (text), `career_prospects` (text, nullable), `image_path` (string, nullable), `sort_order` (integer, default `0`), `is_active` (boolean, default `true`), `timestamps`.
5. **`facilities` *(Fasilitas Kampus)***
   - `id` (PK), `name` (string), `slug` (string, unique), `category` (string), `location` (string, nullable), `capacity` (string, nullable), `description` (text), `image_path` (string, nullable), `sort_order` (integer, default `0`), `is_active` (boolean, default `true`), `timestamps`.
6. **`campus_profiles` *(Hero, Sambutan Rektor, Visi-Misi, Kontak & Tautan Sistem)***
   - `id` (PK), `section` (string: `hero` | `rector_welcome` | `about` | `vision` | `mission` | `contact` | `system_link`), `key_name` (string, unique), `title` (string), `subtitle` (string, nullable), `content` (text, nullable), `person_name` (string, nullable), `person_role` (string, nullable), `image_path` (string, nullable), `button_text` (string, nullable), `button_url` (string, nullable), `sort_order` (integer, default `0`), `is_active` (boolean, default `true`), `timestamps`.

---

## 7. Kebutuhan Non-Fungsional & Standar Teknis
- **Responsivitas:** Tata letak wajib rapi, proporsional, dan bebas *horizontal scroll* pada viewport seluler **`360 px`** maupun desktop **`1366 px`**.
- **Validasi & Keamanan:** Seluruh form menggunakan *server-side validation* (`FormRequest`), token `@csrf`, sanitasi output Blade (`{{ }}`), validasi berkas gambar (`jpg,jpeg,png,webp`, maks. `2048 KB`), dan proteksi sesi.
- **Portabilitas Database (MySQL & PostgreSQL):** Seluruh query pencarian teks menggunakan `whereLike()` agar tidak peka huruf besar-kecil (*case-insensitive*) baik di MySQL lokal, SQLite pengujian, maupun PostgreSQL Supabase.
- **Cloud Storage & Stateless Deployment:** Unggahan gambar menggunakan abstraksi `Storage::disk(config('filesystems.default'))` sehingga berjalan mulus dengan disk `public` di lokal dan disk `s3` (Supabase Storage) saat dijalankan pada container stateless FrankenPHP di Vercel.
- **Keamanan Cloud Supabase:** Fitur **Data API dinonaktifkan** dan *Row Level Security (RLS)* diaktifkan pada seluruh tabel skema `public` sehingga database hanya dapat diakses oleh backend Laravel.

---

## 8. Kriteria Selesai yang Dapat Diuji (Acceptance Criteria)
1. Seluruh seksi wajib portal (*Hero, Sambutan Rektor, Berita, Pengumuman, Visi-Misi, Program Studi, Fasilitas, Footer*, dan *Kalender Akademik*) tampil lengkap menggunakan data database hasil seeder tanpa teks *Lorem ipsum*.
2. Halaman publik `/kalender-akademik` dapat memfilter kegiatan berdasarkan semester (`Ganjil`, `Genap`, `Antara`), tahun akademik, dan kata kunci secara akurat, serta halaman detail `/kalender-akademik/{slug}` berfungsi.
3. Konten publik memiliki `slug` unik yang dibuat otomatis dan menangani duplikasi judul dengan akhiran numerik (`-2`, `-3`, dst.), serta mendukung paginasi.
4. Pengunjung tanpa login yang mengakses `/admin` otomatis dialihkan ke `/login`.
5. Pengguna dengan role `editor` berhasil mengelola `posts` dan `academic_events`, namun **ditolak dengan status HTTP `403 Forbidden`** saat mengakses `/admin/users` (Manajemen Pengguna) maupun modul khusus Admin lainnya.
6. Pengguna dengan role `admin` berhasil menjalankan seluruh operasi CRUD pada semua modul termasuk Manajemen Pengguna dan unggah gambar.
7. Minimal **5 Feature Test** otomatis (`php artisan test`) berjalan lulus (*PASS*), termasuk pengujian yang membuktikan `editor` mendapat respons `403` pada manajemen pengguna.
8. Aplikasi berjalan lancar di PostgreSQL Supabase (dengan Data API nonaktif & gambar di Supabase Storage) serta dapat diakses publik maupun admin secara live melalui URL produksi Vercel.
