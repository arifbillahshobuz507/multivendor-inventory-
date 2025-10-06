<?php

namespace App\Http\Middleware;

use App\Helper\JWTToken;
use Closure;
use Firebase\JWT\JWT;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TokenVerifyMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->cookie('token');
        $result = JWTToken::VerifyToken($token);
        if ($result === "unauthorized") {
           return redirect('/login');
        } else if(!$result){
            return response()->json([
                'status' => 'Fail',
                'message' => 'unauthorized'
            ], 401);
        }
        $request->headers->set('email', $result->userEmail);
        $request->headers->set('id', $result->userid);
        return $next($request);
    }
}
