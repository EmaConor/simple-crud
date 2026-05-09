<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/products', [ProductController::class, 'read'])->name('read_products');

Route::get('/products/create', [ProductController::class, 'create'])->name('create_product');
Route::post('/products/store', [ProductController::class, 'store'])->name('store_product');

Route::put('/products/{product}', [ProductController::class, 'update'])->name('update_product');

Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('destroy_product');