<?php

use App\Http\Controllers\ConverController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

Route::get('/homes', [ConverController::class, 'index'])->name('homes.index');
Route::post('/homes', [ConverController::class, 'index'])->name('homes.post');
Auth::routes();

Route::get('/home', [ConverController::class, 'index'])->name('home');
Route::post('/home', [ConverController::class, 'index'])->name('home');