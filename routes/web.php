<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\CommunityServiceController;
use App\Http\Controllers\Admin\DirectorMessageController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\VisionMissionController;
use App\Http\Controllers\AdminPageController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\PublicPageController;
use Illuminate\Support\Facades\Route;

// Halaman publik AKBIS (tanpa autentikasi; seluruh konten dari database)
Route::get('/', [PublicPageController::class, 'home'])->name('home');
Route::get('/profil', [PublicPageController::class, 'profil'])->name('profil');
Route::get('/program-studi', [PublicPageController::class, 'programStudi'])->name('program-studi');
Route::get('/fasilitas', [PublicPageController::class, 'fasilitas'])->name('fasilitas');
Route::get('/berita', [PublicPageController::class, 'beritaIndex'])->name('berita.index');
Route::get('/berita/{slug}', [PublicPageController::class, 'beritaShow'])->name('berita.show');
Route::get('/pengumuman', [PublicPageController::class, 'pengumuman'])->name('pengumuman');
Route::get('/pengabdian', [PublicPageController::class, 'pengabdianIndex'])->name('pengabdian.index');
Route::get('/pengabdian/{slug}', [PublicPageController::class, 'pengabdianShow'])->name('pengabdian.show');
Route::get('/kontak', [PublicPageController::class, 'kontak'])->name('kontak');

// Autentikasi administrator AKBIS
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        // Seluruh halaman panel admin hanya untuk pengguna dengan hak administrator.
        Route::middleware('admin')->group(function () {
            Route::redirect('/', '/admin/dashboard');

            Route::get('/dashboard', [AdminPageController::class, 'dashboard'])->name('dashboard');

            // Profil institusi, sambutan direktur, visi & misi (satu data utama).
            Route::get('/profil', [ProfileController::class, 'edit'])->name('profil');
            Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');

            Route::get('/sambutan', [DirectorMessageController::class, 'edit'])->name('sambutan');
            Route::put('/sambutan', [DirectorMessageController::class, 'update'])->name('sambutan.update');

            Route::get('/visi-misi', [VisionMissionController::class, 'edit'])->name('visi-misi');
            Route::put('/visi-misi', [VisionMissionController::class, 'update'])->name('visi-misi.update');

            // CRUD Berita
            Route::get('/berita', [NewsController::class, 'index'])->name('berita');
            Route::get('/berita/tambah', [NewsController::class, 'create'])->name('berita.create');
            Route::post('/berita', [NewsController::class, 'store'])->name('berita.store');
            Route::get('/berita/{news}/edit', [NewsController::class, 'edit'])->name('berita.edit');
            Route::put('/berita/{news}', [NewsController::class, 'update'])->name('berita.update');
            Route::delete('/berita/{news}', [NewsController::class, 'destroy'])->name('berita.destroy');

            // CRUD Pengumuman
            Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('pengumuman');
            Route::get('/pengumuman/tambah', [AnnouncementController::class, 'create'])->name('pengumuman.create');
            Route::post('/pengumuman', [AnnouncementController::class, 'store'])->name('pengumuman.store');
            Route::get('/pengumuman/{announcement}/edit', [AnnouncementController::class, 'edit'])->name('pengumuman.edit');
            Route::put('/pengumuman/{announcement}', [AnnouncementController::class, 'update'])->name('pengumuman.update');
            Route::delete('/pengumuman/{announcement}', [AnnouncementController::class, 'destroy'])->name('pengumuman.destroy');

            // CRUD Program Studi
            Route::get('/program-studi', [StudyProgramController::class, 'index'])->name('program-studi');
            Route::get('/program-studi/tambah', [StudyProgramController::class, 'create'])->name('program-studi.create');
            Route::post('/program-studi', [StudyProgramController::class, 'store'])->name('program-studi.store');
            Route::get('/program-studi/{studyProgram}/edit', [StudyProgramController::class, 'edit'])->name('program-studi.edit');
            Route::put('/program-studi/{studyProgram}', [StudyProgramController::class, 'update'])->name('program-studi.update');
            Route::delete('/program-studi/{studyProgram}', [StudyProgramController::class, 'destroy'])->name('program-studi.destroy');

            // CRUD Fasilitas
            Route::get('/fasilitas', [FacilityController::class, 'index'])->name('fasilitas');
            Route::get('/fasilitas/tambah', [FacilityController::class, 'create'])->name('fasilitas.create');
            Route::post('/fasilitas', [FacilityController::class, 'store'])->name('fasilitas.store');
            Route::get('/fasilitas/{facility}/edit', [FacilityController::class, 'edit'])->name('fasilitas.edit');
            Route::put('/fasilitas/{facility}', [FacilityController::class, 'update'])->name('fasilitas.update');
            Route::delete('/fasilitas/{facility}', [FacilityController::class, 'destroy'])->name('fasilitas.destroy');

            // Modul khusus: CRUD Kegiatan Pengabdian Masyarakat (resource controller).
            // URL "tambah" dipertahankan sesuai desain; parameter route memakai slug.
            Route::get('/pengabdian/tambah', [CommunityServiceController::class, 'create'])->name('pengabdian.create');
            Route::resource('pengabdian', CommunityServiceController::class)
                ->parameters(['pengabdian' => 'communityService'])
                ->names('pengabdian')
                ->except(['show', 'create']);
        });
    });
});
