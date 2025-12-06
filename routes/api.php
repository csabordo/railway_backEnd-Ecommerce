<?php


use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage; // <-- This is required
use App\Http\Controllers\ProductController;

// Product API routes
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::post('/products', [ProductController::class, 'store']);
Route::put('/products/{id}', [ProductController::class, 'update']);
Route::delete('/products/{id}', [ProductController::class, 'destroy']);

Route::get('images/{path}', function ($path) {
    $filePath = Storage::disk('public')->path($path); // get absolute path

    if (!file_exists($filePath)) {
        abort(404, 'Image not found.');
    }

    return response()->file($filePath);
})->where('path', '.*');