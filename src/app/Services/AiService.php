<?php
namespace App\Services;

use App\Models\Patient;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;

class AiService
{
    protected $apiKey;
    protected $apiUrl;

    public function __construct()
    {
        $this->apiKey = config('services.groq.key');
        $this->apiUrl = config('services.groq.url');
    }

    public function genererResume(Patient $patient)
    {
        $age = Carbon::parse($patient->date_of_birth)->age;
        $prompt = "
        Tu es un assistant médical professionnel.
        Génère un résumé médical en bref clair et professionnel
        en français basé sur ces informations :
            
            PATIENT :
            - name       : {$patient->name} 
            - age       : { $age} ans
            - medical_condition : {$patient->medical_condition}
            
            Génère un résumé médical structuré et professionnel.
        ";
            
            // return response()->json($age);
          

       $response = Http::timeout(60)
         ->withHeaders([
             'Authorization' => "Bearer {$this->apiKey}",
             'Content-Type'  => 'application/json',
        ])
         ->post("{$this->apiUrl}/chat/completions", [
            'model'    => 'llama-3.3-70b-versatile',
            'messages' => [
              [
                'role'    => 'user',
                'content' => $prompt
              ]
          ],
          'max_tokens' => 1024,
       ]);


        if (!$response->successful()) {
        return $response->body();

        }

     $data = $response->json();

     return $data['choices'][0]['message']['content']
    ?? "Résumé non généré";

        // return $response->json()['candidates'][0]['content']['parts'][0]['text'];
    }
}