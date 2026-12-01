<?php

namespace App\Enums;

/**
 * Actores con acceso directo a la plataforma (arquitectura, diagrama de contexto).
 * Clientes, despachadoras, proveedores y talleres NO son usuarios.
 */
enum Rol: string
{
    case Administrador = 'administrador';
    case Conductor = 'conductor';
    case Propietario = 'propietario';
}
