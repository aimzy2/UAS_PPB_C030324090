<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PendaftarController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Hanya admin yang mengakses antarmuka web ini.
| Calon mahasiswa menggunakan aplikasi mobile sepenuhnya.
|
*/

// Root redirect ke admin login
Route::get('/', fn () => redirect()->route('admin.login'));

// ============================================================
// ADMIN AUTH (Guest only)
// ============================================================
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
});

// ============================================================
// ADMIN DASHBOARD (Authenticated + Admin role)
// ============================================================
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::get('/dashboard', DashboardController::class)->name('admin.dashboard');

    Route::get('/pendaftar', [PendaftarController::class, 'index'])->name('admin.pendaftar.index');
    Route::get('/pendaftar/export', [PendaftarController::class, 'export'])->name('admin.pendaftar.export');
    Route::get('/pendaftar/{user}', [PendaftarController::class, 'show'])->name('admin.pendaftar.show');
    Route::patch('/pendaftar/{user}/verifikasi', [PendaftarController::class, 'verifikasi'])->name('admin.pendaftar.verifikasi');
});
