<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PetaniController;
use App\Http\Controllers\LahanController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'nocache'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::middleware('role:admin,manager')->group(function() {
        Route::get('/report', [ReportController::class, 'index'])->name('report.index');
    });

    // Petani: Manager/Petugas Read Only (implemented in controller or via gate)
    Route::resource('petani', PetaniController::class);
    
    // Lahan: Manager/Petugas Read Only
    Route::resource('lahan', LahanController::class);
    
    // User Management: Admin Only
    Route::middleware('role:admin')->group(function() {
        Route::resource('user', UserController::class);
    });
    
    // Kunjungan: Petugas can Create/Store/Edit/Update
    Route::resource('kunjungan', KunjunganController::class)->only(['index', 'show', 'create', 'store', 'edit', 'update', 'destroy']);
});
