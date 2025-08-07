<?php

use App\Http\Controllers\Api\V1\Comment\CommentController;
use App\Http\Controllers\Api\V1\Post\PostController;
use App\Http\Controllers\Api\V1\User\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('users')->name('users.')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::post('/', [UserController::class, 'store'])->name('store');
    Route::get('{user}', [UserController::class, 'show'])->name('show');
    Route::put('{user}', [UserController::class, 'update'])->name('update');
    Route::delete('{user}', [UserController::class, 'destroy'])->name('destroy');

    Route::get('/{user}/posts', [PostController::class, 'byUser']);
    Route::get('{user}/comments', [CommentController::class, 'byUser'])->name('comments');
});

Route::prefix('posts')->name('posts.')->group(function () {
    Route::get('/', [PostController::class, 'index'])->name('index');
    Route::post('/', [PostController::class, 'store'])->name('store');
    Route::get('{post}', [PostController::class, 'show'])->name('show');
    Route::put('{post}', [PostController::class, 'update'])->name('update');
    Route::delete('{post}', [PostController::class, 'destroy'])->name('destroy');

    Route::get('{post}/comments', [CommentController::class, 'byPost'])->name('comments');
});


Route::prefix('comments')->name('comments.')->group(function () {
    Route::get('/', [CommentController::class, 'index'])->name('index');
    Route::post('/', [CommentController::class, 'store'])->name('store');
    Route::get('{comment}', [CommentController::class, 'show'])->name('show');
    Route::put('{comment}', [CommentController::class, 'update'])->name('update');
    Route::delete('{comment}', [CommentController::class, 'destroy'])->name('destroy');
});
