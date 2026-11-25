<?php

use App\Http\Controllers\AuthController;
use App\Models\Role;
use Illuminate\Support\Facades\Route;

// Beranda bisa dibuka semua pengunjung.
Route::view('/', 'welcome')->name('home');

// Halaman login dan daftar hanya untuk pengunjung yang belum masuk.
Route::middleware('guest')->group(function (): void {
    Route::view('/login', 'auth.login')->name('login');
    // Kirim form login ke controller dan batasi percobaan masuk dalam satu menit.
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.store');

    Route::view('/register', 'auth.register')->name('register');
    // Kirim form daftar ke controller untuk membuat akun Penyewa.
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

// Dashboard dan logout hanya bisa diakses setelah masuk.
Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Route di grup ini hanya bisa dibuka oleh Admin.
    Route::prefix('admin')->name('admin.')->middleware('role:'.Role::ADMIN)->group(function (): void {
        Route::view('/dashboard', 'dashboard.index', [
            'title' => 'Dashboard Admin',
            'description' => 'Kamu masuk sebagai Admin Azurent.',
        ])->name('dashboard');
    });

    // Route di grup ini hanya bisa dibuka oleh Penyewa.
    Route::prefix('penyewa')->name('penyewa.')->middleware('role:'.Role::PENYEWA)->group(function (): void {
        Route::view('/dashboard', 'dashboard.index', [
            'title' => 'Dashboard Penyewa',
            'description' => 'Kamu masuk sebagai Penyewa Azurent.',
        ])->name('dashboard');
    });
});
