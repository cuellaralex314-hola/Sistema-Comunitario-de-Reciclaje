<?php

namespace App\Http\Controllers;

use App\Http\Requests\Materiales\MaterialDataRequest;
use App\Http\Requests\Materiales\StoreMaterialRequest;
use App\Http\Requests\Materiales\UpdateMaterialRequest;
use App\Models\CategoriaResiduo;
use App\Models\Material;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MaterialController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'estado' => ['nullable', Rule::in([Material::DISPONIBLE, Material::RESERVADO, Material::RETIRADO, Material::CANCELADO])],
        ]);
        $estado = $validated['estado'] ?? '';

        $query = $request->user()
            ->materiales()
            ->with('categoria')
            ->latest();

        if ($estado !== '') {
            $query->where('estado', $estado);
        }

        $publicaciones = $query->paginate(15)->withQueryString();

        return view('publications.index', compact('publicaciones', 'estado'));
    }

    public function create(): View
    {
        Gate::authorize('create', Material::class);

        return view('publications.create', [
            'categorias' => $this->categorias(),
            'material' => null,
            'unidades' => MaterialDataRequest::UNIDADES_VALIDAS,
            'action' => route('publications.store'),
            'method' => 'POST',
            'heading' => 'Publicar material reciclable',
            'submitLabel' => 'Publicar material',
        ]);
    }

    public function store(StoreMaterialRequest $request): RedirectResponse
    {
        Gate::authorize('create', Material::class);

        $request->user()->materiales()->create(
            $this->datosPersistibles($request->validated()),
        );

        return redirect()
            ->route('publications.index')
            ->with('status', 'La publicación se creó correctamente.');
    }

    public function edit(Material $material): View
    {
        Gate::authorize('update', $material);

        return view('publications.edit', [
            'categorias' => $this->categorias($material),
            'material' => $material,
            'unidades' => MaterialDataRequest::UNIDADES_VALIDAS,
            'action' => route('publications.update', $material),
            'method' => 'PUT',
            'heading' => 'Editar publicación',
            'submitLabel' => 'Guardar cambios',
        ]);
    }

    public function update(UpdateMaterialRequest $request, Material $material): RedirectResponse
    {
        Gate::authorize('update', $material);

        $material->update($this->datosPersistibles($request->validated()));

        return redirect()
            ->route('publications.index')
            ->with('status', 'La publicación se actualizó correctamente.');
    }

    public function destroy(Request $request, Material $material): RedirectResponse
    {
        Gate::authorize('delete', $material);

        // Baja lógica: "cancelado" la dio de baja el vecino; "retirado" queda
        // solo para lo que un recolector efectivamente se llevó (estadísticas).
        $material->forceFill(['estado' => Material::CANCELADO])->save();

        return redirect()
            ->route('publications.index')
            ->with('status', 'La publicación se dio de baja correctamente.');
    }

    private function categorias(?Material $material = null)
    {
        return CategoriaResiduo::query()
            ->where(function ($query) use ($material) {
                $query->where('activo', true);

                if ($material !== null) {
                    $query->orWhereKey($material->categoria_id);
                }
            })
            ->orderBy('nombre')
            ->get();
    }

    private function datosPersistibles(array $datos): array
    {
        return [
            'categoria_id' => $datos['category_id'],
            'descripcion' => $datos['descripcion'],
            'cantidad' => $datos['quantity'],
            'unidad' => $datos['unit'],
            'direccion_referencia' => $datos['direccion'],
        ];
    }
}
