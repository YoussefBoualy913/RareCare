<?php

use App\Http\Controllers\Api\AiController ;
use App\Http\Controllers\Api\PatientController ;
use Illuminate\Support\Facades\Route;



Route::post('patients/{patient}/generate',[AiController::class, 'generate']);
Route::apiResource('patients',PatientController::class);