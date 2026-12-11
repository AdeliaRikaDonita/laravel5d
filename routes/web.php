<?php

use App\Http\Controllers\Admin\AdoptionController as AdminAdoptionController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\PetController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\AdoptionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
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

    Route::get('/pembayaran/{payment}', [PaymentController::class, 'show'])->name('payments.show');
    Route::post('/pembayaran/{payment}/bukti', [PaymentController::class, 'uploadProof'])->name('payments.proof');
    Route::get('/pembayaran/{payment}/invoice', [PaymentController::class, 'invoice'])->name('payments.invoice');
});

// ----- Admin -----
Route::prefix('admin')->name('admin.')->middleware(['auth', AdminMiddleware::class])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('pets', PetController::class)->except(['show']);

    Route::get('adoptions', [AdminAdoptionController::class, 'index'])->name('adoptions.index');
    Route::post('adoptions/{adoption}/approve', [AdminAdoptionController::class, 'approve'])->name('adoptions.approve');
    Route::post('adoptions/{adoption}/reject', [AdminAdoptionController::class, 'reject'])->name('adoptions.reject');

    Route::get('payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::get('payments/{payment}', [AdminPaymentController::class, 'show'])->name('payments.show');
    Route::post('payments/{payment}/verify', [AdminPaymentController::class, 'verify'])->name('payments.verify');
    Route::post('payments/{payment}/reject', [AdminPaymentController::class, 'reject'])->name('payments.reject');

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
    Route::get('reports/csv', [ReportController::class, 'csv'])->name('reports.csv');
});