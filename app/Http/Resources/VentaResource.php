<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VentaResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'folio' => $this->folio,
            'cliente_id' => $this->cliente_id,
            'cliente' => $this->whenLoaded('cliente', fn () => [
                'id' => $this->cliente->id,
                'nombre_completo' => $this->cliente->nombre_completo,
                'email' => $this->cliente->email,
            ]),
            'user_id' => $this->user_id,
            'vendedor' => $this->whenLoaded('usuario', fn () => [
                'id' => $this->usuario->id,
                'name' => $this->usuario->name,
            ]),
            'subtotal' => (float) $this->subtotal,
            'impuestos' => (float) $this->impuestos,
            'total' => (float) $this->total,
            'metodo_pago' => $this->metodo_pago,
            'estado' => $this->estado,
            'notas' => $this->notas,
            'fecha_venta' => $this->fecha_venta?->toIso8601String(),
            'detalles' => $this->whenLoaded('detalles', fn () => $this->detalles->map(fn ($detalle) => [
                'id' => $detalle->id,
                'producto_id' => $detalle->producto_id,
                'sku' => $detalle->producto?->sku,
                'producto' => $detalle->producto?->nombre,
                'cantidad' => (int) $detalle->cantidad,
                'precio_unitario' => (float) $detalle->precio_unitario,
                'subtotal' => (float) $detalle->subtotal,
            ])),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}

