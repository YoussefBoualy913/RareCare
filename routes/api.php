<?php

use App\Http\Controllers\Api\AiController ;
use App\Http\Controllers\Api\PatientController ;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;


Route::post('login',[AuthController::class,'login']);
Route::post('refresh',[AuthController::class,'refresh']);

Route::apiResource('patients',PatientController::class)->middleware(['jwt']);
Route::post('patients/{patient}/generate',[AiController::class, 'generate']);