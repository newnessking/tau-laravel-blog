<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CommentController;

Route::name('api.')->group(function () {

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

});