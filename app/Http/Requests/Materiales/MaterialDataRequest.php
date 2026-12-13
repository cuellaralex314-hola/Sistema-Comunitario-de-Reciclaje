<?php

namespace App\Http\Requests\Materiales;

use App\Models\Material;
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
    }

    public function rules(): array
    {
        $material = $this->route('material');
        $categoriaActual = $material instanceof Material ? $material->categoria_id : null;

        return [
            'category_id' => [
                'required',
                'integer',
                // Activa, o la que la publicación ya tenía aunque después se haya desactivado.
                Rule::exists('categorias_residuo', 'id')->where(fn ($q) => $q
                    ->where('activo', true)
                    ->when($categoriaActual, fn ($q, $id) => $q->orWhere('id', $id))),
            ],
            'descripcion' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'numeric', 'gt:0', 'max:999999.99', 'decimal:0,2'],
            'unit' => ['required', Rule::in(self::UNIDADES_VALIDAS)],
            'direccion' => ['required', 'string', 'max:150'],
        ];
    }
}
