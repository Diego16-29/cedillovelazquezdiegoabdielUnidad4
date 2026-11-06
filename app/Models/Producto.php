<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'productos';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'categoria_id',
        'sku',
        'nombre',
        'descripcion',
        'precio_compra',
        'precio_venta',
        'existencias',
        'stock_minimo',
        'activo',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'precio_compra' => 'decimal:2',
            'precio_venta' => 'decimal:2',
            'existencias' => 'integer',
            'stock_minimo' => 'integer',
            'activo' => 'boolean',
        ];
    }

    /**
     * Categoría a la que pertenece el producto.
     */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    /**
     * Movimientos de inventario del producto.
     */
    public function movimientosInventario(): HasMany
    {
        return $this->hasMany(InventarioMovimiento::class, 'producto_id');
    }

    /**
     * Detalles de venta en los que se incluye el producto.
     */
    public function detallesVenta(): HasMany
    {
        return $this->hasMany(VentaDetalle::class, 'producto_id');
    }

    /**
     * Determina si las existencias están por debajo o igual al stock mínimo.
     */
    public function tieneStockBajo(): bool
    {
        return $this->existencias <= $this->stock_minimo;
    }

    /**
     * Scope de búsqueda por nombre o código SKU.
     */
    public function scopeBuscar(Builder $query, ?string $termino): Builder
    {
        if (empty($termino)) {
            return $query;
        }

        $terminoLimpio = trim($termino);

        return $query->where(function (Builder $q) use ($terminoLimpio) {
            $q->where('nombre', 'like', "%{$terminoLimpio}%")
                ->orWhere('sku', 'like', "%{$terminoLimpio}%")
                ->orWhere('descripcion', 'like', "%{$terminoLimpio}%");
        });
    }

    /**
     * Scope para filtrar por categoría.
     */
    public function scopePorCategoria(Builder $query, ?int $categoriaId): Builder
    {
        if (empty($categoriaId)) {
            return $query;
        }

        return $query->where('categoria_id', $categoriaId);
    }

    /**
     * Scope para productos con inventario bajo.
     */
    public function scopeConStockBajo(Builder $query): Builder
    {
        return $query->whereColumn('existencias', '<=', 'stock_minimo');
    }
}

