<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'sku' => strtoupper(trim(strip_tags((string) $this->input('sku')))),
            'nombre' => trim(strip_tags((string) $this->input('nombre'))),
            'descripcion' => $this->filled('descripcion') ? trim(strip_tags((string) $this->input('descripcion'))) : null,
            'existencias' => $this->input('existencias', 0),
            'stock_minimo' => $this->input('stock_minimo', 5),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'sku' => ['required', 'string', 'max:50', 'unique:productos,sku'],
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'precio_compra' => ['required', 'numeric', 'min:0.01'],
            'precio_venta' => ['required', 'numeric', 'min:0.01', 'gte:precio_compra'],
            'existencias' => ['required', 'integer', 'min:0'],
            'stock_minimo' => ['required', 'integer', 'min:0'],
            'activo' => ['sometimes', 'boolean'],
        ];
    }
}

