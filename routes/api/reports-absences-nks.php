<?php

use App\Http\Controllers\ReportAbsenceNksController;
use Illuminate\Support\Facades\Route;

Route::prefix('reports-absences-nks')
    ->middleware(['auth:sanctum'])
    ->group(function () {
        Route::get('by-member', [ReportAbsenceNksController::class, 'byMember']);
        Route::get('by-komisariat', [ReportAbsenceNksController::class, 'byKomisariat']);
    });
