<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

/**
 * Autenticación SPA con Sanctum (sesión + cookie). RF-SEG-001.
 */
class AuthController extends Controller
{
    public function login(LoginRequest $request): UserResource
    {
        $login = $request->string('login')->trim()->toString();
        $campo = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $user = User::where($campo, $login)->first();

        // Mismo mensaje para usuario inexistente o contraseña errada (no revelar cuentas).
        if (! $user || ! Hash::check($request->string('password')->toString(), $user->password)) {
            throw ValidationException::withMessages([
                'login' => 'Las credenciales no son válidas.',
            ]);
        }

        // RF-SEG-001: las cuentas inactivas no pueden iniciar sesión.
        if (! $user->activo) {
            throw ValidationException::withMessages([
                'login' => 'La cuenta se encuentra inactiva. Contacte al administrador.',
            ]);
        }

        Auth::guard('web')->login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        // RF-SEG-001: se registra el evento de inicio de sesión.
        $user->forceFill(['ultimo_acceso_at' => now()])->save();
        Log::info('Inicio de sesión', ['user_id' => $user->id, 'ip' => $request->ip()]);

        return new UserResource($user);
    }

    public function me(Request $request): UserResource
    {
        return new UserResource($request->user());
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Sesión cerrada.']);
    }
}
