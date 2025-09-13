<?php

use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

Route::prefix('members')
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        Route::get('', [MemberController::class, 'index']);
        Route::get('export', [MemberController::class, 'export'])->middleware(['role:Pengurus Komisariat|Pengurus Wilayah']);
        Route::post('', [MemberController::class, 'store'])->middleware(['role:Pengurus Komisariat']);
        Route::get('{id}', [MemberController::class, 'show']);
        Route::put('{id}', [MemberController::class, 'update'])->middleware(['role:Pengurus Komisariat']);
        Route::delete('{id}', [MemberController::class, 'destroy'])->middleware(['role:Pengurus Komisariat']);
    });
