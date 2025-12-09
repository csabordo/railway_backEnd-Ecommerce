<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;

// --------------------
// Public API Routes
// --------------------

// Authentication
Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);

// Products (read-only)
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);

// Serve images
Route::get('/images/{path}', function ($path) {
    $filePath = Storage::disk('public')->path($path);
    if (!file_exists($filePath)) {
        abort(404, 'Image not found.');
    }
    return response()->file($filePath);
})->where('path', '.*');

// --------------------
// Protected Routes (Sanctum Authentication)
// --------------------
Route::middleware(['auth:sanctum'])->group(function () {

    // User profile
    Route::get('/profile', [UserController::class, 'profile']);
    Route::post('/profile/shipping', [UserController::class, 'updateShipping']);

    // Cart routes
    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'index']);
        Route::post('add', [CartController::class, 'add']);
        Route::patch('update/{id}', [CartController::class, 'updateQuantity']);
        Route::delete('remove/{id}', [CartController::class, 'remove']);
    });

    // Orders
    Route::prefix('orders')->group(function () {
        Route::post('/', [OrderController::class, 'placeOrder']);
        Route::get('/history', [OrderController::class, 'history']);
    });
   
    Route::post('/products', [ProductController::class, 'store']);     // Create
    Route::put('/products/{id}', [ProductController::class, 'update']);  // Update
    Route::delete('/products/{id}', [ProductController::class, 'destroy']); // Delete
});