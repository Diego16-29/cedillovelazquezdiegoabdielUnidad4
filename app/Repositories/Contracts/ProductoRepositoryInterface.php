<?php

namespace App\Repositories\Contracts;

use App\Models\Producto;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ProductoRepositoryInterface
{
    public function paginate(?string $buscar = null, ?int $categoriaId = null, bool $soloStockBajo = false, int $perPage = 10): LengthAwarePaginator;

    public function allActivos(): Collection;

    public function conStockBajo(): Collection;

    public function findById(int $id): ?Producto;

    public function findOrFail(int $id): Producto;

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Producto;

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Producto $producto, array $data): Producto;

    public function delete(Producto $producto): bool;
}

