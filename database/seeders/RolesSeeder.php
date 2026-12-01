<?php

namespace Database\Seeders;

use App\Enums\Rol;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Roles base. Los permisos por módulo se agregarán a medida que se
 * implementen los módulos (matriz de permisos pendiente de validar).
 */
class RolesSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (Rol::cases() as $rol) {
            Role::findOrCreate($rol->value, 'web');
        }
    }
}
