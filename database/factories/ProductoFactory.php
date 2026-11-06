<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Producto>
 */
class ProductoFactory extends Factory
{
    protected $model = Producto::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $precioCompra = fake()->randomFloat(2, 120, 4500);
        $precioVenta = round($precioCompra * fake()->randomFloat(2, 1.25, 1.65), 2);

        return [
            'categoria_id' => Categoria::factory(),
            'sku' => strtoupper(fake()->unique()->bothify('SKU-###??')),
            'nombre' => ucfirst(fake()->words(3, true)),
            'descripcion' => fake()->sentence(12),
            'precio_compra' => $precioCompra,
            'precio_venta' => $precioVenta,
            'existencias' => fake()->numberBetween(10, 80),
            'stock_minimo' => 5,
            'activo' => true,
        ];
    }

    public function bajoInventario(): static
    {
        return $this->state(fn (array $attributes) => [
            'existencias' => fake()->numberBetween(1, 4),
            'stock_minimo' => 8,
        ]);
    }
}

