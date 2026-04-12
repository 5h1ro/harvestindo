<?php

use App\Http\Controllers\Api\CategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PostController;

Route::middleware(['api.tenant.subdomain'])->group(function () {
    Route::get('/posts', [PostController::class , 'index']);
    Route::get('/posts/popular', [PostController::class , 'popular']);
    Route::get('/posts/pinned', [PostController::class , 'pinned']);
    Route::get('/posts/{slug}', [PostController::class , 'show']);

    Route::get('/categories', [CategoryController::class , 'index']);
});