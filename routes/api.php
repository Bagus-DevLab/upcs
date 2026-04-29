<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DeteksiController;
use App\Http\Controllers\Api\JenisBuahController;
use App\Http\Controllers\Api\ModelAiController;
use App\Http\Controllers\Api\RiwayatController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Jenis Buah (CRUD)
    Route::apiResource('jenis-buah', JenisBuahController::class);

    // Deteksi Kualitas
    Route::post('/deteksi', [DeteksiController::class, 'store']);
    Route::get('/deteksi/{deteksi}', [DeteksiController::class, 'show']);

    // Riwayat Pemeriksaan
    Route::get('/riwayat', [RiwayatController::class, 'index']);

    // Model AI/ML
    Route::get('/model-ai', [ModelAiController::class, 'index']);
});
