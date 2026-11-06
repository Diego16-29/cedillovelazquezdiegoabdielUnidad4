<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_access_protected_routes(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('clientes.index'))->assertRedirect(route('login'));
        $this->get(route('productos.index'))->assertRedirect(route('login'));
        $this->get(route('inventario.index'))->assertRedirect(route('login'));
        $this->get(route('ventas.index'))->assertRedirect(route('login'));
        $this->get(route('usuarios.index'))->assertRedirect(route('login'));
    }

    public function test_active_user_can_login_and_logout_successfully(): void
    {
        $user = User::factory()->administrador()->create([
            'email' => 'admin.test@sige.com',
            'password' => Hash::make('Secret123*'),
        ]);

        $response = $this->post(route('login.submit'), [
            'email' => 'admin.test@sige.com',
            'password' => 'Secret123*',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $logoutResponse = $this->post(route('logout'));
        $logoutResponse->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login(): void
    {
        User::factory()->empleado()->inactivo()->create([
            'email' => 'inactivo@sige.com',
            'password' => Hash::make('Secret123*'),
        ]);

        $response = $this->from(route('login'))->post(route('login.submit'), [
            'email' => 'inactivo@sige.com',
            'password' => 'Secret123*',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_rate_limiting_blocks_brute_force_attempts(): void
    {
        User::factory()->empleado()->create([
            'email' => 'rate@sige.com',
            'password' => Hash::make('CorrectPass123*'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.submit'), [
                'email' => 'rate@sige.com',
                'password' => 'WrongPass',
            ]);
        }

        $response = $this->post(route('login.submit'), [
            'email' => 'rate@sige.com',
            'password' => 'WrongPass',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_role_based_access_control_allows_admin_and_blocks_empleado_on_user_management(): void
    {
        $admin = User::factory()->administrador()->create();
        $empleado = User::factory()->empleado()->create();

        // Empleado recibe 403 en el módulo de Usuarios
        $this->actingAs($empleado)
            ->get(route('usuarios.index'))
            ->assertStatus(403);

        // Administrador accede exitosamente y puede registrar nuevos usuarios
        $this->actingAs($admin)
            ->get(route('usuarios.index'))
            ->assertStatus(200);

        $rolEmpleado = Role::where('slug', Role::SLUG_EMPLEADO)->firstOrFail();

        $storeResponse = $this->actingAs($admin)->post(route('usuarios.store'), [
            'name' => 'Nuevo Operador',
            'email' => 'operador.nuevo@sige.com',
            'telefono' => '5511223344',
            'role_id' => $rolEmpleado->id,
            'password' => 'PasswordSeguro123',
            'password_confirmation' => 'PasswordSeguro123',
            'activo' => 1,
        ]);

        $storeResponse->assertRedirect(route('usuarios.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'operador.nuevo@sige.com',
            'role_id' => $rolEmpleado->id,
        ]);
    }
}

