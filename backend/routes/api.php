<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiPetaniController;
use App\Http\Controllers\Api\ApiLahanController;
use App\Http\Controllers\Api\ApiKunjunganController;

// All API routes prefixed with name 'api.'
Route::name('api.')->group(function () {
    
    // Public Endpoints
    Route::get('/lahan', [ApiLahanController::class, 'index'])->name('lahan.index');
    Route::get('/lahan/{id}', [ApiLahanController::class, 'show'])->name('lahan.show');
    Route::get('/lahan/{id}/kunjungan', [ApiLahanController::class, 'getKunjungan'])->name('lahan.kunjungan');
    Route::post('/kunjungan-lahan', [ApiKunjunganController::class, 'store'])->name('kunjungan-lahan.store');

    // CRUD Endpoints
    Route::apiResource('petani', ApiPetaniController::class);
    Route::apiResource('kunjungan', ApiKunjunganController::class)->except(['store']);
});
