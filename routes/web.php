<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
});

Route::get('/book', function(){
    return view('pages.book');
})->name('book');
