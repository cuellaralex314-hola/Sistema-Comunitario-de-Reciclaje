<?php

namespace App\Http\Requests\Solicitudes;

use App\Models\Material;
use App\Models\SolicitudRetiro;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Valida el formulario "Nueva solicitud de retiro" del vecino (T36 / HU9).
 *
 * Reglas importantes:
 *  - Solo se pueden pedir materiales PROPIOS y DISPONIBLES (no reservados
 *    en otra solicitud, ni retirados, ni dados de baja).
 *  - La fecha preferida no puede ser en el pasado.
 *  - franja_horaria solo acepta los dos valores que tiene la columna enum.
 */
class StoreSolicitudRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', SolicitudRetiro::class);
    }

    /** Limpia espacios antes de validar. */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'direccion' => trim((string) $this->input('direccion')),
            'telefono_contacto' => trim((string) $this->input('telefono_contacto')),
            'observaciones' => $this->filled('observaciones') ? trim((string) $this->input('observaciones')) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'materiales' => ['required', 'array', 'min:1', 'max:20'],
            'materiales.*' => [
                'integer',
                'distinct',
                Rule::exists('materiales', 'id')
                    ->where('user_id', $this->user()->id)
                    ->where('estado', Material::DISPONIBLE),
            ],
            'barrio_id' => ['nullable', 'integer', 'exists:barrios,id'],
            'direccion' => ['required', 'string', 'max:150'],
            'telefono_contacto' => ['required', 'string', 'max:30', 'regex:/^[0-9 +()\-]{6,30}$/'],
            'fecha_preferida' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:+60 days'],
            'franja_horaria' => ['required', Rule::in(['mañana', 'tarde'])],
            'latitud' => ['nullable', 'required_with:longitud', 'numeric', 'between:-90,90'],
            'longitud' => ['nullable', 'required_with:latitud', 'numeric', 'between:-180,180'],
            'observaciones' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'materiales.required' => 'Elegí al menos un material para retirar.',
            'materiales.min' => 'Elegí al menos un material para retirar.',
            'materiales.*.exists' => 'Uno de los materiales ya no está disponible o no es tuyo.',
            'materiales.*.distinct' => 'Elegiste el mismo material dos veces.',
            'direccion.required' => 'Indicá la dirección de retiro.',
            'telefono_contacto.required' => 'Indicá un teléfono para que el recolector te avise.',
            'telefono_contacto.regex' => 'El teléfono solo puede tener números, espacios, guiones o paréntesis.',
            'fecha_preferida.required' => 'Elegí una fecha preferida.',
            'fecha_preferida.after_or_equal' => 'La fecha preferida no puede ser anterior a hoy.',
            'fecha_preferida.before_or_equal' => 'La fecha preferida puede ser como máximo dentro de 60 días.',
            'franja_horaria.required' => 'Elegí una franja horaria.',
            'franja_horaria.in' => 'Elegí mañana o tarde.',
        ];
    }

    public function attributes(): array
    {
        return [
            'barrio_id' => 'barrio',
            'telefono_contacto' => 'teléfono',
            'fecha_preferida' => 'fecha preferida',
            'franja_horaria' => 'franja horaria',
        ];
    }
}
