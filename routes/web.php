<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;

Route::get('/', function () {
    return view('home');
});

Route::resource('users', UserController::class);
Route::resource('tasks', TaskController::class);
Route::resource('posts', PostController::class);
Route::resource('comments', CommentController::class);
