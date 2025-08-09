<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\PostController;
use Illuminate\Support\Facades\Route;



Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/posts/my-posts', [PostController::class, 'myPosts'])->name('api.posts.my-posts');
    Route::get('/posts/others', [PostController::class, 'othersPosts'])->name('api.posts.others');
    Route::post('/posts', [PostController::class, 'store'])->name('api.posts.store');g
});
