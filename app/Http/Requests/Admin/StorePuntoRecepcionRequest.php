<?php

namespace App\Http\Requests\Admin;

class StorePuntoRecepcionRequest extends PuntoRecepcionDataRequest
{
    public function rules(): array
    {
        return [
            ...parent::rules(),
            // Si el punto se crea desde la sugerencia de un vecino.
            'sugerencia_id' => ['nullable', 'integer', 'exists:sugerencias_punto,id'],
        ];
    }
}
