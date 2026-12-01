<?php

namespace Database\Seeders;

use App\Enums\Rol;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Crea el administrador inicial con datos del .env (ADMIN_*).
 * No se guardan credenciales en el código.
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! $email || ! $password) {
            throw new RuntimeException('Defina ADMIN_EMAIL y ADMIN_PASSWORD en el .env antes de ejecutar el seeder.');
        }

        $admin = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => env('ADMIN_NAME', 'Administrador'),
                'username' => env('ADMIN_USERNAME', 'admin'),
                'password' => $password,
                'activo' => true,
            ],
        );

        $admin->assignRole(Rol::Administrador->value);
    }
}
