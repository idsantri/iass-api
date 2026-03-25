<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityNoteController;

Route::prefix('notes')->name('activity_notes.')
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        Route::get('', [ActivityNoteController::class, 'index'])->name('index');
        Route::post('', [ActivityNoteController::class, 'store'])->name('store');
        Route::get('{id}', [ActivityNoteController::class, 'show'])->name('show');
        Route::put('{id}', [ActivityNoteController::class, 'update'])->name('update');
        Route::delete('{id}', [ActivityNoteController::class, 'destroy'])->name('destroy');
    });