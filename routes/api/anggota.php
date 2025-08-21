<?php

use App\Http\Controllers\AnggotaController;
use Illuminate\Support\Facades\Route;

Route::prefix('anggota')
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        Route::get('', [AnggotaController::class, 'index']);
        Route::post('', [AnggotaController::class, 'store']);
        Route::get('{id}', [AnggotaController::class, 'show']);
        Route::put('{id}', [AnggotaController::class, 'update']);
        Route::delete('{id}', [AnggotaController::class, 'destroy']);
    });
