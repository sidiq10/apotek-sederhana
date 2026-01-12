<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KategoriObatController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ResepController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Public routes for users
    Route::resource('obats', ObatController::class)->only(['index', 'show']);
    Route::resource('orders', OrderController::class)->only(['index', 'show', 'create', 'store']);
    Route::resource('reseps', ResepController::class)->only(['create', 'store']);

    // Admin routes
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('kategori-obats', KategoriObatController::class);
        Route::resource('obats', ObatController::class);
        Route::resource('orders', OrderController::class);
        Route::resource('reseps', ResepController::class);
        Route::resource('transaksis', TransaksiController::class);

        // Report routes
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/transaksi', [ReportController::class, 'transaksi'])->name('transaksi');
            Route::get('/transaksi/export', [ReportController::class, 'exportTransaksi'])->name('transaksi.export');
            Route::get('/kategori', [ReportController::class, 'kategori'])->name('kategori');
            Route::get('/resep', [ReportController::class, 'resep'])->name('resep');
        });
    });
});

require __DIR__.'/auth.php';
