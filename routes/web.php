<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\ProductController;
use App\Http\Controllers\Web\OrderController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Trang chủ - Danh sách sản phẩm
Route::get('/', [ProductController::class, 'index'])->name('products.index');

// Đơn hàng
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/orders/create/{product}', [OrderController::class, 'create'])->name('orders.create');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
