<?php

use App\Http\Controllers\KomisariatActivityController;
use Illuminate\Support\Facades\Route;

Route::prefix('komisariat-activities')
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        Route::get('', [KomisariatActivityController::class, 'index']);
        Route::post('', [KomisariatActivityController::class, 'store'])->middleware(['role:Pengurus Komisariat']);
        Route::get('{id}', [KomisariatActivityController::class, 'show']);
        Route::put('{id}', [KomisariatActivityController::class, 'update'])->middleware(['role:Pengurus Komisariat']);
        Route::delete('{id}', [KomisariatActivityController::class, 'destroy'])->middleware(['role:Pengurus Komisariat']);
    });
