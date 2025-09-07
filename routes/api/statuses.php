<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StatusController;

Route::prefix('statuses')
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        Route::get('', [StatusController::class, 'index']);
        Route::post('', [StatusController::class, 'store'])->middleware(['role:Pengurus Komisariat']);
        Route::get('{id}', [StatusController::class, 'show']);
        Route::put('{id}', [StatusController::class, 'update'])->middleware(['role:Pengurus Komisariat']);
        Route::delete('{id}', [StatusController::class, 'destroy'])->middleware(['role:Pengurus Komisariat']);
    });
