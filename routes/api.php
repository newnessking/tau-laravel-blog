
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CommentController;

Route::prefix('v1')->name('api.v1.')->group(function () {

    Route::prefix('auth')->name('auth.')->group(function () {

        Route::middleware('throttle:10,1')->group(function () {
            Route::post('register', [AuthController::class, 'register'])->name('register');
            Route::post('login', [AuthController::class, 'login'])->name('login');
        });

        Route::middleware('auth:api')->group(function () {
            Route::get('me', [AuthController::class, 'me'])->name('me');
            Route::post('logout', [AuthController::class, 'logout'])->name('logout');
            Route::post('refresh', [AuthController::class, 'refresh'])->name('refresh');
        });
    });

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

    Route::middleware('auth:api')->group(function () {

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
