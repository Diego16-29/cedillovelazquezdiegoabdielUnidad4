<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientesProductosInventarioTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_register_edit_and_validate_cliente(): void
    {
        $user = User::factory()->empleado()->create();

        // Validación server-side cuando faltan campos obligatorios
        $this->actingAs($user)
            ->post(route('clientes.store'), [])
            ->assertSessionHasErrors(['nombre', 'apellidos', 'email', 'telefono', 'direccion']);

        // Registro exitoso con sanitización XSS
        $response = $this->actingAs($user)->post(route('clientes.store'), [
            'nombre' => '<b>Ricardo</b>',
            'apellidos' => 'Montoya Solís',
            'email' => 'ricardo.montoya@empresa.mx',
            'telefono' => '5599887766',
            'direccion' => 'Av. Universidad 1200, CDMX',
            'fecha_registro' => '2026-11-05',
        ]);

        $response->assertRedirect(route('clientes.index'));
        $this->assertDatabaseHas('clientes', [
            'nombre' => 'Ricardo',
            'email' => 'ricardo.montoya@empresa.mx',
        ]);

        $cliente = Cliente::where('email', 'ricardo.montoya@empresa.mx')->firstOrFail();

        $updateResponse = $this->actingAs($user)->put(route('clientes.update', $cliente), [
            'nombre' => 'Ricardo Alberto',
            'apellidos' => 'Montoya Solís',
            'email' => 'ricardo.montoya@empresa.mx',
            'telefono' => '5599887700',
            'direccion' => 'Av. Universidad 1500, CDMX',
            'fecha_registro' => '2026-11-05',
            'activo' => 1,
        ]);

        $updateResponse->assertRedirect(route('clientes.index'));
        $this->assertDatabaseHas('clientes', [
            'id' => $cliente->id,
            'nombre' => 'Ricardo Alberto',
        ]);
    }

    public function test_can_register_producto_and_reject_invalid_prices(): void
    {
        $user = User::factory()->administrador()->create();
        $categoria = Categoria::factory()->create(['nombre' => 'Equipos de Red']);

        // El precio de venta no puede ser menor al precio de compra
        $this->actingAs($user)->post(route('productos.store'), [
            'categoria_id' => $categoria->id,
            'sku' => 'SW-TEST-01',
            'nombre' => 'Switch 8 Puertos',
            'precio_compra' => 1500.00,
            'precio_venta' => 1200.00,
            'existencias' => 10,
            'stock_minimo' => 3,
        ])->assertSessionHasErrors('precio_venta');

        // Registro válido
        $response = $this->actingAs($user)->post(route('productos.store'), [
            'categoria_id' => $categoria->id,
            'sku' => 'sw-test-01',
            'nombre' => 'Switch Empresarial 8 Puertos',
            'descripcion' => 'Switch Gigabit administrable',
            'precio_compra' => 1500.00,
            'precio_venta' => 2190.00,
            'existencias' => 15,
            'stock_minimo' => 4,
        ]);

        $response->assertRedirect(route('productos.index'));
        $this->assertDatabaseHas('productos', [
            'sku' => 'SW-TEST-01',
            'existencias' => 15,
        ]);

        // Verifica que el alta con existencias > 0 genere movimiento inicial de inventario
        $this->assertDatabaseHas('inventario_movimientos', [
            'tipo_movimiento' => 'entrada',
            'cantidad' => 15,
            'existencia_nueva' => 15,
        ]);
    }

    public function test_inventory_movements_update_stock_correctly_and_prevent_negative_stock(): void
    {
        $user = User::factory()->empleado()->create();
        $producto = Producto::factory()->create([
            'existencias' => 10,
            'stock_minimo' => 5,
        ]);

        // 1. Entrada de 8 unidades -> nueva existencia: 18
        $this->actingAs($user)->post(route('inventario.store'), [
            'producto_id' => $producto->id,
            'tipo_movimiento' => 'entrada',
            'cantidad' => 8,
            'motivo' => 'Reposición de proveedor',
        ])->assertRedirect(route('inventario.index'));

        $this->assertEquals(18, $producto->fresh()->existencias);

        // 2. Salida de 5 unidades -> nueva existencia: 13
        $this->actingAs($user)->post(route('inventario.store'), [
            'producto_id' => $producto->id,
            'tipo_movimiento' => 'salida',
            'cantidad' => 5,
            'motivo' => 'Muestra comercial autorizada',
        ])->assertRedirect(route('inventario.index'));

        $this->assertEquals(13, $producto->fresh()->existencias);

        // 3. Intento de salida mayor a las existencias (50 > 13) -> debe rechazarse y mantener stock en 13
        $this->actingAs($user)->post(route('inventario.store'), [
            'producto_id' => $producto->id,
            'tipo_movimiento' => 'salida',
            'cantidad' => 50,
            'motivo' => 'Intento excedido',
        ])->assertSessionHas('error');

        $this->assertEquals(13, $producto->fresh()->existencias);

        // 4. Ajuste físico a 20 unidades exactas
        $this->actingAs($user)->post(route('inventario.store'), [
            'producto_id' => $producto->id,
            'tipo_movimiento' => 'ajuste',
            'cantidad' => 20,
            'motivo' => 'Conteo cíclico mensual',
        ])->assertRedirect(route('inventario.index'));

        $this->assertEquals(20, $producto->fresh()->existencias);
    }
}

