<?php

namespace Tests\Feature\Auth;

use App\Enums\Rol;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    private const FRONT = 'http://localhost:5173';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
    }

    /** Simula el navegador del frontend (petición stateful de Sanctum). */
    private function desdeFront(): static
    {
        return $this->withHeaders(['Origin' => self::FRONT, 'Referer' => self::FRONT.'/']);
    }

    public function test_inicia_sesion_con_correo(): void
    {
        $user = User::factory()->create(['email' => 'admin@rl.test']);
        $user->assignRole(Rol::Administrador->value);

        $this->desdeFront()
            ->postJson('/api/v1/auth/login', ['login' => 'admin@rl.test', 'password' => 'password'])
            ->assertOk()
            ->assertJsonPath('data.email', 'admin@rl.test')
            ->assertJsonPath('data.roles.0', 'administrador');

        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->ultimo_acceso_at);
    }

    public function test_inicia_sesion_con_nombre_de_usuario(): void
    {
        User::factory()->create(['username' => 'conductor1']);

        $this->desdeFront()
            ->postJson('/api/v1/auth/login', ['login' => 'conductor1', 'password' => 'password'])
            ->assertOk()
            ->assertJsonPath('data.username', 'conductor1');
    }

    public function test_rechaza_contrasena_incorrecta(): void
    {
        User::factory()->create(['username' => 'conductor1']);

        $this->desdeFront()
            ->postJson('/api/v1/auth/login', ['login' => 'conductor1', 'password' => 'mala'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('login');

        $this->assertGuest();
    }

    public function test_cuenta_inactiva_no_puede_iniciar_sesion(): void
    {
        User::factory()->create(['username' => 'inactivo', 'activo' => false]);

        $this->desdeFront()
            ->postJson('/api/v1/auth/login', ['login' => 'inactivo', 'password' => 'password'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('login');

        $this->assertGuest();
    }

    public function test_me_requiere_autenticacion(): void
    {
        $this->desdeFront()->getJson('/api/v1/auth/me')->assertUnauthorized();
    }

    public function test_me_devuelve_usuario_autenticado(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->desdeFront()
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.id', $user->id);
    }

    public function test_usuario_desactivado_con_sesion_abierta_es_expulsado(): void
    {
        $user = User::factory()->create(['activo' => false]);

        $this->actingAs($user)->desdeFront()
            ->getJson('/api/v1/auth/me')
            ->assertForbidden();
    }

    public function test_cierra_sesion(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->desdeFront()
            ->postJson('/api/v1/auth/logout')
            ->assertOk();

        $this->assertGuest('web');
    }
}
