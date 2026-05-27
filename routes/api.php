<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthUserController,
    ProductController,
    StoreController,
    CategoryController
};


Route::post('/login', [AuthUserController::class, 'login']);

// Authenticated routes
Route::middleware('auth:sanctum')->group(function () {

    Route::prefix('products')->group(function () {
        Route::get('/list', [ProductController::class, 'list']);
        Route::post('/create', [ProductController::class, 'create']);
        Route::post('/update/{id}', [ProductController::class, 'update']);
        Route::post('/delete/{id}', [ProductController::class, 'delete']);
    });

    Route::prefix('stores')->group(function () {
        Route::get('/list', [StoreController::class, 'list']);
    });

    Route::prefix('categories')->group(function () {
        Route::get('/list', [CategoryController::class, 'list']);
    });
});
