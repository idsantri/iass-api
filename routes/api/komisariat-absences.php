<?php

use App\Http\Controllers\KomisariatAbsenceController;
use Illuminate\Support\Facades\Route;

Route::prefix('komisariat/absences')
    ->middleware(['auth:sanctum'])
    ->group(function () {
        Route::get('', [KomisariatAbsenceController::class, 'index']);
        Route::post('create', [KomisariatAbsenceController::class, 'create'])->middleware(['role:Pengurus Komisariat']);
        Route::post('hadir', [KomisariatAbsenceController::class, 'hadir']);
        Route::get('activities/{activity_id}', [KomisariatAbsenceController::class, 'showActivityAbsence']);
        Route::get('activities/{activity_id}/summaries', [KomisariatAbsenceController::class, 'showActivityReport']);

        Route::put('{id}', [KomisariatAbsenceController::class, 'update']);
        Route::delete('{id}', [KomisariatAbsenceController::class, 'destroy']);
        Route::delete('activities/{activity_id}', [KomisariatAbsenceController::class, 'destroyByActivity'])->middleware(['role:Pengurus Komisariat']);
    });
