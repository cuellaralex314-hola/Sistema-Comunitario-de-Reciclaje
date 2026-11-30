<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

abstract class PuntoRecepcionDataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100'],
            'direccion' => ['required', 'string', 'max:150'],
            'barrio_id' => ['nullable', 'integer', 'exists:barrios,id'],
            'latitud' => ['required', 'numeric', 'between:-90,90'],
            'longitud' => ['required', 'numeric', 'between:-180,180'],
            'horario' => ['nullable', 'string', 'max:120'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'activo' => ['sometimes', 'boolean'],
            'categorias' => ['required', 'array', 'min:1'],
            'categorias.*' => ['required', 'integer', 'distinct', 'exists:categorias_residuo,id'],
        ];
    }
}
