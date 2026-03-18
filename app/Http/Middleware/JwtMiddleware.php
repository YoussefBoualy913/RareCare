<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class JwtMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {   
         
        try {
            $user = auth()->parseToken()->authenticate();
        } catch (Exception $e) {
            return response()->json(['error'=>'Token invalid'],401);
        }

        return $next($request);
    }
}
