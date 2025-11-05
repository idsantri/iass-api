<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityNoteController;

Route::prefix('wilayah/notes')
    ->name('wilayah.notes.') // 👈 Route name untuk identifikasi
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        Route::get('', [ActivityNoteController::class, 'index'])->name('index');
        Route::post('', [ActivityNoteController::class, 'store'])->name('store')
            ->middleware(['role:Pengurus Wilayah']);
        Route::get('{note}', [ActivityNoteController::class, 'show'])->name('show');
        Route::put('{note}', [ActivityNoteController::class, 'update'])->name('update')
            ->middleware(['role:Pengurus Wilayah']);
        Route::delete('{note}', [ActivityNoteController::class, 'destroy'])->name('destroy')
            ->middleware(['role:Pengurus Wilayah']);
    });

Route::prefix('komisariat/notes')
    ->name('komisariat.notes.') // 👈 Route name untuk identifikasi
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        Route::get('', [ActivityNoteController::class, 'index'])->name('index');
        Route::post('', [ActivityNoteController::class, 'store'])->name('store')
            ->middleware(['role:Pengurus Komisariat']);
        Route::get('{note}', [ActivityNoteController::class, 'show'])->name('show');
        Route::put('{note}', [ActivityNoteController::class, 'update'])->name('update')
            ->middleware(['role:Pengurus Komisariat']);
        Route::delete('{note}', [ActivityNoteController::class, 'destroy'])->name('destroy')
            ->middleware(['role:Pengurus Komisariat']);
    });