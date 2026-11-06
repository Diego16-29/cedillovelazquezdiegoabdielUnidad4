<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $datosSanitizados = [];
        foreach (['nombre', 'apellidos', 'telefono', 'direccion'] as $campo) {
            if ($this->has($campo)) {
                $datosSanitizados[$campo] = trim(strip_tags((string) $this->input($campo)));
            }
        }
        if ($this->has('email')) {
            $datosSanitizados['email'] = strtolower(trim(strip_tags((string) $this->input('email'))));
        }

        if (! empty($datosSanitizados)) {
            $this->merge($datosSanitizados);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $clienteParam = $this->route('cliente') ?? $this->route('id');
        $clienteId = is_object($clienteParam) ? $clienteParam->id : $clienteParam;

        return [
            'nombre' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150', Rule::unique('clientes', 'email')->ignore($clienteId)],
            'telefono' => ['required', 'string', 'max:30'],
            'direccion' => ['required', 'string', 'max:255'],
            'fecha_registro' => ['sometimes', 'date'],
            'activo' => ['sometimes', 'boolean'],
        ];
    }
}

