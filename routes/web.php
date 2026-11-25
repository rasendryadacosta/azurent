<?php

use App\Http\Controllers\AuthController;
use App\Models\Role;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware('guest')->group(function (): void {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.store');

    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::prefix('admin')->name('admin.')->middleware('role:'.Role::ADMIN)->group(function (): void {
        Route::view('/dashboard', 'dashboard.index', [
            'title' => 'Dashboard Admin',
            'description' => 'Kamu masuk sebagai Admin Azurent.',
        ])->name('dashboard');
    });

    Route::prefix('penyewa')->name('penyewa.')->middleware('role:'.Role::PENYEWA)->group(function (): void {
        Route::view('/dashboard', 'dashboard.index', [
            'title' => 'Dashboard Penyewa',
            'description' => 'Kamu masuk sebagai Penyewa Azurent.',
        ])->name('dashboard');
    });
});
