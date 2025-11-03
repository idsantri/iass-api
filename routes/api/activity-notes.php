<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WilayahNoteController;
use App\Http\Controllers\KomisariatNoteController;

Route::prefix('wilayah/notes')
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        Route::get('', [WilayahNoteController::class, 'index']);
        Route::post('', [WilayahNoteController::class, 'store'])->middleware(['role:Pengurus Wilayah']);
        Route::get('{id}', [WilayahNoteController::class, 'show']);
        Route::put('{id}', [WilayahNoteController::class, 'update'])->middleware(['role:Pengurus Wilayah']);
        Route::delete('{id}', [WilayahNoteController::class, 'destroy'])->middleware(['role:Pengurus Wilayah']);
    });

Route::prefix('komisariat/notes')
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        Route::get('', [KomisariatNoteController::class, 'index']);
        Route::post('', [KomisariatNoteController::class, 'store'])->middleware(['role:Pengurus Komisariat']);
        Route::get('{id}', [KomisariatNoteController::class, 'show']);
        Route::put('{id}', [KomisariatNoteController::class, 'update'])->middleware(['role:Pengurus Komisariat']);
        Route::delete('{id}', [KomisariatNoteController::class, 'destroy'])->middleware(['role:Pengurus Komisariat']);
    });
