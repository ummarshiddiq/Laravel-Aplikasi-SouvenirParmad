<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('admin.products.index');
})->name('home');

// Admin Product Routes
Route::prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/products', [ProductController::class, 'index'])
            ->name('products.index');

        Route::post('/products', [ProductController::class, 'store'])
            ->name('products.store');

    });
