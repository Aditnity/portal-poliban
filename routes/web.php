<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\SiteLinkController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Frontend\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/profil', [PageController::class, 'profile'])->name('profil');
Route::get('/program-studi', [PageController::class, 'studyPrograms'])->name('program-studi');
Route::get('/fasilitas', [PageController::class, 'facilities'])->name('fasilitas');
Route::get('/berita', [PageController::class, 'news'])->name('berita.index');
Route::get('/berita/{slug}', [PageController::class, 'newsShow'])->name('berita.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LogoutController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::middleware('role:admin,editor')->group(function () {
            Route::resource('posts', AdminPostController::class)
                ->except(['show'])
                ->parameters(['posts' => 'post']);
        });

        Route::middleware('role:admin')->group(function () {
            Route::resource('hero-slides', HeroSlideController::class)
                ->except(['show'])
                ->parameters(['hero-slides' => 'heroSlide']);

            Route::resource('pages', AdminPageController::class)
                ->except(['show'])
                ->parameters(['pages' => 'page']);

            Route::resource('study-programs', StudyProgramController::class)
                ->except(['show'])
                ->parameters(['study-programs' => 'studyProgram']);

            Route::resource('facilities', FacilityController::class)
                ->except(['show'])
                ->parameters(['facilities' => 'facility']);

            Route::resource('testimonials', TestimonialController::class)
                ->except(['show'])
                ->parameters(['testimonials' => 'testimonial']);

            Route::resource('galleries', GalleryController::class)
                ->except(['show'])
                ->parameters(['galleries' => 'gallery']);

            Route::resource('site-links', SiteLinkController::class)
                ->except(['show'])
                ->parameters(['site-links' => 'siteLink']);

            Route::resource('users', UserController::class)
                ->except(['show'])
                ->parameters(['users' => 'user']);
        });
    });
