<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes - LensRent Modern Camera Rental Platform
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// Catalog
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/katalog/{slug}', [CatalogController::class, 'show'])->name('catalog.show');

// Rental & Booking Workflow
Route::get('/sewa', [RentalController::class, 'create'])->name('rental.create');
Route::post('/sewa', [RentalController::class, 'store'])->name('rental.store');
Route::get('/sewa/invoice/{code}', [RentalController::class, 'show'])->name('rental.show');
Route::get('/sewa/lacak', [RentalController::class, 'track'])->name('rental.track');

// Admin Panel Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/rentals', [AdminController::class, 'rentals'])->name('rentals.index');
    Route::patch('/rentals/{rent}/status', [AdminController::class, 'updateRentalStatus'])->name('rentals.updateStatus');
    Route::delete('/rentals/{rent}', [AdminController::class, 'deleteRental'])->name('rentals.destroy');

    Route::get('/products', [AdminController::class, 'products'])->name('products.index');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::put('/products/{product}', [AdminController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{product}', [AdminController::class, 'deleteProduct'])->name('products.destroy');
});

// Backward-compatibility aliases
Route::redirect('/catalog', '/katalog');
Route::redirect('/rents', '/admin/rentals');
Route::redirect('/rents/create', '/sewa');
