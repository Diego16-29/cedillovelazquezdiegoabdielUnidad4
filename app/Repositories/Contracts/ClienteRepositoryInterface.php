<?php

namespace App\Repositories\Contracts;

use App\Models\Cliente;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ClienteRepositoryInterface
{
    public function paginate(?string $buscar = null, int $perPage = 10): LengthAwarePaginator;

    public function allActivos(): Collection;

    public function findById(int $id): ?Cliente;

    public function findOrFail(int $id): Cliente;

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Cliente;

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Cliente $cliente, array $data): Cliente;

    public function delete(Cliente $cliente): bool;
}

