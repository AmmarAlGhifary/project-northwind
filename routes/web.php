<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;

Route::get('/produk', [ProductController::class, 'index'])->name('produk.index');

Route::get('/produk/create', [ProductController::class, 'create'])->name('produk.create');
Route::post('/produk', [ProductController::class, 'store'])->name('produk.store');

Route::get('/produk/{id}/edit', [ProductController::class, 'edit'])->name('produk.edit');
Route::put('/produk/{id}', [ProductController::class, 'update'])->name('produk.update');
Route::get('/produk/export-excel', [ProductController::class, 'export'])->name('produk.export');
Route::get('/produk/{id}', [ProductController::class, 'show'])->name('produk.show');
Route::delete('/produk/{id}', [ProductController::class, 'destroy'])->name('produk.destroy');

Route::get('/orders/export-excel', [OrderController::class, 'export'])->name('orders.export');
Route::resource('orders', OrderController::class);
Route::post('/orders/{id}/details', [App\Http\Controllers\OrderController::class, 'storeDetail'])->name('orders.details.store');

Route::get('/', function () {
    return view('dashboard');
})->name('home');
