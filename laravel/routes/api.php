<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\OrderItemController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\TableController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/tables', [TableController::class, 'index']);

    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::post('/orders/{order}/payments', [PaymentController::class, 'store']);

    Route::get('/order-items', [OrderItemController::class, 'index']);
    Route::patch('/order-items/{orderItem}', [OrderItemController::class, 'update']);
    Route::post('/order-items/{orderItem}/confirm-weight', [OrderItemController::class, 'confirmWeight']);
});
