<?php

use App\Http\Controllers\NksNoteController;
use Illuminate\Support\Facades\Route;

Route::prefix('nks-notes')
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        Route::get('', [NksNoteController::class, 'index']);
        Route::post('', [NksNoteController::class, 'store'])->middleware(['role:Pengurus Wilayah']);
        Route::get('{id}', [NksNoteController::class, 'show']);
        Route::put('{id}', [NksNoteController::class, 'update'])->middleware(['role:Pengurus Wilayah']);
        Route::delete('{id}', [NksNoteController::class, 'destroy'])->middleware(['role:Pengurus Wilayah']);
    });
