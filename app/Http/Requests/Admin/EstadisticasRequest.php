<?php

namespace App\Http\Requests\Admin;

use Carbon\CarbonImmutable;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Filtro por período del panel de estadísticas .
 * Las dos fechas son opcionales: sin ninguna, se muestra todo el historial.
 */
class EstadisticasRequest extends FormRequest
{
    /** Con fechas inválidas se vuelve siempre al panel sin filtros (evita redirigir a la misma URL inválida). */
    protected $redirectRoute = 'admin.estadisticas';

    /** El acceso lo controlan la ruta (rol:admin) y el permiso estadisticas.ver. */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'desde' => ['nullable', 'date_format:Y-m-d'],
            'hasta' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:desde'],
        ];
    }

    public function messages(): array
    {
        return [
            'desde.date_format' => 'La fecha «desde» no es válida.',
            'hasta.date_format' => 'La fecha «hasta» no es válida.',
            'hasta.after_or_equal' => 'La fecha «hasta» no puede ser anterior a «desde».',
        ];
    }

    public function desde(): ?CarbonImmutable
    {
        return $this->filled('desde') ? CarbonImmutable::createFromFormat('Y-m-d', $this->validated('desde')) : null;
    }

    public function hasta(): ?CarbonImmutable
    {
        return $this->filled('hasta') ? CarbonImmutable::createFromFormat('Y-m-d', $this->validated('hasta')) : null;
    }
}
