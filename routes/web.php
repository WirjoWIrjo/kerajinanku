<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\AuthController;

// ========== PUBLIC ROUTES ==========
Route::get('/', [ProdukController::class, 'index'])->name('home');
Route::get('/produk/{produk}', [ProdukController::class, 'show'])->name('produk.show');
Route::get('/tentang', [ProdukController::class, 'about'])->name('about');
Route::get('/kontak', [ProdukController::class, 'contact'])->name('contact');
Route::post('/kontak', [ProdukController::class, 'contactSubmit'])->name('contact.submit');
Route::get('/pesan', [PesananController::class, 'publicCreate'])->name('pesanan.create');
Route::post('/pesan', [PesananController::class, 'publicStore'])->name('pesanan.store');

// ========== AUTH ROUTES ==========
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ========== ADMIN ROUTES ==========
Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [ProdukController::class, 'dashboard'])->name('dashboard');

    // CRUD Produk
    Route::get('/produks', [ProdukController::class, 'adminIndex'])->name('produks.index');
    Route::get('/produks/export-pdf', [ProdukController::class, 'exportPdf'])->name('produks.export-pdf');
    Route::get('/produks/create', [ProdukController::class, 'create'])->name('produks.create');
    Route::post('/produks', [ProdukController::class, 'store'])->name('produks.store');
    Route::get('/produks/{produk}/edit', [ProdukController::class, 'edit'])->name('produks.edit');
    Route::put('/produks/{produk}', [ProdukController::class, 'update'])->name('produks.update');
    Route::delete('/produks/{produk}', [ProdukController::class, 'destroy'])->name('produks.destroy');

    // CRUD Pesanan
    Route::get('/pesanans', [PesananController::class, 'index'])->name('pesanans.index');
    Route::get('/pesanans/create', [PesananController::class, 'create'])->name('pesanans.create');
    Route::post('/pesanans', [PesananController::class, 'store'])->name('pesanans.store');
    Route::get('/pesanans/{pesanan}/edit', [PesananController::class, 'edit'])->name('pesanans.edit');
    Route::put('/pesanans/{pesanan}', [PesananController::class, 'update'])->name('pesanans.update');
    Route::delete('/pesanans/{pesanan}', [PesananController::class, 'destroy'])->name('pesanans.destroy');
});
