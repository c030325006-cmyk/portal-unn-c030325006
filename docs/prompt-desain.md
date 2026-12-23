# Prompt Desain UI/UX Google Stitch
## Portal Resmi Universitas Negeri Nusantara (UNN)

Dokumen ini menyimpan seluruh prompt desain dan prompt revisi yang dijalankan pada **Google Stitch** serta diekspor melalui **MCP Stitch di Antigravity IDE** ke folder `design/` berdasarkan spesifikasi `docs/PRD.md`.

---

## 1. Prompt Desain Awal (Generasi Pertama)

### Prompt Utama — Beranda & Kalender Akademik Universitas Negeri Nusantara
> Rancang antarmuka web portal resmi perguruan tinggi negeri bernama **Universitas Negeri Nusantara (UNN)** berbahasa Indonesia dengan gaya akademik modern, berwibawa, bersih, dan terstruktur rapi untuk desktop (`1366 px`) dan mobile (`360 px`).
>
> **Identitas Visual & Sistem Desain:**
> - Palet warna: Deep Academic Navy `#0B2D5C` (warna primer institusi), Nusantara Royal Blue `#1D4ED8` (interaksi & aksen sekunder), Cendekia Gold/Amber `#D97706` & `#F59E0B` (lencana unggulan & CTA penting), latar bersih `#FFFFFF` dan `#F8FAFC`, serta teks utama `#0F172A`.
> - Tipografi: `Plus Jakarta Sans` untuk judul dan antarmuka modern yang tegas, dipadukan keterbacaan tinggi dan kontras warna WCAG AA.
> - Logo: Emblem perisai buku terbuka & bintang emas bertuliskan **UNN — Universitas Negeri Nusantara** dengan motto *"Unggul dalam Ilmu, Luhur dalam Budi"*.
>
> **Struktur Halaman Publik Beranda:**
> 1. **Topbar & Sticky Navbar:** Info kontak resmi kampus, email akademik, tautan cepat SIAKAD, logo UNN, menu navigasi (*Beranda, Profil, Program Studi, Kalender Akademik, Berita, Pengumuman, Fasilitas*), dan tombol *Portal Admin*.
> 2. **Hero Banner Utama:** Latar gedung rektorat modern dengan overlay navy gradien, badge *"Penerimaan & Tahun Akademik 2026/2027"*, judul utama *"Membangun Generasi Unggul, Riset Inovatif, dan Berdaya Saing Global"*, ringkasan kampus, statistik singkat (Fakultas, Program Studi Terakreditasi Unggul, Mahasiswa Aktif, Mitra Global), serta dua tombol CTA (*Jelajahi Program Studi* dan *Lihat Kalender Akademik*).
> 3. **Sambutan Rektor:** Kartu elegan dua kolom menampilkan foto Rektor *Prof. Dr. Ir. H. Hendra Wijaya, M.Eng.*, kutipan visi kepemimpinan kampus, dan tautan *Baca Profil & Visi-Misi*.
> 4. **Seksi Unggulan — Kalender Akademik dengan Filter Semester (Modul Khusus):** Panel interaktif menampilkan tab filter **Semua Semester**, **Semester Ganjil**, **Semester Genap**, dan **Semester Antara** beserta pilihan Tahun Akademik `2026/2027`, kartu timeline agenda akademik (*Masa KRS, Awal Perkuliahan, UTS, UAS, Wisuda*) lengkap dengan tanggal mulai–selesai, badge kategori, status (*Berlangsung / Akan Datang*), dan tombol *Buka Kalender Akademik Lengkap*.
> 5. **Visi & Misi Ringkas + Program Studi Unggulan:** Grid kartu program studi dengan badge jenjang (`S1`, `D4`, `S2`) dan akreditasi `Unggul`.
> 6. **Berita Kampus & Pengumuman Resmi:** Dua kolom proporsional—kiri berupa 3 kartu berita bergambar sampul, kanan berupa daftar pengumuman resmi bertanggal.
> 7. **Galeri Fasilitas Kampus & Footer 4 Kolom:** Grid fasilitas unggulan (*Perpustakaan Pusat Digital, Laboratorium Riset Terpadu, Auditorium Nusantara, Sport Center*) dan footer lengkap berisi alamat, navigasi, tautan Sistem Informasi, serta hak cipta.

