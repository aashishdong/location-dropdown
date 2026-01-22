<?php

use App\Http\Controllers\DistributorController;
use App\Http\Controllers\LocationController;
use Illuminate\Support\Facades\Route;

Route::get('/location', [LocationController::class, 'index']);

Route::get('/get-districts/{province_id}', [LocationController::class, 'getDistricts']);
Route::get('/get-municipalities/{district_id}', [LocationController::class, 'getMunicipalities']);




