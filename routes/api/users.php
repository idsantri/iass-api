<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('users')
    ->middleware(['auth:sanctum', 'force.password.change', 'role:Admin'])
    ->group(function () {
        Route::get('', [UserController::class, 'index']);
        Route::post('', [UserController::class, 'store']);
        Route::get('{user}', [UserController::class, 'show']);
        Route::put('{user}', [UserController::class, 'update']);
        Route::put('{id}/role', [UserController::class, 'updateRole']);
        Route::delete('{user}', [UserController::class, 'destroy']);
    });
