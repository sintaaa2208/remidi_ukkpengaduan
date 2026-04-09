<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KategoriController;

// Public Routes
Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::prefix('admin')->middleware([\App\Http\Middleware\AdminMiddleware::class])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Aspirasi Routes
        Route::resource('aspirasi', AspirasiController::class);
        Route::patch('aspirasi/{aspirasi}/status', [AspirasiController::class, 'updateStatus'])->name('aspirasi.updateStatus');
        Route::get('aspirasi-timeline', [AspirasiController::class, 'timeline'])->name('aspirasi.timeline');
        Route::get('storage/aspirasi/{path}', [AspirasiController::class, 'showFoto'])->where('path', '.*')->name('aspirasi.foto');

        // Siswa Routes
        Route::resource('siswa', SiswaController::class);

        // Kategori Routes
        Route::resource('kategori', KategoriController::class);
    });

    Route::prefix('user')->middleware([\App\Http\Middleware\UserMiddleware::class])->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\UserController::class, 'dashboard'])->name('user.dashboard');
        Route::get('/profile', [App\Http\Controllers\UserController::class, 'profile'])->name('user.profile');

        Route::get('aspirasi', [AspirasiController::class, 'userIndex'])->name('user.aspirasi.index');
        Route::get('aspirasi/create', [AspirasiController::class, 'create'])->name('user.aspirasi.create');
        Route::post('aspirasi', [AspirasiController::class, 'store'])->name('user.aspirasi.store');
        Route::get('aspirasi/{aspirasi}', [AspirasiController::class, 'userShow'])->name('user.aspirasi.show');
    });
});
