<?php

use App\Http\Controllers\ReportAbsenceNksController;
use Illuminate\Support\Facades\Route;

Route::prefix('absence-nks')
    ->middleware(['auth:sanctum'])
    ->group(function () {
        Route::get('by-member', [ReportAbsenceNksController::class, 'byMember']);
        Route::get('by-komisariat', [ReportAbsenceNksController::class, 'byKomisariat']);
    });
