<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $datos = [];
        if ($this->has('sku')) {
            $datos['sku'] = strtoupper(trim(strip_tags((string) $this->input('sku'))));
        }
        if ($this->has('nombre')) {
            $datos['nombre'] = trim(strip_tags((string) $this->input('nombre')));
        }
        if ($this->has('descripcion')) {
            $datos['descripcion'] = $this->filled('descripcion') ? trim(strip_tags((string) $this->input('descripcion'))) : null;
        }
        if (! empty($datos)) {
            $this->merge($datos);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $productoParam = $this->route('producto') ?? $this->route('id');
        $productoId = is_object($productoParam) ? $productoParam->id : $productoParam;

        return [
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'sku' => ['required', 'string', 'max:50', Rule::unique('productos', 'sku')->ignore($productoId)],
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'precio_compra' => ['required', 'numeric', 'min:0.01'],
            'precio_venta' => ['required', 'numeric', 'min:0.01', 'gte:precio_compra'],
            'existencias' => ['sometimes', 'integer', 'min:0'],
            'stock_minimo' => ['sometimes', 'integer', 'min:0'],
            'activo' => ['sometimes', 'boolean'],
        ];
    }
}

