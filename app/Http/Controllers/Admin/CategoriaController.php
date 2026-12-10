<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoriaResiduoRequest;
use App\Models\CategoriaResiduo;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Gestión de la guía de categorías desde el panel admin.
 *
 * No hay borrado físico: los artículos, materiales y puntos dependen de la
 * categoría. Se activa o desactiva; la guía pública solo muestra las activas.
 */
class CategoriaController extends Controller
{
    public function index(): View
    {
        $categorias = CategoriaResiduo::query()
            ->withCount('articulos')
            ->orderByDesc('activo')
            ->orderBy('nombre')
            ->paginate(20);

        return view('admin.categorias.index', compact('categorias'));
    }

    public function create(): View
    {
        return view('admin.categorias.create', [
            'categoria' => null,
            'action' => route('admin.categorias.store'),
            'method' => 'POST',
        ]);
    }

    public function store(CategoriaResiduoRequest $request): RedirectResponse
    {
        CategoriaResiduo::create([...$request->datos(), 'activo' => true]);

        return redirect()
            ->route('admin.categorias.index')
            ->with('status', 'La categoría se creó correctamente.');
    }

    public function edit(CategoriaResiduo $categoria): View
    {
        return view('admin.categorias.edit', [
            'categoria' => $categoria,
            'action' => route('admin.categorias.update', $categoria),
            'method' => 'PUT',
        ]);
    }

    public function update(CategoriaResiduoRequest $request, CategoriaResiduo $categoria): RedirectResponse
    {
        $categoria->update($request->datos());

        return redirect()
            ->route('admin.categorias.index')
            ->with('status', 'La categoría se actualizó correctamente.');
    }

    public function activar(CategoriaResiduo $categoria): RedirectResponse
    {
        $categoria->forceFill(['activo' => true])->save();

        return back()->with('status', "La categoría «{$categoria->nombre}» ahora se muestra en la guía.");
    }

    public function desactivar(CategoriaResiduo $categoria): RedirectResponse
    {
        $categoria->forceFill(['activo' => false])->save();

        return back()->with('status', "La categoría «{$categoria->nombre}» ya no se muestra en la guía.");
    }
}
