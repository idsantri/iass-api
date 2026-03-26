<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityAbsenceController;
// use App\Http\Controllers\AbsenceReportController;

Route::prefix('absences')
    ->name('activity_absences.')
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        Route::get('', [ActivityAbsenceController::class, 'index'])->name('index');
        // Route::post('', [ActivityAbsenceController::class, 'store'])->name('store'); --- IGNORE ---
        Route::post('create', [ActivityAbsenceController::class, 'create'])->name('create');
        Route::post('hadir', [ActivityAbsenceController::class, 'setHadir'])->name('hadir');
        Route::get('summaries', [ActivityAbsenceController::class, 'summaries'])->name('activities.summaries');
        Route::put('{id}', [ActivityAbsenceController::class, 'update'])->name('update');
        // Route::delete('{id}', [ActivityAbsenceController::class, 'destroy'])->name('destroy'); --- IGNORE ---
        Route::delete('', [ActivityAbsenceController::class, 'destroyAll'])->name('activities.destroy');
    });

// function absenceRoutes($role)
// {
//     Route::get('', [ActivityAbsenceController::class, 'index'])->name('index');
//     Route::post('create', [ActivityAbsenceController::class, 'create'])->name('create')
//         ->middleware(["role:$role"]);
//     Route::post('hadir', [ActivityAbsenceController::class, 'setHadir'])->name('hadir');
//     Route::get('activities/{activity_id}', [ActivityAbsenceController::class, 'absenceByActivity'])->name('activities.show');
//     Route::get('activities/{activity_id}/summaries', [ActivityAbsenceController::class, 'absenceSummaryByActivity'])->name('activities.summaries');

//     Route::put('{absence}', [ActivityAbsenceController::class, 'update'])->name('update');
//     Route::delete('{absence}', [ActivityAbsenceController::class, 'destroy'])->name('destroy');
//     Route::delete('activities/{activity_id}', [ActivityAbsenceController::class, 'destroyByActivity'])->name('activities.destroy')
//         ->middleware(["role:$role"]);
// }

// Route::prefix('wilayah/absences')
//     ->name('wilayah.absences.') // 👈 Route name untuk identifikasi
//     ->middleware(['auth:sanctum'])
//     ->group(function () {
//         absenceRoutes('Pengurus Wilayah');

//         // TODO: fix it
//         Route::get('reports/by-member', [AbsenceReportController::class, 'byMember'])
//             ->middleware(['role:Pengurus Komisariat|Pengurus Wilayah']);
//         Route::get('reports/by-komisariat', [AbsenceReportController::class, 'byKomisariat'])
//             ->middleware(['role:Pengurus Komisariat|Pengurus Wilayah']);
//     });

// Route::prefix('komisariat/absences')
//     ->name('komisariat.absences.') // 👈 Route name untuk identifikasi
//     ->middleware(['auth:sanctum'])
//     ->group(function () {
//         absenceRoutes('Pengurus Komisariat');
//     });

// Route::prefix('bansus/absences')
//     ->name('bansus.absences.') // 👈 Route name untuk identifikasi
//     ->middleware(['auth:sanctum'])
//     ->group(function () {
//         absenceRoutes('Bansus');
//     });

// Route::prefix('reports/absences')
//     ->middleware(['auth:sanctum'])
//     ->group(function () {
//         Route::get('by-member', [AbsenceReportController::class, 'byMember'])
//             ->middleware(['role:Pengurus Komisariat|Pengurus Wilayah|Bansus']);
//         Route::get('by-komisariat', [AbsenceReportController::class, 'byKomisariat'])
//             ->middleware(['role:Pengurus Komisariat|Pengurus Wilayah|Bansus']);
//     });
