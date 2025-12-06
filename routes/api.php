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

// Products (Read-only access)
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);

// Serve images from storage
Route::get('/images/{path}', function ($path) {
    $filePath = Storage::disk('public')->path($path);

    if (!file_exists($filePath)) {
        abort(404, 'Image not found.');
    }

    return response()->file($filePath);
})->where('path', '.*');

// --------------------
// Protected Routes (Sanctum Authentication Required)
// --------------------
Route::middleware(['auth:sanctum'])->group(function () {

    // User Profile & Shipping
    Route::get('/profile', [UserController::class, 'profile']);
    Route::post('/profile/shipping', [UserController::class, 'updateShipping']);

    // Cart Routes (prefix: /cart)
    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'index']); // Get all cart items
        Route::post('add', [CartController::class, 'add']); // Add to cart
        Route::patch('update/{id}', [CartController::class, 'updateQuantity']); // Update quantity
        Route::delete('remove/{id}', [CartController::class, 'remove']); // Remove from cart
    });

    // Order Routes (prefix: /orders)
    Route::prefix('orders')->group(function () {
        Route::post('/', [OrderController::class, 'placeOrder']); // Place order
        Route::get('/history', [OrderController::class, 'history']); // Order history
    });

    // --------------------
    // Admin-only Product Management Routes
    // --------------------
    Route::middleware(['is_admin'])->group(function () {
        Route::post('/products', [ProductController::class, 'store']); // Create product
        Route::put('/products/{id}', [ProductController::class, 'update']); // Update product
        Route::delete('/products/{id}', [ProductController::class, 'destroy']); // Delete product
    });
});
