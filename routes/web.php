<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeteksiController;
use App\Http\Controllers\JenisBuahController;
use App\Http\Controllers\ModelAiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RiwayatController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Jenis Buah CRUD
    Route::resource('jenis-buah', JenisBuahController::class)->except(['show']);

    // Deteksi Kualitas
    Route::resource('deteksi', DeteksiController::class)->only(['create', 'store', 'show']);

    // Riwayat Pemeriksaan
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');

    // Model AI/ML
    Route::get('/model-ai', [ModelAiController::class, 'index'])->name('model-ai.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
