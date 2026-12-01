<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Si un administrador desactiva una cuenta con sesión abierta,
 * la siguiente petición cierra la sesión (RF-SEG-001 / RF-SEG-002).
 */
class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->activo) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return response()->json([
                'message' => 'La cuenta se encuentra inactiva. Contacte al administrador.',
            ], Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}
