<?php

use App\Http\Controllers\KategoriLayananController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\OrderServisController;
use App\Http\Controllers\RekapOrderServisController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function (): void {
    Route::view('/', 'dashboard')->name('dashboard');

    Route::resource('kategori-layanan', KategoriLayananController::class)
        ->parameters(['kategori-layanan' => 'kategoriLayanan'])->only('index');
    Route::resource('layanan', LayananController::class)->parameters(['layanan' => 'layanan'])->only('index');

    Route::middleware('role:admin')->group(function (): void {
        Route::resource('kategori-layanan', KategoriLayananController::class)
            ->parameters(['kategori-layanan' => 'kategoriLayanan'])->except(['index', 'show']);
        Route::resource('layanan', LayananController::class)
            ->parameters(['layanan' => 'layanan'])->except(['index', 'show']);
        Route::resource('pengguna', UserController::class)
            ->parameters(['pengguna' => 'user'])->except('show');
    });

    Route::resource('order-servis', OrderServisController::class)
        ->parameters(['order-servis' => 'orderServis']);
    Route::patch('order-servis/{orderServis}/final', [OrderServisController::class, 'finalkan'])
        ->name('order-servis.final');
    Route::get('rekap/order-servis', [RekapOrderServisController::class, 'index'])->name('rekap.index');
    Route::get('rekap/order-servis/cetak', [RekapOrderServisController::class, 'cetak'])->name('rekap.cetak');
});
