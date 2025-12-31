<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityController;

function activityRoutes($role)
{
    Route::get('', [ActivityController::class, 'index']);
    Route::post('', [ActivityController::class, 'store'])->middleware(["role:$role"]);
    Route::get('{activity}', [ActivityController::class, 'show']);
    Route::put('{activity}', [ActivityController::class, 'update'])->middleware(["role:$role"]);
    Route::delete('{activity}', [ActivityController::class, 'destroy'])->middleware(["role:$role"]);
}

Route::prefix('wilayah/activities')
    ->name('wilayah.activities.')
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        activityRoutes('Pengurus Wilayah');
        // Route::get('', [ActivityController::class, 'index']);
        // Route::post('', [ActivityController::class, 'store'])->middleware(['role:Pengurus Wilayah']);
        // Route::get('{activity}', [ActivityController::class, 'show']);
        // Route::put('{activity}', [ActivityController::class, 'update'])->middleware(['role:Pengurus Wilayah']);
        // Route::delete('{activity}', [ActivityController::class, 'destroy'])->middleware(['role:Pengurus Wilayah']);
    });

Route::prefix('komisariat/activities')
    ->name('komisariat.activities.')
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        activityRoutes('Pengurus Komisariat');
        // Route::get('', [ActivityController::class, 'index']);
        // Route::post('', [ActivityController::class, 'store'])->middleware(['role:Pengurus Komisariat']);
        // Route::get('{activity}', [ActivityController::class, 'show']);
        // Route::put('{activity}', [ActivityController::class, 'update'])->middleware(['role:Pengurus Komisariat']);
        // Route::delete('{activity}', [ActivityController::class, 'destroy'])->middleware(['role:Pengurus Komisariat']);
    });