<?php

use App\Http\Controllers\BansusController;
use App\Http\Controllers\BansusPositionController;
use App\Http\Controllers\BansusStatusController;
use Illuminate\Support\Facades\Route;

Route::prefix('bansuses')
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        Route::get('', [BansusController::class, 'index']);
        Route::post('', [BansusController::class, 'store'])->middleware(['role:Admin Anggota']); // TODO: change role as needed
        Route::get('{id}', [BansusController::class, 'show']);
        Route::put('{id}', [BansusController::class, 'update'])->middleware(['role:Admin Anggota']); // TODO: change role as needed
        Route::delete('{id}', [BansusController::class, 'destroy'])->middleware(['role:Admin Anggota']); // TODO: change role as needed
    });

Route::prefix('bansus-statuses')
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        Route::get('', [BansusStatusController::class, 'index']);
        Route::post('', [BansusStatusController::class, 'store'])->middleware(['role:Admin Anggota']); // TODO: change role as needed
        Route::get('{id}', [BansusStatusController::class, 'show']);
        Route::put('{id}', [BansusStatusController::class, 'update'])->middleware(['role:Admin Anggota']); // TODO: change role as needed
        Route::delete('{id}', [BansusStatusController::class, 'destroy'])->middleware(['role:Admin Anggota']); // TODO: change role as needed
    });

Route::prefix('bansus-positions')
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        Route::get('', [BansusPositionController::class, 'index']);
        Route::post('', [BansusPositionController::class, 'store'])->middleware(['role:Admin Anggota']); // TODO: change role as needed
        Route::get('{id}', [BansusPositionController::class, 'show']);
        Route::put('{id}', [BansusPositionController::class, 'update'])->middleware(['role:Admin Anggota']); // TODO: change role as needed
        Route::delete('{id}', [BansusPositionController::class, 'destroy'])->middleware(['role:Admin Anggota']); // TODO: change role as needed
    });
