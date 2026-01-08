<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CartController;
use App\Http\Controllers\API\CartItemController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\OrderController;
use App\Http\Controllers\Api\ProductController as ApiProductController;
use App\Http\Controllers\PlumberRequestController;

Route::prefix('v1')->group(function () {
    // Public routes
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);
    
    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        // Auth routes
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh-token', [AuthController::class, 'refreshToken']);
        Route::get('me', [AuthController::class, 'me']);
        
        // User routes
        Route::get('profile', [UserController::class, 'profile']);
        Route::put('profile', [UserController::class, 'update']);
        
        // Category routes
        Route::apiResource('categories', CategoryController::class);
        
        // Product routes
        Route::apiResource('products', ProductController::class);
        
        // Cart routes
        Route::get('cart', [CartController::class, 'show']);
        Route::post('cart/items', [CartController::class, 'addItem']);
        Route::put('cart/items/{id}', [CartController::class, 'updateItem']);
        Route::delete('cart/items/{id}', [CartController::class, 'removeItem']);
        
        // Order routes
        Route::apiResource('orders', OrderController::class);

        // Sipariş rotaları
        Route::get('/orders', [App\Http\Controllers\OrderController::class, 'index']);
        Route::get('/orders/{id}', [App\Http\Controllers\OrderController::class, 'show']);
        Route::post('/orders', [App\Http\Controllers\OrderController::class, 'placeOrder']);
        Route::patch('/orders/{id}/status', [App\Http\Controllers\OrderController::class, 'updateStatus']);
        Route::post('/orders/{id}/cancel', [App\Http\Controllers\OrderController::class, 'cancel']);

        // Plumber Request routes
        Route::post('/plumber/detect-unit', [PlumberRequestController::class, 'detectUnit']);
        Route::post('/plumber-requests', [PlumberRequestController::class, 'store']);
    });

    // Ürünler için endpoint'ler
    Route::get('/products', [ApiProductController::class, 'index']);
    Route::get('/products/{id}', [ApiProductController::class, 'show']);
    
    // Kategoriler için endpoint'ler
    Route::get('/categories', [ApiProductController::class, 'categories']);
    
    // Arama için endpoint
    Route::get('/search', [ApiProductController::class, 'search']);
}); 