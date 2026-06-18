<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\HealthController;

/*
|--------------------------------------------------------------------------
| API Routes - laravel-cd-demo
|--------------------------------------------------------------------------
*/

// Health check endpoint — digunakan oleh pipeline CI/CD GitHub Actions
Route::get('/health', [HealthController::class, 'check']);

// Task CRUD routes
Route::get('/tasks',        [TaskController::class, 'index']);
Route::post('/tasks',       [TaskController::class, 'store']);
Route::put('/tasks/{id}',   [TaskController::class, 'toggle']);
Route::delete('/tasks/{id}',[TaskController::class, 'destroy']);
