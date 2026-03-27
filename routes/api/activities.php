<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityController;

Route::prefix('activities')->name('activities.')
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        Route::get('', [ActivityController::class, 'index'])->name('index');
        Route::post('', [ActivityController::class, 'store'])->name('store'); // ->middleware(['check.lingkup.role']);
        Route::get('{id}', [ActivityController::class, 'show'])->name('show');
        Route::put('{id}', [ActivityController::class, 'update'])->name('update'); // ->middleware(['check.lingkup.role']);
        Route::delete('{id}', [ActivityController::class, 'destroy'])->name('destroy');// ->middleware(['check.lingkup.role']);
    });
