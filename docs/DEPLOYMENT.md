# Dokumentasi Infrastruktur Database & Deployment Produksi (Tugas 10, 11, dan 12)
## Portal Resmi Universitas Negeri Nusantara (UNN) — Ahmad Nabil (`C030325006`)

Seluruh infrastruktur cloud aplikasi ini telah selesai dimigrasikan, diamankan, diuji, dan di-deploy secara penuh.

---

## 1. Lingkungan Pengembangan Lokal (Tugas 7–9)
- **Framework & Runtime:** Laravel 13.49.0 pada PHP 8.4.25, Tailwind CSS 4, Alpine.js, Vite 8, dan OpenCode CLI 1.19.6.
- **Database Lokal:** MySQL / MariaDB 10.4.32 (`127.0.0.1:3306`, nama database `unn_portal`) dan disk penyimpanan lokal `FILESYSTEM_DISK=public` (`php artisan storage:link`).
- **Pengujian Otomatis (`php artisan test`):** Menggunakan SQLite in-memory (`10 tests passed, 98 assertions`).

---

## 2. Cloud PostgreSQL Supabase & Data API Nonaktif (Tugas 10–11)
- **Nama Proyek Supabase:** `portal-unn-c030325006`
- **Project Reference:** `pnvhoetlrspdafvtnzxh`
- **Region:** Asia-Pacific — Singapore (`ap-southeast-1`)
- **Engine Database:** PostgreSQL `17.12`
- **Mode Koneksi Pooler:**
  - **Session Pooler (`aws-1-ap-southeast-1.pooler.supabase.com`, Port `5432`):** Digunakan untuk eksekusi migrasi & seeder dari komputer lokal (`DB_SSLMODE=require`).
  - **Transaction Pooler (`aws-1-ap-southeast-1.pooler.supabase.com`, Port `6543`):** Digunakan pada produksi serverless Vercel dengan `DB_EMULATE_PREPARES=true` (`PDO::ATTR_EMULATE_PREPARES`).
- **Pengamanan Berlapis Database:**
  1. **Data API Nonaktif:** Layanan publik PostgREST dinonaktifkan melalui konfigurasi proyek (`api.enabled = false` pada `supabase/config.jsonc`).
  2. **Row Level Security (RLS) Aktif:** RLS diaktifkan pada seluruh 14 tabel skema `public` beserta pencabutan hak akses (`REVOKE ALL`) dari role `anon` dan `authenticated` (`supabase/rls_and_lockdown.sql`).

---

## 3. Cloud Object Storage — Supabase Storage (Tugas 11)
- **Nama Bucket:** `portal-unn` (`public = true`, batas ukuran berkas `2 MB`, tipe MIME `image/jpeg, image/png, image/webp`).
- **Integrasi Laravel:** Disk kustom `FILESYSTEM_DISK=supabase` (`App\Services\SupabaseStorageAdapter`) terhubung ke endpoint objek Supabase Storage dan menyajikan gambar publik melalui `https://pnvhoetlrspdafvtnzxh.supabase.co/storage/v1/object/public/portal-unn/...`.

---

## 4. Repositori GitHub & Vercel Container Runtime (Tugas 12)
- **Repositori GitHub Publik:** [https://github.com/c030325006-cmyk/portal-unn-c030325006](https://github.com/c030325006-cmyk/portal-unn-c030325006)
  - Bebas dari berkas `.env`, API key, maupun kata sandi (terverifikasi lewat `.gitignore` dan pemindaian otomatis seluruh berkas terlacak).
- **Arsitektur Container Vercel:**
  - Berkas `Dockerfile.vercel` membangun aset frontend (`Node 22` + `Vite`), memasang paket PHP produksi (`Composer 2`), dan menjalankan server aplikasi **FrankenPHP (PHP 8.4 Bookworm)** dengan `Caddyfile`, `vercel.json` (`runtime: container`), serta `trustProxies(at: '*')` pada `bootstrap/app.php`.
  - Seluruh 26 *Environment Variables* produksi tersimpan terenkripsi pada proyek Vercel `c030325006-cmyk/portal-unn-c030325006`.
- **URL Produksi Aktif:** [https://portal-unn-c030325006.vercel.app](https://portal-unn-c030325006.vercel.app)
  - Endpoint Pemantau Cloud: [https://portal-unn-c030325006.vercel.app/health](https://portal-unn-c030325006.vercel.app/health)
