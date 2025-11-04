<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityNoteController;

Route::prefix('wilayah/notes')
    ->name('wilayah.notes.') // 👈 Route name untuk identifikasi
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        Route::get('', [ActivityNoteController::class, 'index'])->name('index');
        Route::post('', [ActivityNoteController::class, 'store'])->middleware(['role:Pengurus Wilayah'])->name('store');
        Route::get('{note}', [ActivityNoteController::class, 'show'])->name('show');
        Route::put('{note}', [ActivityNoteController::class, 'update'])->middleware(['role:Pengurus Wilayah'])->name('update');
        Route::delete('{note}', [ActivityNoteController::class, 'destroy'])->middleware(['role:Pengurus Wilayah'])->name('destroy');
    });

Route::prefix('komisariat/notes')
    ->name('komisariat.notes.') // 👈 Route name untuk identifikasi
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        Route::get('', [ActivityNoteController::class, 'index'])->name('index');
        Route::post('', [ActivityNoteController::class, 'store'])->middleware(['role:Pengurus Komisariat'])->name('store');
        Route::get('{note}', [ActivityNoteController::class, 'show'])->name('show');
        Route::put('{note}', [ActivityNoteController::class, 'update'])->middleware(['role:Pengurus Komisariat'])->name('update');
        Route::delete('{note}', [ActivityNoteController::class, 'destroy'])->middleware(['role:Pengurus Komisariat'])->name('destroy');
    });