<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityAbsenceController;

function absenceRoutes($role)
{
    Route::get('', [ActivityAbsenceController::class, 'index'])->name('index');
    Route::post('create', [ActivityAbsenceController::class, 'create'])->name('create')
        ->middleware(["role:$role"]);
    Route::post('hadir', [ActivityAbsenceController::class, 'setHadir'])->name('hadir');
    Route::get('activities/{activity_id}', [ActivityAbsenceController::class, 'absenceByActivity'])->name('activities.show');
    Route::get('activities/{activity_id}/summaries', [ActivityAbsenceController::class, 'absenceSummaryByActivity'])->name('activities.summaries');

    Route::put('{absence}', [ActivityAbsenceController::class, 'update'])->name('update');
    Route::delete('{absence}', [ActivityAbsenceController::class, 'destroy'])->name('destroy');
    Route::delete('activities/{activity_id}', [ActivityAbsenceController::class, 'destroyByActivity'])->name('activities.destroy')
        ->middleware(["role:$role"]);
}

Route::prefix('wilayah/absences')
    ->name('wilayah.absences.') // 👈 Route name untuk identifikasi
    ->middleware(['auth:sanctum'])
    ->group(function () {
        absenceRoutes('Pengurus Wilayah');
        // Route::get('', [ActivityAbsenceController::class, 'index'])->name('index');
        // Route::post('create', [ActivityAbsenceController::class, 'create'])->name('create')
        //     ->middleware(['role:Pengurus Wilayah']);
        // Route::post('hadir', [ActivityAbsenceController::class, 'hadir'])->name('hadir');
        // Route::get('activities/{activity_id}', [ActivityAbsenceController::class, 'absenceByActivity'])->name('activities.show');
        // Route::get('activities/{activity_id}/summaries', [ActivityAbsenceController::class, 'absenceSummaryByActivity'])->name('activities.summaries');
    
        // Route::put('{absence}', [ActivityAbsenceController::class, 'update'])->name('update');
        // Route::delete('{absence}', [ActivityAbsenceController::class, 'destroy'])->name('destroy');
        // Route::delete('activities/{activity_id}', [ActivityAbsenceController::class, 'destroyByActivity'])->name('activities.destroy')
        //     ->middleware(['role:Pengurus Wilayah']);
    });

Route::prefix('komisariat/absences')
    ->name('komisariat.absences.') // 👈 Route name untuk identifikasi
    ->middleware(['auth:sanctum'])
    ->group(function () {
        absenceRoutes('Pengurus Komisariat');
        // Route::get('', [ActivityAbsenceController::class, 'index'])->name('index');
        // Route::post('create', [ActivityAbsenceController::class, 'create'])->name('create')
        //     ->middleware(['role:Pengurus Komisariat']);
        // Route::post('hadir', [ActivityAbsenceController::class, 'hadir'])->name('hadir');
        // Route::get('activities/{activity_id}', [ActivityAbsenceController::class, 'absenceByActivity'])->name('activities.show');
        // Route::get('activities/{activity_id}/summaries', [ActivityAbsenceController::class, 'absenceSummaryByActivity'])->name('activities.summaries');
    
        // Route::put('{absence}', [ActivityAbsenceController::class, 'update'])->name('update');
        // Route::delete('{absence}', [ActivityAbsenceController::class, 'destroy'])->name('destroy');
        // Route::delete('activities/{activity_id}', [ActivityAbsenceController::class, 'destroyByActivity'])->name('activities.destroy')
        //     ->middleware(['role:Pengurus Komisariat']);
    });