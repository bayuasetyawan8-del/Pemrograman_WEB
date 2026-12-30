<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CollectionController;
use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

// Public
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::apiResource('media', MediaController::class)->only(['index', 'show'])->parameters(['media' => 'media']);

// Protected: harus login
Route::middleware('auth:api')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Hanya akun sendiri
    Route::middleware('own')->prefix('users/{user}')->group(function () {
        Route::get('/', [UserController::class, 'show']);
        Route::get('/collection', [UserController::class, 'collection']);
        Route::post('/collection/{media}', [CollectionController::class, 'store']);
        Route::delete('/collection/{media}', [CollectionController::class, 'destroy']);
    });

    // Creator Studio
    Route::middleware('role:creator')->prefix('creator')->name('creator.')->group(function () {
        Route::apiResource('media', MediaController::class)->parameters(['media' => 'media']);
    });
});
