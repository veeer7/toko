<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\PembeliController;
use App\Http\Controllers\PesananSellerController;
use App\Models\Produk;

Route::get('/', function () {
    return view('welcome');
});



Route::get('/dashboard', function () {
    $produk = Produk::all();
    return view('dashboard', compact('produk'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware(['auth', 'role:seller'])->group(function() {
    Route::resource('produk', ProdukController::class);
    Route::resource('pesanan', PesananSellerController::class);

    Route::put('/pesanan/{id}/update-status', [PesananSellerController::class, 'updateStatus'])
        ->name('pesanan.updateStatus');

    Route::get('/seller/riwayat', [PesananSellerController::class, 'riwayat'])
        ->name('seller.riwayat');
});


Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('pembeli', PembeliController::class);

    Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('pembeli', PembeliController::class);

    Route::get('/riwayat', [PembeliController::class, 'riwayat'])
        ->name('riwayat');
});

});

require __DIR__.'/auth.php';
