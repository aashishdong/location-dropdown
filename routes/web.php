<?php

use App\Http\Controllers\LocationController;
use Illuminate\Support\Facades\Route;

Route::get('/location', [LocationController::class, 'index'])->name('location.index');

Route::get('/get-districts/{province_id}', [LocationController::class, 'getDistricts']);
Route::get('/get-municipalities/{district_id}', [LocationController::class, 'getMunicipalities']);

Route::post('/location/store',[LocationController::class,'store'])->name('location.store');
Route::get('/location/create',[LocationController::class,'create'])->name('location.create');



