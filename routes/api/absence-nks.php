<?php

use App\Http\Controllers\ReportAbsenceNksController;
use Illuminate\Support\Facades\Route;

// TODO: delete it

/**
 * @deprecated 
 */
Route::prefix('absence-nks')
    ->middleware(['auth:sanctum'])
    ->group(function () {
        Route::get('by-member', [ReportAbsenceNksController::class, 'byMember'])
            ->middleware(['role:Pengurus Komisariat|Pengurus Wilayah']);
        Route::get('by-komisariat', [ReportAbsenceNksController::class, 'byKomisariat'])
            ->middleware(['role:Pengurus Komisariat|Pengurus Wilayah']);
    });
