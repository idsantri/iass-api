<?php

use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

Route::prefix('members')
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        Route::get('', [MemberController::class, 'index']);
        Route::post('', [MemberController::class, 'store']);
        Route::get('{id}', [MemberController::class, 'show']);
        Route::put('{id}', [MemberController::class, 'update']);
        Route::delete('{id}', [MemberController::class, 'destroy']);
    });
