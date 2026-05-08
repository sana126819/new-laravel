<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\HomeController;
Route::get('/', function () {
    return view('welcome');
});

// SHOW all posts
Route::get('/posts', [PostController::class, 'index']);

// SHOW form to CREATE
Route::get('/posts/create', [PostController::class, 'create']);

// SAVE new post
Route::post('/posts', [PostController::class, 'store']);

// SHOW form to EDIT
Route::get('/posts/{id}/edit', [PostController::class, 'edit']);

// UPDATE existing post
Route::put('/posts/{id}', [PostController::class, 'update']);

// ⭐ DELETE post - THIS IS THE ONE YOU ARE MISSING ⭐
Route::delete('/posts/{id}', [PostController::class, 'destroy']);


// dashboard routing here
Route::get('/dashboard', [PostController::class, 'dashboard']);

// for home page
Route::get('/', [HomeController::class, 'index']);