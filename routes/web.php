<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RentController;

// ===============================
// HOME → katalog kamera
// ===============================
Route::get('/', [ProductController::class, 'index'])->name('home');

// ===============================
// KATALOG KAMERA
// ===============================
Route::get('/catalog', [ProductController::class, 'index'])->name('catalog');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

// ===============================
// FORM PENYEWAAN
// ===============================

// SIMPAN PENYEWAAN
Route::post('/rent/store', [RentController::class, 'store'])
    ->name('rent.store');

// ===============================
// LIST PENYEWAAN
// ===============================
Route::get('/rents', [RentController::class, 'index'])->name('rents.index');

// Edit form
Route::get('/rents/{id}/edit', [RentController::class, 'edit'])->name('rents.edit');

// Update data
Route::put('/rents/{id}', [RentController::class, 'update'])->name('rents.update');

// Delete data
Route::delete('/rents/{id}', [RentController::class, 'destroy'])->name('rents.destroy');
// ===============================
// FORM TAMBAH PENYEWAAN (TANPA ID)
// ===============================
Route::get('/rents/create', [RentController::class, 'create'])->name('rents.create');

// SIMPAN PENYEWAAN
Route::post('/rents/store', [RentController::class, 'store'])->name('rents.store');

// LIST PENYEWAAN
Route::get('/rents', [RentController::class, 'index'])->name('rents.index');

// EDIT PENYEWAAN
Route::get('/rents/{id}/edit', [RentController::class, 'edit'])->name('rents.edit');

// UPDATE PENYEWAAN
Route::put('/rents/{id}', [RentController::class, 'update'])->name('rents.update');

// DELETE PENYEWAAN
Route::delete('/rents/{id}', [RentController::class, 'destroy'])->name('rents.destroy');
Route::resource('rents', RentController::class);
