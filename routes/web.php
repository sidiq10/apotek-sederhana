<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KategoriObatController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ResepController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\CartController;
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
    Route::get('orders/{order}/payment', [OrderController::class, 'payment'])->name('orders.payment');
    Route::post('orders/{order}/payment', [OrderController::class, 'processPayment'])->name('orders.processPayment');
    Route::resource('reseps', ResepController::class)->only(['create', 'store']);

    // Chatbot routes
    Route::get('/chatbot', [ChatbotController::class, 'index'])->name('chatbot.index');
    Route::post('/chatbot/chat', [ChatbotController::class, 'chat'])->name('chatbot.chat');

    // Cart routes
    Route::resource('cart', CartController::class)->only(['index', 'store', 'update', 'destroy']);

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
