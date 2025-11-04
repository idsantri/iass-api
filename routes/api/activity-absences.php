<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityAbsenceController;

Route::prefix('wilayah/absences')
    ->name('wilayah.absences.') // 👈 Route name untuk identifikasi
    ->middleware(['auth:sanctum'])
    ->group(function () {
        Route::get('', [ActivityAbsenceController::class, 'index'])->name('index');
        Route::post('create', [ActivityAbsenceController::class, 'create'])->middleware(['role:Pengurus Wilayah'])->name('create');
        Route::post('hadir', [ActivityAbsenceController::class, 'hadir'])->name('hadir');
        Route::get('activities/{activity_id}', [ActivityAbsenceController::class, 'absenceByActivity'])->name('activities.show');
        Route::get('activities/{activity_id}/summaries', [ActivityAbsenceController::class, 'absenceSummaryByActivity'])->name('activities.summaries');

        Route::put('{absence}', [ActivityAbsenceController::class, 'update'])->name('update');
        Route::delete('{absence}', [ActivityAbsenceController::class, 'destroy'])->name('destroy');
        Route::delete('activities/{activity_id}', [ActivityAbsenceController::class, 'destroyByActivity'])->middleware(['role:Pengurus Wilayah'])->name('activities.destroy');
    });

Route::prefix('komisariat/absences')
    ->name('komisariat.absences.') // 👈 Route name untuk identifikasi
    ->middleware(['auth:sanctum'])
    ->group(function () {
        Route::get('', [ActivityAbsenceController::class, 'index'])->name('index');
        Route::post('create', [ActivityAbsenceController::class, 'create'])->middleware(['role:Pengurus Komisariat'])->name('create');
        Route::post('hadir', [ActivityAbsenceController::class, 'hadir'])->name('hadir');
        Route::get('activities/{activity_id}', [ActivityAbsenceController::class, 'absenceByActivity'])->name('activities.show');
        Route::get('activities/{activity_id}/summaries', [ActivityAbsenceController::class, 'absenceSummaryByActivity'])->name('activities.summaries');

        Route::put('{absence}', [ActivityAbsenceController::class, 'update'])->name('update');
        Route::delete('{absence}', [ActivityAbsenceController::class, 'destroy'])->name('destroy');
        Route::delete('activities/{activity_id}', [ActivityAbsenceController::class, 'destroyByActivity'])->middleware(['role:Pengurus Komisariat'])->name('activities.destroy');
    });