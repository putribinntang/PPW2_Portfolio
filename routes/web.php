<?php

use App\Http\Controllers\ContactAdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\ProfileCacheController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectImageController;
use Illuminate\Support\Facades\Route;

// Halaman publik
Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');
Route::get('/education', [EducationController::class, 'index'])->name('education');
Route::get('/experience', [ExperienceController::class, 'index'])->name('experience');
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// My Profile (khusus pengguna login)
Route::get('/myprofile', function () {
    return view('myprofile');
})->middleware('auth')->name('myprofile');

// Daftar project (publik)
Route::get('/projects', [ProjectController::class, 'index'])
    ->name('projects.index');

// Pengelolaan project (khusus admin)
Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin/projects', [ProjectController::class, 'index'])
        ->name('admin.projects.index');

    // Trash harus sebelum route dinamis
    Route::get('/projects/trash', [ProjectController::class, 'trash'])
        ->name('projects.trash');

    Route::patch('/projects/{id}/restore', [ProjectController::class, 'restore'])
        ->name('projects.restore');

    Route::delete('/projects/{id}/force-delete', [ProjectController::class, 'forceDelete'])
        ->name('projects.forceDelete');

    // Create, store, edit, update, destroy
    Route::resource('projects', ProjectController::class)
        ->except(['index', 'show']);

    // Gallery Project
    Route::post('/projects/{project}/images', [ProjectImageController::class, 'store'])
        ->name('projects.images.store');

    Route::put('/projects/{project}/images/{image}', [ProjectImageController::class, 'update'])
        ->name('projects.images.update');

    Route::delete('/projects/{project}/images/{image}', [ProjectImageController::class, 'destroy'])
        ->name('projects.images.destroy');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('admin/experiences', ExperienceController::class)
        ->except(['index', 'show'])
        ->names('admin.experiences');
    Route::get('/admin/experiences', [ExperienceController::class, 'adminIndex'])
        ->name('admin.experiences.index');

    Route::resource('admin/educations', EducationController::class)
        ->except(['index', 'show'])
        ->names('admin.educations');
    Route::get('/admin/educations', [EducationController::class, 'adminIndex'])
        ->name('admin.educations.index');

    Route::post('/admin/cache/clear', [ProfileCacheController::class, 'clear'])
        ->name('admin.cache.clear');
    Route::post('/admin/cache/refresh', [ProfileCacheController::class, 'refresh'])
        ->name('admin.cache.refresh');

    Route::get('/contacts', [ContactAdminController::class, 'index'])
        ->name('admin.contacts.index');

    Route::get('/contacts/{contact}', [ContactAdminController::class, 'show'])
        ->name('admin.contacts.show');

    Route::delete('/contacts/{contact}', [ContactAdminController::class, 'destroy'])
        ->name('admin.contacts.destroy');
});

// Detail project (publik, diletakkan paling akhir)
Route::get('/projects/{project}', [ProjectController::class, 'show'])
    ->name('projects.show');

// Profile Breeze (khusus pengguna login)
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Autentikasi Breeze
require __DIR__.'/auth.php';
