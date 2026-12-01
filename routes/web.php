<?php

use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TestController::class, 'index'])
    ->name('home');

Route::get('/about', [TestController::class, 'about'])
    ->name('about');

Route::get('/contact', [TestController::class, 'contact'])
    ->name('contact');

Route::get('/login', [TestController::class, 'login'])
    ->name('login');
