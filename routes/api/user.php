<?php

use App\Http\Controllers\CurrentUserController;
use Illuminate\Support\Facades\Route;

Route::prefix('user')
    ->middleware('auth:sanctum')
    ->group(function () {
        Route::get('', [CurrentUserController::class, 'index']);
        Route::put('', [CurrentUserController::class, 'update']);
        Route::put('update-password', [CurrentUserController::class, 'updatePassword']);
    });
