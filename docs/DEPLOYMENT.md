# Panduan Migrasi Cloud Supabase & Deployment Vercel (Tugas 10, 11, dan 12)
## Portal Resmi Universitas Negeri Nusantara (UNN) — Ahmad Nabil (`C030325006`)

Seluruh kode aplikasi pada `D:\UAS DESAIN WEB\portal-unn` telah dikonfigurasi siap-produksi (*cloud-ready*) untuk **PostgreSQL Supabase**, **Supabase Storage S3**, dan **Vercel Container Runtime (FrankenPHP PHP 8.4)**.

---

## 1. Tugas 10 — Menyiapkan Proyek Supabase & Menonaktifkan Data API

1. Buka [https://supabase.com/dashboard](https://supabase.com/dashboard) dan klik **New Project**.
   - **Name:** `portal-unn-c030325006`
   - **Database Password:** Buat password kuat (simpan di catatan pribadi, jangan di-commit ke Git).
   - **Region:** `Southeast Asia (Singapore)` (`ap-southeast-1`).
2. Setelah proyek aktif, masuk ke **Project Settings &rarr; Data API**:
   - Matikan toggle **Enable Data API** (Nonaktifkan) lalu klik **Save**.
   - **Ambil Screenshot Bukti Tugas 10:** Dashboard proyek Supabase dan halaman pengaturan yang menunjukkan **Data API nonaktif**.
3. Klik tombol **Connect** di bagian atas dashboard Supabase, lalu catat kredensial **Pooler**:
   - **Session Pooler (Port `5432`):** dipakai dari laptop lokal untuk menjalankan `php artisan migrate --seed`.
   - **Transaction Pooler (Port `6543`):** dipakai pada Environment Variables di Vercel (`DB_EMULATE_PREPARES=true`).

---

## 2. Tugas 11 — Migrasi Database ke PostgreSQL & Supabase Storage S3

### A. Buat Bucket Gambar di Supabase Storage
1. Buka menu **Storage** di dashboard Supabase &rarr; klik **New Bucket**:
   - **Name:** `portal-unn`
   - **Public bucket:** Aktifkan (**ON**) agar gambar sampul berita/agenda dapat dimuat oleh pengunjung portal.
   - **File size limit:** `2 MB`, **Allowed MIME types:** `image/jpeg, image/png, image/webp`.
2. Buka **Project Settings &rarr; Storage &rarr; S3 Access Keys** &rarr; klik **New Access Key**, lalu salin `Access Key ID` dan `Secret Access Key`.

### B. Jalankan Migrasi dari Laptop ke PostgreSQL Supabase
Ubah sementara bagian database & storage pada berkas `.env` lokal Anda (berkas `.env` sudah aman di dalam `.gitignore`):

```env
DB_CONNECTION=pgsql
DB_HOST=aws-1-ap-southeast-1.pooler.supabase.com
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres.PROJECT_REF_ANDA
DB_PASSWORD="PASSWORD_DATABASE_SUPABASE_ANDA"
DB_SSLMODE=require
DB_EMULATE_PREPARES=false

FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=ACCESS_KEY_S3_SUPABASE
AWS_SECRET_ACCESS_KEY=SECRET_KEY_S3_SUPABASE
AWS_DEFAULT_REGION=ap-southeast-1
AWS_BUCKET=portal-unn
AWS_ENDPOINT=https://PROJECT_REF_ANDA.storage.supabase.co/storage/v1/s3
AWS_URL=https://PROJECT_REF_ANDA.supabase.co/storage/v1/object/public/portal-unn
AWS_USE_PATH_STYLE_ENDPOINT=true
```

Lalu jalankan perintah berikut di terminal pada folder `D:\UAS DESAIN WEB\portal-unn`:

```powershell
php artisan config:clear
php artisan db:show
php artisan migrate --seed
```

### C. Aktifkan RLS pada Seluruh Tabel
Buka **SQL Editor** di dashboard Supabase, tempel isi berkas `supabase/rls_and_lockdown.sql`, lalu klik **Run**.
- **Ambil Screenshot Bukti Tugas 11:**
  1. Tampilan **Table Editor** Supabase yang menampilkan tabel `academic_events`, `posts`, `study_programs`, `facilities`, `campus_profiles`, dan `users` berisi data seeder UNN.
  2. Tampilan terminal hasil `php artisan migrate --seed` ke PostgreSQL Supabase.

---

## 3. Tugas 12 — Push ke GitHub & Deploy ke Vercel Container Runtime

### A. Unggah Kode Bersih ke GitHub
Pastikan `.env` terproteksi sebelum melakukan `git push`:

```powershell
cd "D:\UAS DESAIN WEB\portal-unn"
git check-ignore -v .env
git status
git branch -M main
git remote add origin https://github.com/c030325006-cmyk/portal-unn-c030325006.git
git push -u origin main
```

### B. Deploy ke Vercel (Container Runtime — `Dockerfile.vercel`)
1. Buat `APP_KEY` produksi dengan `php artisan key:generate --show`.
2. Buka [https://vercel.com/new](https://vercel.com/new), impor repositori GitHub `portal-unn-c030325006`.
3. Pastikan `vercel.json` dan `Dockerfile.vercel` terdeteksi pada **Container Runtime**.
4. Isi **Environment Variables** berikut pada pengaturan proyek Vercel:

| Variabel | Nilai pada Vercel |
|---|---|
| `APP_NAME` | `Universitas Negeri Nusantara` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | `base64:...` *(hasil `php artisan key:generate --show`)* |
| `APP_URL` | `https://portal-unn-c030325006.vercel.app` |
| `DB_CONNECTION` | `pgsql` |
| `DB_HOST` | `aws-1-ap-southeast-1.pooler.supabase.com` |
| `DB_PORT` | `6543` *(Transaction Pooler)* |
| `DB_DATABASE` | `postgres` |
| `DB_USERNAME` | `postgres.PROJECT_REF_ANDA` |
| `DB_PASSWORD` | *(Password Database Supabase Anda — Secret)* |
| `DB_SSLMODE` | `require` |
| `DB_EMULATE_PREPARES` | `true` |
| `SESSION_DRIVER` | `database` |
| `CACHE_STORE` | `database` |
| `SESSION_SECURE_COOKIE` | `true` |
| `FILESYSTEM_DISK` | `s3` |
| `AWS_ACCESS_KEY_ID` | *(S3 Access Key ID Supabase)* |
| `AWS_SECRET_ACCESS_KEY` | *(S3 Secret Access Key Supabase)* |
| `AWS_DEFAULT_REGION` | `ap-southeast-1` |
| `AWS_BUCKET` | `portal-unn` |
| `AWS_ENDPOINT` | `https://PROJECT_REF_ANDA.storage.supabase.co/storage/v1/s3` |
| `AWS_URL` | `https://PROJECT_REF_ANDA.supabase.co/storage/v1/object/public/portal-unn` |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `true` |
| `ADMIN_EMAIL` | `admin@unn.ac.id` |
| `EDITOR_EMAIL` | `editor@unn.ac.id` |

5. Klik **Deploy**, lalu uji URL produksi Vercel:
   - `https://.../health` &rarr; memastikan status JSON `"status": "ok"`, `"database": "pgsql"`, `"storage": "s3"`.
   - `https://.../kalender-akademik?semester=Ganjil` &rarr; memastikan filter semester berfungsi online.
   - `https://.../login` &rarr; uji login Admin (unggah 1 gambar agenda ke Supabase Storage) dan uji login Editor (akses `/admin/users` menghasilkan `403`).
