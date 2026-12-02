<?php

namespace App\Http\Controllers;

use App\Models\PuntoRecepcion;
use App\Support\HorarioPunto;
use Illuminate\View\View;

/**
 * Mapa público de puntos verdes (REC-32 / HU15).
 *
 * Antes la vista tenía una lista fija de ejemplo; ahora muestra los puntos
 * ACTIVOS que el administrador carga en /admin/puntos-verdes. Los inactivos
 * no aparecen. Abierto/Cerrado se calcula con la hora de Formosa.
 */
class PuntoVerdeController extends Controller
{
    public function __invoke(): View
    {
        $ahora = now('America/Argentina/Cordoba');

        $puntosVerdes = PuntoRecepcion::query()
            ->where('activo', true)
            ->with('categorias:id,nombre,color_hex')
            ->orderBy('nombre')
            ->get()
            ->map(fn (PuntoRecepcion $punto) => [
                'nombre' => $punto->nombre,
                'direccion' => $punto->direccion,
                'horario' => $punto->horario ?: 'Horario a confirmar',
                'abierto' => HorarioPunto::estaAbierto($punto->horario, $ahora),
                'categorias' => $punto->categorias->map(fn ($c) => [
                    'nombre' => $c->nombre,
                    'color' => $c->color_hex,
                ])->all(),
                'telefono' => $punto->telefono,
                'lat' => (float) $punto->latitud,
                'lng' => (float) $punto->longitud,
                'zoom' => 16,
            ]);

        return view('puntos-verdes.index', ['puntosVerdes' => $puntosVerdes]);
    }
}
