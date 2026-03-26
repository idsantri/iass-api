<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityAbsenceController;
use App\Http\Controllers\AbsenceReportController;

Route::prefix('absences')
    ->name('activity_absences.')
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        Route::get('', [ActivityAbsenceController::class, 'index'])->name('index');
        Route::post('', [ActivityAbsenceController::class, 'store'])->name('store'); // --- IGNORE ---
        Route::post('create', [ActivityAbsenceController::class, 'createBulk'])->name('create');
        Route::post('hadir', [ActivityAbsenceController::class, 'markAsHadir'])->name('hadir');
        Route::get('summaries', [ActivityAbsenceController::class, 'summaries'])->name('activities.summaries');
        Route::put('{id}', [ActivityAbsenceController::class, 'update'])->name('update');
        Route::delete('{id}', [ActivityAbsenceController::class, 'destroy'])->name('destroy'); // --- IGNORE ---
        Route::delete('', [ActivityAbsenceController::class, 'destroyAll'])->name('activities.destroy');
    });

Route::prefix('absences-reports')
    ->middleware(['auth:sanctum'])
    ->group(function () {
        Route::get('by-member', [AbsenceReportController::class, 'byMember'])
            ->middleware(['role:Pengurus Komisariat|Pengurus Wilayah|Bansus']);
        Route::get('by-komisariat', [AbsenceReportController::class, 'byKomisariat'])
            ->middleware(['role:Pengurus Komisariat|Pengurus Wilayah|Bansus']);
    });
