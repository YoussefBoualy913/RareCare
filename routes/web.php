<?php

use App\Http\Controllers\Api\PatientController ;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

include(__DIR__.'/Api/api.php');

