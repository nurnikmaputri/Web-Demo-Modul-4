<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MediaController;

Route::apiResource('media', MediaController::class)
    ->parameters(['media' => 'media']);


use App\Http\Controllers\CollectionController;

Route::get('/users/{user}/collection', [
    CollectionController::class,
    'index'
]);

Route::post('/users/{user}/collection/{media}', [
    CollectionController::class,
    'store'
]);

Route::delete('/users/{user}/collection/{media}', [
    CollectionController::class,
    'destroy'
]);
