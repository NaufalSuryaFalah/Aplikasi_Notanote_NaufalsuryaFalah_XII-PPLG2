<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\DetailPenjualanController;
use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('produk', ProdukController::class);
Route::resource('pelanggan', PelangganController::class);
Route::resource('penjualan', PenjualanController::class);

// Detail Penjualan routes
Route::get('/detailpenjualan', [DetailPenjualanController::class, 'index'])->name('detailpenjualan.index');
Route::get('/detailpenjualan/create', [DetailPenjualanController::class, 'create'])->name('detailpenjualan.create');
Route::get('/detailpenjualan/{id_penjualan}', [DetailPenjualanController::class, 'show'])->name('detailpenjualan.show');
Route::post('/detailpenjualan', [DetailPenjualanController::class, 'store'])->name('detailpenjualan.store');
Route::get('/detailpenjualan/{id}/edit', [DetailPenjualanController::class, 'edit'])->name('detailpenjualan.edit');
Route::put('/detailpenjualan/{id}', [DetailPenjualanController::class, 'update'])->name('detailpenjualan.update');
Route::delete('/detailpenjualan/{id}', [DetailPenjualanController::class, 'destroy'])->name('detailpenjualan.destroy');

Route::post('/penjualan/{id}/detail/store',
    [DetailPenjualanController::class, 'store']
)->name('penjualan.storeDetail');

Route::get('/logout', function () {
    return redirect('/');
})->name('logout');
