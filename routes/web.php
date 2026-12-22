<?php

use App\Http\Controllers\LinkController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::post('/make', [LinkController::class, 'make'])->name('make');
Route::get('/{code}', [LinkController::class, 'get'])->where('code', '[0-9a-z]+')->name('link');
