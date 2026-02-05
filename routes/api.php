<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DuenoController;
use App\Http\Controllers\Api\AnimalController;

Route::apiResource('duenos', DuenoController::class);
Route::apiResource('animales', AnimalController::class);
