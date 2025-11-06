<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AssetDocumentController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

// Kita hanya perlu rute Login & Logout
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
                ->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
                ->name('logout');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // 2. TAMBAHKAN BLOK INI UNTUK MANAJEMEN USER
    // =======================================================
    Route::resource('users', UserController::class)
            ->middleware('role:Admin');
    // =======================================================
    
    // TAMBAHKAN RUTE ASET DI SINI
    Route::resource('assets', AssetController::class);
    
    // =======================================================
    // TAMBAHKAN RUTE DOKUMEN (POIN 3)
    // =======================================================
    // Rute untuk upload (terkait ke Aset)
    Route::post('assets/{asset}/documents', [AssetDocumentController::class, 'store'])
            ->name('assets.documents.store');

    // Rute untuk hapus (langsung ke Dokumen)
    Route::delete('documents/{document}', [AssetDocumentController::class, 'destroy'])
            ->name('documents.destroy');
            
    // =======================================================
    // TAMBAHKAN RUTE VERIFIKASI (POIN 4)
    // =======================================================
    Route::patch('assets/{asset}/verify', [AssetController::class, 'verify'])
            ->name('assets.verify');
            
});

//require __DIR__.'/auth.php';

