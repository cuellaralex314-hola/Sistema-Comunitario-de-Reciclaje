<?php

namespace App\Http\Controllers;

use App\Models\ArticuloResiduo;
use App\Models\CategoriaResiduo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoriaResiduoController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($validated['search'] ?? '');

        $categorias = CategoriaResiduo::query()
            ->where('activo', true)
            ->with(['articulos' => fn ($query) => $query->orderBy('nombre')])
            ->with(['puntosRecepcion' => fn ($query) => $query->where('activo', true)->orderBy('nombre')])
            ->orderBy('nombre')
            ->get();

        if ($search !== '') {
            $termino = $this->normalizar($search);

            $categorias = $categorias
                ->filter(function (CategoriaResiduo $categoria) use ($termino): bool {
                    if (str_contains($this->normalizar($categoria->nombre), $termino)) {
                        return true;
                    }

                    $articulosCoincidentes = $categoria->articulos
                        ->filter(fn (ArticuloResiduo $articulo): bool => str_contains(
                            $this->normalizar($articulo->nombre),
                            $termino,
                        ))
                        ->values();

                    if ($articulosCoincidentes->isEmpty()) {
                        return false;
                    }

                    $categoria->setRelation('articulos', $articulosCoincidentes);

                    return true;
                })
                ->values();
        }

        return view('categories.index', [
            'categorias' => $categorias,
            'search' => $search,
        ]);
    }

    private function normalizar(string $texto): string
    {
        return Str::lower(Str::ascii(trim($texto)));
    }
}
