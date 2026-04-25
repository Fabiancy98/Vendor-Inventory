<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicProductController;
use App\Http\Controllers\VendorOrderController;
use App\Http\Controllers\VendorProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::get('me', [AuthController::class, 'me']);
    });
});

Route::prefix('vendor')->middleware(['auth', 'role:vendor'])->group(function () {
    Route::apiResource('products', VendorProductController::class)->only(['store', 'index', 'show', 'update', 'destroy']);
    Route::get('orders', [VendorOrderController::class, 'vendorOrders']);
    Route::put('orders/{order}/status', [VendorOrderController::class, 'updateStatus']);
});

Route::middleware(['auth', 'role:guest'])->group(function () {
    Route::apiResource('orders', VendorOrderController::class)->only(['store', 'index', 'show']);
});

Route::prefix('products')->group(function () {
    Route::get('/', [PublicProductController::class, 'index']);
    Route::get('/{product}', [PublicProductController::class, 'show']);
});
