<?php

use App\Http\Controllers\AcademicCalendarController;
use App\Http\Controllers\Admin\AcademicEventController as AdminAcademicEventController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CampusProfileController as AdminCampusProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\StudyProgramController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Health Check Endpoint (Untuk pemantauan lokal & Vercel)
Route::get('/health', function () {
    $dbOk = false;
    try {
        DB::connection()->getPdo();
        $dbOk = true;
    } catch (Throwable) {
        $dbOk = false;
    }

    return response()->json([
        'status' => $dbOk ? 'ok' : 'degraded',
        'app' => config('app.name'),
        'database' => config('database.default'),
        'storage' => config('filesystems.default'),
    ], $dbOk ? 200 : 503);
})->name('health');

// Halaman Publik Portal Universitas Negeri Nusantara
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [HomeController::class, 'profile'])->name('profile');

// Modul Khusus Project 1: Kalender Akademik dengan Filter Semester
Route::get('/kalender-akademik', [AcademicCalendarController::class, 'index'])->name('academic-calendar.index');
Route::get('/kalender-akademik/{slug}', [AcademicCalendarController::class, 'show'])->name('academic-calendar.show');

// Berita & Pengumuman
Route::get('/berita', [PostController::class, 'newsIndex'])->name('news.index');
Route::get('/berita/{slug}', [PostController::class, 'newsShow'])->name('news.show');
Route::get('/pengumuman', [PostController::class, 'announcementIndex'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [PostController::class, 'announcementShow'])->name('announcements.show');

// Program Studi & Fasilitas
Route::get('/program-studi', [StudyProgramController::class, 'index'])->name('study-programs.index');
Route::get('/program-studi/{slug}', [StudyProgramController::class, 'show'])->name('study-programs.show');
Route::get('/fasilitas', [FacilityController::class, 'index'])->name('facilities.index');
Route::get('/fasilitas/{slug}', [FacilityController::class, 'show'])->name('facilities.show');

// Autentikasi Internal (Tanpa Registrasi Publik)
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Panel Internal Berbasis Role (RBAC: Admin & Editor)
Route::middleware(['auth', 'role:admin,editor'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');

        // Modul Konten Akademik (Dapat diakses oleh Admin dan Editor sesuai PRD)
        Route::resource('academic-events', AdminAcademicEventController::class)->except(['show']);
        Route::resource('posts', AdminPostController::class)->except(['show']);

        // Modul Administrasi Sistem & Master Kampus (Khusus Admin; Editor mendapat 403)
        Route::middleware('role:admin')->group(function (): void {
            Route::resource('study-programs', AdminStudyProgramController::class)->except(['show']);
            Route::resource('facilities', AdminFacilityController::class)->except(['show']);
            Route::resource('campus-profiles', AdminCampusProfileController::class)->except(['show']);
            Route::resource('users', AdminUserController::class)->except(['show']);
        });
    });
