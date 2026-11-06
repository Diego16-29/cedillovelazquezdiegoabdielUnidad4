<?php

namespace Database\Factories;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'role_id' => fn () => Role::firstOrCreate(
                ['slug' => Role::SLUG_EMPLEADO],
                ['nombre' => 'Empleado', 'descripcion' => 'Operador de ventas, clientes e inventario.']
            )->id,
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'telefono' => fake()->numerify('55########'),
            'activo' => true,
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    public function administrador(): static
    {
        return $this->state(fn (array $attributes) => [
            'role_id' => Role::firstOrCreate(
                ['slug' => Role::SLUG_ADMIN],
                ['nombre' => 'Administrador', 'descripcion' => 'Acceso completo a todos los módulos del sistema SIGE.']
            )->id,
        ]);
    }

    public function empleado(): static
    {
        return $this->state(fn (array $attributes) => [
            'role_id' => Role::firstOrCreate(
                ['slug' => Role::SLUG_EMPLEADO],
                ['nombre' => 'Empleado', 'descripcion' => 'Operador de ventas, clientes e inventario.']
            )->id,
        ]);
    }

    public function inactivo(): static
    {
        return $this->state(fn (array $attributes) => [
            'activo' => false,
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
