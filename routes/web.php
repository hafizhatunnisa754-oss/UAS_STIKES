<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\InstitutionSettingController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\PracticeSiteController as AdminPracticeSiteController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Public\AnnouncementController;
use App\Http\Controllers\Public\FacilityController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\NewsController;
use App\Http\Controllers\Public\PracticeSiteController;
use App\Http\Controllers\Public\ProfileController;
use App\Http\Controllers\Public\StudyProgramController;
use Illuminate\Support\Facades\Route;

// Halaman Publik (Tanpa Login)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [ProfileController::class, 'index'])->name('profile');

Route::get('/program-studi', [StudyProgramController::class, 'index'])->name('programs.index');
Route::get('/program-studi/{slug}', [StudyProgramController::class, 'show'])->name('programs.show');

// Modul Khusus Project No. 04: Info Lahan Praktik Klinik per Prodi
Route::get('/lahan-praktik', [PracticeSiteController::class, 'index'])->name('practice-sites.index');
Route::get('/lahan-praktik/{slug}', [PracticeSiteController::class, 'show'])->name('practice-sites.show');

Route::get('/fasilitas', [FacilityController::class, 'index'])->name('facilities.index');
Route::get('/fasilitas/{slug}', [FacilityController::class, 'show'])->name('facilities.show');

Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [AnnouncementController::class, 'show'])->name('announcements.show');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Panel Admin (Terproteksi Auth + Role)
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin,editor'])
    ->group(function () {
        Route::get('/', fn () => redirect()->route('admin.dashboard'));
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Modul yang dapat diakses admin & editor
        Route::resource('practice-sites', AdminPracticeSiteController::class)->except(['show']);
        Route::resource('news', AdminNewsController::class)->except(['show']);
        Route::resource('announcements', AdminAnnouncementController::class)->except(['show']);
        Route::resource('facilities', AdminFacilityController::class)->except(['show']);

        // Modul khusus role admin (editor wajib ditolak 403 Forbidden)
        Route::middleware('role:admin')->group(function () {
            Route::resource('study-programs', AdminStudyProgramController::class)->except(['show']);
            Route::get('settings', [InstitutionSettingController::class, 'edit'])->name('settings.edit');
            Route::put('settings', [InstitutionSettingController::class, 'update'])->name('settings.update');
            Route::resource('users', AdminUserController::class)->except(['show']);
        });
    });
