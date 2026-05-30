<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('throttle:api')->group(function (): void {
    Route::get('/projects', [\App\Http\Controllers\ProjectController::class, 'index']);
    Route::get('/projects/{project}', [\App\Http\Controllers\ProjectController::class, 'show']);
    Route::get('/stacks', [\App\Http\Controllers\StackController::class, 'index']);
    Route::get('/stacks/{stack}', [\App\Http\Controllers\StackController::class, 'show']);
});

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::post('/login', [\App\Http\Controllers\Admin\AuthController::class, 'login'])
        ->middleware('throttle:admin-auth');

    Route::middleware(['auth:sanctum', 'admin', 'throttle:api'])->group(function (): void {
        Route::get('/me', [\App\Http\Controllers\Admin\AuthController::class, 'me']);
        Route::post('/logout', [\App\Http\Controllers\Admin\AuthController::class, 'logout']);

        Route::apiResource('users', \App\Http\Controllers\Admin\UserController::class);
        Route::apiResource('projects', \App\Http\Controllers\Admin\ProjectController::class);
        Route::post('/projects/{project}', [\App\Http\Controllers\Admin\ProjectController::class, 'update']);
        Route::apiResource('stacks', \App\Http\Controllers\Admin\StackController::class);
    });
});
