<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WilayahAbsenceController;
use App\Http\Controllers\KomisariatAbsenceController;

Route::prefix('wilayah/absences')
    ->middleware(['auth:sanctum'])
    ->group(function () {
        Route::get('', [WilayahAbsenceController::class, 'index']);
        Route::post('create', [WilayahAbsenceController::class, 'create'])->middleware(['role:Pengurus Wilayah']);
        Route::post('hadir', [WilayahAbsenceController::class, 'hadir']);
        Route::get('activities/{activity_id}', [WilayahAbsenceController::class, 'showActivityAbsence']);
        Route::get('activities/{activity_id}/summaries', [WilayahAbsenceController::class, 'showActivityReport']);

        Route::put('{id}', [WilayahAbsenceController::class, 'update']);
        Route::delete('{id}', [WilayahAbsenceController::class, 'destroy']);
        Route::delete('activities/{activity_id}', [WilayahAbsenceController::class, 'destroyByActivity'])->middleware(['role:Pengurus Wilayah']);
    });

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
