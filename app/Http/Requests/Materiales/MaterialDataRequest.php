<?php

namespace App\Http\Requests\Materiales;

use App\Models\Material;
use App\Services\FotoMaterialService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class MaterialDataRequest extends FormRequest
{
    public const UNIDADES_VALIDAS = ['kg', 'unidades', 'bolsas'];

    public function authorize(): bool
    {
        $user = $this->user();

        if ($user === null) {
            return false;
        }

        $material = $this->route('material');

        return $material instanceof Material
            ? $user->can('update', $material)
            : $user->can('create', Material::class);
    }

    protected function prepareForValidation(): void
    {
        $direccion = $this->input('direccion');

        if (is_string($direccion)) {
            $this->merge(['direccion' => trim($direccion)]);
        }

        // Una nota con solo espacios se guarda como "sin nota".
        $nota = $this->input('nota');
        if (is_string($nota)) {
            $nota = trim($nota);
            $this->merge(['nota' => $nota === '' ? null : $nota]);
        }
    }

    public function rules(): array
    {
        return [
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categorias_residuo', 'id')->where('activo', true),
            ],
            'descripcion' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'numeric', 'gt:0', 'max:999999.99', 'decimal:0,2'],
            'unit' => ['required', Rule::in(self::UNIDADES_VALIDAS)],
            'direccion' => ['required', 'string', 'max:150'],
            'foto' => FotoMaterialService::reglas(),
            'quitar_foto' => ['nullable', 'boolean'],
            'nota' => ['nullable', 'string', 'max:140'],
        ];
    }

    public function messages(): array
    {
        return FotoMaterialService::mensajes() + [
            'nota.max' => 'La nota puede tener hasta 140 caracteres.',
        ];
    }
}
