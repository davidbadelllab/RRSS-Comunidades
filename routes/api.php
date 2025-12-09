<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\CommunityController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\NewsController;
use Illuminate\Support\Facades\Route;

// Rutas de autenticación
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Rutas protegidas
Route::middleware('auth:sanctum')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::post('/export-community-data', [DashboardController::class, 'exportCommunityData']);

    // Noticias
    Route::prefix('news')->group(function () {
        Route::get('/all', [NewsController::class, 'all']);
        Route::get('/', [NewsController::class, 'index']);
        Route::post('/', [NewsController::class, 'store']);
        Route::post('/{news}/react', [NewsController::class, 'react']);
        Route::post('/{news}/toggle-like', [NewsController::class, 'toggleLike']);
    });

    // Comentarios
    Route::prefix('news/{news}/comments')->group(function () {
        Route::get('/', [CommentController::class, 'index']);
        Route::post('/', [CommentController::class, 'store']);
        Route::delete('/{comment}', [CommentController::class, 'destroy']);
    });

    // Comunidades
    Route::apiResource('communities', CommunityController::class);
    Route::prefix('communities')->group(function () {
        Route::post('/{community}/join', [CommunityController::class, 'join']);
        Route::post('/{community}/leave', [CommunityController::class, 'leave']);
        Route::post('/{community}/toggle-admin', [CommunityController::class, 'toggleAdmin']);

        // Noticias de comunidad
        Route::prefix('{community}/news')->group(function () {
            Route::get('/', [NewsController::class, 'index']);
            Route::post('/', [NewsController::class, 'store']);
            Route::get('/{news}', [NewsController::class, 'show']);
            Route::put('/{news}', [NewsController::class, 'update']);
            Route::delete('/{news}', [NewsController::class, 'destroy']);
            Route::post('/{news}/publish', [NewsController::class, 'publish']);
            Route::post('/{news}/unpublish', [NewsController::class, 'unpublish']);
        });
    });

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
});
