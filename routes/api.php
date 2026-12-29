<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CommentController;

Route::name('api.')->group(function () {

    // Public authentication routes
    Route::middleware('throttle:10,1')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
    });

    // Public read-only routes
    Route::apiResource('posts', PostController::class)
        ->only(['index', 'show']);

    Route::apiResource('categories', CategoryController::class)
        ->only(['index', 'show']);

    Route::get('posts/{post}/comments', [
        CommentController::class, 'index'
    ])->name('comments.index');

    Route::get('comments/{comment}', [
        CommentController::class, 'show'
    ])->name('comments.show');

    // Protected JWT routes
    Route::middleware('auth:api')->group(function () {

        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);

        Route::apiResource('posts', PostController::class)
            ->only(['store', 'update', 'destroy']);

        Route::apiResource('categories', CategoryController::class)
            ->only(['store', 'update', 'destroy']);

        Route::post('posts/{post}/comments', [
            CommentController::class, 'store'
        ])->name('comments.store');

        Route::put('comments/{comment}', [
            CommentController::class, 'update'
        ])->name('comments.update');

        Route::delete('comments/{comment}', [
            CommentController::class, 'destroy'
        ])->name('comments.destroy');

    });

});