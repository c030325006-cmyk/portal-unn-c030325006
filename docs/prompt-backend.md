# Prompt Backend, RBAC, CRUD Admin & Pengujian — Portal Universitas Negeri Nusantara
## Berdasarkan `docs/PRD.md` dan `AGENTS.md`

Dokumen ini merupakan berkas bukti **Tugas 9** (prompt pembangunan backend, migration, autentikasi, role `admin` & `editor`, CRUD admin termasuk modul khusus `academic_events`, serta pengujian otomatis `php artisan test`).

---

## Prompt Backend (Laravel 13 + Eloquent + RBAC + Storage + PHPUnit)

> Baca spesifikasi lengkap pada `docs/PRD.md` dan aturan pada `AGENTS.md`. Bangun seluruh lapisan backend aplikasi **Portal Universitas Negeri Nusantara (UNN)** dengan tahapan terstruktur berikut:
>
> ### 1. Migration & Skema Database Portabel (MySQL, SQLite, PostgreSQL)
> Buat migration untuk modifikasi tabel `users` (menambahkan kolom `role` default `'editor'` dan `is_active` boolean default `true`) serta **5 tabel konten utama** berikut:
> 1. `academic_events` (**Modul Khusus Kalender Akademik**): `id`, `created_by` (FK nullable ke `users`), `title`, `slug` (unique), `academic_year`, `semester` (`Ganjil`, `Genap`, `Antara`), `category`, `start_date`, `end_date`, `location`, `organizer`, `description`, `image_path`, `is_highlight`, `is_published`, `sort_order`, `timestamps`.
> 2. `posts` (Berita & Pengumuman): `id`, `user_id` (FK nullable ke `users`), `type` (`berita`, `pengumuman`), `title`, `slug` (unique), `category`, `excerpt`, `content`, `image_path`, `is_featured`, `is_published`, `published_at`, `expires_at`, `timestamps`.
> 3. `study_programs` (Program Studi): `id`, `name`, `slug` (unique), `degree_level`, `faculty`, `accreditation`, `head_of_program`, `quota`, `description`, `career_prospects`, `image_path`, `sort_order`, `is_active`, `timestamps`.
> 4. `facilities` (Fasilitas Kampus): `id`, `name`, `slug` (unique), `category`, `location`, `capacity`, `description`, `image_path`, `sort_order`, `is_active`, `timestamps`.
> 5. `campus_profiles` (Hero, Sambutan Rektor, Tentang, Visi, Misi, Kontak, Tautan Sistem): `id`, `section`, `key_name` (unique), `title`, `subtitle`, `content`, `person_name`, `person_role`, `image_path`, `button_text`, `button_url`, `sort_order`, `is_active`, `timestamps`.
>
> ### 2. Model Eloquent, Helper Slug Unik, Storage URL, & Seeder Realistis
> - Lengkapi `$fillable`, `$casts`, relasi Eloquent, *local scope* (`published()`, `active()`, `forSemester()`), serta accessor URL gambar yang otomatis membaca dari `Storage::disk(config('filesystems.default'))->url($path)` maupun path gambar lokal `/images/...`.
> - Buat trait/helper generator `slug` unik otomatis dari judul yang menambahkan akhiran `-2`, `-3`, dst. apabila terjadi duplikasi.
> - Buat `DatabaseSeeder` berbahasa Indonesia yang kaya dan realistis untuk **Universitas Negeri Nusantara** (akun `admin` dan `editor` membaca email/password dari variabel `.env` dengan fallback pengembangan lokal, minimal 12 agenda Kalender Akademik lintas Semester Ganjil, Genap, dan Antara TA `2026/2027`, 6 Berita kampus, 4 Pengumuman resmi, 6 Program Studi lintas fakultas, 6 Fasilitas utama, serta data lengkap Hero, Sambutan Rektor, Visi-Misi, dan Tautan Sistem Informasi).
>
> ### 3. Autentikasi & RBAC (`admin` vs `editor`)
> - Buat `AuthController` untuk login (`POST /login` dengan `throttle:5,1`, pengecekan `is_active`, `session()->regenerate()`) dan logout (`POST /logout` dengan `invalidate()` dan `regenerateToken()`), tanpa registrasi publik.
> - Buat middleware `RoleMiddleware` (alias `role`) yang memeriksa peran pengguna dan mengembalikan `abort(403)` dengan tampilan `resources/views/errors/403.blade.php` berbahasa Indonesia apabila peran tidak diizinkan.
> - Terapkan matriks hak akses PRD secara ketat di sisi server:
>   - Grup `['auth', 'role:admin,editor']`: `/admin` (Dashboard), `/admin/academic-events` (CRUD Kalender Akademik), dan `/admin/posts` (CRUD Berita & Pengumuman).
>   - Grup `['auth', 'role:admin']` + `UserPolicy`: `/admin/users` (Manajemen Pengguna), `/admin/study-programs`, `/admin/facilities`, dan `/admin/campus-profiles`.
>
> ### 4. CRUD Admin, FormRequest Validation, & Dukungan Supabase Storage S3
> - Gunakan `FormRequest` terpisah untuk setiap modul CRUD dengan pesan validasi Bahasa Indonesia (termasuk validasi `end_date >= start_date` pada Kalender Akademik, validasi `Rule::in(['Ganjil', 'Genap', 'Antara'])`, dan validasi unggah gambar `image|mimes:jpg,jpeg,png,webp|max:2048`).
> - Gunakan `whereLike()` pada semua fitur pencarian tabel admin dan publik agar 100% kompatibel antara MySQL dan PostgreSQL Supabase.
> - Konfigurasikan `config/database.php` untuk mendukung `DB_SSLMODE` serta `PDO::ATTR_EMULATE_PREPARES` pada koneksi `pgsql` (Supabase Pooler), dan pasang `league/flysystem-aws-s3-v3` untuk integrasi Supabase Storage S3.
>
> ### 5. Pengujian Otomatis (`php artisan test`)
> Buat minimal **10 Feature Test** PHPUnit menggunakan `RefreshDatabase`, mencakup:
> 1. Halaman Beranda dan halaman publik (Profil, Berita, Pengumuman, Program Studi, Fasilitas) berhasil dimuat (`200 OK`).
> 2. Halaman publik Kalender Akademik berhasil memfilter kegiatan berdasarkan semester (`Ganjil`, `Genap`, `Antara`) dan pencarian kata kunci.
> 3. Tamu (belum login) dialihkan ke `/login` saat membuka `/admin`.
> 4. Login berhasil bagi akun aktif dan ditolak bagi kredensial salah atau akun nonaktif.
> 5. **Wajib:** Pengguna dengan role `editor` **ditolak (`403 Forbidden`)** saat mengakses Manajemen Pengguna (`/admin/users`) maupun mencoba membuat/menghapus user.
> 6. Pengguna dengan role `editor` diizinkan mengelola Kalender Akademik (`/admin/academic-events`) dan Berita/Pengumuman (`/admin/posts`).
> 7. Pengguna dengan role `admin` berhasil mengakses Manajemen Pengguna (`/admin/users`) serta seluruh modul CRUD.
> 8. Validasi server pada CRUD Kalender Akademik menolak input tidak valid (mis. `end_date` sebelum `start_date` atau semester tidak valid).
> 9. Generator `slug` unik otomatis menangani judul kembar tanpa error duplikasi database.
> 10. Unggah gambar melalui `Storage::fake()` menyimpan berkas gambar dengan benar.
>
> Jalankan `php artisan test` hingga seluruh pengujian berstatus **PASS**.
