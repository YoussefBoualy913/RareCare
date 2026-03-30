<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Traits\HasRoles;

class Patient extends Authenticatable implements JWTSubject
{  
     use HasRoles;
     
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

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [
            'role' => $this->role
        ];
    }
}
