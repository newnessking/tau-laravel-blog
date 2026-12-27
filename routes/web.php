<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Category routes
    Route::resource('categories', CategoryController::class)
        ->except(['show']);

    // Blog post routes
    Route::resource('posts', PostController::class);

    // Comment routes
    Route::post('/posts/{post}/comments',
        [CommentController::class, 'store'])
        ->name('comments.store');

    Route::put('/comments/{comment}',
        [CommentController::class, 'update'])
        ->name('comments.update');

    Route::delete('/comments/{comment}',
        [CommentController::class, 'destroy'])
        ->name('comments.destroy');

});

require __DIR__.'/auth.php';