<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\Producto;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VentasTransaccionalesTest extends TestCase
{
    use RefreshDatabase;

    public function test_registrar_venta_decrements_product_stock_and_creates_inventory_movement(): void
    {
        $user = User::factory()->empleado()->create();
        $cliente = Cliente::factory()->create();

        $productoA = Producto::factory()->create([
            'precio_compra' => 1000.00,
            'precio_venta' => 2000.00,
            'existencias' => 10,
        ]);

        $productoB = Producto::factory()->create([
            'precio_compra' => 500.00,
            'precio_venta' => 1000.00,
            'existencias' => 8,
        ]);

        // Venta de 2 unidades de A ($4,000) + 3 unidades de B ($3,000) = Subtotal $7,000, IVA 16% $1,120, Total $8,120
        $response = $this->actingAs($user)->post(route('ventas.store'), [
            'cliente_id' => $cliente->id,
            'metodo_pago' => 'tarjeta',
            'notas' => 'Venta de prueba transaccional',
            'aplicar_iva' => 1,
            'productos' => [
                ['producto_id' => $productoA->id, 'cantidad' => 2],
                ['producto_id' => $productoB->id, 'cantidad' => 3],
            ],
        ]);

        $venta = Venta::first();
        $this->assertNotNull($venta);
        $response->assertRedirect(route('ventas.show', $venta));

        $this->assertEquals(7000.00, (float) $venta->subtotal);
        $this->assertEquals(1120.00, (float) $venta->impuestos);
        $this->assertEquals(8120.00, (float) $venta->total);

        // Verificar disminución automática de existencias
        $this->assertEquals(8, $productoA->fresh()->existencias);
        $this->assertEquals(5, $productoB->fresh()->existencias);

        // Verificar movimientos de salida registrados en inventario_movimientos
        $this->assertDatabaseHas('inventario_movimientos', [
            'producto_id' => $productoA->id,
            'tipo_movimiento' => 'salida',
            'cantidad' => 2,
            'existencia_anterior' => 10,
            'existencia_nueva' => 8,
        ]);
    }

    public function test_venta_transaction_rolls_back_completely_when_stock_is_insufficient(): void
    {
        $user = User::factory()->empleado()->create();
        $cliente = Cliente::factory()->create();

        $productoOk = Producto::factory()->create(['existencias' => 10, 'precio_venta' => 500]);
        $productoSinStock = Producto::factory()->create(['existencias' => 2, 'precio_venta' => 800]);

        $response = $this->actingAs($user)->post(route('ventas.store'), [
            'cliente_id' => $cliente->id,
            'metodo_pago' => 'efectivo',
            'productos' => [
                ['producto_id' => $productoOk->id, 'cantidad' => 3],
                ['producto_id' => $productoSinStock->id, 'cantidad' => 5], // Excede las 2 unidades disponibles
            ],
        ]);

        $response->assertSessionHas('error');
        $this->assertEquals(0, Venta::count());
        // El primer producto NO debe haber sufrido descuento gracias al rollback de DB::transaction
        $this->assertEquals(10, $productoOk->fresh()->existencias);
        $this->assertEquals(2, $productoSinStock->fresh()->existencias);
    }
}

