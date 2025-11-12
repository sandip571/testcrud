<?php

use Illuminate\Support\Facades\Route;
use Sandipmahto\TestCrud\Http\Controllers\ProductController;

Route::prefix('testcrud')->group(function () {
    Route::get('/products', [ProductController::class, 'index']);
    Route::post('/products', [ProductController::class, 'store']);
    Route::get('/products/{id}', [ProductController::class, 'show']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);
});
