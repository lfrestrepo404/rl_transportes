<?php

use App\Http\Controllers\Api\Auth\AuthController;
use Illuminate\Support\Facades\Route;

/*
| API v1 — RL Transporte de Carga
| Autenticación: Sanctum SPA (cookie de sesión). El frontend debe pedir
| primero GET /sanctum/csrf-cookie y luego POST /api/v1/auth/login.
*/

Route::prefix('v1')->group(function () {
    Route::post('auth/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');

    Route::middleware(['auth:sanctum', 'usuario.activo'])->group(function () {
        Route::get('auth/me', [AuthController::class, 'me']);
        Route::post('auth/logout', [AuthController::class, 'logout']);
    });
});
