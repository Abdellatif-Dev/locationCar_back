<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CarController;
use App\Http\Controllers\Api\CommandeController;
use App\Http\Controllers\Api\NotificationController;

Route::post('/login', [AuthController::class, 'login']);
Route::get('/cars', [CarController::class, 'index']);
Route::get('/cars/{id}', [CarController::class, 'show']);
Route::get('/cars/{id}/reserved-dates', [CarController::class, 'getReservedDates']);


Route::post('/commandes', [CommandeController::class, 'store']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Admin Car Management
    Route::post('/cars', [CarController::class, 'store']);
    Route::put('/cars/{id}', [CarController::class, 'update']);
    Route::delete('/cars/{id}', [CarController::class, 'destroy']);
    Route::delete('/cars/images/{imageId}', [CarController::class, 'deleteImage']);

    // Admin Commandes
    Route::get('/commandes', [CommandeController::class, 'index']);
    Route::patch('/commandes/{id}/status', [CommandeController::class, 'updateStatus']);
    Route::delete('/commandes/{id}', [CommandeController::class, 'destroy']);
    // Admin Notifications
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
});
