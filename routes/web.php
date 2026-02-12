<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('post', [PostController::class, 'store']);
Route::get('index', [PostController::class, 'index']);

