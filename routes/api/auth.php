<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthenticateController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;


Route::post('/login', [AuthenticateController::class, 'store'])
    ->middleware('guest')
    ->name('login');

Route::post('/logout', [AuthenticateController::class, 'destroy'])
    ->middleware('auth:sanctum')
    ->name('logout');
