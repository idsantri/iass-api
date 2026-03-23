<?php

use App\Http\Controllers\CashFlowController;
use Illuminate\Support\Facades\Route;

Route::prefix('cash-flows')->name('cash_flows.')
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        Route::get('', [CashFlowController::class, 'index'])->name('index');
        Route::post('', [CashFlowController::class, 'store'])->name('store');
        Route::get('{id}', [CashFlowController::class, 'show'])->name('show');
        Route::put('{id}', [CashFlowController::class, 'update'])->name('update');
        Route::delete('{id}', [CashFlowController::class, 'destroy'])->name('destroy');
    });
