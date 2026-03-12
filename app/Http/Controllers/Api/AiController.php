<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Services\GeminiService;
use Illuminate\Http\Request;

class AiController extends Controller
{
    public function generate(GeminiService $giminiservice,Patient $patient)
    {
       
        $resume = $giminiservice->genererResume($patient);
    //    return response()->json($patient);

        return response()->json([
            'success'        => true,
            'resume_medical' => $resume
        ]);
    }
}
