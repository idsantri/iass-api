<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SetupController;

Route::prefix('setup')
    ->group(function () {
        Route::get('roles', [SetupController::class, 'createRoles']);
        Route::get('migrate', [SetupController::class, 'startMigrations']);
        Route::get('migrate-fresh', [SetupController::class, 'startMigrationsFresh']);
        Route::get('functions', [SetupController::class, 'createFunctions']);
        Route::get('procedures', [SetupController::class, 'createProcedures']);
        Route::get('views', [SetupController::class, 'createViews']);
        Route::get('triggers', [SetupController::class, 'createTriggers']);
    });