### Prompt Layar Publik Modul Khusus — Halaman Kalender Akademik (`/kalender-akademik`)
> Rancang halaman publik khusus **Kalender Akademik Universitas Negeri Nusantara** berbahasa Indonesia yang konsisten dengan sistem desain Deep Academic Navy `#0B2D5C` dan Cendekia Gold `#D97706`.
> - Header halaman dengan breadcrumb *Beranda / Kalender Akademik*, judul *"Kalender Akademik Tahun Ajaran 2026/2027"*, dan ringkasan jumlah agenda aktif.
> - Bar kontrol filter yang menonjol: pill/tab **Filter Semester** (*Semua*, *Semester Ganjil*, *Semester Genap*, *Semester Antara*), dropdown *Tahun Akademik*, dropdown *Kategori Kegiatan* (*Registrasi & KRS, Perkuliahan, Ujian, Wisuda & Yudisium, Libur Akademik*), serta kotak pencarian kata kunci agenda.
> - Daftar kartu timeline kronologis agenda akademik yang menampilkan blok tanggal besar, judul kegiatan, badge semester (biru untuk Ganjil, emerald untuk Genap, amber untuk Antara), badge status waktu, lokasi/penyelenggara, deskripsi ringkas, dan tautan detail agenda beserta navigasi paginasi di bagian bawah.

### Prompt Layar Panel Internal — Login & Dashboard CRUD Admin Kalender Akademik
> Rancang halaman **Login Portal Admin** (tanpa registrasi publik) dan **Dashboard Admin & Kelola Kalender Akademik** untuk Universitas Negeri Nusantara.
> - Sidebar kiri berwarna Deep Academic Navy `#0B2D5C` menampilkan identitas UNN, badge peran pengguna (`Administrator` / `Editor`), dan menu: *Dashboard*, *Kalender Akademik*, *Berita & Pengumuman*, *Program Studi*, *Fasilitas*, *Profil & Beranda*, serta *Manajemen Pengguna* (dengan indikator khusus role Admin).
> - Area konten utama menampilkan 4 kartu metrik ringkas (Total Agenda Akademik, Berita Terbit, Program Studi Aktif, Total Pengguna), diikuti tabel CRUD **Kelola Kalender Akademik (`academic_events`)** lengkap dengan filter semester, tombol *+ Tambah Agenda Akademik*, badge semester, rentang tanggal, status publikasi, serta tombol aksi *Ubah* dan *Hapus*.

---

## 2. Daftar Revisi Desain di Google Stitch (Minimal 2 Kali Revisi — Tugas 4)

### Revisi 1 — Penajaman UX Filter Semester & Indikator Status Waktu Kalender Akademik
> **Prompt Revisi 1:**
> Revisi desain seksi dan halaman Kalender Akademik Universitas Negeri Nusantara: tambahkan kartu ringkasan jumlah agenda per semester (Semester Ganjil, Semester Genap, Semester Antara) di atas bar filter, perjelas kontras warna badge tiap semester serta badge status waktu (*Sedang Berlangsung* berwarna hijau, *Akan Datang* berwarna biru, *Selesai* berwarna abu-abu), dan pastikan bar filter semester mudah disentuh (touch-friendly) serta tersusun vertikal rapi pada tampilan mobile `360 px`.

### Revisi 2 — Konsistensi Emblem Identitas UNN, Hierarki Tipografi, & Kejelasan Hak Akses Role pada Panel Admin
> **Prompt Revisi 2:**
> Revisi konsistensi antarmuka Beranda dan Dashboard Admin Universitas Negeri Nusantara: seragamkan header emblem **UNN (Universitas Negeri Nusantara)** dengan aksen garis emas `#D97706`, tambahkan penanda akses berbasis peran pada sidebar Dashboard Admin (pisahkan grup menu *Konten Akademik* untuk Admin & Editor dari grup menu *Administrasi Sistem — Khusus Admin*), serta tambahkan pratinjau form unggah gambar sampul dan validasi rentang tanggal mulai–selesai pada tampilan pengelolaan Kalender Akademik.
