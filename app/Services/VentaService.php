<?php

namespace App\Services;

use App\Models\InventarioMovimiento;
use App\Models\Producto;
use App\Models\Venta;
use App\Models\VentaDetalle;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class VentaService
{
    /**
     * Registra una nueva venta disminuyendo automáticamente existencias dentro de una transacción de base de datos.
     *
     * @param  array{
     *     cliente_id: int,
     *     metodo_pago: string,
     *     notas?: string|null,
     *     aplicar_iva?: bool,
     *     productos: array<int, array{producto_id: int, cantidad: int}>
     * }  $datos
     */
    public function registrarVenta(array $datos, int $userId): Venta
    {
        return DB::transaction(function () use ($datos, $userId) {
            if (empty($datos['productos'])) {
                throw new InvalidArgumentException('Debe agregar al menos un producto a la venta.');
            }

            // Consolidar cantidades si un mismo producto viene repetido en el arreglo
            $itemsConsolidados = [];
            foreach ($datos['productos'] as $item) {
                $prodId = (int) $item['producto_id'];
                $cant = (int) $item['cantidad'];

                if ($cant <= 0) {
                    throw new InvalidArgumentException('La cantidad de cada producto debe ser mayor a cero.');
                }

                $itemsConsolidados[$prodId] = ($itemsConsolidados[$prodId] ?? 0) + $cant;
            }

            $subtotalGeneral = 0.0;
            $partidasPreparadas = [];

            foreach ($itemsConsolidados as $prodId => $cantidadSolicitada) {
                /** @var Producto $producto */
                $producto = Producto::query()->lockForUpdate()->findOrFail($prodId);

                if (! $producto->activo) {
                    throw new InvalidArgumentException("El producto '{$producto->nombre}' se encuentra inactivo.");
                }

                if ($producto->existencias < $cantidadSolicitada) {
                    throw new InvalidArgumentException(
                        "Stock insuficiente para '{$producto->nombre}' (SKU: {$producto->sku}). Disponible: {$producto->existencias}, solicitado: {$cantidadSolicitada}."
                    );
                }

                $precioUnitario = (float) $producto->precio_venta;
                $subtotalPartida = round($precioUnitario * $cantidadSolicitada, 2);
                $subtotalGeneral += $subtotalPartida;

                $partidasPreparadas[] = [
                    'producto' => $producto,
                    'cantidad' => $cantidadSolicitada,
                    'precio_unitario' => $precioUnitario,
                    'subtotal' => $subtotalPartida,
                ];
            }

            $subtotalGeneral = round($subtotalGeneral, 2);
            $aplicarIva = $datos['aplicar_iva'] ?? true;
            $impuestos = $aplicarIva ? round($subtotalGeneral * 0.16, 2) : 0.00;
            $total = round($subtotalGeneral + $impuestos, 2);

            $folio = $this->generarFolioUnico();

            $venta = Venta::create([
                'folio' => $folio,
                'cliente_id' => $datos['cliente_id'],
                'user_id' => $userId,
                'subtotal' => $subtotalGeneral,
                'impuestos' => $impuestos,
                'total' => $total,
                'metodo_pago' => $datos['metodo_pago'],
                'estado' => 'completada',
                'notas' => $datos['notas'] ?? null,
                'fecha_venta' => now(),
            ]);

            foreach ($partidasPreparadas as $partida) {
                /** @var Producto $producto */
                $producto = $partida['producto'];
                $cantidad = $partida['cantidad'];
                $existenciaAnterior = (int) $producto->existencias;
                $existenciaNueva = $existenciaAnterior - $cantidad;

                VentaDetalle::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $producto->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $partida['precio_unitario'],
                    'subtotal' => $partida['subtotal'],
                ]);

                $producto->update([
                    'existencias' => $existenciaNueva,
                ]);

                InventarioMovimiento::create([
                    'producto_id' => $producto->id,
                    'user_id' => $userId,
                    'tipo_movimiento' => InventarioMovimiento::TIPO_SALIDA,
                    'cantidad' => $cantidad,
                    'existencia_anterior' => $existenciaAnterior,
                    'existencia_nueva' => $existenciaNueva,
                    'motivo' => "Salida por venta folio {$folio}",
                    'fecha' => now(),
                ]);
            }

            return $venta->load(['cliente', 'usuario', 'detalles.producto']);
        });
    }

    /**
     * Genera un folio único con formato VTA-YYYYMM-XXXX.
     */
    private function generarFolioUnico(): string
    {
        $prefijo = 'VTA-'.now()->format('Ym').'-';
        $ultimaVenta = Venta::query()
            ->where('folio', 'like', "{$prefijo}%")
            ->orderByDesc('id')
            ->first();

        $consecutivo = 1;
        if ($ultimaVenta && preg_match('/-(\d{4,})$/', $ultimaVenta->folio, $matches)) {
            $consecutivo = ((int) $matches[1]) + 1;
        } else {
            $consecutivo = Venta::count() + 1;
        }

        $folio = $prefijo.str_pad((string) $consecutivo, 4, '0', STR_PAD_LEFT);

        while (Venta::where('folio', $folio)->exists()) {
            $consecutivo++;
            $folio = $prefijo.str_pad((string) $consecutivo, 4, '0', STR_PAD_LEFT);
        }

        return $folio;
    }
}

