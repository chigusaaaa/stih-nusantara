<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\LegalArticleController;
use App\Http\Controllers\Admin\LegalServiceController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// === HALAMAN PUBLIK ===
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/profil', [PublicController::class, 'profile'])->name('profile');
Route::get('/program-studi', [PublicController::class, 'studyPrograms'])->name('study-programs.index');
Route::get('/fasilitas', [PublicController::class, 'facilities'])->name('facilities.index');

Route::get('/berita', [PublicController::class, 'newsIndex'])->name('news.index');
Route::get('/berita/{slug}', [PublicController::class, 'newsShow'])->name('news.show');

Route::get('/pengumuman', [PublicController::class, 'announcementsIndex'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [PublicController::class, 'announcementsShow'])->name('announcements.show');

// === MODUL KHUSUS PROJECT 9: LAYANAN BANTUAN HUKUM & ARTIKEL HUKUM ===
Route::get('/layanan-bantuan-hukum', [PublicController::class, 'legalServicesIndex'])->name('legal-services.index');
Route::get('/layanan-bantuan-hukum/{slug}', [PublicController::class, 'legalServicesShow'])->name('legal-services.show');

Route::get('/artikel-hukum', [PublicController::class, 'legalArticlesIndex'])->name('legal-articles.index');
Route::get('/artikel-hukum/{slug}', [PublicController::class, 'legalArticlesShow'])->name('legal-articles.show');

// === AUTENTIKASI ===
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// === PANEL ADMIN ===
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,editor'])->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Modul yang dapat dikelola oleh Admin dan Editor
    Route::resource('news', NewsController::class)->except(['show']);
    Route::resource('announcements', AnnouncementController::class)->except(['show']);
    Route::resource('legal-services', LegalServiceController::class)->except(['show']);
    Route::resource('legal-articles', LegalArticleController::class)->except(['show']);

    // Modul khusus Admin (Editor akan ditolak dengan HTTP 403 Forbidden)
    Route::middleware('role:admin')->group(function (): void {
        Route::resource('study-programs', StudyProgramController::class)->except(['show']);
        Route::resource('facilities', FacilityController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);
    });
});
