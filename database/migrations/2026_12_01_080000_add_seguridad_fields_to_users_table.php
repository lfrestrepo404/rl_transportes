<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Campos de RF-SEG-001 / RF-SEG-002: usuario de acceso, identificación,
 * teléfono, estado de la cuenta y último inicio de sesión.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 50)->unique()->after('name');
            $table->string('tipo_identificacion', 10)->nullable()->after('username');
            $table->string('numero_identificacion', 20)->nullable()->unique()->after('tipo_identificacion');
            $table->string('telefono', 20)->nullable()->after('email');
            $table->boolean('activo')->default(true)->after('password');
            $table->timestamp('ultimo_acceso_at')->nullable()->after('activo');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropUnique(['numero_identificacion']);
            $table->dropColumn([
                'username',
                'tipo_identificacion',
                'numero_identificacion',
                'telefono',
                'activo',
                'ultimo_acceso_at',
            ]);
        });
    }
};
