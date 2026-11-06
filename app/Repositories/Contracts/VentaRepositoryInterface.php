<?php

namespace App\Repositories\Contracts;

use App\Models\Venta;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface VentaRepositoryInterface
{
    public function paginate(?string $buscar = null, ?string $metodoPago = null, int $perPage = 10): LengthAwarePaginator;

    public function findById(int $id): ?Venta;

    public function findOrFail(int $id): Venta;
}

