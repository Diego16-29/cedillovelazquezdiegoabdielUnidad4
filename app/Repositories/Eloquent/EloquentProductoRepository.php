<?php

namespace App\Repositories\Eloquent;

use App\Models\Producto;
use App\Repositories\Contracts\ProductoRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class EloquentProductoRepository implements ProductoRepositoryInterface
{
    public function paginate(?string $buscar = null, ?int $categoriaId = null, bool $soloStockBajo = false, int $perPage = 10): LengthAwarePaginator
    {
        return Producto::query()
            ->with('categoria')
            ->buscar($buscar)
            ->porCategoria($categoriaId)
            ->when($soloStockBajo, fn ($query) => $query->conStockBajo())
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function allActivos(): Collection
    {
        return Producto::query()
            ->with('categoria')
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();
    }

    public function conStockBajo(): Collection
    {
        return Producto::query()
            ->with('categoria')
            ->conStockBajo()
            ->orderBy('existencias')
            ->get();
    }

    public function findById(int $id): ?Producto
    {
        return Producto::query()
            ->with(['categoria', 'movimientosInventario.usuario'])
            ->find($id);
    }

    public function findOrFail(int $id): Producto
    {
        return Producto::query()
            ->with(['categoria', 'movimientosInventario.usuario'])
            ->findOrFail($id);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Producto
    {
        return Producto::create($data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Producto $producto, array $data): Producto
    {
        $producto->update($data);

        return $producto->fresh(['categoria']);
    }

    public function delete(Producto $producto): bool
    {
        return (bool) $producto->delete();
    }
}

