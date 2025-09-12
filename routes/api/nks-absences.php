<?php

use App\Http\Controllers\NksAbsenceController;
use Illuminate\Support\Facades\Route;

Route::prefix('nks-absences')
    ->middleware(['auth:sanctum'])
    ->group(function () {
        // Route::get('', [NksAbsenceController::class, 'index']);
        Route::post('create', [NksAbsenceController::class, 'create'])->middleware(['role:Pengurus Wilayah']);
        Route::post('hadir', [NksAbsenceController::class, 'hadir']);
        // Route::post('', [NksAbsenceController::class, 'store']);
        // Route::get('{id}', [NksAbsenceController::class, 'show']);
        Route::get('nks/{nks_id}', [NksAbsenceController::class, 'showNksAbsence']);
        Route::get('nks/{nks_id}/report', [NksAbsenceController::class, 'showNksReport']);

        Route::put('{id}', [NksAbsenceController::class, 'update']);
        Route::delete('{id}', [NksAbsenceController::class, 'destroy']);
        Route::delete('nks/{nks_id}', [NksAbsenceController::class, 'destroyByNks'])->middleware(['role:Pengurus Wilayah']);
    });
