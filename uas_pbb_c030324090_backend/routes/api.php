<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Biodata\AlamatController;
use App\Http\Controllers\Api\Biodata\BiayaController;
use App\Http\Controllers\Api\Biodata\OrtuController;
use App\Http\Controllers\Api\Biodata\ProfileController;
use App\Http\Controllers\Api\Biodata\SekolahController;
use App\Http\Controllers\Api\Biodata\SummaryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| 1. Public routes — register, login, forgot/reset password
| 2. Protected routes — logout, me (semua role)
| 3. Mahasiswa routes — biodata form multi-tab
| 4. Admin routes — dashboard & manajemen pendaftar (tahap berikutnya)
|
*/

// ============================================================
// PUBLIC ROUTES
// ============================================================
Route::post('/register', [AuthController::class, 'register']);

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1'); // FR-06: max 5 attempts/minute

Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

// ============================================================
// PROTECTED ROUTES — auth:sanctum
// ============================================================
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // ----------------------------------------------------------
    // MAHASISWA ROUTES — biodata multi-tab (FR-07 s/d FR-11)
    // ----------------------------------------------------------
    Route::middleware('mahasiswa')->prefix('biodata')->group(function () {
        Route::get('/summary', SummaryController::class);         // FR-08: progress bar

        Route::get('/profile', [ProfileController::class, 'show']);
        Route::put('/profile', [ProfileController::class, 'update']);

        Route::get('/alamat', [AlamatController::class, 'show']);
        Route::put('/alamat', [AlamatController::class, 'update']);

        Route::get('/ortu', [OrtuController::class, 'show']);
        Route::put('/ortu', [OrtuController::class, 'update']);

        Route::get('/sekolah', [SekolahController::class, 'show']);
        Route::put('/sekolah', [SekolahController::class, 'update']);

        Route::get('/biaya', [BiayaController::class, 'show']);
        Route::put('/biaya', [BiayaController::class, 'update']);
    });

    // ----------------------------------------------------------
    // ADMIN ROUTES — dashboard & manajemen (tahap berikutnya)
    // ----------------------------------------------------------
    Route::middleware('admin')->prefix('admin')->group(function () {
        // GET  /api/admin/dashboard
        // GET  /api/admin/pendaftar
        // GET  /api/admin/pendaftar/{id}
        // PATCH /api/admin/pendaftar/{id}/verifikasi
        // GET  /api/admin/pendaftar/export
    });
});
