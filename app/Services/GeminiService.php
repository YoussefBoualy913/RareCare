<?php
namespace App\Services;

use App\Models\Patient;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;

class GeminiService
{
    protected $apiKey;
    protected $apiUrl;

    public function __construct()
    {
        $this->apiKey = env('GEMINI_API_KEY');
        $this->apiUrl = "https://generativelanguage.googleapis.com/v1beta";
    }

    public function genererResume(Patient $patient)
    {
        $age = Carbon::parse($patient->date_of_birth)->age;
        $prompt = "
        Tu es un assistant médical professionnel.
        Génère un résumé médical clair et professionnel
        en français basé sur ces informations :
            
            PATIENT :
            - name       : {$patient->name} 
            - age       : { $age} ans
            - medical_condition : {$patient->medical_condition}
            
            Génère un résumé médical structuré et professionnel.
        ";
            
            // return response()->json($age);
          

        $response = Http::timeout(60)->post(
            "{$this->apiUrl}/models/gemini-2.0-flash:generateContent?key={$this->apiKey}",
            [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ]
            ]
        );


        if (!$response->successful()) {
        return $response->body();

        }

      $data = $response->json();

      return $data['candidates'][0]['content']['parts'][0]['text']
         ?? "Résumé non généré";

        // return $response->json()['candidates'][0]['content']['parts'][0]['text'];
    }
}