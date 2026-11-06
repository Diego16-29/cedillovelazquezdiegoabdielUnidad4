<?php

namespace Database\Factories;

use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Role>
 */
class RoleFactory extends Factory
{
    protected $model = Role::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => 'Empleado',
            'slug' => Role::SLUG_EMPLEADO,
            'descripcion' => 'Operador de ventas, clientes e inventario.',
        ];
    }

    public function administrador(): static
    {
        return $this->state(fn (array $attributes) => [
            'nombre' => 'Administrador',
            'slug' => Role::SLUG_ADMIN,
            'descripcion' => 'Acceso completo a todos los módulos del sistema SIGE.',
        ]);
    }
}

