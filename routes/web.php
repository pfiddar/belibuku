<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::get('/book', [BookController::class, 'index'])->name('book');
Route::get('/book/{id}', [BookController::class, 'show'])->name('book-detail');

