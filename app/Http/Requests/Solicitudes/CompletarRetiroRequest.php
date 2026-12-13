<?php

namespace App\Http\Requests\Solicitudes;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/**
 * Pesos reales del retiro: pesos[<id del material>] = kg.
 * Que estén TODOS los materiales de la solicitud lo verifica el servicio.
 */
class CompletarRetiroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Acepta coma decimal: «2,5» y «1.234,75» son 2.5 y 1234.75. */
    protected function prepareForValidation(): void
    {
        if (! is_array($this->input('pesos'))) {
            return;
        }

        $this->merge(['pesos' => array_map(function ($peso) {
            if (! is_string($peso) || ! str_contains($peso, ',')) {
                return $peso;
            }

            return str_replace(['.', ','], ['', '.'], trim($peso));
        }, $this->input('pesos'))]);
    }

    /** Un material puede pesar 0 (no estaba), pero no todos: eso no sería un retiro. */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isEmpty() && array_sum($this->input('pesos')) <= 0) {
                    $validator->errors()->add('pesos', 'Cargá el peso de al menos un material: no se puede completar un retiro con 0 kg.');
                }
            },
        ];
    }

    public function rules(): array
    {
        return [
            'pesos' => ['required', 'array', 'min:1'],
            'pesos.*' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:999999.99'],
        ];
    }

    public function messages(): array
    {
        return [
            'pesos.required' => 'Cargá el peso de los materiales retirados.',
            'pesos.*.required' => 'Cargá el peso de cada material.',
            'pesos.*.numeric' => 'El peso tiene que ser un número (por ejemplo 3,5).',
            'pesos.*.decimal' => 'El peso puede tener hasta 2 decimales.',
            'pesos.*.min' => 'El peso no puede ser negativo.',
            'pesos.*.max' => 'El peso es demasiado grande.',
        ];
    }
}
