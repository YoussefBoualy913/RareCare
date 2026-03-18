<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
     protected $fillable = [
        'name',
        'email',
        'password', 
        'address', 
        'date_of_birth',
        'gender',
        'phone',
        'medical_condition'
    ];

    protected $guarded = [
        'id'
    ];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
}
