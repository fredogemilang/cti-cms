<?php

use Illuminate\Support\Facades\Route;
use Plugins\Posts\Http\Controllers\Api\PostAdminController;
use Plugins\Posts\Http\Controllers\Api\PostPublicController;

Route::middleware('api.cors')->prefix('api/v1')->group(function () {
    // Public Posts API
    Route::middleware('throttle:60,1')->group(function () {
        Route::get('/posts', [PostPublicController::class, 'index']);
        Route::get('/posts/categories', [PostPublicController::class, 'categories']);
        Route::get('/posts/{slug}', [PostPublicController::class, 'show']);
    });

    // Admin Posts Management CRUD API
    Route::prefix('admin')->middleware(['api.auth:admin', 'throttle:60,1'])->group(function () {
        Route::get('/posts', [PostAdminController::class, 'index'])->middleware('permission:posts.view');
        Route::post('/posts', [PostAdminController::class, 'store'])->middleware('permission:posts.create');
        Route::put('/posts/{id}', [PostAdminController::class, 'update'])->middleware('permission:posts.edit');
        Route::delete('/posts/{id}', [PostAdminController::class, 'destroy'])->middleware('permission:posts.delete');
    });
});
