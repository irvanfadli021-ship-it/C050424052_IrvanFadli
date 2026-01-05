<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\TarifController;
use App\Http\Controllers\PaketController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::prefix('tracking')->name('tracking.')->group(function () {
    Route::get('/', [TrackingController::class, 'index'])->name('index');
    Route::post('search', [TrackingController::class, 'search'])->name('search');
});

Route::prefix('tarif')->name('tarif.')->group(function () {
    Route::get('/', [TarifController::class, 'index'])->name('index');
    Route::post('cek', [TarifController::class, 'cek'])->name('cek');
});

// CRUD Routes for Paket Management
Route::resource('paket', PaketController::class);
