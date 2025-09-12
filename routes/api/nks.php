<?php

use App\Http\Controllers\NksController;
use Illuminate\Support\Facades\Route;

Route::prefix('nks')
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        Route::get('', [NksController::class, 'index']);
        Route::post('', [NksController::class, 'store'])->middleware(['role:Pengurus Wilayah']);
        Route::get('{id}', [NksController::class, 'show']);
        Route::put('{id}', [NksController::class, 'update'])->middleware(['role:Pengurus Wilayah']);
        Route::delete('{nks}', [NksController::class, 'destroy'])->middleware(['role:Pengurus Wilayah']);
    });
