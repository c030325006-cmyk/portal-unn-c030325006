<?php

namespace Database\Seeders;

use App\Models\AcademicEvent;
use App\Models\CampusProfile;
use App\Models\Facility;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = null;
        $editor = null;

        $adminEmail = config('unn.admin_email');
        $adminPassword = config('unn.admin_password');

        if (filled($adminEmail) && filled($adminPassword)) {
            $admin = User::updateOrCreate(
                ['email' => mb_strtolower(trim((string) $adminEmail))],
                [
                    'name' => 'Ahmad Nabil (Administrator UNN)',
                    'password' => (string) $adminPassword,
                    'role' => User::ROLE_ADMIN,
                    'is_active' => true,
                ]
            );
        }

        $editorEmail = config('unn.editor_email');
        $editorPassword = config('unn.editor_password');

        if (filled($editorEmail) && filled($editorPassword)) {
            $editor = User::updateOrCreate(
                ['email' => mb_strtolower(trim((string) $editorEmail))],
                [
                    'name' => 'Tim Humas & Akademik (Editor UNN)',
                    'password' => (string) $editorPassword,
                    'role' => User::ROLE_EDITOR,
                    'is_active' => true,
                ]
            );
        }

        $this->seedCampusProfiles();
        $this->seedStudyPrograms();
        $this->seedFacilities();
        $this->seedPosts($admin, $editor);
        $this->seedAcademicEvents($admin, $editor);
    }

    private function seedCampusProfiles(): void
    {
        $items = [
            [
                'section' => 'hero',
                'key_name' => 'hero-utama-2026',
                'title' => 'Membangun Generasi Unggul, Riset Inovatif, dan Berdaya Saing Global',
                'subtitle' => 'Universitas Negeri Nusantara (UNN) menyelenggarakan pendidikan tinggi berkualitas, riset terapan strategis, dan pengabdian masyarakat berkelanjutan bagi kemajuan Indonesia.',
                'content' => 'Tahun Akademik 2026/2027',
                'image_path' => '/images/hero-rektorat.svg',
                'button_text' => 'Jelajahi Program Studi',
                'button_url' => '/program-studi',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'section' => 'hero',
                'key_name' => 'hero-kalender-2026',
                'title' => 'Jadwal Resmi Kalender Akademik Tahun Ajaran 2026/2027 Kini Tersedia',
                'subtitle' => 'Pantau jadwal pengisian KRS, masa perkuliahan, UTS, UAS, hingga sidang yudisium dan wisuda secara terpadu untuk Semester Ganjil, Genap, dan Antara.',
                'content' => 'Layanan Akademik Terpadu',
                'image_path' => '/images/calendar-event.svg',
                'button_text' => 'Buka Kalender Akademik',
                'button_url' => '/kalender-akademik',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'section' => 'rector_welcome',
                'key_name' => 'sambutan-rektor-unn',
                'title' => 'Menyongsong Masa Depan Pendidikan Tinggi yang Adaptif, Inklusif, dan Berdampak Nyata',
                'subtitle' => 'Sambutan Resmi Rektor Universitas Negeri Nusantara',
                'content' => "Selamat datang di portal resmi Universitas Negeri Nusantara (UNN). Sebagai perguruan tinggi negeri yang menjunjung tinggi integritas ilmiah dan nilai kebangsaan, kami berkomitmen menghadirkan ekosistem pembelajaran modern yang memadukan penguasaan sains, teknologi digital, dan kearifan lokal Nusantara.\n\nMelalui kolaborasi erat antara dosen peneliti, mahasiswa, mitra industri, dan masyarakat, UNN terus mencetak lulusan unggul yang tidak hanya cakap secara akademik, tetapi juga memiliki kepemimpinan beretika serta kepekaan sosial untuk menjawab tantangan zaman.",
                'person_name' => 'Prof. Dr. Ir. H. Hendra Wijaya, M.Eng., IPU.',
                'person_role' => 'Rektor Universitas Negeri Nusantara',
                'image_path' => '/images/rektor-portrait.svg',
                'button_text' => 'Baca Profil & Visi-Misi',
                'button_url' => '/profil',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'section' => 'about',
                'key_name' => 'sejarah-kampus-unn',
                'title' => 'Tentang Universitas Negeri Nusantara',
                'subtitle' => 'Unggul dalam Ilmu, Luhur dalam Budi',
                'content' => 'Universitas Negeri Nusantara (UNN) merupakan perguruan tinggi negeri komprehensif yang menyelenggarakan program vokasi, sarjana, dan pascasarjana lintas disiplin ilmu teknik, teknologi informasi, ekonomi, pendidikan, kesehatan, dan hukum. Didukung fasilitas riset modern serta tata kelola berbasis digital, UNN aktif mendorong inovasi yang memberikan manfaat langsung bagi pembangunan daerah dan nasional.',
                'image_path' => '/images/hero-rektorat.svg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'section' => 'vision',
                'key_name' => 'visi-utama-unn',
                'title' => 'Visi Universitas Negeri Nusantara 2025–2035',
                'subtitle' => 'Arah Strategis Institusi',
                'content' => 'Menjadi universitas negeri unggul berkelas internasional dalam pengembangan ilmu pengetahuan, teknologi, dan inovasi berkelanjutan yang berlandaskan karakter luhur budaya Nusantara.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'section' => 'mission',
                'key_name' => 'misi-1-pendidikan',
                'title' => 'Pendidikan Tinggi Berkualitas & Inklusif',
                'content' => 'Menyelenggarakan pendidikan akademik, vokasi, dan profesi yang bermutu tinggi, adaptif terhadap transformasi digital, serta berorientasi pada pembentukan karakter unggul.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'section' => 'mission',
                'key_name' => 'misi-2-riset',
                'title' => 'Riset Terapan & Publikasi Bereputasi',
                'content' => 'Mengembangkan penelitian inovatif lintas disiplin yang berkontribusi terhadap pemecahan masalah strategis bangsa serta diakui di tingkat nasional dan internasional.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'section' => 'mission',
                'key_name' => 'misi-3-pengabdian',
                'title' => 'Pengabdian & Hilirisasi Inovasi Masyarakat',
                'content' => 'Menerapkan hasil riset dan teknologi tepat guna untuk memberdayakan masyarakat, UMKM, serta memperkuat kemitraan dengan pemerintah dan dunia industri.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'section' => 'mission',
                'key_name' => 'misi-4-tatakelola',
                'title' => 'Tata Kelola Kampus Digital yang Transparan',
                'content' => 'Mewujudkan tata kelola perguruan tinggi yang akuntabel, transparan, berkelanjutan, dan terintegrasi melalui layanan akademik berbasis sistem informasi.',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'section' => 'contact',
                'key_name' => 'contact-address',
                'title' => 'Alamat Kampus Terpadu',
                'content' => 'Jl. Lingkar Akademik Nusantara No. 1, Kampus Terpadu UNN, Banjarbaru 70714, Indonesia',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'section' => 'contact',
                'key_name' => 'contact-phone',
                'title' => 'Telepon & Layanan Akademik',
                'content' => '(0511) 4780-100 / Humas: 0811-5000-206',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'section' => 'contact',
                'key_name' => 'contact-email',
                'title' => 'Email Resmi',
                'content' => 'akademik@unn.ac.id',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'section' => 'system_link',
                'key_name' => 'sys-siakad',
                'title' => 'Portal SIAKAD Terpadu',
                'subtitle' => 'Kartu Rencana Studi, KHS, & Presensi Kuliah',
                'button_url' => '/kalender-akademik',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'section' => 'system_link',
                'key_name' => 'sys-elearning',
                'title' => 'LMS E-Learning Nusantara',
                'subtitle' => 'Pembelajaran Daring & Modul Perkuliahan',
                'button_url' => '/program-studi',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'section' => 'system_link',
                'key_name' => 'sys-pmb',
                'title' => 'Penerimaan Mahasiswa Baru (PMB)',
                'subtitle' => 'Informasi Jalur SNBP, SNBT, & Mandiri UNN',
                'button_url' => '/pengumuman',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'section' => 'system_link',
                'key_name' => 'sys-repo',
                'title' => 'Repository & E-Journal UNN',
                'subtitle' => 'Publikasi Ilmiah Dosen & Tugas Akhir Mahasiswa',
                'button_url' => '/berita',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            CampusProfile::updateOrCreate(['key_name' => $item['key_name']], $item);
        }
    }

    private function seedStudyPrograms(): void
    {
        $programs = [
            [
                'name' => 'Teknik Informatika',
                'slug' => 'teknik-informatika',
                'degree_level' => 'S1',
                'faculty' => 'Fakultas Teknik & Ilmu Komputer',
                'accreditation' => 'Unggul',
                'head_of_program' => 'Dr. Eng. Arif Rahman Hakim, S.Kom., M.Cs.',
                'quota' => 180,
                'description' => 'Program Studi S1 Teknik Informatika berfokus pada rekayasa perangkat lunak modern, kecerdasan buatan (AI), komputasi awan, keamanan siber, dan pengembangan sistem terdistribusi yang relevan dengan kebutuhan industri teknologi.',
                'career_prospects' => 'Software Engineer, AI/ML Engineer, Cloud Architect, Cybersecurity Analyst, Data Engineer, Tech Entrepreneur.',
                'image_path' => '/images/prodi-banner.svg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Sistem Informasi',
                'slug' => 'sistem-informasi',
                'degree_level' => 'S1',
                'faculty' => 'Fakultas Teknik & Ilmu Komputer',
                'accreditation' => 'Unggul',
                'head_of_program' => 'Dr. Rina Kusumawardhani, S.T., M.MSI.',
                'quota' => 150,
                'description' => 'Mempelajari integrasi proses bisnis organisasi dengan solusi teknologi informasi, tata kelola IT enterprise, analisis data bisnis, serta audit sistem informasi pada sektor publik maupun korporasi.',
                'career_prospects' => 'Business Analyst, IT Project Manager, ERP Consultant, System Analyst, Product Manager, UI/UX Researcher.',
                'image_path' => '/images/prodi-banner.svg',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Teknologi Rekayasa Perangkat Lunak',
                'slug' => 'teknologi-rekayasa-perangkat-lunak',
                'degree_level' => 'D4',
                'faculty' => 'Fakultas Vokasi Terapan',
                'accreditation' => 'Unggul',
                'head_of_program' => 'Ir. Muhammad Fajar Siddiq, M.T.',
                'quota' => 120,
                'description' => 'Program Sarjana Terapan (D4) dengan porsi praktik laboratorium dan proyek industri mencapai 65%, menyiapkan lulusan siap kerja dalam pengembangan aplikasi web, mobile, dan DevOps.',
                'career_prospects' => 'Full-Stack Web Developer, Mobile App Developer, DevOps Engineer, QA Automation Engineer.',
                'image_path' => '/images/prodi-banner.svg',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Manajemen & Bisnis Digital',
                'slug' => 'manajemen-dan-bisnis-digital',
                'degree_level' => 'S1',
                'faculty' => 'Fakultas Ekonomi & Bisnis',
                'accreditation' => 'Unggul',
                'head_of_program' => 'Dr. Hj. Siti Nurhaliza Putri, S.E., M.M.',
                'quota' => 200,
                'description' => 'Mengembangkan kompetensi kepemimpinan manajerial, keuangan korporat, pemasaran digital berbasis data, serta inovasi model bisnis berkelanjutan di era ekonomi digital.',
                'career_prospects' => 'Digital Business Strategist, Financial Analyst, Brand Manager, Business Development Lead, Wirausaha.',
                'image_path' => '/images/prodi-banner.svg',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Teknik Sipil & Infrastruktur Berkelanjutan',
                'slug' => 'teknik-sipil-dan-infrastruktur-berkelanjutan',
                'degree_level' => 'S1',
                'faculty' => 'Fakultas Teknik & Ilmu Komputer',
                'accreditation' => 'Baik Sekali',
                'head_of_program' => 'Dr. Ir. Bambang Suryono, M.Eng.',
                'quota' => 140,
                'description' => 'Berfokus pada perancangan struktur bangunan tahan gempa, rekayasa transportasi cerdas, manajemen konstruksi berbasis BIM, serta pengelolaan sumber daya air ramah lingkungan.',
                'career_prospects' => 'Structural Engineer, Construction Project Manager, BIM Specialist, Konsultan Infrastruktur Publik.',
                'image_path' => '/images/prodi-banner.svg',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Magister Ilmu Komputer',
                'slug' => 'magister-ilmu-komputer',
                'degree_level' => 'S2',
                'faculty' => 'Sekolah Pascasarjana',
                'accreditation' => 'Unggul',
                'head_of_program' => 'Prof. Dr. Eko Prasetyo Wibowo, M.Kom.',
                'quota' => 60,
                'description' => 'Program pascasarjana berbasis riset mendalam pada bidang sains data, pengolahan bahasa alami, visi komputer, dan arsitektur perangkat lunak skala besar.',
                'career_prospects' => 'Peneliti Utama, Dosen Perguruan Tinggi, Chief Technology Officer (CTO), Principal Data Scientist.',
                'image_path' => '/images/prodi-banner.svg',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::updateOrCreate(['slug' => $program['slug']], $program);
        }
    }

    private function seedFacilities(): void
    {
        $facilities = [
            [
                'name' => 'Perpustakaan Pusat Digital Nusantara',
                'slug' => 'perpustakaan-pusat-digital-nusantara',
                'category' => 'Akademik & Literasi',
                'location' => 'Gedung Cendekia Lt. 1–4, Kampus Utama',
                'capacity' => '1.200 Pengunjung',
                'description' => 'Dilengkapi lebih dari 145.000 koleksi buku cetak, akses jurnal internasional bereputasi, ruang diskusi kolaboratif kedap suara, serta layanan peminjaman mandiri berbasis RFID.',
                'image_path' => '/images/facility-campus.svg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Laboratorium Riset Terpadu & AI Supercomputing',
                'slug' => 'laboratorium-riset-terpadu-dan-ai-supercomputing',
                'category' => 'Laboratorium & Riset',
                'location' => 'Gedung Sains & Teknologi Lt. 3',
                'capacity' => '160 Workstation GPU',
                'description' => 'Fasilitas komputasi kinerja tinggi untuk praktikum pemrograman web, kecerdasan buatan, keamanan jaringan, pengujian perangkat lunak otomatis, dan riset kolaboratif.',
                'image_path' => '/images/news-riset.svg',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Auditorium Agung Nusantara',
                'slug' => 'auditorium-agung-nusantara',
                'category' => 'Konferensi & Seremonial',
                'location' => 'Kompleks Rektorat Sayap Timur',
                'capacity' => '2.500 Kursi',
                'description' => 'Gedung serbaguna berstandar akustik internasional yang digunakan untuk penyelenggaraan sidang terbuka senat, wisuda lulusan, konferensi ilmiah, dan kuliah umum.',
                'image_path' => '/images/news-wisuda.svg',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Pusat Olahraga & Gelanggang Mahasiswa',
                'slug' => 'pusat-olahraga-dan-gelanggang-mahasiswa',
                'category' => 'Kemahasiswaan & Olahraga',
                'location' => 'Zona Selatan Kampus Terpadu',
                'capacity' => '800 Atlet & Mahasiswa',
                'description' => 'Menyediakan lapangan indoor futsal dan bola basket, lintasan atletik standar nasional, pusat kebugaran, serta sekretariat Unit Kegiatan Mahasiswa (UKM).',
                'image_path' => '/images/facility-campus.svg',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Klinik Kesehatan Pratama Sivitas UNN',
                'slug' => 'klinik-kesehatan-pratama-sivitas-unn',
                'category' => 'Layanan Kesehatan',
                'location' => 'Jl. Gerbang Barat Kampus UNN',
                'capacity' => 'Layanan Senin–Sabtu',
                'description' => 'Memberikan pelayanan pemeriksaan kesehatan dasar, konsultasi gizi, layanan darurat kampus, dan dukungan konseling psikologi bagi seluruh mahasiswa dan pegawai.',
                'image_path' => '/images/facility-campus.svg',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Asrama Mahasiswa Nusantara Residence',
                'slug' => 'asrama-mahasiswa-nusantara-residence',
                'category' => 'Hunian Mahasiswa',
                'location' => 'Zona Timur Kampus Terpadu',
                'capacity' => '950 Kamar Hunian',
                'description' => 'Hunian nyaman dan aman bagi mahasiswa baru dari luar daerah maupun penerima beasiswa, dilengkapi akses Wi-Fi kampus 24 jam, ruang belajar bersama, dan kantin sehat.',
                'image_path' => '/images/hero-rektorat.svg',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(['slug' => $facility['slug']], $facility);
        }
    }

    private function seedPosts(?User $admin, ?User $editor): void
    {
        $posts = [
            [
                'user_id' => $admin?->id,
                'type' => Post::TYPE_NEWS,
                'title' => 'Tim Mahasiswa UNN Raih Medali Emas Inovasi Aplikasi Kota Cerdas Nasional 2026',
                'slug' => 'tim-mahasiswa-unn-raih-medali-emas-inovasi-aplikasi-kota-cerdas-nasional-2026',
                'category' => 'Prestasi Mahasiswa',
                'excerpt' => 'Delegasi Fakultas Teknik dan Ilmu Komputer UNN berhasil meraih juara pertama berkat platform pemantauan energi kampus rendah emisi berbasis IoT dan AI.',
                'content' => "Tim kolaborasi mahasiswa Program Studi Teknik Informatika dan Sistem Informasi Universitas Negeri Nusantara (UNN) kembali mengharumkan nama kampus di kancah nasional dengan meraih Medali Emas pada Kompetisi Inovasi Kota Cerdas Indonesia 2026.\n\nKarya yang diusung berupa sistem manajemen efisiensi energi gedung perkuliahan real-time yang mampu menekan konsumsi daya listrik hingga 24 persen. Rektor UNN menyampaikan apresiasi tinggi serta memastikan proyek tersebut akan diimplementasikan secara bertahap pada gedung laboratorium kampus mulai semester depan.",
                'image_path' => '/images/news-riset.svg',
                'is_featured' => true,
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'user_id' => $editor?->id,
                'type' => Post::TYPE_NEWS,
                'title' => 'UNN Resmikan Pusat Riset Transformasi Digital dan Keamanan Siber Nusantara',
                'slug' => 'unn-resmikan-pusat-riset-transformasi-digital-dan-keamanan-siber-nusantara',
                'category' => 'Riset & Inovasi',
                'excerpt' => 'Pusat riset baru ini memfasilitasi kolaborasi dosen, mahasiswa pascasarjana, dan instansi pemerintah daerah dalam penguatan infrastruktur perangkat lunak aman.',
                'content' => "Universitas Negeri Nusantara meresmikan Pusat Riset Transformasi Digital dan Keamanan Siber yang berlokasi di Gedung Sains dan Teknologi Lantai 3. Fasilitas ini didukung klaster server komputasi modern serta ruang simulasi pengujian penetrasi aplikasi web.\n\nKehadiran pusat riset ini diharapkan mempercepat hilirisasi penelitian sivitas akademika sekaligus mendukung kurikulum berbasis proyek nyata bagi mahasiswa sarjana dan sarjana terapan.",
                'image_path' => '/images/hero-rektorat.svg',
                'is_featured' => true,
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'user_id' => $admin?->id,
                'type' => Post::TYPE_NEWS,
                'title' => 'Sidang Terbuka Senat UNN Kukuhkan 1.420 Wisudawan Periode Semester Ganjil',
                'slug' => 'sidang-terbuka-senat-unn-kukuhkan-1420-wisudawan-periode-semester-ganjil',
                'category' => 'Akademik',
                'excerpt' => 'Sebanyak 68 persen lulusan berhasil meraih predikat pujian dengan masa studi rata-rata di bawah empat tahun.',
                'content' => "Suasana khidmat menyelimuti Auditorium Agung Nusantara saat digelarnya Sidang Terbuka Senat Universitas Negeri Nusantara dalam rangka Wisuda Program Diploma, Sarjana, dan Magister. Pada periode ini, UNN mengukuhkan sebanyak 1.420 lulusan dari seluruh fakultas.\n\nDalam pidato ilmiahnya, Rektor UNN berpesan agar para wisudawan terus menjaga integritas, semangat belajar sepanjang hayat, dan kontribusi nyata di tengah masyarakat.",
                'image_path' => '/images/news-wisuda.svg',
                'is_featured' => false,
                'is_published' => true,
                'published_at' => now()->subDays(9),
            ],
            [
                'user_id' => $editor?->id,
                'type' => Post::TYPE_NEWS,
                'title' => 'Kuliah Umum Internasional Bahas Etika Kecerdasan Buatan di Perguruan Tinggi',
                'slug' => 'kuliah-umum-internasional-bahas-etika-kecerdasan-buatan-di-perguruan-tinggi',
                'category' => 'Kerja Sama Global',
                'excerpt' => 'Ratusan mahasiswa dan dosen mengikuti diskusi interaktif mengenai pemanfaatan AI secara bertanggung jawab dalam penulisan karya ilmiah dan rekayasa perangkat lunak.',
                'content' => "Biro Kerja Sama Internasional Universitas Negeri Nusantara menyelenggarakan kuliah umum bertajuk Etika dan Tata Kelola Kecerdasan Buatan dalam Pendidikan Tinggi Modern. Kegiatan ini menghadirkan pakar rekayasa perangkat lunak dari universitas mitra di Asia Tenggara.\n\nPeserta mendiskusikan pentingnya pemahaman fundamental algoritma dan verifikasi kritis agar teknologi AI menjadi akselerator pembelajaran tanpa mengurangi orisinalitas akademik.",
                'image_path' => '/images/prodi-banner.svg',
                'is_featured' => false,
                'is_published' => true,
                'published_at' => now()->subDays(14),
            ],
            [
                'user_id' => $admin?->id,
                'type' => Post::TYPE_ANNOUNCEMENT,
                'title' => 'Edaran Resmi Jadwal Ujian Akhir Semester (UAS) Ganjil TA 2026/2027',
                'slug' => 'edaran-resmi-jadwal-ujian-akhir-semester-uas-ganjil-ta-2026-2027',
                'category' => 'Akademik',
                'excerpt' => 'Seluruh mahasiswa wajib mencetak Kartu Peserta Ujian melalui Portal SIAKAD dan memastikan kehadiran perkuliahan minimal 75 persen.',
                'content' => "Diumumkan kepada seluruh mahasiswa program Diploma, Sarjana, dan Pascasarjana Universitas Negeri Nusantara bahwa pelaksanaan Ujian Akhir Semester (UAS) Ganjil Tahun Akademik 2026/2027 dijadwalkan berlangsung sesuai Kalender Akademik resmi.\n\nMahasiswa diimbau memeriksa jadwal mata kuliah masing-masing pada Portal SIAKAD, menyelesaikan administrasi akademik, serta mematuhi tata tertib ujian yang berlaku di lingkungan fakultas.",
                'image_path' => '/images/calendar-event.svg',
                'is_featured' => true,
                'is_published' => true,
                'published_at' => now()->subDays(1),
                'expires_at' => now()->addMonths(3)->toDateString(),
            ],
            [
                'user_id' => $editor?->id,
                'type' => Post::TYPE_ANNOUNCEMENT,
                'title' => 'Pembukaan Pendaftaran Beasiswa Unggulan Cendekia Nusantara Semester Genap',
                'slug' => 'pembukaan-pendaftaran-beasiswa-unggulan-cendekia-nusantara-semester-genap',
                'category' => 'Kemahasiswaan',
                'excerpt' => 'Program bantuan biaya pendidikan dan tunjangan riset tugas akhir bagi mahasiswa aktif semester 4 hingga semester 7 berprestasi.',
                'content' => "Direktorat Kemahasiswaan dan Alumni Universitas Negeri Nusantara membuka pendaftaran Beasiswa Unggulan Cendekia Nusantara untuk periode Semester Genap Tahun Akademik 2026/2027.\n\nBerkas persyaratan meliputi transkrip nilai terakhir (IPK minimal 3,40), surat rekomendasi ketua program studi, serta portofolio prestasi akademik atau organisasi yang diunggah melalui portal kemahasiswaan sebelum batas penutupan.",
                'image_path' => '/images/prodi-banner.svg',
                'is_featured' => true,
                'is_published' => true,
                'published_at' => now()->subDays(3),
                'expires_at' => now()->addMonths(4)->toDateString(),
            ],
            [
                'user_id' => $admin?->id,
                'type' => Post::TYPE_ANNOUNCEMENT,
                'title' => 'Jadwal Pembayaran UKT & Pengisian KRS Semester Genap TA 2026/2027',
                'slug' => 'jadwal-pembayaran-ukt-dan-pengisian-krs-semester-genap-ta-2026-2027',
                'category' => 'Registrasi',
                'excerpt' => 'Pembayaran Uang Kuliah Tunggal dan konsultasi Dosen Pembimbing Akademik dilaksanakan secara daring sebelum masa perkuliahan dimulai.',
                'content' => "Berdasarkan keputusan Wakil Rektor Bidang Akademik, masa registrasi administrasi pembayaran UKT dan pengisian Kartu Rencana Studi (KRS) Semester Genap TA 2026/2027 dibuka pada tanggal 18 Januari hingga 5 Februari 2027.\n\nMahasiswa yang berencana mengajukan cuti akademik wajib menyelesaikan permohonan resmi melalui fakultas paling lambat sebelum penutupan masa KRS.",
                'image_path' => '/images/calendar-event.svg',
                'is_featured' => false,
                'is_published' => true,
                'published_at' => now()->subDays(4),
                'expires_at' => now()->addMonths(5)->toDateString(),
            ],
            [
                'user_id' => $editor?->id,
                'type' => Post::TYPE_ANNOUNCEMENT,
                'title' => 'Layanan Operasional Perpustakaan Pusat Selama Masa Libur Akhir Semester',
                'slug' => 'layanan-operasional-perpustakaan-pusat-selama-masa-libur-akhir-semester',
                'category' => 'Layanan Kampus',
                'excerpt' => 'Akses koleksi e-book dan e-journal tetap beroperasi 24 jam penuh, sementara layanan ruang baca menyesuaikan jam operasional.',
                'content' => "Selama periode libur pergantian semester dan jeda akademik, Perpustakaan Pusat Digital Nusantara tetap melayani pengembalian buku mandiri serta akses penuh repositori digital 24 jam.\n\nJam buka ruang baca fisik disesuaikan menjadi pukul 08.00 hingga 15.30 WITA pada hari kerja Senin sampai Jumat.",
                'image_path' => '/images/facility-campus.svg',
                'is_featured' => false,
                'is_published' => true,
                'published_at' => now()->subDays(6),
                'expires_at' => now()->addMonths(2)->toDateString(),
            ],
        ];

        foreach ($posts as $post) {
            Post::updateOrCreate(['slug' => $post['slug']], $post);
        }
    }

    private function seedAcademicEvents(?User $admin, ?User $editor): void
    {
        $events = [
            // SEMESTER GANJIL 2026/2027
            [
                'created_by' => $admin?->id,
                'title' => 'Pembayaran UKT & Pengisian KRS Semester Ganjil 2026/2027',
                'slug' => 'pembayaran-ukt-dan-pengisian-krs-semester-ganjil-2026-2027',
                'academic_year' => '2026/2027',
                'semester' => 'Ganjil',
                'category' => 'Registrasi & KRS',
                'start_date' => '2026-08-10',
                'end_date' => '2026-08-22',
                'location' => 'Portal SIAKAD UNN & Fakultas Masing-Masing',
                'organizer' => 'Biro Administrasi Akademik & Kemahasiswaan (BAAK)',
                'description' => 'Periode pembayaran Uang Kuliah Tunggal (UKT), pengisian Kartu Rencana Studi (KRS) secara daring melalui SIAKAD, serta validasi rencana mata kuliah bersama Dosen Pembimbing Akademik.',
                'image_path' => '/images/calendar-event.svg',
                'is_highlight' => true,
                'is_published' => true,
                'sort_order' => 1,
            ],
            [
                'created_by' => $editor?->id,
                'title' => 'Pengenalan Kehidupan Kampus bagi Mahasiswa Baru (PKKMB) UNN 2026',
                'slug' => 'pkkmb-mahasiswa-baru-unn-2026',
                'academic_year' => '2026/2027',
                'semester' => 'Ganjil',
                'category' => 'Kemahasiswaan',
                'start_date' => '2026-08-25',
                'end_date' => '2026-08-28',
                'location' => 'Auditorium Agung Nusantara & Lapangan Rektorat',
                'organizer' => 'Direktorat Kemahasiswaan UNN',
                'description' => 'Kegiatan orientasi akademik, pengenalan tata nilai kebangsaan, pengenalan organisasi kemahasiswaan, serta literasi layanan digital kampus bagi seluruh mahasiswa baru angkatan 2026.',
                'image_path' => '/images/hero-rektorat.svg',
                'is_highlight' => false,
                'is_published' => true,
                'sort_order' => 2,
            ],
            [
                'created_by' => $admin?->id,
                'title' => 'Masa Perkuliahan Aktif Paruh Pertama Semester Ganjil',
                'slug' => 'masa-perkuliahan-aktif-paruh-pertama-semester-ganjil-2026',
                'academic_year' => '2026/2027',
                'semester' => 'Ganjil',
                'category' => 'Perkuliahan',
                'start_date' => '2026-09-01',
                'end_date' => '2026-10-16',
                'location' => 'Seluruh Ruang Kuliah & Laboratorium Fakultas UNN',
                'organizer' => 'Wakil Rektor Bidang Akademik',
                'description' => 'Pelaksanaan tatap muka perkuliahan minggu ke-1 sampai minggu ke-7, praktikum laboratorium, serta masa perubahan Kartu Rencana Studi (KPRS) pada dua pekan pertama.',
                'image_path' => '/images/calendar-event.svg',
                'is_highlight' => true,
                'is_published' => true,
                'sort_order' => 3,
            ],
            [
                'created_by' => $admin?->id,
                'title' => 'Ujian Tengah Semester (UTS) Ganjil TA 2026/2027',
                'slug' => 'ujian-tengah-semester-uts-ganjil-ta-2026-2027',
                'academic_year' => '2026/2027',
                'semester' => 'Ganjil',
                'category' => 'Ujian',
                'start_date' => '2026-10-19',
                'end_date' => '2026-10-30',
                'location' => 'Gedung Perkuliahan & Ruang CBT Fakultas',
                'organizer' => 'Panitia Ujian Fakultas UNN',
                'description' => 'Evaluasi capaian pembelajaran tengah semester untuk seluruh program studi Diploma, Sarjana, dan Pascasarjana baik melalui ujian tertulis, CBT, maupun presentasi proyek.',
                'image_path' => '/images/calendar-event.svg',
                'is_highlight' => true,
                'is_published' => true,
                'sort_order' => 4,
            ],
            [
                'created_by' => $admin?->id,
                'title' => 'Ujian Akhir Semester (UAS) & Proyek Akhir Mata Kuliah Semester Ganjil',
                'slug' => 'ujian-akhir-semester-uas-semester-ganjil-2026-2027',
                'academic_year' => '2026/2027',
                'semester' => 'Ganjil',
                'category' => 'Ujian',
                'start_date' => '2026-12-14',
                'end_date' => '2026-12-29',
                'location' => 'Ruang Ujian Fakultas & LMS E-Learning Nusantara',
                'organizer' => 'Biro Administrasi Akademik & Fakultas',
                'description' => 'Pelaksanaan Ujian Akhir Semester (UAS) Ganjil serta pengumpulan dan demo proyek akhir mata kuliah praktikum bagi seluruh mahasiswa aktif.',
                'image_path' => '/images/calendar-event.svg',
                'is_highlight' => true,
                'is_published' => true,
                'sort_order' => 5,
            ],
            [
                'created_by' => $editor?->id,
                'title' => 'Libur Akhir Semester Ganjil & Jeda Tahun Baru',
                'slug' => 'libur-akhir-semester-ganjil-dan-jeda-tahun-baru-2027',
                'academic_year' => '2026/2027',
                'semester' => 'Ganjil',
                'category' => 'Libur Akademik',
                'start_date' => '2026-12-30',
                'end_date' => '2027-01-16',
                'location' => 'Lingkungan Universitas Negeri Nusantara',
                'organizer' => 'Rektorat UNN',
                'description' => 'Masa libur perkuliahan akhir Semester Ganjil bersamaan dengan batas penginputan nilai akhir mata kuliah ke SIAKAD oleh dosen pengampu.',
                'image_path' => '/images/calendar-event.svg',
                'is_highlight' => false,
                'is_published' => true,
                'sort_order' => 6,
            ],

            // SEMESTER GENAP 2026/2027
            [
                'created_by' => $admin?->id,
                'title' => 'Registrasi UKT & Pengisian KRS Semester Genap 2026/2027',
                'slug' => 'registrasi-ukt-dan-pengisian-krs-semester-genap-2026-2027',
                'academic_year' => '2026/2027',
                'semester' => 'Genap',
                'category' => 'Registrasi & KRS',
                'start_date' => '2027-01-18',
                'end_date' => '2027-02-05',
                'location' => 'Portal SIAKAD Terpadu UNN',
                'organizer' => 'Biro Administrasi Akademik & Keuangan',
                'description' => 'Pembayaran UKT Semester Genap, konsultasi evaluasi studi bersama Dosen Pembimbing Akademik, dan pengesahan Kartu Rencana Studi secara daring.',
                'image_path' => '/images/calendar-event.svg',
                'is_highlight' => true,
                'is_published' => true,
                'sort_order' => 7,
            ],
            [
                'created_by' => $admin?->id,
                'title' => 'Awal Perkuliahan Efektif Semester Genap TA 2026/2027',
                'slug' => 'awal-perkuliahan-efektif-semester-genap-ta-2026-2027',
                'academic_year' => '2026/2027',
                'semester' => 'Genap',
                'category' => 'Perkuliahan',
                'start_date' => '2027-02-08',
                'end_date' => '2027-03-26',
                'location' => 'Seluruh Fakultas & Sekolah Pascasarjana UNN',
                'organizer' => 'Wakil Rektor Bidang Akademik',
                'description' => 'Dimulainya kegiatan perkuliahan tatap muka, praktikum terstruktur, dan pembimbingan tugas akhir/skripsi untuk periode Semester Genap.',
                'image_path' => '/images/calendar-event.svg',
                'is_highlight' => true,
                'is_published' => true,
                'sort_order' => 8,
            ],
            [
                'created_by' => $editor?->id,
                'title' => 'Ujian Tengah Semester (UTS) Genap TA 2026/2027',
                'slug' => 'ujian-tengah-semester-uts-genap-ta-2026-2027',
                'academic_year' => '2026/2027',
                'semester' => 'Genap',
                'category' => 'Ujian',
                'start_date' => '2027-03-29',
                'end_date' => '2027-04-09',
                'location' => 'Gedung Kuliah Bersama & Ruang CBT UNN',
                'organizer' => 'Panitia Akademik Fakultas',
                'description' => 'Pelaksanaan evaluasi tengah semester Genap untuk seluruh mata kuliah teori dan praktikum sesuai jadwal resmi program studi.',
                'image_path' => '/images/calendar-event.svg',
                'is_highlight' => false,
                'is_published' => true,
                'sort_order' => 9,
            ],
            [
                'created_by' => $admin?->id,
                'title' => 'Sidang Yudisium & Wisuda Periode Genap Universitas Negeri Nusantara',
                'slug' => 'sidang-yudisium-dan-wisuda-periode-genap-unn-2027',
                'academic_year' => '2026/2027',
                'semester' => 'Genap',
                'category' => 'Wisuda & Yudisium',
                'start_date' => '2027-05-20',
                'end_date' => '2027-05-22',
                'location' => 'Auditorium Agung Nusantara',
                'organizer' => 'Senat Akademik & Rektorat UNN',
                'description' => 'Penetapan kelulusan yudisium tingkat fakultas dilanjutkan Sidang Terbuka Senat pengukuhan wisudawan program Diploma, Sarjana, dan Pascasarjana.',
                'image_path' => '/images/news-wisuda.svg',
                'is_highlight' => true,
                'is_published' => true,
                'sort_order' => 10,
            ],
            [
                'created_by' => $admin?->id,
                'title' => 'Ujian Akhir Semester (UAS) Genap TA 2026/2027',
                'slug' => 'ujian-akhir-semester-uas-genap-ta-2026-2027',
                'academic_year' => '2026/2027',
                'semester' => 'Genap',
                'category' => 'Ujian',
                'start_date' => '2027-06-07',
                'end_date' => '2027-06-18',
                'location' => 'Seluruh Fakultas Universitas Negeri Nusantara',
                'organizer' => 'Biro Administrasi Akademik',
                'description' => 'Evaluasi akhir perkuliahan Semester Genap sebelum penutupan nilai akhir semester dan persiapan program Semester Antara.',
                'image_path' => '/images/calendar-event.svg',
                'is_highlight' => true,
                'is_published' => true,
                'sort_order' => 11,
            ],

            // SEMESTER ANTARA 2026/2027
            [
                'created_by' => $editor?->id,
                'title' => 'Pendaftaran & Pengisian KRS Semester Antara (Pendek) 2026/2027',
                'slug' => 'pendaftaran-dan-krs-semester-antara-2026-2027',
                'academic_year' => '2026/2027',
                'semester' => 'Antara',
                'category' => 'Registrasi & KRS',
                'start_date' => '2027-06-24',
                'end_date' => '2027-06-30',
                'location' => 'Portal SIAKAD Terpadu UNN',
                'organizer' => 'Biro Administrasi Akademik',
                'description' => 'Pendaftaran mata kuliah perbaikan nilai maupun akselerasi SKS maksimal 9 SKS pada program Semester Antara bagi mahasiswa aktif.',
                'image_path' => '/images/calendar-event.svg',
                'is_highlight' => true,
                'is_published' => true,
                'sort_order' => 12,
            ],
            [
                'created_by' => $admin?->id,
                'title' => 'Perkuliahan Intensif & Evaluasi Akhir Semester Antara 2026/2027',
                'slug' => 'perkuliahan-intensif-dan-evaluasi-akhir-semester-antara-2026-2027',
                'academic_year' => '2026/2027',
                'semester' => 'Antara',
                'category' => 'Perkuliahan',
                'start_date' => '2027-07-05',
                'end_date' => '2027-08-06',
                'location' => 'Ruang Kuliah Terpadu Fakultas UNN',
                'organizer' => 'Program Studi & Fakultas UNN',
                'description' => 'Pelaksanaan 16 pertemuan perkuliahan terjadwal secara intensif beserta ujian evaluasi akhir Semester Antara sebelum memasuki Tahun Akademik baru.',
                'image_path' => '/images/calendar-event.svg',
                'is_highlight' => true,
                'is_published' => true,
                'sort_order' => 13,
            ],
        ];

        foreach ($events as $event) {
            AcademicEvent::updateOrCreate(['slug' => $event['slug']], $event);
        }
    }
}
