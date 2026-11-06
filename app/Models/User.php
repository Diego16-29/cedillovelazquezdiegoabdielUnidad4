<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'role_id',
        'name',
        'email',
        'telefono',
        'activo',
        'password',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'activo' => 'boolean',
        ];
    }

    /**
     * Rol asignado al usuario.
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /**
     * Ventas registradas por el usuario.
     */
    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class, 'user_id');
    }

    /**
     * Movimientos de inventario realizados por el usuario.
     */
    public function movimientosInventario(): HasMany
    {
        return $this->hasMany(InventarioMovimiento::class, 'user_id');
    }

    /**
     * Determina si el usuario tiene el rol de Administrador.
     */
    public function esAdministrador(): bool
    {
        return $this->role?->slug === Role::SLUG_ADMIN;
    }

    /**
     * Determina si el usuario tiene el rol de Empleado.
     */
    public function esEmpleado(): bool
    {
        return $this->role?->slug === Role::SLUG_EMPLEADO;
    }

    /**
     * Verifica si el usuario posee alguno de los roles indicados.
     *
     * @param  array<int, string>|string  $roles
     */
    public function tieneRol(array|string $roles): bool
    {
        $listaRoles = is_array($roles) ? $roles : [$roles];

        return in_array($this->role?->slug, $listaRoles, true);
    }
}
