<?php

namespace App\Http\Middleware;

use App\Support\JwtToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class JwtMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (! $token) {
            return response()->json(['message' => 'Token tidak ditemukan.'], 401);
        }

        $authToken = app(JwtToken::class)->authenticate($token);
        $user = $authToken?->user;

        if (! $user) {
            return response()->json(['message' => 'Token tidak valid atau sudah kedaluwarsa.'], 401);
        }

        Auth::setUser($user);
        $request->attributes->set('auth_token', $authToken);
        $request->setUserResolver(fn () => $user);

        return $next($request);
    }
}
