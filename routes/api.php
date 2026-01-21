<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\StockLogController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// PUBLIC ROUTES
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// AUTHENTICATED ROUTES
Route::middleware('auth:sanctum')->group(function () {

    // AUTH ROUTES
    Route::post('/logout', [AuthController::class, 'logout']);

    // ADMIN + STAFF ACCESS
    Route::middleware('role:admin,staff')->group(function () {
        // PRODUCT ROUTES
        // Route::apiResource('products', ProductController::class);
        Route::get('/products', [ProductController::class, 'index']);
        Route::post('/product', [ProductController::class, 'store']);
        Route::get('/product/{id}', [ProductController::class, 'show']);
        Route::patch('/product/{id}', [ProductController::class, 'update']);
        Route::delete('/product/{id}', [ProductController::class, 'destroy']);

        // SUPPLIER ROUTES
        // Route::apiResource('suppliers', SupplierController::class);
        Route::get('/suppliers', [SupplierController::class, 'index']);
        Route::post('/supplier', [SupplierController::class, 'store']);
        Route::get('/supplier/{id}', [SupplierController::class, 'show']);
        Route::patch('/supplier/{id}', [SupplierController::class, 'update']);
        Route::delete('/supplier/{id}', [SupplierController::class, 'destroy']);

        // ORDER ROUTES
        // Route::apiResource('orders', OrderController::class);
        Route::get('/orders', [OrderController::class, 'index']);
        Route::post('/order', [OrderController::class, 'store']);
        Route::get('/order/{id}', [OrderController::class, 'show']);
        Route::patch('/order/{id}', [OrderController::class, 'update']);
        Route::delete('/order/{id}', [OrderController::class, 'destroy']);
    });

    // ADMIN ONLY
    Route::middleware('role:admin')->group(function () {
        // STOCK ROUTES
        // Route::apiResource('stocks', StockLogController::class);
        Route::get('/stocks', [StockController::class, 'index']);
        Route::get('/stock/{productId}', [StockController::class, 'show']);
        Route::patch('/stock/{productId}', [StockController::class, 'update']);
        Route::delete('/stock/{productId}', [StockController::class, 'destroy']);

        // STOCK LOG ROUTES
        // Route::apiResource('stocks', StockLogController::class);
        Route::get('/stock-logs', [StockLogController::class, 'index']);
        Route::delete('/stock-log/{id}', [StockLogController::class, 'destroy']);

        // USER ROUTES
        // Route::apiResource('users', StockLogController::class);
        Route::get('/users', [UserController::class, 'index']);
    });

});
