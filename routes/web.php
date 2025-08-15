<?php

use App\Http\Controllers\NewsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::resource('/news', NewsController::class);

Route::group(['middleware' => ['auth', 'admin']], function () {
    Route::resource('/profile', ProfileController::class);
});

Auth::routes(['register' => false]);

Route::resource('/dashboard', HomeController::class);
Route::resource('/post', PostController::class);