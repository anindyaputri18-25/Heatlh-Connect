<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\ObatController;
use App\Http\Controllers\Dashboard\ReminderController;
use App\Http\Controllers\Dashboard\PenyakitController;
use Illuminate\Support\Facades\Route;

// ── Publik ────────────────────────────────────────────────────────────────────
Route::get('/healthconnect', [AuthController::class, 'landing'])->name('landing');

// ── Auth (guest only) ─────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login']);
});

// ── Dashboard (auth only) ─────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    // Rute Tambahan Sub-Klaster Pemantauan & Pencegahan
    Route::resource('obat', \App\Http\Controllers\Dashboard\ObatController::class)->names('dashboard.obat');
    Route::resource('penyakit', \App\Http\Controllers\Dashboard\PenyakitController::class)->names('dashboard.penyakit');
    Route::resource('reminder', \App\Http\Controllers\Dashboard\ReminderController::class)->names('dashboard.reminder');

    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/super-admin', [DashboardController::class, 'superAdmin'])->name('super-admin');
        Route::get('/apotek',      [DashboardController::class, 'adminApotek'])->name('apotek');
        Route::get('/apoteker',    [DashboardController::class, 'apoteker'])->name('apoteker');
        Route::get('/manager',     [DashboardController::class, 'manager'])->name('manager');
        Route::get('/kasir',       [DashboardController::class, 'kasir'])->name('kasir');
        Route::get('/klinik',      [DashboardController::class, 'adminKlinik'])->name('klinik');
        Route::get('/dokter',      [DashboardController::class, 'dokter'])->name('dokter');
        Route::get('/petugas',     [DashboardController::class, 'petugasKlinik'])->name('petugas');
        Route::get('/epidemiolog', [DashboardController::class, 'epidemiolog'])->name('epidemiolog');
        Route::get('/lapangan',    [DashboardController::class, 'petugasLapangan'])->name('lapangan');
    });
});