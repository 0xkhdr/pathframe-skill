<?php

use App\Http\Controllers\GuestController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => ['status' => 'ok']);
Route::get('/tasks', [TaskController::class, 'index']);
Route::get('/tasks/{id}', [TaskController::class, 'show'])->whereNumber('id');

Route::post('/guests', [GuestController::class, 'store']);

Route::get('/posts', [PostController::class, 'index']);
Route::post('/posts', [PostController::class, 'store']);
Route::get('/posts/{post}', [PostController::class, 'show'])->whereNumber('post');
Route::match(['put', 'patch'], '/posts/{post}', [PostController::class, 'update'])->whereNumber('post');
Route::delete('/posts/{post}', [PostController::class, 'destroy'])->whereNumber('post');
