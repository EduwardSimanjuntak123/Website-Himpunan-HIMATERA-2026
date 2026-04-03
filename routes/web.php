<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\AchievementController;
use App\Http\Controllers\Admin\WorkProgramController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\DivisionController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\VisionMissionController;
use Illuminate\Support\Facades\Route;

// Guest Routes (Public)
Route::get('/', [GuestController::class, 'dashboard'])->name('welcome');
Route::get('/berita', [GuestController::class, 'news'])->name('news');
Route::get('/berita/{id}', [GuestController::class, 'newsDetail'])->name('news.detail');
Route::get('/pengumuman', [GuestController::class, 'announcements'])->name('announcements');
Route::get('/visi-misi', [GuestController::class, 'visionMission'])->name('vision-mission');
Route::get('/struktur', [GuestController::class, 'structure'])->name('structure');
Route::get('/struktur/divisi/{id}', [GuestController::class, 'structureDivision'])->name('structure.division');
Route::get('/galeri', [GuestController::class, 'gallery'])->name('gallery');
Route::get('/pencapaian', [GuestController::class, 'achievements'])->name('achievements');
Route::get('/program-kerja', [GuestController::class, 'workPrograms'])->name('work-programs');

// Admin Routes
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('news', NewsController::class);
    Route::resource('announcements', AnnouncementController::class);
    Route::resource('achievements', AchievementController::class);
    Route::resource('work-programs', WorkProgramController::class);
    Route::resource('galleries', GalleryController::class);
    Route::resource('divisions', DivisionController::class);
    Route::resource('members', MemberController::class);
    Route::resource('vision-mission', VisionMissionController::class);
});

// Auth Routes
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
