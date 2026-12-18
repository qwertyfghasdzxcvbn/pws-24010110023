<?php

use App\Http\Controllers\Api\ProvinceController;
use Illuminate\Support\Facades\Route;
USE App\Http\Controllers\Api\CityController;
USE App\Http\Controllers\Api\DistrictController;
use App\Http\Controllers\Api\AuthController;


Route::apiResource('provinces', ProvinceController::class);
Route::apiResource('provinces', ProvinceController::class);
Route::apiResource('cities', CityController::class);
Route::apiResource('districts', DistrictController::class);
Route::get('provinces/{province}/cities', [CityController::class, 'byProvince']);
Route::get('cities/{city}/districts', [DistrictController::class, 'byCity']);

Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');
    Route::post('refresh', [AuthController::class, 'refresh']);

    Route::middleware('auth:api')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

// Province: wajib login
Route::middleware('auth:api')->group(function () {
    // Semua user yang login boleh membaca
    Route::apiResource('provinces', ProvinceController::class)
        ->only(['index', 'show']);

    // Hanya admin yang boleh menulis
    Route::apiResource('provinces', ProvinceController::class)
        ->except(['index', 'show'])
        ->middleware('can:manage-provinces');
});