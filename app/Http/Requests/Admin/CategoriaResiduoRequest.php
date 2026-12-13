<?php

namespace App\Http\Requests\Admin;

use App\Models\CategoriaResiduo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Datos de una categoría de la guía (alta y edición desde el panel admin).
 * El slug no se pide: se arma a partir del nombre al crearla y después no cambia,
 * porque los seeders y la guía ilustrada (GuiaIlustrada) buscan la categoría por él.
 */
class CategoriaResiduoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('categorias.gestionar') ?? false;
    }

    public function rules(): array
    {
        /** @var CategoriaResiduo|null $categoria */
        $categoria = $this->route('categoria');

        return [
            'nombre' => ['required', 'string', 'max:60', Rule::unique('categorias_residuo', 'nombre')->ignore($categoria)],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'instrucciones_preparacion' => ['nullable', 'string', 'max:1000'],
            'que_no_va' => ['nullable', 'string', 'max:1000'],
            'color_hex' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'reciclable' => ['required', 'boolean'],
            'factor_co2_kg' => ['nullable', 'numeric', 'between:0,999.99'],
            'activo' => ['sometimes', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'color_hex' => 'color',
            'instrucciones_preparacion' => 'cómo prepararlo',
            'que_no_va' => 'qué no va',
            'factor_co2_kg' => 'factor de CO₂',
        ];
    }

    public function messages(): array
    {
        return [
            'color_hex.regex' => 'El color tiene que tener el formato #RRGGBB.',
        ];
    }

    /** Evita que dos nombres distintos terminen con el mismo slug (p. ej. «Vidrio» y «vidrio!»). */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $slug = $this->slug();

                if ($slug === '') {
                    $validator->errors()->add('nombre', 'El nombre tiene que tener letras o números.');

                    return;
                }

                $existe = CategoriaResiduo::query()
                    ->where('slug', $slug)
                    ->when($this->route('categoria'), fn ($q, $categoria) => $q->whereKeyNot($categoria->getKey()))
                    ->exists();

                if ($existe && ! $validator->errors()->has('nombre')) {
                    $validator->errors()->add('nombre', 'Ya existe una categoría con un nombre equivalente.');
                }
            },
        ];
    }

    public function slug(): string
    {
        return Str::slug((string) $this->input('nombre'));
    }

    /** @return array<string, mixed> */
    public function datos(): array
    {
        $datos = $this->validated();

        if ($this->route('categoria') === null) {
            $datos['slug'] = $this->slug();
        }

        return $datos;
    }
}
