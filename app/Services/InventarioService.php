<?php

namespace App\Services;

use App\Models\InventarioMovimiento;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class InventarioService
{
    /**
     * Registra un movimiento de inventario (entrada, salida o ajuste) de forma transaccional.
     *
     * @param  array{
     *     producto_id: int,
     *     tipo_movimiento: string,
     *     cantidad: int,
     *     motivo?: string|null
     * }  $datos
     */
    public function registrarMovimiento(array $datos, int $userId): InventarioMovimiento
    {
        return DB::transaction(function () use ($datos, $userId) {
            /** @var Producto $producto */
            $producto = Producto::query()->lockForUpdate()->findOrFail($datos['producto_id']);

            $existenciaAnterior = (int) $producto->existencias;
            $cantidad = (int) $datos['cantidad'];
            $tipo = $datos['tipo_movimiento'];

            if ($cantidad < 0) {
                throw new InvalidArgumentException('La cantidad no puede ser negativa.');
            }

            if ($tipo === InventarioMovimiento::TIPO_ENTRADA) {
                if ($cantidad <= 0) {
                    throw new InvalidArgumentException('La cantidad de entrada debe ser mayor a cero.');
                }
                $existenciaNueva = $existenciaAnterior + $cantidad;
            } elseif ($tipo === InventarioMovimiento::TIPO_SALIDA) {
                if ($cantidad <= 0) {
                    throw new InvalidArgumentException('La cantidad de salida debe ser mayor a cero.');
                }
                if ($existenciaAnterior < $cantidad) {
                    throw new InvalidArgumentException(
                        "Existencias insuficientes para '{$producto->nombre}'. Disponible: {$existenciaAnterior}, solicitado: {$cantidad}."
                    );
                }
                $existenciaNueva = $existenciaAnterior - $cantidad;
            } elseif ($tipo === InventarioMovimiento::TIPO_AJUSTE) {
                $existenciaNueva = $cantidad;
                $cantidad = abs($existenciaNueva - $existenciaAnterior);
            } else {
                throw new InvalidArgumentException('Tipo de movimiento de inventario no válido.');
            }

            $producto->update([
                'existencias' => $existenciaNueva,
            ]);

            return InventarioMovimiento::create([
                'producto_id' => $producto->id,
                'user_id' => $userId,
                'tipo_movimiento' => $tipo,
                'cantidad' => $cantidad,
                'existencia_anterior' => $existenciaAnterior,
                'existencia_nueva' => $existenciaNueva,
                'motivo' => $datos['motivo'] ?? 'Movimiento manual de inventario',
                'fecha' => now(),
            ]);
        });
    }
}

