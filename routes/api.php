<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\NewsController;

// Route User (Otomatis dibuat Laravel 11, biarkan saja jika ada)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');

// === COPY DARI SINI ===

// 1. Auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// 2. Berita (Public)
Route::get('/news', [NewsController::class, 'index']);
Route::get('/news/{id}', [NewsController::class, 'show']);

// 3. Berita & Komentar (Perlu Login / Token)
Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/news/{id}/comment', [NewsController::class, 'storeComment']);
    Route::post('/news', [NewsController::class, 'createNews']); 
});