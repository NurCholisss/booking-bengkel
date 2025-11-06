<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\LayananController;
use App\Http\Controllers\Admin\MekanikController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\User\BookingController;
use App\Http\Controllers\User\HomeController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('user.home');
Route::get('/booking/status', [BookingController::class, 'status'])->name('user.booking.status');

// Authentication Routes - HANYA untuk guest (yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout Route - untuk yang sudah login
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// User Routes (Hanya untuk yang sudah login)
Route::middleware(['auth'])->group(function () {
    Route::prefix('booking')->name('user.booking.')->group(function () {
        Route::get('/create', [BookingController::class, 'create'])->name('create');
        Route::post('/store', [BookingController::class, 'store'])->name('store');
        Route::get('/riwayat', [BookingController::class, 'riwayat'])->name('riwayat');
        Route::post('/{booking}/cancel', [BookingController::class, 'cancel'])->name('cancel');
    });
});

// Admin Routes (Hanya untuk admin yang sudah login)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('mekanik', MekanikController::class)->except(['show']);
    Route::resource('layanan', LayananController::class)->except(['show']);
    Route::resource('jadwal', JadwalController::class)->except(['show']);
    Route::resource('booking', AdminBookingController::class)->except(['create', 'store']);
    Route::get('/booking/{booking}', [AdminBookingController::class, 'show'])->name('booking.show');
});