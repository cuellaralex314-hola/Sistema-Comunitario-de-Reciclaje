<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SugerenciaPunto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Bandeja de sugerencias de puntos verdes para el admin.
 */
class SugerenciaPuntoController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'estado' => ['nullable', Rule::in(array_keys(SugerenciaPunto::ESTADOS))],
        ]);
        // Por defecto se ven las pendientes, que son las que requieren acción.
        $estado = $validated['estado'] ?? SugerenciaPunto::PENDIENTE;

        $sugerencias = SugerenciaPunto::query()
            ->with('usuario:id,name,apellido')
            ->where('estado', $estado)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $totales = SugerenciaPunto::query()
            ->selectRaw('estado, COUNT(*) as total')
            ->groupBy('estado')
            ->pluck('total', 'estado');

        return view('admin.sugerencias.index', compact('sugerencias', 'estado', 'totales'));
    }

    public function cambiarEstado(Request $request, SugerenciaPunto $sugerencia): RedirectResponse
    {
        $datos = $request->validate([
            'estado' => ['required', Rule::in(array_keys(SugerenciaPunto::ESTADOS))],
        ]);

        $sugerencia->forceFill([
            'estado' => $datos['estado'],
            'revisada_at' => $datos['estado'] === SugerenciaPunto::PENDIENTE ? null : now(),
        ])->save();

        return back()->with('status', "La sugerencia «{$sugerencia->nombre}» quedó como ".mb_strtolower(SugerenciaPunto::ESTADOS[$datos['estado']]).'.');
    }
}
