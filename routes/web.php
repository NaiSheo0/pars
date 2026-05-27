<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('static.home');
});

Route::get('/favorite', function () {
    return view('static.favorite');
});

Route::get('/errors', function () {
    return view('static.errors');
});
