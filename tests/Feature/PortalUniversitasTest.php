<?php

namespace Tests\Feature;

use App\Models\AcademicEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalUniversitasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_halaman_publik_portal_dan_fitur_dasar_terbuka_dengan_baik(): void
    {
        $this->seed();

        $this->get('/')
            ->assertOk()
            ->assertSee('Universitas Negeri Nusantara')
            ->assertSee('Kalender Akademik Universitas')
            ->assertSee('Program Studi Terakreditasi')
            ->assertSee('Berita Terbaru')
            ->assertSee('Pengumuman Resmi');

        $this->get('/profil')->assertOk()->assertSee('Visi Universitas Negeri Nusantara');
        $this->get('/program-studi')->assertOk()->assertSee('Teknik Informatika');
        $this->get('/berita')->assertOk()->assertSee('Berita Universitas Negeri Nusantara');
        $this->get('/pengumuman')->assertOk()->assertSee('Pengumuman Resmi Universitas');
        $this->get('/fasilitas')->assertOk()->assertSee('Perpustakaan Pusat Digital Nusantara');
        $this->get('/health')->assertOk()->assertJsonPath('status', 'ok');
    }

    public function test_modul_khusus_kalender_akademik_dapat_difilter_berdasarkan_semester_dan_kata_kunci(): void
    {
        AcademicEvent::create([
            'title' => 'Pengisian KRS Semester Ganjil UNN',
            'slug' => 'pengisian-krs-semester-ganjil-unn',
            'academic_year' => '2026/2027',
            'semester' => 'Ganjil',
            'category' => 'Registrasi & KRS',
            'start_date' => '2026-08-10',
            'end_date' => '2026-08-20',
            'description' => 'Agenda resmi pengisian KRS mahasiswa aktif untuk Semester Ganjil.',
            'is_published' => true,
        ]);

        AcademicEvent::create([
            'title' => 'Awal Kuliah Efektif Semester Genap UNN',
            'slug' => 'awal-kuliah-efektif-semester-genap-unn',
            'academic_year' => '2026/2027',
            'semester' => 'Genap',
            'category' => 'Perkuliahan',
            'start_date' => '2027-02-08',
            'end_date' => '2027-02-15',
            'description' => 'Hari pertama perkuliahan Semester Genap di seluruh fakultas.',
            'is_published' => true,
        ]);

        AcademicEvent::create([
            'title' => 'Pendaftaran Kuliah Intensif Semester Antara',
            'slug' => 'pendaftaran-kuliah-intensif-semester-antara',
            'academic_year' => '2026/2027',
            'semester' => 'Antara',
            'category' => 'Registrasi & KRS',
            'start_date' => '2027-06-25',
            'end_date' => '2027-06-30',
            'description' => 'Program akselerasi dan perbaikan nilai Semester Antara.',
            'is_published' => true,
        ]);

        // Filter Semester Ganjil hanya menampilkan kegiatan Ganjil
        $this->get('/kalender-akademik?semester=Ganjil')
            ->assertOk()
            ->assertSee('Pengisian KRS Semester Ganjil UNN')
            ->assertDontSee('Awal Kuliah Efektif Semester Genap UNN')
            ->assertDontSee('Pendaftaran Kuliah Intensif Semester Antara');

        // Filter Semester Genap hanya menampilkan kegiatan Genap
        $this->get('/kalender-akademik?semester=Genap')
            ->assertOk()
            ->assertSee('Awal Kuliah Efektif Semester Genap UNN')
            ->assertDontSee('Pengisian KRS Semester Ganjil UNN');

        // Pencarian case-insensitive dengan whereLike & halaman detail slug unik
        $this->get('/kalender-akademik?q=intensif')
            ->assertOk()
            ->assertSee('Pendaftaran Kuliah Intensif Semester Antara');

        $this->get('/kalender-akademik/pengisian-krs-semester-ganjil-unn')
            ->assertOk()
            ->assertSee('Pengisian KRS Semester Ganjil UNN');
    }

    public function test_tamu_dialihkan_ke_login_dan_autentikasi_memvalidasi_status_aktif(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/academic-events')->assertRedirect('/login');

        $activeEditor = User::factory()->editor()->create([
            'email' => 'staf.editor@unn.ac.id',
            'password' => 'Rahasia#2026',
            'is_active' => true,
        ]);

        $inactiveUser = User::factory()->editor()->create([
            'email' => 'nonaktif@unn.ac.id',
            'password' => 'Rahasia#2026',
            'is_active' => false,
        ]);

        // Login gagal password salah
        $this->post('/login', ['email' => $activeEditor->email, 'password' => 'salah'])
            ->assertSessionHasErrors('email');

        // Login ditolak bagi akun nonaktif
        $this->post('/login', ['email' => $inactiveUser->email, 'password' => 'Rahasia#2026'])
            ->assertSessionHasErrors('email');

        // Login berhasil bagi akun aktif (dialihkan ke URL intended terakhir: /admin/academic-events)
        $this->post('/login', ['email' => $activeEditor->email, 'password' => 'Rahasia#2026'])
            ->assertRedirect('/admin/academic-events');

        $this->assertAuthenticatedAs($activeEditor);
    }

    public function test_editor_ditolak_403_pada_manajemen_pengguna_dan_modul_master_admin(): void
    {
        $editor = User::factory()->editor()->create();
        $targetUser = User::factory()->editor()->create();

        // Syarat wajib soal: Editor ditolak (403 Forbidden) pada manajemen pengguna
        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->get('/admin/users/create')->assertForbidden();
        $this->actingAs($editor)->post('/admin/users', [
            'name' => 'Percobaan Ilegal',
            'email' => 'ilegal@unn.ac.id',
            'role' => 'admin',
            'password' => 'Rahasia#2026',
            'password_confirmation' => 'Rahasia#2026',
        ])->assertForbidden();
        $this->actingAs($editor)->delete("/admin/users/{$targetUser->id}")->assertForbidden();

        // Editor juga ditolak 403 pada modul master khusus Admin
        $this->actingAs($editor)->get('/admin/study-programs')->assertForbidden();
        $this->actingAs($editor)->get('/admin/facilities')->assertForbidden();
        $this->actingAs($editor)->get('/admin/campus-profiles')->assertForbidden();
    }

    public function test_editor_diizinkan_mengelola_kalender_akademik_serta_berita_dan_pengumuman(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get('/admin')->assertOk();
        $this->actingAs($editor)->get('/admin/academic-events')->assertOk();
        $this->actingAs($editor)->get('/admin/posts')->assertOk();

        // Editor menambah agenda Kalender Akademik baru
        $this->actingAs($editor)->post('/admin/academic-events', [
            'title' => 'Yudisium Fakultas Teknik Semester Ganjil',
            'academic_year' => '2026/2027',
            'semester' => 'Ganjil',
            'category' => 'Wisuda & Yudisium',
            'start_date' => '2027-01-12',
            'end_date' => '2027-01-14',
            'location' => 'Aula FTIK UNN',
            'organizer' => 'Fakultas Teknik & Ilmu Komputer',
            'description' => 'Pelaksanaan sidang yudisium kelulusan mahasiswa tingkat akhir Fakultas Teknik.',
            'is_published' => '1',
        ])->assertRedirect('/admin/academic-events');

        $this->assertDatabaseHas('academic_events', [
            'title' => 'Yudisium Fakultas Teknik Semester Ganjil',
            'semester' => 'Ganjil',
            'created_by' => $editor->id,
        ]);

        // Editor menambah Berita baru
        $this->actingAs($editor)->post('/admin/posts', [
            'type' => 'berita',
            'title' => 'Seminar Nasional Teknologi Web Modern UNN 2026',
            'category' => 'Akademik',
            'excerpt' => 'Seminar menghadirkan praktisi industri rekayasa perangkat lunak nasional.',
            'content' => 'Kegiatan seminar nasional ini diikuti oleh lebih dari 500 mahasiswa dan dosen lintas program studi di lingkungan Universitas Negeri Nusantara.',
            'is_published' => '1',
        ])->assertRedirect('/admin/posts');

        $this->assertDatabaseHas('posts', [
            'title' => 'Seminar Nasional Teknologi Web Modern UNN 2026',
            'user_id' => $editor->id,
        ]);
    }

    public function test_admin_dapat_mengakses_manajemen_pengguna_dan_seluruh_modul_crud(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/users')->assertOk();
        $this->actingAs($admin)->get('/admin/study-programs')->assertOk();
        $this->actingAs($admin)->get('/admin/facilities')->assertOk();
        $this->actingAs($admin)->get('/admin/campus-profiles')->assertOk();

        // Admin menambah akun editor baru
        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Editor Fakultas Ekonomi',
            'email' => 'EDITOR.FEB@UNN.AC.ID',
            'role' => 'editor',
            'password' => 'PasswordKuat#2026',
            'password_confirmation' => 'PasswordKuat#2026',
            'is_active' => '1',
        ])->assertRedirect('/admin/users');

        $this->assertDatabaseHas('users', [
            'email' => 'editor.feb@unn.ac.id',
            'role' => 'editor',
        ]);

        // Admin tidak dapat menghapus akunnya sendiri
        $this->actingAs($admin)->delete("/admin/users/{$admin->id}")
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // Admin menambah Program Studi, Fasilitas, dan Profil Kampus
        $this->actingAs($admin)->post('/admin/study-programs', [
            'name' => 'Sains Data Terapan',
            'degree_level' => 'S1',
            'faculty' => 'Fakultas Sains & Teknologi',
            'accreditation' => 'Unggul',
            'quota' => 120,
            'description' => 'Program studi yang mempelajari pemodelan statistik, machine learning, dan analitik big data.',
            'is_active' => '1',
        ])->assertRedirect('/admin/study-programs');

        $this->actingAs($admin)->post('/admin/facilities', [
            'name' => 'Gedung Inkubator Startup Mahasiswa',
            'category' => 'Inovasi & Kewirausahaan',
            'location' => 'Kampus Terpadu Zona Barat',
            'description' => 'Ruang kerja kolaboratif bagi tim wirausaha teknologi mahasiswa Universitas Negeri Nusantara.',
            'is_active' => '1',
        ])->assertRedirect('/admin/facilities');

        $this->actingAs($admin)->post('/admin/campus-profiles', [
            'section' => 'system_link',
            'key_name' => 'sys-perpustakaan-digital',
            'title' => 'Perpustakaan Digital UNN',
            'button_url' => '/fasilitas',
            'is_active' => '1',
        ])->assertRedirect('/admin/campus-profiles');

        $this->assertDatabaseHas('study_programs', ['slug' => 'sains-data-terapan']);
        $this->assertDatabaseHas('facilities', ['slug' => 'gedung-inkubator-startup-mahasiswa']);
        $this->assertDatabaseHas('campus_profiles', ['key_name' => 'sys-perpustakaan-digital']);
    }

    public function test_validasi_server_menolak_input_kalender_akademik_yang_tidak_valid(): void
    {
        $admin = User::factory()->admin()->create();

        // Tanggal selesai lebih awal dari tanggal mulai & semester di luar pilihan
        $this->actingAs($admin)->post('/admin/academic-events', [
            'title' => 'Uji',
            'academic_year' => '2026-2027',
            'semester' => 'Triwulan',
            'category' => 'Ujian',
            'start_date' => '2026-10-25',
            'end_date' => '2026-10-10',
            'description' => 'Pendek',
        ])->assertSessionHasErrors([
            'title',
            'academic_year',
            'semester',
            'end_date',
            'description',
        ]);
    }

    public function test_generator_slug_unik_dan_paginasi_bekerja_dengan_benar(): void
    {
        $admin = User::factory()->admin()->create();

        for ($i = 1; $i <= 2; $i++) {
            $this->actingAs($admin)->post('/admin/posts', [
                'type' => 'berita',
                'title' => 'Kunjungan Industri Mahasiswa Teknik Informatika',
                'content' => 'Mahasiswa melaksanakan kunjungan studi lapangan untuk mengenal budaya rekayasa perangkat lunak modern.',
                'is_published' => '1',
            ])->assertRedirect('/admin/posts');
        }

        $this->assertDatabaseHas('posts', ['slug' => 'kunjungan-industri-mahasiswa-teknik-informatika']);
        $this->assertDatabaseHas('posts', ['slug' => 'kunjungan-industri-mahasiswa-teknik-informatika-2']);

        // Uji paginasi Kalender Akademik publik (> 8 item menghasilkan halaman ke-2)
        for ($i = 1; $i <= 10; $i++) {
            AcademicEvent::create([
                'title' => "Agenda Paginasi Ke-$i",
                'slug' => "agenda-paginasi-ke-$i",
                'academic_year' => '2026/2027',
                'semester' => 'Ganjil',
                'category' => 'Perkuliahan',
                'start_date' => sprintf('2026-09-%02d', $i),
                'end_date' => sprintf('2026-09-%02d', $i + 1),
                'description' => 'Pengujian komponen paginasi pada daftar agenda Kalender Akademik publik.',
                'is_published' => true,
            ]);
        }

        $this->get('/kalender-akademik?page=2')
            ->assertOk()
            ->assertSee('Agenda Paginasi Ke-9');
    }

    public function test_unggah_gambar_menyimpan_dan_menghapus_berkas_melalui_laravel_storage(): void
    {
        Storage::fake('public');
        config(['filesystems.default' => 'public']);

        $admin = User::factory()->admin()->create();
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $fakeImage = UploadedFile::fake()->createWithContent('poster-kalender.png', $pngBytes);

        $this->actingAs($admin)->post('/admin/academic-events', [
            'title' => 'Wisuda Akbar Universitas Negeri Nusantara',
            'academic_year' => '2026/2027',
            'semester' => 'Genap',
            'category' => 'Wisuda & Yudisium',
            'start_date' => '2027-05-20',
            'end_date' => '2027-05-21',
            'description' => 'Pelaksanaan sidang senat terbuka wisuda akbar periode Semester Genap.',
            'image' => $fakeImage,
            'is_published' => '1',
        ])->assertRedirect('/admin/academic-events');

        $event = AcademicEvent::where('slug', 'wisuda-akbar-universitas-negeri-nusantara')->firstOrFail();
        $this->assertNotNull($event->image_path);
        Storage::disk('public')->assertExists($event->image_path);

        $storedPath = $event->image_path;
        $this->actingAs($admin)->delete("/admin/academic-events/{$event->id}")
            ->assertRedirect('/admin/academic-events');

        Storage::disk('public')->assertMissing($storedPath);
    }
}
