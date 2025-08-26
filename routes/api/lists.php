<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ListController;

Route::prefix('lists')->group(function () {
    Route::get('{key}', [ListController::class, 'getByKey']);

    Route::middleware(['auth:sanctum', 'force.password.change'])->group(function () {
        Route::get('', [ListController::class, 'index']);
        Route::post('', [ListController::class, 'store']);
        Route::get('{id}', [ListController::class, 'show'])->where('id', '[0-9]+');
        Route::put('{id}', [ListController::class, 'update']);
        Route::delete('{id}', [ListController::class, 'destroy']);
    });
});
