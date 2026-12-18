<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserPreferences;
use \App\Http\Controllers\CartController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:sanctum')->post('/preferences', [UserPreferences::class, 'store']);

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{product}', [ProductController::class, 'show']);

Route::middleware('auth:sanctum')->post('carts', [CartController::class, 'store']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/products/{product}/like', [WishlistController::class, 'store']);
    Route::delete('/products/{product}/like', [WishlistController::class, 'destroy']);
    Route::get('/wishlist', [WishlistController::class, 'index']);
});

require __DIR__.'/auth.php';
