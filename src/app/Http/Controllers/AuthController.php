<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
     public function login(Request $request)
    {
        $credentials = $request->only('email','password');

      


        // $token = Auth::guard('api')->attempt($credentials);
        //  return response()->json([
        //         'tecken' => $token
        //     ]);

        if(!$token =  Auth::guard('api')->attempt($credentials)){
            return response()->json([
                'error' => 'Unauthorized'
            ],401);
        }

        return $this->respondWithToken($token);
    }

    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => Auth::guard('api')->factory()->getTTL() * 60
        ]);
    }

    public function refresh()
   {
      $newToken = Auth::guard('api')->refresh();
    return $this->respondWithToken($newToken);
   }
}
