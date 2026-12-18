<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\CollectionController;

// ROUTE PUBLIC: Register dan Login
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// ROUTE PROTECTED: Harus menggunakan token JWT
Route::middleware('auth:api')->group(function () {

    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);

    // Collection
    Route::get('/users/{user}/collection', [CollectionController::class, 'index']);
    Route::post('/users/{user}/collection/{media}', [CollectionController::class, 'store']);
    Route::delete('/users/{user}/collection/{media}', [CollectionController::class, 'destroy']);
});

// MEDIA PUBLIC: Semua pengguna boleh melihat media
Route::apiResource('media', MediaController::class)
    ->only(['index', 'show'])
    ->parameters(['media' => 'media']);

// CREATOR STUDIO: Hanya Creator yang boleh mengelola media
Route::middleware(['auth:api', 'role:creator'])->group(function () {

    Route::post('/media', [MediaController::class, 'store']);
    Route::put('/media/{media}', [MediaController::class, 'update']);
    Route::patch('/media/{media}', [MediaController::class, 'update']);
    Route::delete('/media/{media}', [MediaController::class, 'destroy']);

});
