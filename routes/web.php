<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('auth');
});

Route::get('/register', function () {
    return view('auth');
});

Route::get('/creator-studio', function () {
    return view('creator-studio');
});
