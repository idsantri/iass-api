<?php

use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

Route::prefix('members')
    ->middleware(['auth:sanctum', 'force.password.change'])
    ->group(function () {
        Route::get('', [MemberController::class, 'index']);
        Route::get('export', [MemberController::class, 'export'])->middleware(['role:Admin Anggota|Pengurus Komisariat|Pengurus Wilayah']);
        Route::post('', [MemberController::class, 'store'])->middleware(['role:Admin Anggota']);
        Route::get('{id}/avatar', [MemberController::class, 'getImage']);
        Route::post('{id}/avatar', [MemberController::class, 'uploadImage'])->middleware(['role:Admin Anggota']);
        Route::get('search', [MemberController::class, 'search']);
        Route::get('{id}', [MemberController::class, 'show']);
        Route::put('{id}', [MemberController::class, 'update'])->middleware(['role:Admin Anggota']);
        Route::delete('{id}', [MemberController::class, 'destroy'])->middleware(['role:Admin Anggota']);
    });
