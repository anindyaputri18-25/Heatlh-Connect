<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

// ─── Publik ──────────────────────────────────────────────────────────────────
Route::get('/', [AuthController::class, 'landing'])->name('landing');

// ─── Auth (guest only) ───────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// ─── Auth (authenticated only) ───────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Placeholder dashboards — ganti dengan controller masing-masing
    Route::get('/dashboard/super-admin',  fn() => 'Dashboard Super Admin')->name('dashboard.super-admin');
    Route::get('/dashboard/apotek',       fn() => 'Dashboard Admin Apotek')->name('dashboard.apotek');
    Route::get('/dashboard/apoteker',     fn() => 'Dashboard Apoteker')->name('dashboard.apoteker');
    Route::get('/dashboard/manager',      fn() => 'Dashboard Manager')->name('dashboard.manager');
    Route::get('/dashboard/kasir',        fn() => 'Dashboard Kasir')->name('dashboard.kasir');
    Route::get('/dashboard/klinik',       fn() => 'Dashboard Admin Klinik')->name('dashboard.klinik');
    Route::get('/dashboard/dokter',       fn() => 'Dashboard Dokter')->name('dashboard.dokter');
    Route::get('/dashboard/petugas',      fn() => 'Dashboard Petugas Klinik')->name('dashboard.petugas');
    Route::get('/dashboard/epidemiolog',  fn() => 'Dashboard Epidemiolog')->name('dashboard.epidemiolog');
    Route::get('/dashboard/lapangan',     fn() => 'Dashboard Petugas Lapangan')->name('dashboard.lapangan');
});
