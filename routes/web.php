<?php

use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

// routes/web.php
Route::get('/', fn() => view('home'))->name('home');
Route::get('/about', fn() => view('about'))->name('about');
Route::get('/education', fn() => view('education'))->name('education');
Route::resource('projects', ProjectController::class);


