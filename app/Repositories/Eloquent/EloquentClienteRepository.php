<?php

namespace App\Repositories\Eloquent;

use App\Models\Cliente;
use App\Repositories\Contracts\ClienteRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class EloquentClienteRepository implements ClienteRepositoryInterface
{
    public function paginate(?string $buscar = null, int $perPage = 10): LengthAwarePaginator
    {
        return Cliente::query()
            ->withCount('ventas')
            ->withSum('ventas', 'total')
            ->buscar($buscar)
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function allActivos(): Collection
    {
        return Cliente::query()
            ->where('activo', true)
            ->orderBy('nombre')
            ->orderBy('apellidos')
            ->get();
    }

    public function findById(int $id): ?Cliente
    {
        return Cliente::query()
            ->with(['ventas.detalles.producto', 'ventas.usuario'])
            ->find($id);
    }

    public function findOrFail(int $id): Cliente
    {
        return Cliente::query()
            ->with(['ventas.detalles.producto', 'ventas.usuario'])
            ->findOrFail($id);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Cliente
    {
        return Cliente::create($data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Cliente $cliente, array $data): Cliente
    {
        $cliente->update($data);

        return $cliente->fresh();
    }

    public function delete(Cliente $cliente): bool
    {
        return (bool) $cliente->delete();
    }
}

