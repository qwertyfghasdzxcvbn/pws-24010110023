<?php

use App\Http\Controllers\Api\ProvinceController;
use Illuminate\Support\Facades\Route;
USE App\Http\Controllers\Api\CityController;
USE App\Http\Controllers\Api\DistrictController;

Route::apiResource('provinces', ProvinceController::class);
Route::apiResource('provinces', ProvinceController::class);
Route::apiResource('cities', CityController::class);
Route::apiResource('districts', DistrictController::class);
Route::get('provinces/{province}/cities', [CityController::class, 'byProvince']);
Route::get('cities/{city}/districts', [DistrictController::class, 'byCity']);
