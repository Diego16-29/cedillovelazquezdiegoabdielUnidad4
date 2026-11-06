<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreVentaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('notas')) {
            $this->merge([
                'notas' => $this->filled('notas') ? trim(strip_tags((string) $this->input('notas'))) : null,
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'cliente_id' => ['required', 'integer', 'exists:clientes,id'],
            'metodo_pago' => ['required', 'string', Rule::in(['efectivo', 'tarjeta', 'transferencia'])],
            'notas' => ['nullable', 'string', 'max:500'],
            'aplicar_iva' => ['sometimes', 'boolean'],
            'productos' => ['required', 'array', 'min:1'],
            'productos.*.producto_id' => ['required', 'integer', 'exists:productos,id'],
            'productos.*.cantidad' => ['required', 'integer', 'min:1'],
        ];
    }
}

