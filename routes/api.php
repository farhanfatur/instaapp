<?php

use App\Presentation\Controllers\Api\AuthController;
use App\Presentation\Controllers\Api\CommentController;
use App\Presentation\Controllers\Api\LikeController;
use App\Presentation\Controllers\Api\PostController;
use App\Presentation\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Public post browsing (with optional auth for personalization)
Route::get('/posts', [PostController::class, 'index']);
Route::get('/posts/{post}', [PostController::class, 'show'])->where('post', '[0-9]+');
Route::get('/users/{username}', [UserController::class, 'show']);
Route::get('/users/{username}/posts', [PostController::class, 'userPosts']);
Route::get('/users/{username}/followers', [UserController::class, 'followers']);
Route::get('/users/{username}/following', [UserController::class, 'following']);
Route::get('/search/users', [UserController::class, 'search']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/profile', [AuthController::class, 'updateProfile']);

    // Feed
    Route::get('/feed', [PostController::class, 'feed']);

    // Posts
    Route::post('/posts', [PostController::class, 'store']);
    Route::put('/posts/{post}', [PostController::class, 'update'])->where('post', '[0-9]+');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->where('post', '[0-9]+');

    // Likes
    Route::post('/posts/{post}/like', [LikeController::class, 'toggle'])->where('post', '[0-9]+');
    Route::get('/posts/{post}/likers', [LikeController::class, 'likers'])->where('post', '[0-9]+');

    // Comments
    Route::get('/posts/{post}/comments', [CommentController::class, 'index'])->where('post', '[0-9]+');
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->where('post', '[0-9]+');
    Route::put('/comments/{comment}', [CommentController::class, 'update'])->where('comment', '[0-9]+');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->where('comment', '[0-9]+');

    // User actions
    Route::post('/users/{user}/follow', [UserController::class, 'follow']);
    Route::delete('/users/{user}/follow', [UserController::class, 'unfollow']);
});
