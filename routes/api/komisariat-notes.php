<?php

use App\Http\Controllers\KomisariatNoteController;
use Illuminate\Support\Facades\Route;

Route::prefix('komisariat-notes')
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        Route::get('', [KomisariatNoteController::class, 'index']);
        Route::post('', [KomisariatNoteController::class, 'store'])->middleware(['role:Pengurus Komisariat']);
        Route::get('{id}', [KomisariatNoteController::class, 'show']);
        Route::put('{id}', [KomisariatNoteController::class, 'update'])->middleware(['role:Pengurus Komisariat']);
        Route::delete('{id}', [KomisariatNoteController::class, 'destroy'])->middleware(['role:Pengurus Komisariat']);
    });
