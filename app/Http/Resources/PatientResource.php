<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PatientResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name'       => $this->name,
            'email'      => $this->email,
            'phone'      => $this->phone,
            'address'      => $this->address,
            'date_of_birth'      => $this->date_of_birth,
            'medical_condition'         => $this->medical_condition,
            'created_at' => $this->created_at->format('d/m/Y'),
        ];
    }
}
