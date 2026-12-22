<?php

use App\Http\Controllers\LinkController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::post('/links', [LinkController::class, 'store'])->middleware('throttle:30,1')->name('links.store');

// Matches every one-word path, so keep it last.
Route::get('/{link:code}', [LinkController::class, 'show'])->where('link', '[0-9a-z]+')->name('links.show');
