<?php

use App\Http\Controllers\AddressController;
use Illuminate\Support\Facades\Route;

Route::prefix('address')->group(function () {

    Route::get('', [AddressController::class, 'search']);
    Route::get('kabupaten-kota', [AddressController::class, 'listsKabupatenKota']);

    // crud
    Route::middleware(['auth:sanctum', 'force.password.change'])->group(function () {
        Route::get('{wilayah}', [AddressController::class, 'index']);
        Route::get('{wilayah}/{id}', [AddressController::class, 'show']);
        Route::post('{wilayah}', [AddressController::class, 'store']);
        Route::put('{wilayah}/{id}', [AddressController::class, 'update']);
        Route::delete('{wilayah}/{id}', [AddressController::class, 'destroy']);
    });
});
