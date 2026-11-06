<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nombre' => trim(strip_tags((string) $this->input('nombre'))),
            'apellidos' => trim(strip_tags((string) $this->input('apellidos'))),
            'email' => strtolower(trim(strip_tags((string) $this->input('email')))),
            'telefono' => trim(strip_tags((string) $this->input('telefono'))),
            'direccion' => trim(strip_tags((string) $this->input('direccion'))),
            'fecha_registro' => $this->input('fecha_registro') ?: now()->toDateString(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:clientes,email'],
            'telefono' => ['required', 'string', 'max:30'],
            'direccion' => ['required', 'string', 'max:255'],
            'fecha_registro' => ['required', 'date'],
            'activo' => ['sometimes', 'boolean'],
        ];
    }
}

