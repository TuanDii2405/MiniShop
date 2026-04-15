<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Các route API được truy cập qua prefix /api
| Ví dụ: GET /api/products, POST /api/orders, DELETE /api/orders/{id}
|
*/

// Sản phẩm
Route::get('/products', [ProductController::class, 'index']);

// Đơn hàng
Route::apiResource('orders', OrderController::class)->only(['index', 'store', 'destroy']);
