<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/products');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
Route::get('/cart', [CartController::class, 'show'])->name('cart.show');
Route::post('/cart/{product}', [CartController::class, 'store'])->name('cart.store');
Route::delete('/cart/{product}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::view('/app', 'app')->name('app');

Route::controller(OrderController::class)->prefix('orders')->name('orders.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->name('store');
    Route::get('/{order}', 'show')->name('show');
    Route::post('/{order}/cancel', 'cancel')->name('cancel');
    Route::post('/{order}/ship', 'ship')->name('ship');
    Route::post('/{order}/refund', 'refund')->name('refund');
    Route::post('/{order}/repeat', 'repeat')->name('repeat');
});

Route::post(
    '/orders/{order}/invoice', [InvoiceController::class, 'store'],
)->name('invoices.store');
