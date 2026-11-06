<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiRestSanctumTest extends TestCase
{
    use RefreshDatabase;

    public function test_private_api_endpoints_reject_unauthenticated_requests(): void
    {
        $this->getJson('/api/productos')->assertStatus(401);
        $this->getJson('/api/clientes')->assertStatus(401);
        $this->getJson('/api/ventas')->assertStatus(401);
    }

    public function test_api_login_issues_sanctum_bearer_token(): void
    {
        User::factory()->administrador()->create([
            'email' => 'api.user@sige.com',
            'password' => Hash::make('ApiPass123*'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'api.user@sige.com',
            'password' => 'ApiPass123*',
            'device_name' => 'phpunit-test',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'access_token',
                'token_type',
                'user' => ['id', 'name', 'email', 'rol'],
            ]);
    }

    public function test_productos_api_crud_endpoints_work_correctly(): void
    {
        $user = User::factory()->administrador()->create();
        Sanctum::actingAs($user);

        $categoria = Categoria::factory()->create();

        // POST /api/productos
        $createRes = $this->postJson('/api/productos', [
            'categoria_id' => $categoria->id,
            'sku' => 'API-PROD-01',
            'nombre' => 'Monitor API 24 Pulgadas',
            'descripcion' => 'Creado desde prueba de API REST',
            'precio_compra' => 2200.00,
            'precio_venta' => 3150.00,
            'existencias' => 12,
            'stock_minimo' => 3,
        ]);

        $createRes->assertStatus(201)
            ->assertJsonPath('data.sku', 'API-PROD-01');

        $prodId = $createRes->json('data.id');

        // GET /api/productos
        $this->getJson('/api/productos')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        // GET /api/productos/{id}
        $this->getJson("/api/productos/{$prodId}")
            ->assertStatus(200)
            ->assertJsonPath('data.nombre', 'Monitor API 24 Pulgadas');

        // PUT /api/productos/{id}
        $this->putJson("/api/productos/{$prodId}", [
            'categoria_id' => $categoria->id,
            'sku' => 'API-PROD-01',
            'nombre' => 'Monitor API 24 FHD Actualizado',
            'precio_compra' => 2200.00,
            'precio_venta' => 3300.00,
            'existencias' => 12,
            'stock_minimo' => 3,
        ])->assertStatus(200)
            ->assertJsonPath('data.nombre', 'Monitor API 24 FHD Actualizado');

        // DELETE /api/productos/{id}
        $this->deleteJson("/api/productos/{$prodId}")
            ->assertStatus(200);

        $this->getJson("/api/productos/{$prodId}")
            ->assertStatus(404);
    }

    public function test_clientes_and_ventas_api_endpoints_work_correctly(): void
    {
        $user = User::factory()->empleado()->create();
        Sanctum::actingAs($user);

        // POST /api/clientes
        $cliRes = $this->postJson('/api/clientes', [
            'nombre' => 'Sofía',
            'apellidos' => 'Vargas Lugo',
            'email' => 'sofia.vargas@corporativo.mx',
            'telefono' => '5544332299',
            'direccion' => 'Av. Santa Fe 505, CDMX',
            'fecha_registro' => '2026-11-05',
        ]);

        $cliRes->assertStatus(201);
        $clienteId = $cliRes->json('data.id');

        // GET /api/clientes/{id}
        $this->getJson("/api/clientes/{$clienteId}")
            ->assertStatus(200)
            ->assertJsonPath('data.email', 'sofia.vargas@corporativo.mx');

        // PUT /api/clientes/{id}
        $this->putJson("/api/clientes/{$clienteId}", [
            'nombre' => 'Sofía Elena',
            'apellidos' => 'Vargas Lugo',
            'email' => 'sofia.vargas@corporativo.mx',
            'telefono' => '5544332299',
            'direccion' => 'Av. Santa Fe 600, CDMX',
        ])->assertStatus(200)
            ->assertJsonPath('data.nombre', 'Sofía Elena');

        // Preparar producto para POST /api/ventas
        $producto = Producto::factory()->create([
            'precio_compra' => 1000.00,
            'precio_venta' => 1500.00,
            'existencias' => 20,
        ]);

        // POST /api/ventas
        $ventaRes = $this->postJson('/api/ventas', [
            'cliente_id' => $clienteId,
            'metodo_pago' => 'transferencia',
            'aplicar_iva' => true,
            'productos' => [
                ['producto_id' => $producto->id, 'cantidad' => 4],
            ],
        ]);

        $ventaRes->assertStatus(201)
            ->assertJsonPath('data.subtotal', 6000)
            ->assertJsonPath('data.total', 6960);

        $ventaId = $ventaRes->json('data.id');

        // Verificar que existencias bajaron de 20 a 16
        $this->assertEquals(16, $producto->fresh()->existencias);

        // GET /api/ventas y GET /api/ventas/{id}
        $this->getJson('/api/ventas')->assertStatus(200);
        $this->getJson("/api/ventas/{$ventaId}")
            ->assertStatus(200)
            ->assertJsonPath('data.id', $ventaId);
    }
}
