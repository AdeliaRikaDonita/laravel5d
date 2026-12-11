<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PetController;
use App\Http\Controllers\AdoptionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

// ----- Halaman publik -----
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/hewan/{pet}', [HomeController::class, 'show'])->name('pets.show');

// ----- Login & register -----
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ----- User yang sudah login -----
Route::middleware('auth')->group(function () {
    Route::post('/hewan/{pet}/adopsi', [AdoptionController::class, 'store'])->name('adoptions.store');
    Route::get('/adopsi-saya', [AdoptionController::class, 'mine'])->name('adoptions.mine');
});

// ----- Admin -----
Route::prefix('admin')->name('admin.')->middleware(['auth', AdminMiddleware::class])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('pets', PetController::class)->except(['show']);
});