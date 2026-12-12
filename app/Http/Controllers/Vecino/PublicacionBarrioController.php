<?php

namespace App\Http\Controllers\Vecino;

use App\Http\Controllers\Controller;
use App\Models\CategoriaResiduo;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * "Publicaciones del barrio": lo que publicaron TODOS los vecinos y sigue disponible.
 *
 * Se puede filtrar por categoría (?categoria=<slug>). No expone direcciones:
 * la tarjeta muestra solo nombre + inicial del apellido y el barrio.
 */
class PublicacionBarrioController extends Controller
{
    public function __invoke(Request $request): View
    {
        $validated = $request->validate([
            'categoria' => ['nullable', 'string', 'max:60'],
        ]);

        // Solo las categorías que hoy tienen algo disponible: así ningún filtro da una página vacía.
        $categorias = CategoriaResiduo::query()
            ->where('activo', true)
            ->whereHas('materiales', fn ($q) => $q->where('estado', Material::DISPONIBLE))
            ->orderBy('nombre')
            ->get();

        $actual = $categorias->firstWhere('slug', $validated['categoria'] ?? null);

        $publicaciones = Material::query()
            ->where('estado', Material::DISPONIBLE)
            ->when($actual, fn ($q) => $q->where('categoria_id', $actual->id))
            ->with(['categoria', 'vecino.barrio'])
            ->latest()->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('vecino.publicaciones-barrio', [
            'publicaciones' => $publicaciones,
            'categorias' => $categorias,
            'actual' => $actual,
        ]);
    }
}
