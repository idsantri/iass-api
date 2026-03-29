<?php

use App\Http\Controllers\AccountController;
use Illuminate\Support\Facades\Route;

Route::prefix('accounts')->name('accounts.')
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        Route::get('', [AccountController::class, 'index'])->name('index');
        Route::post('', [AccountController::class, 'store'])->name('store');// ->middleware(['check.lingkup.role']);
        Route::get('{id}', [AccountController::class, 'show'])->name('show');
        Route::put('{id}', [AccountController::class, 'update'])->name('update'); // ->middleware(['check.lingkup.role']);
        Route::delete('{id}', [AccountController::class, 'destroy'])->name('destroy'); // ->middleware(['check.lingkup.role']);
    });
