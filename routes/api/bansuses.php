<?php

use App\Http\Controllers\BansusController;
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
