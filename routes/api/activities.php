<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WilayahActivityController;
use App\Http\Controllers\KomisariatActivityController;

Route::prefix('wilayah/activities')
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        Route::get('', [WilayahActivityController::class, 'index']);
        Route::post('', [WilayahActivityController::class, 'store'])->middleware(['role:Pengurus Wilayah']);
        Route::get('{id}', [WilayahActivityController::class, 'show']);
        Route::put('{id}', [WilayahActivityController::class, 'update'])->middleware(['role:Pengurus Wilayah']);
        Route::delete('{nks}', [WilayahActivityController::class, 'destroy'])->middleware(['role:Pengurus Wilayah']);
    });

Route::prefix('komisariat/activities')
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        Route::get('', [KomisariatActivityController::class, 'index']);
        Route::post('', [KomisariatActivityController::class, 'store'])->middleware(['role:Pengurus Komisariat']);
        Route::get('{id}', [KomisariatActivityController::class, 'show']);
        Route::put('{id}', [KomisariatActivityController::class, 'update'])->middleware(['role:Pengurus Komisariat']);
        Route::delete('{id}', [KomisariatActivityController::class, 'destroy'])->middleware(['role:Pengurus Komisariat']);
    });
