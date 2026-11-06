<?php

namespace App\Repositories\Eloquent;

use App\Models\Venta;
use App\Repositories\Contracts\VentaRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class EloquentVentaRepository implements VentaRepositoryInterface
{
    public function paginate(?string $buscar = null, ?string $metodoPago = null, int $perPage = 10): LengthAwarePaginator
    {
        return Venta::query()
            ->with(['cliente', 'usuario', 'detalles.producto'])
            ->when($buscar, function (Builder $query, string $termino) {
                $terminoLimpio = trim($termino);
                $query->where(function (Builder $q) use ($terminoLimpio) {
                    $q->where('folio', 'like', "%{$terminoLimpio}%")
                        ->orWhereHas('cliente', function (Builder $cq) use ($terminoLimpio) {
                            $cq->where('nombre', 'like', "%{$terminoLimpio}%")
                                ->orWhere('apellidos', 'like', "%{$terminoLimpio}%")
                                ->orWhere('email', 'like', "%{$terminoLimpio}%");
                        });
                });
            })
            ->when($metodoPago, fn (Builder $query, string $metodo) => $query->where('metodo_pago', $metodo))
            ->orderByDesc('fecha_venta')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findById(int $id): ?Venta
    {
        return Venta::query()
            ->with(['cliente', 'usuario', 'detalles.producto.categoria'])
            ->find($id);
    }

    public function findOrFail(int $id): Venta
    {
        return Venta::query()
            ->with(['cliente', 'usuario', 'detalles.producto.categoria'])
            ->findOrFail($id);
    }
}

