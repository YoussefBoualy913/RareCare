<?php

namespace App\Http\Controllers\Api;

use App\Models\Patient;
use Illuminate\Http\Request;
use  App\Http\Controllers\Controller;
use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Http\Resources\PatientResource;
use Illuminate\Support\Facades\Http;

class PatientController extends Controller
{
    public function index()
    {   
        // echo php_ini_loaded_file();
    //   echo ini_get('curl.cainfo');
    //   echo ini_get('openssl.cafile');
    //    $response = Http::get("https://google.com");
    //    dd($response->status());
        $patient = Patient::all();
        return PatientResource::collection($patient);
    }

    
    public function store(StorePatientRequest $request)
    {
        $patient = Patient::create($request->validated());
        return new PatientResource($patient);
    }

   
    public function show(Patient $patient)
    {
        return new PatientResource($patient);
    }

    
    public function update(UpdatePatientRequest $request, Patient $patient)
    {

        $patient->update($request->validated());
        return new PatientResource($patient);
    }

   
    public function destroy(Patient $patient)
    {

        $patient->delete();
        return new PatientResource($patient);
    }
}
