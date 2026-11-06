<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    use HasFactory;

    protected $table = 'clientes';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nombre',
        'apellidos',
        'email',
        'telefono',
        'direccion',
        'fecha_registro',
        'activo',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fecha_registro' => 'date',
            'activo' => 'boolean',
        ];
    }

    /**
     * Nombre completo del cliente.
     */
    public function getNombreCompletoAttribute(): string
    {
        return trim("{$this->nombre} {$this->apellidos}");
    }

    /**
     * Historial de ventas/compras del cliente.
     */
    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class, 'cliente_id');
    }

    /**
     * Scope de búsqueda por nombre, apellidos, correo o teléfono.
     */
    public function scopeBuscar(Builder $query, ?string $termino): Builder
    {
        if (empty($termino)) {
            return $query;
        }

        $terminoLimpio = trim($termino);

        return $query->where(function (Builder $q) use ($terminoLimpio) {
            $q->where('nombre', 'like', "%{$terminoLimpio}%")
                ->orWhere('apellidos', 'like', "%{$terminoLimpio}%")
                ->orWhere('email', 'like', "%{$terminoLimpio}%")
                ->orWhere('telefono', 'like', "%{$terminoLimpio}%");
        });
    }
}

