<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthenticateController;

Route::post('/login', [AuthenticateController::class, 'store'])
    ->middleware('guest')
    ->name('login');

Route::post('/logout', [AuthenticateController::class, 'destroy'])
    ->middleware('auth:sanctum')
    ->name('logout');
