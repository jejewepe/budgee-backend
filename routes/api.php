<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\RecommendationController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // test endpoint
    Route::get('/me', function (Request $request) {
        return $request->user();
    });
});
Route::middleware('auth:sanctum')->group(function(){
    Route::post('/orders', [OrderController::class, 'store']);
});
Route::get('/orders/preview', [OrderController::class, 'preview'])
    ->middleware('auth:sanctum');
Route::middleware('auth:sanctum')->get(
  '/recommendation/personalized',
  [RecommendationController::class, 'personalized']
);

Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/locations', [LocationController::class, 'index']);
Route::get('/products', [ProductController::class, 'index']);
