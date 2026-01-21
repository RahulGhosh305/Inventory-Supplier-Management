<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\StockLogController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

// PUBLIC ROUTES
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// AUTHENTICATED ROUTES
Route::middleware('auth:sanctum')->group(function () {

    // ADMIN + STAFF ACCESS
    Route::middleware('role:admin,staff')->group(function () {
        // Route::apiResource('products', ProductController::class);
        Route::post('/logout', [AuthController::class, 'logout']);

        // PRODUCT ROUTES
        Route::get('/products', [ProductController::class, 'index']);
        Route::post('/product', [ProductController::class, 'store']);
        Route::get('/product/{id}', [ProductController::class, 'show']);
        Route::patch('/product/{id}', [ProductController::class, 'update']);
        Route::delete('/product/{id}', [ProductController::class, 'destroy']);

        // SUPPLIER ROUTES
        Route::get('/suppliers', [SupplierController::class, 'index']);
        Route::post('/supplier', [SupplierController::class, 'store']);
        Route::get('/supplier/{id}', [SupplierController::class, 'show']);
        Route::patch('/supplier/{id}', [SupplierController::class, 'update']);
        Route::delete('/supplier/{id}', [SupplierController::class, 'destroy']);

        // ORDER ROUTES
        Route::get('/orders', [OrderController::class, 'index']);
        Route::post('/order', [OrderController::class, 'store']);
        Route::get('/order/{id}', [OrderController::class, 'show']);
        Route::patch('/order/{id}', [OrderController::class, 'update']);
        Route::delete('/order/{id}', [OrderController::class, 'destroy']);

        // STOCK ROUTES
        Route::get('/stocks', [StockController::class, 'index']);
        Route::get('/stock/{productId}', [StockController::class, 'show']);
    });

    // ADMIN ONLY
    Route::middleware('role:admin')->group(function () {
        // STOCK ROUTES
        Route::patch('/stock/{productId}', [StockController::class, 'update']);
        Route::delete('/stock/{productId}', [StockController::class, 'destroy']);

        // STOCK LOG ROUTES
        Route::get('/stock-logs', [StockLogController::class, 'index']);
        Route::delete('/stock-log/{id}', [StockLogController::class, 'destroy']);

        // USER ROUTES
        Route::get('/users', [UserController::class, 'index']);
    });

});
